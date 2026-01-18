<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProfileController;
use App\Models\Kontak;
use App\Models\Skill;
use App\Models\Project;

use App\Http\Controllers\PasswordResetController;

// =============== AUTH ===============
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =============== PASSWORD RESET ===============
Route::get('/password/forgot', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/password/email', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [PasswordResetController::class, 'resetPassword'])->name('password.update');


// =============== PUBLIC ROUTES (TIDAK PERLU LOGIN) ===============
Route::get('/', function () {
    $projects = Project::orderBy('completed_at', 'desc')->get();
    return view('portfolio-home', ['title' => 'Home', 'projects' => $projects]);
});

Route::get('/about', function () {
    return view('about', ['title' => 'About Me']);
});

Route::get('/hobi', function () {
    return view('hobi', ['title' => 'Hobby']);
});

Route::get('/kontak', function () {
    return view('kontak', ['title' => 'Contact']);
});

Route::get('/skills', function () {
    $skills = Skill::orderBy('category')->get();
    return view('portfolio-skills', ['title' => 'Keahlian', 'skills' => $skills]);
});

Route::get('/projects', function () {
    $projects = Project::orderByDesc('completed_at')->get();
    return view('portfolio-projects', ['title' => 'Projects', 'projects' => $projects]);
});

// Contact Form Submit (Public)
Route::post('/kontak/kirim', [KontakController::class, 'store']);

Route::get('/kontak/data', function () {
    return Kontak::all();
});


// =============== HALAMAN WAJIB LOGIN ===============
Route::middleware('auth')->group(function () {

    // =============== ADMIN ROUTES ===============
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Skills CRUD
        Route::resource('skills', SkillController::class);
        
        // Projects CRUD
        Route::resource('projects', ProjectController::class);
        
        // Contacts Management
        Route::get('/kontaks', [KontakController::class, 'index'])->name('kontaks.index');
        Route::delete('/kontaks/{id}', [KontakController::class, 'destroy'])->name('kontaks.destroy');
        
        // Profile Edit
        Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [AdminProfileController::class, 'update'])->name('profile.update');
    });

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // kontak CRUD
    Route::delete('/kontak/hapus/{id}', [KontakController::class, 'destroy']);


    Route::get('/posts', function () {
       return view('posts', [
         'title' => 'Blog',
         'posts' => [
              [
               'title' => 'Judul Artikel 1',
                  'author' => 'Aulia Andri',
                   'body' => 'Isi artikel pertama...'
               ],
                [
                    'title' => 'Judul Artikel 2',
                    'author' => 'Rais',
                    'body' => 'Isi artikel kedua...'
                ],
            ]
        ]);
    });
});