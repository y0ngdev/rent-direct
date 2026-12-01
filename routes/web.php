<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PhotoCreditsController;
use App\Http\Controllers\VerificationDocumentController;
use App\Models\Verification;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('credits', PhotoCreditsController::class)->name('credits');

Route::livewire('homes', 'pages::listings.index')->name('listings.index');
Route::livewire('homes/{listing}', 'pages::listings.show')->whereNumber('listing')->name('listings.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::livewire('verification', 'pages::verification')->name('verification.edit');
    Route::get('verifications/{verification}/documents/{document}', VerificationDocumentController::class)
        ->whereIn('document', array_keys(Verification::DOCUMENTS))
        ->name('verification.document');

    Route::livewire('messages', 'pages::messages.index')->name('messages.index');
    Route::livewire('messages/{conversation}', 'pages::messages.show')->whereNumber('conversation')->name('messages.show');
    Route::livewire('deals', 'pages::deals')->name('deals.index');
    Route::livewire('alerts', 'pages::alerts')->name('alerts.index');

    Route::livewire('landlord/listings', 'pages::landlord.listings')->name('landlord.listings');
    Route::livewire('landlord/listings/create', 'pages::landlord.listing-form')->name('landlord.listings.create');
    Route::livewire('landlord/listings/{listing}/edit', 'pages::landlord.listing-form')->whereNumber('listing')->name('landlord.listings.edit');

    Route::livewire('admin/verifications', 'pages::admin.verifications')
        ->can('viewAny', Verification::class)
        ->name('admin.verifications');
});

require __DIR__.'/settings.php';
