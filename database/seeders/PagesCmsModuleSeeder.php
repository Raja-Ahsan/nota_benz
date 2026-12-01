<?php

namespace Database\Seeders;

use App\Models\CmsModule;
use App\Models\CmsModulePermission;
use Illuminate\Database\Seeder;

/**
 * Additive only: adds Admin → Pages module + admin permission.
 * Does not delete or truncate any existing CMS modules/permissions.
 */
class PagesCmsModuleSeeder extends Seeder
{
    public function run(): void
    {
        $module = CmsModule::updateOrCreate(
            ['route_name' => 'pages.index'],
            [
                'name' => 'Pages',
                'icon' => 'fa-solid fa-file-lines',
                'sort_order' => 8,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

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
}
