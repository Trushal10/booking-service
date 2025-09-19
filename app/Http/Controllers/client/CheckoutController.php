<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(public CartService $cartService) {}

    public function index()
    {
        $carts = $this->cartService->cartList();
        $addresses = Auth::guard('web')->check()
            ? UserAddress::where('user_id', Auth::guard('web')->user()->id)->get()
            : collect();

        return view('client.checkout', [
            'carts' => $carts,
            'addresses' => $addresses,
        ]);
    }
}
