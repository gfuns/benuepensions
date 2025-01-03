<?php
use App\Http\Controllers\Workgroup\ReportsController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'reports',
    'middleware' => ['ensureworkgroup', "g2fa"],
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

    Route::get('/pensioners/lga/origin/{wg}', [ReportsController::class, 'pensionerByLgaOrigin'])->name('report.pensionerByLgaOrigin');

    Route::post('/pensioners/lgaOrigin', [ReportsController::class, 'searchByLgaOrigin'])->name('report.searchByLgaOrigin');

    Route::get('/pensioners/lgaorigin/{wg}/{lga}', [ReportsController::class, 'fetchByLgaOrigin'])->name('report.fetchByLgaOrigin');

    Route::get('/pensioners/lga/retirement/{wg}', [ReportsController::class, 'pensionerByLgaRetirement'])->name('report.pensionerByLgaRetirement');

    Route::post('/pensioners/lgaRetirement', [ReportsController::class, 'searchByLgaRetirement'])->name('report.searchByLgaRetirement');

    Route::get('/pensioners/lgaretirement/{wg}/{lga}', [ReportsController::class, 'fetchByLgaRetirement'])->name('report.fetchByLgaRetirement');

    Route::get('/pensioners/gender/{wg}', [ReportsController::class, 'pensionerByGender'])->name('report.pensionerByGender');

    Route::post('/pensioners/searchByGender', [ReportsController::class, 'searchByGender'])->name('report.searchByGender');

    Route::get('/pensioners/filterByGender/{wg}/{lga}', [ReportsController::class, 'fetchByGender'])->name('report.fetchByGender');

    Route::get('/pensioners/retirementdate/{wg}', [ReportsController::class, 'pensionerByRetirementDate'])->name('report.pensionerByRetirementDate');

    Route::post('/pensioners/searchByRetirementDate', [ReportsController::class, 'searchByRetirementDate'])->name('report.searchByRetirementDate');

    Route::get('/pensioners/filterByRetirementDate/{wg}/{startdate}/{enddate}', [ReportsController::class, 'fetchByRetirementDate'])->name('report.fetchByRetirementDate');

    Route::get('/pensioners/balances/{wg}', [ReportsController::class, 'pensionerByBalances'])->name('report.pensionerByBalances');

    Route::post('/pensioners/searchByPensionerBalances', [ReportsController::class, 'searchByPensionerBalances'])->name('report.searchByPensionerBalances');

    Route::get('/pensioners/filterByBalances/{wg}/{pt?}/{minb?}/{maxb?}', [ReportsController::class, 'fetchByBalances'])->name('report.fetchByBalances');

    Route::get('/pensioners/payments/{wg}', [ReportsController::class, 'pensionerPayments'])->name('report.pensionerPayments');

    Route::post('/pensioners/searchPensionerPayments', [ReportsController::class, 'searchPensionerPayments'])->name('report.searchPensionerPayments');

    Route::get('/pensioners/fetchpaymentrecords/{wg}/{pt?}/{sd?}/{ed?}', [ReportsController::class, 'fetchPaymentRecords'])->name('report.fetchPaymentRecords');

    Route::get('/pensioners/auth/{wg}', [ReportsController::class, 'authenticationReport'])->name('report.userAuths');

    Route::post('/pensioners/searchUserAuths', [ReportsController::class, 'searchUserAuths'])->name('report.searchUserAuths');

    Route::get('/pensioners/userauths/{wg}/{et?}/{sd?}/{ed?}', [ReportsController::class, 'fetchUserAuths'])->name('report.fetchUserAuths');

    Route::get('/pensioners/audit/{wg}', [ReportsController::class, 'auditTrailReport'])->name('report.auditTrailReport');

    Route::post('/pensioners/searchAuditTrails', [ReportsController::class, 'searchAuditTrails'])->name('report.searchAuditTrails');

    Route::get('/pensioners/audittrails/{wg}/{et?}/{sd?}/{ed?}', [ReportsController::class, 'fetchAuditTrails'])->name('report.fetchAuditTrails');

});
