<?php

use App\Http\Controllers\Workgroup\PayrollController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal',
], function ($router) {

    Route::get('{wg}/payroll-summaries', [PayrollController::class, 'payrollSummaries'])->name('wg.payrollSummaries');

    //Payroll Preparation Routes Starts Here

    Route::get('/{wg}/prepare-payroll', [PayrollController::class, 'preparePayroll'])->name('wg.preparePayroll');

    Route::get('/finalize-payroll-prep/{id}', [PayrollController::class, 'finalizePayrollPreparation'])->name('wg.finalizePayrollPreparation');

    Route::get('/{wg}/payroll-details/{id}', [PayrollController::class, 'payrollPrepDetails'])->name('wg.payrollPrepDetails');

    Route::post('/configure-payroll', [PayrollController::class, 'configurePayroll'])->name('wg.configurePayroll');

    Route::post('/submit-payroll', [PayrollController::class, 'submitPayroll'])->name('wg.submitPayroll');

});
