<?php

namespace App\Services;

use App\Models\OtpToken;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class OtpService
{
    /**
     * Generar y enviar código OTP
     */
    public function generateAndSendOtp(string $email): array
    {
        // Verificar rate limiting
        if (!OtpToken::canSendNewCode($email)) {
            return [
                'success' => false,
                'message' => 'Has alcanzado el límite de códigos por hora. Intenta más tarde.'
            ];
        }

        try {
            // Generar el token y código
            $result = OtpToken::generateForEmail($email);
            $code = $result['code'];

            // Enviar por email
            $this->sendOtpEmail($email, $code);

            return [
                'success' => true,
                'message' => 'Código enviado exitosamente. Revisa tu email.'
            ];

        } catch (\Exception $e) {
            Log::error('Error generando OTP', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Error enviando el código. Intenta nuevamente.'
            ];
        }
    }

    /**
     * Verificar código OTP
     */
    public function verifyOtp(string $email, string $code): array
    {
        $token = OtpToken::where('email', strtolower($email))->first();

        if (!$token) {
            return [
                'success' => false,
                'message' => 'Código no encontrado o expirado.'
            ];
        }

        if ($token->verify($code)) {
            return [
                'success' => true,
                'message' => 'Código verificado exitosamente.'
            ];
        }

        return [
            'success' => false,
            'message' => 'Código incorrecto o expirado.'
        ];
    }

    /**
     * Enviar email con código OTP
     */
    private function sendOtpEmail(string $email, string $code): void
    {
        Mail::send('emails.otp', ['code' => $code], function ($message) use ($email, $code) {
            $message->to($email)
                    ->subject("Código {$code} - Portal de Vacantes");
        });

        Log::info('OTP enviado', ['email' => $email]);
    }
}
