<?php

namespace App\Http\Middleware;

use App\Models\Cart;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ResolveCart
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cart = $request->user()
            ? Cart::firstOrCreate(['user_id' => $request->user()->id])
            : Cart::firstOrCreate(['session_id' => $request->session()->getId()]);

        View::share('activeCart', $cart);
        $request->attributes->set('cart', $cart);

        return $next($request);
    }
}
