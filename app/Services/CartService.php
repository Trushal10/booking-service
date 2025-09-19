<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function cartList()
    {
        $cart = collect(Session::get('cart', []));
        $data = [];
        if (! empty($cart)) {
            $serviceIds = $cart->pluck('id')->all();
            $services = Service::query()
                ->whereIn('id', $serviceIds)->get();

            foreach ($services as $key => $service) {
                $data[] = [
                    'id' => $service['id'],
                    'name' => $service['name'],
                    'slug' => $service['slug'],
                    'price' => $service['price'],
                    'image' => $service['image'] ?? null,
                ];
            }
        }

        return $data;
    }

    public function addToCart($service, $inputs)
    {
        $cartItem = [
            'id' => $service['id'],
            'quantity' => $inputs['quantity'],
            'names' => $inputs['names'] ?? null,
        ];

        $cart = Session::get('cart', []);

        if (! empty($cart[$service['id']])) {
            $cart[$service['id']]['quantity'] = $inputs['quantity'];
            if (! empty($inputs['names'])) {
                $cart[$service['id']]['names'] = $inputs['names'];
            }
        } else {
            $cart[$service['id']] = $cartItem;
        }

        Session::put('cart', $cart);

        return true;
    }

    public function isServiceInCart($serviceId)
    {
        $cartItems = $this->cartList();

        foreach ($cartItems as $item) {
            if ($item['id'] == $serviceId) {
                return true;
            }
        }

        return false;
    }

    public function removeCartItem($inputs)
    {
        $cart = Session::get('cart', []);

        if (! empty($cart[$inputs['serviceId']])) {
            unset($cart[$inputs['serviceId']]);
            Session::put('cart', $cart);

            return true;
        }

        return false;
    }
}
