<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CartService;

class ServiceController extends Controller
{
    public function __construct(public CartService $cartService) {}

    public function index()
    {
        $categories = Category::query()->where('status', 1)->get();

        return view('client.services', [
            'categories' => $categories,
        ]);
    }

    public function detail($slug)
    {
        $cart = $this->cartService->cartList();
        $category = Category::query()
            ->where('slug', $slug)
            ->with('services')
            ->first();
        if (empty($category)) {
            return view(('client.404'));
        }

        return view('client.service_detail', [
            'category' => $category,
            'cart' => $cart,
        ]);
    }
}
