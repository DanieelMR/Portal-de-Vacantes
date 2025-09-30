<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class OtpToken extends Model
{
    protected $fillable = [
        'email',
        'otp_hash',
        'expires_at',
        'attempts'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * Generar un nuevo token OTP para un email
     */
    public static function generateForEmail(string $email): array
    {
        // Generar código de 6 dígitos
        $code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        
        // Limpiar tokens anteriores del mismo email
        static::where('email', $email)->delete();
        
        // Crear nuevo token
        $token = static::create([
            'email' => strtolower($email),
            'otp_hash' => Hash::make($code),
            'expires_at' => Carbon::now()->addMinutes(10),
            'attempts' => 0
        ]);

        return ['code' => $code, 'token' => $token];
    }

    /**
     * Verificar si el código es válido
     */
    public function verify(string $code): bool
    {
        // Verificar si no ha expirado
        if ($this->expires_at->isPast()) {
            return false;
        }

        // Verificar el código
        if (Hash::check($code, $this->otp_hash)) {
            // Eliminar el token después de uso exitoso
            $this->delete();
            return true;
        }

        // Incrementar intentos fallidos
        $this->increment('attempts');
        
        // Si hay muchos intentos, eliminar el token
        if ($this->attempts >= 5) {
            $this->delete();
        }

        return false;
    }

    /**
     * Verificar si se puede enviar un nuevo código (rate limiting)
     */
    public static function canSendNewCode(string $email): bool
    {
        $recentTokens = static::where('email', strtolower($email))
            ->where('created_at', '>', Carbon::now()->subHour())
            ->count();

        return $recentTokens < 3;
    }

    /**
     * Limpiar tokens expirados
     */
    public static function cleanExpired(): void
    {
        static::where('expires_at', '<', Carbon::now())->delete();
    }
}
