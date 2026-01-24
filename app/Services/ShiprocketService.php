<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ShiprocketService
{
    protected $baseUrl = 'https://apiv2.shiprocket.in/v1/external';

    public function isActive()
    {
        return Setting::get('delivery_mode') === 'app' && Setting::get('shiprocket_active') == true;
    }

    public function getToken()
    {
        return Cache::remember('shiprocket_token', 86400, function () {
            $email = Setting::get('shiprocket_email');
            $password = Setting::get('shiprocket_password');

            if (!$email || !$password) {
                return null;
            }

            $response = Http::post("{$this->baseUrl}/auth/login", [
                'email' => $email,
                'password' => $password,
            ]);

            if ($response->successful()) {
                return $response->json('token');
            }

            return null;
        });
    }

    public function trackOrder($orderId)
    {
        $token = $this->getToken();
        if (!$token) return null;

        $response = Http::withToken($token)->get("{$this->baseUrl}/courier/track/shipment_id/{$orderId}");

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    public function testConnection()
    {
        $email = Setting::get('shiprocket_email');
        $password = Setting::get('shiprocket_password');

        if (!$email || !$password) {
            return ['success' => false, 'message' => 'Email or Password not set.'];
        }

        $response = Http::post("{$this->baseUrl}/auth/login", [
            'email' => $email,
            'password' => $password,
        ]);

        if ($response->successful()) {
            return ['success' => true, 'message' => 'Connected successfully!'];
        }

        return ['success' => false, 'message' => $response->json('message') ?? 'Failed to connect.'];
    }

    public function createShipment($order)
    {
        $token = $this->getToken();
        if (!$token) return ['success' => false, 'message' => 'Shiprocket token not found.'];

        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'name' => $item->product->name,
                'sku' => $item->product->slug,
                'units' => $item->quantity,
                'selling_price' => $item->price,
                'discount' => 0,
                'tax' => 0,
                'hsn' => 0,
            ];
        }

        $payload = [
            'order_id' => $order->order_number,
            'order_date' => $order->created_at->format('Y-m-d H:i'),
            'pickup_location' => Setting::get('shiprocket_pickup_location', 'Primary'),
            'billing_customer_name' => $order->user->name,
            'billing_last_name' => '',
            'billing_address' => $order->shipping_address,
            'billing_city' => 'City', // We might need to split address or add city/state to order
            'billing_pincode' => $order->postal_code,
            'billing_state' => 'State',
            'billing_country' => 'India',
            'billing_email' => $order->user->email,
            'billing_phone' => $order->user->mobile ?? '9999999999',
            'shipping_is_billing' => true,
            'order_items' => $items,
            'payment_method' => $order->payment_status === 'paid' ? 'Prepaid' : 'COD',
            'sub_total' => $order->total_amount,
            'length' => 10,
            'width' => 10,
            'height' => 10,
            'weight' => 0.5,
        ];

        $response = Http::withToken($token)->post("{$this->baseUrl}/orders/create/adhoc", $payload);

        if ($response->successful()) {
            $data = $response->json();
            return [
                'success' => true,
                'shipment_id' => $data['shipment_id'],
                'order_id' => $data['order_id'],
                'tracking_url' => "https://shiprocket.co/tracking/{$data['shipment_id']}"
            ];
        }

        return [
            'success' => false,
            'message' => $response->json('message') ?? 'Failed to create shipment.'
        ];
    }
}
