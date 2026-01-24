<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrderDetail extends Component
{
    public $order;
    public $trackingInfo = null;
    public $shiprocketActive = false;

    public function mount($orderNumber, \App\Services\ShiprocketService $shiprocketService)
    {
        $this->order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with(['items.product', 'payments'])
            ->firstOrFail();

        $this->shiprocketActive = $shiprocketService->isActive();

        if ($this->shiprocketActive && $this->order->tracking_number) {
            $this->trackingInfo = $shiprocketService->trackOrder($this->order->tracking_number);
        }
    }

    public function downloadInvoice(\App\Services\CommunicationService $communicationService)
    {
        $path = $communicationService->generateInvoice($this->order);
        return \Illuminate\Support\Facades\Storage::download($path);
    }

    public function render()
    {
        return view('livewire.order-detail');
    }
}
