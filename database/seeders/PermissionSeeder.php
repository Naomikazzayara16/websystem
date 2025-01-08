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
                'name' => 'dashboard',
                'sidebar_menu_id' => 1,
                'guid' => '6dbae0ec-f036-41fe-a656-f05afd03fa32',
                'code' => 'MENU-001',
                'text_sidebar' => 'Dashboard',
                'icon' => 'ti-smart-home',
                'has_page' => true,
                'is_label' => false,
                'url_path' => '/home',
                'slug' => 'home',
                'level_sidebar' => 2,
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
            ];

        $currentTime = Carbon::now();

        $Permission = Permission::updateOrCreate(
            ['name' => $permissions['name']],
            array_merge($permissions, [
                'created_at' => $currentTime,
                'updated_at' => $currentTime
            ])
        );

        $roleSuperAdmin = Role::where('guid', '191f864a-32d3-4441-a4d7-43b7f590b538')->first();

        DB::table('role_has_permissions')->insert([
            'permission_guid' => $Permission->guid,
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
}
