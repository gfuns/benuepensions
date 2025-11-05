<?php

use App\Http\Controllers\Admin\PayrollController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'admin',
], function ($router) {

    Route::get('/paychart-config', [PayrollController::class, 'paychartConfiguration'])->name('admin.paychartConfig');

    Route::get('/workgroup-allowances/{id}', [PayrollController::class, 'workgroupAllowances'])->name('admin.workgroupAllowances');

    Route::post('/store-workgroup-allowance', [PayrollController::class, 'storeWorkgroupAllowance'])->name('admin.storeWorkgroupAllowance');

    Route::post('/update-workgroup-allowance', [PayrollController::class, 'updateWorkgroupAllowance'])->name('admin.updateWorkgroupAllowance');

    Route::get('/workgroup-deductions/{id}', [PayrollController::class, 'workgroupDeductions'])->name('admin.workgroupDeductions');

    Route::post('/store-workgroup-dedction', [PayrollController::class, 'storeWorkgroupDeduction'])->name('admin.storeWorkgroupDeduction');

    Route::post('/update-workgroup-deduction', [PayrollController::class, 'updateWorkgroupDeduction'])->name('admin.updateWorkgroupDeduction');

});
