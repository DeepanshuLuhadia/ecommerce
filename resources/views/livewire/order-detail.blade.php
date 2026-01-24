<div class="py-12">
    <div class="flex flex-wrap justify-between items-end gap-6 mb-12">
        <div>
            <nav class="flex mb-4 text-sm font-bold text-slate-400 uppercase tracking-widest">
                <a href="{{ route('order.history') }}" class="hover:text-primary-600 transition-colors">My Orders</a>
                <span class="mx-4">/</span>
                <span class="text-primary-600">Order Details</span>
            </nav>
            <h1 class="text-4xl font-black tracking-tighter mb-2">Order #{{ $order->order_number }}</h1>
            <p class="text-slate-500 font-medium">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
        </div>
        <div class="flex gap-4">
            <button wire:click="downloadInvoice" class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-6 py-3 rounded-2xl font-bold hover:bg-slate-50 dark:hover:bg-slate-700 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Download Invoice
            </button>
            @if($order->tracking_url)
                <a href="{{ $order->tracking_url }}" target="_blank" class="bg-primary-600 text-white px-8 py-3 rounded-2xl font-bold hover:bg-primary-700 transition-all shadow-xl shadow-primary-500/20">
                    Track Shipment
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Order Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Tracking Timeline -->
            <div class="premium-card p-8">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-xl font-black uppercase tracking-widest text-xs">Order Status</h2>
                    @if($shiprocketActive && $order->tracking_number)
                        <span class="bg-primary-50 dark:bg-primary-500/10 text-primary-600 px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border border-primary-100 dark:border-primary-500/20">
                            Shiprocket Tracking Active
                        </span>
                    @endif
                </div>

                @if($shiprocketActive && $trackingInfo && isset($trackingInfo['tracking_data']['shipment_track_activities']))
                    <div class="relative">
                        <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-slate-100 dark:bg-slate-800"></div>
                        <div class="space-y-10 relative">
                            @foreach($trackingInfo['tracking_data']['shipment_track_activities'] as $activity)
                                <div class="flex gap-6">
                                    <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-white z-10 shadow-lg shadow-emerald-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-black text-slate-900 dark:text-white">{{ $activity['activity'] }}</h4>
                                        <p class="text-sm text-slate-500 font-medium">{{ $activity['date'] }} - {{ $activity['location'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="relative">
                        <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-slate-100 dark:bg-slate-800"></div>
                        
                        <div class="space-y-10 relative">
                            <div class="flex gap-6">
                                <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-white z-10 shadow-lg shadow-emerald-500/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-black text-slate-900 dark:text-white">Order Confirmed</h4>
                                    <p class="text-sm text-slate-500 font-medium">{{ $order->created_at->format('M d, Y - h:i A') }}</p>
                                </div>
                            </div>

                            <div class="flex gap-6">
                                <div class="w-8 h-8 rounded-full {{ in_array($order->status, ['shipped', 'delivered']) ? 'bg-emerald-500 text-white shadow-emerald-500/20' : 'bg-slate-100 dark:bg-slate-800 text-slate-400' }} flex items-center justify-center z-10 shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.129-1.125V11.25c0-.442-.258-.838-.656-1.012l-3.96-1.74A1.125 1.125 0 0015.96 9.51V14.25M3 14.25h13.5V4.5a1.125 1.125 0 00-1.125-1.125H3.375A1.125 1.125 0 002.25 4.5v9.75c0 .621.504 1.125 1.125 1.125z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-black {{ in_array($order->status, ['shipped', 'delivered']) ? 'text-slate-900 dark:text-white' : 'text-slate-400' }}">Shipped</h4>
                                    <p class="text-sm text-slate-400 font-medium">Your order is on its way.</p>
                                </div>
                            </div>

                            <div class="flex gap-6">
                                <div class="w-8 h-8 rounded-full {{ $order->status === 'delivered' ? 'bg-emerald-500 text-white shadow-emerald-500/20' : 'bg-slate-100 dark:bg-slate-800 text-slate-400' }} flex items-center justify-center z-10 shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-black {{ $order->status === 'delivered' ? 'text-slate-900 dark:text-white' : 'text-slate-400' }}">Delivered</h4>
                                    <p class="text-sm text-slate-400 font-medium">Order has been delivered successfully.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Items -->
            <div class="premium-card overflow-hidden">
                <div class="p-8 border-b border-slate-100 dark:border-slate-800">
                    <h2 class="text-xl font-black uppercase tracking-widest text-xs">Order Items</h2>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($order->items as $item)
                        <div class="p-8 flex gap-6 items-center">
                            <div class="w-24 h-24 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 flex-shrink-0">
                                <img src="{{ $item->product->main_image ? (str_starts_with($item->product->main_image, 'http') ? $item->product->main_image : Storage::url($item->product->main_image)) : 'https://via.placeholder.com/200' }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h3 class="font-black text-lg mb-1">{{ $item->product->name }}</h3>
                                <p class="text-slate-500 font-medium text-sm">Quantity: {{ $item->quantity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-black text-lg">{{ $order->currency === 'INR' ? '₹' : '$' }}{{ number_format($item->price * $item->quantity, 2) }}</p>
                                <p class="text-slate-400 text-xs font-bold">{{ $order->currency === 'INR' ? '₹' : '$' }}{{ number_format($item->price, 2) }} each</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
            <!-- Summary -->
            <div class="premium-card p-8">
                <h2 class="text-xl font-black mb-6 uppercase tracking-widest text-xs">Order Summary</h2>
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-slate-500 font-medium">
                        <span>Subtotal</span>
                        <span class="text-slate-900 dark:text-white font-bold">{{ $order->currency === 'INR' ? '₹' : '$' }}{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500 font-medium">
                        <span>Shipping</span>
                        <span class="text-emerald-500 font-bold">Free</span>
                    </div>
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex justify-between">
                        <span class="font-black text-xl">Total</span>
                        <span class="font-black text-xl text-primary-600">{{ $order->currency === 'INR' ? '₹' : '$' }}{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800/50 p-4 rounded-2xl border border-slate-100 dark:border-slate-700">
                    <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Payment Method</p>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-primary-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75-10.5h16.5a1.5 1.5 0 011.5 1.5v10.5a1.5 1.5 0 01-1.5 1.5H3.75a1.5 1.5 0 01-1.5-1.5V4.5a1.5 1.5 0 011.5-1.5z" />
                            </svg>
                        </div>
                        <span class="font-bold text-sm">Razorpay (Paid)</span>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="premium-card p-8">
                <h2 class="text-xl font-black mb-6 uppercase tracking-widest text-xs">Shipping Address</h2>
                <div class="flex gap-4">
                    <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded-xl flex items-center justify-center flex-shrink-0 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-black mb-1">{{ $order->user->name }}</p>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">
                            {{ $order->shipping_address }}<br>
                            {{ $order->postal_code }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
