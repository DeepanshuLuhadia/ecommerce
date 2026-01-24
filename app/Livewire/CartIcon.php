<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\CartService;
use Livewire\Attributes\On;

class CartIcon extends Component
{
    public $count = 0;

    public function mount(CartService $cartService)
    {
        $this->updateCount($cartService);
    }

    #[On('cart-updated')]
    public function updateCount(CartService $cartService)
    {
        $cart = $cartService->getCart();
        $this->count = collect($cart)->sum('quantity');
    }

    public function render()
    {
        return view('livewire.cart-icon');
    }
}
