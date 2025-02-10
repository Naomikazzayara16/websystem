<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('role_has_permissions')->truncate();
        DB::table('permissions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $permissions = [
            [
                'name' => 'dashboard',
                'id' => 1,
                'code' => 'MENU-001',
                'text_sidebar' => 'Dashboard',
                'icon' => 'bookmark',
                'has_page' => true,
                'is_label' => false,
                'url_path' => '/home',
                'slug' => 'home',
                'level_sidebar' => 1,
                'parent_id' => null,
                'order_number' => 1,
                'has_create' => true,
                'has_read' => true,
                'has_update' => true,
                'has_delete' => true,
                'has_custom1' => false,
                'has_custom2' => false,
                'has_custom3' => false,
                'has_custom4' => false,
                'has_custom5' => false,
                'created_by' => null,
                'updated_by' => null,
            ],

            [
                'name' => 'masterdata',
                'id' => 2,
                "code" => "MENU-002",
                'text_sidebar' => 'Master Data',
                "icon" => "database",
                "has_page" => true,
                "is_label" => false,
                "url_path" => "/masterdata",
                "slug" => "masterdata",
                "level_sidebar" => 1,
                "order_number" => 2,
                "parent_id" => null,
                'has_create' => true,
                'has_read' => true,
                'has_update' => true,
                'has_delete' => true,
                'has_custom1' => false,
                'has_custom2' => false,
                'has_custom3' => false,
                'has_custom4' => false,
                'has_custom5' => false,
                'created_by' => null,
                'updated_by' => null,
            ],
            
            [
                'name' => 'human-resources',
                'id' => 3,
                "code" => "MENU-003",
                'text_sidebar' => 'Human Resource',
                "icon" => "user",
                "has_page" => false,
                "is_label" => true,
                "url_path" => null,
                "slug" => "human-resources",
                "level_sidebar" => 1,
                "order_number" => 3,
                "parent_id" => null,
                'has_create' => false,
                'has_read' => true,
                'has_update' => false,
                'has_delete' => false,
                'has_custom1' => false,
                'has_custom2' => false,
                'has_custom3' => false,
                'has_custom4' => false,
                'has_custom5' => false,
                'created_by' => null,
                'updated_by' => null,
            ],

            [
                'name' => 'user',
                'id' => 4,
                "code" => "MENU-004",
                'text_sidebar' => 'User',
                "icon" => "user2",
                "has_page" => true,
                "is_label" => false,
                "url_path" => "/user",
                "slug" => "user",
                "level_sidebar" => 1,
                "order_number" => 4,
                "parent_id" => null,
                'has_create' => true,
                'has_read' => true,
                'has_update' => true,
                'has_delete' => true,
                'has_custom1' => false,
                'has_custom2' => false,
                'has_custom3' => false,
                'has_custom4' => false,
                'has_custom5' => false,
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'name' => 'configuration',
                'id' => 5,
                "code" => "MENU-005",
                'text_sidebar' => 'configuration',
                "icon" => "settings",
                "has_page" => false,
                "is_label" => true,
                "url_path" => null,
                "slug" => "configuration",
                "level_sidebar" => 1,
                "order_number" => 5,
                "parent_id" => null,
                'has_create' => false,
                'has_read' => true,
                'has_update' => false,
                'has_delete' => false,
                'has_custom1' => false,
                'has_custom2' => false,
                'has_custom3' => false,
                'has_custom4' => false,
                'has_custom5' => false,
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'name' => 'navbar',
                'id' => 6,
                "code" => "MENU-006",
                'text_sidebar' => 'Navbar Menu',
                "icon" => "bookmark",
                "has_page" => true,
                "is_label" => false,
                "url_path" => "/navbar",
                "slug" => "navbar",
                "level_sidebar" => 1,
                "order_number" => 6,
                "parent_id" => null,
                'has_create' => true,
                'has_read' => true,
                'has_update' => true,
                'has_delete' => true,
                'has_custom1' => false,
                'has_custom2' => false,
                'has_custom3' => false,
                'has_custom4' => false,
                'has_custom5' => false,
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'name' => 'role',
                "id" => 7,
                "code" => "MENU-007",
                'text_sidebar' => 'Role',
                "icon" => "bookmark",
                "has_page" => true,
                "is_label" => false,
                "url_path" => "/role",
                "slug" => "role",
                "level_sidebar" => 1,
                "order_number" => 7,
                "parent_id" => null,
                'has_create' => true,
                'has_read' => true,
                'has_update' => true,
                'has_delete' => true,
                'has_custom1' => false,
                'has_custom2' => false,
                'has_custom3' => false,
                'has_custom4' => false,
                'has_custom5' => false,
                'created_by' => null,
                'updated_by' => null,
            ],
        ];

        $currentTime = Carbon::now();

        foreach ($permissions as $permissionData) {
            $permission = Permission::updateOrCreate(
                ['name' => $permissionData['name']],
                array_merge($permissionData, [
                    'created_at' => $currentTime,
                    'updated_at' => $currentTime,
                ])
            );

            // Assign permissions to Super Admin role
            $roleSuperAdmin = Role::where('guid', '191f864a-32d3-4441-a4d7-43b7f590b538')->first();

            if ($permission && $roleSuperAdmin) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $permission->id,
                    'role_guid' => $roleSuperAdmin->guid,
                    'is_create' => true,
                    'is_read' => true,
                    'is_update' => true,
                    'is_delete' => true,
                    'is_custom1' => true,
                    'is_custom2' => true,
                    'is_custom3' => true,
                    'is_custom4' => true,
                    'is_custom5' => true,
                ]);
            }

            $currentTime = $currentTime->addSeconds(1);

            // Assign permissions to Admin role
            $roleAdmin = Role::where('guid', 'bd7f61fa-3e93-4373-a988-4b0e84864944')->first();

            if ($permission && $roleAdmin) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $permission->id,
                    'role_guid' => $roleAdmin->guid,
                    'is_create' => true,
                    'is_read' => true,
                    'is_update' => true,
                    'is_delete' => true,
                    'is_custom1' => true,
                    'is_custom2' => true,
                    'is_custom3' => true,
                    'is_custom4' => true,
                    'is_custom5' => true,
                ]);
            }
        }
    }
}
