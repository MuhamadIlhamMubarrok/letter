<?php

use App\Domains\Auth\Controllers\AuthController;
use App\Domains\Auth\Controllers\PasswordController;
use App\Domains\DigitalStory\Controllers\AdminOccasionController;
use App\Domains\DigitalStory\Controllers\AdminStoryController;
use App\Domains\DigitalStory\Controllers\AdminTrackController;
use App\Domains\DigitalStory\Controllers\CustomerIntakeController;
use App\Domains\DigitalStory\Controllers\PublicStoryController;
use App\Domains\ErpIntegration\Controllers\ErpRequestQueueController;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Dedicated CMS Root Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.digital-stories.index');
    }
    return redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| Digital Message & Wedding Invitation Public Viewer
| High-Entropy Slug Access Protected with Graceful Expiration
|--------------------------------------------------------------------------
*/
Route::get('/s/{slug}', [PublicStoryController::class, 'show'])->name('story.public.show');
Route::post('/s/{slug}/rsvp', [PublicStoryController::class, 'rsvp'])->middleware('throttle:15,1')->name('story.public.rsvp');

/*
|--------------------------------------------------------------------------
| Customer Self-Service Intake Form (Unique Token per Order)
|--------------------------------------------------------------------------
*/
Route::get('/isi-data/{token}', [CustomerIntakeController::class, 'show'])->name('story.intake.show');
Route::post('/isi-data/{token}', [CustomerIntakeController::class, 'store'])->middleware('throttle:20,1')->name('story.intake.store');
Route::get('/isi-data/{token}/selesai', [CustomerIntakeController::class, 'submitted'])->name('story.intake.submitted');

/*
|--------------------------------------------------------------------------
| Template Showcase & Live Demo Previews (Publicly Shareable with Clients)
|--------------------------------------------------------------------------
*/
Route::get('/preview/template/{templateKey}', [PublicStoryController::class, 'previewTemplate'])->name('story.public.preview');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes (Secret Endpoint & Brute-Force Rate Limiting)
|--------------------------------------------------------------------------
*/
$adminSecretPath = trim((string) config('app.admin_secret_path', 'portal-rahasia-florist'), '/');
if ($adminSecretPath === '') {
    $adminSecretPath = 'portal-rahasia-florist';
}

// Secret Login URL with rate limiting protection
Route::get('/' . $adminSecretPath, [AuthController::class, 'showLogin'])->name('login');
Route::post('/' . $adminSecretPath, [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');

// Standard aliases redirected to login
Route::get('/login', fn () => redirect()->route('login'));
Route::get('/admin/login', fn () => redirect()->route('login'))->name('admin.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Backoffice CMS Routes (Khusus Surat & Undangan Digital)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.digital-stories.index'));
    Route::get('/dashboard', fn () => redirect()->route('admin.digital-stories.index'))->name('dashboard');

    // Account Security & Change Password Management
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    // Antrian Request Surat Online dari BucketFlow ERP (Cross-DB Read-Only)
    Route::get('/erp-requests', [ErpRequestQueueController::class, 'index'])->name('erp-requests.index');
    Route::get('/erp-requests/summary', [ErpRequestQueueController::class, 'summary'])->name('erp-requests.summary');
    Route::post('/erp-requests/{trackingCode}/intake', [ErpRequestQueueController::class, 'createIntake'])->name('erp-requests.intake');

    // Digital Message & Wedding Invitation Engine (CMS Utama)
    Route::get('/templates', [AdminStoryController::class, 'templates'])->name('digital-stories.templates');
    Route::get('/occasions', [AdminOccasionController::class, 'index'])->name('occasions.index');
    Route::post('/occasions', [AdminOccasionController::class, 'store'])->name('occasions.store');
    Route::put('/occasions/{occasion}', [AdminOccasionController::class, 'update'])->name('occasions.update');
    Route::delete('/occasions/{occasion}', [AdminOccasionController::class, 'destroy'])->name('occasions.destroy');
    Route::get('/tracks', [AdminTrackController::class, 'index'])->name('tracks.index');
    Route::post('/tracks', [AdminTrackController::class, 'store'])->name('tracks.store');
    Route::delete('/tracks/{track}', [AdminTrackController::class, 'destroy'])->name('tracks.destroy');
    Route::get('/digital-stories/print-batch', [AdminStoryController::class, 'printBatch'])->name('digital-stories.print-batch');
    Route::get('/digital-stories/{digitalStory}/guests', [AdminStoryController::class, 'guestLinks'])->name('digital-stories.guests');
    Route::post('/digital-stories/{digitalStory}/guests', [AdminStoryController::class, 'saveGuests'])->name('digital-stories.guests.save');
    Route::get('/digital-stories/{digitalStory}/print', [AdminStoryController::class, 'printCard'])->name('digital-stories.print');
    Route::patch('/digital-stories/{digitalStory}/print-style', [AdminStoryController::class, 'savePrintStyle'])->name('digital-stories.print-style');
    Route::post('/digital-stories/{digitalStory}/extend', [AdminStoryController::class, 'extendDuration'])->name('digital-stories.extend');
    Route::patch('/digital-stories/{digitalStory}/fulfillment', [AdminStoryController::class, 'updateFulfillmentStatus'])->name('digital-stories.fulfillment');
    Route::post('/digital-stories/intake-link', [AdminStoryController::class, 'createIntake'])->name('digital-stories.intake.create');
    Route::post('/digital-stories/{digitalStory}/publish', [AdminStoryController::class, 'publish'])->name('digital-stories.publish');
    Route::post('/digital-stories/{digitalStory}/reopen-intake', [AdminStoryController::class, 'reopenIntake'])->name('digital-stories.intake.reopen');
    Route::resource('digital-stories', AdminStoryController::class);
});
