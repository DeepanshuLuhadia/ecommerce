<!DOCTYPE html>
@php
    $hasLukeProducts = \App\Models\Product::where('mode', 'luke')->exists();
    $hasBasicProducts = \App\Models\Product::where('mode', 'basic')->exists();
    $hasBothModes = $hasLukeProducts && $hasBasicProducts;
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-hidden" x-data="{ 
    darkMode: localStorage.getItem('darkMode') === 'true',
    mode: '{{ session('mode', 'basic') }}',
    showLukePopup: false,
    hasBothModes: {{ $hasBothModes ? 'true' : 'false' }},
    init() {
        if (this.hasBothModes && !localStorage.getItem('lukePopupShown')) {
            setTimeout(() => {
                this.showLukePopup = true;
            }, 2000);
        }
        document.documentElement.classList.toggle('dark', this.darkMode);
    },
    toggleDarkMode() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('darkMode', this.darkMode);
        document.documentElement.classList.toggle('dark', this.darkMode);
    },
    setMode(newMode) {
        this.mode = newMode;
        localStorage.setItem('lukePopupShown', 'true');
        this.showLukePopup = false;
        // We use a small fetch to update session without full reload if possible, 
        // but for now let's just dispatch and let Livewire handle it or reload if needed.
        $dispatch('mode-updated', { mode: newMode });
        // To ensure session is updated for non-livewire parts
        fetch('/set-mode/' + newMode);
    }
}" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>{{ config('app.name', 'AI E-commerce') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta http-equiv="Permissions-Policy" content="web-share=(self)">
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-500 selection:bg-primary-500 selection:text-white">
    
    <!-- Background Glow -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary-500/10 dark:bg-primary-500/5 blur-[120px] rounded-full"></div>
        <div class="absolute top-[20%] -right-[10%] w-[30%] h-[30%] bg-accent-500/10 dark:bg-accent-500/5 blur-[120px] rounded-full"></div>
    </div>

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 glassmorphism">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-12">
                    <a href="/" class="text-3xl font-black tracking-tighter text-gradient">
                        AI STORE
                    </a>
                </div>

                <div class="flex items-center gap-6">
                    <button @click="toggleDarkMode()" class="p-3 rounded-2xl bg-slate-100 dark:bg-slate-800 hover:scale-110 transition-all duration-300 border border-slate-200 dark:border-slate-700">
                        <template x-if="!darkMode">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                            </svg>
                        </template>
                        <template x-if="darkMode">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-yellow-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                            </svg>
                        </template>
                    </button>
                    
                    <livewire:cart-icon />
                    
