<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\ParameterDetailController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ParameterMasterController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\RegionController;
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
    Route::get('/menu-access', [PermissionController::class, 'index'])->name('navbar.view.data')->middleware('permission:menu-access,is_read');
    Route::get('/menu-access/list', [PermissionController::class, 'listData'])->name('navbar.list.data')->middleware('permission:menu-access,is_read');
    Route::get('/menu-access/datatable', [PermissionController::class, 'getDataTable'])->name('navbar.get.data')->middleware('permission:menu-access,is_create');;
    Route::post('/menu-access/insert', [PermissionController::class, 'create'])->name('navbar.add.data')->middleware('permission:menu-access,is_create');
    Route::get('/menu-access/view/{id}', [PermissionController::class, 'viewEdit'])->name('navbar.edit.view')->middleware('permission:menu-access,is_update');
    Route::put('/menu-access/edit', [PermissionController::class, 'update'])->name('navbar.edit.data')->middleware('permission:menu-access,is_update');
    Route::delete('/menu-access/{id}', [PermissionController::class, 'destroy'])->name('navbar.delete.data')->middleware('permission:menu-access,is_delete');

    /********************
     ** ROLE ROUTES **
     ********************/
    Route::get('/role', [RoleController::class, 'index'])->name('role.view.data')->middleware('permission:role,is_read');
    Route::get('/role/list', [RoleController::class, 'listData'])->name('role.get.list.data')->middleware('permission:role,is_read');
    Route::get('/role/datatable', [RoleController::class, 'getDataTable'])->name('role.get.data')->middleware('permission:role,is_read');
    Route::get('/role/insert', [RoleController::class, 'viewAdd'])->name('role.add.view')->middleware('permission:role,is_create');
    Route::post('/role/insert', [RoleController::class, 'create'])->name('role.add.data')->middleware('permission:role,is_create');
    Route::get('/role/view/{guid}', [RoleController::class, 'viewEdit'])->name('role.edit.view')->middleware('permission:role,is_update');;
    Route::put('/role/edit', [RoleController::class, 'update'])->name('role.edit.data')->middleware('permission:role,is_update');
    Route::delete('/role/{guid}', [RoleController::class, 'destroy'])->name('role.delete.data')->middleware('permission:role,is_delete');;

    /********************
     ** MASTERDATA ROUTES **
     ********************/
    Route::get('/masterdata', [OfficeController::class, 'index'])->name('masterdata.view')->middleware('permission:masterdata,is_read');
    
        //OFFICE
        Route::get('/masterdata/office', [OfficeController::class, 'index'])->name('masterdata.office.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/office/datatable', [OfficeController::class, 'getDataTable'])->name('masterdata.office.get.data')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/office/list', [OfficeController::class, 'listData'])->name('masterdata.office.list.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/office/insert', [OfficeController::class, 'create'])->name('masterdata.office.add.data')->middleware('permission:masterdata,is_create');
        Route::post('/masterdata/office/upload', [OfficeController::class, 'uploadImage'])->name('masterdata.office.upload.image')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/office/edit', [OfficeController::class, 'update'])->name('masterdata.office.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/office/view/{guid}', [OfficeController::class, 'viewEdit'])->name('masterdata.office.view.edit.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/office/{guid}', [OfficeController::class, 'destroy'])->name('masterdata.office.delete.edit.data')->middleware('permission:masterdata,is_delete');

        //DEPARTMENT
        Route::get('/masterdata/department', [DepartmentController::class, 'index'])->name('masterdata.department.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/department/datatable', [DepartmentController::class, 'getDataTable'])->name('masterdata.department.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/department/insert', [DepartmentController::class, 'create'])->name('masterdata.department.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/department/edit', [DepartmentController::class, 'update'])->name('masterdata.department.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/department/view/{guid}', [DepartmentController::class, 'viewEdit'])->name('masterdata.department.view.edit.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/department/{guid}', [DepartmentController::class, 'destroy'])->name('masterdata.department.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/department/list', [DepartmentController::class, 'listData'])->name('masterdata.department.get.list.data')->middleware('permission:masterdata,is_read');

        //DIVISION
        Route::get('/masterdata/division', [DivisionController::class, 'index'])->name('masterdata.division.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/division/datatable', [DivisionController::class, 'getDataTable'])->name('masterdata.division.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/division/insert', [DivisionController::class, 'create'])->name('masterdata.division.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/division/edit', [DivisionController::class, 'update'])->name('masterdata.division.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/division/view/{guid}', [DivisionController::class, 'viewEdit'])->name('masterdata.division.view.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/division/{guid}', [DivisionController::class, 'destroy'])->name('masterdata.division.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/division/list/{guid}', [DivisionController::class, 'listData'])->name('masterdata.division.get.list.data')->middleware('permission:masterdata,is_read');

        //POSITION
        Route::get('/masterdata/position', [PositionController::class, 'index'])->name('masterdata.position.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/position/datatable', [PositionController::class, 'getDataTable'])->name('masterdata.position.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/position/insert', [PositionController::class, 'create'])->name('masterdata.position.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/position/edit', [PositionController::class, 'update'])->name('masterdata.position.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/position/view/{guid}', [PositionController::class, 'viewEdit'])->name('masterdata.position.view.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/position/{guid}', [PositionController::class, 'destroy'])->name('masterdata.position.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/position/list', [PositionController::class, 'listData'])->name('masterdata.position.get.list.data')->middleware('permission:masterdata,is_read');

        //PARAMETER
        Route::get('/masterdata/status-user/list', [ParameterDetailController::class, 'listDataStatusUser'])->name('masterdata.status.get.list.data');
        Route::get('/masterdata/status-type/list', [ParameterDetailController::class, 'listDataStatusTypeUser'])->name('masterdata.type.get.list.data');

        //REGION
        Route::get('/region/list/{type}', [RegionController::class, 'listDataRegion'])->name('region.get.all.data');

     /************************
     ** HUMAN RESOURCES ROUTES **
     *************************/
        
        //EMPLOYEE
        Route::get('/employee', [UserController::class, 'index'])->name('hr.user.view.data')->middleware('permission:user,is_read');
        Route::get('/employee/list', [UserController::class, 'listData'])->name('hr.user.get.all.data')->middleware('permission:user,is_read');
        Route::get('/employee/datatable', [UserController::class, 'filterData'])->name('hr.user.get.data')->middleware('permission:user,is_read');
        Route::post('/employee/insert', [UserController::class, 'create'])->name('hr.user.add.data')->middleware('permission:user,is_create');
        Route::put('/employee/edit', [UserController::class, 'update'])->name('hr.user.edit.data')->middleware('permission:user,is_update');
        Route::get('/employee/edit/{guid}', [UserController::class, 'viewEditData'])->name('hr.user.view.edit.data')->middleware('permission:user,is_update');
        Route::get('/employee/{guid}', [UserController::class, 'getData'])->name('hr.user.get.edit.data')->middleware('permission:user,is_update');
        Route::get('/employee/detail/{guid}', [UserController::class, 'viewDetailData'])->name('hr.user.view.detail.data')->middleware('permission:user,is_read');
        Route::delete('/employee/{guid}', [UserController::class, 'destroy'])->name('hr.user.delete.data')->middleware('permission:user,is_delete');
        Route::post('/employee/upload-profile-image/{guid}', [UserController::class, 'uploadImage'])->name('hr.user.upload.image.data')->middleware('permission:user,is_create');

    /************************
     ** PARAMETER MASTER ROUTES **
     *************************/
    Route::get('/parameter/datatable-master', [ParameterMasterController::class, 'getDataTable'])->name('parameter-master.get.data')->middleware('permission:masterdata,is_read');
    Route::get('/parameter/detail/{id}', [ParameterMasterController::class, 'listDataDetail'])->name('parameter-master.get.detail.data');
    Route::post('/parameter/insert', [ParameterMasterController::class, 'create'])->name('parameter-master.add.data')->middleware('permission:masterdata,is_create');
    Route::delete('/parameter/{id}', [ParameterMasterController::class, 'destroy'])->name('parameter-master.delete.data')->middleware('permission:masterdata,is_delete');
    
    Route::get('/parameter', [ParameterMasterController::class, 'index'])->name('parameter.view.data')->middleware('permission:masterdata,is_read');
    Route::get('/parameter/datatable', [ParameterMasterController::class, 'getDataTableV2'])->name('parameter.get.data')->middleware('permission:masterdata,is_read');
    Route::put('/parameter/edit', [ParameterMasterController::class, 'update'])->name('parameter.edit.data')->middleware('permission:masterdata,is_update');

    /************************
     ** PARAMETER DETAIL ROUTES **
     *************************/
    Route::get('/parameter-detail/view/{id}', [ParameterDetailController::class, 'index'])->name('parameter-detail.view.data')->middleware('permission:masterdata,is_read');
    Route::get('/parameter-detail/datatable', [ParameterDetailController::class, 'getDataTable'])->name('parameter-detail.get.data')->middleware('permission:masterdata,is_read');
    Route::put('/parameter-detail/edit', [ParameterDetailController::class, 'update'])->name('parameter-detail.edit.data')->middleware('permission:masterdata,is_update');
    Route::put('/parameter-detail/order-number', [ParameterDetailController::class, 'editOrderNumber'])->name('parameter-detail.edit.order.data')->middleware('permission:masterdata,is_update');
    Route::delete('/parameter-detail/{id}', [ParameterDetailController::class, 'destroy'])->name('parameter-detail.delete.data')->middleware('permission:masterdata,is_delete');

    /************************
     ** UPLOAD FILE ROUTES **
     *************************/
    Route::post('/file/upload-image', [FileController::class, 'uploadImage'])->name('file.upload.image');

    /************************
     ** COMPANY ROUTES **
     *************************/
    Route::get('/company', [CompanyController::class, 'index'])->name('company.view.data')->middleware('permission:company,is_read');
    Route::get('/company/list', [CompanyController::class, 'listData'])->name('company.get.all.data')->middleware('permission:company,is_read');
    Route::get('/company/datatable', [CompanyController::class, 'getDataTable'])->name('company.get.data')->middleware('permission:company,is_read');
    Route::post('/company/insert', [CompanyController::class, 'create'])->name('company.add.data')->middleware('permission:company,is_create');
    Route::put('/company/edit', [CompanyController::class, 'update'])->name('company.edit.data')->middleware('permission:company,is_update');
    Route::get('/company/view/{id}', [CompanyController::class, 'viewData'])->name('company.view')->middleware('permission:company,is_read');
    Route::delete('/company/{id}', [CompanyController::class, 'destroy'])->name('company.delete.data')->middleware('permission:company,is_delete');

    /*****************************
     ** PROJECT ROUTES **
     *****************************/
    Route::get('/project-list', [CompanyController::class, 'index'])->name('project-list.view.data')->middleware('permission:project-list,is_read');
    Route::get('/project-list/list', [CompanyController::class, 'listData'])->name('project-list.get.all.data')->middleware('permission:project-list,is_read');
    Route::get('/project-list/datatable', [CompanyController::class, 'getDataTable'])->name('project-list.get.data')->middleware('permission:project-list,is_read');
    Route::post('/project-list/insert', [CompanyController::class, 'create'])->name('project-list.add.data')->middleware('permission:project-list,is_create');
    Route::put('/project-list/edit', [CompanyController::class, 'update'])->name('project-list.edit.data')->middleware('permission:project-list,is_update');
    Route::get('/project-list/view/{id}', [CompanyController::class, 'viewData'])->name('project-list.view')->middleware('permission:project-list,is_read');
    Route::delete('/project-list/{id}', [CompanyController::class, 'destroy'])->name('project-list.delete.data')->middleware('permission:project-list,is_delete');

    /*****************************
     ** IMPORT ROUTES **
     *****************************/
    Route::post('/import-position', [ImportController::class, 'importPosition'])->name('import.position.data')->middleware('permission:masterdata,is_create');
    Route::post('/import-office', [ImportController::class, 'importOffice'])->name('import.office.data')->middleware('permission:masterdata,is_create');
    Route::post('/import-department', [ImportController::class, 'importDepartment'])->name('import.department.data')->middleware('permission:masterdata,is_create');
    Route::post('/import-division', [ImportController::class, 'importDivision'])->name('import.division.data')->middleware('permission:masterdata,is_create');
    Route::post('/import-user', [ImportController::class, 'importUser'])->name('import.user.data')->middleware('permission:user,is_create');
    Route::post('/import-company', [ImportController::class, 'importCompany'])->name('import.company.data')->middleware('permission:company,is_create');

    /*****************************
     ** EXPORT ROUTES **
     *****************************/
    Route::get('/export-position', [ExportController::class, 'exportPosition'])->name('export.position.data')->middleware('permission:masterdata,is_create');
    Route::get('/export-office', [ExportController::class, 'exportOffice'])->name('export.office.data')->middleware('permission:masterdata,is_create');
    Route::get('/export-department', [ExportController::class, 'exportDepartment'])->name('export.department.data')->middleware('permission:masterdata,is_create');
    Route::get('/export-division', [ExportController::class, 'exportDivision'])->name('export.division.data')->middleware('permission:masterdata,is_create');
    Route::get('/export-user', [ExportController::class, 'exportUser'])->name('export.user.data')->middleware('permission:user,is_create');
    Route::get('/export-company', [ExportController::class, 'exportCompany'])->name('export.company.data')->middleware('permission:company,is_create');
});

require __DIR__ . '/auth.php';
