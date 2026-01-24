<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}

        <div class="mt-6 flex gap-4">
            <x-filament::button type="submit">
                Save Settings
            </x-filament::button>

            <x-filament::button 
                type="button" 
                color="gray" 
                wire:click="testShiprocketConnection"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove>Test Shiprocket Connection</span>
                <span wire:loading>Testing...</span>
            </x-filament::button>

            <x-filament::button 
                type="button" 
                color="info" 
                wire:click="testRazorpayConnection"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove>Test Razorpay Connection</span>
                <span wire:loading>Testing...</span>
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
