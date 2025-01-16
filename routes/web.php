<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

Route::middleware(['auth', 'user.session'])->group(function () {

    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');

    /********************
     ** PROFILE ROUTES **
     ********************/
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/', [ProfileController::class, 'editView'])->name('profile.edit.view');
        Route::post('/', [ProfileController::class, 'editData'])->name('profile.edit.data');
        Route::post('/change-password', [ProfileController::class, 'changePasswordData'])->name('profile.change-password.data');
        Route::post('/change-profile-picture', [ProfileController::class, 'changeProfilePictureData'])->name('profile.profile-picture.data');
    });

    /********************
     ** NAVBAR ROUTES **
     ********************/
    Route::get('/navbar', [PermissionController::class, 'index'])->name('navbar.get.data');
    Route::get('/navbar/insert', [PermissionController::class, 'viewAdd'])->name('navbar.add.view');
    Route::post('/navbar/insert', [PermissionController::class, 'addData'])->name('navbar.add.data');
    Route::get('/navbar/edit/{guid}', [PermissionController::class, 'viewEdit'])->name('navbar.edit.view');
    Route::put('/navbar/edit', [PermissionController::class, 'editData'])->name('navbar.edit.data');
    Route::delete('/navbar/{guid}', [PermissionController::class, 'deleteData'])->name('navbar.delete.data');

    /********************
     ** ROLE ROUTES **
     ********************/
    Route::get('/role', [RoleController::class, 'index'])->name('role.get.data');
    Route::get('/role/insert', [RoleController::class, 'viewAdd'])->name('role.add.view');
    Route::post('/role/insert', [RoleController::class, 'addData'])->name('role.add.data');
    Route::get('/role/edit/{guid}', [RoleController::class, 'viewEdit'])->name('role.edit.view');
    Route::put('/role/edit', [RoleController::class, 'editData'])->name('role.edit.data');
    Route::delete('/role/{guid}', [RoleController::class, 'deleteData'])->name('role.delete.data');
});

require __DIR__ . '/auth.php';
