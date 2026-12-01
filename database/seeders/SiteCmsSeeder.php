<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * One-shot live deploy: Pages CMS + Branding/SMTP/Payment settings.
 *
 *   php artisan db:seed --class=SiteCmsSeeder
 *
 * Fresh overwrite of page section JSON (staging / empty DB only):
 *   PAGE_SEED_FORCE=1 php artisan db:seed --class=SiteCmsSeeder
 *
 * Branding/SMTP/Stripe use firstOrCreate — existing live values are not wiped.
 * Uploaded /storage logos must still be present on the server (or re-upload in Admin).
 */
class SiteCmsSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PagesCmsModuleSeeder::class,
            PageContentSeeder::class,
            SettingsCmsModuleSeeder::class,
        ]);
    }
}
