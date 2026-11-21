<?php

use App\Enums\UserRole;
use App\Models\User;

test('admin bisa membuat pengguna baru', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'Customer Baru',
        'email' => 'customer.baru@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => UserRole::Customer->value,
    ]);

    $response->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseHas('users', ['email' => 'customer.baru@example.com', 'role' => UserRole::Customer->value]);
});

test('admin bisa membuat akun admin baru', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'Admin Baru',
        'email' => 'admin.baru@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => UserRole::Admin->value,
    ]);

    $response->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseHas('users', ['email' => 'admin.baru@example.com', 'role' => UserRole::Admin->value]);
});

test('admin bisa memperbarui nama dan role pengguna lain', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create(['name' => 'Lama']);

    $response = $this->actingAs($admin)->put(route('admin.users.update', $customer), [
        'name' => 'Baru',
        'email' => $customer->email,
        'role' => UserRole::Admin->value,
    ]);

    $response->assertRedirect(route('admin.users.index'));
    $customer->refresh();
    expect($customer->name)->toBe('Baru');
    expect($customer->role)->toBe(UserRole::Admin);
});

test('kata sandi hanya berubah jika diisi', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();
    $originalHash = $customer->password;

    $this->actingAs($admin)->put(route('admin.users.update', $customer), [
        'name' => $customer->name,
        'email' => $customer->email,
        'role' => $customer->role->value,
    ]);

    expect($customer->refresh()->password)->toBe($originalHash);
});

test('admin tidak bisa mengubah role akun miliknya sendiri', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
        'name' => $admin->name,
        'email' => $admin->email,
        'role' => UserRole::Customer->value,
    ]);

    $response->assertSessionHasErrors('role');
    expect($admin->refresh()->role)->toBe(UserRole::Admin);
});

test('admin tidak bisa menghapus akun miliknya sendiri', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

    $response->assertSessionHasErrors('user');
    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});

test('admin bisa menghapus pengguna lain', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();

    $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $customer));

    $response->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseMissing('users', ['id' => $customer->id]);
});

test('customer tidak bisa mengakses manajemen pengguna', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.users.index'));

    $response->assertForbidden();
});
