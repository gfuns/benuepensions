<?php

use App\Http\Controllers\workgroup\AdminController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal',
], function ($router) {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('wg.dashboard');

    Route::get('/change-password', [AdminController::class, 'changePassword'])->name('wg.changePassword');

    Route::post('/update-password', [AdminController::class, 'updatePassword'])->name('wg.updatePassword');

    Route::get('/administrators', [AdminController::class, 'administrators'])->name('wg.administrators');

    Route::post('/store-admin', [AdminController::class, 'storeAdmin'])->name('wg.storeAdmin');

    Route::post('/update-admin', [AdminController::class, 'updateAdmin'])->name('wg.updateAdmin');

    Route::get('/suspend-admin/{id}', [AdminController::class, 'suspendAdmin'])->name('wg.suspendAdmin');

    Route::get('/activate-admin/{id}', [AdminController::class, 'activateAdmin'])->name('wg.activateAdmin');

    Route::get('/reports', [AdminController::class, 'reports'])->name('wg.reports');

    Route::get('/payroll', [AdminController::class, 'payroll'])->name('wg.payroll');

    Route::get('/pensioners/incoming', [AdminController::class, 'incomingPensioners'])->name('wg.incomingPensioners');

    Route::get('/pensioners/uncaptured', [AdminController::class, 'uncapturedPensioners'])->name('wg.uncapturedPensioners');

    Route::post('/pensioners/import', [AdminController::class, 'importPensioners'])->name('wg.importPensioners');

    Route::get('/pensioners/search', [AdminController::class, 'findPensioner'])->name('wg.findPensioner');
});
