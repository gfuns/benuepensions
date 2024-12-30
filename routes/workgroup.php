<?php

use App\Http\Controllers\Workgroup\AdminController;
use App\Http\Controllers\Workgroup\ReportsController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal',
    'middleware' => ['ensureworkgroup'],
], function ($router) {

    Route::get('/dashboard/{wg}', [AdminController::class, 'dashboard'])->name('wg.dashboard');

    Route::get('/verification/configuration/{wg}', [AdminController::class, 'verificationConfig'])->name('wg.verificationConfig');

    Route::get('/change-password', [AdminController::class, 'changePassword'])->name('wg.changePassword');

    Route::post('/update-password', [AdminController::class, 'updatePassword'])->name('wg.updatePassword');

    Route::get('/administrators/{wg}', [AdminController::class, 'administrators'])->name('wg.administrators');

    Route::post('/store-admin', [AdminController::class, 'storeAdmin'])->name('wg.storeAdmin');

    Route::post('/update-admin', [AdminController::class, 'updateAdmin'])->name('wg.updateAdmin');

    Route::get('/suspend-admin/{id}', [AdminController::class, 'suspendAdmin'])->name('wg.suspendAdmin');

    Route::get('/activate-admin/{id}', [AdminController::class, 'activateAdmin'])->name('wg.activateAdmin');

    Route::get('/payroll/[wg}', [AdminController::class, 'payroll'])->name('wg.payroll');

    Route::get('/pensioners/incoming/{wg}', [AdminController::class, 'incomingPensioners'])->name('wg.incomingPensioners');

    Route::get('/pensioners/uncaptured/{wg}', [AdminController::class, 'uncapturedPensioners'])->name('wg.uncapturedPensioners');

    Route::post('/pensioners/import', [AdminController::class, 'importPensioners'])->name('wg.importPensioners');

    Route::get('/pensionerUploadReport/{wg}/{session}', [AdminController::class, 'pensionerUploadReport'])->name('wg.pensionerUploadReport');

    Route::get('/screenPensionerUpload/{wg}/{session}', [AdminController::class, 'screenPensionerUpload'])->name('wg.screenPensionerUpload');

    Route::post('/updatePensionerUploadData', [AdminController::class, 'updatePensionerUploadData'])->name('wg.updatePensionerUploadData');

    Route::get('/finalizePensionerDataUpload/{wg}/{session}', [AdminController::class, 'finalizePensionerDataUpload'])->name('wg.finalizePensionerDataUpload');

    Route::get('/pensioners/search/{wg}', [AdminController::class, 'findPensioner'])->name('wg.findPensioner');

    Route::post('/searchPensioner', [AdminController::class, 'searchPensioner'])->name('wg.searchPensioner');

    Route::get('/captured-pensioners/{wg}', [AdminController::class, 'capturedPensioners'])->name('wg.capturedPensioners');

    Route::get('/pensioner/details/{wg}/{pensioner}', [AdminController::class, 'pensionerDetails'])->name('wg.pensionerDetails');

    Route::get('/captured-pensioners/{wg}/{pensioner}', [AdminController::class, 'pensionerDetails'])->name('wg.pensionerDetails');

    Route::get('/pensioner/print-slip/{wg}/{pensioner}', [AdminController::class, 'printPensionerSlip'])->name('wg.printPensionerSlip');

    Route::get('/pensioner/payments/history/{wg}/{pensioner}', [AdminController::class, 'viewPensionerPaymentsHistory'])->name('wg.viewPensionerPaymentsHistory');

    Route::get('/pensioners/payment/records/{wg}', [AdminController::class, 'viewPaymentRecords'])->name('wg.viewPaymentRecords');

    Route::get('/pensioner/edit/{wg}/{pensioner}', [AdminController::class, 'editPensionerDetails'])->name('wg.editPensionerDetails');

    Route::post('/pensioner/update', [AdminController::class, 'updatePensionerDetails'])->name('wg.updatePensionerDetails');

    Route::get('/reports/{wg}', [AdminController::class, 'reports'])->name('wg.reports');

    Route::group([
        'prefix' => 'reports',
    ], function ($router) {
        Route::get('/pensioners/{wg}', [ReportsController::class, 'allPensioners'])->name('report.allPensioners');
        Route::get('/pensioners/captured/{wg}', [ReportsController::class, 'capturedPensioners'])->name('report.capturedPensioners');
        Route::get('/pensioners/uncaptured/{wg}', [ReportsController::class, 'uncapturedPensioners'])->name('report.uncapturedPensioners');
        Route::get('/pensioners/verified/{wg}', [ReportsController::class, 'verifiedPensioners'])->name('report.verifiedPensioners');
        Route::get('/pensioners/unverified/{wg}', [ReportsController::class, 'unverifiedPensioners'])->name('report.unverifiedPensioners');
        Route::get('/pensioners/category/{wg}/{category}', [ReportsController::class, 'pensionerByCategory'])->name('report.pensionerByCategory');
        Route::get('/pensioners/classification/{wg}/{classification}', [ReportsController::class, 'pensionerByClassification'])->name('report.pensionerByClassification');
        Route::get('/pensioners/classification/{wg}/{category}/{payroll}', [ReportsController::class, 'pensionerByPayroll'])->name('report.pensionerByPayroll');
        Route::get('/pensioners/catclass/{wg}/{category}/{classification}', [ReportsController::class, 'pensionerByCatClass'])->name('report.pensionerByCatClass');
    });
});
