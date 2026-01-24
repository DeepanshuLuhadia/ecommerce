<div class="min-h-[70vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-1/4 -left-20 w-64 h-64 bg-primary-500/10 blur-[100px] rounded-full"></div>
    <div class="absolute bottom-1/4 -right-20 w-64 h-64 bg-accent-500/10 blur-[100px] rounded-full"></div>

    <div class="max-w-md w-full space-y-8 premium-card p-10 relative z-10">
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-primary-500/10 text-primary-600 mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                </svg>
            </div>
            <h2 class="text-4xl font-black tracking-tighter text-slate-900 dark:text-white mb-2">
                {{ $showOtpForm ? 'Verify OTP' : 'Welcome Back' }}
            </h2>
            <p class="text-slate-500 dark:text-slate-400 font-medium">
                {{ $showOtpForm ? 'We\'ve sent a code to ' . $mobile : 'Sign in with your mobile number' }}
            </p>
        </div>

        @if (!$showOtpForm)
            <form wire:submit.prevent="generateOtp" class="mt-10 space-y-6">
                <div class="space-y-2">
                    <label for="mobile" class="text-xs font-black uppercase tracking-widest text-slate-400 ml-4">Mobile Number</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-500 transition-colors">
                            <span class="font-bold text-sm">+91</span>
                        </div>
                        <input 
                            wire:model="mobile" 
                            id="mobile" 
                            name="mobile" 
                            type="tel" 
                            required 
                            class="block w-full pl-16 pr-6 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white font-bold focus:outline-none focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all" 
                            placeholder="9876543210"
                        >
                    </div>
                    @error('mobile') <span class="text-rose-500 text-xs font-bold ml-4">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full flex justify-center py-4 px-6 border border-transparent text-sm font-black rounded-2xl text-white bg-slate-900 dark:bg-white dark:text-slate-900 hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-slate-900/10 dark:shadow-white/5">
                    Send Verification Code
                </button>
            </form>
        @else
            <form wire:submit.prevent="verifyOtp" class="mt-10 space-y-6">
                <div class="space-y-2">
                    <label for="otp" class="text-xs font-black uppercase tracking-widest text-slate-400 ml-4">Verification Code</label>
                    <input 
                        wire:model="otp" 
                        id="otp" 
                        name="otp" 
                        type="text" 
                        required 
                        maxlength="4"
                        class="block w-full px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white font-black text-2xl text-center tracking-[1em] focus:outline-none focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all" 
                        placeholder="0000"
                    >
                    @error('otp') <span class="text-rose-500 text-xs font-bold ml-4">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-center">
                    <button type="button" wire:click="$set('showOtpForm', false)" class="text-sm font-bold text-primary-600 hover:text-primary-700 transition-colors">
                        Change mobile number
                    </button>
                </div>

                <button type="submit" class="w-full flex justify-center py-4 px-6 border border-transparent text-sm font-black rounded-2xl text-white bg-primary-600 hover:bg-primary-700 hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-primary-500/20">
                    Verify & Continue
                </button>
            </form>
        @endif

        <p class="text-center text-xs text-slate-400 font-medium mt-8">
            By continuing, you agree to our <a href="#" class="underline">Terms of Service</a> and <a href="#" class="underline">Privacy Policy</a>.
        </p>
    </div>
</div>
