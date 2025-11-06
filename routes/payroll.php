<?php

use App\Http\Controllers\Workgroup\PayrollController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal',
], function ($router) {

    Route::get('{wg}/payroll-summaries', [PayrollController::class, 'payrollSummaries'])->name('wg.payrollSummaries');

    Route::get('{wg}/payroll/details/{id}', [PayrollController::class, 'showPayrollSummary'])->name('wg.showPayrollSummary');

    //Payroll Preparation Routes Starts Here
    Route::get('/{wg}/prepare-payroll', [PayrollController::class, 'preparePayroll'])->name('wg.preparePayroll');

    Route::get('/finalize-payroll-prep/{id}', [PayrollController::class, 'finalizePayrollPreparation'])->name('wg.finalizePayrollPreparation');

    Route::get('/{wg}/payroll-details/{id}', [PayrollController::class, 'payrollPrepDetails'])->name('wg.payrollPrepDetails');

    Route::post('/configure-payroll', [PayrollController::class, 'configurePayroll'])->name('wg.configurePayroll');

    Route::post('/submit-payroll', [PayrollController::class, 'submitPayroll'])->name('wg.submitPayroll');
    //Payroll Preparation Routes Ends Here

    //Payroll review Routes Starts Here
    Route::get('/{wg}/payroll-reviews', [PayrollController::class, 'payrollReviews'])->name('wg.payrollReviews');

    Route::get('/{wg}/payrol/inspection/details/{id}', [PayrollController::class, 'payrollInspectionDetails'])->name('wg.payrollInspectionDetails');

    Route::post('/inspectorateApprovePayroll', [PayrollController::class, 'reviewerApprovePayroll'])->name('wg.reviewerApprovePayroll');

    Route::post('/reviewerDenyApproval', [PayrollController::class, 'reviewerDenyApproval'])->name('wg.reviewerDenyApproval');
    //Payroll review Routes Ends Here

    //Payroll Approval Routes Starts Here
    Route::get('/{wg}/payrol-approvals', [PayrollController::class, 'payrollApprovals'])->name('wg.payrollApprovals');

    Route::post('/approverApprovePayroll', [PayrollController::class, 'approverApprovePayroll'])->name('wg.approverApprovePayroll');

    Route::post('/approverDenyApproval', [PayrollController::class, 'approverDenyApproval'])->name('wg.approverDenyApproval');
    //Payroll Approval Routes Ends Here

    //Payroll Authorization Routes Starts Here

    Route::get('/{wg}/payroll-authorization', [PayrollController::class, 'payrollAuthorization'])->name('wg.payrollAuthorization');

    Route::post('/authorize-payroll', [PayrollController::class, 'authorizePayroll'])->name('wg.authorizePayroll');

    Route::post('/denyAuthorization', [PayrollController::class, 'denyAuthorization'])->name('wg.denyAuthorization');

    //Payroll Authorization Routes Ends Here

    Route::get('/payrol/process-payment/{wg}/{batch}', [PayrollController::class, 'addPaymentFile'])->name('payrol.processImmediatePayment');

    Route::post('/authorize-payment-file', [PaymentController::class, 'authorizeFile'])->name('payment.authorizeFile');

});
