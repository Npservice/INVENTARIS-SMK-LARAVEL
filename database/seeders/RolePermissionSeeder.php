<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = collect(config('permissions'))
            ->flatMap(fn (array $actions, string $resource) => collect($actions)
                ->map(fn (string $action) => "{$resource}.{$action}"))
            ->values();

        $newPermissions = $permissions
            ->map(fn (string $name) => Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']))
            ->filter->wasRecentlyCreated;

        // Permission role hanya diisi saat role baru dibuat, agar pengaturan lewat menu Role tidak tertimpa.
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo($admin->wasRecentlyCreated ? $permissions : $newPermissions);

        // Staff: lihat saja, tidak termasuk data user.
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);

        if ($staff->wasRecentlyCreated) {
            $staff->syncPermissions($permissions->filter(fn (string $name) => str_ends_with($name, '.index')
                || str_ends_with($name, '.show')
                || str_ends_with($name, '.select'))
                ->reject(fn (string $name) => str_starts_with($name, 'user.') || str_starts_with($name, 'pengaturan.')));
        }

        // Guru/petugas: lihat + tambah + ubah, tidak boleh hapus, kelola user, atau kelola role.
        $guru = Role::firstOrCreate(['name' => 'guru', 'guard_name' => 'web']);

        if ($guru->wasRecentlyCreated) {
            $guru->syncPermissions($permissions->reject(fn (string $name) => str_starts_with($name, 'user.')
                || str_starts_with($name, 'pengaturan.')
                || str_ends_with($name, '.destroy')
                || in_array($name, ['role.store', 'role.update'], true)));
        }
    }
}
