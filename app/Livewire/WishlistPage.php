<?php

namespace App\Livewire;

use App\Models\Wishlist;
use Livewire\Component;

class WishlistPage extends Component
{
    public function removeFromWishlist($wishlistId)
    {
        $wishlist = Wishlist::where('user_id', auth()->id())->find($wishlistId);
        if ($wishlist) {
            $wishlist->delete();
            $this->dispatch('notify', ['type' => 'info', 'message' => 'Removed from wishlist.']);
        }
    }

    public function render()
    {
        $wishlistItems = Wishlist::where('user_id', auth()->id())
            ->with(['product.prices'])
            ->get();

        return view('livewire.wishlist-page', [
            'wishlistItems' => $wishlistItems
        ]);
    }
}
