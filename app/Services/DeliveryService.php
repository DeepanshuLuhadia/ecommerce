<?php

namespace App\Services;

use App\Models\PostalCode;

class DeliveryService
{
    /**
     * Validate a postal code for delivery.
     *
     * @param string $code
     * @return array
     */
    public function validatePostalCode($code)
    {
        $postalCode = PostalCode::where('code', $code)->first();

        if (!$postalCode) {
            return [
                'status' => 'not_deliverable',
                'message' => 'Sorry, we do not deliver to this location yet.',
                'deliverable' => false,
            ];
        }

        if ($postalCode->status === 'blocked') {
            return [
                'status' => 'blocked',
                'message' => $postalCode->message ?? 'Delivery is currently blocked for this area.',
                'deliverable' => false,
            ];
        }

        if ($postalCode->status === 'restricted') {
            return [
                'status' => 'restricted',
                'message' => $postalCode->message ?? 'Delivery to this area may have extra charges or delays.',
                'deliverable' => true,
                'extra_charge' => $postalCode->extra_charge,
            ];
        }

        return [
            'status' => 'active',
            'message' => 'Great! We deliver to your location.',
            'deliverable' => true,
            'extra_charge' => 0,
        ];
    }
}
