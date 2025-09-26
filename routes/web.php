<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FlightController;
use App\Models\Voyage;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;   // ✅ Ajouté
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ➜ Page d'accueil : redirige vers login Breeze
Route::redirect('/', '/login');

// ➜ Home → Dashboard (Inertia)
Route::get('/home', function () {
    return Inertia::render('Dashboard', [
        'auth' => ['user' => Auth::user()],
    ]);
})->middleware(['auth', 'verified'])->name('home');

// ➜ Dashboard (alias si besoin)
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard', [
        'auth' => ['user' => Auth::user()],
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

// ➜ Liste des voyages (Blade classique)
//Route::get('/voyages', function () {
   // return view('voyages', [
   //     'voyages' => Voyage::all(),
   // ]);
//})->middleware('auth')->name('voyages.index');

Route::get('/api/voyages', function () {
    return Voyage::all();
});

// ➜ Réservations (utilisateur authentifié)
Route::middleware('auth')->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{id}', [ReservationController::class, 'show'])->name('reservations.show');
});

// ➜ Réservations / vols (admin uniquement)
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

    Route::get('/flight/create', [FlightController::class, 'create'])->name('flights.create');
});

// ➜ Profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ➜ Auth Breeze (login/register/password…)
require __DIR__.'/auth.php';

// ➜ Pages supplémentaires via Inertia
Route::get('/signup', fn () => Inertia::render('Auth/Register'))->name('signup');
Route::get('/reservation', fn () => Inertia::render('Reservation'))->name('reservation');


Route::get('/register', function () {
    return Inertia::render('Auth/Register');
})->name('register');

Route::get('/login', function () {
    return Inertia::render('Auth/Login');
})->name('login');

Route::get('/reservations', function () {
    return Inertia::render('Reservation');
})->name('reservations.index');
