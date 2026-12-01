<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * @deprecated Use MessagesCmsModuleSeeder — keeps Enquiries under Message parent.
 */
class EnquiriesCmsModuleSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MessagesCmsModuleSeeder::class);
    }
}
