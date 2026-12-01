<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('checkUser')) {
    function checkUser()
    {
        return Auth::user();
    }
}

if (! function_exists('formatRole')) {
    function formatRole($roleName)
    {
        return \Illuminate\Support\Str::of($roleName ?? 'Not Set')->replace('_', ' ')->title();
    }
}

if (! function_exists('isRole')) {
    function isRole($role)
    {
        $user = Auth::user();
        if (!$user) return false;

        $userRole = $user->roles->first();

        if (!$userRole) return false;

        // If role passed is numeric → check id
        if (is_numeric($role)) {
            return $userRole->id == $role;
        }

        // If string → check role name
        return $userRole->name === $role;
    }
}

function generateRandomPassword($length = 10)
{
    return substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*'), 0, $length);
}


if (!function_exists('userRoleId')) {
    function userRoleId()
    {
        return auth()->check() ? auth()->user()->roles->first()->id : null;
    }
}

if (!function_exists('userHasRole')) {
    function userHasRole($roleName)
    {
        return auth()->check() && auth()->user()->hasRole($roleName);
    }
}

if (!function_exists('current_user')) {
    function current_user() {
        return \Illuminate\Support\Facades\Auth::user();
    }
}

if (! function_exists('cms_text')) {
    /**
     * Read a string from a CMS section map with fallback.
     * If the key exists (even empty/null), admin intent wins — no fallback.
     * Fallback only when the key is missing (legacy / incomplete content).
     *
     * @param  array<string, mixed>|null  $section
     */
    function cms_text(?array $section, string $key, string $fallback = ''): string
    {
        if (! is_array($section)) {
            return $fallback;
        }
        if (! array_key_exists($key, $section)) {
            return $fallback;
        }
        $value = $section[$key];
        if ($value === null || $value === '') {
            return '';
        }

        return is_scalar($value) ? (string) $value : '';
    }
}

if (! function_exists('cms_html')) {
    /**
     * Safe-ish HTML from CMS (strips scripts/iframes/event handlers).
     *
     * @param  array<string, mixed>|null  $section
     */
    function cms_html(?array $section, string $key, string $fallback = ''): string
    {
        $raw = cms_text($section, $key, $fallback);
        if ($raw === '') {
            return '';
        }

        $cleaned = preg_replace('#<\s*(script|iframe|object|embed)[^>]*>.*?<\s*/\s*\1\s*>#is', '', $raw) ?? $raw;
        $cleaned = preg_replace('/\son\w+\s*=\s*("|\').*?\1/iu', '', $cleaned) ?? $cleaned;
        $cleaned = preg_replace('/javascript\s*:/iu', '', $cleaned) ?? $cleaned;

        return $cleaned;
    }
}

if (! function_exists('cms_section_enabled')) {
    /**
     * True when an enabled CMS section exists in the section map.
     * Disabled sections are omitted from Page::sectionMap(), so missing key = hidden.
     *
     * @param  array<string, mixed>  $sections
     */
    function cms_section_enabled(array $sections, string $type): bool
    {
        return array_key_exists($type, $sections);
    }
}

if (! function_exists('cms_asset')) {
    /**
     * Resolve a CMS image/video path to a public URL.
     * Supports /storage/... uploads, legacy public/assets paths, and absolute URLs.
     */
    function cms_asset(?string $path, string $fallback = ''): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            $path = $fallback;
        }
        if ($path === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }
}

if (! function_exists('cms_list')) {
    /**
     * @param  array<string, mixed>|null  $section
     * @return list<array<string, mixed>>
     */
    function cms_list(?array $section, string $key): array
    {
        if (! is_array($section)) {
            return [];
        }
        $value = $section[$key] ?? [];

        return is_array($value) ? array_values($value) : [];
    }
}

if (! function_exists('setting')) {
    /**
     * Read a site setting with fallback.
     */
    function setting(string $key, ?string $default = null): ?string
    {
        try {
            return \App\Models\SiteSetting::getValue($key, $default);
        } catch (\Throwable) {
            return $default;
        }
    }
}

if (! function_exists('branding')) {
    /**
     * @return array<string, string|null>
     */
    function branding(): array
    {
        try {
            return \App\Models\SiteSetting::branding();
        } catch (\Throwable) {
            return \App\Models\SiteSetting::brandingDefaults();
        }
    }
}

if (! function_exists('cms_list_or_default')) {
    /**
     * Repeatable CMS list. If the key exists in section content, return it as-is
     * (including empty — admin cleared it). Schema defaults only when key is missing.
     *
     * @param  array<string, mixed>|null  $section
     * @return list<array<string, mixed>>
     */
    function cms_list_or_default(?array $section, string $key, string $sectionType): array
    {
        if (is_array($section) && array_key_exists($key, $section)) {
            return cms_list($section, $key);
        }

        foreach (\App\Support\SectionSchemas::fieldsFor($sectionType) as $field) {
            if (($field['key'] ?? '') === $key && ($field['type'] ?? '') === 'repeatable'
                && ! empty($field['default']) && is_array($field['default'])) {
                return array_values($field['default']);
            }
        }

        return [];
    }
}
