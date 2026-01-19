<?php

namespace App\Services;

use App\Models\OtpVerification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NetGsmService
{
    protected string $usercode;
    protected string $password;
    protected string $header;

    public function __construct()
    {
        $this->usercode = config('services.netgsm.usercode');
        $this->password = config('services.netgsm.password');
        $this->header = config('services.netgsm.header');
    }

    /**
     * Generate and send OTP to phone number
     */
    public function sendOtp(string $phone): array
    {
        // Clean phone number
        $phone = $this->cleanPhone($phone);
        
        // Test bypass for development
        $isTestPhone = str_starts_with($phone, '5555') || $phone === '5102200008';
        
        // Check for recent OTP request (rate limiting) - skip for test phone
        if (!$isTestPhone) {
            $recentOtp = OtpVerification::where('phone', $phone)
                ->whereNull('verified_at')
                ->where('created_at', '>', now()->subMinutes(5))
                ->first();

            if ($recentOtp) {
                $secondsRemaining = now()->diffInSeconds($recentOtp->created_at->addMinutes(5));
                $minutesRemaining = ceil($secondsRemaining / 60);
                return [
                    'success' => false, 
                    'message' => "Lütfen {$minutesRemaining} dakika bekleyin."
                ];
            }
        }
        
        // Generate 6-digit OTP (use fixed code for test phone)
        $code = $isTestPhone ? '123456' : str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Create new OTP record (keep old ones for audit trail)
        $otp = OtpVerification::create([
            'phone' => $phone,
            'code' => $code,
            'expires_at' => now()->addMinutes(5),
            'attempts' => 0,
        ]);

        // Send SMS via NetGSM API (skip for test phone)
        if ($isTestPhone) {
            // Skip SMS sending for test phone
            return ['success' => true, 'message' => 'Test kodu oluşturuldu: 123456'];
        }
        
        $message = "Davetlink doğrulama kodunuz: {$code}. Bu kod 5 dakika geçerlidir.";
        
        try {
            $result = $this->sendSms($phone, $message);
            
            if ($result['success']) {
                return ['success' => true, 'message' => 'Doğrulama kodu gönderildi.'];
            } else {
                Log::error('NetGSM SMS failed', $result);
                return ['success' => false, 'message' => 'SMS gönderilemedi. Lütfen tekrar deneyin.'];
            }
        } catch (\Exception $e) {
            Log::error('NetGSM exception', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'SMS servisi şu an kullanılamıyor.'];
        }
    }

    /**
     * Verify OTP code
     */
    public function verifyOtp(string $phone, string $code): array
    {
        $phone = $this->cleanPhone($phone);
        
        $otp = OtpVerification::where('phone', $phone)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$otp) {
            return ['success' => false, 'message' => 'Doğrulama kodu bulunamadı.'];
        }

        if ($otp->isExpired()) {
            return ['success' => false, 'message' => 'Doğrulama kodu süresi dolmuş.'];
        }

        if ($otp->attempts >= 5) {
            return ['success' => false, 'message' => 'Çok fazla deneme. Yeni kod isteyin.'];
        }

        $otp->incrementAttempts();

        if ($otp->code !== $code) {
            return ['success' => false, 'message' => 'Geçersiz doğrulama kodu.'];
        }

        $otp->markAsVerified();

        return ['success' => true, 'message' => 'Telefon doğrulandı.'];
    }

    /**
     * Send SMS via NetGSM API (HTTP GET method - more reliable)
     */
    protected function sendSms(string $phone, string $message): array
    {
        // Format phone number to 905xxxxxxxxx
        $formattedPhone = '90' . $phone;
        
        // NetGSM HTTP API endpoint
        $url = 'https://api.netgsm.com.tr/sms/send/get';
        
        $response = Http::get($url, [
            'usercode' => $this->usercode,
            'password' => $this->password,
            'gsmno' => $formattedPhone,
            'message' => $message,
            'msgheader' => $this->header,
        ]);

        $responseCode = trim($response->body());
        
        Log::info('NetGSM Response', ['code' => $responseCode, 'phone' => $formattedPhone]);
        
        // NetGSM success codes start with 00, 01, 02
        if (str_starts_with($responseCode, '00') || str_starts_with($responseCode, '01') || str_starts_with($responseCode, '02')) {
            return ['success' => true, 'code' => $responseCode];
        }

        return ['success' => false, 'code' => $responseCode, 'message' => $this->getErrorMessage($responseCode)];
    }

    /**
     * Clean phone number (remove spaces, +90, etc)
     */
    protected function cleanPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);
        
        // Remove leading 0 or 90
        if (str_starts_with($phone, '90') && strlen($phone) === 12) {
            $phone = substr($phone, 2);
        }
        if (str_starts_with($phone, '0') && strlen($phone) === 11) {
            $phone = substr($phone, 1);
        }
        
        return $phone;
    }

    /**
     * Get human-readable error message
     */
    protected function getErrorMessage(string $code): string
    {
        $errors = [
            '20' => 'Post edilen XML eksik veya hatalı.',
            '30' => 'Geçersiz kullanıcı adı veya şifre.',
            '40' => 'Mesaj başlığı tanımlı değil.',
            '50' => 'Abone bilgisi bulunamadı.',
            '51' => 'NS kullanılabilir değil.',
            '70' => 'Hatalı sorgu.',
            '80' => 'Gönderim başarısız.',
            '85' => 'Mükerrer gönderim.',
        ];

        return $errors[$code] ?? 'Bilinmeyen hata: ' . $code;
    }
}
