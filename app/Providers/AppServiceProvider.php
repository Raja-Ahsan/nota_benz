<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Raise limits when PHP allows (often PERDIR only; max_file_uploads may still require php.ini / .user.ini).
        if (! app()->runningInConsole()) {
            @ini_set('upload_max_filesize', '128M');
            @ini_set('post_max_size', '512M');
            @ini_set('max_file_uploads', '200');
        }

        View::composer('layouts.web.header', function ($view) {
            $view->with('cartItemCount', Cart::itemCount());
        });

        View::composer(['layouts.web.head', 'layouts.web.header', 'layouts.web.footer'], function ($view) {
            $view->with('branding', branding());
        });

        $this->applySmtpFromSettings();
        $this->applyStripeFromSettings();
    }

    private function applySmtpFromSettings(): void
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        $smtp = SiteSetting::smtp();
        $mailer = $smtp['mail_mailer'] ?? null;
        if (! filled($mailer)) {
            return;
        }

        Config::set('mail.default', $mailer);

        if (filled($smtp['mail_host'] ?? null)) {
            Config::set('mail.mailers.smtp.host', $smtp['mail_host']);
        }
        if (filled($smtp['mail_port'] ?? null)) {
            Config::set('mail.mailers.smtp.port', (int) $smtp['mail_port']);
        }
        if (array_key_exists('mail_username', $smtp)) {
            Config::set('mail.mailers.smtp.username', $smtp['mail_username'] ?: null);
        }
        if (filled($smtp['mail_password'] ?? null)) {
            Config::set('mail.mailers.smtp.password', $smtp['mail_password']);
        }

        // Symfony Mailer schemes: "smtp" (STARTTLS, typically 587) or "smtps" (SSL, typically 465).
        // Admin UI still stores tls/ssl — map them here so transport factory accepts the value.
        $encryption = strtolower((string) ($smtp['mail_encryption'] ?? ''));
        $scheme = match ($encryption) {
            'ssl', 'smtps' => 'smtps',
            'tls', 'smtp', 'starttls' => 'smtp',
            default => null,
        };
        Config::set('mail.mailers.smtp.scheme', $scheme);

        if (filled($smtp['mail_from_address'] ?? null)) {
            Config::set('mail.from.address', $smtp['mail_from_address']);
        }
        if (filled($smtp['mail_from_name'] ?? null)) {
            Config::set('mail.from.name', $smtp['mail_from_name']);
        }
    }

    private function applyStripeFromSettings(): void
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        $stripe = SiteSetting::activeStripe();

        Config::set('services.stripe.enabled', $stripe['enabled']);
        Config::set('services.stripe.environment', $stripe['environment']);
        Config::set('services.stripe.currency', $stripe['currency']);

        if (filled($stripe['public'])) {
            Config::set('services.stripe.public', $stripe['public']);
            Config::set('services.stripe.key', $stripe['public']);
        }

        if (filled($stripe['secret'])) {
            Config::set('services.stripe.secret', $stripe['secret']);
        }
    }
}
