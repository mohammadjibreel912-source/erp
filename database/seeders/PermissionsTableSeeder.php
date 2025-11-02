<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission; // <- هذا مطلوب

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $permissions = [
            'view sales', 'create sales', 'edit sales', 'delete sales',
            'view purchases', 'create purchases', 'edit purchases', 'delete purchases',
            'view products', 'create products', 'edit products', 'delete products',
        ];

        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }
    }
}
