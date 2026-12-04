<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'master-data.read',
            'master-data.create',
            'master-data.update',
            'master-data.delete',
            'master-management.read',
            'master-management.create',
            'master-management.update',
            'master-management.delete',
            'academic.read',
            'academic.create',
            'academic.update',
            'academic.delete',
            'academic.approve',
            'report.read',
            'report.create',
            'report.export',
            'website.manage',
            'ppdb.manage',
            'system.settings',
            'system.backup',
            'system.logs',
            'keylock.bypass',
            'keylock.generate',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $superAdmin = Role::findOrCreate('super_admin');
        $superAdmin->givePermissionTo(Permission::all());

        $adminSekolah = Role::findOrCreate('admin_sekolah');
        $adminSekolah->givePermissionTo([
            'master-data.read', 'master-data.create', 'master-data.update', 'master-data.delete',
            'master-management.read', 'master-management.create', 'master-management.update', 'master-management.delete',
            'academic.read', 'academic.create', 'academic.update', 'academic.delete',
            'report.read', 'report.create', 'report.export',
            'website.manage',
            'system.logs',
            'system.backup',
        ]);

        Role::findOrCreate('operator')->givePermissionTo([
            'master-data.read', 'master-data.create', 'master-data.update',
            'academic.read', 'academic.create', 'academic.update',
        ]);

        Role::findOrCreate('guru')->givePermissionTo([
            'academic.read', 'academic.create', 'academic.update',
        ]);

        Role::findOrCreate('wali_kelas')->givePermissionTo([
            'academic.read', 'academic.create', 'academic.update', 'academic.approve',
            'report.read', 'report.create', 'report.export',
        ]);

        Role::findOrCreate('siswa')->givePermissionTo([
            'report.read',
        ]);

        Role::findOrCreate('orang_tua')->givePermissionTo([
            'report.read',
        ]);

        Role::findOrCreate('keylock')->givePermissionTo([
            'keylock.bypass',
            'keylock.generate',
            'master-management.read',
        ]);
    }
}
