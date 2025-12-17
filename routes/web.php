<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Livewire Imports
|--------------------------------------------------------------------------
*/
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;

// User
use App\Livewire\Movies\Dashboard;
use App\Livewire\Movies\UserIndex;
use App\Livewire\Movies\Show;
use App\Livewire\User\Profile;

// Admin
use App\Livewire\Admin\Movies\Index as AdminMovieIndex;
use App\Livewire\Admin\Movies\Create as AdminMovieCreate;
use App\Livewire\Admin\Movies\Edit as AdminMovieEdit;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Livewire)
|--------------------------------------------------------------------------
*/
Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');

/*
|--------------------------------------------------------------------------
| Protected Routes (User)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // USER DASHBOARD
    Route::get('/dashboard', Dashboard::class)
        ->name('dashboard');

    // USER MOVIES
    Route::get('/movies', UserIndex::class)
        ->name('movies.index');

    Route::get('/movies/{movie:slug}', Show::class)
        ->name('movies.show');

    // USER PROFILE (kalau dipakai)
    Route::get('/profile', Profile::class)
        ->name('profile');

    // LOGOUT
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/movies', AdminMovieIndex::class)
            ->name('movies.index');

        Route::get('/movies/create', AdminMovieCreate::class)
            ->name('movies.create');

        Route::get('/movies/{movie}/edit', AdminMovieEdit::class)
            ->name('movies.edit');
    });
