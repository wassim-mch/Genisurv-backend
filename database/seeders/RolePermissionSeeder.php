<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superadmin = Role::where('name', 'superadmin')->first();
        $gestionnaire = Role::where('name', 'gestionnaire')->first();

        if ($superadmin) {
            $superadmin->permissions()->sync([
                Permission::where('name', 'gerer_user')->first()->id,
                Permission::where('name', 'gerer_wilaya')->first()->id,
                Permission::where('name', 'gerer_alimentation')->first()->id,
                Permission::where('name', 'gerer_role')->first()->id,
                Permission::where('name', 'voir_permissions')->first()->id,
                Permission::where('name', 'voir_decaissement')->first()->id,
                Permission::where('name', 'voir_encaissement')->first()->id,
                Permission::where('name', 'voir_tous_caisses')->first()->id,
            ]);
        }

        if ($gestionnaire) {
            $gestionnaire->permissions()->sync([
                Permission::where('name', 'gerer_encaissement')->first()->id,
                Permission::where('name', 'gerer_decaissement')->first()->id,
                Permission::where('name', 'voir_caisse')->first()->id,
            ]);
        }

    }
}
