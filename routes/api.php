<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Shared\AuthController;
use App\Http\Controllers\Shared\BlogController;
use App\Http\Controllers\Shared\BookingController as SharedBookingController;
use App\Http\Controllers\Shared\CategoryController;
use App\Http\Controllers\Shared\RentalController;
use App\Http\Controllers\Api\CarApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\ReviewApiController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'getUser']);
    Route::get('/rental', [RentalController::class, 'index']);
    Route::get('/rental/{slug}', [RentalController::class, 'detail']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/allcategories', [CategoryController::class, 'allcategories']);
    Route::get('/categories/{slug}', [CategoryController::class, 'showByCategory']);
    Route::post('/create-booking', [SharedBookingController::class, 'createBooking']);
    Route::get('/booking', [SharedBookingController::class, 'index']);
    Route::get('/blogs', [BlogController::class, 'index']);
    Route::get('/blog/random', [BlogController::class, 'randomBlog']);
    Route::get('/blog/{slug}', [BlogController::class, 'show']);
    Route::get('/blogs/{slug}', [BlogController::class, 'showByCategory']);
    Route::patch('/updateuser/{user}', [AuthController::class, 'updateUser']);
});

Route::middleware('web')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
});

// WhatsApp webhook removed - Chatbot feature not used

// Public customer API (no auth) for cars and bookings
Route::prefix('cars')->group(function () {
    Route::get('/', [CarApiController::class, 'index']); // GET /api/cars
    Route::get('/{idOrSlug}', [CarApiController::class, 'show']); // GET /api/cars/:id
    Route::get('/{idOrSlug}/availability', [CarApiController::class, 'availability']); // GET /api/cars/:id/availability?start=YYYY-MM-DD&end=YYYY-MM-DD
});

Route::prefix('bookings')->group(function () {
    Route::get('/', [BookingApiController::class, 'index']); // GET /api/bookings
    Route::get('/{id}', [BookingApiController::class, 'show']); // GET /api/bookings/:id
    Route::post('/', [BookingApiController::class, 'store']); // POST /api/bookings
});

Route::prefix('reviews')->group(function () {
    Route::post('/store', [ReviewApiController::class, 'store']); // POST /api/reviews/store
});