<livewire:wishlist-icon />
                    
                    @auth
                        <a href="{{ route('order.history') }}" class="p-3 rounded-2xl bg-slate-100 dark:bg-slate-800 hover:scale-110 transition-all duration-300 border border-slate-200 dark:border-slate-700 relative group" title="My Orders">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                        </a>
                    @endauth
                    
                    @guest
                        <a href="/login" class="bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-8 py-3 rounded-2xl text-sm font-bold transition-all hover:scale-105 shadow-xl shadow-slate-900/10 dark:shadow-white/5">
                            Sign In
                        </a>
                    @endguest

                    @auth
                        <div class="flex items-center gap-4">
                            <div class="hidden sm:flex flex-col items-end">
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Welcome</span>
                                <a href="{{ route('order.history') }}" class="text-sm font-black hover:text-primary-600 transition-colors">{{ auth()->user()->name }}</a>
                            </div>
                            <div x-data="{ showLogoutConfirm: false }">
                                <button 
                                    @click="showLogoutConfirm = true" 
                                    type="button"
                                    class="p-3 rounded-2xl bg-rose-50 dark:bg-rose-500/10 text-rose-600 hover:bg-rose-500 hover:text-white dark:hover:bg-rose-500 transition-all duration-300 border border-rose-100 dark:border-rose-500/20 cursor-pointer hover:scale-110 active:scale-95 shadow-sm hover:shadow-rose-500/20"
                                    title="Logout"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                    </svg>
                                </button>

                                <!-- Logout Confirmation Modal -->
                                <template x-teleport="body">
                                    <div 
                                        x-show="showLogoutConfirm" 
                                        class="fixed inset-0 z-[110] flex items-center justify-center p-4"
                                        x-cloak
                                    >
                                        <!-- Backdrop -->
                                        <div 
                                            x-show="showLogoutConfirm"
                                            x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0"
                                            x-transition:enter-end="opacity-100"
                                            x-transition:leave="transition ease-in duration-200"
                                            x-transition:leave-start="opacity-100"
                                            x-transition:leave-end="opacity-0"
                                            @click="showLogoutConfirm = false"
                                            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"
                                        ></div>

                                        <!-- Modal Content -->
                                        <div 
                                            x-show="showLogoutConfirm"
                                            x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                            x-transition:leave="transition ease-in duration-200"
                                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                                            class="relative bg-white dark:bg-slate-900 w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl border border-slate-200 dark:border-slate-800"
                                        >
                                            <div class="text-center">
                                                <div class="w-20 h-20 bg-rose-50 dark:bg-rose-500/10 rounded-3xl flex items-center justify-center mx-auto mb-8 text-rose-600">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                                    </svg>
                                                </div>
                                                <h3 class="text-2xl font-black tracking-tight mb-4">Ready to leave?</h3>
                                                <p class="text-slate-500 dark:text-slate-400 mb-10 font-medium">Are you sure you want to log out of your account?</p>
                                                
                                                <div class="flex gap-4">
                                                    <button 
                                                        @click="showLogoutConfirm = false"
                                                        class="flex-1 px-8 py-4 rounded-2xl font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all"
                                                    >
                                                        Cancel
                                                    </button>
                                                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                                        @csrf
                                                        <button 
                                                            type="submit"
                                                            class="w-full px-8 py-4 rounded-2xl font-bold bg-rose-600 text-white hover:bg-rose-700 transition-all shadow-xl shadow-rose-500/20"
                                                        >
                                                            Logout
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    @endauth

                    <!-- Mode Toggle (Header) -->
                    <template x-if="hasBothModes">
                        <button 
                            @click="setMode(mode === 'basic' ? 'luke' : 'basic')" 
                            class="hidden sm:flex group relative items-center gap-2 px-6 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 hover:bg-primary-600 hover:text-white transition-all duration-500 border border-slate-200 dark:border-slate-700 overflow-hidden"
                        >
                            <div class="absolute inset-0 bg-gradient-to-r from-primary-600 to-accent-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <span class="relative z-10 text-xs font-black uppercase tracking-widest" x-text="mode === 'basic' ? 'Switch to Luke' : 'Switch to Basic'"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="relative z-10 w-4 h-4 group-hover:rotate-180 transition-transform duration-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                            </svg>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 dark:border-slate-800 py-20 mt-20 bg-white dark:bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-2">
                    <a href="/" class="text-3xl font-black tracking-tighter text-gradient mb-6 block">
                        AI STORE
                    </a>
                    <p class="text-slate-500 dark:text-slate-400 max-w-sm">
                        Experience the future of shopping with our AI-powered platform. Personalized, fast, and secure.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold mb-6">Shop</h4>
                    <ul class="space-y-4 text-slate-500 dark:text-slate-400 text-sm">
                        <li><a href="#" class="hover:text-primary-500 transition-colors">All Products</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Categories</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">New Arrivals</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-6">Support</h4>
                    <ul class="space-y-4 text-slate-500 dark:text-slate-400 text-sm">
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Shipping</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Returns</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-12 border-t border-slate-100 dark:border-slate-800 text-center">
                <p class="text-slate-500 dark:text-slate-400 text-sm">&copy; 2026 AI Store. Crafted with ❤️ for the future.</p>
            </div>
        </div>
    </footer>

    <!-- Luke Mode Popup -->
    <template x-teleport="body">
        <div 
            x-show="showLukePopup" 
            class="fixed inset-0 z-[200] flex items-center justify-center"
            x-cloak
        >
            <!-- Backdrop (Greyed out) -->
            <div 
                x-show="showLukePopup"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="showLukePopup = false; localStorage.setItem('lukePopupShown', 'true')"
                class="absolute inset-0 bg-slate-900/90 backdrop-blur-xl"
            ></div>

            <!-- Modal Content (Full Screen Style) -->
            <div 
                x-show="showLukePopup"
                x-transition:enter="transition ease-out duration-700 cubic-bezier(0.34, 1.56, 0.64, 1)"
                x-transition:enter-start="opacity-0 scale-95 translate-y-10"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white dark:bg-slate-900 w-full h-full md:h-auto md:max-w-5xl md:rounded-[3rem] overflow-hidden shadow-2xl border border-white/10 flex flex-col md:flex-row"
            >
                <!-- Image Side -->
                <div class="h-1/2 md:h-auto md:w-1/2 relative overflow-hidden group">
                    <img src="{{ asset('luke_luxury_banner.png') }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[3000ms] group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t md:bg-gradient-to-r from-black/90 via-black/40 to-transparent"></div>
                    

                    <div class="absolute bottom-12 left-12 right-12">
                        <h2 class="text-5xl md:text-7xl font-black text-white tracking-tighter leading-none mb-4">LUKE<br>COLLECTION</h2>
                        <p class="text-white/70 font-medium text-lg max-w-xs hidden md:block">Elevate your lifestyle with our most premium selection yet.</p>
                    </div>
                </div>

                <!-- Content Side -->
                <div class="flex-1 p-12 md:p-20 flex flex-col justify-center bg-white dark:bg-slate-900">
                    <div class="max-w-md mx-auto w-full">
                        <div class="mb-12">
                            <h3 class="text-3xl md:text-4xl font-black mb-6 tracking-tight">Experience Luxury</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-lg font-medium leading-relaxed">
                                We've detected that you might enjoy our **Luke Collection**. It's a curated shopping experience designed for those who appreciate the finer details.
                            </p>
                        </div>

                        <div class="space-y-6">
                            <button 
                                @click="setMode('luke')"
                                class="w-full py-6 rounded-2xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-black text-xl hover:scale-[1.02] active:scale-[0.98] transition-all shadow-2xl shadow-slate-900/20"
                            >
                                Switch to Luke Mode
                            </button>
                            <button 
                                @click="showLukePopup = false; localStorage.setItem('lukePopupShown', 'true')"
                                class="w-full py-6 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 font-bold text-lg hover:bg-slate-200 dark:hover:bg-slate-700 transition-all"
                            >
                                Keep Basic Experience
                            </button>
                        </div>
                        
                        <div class="mt-12 flex items-center gap-4 p-6 bg-slate-50 dark:bg-slate-800/50 rounded-3xl border border-slate-100 dark:border-slate-700">
                            <div class="w-12 h-12 rounded-2xl bg-primary-500/10 flex items-center justify-center text-primary-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                                </svg>
                            </div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest leading-relaxed">
                                You can always toggle between modes in the header
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Close Button (Mobile) -->
                <button 
                    @click="showLukePopup = false; localStorage.setItem('lukePopupShown', 'true')"
                    class="absolute top-8 right-8 p-4 rounded-full bg-white/10 backdrop-blur text-white md:hidden"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </template>

    @livewireScripts

    <!-- Toast Notifications -->
    <div 
        x-data="{ 
            notifications: [],
            add(e) {
                const id = Date.now();
                const data = Array.isArray(e.detail) ? e.detail[0] : e.detail;
                const notification = {
                    id: id,
                    type: data.type || 'info',
                    message: data.message || '',
                    show: false
                };
                this.notifications.push(notification);
                setTimeout(() => {
                    const index = this.notifications.findIndex(n => n.id === id);
                    if (index !== -1) this.notifications[index].show = true;
                }, 100);
                setTimeout(() => {
                    this.remove(id);
                }, 5000);
            },
            remove(id) {
                const index = this.notifications.findIndex(n => n.id === id);
                if (index !== -1) {
                    this.notifications[index].show = false;
                    setTimeout(() => {
                        this.notifications = this.notifications.filter(n => n.id !== id);
                    }, 500);
                }
            }
        }"
        @notify.window="add($event)"
        class="fixed bottom-8 right-8 z-[100] flex flex-col gap-4 max-w-md w-full pointer-events-none"
    >
        <template x-for="n in notifications" :key="n.id">
            <div 
                x-show="n.show"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="translate-y-10 opacity-0 scale-90"
                x-transition:enter-end="translate-y-0 opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="translate-y-0 opacity-100 scale-100"
                x-transition:leave-end="translate-y-10 opacity-0 scale-90"
                class="pointer-events-auto group relative overflow-hidden"
            >
                <div 
                    :class="{
                        'bg-emerald-500': n.type === 'success',
                        'bg-rose-500': n.type === 'error',
                        'bg-amber-500': n.type === 'warning',
                        'bg-blue-500': n.type === 'info'
                    }"
                    class="p-5 rounded-[2rem] shadow-2xl flex items-center gap-4 border border-white/20 backdrop-blur-xl"
                >
                    <!-- Icon -->
                    <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                        <template x-if="n.type === 'success'">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </template>
                        <template x-if="n.type === 'error'">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </template>
                    </div>

                    <!-- Content -->
                    <div class="flex-1">
                        <p class="text-white font-black text-sm tracking-tight" x-text="n.message"></p>
                    </div>

                    <!-- Close Button -->
                    <button @click="remove(n.id)" class="text-white/50 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <!-- Progress Bar -->
                <div class="absolute bottom-0 left-0 h-1 bg-white/30 w-full animate-shrink"></div>
            </div>
        </template>
    </div>

    <style>
        @keyframes shrink {
            from { width: 100%; }
            to { width: 0%; }
        }
        .animate-shrink {
            animation: shrink 5s linear forwards;
        }
    </style>
</body>
</html>
