<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Constantes para los roles
    const ROLE_ADMIN = 'ADMIN';
    const ROLE_ALUMNO = 'ALUMNO';
    const ROLE_EMPRESA = 'EMPRESA';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determinar el rol basado en el patrón del email
     */
    public static function determineRoleFromEmail(string $email): string
    {
        $email = strtolower(trim($email));

        // ADMIN: admin@cuautla.tecnm.mx
        if ($email === 'admin@cuautla.tecnm.mx') {
            return self::ROLE_ADMIN;
        }

        // ALUMNO: números@cuautla.tecnm.mx
        if (preg_match('/^\d+@cuautla\.tecnm\.mx$/', $email)) {
            return self::ROLE_ALUMNO;
        }

        // EMPRESA: cualquier otro dominio
        if (!str_ends_with($email, '@cuautla.tecnm.mx')) {
            return self::ROLE_EMPRESA;
        }

        // Por defecto, si no coincide con ningún patrón
        throw new \InvalidArgumentException("Email no válido para ningún rol: {$email}");
    }

    /**
     * Validar si el email es válido para el rol especificado
     */
    public static function isValidEmailForRole(string $email, string $role): bool
    {
        try {
            return self::determineRoleFromEmail($email) === $role;
        } catch (\InvalidArgumentException $e) {
            return false;
        }
    }

    /**
     * Obtener mensaje de error para email inválido
     */
    public static function getEmailValidationMessage(string $email): string
    {
        $email = strtolower(trim($email));

        if ($email === 'admin@cuautla.tecnm.mx') {
            return 'Email válido para administrador.';
        }

        if (preg_match('/^\d+@cuautla\.tecnm\.mx$/', $email)) {
            return 'Email válido para estudiante.';
        }

        if (str_ends_with($email, '@cuautla.tecnm.mx')) {
            return 'Para estudiantes, use su número de control (ej: 2021456789@cuautla.tecnm.mx). Para administrador, use admin@cuautla.tecnm.mx.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Email válido para empresa.';
        }

        return 'Formato de email inválido.';
    }

    /**
     * Verificar si el usuario tiene un rol específico
     */
    public function hasRole(string $role): bool
    {
        return $this->rol === $role;
    }

    /**
     * Verificar si el usuario tiene alguno de los roles especificados
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->rol, $roles);
    }

    /**
     * Verificar si es administrador
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    /**
     * Verificar si es alumno
     */
    public function isAlumno(): bool
    {
        return $this->hasRole(self::ROLE_ALUMNO);
    }

    /**
     * Verificar si es empresa
     */
    public function isEmpresa(): bool
    {
        return $this->hasRole(self::ROLE_EMPRESA);
    }

    /**
     * Crear usuario por email con rol automático (para registro)
     */
    public static function createUserByEmail(string $email, string $password): self
    {
        $email = strtolower(trim($email));
        $role = self::determineRoleFromEmail($email);

        return self::create([
            'name' => self::generateNameFromEmail($email),
            'email' => $email,
            'rol' => $role,
            'password' => bcrypt($password),
            'email_verified_at' => now(), // Marcamos como verificado después del OTP
        ]);
    }

    /**
     * Verificar si el usuario existe
     */
    public static function existsByEmail(string $email): bool
    {
        return self::where('email', strtolower(trim($email)))->exists();
    }

    /**
     * Generar nombre basado en el email
     */
    private static function generateNameFromEmail(string $email): string
    {
        if ($email === 'admin@cuautla.tecnm.mx') {
            return 'Administrador';
        }

        $localPart = explode('@', $email)[0];
        
        if (is_numeric($localPart)) {
            return "Estudiante {$localPart}";
        }

        return ucfirst($localPart);
    }
}
