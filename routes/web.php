<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdvocateController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\DashboardController;

// Public marketing
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/how-it-works', [HomeController::class, 'howItWorks'])->name('how-it-works');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Auth pages (demo)
Route::get('/login', fn() => view('pages.login'))->name('login');
Route::get('/register', fn() => view('pages.register'))->name('register');
Route::get('/register/advocate', fn() => view('pages.register-advocate'))->name('register.advocate');

// Search & matching
Route::get('/search', [AdvocateController::class, 'search'])->name('advocates.search');
Route::get('/advocates', [AdvocateController::class, 'index'])->name('advocates.index');
Route::get('/advocates/{id}', [AdvocateController::class, 'show'])->name('advocates.show');

// Case posting
Route::get('/post-case', [CaseController::class, 'create'])->name('cases.create');
Route::get('/cases', [CaseController::class, 'index'])->name('cases.index');
Route::get('/cases/{id}', [CaseController::class, 'show'])->name('cases.show');

// Dashboards
Route::get('/dashboard', [DashboardController::class, 'litigant'])->name('dashboard');
Route::get('/dashboard/advocate', [DashboardController::class, 'advocate'])->name('dashboard.advocate');
Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');

// Proposals
Route::get('/proposals', fn() => view('pages.proposals'))->name('proposals');
Route::get('/messages', fn() => view('pages.messages'))->name('messages');
Route::get('/reviews', fn() => view('pages.reviews'))->name('reviews');
Route::get('/settings', fn() => view('pages.settings'))->name('settings');
