<?php

use App\Http\Controllers\Workgroup\DataEntryController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/de',
    'middleware' => ['ensureworkgroup', "g2fa"],
], function ($router) {
    Route::get('/dashboard/{wg}', [DataEntryController::class, 'dashboard'])->name('de.dashboard');

    Route::get('/change-password', [DataEntryController::class, 'changePassword'])->name('de.changePassword');

    Route::get('/pensioner/initiate/{wg}', [DataEntryController::class, 'newPensionerCapture'])->name('de.newPensionerCapture');

    Route::post('/initiateDataCapture', [DataEntryController::class, 'initiateDataCapture'])->name('de.initiateDataCapture');

    Route::get('/pensioner/capture/personal/{wg}/{pensioner}', [DataEntryController::class, 'personalInformation'])->name('de.personalInformation');

    Route::post('/storePersonalInfo', [DataEntryController::class, 'storePersonalInfo'])->name('de.storePersonalInfo');

    Route::get('/pensioner/capture/employment/{wg}/{pensioner}', [DataEntryController::class, 'employmentInformation'])->name('de.employmentInformation');

    Route::post('/storeEmploymentInfo', [DataEntryController::class, 'storeEmploymentInfo'])->name('de.storeEmploymentInfo');

    Route::get('/pensioner/capture/pension/{wg}/{pensioner}', [DataEntryController::class, 'pensionInformation'])->name('de.pensionInformation');

    Route::post('/storePensionInfo', [DataEntryController::class, 'storePensionInfo'])->name('de.storePensionInfo');

    Route::get('/pensioner/capture/gratuity/{wg}/{pensioner}', [DataEntryController::class, 'gratuityInformation'])->name('de.gratuityInformation');

    Route::post('/storeGratuityInfo', [DataEntryController::class, 'storeGratuityInfo'])->name('de.storeGratuityInfo');

    Route::get('/pensioner/capture/documents/{wg}/{pensioner}', [DataEntryController::class, 'documentUpload'])->name('de.documentUpload');

    Route::post('/storeDocument', [DataEntryController::class, 'storeDocument'])->name('de.storeDocument');

    Route::post('/initiatePreview', [DataEntryController::class, 'initiatePreview'])->name('de.initiatePreview');

    Route::get('/pensioner/capture/preview/{wg}/{pensioner}', [DataEntryController::class, 'previewCapture'])->name('de.previewCapture');

    Route::post('/finalizeCapture', [DataEntryController::class, 'finalizeCapture'])->name('de.finalizeCapture');

    Route::get('/pensioner/capture/resume/{wg}', [DataEntryController::class, 'resumePensionerCapture'])->name('de.resumePensionerCapture');

    Route::post('/trackDataCapture', [DataEntryController::class, 'trackDataCapture'])->name('de.trackDataCapture');

    Route::get('/pensioners/captured/{wg}', [DataEntryController::class, 'capturedPensioners'])->name('de.capturedPensioners');

    Route::get('/pensioner/details/{wg}/{pensioner}', [DataEntryController::class, 'pensionerDetails'])->name('de.pensionerDetails');

    Route::get('/pensioner/search/{wg}', [DataEntryController::class, 'findPensioner'])->name('de.findPensioner');

    Route::post('/searchPensioner', [DataEntryController::class, 'searchPensioner'])->name('de.searchPensioner');

    Route::get('/pensioner/payment/initate/{wg}', [DataEntryController::class, 'initiatePensionerPayments'])->name('de.initiatePensionerPayments');

    Route::get('/pensioner/config/setup/{wg}/{pensioner}', [DataEntryController::class, 'paymentConfigSetup'])->name('de.paymentConfigSetup');

    Route::post('/storePaymentConfiguration', [DataEntryController::class, 'storePaymentConfiguration'])->name('de.storePaymentConfiguration');

    Route::post('/retrievePensionerConfig', [DataEntryController::class, 'retrievePensionerConfig'])->name('de.retrievePensionerConfig');

    Route::get('/pensioner/payment/record/{wg}/{pensioner}', [DataEntryController::class, 'documentPensionerPayment'])->name('de.documentPensionerPayment');

    Route::get('/pensioner/payments/view/{wg}', [DataEntryController::class, 'initiatePensionerPaymentsView'])->name('de.initiatePensionerPaymentsView');

    Route::post('storePaymentRecord', [DataEntryController::class, 'storePaymentRecord'])->name('de.storePaymentRecord');

    Route::post('/retrievePensionerPayments', [DataEntryController::class, 'retrievePensionerPayments'])->name('de.retrievePensionerPayments');

    Route::get('/pensioner/payments/history/{wg}/{pensioner}', [DataEntryController::class, 'viewPensionerPaymentsHistory'])->name('de.viewPensionerPaymentsHistory');

    Route::get('/pensioner/print-slip/{wg}/{pensioner}', [DataEntryController::class, 'printPensionerSlip'])->name('de.printPensionerSlip');

    Route::get('/pensioner/edit/{wg}/{pensioner}', [DataEntryController::class, 'editPensionerDetails'])->name('de.editPensionerDetails');

    Route::post('/pensioner/update', [DataEntryController::class, 'updatePensionerDetails'])->name('de.updatePensionerDetails');

});
