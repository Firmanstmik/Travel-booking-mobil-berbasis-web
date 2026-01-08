<?php

use App\Http\Controllers\Back\AboutSectionController;
use App\Http\Controllers\Back\AboutUsController as BackAboutUsController;
use App\Http\Controllers\Back\BlogController as BackBlogController;
use App\Http\Controllers\Back\BookingController as BackBookingController;
use App\Http\Controllers\Back\CarController;
use App\Http\Controllers\Back\CategoryController;
use App\Http\Controllers\Back\ContactController as BackContactController;
use App\Http\Controllers\Back\DashboardController;
use App\Http\Controllers\Back\FaqController;
use App\Http\Controllers\Back\FeatureController;
use App\Http\Controllers\Back\HeroController;
use App\Http\Controllers\Back\NotificationController;
use App\Http\Controllers\Back\ReviewController;
use App\Http\Controllers\Back\SettingController;
use App\Http\Controllers\Back\UserController;
use App\Http\Controllers\Front\AboutController;
use App\Http\Controllers\Front\BlogController;
use App\Http\Controllers\Front\BookingController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\HomePageController;
use App\Http\Controllers\Front\RentalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shared\AuthController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\RatingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ============================================================================
// LANGUAGE SWITCHING ROUTES
// ============================================================================

Route::get('/language/{locale}', [App\Http\Controllers\LanguageController::class, 'switchLanguage'])->name('language.switch');

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin login routes
    Route::get('/login', [App\Http\Controllers\AdminAuthController::class, 'showAdminLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\AdminAuthController::class, 'adminLogin'])->name('login.post');
    Route::post('/logout', [App\Http\Controllers\AdminAuthController::class, 'logout'])->name('logout');
    
    // Test export route without authentication
        Route::get('/bookings/export-test', [App\Http\Controllers\Admin\BookingController::class, 'export'])->name('bookings.export.test');
        Route::post('/bookings/auto-complete', [App\Http\Controllers\Admin\BookingController::class, 'autoCompleteBookings'])->name('bookings.auto-complete');
        Route::get('/bookings-test', [App\Http\Controllers\Admin\BookingController::class, 'test'])->name('bookings.test');
    
    // Admin dashboard routes (protected by admin middleware)
            Route::middleware(['auth', 'admin'])->group(function () {
                Route::get('/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard');
                Route::get('/dashboard/data', [App\Http\Controllers\AdminDashboardController::class, 'getDashboardData'])->name('dashboard.data');
                Route::get('/notifications', [App\Http\Controllers\AdminDashboardController::class, 'getNotifications'])->name('notifications');
                Route::patch('/payments/{id}/status', [App\Http\Controllers\AdminDashboardController::class, 'updatePaymentStatus'])->name('payments.updateStatus');
                
                // Admin Profile Routes
                Route::get('/profile', [App\Http\Controllers\AdminProfileController::class, 'index'])->name('profile');
                Route::put('/profile', [App\Http\Controllers\AdminProfileController::class, 'update'])->name('profile.update');
                Route::put('/profile/password', [App\Http\Controllers\AdminProfileController::class, 'updatePassword'])->name('profile.password');
                
                // Vehicle Management Routes
                Route::resource('vehicles', App\Http\Controllers\Admin\VehicleController::class);
                Route::patch('/vehicles/{vehicle}/units', [App\Http\Controllers\Admin\VehicleController::class, 'updateUnits'])->name('vehicles.updateUnits');
                Route::patch('/vehicles/{vehicle}/toggle-availability', [App\Http\Controllers\Admin\VehicleController::class, 'toggleAvailability'])->name('vehicles.toggleAvailability');
                Route::post('/vehicles/{vehicle}/assign-driver', [App\Http\Controllers\Admin\VehicleController::class, 'assignDriver'])->name('vehicles.assignDriver');
                Route::post('/vehicles/{vehicle}/unassign-driver', [App\Http\Controllers\Admin\VehicleController::class, 'unassignDriver'])->name('vehicles.unassignDriver');
                
                // Driver Management Routes
                Route::resource('drivers', App\Http\Controllers\Admin\DriverController::class);
                Route::get('/drivers/available', [App\Http\Controllers\Admin\DriverController::class, 'available'])->name('drivers.available');
                Route::patch('/drivers/{driver}/toggle-status', [App\Http\Controllers\Admin\DriverController::class, 'toggleStatus'])->name('drivers.toggleStatus');
                Route::patch('/drivers/{driver}/password', [App\Http\Controllers\Admin\DriverController::class, 'updatePassword'])->name('drivers.updatePassword');
                Route::post('/drivers/{driver}/assign-vehicle', [App\Http\Controllers\Admin\DriverController::class, 'assignVehicle'])->name('drivers.assignVehicle');
                Route::post('/drivers/{driver}/unassign-vehicle', [App\Http\Controllers\Admin\DriverController::class, 'unassignVehicle'])->name('drivers.unassignVehicle');
                
                // Booking Management Routes
                Route::resource('bookings', App\Http\Controllers\Admin\BookingController::class);
                Route::patch('/bookings/{booking}/status', [App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
                Route::patch('/bookings/{booking}/payment-status', [App\Http\Controllers\Admin\BookingController::class, 'updatePaymentStatus'])->name('bookings.updatePaymentStatus');
                Route::post('/bookings/{booking}/assign-driver', [App\Http\Controllers\Admin\BookingController::class, 'assignDriver'])->name('bookings.assignDriver');
                Route::post('/bookings/{booking}/check-driver-conflicts', [App\Http\Controllers\Admin\BookingController::class, 'checkDriverConflicts'])->name('bookings.checkDriverConflicts');
                Route::post('/bookings/{booking}/complete', [App\Http\Controllers\Admin\BookingController::class, 'complete'])->name('bookings.complete');
                Route::post('/bookings/{booking}/cancel', [App\Http\Controllers\Admin\BookingController::class, 'cancel'])->name('bookings.cancel');
                Route::post('/bookings/{booking}/remove-driver', [App\Http\Controllers\Admin\BookingController::class, 'removeDriver'])->name('bookings.removeDriver');
                Route::get('/bookings/export', [App\Http\Controllers\Admin\BookingController::class, 'export'])->name('bookings.export');
                Route::get('/bookings/stats', [App\Http\Controllers\Admin\BookingController::class, 'getStats'])->name('bookings.stats');
                Route::get('/bookings/available-cars', [App\Http\Controllers\Admin\BookingController::class, 'getAvailableCars'])->name('bookings.availableCars');
                Route::get('/bookings/available-cars-calendar', [App\Http\Controllers\Admin\BookingController::class, 'getAvailabilityCalendar'])->name('bookings.availabilityCalendar');
                
                // Finance Management Routes
                Route::prefix('finance')->name('finance.')->group(function () {
                    Route::get('/', [App\Http\Controllers\Admin\FinanceController::class, 'index'])->name('index');
                    Route::get('/chart-data', [App\Http\Controllers\Admin\FinanceController::class, 'getChartData'])->name('chart-data');
                    Route::get('/payments', [App\Http\Controllers\Admin\FinanceController::class, 'payments'])->name('payments');
                    Route::post('/payments', [App\Http\Controllers\Admin\FinanceController::class, 'store'])->name('payments.store');
                    Route::get('/payments/{payment}', [App\Http\Controllers\Admin\FinanceController::class, 'show'])->name('payments.show');
                    Route::patch('/payments/{payment}/status', [App\Http\Controllers\Admin\FinanceController::class, 'updatePaymentStatus'])->name('payments.updateStatus');
                    Route::get('/payments/{payment}/download-proof', [App\Http\Controllers\Admin\FinanceController::class, 'downloadProof'])->name('payments.downloadProof');
                    Route::delete('/payments/{payment}', [App\Http\Controllers\Admin\FinanceController::class, 'destroy'])->name('payments.destroy');
                    Route::get('/reports', [App\Http\Controllers\Admin\FinanceController::class, 'reports'])->name('reports');
                    Route::get('/export', [App\Http\Controllers\Admin\FinanceController::class, 'export'])->name('export');
                    
                    // Payment webhook and manual confirmation
                    Route::post('/webhook/bank', [App\Http\Controllers\Admin\PaymentWebhookController::class, 'handleBankPayment'])->name('webhook.bank');
                    Route::post('/confirm-manual', [App\Http\Controllers\Admin\PaymentWebhookController::class, 'confirmManualPayment'])->name('confirm.manual');
                    Route::get('/stats', [App\Http\Controllers\Admin\PaymentWebhookController::class, 'getPaymentStats'])->name('stats');
                });
                
                // Chat Management Routes
                Route::prefix('chat')->name('chat.')->group(function () {
                    Route::get('/', [App\Http\Controllers\Admin\ChatController::class, 'index'])->name('index');
                    Route::get('/{bookingId}', [App\Http\Controllers\Admin\ChatController::class, 'show'])->name('show');
                    Route::post('/', [App\Http\Controllers\Admin\ChatController::class, 'store'])->name('store');
                    Route::get('/{bookingId}/messages', [App\Http\Controllers\Admin\ChatController::class, 'getMessages'])->name('messages');
                    Route::get('/driver/{driverId}/messages', [App\Http\Controllers\Admin\ChatController::class, 'getDriverMessages'])->name('driverMessages');
                    Route::post('/mark-read', [App\Http\Controllers\Admin\ChatController::class, 'markAsRead'])->name('markRead');
                    Route::delete('/{id}', [App\Http\Controllers\Admin\ChatController::class, 'destroy'])->name('destroy');
                    Route::get('/stats/data', [App\Http\Controllers\Admin\ChatController::class, 'getStats'])->name('stats');
                });
                
                // Review Management Routes
                Route::prefix('reviews')->name('reviews.')->group(function () {
                    Route::get('/', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('index');
                    Route::get('/{id}', [App\Http\Controllers\Admin\ReviewController::class, 'show'])->name('show');
                    Route::delete('/{id}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('destroy');
                    Route::post('/{id}/approve', [App\Http\Controllers\Admin\ReviewController::class, 'approve'])->name('approve');
                    Route::post('/{id}/reject', [App\Http\Controllers\Admin\ReviewController::class, 'reject'])->name('reject');
                    Route::post('/bulk-update', [App\Http\Controllers\Admin\ReviewController::class, 'bulkUpdate'])->name('bulkUpdate');
                    Route::get('/stats/data', [App\Http\Controllers\Admin\ReviewController::class, 'getStats'])->name('stats');
                    Route::get('/car/{carId}', [App\Http\Controllers\Admin\ReviewController::class, 'getByCar'])->name('byCar');
                });
            });
});

// ============================================================================
// DRIVER AUTHENTICATION ROUTES
// ============================================================================

Route::prefix('driver')->name('driver.')->group(function () {
    // Driver login routes
    Route::get('/login', [App\Http\Controllers\AdminAuthController::class, 'showDriverLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\AdminAuthController::class, 'driverLogin'])->name('login.post');
    Route::post('/logout', [App\Http\Controllers\AdminAuthController::class, 'logout'])->name('logout');
    
    // Driver dashboard routes (protected by driver middleware)
    Route::middleware(['auth', 'driver'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\DriverDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/data', [App\Http\Controllers\DriverDashboardController::class, 'getDashboardData'])->name('dashboard.data');
        Route::patch('/status', [App\Http\Controllers\DriverDashboardController::class, 'updateDriverStatus'])->name('status.update');
        Route::patch('/bookings/{id}/status', [App\Http\Controllers\DriverDashboardController::class, 'updateBookingStatus'])->name('bookings.updateStatus');
        Route::patch('/vehicles/{id}/availability', [App\Http\Controllers\DriverDashboardController::class, 'updateVehicleAvailability'])->name('vehicles.updateAvailability');
        
        // Driver Chat Routes
        Route::prefix('chat')->name('chat.')->group(function () {
            Route::get('/', [App\Http\Controllers\Driver\DriverChatController::class, 'index'])->name('index');
            Route::get('/{bookingId}', [App\Http\Controllers\Driver\DriverChatController::class, 'show'])->name('show');
            Route::post('/send', [App\Http\Controllers\Driver\DriverChatController::class, 'store'])->name('store');
            Route::get('/{bookingId}/messages', [App\Http\Controllers\Driver\DriverChatController::class, 'getMessages'])->name('messages');
            Route::post('/mark-read', [App\Http\Controllers\Driver\DriverChatController::class, 'markAsRead'])->name('markRead');
        });
        
        // Driver Vehicle Management Routes
        Route::prefix('vehicles')->name('vehicles.')->group(function () {
            Route::patch('/{id}/update-availability', [App\Http\Controllers\DriverDashboardController::class, 'updateVehicleAvailability'])->name('updateAvailability');
        });
        
        // Driver Booking Management Routes
        Route::prefix('bookings')->name('bookings.')->group(function () {
            Route::patch('/{id}/update-status', [App\Http\Controllers\DriverDashboardController::class, 'updateBookingStatus'])->name('updateStatus');
        });
        
        // Driver Profile Routes
        Route::get('/profile', [App\Http\Controllers\DriverProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [App\Http\Controllers\DriverProfileController::class, 'update'])->name('profile.update');
        Route::put('/password', [App\Http\Controllers\DriverProfileController::class, 'updatePassword'])->name('password.update');
        
        // Other driver routes
        Route::get('/bookings', function() { return view('driver.bookings'); })->name('bookings');
    });
});

// ============================================================================
// FRONTEND ROUTES
// ============================================================================

// Homepage
Route::get('/', [HomePageController::class, 'index'])->name('homepage');

// System Test Route
Route::get('/test-system', function () {
    return view('test-system');
})->name('test.system');

// ============================================================================
// TRAVEL BOOKING ROUTES
// ============================================================================

// Travel Booking Routes
Route::prefix('travel')->name('travel.')->group(function () {
    // Test route
    Route::get('/test', function () {
        return view('travel.test');
    })->name('test');
    
    // Recommendation/Blog routes
    Route::get('/recommendation', [BlogController::class, 'index'])->name('recommendation');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog');
    
    // Booking routes
    Route::get('/booking/create', [App\Http\Controllers\TravelBookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/store', [App\Http\Controllers\TravelBookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{id}', [App\Http\Controllers\TravelBookingController::class, 'show'])->name('booking.show');
    Route::patch('/booking/{id}/status', [App\Http\Controllers\TravelBookingController::class, 'updateStatus'])->name('booking.updateStatus');
    
    // Payment routes
    Route::get('/payment/{bookingId}', [App\Http\Controllers\TravelPaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{bookingId}/store', [App\Http\Controllers\TravelPaymentController::class, 'store'])->name('payment.store');
    Route::get('/payment/{paymentId}/success', [App\Http\Controllers\TravelPaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/failed', [App\Http\Controllers\TravelPaymentController::class, 'failed'])->name('payment.failed');
    Route::patch('/payment/{paymentId}/status', [App\Http\Controllers\TravelPaymentController::class, 'updateStatus'])->name('payment.updateStatus');
    
    // Bank payment routes
    Route::get('/payment/bank/{bookingId?}', [App\Http\Controllers\TravelPaymentController::class, 'showBankForm'])->name('payment.bank');
    Route::post('/payment/bank/{bookingId?}/store', [App\Http\Controllers\TravelPaymentController::class, 'storeBankPayment'])->name('payment.bank.store');
});

// About page
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Rental/Car pages
Route::get('/rental', [RentalController::class, 'index'])->name('rental');
Route::get('/detail', [RentalController::class, 'detail'])->name('detail');
Route::get('/booking', [RentalController::class, 'booking'])->name('booking');
Route::get('cars/{slug}', [RentalController::class, 'detail'])->name('vehicle.details');

// Rental Booking Routes
Route::get('/rental/booking', [RentalController::class, 'booking'])->name('rental.booking');
Route::post('/rental/booking', [RentalController::class, 'storeBooking'])->name('rental.booking.store');
Route::get('/rental/booking/success/{booking}', [RentalController::class, 'bookingSuccess'])->name('rental.booking.success');
Route::get('/cars/category/{slug}', [RentalController::class, 'showByCategory'])->name('cars.byCategory');
Route::post('/car-request', [RentalController::class, 'store'])->name('car.request.store');
Route::get('/car-price/{id}', [HomePageController::class, 'getCarPrice']);

// Blog routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blogdetail', [BlogController::class, 'detail'])->name('blog.detail');

// Contact routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/savereport', [ContactController::class, 'store'])->name('report.store');

// Booking routes
Route::get('/bookings/create/{car_slug?}', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
Route::post('/create-booking', [BookingController::class, 'createBooking']);
Route::post('/reviews/store', [BookingController::class, 'storeReview'])->name('reviews.store.booking');

// Alternative booking routes (for backward compatibility)
Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/create/{car:slug}', function ($car) {
        return view('booking.create', compact('car'));
    })->name('create');
    
    Route::get('/{car:slug}', function ($car) {
        return view('booking.create', compact('car'));
    })->name('show');
});

// ============================================================================
// API ROUTES FOR AJAX REQUESTS
// ============================================================================

Route::prefix('api/cars')->name('api.cars.')->group(function () {
    Route::get('/data', [CarController::class, 'getCarsData'])->name('data');
    Route::get('/types', [CarController::class, 'getCarTypes'])->name('types');
    Route::get('/featured/{limit?}', [CarController::class, 'getFeaturedCars'])->name('featured');
    Route::get('/{car:slug}/whatsapp', [CarController::class, 'whatsappBooking'])->name('whatsapp');
    Route::post('/{car:slug}/whatsapp-redirect', [CarController::class, 'redirectToWhatsApp'])->name('whatsapp.redirect');
});

// ============================================================================
// AUTHENTICATION ROUTES
// ============================================================================

Route::middleware('web')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ============================================================================
// PROFILE ROUTES (AUTHENTICATED)
// ============================================================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================================================================
// ADMIN DASHBOARD ROUTES (AUTHENTICATED & VERIFIED)
// ============================================================================

Route::middleware(['auth', 'verified'])->prefix('/dashboard')->group(function () {
    // Dashboard
    Route::get('/index', [DashboardController::class, 'index'])->name('dashboard.index');
    
    // Booking management
    Route::get('/bookings', [BackBookingController::class, 'index'])->name('bookings');
    Route::get('/bookings/{id}', [BackBookingController::class, 'detail'])->name('bookings.detail');
    Route::get('/requests', [BackBookingController::class, 'CarRequest'])->name('requests');
    Route::get('/requests/{id}', [BackBookingController::class, 'show'])->name('requests.show');
    
    // User profile management
    Route::get('/edit_profile', [UserController::class, 'editUser'])->name('edit.profile');
    Route::put('/update_profile/{user}', [UserController::class, 'updateUser'])->name('update.profile');
    
    // Car management
    Route::resource('/cars', CarController::class);
    Route::post('/cars/upload-images', [CarController::class, 'uploadImages'])->name('cars.uploadImages');
    Route::post('/cars/remove-image', [CarController::class, 'removeImage'])->name('cars.removeImage');
    Route::get('/cars/add-images/{car}', [CarController::class, 'addImages'])->name('cars.addImages');
    
    // Content management
    Route::resource('/settings', SettingController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('/about_us', BackAboutUsController::class);
    Route::resource('blogs', BackBlogController::class)->names([
        'index' => 'blogs.index',
        'create' => 'blogs.create',
        'store' => 'blogs.store',
        'show' => 'blogs.show',
        'edit' => 'blogs.edit',
        'update' => 'blogs.update',
        'destroy' => 'blogs.destroy'
    ]);
    Route::post('image_upload', [BackBlogController::class, 'image_upload'])->name('image.upload');
    Route::post('image_delete', [BackBlogController::class, 'deleteImage'])->name('image.delete');
    Route::resource('/hero', HeroController::class);
    Route::resource('/abouts', AboutSectionController::class);
    Route::resource('/faqs', FaqController::class);
    Route::resource('/features', FeatureController::class);
    Route::resource('/users', UserController::class);
    Route::resource('/contacts', BackContactController::class);
    Route::resource('/reviews', ReviewController::class)->names([
        'index' => 'reviews.index',
        'create' => 'reviews.create',
        'store' => 'reviews.store',
        'show' => 'reviews.show',
        'edit' => 'reviews.edit',
        'update' => 'reviews.update',
        'destroy' => 'reviews.destroy'
    ]);
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'getNotifications']);
    Route::post('/notifications/clear', [NotificationController::class, 'clearAllNotifications']);
    
    // Driver routes removed - using Admin\DriverController instead
    Route::resource('/tours', TourController::class)->names([
        'index' => 'tours.admin.index',
        'create' => 'tours.admin.create',
        'store' => 'tours.admin.store',
        'show' => 'tours.admin.show',
        'edit' => 'tours.admin.edit',
        'update' => 'tours.admin.update',
        'destroy' => 'tours.admin.destroy'
    ]);
    Route::resource('/ratings', RatingController::class)->names([
        'index' => 'ratings.admin.index',
        'create' => 'ratings.admin.create',
        'store' => 'ratings.admin.store',
        'show' => 'ratings.admin.show',
        'edit' => 'ratings.admin.edit',
        'update' => 'ratings.admin.update',
        'destroy' => 'ratings.admin.destroy'
    ]);
    
    // Driver Management routes removed - using Admin\DriverController instead
    
    // Tour Management
    Route::get('/tours/search', [TourController::class, 'search'])->name('tours.admin.search');
    Route::get('/tours/category/{category}', [TourController::class, 'byCategory'])->name('tours.admin.category');
    Route::get('/tours/{tour}/book', [TourController::class, 'book'])->name('tours.admin.book');
    Route::get('/tours/{tour}/stats', [TourController::class, 'getStats'])->name('tours.admin.stats');
    Route::get('/featured-tours', [TourController::class, 'featured'])->name('tours.admin.featured');
    
    // Rating Management
    Route::get('/ratings/user-ratings', [RatingController::class, 'userRatings'])->name('ratings.admin.user-ratings');
    Route::get('/ratings/stats', [RatingController::class, 'getStats'])->name('ratings.admin.stats');
    Route::get('/ratings/list', [RatingController::class, 'getRatings'])->name('ratings.admin.list');
    Route::post('/ratings/{rating}/toggle-visibility', [RatingController::class, 'toggleVisibility'])->name('ratings.admin.toggle-visibility');
    Route::get('/ratings/form/{bookingId}', [RatingController::class, 'getRatingForm'])->name('ratings.admin.form');
});

// ============================================================================
// DRIVER PANEL ROUTES (REMOVED - Already handled in driver middleware group above)
// ============================================================================

// ============================================================================
// FRONTEND ROUTES (PUBLIC)
// ============================================================================

// Tour Routes
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/search', [TourController::class, 'search'])->name('tours.search');
Route::get('/tours/category/{category}', [TourController::class, 'byCategory'])->name('tours.category');
Route::get('/tours/{tour}', [TourController::class, 'show'])->name('tours.show');
Route::get('/featured-tours', [TourController::class, 'featured'])->name('tours.featured');

// Chat Routes (Authenticated Users)
Route::prefix('chat')->name('chat.')->middleware(['auth'])->group(function () {
    Route::get('/', [ChatController::class, 'index'])->name('index');
    Route::get('/{bookingId}', [ChatController::class, 'show'])->name('show');
    Route::post('/send', [ChatController::class, 'store'])->name('send');
    Route::get('/messages/{bookingId}', [ChatController::class, 'getMessages'])->name('messages');
    Route::post('/mark-read', [ChatController::class, 'markAsRead'])->name('mark-read');
    Route::get('/unread-count', [ChatController::class, 'getUnreadCount'])->name('unread-count');
});

// Rating Routes (Authenticated Users)
Route::prefix('ratings')->name('ratings.')->middleware(['auth'])->group(function () {
    Route::get('/create', [RatingController::class, 'create'])->name('create');
    Route::post('/', [RatingController::class, 'store'])->name('store');
    Route::get('/{rating}', [RatingController::class, 'show'])->name('show');
    Route::get('/{rating}/edit', [RatingController::class, 'edit'])->name('edit');
    Route::put('/{rating}', [RatingController::class, 'update'])->name('update');
    Route::delete('/{rating}', [RatingController::class, 'destroy'])->name('destroy');
    Route::get('/user/my-ratings', [RatingController::class, 'userRatings'])->name('user-ratings');
    Route::post('/{rating}/toggle-visibility', [RatingController::class, 'toggleVisibility'])->name('toggle-visibility');
    Route::get('/form/{bookingId}', [RatingController::class, 'getRatingForm'])->name('form');
});

// Public Rating Routes
Route::get('/ratings/stats', [RatingController::class, 'getStats'])->name('ratings.stats');
Route::get('/ratings/list', [RatingController::class, 'getRatings'])->name('ratings.list');

// ============================================================================
// STATIC DASHBOARD ROUTES (BACKWARD COMPATIBILITY)
// ============================================================================

// These routes are kept for backward compatibility but should be migrated
// to use the resource routes above for better organization.

Route::get('/dashboard/booking', function () {
    return view('back.booking.index');
});

Route::get('/dashboard/booking/detail', function () {
    return view('back.booking.detail');
});

Route::get('/dashboard/users/updateuser', function () {
    return view('back.users.edit_user');
});

Route::get('/dashboard/users/cars', function () {
    return view('back.car.index');
});

Route::get('/dashboard/cars/create', function () {
    return view('back.car.create');
});

Route::get('/dashboard/cars/edit', function () {
    return view('back.car.edit');
});

Route::get('/dashboard/cars/images', function () {
    return view('back.car.addimages');
});

Route::get('/dashboard/categories', function () {
    return view('back.category.index');
});

Route::get('/dashboard/categories/create', function () {
    return view('back.category.create');
});

Route::get('/dashboard/categories/edit', function () {
    return view('back.category.edit');
});

Route::get('/dashboard/about_us', function () {
    return view('back.about_us.index');
});

Route::get('/dashboard/about_us/create', function () {
    return view('back.about_us.create');
});

Route::get('/dashboard/about_us/edit', function () {
    return view('back.about_us.edit');
});

Route::get('/dashboard/blogs', function () {
    return view('back.blog.index');
})->name('blogs.static');

Route::get('/dashboard/blogs/create', function () {
    return view('back.blog.create');
})->name('blogs.create.static');

Route::get('/dashboard/blogs/edit', function () {
    return view('back.blog.edit');
})->name('blogs.edit.static');

Route::get('/dashboard/hero', function () {
    return view('back.hero.index');
});

Route::get('/dashboard/hero/create', function () {
    return view('back.hero.create');
});

Route::get('/dashboard/hero/edit', function () {
    return view('back.hero.edit');
});

Route::get('/dashboard/about_section', function () {
    return view('back.aboutsection.index');
});

Route::get('/dashboard/about_section/create', function () {
    return view('back.aboutsection.create');
});

Route::get('/dashboard/about_section/edit', function () {
    return view('back.aboutsection.edit');
});

Route::get('/dashboard/faqs', function () {
    return view('back.faqs.index');
});

Route::get('/dashboard/faqs/create', function () {
    return view('back.faqs.create');
});

Route::get('/dashboard/faqs/edit', function () {
    return view('back.faqs.edit');
});

Route::get('/dashboard/feature', function () {
    return view('back.feature.index');
});

Route::get('/dashboard/feature/create', function () {
    return view('back.feature.create');
});

Route::get('/dashboard/feature/edit', function () {
    return view('back.feature.edit');
});

Route::get('/dashboard/users', function () {
    return view('back.users.index');
});

Route::get('/dashboard/users/create', function () {
    return view('back.users.create');
});

Route::get('/dashboard/users/edit', function () {
    return view('back.users.edit');
});

Route::get('/dashboard/reviews', function () {
    return view('back.reviews.index');
});

Route::get('/dashboard/contacts', function () {
    return view('back.contacts.index');
});

// ============================================================================
// WHATSAPP BOT ROUTES - REMOVED
// ============================================================================

// AI Driver Management Routes - DISABLED
// Commented out as requested by user
// Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
//     Route::get('/ai-driver/management', [App\Http\Controllers\Admin\AIDriverController::class, 'index'])->name('admin.ai-driver.management');
//     Route::post('/ai-driver/activate', [App\Http\Controllers\Admin\AIDriverController::class, 'activateAI'])->name('admin.ai-driver.activate');
//     Route::post('/ai-driver/deactivate', [App\Http\Controllers\Admin\AIDriverController::class, 'deactivateAI'])->name('admin.ai-driver.deactivate');
//     Route::get('/ai-driver/status', [App\Http\Controllers\Admin\AIDriverController::class, 'getAIStatus'])->name('admin.ai-driver.status');
//     Route::post('/ai-driver/work-schedule', [App\Http\Controllers\Admin\AIDriverController::class, 'updateWorkSchedule'])->name('admin.ai-driver.work-schedule');
//     Route::get('/ai-driver/chat-logs', [App\Http\Controllers\Admin\AIDriverController::class, 'getChatLogs'])->name('admin.ai-driver.chat-logs');
//     Route::post('/ai-driver/test-ai', [App\Http\Controllers\Admin\AIDriverController::class, 'testAIResponse'])->name('admin.ai-driver.test-ai');
//     Route::get('/ai-driver/export', [App\Http\Controllers\Admin\AIDriverController::class, 'exportAIData'])->name('admin.ai-driver.export');
// });

// WhatsApp Cloud API Webhook Routes - REMOVED

// ============================================================================
// AUTHENTICATION ROUTES
// ============================================================================

// Test AI Driver Management Page (No Auth Required)
Route::get('/test-ai-page', function() {
    try {
        $drivers = \App\Models\Driver::all();
        return response()->json([
            'status' => 'success',
            'message' => 'AI Driver Management test page working',
            'drivers_count' => $drivers->count(),
            'drivers' => $drivers->map(function($driver) {
                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'phone' => $driver->phone,
                    'ai_status' => $driver->ai_status ?? 'inactive'
                ];
            })
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Test page failed: ' . $e->getMessage()
        ], 500);
    }
});

// Test AI Driver Management UI (No Auth Required)
Route::get('/test-ai-ui', function() {
    return view('test_ai_driver');
});

// Test AI Activation (No Auth Required)
Route::post('/test-ai-activate', function(\Illuminate\Http\Request $request) {
    try {
        $driverId = $request->input('driver_id', 1);
        $driver = \App\Models\Driver::find($driverId);
        
        if (!$driver) {
            return response()->json([
                'status' => 'error',
                'message' => 'Driver not found'
            ], 404);
        }
        
        // Simulate activation
        $driver->update(['ai_status' => 'activating']);
        
        // Dispatch job
        \App\Jobs\ActivateDriverAIJob::dispatch($driver);
        
        return response()->json([
            'status' => 'success',
            'message' => 'AI activation test successful for driver: ' . $driver->name,
            'driver_id' => $driver->id,
            'ai_status' => 'activating'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Activation test failed: ' . $e->getMessage()
        ], 500);
    }
});

require __DIR__ . '/auth.php';