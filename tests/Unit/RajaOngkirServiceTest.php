<?php

use App\Services\RajaOngkirService;
use Illuminate\Support\Facades\Http;

test('cost mengembalikan daftar opsi pengiriman yang sudah dinormalisasi', function () {
    Http::fake([
        '*/cost' => Http::response([
            'rajaongkir' => [
                'results' => [
                    [
                        'code' => 'jne',
                        'name' => 'JNE',
                        'costs' => [
                            [
                                'service' => 'REG',
                                'description' => 'Layanan Reguler',
                                'cost' => [['value' => 9000, 'etd' => '2-3', 'note' => '']],
                            ],
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $options = (new RajaOngkirService)->cost('1', '2', 1000, 'jne');

    expect($options)->toHaveCount(1);
    expect($options[0])->toBe([
        'courier' => 'jne',
        'service' => 'REG',
        'description' => 'Layanan Reguler',
        'cost' => 9000,
        'etd' => '2-3',
    ]);
});

test('provinces mengembalikan hasil dari rajaongkir dan dicache', function () {
    Http::fake([
        '*/province' => Http::response([
            'rajaongkir' => ['results' => [['province_id' => '1', 'province' => 'Bali']]],
        ]),
    ]);

    $provinces = (new RajaOngkirService)->provinces();

    expect($provinces)->toBe([['province_id' => '1', 'province' => 'Bali']]);

    Http::fake(['*/province' => Http::response(['rajaongkir' => ['results' => []]])]);

    // Masih mengembalikan hasil cache sebelumnya, bukan hasil fake yang baru.
    expect((new RajaOngkirService)->provinces())->toBe([['province_id' => '1', 'province' => 'Bali']]);
});
