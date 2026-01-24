<?php

namespace App\Livewire;

use Livewire\Component;

class LoginPage extends Component
{
    public $mobile;
    public $otp;
    public $showOtpForm = false;
    public $generatedOtp;

    public function generateOtp()
    {
        $this->validate([
            'mobile' => 'required|numeric|digits:10',
        ]);

        // Simulate OTP generation
        $this->generatedOtp = '1234'; // Fixed for demo
        $this->showOtpForm = true;
        
        // In production, send SMS here
        $this->dispatch('notify', ['type' => 'success', 'message' => 'OTP sent to your mobile number. (Demo: 1234)']);
    }

    public function verifyOtp()
    {
        $this->validate([
            'otp' => 'required|numeric|digits:4',
        ]);

        if ($this->otp == $this->generatedOtp) {
            $user = \App\Models\User::firstOrCreate(
                ['mobile' => $this->mobile],
                [
                    'name' => 'User ' . substr($this->mobile, -4),
                    'email' => $this->mobile . '@example.com',
                    'password' => bcrypt(\Illuminate\Support\Str::random(16)),
                    'country' => 'India', // Default
                    'type' => 'domestic_retail', // Default
                ]
            );

            auth()->login($user);
            if (session()->has('url.intended')) {
                return redirect()->intended();
            }
            return redirect()->route('home');
        } else {
            $this->addError('otp', 'Invalid OTP. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.login-page');
    }
}
