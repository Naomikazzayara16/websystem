<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ParameterDetailController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ParameterMasterController;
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
        Route::get('/change-password', [ProfileController::class, 'changePasswordView'])->name('profile.change-password.view');
        Route::post('/', [ProfileController::class, 'editData'])->name('profile.edit.data');
        Route::post('/change-password', [ProfileController::class, 'changePasswordData'])->name('profile.change-password.data');
        Route::post('/change-profile-picture', [ProfileController::class, 'changeProfilePictureData'])->name('profile.profile-picture.data');
    });

    /********************
     ** NAVBAR ROUTES **
     ********************/
    Route::get('/navbar', [PermissionController::class, 'index'])->name('navbar.view.data')->middleware('permission:navbar,is_read');
    Route::get('/navbar/list', [PermissionController::class, 'listData'])->name('navbar.list.data')->middleware('permission:navbar,is_read');
    Route::get('/navbar/datatable', [PermissionController::class, 'getDataTable'])->name('navbar.get.data')->middleware('permission:navbar,is_create');;
    Route::post('/navbar/insert', [PermissionController::class, 'addData'])->name('navbar.add.data')->middleware('permission:navbar,is_create');
    Route::get('/navbar/view/{id}', [PermissionController::class, 'viewEdit'])->name('navbar.edit.view')->middleware('permission:navbar,is_update');
    Route::put('/navbar/edit', [PermissionController::class, 'editData'])->name('navbar.edit.data')->middleware('permission:navbar,is_update');
    Route::delete('/navbar/{id}', [PermissionController::class, 'deleteData'])->name('navbar.delete.data')->middleware('permission:navbar,is_delete');

    /********************
     ** ROLE ROUTES **
     ********************/
    Route::get('/role', [RoleController::class, 'index'])->name('role.view.data')->middleware('permission:role,is_read');
    Route::get('/role/list', [RoleController::class, 'listData'])->name('role.get.list.data')->middleware('permission:role,is_read');
    Route::get('/role/datatable', [RoleController::class, 'getDataTable'])->name('role.get.data')->middleware('permission:role,is_read');
    Route::get('/role/insert', [RoleController::class, 'viewAdd'])->name('role.add.view')->middleware('permission:role,is_create');
    Route::post('/role/insert', [RoleController::class, 'addData'])->name('role.add.data')->middleware('permission:role,is_create');
    Route::get('/role/view/{guid}', [RoleController::class, 'viewEdit'])->name('role.edit.view')->middleware('permission:role,is_update');;
    Route::put('/role/edit', [RoleController::class, 'editData'])->name('role.edit.data')->middleware('permission:role,is_update');
    Route::delete('/role/{guid}', [RoleController::class, 'deleteData'])->name('role.delete.data')->middleware('permission:role,is_delete');;

    /********************
     ** MASTERDATA ROUTES **
     ********************/
    Route::get('/masterdata', [MasterDataController::class, 'indexOffice'])->name('masterdata.view')->middleware('permission:masterdata,is_read');
    
        //OFFICE
        Route::get('/masterdata/office', [MasterDataController::class, 'indexOffice'])->name('masterdata.office.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/office/datatable', [MasterDataController::class, 'getDataTableOffice'])->name('masterdata.office.get.data')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/office/list', [MasterDataController::class, 'listDataOffice'])->name('masterdata.office.list.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/office/insert', [MasterDataController::class, 'addDataOffice'])->name('masterdata.office.add.data')->middleware('permission:masterdata,is_create');
        Route::post('/masterdata/office/upload', [MasterDataController::class, 'uploadImage'])->name('masterdata.office.upload.image')->middleware('permission:masterdata,is_create');
        Route::delete('/masterdata/office/imagedelete', [MasterDataController::class, 'imageDelete'])->name('masterdata.office.delete.image')->middleware('permission:masterdata,is_delete');;
        Route::put('/masterdata/office/edit', [MasterDataController::class, 'editDataOffice'])->name('masterdata.office.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/office/view/{guid}', [MasterDataController::class, 'viewEditOffice'])->name('masterdata.office.view.edit.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/office/{guid}', [MasterDataController::class, 'deleteDataOffice'])->name('masterdata.office.delete.edit.data')->middleware('permission:masterdata,is_delete');

        //DEPARTMENT
        Route::get('/masterdata/department', [MasterDataController::class, 'indexDepartment'])->name('masterdata.department.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/department/datatable', [MasterDataController::class, 'getDataTableDepartment'])->name('masterdata.department.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/department/insert', [MasterDataController::class, 'addDataDepartment'])->name('masterdata.department.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/department/edit', [MasterDataController::class, 'editDataDepartment'])->name('masterdata.department.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/department/view/{guid}', [MasterDataController::class, 'viewEditDepartment'])->name('masterdata.department.view.edit.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/department/{guid}', [MasterDataController::class, 'deleteDataDepartment'])->name('masterdata.department.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/department/list', [MasterDataController::class, 'listDataDepartment'])->name('masterdata.department.get.list.data')->middleware('permission:masterdata,is_read');

        //DIVISION
        Route::get('/masterdata/division', [MasterDataController::class, 'indexDivision'])->name('masterdata.division.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/division/datatable', [MasterDataController::class, 'getDataTableDivision'])->name('masterdata.division.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/division/insert', [MasterDataController::class, 'addDataDivision'])->name('masterdata.division.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/division/edit', [MasterDataController::class, 'editDataDivision'])->name('masterdata.division.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/division/view/{guid}', [MasterDataController::class, 'viewEditDivision'])->name('masterdata.division.view.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/division/{guid}', [MasterDataController::class, 'deleteDataDivision'])->name('masterdata.division.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/division/list/{guid}', [MasterDataController::class, 'listDataDivision'])->name('masterdata.division.get.list.data')->middleware('permission:masterdata,is_read');

        //POSITION
        Route::get('/masterdata/position', [MasterDataController::class, 'indexPosition'])->name('masterdata.position.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/position/datatable', [MasterDataController::class, 'getDataTablePosition'])->name('masterdata.position.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/position/insert', [MasterDataController::class, 'addDataPosition'])->name('masterdata.position.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/position/edit', [MasterDataController::class, 'editDataPosition'])->name('masterdata.position.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/position/view/{guid}', [MasterDataController::class, 'viewEditPosition'])->name('masterdata.position.view.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/position/{guid}', [MasterDataController::class, 'deleteDataPosition'])->name('masterdata.position.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/position/list', [MasterDataController::class, 'listDataPosition'])->name('masterdata.position.get.list.data')->middleware('permission:masterdata,is_read');

        //PARAMETER
        Route::get('/masterdata/status-user/list', [MasterDataController::class, 'listDataStatusUser'])->name('masterdata.status.get.list.data');
        Route::get('/masterdata/status-type/list', [MasterDataController::class, 'listDataStatusTypeUser'])->name('masterdata.type.get.list.data');

     /************************
     ** HUMAN RESOURCES ROUTES **
     *************************/
        
        //USER
        Route::get('/user', [UserController::class, 'index'])->name('hr.user.view.data')->middleware('permission:user,is_read');
        Route::get('/user/list', [UserController::class, 'listData'])->name('hr.user.get.all.data')->middleware('permission:user,is_read');
        Route::get('/user/datatable', [UserController::class, 'filterData'])->name('hr.user.get.data')->middleware('permission:user,is_read');
        Route::post('/user/insert', [UserController::class, 'addData'])->name('hr.user.add.data')->middleware('permission:user,is_create');
        Route::put('/user/edit', [UserController::class, 'editData'])->name('hr.user.edit.data')->middleware('permission:user,is_update');
        Route::get('/user/edit/{guid}', [UserController::class, 'viewEditData'])->name('hr.user.view.edit.data')->middleware('permission:user,is_update');
        Route::get('/user/{guid}', [UserController::class, 'getData'])->name('hr.user.get.edit.data')->middleware('permission:user,is_update');
        Route::get('/user/detail/{guid}', [UserController::class, 'viewDetailData'])->name('hr.user.view.detail.data')->middleware('permission:user,is_read');
        Route::delete('/user/{guid}', [UserController::class, 'deleteData'])->name('hr.user.delete.data')->middleware('permission:user,is_delete');
        Route::post('/user/upload-profile-image/{guid}', [UserController::class, 'uploadImage'])->name('hr.user.upload.image.data')->middleware('permission:user,is_create');

    /************************
     ** PARAMETER MASTER ROUTES **
     *************************/
        Route::get('/parameter-master', [ParameterMasterController::class, 'index'])->name('parameter-master.view.data')->middleware('permission:parameter-master,is_read');
        Route::get('/parameter-master/list', [ParameterMasterController::class, 'listData'])->name('parameter-master.get.all.data')->middleware('permission:parameter-master,is_read');
        Route::get('/parameter-master/datatable', [ParameterMasterController::class, 'getDataTable'])->name('parameter-master.get.data')->middleware('permission:parameter-master,is_read');
        Route::post('/parameter-master/insert', [ParameterMasterController::class, 'addData'])->name('parameter-master.add.data')->middleware('permission:parameter-master,is_create');
        Route::put('/parameter-master/edit', [ParameterMasterController::class, 'editData'])->name('parameter-master.edit.data')->middleware('permission:parameter-master,is_update');
        Route::get('/parameter-master/view/{id}', [ParameterMasterController::class, 'viewData'])->name('parameter-master.view')->middleware('permission:parameter-master,is_read');
        Route::delete('/parameter-master/{id}', [ParameterMasterController::class, 'deleteData'])->name('parameter-master.delete.data')->middleware('permission:parameter-master,is_delete');

    /************************
     ** PARAMETER DETAIL ROUTES **
     *************************/
    Route::get('/parameter-detail', [ParameterDetailController::class, 'index'])->name('parameter-detail.view.data')->middleware('permission:parameter-detail,is_read');
    Route::get('/parameter-detail/list', [ParameterDetailController::class, 'listData'])->name('parameter-detail.get.all.data')->middleware('permission:parameter-detail,is_read');
    Route::get('/parameter-detail/datatable', [ParameterDetailController::class, 'getDataTable'])->name('parameter-detail.get.data')->middleware('permission:parameter-detail,is_read');
    Route::post('/parameter-detail/insert', [ParameterDetailController::class, 'addData'])->name('parameter-detail.add.data')->middleware('permission:parameter-detail,is_create');
    Route::put('/parameter-detail/edit', [ParameterDetailController::class, 'editData'])->name('parameter-detail.edit.data')->middleware('permission:parameter-detail,is_update');
    Route::get('/parameter-detail/view/{id}', [ParameterDetailController::class, 'viewData'])->name('parameter-detail.view')->middleware('permission:parameter-detail,is_read');
    Route::delete('/parameter-detail/{id}', [ParameterDetailController::class, 'deleteData'])->name('parameter-detail.delete.data')->middleware('permission:parameter-detail,is_delete');
});

require __DIR__ . '/auth.php';
