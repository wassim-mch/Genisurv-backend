<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'gerer_user',
            'gerer_role',
            'gerer_wilaya',
            'gerer_alimentation',
            'voir_permissions',
            'voir_decaissement',
            'voir_encaissement',
            'voir_tous_caisses',

            'gerer_encaissement',
            'gerer_decaissement',
            'voir_caisse',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

    }
}
