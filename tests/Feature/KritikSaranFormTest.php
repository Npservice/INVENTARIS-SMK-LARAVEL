<?php

use App\Models\KritikSaran;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the feedback form on the login page', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('action="'.route('kritik-saran.store').'"', false)
        ->assertSee('name="kritik_saran"', false);
});

it('stores feedback from a guest and confirms it on the login page', function () {
    $this->from(route('login'))
        ->post(route('kritik-saran.store'), ['nama' => 'Budi', 'kritik_saran' => 'Tambah kursi di lab.'])
        ->assertRedirect(route('login'))
        ->assertSessionHas('kritik_saran_terkirim');

    $this->assertDatabaseHas(KritikSaran::class, ['nama' => 'Budi', 'kritik_saran' => 'Tambah kursi di lab.']);
});

it('rejects incomplete feedback without touching the login errors', function () {
    $this->from(route('login'))
        ->post(route('kritik-saran.store'), ['nama' => '', 'kritik_saran' => ''])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrorsIn('kritikSaran', ['nama', 'kritik_saran']);

    $this->assertDatabaseCount(KritikSaran::class, 0);
});

it('opens the feedback tab after feedback is sent, and the login tab otherwise', function () {
    $this->get(route('login'))->assertSee('id="tab-login" checked', false);

    $this->withSession(['kritik_saran_terkirim' => 'Terima kasih'])
        ->get(route('login'))
        ->assertSee('id="tab-saran" checked', false);
});

it('limits how often feedback can be sent', function () {
    $feedback = ['nama' => 'Budi', 'kritik_saran' => 'Halo'];

    foreach (range(1, 5) as $attempt) {
        $this->post(route('kritik-saran.store'), $feedback);
    }

    $this->post(route('kritik-saran.store'), $feedback)->assertTooManyRequests();
});
