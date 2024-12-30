<?php
use App\Http\Controllers\Workgroup\ReportsController;
use Illuminate\Support\Facades\Route;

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

    // Route::get('/pensioners/classification/{wg}/{category}/{payroll}', [ReportsController::class, 'pensionerByPayroll'])->name('report.pensionerByPayroll');

    Route::get('/pensioners/catclass/{wg}/{category}/{classification}', [ReportsController::class, 'pensionerByCatClass'])->name('report.pensionerByCatClass');

    Route::get('/pensioners/overpaid/{wg}', [ReportsController::class, 'overpaidPensioners'])->name('report.overpaidPensioners');

    Route::get('/pensioners/closed-files/{wg}', [ReportsController::class, 'closedFiles'])->name('report.closedFiles');

    Route::get('/pensioners/veripay/{wg}/{verification}/{payroll}', [ReportsController::class, 'pensionerByVeriPay'])->name('report.pensionerByVeriPay');

    Route::get('/pensioners/vericlass/{wg}/{verification}/{classification}', [ReportsController::class, 'pensionerByVeriClass'])->name('report.pensionerByVeriClass');

    Route::get('/pensioners/payroll/{wg}/{payroll}', [ReportsController::class, 'pensionerByPayroll'])->name('report.pensionerByPayroll');

    Route::get('/pensioners/catpay/{wg}/{category}/{payroll}', [ReportsController::class, 'pensionerByCatPay'])->name('report.pensionerByCatPay');
});
