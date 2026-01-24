<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrderHistory extends Component
{
    public function render(\App\Services\ShiprocketService $shiprocketService)
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('livewire.order-history', [
            'orders' => $orders,
            'shiprocketActive' => $shiprocketService->isActive()
        ]);
    }
}
