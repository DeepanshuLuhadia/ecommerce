<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\LocationService;
use App\Services\PricingService;
use App\Services\DeliveryService;
use Livewire\Component;

class ProductDetail extends Component
{
    public $product;
    public $quantity = 1;
    public $postalCode = '';
    public $deliveryStatus = null;
    public $userContext = [];
    public $applicablePrice = null;
    public $recommendations = [];

    public function mount($slug, LocationService $locationService, PricingService $pricingService, \App\Services\AIService $aiService)
    {
        $this->product = Product::where('slug', $slug)->with(['prices', 'categories'])->firstOrFail();
        $this->userContext = $locationService->detectCountry();
        $this->updatePrice($pricingService);
        $this->recommendations = $aiService->getRecommendations($this->product->id);
    }

    public function updatedQuantity($value, PricingService $pricingService)
    {
        $this->updatePrice($pricingService);
    }

    public function checkDelivery(DeliveryService $deliveryService)
    {
        if (empty($this->postalCode)) {
            $this->deliveryStatus = null;
            return;
        }

        $this->deliveryStatus = $deliveryService->validatePostalCode($this->postalCode);
    }

    public function incrementQuantity(PricingService $pricingService)
    {
        $this->quantity++;
        $this->updatePrice($pricingService);
    }

    public function decrementQuantity(PricingService $pricingService)
    {
        if ($this->quantity > 1) {
            $this->quantity--;
            $this->updatePrice($pricingService);
        }
    }

    protected function updatePrice(PricingService $pricingService)
    {
        $this->applicablePrice = $pricingService->getApplicablePrice(
            $this->product,
            auth()->check() ? auth()->user()->type : 'domestic_retail',
            $this->userContext['country_code'],
            $this->quantity
        );
    }

    public function addToCart(\App\Services\CartService $cartService)
    {
        if ($this->deliveryStatus && !$this->deliveryStatus['deliverable']) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Delivery not available for this postal code.']);
            return;
        }

        if (!$this->applicablePrice) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Pricing not available.']);
            return;
        }

        $cartService->add(
            $this->product->id,
            $this->quantity,
            $this->applicablePrice->amount,
            $this->applicablePrice->currency
        );

        $this->dispatch('notify', ['type' => 'success', 'message' => 'Product added to cart!']);
        $this->dispatch('cart-updated');
    }

    public function toggleWishlist()
    {
        if (!auth()->check()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Please login to add items to wishlist.']);
            return;
        }

        $wishlist = \App\Models\Wishlist::where('user_id', auth()->id())
            ->where('product_id', $this->product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $this->dispatch('notify', ['type' => 'info', 'message' => 'Removed from wishlist.']);
        } else {
            \App\Models\Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $this->product->id
            ]);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Added to wishlist!']);
        }
    }

    public function buyNow(\App\Services\CartService $cartService)
    {
        if (!auth()->check()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Please login to continue.']);
            return redirect()->route('login');
        }

        if ($this->deliveryStatus && !$this->deliveryStatus['deliverable']) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Delivery not available for this postal code.']);
            return;
        }

        if (!$this->applicablePrice) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Pricing not available.']);
            return;
        }

        // Clear cart and add only this product
        $cartService->clear();
        $cartService->add(
            $this->product->id,
            $this->quantity,
            $this->applicablePrice->amount,
            $this->applicablePrice->currency
        );

        // Redirect to checkout
        return redirect()->route('checkout');
    }

    public function render()
    {
        return view('livewire.product-detail');
    }
}
