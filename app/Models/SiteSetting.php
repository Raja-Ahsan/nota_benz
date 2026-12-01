<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class SiteSetting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
    ];

    public static function cacheKey(): string
    {
        return 'site_settings.all';
    }

    public static function flushCache(): void
    {
        Cache::forget(static::cacheKey());
    }

    /**
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(static::cacheKey(), function () {
            return static::query()
                ->pluck('value', 'key')
                ->map(fn ($v) => $v === null ? null : (string) $v)
                ->all();
        });
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = static::allCached();
        if (! array_key_exists($key, $all)) {
            return $default;
        }
        $value = $all[$key];

        return ($value === null || $value === '') ? $default : $value;
    }

    public static function getSecret(string $key, ?string $default = null): ?string
    {
        $raw = static::getValue($key);
        if ($raw === null || $raw === '') {
            return $default;
        }
        try {
            return Crypt::decryptString($raw);
        } catch (\Throwable) {
            return $raw;
        }
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public static function setMany(string $group, array $values, array $encryptedKeys = []): void
    {
        foreach ($values as $key => $value) {
            $store = $value;
            if (in_array($key, $encryptedKeys, true)) {
                $store = ($value === null || $value === '')
                    ? null
                    : Crypt::encryptString((string) $value);
            } elseif ($value !== null) {
                $store = (string) $value;
            }

            static::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $store,
                ]
            );
        }

        static::flushCache();
    }

    /**
     * @return array<string, string>
     */
    public static function brandingDefaults(): array
    {
        return [
            'site_name' => 'NOTaBENZ',
            'tagline' => 'Not a brand. A perspective. Stories, art, and the life that shaped them — by Mercedes A. Villamán.',
            'header_logo' => 'assets/images/logo.png',
            'footer_logo' => 'assets/images/logo-dark.png',
            'favicon' => 'assets/images/fav-icon.png',
            'contact_email' => 'info@notabenz.com',
            'copyright' => '© '.date('Y').' NOTaBENZ — Mercedes A. Villamán. All rights reserved.',
            'location' => 'Charlottesville, VA 22902 USA',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function smtpDefaults(): array
    {
        return [
            'mail_mailer' => 'smtp',
            'mail_host' => '',
            'mail_port' => '587',
            'mail_username' => '',
            'mail_password' => '',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'info@notabenz.com',
            'mail_from_name' => 'NOTaBENZ',
        ];
    }

    /**
     * @return array<string, string|null>
     */
    public static function branding(): array
    {
        $defaults = static::brandingDefaults();
        $out = [];
        foreach ($defaults as $key => $default) {
            $out[$key] = static::getValue($key, $default);
        }

        return $out;
    }

    /**
     * @return array<string, string|null>
     */
    public static function smtp(): array
    {
        $defaults = static::smtpDefaults();
        $out = [];
        foreach ($defaults as $key => $default) {
            if ($key === 'mail_password') {
                $out[$key] = static::getSecret($key, $default) ?? '';
                continue;
            }
            $out[$key] = static::getValue($key, $default);
        }

        return $out;
    }

    /**
     * @return array<string, string>
     */
    public static function stripeDefaults(): array
    {
        return [
            'stripe_enabled' => '1',
            'stripe_environment' => 'test',
            'stripe_currency' => 'usd',
            'stripe_test_publishable_key' => '',
            'stripe_test_secret_key' => '',
            'stripe_live_publishable_key' => '',
            'stripe_live_secret_key' => '',
        ];
    }

    /**
     * @return array<string, string|null>
     */
    public static function stripe(): array
    {
        $defaults = static::stripeDefaults();
        $secrets = ['stripe_test_secret_key', 'stripe_live_secret_key'];
        $out = [];
        foreach ($defaults as $key => $default) {
            if (in_array($key, $secrets, true)) {
                $out[$key] = static::getSecret($key, $default) ?? '';
                continue;
            }
            $out[$key] = static::getValue($key, $default);
        }

        return $out;
    }

    /**
     * Active Stripe keys for the selected environment (dashboard overrides .env when filled).
     *
     * @return array{enabled: bool, environment: string, currency: string, public: ?string, secret: ?string}
     */
    public static function activeStripe(): array
    {
        $s = static::stripe();
        $env = ($s['stripe_environment'] ?? 'test') === 'live' ? 'live' : 'test';
        $public = $env === 'live'
            ? ($s['stripe_live_publishable_key'] ?? '')
            : ($s['stripe_test_publishable_key'] ?? '');
        $secret = $env === 'live'
            ? ($s['stripe_live_secret_key'] ?? '')
            : ($s['stripe_test_secret_key'] ?? '');

        return [
            'enabled' => ($s['stripe_enabled'] ?? '0') === '1',
            'environment' => $env,
            'currency' => strtolower((string) ($s['stripe_currency'] ?? 'usd')) ?: 'usd',
            'public' => filled($public) ? $public : null,
            'secret' => filled($secret) ? $secret : null,
        ];
    }
}
