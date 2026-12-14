<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AnalyticsAuthController;
use App\Http\Controllers\AnalyticsOtpController;
use App\Http\Controllers\Admin\AdminSalesAnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Admin\AnalyticsController  as AdminAnalyticsController;
use App\Http\Controllers\AdsManagement\AdsAnalyticsController;

/*
|--------------------------------------------------------------------------
| Private Analytics Routes
|--------------------------------------------------------------------------
*/

if (config('analytics.enabled') && config('analytics.domain')) {

    Route::domain(config('analytics.domain'))->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Analytics Authentication
        |--------------------------------------------------------------------------
        */

        Route::get('/login', [
            AnalyticsAuthController::class, 'showLogin'
        ])->name('analytics.login')
          ->block(30, 30);


        Route::post('/login', [
            AnalyticsAuthController::class, 'login'
        ])->middleware('throttle:5,1,analytics-login:')
          ->name('analytics.login.post')
          ->block(30, 30);


        Route::post('/logout', [
            AnalyticsAuthController::class, 'logout'
        ])->name('analytics.logout')
          ->block(30, 30);


        /*
        |--------------------------------------------------------------------------
        | Authorized Analytics Users
        |--------------------------------------------------------------------------
        */

        Route::middleware([
            'auth:web',
            'analytics.owner'
        ])->group(function () {


            /*
            |--------------------------------------------------------------------------
            | Analytics OTP Verification
            |--------------------------------------------------------------------------
            */

            Route::get('/otp', [
                AnalyticsOtpController::class, 'show'
            ])->name('analytics.otp.show')
              ->block(30, 30);


            Route::post('/otp/send', [
                AnalyticsOtpController::class, 'sendOtp'
            ])->middleware('throttle:5,15,analytics-otp-send:')
              ->name('analytics.otp.send')
              ->block(30, 30);


            Route::post('/otp/verify', [
                AnalyticsOtpController::class, 'verifyOtp'
            ])->middleware('throttle:10,1,analytics-otp-verify:')
              ->name('analytics.otp.verify')
              ->block(30, 30);


            /*
            |--------------------------------------------------------------------------
            | Manual Analytics Lock
            |--------------------------------------------------------------------------
            */

            Route::post('/lock', [
                AnalyticsOtpController::class, 'lock'
            ])->name('analytics.lock')
              ->block(30, 30);


            /*
            |--------------------------------------------------------------------------
            | OTP Protected Analytics Routes
            |--------------------------------------------------------------------------
            */

            Route::middleware('analytics.otp')->group(function () {


                /*
                |--------------------------------------------------------------------------
                | User Activity Tracking
                |--------------------------------------------------------------------------
                */

                Route::post('/activity', [
                    AnalyticsAuthController::class, 'activity'
                ])->middleware('throttle:10,1,analytics-activity:')
                  ->name('analytics.activity')
                  ->block(30, 30);


                /*
                |--------------------------------------------------------------------------
                | Session Switcher
                |--------------------------------------------------------------------------
                */

                Route::post('/change-session', [
                    AnalyticsAuthController::class, 'changeSession'
                ])->name('analytics.change-session')
                  ->block(30, 30);


                /*
                |--------------------------------------------------------------------------
                | Main Dashboard
                |--------------------------------------------------------------------------
                */

                Route::get('/dashboard', [
                    DashboardController::class, 'index'
                ])->name('analytics.dashboard')
                  ->block(30, 30);


                /*
                |--------------------------------------------------------------------------
                | Admin Analytics
                |--------------------------------------------------------------------------
                */

                Route::prefix('admin')->group(function () {

                    Route::get('/analytics', [
                        AnalyticsController::class, 'index'
                    ])->name('analytics.index')
                      ->block(30, 30);

                    Route::get('/ads-analytics', [AdsAnalyticsController::class, 'index'])->name('ads.analytics');
                    Route::get('/all-analytics', [AdminAnalyticsController::class, 'index'])->name('admin.analytics');

                    

                });


                /*
                |--------------------------------------------------------------------------
                | Sales Analytics
                |--------------------------------------------------------------------------
                */

                Route::prefix('admin')
                    ->name('admin.')
                    ->group(function () {


                        Route::get('/sales-analytics', [
                            AdminSalesAnalyticsController::class, 'index'
                        ])->name('sales-analytics.index')
                          ->block(30, 30);


                        // Future admin analytics routes
                        // will be added here.


                    });


                /*
                |--------------------------------------------------------------------------
                | Other Private Analytics Routes
                |--------------------------------------------------------------------------
                */

                // Future analytics routes will be added here.


            });


        });


    });

}