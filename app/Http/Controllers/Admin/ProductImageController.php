<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $path = $request->file('image')->store('products', 'public');

        $product->images()->create([
            'path' => $path,
            'is_primary' => $product->images()->doesntExist(),
            'sort_order' => $product->images()->count(),
        ]);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Gambar berhasil diunggah.');
    }

    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->path);

        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $product->images()->orderBy('sort_order')->first()?->update(['is_primary' => true]);
        }

        return redirect()->route('admin.products.edit', $product)->with('status', 'Gambar berhasil dihapus.');
    }

    public function setPrimary(Product $product, ProductImage $image): RedirectResponse
    {
        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Gambar utama diperbarui.');
    }
}
