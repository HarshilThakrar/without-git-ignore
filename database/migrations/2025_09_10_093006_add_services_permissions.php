<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add Services permissions
        $permissions = [
            [
                'name' => 'Services',
                'route' => 'admin.services.index',
                'type' => 1,
                'parent_route' => null,
                'section_id' => 5, // Content section
                'position' => 1,
                'menu_status' => 1,
                'backend' => 1,
                'icon' => 'fas fa-cogs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Service List',
                'route' => 'admin.services.index',
                'type' => 2,
                'parent_route' => 'admin.services.index',
                'section_id' => 5,
                'position' => 1,
                'menu_status' => 1,
                'backend' => 1,
                'icon' => 'fas fa-list',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Add Service',
                'route' => 'admin.services.create',
                'type' => 2,
                'parent_route' => 'admin.services.index',
                'section_id' => 5,
                'position' => 2,
                'menu_status' => 1,
                'backend' => 1,
                'icon' => 'fas fa-plus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Edit Service',
                'route' => 'admin.services.edit',
                'type' => 2,
                'parent_route' => 'admin.services.index',
                'section_id' => 5,
                'position' => 3,
                'menu_status' => 1,
                'backend' => 1,
                'icon' => 'fas fa-edit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Delete Service',
                'route' => 'admin.services.destroy',
                'type' => 2,
                'parent_route' => 'admin.services.index',
                'section_id' => 5,
                'position' => 4,
                'menu_status' => 1,
                'backend' => 1,
                'icon' => 'fas fa-trash',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'View Service',
                'route' => 'admin.services.show',
                'type' => 2,
                'parent_route' => 'admin.services.index',
                'section_id' => 5,
                'position' => 5,
                'menu_status' => 1,
                'backend' => 1,
                'icon' => 'fas fa-eye',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Toggle Service Status',
                'route' => 'admin.services.toggle-status',
                'type' => 2,
                'parent_route' => 'admin.services.index',
                'section_id' => 5,
                'position' => 6,
                'menu_status' => 1,
                'backend' => 1,
                'icon' => 'fas fa-toggle-on',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Toggle Service Featured',
                'route' => 'admin.services.toggle-featured',
                'type' => 2,
                'parent_route' => 'admin.services.index',
                'section_id' => 5,
                'position' => 7,
                'menu_status' => 1,
                'backend' => 1,
                'icon' => 'fas fa-star',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->insert($permission);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove Services permissions
        DB::table('permissions')->where('route', 'like', 'admin.services%')->delete();
    }
};
