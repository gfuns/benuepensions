<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\Workgroup\AdminController;
use App\Http\Controllers\Workgroup\HRController;
use App\Http\Controllers\Workgroup\PayrollController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix'     => 'portal',
    'middleware' => ['ensureworkgroup', "g2fa"],
], function ($router) {

    Route::get('/dashboard/{wg}', [AdminController::class, 'dashboard'])->name('wg.dashboard');

    Route::get('/verification/configuration/{wg}', [AdminController::class, 'verificationConfig'])->name('wg.verificationConfig');

    Route::post('/storeVerificationSchedule', [AdminController::class, 'storeVerificationSchedule'])->name('wg.storeVerificationSchedule');

    Route::post('/updateVerificationSchedule', [AdminController::class, 'updateVerificationSchedule'])->name('wg.updateVerificationSchedule');

    Route::get('/allowances/{wg}', [PayrollController::class, 'allowances'])->name('wg.allowances');

    Route::get('/deductions/{wg}', [PayrollController::class, 'deductions'])->name('wg.deductions');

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

    Route::post('/pensioner/personalinfo/update', [AdminController::class, 'updatePersonalDetails'])->name('wg.updatePersonalDetails');

    Route::post('/pensioner/employmentinfo/update', [AdminController::class, 'updateEmploymentInfo'])->name('wg.updateEmploymentInfo');

    Route::post('/pensioner/monthlypension/update', [AdminController::class, 'updateMonthlyPension'])->name('wg.updateMonthlyPension');

    Route::post('/pensioner/gratuity/update', [AdminController::class, 'updateGratuityDetails'])->name('wg.updateGratuityDetails');

    Route::get('/reports/{wg}', [AdminController::class, 'reports'])->name('wg.reports');

    Route::get('/{wg}/list-extra-allowances', [HRController::class, 'listExtraAllowances'])->name('wg.listExtraAllowances');

    Route::get('/{wg}/download-allowance-chart', [HRController::class, 'downloadAllowanceChart'])->name('wg.downloadAllowanceChart');

    Route::post('/upload-extra-allowances', [HRController::class, 'UploadExtraAllowances'])->name('wg.UploadExtraAllowances');

    Route::get('/screen-ea/{workgroup}/{trackingcode}', [HRController::class, 'screenExtraAllowanceUpload'])->name('wg.screenExtraAllowanceUpload');

    Route::get('/ea-upload-report/{workgroup}/{trackingcode}', [HRController::class, 'extraAllowanceUploadReport'])->name('wg.extraAllowanceUploadReport');

    Route::get('/finalize-ea-upload/{workgroup}/{trackingcode}', [HRController::class, 'finalizeExtraAllowanceUpload'])->name('wg.finalizeExtraAllowanceUpload');

    Route::post('/resolveExtraAllowanceImportIssue', [HRController::class, 'resolveExtraAllowanceImportIssue'])->name('wg.resolveExtraAllowanceImportIssue');

    Route::get('/terminate-extra-allowance/{wg}/{id}', [HRController::class, 'terminateExtraAllowance'])->name('wg.terminateExtraAllowance');

    Route::get('/{wg}/list-extra-deductions', [HRController::class, 'listExtraDeductions'])->name('wg.listExtraDeductions');

    Route::get('/{wg}/download-deduction-chart', [HRController::class, 'downloadDeductionChart'])->name('wg.downloadDeductionChart');

    Route::get('/screen-ed/{workgroup}/{trackingcode}', [HRController::class, 'screenExtraDeductionUpload'])->name('wg.screenExtraDeductionUpload');

    Route::get('/ed-upload-report/{workgroup}/{trackingcode}', [HRController::class, 'extraDeductionUploadReport'])->name('wg.extraDeductionUploadReport');

    Route::get('/finalize-ed-upload/{workgroup}/{trackingcode}', [HRController::class, 'finalizeExtraDeductionUpload'])->name('wg.finalizeExtraDeductionUpload');

    Route::post('/resolveExtraDeductionImportIssue', [HRController::class, 'resolveExtraDeductionImportIssue'])->name('wg.resolveExtraDeductionImportIssue');

    Route::get('/terminate-extra-deduction/{wg}/{id}', [HRController::class, 'terminateExtraDeduction'])->name('wg.terminateExtraDeduction');

    Route::post('/upload-extra-deductions', [HRController::class, 'UploadExtraDeductions'])->name('wg.UploadExtraDeductions');

});

Route::get('/ajax/get-amount/{pensioner}/{percentage}', [AjaxController::class, 'getAmountByPercentage'])->name('ajax.getAmount');
