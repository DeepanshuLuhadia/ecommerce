<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class CartPage extends Component
{
    public $cartItems = [];
    public $total = 0;

    public function mount(CartService $cartService)
    {
        $this->loadCart($cartService);
    }

    public function removeItem($productId, CartService $cartService)
    {
        $cartService->remove($productId);
        $this->loadCart($cartService);
        $this->dispatch('cart-updated');
        $this->dispatch('notify', ['type' => 'info', 'message' => 'Item removed from cart.']);
    }

    public function incrementQuantity($productId, CartService $cartService)
    {
        $cart = $cartService->getCart();
        if (isset($cart[$productId])) {
            $cartService->updateQuantity($productId, $cart[$productId]['quantity'] + 1);
            $this->loadCart($cartService);
            $this->dispatch('cart-updated');
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Quantity updated!']);
        }
    }

    public function decrementQuantity($productId, CartService $cartService)
    {
        $cart = $cartService->getCart();
        if (isset($cart[$productId]) && $cart[$productId]['quantity'] > 1) {
            $cartService->updateQuantity($productId, $cart[$productId]['quantity'] - 1);
            $this->loadCart($cartService);
            $this->dispatch('cart-updated');
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Quantity updated!']);
        }
    }

    protected function loadCart(CartService $cartService)
    {
        $this->cartItems = $cartService->getCart();
        $this->total = $cartService->getTotal();
    }

    public function render()
    {
        return view('livewire.cart-page');
    }
}
