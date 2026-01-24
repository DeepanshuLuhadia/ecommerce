<div class="py-12">
    <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

    @if(count($cartItems) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Items List -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $id => $item)
                    <div class="premium-card p-6 flex gap-6 items-center">
                        <div class="w-24 h-24 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 flex-shrink-0">
                            @if($item['image'])
                                <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : Storage::url($item['image']) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-8 h-8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ $item['name'] }}</h3>
                            <div class="flex items-center gap-4 mt-2">
                                <div class="flex items-center bg-slate-100 dark:bg-slate-800 rounded-lg p-1 border border-slate-200 dark:border-slate-700">
                                    <button wire:click="decrementQuantity({{ $id }})" class="w-8 h-8 flex items-center justify-center hover:bg-white dark:hover:bg-slate-700 rounded-md transition-all font-bold text-lg">-</button>
                                    <span class="w-10 text-center font-bold">{{ $item['quantity'] }}</span>
                                    <button wire:click="incrementQuantity({{ $id }})" class="w-8 h-8 flex items-center justify-center hover:bg-white dark:hover:bg-slate-700 rounded-md transition-all font-bold text-lg">+</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-right">
                            <p class="font-bold text-lg">{{ $item['currency'] === 'INR' ? '₹' : '$' }}{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                            <button wire:click="removeItem({{ $id }})" class="text-red-500 hover:text-red-600 text-sm font-medium mt-2">Remove</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="premium-card p-8 sticky top-24">
                    <h2 class="text-xl font-bold mb-6">Order Summary</h2>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-slate-600 dark:text-slate-400">
                            <span>Subtotal</span>
                            <span>{{ reset($cartItems)['currency'] === 'INR' ? '₹' : '$' }}{{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600 dark:text-slate-400">
                            <span>Shipping</span>
                            <span class="text-green-600 font-medium">Calculated at checkout</span>
                        </div>
                        <div class="border-t border-slate-100 dark:border-slate-800 pt-4 flex justify-between font-bold text-xl">
                            <span>Total</span>
                            <span>{{ reset($cartItems)['currency'] === 'INR' ? '₹' : '$' }}{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    
                    <a href="/checkout" class="block w-full bg-primary-600 hover:bg-primary-700 text-white text-center py-4 rounded-2xl font-bold shadow-xl shadow-primary-500/20 transition-all">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-20 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800">
            <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-slate-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold mb-2">Your cart is empty</h2>
            <p class="text-slate-500 mb-8">Looks like you haven't added anything to your cart yet.</p>
            <a href="/" class="inline-block bg-primary-600 text-white px-8 py-3 rounded-full font-bold hover:bg-primary-700 transition-colors">
                Start Shopping
            </a>
        </div>
    @endif
</div>
