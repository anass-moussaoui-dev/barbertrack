<?php

use Illuminate\Support\Facades\Route;

// Marketing / public pages (SEO)
Route::get('/', [App\Http\Controllers\Web\HomeController::class, 'index'])->name('home');
Route::get('/pricing', [\App\Http\Controllers\Web\PageController::class, 'pricing'])->name('pricing');
Route::get('/features', [\App\Http\Controllers\Web\PageController::class, 'features'])->name('features');
Route::get('/docs', [\App\Http\Controllers\Web\PageController::class, 'docs'])->name('docs');

// Public booking widget / landing booking page (no auth)
Route::get('/{slug}/book', [\App\Http\Controllers\Web\PublicBookingController::class, 'show'])->name('public.book');
Route::post('/{slug}/book', [\App\Http\Controllers\Web\PublicBookingController::class, 'store'])->name('public.book.store');

// Optional: serve built SPA shell if you host the frontend inside Laravel
// Route::view('/app/{any?}', 'app')->where('any', '.*');

// Webhooks (verify signatures, keep public)
Route::post('/webhooks/stripe', [\App\Http\Controllers\Webhooks\StripeController::class, 'handle'])->name('webhooks.stripe');
Route::post('/webhooks/whatsapp', [\App\Http\Controllers\Webhooks\WhatsAppController::class, 'handle'])->name('webhooks.whatsapp');
