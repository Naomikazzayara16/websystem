<x-app-layout>
    @section('title', 'Reimbursement Approval')
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @push('page-css')
    <style>
        .form-input { padding-left: 15px; }
        .choices__list { padding-left: 0; }
        .choices { margin-bottom: 0 !important; }
        table.dataTable thead th { height: auto !important; padding-top: 0.60rem; padding-bottom: 0.60rem; white-space: normal; }
        .temp-details-table, #reimbursement-details-view { min-width: 900px; }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
            <!-- Left Card: Reimbursement Table -->
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                        <div class="card-body rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="grow">
                                    <div class="relative ltr:ml-2">
                                        <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                            placeholder="Search " autocomplete="off">
                                        <i data-lucide="search"
                                            class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                    </div>
                                </div>
                                <div class="relative">
                                    <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                                </div>

                                @php
                                $access = session('permission_access');
                                $userGuid = session('guid');
                                @endphp
                                @if (false)
                                <button id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-lg w-full">
                        <div class="card-body w-full rounded-lg">
                            <div class="flex space-x-2">
                                <div id="listFilterBtnWrapper"></div>
                            </div>
                            <div class="overflow-auto">
                                <table id="basic_tables" class="table-data w-full display hover group" data-scope="approval">
                                    <thead>
                                        <tr class="text-center">
                                            <th style="width: 50px;">NO</th>
                                            <th style="width: 25%;">TITLE</th>
                                            <th style="width: 15%;">CATEGORY</th>
                                            <th style="width: 15%;">STATUS</th>
                                            <th>AMOUNT</th>
                                            <th style="width: 120px;">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500">
                                    </tbody>
                                </table>
                            </div>
                            <div class="noresult" style="display: none">
                                <div class="text-center p-7">
                                    <h5 class="mb-2">Sorry! No Reimbursement Found</h5>
                                    <p class="mb-0 text-slate-500 dark:text-zink-200">We have searched but could not find any reimbursement for your query.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Card: Reimbursement Form/Dashboard -->
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20 flex items-center gap-2">
                    <div class="card-body rounded-lg flex items-center justify-between w-full">
                        <div class="flex justify-start">
                            <h5 id="header">Reimbursement Analytics</h5>
                        </div>
                        <!-- Back button yang selalu ada untuk view non-dashboard -->
                        <div id="div-back" class="hidden flex justify-end">
                            <button id="btnBack" type="button" data-action-class="cancel" class="flex items-center text-custom-500 hover:text-custom-800 text-[16px]">
                                <span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span>
                                <span>Back</span>
                            </button>
                        </div>
                    </div>
                </div>
                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg">
                            <!-- Dashboard View -->
                            <div id="div-dashboard" class="flex flex-col h-full">
                                                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="xl:col-span-4 flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                            <i data-lucide="wallet"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs font-medium">Total Reimbursement</p>
                                            <h5 class="text-2xl font-bold text-slate-800 dark:text-zink-100">{{ $total_reimbursements }}</h5>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-4 flex flex-col bg-green-100 dark:bg-green-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-green-500 text-white rounded-md size-10">
                                            <i data-lucide="check-circle"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs font-medium">Approved Amount</p>
                                            <h5 class="text-2xl font-bold text-slate-800 dark:text-zink-100">Rp {{ number_format($approved_amount, 0, ',', '.') }}</h5>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-4 flex flex-col bg-red-100 dark:bg-red-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-red-500 text-white rounded-md size-10">
                                            <i data-lucide="x-circle"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs font-medium">Rejected Amount</p>
                                            <h5 class="text-2xl font-bold text-slate-800 dark:text-zink-100">Rp {{ number_format($rejected_amount, 0, ',', '.') }}</h5>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4 text-base font-medium text-slate-700 dark:text-zink-100">Category Breakdown</label>
                                        <div id="categoryChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                        <div id="categoryChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4 text-base font-medium text-slate-700 dark:text-zink-100">Status Breakdown</label>
                                        <div id="statusChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                        <div id="statusChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Reimbursement Form -->
                            <div id="div-add" class="{{ request()->has('add') ? '' : 'hidden' }}">
                                <form id="formAdd" class="flex flex-col h-full" action="{{ route('finance-reimbursement-approval-approve', ['guid' => 'GUID']) }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="title" class="inline-block mb-2 text-base font-medium text-slate-700 dark:text-zink-100">Title <span class="text-red-400">*</span></label>
                                                <input value="{{ old('title') }}" id="title" type="text" name="title" class="form-input mb-1 {{ $errors->has('title') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500' }} dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                                @error('title')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="category_reimburse_id" class="inline-block mb-2 text-base font-medium text-slate-700 dark:text-zink-100">Category <span class="text-red-400">*</span></label>
                                                <select value="{{ old('category_reimburse_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_reimburse_id" id="category_reimburse_id">
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $item)
                                                    <option value="{{ $item->id }}" {{ old('category_reimburse_id') == $item->id ? 'selected' : '' }}>{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('category_reimburse_id')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="total_amount" class="inline-block mb-2 text-base font-medium text-slate-700 dark:text-zink-100">Total Amount <span class="text-red-400">*</span></label>
                                                <input value="{{ old('total_amount') }}" id="total_amount" type="number" name="total_amount" class="form-input mb-1 bg-slate-100 cursor-not-allowed {{ $errors->has('total_amount') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500' }} dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Auto-calculated from details" readonly>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Total amount will be automatically calculated from reimbursement details</p>
                                                @error('total_amount')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        
                                        <!-- Reimbursement Details Section -->
                                        <div class="xl:col-span-12">
                                            <div class="">
                                                <div class="p-0">
                                                    <div class="col-span-12 flex items-center justify-between bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-4 w-full">
                                                        <span class="text-slate-800 dark:text-zink-100">Reimbursement Details</span>
                                                        <button type="button" id="btn-add-detail" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600">
                                                            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>Add
                                                        </button>
                                                    </div>
                                                    <!-- Inline Add/Edit Detail Form (within details section) -->
                                                    <div id="detail-form-section" class="hidden pt-4 mt-4">
                                                        <div id="detailForm" class="flex flex-col h-full">
                                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                                <div class="xl:col-span-12">
                                                                    <div>
                                                                        <label for="description" class="inline-block mb-2 text-base font-medium">Title <span class="text-red-400">*</span></label>
                                                                        <input type="text" id="description" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 placeholder:text-slate-400" placeholder="Input Title">
                                                                    </div>
                                                                </div>
                                                                <div class="xl:col-span-6">
                                                                    <div>
                                                                        <label for="type_reimburse_id" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400">*</span></label>
                                                                                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" id="type_reimburse_id">
                                            <option value="">Select Type</option>
                                            @foreach($types as $item)
                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                            @endforeach
                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="xl:col-span-6">
                                                                    <div>
                                                                        <label for="amount" class="inline-block mb-2 text-base font-medium">Amount <span class="text-red-400">*</span></label>
                                                                        <input type="number" id="amount" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 placeholder:text-slate-400" placeholder="Input Amount">
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="xl:col-span-12">
                                                                    <div>
                                                                        <label for="project" class="inline-block mb-2 text-base font-medium">Project</label>
                                                                        <input type="text" id="project" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 placeholder:text-slate-400" placeholder="Input Project">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                                <button type="button" id="btn-cancel-detail" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300">Cancel</button>
                                                                <button type="button" id="add-detail-temp" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600">Save</button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <script>
                                                    // Hide main add actions when opening inline add-detail form
                                                    $(document).on('click', '#btn-add-detail', function(){
                                                        $('#main-form-actions').addClass('hidden');
                                                        $('#btn-add-detail').addClass('hidden');
                                                        $('#detail-form-section').removeClass('hidden');
                                                    });
                                                    // Restore main add actions on cancel/save detail in add form
                                                    $(document).on('click', '#btn-cancel-detail, #add-detail-temp', function(){
                                                        $('#main-form-actions').removeClass('hidden');
                                                        $('#btn-add-detail').removeClass('hidden');
                                                        $('#detail-form-section').addClass('hidden');
                                                    });
                                                    </script>
                                                    
                                                    <!-- Preview of added details -->
                                                    <div id="temp-details-container" class="space-y-3">
                                                        <!-- Details will be rendered here -->
                                                    </div>
                                                    
                                                    <!-- Empty state -->
                                                    <div id="empty-details" class="text-center py-8">
                                                        <h6 class="text-slate-600 dark:text-slate-400 font-medium mb-1">No Details Added</h6>
                                                        <p class="text-slate-500 dark:text-slate-500 text-sm">Click "Add" to start adding reimbursement details.</p>
                                                    </div>
                                                    
                                                    <!-- Table Preview -->
                                                    <div id="table-preview" class="hidden">
                                                        <div class="overflow-x-auto table-container max-w-full" style="overflow-x:auto; -webkit-overflow-scrolling: touch;">
                                                            <table class="min-w-[1000px] w-full temp-details-table whitespace-nowrap">
                                                                <thead class="bg-slate-50 dark:bg-zink-600">
                                                                <tr>
                                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Title</th>
                                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Type</th>
                                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Project</th>
                                                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Amount</th>
                                                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Paid Amount</th>
                                                                    <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                                                                    <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Action</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody id="temp-details-tbody" class="bg-white dark:bg-zink-700 divide-y divide-slate-200 dark:divide-zink-500">
                                                                    <!-- Details will be rendered here -->
                                                                </tbody>
                                                                <tfoot id="temp-details-tfoot"></tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="main-form-actions" class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelAdd" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                        <button id="save-reimbursement" type="button" class="flex items-center justify-center gap-2 text-white btn bg-yellow-500 border-yellow-500 hover:text-white hover:bg-yellow-600 hover:border-yellow-600 focus:text-white focus:bg-yellow-600 focus:border-yellow-600 focus:ring focus:ring-yellow-100 active:text-white active:bg-yellow-600 active:border-yellow-600 active:ring active:ring-yellow-100 dark:ring-yellow-400/20">
                                            <div id="loadingAdd" class="hidden">
                                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                            Draft
                                        </button>
                                        <button id="submit-reimbursement" type="button" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Submit</button>
                                        <div id="details-hidden-inputs" class="hidden"></div>
                                    </div>
                                </form>
                            </div>

                            <!-- Add Reimbursement Detail Form (moved inline within details section) -->

                            <!-- Edit Reimbursement Form -->
                            <div id="div-edit" class="hidden">
                                <form id="formEdit" class="flex flex-col h-full" action="" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- General Information Section (Read-only) -->
                                    <div class="mb-6">
                                        <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-4">
                                            General Information
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                            <div class="space-y-1">
                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Title</label>
                                                <p id="title_edit_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                <input type="hidden" id="title_edit" name="title_edit" value="">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Category</label>
                                                <p id="category_edit_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                <input type="hidden" id="category_reimburse_id_edit" name="category_reimburse_id_edit" value="">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Status</label>
                                                <p id="status_edit_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Employee</label>
                                                <p id="employee_edit_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Total Amount</label>
                                                <p id="total_amount_edit_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                <input type="hidden" id="total_amount_edit" name="total_amount_edit" value="">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Submission Date</label>
                                                <p id="date_edit_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Admin Editable Section -->
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        @if(session('role_name') !== 'User')
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="total_paid_amount_edit" class="inline-block mb-2 text-base font-medium text-slate-700 dark:text-zink-100">Total Paid Amount <span class="text-red-400">*</span></label>
                                                <input type="number" id="total_paid_amount_edit" name="total_paid_amount_edit" class="w-full form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder-text-zink-200" placeholder="Enter Total Paid Amount">
                                            </div>
                                        </div>
                                        @endif
                                        
                                        <!-- Reason field for rejected status (only for admin) -->
                                        @if($access['finance-reimbursement']['is_update'] == 1)
                                        <div class="xl:col-span-12 hidden" id="reason_reimburse_edit_container">
                                            <div>
                                                <label for="reason_reimburse_edit" class="inline-block mb-2 text-base font-medium text-slate-700 dark:text-zink-100">Reason <span class="text-red-400">*</span></label>
                                                <textarea id="reason_reimburse_edit" name="reason_reimburse_edit" rows="3" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Enter reason for rejection"></textarea>
                                            </div>
                                        </div>
                                        @endif
                                        <!-- Reimbursement Details (Dynamic) -->
                                        <div class="xl:col-span-12 mt-3">
                                            <div class="" id="reimbursement-details-edit">
                                                <div class="p-0">
                                                <div class="col-span-12 flex items-center justify-between bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-2 w-full">
                                                    <span class="text-slate-800 dark:text-zink-100">Reimbursement Details</span>
                                                </div>
                                            </div>
                                                <!-- Inline Add Detail Form within Edit section -->
                                                <div id="detail-form-section-edit" class="hidden border-t border-slate-200 dark:border-zink-500 pt-4 mt-4">
                                                    <div class="space-y-6">
                                                        <!-- Baris pertama: Title, Type, Project, Amount -->
                                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                                            <div class="space-y-1">
                                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Title</label>
                                                                <p id="description_edit_add_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                                <input type="hidden" id="description_edit_add" value="">
                                                            </div>
                                                            <div class="space-y-1">
                                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Type</label>
                                                                <p id="type_reimburse_id_edit_add_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                                <input type="hidden" id="type_reimburse_id_edit_add" value="">
                                                            </div>
                                                            <div class="space-y-1">
                                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Project</label>
                                                                <p id="project_edit_add_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                                <input type="hidden" id="project_edit_add" value="">
                                                            </div>
                                                            <div class="space-y-1">
                                                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Amount</label>
                                                                <p id="amount_edit_add_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                                <input type="hidden" id="amount_edit_add" value="">
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Baris kedua: Paid Amount -->
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                            @if($access['finance-reimbursement']['is_update'] == 1 && session('role_name') !== 'User')
                                                            <div class="space-y-1" id="submitted_amount_edit_add_container">
                                                                <label for="submitted_amount_edit_add" class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Paid Amount</label>
                                                                <input type="number" id="submitted_amount_edit_add" class="w-full form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder-text-zink-200" placeholder="Input Paid Amount" step="0.01" min="0">
                                                            </div>
                                                            @endif
                                                        </div>
                                                        <!-- Field status dan reason untuk editing existing details - hanya untuk admin -->
                                                        @if($access['finance-reimbursement']['is_update'] == 1 && session('role_name') !== 'User')
                                                        <div class="hidden" id="status_detail_edit_add_container">
                                                            <div class="space-y-1">
                                                                <label for="status_reimburse_detail_edit_add" class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Status <span class="text-red-400">*</span></label>
                                                                <select id="status_reimburse_detail_edit_add" class="w-full form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                                                                    <option value="">Select Status</option>
                                                                    @foreach($detailStatuses as $status)
                                                                    @if(in_array(strtolower($status->value1), ['pending','approved','rejected','partial']))
                                                                    <option value="{{ $status->id }}" {{ strtolower($status->value1) === 'pending' ? 'selected' : '' }}>{{ $status->value1 }}</option>
                                                                    @endif
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="hidden" id="reason_edit_add_container">
                                                            <div class="space-y-1">
                                                                <label for="reason_edit_add" class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Reason <span class="text-red-400">*</span></label>
                                                                <textarea id="reason_edit_add" rows="3" class="w-full form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Enter reason for rejection"></textarea>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        
                                                    </div>
                                                    <div class="flex items-right justify-end gap-2 mt-4">
                                                        <button type="button" id="btn-cancel-detail-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/20">Cancel</button>
                                                        <button type="button" id="add-detail-temp-edit" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600">Save</button>
                                                    </div>
                                                </div>
                                                <!-- Preview table for edit -->
                                                <div id="table-preview-edit" class="hidden">
                                                    <div class="overflow-x-auto table-container max-w-full" style="overflow-x:auto; -webkit-overflow-scrolling: touch;">
                                                        <table class="min-w-[1000px] w-full temp-details-table whitespace-nowrap">
                                                            <thead class="bg-slate-50 dark:bg-zink-600">
                                                            <tr>
                                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Title</th>
                                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Type</th>
                                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Project</th>
                                                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Amount</th>
                                                                @if(session('role_name') !== 'User')
                                                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Paid Amount</th>
                                                                @endif
                                                                <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                                                                <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Action</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody id="temp-details-tbody-edit" class="bg-white dark:bg-zink-700 divide-y divide-slate-200 dark:divide-zink-500">
                                                                <!-- Details will be rendered here -->
                                                            </tbody>
                                                            <tfoot id="temp-details-tfoot-edit"></tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelEdit" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/20">Cancel</button>
                                        @if(session('role_name') === 'User')
                                        <button id="draft-reimbursement-edit" type="button" class="flex items-center justify-center gap-2 text-white btn bg-yellow-500 border-yellow-500 hover:text-white hover:bg-yellow-600 hover:border-yellow-600 focus:text-white focus:bg-yellow-600 focus:border-yellow-600 focus:ring focus:ring-yellow-100 active:text-white active:bg-yellow-600 active:border-yellow-600 active:ring active:ring-yellow-100 dark:ring-yellow-400/20">Draft</button>
                                        <button id="submit-reimbursement-edit" type="button" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Submit</button>
                                        @else
                                        <button id="buttonEdit" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                            <div id="loadingUpdate" class="hidden">
                                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                            Save
                                        </button>
                                        @endif
                                        <div id="details-hidden-inputs-edit" class="hidden"></div>
                                    </div>
                                </form>
                            </div>

                            <!-- Reimbursement Detail View -->
                            <div id="div-view" class="hidden">
                                <!-- General Information Section -->
                                <div class="mb-6">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-4">
                                        General Information
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Title</label>
                                            <p id="title_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Category</label>
                                            <p id="category_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Status</label>
                                            <p id="status_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Employee</label>
                                            <p id="employee_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Total Amount</label>
                                            <p id="total_amount_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Submission Date</label>
                                            <p id="date_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Approved by</label>
                                            <p id="acc_by_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Approved Date</label>
                                            <p id="updated_date_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Total Paid Amount</label>
                                            <p id="total_paid_amount_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Paid by</label>
                                            <p id="paid_by_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Paid Date</label>
                                            <p id="paid_date_view" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Reimbursement Details Section -->
                                <div class="mb-6">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-4">
                                        Details Information
                                    </div>
                                    
                                    <div class="w-full">
                                        <div class="overflow-x-auto table-container max-w-full" style="overflow-x:auto; -webkit-overflow-scrolling: touch;">
                                            <table class="min-w-[1000px] w-full temp-details-table whitespace-nowrap">
                                                <thead class="bg-slate-50 dark:bg-zink-600">
                                                <tr>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Title</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Type</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Project</th>
                                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Amount</th>
                                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Paid Amount</th>
                                                    <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Reason</th>
                                                </tr>
                                                </thead>
                                                <tbody id="reimbursement-details-view" class="bg-white dark:bg-zink-700 divide-y divide-slate-200 dark:divide-zink-500">
                                                    <!-- Details will be rendered here -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detail Overview Section (uses hideShowCard semantics) -->
                                <div id="detail-overview-section" class="hidden">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-4">
                                        Detail Overview
                                    </div>
                                    <div class="rounded-lg border border-slate-200 dark:border-zink-500">
                                        <div class="p-6">
                                            <div class="flex items-center justify-between mb-4">
                                                <h6 class="text-base font-semibold text-slate-800 dark:text-zink-100">Detail Information</h6>
                                                <button type="button" id="btn-close-overview" class="text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200" aria-label="Close">
                                                    <i data-lucide="x" class="w-5 h-5"></i>
                                                </button>
                                            </div>
                                            <div id="detail-overview-content" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Detail Section (uses hideShowCard semantics) -->
                                <div id="detail-edit-section" class="hidden">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-4">
                                        Edit Reimbursement Detail
                                    </div>
                                    <div class="rounded-lg border border-slate-200 dark:border-zink-500">
                                        <div class="p-6">
                                            <form id="edit-detail-form" class="space-y-4">
                                                <!-- Detail Information Section (Read-only) -->
                                                <div class="mb-6">
                                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-4">
                                                        Detail Information
                                                    </div>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                        <div class="space-y-1">
                                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Title</label>
                                                            <p id="edit_detail_description_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                            <input type="hidden" id="edit_detail_description" value="">
                                                        </div>
                                                        <div class="space-y-1">
                                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Type</label>
                                                            <p id="edit_detail_type_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                            <input type="hidden" id="edit_detail_type" value="">
                                                        </div>
                                                        <div class="space-y-1">
                                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Project</label>
                                                            <p id="edit_detail_project_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                            <input type="hidden" id="edit_detail_project" value="">
                                                        </div>
                                                        <div class="space-y-1">
                                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Amount</label>
                                                            <p id="edit_detail_amount_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                            <input type="hidden" id="edit_detail_amount" value="">
                                                        </div>
                                                        <div class="space-y-1">
                                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Status</label>
                                                            <p id="edit_detail_status_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                        </div>
                                                        <div class="space-y-1">
                                                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Reason</label>
                                                            <p id="edit_detail_reason_display" class="text-base text-slate-800 dark:text-zink-100">-</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Admin Editable Section -->
                                                <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
                                                    <div class="xl:col-span-6" id="edit_detail_submitted_amount_container">
                                                        <label for="edit_detail_submitted_amount" class="block text-sm font-medium text-slate-700 dark:text-zink-100 mb-2">Paid Amount <span class="text-red-400">*</span></label>
                                                        <input type="number" id="edit_detail_submitted_amount" class="w-full form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Input Paid Amount" required>
                                                    </div>
                                                </div>
                                                <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-200 dark:border-zink-500">
                                                    <button type="button" id="btn-cancel-edit-detail" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300">Back</button>
                                                    <button type="submit" id="btn-save-edit-detail" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600">
                                                        <i data-lucide="save" class="w-4 h-4 mr-2"></i>Save
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                                
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MODAL FILTER -->
    <div id="filterModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Filtering Data</h5>
                <button data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="category_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                            <select value="{{ old('category_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_filter" id="category_filter">
                                <option value="">- No selected -</option>
                                @foreach($categories as $item)
                                <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                            <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                <option value="">- No selected -</option>
                                @foreach($statuses as $item)
                                <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                <button type="reset" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-500 dark:hover:bg-zink-500 dark:border-zink-500 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
            </div>
        </div>
    </div>
    <!-- Modal Filter End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- ApexCharts js -->
    <script src="{{ asset('./assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <!-- Common functions js -->
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>
    
    <!-- swalDeleteDetail is provided by shared index.js; remove local fallback to avoid duplication -->

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const userGuid = <?php echo json_encode(session('guid')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            


            initialDataTable(false);

            // ACTION BUTTONS
            actionButtonDatatableClick('basic_tables', 'view-data', 'view', null);
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('finance-reimbursement-request-delete-data', ['guid' => 'GUID']) }}");

            // CHARTS
            const categoryData = @json($categoryData);
            const categoryLabels = @json($categoryLabels);
            if (categoryData && categoryData.length) {
                pieChart('categoryChart', categoryData, categoryLabels, 300, 250, 'items');
            }
            const statusData = @json($statusData);
            const statusLabels = @json($statusLabels);
            if (statusData && statusLabels.length) {
                pieChart('statusChart', statusData, statusLabels, 300, 250, 'items');
            }

            // URL Params
            if (urlParams.has('add')) {
                openDrawerAdd();
            }
            if (urlParams.has('view')) {
                const guid = urlParams.get('view');
                viewData(guid);
            }
            if (urlParams.has('edit')) {
                const guid = urlParams.get('edit');
                // Ensure form action/guid set correctly before showing edit
                window.currentEditingGuid = guid;
                editData(guid);
            }
            if (urlParams.has('delete')) {
                const guid = urlParams.get('delete');
                const deleteRoute = "{{ route('finance-reimbursement-request-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                swal(deleteRoute, guid);
            }

            // Use shared delete handler from common script

            // FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices('category_filter', 'Select Category', true, null);
                renderChoices('status_filter', 'Select Status', true, null);
            });

            $(document).on('click', '#apply-filter', function(e) {
                e.preventDefault();
                initialDataTable(true);
                toggleElementState('filterModal', false, 0);
            });

            function initialDataTable(isFilter) {
                let url = "{{ route('finance-reimbursement-approval-get-data') }}";
                let listFilter = ['category', 'status'];
                let columns = [
                    { data: 'DT_RowIndex', searchable: false, orderable: false, className: 'text-center' },
                    { data: 'title', orderable: false, render: function(data, type, row){
                        return `<div class=\"grow\"><h6>${row.title || '-'}</h6></div>`;
                    }},
                    { data: null, orderable: false, render: function(data){
                        const cat = data['category_reimburse'];
                        if(!cat){ return '-'; }
                        const icon = cat['icon'];
                        const val1 = cat['value1'] || '';
                        let txt = cat['value2'];
                        let bg = cat['value3'];
                        const iconHtml = icon ? `<i data-lucide=\"${icon}\" class=\"size-3 mr-1.5\"></i>` : '';
                        const looksLikeColor = (v)=> typeof v === 'string' && (/^#/i.test(v) || /^rgb/i.test(v) || /^hsl/i.test(v));
                        if(!bg && looksLikeColor(txt)) { bg = txt; txt = '#FFFFFF'; }
                        if(bg){
                            return `<span class=\"px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center\" style=\"background-color:${bg}; color:${txt||'#FFFFFF'}\">${iconHtml}${val1}</span>`;
                        }
                        return `<span class=\"px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 inline-flex items-center\">${iconHtml}${val1}</span>`;
                    }},
                    { data: null, orderable: false, render: function(data){
                        const st = data['status_reimburse'];
                        if(!st){ return '-'; }
                        const icon = st['icon'];
                        let val1 = st['value1'] || '';
                        if (typeof val1 === 'string' && val1.toLowerCase() === 'approved') { val1 = 'Finish'; }
                        let txt = st['value2'];
                        let bg = st['value3'];
                        const iconHtml = icon ? `<i data-lucide="${icon}" class="size-3 mr-1.5"></i>` : '';
                        const looksLikeColor = (v)=> typeof v === 'string' && (/^#/i.test(v) || /^rgb/i.test(v) || /^hsl/i.test(v));
                        if(!bg && looksLikeColor(txt)) { bg = txt; txt = '#FFFFFF'; }
                        if(bg){
                            return `<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center" style="background-color:${bg}; color:${txt||'#FFFFFF'}">${iconHtml}${val1}</span>`;
                        }
                        return `<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 inline-flex items-center">${iconHtml}${val1}</span>`;
                    }},
                    { data: 'total_amount', orderable: false, render: function(data){
                        return data ? `Rp ${parseInt(data).toLocaleString('id-ID')}` : '-';
                    }},
                    { data: null, render: function(data){
                        let html = '';
                        html += `
                            <div class=\"flex justify-center items-center\">\n
                                <div class=\"relative dropdown\">\n
                                    <button class=\"flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20\" aria-expanded=\"false\">\n
                                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"more-horizontal\" class=\"lucide lucide-more-horizontal size-3\"><circle cx=\"12\" cy=\"12\" r=\"1\"></circle><circle cx=\"19\" cy=\"12\" r=\"1\"></circle><circle cx=\"5\" cy=\"12\" r=\"1\"></circle></svg>\n
                                    </button>\n
                                    <ul class=\"absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0\">`;
                        const statusName = (data['status_reimburse']?.value1 || '').toLowerCase();
                        const isDraft = statusName === 'draft';
                        const isSubmitted = statusName === 'submitted';
                        const isFinish = statusName === 'finish' || statusName === 'approved';
                        const hasUpdatePermission = access['finance-reimbursement']['is_update'] == 1;
                        const hasDeletePermission = access['finance-reimbursement']['is_delete'] == 1;
                        
                        // Get role name from session
                        const roleName = '{{ session("role_name") }}';
                        
                        if (access['finance-reimbursement']['is_read'] == 1){
                            html += `<li><a href=\"{{ route('finance-reimbursement-request-view', ['guid' => 'GUID']) }}?view=${data['guid']}\" data-guid=\"${data['guid']}\" class=\"view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><i data-lucide=\"eye\" class=\"inline-block size-3 mr-1\"></i> Overview</a></li>`;
                        }
                        
                        // Edit button logic based on role and status
                        if (hasUpdatePermission && !isFinish) {
                            if (roleName === 'User') {
                                // User role: only show edit button if status is draft
                                if (isDraft) {
                                    html += `<li><a href=\"{{ route('finance-reimbursement-request-view', ['guid' => 'GUID']) }}?edit=${data['guid']}\" data-guid=\"${data['guid']}\" class=\"edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"file-edit\" class=\"lucide lucide-file-edit inline-block size-3 mr-1\"><path d=\"M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><path d=\"M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z\"></path></svg> Edit</a></li>`;
                                }
                            } else {
                                // Admin/Super Admin: allow edit for draft and submitted status
                                if (isDraft || isSubmitted) {
                                    html += `<li><a href=\"{{ route('finance-reimbursement-request-view', ['guid' => 'GUID']) }}?edit=${data['guid']}\" data-guid=\"${data['guid']}\" class=\"edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"file-edit\" class=\"lucide lucide-file-edit inline-block size-3 mr-1\"><path d=\"M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><path d=\"M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z\"></path></svg> Edit</a></li>`;
                                }
                            }
                        }
                        
                        // Delete button logic based on role and status
                        // Allow delete for Super Admin regardless of permission
                        // Allow delete for User with permission and draft status
                        // Allow delete for Admin with permission (but they can't delete any status)
                        // Do not show delete button for submitted status
                        if ((hasDeletePermission || roleName === 'Super Admin') && !isFinish && !isSubmitted) {
                            if (roleName === 'User') {
                                // User role: only show delete button if status is draft
                                if (isDraft) {
                                    html += `<li><a href=\"#\" data-guid=\"${data['guid']}\" class=\"delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"trash-2\" class=\"lucide lucide-trash-2 inline-block size-3 mr-1\"><path d=\"M3 6h18\"></path><path d=\"M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6\"></path><path d=\"M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2\"></path><line x1=\"10\" x2=\"10\" y1=\"11\" y2=\"17\"></line><line x1=\"14\" x2=\"14\" y1=\"11\" y2=\"17\"></line></svg> Delete</a></li>`;
                                }
                            } else if (roleName === 'Super Admin') {
                                // Super Admin: show delete button for draft status only (not submitted)
                                if (isDraft) {
                                    html += `<li><a href=\"#\" data-guid=\"${data['guid']}\" class=\"delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"trash-2\" class=\"lucide lucide-trash-2 inline-block size-3 mr-1\"><path d=\"M3 6h18\"></path><path d=\"M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6\"></path><path d=\"M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2\"></path><line x1=\"10\" x2=\"10\" y1=\"11\" y2=\"17\"></line><line x1=\"14\" x2=\"14\" y1=\"11\" y2=\"17\"></line></svg> Delete</a></li>`;
                                }
                            } else if (roleName === 'Admin') {
                                // Admin: show delete button for draft only (handled in controller)
                                if (isDraft) {
                                    html += `<li><a href=\"#\" data-guid=\"${data['guid']}\" class=\"delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"trash-2\" class=\"lucide lucide-trash-2 inline-block size-3 mr-1\"><path d=\"M3 6h18\"></path><path d=\"M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6\"></path><path d=\"M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2\"></path><line x1=\"10\" x2=\"10\" y1=\"11\" y2=\"17\"></line><line x1=\"14\" x2=\"14\" y1=\"11\" y2=\"17\"></line></svg> Delete</a></li>`;
                                }
                            }
                        }
                        html += `</ul></div></div>`;
                        return html;
                    }, orderable: false, searchable: false }
                ];

                loadDataTable({
                    tableId: '#basic_tables',
                    ajaxUrl: url,
                    filters: listFilter,
                    columns: columns,
                    guid: null,
                    isFilter: isFilter,
                    overFlow: true,
                    order: [[1, 'desc']]
                });
            }

            function openDrawerAdd(){
                renderChoices('category_reimburse_id', 'Select Category', false, null);
                hideShowCard('Add Data', 'add');
            }

            // Temp state for add details
            let tempDetails = [];
            let editingTempIndex = null;
            function refreshDetailsHiddenInputs(){
                const wrapper = document.getElementById('details-hidden-inputs');
                if(!wrapper) return;
                wrapper.innerHTML = '';
                tempDetails.forEach((d, i) => {
                    const fields = [
                        {name:`details[${i}][description]`, value:d.description||''},
                        {name:`details[${i}][type_reimburse_id]`, value:d.type_reimburse_id||''},
                        {name:`details[${i}][project]`, value:d.project||''},
                        {name:`details[${i}][amount]`, value:d.amount||0},
                        {name:`details[${i}][reimbursed_amount]`, value:d.reimbursed_amount||0},
                    ];
                    fields.forEach(f=>{
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = f.name;
                        input.value = f.value;
                        wrapper.appendChild(input);
                    })
                })
            }

            function renderTempDetails(){
                const tbody = document.getElementById('temp-details-tbody');
                const empty = document.getElementById('empty-details');
                const tablePreview = document.getElementById('table-preview');
                const tfoot = document.getElementById('temp-details-tfoot');
                let total = 0;
                if(!tbody || !tfoot) return;
                tbody.innerHTML = '';
                if(!tempDetails.length){
                    empty.classList.remove('hidden');
                    tablePreview.classList.add('hidden');
                    document.getElementById('total_amount').value = '';
                    tfoot.innerHTML = '';
                    refreshDetailsHiddenInputs();
                    return;
                }
                empty.classList.add('hidden');
                tablePreview.classList.remove('hidden');
                tempDetails.forEach((d, idx)=>{
                    // Normalize data keys similar to persisted payload
                    const typeObj = d.type_reimburse || null;
                    const typeName = (typeObj && typeObj.value1) || d.type_name || d.type || '-';
                    const typeIcon = typeObj && typeObj.icon ? `<i data-lucide="${typeObj.icon}" class="size-3 mr-1.5"></i>` : '';
                    const typeClasses = (typeObj && typeObj.value2) ? typeObj.value2 : 'bg-slate-100 text-slate-500';
                    const project = d.project || '-';
                    const amountVal = (typeof d.amount === 'string') ? parseFloat(d.amount) : d.amount;
                    const amountText = amountVal ? `Rp ${Number(amountVal).toLocaleString('id-ID')}` : '-';
                    const submittedAmountVal = (typeof d.reimbursed_amount === 'string') ? parseFloat(d.reimbursed_amount) : d.reimbursed_amount;
                    const hasPaid = submittedAmountVal !== null && submittedAmountVal !== undefined && !isNaN(Number(submittedAmountVal));
                    const submittedAmountText = hasPaid ? `Rp ${Number(submittedAmountVal).toLocaleString('id-ID')}` : '-';
                    total += Number(d.amount||0);
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-slate-50 dark:hover:bg-zink-600/30';
                    tr.innerHTML = `
                        <td class="px-4 py-3 text-slate-800 dark:text-zink-100">${d.description||'-'}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center ${typeClasses}">${typeIcon}${typeName}</span></td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-400">${project}</td>
                        <td class="px-4 py-3 text-right text-slate-800 dark:text-zink-100">${amountText}</td>
                        <td class="px-4 py-3 text-right text-slate-800 dark:text-zink-100">${submittedAmountText}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center ${(submittedAmountVal !== null && submittedAmountVal !== undefined && Number(submittedAmountVal) <= 0) ? 'bg-red-100 text-red-600' : (Number(submittedAmountVal) >= Number(amountVal) ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600')}">
                                ${(submittedAmountVal !== null && submittedAmountVal !== undefined && Number(submittedAmountVal) <= 0) ? 'Rejected' : (Number(submittedAmountVal) >= Number(amountVal) ? 'Approved' : 'Partial')}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center">
                                <div class="relative dropdown">
                                    <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="more-horizontal" class="lucide lucide-more-horizontal size-3"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </button>
                                    <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">
                                        <li><a href="#" data-idx="${idx}" class="btn-detail-edit block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-edit" class="lucide lucide-file-edit inline-block size-3 mr-1"><path d="M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z"></path></svg> Edit</a></li>
                                        <li><a href="#" data-idx="${idx}" class="btn-detail-remove block px-4 py-1.5 text-base text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trash-2" class="lucide lucide-trash-2 inline-block size-3 mr-1"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg> Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>`;
                    tbody.appendChild(tr);
                });
                document.getElementById('total_amount').value = total;
                tfoot.innerHTML = `
                    <tr class="bg-slate-50 dark:bg-zink-700/40">
                        <td class="px-4 py-3 text-slate-800 dark:text-zink-100" colspan="4">Total Amount</td>
                        <td class="px-4 py-3 text-right text-slate-800 dark:text-zink-100">Rp ${total.toLocaleString('id-ID')}</td>
                        <td class="px-4 py-3"></td>
                    </tr>
                `;
                lucide.createIcons();
                refreshDetailsHiddenInputs();
            }

            function openAddDetail(){
                $('#detail-form-section').removeClass('hidden');
                $('#add-detail-temp').text('Save');
                $('#description').val('');
                $('#project').val('');
                $('#amount').val('');
                $('#submitted_amount').val('');
                renderChoices('type_reimburse_id', 'Select Type', true, null);
                // Status field is not needed for adding new details
                // Status will be set automatically by backend
                $('#empty-details').addClass('hidden');
                $('#main-form-actions').addClass('hidden');
                // Hide preview table while add-detail form is shown
                $('#table-preview').addClass('hidden');
            }

            // Track add-detail context (add|edit)
            window.addDetailContext = null;
            // Open add detail from Add
            $(document).on('click', '#btn-add-detail', function(){
                window.addDetailContext = 'add';
                openAddDetail();
            });


            $(document).on('click', '#btn-cancel-detail-edit', function(){
                // cancel add/edit detail in Edit context
                $('#detail-form-section-edit').addClass('hidden');
                // restore table and main edit buttons
                $('#table-preview-edit').removeClass('hidden');
                $('#cancelEdit').removeClass('hidden');
                $('#add-detail-edit').removeClass('hidden');
                
                // Reset editing state
                window.editingTempDetailIndex = null;
                $('#add-detail-temp-edit').text('Save');
                
                // Toggle action buttons by role
                const roleName = '{{ session("role_name") }}';
                if (roleName === 'User') {
                    $('#buttonEdit').addClass('hidden');
                    $('#draft-reimbursement-edit').removeClass('hidden');
                    $('#submit-reimbursement-edit').removeClass('hidden');
                } else {
                    $('#buttonEdit').removeClass('hidden');
                    $('#draft-reimbursement-edit').addClass('hidden');
                    $('#submit-reimbursement-edit').removeClass('hidden');
                }
            });

            $(document).on('click', '#add-detail-temp-edit', function(){
                if (window.currentEditingDetailGuid) {
                    // In persisted-detail edit mode, ignore the generic add handler
                    return;
                }
                
                const desc = $('#description_edit_add').val();
                const typeId = $('#type_reimburse_id_edit_add').val();
                const typeName = $('#type_reimburse_id_edit_add option:selected').text();
                const project = $('#project_edit_add').val();
                const amount = Number($('#amount_edit_add').val())||0;
                if(!typeId || !amount){
                    showToast('error', 'Type dan Amount wajib diisi');
                    return;
                }
                
                // Check if reimbursement status is rejected
                const reimburseStatusSel = document.getElementById('status_reimburse_id_edit');
                const reimburseStatusTxt = (reimburseStatusSel && reimburseStatusSel.options[reimburseStatusSel.selectedIndex]?.text || '').trim().toLowerCase();
                
                let detailData = {description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount, reimbursed_amount:0};
                
                if (access['finance-reimbursement']['is_update'] == 1) {
                    if(reimburseStatusTxt === 'rejected') {
                        // If reimbursement is rejected, backend will set detail to rejected automatically
                        detailData.reason = document.getElementById('reason_reimburse_id_edit').value.trim();
                        detailData.reimbursed_amount = 0;
                    } else {
                        // For new details, status will be set automatically by backend based on reimbursement status
                        // No need to handle status selection for new details
                        detailData.reimbursed_amount = 0;
                    }
                }
                
                // Check if we're editing an existing temp detail
                if (window.editingTempDetailIndex !== undefined && window.editingTempDetailIndex !== null) {
                // Update existing temp detail
                window.tempDetailsEdit[window.editingTempDetailIndex] = detailData;
                window.editingTempDetailIndex = null;
                $('#add-detail-temp-edit').text('Save');
                // Ensure hidden inputs are updated with edited detail
                refreshEditHiddenInputsAndTotal();
                } else {
                    // Add new temp detail
                    window.tempDetailsEdit = window.tempDetailsEdit || [];
                    window.tempDetailsEdit.push(detailData);
                }
                
                renderTempDetailsEdit();
                // Ensure hidden inputs are updated with new detail
                refreshEditHiddenInputsAndTotal();
                $('#detail-form-section-edit').addClass('hidden');
                // restore table and main edit buttons
                $('#table-preview-edit').removeClass('hidden');
                $('#cancelEdit').removeClass('hidden');
                $('#add-detail-edit').removeClass('hidden');
                
                // Toggle action buttons by role
                const roleName = '{{ session("role_name") }}';
                if (roleName === 'User') {
                    $('#buttonEdit').addClass('hidden');
                    $('#submit-reimbursement-edit').removeClass('hidden');
                    $('#draft-reimbursement-edit').removeClass('hidden');
                } else {
                    $('#buttonEdit').removeClass('hidden');
                    $('#submit-reimbursement-edit').addClass('hidden');
                    $('#draft-reimbursement-edit').addClass('hidden');
                }
                ensureEditAction();
                
                // Show success message
                showToast('success', 'Detail added successfully');
            });

            // Close add detail
            $(document).on('click', '#btn-cancel-detail', function(){
                $('#detail-form-section').addClass('hidden');
                $('#header').text('Add Reimbursement');
                $('#main-form-actions').removeClass('hidden');
                if($('#temp-details-tbody tr').length === 0){
                    $('#empty-details').removeClass('hidden');
                    $('#table-preview').addClass('hidden');
                } else {
                    // Show preview table again when there are items
                    $('#table-preview').removeClass('hidden');
                }
                editingTempIndex = null;
            });

            // Submit temp detail
            $(document).on('click', '#add-detail-temp', function(){
                const desc = $('#description').val();
                const typeId = $('#type_reimburse_id').val();
                const typeName = $('#type_reimburse_id option:selected').text();
                const project = $('#project').val();
                const amount = Number($('#amount').val())||0;
                const submittedAmount = $('#submitted_amount').length ? (Number($('#submitted_amount').val())||0) : 0;
                if(!typeId || !amount){
                    showToast('error', 'Type dan Amount wajib diisi');
                    return;
                }
                
                // Validate paid amount doesn't exceed original amount
                if(submittedAmount > amount) {
                    showToast('error', 'Paid amount cannot exceed the original amount.');
                    return;
                }
                
                // Set reimbursed_amount based on context
                let reimbursedAmount = 0;
                // For new details, reimbursed_amount is always 0 initially
                // Status will be set automatically by backend
                
                const item = {description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount, reimbursed_amount:reimbursedAmount};
                // If coming from edit context
                if(window.addDetailContext === 'edit'){
                    window.tempDetailsEdit = window.tempDetailsEdit || [];
                    window.tempDetailsEdit.push(item);
                    renderTempDetailsEdit();
                    $('#header').text('Edit Data');
                    $('#detail-form-section').addClass('hidden');
                    ensureEditAction();
                } else {
                    if(editingTempIndex !== null){
                        tempDetails[editingTempIndex] = item;
                        editingTempIndex = null;
                    } else {
                        tempDetails.push(item);
                    }
                    renderTempDetails();
                    $('#header').text('Add Reimbursement');
                    $('#detail-form-section').addClass('hidden');
                    $('#table-preview').removeClass('hidden');
                    $('#main-form-actions').removeClass('hidden');
                    // Restore Add Detail button after successfully adding detail
                    $('#btn-add-detail').removeClass('hidden');
                    
                    // Show success message
                    showToast('success', 'Detail added successfully');
                }
            });

            function renderTempDetailsEdit(){
                const tbody = document.getElementById('temp-details-tbody-edit');
                const preview = document.getElementById('table-preview-edit');
                if(!tbody || !preview) return;
                tbody.innerHTML = '';
                // Render persisted details first (read-only rows)
                (window.persistedDetailsEdit||[]).forEach((d)=>{
                    const tr = document.createElement('tr');
                    const typeObj = d.type_reimburse || null;
                    const typeName = (typeObj && typeObj.value1) || d.type_name || d.type || '-';
                    const typeIcon = typeObj && typeObj.icon ? `<i data-lucide="${typeObj.icon}" class="size-3 mr-1.5"></i>` : '';
                    const typeClasses = (typeObj && typeObj.value2) ? typeObj.value2 : 'bg-slate-100 text-slate-500';
                    const amountVal = (typeof d.amount === 'string') ? parseFloat(d.amount) : d.amount;
                    const amountText = amountVal ? `Rp ${Number(amountVal).toLocaleString('id-ID')}` : '-';
                    const submittedAmountVal = (typeof d.reimbursed_amount === 'string') ? parseFloat(d.reimbursed_amount) : d.reimbursed_amount;
                    const hasPaid2 = submittedAmountVal !== null && submittedAmountVal !== undefined && !isNaN(Number(submittedAmountVal));
                    const submittedAmountText = hasPaid2 ? `Rp ${Number(submittedAmountVal).toLocaleString('id-ID')}` : '-';
                    const roleName = '{{ session("role_name") }}';
                    let paidAmountColumn = '';
                    if (roleName !== 'User') {
                        paidAmountColumn = `<td class="px-4 py-3 text-right text-slate-800 dark:text-zink-100">${submittedAmountText}</td>`;
                    }
                    tr.innerHTML = `
                        <td class="px-4 py-3">${d.description||'-'}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center ${typeClasses}">${typeIcon}${typeName}</span></td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-400">${d.project||'-'}</td>
                        <td class="px-4 py-3 text-right text-slate-800 dark:text-zink-100">${amountText}</td>
                        ${paidAmountColumn}
                        <td class="px-4 py-3 text-center">
                            ${(()=>{
                                const st = d.status_reimburse_detail || {};
                                const stNameRaw = (typeof st.value1 === 'string') ? st.value1 : '';
                                const displayName = stNameRaw || 'Pending';
                                let statusClass = 'bg-slate-100 text-slate-500';
                                if (displayName.toLowerCase() === 'approved') { statusClass = 'bg-green-100 text-green-600'; }
                                else if (displayName.toLowerCase() === 'partial') { statusClass = 'bg-orange-100 text-orange-600'; }
                                else if (displayName.toLowerCase() === 'rejected') { statusClass = 'bg-red-100 text-red-600'; }
                                else if (displayName.toLowerCase() === 'pending') { statusClass = 'bg-yellow-100 text-yellow-600'; }
                                const stIcon = st.icon ? `<i data-lucide=\"${st.icon}\" class=\"size-3 mr-1.5\"></i>` : '';
                                return `<span class=\"px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center ${statusClass}\">${stIcon}${displayName}</span>`;
                            })()}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center">
                                <div class="relative dropdown">
                                    <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="more-horizontal" class="lucide lucide-more-horizontal size-3"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </button>
                                    <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">
                                        <li><a href="#" data-guid="${d.guid}" class="detail-action-edit block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-edit" class="lucide lucide-file-edit inline-block size-3 mr-1"><path d="M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z"></path></svg> Edit</a></li>
                                        <li><a href="#" data-guid="${d.guid}" class="detail-action-delete block px-4 py-1.5 text-base text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trash-2" class="lucide lucide-trash-2 inline-block size-3 mr-1"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg> Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>`;
                    tbody.appendChild(tr);
                });
                // Then render newly added temp details (removable)
                (window.tempDetailsEdit||[]).forEach((d,i)=>{
                    const tr = document.createElement('tr');
                    const typeObj = d.type_reimburse || null;
                    const typeName = (typeObj && typeObj.value1) || d.type_name || d.type || '-';
                    const typeIcon = typeObj && typeObj.icon ? `<i data-lucide=\"${typeObj.icon}\" class=\"size-3 mr-1.5\"></i>` : '';
                    const typeClasses = (typeObj && typeObj.value2) ? typeObj.value2 : 'bg-slate-100 text-slate-500';
                    const amountVal = (typeof d.amount === 'string') ? parseFloat(d.amount) : d.amount;
                    const amountText = amountVal ? `Rp ${Number(amountVal).toLocaleString('id-ID')}` : '-';
                    const submittedAmountVal = (typeof d.reimbursed_amount === 'string') ? parseFloat(d.reimbursed_amount) : d.reimbursed_amount;
                    const hasPaid3 = submittedAmountVal !== null && submittedAmountVal !== undefined && !isNaN(Number(submittedAmountVal));
                    const submittedAmountText = hasPaid3 ? `Rp ${Number(submittedAmountVal).toLocaleString('id-ID')}` : '-';
                    const roleName = '{{ session("role_name") }}';
                    let paidAmountColumn = '';
                    if (roleName !== 'User') {
                        paidAmountColumn = `<td class="px-4 py-3 text-right">${submittedAmountText}</td>`;
                    }
                    tr.innerHTML = `
                        <td class="px-4 py-3">${d.description||'-'}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center ${typeClasses}">${typeIcon}${typeName}</span></td>
                        <td class="px-4 py-3">${d.project||'-'}</td>
                        <td class="px-4 py-3 text-right">${amountText}</td>
                        ${paidAmountColumn}
                        <td class="px-4 py-3 text-center">
                            ${(()=>{
                                // For newly added temp rows in Edit view (not yet saved): show Pending when paid is 0 or empty
                                if (!submittedAmountVal || Number(submittedAmountVal) <= 0) {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center bg-yellow-100 text-yellow-600">Pending</span>';
                                }
                                if (Number(submittedAmountVal) >= Number(amountVal)) {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center bg-green-100 text-green-600">Approved</span>';
                                }
                                return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center bg-orange-100 text-orange-600">Partial</span>';
                            })()}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center">
                                <div class="relative dropdown">
                                    <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="more-horizontal" class="lucide lucide-more-horizontal size-3"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </button>
                                    <ul class="dropdown-menu-action hidden absolute z-50 py-2 mt-1 list-none bg-white rounded-md shadow-md min-w-[10rem] dark:bg-zink-600 right-0">
                                        <li><a href="#" data-idx="${i}" class="btn-temp-edit block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-edit" class="lucide lucide-file-edit inline-block size-3 mr-1"><path d="M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z"></path></svg> Edit</a></li>
                                        <li><a href="#" data-idx="${i}" class="btn-detail-edit-remove block px-4 py-1.5 text-base text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trash-2" class="lucide lucide-trash-2 inline-block size-3 mr-1"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg> Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>`;
                    tbody.appendChild(tr);
                });
                const mergedLen = (window.persistedDetailsEdit?.length||0) + (window.tempDetailsEdit?.length||0);
                preview.classList.toggle('hidden', mergedLen===0);
                refreshEditHiddenInputsAndTotal();
                // Render total as table footer
                const tfoot = document.getElementById('temp-details-tfoot-edit');
                if (tfoot) {
                    tfoot.innerHTML = '';
                    const total = computeCombinedTotal();
                    const trf = document.createElement('tr');
                    const roleName = '{{ session("role_name") }}';
                    const colspan = roleName !== 'User' ? '5' : '4';
                    trf.innerHTML = `
                        <td class="px-4 py-3 text-right font-medium" colspan="${colspan}">Total</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp ${Number(total).toLocaleString('id-ID')}</td>
                        <td class="px-4 py-3"></td>`;
                    tfoot.appendChild(trf);
                }
            }

            function computeCombinedTotal(){
                let total = 0;
                (window.persistedDetailsEdit||[]).forEach(d=>{ total += Number(d.amount||0); });
                (window.tempDetailsEdit||[]).forEach(d=>{ total += Number(d.amount||0); });
                return total;
            }

            function computeCombinedTotalPaid(){
                let total = 0;
                (window.persistedDetailsEdit||[]).forEach(d=>{ total += Number(d.reimbursed_amount||0); });
                (window.tempDetailsEdit||[]).forEach(d=>{ total += Number(d.reimbursed_amount||0); });
                return total;
            }

            function refreshEditHiddenInputsAndTotal(){
                const hiddenWrap = document.getElementById('details-hidden-inputs-edit');
                if(!hiddenWrap) return;
                hiddenWrap.innerHTML = '';
                const merged = [];
                
                // Add persisted details first
                (window.persistedDetailsEdit||[]).forEach(d=>{
                    merged.push({
                        description: d.description || '',
                        type_reimburse_id: d.type_reimburse_id || '',
                        project: d.project || '',
                        amount: d.amount || 0,
                        reimbursed_amount: d.reimbursed_amount || 0,
                        is_new: false,
                        guid: d.guid || null
                    });
                });
                
                // Add temp details (newly added)
                (window.tempDetailsEdit||[]).forEach(d=>{
                    merged.push({
                        description: d.description || '',
                        type_reimburse_id: d.type_reimburse_id || '',
                        project: d.project || '',
                        amount: d.amount || 0,
                        reimbursed_amount: d.reimbursed_amount || 0,
                        is_new: true,
                        guid: null
                    });
                });
                
                let total = 0;
                merged.forEach((d,i)=>{
                    total += Number(d.amount||0);
                    const fields = [
                        {name:`details[${i}][description]`, value:d.description||''},
                        {name:`details[${i}][type_reimburse_id]`, value:d.type_reimburse_id||''},
                        {name:`details[${i}][project]`, value:d.project||''},
                        {name:`details[${i}][amount]`, value:(d.amount||0)},
                        {name:`details[${i}][reimbursed_amount]`, value:(d.reimbursed_amount||0)},
                        {name:`details[${i}][is_new]`, value:d.is_new ? '1' : '0'}
                    ];
                    
                    // Skip empty type_reimburse_id for new details
                    if (d.is_new && (!d.type_reimburse_id || d.type_reimburse_id === '')) {
                        return; // Skip this detail
                    }
                    
                    
                    // Add GUID for existing details
                    if (!d.is_new && d.guid) {
                        fields.push({name:`details[${i}][guid]`, value:d.guid});
                    }
                    
                    fields.forEach(f=>{
                        const input = document.createElement('input');
                        input.type = 'hidden'; 
                        input.name = f.name; 
                        input.value = f.value; 
                        hiddenWrap.appendChild(input);
                    });
                });
                
                document.getElementById('total_amount_edit').value = total;
                const totalPaidEl = document.getElementById('total_paid_amount_edit');
                if(totalPaidEl){ totalPaidEl.value = computeCombinedTotalPaid(); }
            }

            $(document).on('click','.btn-detail-edit-remove', function(){
                const idx = Number($(this).data('idx'));
                window.tempDetailsEdit.splice(idx,1);
                renderTempDetailsEdit();
            });

            // Remove temp detail
            $(document).on('click', '.btn-detail-remove', function(){
                const idx = Number($(this).data('idx'));
                tempDetails.splice(idx,1);
                renderTempDetails();
            });

            // Edit existing temp detail (Add context table)
            $(document).on('click', '.btn-detail-edit', function(){
                const idx = Number($(this).data('idx'));
                const d = tempDetails[idx];
                if(!d) return;
                editingTempIndex = idx;
                $('#description').val(d.description||'');
                $('#project').val(d.project||'');
                $('#amount').val(d.amount||'');
                if($('#submitted_amount').length){ $('#submitted_amount').val(d.reimbursed_amount||''); }
                renderChoices('type_reimburse_id', 'Select Type', true, d.type_reimburse_id);
                $('#add-detail-temp').text('Save');
                $('#main-form-actions').addClass('hidden');
                $('#empty-details').addClass('hidden');
                $('#detail-form-section').removeClass('hidden');
                $('#btn-add-detail').addClass('hidden');
                $('#table-preview').addClass('hidden');
            });

            // Edit existing temp detail (Edit context temp table)
            $(document).on('click', '.btn-temp-edit', function(){
                const idx = Number($(this).data('idx'));
                const d = (window.tempDetailsEdit||[])[idx];
                if(!d) return;
                
                // Store the index for editing
                window.editingTempDetailIndex = idx;
                
                // Use the correct form for editing temp details
                $('#description_edit_add').val(d.description||'');
                $('#project_edit_add').val(d.project||'');
                $('#amount_edit_add').val(d.amount||'');
                if($('#submitted_amount_edit_add').length){ $('#submitted_amount_edit_add').val(d.reimbursed_amount||''); }
                renderChoices('type_reimburse_id_edit_add', 'Select Type', true, d.type_reimburse_id);
                
                // Handle status and reason fields for temp details
                // Hide manual status; status is computed from amounts
                $('#status_detail_edit_add_container').addClass('hidden');
                $('#reason_edit_add_container').addClass('hidden');
                $('#reason_edit_add').val(d.reason||'');
                // Paid Amount visible for admin roles when editing existing detail
                $('#submitted_amount_edit_add_container').removeClass('hidden');
                
                // Change button text and show form
                $('#add-detail-temp-edit').text('Update');
                $('#detail-form-section-edit').removeClass('hidden');
                $('#table-preview-edit').addClass('hidden');
                $('#cancelEdit').addClass('hidden');
                $('#add-detail-edit').addClass('hidden');
                
                // Toggle action buttons by role
                const roleName = '{{ session("role_name") }}';
                if (roleName === 'User') {
                    $('#buttonEdit').addClass('hidden');
                    $('#draft-reimbursement-edit').removeClass('hidden');
                    $('#submit-reimbursement-edit').removeClass('hidden');
                } else {
                    $('#buttonEdit').addClass('hidden');
                    $('#draft-reimbursement-edit').addClass('hidden');
                    $('#submit-reimbursement-edit').addClass('hidden');
                }
            });

            function viewData(guid){
                var route = "{{ route('finance-reimbursement-request-view', ['guid' => 'GUID']) }}".replace('GUID', guid);
                $.ajax({ url: route, method: 'GET', success: function(response){
                    if(response.data){
                        const d = response.data;
                        window.currentViewingData = d;
                        window.currentViewingGuid = guid;
                        $('#title_view').text(d.title || '-');
                        $('#category_view').text(d.category_reimburse ? d.category_reimburse.value1 : '-');
                        $('#employee_view').text(d.created_by ? (d.created_by.name || '-') : '-');
                        $('#total_amount_view').text(d.total_amount ? `Rp ${parseInt(d.total_amount).toLocaleString('id-ID')}` : '-');
                        if(d.status_reimburse){
                            const st = d.status_reimburse;
                            const icon = st.icon; let val1 = st.value1; let txt = st.value2; let bg = st.value3;
                            if (typeof val1 === 'string' && val1.toLowerCase() === 'approved') { val1 = 'Finish'; }
                            const iconHtml = icon ? `<i data-lucide="${icon}" class="size-3 mr-1.5"></i>` : '';
                            const looksLikeColor = (v)=> typeof v === 'string' && (/^#/i.test(v) || /^rgb/i.test(v) || /^hsl/i.test(v));
                            if(!bg && looksLikeColor(txt)) { bg = txt; txt = '#FFFFFF'; }
                            if(bg){
                                $('#status_view').html(`<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center" style="background-color:${bg}; color:${txt||'#FFFFFF'}">${iconHtml}${val1}</span>`);
                            } else {
                                $('#status_view').html(`<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 inline-flex items-center">${iconHtml}${val1}</span>`);
                            }
                        }
                        if(d.category_reimburse){
                            const cat = d.category_reimburse;
                            const icon = cat.icon; const val1 = cat.value1; let txt = cat.value2; let bg = cat.value3;
                            const iconHtml = icon ? `<i data-lucide="${icon}" class="size-3 mr-1.5"></i>` : '';
                            const looksLikeColor = (v)=> typeof v === 'string' && (/^#/i.test(v) || /^rgb/i.test(v) || /^hsl/i.test(v));
                            if(!bg && looksLikeColor(txt)) { bg = txt; txt = '#FFFFFF'; }
                            if(bg){
                                $('#category_view').html(`<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center" style="background-color:${bg}; color:${txt||'#FFFFFF'}">${iconHtml}${val1}</span>`);
                            } else {
                                $('#category_view').html(`<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 inline-flex items-center">${iconHtml}${val1}</span>`);
                            }
                        }
                        // Submission Date from created_at
                        if (d.created_at) {
                            const dt = new Date(d.created_at);
                            const options = { day:'2-digit', month:'short', year:'numeric' };
                            $('#date_view').text(dt.toLocaleDateString('id-ID', options));
                        } else {
                            $('#date_view').text('-');
                        }
                        // Approved by from approved_by_guid -> approvedBy relation fallback
                        if (d.approved_by_guid && d.approved_by_guid !== null && d.approved_by_guid !== '') {
                            const accName = d.approved_by?.name || d.approvedBy?.name || '-';
                            $('#acc_by_view').text(accName || '-');
                        } else {
                            $('#acc_by_view').text('-');
                        }
                        // Approved Date from approve_at (fallback to updated_at)
                        if (d.approve_at) {
                            const ap = new Date(d.approve_at);
                            const options2 = { day:'2-digit', month:'short', year:'numeric' };
                            $('#updated_date_view').text(ap.toLocaleDateString('id-ID', options2));
                        } else if (d.updated_at) {
                            const ud = new Date(d.updated_at);
                            const options2 = { day:'2-digit', month:'short', year:'numeric' };
                            $('#updated_date_view').text(ud.toLocaleDateString('id-ID', options2));
                        } else {
                            $('#updated_date_view').text('-');
                        }
                        // Total Paid Amount
                        if (d.total_paid_amount !== undefined && d.total_paid_amount !== null) {
                            $('#total_paid_amount_view').text('Rp ' + Number(d.total_paid_amount).toLocaleString('id-ID'));
                        } else {
                            $('#total_paid_amount_view').text('-');
                        }
                        // Paid by and Paid Date
                        if (d.paid_by_guid) {
                            const paidBy = d.paid_by?.name || d.paidBy?.name || '-';
                            $('#paid_by_view').text(paidBy);
                        } else {
                            $('#paid_by_view').text('-');
                        }
                        if (d.paid_at) {
                            const pd = new Date(d.paid_at);
                            const options3 = { day:'2-digit', month:'short', year:'numeric' };
                            $('#paid_date_view').text(pd.toLocaleDateString('id-ID', options3));
                        } else {
                            $('#paid_date_view').text('-');
                        }

                        // render details (support multiple response shapes)
                        const detailsData = d.details || d.reimbursement_details || d.reimburse_details || d.detail_reimburse || d.reimburse_detail || d.detail || [];
                        renderOverviewDetails(detailsData);

                        lucide.createIcons();
                        hideShowCard('Reimbursement Details', 'view');
                    }
                }, error: function(){ alert('Failed to fetch data. Please try again.'); }});
            }

            function renderOverviewDetails(details){
                // Normalize possible response shapes into an array
                const normalizeDetails = (input) => {
                    if (Array.isArray(input)) return input;
                    if (input && Array.isArray(input.data)) return input.data;
                    if (input && typeof input === 'object') return Object.values(input);
                    return [];
                };
                const list = normalizeDetails(details);
                const tbody = document.getElementById('reimbursement-details-view');
                if(!tbody) return;
                if(!list.length){
                    tbody.innerHTML = `<tr><td colspan="7" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">No details available</td></tr>`;
                    return;
                }
                let html = '';
                list.forEach((detail)=>{
                    // status badge
                    let statusHtml = 'Rejected';
                    const st = detail.status_reimburse_detail;
                    if(st){
                        const icon = st.icon; let val1 = st.value1; let txt = st.value2; let bg = st.value3;
                        if (typeof val1 === 'string' && val1.toLowerCase() === 'waiting') { val1 = 'Partial'; }
                        const iconHtml = icon ? `<i data-lucide="${icon}" class="size-3 mr-1.5"></i>` : '';
                        const looksLikeColor = (v)=> typeof v === 'string' && (/^#/i.test(v) || /^rgb/i.test(v) || /^hsl/i.test(v));
                        if(!bg && looksLikeColor(txt)) { bg = txt; txt = '#FFFFFF'; }
                        if(bg){
                            statusHtml = `<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center" style="background-color:${bg}; color:${txt||'#FFFFFF'}">${iconHtml}${val1}</span>`;
                        } else {
                            statusHtml = `<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 inline-flex items-center">${iconHtml}${val1}</span>`;
                        }
                    }
                    let typeName = '-';
                    if (detail.type_reimburse && detail.type_reimburse.value1) {
                        typeName = detail.type_reimburse.value1;
                    } else if (detail.type_name) {
                        typeName = detail.type_name;
                    } else if (detail.type) {
                        typeName = detail.type;
                    }
                    const amountVal = (typeof detail.amount === 'string') ? parseFloat(detail.amount) : detail.amount;
                    const amountText = amountVal ? 'Rp '+Number(amountVal).toLocaleString('id-ID') : '-';
                    const submittedAmountVal = (typeof detail.reimbursed_amount === 'string') ? parseFloat(detail.reimbursed_amount) : detail.reimbursed_amount;
                    const submittedAmountText = (submittedAmountVal !== null && submittedAmountVal !== undefined && !isNaN(Number(submittedAmountVal))) ? 'Rp '+Number(submittedAmountVal).toLocaleString('id-ID') : '-';
                    const reasonText = detail.reason || '-';
                    html += `
                        <tr>
                            <td class="px-6 py-3">${detail.description||'-'}</td>
                            <td class="px-6 py-3">${typeName}</td>
                            <td class="px-6 py-3">${detail.project||'-'}</td>
                            <td class="px-6 py-3 text-right">${amountText}</td>
                            <td class="px-6 py-3 text-right">${submittedAmountText}</td>
                            <td class="px-6 py-3 text-center">${statusHtml}</td>
                            <td class="px-6 py-3">${reasonText}</td>
                        </tr>`;
                });
                tbody.innerHTML = html;
                lucide.createIcons();
            }

            // Detail actions (overview/edit/delete)
            $(document).on('click', '.detail-action-overview', function(e){
                e.preventDefault();
                const guid = $(this).data('guid');
                const details = $('#reimbursement-details-view tr');
                // Find detail data from last fetched payload by re-calling view to get full data
                const route = "{{ route('finance-reimbursement-request-view', ['guid' => 'GUID']) }}".replace('GUID', window.currentViewingGuid);
                $.get(route, function(res){
                    const rd = res.data || {};
                    const detailsListRaw = rd.details || rd.reimbursement_details || rd.reimburse_details || rd.detail_reimburse || rd.reimburse_detail || rd.detail || [];
                    const detailsList = Array.isArray(detailsListRaw) ? detailsListRaw : (detailsListRaw && typeof detailsListRaw === 'object' ? Object.values(detailsListRaw) : []);
                    const detail = detailsList.find(d=>d.guid===guid);
                    if(!detail) return;
                    const submittedAmountVal = (typeof detail.reimbursed_amount === 'string') ? parseFloat(detail.reimbursed_amount) : detail.reimbursed_amount;
                    const submittedAmountText = (submittedAmountVal !== null && submittedAmountVal !== undefined && !isNaN(Number(submittedAmountVal))) ? 'Rp '+Number(submittedAmountVal).toLocaleString('id-ID') : '-';
                    const rowsHtml = `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><div class="text-xs text-slate-500">Title</div><div class="font-medium">${detail.description||'-'}</div></div>
                            <div><div class="text-xs text-slate-500">Type</div><div class="font-medium">${detail.type_reimburse?.value1||'-'}</div></div>
                            <div><div class="text-xs text-slate-500">Status</div><div class="font-medium">${((detail.status_reimburse_detail?.value1||'Rejected').toLowerCase()==='waiting')?'Partial':(detail.status_reimburse_detail?.value1||'Rejected')}</div></div>
                            <div><div class="text-xs text-slate-500">Project</div><div class="font-medium">${detail.project||'-'}</div></div>
                            <div><div class="text-xs text-slate-500">Amount</div><div class="font-medium">${detail.amount ? 'Rp '+Number(detail.amount).toLocaleString('id-ID') : '-'}</div></div>
                            <div><div class="text-xs text-slate-500">Total Paid Amount</div><div class="font-medium">${submittedAmountText}</div></div>
                            <div><div class="text-xs text-slate-500">Reason</div><div class="font-medium">${detail.reason||'-'}</div></div>
                        </div>`;
                    $('#detail-overview-content').html(rowsHtml);
                    // hide preview table (view mode), show overview section using hideShow style
                    $('#div-view .overflow-auto').closest('.mb-6').addClass('hidden');
                    $('#detail-edit-section').addClass('hidden');
                    $('#detail-overview-section').removeClass('hidden');
                    lucide.createIcons();
                });
            });

            $(document).on('click', '.detail-action-edit', function(e){
                e.preventDefault();
                const guid = $(this).data('guid');
                const guidForFetch = window.currentViewingGuid || window.currentEditingGuid;
                const route = "{{ route('finance-reimbursement-request-view', ['guid' => 'GUID']) }}".replace('GUID', guidForFetch);
                $.get(route, function(res){
                    const rd = res.data || {};
                    const detailsListRaw = rd.details || rd.reimbursement_details || rd.reimburse_details || rd.detail_reimburse || rd.reimburse_detail || rd.detail || [];
                    const detailsList = Array.isArray(detailsListRaw) ? detailsListRaw : (detailsListRaw && typeof detailsListRaw === 'object' ? Object.values(detailsListRaw) : []);
                    const detail = detailsList.find(d=>d.guid===guid);
                    if(!detail) return;

                    // Update display text for read-only fields
                    $('#description_edit_add_display').text(detail.description || '-');
                    $('#type_reimburse_id_edit_add_display').text(detail.type_reimburse?.value1 || '-');
                    $('#project_edit_add_display').text(detail.project || '-');
                    $('#amount_edit_add_display').text(detail.amount ? 'Rp ' + Number(detail.amount).toLocaleString('id-ID') : '-');
                    
                    // Update hidden inputs for form submission
                    $('#description_edit_add').val(detail.description || '');
                    $('#type_reimburse_id_edit_add').val(detail.type_reimburse_id || '');
                    $('#project_edit_add').val(detail.project || '');
                    $('#amount_edit_add').val(detail.amount || '');
                    
                    // Update paid amount field (editable by admin)
                    $('#submitted_amount_edit_add').val(detail.reimbursed_amount || 0);
                    
                    if (access['finance-reimbursement']['is_update'] == 1) {
                        const roleName = '{{ session("role_name") }}';
                        
                        // Only show status and reason fields for admin roles
                        // Hide manual status; status is computed from amounts
                        $('#status_detail_edit_add_container').addClass('hidden');
                        $('#reason_edit_add_container').addClass('hidden');
                        $('#submitted_amount_edit_add_container').removeClass('hidden');
                    }
                    
                    // Mark editing state and adjust UI
                    window.currentEditingDetailGuid = guid;
                    $('#add-detail-temp-edit').text('Save');

                    // Show the detail edit section
                    $('#detail-form-section-edit').removeClass('hidden');
                    $('#table-preview-edit').addClass('hidden');
                    $('#cancelEdit').addClass('hidden');
                    $('#add-detail-edit').addClass('hidden');
                    
                    // Toggle action buttons by role
                    const roleName = '{{ session("role_name") }}';
                    if (roleName === 'User') {
                        $('#buttonEdit').addClass('hidden');
                        $('#draft-reimbursement-edit').addClass('hidden');
                        $('#submit-reimbursement-edit').addClass('hidden');
                    } else {
                        $('#buttonEdit').addClass('hidden');
                        $('#draft-reimbursement-edit').addClass('hidden');
                        $('#submit-reimbursement-edit').addClass('hidden');
                    }

                    // Override save handler for persisted detail edit
                    $('#add-detail-temp-edit').off('click').on('click', function(){
                        const payload = { _method: 'PATCH', _token: $('meta[name="csrf-token"]').attr('content') };
                        const descVal = $('#description_edit_add').val();
                        const typeVal = $('#type_reimburse_id_edit_add').val();
                        const projectVal = $('#project_edit_add').val();
                        const amountVal = $('#amount_edit_add').val();
                        if(descVal !== undefined && descVal !== null && descVal !== ''){ payload.description = descVal; }
                        if(typeVal){ payload.type_reimburse_id = typeVal; }
                        if(projectVal !== undefined && projectVal !== null && projectVal !== ''){ payload.project = projectVal; }
                        if(amountVal !== undefined && amountVal !== null && amountVal !== ''){ payload.amount = amountVal; }
                        
                        if (access['finance-reimbursement']['is_update'] == 1) {
                            const statusVal = $('#status_reimburse_detail_edit_add').val();
                            if(statusVal){ payload.status_reimburse_detail_id = statusVal; }
                            const reasonVal = $('#reason_edit_add').val();
                            if(reasonVal){ payload.reason = reasonVal; }
                            const paidEl = $('#submitted_amount_edit_add');
                            if (paidEl.length) {
                                const paidVal = Number(paidEl.val());
                                if(!isNaN(paidVal) && paidVal >= 0){ payload.reimbursed_amount = paidVal; }
                            }
                        }
                        // Only enforce reason when explicitly setting detail to Rejected
                        if (access['finance-reimbursement']['is_update'] == 1 && payload.status_reimburse_detail_id){
                            const sel = document.getElementById('status_reimburse_detail_edit_add');
                            const selTxt = (sel && sel.options[sel.selectedIndex]?.text || '').trim().toLowerCase();
                            if(selTxt === 'rejected' && !payload.reason){
                                showToast('error','Reason is required when status is rejected');
                                return;
                            }
                        }
                        const editRoute = "{{ route('finance-reimbursement-approval-edit-detail', ['guid' => 'GUID']) }}".replace('GUID', guid);
                        fetch(editRoute, { method:'PATCH', headers:{'X-CSRF-TOKEN': payload._token,'Accept':'application/json','Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams(payload).toString()})
                            .then(async r=>{ if(!r.ok){
                                    const err = await r.json().catch(()=>({message:'Failed'}));
                                    throw new Error(err.message||'bad');
                                }
                                return r.json();
                            })
                            .then(()=>{
                                showToast('success','Detail updated');
                                // Reset form state and UI
                                window.currentEditingDetailGuid = null;
                                $('#add-detail-temp-edit').text('Save');
                                $('#detail-form-section-edit').addClass('hidden');
                                $('#table-preview-edit').removeClass('hidden');
                                $('#cancelEdit').removeClass('hidden');
                                $('#add-detail-edit').removeClass('hidden');
                                
                                // Toggle action buttons by role
                                const roleName = '{{ session("role_name") }}';
                                if (roleName === 'User') {
                                    $('#buttonEdit').addClass('hidden');
                                    $('#draft-reimbursement-edit').removeClass('hidden');
                                    $('#submit-reimbursement-edit').removeClass('hidden');
                                } else {
                                    $('#buttonEdit').removeClass('hidden');
                                    $('#draft-reimbursement-edit').addClass('hidden');
                                    $('#submit-reimbursement-edit').addClass('hidden');
                                }
                                // Refresh data
                                if(window.currentEditingGuid){ window.editData(window.currentEditingGuid); } else { viewData(window.currentViewingGuid); }
                            })
                            .catch((e)=>{ showToast('error', e.message || 'Failed to update detail'); });
                    });
                });
            });

            // Save as draft button handler
            $(document).on('click', '#save-reimbursement', function(e){
                const form = document.getElementById('formAdd');
                if(form){
                    e.preventDefault();
                    // If inline add-detail is open in Add context, auto-commit it to tempDetails before submit
                    const inlineOpen = !$('#detail-form-section').hasClass('hidden') && window.addDetailContext === 'add';
                    if(inlineOpen){
                        const desc = $('#description').val();
                        const typeId = $('#type_reimburse_id').val();
                        const typeName = $('#type_reimburse_id option:selected').text();
                        const project = $('#project').val();
                        const amount = Number($('#amount').val())||0;
                        if(typeId && amount){
                            // push into tempDetails used by Add context
                            if(typeof tempDetails !== 'undefined'){
                                tempDetails.push({description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount});
                                renderTempDetails();
                                $('#detail-form-section').addClass('hidden');
                            }
                        }
                    }
                    // Ensure latest temp details are flushed into hidden inputs before programmatic submit
                    if (typeof refreshDetailsHiddenInputs === 'function') {
                        refreshDetailsHiddenInputs();
                    }
                    const intent = document.createElement('input');
                    intent.type = 'hidden'; intent.name = 'status_action'; intent.value = 'draft';
                    form.appendChild(intent);
                    form.submit();
                    return;
                }
            });

            // Submit reimburse: when clicked, attempt to submit current reimburse guid if on view/edit; else submit after create
            // Submit should post form with a submit intent
            $(document).on('click', '#submit-reimbursement', function(e){
                const form = document.getElementById('formAdd');
                if(form){
                    e.preventDefault();
                    // If inline add-detail is open in Add context, auto-commit it to tempDetails before submit
                    const inlineOpen = !$('#detail-form-section').hasClass('hidden') && window.addDetailContext === 'add';
                    if(inlineOpen){
                        const desc = $('#description').val();
                        const typeId = $('#type_reimburse_id').val();
                        const typeName = $('#type_reimburse_id option:selected').text();
                        const project = $('#project').val();
                        const amount = Number($('#amount').val())||0;
                        if(typeId && amount){
                            // push into tempDetails used by Add context
                            if(typeof tempDetails !== 'undefined'){
                                tempDetails.push({description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount});
                                renderTempDetails();
                                $('#detail-form-section').addClass('hidden');
                            }
                        }
                    }
                    // Ensure latest temp details are flushed into hidden inputs before programmatic submit
                    if (typeof refreshDetailsHiddenInputs === 'function') {
                        refreshDetailsHiddenInputs();
                    }
                    const intent = document.createElement('input');
                    intent.type = 'hidden'; intent.name = 'status_action'; intent.value = 'submit';
                    form.appendChild(intent);
                    form.submit();
                    return;
                }
                // If in edit context and inline add-detail form is open, auto-save it to temp before submit
                if(window.currentEditingGuid){
                    const openInline = !$('#detail-form-section').hasClass('hidden') && window.addDetailContext === 'edit';
                    if(openInline){
                        const desc = $('#description').val();
                        const typeId = $('#type_reimburse_id').val();
                        const typeName = $('#type_reimburse_id option:selected').text();
                        const project = $('#project').val();
                        const amount = Number($('#amount').val())||0;
                        if(typeId && amount){
                            window.tempDetailsEdit = window.tempDetailsEdit || [];
                            window.tempDetailsEdit.push({description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount});
                            renderTempDetailsEdit();
                            $('#detail-form-section').addClass('hidden');
                        }
                    }
                    // Ensure hidden inputs reflect the latest temp details
                    if (typeof refreshEditHiddenInputsAndTotal === 'function') { refreshEditHiddenInputsAndTotal(); }
                }
                if(window.currentViewingGuid){
                    // Use the consolidated update approach
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = "{{ route('finance-reimbursement-request-edit-data', ['guid' => 'GUID']) }}".replace('GUID', window.currentViewingGuid);
                    
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = $('meta[name="csrf-token"]').attr('content');
                    form.appendChild(csrfToken);
                    
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'PUT';
                    form.appendChild(methodField);
                    
                    const statusAction = document.createElement('input');
                    statusAction.type = 'hidden';
                    statusAction.name = 'status_action';
                    statusAction.value = 'submit';
                    form.appendChild(statusAction);

                    // remaining code unchanged
                    const persisted = Array.isArray(window.persistedDetailsEdit) ? window.persistedDetailsEdit : [];
                    const temps = Array.isArray(window.tempDetailsEdit) ? window.tempDetailsEdit : [];
                    const merged = [];
                    persisted.forEach(function(d){
                        merged.push({
                            description: d.description || '',
                            type_reimburse_id: d.type_reimburse_id || '',
                            project: d.project || '',
                            amount: d.amount || 0,
                            reimbursed_amount: d.reimbursed_amount || 0,
                            is_new: false,
                            guid: d.guid || null
                        });
                    });
                    temps.forEach(function(d){
                        merged.push({
                            description: d.description || '',
                            type_reimburse_id: d.type_reimburse_id || '',
                            project: d.project || '',
                            amount: d.amount || 0,
                            reimbursed_amount: d.reimbursed_amount || 0,
                            is_new: true,
                            guid: null
                        });
                    });
                    let totalAmount = 0;
                    merged.forEach(function(d, i){
                        totalAmount += Number(d.amount||0);
                        const fields = [
                            {name:`details[${i}][description]`, value:d.description||''},
                            {name:`details[${i}][type_reimburse_id]`, value:d.type_reimburse_id||''},
                            {name:`details[${i}][project]`, value:d.project||''},
                            {name:`details[${i}][amount]`, value:d.amount||0},
                            {name:`details[${i}][reimbursed_amount]`, value:d.reimbursed_amount||0},
                            {name:`details[${i}][is_new]`, value:d.is_new ? '1' : ''}
                        ];
                        if(!d.is_new && d.guid){ fields.push({name:`details[${i}][guid]`, value:d.guid}); }
                        fields.forEach(function(f){
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = f.name;
                            input.value = f.value;
                            form.appendChild(input);
                        });
                    });

                    const viewData = window.currentViewingData || {};
                    const titleEdit = document.createElement('input');
                    titleEdit.type = 'hidden';
                    titleEdit.name = 'title_edit';
                    titleEdit.value = (viewData.title || '').toString();
                    form.appendChild(titleEdit);

                    const categoryEdit = document.createElement('input');
                    categoryEdit.type = 'hidden';
                    categoryEdit.name = 'category_reimburse_id_edit';
                    categoryEdit.value = (viewData.category_reimburse_id || viewData.category_reimburse?.id || '').toString();
                    form.appendChild(categoryEdit);

                    const totalAmountEdit = document.createElement('input');
                    totalAmountEdit.type = 'hidden';
                    totalAmountEdit.name = 'total_amount_edit';
                    totalAmountEdit.value = String(totalAmount || viewData.total_amount || 0);
                    form.appendChild(totalAmountEdit);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });

            // Submit from edit form for non-admins: ensure detail temp saved, flush hidden inputs, set submit intent, submit form
            $(document).on('click', '#submit-reimbursement-edit', function(){
                if(window.currentEditingGuid){
                    // If inline add-detail is open in Edit context, auto-save it to temp before submit
                    const openInline = !$('#detail-form-section').hasClass('hidden') && window.addDetailContext === 'edit';
                    if(openInline){
                        const desc = $('#description').val();
                        const typeId = $('#type_reimburse_id').val();
                        const typeName = $('#type_reimburse_id option:selected').text();
                        const project = $('#project').val();
                        const amount = Number($('#amount').val())||0;
                        if(typeId && amount){
                            window.tempDetailsEdit = window.tempDetailsEdit || [];
                            window.tempDetailsEdit.push({description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount});
                            renderTempDetailsEdit();
                            $('#detail-form-section').addClass('hidden');
                        }
                    }
                    // Ensure hidden inputs reflect the latest temp details
                    if (typeof refreshEditHiddenInputsAndTotal === 'function') { refreshEditHiddenInputsAndTotal(); }

                    const form = document.getElementById('formEdit');
                    if(form){
                        let statusAction = document.getElementById('status_action_edit');
                        if(!statusAction){
                            statusAction = document.createElement('input');
                            statusAction.type = 'hidden';
                            statusAction.name = 'status_action';
                            statusAction.id = 'status_action_edit';
                            statusAction.value = 'submit';
                            form.appendChild(statusAction);
                        } else {
                            statusAction.value = 'submit';
                        }
                        // Ensure action points to PUT edit route before native submit
                        if (typeof ensureEditAction === 'function') { ensureEditAction(); }
                        form.submit();
                    }
                }
            });

            // Draft from edit form for non-admins
            $(document).on('click', '#draft-reimbursement-edit', function(){
                if(window.currentEditingGuid){
                    // Ensure hidden inputs are up-to-date before submitting
                    refreshEditHiddenInputsAndTotal();
                    
                    // Submit the form as draft
                    const form = document.getElementById('formEdit');
                    if(form){
                        // Add status action to form
                        let statusAction = document.getElementById('status_action_edit');
                        if(!statusAction){
                            statusAction = document.createElement('input');
                            statusAction.type = 'hidden';
                            statusAction.name = 'status_action';
                            statusAction.id = 'status_action_edit';
                            statusAction.value = 'draft';
                            form.appendChild(statusAction);
                        } else {
                            statusAction.value = 'draft';
                        }
                        
                        // Ensure action points to PUT edit route before native submit
                        if (typeof ensureEditAction === 'function') { ensureEditAction(); }
                        // Submit form
                        form.submit();
                    }
                }
            });


            $(document).on('submit', '#formAdd', function(){
                // If inline add-detail is open in Add context, auto-commit it to tempDetails before submit
                const inlineOpen = !$('#detail-form-section').hasClass('hidden') && window.addDetailContext === 'add';
                if(inlineOpen){
                    const desc = $('#description').val();
                    const typeId = $('#type_reimburse_id').val();
                    const typeName = $('#type_reimburse_id option:selected').text();
                    const project = $('#project').val();
                    const amount = Number($('#amount').val())||0;
                    if(typeId && amount){
                        if(typeof tempDetails !== 'undefined'){
                            tempDetails.push({description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount});
                            renderTempDetails();
                            $('#detail-form-section').addClass('hidden');
                        }
                    }
                }
                if (typeof refreshDetailsHiddenInputs === 'function') {
                    refreshDetailsHiddenInputs();
                }
            });

            // Cancel uses shared handler via data-action-class="cancel"
            $(document).on('click', '#cancelAdd', function(){
                $('[data-action-class="cancel"]').first().trigger('click');
            });

            // Cancel edit detail (inline) -> back to overview section
            $(document).on('click', '#btn-cancel-edit-detail', function(){
                $('#detail-form-section-edit').addClass('hidden');
                $('#detail-overview-section').addClass('hidden');
                $('#table-preview-edit').removeClass('hidden');
                $('#div-view .mb-6').removeClass('hidden');
            });

            $(document).on('click', '#btn-close-overview', function(){
                $('#detail-overview-section').addClass('hidden');
                $('#div-view .mb-6').removeClass('hidden');
            });

            // Add Detail in Edit handled earlier (single handler)

            // Ensure edit form posts to correct PUT route and render existing details
            window.editData = function(guid){
                var route = "{{ route('finance-reimbursement-request-view', ['guid' => 'GUID']) }}".replace('GUID', guid);
                $.ajax({ url: route, method: 'GET', success: function(response){
                    if(response.data){
                        const d = response.data;
                        // set action explicitly to PUT edit route
                        var putRoute = "{{ route('finance-reimbursement-request-edit-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                        $('#formEdit').attr('action', putRoute).attr('method','POST');
                        window.currentEditingGuid = guid;
                        
                        // Update hidden inputs for form submission
                        $('#title_edit').val(d.title || '');
                        $('#total_amount_edit').val(d.total_amount || 0);
                        $('#category_reimburse_id_edit').val(d.category_reimburse_id || '');
                        
                        // Update display text for read-only fields
                        $('#title_edit_display').text(d.title || '-');
                        $('#total_amount_edit_display').text(d.total_amount ? 'Rp ' + Number(d.total_amount).toLocaleString('id-ID') : '-');
                        $('#category_edit_display').text(d.category_reimburse?.value1 || '-');
                        $('#status_edit_display').text(d.status_reimburse?.value1 || '-');
                        $('#employee_edit_display').text(d.user?.name || d.employee?.name || '-');
                        $('#date_edit_display').text(d.created_at ? (new Date(d.created_at)).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' }) : '-');
                        
                        // Update total paid amount field (editable by admin)
                        $('#total_paid_amount_edit').val(d.total_paid_amount || 0);
                        
                        // Store current reimbursement data for later UI logic
                        window.currentReimbursementData = d;
                        window.persistedDetailsEdit = (d.details||d.reimbursement_details||d.reimburse_details||d.detail_reimburse||d.reimburse_detail||d.detail||[]);
                        window.tempDetailsEdit = [];
                        renderTempDetailsEdit();
                        // Ensure hidden inputs are initialized with existing data
                        refreshEditHiddenInputsAndTotal();
                        // Ensure any inline detail forms are closed when (re-)opening edit view
                        $('#detail-form-section').addClass('hidden');
                        $('#detail-form-section-edit').addClass('hidden');
                        $('#btn-add-detail').removeClass('hidden');

                        // Ensure the edit panel is shown
                        hideShowCard('Edit Data', 'edit');
                    }
                }});
            }

            function ensureEditAction(){
                if(window.currentEditingGuid){
                    var putRoute = "{{ route('finance-reimbursement-request-edit-data', ['guid' => 'GUID']) }}".replace('GUID', window.currentEditingGuid);
                    $('#formEdit').attr('action', putRoute).attr('method','POST');
                }
            }

            // Ensure action is correct at submit time, but prevent default redirect; we'll handle via AJAX
            $(document).on('submit', '#formEdit', function(e){
                e.preventDefault();
                ensureEditAction();
                refreshEditHiddenInputsAndTotal();
                if(window.currentEditingGuid){
                    saveEditAndApprove(window.currentEditingGuid);
                }
            });

            // Fix button Save functionality - save via AJAX then approve, stay on approval page
            $(document).on('click', '#buttonEdit', function(e){
                e.preventDefault();
                ensureEditAction();
                refreshEditHiddenInputsAndTotal();
                if(window.currentEditingGuid){
                    saveEditAndApprove(window.currentEditingGuid);
                }
            });

            // Helper: AJAX update reimbursement then call approve; refresh UI without redirecting to Request page
            function saveEditAndApprove(guid){
                const form = document.getElementById('formEdit');
                if(!form) return;
                // Build form data
                const fd = new FormData(form);
                // Ensure status is at least submitted before approve
                fd.set('status_action', 'submit');
                fd.set('_method', 'PUT');

                const putUrl = $('#formEdit').attr('action');
                const csrf = $('meta[name="csrf-token"]').attr('content');

                // Disable button and show loading with consistent styling
                $('#buttonEdit')
                    .prop('disabled', true)
                    .removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600')
                    .addClass('bg-custom-400 border-custom-400');
                $('#loadingUpdate').removeClass('hidden');

                fetch(putUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf }, body: fd })
                    .then(async r=>{ if(!r.ok){ const t = await r.text(); throw new Error(t||'Failed to save'); } return r; })
                    .then(()=>{
                        // Now call approve to set Finish
                        const approveUrl = "{{ route('finance-reimbursement-approval-approve', ['guid' => 'GUID']) }}".replace('GUID', guid);
                        return fetch(approveUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf } });
                    })
                    .then(async r=>{ if(!r.ok){ const t = await r.text(); throw new Error(t||'Failed to approve'); } return r; })
                    .then(()=>{
                        // Non-popup success notice
                        showToast('success', 'Data updated successfully.');
                        // Return to dashboard view (not staying in edit)
                        $('[data-action-class="cancel"]').first().trigger('click');
                        // Clean URL params if any
                        if (window.history && window.history.replaceState) {
                            window.history.replaceState(null, '', window.location.pathname);
                        }
                        // Refresh table
                        if ($.fn.DataTable.isDataTable('#basic_tables')) { $('#basic_tables').DataTable().ajax.reload(null, false); }
                        // Reset edit state
                        window.currentEditingGuid = null;
                        window.currentReimbursementData = null;
                    })
                    .catch(err=>{
                        showToast('error', (err && err.message) ? err.message : 'Failed to update data.');
                    })
                    .finally(()=>{
                        $('#buttonEdit')
                            .prop('disabled', false)
                            .removeClass('bg-custom-400 border-custom-400')
                            .addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');
                        $('#loadingUpdate').addClass('hidden');
                    });
            }

            $(document).on('click', '.detail-action-delete', function(e){
                e.preventDefault();
                const guid = $(this).data('guid');
                const delRoute = "{{ route('finance-reimbursement-approval-edit-detail', ['guid' => 'GUID']) }}".replace('GUID', guid);
                
                // Use the new consistent SweetAlert function
                swalDeleteDetail(delRoute, function() {
                    // Success callback: refresh the current view
                    if(window.currentEditingGuid){ 
                        window.editData(window.currentEditingGuid); 
                    } else { 
                        viewData(window.currentViewingGuid); 
                    }
                });
            });

            // removed unused renderEditOverviewDetails

            // No manual reimbursement status changes; status is automatic

            // Function to handle detail status changes - only for editing existing details
            // (removed unused initializeDetailStatusHandler)

            // Initialize detail status handler when form is shown
            $(document).on('click', '#add-detail-edit', function(){
                window.addDetailContext = 'edit';
                // Reset editing state
                window.editingTempDetailIndex = null;
                $('#add-detail-temp-edit').text('Save');
                
                // Show dedicated edit add form section
                $('#detail-form-section-edit').removeClass('hidden');
                // hide preview table and main edit buttons to focus on detail add
                $('#table-preview-edit').addClass('hidden');
                $('#cancelEdit').addClass('hidden');
                $('#add-detail-edit').addClass('hidden');
                
                // Get role name and current reimbursement status
                const roleName = '{{ session("role_name") }}';
                const currentStatus = window.currentReimbursementData?.status_reimburse?.value1?.toLowerCase() || '';
                const isDraft = currentStatus === 'draft';
                
                if (access['finance-reimbursement']['is_update'] == 1) {
                    // Hide all main form buttons when add detail form is open
                    $('#buttonEdit').addClass('hidden');
                    $('#submit-reimbursement-edit').addClass('hidden');
                    $('#draft-reimbursement-edit').addClass('hidden');
                } else {
                    $('#submit-reimbursement-edit').addClass('hidden');
                    $('#draft-reimbursement-edit').addClass('hidden');
                }
                $('#description_edit_add').val('');
                $('#project_edit_add').val('');
                $('#amount_edit_add').val('');
                $('#submitted_amount_edit_add').val('');
                renderChoices('type_reimburse_id_edit_add', 'Select Type', true, null);
                if (access['finance-reimbursement']['is_update'] == 1) {
                    // For adding new details, no manual status; status is automatic
                    // Hide Paid Amount for adding new details (always 0 on create)
                    $('#submitted_amount_edit_add_container').addClass('hidden');
                    $('#status_detail_edit_add_container').addClass('hidden');
                    $('#reason_edit_add_container').addClass('hidden');
                    
                    // Check reimbursement status and adjust UI accordingly
                    const reimburseStatusSel = document.getElementById('status_reimburse_id_edit');
                    const reimburseStatusTxt = (reimburseStatusSel && reimburseStatusSel.options[reimburseStatusSel.selectedIndex]?.text || '').trim().toLowerCase();

                    if(reimburseStatusTxt === 'rejected') {
                        // If reimbursement is rejected, new details will automatically be rejected
                        // No additional fields needed
                    } else {
                        // For non-rejected status, new details will get appropriate status from backend
                        // No additional fields needed
                    }
                }

            });

            // Close any open inline detail forms when switching main views
            $(document).on('click', '#btnAddData', function(){
                $('#detail-form-section').addClass('hidden');
                $('#detail-form-section-edit').addClass('hidden');
                $('#btn-add-detail').removeClass('hidden');
                $('#add-detail-edit').removeClass('hidden');
                $('#table-preview').addClass('hidden');
                $('#table-preview-edit').removeClass('hidden');
            });
            $(document).on('click', '#cancelAdd, #buttonEdit, #cancelEdit', function(){
                $('#detail-form-section').addClass('hidden');
                $('#detail-form-section-edit').addClass('hidden');
                $('#btn-add-detail').removeClass('hidden');
                $('#add-detail-edit').removeClass('hidden');
            });

            // Handler for modal edit detail status change
            $(document).on('change', '#edit_detail_status', function() {
                const selectedText = $(this).find('option:selected').text().trim().toLowerCase();
                const reasonContainer = $('#edit_detail_reason_container');
                const submittedAmountContainer = $('#edit_detail_submitted_amount_container');
                
                // Paid Amount always visible
                submittedAmountContainer.removeClass('hidden');
                
                if (selectedText === 'rejected') {
                    reasonContainer.removeClass('hidden');
                    $('#edit_detail_reason').focus();
                } else {
                    reasonContainer.addClass('hidden');
                    $('#edit_detail_reason').val('');
                }
            });

            // Submit handler for edit-detail form to persist latest values
            $(document).on('submit', '#edit-detail-form', function(e){
                e.preventDefault();
                const guid = window.currentEditingDetailGuid;
                if(!guid){ showToast('error','No detail selected'); return; }
                const payload = {
                    description: $('#edit_detail_description').val(),
                    type_reimburse_id: $('#edit_detail_type').val(),
                    project: $('#edit_detail_project').val(),
                    amount: $('#edit_detail_amount').val(),
                    _method: 'PATCH',
                    _token: $('meta[name="csrf-token"]').attr('content')
                };
                const statusId = $('#edit_detail_status').val();
                if(statusId){ payload.status_reimburse_detail_id = statusId; }
                const reason = $('#edit_detail_reason').val();
                if(reason){ payload.reason = reason; }
                const paidVal = Number($('#edit_detail_submitted_amount').val()||0);
                const amountVal = Number($('#edit_detail_amount').val()||0);
                
                // Validate paid amount doesn't exceed original amount
                if(paidVal > amountVal) {
                    showToast('error', 'Paid amount cannot exceed the original amount.');
                    return;
                }
                
                if(!isNaN(paidVal) && paidVal >= 0){ payload.reimbursed_amount = paidVal; }
                const editRoute = "{{ route('finance-reimbursement-approval-edit-detail', ['guid' => 'GUID']) }}".replace('GUID', guid);
                fetch(editRoute, { method:'PATCH', headers:{'X-CSRF-TOKEN': payload._token,'Accept':'application/json','Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams(payload).toString()})
                    .then(async r=>{ if(!r.ok){ const err = await r.json().catch(()=>({message:'Failed'})); throw new Error(err.message||'Failed'); } return r.json(); })
                    .then(()=>{
                        showToast('success','Detail updated');
                        $('#detail-edit-section').addClass('hidden');
                        $('#detail-overview-section').addClass('hidden');
                        if(window.currentEditingGuid){ window.editData(window.currentEditingGuid); } else if(window.currentViewingGuid){ window.viewData(window.currentViewingGuid); }
                    })
                    .catch(e=>{ showToast('error', e.message || 'Failed to update detail'); });
            });

            // expose
            window.openDrawerAdd = openDrawerAdd;
            window.initialDataTable = initialDataTable;
            window.viewData = viewData;
            window.openModalFilter = function(){
                renderChoices('category_filter', 'Select Category', true, $('#category_filter').val());
                renderChoices('status_filter', 'Select Status', true, $('#status_filter').val());
                toggleElementState('filterModal', true, 0);
            }
        });
    </script>
    @endpush
</x-app-layout>