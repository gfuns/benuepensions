<?php

use App\Http\Controllers\Admin\AdminController;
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
    return view('welcome');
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

    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');

    Route::get('/database-backup', [AdminController::class, 'databaseBackup'])->name('admin.databaseBackup');

    Route::get('/payroll', [AdminController::class, 'payroll'])->name('admin.payroll');

    Route::get('/pensioners/incoming', [AdminController::class, 'incomingPensioners'])->name('admin.incomingPensioners');

    Route::get('/pensioners/uncaptured', [AdminController::class, 'uncapturedPensioners'])->name('admin.uncapturedPensioners');

    Route::post('/pensioners/import', [AdminController::class, 'importPensioners'])->name('admin.importPensioners');

    Route::get('/pensioners/search', [AdminController::class, 'findPensioner'])->name('admin.findPensioner');

});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
