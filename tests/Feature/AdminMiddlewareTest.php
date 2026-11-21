<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::middleware(['web', 'auth', 'admin'])->get('/_test-admin-only', fn () => 'ok');
});

test('customer ditolak mengakses route khusus admin', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get('/_test-admin-only');

    $response->assertForbidden();
});

test('admin bisa mengakses route khusus admin', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/_test-admin-only');

    $response->assertOk();
});

test('tamu diarahkan ke halaman masuk saat mengakses route khusus admin', function () {
    $response = $this->get('/_test-admin-only');

    $response->assertRedirect(route('login'));
});
