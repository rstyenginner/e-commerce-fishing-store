<?php

use App\Enums\UserRole;
use App\Models\User;

test('pengguna baru bisa mendaftar dan otomatis berperan sebagai customer', function () {
    $response = $this->post('/daftar', [
        'name' => 'Budi Mancing',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticated();

    $user = User::where('email', 'budi@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe(UserRole::Customer);
});

test('registrasi gagal jika email sudah terdaftar', function () {
    User::factory()->create(['email' => 'budi@example.com']);

    $response = $this->post('/daftar', [
        'name' => 'Budi Mancing',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});
