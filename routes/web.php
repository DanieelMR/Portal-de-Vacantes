<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\OtpAuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminVacanteController;
use App\Http\Controllers\Admin\AdminPostulacionController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

// Redirección de la raíz al portal de vacantes
Route::get('/', function () {
    return redirect()->route('vacantes.index');
});

// === RUTAS DE AUTENTICACIÓN TRADICIONAL ===
use App\Http\Controllers\Auth\AuthController;

// Login y logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registro
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'startRegister'])->name('register.post');
Route::get('/register/verify', [AuthController::class, 'showRegisterVerify'])->name('register.verify');
Route::post('/register/verify', [AuthController::class, 'completeRegister'])->name('register.complete');

// Restablecer contraseña
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/verify-reset-code', [AuthController::class, 'showVerifyCode'])->name('password.verify-code');
Route::post('/verify-reset-code', [AuthController::class, 'verifyResetCode'])->name('password.verify-code');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Profile routes (usando nuevo middleware)
Route::middleware('require.auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// NOTA: Comentamos las rutas de Breeze para evitar conflictos con OTP
// require __DIR__.'/auth.php';

// === RUTAS DEL PORTAL (REQUIEREN AUTENTICACIÓN) ===

// Rutas accesibles por todos los usuarios autenticados
Route::middleware(['require.auth'])->group(function () {
    Route::get('/vacantes', [PublicController::class, 'index'])->name('vacantes.index');
    Route::get('/vacantes/{vacante}', [PublicController::class, 'show'])->name('vacantes.show');
});

// Rutas para EMPRESAS y ADMIN (publicar vacantes)
Route::middleware(['require.auth', 'role:EMPRESA,ADMIN'])->group(function () {
    Route::get('/vacantes/publicar', [PublicController::class, 'create'])->name('vacantes.create');
    Route::post('/vacantes', [PublicController::class, 'store'])->name('vacantes.store');
    Route::get('/vacantes/publicar/exito', [PublicController::class, 'success'])->name('vacantes.success');
});

// Rutas para ALUMNOS (postularse a vacantes)
Route::middleware(['require.auth', 'role:ALUMNO'])->group(function () {
    Route::get('/vacantes/{vacante}/postularse', [PublicController::class, 'showPostulacionForm'])->name('vacantes.postulacion.form');
    Route::post('/vacantes/{vacante}/postularse', [PublicController::class, 'storePostulacion'])->name('vacantes.postulacion.store');
    Route::get('/postulacion/exito', [PublicController::class, 'postulacionSuccess'])->name('vacantes.postulacion.success');
});




// === RUTAS DE ADMINISTRACIÓN (SOLO ADMIN) ===
Route::prefix('admin')->name('admin.')->middleware(['require.auth', 'role:ADMIN'])->group(function () {
    // Dashboard administrativo
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestión de vacantes
    Route::get('/vacantes/pendientes', [AdminVacanteController::class, 'pendientes'])->name('vacantes.pendientes');
    Route::get('/vacantes/publicadas', [AdminVacanteController::class, 'publicadas'])->name('vacantes.publicadas');
    Route::patch('/vacantes/{vacante}/aprobar', [AdminVacanteController::class, 'aprobar'])->name('vacantes.aprobar');
    Route::patch('/vacantes/{vacante}/rechazar', [AdminVacanteController::class, 'rechazar'])->name('vacantes.rechazar');
    Route::patch('/vacantes/{vacante}/cerrar', [AdminVacanteController::class, 'cerrar'])->name('vacantes.cerrar');
    Route::get('/vacantes/{vacante}', [AdminVacanteController::class, 'show'])->name('vacantes.show');
    Route::get('/vacantes/{vacante}/edit', [AdminVacanteController::class, 'edit'])->name('vacantes.edit');
    Route::put('/vacantes/{vacante}', [AdminVacanteController::class, 'update'])->name('vacantes.update');

    // Historial de postulaciones
    Route::get('/postulaciones', [AdminPostulacionController::class, 'index'])->name('postulaciones.index');

    // Gestión de usuarios (solo ADMIN) - Solo editar desde dashboard
    Route::get('/usuarios/create', [AdminUserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [AdminUserController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{user}/edit', [AdminUserController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{user}', [AdminUserController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{user}', [AdminUserController::class, 'destroy'])->name('usuarios.destroy');
});