<x-app-layout>
    @section('title', 'Reimbursement')
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @push('page-css')
    <style>
        .form-input { padding-left: 15px; }
        .choices__list { padding-left: 0; }
        .choices { margin-bottom: 0 !important; }
        table.dataTable thead th { height: auto !important; padding-top: 0.60rem; padding-bottom: 0.60rem; white-space: normal; }
        .temp-details-table, #reimbursement-details-view { min-width: 800px; }
        .table-container { max-width: 100%; overflow-x: auto; }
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
                                <button id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-lg w-full">
                        <div class="card-body w-full rounded-lg">
                            <div class="flex space-x-2">
                                <div id="listFilterBtnWrapper"></div>
                            </div>
                            <div class="overflow-auto">
                                <table id="basic_tables" class="table-data w-full display hover group">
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
                            <div id="div-dashboard" class="{{ request()->has('add') ? 'hidden' : 'flex flex-col h-full' }}">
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
                            <div id="div-add" class="hidden">
                                <form id="formAdd" class="flex flex-col h-full" action="{{ route('finance-reimbursement-request-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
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
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md bg-slate-100 dark:bg-zink-600">Rp</span>
                                                    <input value="{{ old('total_amount') }}" id="total_amount" type="text" name="total_amount" class="ltr:rounded-l-none rtl:rounded-r-none form-input mb-1 bg-slate-100 cursor-not-allowed {{ $errors->has('total_amount') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500' }} dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Auto-calculated from details" readonly>
                                                </div>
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
                                                        <button type="button" id="btn-add-detail-initial" class="flex items-center gap-1 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600">
                                                            <i data-lucide="plus" class="w-4 h-4"></i>Add
                                                        </button>
                                                    </div>
                                                    
                                                    <!-- Add Detail Reimbursement Section (container only, no card wrapper) -->
                                                    <div class="hidden" id="add-detail-card">
                                                        <!-- Container for multiple detail forms -->
                                                        <div id="detail-forms-container" class="space-y-4">
                                                            <!-- Forms will be dynamically added here -->
                                                        </div>
                                                        
                                                        <!-- Action Buttons -->
                                                        <div class="mt-4">
                                                            <div class="flex justify-start items-center mb-3">
                                                                <button type="button" id="btn-add-detail" class="hidden flex items-center justify-center gap-1 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600">
                                                                    <i data-lucide="plus" class="w-4 h-4"></i>Add
                                                                </button>
                                                            </div>
                                                            <div class="flex justify-end items-center gap-2">
                                                                <button type="button" id="btn-cancel-detail-form" class="hidden text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
                                                                    Cancel
                                                                </button>
                                                                <button type="button" id="add-detail-temp" class="hidden flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                                    Save
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    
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
                                                            <table class="min-w-[800px] w-full temp-details-table whitespace-nowrap">
                                                                <thead class="bg-slate-50 dark:bg-zink-600">
                                                                <tr>
                                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Title</th>
                                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Type</th>
                                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Project</th>
                                                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Amount</th>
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
                                        
                                        <!-- Dropdown for Draft and Submit -->
                                        <div class="relative">
                                            <button type="button" class="text-white dropdown-toggle-action btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" id="dropdownMenuButtonAdd" onclick="toggleDropdown('add')">
                                                Save
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" class="lucide lucide-chevron-down inline-block size-4 ltr:ml-1 rtl:mr-1"><path d="m6 9 6 6 6-6"></path></svg>
                                            </button>

                                            <ul class="absolute z-50 py-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu-action min-w-max dark:bg-zink-600" aria-labelledby="dropdownMenuButtonAdd" style="top: 100%; left: 0; display: none; position: absolute !important; z-index: 9999 !important;">
                                                
                                                <!-- Draft -->
                                                <li>
                                                    <button id="save-reimbursement" type="button"
                                                        class="w-full flex items-center gap-2 px-4 py-2 text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                            <div id="loadingAdd" class="hidden">
                                                            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                            Draft
                                        </button>
                                                </li>

                                                <!-- Submit -->
                                                <li>
                                                    <button id="submit-reimbursement" type="button"
                                                        class="w-full flex items-center gap-2 px-4 py-2 text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                        <div id="loadingSubmit" class="hidden">
                                                            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                        </div>
                                                        Submit
                                                    </button>
                                                </li>

                                            </ul>
                                        </div>
                                        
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
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="title_edit" class="inline-block mb-2 text-base font-medium text-slate-700 dark:text-zink-100">Title <span class="text-red-400">*</span></label>
                                                <input value="{{ old('title_edit') }}" id="title_edit" type="text" name="title_edit" class="form-input mb-1 {{ $errors->has('title_edit') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500' }} dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                                @error('title_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="category_reimburse_id_edit" class="inline-block mb-2 text-base font-medium text-slate-700 dark:text-zink-100">Category <span class="text-red-400">*</span></label>
                                                <select value="{{ old('category_reimburse_id_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_reimburse_id_edit" id="category_reimburse_id_edit">
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('category_reimburse_id_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        @if($access['finance-reimbursement']['is_update'] == 1)
                                        <!-- Remove manual status edit: status is auto-controlled by actions/role -->
                                        @endif
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="total_amount_edit" class="inline-block mb-2 text-base font-medium text-slate-700 dark:text-zink-100">Total Amount <span class="text-red-400">*</span></label>
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                    <input value="{{ old('total_amount_edit') }}" id="total_amount_edit" type="text" name="total_amount_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input mb-1 {{ $errors->has('total_amount_edit') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500' }} dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                </div>
                                                @error('total_amount_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <!-- Removed Total Paid Amount field from edit form as requested -->
                                        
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
                                                    @if($access['finance-reimbursement']['is_update'] == 1)
                                                    <button type="button" id="add-detail-edit" class="flex items-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600"><i class="align-bottom ri-add-line"></i>Add</button>
                                                    <script>
                                                    // Ensure main edit actions are hidden when detail form is visible
                                                    $(document).on('click', '#add-detail-edit', function(){
                                                        // Block add when status is not Draft
                                                        const currentStatus = (window.currentReimbursementData?.status_reimburse?.value1||'').toLowerCase();
                                                        if(currentStatus !== 'draft'){
                                                            showToast('error', 'Tidak dapat menambah detail ketika status bukan Draft');
                                                            return;
                                                        }
                                                        $('#add-detail-edit').addClass('hidden');
                                                        $('#cancelEdit').addClass('hidden');
                                                        $('#buttonEdit').addClass('hidden');
                                                        $('#draft-reimbursement-edit').addClass('hidden');
                                                        $('#submit-reimbursement-edit').addClass('hidden');
                                                        $('#dropdownMenuButtonEdit').addClass('hidden');
                                                    });
                                                    // Event handler for cancel detail is handled in main script section
                                                    // Restore main actions when save detail inside edit (only after successful save)
                                                    $(document).on('click', '#add-detail-temp-edit', function(){
                                                        // This will be handled in the save success callback
                                                        // Don't restore buttons here to prevent premature restoration
                                                    });
                                                    </script>
                                                    @endif
                                                </div>
                                            </div>
                                                <!-- Inline Add Detail Form within Edit section -->
                                                <div id="detail-form-section-edit" class="hidden border border-slate-200 dark:border-zink-500 rounded-md p-4 mt-4">
                                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                                        <!-- Row 1: Title and Project -->
                                                        <div class="space-y-2">
                                                            <label for="description_edit_add" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Title <span class="text-red-400">*</span></label>
                                                            <input type="text" id="description_edit_add" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Input Title">
                                                        </div>
                                                        <div class="space-y-2">
                                                            <label for="project_edit_add" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Project</label>
                                                            <input type="text" id="project_edit_add" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Input Project">
                                                        </div>
                                                        <!-- Row 2: Type and Amount -->
                                                        <div class="space-y-2">
                                                            <label for="type_reimburse_id_edit_add" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Type <span class="text-red-400">*</span></label>
                                                            <select name="type_reimburse_id_edit_add" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" id="type_reimburse_id_edit_add">
                                                                <option value="">Select Type</option>
                                                                @foreach($types as $item)
                                                                <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="space-y-2">
                                                            <label for="amount_edit_add" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Amount <span class="text-red-400">*</span></label>
                                                            <div class="flex items-center">
                                                                <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                                <input type="text" id="amount_edit_add" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="00.00" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Additional fields (if needed) -->
                                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2" id="edit_add_additional_fields" style="display: none;">
                                                        @if($access['finance-reimbursement']['is_update'] == 1 && session('role_name') !== 'User')
                                                        <div class="space-y-2 hidden" id="submitted_amount_edit_add_container">
                                                            <label for="submitted_amount_edit_add" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Paid Amount</label>
                                                            <div class="flex items-center">
                                                                <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                                <input type="text" id="submitted_amount_edit_add" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder-text-zink-200" placeholder="00.00">
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <!-- Field status dan reason untuk editing existing details - hanya untuk admin -->
                                                        @if($access['finance-reimbursement']['is_update'] == 1 && session('role_name') !== 'User')
                                                        <div class="space-y-2 hidden md:col-span-2" id="status_detail_edit_add_container">
                                                            <label for="status_reimburse_detail_edit_add" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Status <span class="text-red-400">*</span></label>
                                                            <select id="status_reimburse_detail_edit_add" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                                                                <option value="">Select Status</option>
                                                                @foreach($detailStatuses as $status)
                                                                @if(in_array(strtolower($status->value1), ['waiting','approved','rejected']))
                                                                <option value="{{ $status->id }}" {{ strtolower($status->value1) === 'waiting' ? 'selected' : '' }}>{{ $status->value1 }}</option>
                                                                @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="space-y-2 hidden md:col-span-2" id="reason_edit_add_container">
                                                            <label for="reason_edit_add" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Reason <span class="text-red-400">*</span></label>
                                                            <textarea id="reason_edit_add" rows="3" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Enter reason for rejection"></textarea>
                                                        </div>
                                                        @endif
                                                        
                                                    </div>
                                                    <!-- Action Buttons -->
                                                    <div class="mt-4">
                                                        <div class="flex justify-start items-center mb-3">
                                                            <!-- Add button placeholder for consistency -->
                                                        </div>
                                                        <div class="flex justify-end items-center gap-2">
                                                            <button type="button" id="btn-cancel-detail-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/20">Cancel</button>
                                                            <button type="button" id="add-detail-temp-edit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Save</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Preview table for edit -->
                                                <div id="table-preview-edit" class="hidden">
                                                    <div class="overflow-x-auto table-container max-w-full" style="overflow-x:auto; -webkit-overflow-scrolling: touch;">
                                                        <table class="min-w-[800px] w-full temp-details-table whitespace-nowrap">
                                                            <thead class="bg-slate-50 dark:bg-zink-600">
                                                                <tr>
                                                                    <th class="px-4 py-2 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Title</th>
                                                                    <th class="px-4 py-2 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Type</th>
                                                                    <th class="px-4 py-2 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Project</th>
                                                                    <th class="px-4 py-2 text-right text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Amount</th>
                                                                    <th class="px-4 py-2 text-center text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="temp-details-tbody-edit" class="bg-white dark:bg-zink-700 divide-y divide-slate-200 dark:divide-zink-500">
                                                                <!-- Details will be rendered here -->
                                                            </tbody>
                                                            <tfoot id="temp-details-tfoot-edit" class="bg-slate-50 dark:bg-zink-600">
                                                                <!-- Totals rendered by JS -->
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelEdit" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/20">Cancel</button>
                                        <div class="relative">
                                            <button type="button" class="text-white dropdown-toggle-action btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" id="dropdownMenuButtonEdit" onclick="toggleDropdown('edit')">
                                                Save
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" class="lucide lucide-chevron-down inline-block size-4 ltr:ml-1 rtl:mr-1"><path d="m6 9 6 6 6-6"></path></svg>
                                            </button>

                                            <ul class="absolute z-50 py-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu-action min-w-max dark:bg-zink-600" aria-labelledby="dropdownMenuButtonEdit" style="top: 100%; left: 0; display: none; position: absolute !important; z-index: 9999 !important;">
                                                <li>
                                                    <button id="draft-reimbursement-edit" type="button"
                                                        class="w-full flex items-center gap-2 px-4 py-2 text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                        <div id="loadingDraftEdit" class="hidden">
                                                            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                        </div>
                                                        Draft
                                                    </button>
                                                </li>
                                                <li>
                                                    <button id="submit-reimbursement-edit" type="button"
                                                        class="w-full flex items-center gap-2 px-4 py-2 text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                        <div id="loadingSubmitEdit" class="hidden">
                                                            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                        </div>
                                                        Submit
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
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
                                            <table class="min-w-[800px] w-full temp-details-table whitespace-nowrap">
                                                <thead class="bg-slate-50 dark:bg-zink-600">
                                                <tr>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Title</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Type</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Project</th>
                                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Amount</th>
                                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Paid Amount</th>
                                                    <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Reason</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Created By</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Created At</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Updated By</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Updated At</th>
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
                                    <div class="card border border-slate-200 dark:border-zink-500">
                                        <div class="card-body p-4">
                                            <form id="edit-detail-form" class="space-y-4">
                                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                                    <!-- Row 1: Title and Project -->
                                                    <div class="space-y-2">
                                                        <label for="edit_detail_description" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Title <span class="text-red-400">*</span></label>
                                                        <input type="text" id="edit_detail_description" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Input Title">
                                                    </div>
                                                    <div class="space-y-2">
                                                        <label for="edit_detail_project" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Project</label>
                                                        <input type="text" id="edit_detail_project" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Input Project">
                                                    </div>
                                                    <!-- Row 2: Type and Amount -->
                                                    <div class="space-y-2">
                                                        <label for="edit_detail_type" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Type <span class="text-red-400">*</span></label>
                                                        <select id="edit_detail_type" class="w-full form-input border-slate-200 dark:border-zink-500 choices__input focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800">
                                                            @foreach($types as $item)
                                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="space-y-2">
                                                        <label for="edit_detail_amount" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Amount <span class="text-red-400">*</span></label>
                                                        <div class="flex items-center">
                                                            <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                            <input type="text" id="edit_detail_amount" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="00.00" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Additional fields (if needed) -->
                                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2" id="edit_detail_additional_fields" style="display: none;">
                                                    <div class="space-y-2" id="edit_detail_submitted_amount_container">
                                                        <label for="edit_detail_submitted_amount" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Paid Amount <span class="text-red-400">*</span></label>
                                                        <div class="flex items-center">
                                                            <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                            <input type="text" id="edit_detail_submitted_amount" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="00.00" required>
                                                        </div>
                                                    </div>
                                                    <div class="space-y-2 hidden" id="edit_detail_reason_container">
                                                        <label for="edit_detail_reason" class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Reason</label>
                                                        <textarea id="edit_detail_reason" rows="3" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" placeholder="Enter Reason"></textarea>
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
    <!-- jQuery (required before any dependent scripts) -->
    <script src="{{ asset('./assets/libs/jquery/jquery.js') }}"></script>
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- ApexCharts js -->
    <script src="{{ asset('./assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <!-- Common functions js -->
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

    <script>
        // Dropdown toggler for Save (Draft/Submit)
        function toggleDropdown(context){
            const buttonId = context === 'edit' ? 'dropdownMenuButtonEdit' : 'dropdownMenuButtonAdd';
            const buttonEl = document.getElementById(buttonId);
            if(!buttonEl) return;
            const wrapper = buttonEl.closest('.relative') || buttonEl.parentElement;
            if(!wrapper) return;
            const menu = wrapper.querySelector('ul[aria-labelledby="'+buttonId+'"]');
            if(!menu) return;
            // Close other menus
            document.querySelectorAll('ul[aria-labelledby="dropdownMenuButtonAdd"], ul[aria-labelledby="dropdownMenuButtonEdit"]').forEach((el)=>{
                if(el !== menu){ el.style.display = 'none'; el.classList.add('hidden'); }
            });
            const isVisible = (menu.style.display !== 'none') && !menu.classList.contains('hidden');
            if(isVisible){
                menu.style.display = 'none';
                menu.classList.add('hidden');
            } else {
                menu.style.display = 'block';
                menu.classList.remove('hidden');
            }
        }
        // Close on outside click / ESC
        (function(){
            function closeAll(){
                document.querySelectorAll('ul[aria-labelledby="dropdownMenuButtonAdd"], ul[aria-labelledby="dropdownMenuButtonEdit"]').forEach((el)=>{
                    el.style.display = 'none';
                    el.classList.add('hidden');
                });
            }
            document.addEventListener('click', function(e){
                const isToggle = e.target.closest && (e.target.closest('#dropdownMenuButtonAdd') || e.target.closest('#dropdownMenuButtonEdit'));
                const isMenu = e.target.closest && (e.target.closest('ul[aria-labelledby="dropdownMenuButtonAdd"], ul[aria-labelledby="dropdownMenuButtonEdit"]'));
                if(isToggle || isMenu) return;
                closeAll();
            }, true);
            document.addEventListener('keydown', function(e){ if(e.key === 'Escape'){ closeAll(); } });
        })();
        // Currency formatting functions
        function parseRupiahValue(value) {
            if (!value) return 0;
            return parseFloat(value.toString().replace(/Rp\s?/g, '').replace(/\./g, '').replace(/,/g, '.')) || 0;
        }

        function formatRupiahDisplay(value) {
            if (!value || value === 0) return '';
            const numValue = parseFloat(value);
            if (isNaN(numValue)) return '';
            const parts = numValue.toFixed(2).split('.');
            return parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ',' + parts[1];
        }

        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            try {
                if (!access || !access['finance-reimbursement']) {
                    access = access || {};
                    access['finance-reimbursement'] = access['finance-reimbursement'] || { is_read: 0, is_update: 0, is_delete: 0, is_create: 0 };
                }
            } catch (e) { console.warn('access object not found, defaulting', e); access = { 'finance-reimbursement': { is_read: 0, is_update: 0, is_delete: 0, is_create: 0 } }; }
            const userGuid = <?php echo json_encode(session('guid')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            
            // Initialize Rupiah formatting for amount inputs
            ['total_amount', 'total_amount_edit', 'amount_edit_add', 'submitted_amount_edit_add', 'edit_detail_amount', 'edit_detail_submitted_amount'].forEach(id => {
                try { if (document.getElementById(id) && typeof inputDecimal === 'function') { inputDecimal(id); } } catch(e) { /* noop */ }
            });

            // Initialize DataTable
            initialDataTable(false);

            // ACTION BUTTONS
            actionButtonDatatableClick('basic_tables', 'view-data', 'view', null);
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('finance-reimbursement-request-delete-data', ['guid' => 'GUID']) }}");

            // Initialize charts
            const categoryData = @json($categoryData);
            const categoryLabels = @json($categoryLabels);
            const statusData = @json($statusData);
            const statusLabels = @json($statusLabels);
            
            setTimeout(() => {
                try {
                    if (categoryData?.length && document.getElementById('categoryChart')) {
                        pieChart('categoryChart', categoryData, categoryLabels, 300, 250, 'items');
                    }
                    if (statusData?.length && document.getElementById('statusChart')) {
                        pieChart('statusChart', statusData, statusLabels, 300, 250, 'items');
                    }
                } catch (error) {
                    console.error('Error initializing charts:', error);
                }
            }, 100);

            // Handle URL parameters
            // Disable auto-opening Add form on page load to avoid showing add form in analytics
            // if (urlParams.has('add')) { setTimeout(() => openDrawerAdd(), 200); }
            if (urlParams.has('view')) {
                viewData(urlParams.get('view'));
            }
            if (urlParams.has('edit')) {
                const guid = urlParams.get('edit');
                window.currentEditingGuid = guid;
                editData(guid);
            }
            if (urlParams.has('delete')) {
                const guid = urlParams.get('delete');
                const deleteRoute = "{{ route('finance-reimbursement-request-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                swal(deleteRoute, guid);
            }

            // Filtering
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
                let url = "{{ route('finance-reimbursement-request-get-data') }}";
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
                        const isFinish = statusName === 'finish' || statusName === 'approved';
                        const hasUpdatePermission = access['finance-reimbursement']['is_update'] == 1;
                        const hasDeletePermission = access['finance-reimbursement']['is_delete'] == 1;
                        
                        // Get role name from session
                        const roleName = '{{ session("role_name") }}';
                        
                        if (access['finance-reimbursement']['is_read'] == 1){
                            html += `<li><a href=\"{{ route('finance-reimbursement-request-view-data') }}?view=${data['guid']}\" data-guid=\"${data['guid']}\" class=\"view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"eye\" class=\"lucide lucide-eye inline-block size-3 mr-1\"><path d=\"M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z\"></path><circle cx=\"12\" cy=\"12\" r=\"3\"></circle></svg> Overview</a></li>`;
                        }
                        
                        // Edit available when Draft for all roles (same flow)
                        if (hasUpdatePermission && isDraft) {
                            html += `<li><a href=\"{{ route('finance-reimbursement-request-view-data') }}?edit=${data['guid']}\" data-guid=\"${data['guid']}\" class=\"edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"file-edit\" class=\"lucide lucide-file-edit inline-block size-3 mr-1\"><path d=\"M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><path d=\"M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z\"></path></svg> Edit</a></li>`;
                        }
                        
                        // Delete button logic based on role and status
                        // Allow delete for Super Admin regardless of permission
                        // Allow delete for User with permission and draft status
                        // Allow delete for Admin with permission (but they can't delete any status)
                        // Delete: Super Admin any status, others only Draft
                        if (roleName === 'Super Admin' && !isFinish) {
                            html += `<li><a href=\"#\" data-guid=\"${data['guid']}\" class=\"delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"trash-2\" class=\"lucide lucide-trash-2 inline-block size-3 mr-1\"><path d=\"M3 6h18\"></path><path d=\"M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6\"></path><path d=\"M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2\"></path><line x1=\"10\" x2=\"10\" y1=\"11\" y2=\"17\"></line><line x1=\"14\" x2=\"14\" y1=\"11\" y2=\"17\"></line></svg> Delete</a></li>`;
                        } else if (hasDeletePermission && isDraft) {
                            html += `<li><a href=\"#\" data-guid=\"${data['guid']}\" class=\"delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" data-lucide=\"trash-2\" class=\"lucide lucide-trash-2 inline-block size-3 mr-1\"><path d=\"M3 6h18\"></path><path d=\"M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6\"></path><path d=\"M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2\"></path><line x1=\"10\" x2=\"10\" y1=\"11\" y2=\"17\"></line><line x1=\"14\" x2=\"14\" y1=\"11\" y2=\"17\"></line></svg> Delete</a></li>`;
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
                try {
                    if (document.getElementById('category_reimburse_id') && typeof Choices !== 'undefined') {
                        renderChoices('category_reimburse_id', 'Select Category', false, null);
                    }
                    hideShowCard('Add Data', 'add');
                } catch (error) {
                    console.error('Error in openDrawerAdd:', error);
                }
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
                    fields.forEach(f => {
                        $('<input>').attr({
                            type: 'hidden',
                            name: f.name,
                            value: f.value
                        }).appendTo(wrapper);
                    });
                });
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
                
                tempDetails.forEach((d, idx) => {
                    const typeObj = d.type_reimburse || null;
                    const typeName = typeObj?.value1 || d.type_name || d.type || '-';
                    const typeIcon = typeObj?.icon ? `<i data-lucide="${typeObj.icon}" class="size-3 mr-1.5"></i>` : '';
                    const typeClasses = typeObj?.value2 || 'bg-slate-100 text-slate-500';
                    const amountVal = parseFloat(d.amount) || 0;
                    const amountText = amountVal ? `Rp ${amountVal.toLocaleString('id-ID')}` : '-';
                    const submittedAmountVal = parseFloat(d.reimbursed_amount) || 0;
                    const submittedAmountText = submittedAmountVal ? `Rp ${submittedAmountVal.toLocaleString('id-ID')}` : '-';
                    total += amountVal;
                    
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-slate-50 dark:hover:bg-zink-600/30';
                    tr.innerHTML = `
                        <td class="px-4 py-3 text-slate-800 dark:text-zink-100">${d.description||'-'}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center ${typeClasses}">${typeIcon}${typeName}</span></td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-400">${d.project||'-'}</td>
                        <td class="px-4 py-3 text-right text-slate-800 dark:text-zink-100">${amountText}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center">
                                <div class="relative dropdown">
                                    <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="more-horizontal" class="lucide lucide-more-horizontal size-3"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </button>
                                    <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">
                                        <li><a href="#" data-idx="${idx}" class="btn-detail-edit block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-edit" class="lucide lucide-file-edit inline-block size-3 mr-1"><path d="M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z"></path></svg> Edit</a></li>
                                        <li><a href="#" data-idx="${idx}" class="btn-detail-remove block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trash-2" class="lucide lucide-trash-2 inline-block size-3 mr-1"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg> Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>`;
                    tbody.appendChild(tr);
                });
                
                document.getElementById('total_amount').value = formatRupiahDisplay(total);
                // Remove total footer from preview table as requested
                tfoot.innerHTML = '';
                lucide.createIcons();
                refreshDetailsHiddenInputs();
            }

            function openAddDetail(){
                $('#add-detail-card').removeClass('hidden');
                $('#add-detail-temp').text('Save');
                $('#description, #project, #amount, #submitted_amount').val('');
                renderChoices('type_reimburse_id', 'Select Type', true, null);
                $('#empty-details, #main-form-actions, #table-preview, #btn-add-detail-initial').addClass('hidden');
            }

            // Track add-detail context (add|edit)
            window.addDetailContext = null;


            $(document).on('click', '#btn-cancel-detail-edit', function(){
                // cancel add/edit detail in Edit context
                $('#detail-form-section-edit').addClass('hidden');
                // restore table and main edit buttons
                $('#table-preview-edit').removeClass('hidden');
                $('#cancelEdit').removeClass('hidden');
                $('#buttonEdit').removeClass('hidden');
                $('#draft-reimbursement-edit').removeClass('hidden');
                $('#submit-reimbursement-edit').removeClass('hidden');
                $('#dropdownMenuButtonEdit').removeClass('hidden');
            });

            $(document).on('click', '#add-detail-temp-edit', function(){
                // Check if we're editing a persisted detail (already saved in database)
                if (window.currentEditingDetailGuid) {
                    // In persisted-detail edit mode, ignore the generic add handler
                    // This will be handled by the specific override handler
                    return;
                }
                
                const desc = $('#description_edit_add').val();
                const typeId = $('#type_reimburse_id_edit_add').val();
                const typeName = $('#type_reimburse_id_edit_add option:selected').text();
                const project = $('#project_edit_add').val();
                const amount = parseRupiahValue($('#amount_edit_add').val());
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
                
                // Check if we're editing an existing temp detail (not persisted, only in tempDetailsEdit array)
                if (window.editingTempDetailIndex !== undefined && window.editingTempDetailIndex !== null) {
                    // Update existing temp detail
                    window.tempDetailsEdit[window.editingTempDetailIndex] = detailData;
                    window.editingTempDetailIndex = null;
                    $('#add-detail-temp-edit').text('Save');
                } else {
                    // Add new temp detail
                    if (!Array.isArray(window.tempDetailsEdit)) {
                        window.tempDetailsEdit = [];
                    }
                    window.tempDetailsEdit.push(detailData);
                }
                
                // Render the updated table
                renderTempDetailsEdit();
                // Ensure hidden inputs are updated
                refreshEditHiddenInputsAndTotal();
                
                // Hide form and restore table
                $('#detail-form-section-edit').addClass('hidden');
                $('#table-preview-edit').removeClass('hidden');
                $('#cancelEdit').removeClass('hidden');
                $('#add-detail-edit').removeClass('hidden');
                
                // Show action buttons
                $('#buttonEdit').removeClass('hidden');
                $('#submit-reimbursement-edit').removeClass('hidden');
                $('#draft-reimbursement-edit').removeClass('hidden');
                $('#dropdownMenuButtonEdit').removeClass('hidden');
                ensureEditAction();
                
                // Clear form fields
                $('#description_edit_add').val('');
                $('#project_edit_add').val('');
                $('#amount_edit_add').val('');
                $('#submitted_amount_edit_add').val('');
                renderChoices('type_reimburse_id_edit_add', 'Select Type', true, null);
                
                // Show success message
                showToast('success', 'Detail added successfully');
            });

            // Close add detail
            $(document).on('click', '#btn-cancel-detail', function(){
                $('#add-detail-card').addClass('hidden');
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

            // Submit temp detail (multi-form only)
            $(document).on('click', '#add-detail-temp', function(){
                const allDetails = collectAllDetailData();
                if (allDetails.length === 0) {
                    showToast('error', 'Type dan Amount wajib diisi');
                    return;
                }
                // If editing a single existing temp item, replace it instead of pushing
                if (typeof editingTempIndex === 'number' && editingTempIndex >= 0) {
                    tempDetails[editingTempIndex] = allDetails[0];
                    editingTempIndex = null;
                } else {
                    allDetails.forEach(detail => { tempDetails.push(detail); });
                }
                renderTempDetails();
                $('#detail-forms-container').empty();
                detailFormCounter = 0;
                $('#table-preview').removeClass('hidden');
                $('#main-form-actions').removeClass('hidden');
                $('#btn-add-detail-initial').removeClass('hidden');
                $('#add-detail-card').addClass('hidden');
                $('#btn-cancel-detail-form').addClass('hidden');
                $('#add-detail-temp').addClass('hidden');
                showToast('success', 'Detail saved');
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
                    const submittedAmountText = submittedAmountVal ? `Rp ${Number(submittedAmountVal).toLocaleString('id-ID')}` : '-';
                    tr.innerHTML = `
                        <td class="px-4 py-3">${d.description||'-'}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center ${typeClasses}">${typeIcon}${typeName}</span></td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-400">${d.project||'-'}</td>
                        <td class="px-4 py-3 text-right text-slate-800 dark:text-zink-100">${amountText}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center">
                                <div class="relative dropdown">
                                    <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="more-horizontal" class="lucide lucide-more-horizontal size-3"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </button>
                                    <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">
                                        <li><a href="#" data-guid="${d.guid}" class="detail-action-edit block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-edit" class="lucide lucide-file-edit inline-block size-3 mr-1"><path d="M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z"></path></svg> Edit</a></li>
                                        <li><a href="#" data-guid="${d.guid}" class="detail-action-delete block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trash-2" class="lucide lucide-trash-2 inline-block size-3 mr-1"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg> Delete</a></li>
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
                    const submittedAmountText = submittedAmountVal ? `Rp ${Number(submittedAmountVal).toLocaleString('id-ID')}` : '-';
                    tr.innerHTML = `
                        <td class="px-4 py-3">${d.description||'-'}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center ${typeClasses}">${typeIcon}${typeName}</span></td>
                        <td class="px-4 py-3">${d.project||'-'}</td>
                        <td class="px-4 py-3 text-right">${amountText}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center">
                                <div class="relative dropdown">
                                    <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="more-horizontal" class="lucide lucide-more-horizontal size-3"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </button>
                                    <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">
                                        <li><a href="#" data-idx="${i}" class="btn-temp-edit block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-edit" class="lucide lucide-file-edit inline-block size-3 mr-1"><path d="M4 13.5V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2h-5.5"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M10.42 12.61a2.1 2.1 0 1 1 2.97 2.97L7.95 21 4 22l.99-3.95 5.43-5.44Z"></path></svg> Edit</a></li>
                                        <li><a href="#" data-idx="${i}" class="btn-detail-edit-remove block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trash-2" class="lucide lucide-trash-2 inline-block size-3 mr-1"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg> Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>`;
                    tbody.appendChild(tr);
                });
                const mergedLen = (window.persistedDetailsEdit?.length||0) + (window.tempDetailsEdit?.length||0);
                preview.classList.toggle('hidden', mergedLen===0);
                refreshEditHiddenInputsAndTotal();
                // Remove total footer from preview table as requested
                const tfoot = document.getElementById('temp-details-tfoot-edit');
                if (tfoot) {
                    tfoot.innerHTML = '';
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
                    
                    fields.forEach(f => {
                        $('<input>').attr({
                            type: 'hidden',
                            name: f.name,
                            value: f.value
                        }).appendTo(hiddenWrap);
                    });
                });
                
                document.getElementById('total_amount_edit').value = formatRupiahDisplay(total);
                // Removed total paid amount input from edit form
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
                // Ensure there is at least one detail form to edit; if none, create one
                if ($('#detail-forms-container').children().length === 0) {
                    createDetailForm();
                }
                const $form = $('#detail-forms-container').children().last();
                $form.find('input[data-field="description"]').val(d.description||'');
                $form.find('input[data-field="project"]').val(d.project||'');
                $form.find('input[data-field="amount"]').val(formatRupiahDisplay(d.amount||''));
                const $select = $form.find('select[data-field="type_reimburse_id"]');
                if ($select.length) {
                    // assign id for choices renderer if not exists
                    if (!$select.attr('id')) {
                        const selId = `type_reimburse_id_${Date.now()}`;
                        $select.attr('id', selId);
                    }
                    renderChoices($select.attr('id'), 'Select Type', true, d.type_reimburse_id);
                }
                $('#add-detail-temp').text('Save');
                // Ensure Save and Cancel buttons are visible in edit mode
                $('#add-detail-temp').removeClass('hidden');
                $('#btn-cancel-detail-form').removeClass('hidden');
                $('#main-form-actions').addClass('hidden');
                $('#empty-details').addClass('hidden');
                $('#add-detail-card').removeClass('hidden');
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
                $('#amount_edit_add').val(formatRupiahDisplay(d.amount||''));
                if($('#submitted_amount_edit_add').length){ $('#submitted_amount_edit_add').val(formatRupiahDisplay(d.reimbursed_amount||'')); }
                renderChoices('type_reimburse_id_edit_add', 'Select Type', true, d.type_reimburse_id);
                
                // Handle status and reason fields for temp details
                // Hide manual status; status is computed from amounts
                $('#status_detail_edit_add_container').addClass('hidden');
                $('#reason_edit_add_container').addClass('hidden');
                $('#reason_edit_add').val(d.reason||'');
                // Paid Amount visible for admin roles when editing existing detail
                $('#submitted_amount_edit_add_container').removeClass('hidden');
                // Show additional fields if needed
                $('#edit_add_additional_fields').show();
                
                // Change button text and show form
                $('#add-detail-temp-edit').text('Update');
                $('#detail-form-section-edit').removeClass('hidden');
                $('#table-preview-edit').addClass('hidden');
                $('#cancelEdit').addClass('hidden');
                $('#add-detail-edit').addClass('hidden');
                
                // Show standard actions for everyone
                $('#buttonEdit').addClass('hidden');
                $('#draft-reimbursement-edit').removeClass('hidden');
                $('#submit-reimbursement-edit').removeClass('hidden');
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
                
                // Clear existing content first
                tbody.innerHTML = '';
                
                if(!list.length){
                    const emptyRow = document.createElement('tr');
                    const emptyCell = document.createElement('td');
                    emptyCell.setAttribute('colspan', '11');
                    emptyCell.className = 'px-6 py-8 text-center text-slate-500 dark:text-slate-400';
                    emptyCell.textContent = 'No details available';
                    emptyRow.appendChild(emptyCell);
                    tbody.appendChild(emptyRow);
                    return;
                }
                list.forEach((detail)=>{
                    // Create status badge using DOM methods
                    let statusElement = document.createElement('span');
                    statusElement.textContent = 'Rejected';
                    statusElement.className = 'px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 inline-flex items-center';
                    
                    const st = detail.status_reimburse_detail;
                    if(st){
                        const icon = st.icon; 
                        let val1 = st.value1; 
                        let txt = st.value2; 
                        let bg = st.value3;
                        
                        if (typeof val1 === 'string' && val1.toLowerCase() === 'waiting') { 
                            val1 = 'Partial'; 
                        }
                        
                        const looksLikeColor = (v)=> typeof v === 'string' && (/^#/i.test(v) || /^rgb/i.test(v) || /^hsl/i.test(v));
                        if(!bg && looksLikeColor(txt)) { 
                            bg = txt; 
                            txt = '#FFFFFF'; 
                        }
                        
                        if(bg){
                            statusElement.className = 'px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center';
                            statusElement.style.backgroundColor = bg;
                            statusElement.style.color = txt || '#FFFFFF';
                        }
                        
                        if(icon) {
                            const iconElement = document.createElement('i');
                            iconElement.setAttribute('data-lucide', icon);
                            iconElement.className = 'size-3 mr-1.5';
                            statusElement.insertBefore(iconElement, statusElement.firstChild);
                        }
                        
                        statusElement.textContent = val1;
                    }
                    
                    const statusHtml = statusElement.outerHTML;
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
                    const submittedAmountText = submittedAmountVal ? 'Rp '+Number(submittedAmountVal).toLocaleString('id-ID') : '-';
                    const reasonText = detail.reason || '-';
                    const createdByName = detail.created_by_user?.name || detail.created_by?.name || detail.createdBy?.name || '-';
                    const updatedByName = detail.updated_by_user?.name || detail.updated_by?.name || detail.updatedBy?.name || '-';
                    const createdAtText = detail.created_at ? (new Date(detail.created_at)).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' }) : '-';
                    const updatedAtText = detail.updated_at ? (new Date(detail.updated_at)).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' }) : '-';
                    // Create table row using DOM methods
                    const row = document.createElement('tr');
                    
                    const cells = [
                        { content: detail.description||'-', classes: 'px-6 py-3' },
                        { content: typeName, classes: 'px-6 py-3' },
                        { content: detail.project||'-', classes: 'px-6 py-3' },
                        { content: amountText, classes: 'px-6 py-3 text-right' },
                        { content: submittedAmountText, classes: 'px-6 py-3 text-right' },
                        { content: statusHtml, classes: 'px-6 py-3 text-center' },
                        { content: reasonText, classes: 'px-6 py-3' },
                        { content: createdByName, classes: 'px-6 py-3' },
                        { content: createdAtText, classes: 'px-6 py-3' },
                        { content: updatedByName, classes: 'px-6 py-3' },
                        { content: updatedAtText, classes: 'px-6 py-3' }
                    ];
                    
                    cells.forEach(cellData => {
                        const cell = document.createElement('td');
                        cell.className = cellData.classes;
                        cell.innerHTML = cellData.content;
                        row.appendChild(cell);
                    });
                    
                    tbody.appendChild(row);
                });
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
                    const submittedAmountText = submittedAmountVal ? 'Rp '+Number(submittedAmountVal).toLocaleString('id-ID') : '-';
                    // Create overview content using DOM methods
                    const overviewContainer = document.getElementById('detail-overview-content');
                    overviewContainer.innerHTML = ''; // Clear existing content
                    
                    const gridContainer = document.createElement('div');
                    gridContainer.className = 'grid grid-cols-1 md:grid-cols-2 gap-4';
                    
                    const overviewData = [
                        { label: 'Title', value: detail.description||'-' },
                        { label: 'Type', value: detail.type_reimburse?.value1||'-' },
                        { label: 'Status', value: ((detail.status_reimburse_detail?.value1||'Rejected').toLowerCase()==='waiting')?'Partial':(detail.status_reimburse_detail?.value1||'Rejected') },
                        { label: 'Project', value: detail.project||'-' },
                        { label: 'Amount', value: detail.amount ? 'Rp '+Number(detail.amount).toLocaleString('id-ID') : '-' },
                        { label: 'Total Paid Amount', value: submittedAmountText },
                        { label: 'Reason', value: detail.reason||'-' }
                    ];
                    
                    overviewData.forEach(item => {
                        const itemDiv = document.createElement('div');
                        
                        const labelDiv = document.createElement('div');
                        labelDiv.className = 'text-xs text-slate-500';
                        labelDiv.textContent = item.label;
                        
                        const valueDiv = document.createElement('div');
                        valueDiv.className = 'font-medium';
                        valueDiv.textContent = item.value;
                        
                        itemDiv.appendChild(labelDiv);
                        itemDiv.appendChild(valueDiv);
                        gridContainer.appendChild(itemDiv);
                    });
                    
                    overviewContainer.appendChild(gridContainer);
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

                    // Prefill the edit detail form
                    $('#edit_detail_description').val(detail.description||'');
                    $('#edit_detail_project').val(detail.project||'');
                    $('#edit_detail_amount').val(formatRupiahDisplay(detail.amount||''));
                    $('#edit_detail_submitted_amount').val(formatRupiahDisplay(detail.reimbursed_amount||''));
                    renderChoices('edit_detail_type', 'Select Type', true, detail.type_reimburse_id);
                    
                    // Show additional fields if needed
                    if (access['finance-reimbursement']['is_update'] == 1) {
                        $('#edit_detail_additional_fields').show();
                        $('#edit_detail_submitted_amount_container').removeClass('hidden');
                    }

                    // Mark editing state and adjust UI
                    window.currentEditingDetailGuid = guid;
                    
                    // Show edit detail form and hide other sections
                    $('#detail-edit-section').removeClass('hidden');
                    $('#detail-overview-section').addClass('hidden');
                    $('#div-view .mb-6').addClass('hidden');
                    
                    // Hide save buttons (draft and submit)
                    $('#draft-reimbursement-edit').addClass('hidden');
                    $('#submit-reimbursement-edit').addClass('hidden');
                    $('#buttonEdit').addClass('hidden');
                    $('#dropdownMenuButtonEdit').addClass('hidden');

                    // Prefill the edit detail form with correct field names
                    $('#description_edit_add').val(detail.description||'');
                    $('#project_edit_add').val(detail.project||'');
                    $('#amount_edit_add').val(formatRupiahDisplay(detail.amount||''));
                    if($('#submitted_amount_edit_add').length){ $('#submitted_amount_edit_add').val(formatRupiahDisplay(detail.reimbursed_amount||'')); }
                    
                    // Show the edit form section within Edit context
                    $('#detail-form-section-edit').removeClass('hidden');
                    // Re-init Choices for type field with prefilled value
                    try { renderChoices('type_reimburse_id_edit_add', 'Select Type', true, detail.type_reimburse_id); } catch(e) {}
                    $('#table-preview-edit').addClass('hidden');
                    $('#cancelEdit').addClass('hidden');
                    $('#add-detail-edit').addClass('hidden');
                    
                // Show action buttons
                $('#buttonEdit').addClass('hidden');
                $('#draft-reimbursement-edit').addClass('hidden');
                $('#submit-reimbursement-edit').addClass('hidden');
                $('#dropdownMenuButtonEdit').addClass('hidden');

                    // Override save handler for persisted detail edit
                    $('#add-detail-temp-edit').off('click').on('click', function(){
                        const payload = { _method: 'PATCH', _token: $('meta[name="csrf-token"]').attr('content') };
                        const descVal = $('#description_edit_add').val();
                        const typeVal = $('#type_reimburse_id_edit_add').val();
                        const projectVal = $('#project_edit_add').val();
                        const amountVal = parseRupiahValue($('#amount_edit_add').val());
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
                                const paidVal = parseRupiahValue(paidEl.val());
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
                        const editRoute = "{{ route('finance-reimbursement-request-edit-detail', ['guid' => 'GUID']) }}".replace('GUID', guid);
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
                                
                                // Show action buttons
                                $('#buttonEdit').removeClass('hidden');
                                $('#draft-reimbursement-edit').removeClass('hidden');
                                $('#submit-reimbursement-edit').removeClass('hidden');
                                $('#dropdownMenuButtonEdit').removeClass('hidden');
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
                    const inlineOpen = !$('#add-detail-card').hasClass('hidden') && window.addDetailContext === 'add';
                    if(inlineOpen){
                        const desc = $('#description').val();
                        const typeId = $('#type_reimburse_id').val();
                        const typeName = $('#type_reimburse_id option:selected').text();
                        const project = $('#project').val();
                        const amount = parseRupiahValue($('#amount').val());
                        if(typeId && amount){
                            // push into tempDetails used by Add context
                            if(typeof tempDetails !== 'undefined'){
                                tempDetails.push({description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount});
                                renderTempDetails();
                                $('#add-detail-card').addClass('hidden');
                            }
                        }
                    }
                    // Ensure latest temp details are flushed into hidden inputs before programmatic submit
                    if (typeof refreshDetailsHiddenInputs === 'function') {
                        refreshDetailsHiddenInputs();
                    }
                    // Prevent duplicate hidden inputs: remove any previous details[] inputs
                    $(form).find('input[name^="details["]').remove();
                    if (typeof refreshDetailsHiddenInputs === 'function') { refreshDetailsHiddenInputs(); }
                    // Create hidden input using jQuery for consistency
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'status_action',
                        value: 'draft'
                    }).appendTo(form);
                    // Submit once
                    form.submit();
                    return;
                }
            });

            // Submit reimburse: always collect any open multi detail forms, then submit
            $(document).on('click', '#submit-reimbursement', function(e){
                const form = document.getElementById('formAdd');
                if(form){
                    e.preventDefault();
                    // Commit any open multi detail forms
                    if ($('#detail-forms-container .card').length > 0) {
                        const allDetails = collectAllDetailData();
                        allDetails.forEach(detail => { tempDetails.push(detail); });
                        renderTempDetails();
                        $('#detail-forms-container').empty();
                        detailFormCounter = 0;
                        $('#add-detail-card').addClass('hidden');
                    }
                    // Ensure latest temp details are flushed into hidden inputs before programmatic submit
                    if (typeof refreshDetailsHiddenInputs === 'function') {
                        refreshDetailsHiddenInputs();
                    }
                    // Prevent duplicate hidden inputs: remove any previous details[] inputs
                    $(form).find('input[name^="details["]').remove();
                    if (typeof refreshDetailsHiddenInputs === 'function') { refreshDetailsHiddenInputs(); }
                    // Create hidden input using jQuery for consistency
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'status_action',
                        value: 'submit'
                    }).appendTo(form);
                    // Submit once
                    form.submit();
                    return;
                }
            });

            // Submit from edit form: ensure temp saved, flush hidden inputs, set submit intent, submit form
            $(document).on('click', '#submit-reimbursement-edit', function(){
                if(window.currentEditingGuid){
                    // Commit any open multi detail forms to temp before submit
                    if ($('#detail-forms-container .card').length > 0) {
                        const allDetails = collectAllDetailData();
                        window.tempDetailsEdit = window.tempDetailsEdit || [];
                        allDetails.forEach(detail => { window.tempDetailsEdit.push(detail); });
                        renderTempDetailsEdit();
                        $('#detail-forms-container').empty();
                        detailFormCounter = 0;
                        $('#add-detail-card').addClass('hidden');
                    }
                    // Ensure hidden inputs reflect the latest temp details
                    if (typeof refreshEditHiddenInputsAndTotal === 'function') { refreshEditHiddenInputsAndTotal(); }

                    const form = document.getElementById('formEdit');
                    if(form){
                        let statusAction = document.getElementById('status_action_edit');
                        if(!statusAction){
                            $('<input>').attr({
                                type: 'hidden',
                                name: 'status_action',
                                id: 'status_action_edit',
                                value: 'submit'
                            }).appendTo(form);
                        } else {
                            statusAction.value = 'submit';
                        }
                        form.submit();
                    }
                }
            });

            // Draft from edit form
            $(document).on('click', '#draft-reimbursement-edit', function(){
                if(window.currentEditingGuid){
                    // Commit any open multi detail forms
                    if ($('#detail-forms-container .card').length > 0) {
                        const allDetails = collectAllDetailData();
                        window.tempDetailsEdit = window.tempDetailsEdit || [];
                        allDetails.forEach(detail => { window.tempDetailsEdit.push(detail); });
                        renderTempDetailsEdit();
                        $('#detail-forms-container').empty();
                        detailFormCounter = 0;
                        $('#add-detail-card').addClass('hidden');
                    }
                    // Ensure hidden inputs are up-to-date before submitting
                    refreshEditHiddenInputsAndTotal();
                    
                    // Submit the form as draft
                    const form = document.getElementById('formEdit');
                    if(form){
                        // Add status action to form
                        let statusAction = document.getElementById('status_action_edit');
                        if(!statusAction){
                            $('<input>').attr({
                                type: 'hidden',
                                name: 'status_action',
                                id: 'status_action_edit',
                                value: 'draft'
                            }).appendTo(form);
                        } else {
                            statusAction.value = 'draft';
                        }
                        
                        // Submit form
                        form.submit();
                    }
                }
            });


            $(document).on('submit', '#formAdd', function(e){
                // Convert formatted total_amount back to number before submission
                const totalAmountInput = document.getElementById('total_amount');
                if (totalAmountInput) {
                    const formattedValue = totalAmountInput.value;
                    const numericValue = parseRupiahValue(formattedValue);
                    totalAmountInput.value = numericValue;
                }
                
                // Convert all amount inputs in dynamic forms back to numbers
                $('input[data-field="amount"]').each(function() {
                    const formattedValue = $(this).val();
                    const numericValue = parseRupiahValue(formattedValue);
                    $(this).val(numericValue);
                });
                
                // If inline add-detail is open in Add context, auto-commit it to tempDetails before submit
                const inlineOpen = !$('#add-detail-card').hasClass('hidden') && window.addDetailContext === 'add';
                if(inlineOpen){
                    const desc = $('#description').val();
                    const typeId = $('#type_reimburse_id').val();
                    const typeName = $('#type_reimburse_id option:selected').text();
                    const project = $('#project').val();
                    const amount = parseRupiahValue($('#amount').val());
                    if(typeId && amount){
                        if(typeof tempDetails !== 'undefined'){
                            tempDetails.push({description:desc, type_reimburse_id:typeId, type_name:typeName, project:project, amount:amount});
                            renderTempDetails();
                            $('#add-detail-card').addClass('hidden');
                        }
                    }
                }
                // Remove any existing details hidden inputs to avoid duplicates on multiple triggers
                $(this).find('input[name^="details["]').remove();
                if (typeof refreshDetailsHiddenInputs === 'function') { refreshDetailsHiddenInputs(); }
            });

            // Cancel uses shared handler via data-action-class="cancel"
            $(document).on('click', '#cancelAdd', function(){
                $('[data-action-class="cancel"]').first().trigger('click');
            });

            // Cancel edit detail (inline) -> back to overview section
            $(document).on('click', '#btn-cancel-edit-detail', function(){
                $('#detail-edit-section').addClass('hidden');
                $('#detail-overview-section').addClass('hidden');
                $('#div-view .mb-6').removeClass('hidden');
                
                // Show save buttons back
                $('#draft-reimbursement-edit').removeClass('hidden');
                $('#submit-reimbursement-edit').removeClass('hidden');
                $('#buttonEdit').removeClass('hidden');
                $('#dropdownMenuButtonEdit').removeClass('hidden');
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
                        $('#formEdit').attr('action', "{{ route('finance-reimbursement-request-edit-data', ['guid' => 'GUID']) }}".replace('GUID', guid)).attr('method','POST');
                        window.currentEditingGuid = guid;
                        $('#title_edit').val(d.title || '');
                        $('#total_amount_edit').val(formatRupiahDisplay(d.total_amount || 0));
                        renderChoices('category_reimburse_id_edit', 'Select Category', false, d.category_reimburse_id);
                        // Store current reimbursement data for later UI logic
                        window.currentReimbursementData = d;
                        window.persistedDetailsEdit = (d.details||d.reimbursement_details||d.reimburse_details||d.detail_reimburse||d.reimburse_detail||d.detail||[]);
                        window.tempDetailsEdit = [];
                        renderTempDetailsEdit();
                        // Ensure hidden inputs are initialized with existing data
                        refreshEditHiddenInputsAndTotal();
                        // Ensure any inline detail forms are closed when (re-)opening edit view
                        $('#add-detail-card').addClass('hidden');
                        $('#detail-form-section-edit').addClass('hidden');
                        $('#btn-add-detail').removeClass('hidden');
                        $('#add-detail-edit').removeClass('hidden');
                        $('#table-preview').addClass('hidden');
                        // Hide Add Detail when status is not Draft
                        const currentStatusText = (d.status_reimburse?.value1||'').toLowerCase();
                        if(currentStatusText !== 'draft'){
                            $('#add-detail-edit').addClass('hidden');
                        }
                        $('#table-preview-edit').removeClass('hidden');
                        $('#main-form-actions').removeClass('hidden');
                        $('#cancelEdit').removeClass('hidden');
                        $('#buttonEdit').removeClass('hidden');
                        $('#draft-reimbursement-edit').removeClass('hidden');
                        $('#submit-reimbursement-edit').removeClass('hidden');
                        $('#dropdownMenuButtonEdit').removeClass('hidden');
                        hideShowCard('Edit Data', 'edit');
                    }
                }, error: function(){ alert('Failed to fetch data. Please try again.'); }});
            }

            function ensureEditAction(){
                if(window.currentEditingGuid){
                    $('#formEdit').attr('action', "{{ route('finance-reimbursement-request-edit-data', ['guid' => 'GUID']) }}".replace('GUID', window.currentEditingGuid)).attr('method','POST');
                }
            }

            // Ensure action is correct at submit time
            $(document).on('submit', '#formEdit', function(e){
                // Convert formatted total_amount_edit back to number before submission
                const totalAmountEditInput = document.getElementById('total_amount_edit');
                if (totalAmountEditInput) {
                    const formattedValue = totalAmountEditInput.value;
                    const numericValue = parseRupiahValue(formattedValue);
                    totalAmountEditInput.value = numericValue;
                }
                
                // Removed total_paid_amount_edit handling
                
                // Convert all amount inputs in edit forms back to numbers
                $('#amount_edit_add, #submitted_amount_edit_add, #edit_detail_amount, #edit_detail_submitted_amount').each(function() {
                    const formattedValue = $(this).val();
                    const numericValue = parseRupiahValue(formattedValue);
                    $(this).val(numericValue);
                });
                
                ensureEditAction();
                refreshEditHiddenInputsAndTotal();
            
            });

            // Fix button Save functionality - ensure it submits the form
            $(document).on('click', '#buttonEdit', function(e){
                e.preventDefault();
                e.stopPropagation();
                // Ensure form action is set correctly
                ensureEditAction();
                // Refresh hidden inputs with latest data
                refreshEditHiddenInputsAndTotal();
                
                // No manual status validation; status is automatic
                
                // Submit the form
                const form = document.getElementById('formEdit');
                if(form){
                    form.submit();
                }
            });

            // Function to handle delete detail with SweetAlert
            function swalDeleteDetail(route, successCallback) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Deleting...',
                            text: 'Please wait',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        
                        // Make delete request
                        fetch(route, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Detail has been deleted.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            
                            // Call success callback
                            if (successCallback && typeof successCallback === 'function') {
                                successCallback();
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to delete detail. Please try again.',
                                icon: 'error'
                            });
                        });
                    }
                });
            }

            $(document).on('click', '.detail-action-delete', function(e){
                e.preventDefault();
                const guid = $(this).data('guid');
                const delRoute = "{{ route('finance-reimbursement-request-delete-detail', ['guid' => 'GUID']) }}".replace('GUID', guid);
                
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
            // Initialize detail status handler when form is shown
            $(document).on('click', '#add-detail-edit', function(){
                window.addDetailContext = 'edit';
                // Reset editing state
                window.editingTempDetailIndex = null;
                window.currentEditingDetailGuid = null; // Reset persisted detail editing state
                $('#add-detail-temp-edit').text('Save');
                
                // Show dedicated edit add form section
                $('#detail-form-section-edit').removeClass('hidden');
                // Re-init Choices for type field to ensure proper dropdown UI
                try { renderChoices('type_reimburse_id_edit_add', 'Select Type', true, null); } catch(e) {}
                // hide preview table and main edit buttons to focus on detail add
                $('#table-preview-edit').addClass('hidden');
                $('#cancelEdit').addClass('hidden');
                $('#add-detail-edit').addClass('hidden');
                $('#dropdownMenuButtonEdit').addClass('hidden');
                
                // Get role name and current reimbursement status
                const roleName = '{{ session("role_name") }}';
                const currentStatus = window.currentReimbursementData?.status_reimburse?.value1?.toLowerCase() || '';
                const isDraft = currentStatus === 'draft';
                
                if (access['finance-reimbursement']['is_update'] == 1) {
                    // Hide all main form buttons when add detail form is open
                    $('#buttonEdit').addClass('hidden');
                    $('#submit-reimbursement-edit').addClass('hidden');
                    $('#draft-reimbursement-edit').addClass('hidden');
                    $('#dropdownMenuButtonEdit').addClass('hidden');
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
                $('#add-detail-card').addClass('hidden');
                $('#detail-form-section-edit').addClass('hidden');
                $('#btn-add-detail').removeClass('hidden');
                $('#add-detail-edit').removeClass('hidden');
                $('#table-preview').addClass('hidden');
                $('#table-preview-edit').removeClass('hidden');
                if (typeof openDrawerAdd === 'function') {
                    try { openDrawerAdd(); } catch(e) { console.error('openDrawerAdd error', e); }
                } else {
                    // Fallback: show Add form directly
                    $('#div-dashboard').addClass('hidden');
                    $('#div-edit').addClass('hidden');
                    $('#div-view').addClass('hidden');
                    $('#div-add').removeClass('hidden');
                    $('#div-back').removeClass('hidden');
                    $('#header').text('Add Reimbursement');
                }
                try {
                    const params = new URLSearchParams(window.location.search);
                    params.set('add', '1');
                    const newUrl = window.location.pathname + '?' + params.toString();
                    window.history.replaceState({}, '', newUrl);
                } catch(e) { /* noop */ }
            });

            // Handler for back button
            $(document).on('click', '#btnBack', function(){
                // Reset to dashboard view
                $('#div-dashboard').removeClass('hidden');
                $('#div-add').addClass('hidden');
                $('#div-edit').addClass('hidden');
                $('#div-view').addClass('hidden');
                $('#div-back').addClass('hidden');
                $('#header').text('Reimbursement Analytics');
                
                // Clear URL params
                try {
                    const newUrl = window.location.pathname;
                    window.history.replaceState({}, '', newUrl);
                } catch(e) { /* noop */ }
                
                // Reinitialize DataTable to refresh data
                try {
                    initialDataTable(false);
                } catch(e) { console.error('Error reinitializing DataTable:', e); }
            });
            $(document).on('click', '#cancelAdd, #buttonEdit, #cancelEdit', function(){
                        $('#add-detail-card').addClass('hidden');
                $('#detail-form-section-edit').addClass('hidden');
                $('#btn-add-detail').removeClass('hidden');
                $('#add-detail-edit').removeClass('hidden');
                // Show save buttons back
                $('#buttonEdit').removeClass('hidden');
                $('#draft-reimbursement-edit').removeClass('hidden');
                $('#submit-reimbursement-edit').removeClass('hidden');
                $('#dropdownMenuButtonEdit').removeClass('hidden');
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
                    amount: parseRupiahValue($('#edit_detail_amount').val()),
                    _method: 'PATCH',
                    _token: $('meta[name="csrf-token"]').attr('content')
                };
                const statusId = $('#edit_detail_status').val();
                if(statusId){ payload.status_reimburse_detail_id = statusId; }
                const reason = $('#edit_detail_reason').val();
                if(reason){ payload.reason = reason; }
                const paidVal = parseRupiahValue($('#edit_detail_submitted_amount').val());
                if(!isNaN(paidVal) && paidVal >= 0){ payload.reimbursed_amount = paidVal; }
                const editRoute = "{{ route('finance-reimbursement-request-edit-detail', ['guid' => 'GUID']) }}".replace('GUID', guid);
                fetch(editRoute, { method:'PATCH', headers:{'X-CSRF-TOKEN': payload._token,'Accept':'application/json','Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams(payload).toString()})
                    .then(async r=>{ if(!r.ok){ const err = await r.json().catch(()=>({message:'Failed'})); throw new Error(err.message||'Failed'); } return r.json(); })
                    .then(()=>{
                        showToast('success','Detail updated');
                        $('#detail-edit-section').addClass('hidden');
                        $('#detail-overview-section').addClass('hidden');
                        
                        // Show save buttons back
                        $('#draft-reimbursement-edit').removeClass('hidden');
                        $('#submit-reimbursement-edit').removeClass('hidden');
                        $('#buttonEdit').removeClass('hidden');
                        $('#dropdownMenuButtonEdit').removeClass('hidden');
                        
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

            // Multiple Detail Forms Management
            let detailFormCounter = 0;
            
            function createDetailForm() {
                detailFormCounter++;
                const formId = `detail-form-${detailFormCounter}`;
                
                $('#empty-details, #main-form-actions').addClass('hidden');
                const formHtml = `
                    <div id="${formId}" class="card shadow-none border border-slate-200 dark:border-zink-500 rounded-md">
                        <div class="card-body p-4">
                            <div class="flex justify-end items-center mb-3">
                                <button type="button" class="btn-remove-detail text-red-500 hover:text-red-700" data-form-id="${formId}">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <label class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Title <span class="text-red-400">*</span></label>
                                    <input type="text" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 placeholder:text-slate-400" placeholder="Input Title" data-field="description">
                                </div>
                                <div class="space-y-2">
                                    <label class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Project</label>
                                    <input type="text" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 placeholder:text-slate-400" placeholder="Input Project" data-field="project">
                                </div>
                                <div class="space-y-2">
                                    <label class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Type <span class="text-red-400">*</span></label>
                                    <select class="w-full form-input border-slate-200 dark:border-zink-500 choices__input focus:outline-none focus:border-custom-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800" data-field="type_reimburse_id">
                                        <option value="">Select Type</option>
                                        @foreach($types as $item)
                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="inline-block text-sm font-medium text-slate-700 dark:text-zink-100">Amount <span class="text-red-400">*</span></label>
                                    <div class="flex items-center">
                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                        <input type="text" id="amount_${formId}" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 placeholder:text-slate-400" placeholder="00.00" data-field="amount">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                $('#detail-forms-container').append(formHtml);
                lucide.createIcons();
                
                const newAmountInput = $(`#${formId} input[data-field="amount"]`);
                if (newAmountInput.length > 0) {
                    inputDecimal(newAmountInput.attr('id'));
                }
                
                const newSelect = $(`#${formId} select[data-field="type_reimburse_id"]`);
                if (newSelect.length > 0) {
                    const selectId = `type_reimburse_id_${formId}`;
                    newSelect.attr('id', selectId);
                    renderChoices(selectId, 'Select Type', true, null);
                    newSelect.data('original-select', newSelect[0]);
                }
            }
            
            function collectAllDetailData() {
                const allDetails = [];
                $('#detail-forms-container .card').each(function() {
                    const form = $(this);
                    const description = form.find('[data-field="description"]').val();
                    const project = form.find('[data-field="project"]').val();
                    const typeSelect = form.find('select[data-field="type_reimburse_id"]');
                    
                    let typeId = typeSelect.val();
                    let typeName = typeSelect.find('option:selected').text();
                    
                    if (typeSelect.data('original-select')) {
                        const originalSelect = typeSelect.data('original-select');
                        typeId = $(originalSelect).val();
                        typeName = $(originalSelect).find('option:selected').text();
                    }
                    
                    const amount = parseRupiahValue(form.find('[data-field="amount"]').val());
                    
                    if (typeId && amount) {
                        allDetails.push({
                            description: description || '',
                            project: project || '',
                            type_reimburse_id: typeId,
                            type_name: typeName,
                            amount: amount,
                            reimbursed_amount: 0
                        });
                    }
                });
                return allDetails;
            }
            
            // Detail form event handlers
            $(document).on('click', '#btn-add-detail-initial', function(){
                $('#btn-add-detail-initial, #table-preview').addClass('hidden');
                $('#add-detail-card, #add-detail-temp, #btn-cancel-detail-form').removeClass('hidden');
                createDetailForm();
            });
            
            $(document).on('click', '#btn-add-detail', function(){
                $('#table-preview').addClass('hidden');
                $('#add-detail-card, #btn-cancel-detail-form, #add-detail-temp').removeClass('hidden');
                createDetailForm();
            });
            
            $(document).on('click', '#btn-cancel-detail-form', function(){
                $('#detail-forms-container').empty();
                detailFormCounter = 0;
                $('#add-detail-card, #add-detail-temp, #btn-cancel-detail-form').addClass('hidden');
                
                if (tempDetails?.length > 0) {
                    $('#table-preview').removeClass('hidden');
                    $('#empty-details').addClass('hidden');
                } else {
                    $('#empty-details').removeClass('hidden');
                    $('#table-preview').addClass('hidden');
                }
                
                $('#btn-add-detail-initial, #main-form-actions').removeClass('hidden');
            });
            
            $(document).on('click', '.btn-remove-detail', function(){
                const formId = $(this).data('form-id');
                $(`#${formId}`).remove();
                
                if ($('#detail-forms-container .card').length === 0) {
                    $('#empty-details, #main-form-actions, #btn-add-detail-initial').removeClass('hidden');
                    $('#add-detail-card, #add-detail-temp, #btn-cancel-detail-form').addClass('hidden');
                }
            });
            
            $(document).on('click', '#add-detail-temp-multiple', function(){
                const allDetails = collectAllDetailData();
                
                if (allDetails.length === 0) {
                    showToast('error', 'Please add at least one detail with Type and Amount');
                    return;
                }
                
                allDetails.forEach(detail => tempDetails.push(detail));
                renderTempDetails();
                $('#detail-forms-container').empty();
                detailFormCounter = 0;
                $('#table-preview, #main-form-actions, #btn-add-detail-initial').removeClass('hidden');
                $('#add-detail-card, #btn-cancel-detail-form, #add-detail-temp').addClass('hidden');
                showToast('success', `${allDetails.length} detail(s) added successfully`);
            });
        });
    </script>
    @endpush
</x-app-layout>