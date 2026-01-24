<div class="py-12" x-data="{ 
    initiateRazorpay(data) {
        console.log('Razorpay Data from Event:', data);
        const keyFromConfig = '{{ \App\Services\RazorpayService::getKey() }}';
        console.log('Razorpay Key from Config:', keyFromConfig);
        
        const options = {
            key: keyFromConfig || data.key,
            amount: data.amount,
            currency: data.currency,
            name: data.name,
            description: data.description,
            order_id: data.order_id,
            prefill: data.prefill,
            handler: function (response) {
                @this.call('handlePaymentSuccess', response);
            },
            modal: {
                ondismiss: function() {
                    console.log('Payment cancelled');
                }
            }
        };
        console.log('Final Razorpay Options:', options);
        const rzp = new Razorpay(options);
        rzp.open();
    }
}" x-on:initiate-payment.window="initiateRazorpay($event.detail)">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Checkout Form -->
        <div class="lg:col-span-2 space-y-8">
            <div class="premium-card p-8">
                <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <span class="w-8 h-8 bg-primary-100 dark:bg-primary-900/30 text-primary-600 rounded-full flex items-center justify-center text-sm">1</span>
                    Shipping Information
                </h2>
                
                @if(count($userAddresses) > 0)
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Select Saved Address</label>
                        <select wire:model.live="selectedAddressId" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 ring-primary-500 outline-none transition-all">
                            <option value="">-- Enter New Address --</option>
                            @foreach($userAddresses as $addr)
                                <option value="{{ $addr->id }}">
                                    {{ $addr->name }} - {{ $addr->formatted_address }}
                                    @if($addr->is_default) (Default) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="border-t border-slate-200 dark:border-slate-700 my-6"></div>
                @endif
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Full Name</label>
                        <input wire:model="name" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 ring-primary-500 outline-none transition-all">
                        @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email Address</label>
                        <input wire:model="email" type="email" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 ring-primary-500 outline-none transition-all">
                        @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Mobile Number</label>
                        <input wire:model="mobile" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 ring-primary-500 outline-none transition-all">
                        @error('mobile') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Shipping Address</label>
                        <textarea wire:model="address" rows="3" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 ring-primary-500 outline-none transition-all"></textarea>
                        @error('address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Postal Code</label>
                        <input wire:model.live.debounce.500ms="postalCode" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 ring-primary-500 outline-none transition-all">
                        @error('postalCode') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        @if($deliveryError)
                            <div class="mt-2 text-rose-500 text-sm font-bold flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                {{ $deliveryError }}
                            </div>
                        @endif
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">City</label>
                        <input wire:model="city" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 ring-primary-500 outline-none transition-all">
                    </div>

                    @if(!$selectedAddressId)
                        <div class="md:col-span-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input wire:model="saveAddress" type="checkbox" class="w-5 h-5 text-primary-600 bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-600 rounded focus:ring-2 focus:ring-primary-500">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Save this address for future orders</span>
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="premium-card p-8">
                <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <span class="w-8 h-8 bg-primary-100 dark:bg-primary-900/30 text-primary-600 rounded-full flex items-center justify-center text-sm">2</span>
                    Payment Method
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="relative flex items-center p-4 border-2 border-primary-600 bg-primary-50/50 dark:bg-primary-900/10 rounded-2xl cursor-pointer">
                        <input type="radio" name="payment" value="razorpay" checked class="sr-only">
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 border-2 border-primary-600 rounded-full flex items-center justify-center">
                                <div class="w-3 h-3 bg-primary-600 rounded-full"></div>
                            </div>
                            <div>
                                <p class="font-bold">Razorpay</p>
                                <p class="text-xs text-slate-500">Cards, UPI, Netbanking</p>
                            </div>
                        </div>
                        <img src="https://razorpay.com/assets/razorpay-glyph.svg" class="ml-auto w-8 h-8">
                    </label>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="premium-card p-8 sticky top-24">
                <h2 class="text-xl font-bold mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6">
                    @foreach($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            <span class="font-medium">{{ $item['currency'] === 'INR' ? '₹' : '$' }}{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-4 mb-8 pt-6 border-t border-slate-100 dark:border-slate-800">
                    <div class="flex justify-between text-slate-600 dark:text-slate-400">
                        <span>Subtotal</span>
                        <span>{{ reset($cartItems)['currency'] === 'INR' ? '₹' : '$' }}{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600 dark:text-slate-400">
                        <span>Shipping</span>
                        <span class="text-green-600 font-medium">Free</span>
                    </div>
                    <div class="border-t border-slate-100 dark:border-slate-800 pt-4 flex justify-between font-bold text-xl">
                        <span>Total</span>
                        <span>{{ reset($cartItems)['currency'] === 'INR' ? '₹' : '$' }}{{ number_format($total, 2) }}</span>
                    </div>
                </div>
                
                <button 
                    wire:click="processPayment" 
                    class="w-full bg-primary-600 hover:bg-primary-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white py-4 rounded-2xl font-bold shadow-xl shadow-primary-500/20 transition-all"
                    @if($deliveryError) disabled @endif
                >
                    Pay Now
                </button>
            </div>
        </div>
    </div>
    
    <!-- Razorpay Script -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</div>
