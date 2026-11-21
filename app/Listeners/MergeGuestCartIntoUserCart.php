<?php

namespace App\Listeners;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;

class MergeGuestCartIntoUserCart
{
    /**
     * Merge the guest cart identified by the pre-login session ID into the user's cart.
     *
     * Laravel regenerates the session ID as part of Auth::login()/attempt() (session
     * fixation protection), so the guest session ID must be captured before that call
     * and passed in explicitly rather than read back out of the session afterwards.
     */
    public function handle(User $user, ?string $guestSessionId): void
    {
        if (! $guestSessionId) {
            return;
        }

        $guestCart = Cart::where('session_id', $guestSessionId)->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($guestCart->items as $guestItem) {
            $userItem = CartItem::where('cart_id', $userCart->id)
                ->where('product_id', $guestItem->product_id)
                ->first();

            if ($userItem) {
                $userItem->update(['quantity' => $userItem->quantity + $guestItem->quantity]);
            } else {
                CartItem::create([
                    'cart_id' => $userCart->id,
                    'product_id' => $guestItem->product_id,
                    'quantity' => $guestItem->quantity,
                    'price_snapshot' => $guestItem->price_snapshot,
                ]);
            }
        }

        $guestCart->delete();
    }
}
