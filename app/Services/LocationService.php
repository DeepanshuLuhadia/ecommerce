<?php

namespace App\Services;

use Stevebauman\Location\Facades\Location;

class LocationService
{
    public function detectCountry($ip = null)
    {
        // For local development, fallback to a default or use a test IP
        if (app()->environment('local')) {
            return [
                'country' => 'India',
                'country_code' => 'IN',
                'currency' => 'INR',
            ];
        }

        $position = Location::get($ip);

        if ($position) {
            return [
                'country' => $position->countryName,
                'country_code' => $position->countryCode,
                'currency' => $position->countryCode === 'IN' ? 'INR' : 'USD',
            ];
        }

        return [
            'country' => 'India',
            'country_code' => 'IN',
            'currency' => 'INR',
        ];
    }

    public function getCurrencyByCountry($countryCode)
    {
        return $countryCode === 'IN' ? 'INR' : 'USD';
    }
}
