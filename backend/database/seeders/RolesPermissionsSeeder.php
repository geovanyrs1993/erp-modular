<?php

namespace Database\Seeders;

use App\Core\Models\Permission;
use App\Core\Models\Role;
use App\Core\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            // Inventario
            ['codigo' => 'inventario.ver', 'modulo' => 'inventario'],
            ['codigo' => 'inventario.editar', 'modulo' => 'inventario'],
            // Facturacion
            ['codigo' => 'facturacion.ver', 'modulo' => 'facturacion'],
            ['codigo' => 'facturacion.crear', 'modulo' => 'facturacion'],
            ['codigo' => 'facturacion.anular', 'modulo' => 'facturacion'],
            // Finanzas
            ['codigo' => 'finanzas.ver', 'modulo' => 'finanzas'],
            // RRHH
            ['codigo' => 'rrhh.ver', 'modulo' => 'rrhh'],
            ['codigo' => 'rrhh.editar', 'modulo' => 'rrhh'],
            // Administracion
            ['codigo' => 'admin.roles', 'modulo' => 'admin'],
        ];

        foreach ($permisos as $p) {
            Permission::firstOrCreate(['codigo' => $p['codigo']], $p);
        }

        $roles = [
            'admin' => Permission::pluck('codigo')->all(), // todos los permisos
            'facturador' => ['facturacion.ver', 'facturacion.crear', 'inventario.ver'],
            'bodeguero' => ['inventario.ver', 'inventario.editar'],
            'rrhh' => ['rrhh.ver', 'rrhh.editar'],
            'finanzas' => ['finanzas.ver'],
        ];

        foreach ($roles as $nombre => $codigos) {
            $role = Role::firstOrCreate(['nombre' => $nombre]);
            $permisosIds = Permission::whereIn('codigo', $codigos)->pluck('id');
            $role->permissions()->sync($permisosIds);
        }

        // Usuario admin inicial (cambiar password en el primer login)
        $admin = User::firstOrCreate(
            ['email' => 'admin@erp.local'],
            ['name' => 'Administrador', 'password' => Hash::make('CambiarEsteP@ssw0rd')]
        );
        $admin->roles()->syncWithoutDetaching(Role::where('nombre', 'admin')->pluck('id'));
    }
}
