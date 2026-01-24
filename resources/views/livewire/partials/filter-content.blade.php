                    <!-- Collections -->
                    <div>
                        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6">Collections</h3>
                        <ul class="space-y-3">
                            <li>
                                <button 
                                    wire:click="$set('category', null)"
                                    class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-sm group flex items-center justify-between {{ is_null($category) ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900 shadow-lg' : 'hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400' }}"
                                >
                                    <span>All Products</span>
                                    @if(is_null($category))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    @endif
                                </button>
                            </li>
                            @foreach($categories as $cat)
                                <li>
                                    <button 
                                        wire:click="$set('category', '{{ $cat->slug }}')"
                                        class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-sm group flex items-center justify-between {{ $category === $cat->slug ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900 shadow-lg' : 'hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400' }}"
                                    >
                                        <span>{{ $cat->name }}</span>
                                        @if($category === $cat->slug)
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                        @endif
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Price Filter -->
                    <div>
                        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6">Price Range</h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <div class="relative flex-1">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">$</span>
                                    <input type="number" wire:model.live.debounce.500ms="minPrice" placeholder="0" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl pl-8 pr-4 py-3 text-sm font-bold outline-none focus:ring-2 ring-primary-500/20 transition-all text-slate-900 dark:text-white text-left placeholder:text-slate-400">
                                </div>
                                <span class="text-slate-300 font-bold">-</span>
                                <div class="relative flex-1">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">$</span>
                                    <input type="number" wire:model.live.debounce.500ms="maxPrice" placeholder="Any" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl pl-8 pr-4 py-3 text-sm font-bold outline-none focus:ring-2 ring-primary-500/20 transition-all text-slate-900 dark:text-white text-left placeholder:text-slate-400">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Size Filter -->
                    <div>
                        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6">Sizes</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                                <label class="cursor-pointer">
                                    <input type="checkbox" wire:model.live="selectedSizes" value="{{ $size }}" class="hidden peer">
                                    <div class="px-4 py-2.5 rounded-xl border font-bold text-xs transition-all {{ in_array($size, $selectedSizes) ? 'bg-primary-600 text-white border-primary-600 shadow-lg shadow-primary-500/20' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:border-slate-300 dark:hover:border-slate-600 hover:text-slate-900 dark:hover:text-white' }} peer-checked:bg-primary-600 peer-checked:text-white peer-checked:border-primary-600 peer-checked:shadow-lg peer-checked:shadow-primary-500/20">
                                        {{ $size }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Pincode Filter -->
                    <div>
                        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6">Availability</h3>
                        <div class="relative group">
                            <input 
                                wire:model.live.debounce.500ms="filterPincode" 
                                type="text" 
                                placeholder="Enter Pincode" 
                                class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-5 py-4 pl-14 text-sm font-bold outline-none focus:ring-2 ring-primary-500/20 transition-all text-slate-900 dark:text-white placeholder-slate-400"
                            >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-slate-900 dark:group-focus-within:text-white transition-colors">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                        </div>
                        @if($filterPincode)
                            <div class="mt-3 flex items-center gap-2 text-xs font-bold {{ $isPincodeValid ? 'text-emerald-500' : 'text-rose-500' }} ml-1">
                                <span class="w-2 h-2 rounded-full {{ $isPincodeValid ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                {{ $isPincodeValid ? 'Delivery Available' : 'No Delivery Available' }}
                            </div>
                        @endif
                    </div>
