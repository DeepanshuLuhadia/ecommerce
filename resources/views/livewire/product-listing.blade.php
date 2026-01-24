<div x-data="{ currentMode: @entangle('mode') }">
    <div class="flex flex-col lg:flex-row gap-12" x-data="{ showFilters: false }">
        <!-- Mobile Filter Toggle -->
        <div class="lg:hidden flex items-center justify-between bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <span class="font-black uppercase tracking-widest text-xs">Filters</span>
            <button @click="showFilters = !showFilters" class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0m-9.75 0h9.75" />
                </svg>
            </button>
        </div>

        <!-- Mobile Filter Drawer -->
        <div 
            class="fixed inset-0 z-50 lg:hidden"
            :class="{ 'hidden': !showFilters, 'block': showFilters }"
            x-cloak
        >
            <!-- Mobile Backdrop -->
            <div 
                class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"
                @click="showFilters = false"
                x-show="showFilters"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
            ></div>

            <!-- Filter Content -->
            <aside 
                class="absolute inset-y-0 left-0 w-3/4 max-w-xs bg-white dark:bg-slate-900 p-6 shadow-2xl overflow-y-auto"
                x-show="showFilters"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
            >
                <div class="flex items-center justify-between mb-8">
                    <span class="text-xl font-black tracking-tight text-slate-900 dark:text-white">Filters</span>
                    <button @click="showFilters = false" class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-10 pb-20">
                    <!-- Reusable Filter Logic -->
                    @include('livewire.partials.filter-content')
                </div>
            </aside>
        </div>

        <!-- Desktop Sidebar -->
        <aside class="hidden lg:block w-full lg:w-[30%] space-y-10 shrink-0">
             @include('livewire.partials.filter-content')
        </aside>

        <!-- Product Grid -->
        <div class="flex-1">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 mb-12">
                <div>
                    <h2 class="text-4xl font-black tracking-tight mb-2">
                        {{ $category ? ucfirst(str_replace('-', ' ', $category)) : 'New Arrivals' }}
                    </h2>
                    <p class="text-slate-500 font-medium">Discover our curated selection of premium products.</p>
                </div>
                
                <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">

                    <div class="relative flex-1 sm:w-80">
                        <input 
                            wire:model.live.debounce.300ms="search" 
                            type="text" 
                            placeholder="Search products..." 
                            class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl px-6 py-4 pl-14 text-sm focus:ring-4 ring-primary-500/10 outline-none transition-all shadow-sm"
                        >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 absolute left-5 top-1/2 -translate-y-1/2 text-slate-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-10">
                @foreach($products as $product)
                    <a href="/product/{{ $product->slug }}" class="premium-card group block relative overflow-hidden">
                        <!-- Image Container -->
                        <div class="aspect-[4/5] overflow-hidden bg-slate-50 dark:bg-slate-800/50 relative m-4 rounded-[1.5rem]">
                            @if($product->main_image)
                                <img src="{{ str_starts_with($product->main_image, 'http') ? $product->main_image : Storage::url($product->main_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300 dark:text-slate-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-24 h-24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                </div>
                            @endif
                            
                            @if($product->applicablePrice && $product->applicablePrice->discount_percentage > 0)
                                <div class="absolute top-6 right-6">
                                    <span class="bg-accent-500 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-accent-500/30">
                                        {{ number_format($product->applicablePrice->discount_percentage, 0) }}% OFF
                                    </span>
                                </div>
                            @endif

                            <!-- Wishlist Button (Floating) -->
                            <div class="absolute top-6 left-6 z-10">
                                <button 
                                    wire:click.prevent="toggleWishlist({{ $product->id }})"
                                    class="w-12 h-12 rounded-2xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-400 hover:text-accent-500 transition-colors shadow-xl"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 {{ in_array($product->id, $wishlistProductIds) ? 'text-red-500 fill-current' : '' }}">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-8 pt-4 group-hover:opacity-0 transition-opacity duration-300">
                            <div class="mb-3">
                                @if($product->brand)
                                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-1 block">{{ $product->brand }}</span>
                                @endif
                                <h3 class="font-black text-xl group-hover:text-primary-600 transition-colors leading-tight">
                                    {{ $product->name }}
                                </h3>
                            </div>
                            <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-2 mb-4 font-medium">
                                {{ $product->short_description }}
                            </p>

                            <div class="mb-6">
                                <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Sizes: S, M, L, XL</span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex flex-col">
                                    @if($product->applicablePrice)
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-3xl font-black text-slate-900 dark:text-white tracking-tighter">
                                                {{ $product->applicablePrice->currency === 'INR' ? '₹' : '$' }}{{ number_format($product->applicablePrice->amount, 0) }}
                                            </span>
                                            @if($product->applicablePrice->discount_percentage > 0)
                                                <span class="text-sm font-bold text-slate-400 line-through">
                                                    {{ $product->applicablePrice->currency === 'INR' ? '₹' : '$' }}{{ number_format($product->applicablePrice->original_amount, 0) }}
                                                </span>
                                            @endif
                                        </div>
                                        @if($product->applicablePrice->type === 'bulk_domestic' || $product->applicablePrice->type === 'bulk_foreign')
                                            <span class="text-[10px] text-primary-600 font-black uppercase mt-1 tracking-wider">Bulk (MOQ: {{ $product->applicablePrice->moq }})</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400 italic text-sm">Price not available</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Infinite Scroll Trigger -->
            <div x-intersect="$wire.loadMore()" class="h-20 flex items-center justify-center mt-12">
                <div wire:loading class="flex items-center gap-2 text-primary-600 font-bold">
                    <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading more products...
                </div>
            </div>
        </div>
    </div>
</div>
