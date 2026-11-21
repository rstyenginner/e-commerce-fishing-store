<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class RajaOngkirService
{
    /**
     * @return array<int, array{province_id: string, province: string}>
     */
    public function provinces(): array
    {
        return Cache::remember('rajaongkir.provinces', now()->addDay(), function (): array {
            $response = $this->client()->get('/province');

            return $response->json('rajaongkir.results') ?? [];
        });
    }

    /**
     * @return array<int, array{city_id: string, province_id: string, city_name: string, postal_code: string}>
     */
    public function cities(?string $provinceId = null): array
    {
        return Cache::remember("rajaongkir.cities.{$provinceId}", now()->addDay(), function () use ($provinceId): array {
            $response = $this->client()->get('/city', array_filter(['province' => $provinceId]));

            return $response->json('rajaongkir.results') ?? [];
        });
    }

    /**
     * Fetch live shipping cost quotes. Not cached, since prices can change.
     *
     * @return array<int, array{courier: string, service: string, description: string, cost: int, etd: string}>
     */
    public function cost(string $originCityId, string $destinationCityId, int $weightGrams, string $courier): array
    {
        $response = $this->client()->asForm()->post('/cost', [
            'origin' => $originCityId,
            'destination' => $destinationCityId,
            'weight' => $weightGrams,
            'courier' => $courier,
        ]);

        $results = $response->json('rajaongkir.results') ?? [];

        $options = [];

        foreach ($results as $result) {
            foreach ($result['costs'] ?? [] as $service) {
                $options[] = [
                    'courier' => $result['code'],
                    'service' => $service['service'],
                    'description' => $service['description'],
                    'cost' => (int) ($service['cost'][0]['value'] ?? 0),
                    'etd' => $service['cost'][0]['etd'] ?? '',
                ];
            }
        }

        return $options;
    }

    protected function client(): PendingRequest
    {
        return Http::baseUrl(config('services.rajaongkir.base_url'))
            ->withHeaders(['key' => config('services.rajaongkir.api_key')]);
    }
}
