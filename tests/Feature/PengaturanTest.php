<?php

use App\Models\Inventaris;
use App\Models\User;
use App\Support\InventarisKode;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function admin(): User
{
    return User::factory()->create()->assignRole('admin');
}

it('is only open to the admin role', function (string $role) {
    $user = User::factory()->create()->assignRole($role);

    $this->actingAs($user)->get(route('pengaturan'))->assertForbidden();
    $this->actingAs($user)->post(route('pengaturan.update'), ['awalan_kode' => 'X/'])->assertForbidden();
})->with(['staff', 'guru']);

it('uses a new code prefix for the next item and keeps numbering', function () {
    Inventaris::factory()->create(['kode_invt' => 'INV/SMKUN/0007']);

    $this->actingAs(admin())->get(route('pengaturan'))->assertOk()->assertSee('name="awalan_kode"', false);

    $this->actingAs(admin())
        ->post(route('pengaturan.update'), ['awalan_kode' => 'SMK/AN/'])
        ->assertRedirect(route('pengaturan'));

    expect(InventarisKode::next())->toBe('SMK/AN/0008');
    $this->assertDatabaseHas(Inventaris::class, ['kode_invt' => 'INV/SMKUN/0007']);
});

it('serves an uploaded logo in place of the default one', function () {
    $logo = UploadedFile::fake()->image('logo.png', 40, 40);
    $contents = $logo->get();

    $this->actingAs(admin())
        ->post(route('pengaturan.update'), ['awalan_kode' => 'INV/SMKUN/', 'logo' => $logo])
        ->assertRedirect(route('pengaturan'));

    auth()->logout();

    $this->get(route('login'))->assertSee('rel="icon" href="'.route('logo'), false);

    expect($this->get(route('logo'))->assertOk()->assertHeader('Content-Type', 'image/png')->getContent())->toBe($contents);
});

it('rejects a prefix that does not fit the code column and a file that is not a picture', function () {
    $this->actingAs(admin())
        ->post(route('pengaturan.update'), [
            'awalan_kode' => 'TERLALU/PANJANG/SEKALI/',
            'logo' => UploadedFile::fake()->create('logo.svg', 1, 'image/svg+xml'),
        ])
        ->assertSessionHasErrors(['awalan_kode', 'logo']);
});
