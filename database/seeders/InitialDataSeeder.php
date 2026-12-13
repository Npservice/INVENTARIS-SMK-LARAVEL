<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Data awal yang dibutuhkan aplikasi. Aman dijalankan setiap kali start:
 * hanya membuat yang belum ada.
 */
class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        if (User::query()->exists()) {
            return;
        }

        if (blank(config('admin.password'))) {
            throw new RuntimeException('Isi ADMIN_PASSWORD untuk membuat akun admin pertama.');
        }

        User::create([
            'name' => 'Admin Sekolah',
            'username' => config('admin.username'),
            'password' => config('admin.password'),
            'role' => 1,
            'status' => 'aktif',
        ])->assignRole('admin');
    }
}
