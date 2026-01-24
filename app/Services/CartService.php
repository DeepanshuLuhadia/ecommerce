<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function getCart()
    {
        return Session::get('cart', []);
    }

    public function add($productId, $quantity, $price, $currency)
    {
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $product = Product::find($productId);
            $cart[$productId] = [
                'id' => $productId,
                'name' => $product->name,
                'quantity' => $quantity,
                'price' => $price,
                'currency' => $currency,
                'image' => $product->main_image,
            ];
        }

        Session::put('cart', $cart);
    }

    public function remove($productId)
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        Session::put('cart', $cart);
    }

    public function updateQuantity($productId, $quantity)
    {
        $cart = $this->getCart();
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = max(1, $quantity);
            Session::put('cart', $cart);
        }
    }

    public function clear()
    {
        Session::forget('cart');
    }

    public function getTotal()
    {
        $cart = $this->getCart();
        return array_reduce($cart, function($total, $item) {
            return $total + ($item['price'] * $item['quantity']);
        }, 0);
    }
}
