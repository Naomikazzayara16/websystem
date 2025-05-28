<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadDetailController;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\ParameterDetailController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ParameterMasterController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProductTagController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectIntegrationController;
use App\Http\Controllers\ProjectMemberController;
use App\Http\Controllers\ProjectPlatformController;
use App\Http\Controllers\ProjectProgressController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\RoleManagementController;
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
    Route::get('/menu-access-list', [PermissionController::class, 'index'])->name('navbar.view.data')->middleware('permission:menu-access,is_read');
    Route::get('/menu-access-list/list', [PermissionController::class, 'listData'])->name('navbar.list.data')->middleware('permission:menu-access,is_read');
    Route::get('/menu-access-list/datatable', [PermissionController::class, 'getDataTable'])->name('navbar.get.data')->middleware('permission:menu-access,is_create');;
    Route::post('/menu-access-list/insert', [PermissionController::class, 'create'])->name('navbar.add.data')->middleware('permission:menu-access,is_create');
    Route::get('/menu-access-list/view/{id}', [PermissionController::class, 'viewEdit'])->name('navbar.edit.view')->middleware('permission:menu-access,is_update');
    Route::put('/menu-access-list/edit', [PermissionController::class, 'update'])->name('navbar.edit.data')->middleware('permission:menu-access,is_update');
    Route::delete('/menu-access-list/{id}', [PermissionController::class, 'destroy'])->name('navbar.delete.data')->middleware('permission:menu-access,is_delete');

    /********************
     ** ROLE ROUTES **
     ********************/
    Route::get('/role-list', [RoleController::class, 'index'])->name('role.view.data')->middleware('permission:role,is_read');
    Route::get('/role-list/list', [RoleController::class, 'listData'])->name('role.get.list.data')->middleware('permission:role,is_read');
    Route::get('/role-list/datatable', [RoleController::class, 'getDataTable'])->name('role.get.data')->middleware('permission:role,is_read');
    Route::get('/role-list/insert', [RoleController::class, 'viewAdd'])->name('role.add.view')->middleware('permission:role,is_create');
    Route::post('/role-list/insert', [RoleController::class, 'create'])->name('role.add.data')->middleware('permission:role,is_create');
    Route::get('/role-list/view/{guid}', [RoleController::class, 'viewEdit'])->name('role.edit.view')->middleware('permission:role,is_update');;
    Route::put('/role-list/edit', [RoleController::class, 'update'])->name('role.edit.data')->middleware('permission:role,is_update');
    Route::delete('/role-list/{guid}', [RoleController::class, 'destroy'])->name('role.delete.data')->middleware('permission:role,is_delete');;

    /********************
     ** MASTERDATA ROUTES **
     ********************/
    Route::get('/masterdata', [OfficeController::class, 'index'])->name('masterdata.view')->middleware('permission:masterdata,is_read');
    
        //office-list
        Route::get('/masterdata/office-list', [OfficeController::class, 'index'])->name('masterdata.office.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/office-list/datatable', [OfficeController::class, 'getDataTable'])->name('masterdata.office.get.data')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/office-list/list', [OfficeController::class, 'listData'])->name('masterdata.office.list.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/office-list/insert', [OfficeController::class, 'create'])->name('masterdata.office.add.data')->middleware('permission:masterdata,is_create');
        Route::post('/masterdata/office-list/upload', [OfficeController::class, 'uploadImage'])->name('masterdata.office.upload.image')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/office-list/edit', [OfficeController::class, 'update'])->name('masterdata.office.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/office-list/view/{guid}', [OfficeController::class, 'viewEdit'])->name('masterdata.office.view.edit.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/office-list/{guid}', [OfficeController::class, 'destroy'])->name('masterdata.office.delete.edit.data')->middleware('permission:masterdata,is_delete');

        //department-list
        Route::get('/masterdata/department-list', [DepartmentController::class, 'index'])->name('masterdata.department.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/department-list/datatable', [DepartmentController::class, 'getDataTable'])->name('masterdata.department.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/department-list/insert', [DepartmentController::class, 'create'])->name('masterdata.department.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/department-list/edit', [DepartmentController::class, 'update'])->name('masterdata.department.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/department-list/view/{guid}', [DepartmentController::class, 'viewEdit'])->name('masterdata.department.view.edit.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/department-list/{guid}', [DepartmentController::class, 'destroy'])->name('masterdata.department.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/department-list/list', [DepartmentController::class, 'listData'])->name('masterdata.department.get.list.data')->middleware('permission:masterdata,is_read');

        //division-list
        Route::get('/masterdata/division-list', [DivisionController::class, 'index'])->name('masterdata.division.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/division-list/datatable', [DivisionController::class, 'getDataTable'])->name('masterdata.division.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/division-list/insert', [DivisionController::class, 'create'])->name('masterdata.division.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/division-list/edit', [DivisionController::class, 'update'])->name('masterdata.division.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/division-list/view/{guid}', [DivisionController::class, 'viewEdit'])->name('masterdata.division.view.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/division-list/{guid}', [DivisionController::class, 'destroy'])->name('masterdata.division.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/division-list/list/{guid}', [DivisionController::class, 'listData'])->name('masterdata.division.get.list.data')->middleware('permission:masterdata,is_read');

        //position-list
        Route::get('/masterdata/position-list', [PositionController::class, 'index'])->name('masterdata.position.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/position-list/datatable', [PositionController::class, 'getDataTable'])->name('masterdata.position.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/position-list/insert', [PositionController::class, 'create'])->name('masterdata.position.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/position-list/edit', [PositionController::class, 'update'])->name('masterdata.position.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/position-list/view/{guid}', [PositionController::class, 'viewEdit'])->name('masterdata.position.view.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/position-list/{guid}', [PositionController::class, 'destroy'])->name('masterdata.position.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/position-list/list', [PositionController::class, 'listData'])->name('masterdata.position.get.list.data')->middleware('permission:masterdata,is_read');

        //PARAMETER
        Route::get('/masterdata/status-user/list', [ParameterDetailController::class, 'listDataStatusUser'])->name('masterdata.status.get.list.data');
        Route::get('/masterdata/status-type/list', [ParameterDetailController::class, 'listDataStatusTypeUser'])->name('masterdata.type.get.list.data');

        //PARAMETER MASTER
        Route::get('/parameter-list/datatable-master', [ParameterMasterController::class, 'getDataTable'])->name('parameter-master.get.data')->middleware('permission:masterdata,is_read');
        Route::get('/parameter-list/detail/{id}', [ParameterMasterController::class, 'listDataDetail'])->name('parameter-master.get.detail.data');
        Route::post('/parameter-list/insert', [ParameterMasterController::class, 'create'])->name('parameter-master.add.data')->middleware('permission:masterdata,is_create');
        Route::delete('/parameter-list/{id}', [ParameterMasterController::class, 'destroy'])->name('parameter-master.delete.data')->middleware('permission:masterdata,is_delete');
        
        Route::get('/parameter-list', [ParameterMasterController::class, 'index'])->name('parameter.view.data')->middleware('permission:masterdata,is_read');
        Route::get('/parameter-list/datatable', [ParameterMasterController::class, 'getDataTableV2'])->name('parameter.get.data')->middleware('permission:masterdata,is_read');
        Route::put('/parameter-list/edit', [ParameterMasterController::class, 'update'])->name('parameter.edit.data')->middleware('permission:masterdata,is_update');

        //PARAMETER DETAIL
        Route::get('/parameter-list-detail/view/{id}', [ParameterDetailController::class, 'index'])->name('parameter-detail.view.data')->middleware('permission:masterdata,is_read');
        Route::get('/parameter-list-detail/datatable', [ParameterDetailController::class, 'getDataTable'])->name('parameter-detail.get.data')->middleware('permission:masterdata,is_read');
        Route::put('/parameter-list-detail/edit', [ParameterDetailController::class, 'update'])->name('parameter-detail.edit.data')->middleware('permission:masterdata,is_update');
        Route::post('/parameter-list-detail/insert', [ParameterDetailController::class, 'create'])->name('parameter-detail.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/parameter-list-detail/order-number', [ParameterDetailController::class, 'editOrderNumber'])->name('parameter-detail.edit.order.data')->middleware('permission:masterdata,is_update');
        Route::delete('/parameter-list-detail/{id}', [ParameterDetailController::class, 'destroy'])->name('parameter-detail.delete.data')->middleware('permission:masterdata,is_delete');

        //REGION
        Route::get('/region/list/{type}', [RegionController::class, 'listDataRegion'])->name('region.get.all.data');

        //PRODUCT TAG
        Route::get('/masterdata/product-tag-list', [ProductTagController::class, 'index'])->name('masterdata.product-tag.view')->middleware('permission:masterdata,is_read');
        Route::get('/masterdata/product-tag-list/datatable', [ProductTagController::class, 'getDataTable'])->name('masterdata.product-tag.get.data')->middleware('permission:masterdata,is_read');
        Route::post('/masterdata/product-tag-list/insert', [ProductTagController::class, 'create'])->name('masterdata.product-tag.add.data')->middleware('permission:masterdata,is_create');
        Route::put('/masterdata/product-tag-list/edit', [ProductTagController::class, 'update'])->name('masterdata.product-tag.edit.data')->middleware('permission:masterdata,is_update');
        Route::get('/masterdata/product-tag-list/view/{guid}', [ProductTagController::class, 'viewEdit'])->name('masterdata.product-tag.view.data')->middleware('permission:masterdata,is_read');
        Route::delete('/masterdata/product-tag-list/{guid}', [ProductTagController::class, 'destroy'])->name('masterdata.product-tag.delete.edit.data')->middleware('permission:masterdata,is_delete');
        Route::get('/masterdata/product-tag-list/list', [ProductTagController::class, 'listData'])->name('masterdata.product-tag.get.list.data')->middleware('permission:masterdata,is_read');

     /************************
     ** HUMAN RESOURCES ROUTES **
     *************************/
        
        //EMPLOYEE
        Route::get('/employee-list', [UserController::class, 'index'])->name('hr.user.view.data')->middleware('permission:user,is_read');
        Route::get('/employee-list/list', [UserController::class, 'listData'])->name('hr.user.get.all.data')->middleware('permission:user,is_read');
        Route::get('/employee-list/datatable', [UserController::class, 'filterData'])->name('hr.user.get.data')->middleware('permission:user,is_read');
        Route::post('/employee-list/insert', [UserController::class, 'create'])->name('hr.user.add.data')->middleware('permission:user,is_create');
        Route::put('/employee-list/edit', [UserController::class, 'update'])->name('hr.user.edit.data')->middleware('permission:user,is_update');
        Route::get('/employee-list/edit/{guid}', [UserController::class, 'viewEditData'])->name('hr.user.view.edit.data')->middleware('permission:user,is_update');
        Route::get('/employee-list/{guid}', [UserController::class, 'getData'])->name('hr.user.get.edit.data')->middleware('permission:user,is_update');
        Route::get('/employee-list/detail/{guid}', [UserController::class, 'viewDetailData'])->name('hr.user.view.detail.data')->middleware('permission:user,is_read');
        Route::delete('/employee-list/{guid}', [UserController::class, 'destroy'])->name('hr.user.delete.data')->middleware('permission:user,is_delete');
        Route::post('/employee-list/upload-profile-image/{guid}', [UserController::class, 'uploadImage'])->name('hr.user.upload.image.data')->middleware('permission:user,is_create');

        //ROLE MANAGEMENT
        Route::get('/role-management-list', [RoleManagementController::class, 'index'])->name('hr.role-management.view.data')->middleware('permission:role-management,is_read');
        Route::get('/role-management-list/datatable', [RoleManagementController::class, 'getDataTable'])->name('hr.role-management.get.data')->middleware('permission:role-management,is_read');
        Route::get('/role-management-list/edit/{guid}', [RoleManagementController::class, 'edit'])->name('hr.role-management.edit.view.data')->middleware('permission:role-management,is_update');
        Route::get('/role-management-list/view/{guid}', [RoleManagementController::class, 'viewData'])->name('hr.role-management.view.detail.data')->middleware('permission:role-management,is_read');
        Route::put('/role-management-list/edit/{guid}', [RoleManagementController::class, 'update'])->name('hr.role-management.edit.data')->middleware('permission:role-management,is_update');

        
         //ATTENDANCE
         Route::get('/attendance-list', [AttendanceController::class, 'index'])->name('hr.attendance.view.data')->middleware('permission:attendance,is_read');
         Route::get('/attendance-list/datatable', [AttendanceController::class, 'filterData'])->name('hr.attendance.get.data')->middleware('permission:attendance,is_read');
         Route::post('/attendance-list/insert', [AttendanceController::class, 'create'])->name('hr.attendance.add.data')->middleware('permission:attendance,is_create');
         Route::put('/attendance-list/{guid}', [AttendanceController::class, 'update'])->name('hr.attendance.edit.data')->middleware('permission:attendance,is_update');
         Route::get('/attendance-list/view/{guid}', [AttendanceController::class, 'viewData'])->name('hr.attendance.view')->middleware('permission:attendance,is_read');

    /************************
     ** MARKETING ROUTES **
     *************************/

        //COMPANY
        Route::get('/company-list', [CompanyController::class, 'index'])->name('company-list.view.data')->middleware('permission:marketing-company,is_read');
        Route::get('/company-list/list', [CompanyController::class, 'listData'])->name('company-list.get.all.data')->middleware('permission:marketing-company,is_read');
        Route::get('/company-list/datatable', [CompanyController::class, 'getDataTable'])->name('company-list.get.data')->middleware('permission:marketing-company,is_read');
        Route::post('/company-list/insert', [CompanyController::class, 'create'])->name('company-list.add.data')->middleware('permission:marketing-company,is_create');
        Route::put('/company-list/edit', [CompanyController::class, 'update'])->name('company-list.edit.data')->middleware('permission:marketing-company,is_update');
        Route::get('/company-list/view/{id}', [CompanyController::class, 'viewData'])->name('company-list.view')->middleware('permission:marketing-company,is_read');
        Route::delete('/company-list/{id}', [CompanyController::class, 'destroy'])->name('company-list.delete.data')->middleware('permission:marketing-company,is_delete');
    
        //CLIENT
        Route::get('/client/list/{guid}', [ClientController::class, 'listClient'])->name('client.get.data');
        Route::get('/client-list', [ClientController::class, 'index'])->name('client-list.view.data')->middleware('permission:marketing-client,is_read');
        Route::get('/client-list/list', [ClientController::class, 'listData'])->name('client-list.get.all.data')->middleware('permission:marketing-client,is_read');
        Route::get('/client-list/datatable', [ClientController::class, 'getDataTable'])->name('client-list.get.data')->middleware('permission:marketing-client,is_read');
        Route::post('/client-list/insert', [ClientController::class, 'create'])->name('client-list.add.data')->middleware('permission:marketing-client,is_create');
        Route::put('/client-list/edit', [ClientController::class, 'update'])->name('client-list.edit.data')->middleware('permission:marketing-client,is_update');
        Route::get('/client-list/view/{guid}', [ClientController::class, 'viewData'])->name('client-list.view')->middleware('permission:marketing-client,is_read');
        Route::delete('/client-list/{guid}', [ClientController::class, 'destroy'])->name('client-list.delete.data')->middleware('permission:marketing-client,is_delete');

        //NETWORK
        Route::get('/network-list', [NetworkController::class, 'index'])->name('network-list.view.data')->middleware('permission:marketing-network,is_read');
        Route::get('/network-list/list', [NetworkController::class, 'listData'])->name('network-list.get.all.data')->middleware('permission:marketing-network,is_read');
        Route::get('/network-list/datatable', [NetworkController::class, 'getDataTable'])->name('network-list.get.data')->middleware('permission:marketing-network,is_read');
        Route::post('/network-list/insert', [NetworkController::class, 'create'])->name('network-list.add.data')->middleware('permission:marketing-network,is_create');
        Route::put('/network-list/edit', [NetworkController::class, 'update'])->name('network-list.edit.data')->middleware('permission:marketing-network,is_update');
        Route::get('/network-list/view/{guid}', [NetworkController::class, 'viewData'])->name('network-list.view')->middleware('permission:marketing-network,is_read');
        Route::delete('/network-list/{guid}', [NetworkController::class, 'destroy'])->name('network-list.delete.data')->middleware('permission:marketing-network,is_delete');

        //LEADS
        Route::get('/leads-list', [LeadController::class, 'index'])->name('leads-list.view.data')->middleware('permission:marketing-leads,is_read');
        Route::get('/leads-list/list', [LeadController::class, 'listData'])->name('leads-list.get.all.data')->middleware('permission:marketing-leads,is_read');
        Route::get('/leads-list/datatable', [LeadController::class, 'getDataTable'])->name('leads-list.get.data')->middleware('permission:marketing-leads,is_read');
        Route::post('/leads-list/insert', [LeadController::class, 'create'])->name('leads-list.add.data')->middleware('permission:marketing-leads,is_create');
        Route::put('/leads-list/edit', [LeadController::class, 'update'])->name('leads-list.edit.data')->middleware('permission:marketing-leads,is_update');
        Route::get('/leads-list/edit/{guid}', [LeadController::class, 'edit'])->name('leads-list.edit.view.data')->middleware('permission:marketing-leads,is_update');
        Route::get('/leads-list/view/{guid}', [LeadController::class, 'viewData'])->name('leads-list.view')->middleware('permission:marketing-leads,is_read');
        Route::delete('/leads-list/{guid}', [LeadController::class, 'destroy'])->name('leads-list.delete.data')->middleware('permission:marketing-leads,is_delete');

        //LEADS DETAIL
        Route::get('/leads-list/edit/{leads_guid}/detail-list', [LeadDetailController::class, 'index'])->name('leads-detail-list.view.data')->middleware('permission:marketing-leads,is_read');
        Route::get('/leads-list/edit/{leads_guid}/detail-list/list', [LeadDetailController::class, 'listData'])->name('leads-detail-list.get.all.data')->middleware('permission:marketing-leads,is_read');
        Route::get('/leads-list/edit/{leads_guid}/detail-list/datatable', [LeadDetailController::class, 'getDataTable'])->name('leads-detail-list.get.data')->middleware('permission:marketing-leads,is_read');
        Route::post('/leads-list/edit/{leads_guid}/detail-list/insert', [LeadDetailController::class, 'create'])->name('leads-detail-list.add.data')->middleware('permission:marketing-leads,is_create');
        Route::put('/leads-list/edit/{leads_guid}/detail-list/edit', [LeadDetailController::class, 'update'])->name('leads-detail-list.edit.data')->middleware('permission:marketing-leads,is_update');
        Route::get('/leads-list/edit/{leads_guid}/detail-list/view/{leads_detail_guid}', [LeadDetailController::class, 'viewData'])->name('leads-detail-list.view')->middleware('permission:marketing-leads,is_read');
        Route::delete('/leads-list/edit/{leads_guid}/detail-list/{leads_detail_guid}', [LeadDetailController::class, 'destroy'])->name('leads-detail-list.delete.data')->middleware('permission:marketing-leads,is_delete');

    /*****************************
     ** PROJECT ROUTES **
     *****************************/
    Route::get('/project-list', [ProjectController::class, 'index'])->name('project-list.view.data')->middleware('permission:project-project-list,is_read');
    Route::get('/project-list/list', [ProjectController::class, 'listData'])->name('project-list.get.all.data')->middleware('permission:project-project-list,is_read');
    Route::get('/project-list/datatable', [ProjectController::class, 'getDataTable'])->name('project-list.get.data')->middleware('permission:project-project-list,is_read');
    Route::post('/project-list/insert', [ProjectController::class, 'create'])->name('project-list.add.data')->middleware('permission:project-project-list,is_create');
    Route::put('/project-list/edit', [ProjectController::class, 'update'])->name('project-list.edit.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{guid}', [ProjectController::class, 'edit'])->name('project-list.edit.view.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/view/{guid}', [ProjectController::class, 'viewData'])->name('project-list.view')->middleware('permission:project-project-list,is_read');
    Route::get('/project-list/detail/{guid}', [ProjectController::class, 'viewDataV2'])->name('project-list.view')->middleware('permission:project-project-list,is_read');
    Route::delete('/project-list/{guid}', [ProjectController::class, 'destroy'])->name('project-list.delete.data')->middleware('permission:project-project-list,is_delete');

    /*****************************
     ** PROJECT PLATFORM ROUTES **
     *****************************/
    Route::get('/project-list/edit/{project_guid}/platform-list', [ProjectPlatformController::class, 'index'])->name('project-list.platform.view.data')->middleware('permission:project-project-list,is_read');
    Route::get('/project-list/edit/{project_guid}/platform-list/datatable', [ProjectPlatformController::class, 'getDataTable'])->name('project-list.platform.get.data')->middleware('permission:project-project-list,is_read');
    Route::post('/project-list/edit/{project_guid}/platform-list/insert', [ProjectPlatformController::class, 'create'])->name('project-list.platform.add.data')->middleware('permission:project-project-list,is_create');
    Route::put('/project-list/edit/{project_guid}/platform-list/edit', [ProjectPlatformController::class, 'update'])->name('project-list.platform.edit.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{project_guid}/platform-list/edit/{project_platform_id}', [ProjectPlatformController::class, 'edit'])->name('project-list.platform.edit.view.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{project_guid}/platform-list/view/{project_platform_id}', [ProjectPlatformController::class, 'viewData'])->name('project-list.platform.view')->middleware('permission:project-project-list,is_read');
    Route::delete('/project-list/edit/{project_guid}/platform-list/{project_platform_id}', [ProjectPlatformController::class, 'destroy'])->name('project-list.platform.delete.data')->middleware('permission:project-project-list,is_delete');

    /*****************************
     ** PROJECT INTEGRATION ROUTES **
     *****************************/
    Route::get('/project-list/edit/{project_guid}/integration-list', [ProjectIntegrationController::class, 'index'])->name('project-list.integration.view.data')->middleware('permission:project-project-list,is_read');
    Route::get('/project-list/edit/{project_guid}/integration-list/datatable', [ProjectIntegrationController::class, 'getDataTable'])->name('project-list.integration.get.data')->middleware('permission:project-project-list,is_read');
    Route::post('/project-list/edit/{project_guid}/integration-list/insert', [ProjectIntegrationController::class, 'create'])->name('project-list.integration.add.data')->middleware('permission:project-project-list,is_create');
    Route::put('/project-list/edit/{project_guid}/integration-list/edit', [ProjectIntegrationController::class, 'update'])->name('project-list.integration.edit.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{project_guid}/integration-list/edit/{project_integration_id}', [ProjectIntegrationController::class, 'edit'])->name('project-list.integration.edit.view.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{project_guid}/integration-list/view/{project_development_id}', [ProjectIntegrationController::class, 'viewData'])->name('project-list.integration.view')->middleware('permission:project-project-list,is_read');
    Route::delete('/project-list/edit/{project_guid}/integration-list/{project_development_id}', [ProjectIntegrationController::class, 'destroy'])->name('project-list.integration.delete.data')->middleware('permission:project-project-list,is_delete');

    /*****************************
     ** PROJECT MEMBER ROUTES **
     *****************************/
    Route::get('/project-list/edit/{project_guid}/member-list', [ProjectMemberController::class, 'index'])->name('project-list.member.view.data')->middleware('permission:project-project-list,is_read');
    Route::get('/project-list/edit/{project_guid}/member-list/datatable', [ProjectMemberController::class, 'getDataTable'])->name('project-list.member.get.data')->middleware('permission:project-project-list,is_read');
    Route::post('/project-list/edit/{project_guid}/member-list/insert', [ProjectMemberController::class, 'create'])->name('project-list.member.add.data')->middleware('permission:project-project-list,is_create');
    Route::put('/project-list/edit/{project_guid}/member-list/edit', [ProjectMemberController::class, 'update'])->name('project-list.member.edit.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{project_guid}/member-list/edit/{project_job_id}/{pic_guid}', [ProjectMemberController::class, 'edit'])->name('project-list.member.edit.view.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{project_guid}/member-list/view/{project_job_id}/{pic_guid}', [ProjectMemberController::class, 'viewData'])->name('project-list.member.view')->middleware('permission:project-project-list,is_read');
    Route::delete('/project-list/edit/{project_guid}/member-list/{project_job_id}/{pic_guid}', [ProjectMemberController::class, 'destroy'])->name('project-list.member.delete.data')->middleware('permission:project-project-list,is_delete');

    /*****************************
     ** PROJECT PROGRESS ROUTES **
     *****************************/
    Route::get('/project-list/edit/{project_guid}/progress-list', [ProjectProgressController::class, 'index'])->name('project-list.progress.view.data')->middleware('permission:project-project-list,is_read');
    Route::get('/project-list/edit/{project_guid}/progress-list/datatable', [ProjectProgressController::class, 'getDataTable'])->name('project-list.progress.get.data')->middleware('permission:project-project-list,is_read');
    Route::post('/project-list/edit/{project_guid}/progress-list/insert', [ProjectProgressController::class, 'create'])->name('project-list.progress.add.data')->middleware('permission:project-project-list,is_create');
    Route::put('/project-list/edit/{project_guid}/progress-list/edit', [ProjectProgressController::class, 'update'])->name('project-list.progress.edit.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{project_guid}/progress-list/edit/{guid}', [ProjectProgressController::class, 'edit'])->name('project-list.progress.edit.view.data')->middleware('permission:project-project-list,is_update');
    Route::get('/project-list/edit/{project_guid}/progress-list/view/{guid}', [ProjectProgressController::class, 'viewData'])->name('project-list.progress.view')->middleware('permission:project-project-list,is_read');
    Route::delete('/project-list/edit/{project_guid}/progress-list/{guid}', [ProjectProgressController::class, 'destroy'])->name('project-list.progress.delete.data')->middleware('permission:project-project-list,is_delete');
    
    /*****************************
     ** IMPORT ROUTES **
     *****************************/
    Route::get('/import-data-list', [ImportController::class, 'index'])->name('import.view.data')->middleware('permission:import-data,is_read');
    Route::post('/import-position', [ImportController::class, 'importPosition'])->name('import.position.data')->middleware('permission:masterdata,is_create');
    Route::post('/import-office', [ImportController::class, 'importOffice'])->name('import.office.data')->middleware('permission:masterdata,is_create');
    Route::post('/import-department', [ImportController::class, 'importDepartment'])->name('import.department.data')->middleware('permission:masterdata,is_create');
    Route::post('/import-division', [ImportController::class, 'importDivision'])->name('import.division.data')->middleware('permission:masterdata,is_create');
    Route::post('/import-user', [ImportController::class, 'importUser'])->name('import.user.data')->middleware('permission:user,is_create');
    Route::post('/import-company', [ImportController::class, 'importCompany'])->name('import.company.data')->middleware('permission:marketing-company,is_create');
    Route::post('/import-client', [ImportController::class, 'importClient'])->name('import.client.data')->middleware('permission:marketing-client,is_create');
    Route::post('/import-network', [ImportController::class, 'importNetwork'])->name('import.network.data')->middleware('permission:marketing-network,is_create');
    Route::post('/import-leads', [ImportController::class, 'importLeads'])->name('import.leads.data')->middleware('permission:marketing-network,is_create');
    Route::post('/import-project', [ImportController::class, 'importProject'])->name('import.project.data')->middleware('permission:project-project-list,is_create');
    Route::post('/import-attendance', [ImportController::class, 'importAttendance'])->name('import.attendance.data')->middleware('permission:attendance,is_create');

    Route::get('/download-template-user', [ImportController::class, 'downloadUser'])->name('download.template.user.data')->middleware('permission:user,is_create');
    Route::get('/download-template-office', [ImportController::class, 'downloadOffice'])->name('download.template.office.data')->middleware('permission:masterdata,is_create');
    Route::get('/download-template-division', [ImportController::class, 'downloadDivision'])->name('download.template.division.data')->middleware('permission:masterdata,is_create');
    Route::get('/download-template-department', [ImportController::class, 'downloadDepartment'])->name('download.template.department.data')->middleware('permission:masterdata,is_create');
    Route::get('/download-template-position', [ImportController::class, 'downloadPosition'])->name('download.template.position.data')->middleware('permission:masterdata,is_create');
    Route::get('/download-template-company', [ImportController::class, 'downloadCompany'])->name('download.template.company.data')->middleware('permission:marketing-company,is_create');
    Route::get('/download-template-client', [ImportController::class, 'downloadClient'])->name('download.template.client.data')->middleware('permission:marketing-client,is_create');
    Route::get('/download-template-network', [ImportController::class, 'downloadNetwork'])->name('download.template.network.data')->middleware('permission:marketing-network,is_create');
    Route::get('/download-template-leads', [ImportController::class, 'downloadLeads'])->name('download.template.leads.data')->middleware('permission:marketing-leads,is_create');

    /*****************************
     ** EXPORT ROUTES **
     *****************************/
    Route::get('/export-position', [ExportController::class, 'exportPosition'])->name('export.position.data')->middleware('permission:masterdata,is_read');
    Route::get('/export-office', [ExportController::class, 'exportOffice'])->name('export.office.data')->middleware('permission:masterdata,is_read');
    Route::get('/export-department', [ExportController::class, 'exportDepartment'])->name('export.department.data')->middleware('permission:masterdata,is_read');
    Route::get('/export-division', [ExportController::class, 'exportDivision'])->name('export.division.data')->middleware('permission:masterdata,is_read');
    Route::get('/export-user', [ExportController::class, 'exportUser'])->name('export.user.data')->middleware('permission:user,is_read');
    Route::get('/export-company', [ExportController::class, 'exportCompany'])->name('export.company.data')->middleware('permission:marketing-company,is_read');
    Route::get('/export-client', [ExportController::class, 'exportClient'])->name('export.client.data')->middleware('permission:marketing-company,is_read');
    Route::get('/export-network', [ExportController::class, 'exportNetwork'])->name('export.network.data')->middleware('permission:marketing-network,is_read');
    Route::get('/export-leads', [ExportController::class, 'exportLeads'])->name('export.leads.data')->middleware('permission:marketing-leads,is_read');
    Route::get('/export-project', [ExportController::class, 'exportProject'])->name('export.project.data')->middleware('permission:project-project-list,is_read');
    Route::get('/export-attendance', [ExportController::class, 'exportAttendance'])->name('export.attendance.data')->middleware('permission:attendance,is_read');
    Route::get('/export-product-tag', [ExportController::class, 'exportProductTag'])->name('export.product-tag.data')->middleware('permission:masterdata,is_read');

     /*****************************
     ** MAINTENANCE ROUTES **
     *****************************/
    Route::get('/page-maintenance', [ExceptionController::class, 'notFound'])->name('not.found');
});

require __DIR__ . '/auth.php';
