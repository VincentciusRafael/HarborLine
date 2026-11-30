<?php

use App\Http\Controllers\Panel\AuditLogController;
use App\Http\Controllers\Panel\ConsentController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\GuideController;
use App\Http\Controllers\Panel\ModerationController;
use App\Http\Controllers\Panel\OpportunityController;
use App\Http\Controllers\Panel\OrganizerOpportunityController;
use App\Http\Controllers\Panel\PeerDiscoveryController;
use App\Http\Controllers\Panel\ProfileController;
use App\Http\Controllers\Panel\ResourceSuggestionController;
use App\Http\Controllers\Panel\SavedOpportunityController;
use App\Http\Controllers\Panel\SettingsController;
use App\Http\Controllers\Panel\UserController;
use App\Http\Controllers\Panel\UserImportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'terms.accepted'])->prefix('panel')->group(function () {
    Route::get('/', DashboardController::class)->name('panel.dashboard');

    Route::get('profile', [ProfileController::class, 'edit'])->name('panel.profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('panel.profile.update');

    Route::get('guides', [GuideController::class, 'index'])->name('panel.guides.index');
    Route::get('guides/{key}', [GuideController::class, 'show'])->name('panel.guides.show');

    Route::middleware('permission:opportunities.manage')->prefix('opportunities')->group(function () {
        Route::get('mine', [OrganizerOpportunityController::class, 'index'])->name('panel.opportunities.mine.index');
        Route::get('create', [OrganizerOpportunityController::class, 'create'])->name('panel.opportunities.create');
        Route::post('/', [OrganizerOpportunityController::class, 'store'])->name('panel.opportunities.store');
        Route::get('{opportunity}/edit', [OrganizerOpportunityController::class, 'edit'])->name('panel.opportunities.edit');
        Route::put('{opportunity}', [OrganizerOpportunityController::class, 'update'])->name('panel.opportunities.update');
    });

    Route::middleware('permission:opportunities.view')->group(function () {
        Route::get('opportunities', [OpportunityController::class, 'index'])->name('panel.opportunities.index');
        Route::get('opportunities/{opportunity}', [OpportunityController::class, 'show'])->name('panel.opportunities.show');
    });

    Route::post('opportunities/{opportunity}/resources', [ResourceSuggestionController::class, 'store'])
        ->middleware('permission:resources.suggest')
        ->name('panel.resources.suggest');

    Route::get('saved', [SavedOpportunityController::class, 'index'])->name('panel.saved.index');
    Route::put('saved/{opportunity}', [SavedOpportunityController::class, 'store'])->name('panel.saved.store');
    Route::delete('saved/{opportunity}', [SavedOpportunityController::class, 'destroy'])->name('panel.saved.destroy');

    Route::middleware('permission:peers.view')->group(function () {
        Route::get('peers', [PeerDiscoveryController::class, 'index'])->name('panel.peers.index');
    });

    Route::middleware('permission:opportunities.moderate')->prefix('moderation')->group(function () {
        Route::get('/', [ModerationController::class, 'index'])->name('panel.moderation.index');
        Route::post('opportunities/{opportunity}/approve', [ModerationController::class, 'approveOpportunity'])->name('panel.moderation.opportunities.approve');
        Route::post('opportunities/{opportunity}/reject', [ModerationController::class, 'rejectOpportunity'])->name('panel.moderation.opportunities.reject');
        Route::post('resources/{resource}/approve', [ModerationController::class, 'approveResource'])->name('panel.moderation.resources.approve');
        Route::post('resources/{resource}/reject', [ModerationController::class, 'rejectResource'])->name('panel.moderation.resources.reject');
        Route::delete('resources/{resource}', [ModerationController::class, 'destroyResource'])->name('panel.moderation.resources.destroy');
    });

    Route::middleware('role:superadmin')->prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('panel.users.index');
        Route::post('/', [UserController::class, 'store'])->name('panel.users.store');
        Route::post('{user}/resend', [UserController::class, 'resend'])->name('panel.users.resend');
        Route::post('{user}/deactivate', [UserController::class, 'deactivate'])->name('panel.users.deactivate');
        Route::post('{user}/reactivate', [UserController::class, 'reactivate'])->name('panel.users.reactivate');

        Route::post('import', [UserImportController::class, 'store'])->name('panel.users.imports.store');
        Route::get('import/{import}', [UserImportController::class, 'show'])->name('panel.users.imports.show');
    });

    Route::middleware('role:superadmin')->group(function () {
        Route::get('settings', [SettingsController::class, 'edit'])->name('panel.settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('panel.settings.update');
        Route::put('settings/llm', [SettingsController::class, 'updateLlm'])->name('panel.settings.llm.update');
        Route::post('settings/llm/test', [SettingsController::class, 'testLlmConnection'])->name('panel.settings.llm.test');

        Route::get('audit-log', [AuditLogController::class, 'index'])->name('panel.audit-log.index');
    });
});

// Outside terms.accepted on purpose — a user pending re-consent must still reach this page.
Route::middleware('auth')->prefix('panel')->group(function () {
    Route::get('consent', [ConsentController::class, 'show'])->name('consent.show');
    Route::post('consent', [ConsentController::class, 'accept'])->name('consent.accept');
});
