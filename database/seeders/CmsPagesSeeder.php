<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * @deprecated Prefer SiteCmsSeeder (pages + branding/settings together).
 *
 *   php artisan db:seed --class=SiteCmsSeeder
 */
class CmsPagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SiteCmsSeeder::class);
    }
}
