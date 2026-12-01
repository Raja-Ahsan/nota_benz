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
     *
     * @param  array<string, mixed>|null  $section
     */
    function cms_text(?array $section, string $key, string $fallback = ''): string
    {
        if (! is_array($section)) {
            return $fallback;
        }
        $value = $section[$key] ?? null;
        if ($value === null || $value === '') {
            return $fallback;
        }

        return is_scalar($value) ? (string) $value : $fallback;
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
        if (str_starts_with($path, '/')) {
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
     * Repeatable CMS list; if empty, use SectionSchemas field default for $sectionType.$key.
     *
     * @param  array<string, mixed>|null  $section
     * @return list<array<string, mixed>>
     */
    function cms_list_or_default(?array $section, string $key, string $sectionType): array
    {
        $items = cms_list($section, $key);
        $hasContent = false;
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            foreach ($item as $v) {
                if ($v !== null && $v !== '' && $v !== false) {
                    $hasContent = true;
                    break 2;
                }
            }
        }
        if ($hasContent) {
            return $items;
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
