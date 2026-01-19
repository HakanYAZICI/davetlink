<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayTRService
{
    private string $merchantId;
    private string $merchantKey;
    private string $merchantSalt;
    private bool $testMode;
    private string $apiUrl;

    public function __construct()
    {
        $this->merchantId = config('services.paytr.merchant_id');
        $this->merchantKey = config('services.paytr.merchant_key');
        $this->merchantSalt = config('services.paytr.merchant_salt');
        $this->testMode = config('services.paytr.test_mode', true);
        $this->apiUrl = $this->testMode 
            ? 'https://www.paytr.com/odeme/api/get-token'
            : 'https://www.paytr.com/odeme/api/get-token';
    }

    /**
     * Create a payment iframe token
     *
     * @param array $paymentData
     * @return array ['success' => bool, 'token' => string|null, 'error' => string|null]
     */
    public function createPaymentToken(array $paymentData): array
    {
        try {
            // Prepare basket items
            $basket = $this->prepareBasket($paymentData['items']);
            
            // Calculate total
            $amount = (int)($paymentData['amount'] * 100); // Convert to kuruş
            
            // Generate unique order ID
            $merchantOid = $paymentData['order_id'] ?? 'ORD-' . time() . '-' . rand(1000, 9999);
            
            // User data
            $userBasket = base64_encode(json_encode($basket));
            $userIp = request()->ip();
            
            // Callback URLs
            $okUrl = config('services.paytr.ok_url');
            $failUrl = config('services.paytr.fail_url');
            
            // Prepare email (required by PayTR)
            $email = $paymentData['email'] ?? 'noreply@davetlink.tr';
            
            // Generate PayTR token hash
            $testModeStr = $this->testMode ? '1' : '0';
            $hashStr = $this->merchantId . $userIp . $merchantOid . $email . 
                       $amount . $userBasket . 'no_installment' . '0' . 'TL' . 
                       $testModeStr . $this->merchantSalt;
            
            $token = base64_encode(hash_hmac('sha256', $hashStr, $this->merchantKey, true));
            
            // Prepare POST data
            $postData = [
                'merchant_id' => $this->merchantId,
                'user_ip' => $userIp,
                'merchant_oid' => $merchantOid,
                'email' => $email,
                'payment_amount' => $amount,
                'user_basket' => $userBasket,
                'no_installment' => 'no_installment',
                'max_installment' => '0',
                'currency' => 'TL',
                'test_mode' => $this->testMode ? '1' : '0',
                'paytr_token' => $token,
                'debug_on' => $this->testMode ? '1' : '0',
                'merchant_ok_url' => $okUrl,
                'merchant_fail_url' => $failUrl,
                'timeout_limit' => '30',
                'lang' => 'tr',
                // User details
                'user_name' => $paymentData['user_name'] ?? 'Müşteri',
                'user_address' => $paymentData['user_address'] ?? 'Türkiye',
                'user_phone' => $paymentData['user_phone'] ?? '5555555555',
            ];
            
            // Debug log
            Log::info('PayTR Request Debug', [
                'hash_string' => $hashStr,
                'post_data' => $postData,
                'merchant_id' => $this->merchantId,
                'test_mode' => $this->testMode
            ]);
            
            // Make request to PayTR
            $response = Http::asForm()->post($this->apiUrl, $postData);
            
            if (!$response->successful()) {
                Log::error('PayTR API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                
                return [
                    'success' => false,
                    'token' => null,
                    'error' => 'Ödeme sistemi ile bağlantı kurulamadı.'
                ];
            }
            
            $result = $response->json();
            
            if ($result['status'] === 'success') {
                return [
                    'success' => true,
                    'token' => $result['token'],
                    'error' => null,
                    'merchant_oid' => $merchantOid
                ];
            } else {
                Log::error('PayTR token generation failed', ['result' => $result]);
                
                return [
                    'success' => false,
                    'token' => null,
                    'error' => $result['reason'] ?? 'Ödeme hazırlanamadı.'
                ];
            }
            
        } catch (\Exception $e) {
            Log::error('PayTR service exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'token' => null,
                'error' => 'Bir hata oluştu. Lütfen tekrar deneyin.'
            ];
        }
    }

    /**
     * Verify PayTR callback notification
     *
     * @param array $data IPN POST data
     * @return array ['valid' => bool, 'status' => string|null]
     */
    public function verifyCallback(array $data): array
    {
        try {
            $hash = $data['hash'] ?? '';
            
            // Recreate hash to verify
            $hashStr = $data['merchant_oid'] . $this->merchantSalt . $data['status'] . $data['total_amount'];
            $calculatedHash = base64_encode(hash_hmac('sha256', $hashStr, $this->merchantKey, true));
            
            if ($hash !== $calculatedHash) {
                Log::warning('PayTR callback hash mismatch', [
                    'received' => $hash,
                    'calculated' => $calculatedHash,
                    'data' => $data
                ]);
                
                return ['valid' => false, 'status' => null];
            }
            
            // Hash is valid, determine status
            $status = $data['status'] === 'success' ? 'paid' : 'failed';
            
            return [
                'valid' => true,
                'status' => $status,
                'merchant_oid' => $data['merchant_oid'],
                'transaction_id' => $data['transaction_id'] ?? null,
                'amount' => $data['total_amount'] ?? null,
                'payment_type' => $data['payment_type'] ?? null,
            ];
            
        } catch (\Exception $e) {
            Log::error('PayTR callback verification exception', [
                'message' => $e->getMessage(),
                'data' => $data
            ]);
            
            return ['valid' => false, 'status' => null];
        }
    }

    /**
     * Prepare basket items for PayTR
     *
     * @param array $items
     * @return array
     */
    private function prepareBasket(array $items): array
    {
        $basket = [];
        
        foreach ($items as $item) {
            $basket[] = [
                $item['name'],
                $item['price'],
                $item['quantity'] ?? 1
            ];
        }
        
        return $basket;
    }

    /**
     * Check if in test mode
     *
     * @return bool
     */
    public function isTestMode(): bool
    {
        return $this->testMode;
    }
}
