<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * @deprecated Use MessagesCmsModuleSeeder — keeps Newsletter under Message parent.
 */
class NewsletterCmsModuleSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MessagesCmsModuleSeeder::class);
    }
}
