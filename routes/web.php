<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadsActivityController;
use App\Http\Controllers\LeadsDocumentController;
use App\Http\Controllers\LeadsNotesController;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\ParameterDetailController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductCommercialController;
use App\Http\Controllers\ProductCommercialGuidelineController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProjectActivityController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectIntegrationController;
use App\Http\Controllers\ProjectMemberController;
use App\Http\Controllers\ProjectPlatformController;
use App\Http\Controllers\ProjectProgressController;
use App\Http\Controllers\ProjectServiceController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\LeaveApprovalController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\controllers\PublicHolidayController;
use App\Http\controllers\EmployeeConfigurationController;
use App\Http\controllers\HumanResourcesController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductFeatureController;
use App\Http\Controllers\ProductTypeFeatureController;
use App\Http\Controllers\DashboardMarketingController;
use App\Http\Controllers\DashboardProjectController;
use App\Http\Controllers\LeadsMemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

Route::middleware(['auth', 'user.session'])->group(function () {
    // Dashboard General 
    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');
    // Dashboard Marketing
    Route::get('/dashboard-marketing', [DashboardMarketingController::class, 'index'])->name('dashboard-marketing');
    // Dashboard Project
    Route::get('/dashboard-project', [DashboardProjectController::class, 'index'])->name('dashboard-project');

    // Route::get('/dashboard-humanresources', [HumanResourcesController::class, 'index'])->name('dashboard-humanresources');

    // Route::get('/dashboard-humanresources/attendance-details/{guid}', [HumanResourcesController::class, 'attendanceDetails'])->name('dashboard-humanresources.attendance-details');

    /********************
     ** PROFILE ROUTES **
     ********************/
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/', [ProfileController::class, 'editView'])->name('profile-view-data');
        Route::get('/change-password', [ProfileController::class, 'changePasswordView'])->name('profile-change-password-view');
        Route::post('/', [ProfileController::class, 'editData'])->name('profile-edit-data');
        Route::post('/change-password', [ProfileController::class, 'changePasswordData'])->name('profile-change-password-data');
        Route::post('/change-profile-picture', [ProfileController::class, 'changeProfilePictureData'])->name('profile-profile-picture-data');
    });


    /********************
     ** NAVBAR ROUTES **
     ********************/
    Route::prefix('menu-access')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('navbar-view-data')->middleware('permission:configuration-access-management-menu-access,is_read');
        Route::get('/list/parent', [PermissionController::class, 'dropDownDataParent'])->name('navbar-dropdown-parent-data')->middleware('permission:configuration-access-management-menu-access,is_read');
        Route::get('/list', [PermissionController::class, 'dropDownData'])->name('navbar-dropdown-data')->middleware('permission:configuration-access-management-menu-access,is_read');
        Route::get('/datatable', [PermissionController::class, 'getDataTable'])->name('navbar-datatable-data')->middleware('permission:configuration-access-management-menu-access,is_create');;
        Route::post('/insert', [PermissionController::class, 'create'])->name('navbar-add-data')->middleware('permission:configuration-access-management-menu-access,is_create');
        Route::get('/view/{id}', [PermissionController::class, 'viewEdit'])->name('navbar-detail-data')->middleware('permission:configuration-access-management-menu-access,is_update');
        Route::put('/edit', [PermissionController::class, 'update'])->name('navbar-edit-data')->middleware('permission:configuration-access-management-menu-access,is_update');
        Route::delete('/{id}', [PermissionController::class, 'destroy'])->name('navbar-delete-data')->middleware('permission:configuration-access-management-menu-access,is_delete');
    });

    /********************
     ** ROLE ROUTES **
     ********************/
    Route::prefix('role')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('role-view-data')->middleware('permission:configuration-access-management-role,is_read');
        Route::get('/datatable', [RoleController::class, 'getDataTable'])->name('role-datatable-data')->middleware('permission:configuration-access-management-role,is_read');
        Route::get('/list', [RoleController::class, 'dropDownData'])->name('role-dropdown-data')->middleware('permission:configuration-access-management-role,is_read');
        Route::post('/insert', [RoleController::class, 'create'])->name('role-add-data')->middleware('permission:configuration-access-management-role,is_create');
        Route::put('/edit', [RoleController::class, 'update'])->name('role-edit-data')->middleware('permission:configuration-access-management-role,is_update');
        Route::get('/view/{guid}', [RoleController::class, 'viewData'])->name('role-detail-data')->middleware('permission:configuration-access-management-role,is_read');
        Route::delete('/{guid}', [RoleController::class, 'destroy'])->name('role-delete-data')->middleware('permission:configuration-access-management-role,is_delete');
    });

    /********************
     ** MASTERDATA ROUTES **
     ********************/
    
    Route::prefix('masterdata')->group(function () {
        Route::get('/', [OfficeController::class, 'index'])->name('masterdata-view-data')->middleware('permission:configuration-masterdata,is_read');

        //OFFICE
        Route::prefix('office')->group(function () {
            Route::get('/', [OfficeController::class, 'index'])->name('office-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [OfficeController::class, 'getDataTable'])->name('office-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/list', [OfficeController::class, 'dropDownData'])->name('office-dropdown-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [OfficeController::class, 'create'])->name('office-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [OfficeController::class, 'update'])->name('office-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [OfficeController::class, 'viewData'])->name('office-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [OfficeController::class, 'destroy'])->name('office-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });

        //DEPARTMENT
        Route::prefix('department')->group(function () {
            Route::get('/', [DepartmentController::class, 'index'])->name('department-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [DepartmentController::class, 'getDataTable'])->name('department-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/list', [DepartmentController::class, 'dropDownData'])->name('department-dropdown-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [DepartmentController::class, 'create'])->name('department-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [DepartmentController::class, 'update'])->name('department-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [DepartmentController::class, 'viewData'])->name('department-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [DepartmentController::class, 'destroy'])->name('department-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });

        //DIVISION
        Route::prefix('division')->group(function () {
            Route::get('/', [DivisionController::class, 'index'])->name('division-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [DivisionController::class, 'getDataTable'])->name('division-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/list/{guid}', [DivisionController::class, 'dropDownData'])->name('division-dropdown-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [DivisionController::class, 'create'])->name('division-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [DivisionController::class, 'update'])->name('division-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [DivisionController::class, 'viewData'])->name('division-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [DivisionController::class, 'destroy'])->name('division-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });

        //POSITION
        Route::prefix('position')->group(function () {
            Route::get('/', [PositionController::class, 'index'])->name('position-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [PositionController::class, 'getDataTable'])->name('position-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/list', [PositionController::class, 'dropDownData'])->name('position-dropdown-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [PositionController::class, 'create'])->name('position-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [PositionController::class, 'update'])->name('position-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [PositionController::class, 'viewData'])->name('position-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [PositionController::class, 'destroy'])->name('position-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });

        //PARAMETER DETAIL
        Route::prefix('parameter')->group(function () {
            Route::get('/detail/{id}', [ParameterDetailController::class, 'index'])->name('parameter-detail-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [ParameterDetailController::class, 'getDataTable'])->name('parameter-detail-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/list/{id}', [ParameterDetailController::class, 'dropDownData'])->name('parameter-detail-dropdown-data')->middleware('permission:marketing-company,is_read');
            Route::put('/edit', [ParameterDetailController::class, 'update'])->name('parameter-detail-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::post('/insert', [ParameterDetailController::class, 'create'])->name('parameter-detail-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/order-number', [ParameterDetailController::class, 'editOrderNumber'])->name('parameter-detail-number-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{id}', [ParameterDetailController::class, 'viewData'])->name('parameter-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/list/{id}', [ParameterDetailController::class, 'destroy'])->name('parameter-detail-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });

        //REGION
        Route::prefix('region')->group(function () {
            Route::get('/list/{type}', [RegionController::class, 'dropDownData'])->name('region-dropdown-data');
        });

        //PUBLIC HOLIDAY
        Route::prefix('public-holiday')->group(function () {
            Route::get('/', [PublicHolidayController::class, 'index'])->name('public-holiday-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [PublicHolidayController::class, 'getDataTable'])->name('public-holiday-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/list', [PublicHolidayController::class, 'dropDownData'])->name('public-holiday-dropdown-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [PublicHolidayController::class, 'create'])->name('public-holiday-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [PublicHolidayController::class, 'update'])->name('public-holiday-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [PublicHolidayController::class, 'viewData'])->name('public-holiday-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [PublicHolidayController::class, 'destroy'])->name('public-holiday-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });

        // EMPLOYEE CONFIGURATION
        Route::prefix('employee-configuration')->group(function () {
            Route::get('/', [EmployeeConfigurationController::class, 'index'])->name('employee-configuration-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [EmployeeConfigurationController::class, 'getDataTable'])->name('employee-configuration-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/list', [EmployeeConfigurationController::class, 'dropDownData'])->name('employee-configuration-dropdown-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [EmployeeConfigurationController::class, 'create'])->name('employee-configuration-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [EmployeeConfigurationController::class, 'update'])->name('employee-configuration-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [EmployeeConfigurationController::class, 'viewData'])->name('employee-configuration-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [EmployeeConfigurationController::class, 'destroy'])->name('employee-configuration-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });
    });

    /************************
     ** HUMAN RESOURCES ROUTES **
     *************************/

    //EMPLOYEE
    Route::prefix('employee')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('employee-view-data')->middleware('permission:human-resource-employee,is_read');
        Route::get('/list', [UserController::class, 'dropDownData'])->name('employee-dropdown-data')->middleware('permission:human-resource-employee,is_read');
        Route::get('/datatable', [UserController::class, 'getDataTable'])->name('employee-datatable-data')->middleware('permission:human-resource-employee,is_read');
        Route::post('/insert', [UserController::class, 'create'])->name('employee-add-data')->middleware('permission:human-resource-employee,is_create');
        Route::put('/edit', [UserController::class, 'update'])->name('employee-edit-data')->middleware('permission:human-resource-employee,is_update');
        Route::get('/{guid}', [UserController::class, 'viewData'])->name('employee-detail-data')->middleware('permission:human-resource-employee,is_update');
        Route::delete('/{guid}', [UserController::class, 'destroy'])->name('employee-delete-data')->middleware('permission:human-resource-employee,is_delete');
    });

    //ROLE MANAGEMENT
    Route::prefix('role-management-list')->group(function () {
        Route::get('/', [RoleManagementController::class, 'index'])->name('hr.role-management.view.data')->middleware('permission:role-management,is_read');
        Route::get('/datatable', [RoleManagementController::class, 'getDataTable'])->name('hr.role-management.get.data')->middleware('permission:role-management,is_read');
        Route::get('/edit/{guid}', [RoleManagementController::class, 'edit'])->name('hr.role-management.edit.view.data')->middleware('permission:role-management,is_update');
        Route::get('/view/{guid}', [RoleManagementController::class, 'viewData'])->name('hr.role-management.view.detail.data')->middleware('permission:role-management,is_read');
        Route::put('/edit/{guid}', [RoleManagementController::class, 'update'])->name('hr.role-management.edit.data')->middleware('permission:role-management,is_update');
    });

    //ATTENDANCE
    Route::prefix('attendance')->middleware('permission:human-resource-attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('attendance-view-data')->middleware('permission:human-resource-attendance,is_read');
        Route::get('/list', [AttendanceController::class, 'dropDownData'])->name('attendance-dropdown-data')->middleware('permission:human-resource-attendance,is_read');
        Route::get('/datatable', [AttendanceController::class, 'getDataTable'])->name('attendance-datatable-data')->middleware('permission:human-resource-attendance,is_read');
        Route::post('/insert', [AttendanceController::class, 'create'])->name('attendance-add-data')->middleware('permission:human-resource-attendance,is_create');
        Route::put('/edit', [AttendanceController::class, 'update'])->name('attendance-edit-data')->middleware('permission:human-resource-attendance,is_update');
        Route::get('/{guid}', [AttendanceController::class, 'viewData'])->name('attendance-detail-data')->middleware('permission:human-resource-attendance,is_read');
        Route::delete('/{guid}', [AttendanceController::class, 'destroy'])->name('attendance-delete-data')->middleware('permission:human-resource-attendance,is_delete');
    });


    //LEAVE REQUEST
    Route::prefix('leave-request')->middleware('permission:human-resource-leave-request')->group(function(){
        Route::get('/', [LeaveRequestController::class, 'index'])->name('leave-request-view-data')->middleware('permission:human-resource-leave-request,is_read');
        Route::get('/list', [LeaveRequestController::class, 'dropDownData'])->name('leave-request-dropdown-data')->middleware('permission:human-resource-leave-request,is_read');
        Route::get('/datatable', [LeaveRequestController::class, 'getDataTable'])->name('leave-request-datatable-data')->middleware('permission:human-resource-leave-request,is_read');
        Route::post('/insert', [LeaveRequestController::class, 'create'])->name('leave-request-add-data')->middleware('permission:human-resource-leave-request,is_create');
        Route::put('/edit', [LeaveRequestController::class, 'update'])->name('leave-request-edit-data')->middleware('permission:human-resource-leave-request,is_update');
        Route::get('/{guid}', [LeaveRequestController::class, 'viewData'])->name('leave-request-detail-data')->middleware('permission:human-resource-leave-request,is_read');
        Route::delete('/{guid}', [LeaveRequestController::class, 'destroy'])->name('leave-request-delete-data')->middleware('permission:human-resource-leave-request,is_delete');
    });

    //LEAVE APPROVAL
    Route::prefix('leave-approval')->middleware('permission:human-resource-leave-approval')->group(function(){
        Route::get('/', [LeaveApprovalController::class, 'index'])->name('leave-approval-view-data')->middleware('permission:human-resource-leave-approval,is_read');
        Route::get('/list', [LeaveApprovalController::class, 'dropDownData'])->name('leave-approval-dropdown-data')->middleware('permission:human-resource-leave-approval,is_read');
        Route::get('/datatable', [LeaveApprovalController::class, 'getDataTable'])->name('leave-approval-datatable-data')->middleware('permission:human-resource-leave-approval,is_read');
        Route::post('/insert', [LeaveApprovalController::class, 'create'])->name('leave-approval-add-data')->middleware('permission:human-resource-leave-approval,is_create');
        Route::put('/edit', [LeaveApprovalController::class, 'update'])->name('leave-approval-edit-data')->middleware('permission:human-resource-leave-approval,is_update');
        Route::get('/{guid}', [LeaveApprovalController::class, 'viewData'])->name('leave-approval-detail-data')->middleware('permission:human-resource-leave-approval,is_read');
        Route::delete('/{guid}', [LeaveApprovalController::class, 'destroy'])->name('leave-approval-delete-data')->middleware('permission:human-resource-leave-approval,is_delete');
    });


    /************************
     ** MARKETING ROUTES **
     *************************/

    //PRODUCT
    Route::prefix('product')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('product-view-data')->middleware('permission:human-resource-product,is_read');
        Route::get('/list', [ProductController::class, 'dropDownData'])->name('product-dropdown-data')->middleware('permission:human-resource-product,is_read');
        Route::get('/datatable', [ProductController::class, 'getDataTable'])->name('product-datatable-data')->middleware('permission:human-resource-product,is_read');
        Route::post('/insert', [ProductController::class, 'create'])->name('product-add-data')->middleware('permission:human-resource-product,is_create');
        Route::put('/edit', [ProductController::class, 'update'])->name('product-edit-data')->middleware('permission:human-resource-product,is_update');
        Route::put('/edit/detail', [ProductController::class, 'updateDetail'])->name('product-edit-detail-data')->middleware('permission:human-resource-product,is_update');
        Route::get('/{guid}/detail', [ProductController::class, 'viewPage'])->name('product-view-page')->middleware('permission:human-resource-product,is_read');
        Route::get('/{guid}', [ProductController::class, 'viewData'])->name('product-detail-data')->middleware('permission:human-resource-product,is_update');
        Route::delete('/{guid}', [ProductController::class, 'destroy'])->name('product-delete-data')->middleware('permission:human-resource-product,is_delete');

        Route::prefix('feature')->group(function () {
            Route::get('/', [ProductFeatureController::class, 'index'])->name('feature-view-data')->middleware('permission:human-resource-product,is_read');
            Route::get('/list', [ProductFeatureController::class, 'dropDownData'])->name('feature-dropdown-data')->middleware('permission:human-resource-product,is_read');
            Route::get('/datatable', [ProductFeatureController::class, 'getDataTable'])->name('feature-datatable-data')->middleware('permission:human-resource-product,is_read');
            Route::post('/insert', [ProductFeatureController::class, 'create'])->name('feature-add-data')->middleware('permission:human-resource-product,is_create');
            Route::put('/edit', [ProductFeatureController::class, 'update'])->name('feature-edit-data')->middleware('permission:human-resource-product,is_update');
            Route::get('/view/{id}', [ProductFeatureController::class, 'viewData'])->name('feature-detail-data')->middleware('permission:human-resource-product,is_read');
            Route::delete('/{id}', [ProductFeatureController::class, 'destroy'])->name('feature-delete-data')->middleware('permission:human-resource-product,is_delete');
        });

        Route::prefix('type')->group(function () {
            Route::get('/', [ProductTypeFeatureController::class, 'index'])->name('type-view-data')->middleware('permission:human-resource-product,is_read');
            Route::get('/datatable', [ProductTypeFeatureController::class, 'getDataTable'])->name('type-datatable-data')->middleware('permission:human-resource-product,is_read');
            Route::post('/insert', [ProductTypeFeatureController::class, 'create'])->name('type-add-data')->middleware('permission:human-resource-product,is_create');
            Route::put('/edit', [ProductTypeFeatureController::class, 'update'])->name('type-edit-data')->middleware('permission:human-resource-product,is_update');
            Route::get('/view/{id}', [ProductTypeFeatureController::class, 'viewData'])->name('type-detail-data')->middleware('permission:human-resource-product,is_read');
            Route::delete('/{id}', [ProductTypeFeatureController::class, 'destroy'])->name('type-delete-data')->middleware('permission:human-resource-product,is_delete');
        });
    });

   //DOCUMENT
    Route::prefix('document')->group(function(){
        Route::get('/', [DocumentController::class, 'index'])->name('document-view-data')->middleware('permission:document,is_read');
        
        
        // Ini GET untuk 
        Route::get('/datatable/{guid?}',[DocumentController::class, 'getDataTable'])->name('document-datatable-data')->middleware('permission:document,is_read');
        
        // Getter for subfolding mechanism
        Route::get('/{guid?}', [DocumentController::class, 'viewFolder'])->name('document-folder-view-data')->middleware('permission:document,is_read');
        
        Route::post('/move', [DocumentController::class, 'move'])->middleware('permission:document,is_update,is_read')->name('document-move');

        //Folders
        Route::prefix('/folder')->middleware('permission:document')->group(function(){
            Route::post('/insert', [FolderController::class,'create'])->name('folder-add-data')->middleware('permission:document,is_create');
            
            Route::put('/{guid}', [FolderController::class, 'update'])->name('folder-edit-data')->middleware('permission:document,is_update');

            Route::delete('/{guid}', [FolderController::class,'destroy'])->name('folder-delete-data')->middleware('permission:document,is_delete');
            
            Route::get('/tree/{guid?}', action: [FolderController::class, 'getFolderTree'])->name('folder-tree-data')->middleware('permission:document,is_read');

            Route::post('/pin/{guid}', [FolderController::class, 'pin'])->name('folder-pin-data')->middleware('permission:document,is_read');
        });
        
        //Files
        Route::prefix('/file')->middleware('permission:document')->group(function(){
            Route::post('insert', [FileController::class, 'create'])->name('file-add-data')->middleware('permission:document,is_create');

            Route::put('{guid}', [FileController::class, 'update'])->name('file-edit-data')->middleware('permission:document,is_update');

            Route::delete('{guid}', [FileController::class, 'destroy'])->name('file-delete-data')->middleware('permission:document,is_delete');

            Route::get('download/{guid}', [FileController::class, 'download'])->name('file-download')->middleware('permission:document,is_read');
        });
    
    });

    /************************
     ** MARKETING ROUTES **
     *************************/

    //COMPANY
    Route::prefix('company')->group(function () {
        Route::get('/', [CompanyController::class, 'index'])->name('company-view-data')->middleware('permission:marketing-company,is_read');
        Route::get('/list', [CompanyController::class, 'dropDownData'])->name('company-dropdown-data')->middleware('permission:marketing-company,is_read');
        Route::get('/datatable', [CompanyController::class, 'getDataTable'])->name('company-datatable-data')->middleware('permission:marketing-company,is_read');
        Route::post('/insert', [CompanyController::class, 'create'])->name('company-add-data')->middleware('permission:marketing-company,is_create');
        Route::put('/edit', [CompanyController::class, 'update'])->name('company-edit-data')->middleware('permission:marketing-company,is_update');
        Route::get('/view/{guid}', [CompanyController::class, 'viewData'])->name('company-detail-data')->middleware('permission:marketing-company,is_read');
        Route::delete('/{guid}', [CompanyController::class, 'destroy'])->name('company-delete-data')->middleware('permission:marketing-company,is_delete');
    });

    //CLIENT
    Route::prefix('client')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('client-view-data')->middleware('permission:marketing-client,is_read');
        Route::get('/list', [ClientController::class, 'dropDownData'])->name('client-dropdown-data')->middleware('permission:marketing-client,is_read');
        Route::get('/datatable', [ClientController::class, 'getDataTable'])->name('client-datatable-data')->middleware('permission:marketing-client,is_read');
        Route::post('/insert', [ClientController::class, 'create'])->name('client-add-data')->middleware('permission:marketing-client,is_create');
        Route::put('/edit', [ClientController::class, 'update'])->name('client-edit-data')->middleware('permission:marketing-client,is_update');
        Route::get('/view/{guid}', [ClientController::class, 'viewData'])->name('client-detail-data')->middleware('permission:marketing-client,is_read');
        Route::delete('/{guid}', [ClientController::class, 'destroy'])->name('client-delete-data')->middleware('permission:marketing-client,is_delete');
    });

    //NETWORK
    Route::prefix('network')->group(function () {
        Route::get('/', [NetworkController::class, 'index'])->name('network-view-data')->middleware('permission:marketing-network,is_read');
        Route::get('/list', [NetworkController::class, 'dropDownData'])->name('network-dropdown-data')->middleware('permission:marketing-network,is_read');
        Route::get('/datatable', [NetworkController::class, 'getDataTable'])->name('network-datatable-data')->middleware('permission:marketing-network,is_read');
        Route::post('/insert', [NetworkController::class, 'create'])->name('network-add-data')->middleware('permission:marketing-network,is_create');
        Route::put('/edit', [NetworkController::class, 'update'])->name('network-edit-data')->middleware('permission:marketing-network,is_update');
        Route::get('/view/{guid}', [NetworkController::class, 'viewData'])->name('network-detail-data')->middleware('permission:marketing-network,is_read');
        Route::delete('/{guid}', [NetworkController::class, 'destroy'])->name('network-delete-data')->middleware('permission:marketing-network,is_delete');
    });

    //LEADS
    Route::prefix('leads')->group(function () {
        Route::get('/', [LeadController::class, 'index'])->name('leads-view-data')->middleware('permission:marketing-leads,is_read');
        Route::get('/list', [LeadController::class, 'dropDownData'])->name('leads-dropdown-data')->middleware('permission:marketing-leads,is_read');
        Route::get('/datatable', [LeadController::class, 'getDataTable'])->name('leads-datatable-data')->middleware('permission:marketing-leads,is_read');
        Route::post('/insert', [LeadController::class, 'create'])->name('leads-add-data')->middleware('permission:marketing-leads,is_create');
        Route::put('/edit', [LeadController::class, 'update'])->name('leads-edit-data')->middleware('permission:marketing-leads,is_update');
        Route::put('/edit/detail', [LeadController::class, 'updateDetail'])->name('leads-edit-detail-data')->middleware('permission:marketing-leads,is_update');
        Route::get('/{guid}/detail', [LeadController::class, 'viewPage'])->name('leads-view-page')->middleware('permission:marketing-leads,is_read');
        Route::get('/view/{guid}', [LeadController::class, 'viewData'])->name('leads-detail-data')->middleware('permission:marketing-leads,is_read');
        Route::delete('/{guid}', [LeadController::class, 'destroy'])->name('leads-delete-data')->middleware('permission:marketing-leads,is_delete');

        //ACTIVITY
        Route::prefix('activity')->group(function () {
            Route::post('/insert', [LeadsActivityController::class, 'create'])->name('leads-activity-add-data')->middleware('permission:marketing-leads,is_create');
            Route::get('/list/{guid}', [LeadsActivityController::class, 'dropDownData'])->name('leads-activity-dropdown-data')->middleware('permission:marketing-leads,is_read');
            Route::put('/edit', [LeadsActivityController::class, 'update'])->name('leads-activity-edit-data')->middleware('permission:marketing-leads,is_update');
            Route::get('/view/{guid}', [LeadsActivityController::class, 'viewData'])->name('leads-activity-detail-data')->middleware('permission:marketing-leads,is_read');
            Route::delete('/{guid}', [LeadsActivityController::class, 'destroy'])->name('leads-activity-delete-data')->middleware('permission:marketing-leads,is_delete');
        });

        //DOCUMENT
        Route::prefix('document')->group(function () {
            Route::post('/insert', [LeadsDocumentController::class, 'create'])->name('leads-document-add-data')->middleware('permission:marketing-leads,is_create');
            Route::get('/list/{guid}', [LeadsDocumentController::class, 'dropDownData'])->name('leads-document-dropdown-data')->middleware('permission:marketing-leads,is_read');
            Route::get('/datatable', [LeadsDocumentController::class, 'getDataTable'])->name('leads-document-datatable-data')->middleware('permission:marketing-leads,is_read');
            Route::put('/edit', [LeadsDocumentController::class, 'update'])->name('leads-document-edit-data')->middleware('permission:marketing-leads,is_update');
            Route::get('/view/{guid}', [LeadsDocumentController::class, 'viewData'])->name('leads-document-detail-data')->middleware('permission:marketing-leads,is_read');
            Route::delete('/{guid}', [LeadsDocumentController::class, 'destroy'])->name('leads-document-delete-data')->middleware('permission:marketing-leads,is_delete');
        });

        //NOTES
        Route::prefix('note')->group(function () {
            Route::post('/insert', [LeadsNotesController::class, 'create'])->name('leads-note-add-data')->middleware('permission:marketing-leads,is_create');
            Route::put('/edit', [LeadsNotesController::class, 'update'])->name('leads-note-edit-data')->middleware('permission:marketing-leads,is_update');
            Route::get('/view/{guid}', [LeadsNotesController::class, 'viewData'])->name('leads-note-detail-data')->middleware('permission:marketing-leads,is_read');
            Route::delete('/{guid}', [LeadsNotesController::class, 'destroy'])->name('leads-note-delete-data')->middleware('permission:marketing-leads,is_delete');
        });

        //MEMBER
        Route::prefix('member')->group(function () {
            Route::get('/datatable', [LeadsMemberController::class, 'getDataTable'])->name('leads-member-datatable-data')->middleware('permission:marketing-leads,is_read');
            Route::post('/insert', [LeadsMemberController::class, 'create'])->name('leads-member-add-data')->middleware('permission:marketing-leads,is_create');
            Route::put('/edit', [LeadsMemberController::class, 'update'])->name('leads-member-edit-data')->middleware('permission:marketing-leads,is_update');
            Route::get('/view/{leads_guid}/{pic_guid}', [LeadsMemberController::class, 'viewData'])->name('leads-member-detail-data')->middleware('permission:marketing-leads,is_read');
            Route::delete('/{leads_guid}/{pic_guid}', [LeadsMemberController::class, 'destroy'])->name('leads-member-delete-data')->middleware('permission:marketing-leads,is_delete');
        });
    });
    
    //ACTIVITY
    Route::prefix('activity')->group(function () {
        Route::get('/', [LeadsActivityController::class, 'index'])->name('activity-view-data')->middleware('permission:marketing-activity,is_read');
    });

    /*****************************
     ** PROJECT ROUTES **
     *****************************/
    Route::prefix('project')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('project-view-data')->middleware('permission:project-project,is_read');
        Route::get('/datatable', [ProjectController::class, 'getDataTable'])->name('project-datatable-data')->middleware('permission:project-project,is_read');
        Route::post('/insert', [ProjectController::class, 'create'])->name('project-add-data')->middleware('permission:project-project,is_create');
        Route::put('/edit', [ProjectController::class, 'update'])->name('project-edit-data')->middleware('permission:project-project,is_update');
        Route::put('/edit/detail', [ProjectController::class, 'updateDetail'])->name('project-edit-detail-data')->middleware('permission:project-project,is_update');
        Route::get('/{guid}/detail', [ProjectController::class, 'viewPage'])->name('project-view-page')->middleware('permission:project-project,is_read');
        Route::get('/view/{guid}', [ProjectController::class, 'viewData'])->name('project-detail-data')->middleware('permission:project-project,is_read');
        Route::get('/detail/{guid}', [ProjectController::class, 'viewDataV2'])->name('project-detail-view')->middleware('permission:project-project,is_read');
        Route::delete('/{guid}', [ProjectController::class, 'destroy'])->name('project-delete-data')->middleware('permission:project-project,is_delete');

        //MEMBER
        Route::prefix('member')->group(function () {
            Route::get('/datatable', [ProjectMemberController::class, 'getDataTable'])->name('member-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectMemberController::class, 'create'])->name('member-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectMemberController::class, 'update'])->name('member-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{project_guid}/{pic_guid}', [ProjectMemberController::class, 'viewData'])->name('member-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{project_guid}/{pic_guid}', [ProjectMemberController::class, 'destroy'])->name('member-delete-data')->middleware('permission:project-project,is_delete');
        });

        //PLATFORM
        Route::prefix('platform')->group(function () {
            Route::get('/datatable', [ProjectPlatformController::class, 'getDataTable'])->name('platform-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectPlatformController::class, 'create'])->name('platform-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectPlatformController::class, 'update'])->name('platform-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{project_guid}/{project_platform_id}', [ProjectPlatformController::class, 'viewData'])->name('platform-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{project_guid}/{project_platform_id}', [ProjectPlatformController::class, 'destroy'])->name('platform-delete-data')->middleware('permission:project-project,is_delete');
        });

        //SERVICE
        Route::prefix('service')->group(function () {
            Route::get('/datatable', [ProjectServiceController::class, 'getDataTable'])->name('service-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectServiceController::class, 'create'])->name('service-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectServiceController::class, 'update'])->name('service-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{project_guid}/{project_service_id}', [ProjectServiceController::class, 'viewData'])->name('service-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{project_guid}/{project_service_id}', [ProjectServiceController::class, 'destroy'])->name('service-delete-data')->middleware('permission:project-project,is_delete');
        });

        //INTEGRATION
        Route::prefix('integration')->group(function () {
            Route::get('/datatable', [ProjectIntegrationController::class, 'getDataTable'])->name('integration-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectIntegrationController::class, 'create'])->name('integration-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectIntegrationController::class, 'update'])->name('integration-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{project_guid}/{project_development_id}', [ProjectIntegrationController::class, 'viewData'])->name('integration-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{project_guid}/{project_development_id}', [ProjectIntegrationController::class, 'destroy'])->name('integration-delete-data')->middleware('permission:project-project,is_delete');
        });

        //PROGRESS
        Route::prefix('progress')->group(function () {
            Route::get('/datatable', [ProjectProgressController::class, 'getDataTable'])->name('progress-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectProgressController::class, 'create'])->name('progress-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectProgressController::class, 'update'])->name('progress-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{guid}', [ProjectProgressController::class, 'viewData'])->name('progress-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{guid}', [ProjectProgressController::class, 'destroy'])->name('progress-delete-data')->middleware('permission:project-project,is_delete');
        });

        //ACTIVITY
        Route::prefix('activity')->group(function () {
            Route::post('/insert', [ProjectActivityController::class, 'create'])->name('activity-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectActivityController::class, 'update'])->name('activity-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{guid}', [ProjectActivityController::class, 'viewData'])->name('activity-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{guid}', [ProjectActivityController::class, 'destroy'])->name('activity-delete-data')->middleware('permission:project-project,is_delete');
        });
    });

    //Board and Tasks
    Route::prefix('board')->group(function () {
        Route::get('/', [BoardController::class, 'index'])->name('board-view-data')->middleware('permission:project-board,is_read');
        Route::put('/edit', [BoardController::class, 'update'])->name('board-edit-data')->middleware('permission:project-board,is_update');
        Route::get('/{board_guid}/task', [TaskController::class, 'index'])->name('task-view-data')->middleware('permission:project-board,is_read');
        Route::get('/task/data', [TaskController::class, 'getDataTable'])->name('task-datatable-data')->middleware('permission:project-board,is_read');
        Route::get('/view/{guid}', [TaskController::class, 'viewData'])->name('task-detail-data')->middleware('permission:project-board,is_read');
        Route::get('/task/datatablev2', [TaskController::class, 'getDataTableV2'])->name('task-datatablev2-data');
        Route::post('/task/insert', [TaskController::class, 'create'])->name('task-add-data')->middleware('permission:project-board,is_create');
        Route::put('/task', [TaskController::class, 'update'])->name('task-edit-data')->middleware('permission:project-board,is_update');
        Route::put('/task/edit/detail', [TaskController::class, 'updateV2'])->name('task-edit-detail-data')->middleware('permission:project-board,is_update');
        Route::delete('/task/{guid}', [TaskController::class, 'destroy'])->name('task-delete-data')->middleware('permission:project-board,is_delete');
    });

    // Product Commercial
    Route::prefix('product-commercial')->group(function(){
        Route::get('/', [ProductCommercialController::class, 'index'])->name('commercial-product-view-data')->middleware('permission:marketing-commercial-product,is_read');
        Route::get('/datatable', [ProductCommercialController::class, 'getDataTable'])->name('commercial-product-datatable-data')->middleware('permission:marketing-commercial-product,is_read');
        Route::get('/data/{guid}', [ProductCommercialController::class, 'viewData'])->name('commercial-product-data')->middleware('permission:marketing-commercial-product,is_read');
        Route::get('/{guid}/detail', [ProductCommercialController::class , 'viewPage'])->name('commercial-product-view-page')->middleware('permission:marketing-commercial-product,is_read');
        Route::put('/edit', [ProductCommercialController::class, 'update'])->name('commercial-product-edit-data')->middleware('permission:marketing-commercial-product,is_update');
        Route::put('/edit/detail', [ProductCommercialController::class, 'updateDetail'])->name('commercial-product-edit-detail-data')->middleware('permission:marketing-commercial-product,is_update');
        Route::delete('/{guid}', [ProductCommercialController::class, 'destroy'])->name('commercial-product-delete-data')->middleware('permission:marketing-commercial-product,is_delete');
        Route::post('/insert', [ProductCommercialController::class, 'create'])->name('commercial-product-add-data')->middleware('permission:marketing-commercial-product,is_create');
        Route::get('/preview/deck/{file_name}', [ProductCommercialController::class, 'previewFile'])->name('commercial-product-view-file')->middleware('permission:marketing-commercial-product,is_read');

        //Guidelines
        Route::prefix('/guideline')->group(function(){
            Route::post('/insert', [ProductCommercialGuidelineController::class, 'create'])->name('guideline-add-data')->middleware('permission:marketing-commercial-product,is_update');
            Route::put('/edit', [ProductCommercialGuidelineController::class, 'update'])->name('guideline-edit-data')->middleware('permission:marketing-commercial-product,is_update');
            Route::delete('/{guid}', [ProductCommercialGuidelineController::class, 'destroy'])->name('guideline-delete-data')->middleware('permission:marketing-commercial-product,is_delete');
        });
    });


    /*****************************
     ** IMPORT ROUTES **
     *****************************/
    Route::prefix('import')->group(function () {
        Route::get('/', [ImportController::class, 'index'])->name('import-view-data')->middleware('permission:configuration-import,is_read');
        Route::post('/position', [ImportController::class, 'importPosition'])->name('import-position-data')->middleware('permission:configuration-masterdata,is_create');
        Route::post('/office', [ImportController::class, 'importOffice'])->name('import-office-data')->middleware('permission:configuration-masterdata,is_create');
        Route::post('/department', [ImportController::class, 'importDepartment'])->name('import-department-data')->middleware('permission:configuration-masterdata,is_create');
        Route::post('/division', [ImportController::class, 'importDivision'])->name('import-division-data')->middleware('permission:configuration-masterdata,is_create');
        Route::post('/user', [ImportController::class, 'importUser'])->name('import-user-data')->middleware('permission:human-resource-employee,is_create');
        Route::post('/company', [ImportController::class, 'importCompany'])->name('import-company-data')->middleware('permission:marketing-company,is_create');
        Route::post('/client', [ImportController::class, 'importClient'])->name('import-client-data')->middleware('permission:marketing-client,is_create');
        Route::post('/network', [ImportController::class, 'importNetwork'])->name('import-network-data')->middleware('permission:marketing-network,is_create');
        Route::post('/leads', [ImportController::class, 'importLeads'])->name('import-leads-data')->middleware('permission:marketing-network,is_create');
        Route::post('/project', [ImportController::class, 'importProject'])->name('import-project-data')->middleware('permission:project-project,is_create');
        Route::post('/attendance', [ImportController::class, 'importAttendance'])->name('import-attendance-data')->middleware('permission:attendance,is_create');
        Route::post('/product', [ImportController::class, 'importProduct'])->name('import-product-data')->middleware('permission:human-resource-product,is_create');
    });

    /*****************************
     ** EXPORT ROUTES **
     *****************************/
    Route::prefix('export')->group(function () {
        Route::get('/position', [ExportController::class, 'exportPosition'])->name('export-position-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/office', [ExportController::class, 'exportOffice'])->name('export-office-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/department', [ExportController::class, 'exportDepartment'])->name('export-department-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/division', [ExportController::class, 'exportDivision'])->name('export-division-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/user', [ExportController::class, 'exportUser'])->name('export-user-data')->middleware('permission:human-resource-employee,is_read');
        Route::get('/company', [ExportController::class, 'exportCompany'])->name('export-company-data')->middleware('permission:marketing-company,is_read');
        Route::get('/client', [ExportController::class, 'exportClient'])->name('export-client-data')->middleware('permission:marketing-company,is_read');
        Route::get('/network', [ExportController::class, 'exportNetwork'])->name('export-network-data')->middleware('permission:marketing-network,is_read');
        Route::get('/leads', [ExportController::class, 'exportLeads'])->name('export-leads-data')->middleware('permission:marketing-leads,is_read');
        Route::get('/project', [ExportController::class, 'exportProject'])->name('export-project-data')->middleware('permission:project-project,is_read');
        Route::get('/attendance', [ExportController::class, 'exportAttendance'])->name('export-attendance-data')->middleware('permission:attendance,is_read');
        Route::get('/product-tag', [ExportController::class, 'exportProductTag'])->name('export-product-tag-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/public-holiday', [ExportController::class, 'exportPublicHoliday'])->name('export-public-holiday-data')->middleware('permission:configuration-masterdata,is_read');

    });

    /*****************************
     ** MAINTENANCE ROUTES **
     *****************************/
    Route::get('/page-maintenance', [ExceptionController::class, 'notFound'])->name('not.found');
});

require __DIR__ . '/auth.php';
