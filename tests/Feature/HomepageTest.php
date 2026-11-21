<?php

test('halaman utama menampilkan branding FOR-X', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('FOR-X');
});
