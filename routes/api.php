<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\VolunteerController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\ContactUsController;
use App\Http\Controllers\Api\InitiativeController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\AppointmentController;

use App\Http\Controllers\Api\ConstentTracker;

Route::post('/consent/store', [ConstentTracker::class, 'store']);
Route::get('/consent/{id}', [ConstentTracker::class, 'getById']);


Route::prefix('events')->group(function () {
    Route::post('/store', [EventController::class, 'store']);
    Route::get('/get', [EventController::class, 'index']);
    Route::post('/update', [EventController::class, 'update']);
    Route::delete('/delete/{id}', [EventController::class, 'destroy']);
    Route::get('/count/all', [EventController::class, 'count']);
});


Route::prefix('gallery')->group(function () {
    Route::post('/store', [GalleryController::class, 'store']);      // create
    Route::post('/get', [GalleryController::class, 'get']);          // list (latest first)
    Route::post('/update', [GalleryController::class, 'update']); // update
    Route::post('/delete/{id}', [GalleryController::class, 'destroy']); // delete
});


Route::prefix('team')->group(function () {
    Route::post('/store', [TeamController::class, 'store']);
    Route::post('/update', [TeamController::class, 'update']);
    Route::get('/get', [TeamController::class, 'index']);
    Route::delete('/delete/{id}', [TeamController::class, 'destroy']);
});

Route::prefix('volunteer')->group(function () {
    Route::post('/store', [VolunteerController::class, 'store']);
    Route::post('/update/{id}', [VolunteerController::class, 'update']);
    Route::get('/get', [VolunteerController::class, 'index']);
    Route::delete('/delete/{id}', [VolunteerController::class, 'destroy']);
    Route::get('/count', [VolunteerController::class, 'count']);
});

Route::prefix('feedback')->group(function () {
    Route::post('/store', [FeedbackController::class, 'store']);
    Route::post('/delete/{id}', [FeedbackController::class, 'destroy']);
    Route::post('/get', [FeedbackController::class, 'index']);
    Route::post('/status/{id}', [FeedbackController::class, 'updateStatus']);
    Route::get('/approved', [FeedbackController::class, 'approvedFeedback']);

});



Route::prefix('contact')->group(function () {
    Route::post('/store', [ContactUsController::class, 'store']);
    Route::post('/get', [ContactUsController::class, 'index']);
    Route::post('/delete/{id}', [ContactUsController::class, 'destroy']);
    Route::post('/status/{id}', [ContactUsController::class, 'updateStatus']);
});


Route::prefix('initiative')->group(function () {
    Route::post('/store', [InitiativeController::class, 'store']);
    Route::post('/update/{id}', [InitiativeController::class, 'update']);
    Route::post('/delete/{id}', [InitiativeController::class, 'destroy']);
    Route::post('/get', [InitiativeController::class, 'index']);
});


Route::prefix('blog')->group(function () {
    Route::post('/store', [BlogController::class, 'store']);
    Route::post('/get', [BlogController::class, 'index']);
    Route::post('/update/{id}', [BlogController::class, 'update']);
    Route::post('/delete/{id}', [BlogController::class, 'destroy']);
    Route::post('/status/{id}', [BlogController::class, 'updateStatus']);
});

Route::prefix('news')->group(function () {
    Route::post('/store', [NewsController::class, 'store']);
    Route::post('/get', [NewsController::class, 'index']);
    Route::post('/update/{id}', [NewsController::class, 'update']);
    Route::post('/delete/{id}', [NewsController::class, 'destroy']);
});


Route::post('/dashboard/overview', [DashboardController::class, 'overview']);

Route::prefix('notifications')->group(function () {
    Route::post('/latest', [NotificationController::class, 'latest']);
    Route::post('/read/{id}', [NotificationController::class, 'markRead']);
    Route::post('/read-all', [NotificationController::class, 'markAllRead']);
});



Route::prefix('donation')->group(function () {
    Route::post('/store', [DonationController::class, 'store']);
    Route::post('/get', [DonationController::class, 'index']);
});

Route::get('/donation-image/{filename}', function ($filename) {
    $path = public_path('uploads/donations/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Headers' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
    ]);
});

Route::post('/appointment/add', [AppointmentController::class, 'store']);
Route::get('/appointments', [AppointmentController::class, 'index']);