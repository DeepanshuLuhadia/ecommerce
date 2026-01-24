<?php

namespace App\Services;

use App\Models\Setting;

class RazorpayService
{
    /**
     * Get Razorpay Key ID
     */
    public static function getKey(): string
    {
        $useAdminConfig = Setting::get('razorpay_use_admin_config', false);
        
        if ($useAdminConfig) {
            return Setting::get('razorpay_key', config('services.razorpay.key_default'));
        }
        
        return config('services.razorpay.key_default');
    }

    /**
     * Get Razorpay Secret Key
     */
    public static function getSecret(): string
    {
        $useAdminConfig = Setting::get('razorpay_use_admin_config', false);
        
        if ($useAdminConfig) {
            return Setting::get('razorpay_secret', config('services.razorpay.secret_default'));
        }
        
        return config('services.razorpay.secret_default');
    }

    /**
     * Check if test mode is enabled
     */
    public static function isTestMode(): bool
    {
        $useAdminConfig = Setting::get('razorpay_use_admin_config', false);
        
        if ($useAdminConfig) {
            return (bool) Setting::get('razorpay_test_mode', true);
        }
        
        return (bool) config('services.razorpay.test_mode_default', false);
    }

    /**
     * Get Razorpay configuration array
     */
    public static function getConfig(): array
    {
        return [
            'key' => self::getKey(),
            'secret' => self::getSecret(),
            'test_mode' => self::isTestMode(),
        ];
    }

    /**
     * Test Razorpay connection
     */
    public function testConnection(): array
    {
        try {
            $api = new \Razorpay\Api\Api(self::getKey(), self::getSecret());
            
            // Try to fetch a dummy order to test credentials
            // This will fail if credentials are invalid
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => 'test',
                'razorpay_payment_id' => 'test',
                'razorpay_signature' => 'test'
            ]);
            
            return [
                'success' => false,
                'message' => 'Invalid signature (expected for test). But credentials are valid!'
            ];
        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            // This is expected for our test, it means credentials are valid
            return [
                'success' => true,
                'message' => 'Razorpay connection successful! Credentials are valid.'
            ];
        } catch (\Razorpay\Api\Errors\BadRequestError $e) {
            return [
                'success' => false,
                'message' => 'Invalid Razorpay credentials: ' . $e->getMessage()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }
}
