<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;

uses(RefreshDatabase::class);

it('shows a logout button with an existing icon in the header', function () {
    $this->actingAs(User::factory()->create());

    $html = Blade::render("@include('partials.header')");

    expect($html)
        ->toContain('action="'.route('logout').'"')
        ->toContain('aria-label="Keluar"');

    preg_match('/<button type="submit"[^>]*><i class="fas (fa-[a-z-]+)"/', $html, $matches);

    expect(file_get_contents(public_path('assets/fontawesome/css/all.min.css')))
        ->toContain('.'.($matches[1] ?? 'tidak-ada-ikon').':before');
});

it('logs the user out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
