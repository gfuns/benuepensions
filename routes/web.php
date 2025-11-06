<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\HelperController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
 */

Route::get('/', function () {
    return view('auth.login');
});

Route::group([
    'prefix' => 'admin',
], function ($router) {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/change-password', [AdminController::class, 'changePassword'])->name('admin.changePassword');

    Route::post('/update-password', [AdminController::class, 'updatePassword'])->name('admin.updatePassword');

    Route::get('/platform-features', [AdminController::class, 'platformFeatures'])->name('admin.platformFeatures');

    Route::get('/user-roles', [AdminController::class, 'manageRoles'])->name('admin.manageRoles');

    Route::post('/store-role', [AdminController::class, 'storeRole'])->name('admin.storeRole');

    Route::post('/update-role', [AdminController::class, 'updateRole'])->name('admin.updateRole');

    Route::get('/role-permissions/{id}', [AdminController::class, 'managePermissions'])->name('admin.managePermissions');

    Route::get('/grant-feature-permission/{role}/{feature}', [AdminController::class, 'grantFeaturePermission'])->name('admin.grantFeaturePermission');

    Route::get('/revoke-feature-permission/{role}/{feature}', [AdminController::class, 'revokeFeaturePermission'])->name('admin.revokeFeaturePermission');

    Route::get('/grant-create-permission/{role}/{feature}', [AdminController::class, 'grantCreatePermission'])->name('admin.grantCreatePermission');

    Route::get('/revoke-create-permission/{role}/{feature}', [AdminController::class, 'revokeCreatePermission'])->name('admin.revokeCreatePermission');

    Route::get('/grant-edit-permission/{role}/{feature}', [AdminController::class, 'grantEditPermission'])->name('admin.grantEditPermission');

    Route::get('/revoke-edit-permission/{role}/{feature}', [AdminController::class, 'revokeEditPermission'])->name('admin.revokeEditPermission');

    Route::get('/grant-delete-permission/{role}/{feature}', [AdminController::class, 'grantDeletePermission'])->name('admin.grantDeletePermission');

    Route::get('/revoke-delete-permission/{role}/{feature}', [AdminController::class, 'revokeDeletePermission'])->name('admin.revokeDeletePermission');

    Route::get('/administrators', [AdminController::class, 'administrators'])->name('admin.administrators');

    Route::post('/store-admin', [AdminController::class, 'storeAdmin'])->name('admin.storeAdmin');

    Route::post('/update-admin', [AdminController::class, 'updateAdmin'])->name('admin.updateAdmin');

    Route::get('/suspend-admin/{id}', [AdminController::class, 'suspendAdmin'])->name('admin.suspendAdmin');

    Route::get('/activate-admin/{id}', [AdminController::class, 'activateAdmin'])->name('admin.activateAdmin');

    Route::get('/workgroups', [AdminController::class, 'workGroups'])->name('admin.workGroups');

    Route::post('/updateWorkGroup', [AdminController::class, 'updateWorkGroup'])->name('admin.updateWorkGroup');

    Route::post('/storeWorkGroup', [AdminController::class, 'storeWorkGroup'])->name('admin.storeWorkGroup');

    Route::get('/database-backup', [AdminController::class, 'databaseBackup'])->name('admin.databaseBackup');

    Route::get('/transaction-fee', [AdminController::class, 'transactionFee'])->name('admin.trxFee');

    Route::post('/updateTransactionFee', [AdminController::class, 'updateTransactionFee'])->name('admin.updateTrxFee');

    Route::get('/paychart-config', [PayrollController::class, 'paychartConfiguration'])->name('admin.paychartConfig');

    Route::get('/workgroup-allowances/{id}', [PayrollController::class, 'workgroupAllowances'])->name('admin.workgroupAllowances');

    Route::post('/store-workgroup-allowance', [PayrollController::class, 'storeWorkgroupAllowance'])->name('admin.storeWorkgroupAllowance');

    Route::post('/update-workgroup-allowance', [PayrollController::class, 'updateWorkgroupAllowance'])->name('admin.updateWorkgroupAllowance');

    Route::get('/workgroup-deductions/{id}', [PayrollController::class, 'workgroupDeductions'])->name('admin.workgroupDeductions');

    Route::post('/store-workgroup-dedction', [PayrollController::class, 'storeWorkgroupDeduction'])->name('admin.storeWorkgroupDeduction');

    Route::post('/update-workgroup-deduction', [PayrollController::class, 'updateWorkgroupDeduction'])->name('admin.updateWorkgroupDeduction');

});

Auth::routes();

Route::post('/login/2fa', [App\Http\Controllers\HomeController::class, 'verify2FA'])->name('login.2fa');

Route::post('/enableGA', [App\Http\Controllers\HomeController::class, 'enableGA'])->name("enableGA");

Route::get('/qrcode/pensioner/verify/{id}', [HelperController::class, 'qrCodeRetrievePensioner'])->name('qrcode.pensioner');

Route::group([
    'middleware' => ["g2fa"],
], function ($router) {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});

Route::get('/cron/retiring-officers', [App\Http\Controllers\HomeController::class, 'retiringOfficers'])->name('master.retiringOfficers');

Route::get('/master/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('master.dashboard');

require __DIR__ . '/workgroup.php';
require __DIR__ . '/dataentry.php';
require __DIR__ . '/reports.php';
require __DIR__ . '/payroll.php';
