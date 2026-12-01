# Nota Benz — Dynamic Pages CMS

Denton-style **Page + PageSection** CMS for public content, rendered with the existing Blade / Tailwind theme.

## Architecture

```
Admin → Pages edit
   ↓
pages + page_sections (JSON content by section type)
   ↓
Controllers / routes load CmsPage::sections('slug')
   ↓
Blade: cms_text($hero, 'heading', 'fallback') — theme classes unchanged
```

- Frontend always reads **`$sections['section_type']`**, never by database id.
- Disabled sections (`is_enabled = false`) are omitted from `sectionMap()`.
- Missing CMS / empty DB → **hardcoded fallbacks** keep the site looking correct.

## Tables

### `pages`

| Column | Notes |
|--------|--------|
| `title`, `slug` (unique), `template` | Core |
| `status` | `draft` \| `published` |
| SEO / OG fields | Optional |
| `is_system` | System pages: slug locked, not deleted |
| `sort_order`, `published_at` | Ordering / publish time |

### `page_sections`

| Column | Notes |
|--------|--------|
| `page_id` | FK cascade |
| `type` | Stable key (`hero`, `ticker`, …) |
| `label` | Admin tab label |
| `sort_order`, `is_enabled` | |
| `content` | JSON object / arrays |

## Templates → sections

Defined in `app/Support/PageTemplates.php`. Field schemas in `app/Support/SectionSchemas.php`.

| Template | Slug | Sections |
|----------|------|----------|
| `default` | custom `/{slug}` | hero, body (full-width), quote, cta |
| `home` | `home` | hero, ticker, scroll_story, quote, stories_field, identity_artifacts, insta_gallery, newsletter, scene_v |
| `identity` | `identity` | hero, ticker, glance, story, pillars, milestones, quote, faq, cta |
| `journey` | `journey` | hero, ticker, map, chapters, milestones, expect, quote, cta |
| `carpediem` | `carpediem` | hero, animated_slider, parallax, scenes, triple_slider |
| `hello` | `hello` | hero, form_copy, location |
| `artifacts` | `artifacts` | banner |
| `jumps` | `jumps` | hero |

**Default Page** (`default`): full-bleed layout for custom pages — hero, full-width body HTML, quote, CTA. Use this when the page should span the site width without a specialized template.

**Not in CMS (by design):** cart, checkout, order-success, product PDP data, auth screens, admin chrome. Products / blogs / orders stay on their own tables.

Featured products on Home still use `products.is_featured`; CMS only owns **copy around** that grid.

## Admin

- Routes (admin only): `pages.index`, `pages.create`, `pages.store`, `pages.edit`, `pages.update`, `pages.destroy`, `pages.media-upload`
- UI: `resources/views/screens/admin/pages/`
- Sidebar: module `pages.index` (icon file-lines)

### System vs custom pages

| | System | Custom (Create Page) |
|--|--------|----------------------|
| Source | `PageContentSeeder` | Admin **Create Page** |
| `is_system` | `true` | `false` |
| Public URL | Fixed routes (`/`, `/identity`, …) | `/{slug}` via `cms.page` |
| Slug | Locked | Editable |
| Delete | No | Yes |

Reserved slugs (cannot create): `admin`, `cart`, `checkout`, `login`, `identity`, `journey`, `artifacts`, `jumps`, … — see `PageTemplates::reservedSlugs()`.

### How to create

1. Admin → **Pages** → **Create Page**
2. Title, slug, **template** (Identity / Journey / …), status
3. Save → lands on Edit with template sections + schema defaults
4. Publish → **View** opens `/{slug}` using that template’s Blade

### How to edit

1. Log in as admin → **Pages**
2. Open a page → section tabs
3. Toggle **Section enabled**
4. Edit fields / repeatable items → **Save page**
5. Soft refresh the public URL

### Images & videos (no path typing)

Media fields use **preview + Change / Clear** uploaders (no path text boxes):

- Upload: `POST /admin/pages/media-upload` (`pages.media-upload`)
- Stored as `/storage/pages/images/...` or `/storage/pages/videos/...`
- Frontend: `cms_asset()` (supports `/storage/...`, `assets/...`, absolute URLs)
- Run `php artisan storage:link` on each environment

Legacy seeded `assets/...` values still preview until replaced via Change.

CTA links stay **Label (left) + URL (right)** side-by-side.

Opening an existing page in Admin auto-adds any **new template section types** (e.g. Quote on Identity/Journey, Gallery on Carpe Diem) without wiping old content.

## Helpers

| Helper | Use |
|--------|-----|
| `cms_text($section, $key, $fallback)` | Plain string |
| `cms_html($section, $key, $fallback)` | Sanitized HTML |
| `cms_asset($path, $fallback)` | Public URL |
| `cms_list($section, $key)` | Repeatable array |
| `CmsPage::sections('home')` | Load map for a slug |
| `PageTemplates::viewFor($template)` | Blade view name |
| `PageTemplates::publicPath($page)` | Admin View URL |

## Live-safe seeders

Use these for Pages CMS on a new/live server:

```bash
php artisan migrate
php artisan db:seed --class=SiteCmsSeeder
php artisan storage:link
```

| Seeder | Behavior |
|--------|----------|
| `SiteCmsSeeder` | **One shot:** Pages module + all 7 system pages/sections **and** Branding / SMTP / Payment gateway settings defaults. |
| `PagesCmsModuleSeeder` | Pages sidebar module + admin permission. **No deletes.** |
| `PageContentSeeder` | All **7 system pages** + every section. Missing sections / empty keys only. **Does not wipe** admin edits. |
| `SettingsCmsModuleSeeder` | Settings sidebar + Branding/SMTP/Stripe defaults (`firstOrCreate`). |

Fresh overwrite of page JSON (empty/staging only):

```bash
# Linux / macOS
PAGE_SEED_FORCE=1 php artisan db:seed --class=SiteCmsSeeder

# Windows PowerShell
$env:PAGE_SEED_FORCE=1; php artisan db:seed --class=SiteCmsSeeder
```

Note: uploaded branding logos under `/storage/...` are files — seed DB paths/defaults only; copy `storage/app/public` or re-upload logos on live.

## Adding a new section type

1. Add type + label under the template in `PageTemplates.php`
2. Add fields in `SectionSchemas.php`
3. Wire the Blade with `cms_text` / `cms_list` + fallbacks
4. For **existing** pages already seeded: open Admin → Edit page once (controller auto-adds missing section types) or insert a section row manually
5. Document the new type in this file

## Deploy checklist

1. Deploy code (GitHub Action already runs `migrate --force`)
2. On server (once):  
   `php artisan db:seed --class=SiteCmsSeeder`  
   `php artisan storage:link`
3. Confirm Admin → Pages lists 7 system pages with all section tabs
4. Spot-check Home, Identity, Journey, Carpe Diem, Hello, Artifacts, Jumps
5. Do **not** run `migrate:fresh` or `PAGE_SEED_FORCE=1` on live if editors already changed content

## Key files

| Area | Path |
|------|------|
| Models | `app/Models/Page.php`, `PageSection.php` |
| Support | `app/Support/PageTemplates.php`, `SectionSchemas.php`, `CmsPage.php` |
| Helpers | `app/Helpers/helpers.php` (`cms_*`) |
| Admin | `app/Http/Controllers/Admin/PageController.php` |
| Seeders | `database/seeders/SiteCmsSeeder.php`, `PageContentSeeder.php`, `SettingsCmsModuleSeeder.php` |
| Migrations | `database/migrations/2026_12_01_220000_*`, `220001_*` |
