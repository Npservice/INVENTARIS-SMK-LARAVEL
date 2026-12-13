<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('skips tables that already exist and keeps their data', function () {
    User::factory()->create();
    DB::table('migrations')->delete();

    $this->artisan('migrate')->assertSuccessful();

    $this->assertDatabaseCount('users', 1);
});
