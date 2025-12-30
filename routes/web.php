<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/users/{user:username}', [ProfileController::class, 'show'])->name('profile.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/news', [\App\Http\Controllers\NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [\App\Http\Controllers\NewsController::class, 'show'])->name('news.show');

Route::get('/faq', [\App\Http\Controllers\FaqController::class, 'index'])->name('faq.index');
Route::post('/faq/suggest', [\App\Http\Controllers\FaqController::class, 'suggest'])->name('faq.suggest');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::post('users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::patch('users/{user}/toggle-admin', [\App\Http\Controllers\Admin\UserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    
    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);
    
    Route::resource('faq-categories', \App\Http\Controllers\Admin\FaqCategoryController::class);
    Route::resource('faq-items', \App\Http\Controllers\Admin\FaqItemController::class);
    
    Route::get('faq-suggestions', [\App\Http\Controllers\Admin\FaqSuggestionController::class, 'index'])->name('faq-suggestions.index');
    Route::patch('faq-suggestions/{faqSuggestion}/approve', [\App\Http\Controllers\Admin\FaqSuggestionController::class, 'approve'])->name('faq-suggestions.approve');
    Route::patch('faq-suggestions/{faqSuggestion}/reject', [\App\Http\Controllers\Admin\FaqSuggestionController::class, 'reject'])->name('faq-suggestions.reject');
});


require __DIR__.'/auth.php';
