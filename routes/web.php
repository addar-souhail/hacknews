<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// ==========================================
// ADMIN LOGIN
// ==========================================

Route::livewire('/admin/login', 'auth.admin-login')
    ->name('admin.login');


// ==========================================
// PROTECTED ADMIN ROUTES
// ==========================================

Route::middleware('admin')->group(function () {

    // Dashboard
    Route::livewire('/admin/dashboard', 'admin.dashboard')
        ->name('admin.dashboard');


    // Articles
    Route::livewire('/admin/articles', 'admin.articles.index')
        ->name('admin.articles.index');

    Route::livewire('/admin/articles/create', 'admin.articles.create')
        ->name('admin.articles.create');

    Route::livewire('/admin/articles/{article}/edit', 'admin.articles.edit')
        ->name('admin.articles.edit');


    // Categories
    Route::livewire('/admin/categories', 'admin.categories.index')
        ->name('admin.categories.index');


    // Tags
    Route::livewire('/admin/tags', 'admin.tags.index')
        ->name('admin.tags.index');


    // Sources
    Route::livewire('/admin/sources', 'admin.sources.index')
        ->name('admin.sources.index');


    // Logout
    Route::post('/admin/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');

    })->name('admin.logout');

});


// ==========================================
// PUBLIC WEBSITE ROUTES
// ==========================================

// Homepage
Route::livewire('/', 'home')
    ->name('home');

// Article Details
Route::livewire('/article/{slug}', 'article.show')
    ->name('article.show');

// Static public pages
Route::view('/about', 'pages.about', [
    'title' => 'About | HackNews',
    'metaDescription' => 'About HackNews: practical cybersecurity news and guides, written clearly for everyday readers.',
])->name('about');

Route::view('/contact', 'pages.contact', [
    'title' => 'Contact | HackNews',
    'metaDescription' => 'Contact HackNews with corrections, tips and questions.',
])->name('contact');

Route::view('/privacy', 'pages.privacy', [
    'title' => 'Privacy Policy | HackNews',
    'metaDescription' => 'How HackNews handles visitor data, cookies, analytics and advertising.',
])->name('privacy');
