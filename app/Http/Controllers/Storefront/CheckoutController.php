<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Events\OrderPlaced;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\RajaOngkirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(protected RajaOngkirService $rajaOngkir)
    {
        //
    }

    public function show(Request $request): View|RedirectResponse
    {
        $cart = $request->attributes->get('cart')->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('status', 'Keranjang Anda masih kosong.');
        }

        $addresses = $request->user()->addresses()->orderByDesc('is_default')->get();
        $selectedAddressId = $request->session()->get('checkout.address_id');

        if ($request->filled('address_id')) {
            $selectedAddressId = (int) $request->integer('address_id');
            $request->session()->put('checkout.address_id', $selectedAddressId);
        }

        return view('storefront.checkout.show', [
            'cart' => $cart,
            'addresses' => $addresses,
            'selectedAddressId' => $selectedAddressId,
        ]);
    }

    public function shippingOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'address_id' => ['required', 'integer'],
        ]);

        $address = $request->user()->addresses()->findOrFail($validated['address_id']);
        $cart = $request->attributes->get('cart')->load('items.product');

        $weightGrams = $cart->items->sum(fn ($item) => $item->quantity * $item->product->weight_grams);

        $options = [];

        foreach (config('services.rajaongkir.couriers', []) as $courier) {
            $options = array_merge($options, $this->rajaOngkir->cost(
                config('services.rajaongkir.origin_city_id'),
                $address->city_id,
                max($weightGrams, 1),
                $courier,
            ));
        }

        return response()->json(['options' => $options]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'address_id' => ['required', 'integer'],
            'courier' => ['required', 'string'],
            'service' => ['required', 'string'],
        ]);

        $address = $request->user()->addresses()->findOrFail($validated['address_id']);
        $cart = $request->attributes->get('cart')->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('status', 'Keranjang Anda masih kosong.');
        }

        $weightGrams = $cart->items->sum(fn ($item) => $item->quantity * $item->product->weight_grams);

        $shippingOption = collect($this->rajaOngkir->cost(
            config('services.rajaongkir.origin_city_id'),
            $address->city_id,
            max($weightGrams, 1),
            $validated['courier'],
        ))->firstWhere('service', $validated['service']);

        if (! $shippingOption) {
            return back()->withErrors(['service' => 'Opsi pengiriman tidak tersedia, silakan pilih ulang.']);
        }

        try {
            $order = DB::transaction(function () use ($request, $cart, $address, $shippingOption) {
                foreach ($cart->items as $item) {
                    $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                    if ($product->stock < $item->quantity) {
                        throw ValidationException::withMessages([
                            'quantity' => "Stok tidak cukup untuk {$product->name}.",
                        ]);
                    }
                }

                $subtotal = $cart->items->sum(fn ($item) => $item->quantity * $item->price_snapshot);

                $order = Order::create([
                    'order_number' => 'FORX-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                    'user_id' => $request->user()->id,
                    'status' => OrderStatus::PendingPayment,
                    'subtotal_amount' => $subtotal,
                    'shipping_cost' => $shippingOption['cost'],
                    'total_amount' => $subtotal + $shippingOption['cost'],
                    'address_id' => $address->id,
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'province_name' => $address->province_name,
                    'city_name' => $address->city_name,
                    'subdistrict_name' => $address->subdistrict_name,
                    'postal_code' => $address->postal_code,
                    'address_line' => $address->address_line,
                ]);

                foreach ($cart->items as $item) {
                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'product_name' => $item->product->name,
                        'product_price' => $item->price_snapshot,
                        'weight_grams' => $item->product->weight_grams,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->quantity * $item->price_snapshot,
                    ]);

                    Product::whereKey($item->product_id)->decrement('stock', $item->quantity);
                }

                $order->shipment()->create([
                    'courier' => $shippingOption['courier'],
                    'courier_service' => $shippingOption['service'],
                    'service_description' => $shippingOption['description'],
                    'cost' => $shippingOption['cost'],
                    'etd' => $shippingOption['etd'],
                    'status' => ShipmentStatus::Pending,
                ]);

                $cart->items()->delete();

                return $order;
            });
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        }

        event(new OrderPlaced($order));

        $request->session()->forget('checkout.address_id');

        return redirect()->route('payment.show', $order)->with('status', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }
}
