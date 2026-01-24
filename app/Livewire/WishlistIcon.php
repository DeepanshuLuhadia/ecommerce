<?php

namespace App\Livewire;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;
use Livewire\Attributes\On;

class WishlistIcon extends Component
{
    public $count = 0;

    public function mount()
    {
        $this->updateCount();
    }

    #[On('wishlist-updated')]
    public function updateCount() 
    {
        if (Auth::check()) {
            $this->count = Wishlist::where('user_id', Auth::id())->count();
        } else {
            $this->count = 0;
        }
    }

    public function render()
    {
        return view('livewire.wishlist-icon');
    }
}
