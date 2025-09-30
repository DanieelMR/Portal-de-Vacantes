<?php

namespace App\Services;

use Google\Client;
use Google\Service\Gmail;
use Google\Service\Gmail\Message;
use Illuminate\Support\Facades\Log;

class GmailService
{
    private $client;
    private $service;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setApplicationName('Portal de Vacantes');
        $this->client->setScopes([Gmail::GMAIL_SEND]);
        $this->client->setAuthConfig(storage_path('app/gmail-credentials.json'));
        $this->client->setAccessType('offline');
        
        $this->service = new Gmail($this->client);
    }

    /**
     * Enviar código OTP por email
     */
    public function sendOtpCode(string $email, string $code): bool
    {
        try {
            $subject = 'Tu código de verificación - Portal de Vacantes';
            $body = $this->buildOtpEmailBody($code);
            
            $message = $this->createMessage($email, $subject, $body);
            
            $this->service->users_messages->send('me', $message);
            
            Log::info('OTP enviado exitosamente', ['email' => $email]);
            return true;
            
        } catch (\Exception $e) {
            Log::error('Error enviando OTP', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Crear el cuerpo del email con el código OTP
     */
    private function buildOtpEmailBody(string $code): string
    {
        return "
        <html>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='text-align: center; margin-bottom: 30px;'>
                <h1 style='color: #003366;'>Portal de Vacantes</h1>
                <h2 style='color: #0055a4;'>Código de Verificación</h2>
            </div>
            
            <div style='background-color: #f4f7f6; padding: 20px; border-radius: 8px; text-align: center; margin: 20px 0;'>
                <p style='font-size: 16px; margin-bottom: 15px;'>Tu código de verificación es:</p>
                <div style='background-color: white; padding: 15px; border-radius: 5px; border: 2px solid #0055a4;'>
                    <span style='font-size: 32px; font-weight: bold; color: #003366; letter-spacing: 5px;'>{$code}</span>
                </div>
                <p style='color: #666; font-size: 14px; margin-top: 15px;'>
                    Este código expira en <strong>10 minutos</strong>
                </p>
            </div>
            
            <div style='margin-top: 30px; padding: 15px; background-color: #fff3cd; border-radius: 5px;'>
                <p style='margin: 0; font-size: 14px; color: #856404;'>
                    <strong>Importante:</strong> Si no solicitaste este código, puedes ignorar este mensaje.
                    No compartas este código con nadie.
                </p>
            </div>
            
            <div style='text-align: center; margin-top: 30px; color: #666; font-size: 12px;'>
                <p>Instituto Tecnológico de Cuautla</p>
                <p>Portal de Vacantes y Prácticas Profesionales</p>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Crear mensaje de Gmail
     */
    private function createMessage(string $to, string $subject, string $body): Message
    {
        $fromEmail = config('mail.from.address', 'noreply@cuautla.tecnm.mx');
        $fromName = config('mail.from.name', 'Portal de Vacantes');
        
        $rawMessage = "From: {$fromName} <{$fromEmail}>\r\n";
        $rawMessage .= "To: {$to}\r\n";
        $rawMessage .= "Subject: {$subject}\r\n";
        $rawMessage .= "MIME-Version: 1.0\r\n";
        $rawMessage .= "Content-Type: text/html; charset=utf-8\r\n";
        $rawMessage .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $rawMessage .= chunk_split(base64_encode($body));

        $message = new Message();
        $message->setRaw(base64url_encode($rawMessage));
        
        return $message;
    }
}

/**
 * Helper function para codificación base64url
 */
function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}
