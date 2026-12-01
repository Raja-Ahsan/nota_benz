<?php

namespace Database\Seeders;

use App\Models\CmsModule;
use App\Models\CmsModulePermission;
use Illuminate\Database\Seeder;

/**
 * Additive: Message parent + Enquiries / Newsletter children + admin permissions.
 */
class MessagesCmsModuleSeeder extends Seeder
{
    public function run(): void
    {
        $parent = CmsModule::updateOrCreate(
            ['route_name' => 'messages-module'],
            [
                'name' => 'Message',
                'icon' => 'fa-solid fa-comments',
                'sort_order' => 6,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        $enquiries = CmsModule::updateOrCreate(
            ['route_name' => 'enquiries.index'],
            [
                'name' => 'Enquiries',
                'icon' => 'fa-solid fa-envelope-open-text',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $parent->id,
            ]
        );

        $newsletter = CmsModule::updateOrCreate(
            ['route_name' => 'newsletter-subscribers.index'],
            [
                'name' => 'Newsletter',
                'icon' => 'fa-solid fa-paper-plane',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $parent->id,
            ]
        );

        foreach ([
            [$parent, ['is_view' => 1, 'is_add' => 0, 'is_update' => 0, 'is_delete' => 0]],
            [$enquiries, ['is_view' => 1, 'is_add' => 0, 'is_update' => 1, 'is_delete' => 1]],
            [$newsletter, ['is_view' => 1, 'is_add' => 0, 'is_update' => 0, 'is_delete' => 1]],
        ] as [$module, $perm]) {
            CmsModulePermission::updateOrCreate(
                [
                    'role' => 'admin',
                    'module_id' => $module->id,
                ],
                [
                    'is_view' => $perm['is_view'],
                    'is_add' => $perm['is_add'],
                    'is_update' => $perm['is_update'],
                    'is_delete' => $perm['is_delete'],
                    'status' => 'active',
                ]
            );
        }
    }
}
