<?php

use App\Models\Address;
use App\Models\User;

function validAddressPayload(array $overrides = []): array
{
    return array_merge([
        'label' => 'Rumah',
        'recipient_name' => 'Budi Mancing',
        'phone' => '081234567890',
        'province_id' => '6',
        'province_name' => 'DKI Jakarta',
        'city_id' => '152',
        'city_name' => 'Jakarta Selatan',
        'postal_code' => '12345',
        'address_line' => 'Jl. Mancing No. 1',
        'is_default' => '1',
    ], $overrides);
}

test('pelanggan bisa menambahkan alamat baru', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('addresses.store'), validAddressPayload());

    $response->assertRedirect(route('addresses.index'));
    $this->assertDatabaseHas('addresses', ['user_id' => $user->id, 'recipient_name' => 'Budi Mancing']);
});

test('alamat baru yang dijadikan utama membatalkan status utama alamat lain', function () {
    $user = User::factory()->create();
    $oldDefault = Address::factory()->create(['user_id' => $user->id, 'is_default' => true]);

    $this->actingAs($user)->post(route('addresses.store'), validAddressPayload());

    expect($oldDefault->refresh()->is_default)->toBeFalse();
});

test('pelanggan tidak bisa mengubah alamat milik orang lain', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $address = Address::factory()->create(['user_id' => $other->id]);

    $response = $this->actingAs($user)->put(route('addresses.update', $address), validAddressPayload());

    $response->assertForbidden();
});

test('pelanggan bisa menghapus alamat miliknya', function () {
    $user = User::factory()->create();
    $address = Address::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->delete(route('addresses.destroy', $address));

    $response->assertRedirect(route('addresses.index'));
    $this->assertDatabaseMissing('addresses', ['id' => $address->id]);
});
