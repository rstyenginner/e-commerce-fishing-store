<?php

use App\Models\Category;
use App\Models\User;

test('admin bisa membuat kategori baru', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Joran',
        'description' => 'Joran pancing',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('admin.categories.index'));
    $this->assertDatabaseHas('categories', ['name' => 'Joran', 'slug' => 'joran']);
});

test('admin bisa memperbarui kategori', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create(['name' => 'Lama']);

    $response = $this->actingAs($admin)->put(route('admin.categories.update', $category), [
        'name' => 'Baru',
        'description' => null,
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('admin.categories.index'));
    expect($category->refresh()->name)->toBe('Baru');
});

test('admin bisa menghapus kategori', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));

    $response->assertRedirect(route('admin.categories.index'));
    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

test('customer tidak bisa mengakses manajemen kategori', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.categories.index'));

    $response->assertForbidden();
});
