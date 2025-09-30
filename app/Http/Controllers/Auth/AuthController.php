<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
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
        return view('auth.login');
    }

    /**
     * Mostrar formulario de registro
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Procesar login tradicional
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        $credentials['email'] = strtolower($credentials['email']);

        // Verificar si el usuario existe
        $user = User::where('email', $credentials['email'])->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'No se encuentra un usuario registrado con este email.',
            ])->withInput();
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Redirección según rol
            $redirectUrl = $this->getRedirectUrlForRole(Auth::user()->rol);
            return redirect()->intended($redirectUrl);
        }

        return back()->withErrors([
            'password' => 'La contraseña es incorrecta.',
        ])->withInput();
    }

    /**
     * Iniciar proceso de registro (enviar código OTP)
     */
    public function startRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:100',
            'apellido_materno' => 'nullable|string|max:100',
            'email' => ['required', 'email', 'max:255', function ($attribute, $value, $fail) {
                $email = strtolower(trim($value));
                
                // Validar formato específico para estudiantes
                if (str_ends_with($email, '@cuautla.tecnm.mx')) {
                    $localPart = str_replace('@cuautla.tecnm.mx', '', $email);
                    
                    // Debe ser exactamente 8 dígitos para estudiantes
                    if (!preg_match('/^\d{8}$/', $localPart)) {
                        $fail('El email de estudiante debe tener exactamente 8 dígitos antes de @cuautla.tecnm.mx (ejemplo: 22680184@cuautla.tecnm.mx)');
                    }
                }
            }],
            'password' => 'required|string|min:6|confirmed'
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'El email debe tener un formato válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = strtolower(trim($request->email));

        // Verificar si el usuario ya existe
        if (User::existsByEmail($email)) {
            return back()->withErrors([
                'email' => 'Este email ya está registrado. Usa el formulario de login.'
            ])->withInput();
        }

        try {
            // Validar que el email tenga un formato válido para algún rol
            $role = User::determineRoleFromEmail($email);
            
            // Generar y enviar OTP
            $result = $this->otpService->generateAndSendOtp($email);

            if ($result['success']) {
                // Guardar datos de registro en sesión para el siguiente paso
                session([
                    'register_email' => $email, 
                    'register_role' => $role,
                    'register_data' => [
                        'nombre' => $request->nombre,
                        'apellido_paterno' => $request->apellido_paterno,
                        'apellido_materno' => $request->apellido_materno,
                        'password' => $request->password
                    ]
                ]);
                
                return redirect()->route('register.verify')->with('success', $result['message']);
            } else {
                return back()->withErrors(['email' => $result['message']])->withInput();
            }

        } catch (\InvalidArgumentException $e) {
            return back()->withErrors([
                'email' => User::getEmailValidationMessage($email)
            ])->withInput();
        }
    }

    /**
     * Mostrar formulario de verificación de código para registro
     */
    public function showRegisterVerify()
    {
        if (!session('register_email')) {
            return redirect()->route('register')->withErrors(['email' => 'Sesión expirada. Intenta nuevamente.']);
        }

        return view('auth.register-verify', [
            'email' => session('register_email'),
            'role' => session('register_role')
        ]);
    }

    /**
     * Verificar código y completar registro
     */
    public function completeRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = session('register_email');
        $registerData = session('register_data');
        
        if (!$email || !$registerData) {
            return redirect()->route('register')->withErrors(['email' => 'Sesión expirada. Intenta nuevamente.']);
        }

        // Verificar el código OTP
        $result = $this->otpService->verifyOtp($email, $request->code);

        if (!$result['success']) {
            return back()->withErrors(['code' => $result['message']])->withInput();
        }

        try {
            // Crear el usuario con todos los datos
            $user = User::createUserByEmail($email, $registerData['password']);
            
            // Actualizar los campos de nombre
            $user->update([
                'name' => trim($registerData['nombre'] . ' ' . $registerData['apellido_paterno'] . ' ' . ($registerData['apellido_materno'] ?? '')),
                'nombre' => $registerData['nombre'],
                'apellido_paterno' => $registerData['apellido_paterno'],
                'apellido_materno' => $registerData['apellido_materno']
            ]);

            // Limpiar sesión de registro
            session()->forget(['register_email', 'register_role', 'register_data']);

            // Autenticar automáticamente
            Auth::login($user);

            // Redirección según rol
            $redirectUrl = $this->getRedirectUrlForRole($user->rol);
            return redirect($redirectUrl)->with('success', '¡Registro completado exitosamente!');

        } catch (\Exception $e) {
            return back()->withErrors(['code' => 'Error creando la cuenta. Intenta nuevamente.'])->withInput();
        }
    }

    /**
     * Mostrar formulario "Olvidaste tu contraseña"
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Enviar código para restablecer contraseña
     */
    public function sendResetLinkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = strtolower(trim($request->email));
        
        // Verificar si el usuario existe
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'No se encuentra un usuario registrado con este email.',
            ])->withInput();
        }

        // Generar y enviar OTP
        $result = $this->otpService->generateAndSendOtp($email);

        if ($result['success']) {
            session(['reset_email' => $email]);
            return redirect()->route('password.verify-code')->with('success', $result['message']);
        } else {
            return back()->withErrors(['email' => $result['message']])->withInput();
        }
    }

    /**
     * Mostrar formulario de verificación de código
     */
    public function showVerifyCode()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesión expirada. Intenta nuevamente.']);
        }

        return view('auth.verify-reset-code', ['email' => session('reset_email')]);
    }

    /**
     * Verificar código OTP antes de mostrar formulario de reset
     */
    public function verifyResetCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = session('reset_email');
        if (!$email) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesión expirada. Intenta nuevamente.']);
        }

        // Verificar código OTP
        $result = $this->otpService->verifyOtp($email, $request->code);

        if ($result['success']) {
            session(['code_verified' => true]);
            return redirect()->route('password.reset')->with('success', 'Código verificado correctamente.');
        } else {
            return back()->withErrors(['code' => $result['message']])->withInput();
        }
    }

    /**
     * Mostrar formulario de restablecer contraseña
     */
    public function showResetPassword()
    {
        if (!session('reset_email') || !session('code_verified')) {
            return redirect()->route('password.request')->withErrors(['email' => 'Debes verificar el código primero.']);
        }

        return view('auth.reset-password', ['email' => session('reset_email')]);
    }

    /**
     * Restablecer contraseña con código
     */
    public function resetPassword(Request $request)
    {
        // Verificar que el código ya fue verificado previamente
        if (!session('reset_email') || !session('code_verified')) {
            return redirect()->route('password.request')->withErrors(['email' => 'Debes verificar el código primero.']);
        }

        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:6|confirmed'
        ], [
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = session('reset_email');
        
        // Actualizar contraseña
        $user = User::where('email', $email)->first();
        $user->update(['password' => Hash::make($request->password)]);

        // Limpiar sesión
        session()->forget(['reset_email', 'code_verified']);

        return redirect()->route('login')->with('success', 'Contraseña actualizada exitosamente. Inicia sesión con tu nueva contraseña.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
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
                return route('vacantes.index');
            case User::ROLE_ALUMNO:
                return route('vacantes.index');
            default:
                return route('vacantes.index');
        }
    }
}
