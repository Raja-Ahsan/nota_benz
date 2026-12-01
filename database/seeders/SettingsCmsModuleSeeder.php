<?php

namespace Database\Seeders;

use App\Models\CmsModule;
use App\Models\CmsModulePermission;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

/**
 * Additive: Settings parent + Branding / SMTP children + default site settings.
 */
class SettingsCmsModuleSeeder extends Seeder
{
    public function run(): void
    {
        $parent = CmsModule::updateOrCreate(
            ['route_name' => 'settings-module'],
            [
                'name' => 'Settings',
                'icon' => 'fa-solid fa-gear',
                'sort_order' => 9,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        $branding = CmsModule::updateOrCreate(
            ['route_name' => 'settings.branding'],
            [
                'name' => 'Branding',
                'icon' => 'fa-solid fa-palette',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $parent->id,
            ]
        );

        $smtp = CmsModule::updateOrCreate(
            ['route_name' => 'settings.smtp'],
            [
                'name' => 'SMTP',
                'icon' => 'fa-solid fa-server',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $parent->id,
            ]
        );

        $payment = CmsModule::updateOrCreate(
            ['route_name' => 'settings.payment-gateway'],
            [
                'name' => 'Payment gateway',
                'icon' => 'fa-solid fa-credit-card',
                'sort_order' => 3,
                'status' => 'active',
                'parent_id' => $parent->id,
            ]
        );

        foreach ([$parent, $branding, $smtp, $payment] as $module) {
            CmsModulePermission::updateOrCreate(
                [
                    'role' => 'admin',
                    'module_id' => $module->id,
                ],
                [
                    'is_view' => 1,
                    'is_add' => 0,
                    'is_update' => 1,
                    'is_delete' => 0,
                    'status' => 'active',
                ]
            );
        }

        foreach (SiteSetting::brandingDefaults() as $key => $value) {
            SiteSetting::query()->firstOrCreate(
                ['key' => $key],
                ['group' => 'branding', 'value' => $value]
            );
        }

        foreach (SiteSetting::smtpDefaults() as $key => $value) {
            if ($key === 'mail_password') {
                continue;
            }
            SiteSetting::query()->firstOrCreate(
                ['key' => $key],
                ['group' => 'smtp', 'value' => $value]
            );
        }

        foreach (SiteSetting::stripeDefaults() as $key => $value) {
            if (in_array($key, ['stripe_test_secret_key', 'stripe_live_secret_key'], true)) {
                continue;
            }
            SiteSetting::query()->firstOrCreate(
                ['key' => $key],
                ['group' => 'stripe', 'value' => $value]
            );
        }

        SiteSetting::flushCache();
    }
}
