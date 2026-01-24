<?php

namespace App\Livewire;

use Livewire\Component;

class CheckoutPage extends Component
{
    public $cartItems = [];
    public $total = 0;
    public $name;
    public $email;
    public $mobile;
    public $address;
    public $postalCode;
    public $city;
    public $state;
    public $country = 'India';
    public $userAddresses = [];
    public $selectedAddressId = null;
    public $saveAddress = false;
    public $deliveryError = null;

    public function updatedPostalCode()
    {
        $this->validateDelivery();
    }

    public function validateDelivery()
    {
        if (empty($this->postalCode)) {
            $this->deliveryError = null;
            return;
        }

        $isValid = \App\Models\PostalCode::where('code', $this->postalCode)
            ->where('status', 'active')
            ->exists();

        if (!$isValid) {
            $this->deliveryError = 'Delivery not available for this pincode.';
        } else {
            $this->deliveryError = null;
        }
    }

    public function mount(\App\Services\CartService $cartService)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $this->cartItems = $cartService->getCart();
        $this->total = $cartService->getTotal();

        if (empty($this->cartItems)) {
            return redirect()->route('home');
        }

        // Pre-fill user data
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->mobile = $user->mobile;

        // Load user addresses
        $this->userAddresses = $user->addresses()->orderBy('is_default', 'desc')->get();

        // Auto-select default address if exists
        $defaultAddress = $user->defaultAddress;
        if ($defaultAddress) {
            $this->selectedAddressId = $defaultAddress->id;
            $this->loadAddress($defaultAddress->id);
        }
    }

    public function loadAddress($addressId)
    {
        if (!$addressId) {
            // Clear address fields
            $this->address = '';
            $this->city = '';
            $this->state = '';
            $this->postalCode = '';
            $this->country = 'India';
            $this->deliveryError = null;
            return;
        }

        $address = auth()->user()->addresses()->find($addressId);
        if ($address) {
            $this->name = $address->name;
            $this->mobile = $address->mobile;
            $this->address = $address->address;
            $this->city = $address->city;
            $this->state = $address->state;
            $this->postalCode = $address->postal_code;
            $this->country = $address->country;
            $this->validateDelivery();
        }
    }

    public function updatedSelectedAddressId($value)
    {
        $this->loadAddress($value);
    }

    public function processPayment()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
            'address' => 'required',
            'postalCode' => 'required',
        ]);

        $this->validateDelivery();
        if ($this->deliveryError) {
            $this->dispatch('notify', ['type' => 'error', 'message' => $this->deliveryError]);
            return;
        }

        try {
            $razorpayConfig = \App\Services\RazorpayService::getConfig();
            $api = new \Razorpay\Api\Api($razorpayConfig['key'], $razorpayConfig['secret']);
            $razorpayOrder = $api->order->create([
                'receipt' => 'rcpt_' . \Illuminate\Support\Str::random(10),
                'amount' => $this->total * 100,
                'currency' => 'INR',
            ]);
            $razorpayOrderId = $razorpayOrder['id'];
        } catch (\Exception $e) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Failed to create Razorpay order: ' . $e->getMessage()]);
            return;
        }

        $this->dispatch('initiate-payment', 
            key: $razorpayConfig['key'],
            amount: $this->total * 100,
            currency: 'INR',
            name: 'AI Store',
            description: 'Order Payment',
            order_id: $razorpayOrderId,
            prefill: [
                'name' => $this->name,
                'email' => $this->email,
                'contact' => $this->mobile,
            ],
        );
    }

    public function handlePaymentSuccess($response, \App\Services\CartService $cartService)
    {
        // Save address if requested and not already selected from existing
        if ($this->saveAddress && !$this->selectedAddressId) {
            $newAddress = auth()->user()->addresses()->create([
                'name' => $this->name,
                'mobile' => $this->mobile,
                'address' => $this->address,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postalCode,
                'country' => $this->country,
                'is_default' => auth()->user()->addresses()->count() === 0, // First address is default
            ]);
        }

        // 1. Create Order
        $order = \App\Models\Order::create([
            'user_id' => auth()->id() ?? 1, // Fallback for guest
            'order_number' => 'ORD-' . strtoupper(\Illuminate\Support\Str::random(8)),
            'total_amount' => $this->total,
            'currency' => 'INR',
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'shipping_address' => $this->address . ', ' . $this->city . ', ' . $this->state . ', ' . $this->country,
            'postal_code' => $this->postalCode,
        ]);

        // 2. Create Order Items
        foreach ($this->cartItems as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['price'] * $item['quantity'],
            ]);
        }

        // 3. Create Payment Record
        \App\Models\Payment::create([
            'order_id' => $order->id,
            'transaction_id' => $response['razorpay_payment_id'],
            'provider' => 'razorpay',
            'amount' => $this->total,
            'currency' => 'INR',
            'status' => 'success',
            'payload' => $response,
        ]);

        // 4. Clear Cart
        $cartService->clear();

        // 5. Notify User via WhatsApp/PDF
        app(\App\Services\CommunicationService::class)->notifyOrderConfirmed($order);

        // 6. Redirect to Success Page (or home for now)
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Order placed successfully!']);
        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.checkout-page');
    }
}
