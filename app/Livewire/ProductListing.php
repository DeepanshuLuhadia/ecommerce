<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Category;
use App\Services\LocationService;
use App\Services\PricingService;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class ProductListing extends Component
{
    use WithPagination;

    #[Url]
    public $category = null;
    
    public $mode = 'basic';
    public $userContext = [];
    
    #[Url]
    public $search = '';

    #[Url]
    public $selectedSizes = [];

    // Filters
    public $minPrice = null;
    public $maxPrice = null;
    public $filterPincode = '';
    public $isPincodeValid = false;

    public $perPage = 6;

    public function updatedFilterPincode()
    {
        if (empty($this->filterPincode)) {
            $this->isPincodeValid = false;
            return;
        }

        $this->isPincodeValid = \App\Models\PostalCode::where('code', $this->filterPincode)
            ->where('status', 'active')
            ->exists();
    }

    public function loadMore()
    {
        $this->perPage += 6;
    }

    public function addToCart($productId, PricingService $pricingService, \App\Services\CartService $cartService)
    {
        $product = Product::find($productId);
        $price = $pricingService->getApplicablePrice(
            $product, 
            'domestic_retail', 
            $this->userContext['country_code']
        );

        if ($price) {
            $cartService->add($productId, 1, $price->amount, $price->currency);
            $this->dispatch('cart-updated');
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Added to cart!']);
        }
    }

    public function toggleWishlist($productId)
    {
        if (!auth()->check()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Please login to add items to wishlist.']);
            return;
        }

        $wishlist = \App\Models\Wishlist::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $this->dispatch('notify', ['type' => 'info', 'message' => 'Removed from wishlist.']);
        } else {
            \App\Models\Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $productId
            ]);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Added to wishlist!']);
        }
        $this->dispatch('wishlist-updated');
    }

    public function mount(LocationService $locationService)
    {
        $this->userContext = $locationService->detectCountry();
        $this->mode = session('mode', 'basic');
    }

    #[On('mode-updated')]
    public function setMode($mode)
    {
        $this->mode = $mode;
        session(['mode' => $mode]);
        $this->resetPage();
    }

    public function render(PricingService $pricingService)
    {
        $query = Product::query()
            ->where('is_active', true)
            ->select(['id', 'name', 'slug', 'description', 'short_description', 'main_image', 'brand', 'mode', 'created_at']);

        // Filter by Mode only if both modes are present in the system
        $hasLuke = Product::where('mode', 'luke')->exists();
        $hasBasic = Product::where('mode', 'basic')->exists();

        if ($hasLuke && $hasBasic) {
            if ($this->mode === 'basic') {
                $query->whereIn('mode', ['basic', 'both']);
            } elseif ($this->mode === 'luke') {
                $query->whereIn('mode', ['luke', 'both']);
            }
        }

        // Filter by Category
        if ($this->category) {
            $query->whereHas('categories', function($q) {
                $q->where('slug', $this->category);
            });
        }

        // Filter by Search
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('description', 'like', "%{$this->search}%");
            });
        }

        // Filter by Price
        if ($this->minPrice) {
            $query->whereHas('prices', function($q) {
                $q->where('amount', '>=', $this->minPrice);
            });
        }
        if ($this->maxPrice) {
            $query->whereHas('prices', function($q) {
                $q->where('amount', '<=', $this->maxPrice);
            });
        }

        // Filter by Sizes
        if (!empty($this->selectedSizes)) {
            $query->where(function($q) {
                 foreach ($this->selectedSizes as $size) {
                     $q->orWhereJsonContains('sizes', $size);
                 }
            });
        }

        // Filter by Pincode (Global Availability)
        if ($this->filterPincode && !$this->isPincodeValid) {
            // If pincode is entered but invalid/inactive, show no products
            $query->whereRaw('1 = 0');
        }

        // Eager load relationships to reduce N+1 queries
        $products = $query
            ->with(['categories:id,name,slug', 'prices'])
            ->take($this->perPage)
            ->get();

        // Attach applicable price to each product
        $products->each(function($product) use ($pricingService) {
            $product->applicablePrice = $pricingService->getApplicablePrice(
                $product, 
                'domestic_retail', // Default for browsing
                $this->userContext['country_code']
            );
        });

        $wishlistProductIds = [];
        if (auth()->check()) {
            $wishlistProductIds = \App\Models\Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray();
        }

        return view('livewire.product-listing', [
            'products' => $products,
            'categories' => Category::where('is_active', true)->whereNull('parent_id')->get(),
            'wishlistProductIds' => $wishlistProductIds,
        ]);
    }
}
