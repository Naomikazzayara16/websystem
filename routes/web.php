<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardFinanceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadDetailController;
use App\Http\Controllers\LeadsActivityController;
use App\Http\Controllers\LeadsDocumentController;
use App\Http\Controllers\LeadsNotesController;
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
use App\Http\Controllers\RoomController;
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
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ReimbursementTypeController; 
use App\Http\Controllers\ReimburseRequestController;
use App\Http\Controllers\ReimburseApprovController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UsageHistoriesController;
use App\Http\Controllers\DamageHistoriesController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

Route::middleware(['auth', 'user.session'])->group(function () {

    // Legacy redirect for old inventory URL
    Route::get('/inventory', function () {
        return redirect()->route('finance-inventory-view-data');
    })->name('inventory-legacy-redirect');

    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');
    // Dashboard Finance
    Route::get('/dashboard-finance', [DashboardFinanceController::class, 'index'])->name('dashboard-finance');
    Route::get('/dashboard-finance/reimbursement-employee-summary', [DashboardFinanceController::class, 'reimbursementEmployeeSummary'])->name('dashboard-finance.reimbursement-employee-summary');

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
    Route::prefix('menu-access')->middleware('permission:configuration-access-management-menu-access')->group(function () {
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
    Route::prefix('role')->middleware('permission:configuration-access-management-role')->group(function () {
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
    
    Route::prefix('masterdata')->middleware('permission:configuration-masterdata')->group(function () {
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

        //ROOM
        Route::prefix('room')->group(function () {
            Route::get('/', [RoomController::class, 'index'])->name('room-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [RoomController::class, 'getDataTable'])->name('room-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [RoomController::class, 'create'])->name('room-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [RoomController::class, 'update'])->name('room-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [RoomController::class, 'viewData'])->name('room-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [RoomController::class, 'destroy'])->name('room-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });

        //VENDOR
        Route::prefix('vendor')->group(function () {
            Route::get('/', [VendorController::class, 'index'])->name('vendor-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [VendorController::class, 'getDataTable'])->name('vendor-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [VendorController::class, 'create'])->name('vendor-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [VendorController::class, 'update'])->name('vendor-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [VendorController::class, 'viewData'])->name('vendor-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [VendorController::class, 'destroy'])->name('vendor-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });

        //PARAMETER DETAIL
        Route::prefix('parameter-detail')->group(function () {
            Route::get('/master/{id}', [ParameterDetailController::class, 'index'])->name('parameter-detail-view-data')->middleware('permission:configuration-masterdata,is_read');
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

        //PRODUCT TAG
        Route::prefix('product-tag')->group(function () {
            Route::get('/', [ProductTagController::class, 'index'])->name('product-tag-view-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/datatable', [ProductTagController::class, 'getDataTable'])->name('product-tag-datatable-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/list', [ProductTagController::class, 'dropDownData'])->name('product-tag-dropdown-data')->middleware('permission:configuration-masterdata,is_read');
            Route::post('/insert', [ProductTagController::class, 'create'])->name('product-tag-add-data')->middleware('permission:configuration-masterdata,is_create');
            Route::put('/edit', [ProductTagController::class, 'update'])->name('product-tag-edit-data')->middleware('permission:configuration-masterdata,is_update');
            Route::get('/view/{guid}', [ProductTagController::class, 'viewData'])->name('product-tag-detail-data')->middleware('permission:configuration-masterdata,is_read');
            Route::delete('/{guid}', [ProductTagController::class, 'destroy'])->name('product-tag-delete-data')->middleware('permission:configuration-masterdata,is_delete');
        });
    });

    /************************
     ** HUMAN RESOURCES ROUTES **
     *************************/

    //EMPLOYEE
    Route::prefix('employee')->middleware('permission:human-resource-employee')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('employee-view-data')->middleware('permission:human-resource-employee,is_read');
        Route::get('/list', [UserController::class, 'dropDownData'])->name('employee-dropdown-data')->middleware('permission:human-resource-employee,is_read');
        Route::get('/datatable', [UserController::class, 'getDataTable'])->name('employee-datatable-data')->middleware('permission:human-resource-employee,is_read');
        Route::post('/insert', [UserController::class, 'create'])->name('employee-add-data')->middleware('permission:human-resource-employee,is_create');
        Route::put('/edit', [UserController::class, 'update'])->name('employee-edit-data')->middleware('permission:human-resource-employee,is_update');
        Route::get('/{guid}', [UserController::class, 'viewData'])->name('employee-detail-data')->middleware('permission:human-resource-employee,is_update');
        Route::delete('/{guid}', [UserController::class, 'destroy'])->name('employee-delete-data')->middleware('permission:human-resource-employee,is_delete');
    });

    //ROLE MANAGEMENT
    Route::prefix('role-management-list')->middleware('permission:role-management')->group(function () {
        Route::get('/', [RoleManagementController::class, 'index'])->name('hr.role-management.view.data')->middleware('permission:role-management,is_read');
        Route::get('/datatable', [RoleManagementController::class, 'getDataTable'])->name('hr.role-management.get.data')->middleware('permission:role-management,is_read');
        Route::get('/edit/{guid}', [RoleManagementController::class, 'edit'])->name('hr.role-management.edit.view.data')->middleware('permission:role-management,is_update');
        Route::get('/view/{guid}', [RoleManagementController::class, 'viewData'])->name('hr.role-management.view.detail.data')->middleware('permission:role-management,is_read');
        Route::put('/edit/{guid}', [RoleManagementController::class, 'update'])->name('hr.role-management.edit.data')->middleware('permission:role-management,is_update');
    });

    //ATTENDANCE
    Route::prefix('attendance-list')->middleware('permission:attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('hr.attendance.view.data')->middleware('permission:attendance,is_read');
        Route::get('/datatable', [AttendanceController::class, 'filterData'])->name('hr.attendance.get.data')->middleware('permission:attendance,is_read');
        Route::post('/insert', [AttendanceController::class, 'create'])->name('hr.attendance.add.data')->middleware('permission:attendance,is_create');
        Route::put('/{guid}', [AttendanceController::class, 'update'])->name('hr.attendance.edit.data')->middleware('permission:attendance,is_update');
        Route::get('/view/{guid}', [AttendanceController::class, 'viewData'])->name('hr.attendance.view')->middleware('permission:attendance,is_read');
    });

    // Reimbursement Request (Submit) - visible to both Admin and User
    Route::prefix('reimbursement/request')->middleware('permission:finance-reimbursement')->group(function () {
        Route::get('/', [ReimburseRequestController::class, 'index'])->name('finance-reimbursement-request-view-data')->middleware('permission:finance-reimbursement,is_read');
        Route::get('/datatable', [ReimburseRequestController::class, 'getDataTable'])->name('finance-reimbursement-request-get-data')->middleware('permission:finance-reimbursement,is_read');
        Route::post('/insert', [ReimburseRequestController::class, 'create'])->name('finance-reimbursement-request-add-data')->middleware('permission:finance-reimbursement,is_create');
        Route::put('/edit/{guid}', [ReimburseRequestController::class, 'update'])->name('finance-reimbursement-request-edit-data')->middleware('permission:finance-reimbursement,is_update');
        Route::get('/view/{guid}', [ReimburseRequestController::class, 'show'])->name('finance-reimbursement-request-view')->middleware('permission:finance-reimbursement,is_read');
        Route::delete('/{guid}', [ReimburseRequestController::class, 'destroy'])->name('finance-reimbursement-request-delete-data')->middleware('permission:finance-reimbursement,is_delete');
        Route::patch('/detail/{guid}', [ReimburseRequestController::class, 'updateDetail'])->name('finance-reimbursement-request-edit-detail')->middleware('permission:finance-reimbursement,is_update');
        Route::delete('/detail/{guid}', [ReimburseRequestController::class, 'destroyDetail'])->name('finance-reimbursement-request-delete-detail')->middleware('permission:finance-reimbursement,is_delete');
    });

   
    Route::prefix('reimbursement/approval')->middleware('permission:finance-reimbursement')->group(function () {
        Route::get('/', [ReimburseApprovController::class, 'index'])->name('finance-reimbursement-approval-view-data')->middleware('permission:finance-reimbursement,is_read');
        Route::get('/datatable', [ReimburseApprovController::class, 'getDataTable'])->name('finance-reimbursement-approval-get-data')->middleware('permission:finance-reimbursement,is_read');
        Route::post('/approve/{guid}', [ReimburseApprovController::class, 'approve'])->name('finance-reimbursement-approval-approve')->middleware('permission:finance-reimbursement,is_update');
        Route::patch('/detail/{guid}', [ReimburseApprovController::class, 'updateDetail'])->name('finance-reimbursement-approval-edit-detail')->middleware('permission:finance-reimbursement,is_update');
    });

    // FINANCE - INVENTORY
    Route::prefix('finance-inventory')->middleware('permission:finance-inventory')->group(function () {
        // Items
        Route::get('/', [InventoryController::class, 'index'])->name('finance-inventory-view-data')->middleware('permission:finance-inventory,is_read');
        Route::get('/list', [InventoryController::class, 'dropDownData'])->name('finance-inventory-dropdown-data')->middleware('permission:finance-inventory,is_read');
        Route::get('/users-list', [InventoryController::class, 'usersDropdownData'])->name('finance-inventory-users-dropdown-data')->middleware('permission:finance-inventory,is_read');
        Route::get('/datatable', [InventoryController::class, 'getDataTable'])->name('finance-inventory-datatable-data')->middleware('permission:finance-inventory,is_read');
        Route::post('/insert', [InventoryController::class, 'create'])->name('finance-inventory-add-data')->middleware('permission:finance-inventory,is_create');
        Route::post('/vendor/insert', [InventoryController::class, 'addVendor'])->name('finance-inventory-vendor-add-data')->middleware('permission:finance-inventory,is_create');
        Route::put('/edit', [InventoryController::class, 'update'])->name('finance-inventory-edit-data')->middleware('permission:finance-inventory,is_update');
        Route::get('/{guid}', [InventoryController::class, 'viewData'])->whereUuid('guid')->name('finance-inventory-detail-data')->middleware('permission:finance-inventory,is_read');
        Route::delete('/{guid}', [InventoryController::class, 'destroy'])->whereUuid('guid')->name('finance-inventory-delete-data')->middleware('permission:finance-inventory,is_delete');
        
        // Depreciation routes
        Route::get('/{guid}/depreciation', [InventoryController::class, 'getDepreciationData'])->whereUuid('guid')->name('finance-inventory-depreciation-data')->middleware('permission:finance-inventory,is_read');
        Route::post('/{guid}/depreciation/regenerate', [InventoryController::class, 'regenerateDepreciation'])->whereUuid('guid')->name('finance-inventory-depreciation-regenerate')->middleware('permission:finance-inventory,is_update');

        // Usage Histories - separated
        Route::prefix('usage-histories')->group(function () {
            Route::get('/', [UsageHistoriesController::class, 'index'])->name('finance-inventory-usage-histories-index')->middleware('permission:finance-inventory,is_read');
            Route::get('/{guid}', [UsageHistoriesController::class, 'listByInventory'])->name('finance-inventory-usage-histories')->middleware('permission:finance-inventory,is_read');
            Route::post('/', [UsageHistoriesController::class, 'store'])->name('finance-inventory-add-usage-history')->middleware('permission:finance-inventory,is_create');
            // Temp preview endpoints
            Route::get('/temp/{guid}', [UsageHistoriesController::class, 'tempList'])->name('finance-inventory-usage-histories-temp-list')->middleware('permission:finance-inventory,is_read');
            Route::post('/temp', [UsageHistoriesController::class, 'tempAdd'])->name('finance-inventory-usage-histories-temp-add')->middleware('permission:finance-inventory,is_create');
            Route::delete('/temp/{guid}', [UsageHistoriesController::class, 'tempClear'])->name('finance-inventory-usage-histories-temp-clear')->middleware('permission:finance-inventory,is_update');
        });

        // Damage Histories - separated
        Route::prefix('damage-histories')->group(function () {
            Route::get('/', [DamageHistoriesController::class, 'index'])->name('finance-inventory-damage-histories-index')->middleware('permission:finance-inventory,is_read');
            Route::get('/{guid}', [DamageHistoriesController::class, 'listByInventory'])->name('finance-inventory-damage-histories')->middleware('permission:finance-inventory,is_read');
            Route::post('/', [DamageHistoriesController::class, 'store'])->name('finance-inventory-add-damage-history')->middleware('permission:finance-inventory,is_create');
            // Temp preview endpoints
            Route::get('/temp/{guid}', [DamageHistoriesController::class, 'tempList'])->name('finance-inventory-damage-histories-temp-list')->middleware('permission:finance-inventory,is_read');
            Route::post('/temp', [DamageHistoriesController::class, 'tempAdd'])->name('finance-inventory-damage-histories-temp-add')->middleware('permission:finance-inventory,is_create');
            Route::delete('/temp/{guid}', [DamageHistoriesController::class, 'tempClear'])->name('finance-inventory-damage-histories-temp-clear')->middleware('permission:finance-inventory,is_update');
        });
    });


    //COMPANY
    Route::prefix('company')->middleware('permission:marketing-company')->group(function () {
        Route::get('/', [CompanyController::class, 'index'])->name('company-view-data')->middleware('permission:marketing-company,is_read');
        Route::get('/list', [CompanyController::class, 'dropDownData'])->name('company-dropdown-data')->middleware('permission:marketing-company,is_read');
        Route::get('/datatable', [CompanyController::class, 'getDataTable'])->name('company-datatable-data')->middleware('permission:marketing-company,is_read');
        Route::post('/insert', [CompanyController::class, 'create'])->name('company-add-data')->middleware('permission:marketing-company,is_create');
        Route::put('/edit', [CompanyController::class, 'update'])->name('company-edit-data')->middleware('permission:marketing-company,is_update');
        Route::get('/view/{guid}', [CompanyController::class, 'viewData'])->name('company-detail-data')->middleware('permission:marketing-company,is_read');
        Route::delete('/{guid}', [CompanyController::class, 'destroy'])->name('company-delete-data')->middleware('permission:marketing-company,is_delete');
    });

    //CLIENT
    Route::prefix('client')->middleware('permission:marketing-client')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('client-view-data')->middleware('permission:marketing-client,is_read');
        Route::get('/list', [ClientController::class, 'dropDownData'])->name('client-dropdown-data')->middleware('permission:marketing-client,is_read');
        Route::get('/datatable', [ClientController::class, 'getDataTable'])->name('client-datatable-data')->middleware('permission:marketing-client,is_read');
        Route::post('/insert', [ClientController::class, 'create'])->name('client-add-data')->middleware('permission:marketing-client,is_create');
        Route::put('/edit', [ClientController::class, 'update'])->name('client-edit-data')->middleware('permission:marketing-client,is_update');
        Route::get('/view/{guid}', [ClientController::class, 'viewData'])->name('client-detail-data')->middleware('permission:marketing-client,is_read');
        Route::delete('/{guid}', [ClientController::class, 'destroy'])->name('client-delete-data')->middleware('permission:marketing-client,is_delete');
    });

    //NETWORK
    Route::prefix('network')->middleware('permission:marketing-network')->group(function () {
        Route::get('/', [NetworkController::class, 'index'])->name('network-view-data')->middleware('permission:marketing-network,is_read');
        Route::get('/list', [NetworkController::class, 'dropDownData'])->name('network-dropdown-data')->middleware('permission:marketing-network,is_read');
        Route::get('/datatable', [NetworkController::class, 'getDataTable'])->name('network-datatable-data')->middleware('permission:marketing-network,is_read');
        Route::post('/insert', [NetworkController::class, 'create'])->name('network-add-data')->middleware('permission:marketing-network,is_create');
        Route::put('/edit', [NetworkController::class, 'update'])->name('network-edit-data')->middleware('permission:marketing-network,is_update');
        Route::get('/view/{guid}', [NetworkController::class, 'viewData'])->name('network-detail-data')->middleware('permission:marketing-network,is_read');
        Route::delete('/{guid}', [NetworkController::class, 'destroy'])->name('network-delete-data')->middleware('permission:marketing-network,is_delete');
    });

    //LEADS
    Route::prefix('leads')->middleware('permission:marketing-leads')->group(function () {
        Route::get('/', [LeadController::class, 'index'])->name('leads-view-data')->middleware('permission:marketing-leads,is_read');
        Route::get('/list', [LeadController::class, 'dropDownData'])->name('leads-dropdown-data')->middleware('permission:marketing-leads,is_read');
        Route::get('/datatable', [LeadController::class, 'getDataTable'])->name('leads-datatable-data')->middleware('permission:marketing-leads,is_read');
        Route::post('/insert', [LeadController::class, 'create'])->name('leads-add-data')->middleware('permission:marketing-leads,is_create');
        Route::put('/edit', [LeadController::class, 'update'])->name('leads-edit-data')->middleware('permission:marketing-leads,is_update');
        Route::get('/{guid}/detail', [LeadController::class, 'viewPage'])->name('leads-view-page')->middleware('permission:marketing-leads,is_read');
        Route::get('/view/{guid}', [LeadController::class, 'viewData'])->name('leads-detail-data')->middleware('permission:marketing-leads,is_read');
        Route::delete('/{guid}', [LeadController::class, 'destroy'])->name('leads-delete-data')->middleware('permission:marketing-leads,is_delete');

        //ACTIVITY
        Route::prefix('activity')->middleware('permission:marketing-leads')->group(function () {
            Route::post('/insert', [LeadsActivityController::class, 'create'])->name('leads-activity-add-data')->middleware('permission:marketing-leads,is_create');
            Route::get('/list', [LeadsActivityController::class, 'dropDownData'])->name('leads-activity-dropdown-data')->middleware('permission:marketing-leads,is_read');
            Route::put('/edit', [LeadsActivityController::class, 'update'])->name('leads-activity-edit-data')->middleware('permission:marketing-leads,is_update');
            Route::get('/view/{guid}', [LeadsActivityController::class, 'viewData'])->name('leads-activity-detail-data')->middleware('permission:marketing-leads,is_read');
            Route::delete('/{guid}', [LeadsActivityController::class, 'destroy'])->name('leads-activity-delete-data')->middleware('permission:marketing-leads,is_delete');
        });

        //DOCUMENT
        Route::prefix('document')->middleware('permission:marketing-leads')->group(function () {
            Route::post('/insert', [LeadsDocumentController::class, 'create'])->name('leads-document-add-data')->middleware('permission:marketing-leads,is_create');
            Route::get('/datatable', [LeadsDocumentController::class, 'getDataTable'])->name('leads-document-datatable-data')->middleware('permission:marketing-leads,is_read');
            Route::get('/list', [LeadsDocumentController::class, 'dropDownData'])->name('leads-document-dropdown-data')->middleware('permission:marketing-leads,is_read');
            Route::put('/edit', [LeadsDocumentController::class, 'update'])->name('leads-document-edit-data')->middleware('permission:marketing-leads,is_update');
            Route::get('/view/{guid}', [LeadsDocumentController::class, 'viewData'])->name('leads-document-detail-data')->middleware('permission:marketing-leads,is_read');
            Route::delete('/{guid}', [LeadsDocumentController::class, 'destroy'])->name('leads-document-delete-data')->middleware('permission:marketing-leads,is_delete');
        });

        //NOTES
        Route::prefix('note')->middleware('permission:marketing-leads')->group(function () {
            Route::post('/insert', [LeadsNotesController::class, 'create'])->name('leads-note-add-data')->middleware('permission:marketing-leads,is_create');
            Route::put('/edit', [LeadsNotesController::class, 'update'])->name('leads-note-edit-data')->middleware('permission:marketing-leads,is_update');
            Route::get('/view/{guid}', [LeadsNotesController::class, 'viewData'])->name('leads-note-detail-data')->middleware('permission:marketing-leads,is_read');
            Route::delete('/{guid}', [LeadsNotesController::class, 'destroy'])->name('leads-note-delete-data')->middleware('permission:marketing-leads,is_delete');
        });
    });   

    /*****************************
     ** PROJECT ROUTES **
     *****************************/
    Route::prefix('project')->middleware('permission:project-project')->group(function () {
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
        Route::prefix('member')->middleware('permission:project-project')->group(function () {
            Route::get('/datatable', [ProjectMemberController::class, 'getDataTable'])->name('member-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectMemberController::class, 'create'])->name('member-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectMemberController::class, 'update'])->name('member-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{project_guid}/{pic_guid}', [ProjectMemberController::class, 'viewData'])->name('member-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{project_guid}/{pic_guid}', [ProjectMemberController::class, 'destroy'])->name('member-delete-data')->middleware('permission:project-project,is_delete');
        });

        //PLATFORM
        Route::prefix('platform')->middleware('permission:project-project')->group(function () {
            Route::get('/datatable', [ProjectPlatformController::class, 'getDataTable'])->name('platform-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectPlatformController::class, 'create'])->name('platform-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectPlatformController::class, 'update'])->name('platform-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{project_guid}/{project_platform_id}', [ProjectPlatformController::class, 'viewData'])->name('platform-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{project_guid}/{project_platform_id}', [ProjectPlatformController::class, 'destroy'])->name('platform-delete-data')->middleware('permission:project-project,is_delete');
        });

        //SERVICE
        Route::prefix('service')->middleware('permission:project-project')->group(function () {
            Route::get('/datatable', [ProjectServiceController::class, 'getDataTable'])->name('service-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectServiceController::class, 'create'])->name('service-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectServiceController::class, 'update'])->name('service-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{project_guid}/{project_service_id}', [ProjectServiceController::class, 'viewData'])->name('service-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{project_guid}/{project_service_id}', [ProjectServiceController::class, 'destroy'])->name('service-delete-data')->middleware('permission:project-project,is_delete');
        });

        //INTEGRATION
        Route::prefix('integration')->middleware('permission:project-project')->group(function () {
            Route::get('/datatable', [ProjectIntegrationController::class, 'getDataTable'])->name('integration-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectIntegrationController::class, 'create'])->name('integration-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectIntegrationController::class, 'update'])->name('integration-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{project_guid}/{project_development_id}', [ProjectIntegrationController::class, 'viewData'])->name('integration-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{project_guid}/{project_development_id}', [ProjectIntegrationController::class, 'destroy'])->name('integration-delete-data')->middleware('permission:project-project,is_delete');
        });

        //PROGRESS
        Route::prefix('progress')->middleware('permission:project-project')->group(function () {
            Route::get('/datatable', [ProjectProgressController::class, 'getDataTable'])->name('progress-datatable-data')->middleware('permission:project-project,is_read');
            Route::post('/insert', [ProjectProgressController::class, 'create'])->name('progress-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectProgressController::class, 'update'])->name('progress-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{guid}', [ProjectProgressController::class, 'viewData'])->name('progress-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{guid}', [ProjectProgressController::class, 'destroy'])->name('progress-delete-data')->middleware('permission:project-project,is_delete');
        });

        //ACTIVITY
        Route::prefix('activity')->middleware('permission:project-project')->group(function () {
            Route::post('/insert', [ProjectActivityController::class, 'create'])->name('activity-add-data')->middleware('permission:project-project,is_create');
            Route::put('/edit', [ProjectActivityController::class, 'update'])->name('activity-edit-data')->middleware('permission:project-project,is_update');
            Route::get('/view/{guid}', [ProjectActivityController::class, 'viewData'])->name('activity-detail-data')->middleware('permission:project-project,is_read');
            Route::delete('/{guid}', [ProjectActivityController::class, 'destroy'])->name('activity-delete-data')->middleware('permission:project-project,is_delete');
        });
    });

    //Board and Tasks
    Route::prefix('board')->middleware('permission:project-board')->group(function () {
        Route::get('/', [BoardController::class, 'index'])->name('board-view-data')->middleware('permission:project-board,is_read');
        Route::get('/task', [TaskController::class, 'index'])->name('task-view-data')->middleware('permission:project-board,is_read');
        Route::get('/task/data', [TaskController::class, 'getDataTable'])->name('task-datatable-data')->middleware('permission:project-board,is_read');
        Route::post('/task/insert', [TaskController::class, 'create'])->name('task-add-data')->middleware('permission:project-board,is_create');
        Route::put('/task/{guid}', [TaskController::class, 'update'])->name('task-edit-data')->middleware('permission:project-board,is_update');
        Route::delete('/task/{guid}', [TaskController::class, 'destroy'])->name('task-delete-data')->middleware('permission:project-board,is_delete');
    });

    /********************
     ** DOCUMENT ROUTES**
     ********************/

    Route::prefix('document')->middleware('permission:document')->group(function(){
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
            Route::post('insert', [FileController::class, 'uploadFile'])->name('file-add-data')->middleware('permission:document,is_create');

            Route::put('{guid}', [FileController::class, 'update'])->name('file-edit-data')->middleware('permission:document,is_update');

            Route::delete('{guid}', [FileController::class, 'destroy'])->name('file-delete-data')->middleware('permission:document,is_delete');

            Route::get('download/{guid}', [FileController::class, 'download'])->name('file-download')->middleware('permission:document,is_read');
        });
    
    });

    /*****************************
     ** IMPORT ROUTES **
     *****************************/
    Route::prefix('import')->middleware('permission:configuration-import,is_read')->group(function () {
        Route::get('/', [ImportController::class, 'index'])->name('import-view-data')->middleware('permission:configuration-import,is_read');
        Route::post('/position', [ImportController::class, 'importPosition'])->name('import-position-data')->middleware('permission:configuration-masterdata,is_create');
        Route::post('/office', [ImportController::class, 'importOffice'])->name('import-office-data')->middleware('permission:configuration-masterdata,is_create');
        Route::post('/department', [ImportController::class, 'importDepartment'])->name('import-department-data')->middleware('permission:configuration-masterdata,is_create');
        Route::post('/division', [ImportController::class, 'importDivision'])->name('import-division-data')->middleware('permission:configuration-masterdata,is_create');
        Route::post('/user', [ImportController::class, 'importUser'])->name('import-user-data')->middleware('permission:user,is_create');
        Route::post('/company', [ImportController::class, 'importCompany'])->name('import-company-data')->middleware('permission:marketing-company,is_create');
        Route::post('/client', [ImportController::class, 'importClient'])->name('import-client-data')->middleware('permission:marketing-client,is_create');
        Route::post('/network', [ImportController::class, 'importNetwork'])->name('import-network-data')->middleware('permission:marketing-network,is_create');
        Route::post('/leads', [ImportController::class, 'importLeads'])->name('import-leads-data')->middleware('permission:marketing-network,is_create');
        Route::post('/project', [ImportController::class, 'importProject'])->name('import-project-data')->middleware('permission:project-project,is_create');
        Route::post('/attendance', [ImportController::class, 'importAttendance'])->name('import-attendance-data')->middleware('permission:attendance,is_create');
    });

    /*****************************
     ** EXPORT ROUTES **
     *****************************/
    Route::prefix('export')->middleware('permission:configuration-masterdata,is_read')->group(function () {
        Route::get('/position', [ExportController::class, 'exportPosition'])->name('export-position-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/office', [ExportController::class, 'exportOffice'])->name('export-office-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/department', [ExportController::class, 'exportDepartment'])->name('export-department-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/division', [ExportController::class, 'exportDivision'])->name('export-division-data')->middleware('permission:configuration-masterdata,is_read');
            Route::get('/room', [ExportController::class, 'exportRoom'])->name('export-room-data')->middleware('permission:configuration-masterdata,is_read');
        Route::get('/user', [ExportController::class, 'exportUser'])->name('export-user-data')->middleware('permission:user,is_read');
        Route::get('/company', [ExportController::class, 'exportCompany'])->name('export-company-data')->middleware('permission:marketing-company,is_read');
        Route::get('/client', [ExportController::class, 'exportClient'])->name('export-client-data')->middleware('permission:marketing-company,is_read');
        Route::get('/network', [ExportController::class, 'exportNetwork'])->name('export-network-data')->middleware('permission:marketing-network,is_read');
        Route::get('/leads', [ExportController::class, 'exportLeads'])->name('export-leads-data')->middleware('permission:marketing-leads,is_read');
        Route::get('/project', [ExportController::class, 'exportProject'])->name('export-project-data')->middleware('permission:project-project,is_read');
        Route::get('/attendance', [ExportController::class, 'exportAttendance'])->name('export-attendance-data')->middleware('permission:attendance,is_read');
        Route::get('/product-tag', [ExportController::class, 'exportProductTag'])->name('export-product-tag-data')->middleware('permission:configuration-masterdata,is_read');
    });

    /*****************************
     ** MAINTENANCE ROUTES **
     *****************************/
    Route::get('/page-maintenance', [ExceptionController::class, 'notFound'])->name('not.found');
});

require __DIR__ . '/auth.php';
