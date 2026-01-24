<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class CommunicationService
{
    public function generateInvoice(Order $order)
    {
        $pdf = Pdf::loadView('pdf.invoice', ['order' => $order]);
        $filename = "invoices/{$order->order_number}.pdf";
        Storage::put($filename, $pdf->output());
        return $filename;
    }

    public function sendWhatsAppMessage($to, $message, $attachment = null)
    {
        // Pluggable interface for WhatsApp
        // For demo, we'll just log it
        \Log::info("WhatsApp to {$to}: {$message}");
        if ($attachment) {
            \Log::info("Attachment: " . Storage::url($attachment));
        }
        
        return true;
    }

    public function notifyOrderConfirmed(Order $order)
    {
        $invoicePath = $this->generateInvoice($order);
        $message = "Hi {$order->user->name}, your order #{$order->order_number} has been confirmed! Total: {$order->currency} {$order->total_amount}.";
        
        $this->sendWhatsAppMessage($order->user->mobile ?? '9876543210', $message, $invoicePath);
    }
}
