<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\OtpToken;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OtpAuthController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Mostrar formulario de login
     */
    public function showLoginForm()
    {
        return view('auth.otp-login');
    }

    /**
     * Procesar solicitud de código OTP
     */
    public function requestCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Email inválido.',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = strtolower(trim($request->email));

        try {
            // Validar que el email tenga un formato válido para algún rol
            $role = User::determineRoleFromEmail($email);
            $validationMessage = User::getEmailValidationMessage($email);

            // Generar y enviar OTP
            $result = $this->otpService->generateAndSendOtp($email);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'role' => $role,
                    'validation_message' => $validationMessage
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 429);
            }

        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => User::getEmailValidationMessage($email)
            ], 422);
        }
    }

    /**
     * Verificar código OTP y autenticar usuario
     */
    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos.',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = strtolower(trim($request->email));
        $code = $request->code;

        // Verificar el código OTP
        $result = $this->otpService->verifyOtp($email, $code);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 422);
        }

        try {
            // Crear o encontrar usuario
            $user = User::createOrFindByEmail($email);

            // Autenticar usuario
            Auth::login($user, true);

            // Determinar redirección según rol
            $redirectUrl = $this->getRedirectUrlForRole($user->rol);

            return response()->json([
                'success' => true,
                'message' => 'Autenticación exitosa.',
                'redirect_url' => $redirectUrl,
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->rol
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en la autenticación. Intenta nuevamente.'
            ], 500);
        }
    }

    /**
     * Determinar URL de redirección según rol
     */
    private function getRedirectUrlForRole(string $role): string
    {
        switch ($role) {
            case User::ROLE_ADMIN:
                return route('admin.dashboard');
            case User::ROLE_EMPRESA:
                return route('vacantes.index'); // Por ahora, luego crear panel empresa
            case User::ROLE_ALUMNO:
                return route('vacantes.index');
            default:
                return route('vacantes.index');
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Sesión cerrada exitosamente.'
            ]);
        }

        return redirect()->route('vacantes.index');
    }

    /**
     * Obtener información del usuario autenticado
     */
    public function me(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'authenticated' => false
            ], 401);
        }

        $user = Auth::user();
        
        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->rol
            ]
        ]);
    }
}
