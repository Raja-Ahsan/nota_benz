<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function branding(): View
    {
        return view('screens.admin.settings.branding', [
            'settings' => SiteSetting::branding(),
        ]);
    }

    public function updateBranding(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:1000'],
            'header_logo' => ['nullable', 'string', 'max:500'],
            'footer_logo' => ['nullable', 'string', 'max:500'],
            'favicon' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'copyright' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:500'],
        ]);

        SiteSetting::setMany('branding', [
            'site_name' => $validated['site_name'],
            'tagline' => $validated['tagline'] ?? '',
            'header_logo' => $validated['header_logo'] ?? '',
            'footer_logo' => $validated['footer_logo'] ?? '',
            'favicon' => $validated['favicon'] ?? '',
            'contact_email' => $validated['contact_email'] ?? '',
            'copyright' => $validated['copyright'] ?? '',
            'location' => $validated['location'] ?? '',
        ]);

        return redirect()
            ->route('settings.branding')
            ->with('success', __('Branding saved.'));
    }

    public function smtp(): View
    {
        $settings = SiteSetting::smtp();
        // Never show raw password in the form; keep blank unless user changes it.
        $settings['mail_password'] = '';
        $settings['mail_password_set'] = filled(SiteSetting::getValue('mail_password'));

        return view('screens.admin.settings.smtp', [
            'settings' => $settings,
        ]);
    }

    public function updateSmtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mail_mailer' => ['required', 'string', 'in:smtp,log,sendmail'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:500'],
            'mail_encryption' => ['nullable', 'string', 'in:tls,ssl,null'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:255'],
        ]);

        $payload = [
            'mail_mailer' => $validated['mail_mailer'],
            'mail_host' => $validated['mail_host'] ?? '',
            'mail_port' => (string) ($validated['mail_port'] ?? '587'),
            'mail_username' => $validated['mail_username'] ?? '',
            'mail_encryption' => ($validated['mail_encryption'] ?? 'tls') === 'null'
                ? ''
                : ($validated['mail_encryption'] ?? 'tls'),
            'mail_from_address' => $validated['mail_from_address'] ?? '',
            'mail_from_name' => $validated['mail_from_name'] ?? '',
        ];

        $encrypted = [];
        if (filled($validated['mail_password'] ?? null)) {
            $payload['mail_password'] = $validated['mail_password'];
            $encrypted[] = 'mail_password';
        }

        SiteSetting::setMany('smtp', $payload, $encrypted);

        return redirect()
            ->route('settings.smtp')
            ->with('success', __('SMTP settings saved.'));
    }

    public function paymentGateway(): View
    {
        $settings = SiteSetting::stripe();
        $settings['stripe_test_secret_key'] = '';
        $settings['stripe_live_secret_key'] = '';
        $settings['stripe_test_secret_set'] = filled(SiteSetting::getValue('stripe_test_secret_key'));
        $settings['stripe_live_secret_set'] = filled(SiteSetting::getValue('stripe_live_secret_key'));

        $active = SiteSetting::activeStripe();
        $status = ! $active['enabled']
            ? __('Disabled')
            : (__('Active').' ('.$active['environment'].')');

        return view('screens.admin.settings.payment-gateway', [
            'settings' => $settings,
            'gatewayStatus' => $status,
            'hasActiveKeys' => filled($active['public']) && filled($active['secret']),
        ]);
    }

    public function updatePaymentGateway(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'stripe_enabled' => ['nullable', 'boolean'],
            'stripe_environment' => ['required', 'in:test,live'],
            'stripe_currency' => ['required', 'string', 'size:3'],
            'stripe_test_publishable_key' => ['nullable', 'string', 'max:255'],
            'stripe_test_secret_key' => ['nullable', 'string', 'max:255'],
            'stripe_live_publishable_key' => ['nullable', 'string', 'max:255'],
            'stripe_live_secret_key' => ['nullable', 'string', 'max:255'],
            'clear_test_secret' => ['nullable', 'boolean'],
            'clear_live_secret' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'stripe_enabled' => $request->boolean('stripe_enabled') ? '1' : '0',
            'stripe_environment' => $validated['stripe_environment'],
            'stripe_currency' => strtolower($validated['stripe_currency']),
            'stripe_test_publishable_key' => $validated['stripe_test_publishable_key'] ?? '',
            'stripe_live_publishable_key' => $validated['stripe_live_publishable_key'] ?? '',
        ];

        $encrypted = [];

        if ($request->boolean('clear_test_secret')) {
            $payload['stripe_test_secret_key'] = '';
            $encrypted[] = 'stripe_test_secret_key';
        } elseif (filled($validated['stripe_test_secret_key'] ?? null)) {
            $payload['stripe_test_secret_key'] = $validated['stripe_test_secret_key'];
            $encrypted[] = 'stripe_test_secret_key';
        }

        if ($request->boolean('clear_live_secret')) {
            $payload['stripe_live_secret_key'] = '';
            $encrypted[] = 'stripe_live_secret_key';
        } elseif (filled($validated['stripe_live_secret_key'] ?? null)) {
            $payload['stripe_live_secret_key'] = $validated['stripe_live_secret_key'];
            $encrypted[] = 'stripe_live_secret_key';
        }

        SiteSetting::setMany('stripe', $payload, $encrypted);

        return redirect()
            ->route('settings.payment-gateway')
            ->with('success', __('Payment gateway settings saved.'));
    }

    public function verifyPaymentGateway(): JsonResponse
    {
        $active = SiteSetting::activeStripe();

        if (! $active['enabled']) {
            return response()->json([
                'success' => false,
                'message' => __('Stripe is disabled. Enable it and save before verifying.'),
            ], 422);
        }

        if (! filled($active['secret'])) {
            return response()->json([
                'success' => false,
                'message' => __('No secret key saved for the :env environment.', [
                    'env' => $active['environment'],
                ]),
            ], 422);
        }

        try {
            \Stripe\Stripe::setApiKey($active['secret']);
            \Stripe\Balance::retrieve();

            return response()->json([
                'success' => true,
                'message' => __('Stripe connection verified (:env).', [
                    'env' => $active['environment'],
                ]),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => __('Could not verify Stripe: :error', ['error' => $e->getMessage()]),
            ], 422);
        }
    }

    public function uploadMedia(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:8192', 'mimes:jpg,jpeg,png,webp,gif,avif,ico,svg'],
        ]);

        $path = $request->file('file')->store('settings/images', 'public');
        $publicPath = '/storage/'.$path;

        return response()->json([
            'success' => true,
            'url' => $publicPath,
            'stored_url' => $publicPath,
        ]);
    }
}
