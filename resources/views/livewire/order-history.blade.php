<div class="py-12">
    <div class="flex justify-between items-center mb-12">
        <div>
            <h1 class="text-4xl font-black tracking-tighter mb-2">My Orders</h1>
            <p class="text-slate-500 font-medium">Track and manage your recent purchases.</p>
        </div>
    </div>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="premium-card overflow-hidden group">
                    <div class="p-8">
                        <div class="flex flex-wrap justify-between items-center gap-6 mb-8">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-2xl flex items-center justify-center text-primary-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-1">Order Number</p>
                                    <h3 class="text-xl font-black tracking-tight">#{{ $order->order_number }}</h3>
                                </div>
                            </div>

                            <div class="flex gap-12">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-1">Date Placed</p>
                                    <p class="font-bold">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-1">Total Amount</p>
                                    <p class="font-black text-xl">{{ $order->currency === 'INR' ? '₹' : '$' }}{{ number_format($order->total_amount, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-1">Status</p>
                                    <span class="inline-flex items-center px-4 py-1 rounded-full text-xs font-black uppercase tracking-widest 
                                        {{ $order->status === 'confirmed' ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/10' : '' }}
                                        {{ $order->status === 'pending' ? 'bg-amber-100 text-amber-600 dark:bg-amber-500/10' : '' }}
                                        {{ $order->status === 'shipped' ? 'bg-blue-100 text-blue-600 dark:bg-blue-500/10' : '' }}
                                        {{ $order->status === 'delivered' ? 'bg-primary-100 text-primary-600 dark:bg-primary-500/10' : '' }}
                                    ">
                                        {{ $order->status }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-4">
                                @if($shiprocketActive && $order->tracking_number)
                                    <a href="{{ route('order.detail', $order->order_number) }}" class="bg-primary-600 text-white px-8 py-4 rounded-2xl font-bold hover:scale-105 transition-all shadow-lg shadow-primary-500/20 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                        </svg>
                                        Track Order
                                    </a>
                                @endif
                                <a href="{{ route('order.detail', $order->order_number) }}" class="bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-8 py-4 rounded-2xl font-bold hover:scale-105 transition-all shadow-lg shadow-slate-900/10 dark:shadow-white/5">
                                    View Details
                                </a>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-8 border-t border-slate-100 dark:border-slate-800">
                            <div class="flex -space-x-4">
                                @foreach($order->items->take(4) as $item)
                                    <div class="w-12 h-12 rounded-xl border-4 border-white dark:border-slate-900 bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                        <img src="{{ $item->product->main_image ? (str_starts_with($item->product->main_image, 'http') ? $item->product->main_image : Storage::url($item->product->main_image)) : 'https://via.placeholder.com/100' }}" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                                @if($order->items->count() > 4)
                                    <div class="w-12 h-12 rounded-xl border-4 border-white dark:border-slate-900 bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-xs font-bold">
                                        +{{ $order->items->count() - 4 }}
                                    </div>
                                @endif
                            </div>
                            <p class="text-sm text-slate-500 font-medium">
                                {{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }} in this order.
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-20 bg-white dark:bg-slate-900 rounded-[3rem] border border-slate-200 dark:border-slate-800">
            <div class="w-24 h-24 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-12 h-12 text-slate-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
            </div>
            <h2 class="text-3xl font-black tracking-tight mb-4">No orders yet</h2>
            <p class="text-slate-500 mb-10 max-w-md mx-auto">You haven't placed any orders yet. Start shopping to see your order history here!</p>
            <a href="/" class="inline-block bg-primary-600 text-white px-12 py-4 rounded-2xl font-bold hover:bg-primary-700 transition-all shadow-xl shadow-primary-500/20">
                Start Shopping
            </a>
        </div>
    @endif
</div>
