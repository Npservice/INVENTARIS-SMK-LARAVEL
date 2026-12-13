<?php

use App\Models\User;
use Database\Seeders\InitialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['admin.username' => 'admin', 'admin.password' => 'rahasia-sekali']);
});

it('creates roles, permissions and a single admin on an empty database', function () {
    $this->seed(InitialDataSeeder::class);

    expect(Role::pluck('name')->sort()->values()->all())->toBe(['admin', 'guru', 'staff'])
        ->and(User::count())->toBe(1)
        ->and(User::first()->hasRole('admin'))->toBeTrue()
        ->and(Role::findByName('admin')->permissions()->count())->toBe(Permission::count());

    $this->assertCredentials(['username' => 'admin', 'password' => 'rahasia-sekali']);
});

it('leaves existing data alone when run again', function () {
    $this->seed(InitialDataSeeder::class);
    Role::findByName('staff')->syncPermissions([]);
    User::first()->update(['password' => 'sudah-diganti']);
    config(['admin.password' => null]);

    $this->seed(InitialDataSeeder::class);

    expect(User::count())->toBe(1)
        ->and(Role::findByName('staff')->permissions()->count())->toBe(0);

    $this->assertCredentials(['username' => 'admin', 'password' => 'sudah-diganti']);
});

it('gives the admin role a permission that was added later', function () {
    $this->seed(InitialDataSeeder::class);
    config(['permissions.laporan' => ['index']]);

    $this->seed(InitialDataSeeder::class);

    expect(Role::findByName('admin')->hasPermissionTo('laporan.index'))->toBeTrue();
});

it('refuses to create the first admin without a password', function () {
    config(['admin.password' => null]);

    $this->seed(InitialDataSeeder::class);
})->throws(RuntimeException::class, 'ADMIN_PASSWORD');
