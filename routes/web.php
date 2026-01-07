<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AverageController; // Promedios
use App\Http\Controllers\AuthController; // Login
use App\Http\Controllers\ProfesorController; // Cálculo de antigüedad
use App\Http\Controllers\ContratoIAController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Página de Inicio
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// DASHBOARD (redirecciona según rol)
Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user?->role === 'admin') {
        return redirect()->route('dashboard.admin');
    } elseif ($user?->role === 'user') {
        return redirect()->route('dashboard.user');
    }
    abort(403); // No autorizado si no tiene rol
})->middleware('auth');

// Dashboards separados por rol (requieren autenticación)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin');
    })->name('dashboard.admin');

    Route::get('/dashboard/user', function () {
        return view('dashboard.user');
    })->name('dashboard.user');

    Route::get('/calendar', function () {
        return view('calendar');
    })->name('calendar');
});

// Rutas para Promedios
Route::get('/promedios', [AverageController::class, 'showCalculator'])->name('averages.calculate');
Route::delete('/promedios/{id}', [AverageController::class, 'promedio_borrar'])->name('promedio_borrar');
Route::post('/calcular', [AverageController::class, 'calculate'])->name('averages.process');

Route::get('/historial-promedios', function () {
    $grades = \App\Models\Grade::where('calculation_type', 'promedios')
                ->orderBy('created_at', 'desc')
                ->paginate(5);
    return view('history', compact('grades'));
})->name('history');

// Rutas para Profesores (agrupadas con prefijo)
Route::prefix('profesores')->group(function () {
    // Listado principal
    Route::get('/', [ProfesorController::class, 'index'])->name('profesores.index');
    
    // Creación y edición
    Route::get('/crear', [ProfesorController::class, 'create'])->name('profesores.create');
    Route::post('/', [ProfesorController::class, 'store'])->name('profesores.store');
    Route::get('/{id}/edit', [ProfesorController::class, 'edit'])->name('profesores.edit');
    Route::put('/{id}', [ProfesorController::class, 'update'])->name('profesores.update');
    Route::delete('/{id}', [ProfesorController::class, 'destroy'])->name('profesor_destroy');
    
    // Detalle y semestres
    Route::get('/{id}', [ProfesorController::class, 'show'])->name('profesores.show');
    Route::get('/{id}/semestres', [ProfesorController::class, 'editSemestres'])->name('profesores.semestres.edit');
    Route::post('/{id}/semestres', [ProfesorController::class, 'updateSemestres'])->name('profesores.semestres.update');
});

// Autenticación (fuera del grupo 'profesores')
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Rutas para el crud de usuarios
Route::name('users')->get('/users',[AuthController::class,'users'] );
Route::name('users_borrar')->get('/users_borar/{id}',[AuthController::class,'users_borrar'] );

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // Contratos - IA
    Route::get('/contracts/analyze', [ContratoIAController::class, 'form'])->name('contracts.analyze.form');
    Route::post('/contracts/analyze/process', [ContratoIAController::class, 'process'])->name('contracts.analyze.process');
});

// Recuperación de contraseña
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');