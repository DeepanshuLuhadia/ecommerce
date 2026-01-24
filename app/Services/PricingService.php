<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Price;

class PricingService
{
    /**
     * Get the applicable price for a product based on user context.
     *
     * @param Product $product
     * @param string $userType domestic_retail, domestic_distributor, foreign_retail, foreign_distributor
     * @param string $countryCode IN, US, etc.
     * @param int $quantity
     * @return Price|null
     */
    public function getApplicablePrice(Product $product, $userType, $countryCode, $quantity = 1)
    {
        $currency = $countryCode === 'IN' ? 'INR' : 'USD';
        $isDomestic = ($countryCode === 'IN');

        $price = null;

        // 1. Check for Bulk/Distributor Price if applicable
        if ($userType === 'domestic_distributor' && $isDomestic) {
            $price = $product->prices()
                ->where('type', 'bulk_domestic')
                ->where('moq', '<=', $quantity)
                ->where('is_active', true)
                ->orderBy('moq', 'desc')
                ->first();
        }

        if (!$price && $userType === 'foreign_distributor' && !$isDomestic) {
            $price = $product->prices()
                ->where('type', 'bulk_foreign')
                ->where('moq', '<=', $quantity)
                ->where('is_active', true)
                ->orderBy('moq', 'desc')
                ->first();
        }

        // 2. Check for Foreign Retail Price if applicable
        if (!$price && !$isDomestic) {
            $price = $product->prices()
                ->where('type', 'retail_foreign')
                ->where('is_active', true)
                ->first();
        }

        // 3. Fallback to Domestic Retail Price (Mandatory)
        if (!$price) {
            $price = $product->prices()
                ->where('type', 'retail_domestic')
                ->where('is_active', true)
                ->first();
        }

        if ($price) {
            // Calculate Discount
            $productDiscount = $product->discount_percentage ?? 0;
            $categoryDiscount = $product->categories()->max('discount_percentage') ?? 0;
            $maxDiscount = max($productDiscount, $categoryDiscount);

            $price->original_amount = $price->amount;
            $price->discount_percentage = $maxDiscount;
            
            if ($maxDiscount > 0) {
                $price->amount = $price->original_amount * (1 - ($maxDiscount / 100));
            }
        }

        return $price;
    }

    public function formatPrice($amount, $currency)
    {
        if ($currency === 'INR') {
            return '₹' . number_format($amount, 2);
        }
        return '$' . number_format($amount, 2);
    }
}
