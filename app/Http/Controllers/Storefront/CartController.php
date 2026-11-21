<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(Request $request): View
    {
        $cart = $request->attributes->get('cart');

        return view('storefront.cart.index', ['cart' => $cart->load('items.product')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $cart = $request->attributes->get('cart');

        $existingItem = $cart->items()->where('product_id', $product->id)->first();
        $requestedQuantity = $validated['quantity'] + ($existingItem?->quantity ?? 0);

        if ($requestedQuantity > $product->stock) {
            return back()->withErrors(['quantity' => 'Stok tidak cukup.']);
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $requestedQuantity, 'price_snapshot' => $product->price]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price_snapshot' => $product->price,
            ]);
        }

        return redirect()->route('cart.show')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $cart = $request->attributes->get('cart');
        abort_unless($cartItem->cart_id === $cart->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['quantity'] > $cartItem->product->stock) {
            return back()->withErrors(['quantity' => 'Stok tidak cukup.']);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return redirect()->route('cart.show');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $cart = $request->attributes->get('cart');
        abort_unless($cartItem->cart_id === $cart->id, 403);

        $cartItem->delete();

        return redirect()->route('cart.show')->with('status', 'Produk dihapus dari keranjang.');
    }
}
