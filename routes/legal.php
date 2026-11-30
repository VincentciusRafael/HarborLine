<?php

use App\Http\Controllers\LegalController;
use Illuminate\Support\Facades\Route;

// Public — readable even when signed out, deactivated, or mid-consent (spec 8.1 E4/E7).
Route::get('terms', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('privacy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('sla', [LegalController::class, 'sla'])->name('legal.sla');
