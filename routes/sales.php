<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesStaffLoginController;
use App\Http\Controllers\Sales\SalesDashboardController;
use App\Http\Controllers\Sales\SalesEnquiryController;
use App\Http\Controllers\Sales\SalesNotificationController;
use App\Http\Middleware\EnsureSalesStaffActive;
Route::prefix('sales')->group(function () {
    Route::get('/login', [SalesStaffLoginController::class, 'showLoginForm'])->name('sale_staff.login');
    Route::post('/login', [SalesStaffLoginController::class, 'login'])->middleware('throttle:10,1')->name('sale_staff.login.submit');
    Route::middleware(['auth:sales_staff'])->group(function () {
        Route::post('/logout', [SalesStaffLoginController::class, 'logout'])->name('sales.logout');
        Route::middleware(EnsureSalesStaffActive::class)->name('sales.')->group(function () {
            Route::get('/dashboard', [SalesDashboardController::class, 'index'])->name('dashboard');
            Route::get('/enquiries', [SalesEnquiryController::class, 'index'])->name('enquiries.index');
            Route::get('/enquiries/{enquiry}', [SalesEnquiryController::class, 'show'])->name('enquiries.show');
            Route::post('/enquiries/{enquiry}/register', [SalesEnquiryController::class, 'register'])->name('enquiries.register');
            Route::post('/enquiries/{enquiry}/followup', [SalesEnquiryController::class, 'storeFollowup'])->name('enquiries.followup.store');
            Route::get('/notifications', [SalesNotificationController::class, 'index'])->name('notifications.index');
            Route::post('/notifications/read-all', [SalesNotificationController::class, 'readAll'])->name('notifications.readAll');
            Route::post('/notifications/{id}/read', [SalesNotificationController::class, 'read'])->name('notifications.read');
        });
    });
});
