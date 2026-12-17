<?php

use App\Http\Controllers\Admin\GlobalSearchController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/global-search')->name('admin.global-search.')
    ->middleware(['auth:web', 'throttle:60,1'])->group(function () {
        Route::get('/', [GlobalSearchController::class, 'index'])->name('index');
        Route::get('/{group}/{id}', [GlobalSearchController::class, 'show'])
            ->whereIn('group', ['students', 'employees'])->whereNumber('id')->name('show');
    });
