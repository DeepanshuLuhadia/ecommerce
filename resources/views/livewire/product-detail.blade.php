<div class="space-y-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-20">
        <!-- Image Gallery -->
        <div class="space-y-6">
            <div class="premium-card aspect-[4/5] overflow-hidden relative group">
                @if($product->main_image)
                    <img src="{{ str_starts_with($product->main_image, 'http') ? $product->main_image : Storage::url($product->main_image) }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-32 h-32">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </div>
                @endif
                
            </div>
        </div>

        <!-- Product Info -->
        <div class="flex flex-col justify-center">
            <nav class="flex mb-8 text-sm font-bold text-slate-400 uppercase tracking-widest">
                <a href="/" class="hover:text-primary-600 transition-colors">Home</a>
                <span class="mx-4">/</span>
                <span class="text-primary-600">Product Details</span>
            </nav>

            @if($product->brand)
                <span class="text-xs font-black uppercase tracking-[0.4em] text-primary-600 mb-4 block">{{ $product->brand }}</span>
            @endif
            <h1 class="text-6xl font-black tracking-tighter mb-6 leading-tight text-slate-900 dark:text-white">
                {{ $product->name }}
            </h1>

            <div class="flex items-center gap-6 mb-10">
                <div class="flex flex-col">
                    @if($applicablePrice)
                        <div class="flex items-baseline gap-4">
                            <span class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter">
                                {{ $applicablePrice->currency === 'INR' ? '₹' : '$' }}{{ number_format($applicablePrice->amount, 0) }}
                            </span>
                            @if($applicablePrice->discount_percentage > 0)
                                <div class="flex flex-col">
                                    <span class="text-xl font-bold text-slate-400 line-through">
                                        {{ $applicablePrice->currency === 'INR' ? '₹' : '$' }}{{ number_format($applicablePrice->original_amount, 0) }}
                                    </span>
                                    <span class="text-sm font-black text-accent-500 uppercase tracking-widest">
                                        {{ number_format($applicablePrice->discount_percentage, 0) }}% OFF
                                    </span>
                                </div>
                            @endif
                        </div>
                        @if($applicablePrice->type === 'bulk_domestic' || $applicablePrice->type === 'bulk_foreign')
                            <span class="text-xs text-primary-600 font-black uppercase mt-2 tracking-widest">Bulk Pricing (MOQ: {{ $applicablePrice->moq }})</span>
                        @endif
                    @endif
                </div>
                <div class="h-12 w-px bg-slate-200 dark:bg-slate-800"></div>
                <div class="flex items-center gap-2">
                    <div class="flex text-yellow-400">
                        @for($i = 0; $i < 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                            </svg>
                        @endfor
                    </div>
                    <span class="text-sm font-bold text-slate-400">(4.8/5)</span>
                </div>
            </div>

            <p class="text-xl text-slate-500 dark:text-slate-400 leading-relaxed mb-12 font-medium">
                {{ $product->description }}
            </p>

            <!-- Delivery Check -->
            <div class="bg-slate-100 dark:bg-slate-900/50 rounded-[2rem] p-8 border border-slate-200 dark:border-slate-800 mb-12">
                <h3 class="font-black mb-4 uppercase tracking-widest text-xs">Check Serviceability</h3>
                <div class="flex gap-4">
                    <input 
                        wire:model="postalCode" 
                        type="text" 
                        placeholder="Enter Pincode" 
                        class="flex-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-6 py-4 text-sm font-bold outline-none focus:ring-4 ring-primary-500/10 transition-all"
                    >
                    <button 
                        wire:click="checkDelivery" 
                        class="bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-8 py-4 rounded-2xl font-bold hover:scale-105 transition-all"
                    >
                        Check
                    </button>
                </div>
                @if($deliveryStatus)
                    <div class="mt-6 flex items-center gap-3 {{ $deliveryStatus['deliverable'] ? 'text-emerald-500' : 'text-rose-500' }} font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $deliveryStatus['deliverable'] ? 'M4.5 12.75l6 6 9-13.5' : 'M6 18L18 6M6 6l12 12' }}" />
                        </svg>
                        {{ $deliveryStatus['message'] }}
                    </div>
                @endif
            </div>

            <div class="flex flex-col gap-6">
                <!-- Quantity Selector -->
                <div class="flex items-center bg-slate-100 dark:bg-slate-800 rounded-2xl p-2 border border-slate-200 dark:border-slate-700 w-fit">
                    <button wire:click="decrementQuantity" class="w-12 h-12 flex items-center justify-center hover:bg-white dark:hover:bg-slate-700 rounded-xl transition-all font-black text-xl text-slate-900 dark:text-white">-</button>
                    <input type="number" wire:model.live="quantity" class="w-16 text-center bg-transparent border-none font-black text-xl focus:ring-0 text-slate-900 dark:text-white" readonly>
                    <button wire:click="incrementQuantity" class="w-12 h-12 flex items-center justify-center hover:bg-white dark:hover:bg-slate-700 rounded-xl transition-all font-black text-xl text-slate-900 dark:text-white">+</button>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-6 w-full">
                    <button wire:click="addToCart" class="btn-primary flex-1 flex items-center justify-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
                        </svg>
                        Add to Cart
                    </button>
                    <button wire:click="buyNow" class="bg-accent-500 hover:bg-accent-600 text-white px-8 py-4 rounded-2xl font-black uppercase tracking-wider shadow-xl shadow-accent-500/30 transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-3 flex-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                        Buy Now
                    </button>
                    <button wire:click="toggleWishlist" class="p-4 rounded-2xl border-2 border-slate-200 dark:border-slate-700 text-slate-400 hover:text-accent-500 hover:border-accent-500 transition-all flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommendations -->
    @if(count($recommendations) > 0)
        <div class="pt-24 border-t border-slate-100 dark:border-slate-800">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-4xl font-black tracking-tight mb-2">Recommended for You</h2>
                    <p class="text-slate-500 font-medium">Based on your current selection.</p>
                </div>
                <a href="/" class="text-primary-600 font-bold hover:underline">View All</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                @foreach($recommendations as $rec)
                    <a href="/product/{{ $rec->slug }}" class="group">
                        <div class="premium-card aspect-square overflow-hidden mb-6 group-hover:-translate-y-2">
                            <img src="{{ $rec->main_image ? (str_starts_with($rec->main_image, 'http') ? $rec->main_image : Storage::url($rec->main_image)) : 'https://via.placeholder.com/400' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <h3 class="font-black text-lg group-hover:text-primary-600 transition-colors mb-2">{{ $rec->name }}</h3>
                        <p class="text-2xl font-black text-slate-900 dark:text-white tracking-tighter">
                            {{ $userContext['currency'] === 'INR' ? '₹' : '$' }}{{ number_format($rec->prices->where('type', 'retail_domestic')->first()->amount ?? 0, 0) }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
