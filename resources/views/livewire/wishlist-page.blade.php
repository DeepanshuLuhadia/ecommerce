<div class="py-12">
    <div class="mb-12">
        <h1 class="text-5xl font-black tracking-tighter mb-4">My Wishlist</h1>
        <p class="text-slate-500 font-medium">Your curated collection of favorite items.</p>
    </div>

    @if($wishlistItems->isEmpty())
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] p-20 text-center border border-slate-200 dark:border-slate-800 shadow-xl">
            <div class="w-24 h-24 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-slate-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
            </div>
            <h2 class="text-2xl font-black mb-4">Your wishlist is empty</h2>
            <p class="text-slate-500 mb-10 max-w-md mx-auto">Explore our collections and add items you love to your wishlist for later.</p>
            <a href="{{ route('home') }}" class="btn-primary inline-flex items-center gap-3">
                Start Shopping
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
            @foreach($wishlistItems as $item)
                <div class="premium-card group relative overflow-hidden">
                    <button 
                        wire:click="removeFromWishlist({{ $item->id }})"
                        class="absolute top-6 right-6 z-10 w-10 h-10 rounded-xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border border-slate-200 dark:border-slate-800 flex items-center justify-center text-rose-500 hover:bg-rose-500 hover:text-white transition-all shadow-lg"
                        title="Remove from Wishlist"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <a href="/product/{{ $item->product->slug }}" class="block">
                        <div class="aspect-[4/5] overflow-hidden bg-slate-50 dark:bg-slate-800/50 relative m-4 rounded-[1.5rem]">
                            @if($item->product->main_image)
                                <img src="{{ str_starts_with($item->product->main_image, 'http') ? $item->product->main_image : Storage::url($item->product->main_image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-16 h-16">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="p-8 pt-4">
                            <h3 class="font-black text-xl mb-2 group-hover:text-primary-600 transition-colors">{{ $item->product->name }}</h3>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-black text-slate-900 dark:text-white tracking-tighter">
                                    {{ $item->product->prices->where('type', 'retail_domestic')->first()->currency === 'INR' ? '₹' : '$' }}{{ number_format($item->product->prices->where('type', 'retail_domestic')->first()->amount ?? 0, 0) }}
                                </span>
                                <span class="text-xs font-bold text-primary-600 uppercase tracking-widest">View Details</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
