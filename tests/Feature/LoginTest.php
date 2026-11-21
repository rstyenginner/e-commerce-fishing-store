<?php

use App\Models\User;

test('pengguna bisa masuk dengan kredensial yang benar', function () {
    $user = User::factory()->create(['password' => bcrypt('password123')]);

    $response = $this->post('/masuk', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticatedAs($user);
});

test('pengguna tidak bisa masuk dengan kata sandi yang salah', function () {
    $user = User::factory()->create(['password' => bcrypt('password123')]);

    $response = $this->post('/masuk', [
        'email' => $user->email,
        'password' => 'salah',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('pengguna bisa keluar', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/keluar');

    $response->assertRedirect(route('home'));
    $this->assertGuest();
});
