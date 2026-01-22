<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\AboutHeroController;
use App\Http\Controllers\Admin\ContactSettingsController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Auth\LoginController;

use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/about', [AboutController::class,'index'])->name('about');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [HomeController::class, 'dashboard'])->name('dashboard');
    
    // Content Management
    Route::resource('projects', ProjectController::class);
    Route::resource('services', ServiceController::class);
    Route::post('services/update-settings', [ServiceController::class, 'updateSettings'])->name('services.update-settings');
    Route::resource('contacts', AdminContactController::class)->only(['index', 'show', 'destroy'])->parameters(['contacts' => 'message']);
    
    // Search
    Route::get('search', [SearchController::class, 'index'])->name('search');
    Route::get('search-api', [SearchController::class, 'api'])->name('search.api');
    
    // About & Hero management
    Route::get('about-hero', [AboutHeroController::class, 'index'])->name('about-hero.index');
    Route::post('about-hero', [AboutHeroController::class, 'update'])->name('about-hero.update');
    Route::post('about-hero/add-slide', [AboutHeroController::class, 'addSlide'])->name('about-hero.add-slide');
    Route::delete('about-hero/slide/{slideId}', [AboutHeroController::class, 'deleteSlide'])->name('about-hero.delete-slide');
    
    // Contact Settings
    Route::get('contact-settings', [ContactSettingsController::class, 'index'])->name('contact-settings.index');
    Route::post('contact-settings', [ContactSettingsController::class, 'update'])->name('contact-settings.update');
});