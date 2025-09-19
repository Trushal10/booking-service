<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\AddToCartRequest;
use App\Models\Service;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(public CartService $cartService) {}

    public function cartList()
    {
        $data = $this->cartService->cartList();

        return response()->json(['cart' => $data], 200);
    }

    public function addToCart(AddToCartRequest $request)
    {
        $inputs = $request->validated();

        $service = Service::query()->find($inputs['serviceId']);

        if ($this->cartService->isServiceInCart($service->id)) {
            $cart = $this->cartService->cartList();

            return response()->json(['info' => true, 'message' => 'Service already exists in your cart.'], 200);
        }

        if (! empty($service)) {
            $data = $this->cartService->addToCart($service, $inputs);
            $cart = $this->cartService->cartList();

            return response()->json(['success' => true, 'cart' => $cart, 'message' => 'Service added!'], 200);
        }

        return response()->json(['error' => 'Service not found'], 404);
    }

    public function removeCartItem(Request $request)
    {
        $inputs = $request->validate([
            'serviceId' => ['required', 'numeric', 'min:1'],
        ]);

        $result = $this->cartService->removeCartItem($inputs);
        if ($result) {
            $carts = $this->cartService->cartList();

            return response()->json(['success' => true, 'message' => 'Item removed successfully', 'carts' => $carts], 200);
        }

        return response()->json(['error' => 'Cart item not found'], 404);
    }

    public function count()
    {
        $cartItems = session('cart', []);
        $cartCount = collect($cartItems)->sum('quantity');

        return response()->json(['count' => $cartCount]);
    }
}
