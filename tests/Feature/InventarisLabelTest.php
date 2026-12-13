<?php

use App\Http\Controllers\InventarisLabelController;
use App\Models\Inventaris;
use App\Models\Lokasi;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;

uses(RefreshDatabase::class);

function renderLabels(array $query = []): string
{
    $inventaris = new Inventaris(['nama' => 'Laptop', 'kode_invt' => 'INV-0001', 'jumlah' => 2, 'masuk' => '2026-03-05']);
    $inventaris->setRelation('lokasi', new Lokasi(['nama' => 'Lab TKJ']));

    return app(InventarisLabelController::class)->show(new Request($query), $inventaris)->render();
}

it('prints one label per item with the school logo and full code', function () {
    $html = renderLabels();

    expect(substr_count($html, 'class="label-card"'))->toBe(2)
        ->and($html)->toContain('INV-0001/03/2026/LabTKJ', 'assets/img/logo.png')
        ->not->toContain('<svg');
});

it('prints the requested number of labels, never more than the item quantity', function (mixed $requested, int $printed) {
    expect(substr_count(renderLabels(['cetak' => $requested]), 'class="label-card"'))->toBe($printed);
})->with([
    'fewer than the quantity' => [1, 1],
    'more than the quantity' => [7, 2],
    'zero' => [0, 1],
    'not a number' => ['abc', 1],
]);

it('asks for the amount on the inventory pages before opening the print page', function (string $route) {
    $this->seed(RolePermissionSeeder::class);
    $this->actingAs(User::factory()->create()->assignRole('admin'));

    $this->get(route($route, $route === 'inventaris.show' ? 'contoh' : []))
        ->assertOk()
        ->assertSee('id="label-count-dialog"', false)
        ->assertSee('name="cetak"', false);
})->with(['inventaris.index', 'inventaris.show']);
