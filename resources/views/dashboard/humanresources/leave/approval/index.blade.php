<x-app-layout>
    @section('title', 'Leave Approval')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        .choices {
            margin-bottom: 0 !important;
        }

        table.dataTable thead th {
            height: auto !important;
            padding-top: 0.60rem;
            padding-bottom: 0.60rem;
            white-space: normal;
        }

        .wrap-address {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            max-width: 100%;
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                        <div class="card-body rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="grow">
                                    <div class="relative">
                                        <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                            placeholder="Search" autocomplete="off">
                                        <i data-lucide="search"
                                            class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                    </div>
                                </div>
                                <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                                <a href="{{ route('export-company-data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                    <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                                </a>
                                @php
                                $access = session('permission_access');
                                @endphp
                                {{-- @if ($access['human-resource-leave-approval']['is_create'])
                                <a id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                                @endif --}}
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg w-full">
                            <div class="flex space-x-2">
                                <div id="listFilterBtnWrapper"></div>
                            </div>
                            <table id="basic_tables" class="table-data w-full display hover group">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 50px;">NO</th>
                                        <th>NAME</th>
                                        <th style="width:20%">DATE REQUESTED</th>
                                        <th style="width:20%">START DATE</th>
                                        <th style="width:20%">END DATE</th>
                                        <th style="width:5%">STATUS</th>                                        
                                        <th style="width: 5%;">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-zink-500">
                                </tbody>
                            </table>
                            <div class="noresult" style="display: none">
                                <div class="text-center p-7">
                                    <h5 class="mb-2">Sorry! No Result Found</h5>
                                    <p class="mb-0 text-slate-500 dark:text-zink-200">We've searched more than 150+ Orders We did not find any orders for you search.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20 flex items-center gap-2">
                        <div class="card-body rounded-lg flex items-center justify-between w-full">
                            <div class="flex justify-start">
                                <h5 id="header">Analytics</h5>
                            </div>
                            <div id="div-back" class="hidden flex justify-end">
                                <button id="btnBack" data-action-class="cancel" class="flex items-center text-custom-500 hover:text-custom-800 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></button>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg w-full">
                            <div id="div-dashboard" class="flex flex-col h-full">
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-8">
                                    <div class="md:col-span-4 lg:col-span-4 flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                            <i data-lucide="user"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Total</p>
                                            <h5>{{ $total }}</h5>
                                        </div>
                                    </div>

                                    <div class="md:col-span-4 lg:col-span-4 flex flex-col bg-green-100 dark:bg-green-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-green-500 text-white rounded-md size-10">
                                            <i data-lucide="user"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">This Month</p>
                                            <h5>{{ $newThisMonth }}</h5>
                                        </div>
                                    </div>

                                    <div class="md:col-span-4 lg:col-span-4 flex flex-col bg-orange-100 dark:bg-orange-950 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-orange-500 text-white rounded-md size-10">
                                            <i data-lucide="user"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Next Month</p>
                                            <h5>{{ $nextMonth }}</h5>
                                        </div>
                                    </div>
                                </div>
                                @if($leaveTypeData->count() > 0 || $leaveStatusData->count() > 0)
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4">Leave Type</label>
                                        <div id="leaveTypeChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                        <div id="leaveTypeChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>

                                    <div class="xl:col-span-6 flex flex-col mr-2">
                                        <label class="mb-4">Status</label>
                                        <div id="leaveStatusChart" class="apex-charts w-full h-full"></div>
                                        <div id="leaveStatusChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div id="div-add" class="hidden">
                               
                                <form id="formAdd" class="flex flex-col h-full" action="{{ route('leave-approval-add-data') }}" method="POST">
                                    @csrf
                                    <input type="hidden" id="action" name="action" value="">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="type_leave_id" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                                                <select id="type_leave_id" name="type_leave_id" class="form-input border-slate-200 dark:border-zink-500 choices__input">
                                                    @foreach($types as $type)
                                                    <option value="{{ $type->id }}">{{ $type->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('type_leave_id')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="date_range" class="inline-block mb-2 text-base font-medium">
                                                    Date <span class="text-red-400">*</span>
                                                </label>
                                                <input type="text" id="date_range" class="form-input mb-1 {{ $errors->has('start_date') || $errors->has('end_date')  ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"  placeholder="Select Date">

                                                <input type="hidden" id="start_date" name="start_date">
                                                <input type="hidden" id="end_date" name="end_date">

                                                @error('start_date')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                @enderror
                                                @error('end_date')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                                                <textarea class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                                @error('description')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelAdd" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                        <div class="relative dropdown">
                                        <button type="button" class="text-white dropdown-toggle btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 show" id="dropdownMenuButton" data-bs-toggle="dropdown">
                                            Save
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" class="lucide lucide-chevron-down inline-block size-4 ltr:ml-1 rtl:mr-1"><path d="m6 9 6 6 6-6"></path></svg>   
                                        </button>
                                        <ul class="absolute z-50 py-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600 hidden" aria-labelledby="dropdownMenuButton">
                                            <li>
                                                <button id="buttonDraft" type="button" name="action"
                                                    class="w-full flex items-center gap-2 px-4 py-2 text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <div id="loadingDraft" class="hidden">
                                                        <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                    </div>
                                                    Draft
                                                </button>
                                            </li>
                                            <li>
                                                <button id="buttonAdd" type="button"
                                                    class="w-full flex items-center gap-2 px-4 py-2 text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <div id="loadingAdd" class="hidden">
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
                                    </div>
                                </form>
                            </div>
                            <div id="div-edit" class="hidden">
                               
                                <form id="formEdit" class="flex flex-col h-full" action="{{ route('leave-approval-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" id="action" name="action" value="">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="{{session('role_guid') ==  $roleAdmin ? 'xl:col-span-6' : 'xl:col-span-12' }}">
                                            <div>
                                                <input id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                                <label for="type_edit" class="inline-block mb-2 text-base font-medium">Type</label>
                                                <p id="type_edit" class="form-input border-slate-200 dark:border-zink-500"></p>

                                                @error('type_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="status_edit" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                                                    <select id="status_edit" name="status_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input">
                                                        @foreach($statuses as $status)
                                                        <option value="{{ $status->id }}">{{ $status->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('status_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="date_range_edit" class="inline-block mb-2 text-base font-medium">
                                                        Date 
                                                    </label>
                                                    {{-- <input type="hidden" id="start_date_edit" name="start_date_edit">
                                                    <input type="hidden" id="end_date_edit" name="end_date_edit"> --}}
<p id="date_range_edit" 
   class="form-input mb-1 border-slate-200 dark:border-zink-500 
          dark:text-zink-100 text-slate-700 bg-transparent">
</p>
                                                    {{-- <input type="text" id="date_range_edit" class="form-input mb-1 {{ $errors->has('start_date_edit') || $errors->has('end_date_edit')  ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"  data-date-format="Y-m-d" placeholder="Select Date"> --}}
                                                    @error('start_date_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                    @error('end_date_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                                                <p id='description_edit' class="form-input mb-1 border-slate-200 dark:border-zink-500 
          dark:text-zink-100 text-slate-700 bg-transparent">></p>                                                
                @error('description_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12" id="reason_wrapper" style="display:none;">
                                        <div>
                                            <label for="reason_edit" class="inline-block mb-2 text-base font-medium">Reason</label>
                                            <textarea class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" 
                                                id="reason_edit" name="reason_edit" rows="3">{{ old('reason_edit') }}</textarea>
                                            @error('reason_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelAdd" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                        <button id="buttonAddEdit" type="button" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                            <div id="loadingAddEdit" class="hidden">
                                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                            Submit
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div id="div-view" class="hidden flex flex-col h-full">
                                
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="xl:col-span-7 flex items-center  min-w-0">
                                        <div class="hidden relative inline-block rounded-full shadow-md size-24 bg-slate-100 profile-user shrink-0">
                                            <img src="data:image/jpeg;base64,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" alt="" class="w-full h-full object-cover border-0 rounded-full img-thumbnail user-profile-image">
                                        </div>
                                        <div class="div-inisial hidden flex items-center justify-center rounded-full size-24 bg-custom-100 text-custom-500 dark:bg-custom-950 shrink-0"><label id="labelInisial"></label></div>

                                        <div class="ml-2 flex flex-col justify-center items-start">
                                            <h5 id="name_view" class="mb-1"></h5>
                                            <div class="flex space-x-2">
                                                <label id="department_view" class="font-medium"></label><label class="text-slate-400">|</label><label id="position_view" class="text-slate-400"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-4 flex flex-col justify-center items-center border-l border-gray-300 pl-5">
                                        <div class="flex w-full">
                                            <div class="text-slate-400 mr-2 w-12">Status:</div>
                                            <label id="status_view">-</label>
                                        </div>
                                        <div class="flex items-center w-full mt-2">
                                            <div class="text-slate-400 w-32">Date Requested :  </div>
                                            <div id="user_request_at">-</div>
                                        </div>
                                    </div>
                                </div>
                               
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-9">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                        General Information
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                            <div class="text-slate-400 text-xs">Type</div>
                                            <label id="type_view">-</label>
                                            </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Start Date</div>
                                        <label id="start_date_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">End Date</div>
                                        <label id="end_date_view">-</label>
                                    </div>
                                    <div class="xl:col-span-6 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Description</div>
                                        <label id="description_view">-</label>
                                    </div>
                                    <div class="xl:col-span-6 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Reason</div>
                                        <label id="reason_view">-</label>
                                    </div>
                                    <div class="xl:col-span-6 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Approved By</div>
                                        <label id="approved_by_view">-</label>
                                    </div>
                                    <div class="xl:col-span-6 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Approved At</div>
                                        <label id="approved_at_view">-</label>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                            <label for="name_filter" class="inline-block mb-2 text-base font-medium">Name</label>
                            <select value="{{ old('name_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="name_filter" id="name_filter">
                                <option value="">- No selected -</option>
                                @foreach($users as $user)
                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="type_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                            <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                <option value="">- No selected -</option>
                                @foreach($types as $type)
                                <option value="{{ $type->id }}">{{ $type->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                            <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                <option value="">- No selected -</option>
                                @foreach($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                    <div class="xl:col-span-12 mt-3">
                        <label for="range_filter" class="inline-block mb-2 text-base font-medium">Date</label>
                        <input type="text" name="range_filter" id="range_filter" placeholder="Select Date" class="form-input mb-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                        <input type="hidden" name="start_date" id="start_date">
                        <input type="hidden" name="end_date" id="end_date">
                    </div>


                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                <button type="reset" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-500 dark:hover:bg-zink-500 dark:border-zink-500 dark:hover:border-zink-600 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
            </div>
        </div>
    </div>
    <!-- Modal Filter End -->
    </div>
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>
    <!-- apexcharts js -->
    <script src="{{ asset( './assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    
    
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <script>
        $(document).ready(function() {

            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var userSelected = null;
            var typeSelected = null;
            var statusSelected = null;
            var leaveTypeData = @json($leaveTypeData);
            var leaveTypeLabels = @json($leaveTypeLabels);
            var leaveStatusData = @json($leaveStatusData);
            var leaveStatusLabels = @json($leaveStatusLabels);
            var guidsession = <?php echo json_encode(session('role_guid')); ?>;
            // console.log("guid session",guidsession);
            // console.log(leaveTypeData);
            // console.log(leaveTypeLabels);
            // console.log(leaveStatusData);
            // console.log(leaveStatusLabels);
            
            var roleGuid = <?php echo json_encode(session('role_guid')); ?>;
            const roleAdmin = @json($roleAdmin);
            const roleUser = @json($roleUser);
            
            const statusDraft = @json($statusDraft);
            const statusWaiting = @json($statusWaiting);

            // console.log("roleGuid:", roleGuid, "| type:", typeof roleGuid);
            // console.log("roleAdmin:", roleAdmin, "| type:", typeof roleAdmin);
            // console.log("roleUser:", roleUser, "| type:", typeof roleUser);

            // console.log("statusDraft:", statusDraft, "| type:", typeof statusDraft);
            // console.log("statusWaiting:", statusWaiting, "| type:", typeof statusWaiting);
            failedInsert();
            failedEdit();
            initialDataTable(false);

            //ACTION BUTTON IN DATATABLE
            actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('leave-approval-view-data') }}");
            //END

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("view")) {
                const guid = urlParams.get("view");

                viewData(guid);
            }
            
            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");

                // Ambil data row dari DataTables
                const table = $('#basic_tables').DataTable();
                const rowData = table.rows().data().toArray().find(r => r.guid === guid);
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                swal("{{ route('leave-approval-view-data') }}", guid);
            }

            //END

            //CHART DASHBOARD
            pieChart('leaveTypeChart', leaveTypeData, leaveTypeLabels, 300, 250, 'Person');
            pieChart('leaveStatusChart', leaveStatusData, leaveStatusLabels, 300, 250, 'Person');
            //END
            initializeDatePicker();

            
            //DRAFT BUTTON
            //     $('#buttonDraft').on('click', function(e) {
            //     e.preventDefault();
            //     $('#formAdd #action').val('draft');

            //     document.getElementById('loadingDraft').classList.remove('hidden');
            //     $('#buttonDraft').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

            //     setTimeout(function() {
            //         document.getElementById('formAdd').submit();
            //     }, 500);
            // });

                $('#buttonAdd').on('click', function(e) {
                e.preventDefault();
                $('#formAdd #action').val('submit');

                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    document.getElementById('formAdd').submit();
                }, 500);
            });

            //     $('#buttonDraftEdit').on('click', function(e) {
            //     e.preventDefault();
            //     $('#formEdit #action').val('draft');

            //     document.getElementById('loadingDraftEdit').classList.remove('hidden');
            //     $('#buttonDraftEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

            //     setTimeout(function() {
            //         document.getElementById('formEdit').submit();
            //     }, 500);
            // });

                $('#buttonAddEdit').on('click', function(e) {
                e.preventDefault();
                $('#formEdit #action').val('submit');

                document.getElementById('loadingAddEdit').classList.remove('hidden');
                $('#buttonAddEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    document.getElementById('formEdit').submit();
                }, 500);
            });



            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices("name_filter", 'Select Employee', true, null);               
                renderChoices("type_filter", 'Select Type', true, null);
                renderChoices("status_filter", 'Select Status', true, null);

                rangePicker.clear();
                $('#start_date').val('');
                $('#end_date').val('');

                    
            });


            $(document).on('click', '#apply-filter', function(e) {
                if (($('#name_filter').val() != '') || ($('#type_filter').val() != '') || ($('#status_filter').val() != '') || ($('#range_filter').val() != '')) {
                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                } else {

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                }
            });

            let rangePicker = flatpickr("#range_filter", {
                mode: "range",
                dateFormat: "d M Y",
                locale: {
                    rangeSeparator: " - "
                },
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length === 2) {
                        let startDate = selectedDates[0].getFullYear() + "-" + 
                                        String(selectedDates[0].getMonth() + 1).padStart(2, '0') + "-" + 
                                        String(selectedDates[0].getDate()).padStart(2, '0');

                        let endDate = selectedDates[1].getFullYear() + "-" + 
                                    String(selectedDates[1].getMonth() + 1).padStart(2, '0') + "-" + 
                                    String(selectedDates[1].getDate()).padStart(2, '0');

                        $("#start_date").val(startDate);
                        $("#end_date").val(endDate);
                    }
                }
            });




            let publicHolidays = @json($publicHolidays);
            let blockedDates = @json($blockedDates);
            console.log(publicHolidays);

            function initializeDatePicker() {
                let startDate = new Date();
                let endDate = new Date();
                endDate.setFullYear(endDate.getFullYear() + 1);

                $("#date_range").daterangepicker({
                    locale: {
                        format: "DD MMM YYYY" 
                    },
                    opens: "right",
                    minDate: startDate,
                    maxDate: endDate,
                    isInvalidDate: function(date) {
                        // disable public holidays
                        if (publicHolidays.includes(date.format('YYYY-MM-DD'))) return true;
                        // disable blocked dates
                        if (blockedDates.includes(date.format('YYYY-MM-DD'))) return true;
                        // disable weekend (Sabtu & Minggu)
                        const day = date.day();
                        if (day === 0 || day === 6) return true;

                        return false;
                    }
                }, function(start, end) {
                    $('#start_date').val(start.format('YYYY-MM-DD'));
                    $('#end_date').val(end.format('YYYY-MM-DD'));
                });
            }

            function formatDate(dateStr) {
                if (!dateStr) return '-';
                let dateObj = new Date(dateStr);
                return dateObj.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }

            // function initializeDatePickerEdit(startDateEdit, endDateEdit) {
            //     let startDate = startDateEdit ? moment(new Date(startDateEdit)) : moment();
            //     let endDate   = endDateEdit ? moment(new Date(endDateEdit))   : moment();

            //     $("#date_range_edit").daterangepicker({
            //         locale: {
            //             format: "DD MMM YYYY"
            //         },
            //         opens: "right",
            //         startDate: startDate,
            //         endDate: endDate,
            //         minDate: moment(),
            //         maxDate: moment().add(1, 'year'),
            //         isInvalidDate: function(date) {
            //             if (publicHolidays.includes(date.format('YYYY-MM-DD'))) return true;
            //             if (blockedDates.includes(date.format('YYYY-MM-DD'))) return true;
            //             const day = date.day();
            //             if (day === 0 || day === 6) return true; // blok Minggu & Sabtu
            //             return false;
            //         }
            //     }, function(start, end) {
            //         // hidden input untuk backend
            //         $('#start_date_edit').val(start.format('YYYY-MM-DD'));
            //         $('#end_date_edit').val(end.format('YYYY-MM-DD'));
            //     });
            // }

            
            //END
        
            //FUNCTION
            function initialDataTable(isFilter) {

                        let url = "{{ route('leave-approval-datatable-data') }}";
                        let listFilter = ['name', 'type', 'status','range'];
                        let columns = [{
                                data: 'DT_RowIndex',
                                searchable: false,
                                orderable: false,
                                className: "text-center"
                            },
                            {
                                data: null,
                                orderable: false,
                                render: function(data, type, row) {
                                                                    
                                    let html = '';

                                    html += '<div class="flex items-center gap-4">'
                                    
                                    if (data['url_photo'] != null) {
                                        html += data['user_request']['gender'] == 'Laki-Laki' ? '<div class="w-10 h-10 rounded-full overflow-hidden"> <img src="' + data['user_request']['url_photo'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>' : '<div class="w-10 h-10 rounded-full overflow-hidden"> <img src="' + data['user_request']['url_photo'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>'
                                    } else {
                                        let inisialNama = inisial(data['user_request']['name']);

                                        html += data['user_request']['gender'] == 'Laki-Laki' ? '<div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 dark:bg-custom-950">' + inisialNama + '</div>' : data['user_request']['gender'] == 'Perempuan' ? '<div class="flex items-center justify-center rounded-full size-10 bg-pink-100 text-pink-500 dark:bg-pink-500/20">' + inisialNama + '</div>' : '<div class="flex items-center justify-center rounded-full size-10 bg-slate-100 text-slate-500 dark:bg-slate-500/20">' + inisialNama + '</div>';
                                    }

                                    html += '<div class="grow">'
                                    html += '<h6>' + data['user_request']['name'] + '</h6>'
                                    html += '<p class="text-slate-500 dark:text-zink-200">' + (data['user_request']['position']['position_name'] != null ? data['user_request']['position']['position_name'] : "-") + '</p>'
                                    html += '</div>';
                                    return html;
                                }
                            },
                            // {
                            //     data: null,
                            //     orderable: false,
                            //     render: function(data, type, row) {
                            //         console.log(data);

                            //         return (!data['type_leave']['value3'] && data['type_leave']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['type_leave']['icon'] + '" class="size-3 mr-1.5"></i>' + data['type_leave']['value1'] + '</span>' : (!data['type_leave']['value3'] && !data['type_leave']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['type_leave']['value1'] + '</span>' : (data['type_leave']['value3'] && data['type_leave']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['type_leave']['value3'] + '; color:' + data['type_leave']['value2'] + '"><i data-lucide="' + data['type_leave']['icon'] + '" class="size-3 mr-1.5"></i>' + data['type_leave']['value1'] + '</span>' : (data['type_leave']['value3'] && !data['type_leave']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['type_leave']['value3'] + '; color:' + data['type_leave']['value2'] + '">' + data['type_leave']['value1'] + '</span>' : '-';
                            //     }
                            // },
                            {
                                data: null,
                                orderable: false,
                                className: "wrap-address",
                                render: function(data, type, row) {
                                    let startDate = new Date(data['created_at']);
                                    return startDate.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                                }
                            },
                            {
                                data: null,
                                orderable: false,
                                className: "wrap-address",
                                render: function(data, type, row) {
                                    let startDate = new Date(data['start_date']);
                                    return startDate.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                                }
                            },
                            {
                                data: null,
                                orderable: false,
                                className: "wrap-address",
                                render: function(data, type, row) {
                                    let endDate = new Date(data['end_date']);
                                    return endDate.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric'  });
                                }
                            },
                            {
                                data: null,
                                orderable: false,
                                render: function(data, type, row) {
                                    return (!data['status_leave']['value3'] && data['status_leave']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['status_leave']['icon'] + '" class="size-3 mr-1.5"></i>' + data['status_leave']['value1'] + '</span>' : (!data['status_leave']['value3'] && !data['status_leave']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['status_leave']['value1'] + '</span>' : (data['status_leave']['value3'] && data['status_leave']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['status_leave']['value3'] + '; color:' + data['status_leave']['value2'] + '"><i data-lucide="' + data['status_leave']['icon'] + '" class="size-3 mr-1.5"></i>' + data['status_leave']['value1'] + '</span>' : (data['status_leave']['value3'] && !data['status_leave']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['status_leave']['value3'] + '; color:' + data['status_leave']['value2'] + '">' + data['status_leave']['value1'] + '</span>' : '-';
                                }
                            },
                            {
                                data: null,
                                render: function(data, type, full, meta) {
                                    let html = `
                                        <div class="flex justify-center items-center">
                                            <div class="relative dropdown">
                                                <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i data-lucide="more-horizontal" class="size-3"></i>
                                                </button>
                                                <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                    if (access['human-resource-leave-approval']['is_read']) {
                                        html += `<li>
                                                    <a href="{{ route('leave-approval-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                        <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                    </a>
                                                </li>`;
                                    }

                                    if (access['human-resource-leave-approval']['is_update']) {
                                        if (data.status_leave.id === statusDraft || (roleGuid === roleAdmin && data.status_leave.id === statusWaiting)) {
                                            html += `
                                                <li>
                                                    <a href="{{ route('leave-approval-view-data') }}?edit=${data['guid']}"
                                                    data-guid="${data['guid']}"
                                                    class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Approval
                                                    </a>
                                                </li>
                                            `;
                                        }
                                    }
                                    if (access['human-resource-leave-approval']['is_delete']) {
                                        if(data.status_leave.id === statusDraft) {
                                        html += `<li>
                                                    <a href="{{ route('leave-approval-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                        <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                                    </a>
                                                </li>`;
                                        }

                                    }
                                    // if (access['human-resource-leave-approval']['is_delete']) {
                                    //     html += `<li>
                                    //                 <a href="{{ route('leave-approval-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                    //                     <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                    //                 </a>
                                    //             </li>`;

                                    // }

                                    html += `</ul>
                                            </div>
                                        </div>`;
                                    return html;

                                    
                                },
                                orderable: false,
                                searchable: false
                            }

                        
                        ];

                        loadDataTable({
                            tableId: '#basic_tables',
                            ajaxUrl: url,
                            filters: listFilter,
                            columns: columns,
                            guid: null,
                            isFilter: isFilter
                        });
                    }

                    function openDrawerAdd() {
                        renderChoices("type_leave_id", 'Select Type', false, typeSelected);
                        hideShowCard("Add Data", "add");
                    }

            function viewData(guid) {
                var route = "{{ route('leave-approval-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                    
                        
                        if (response.data.user_request.url_photo != null) {
                            $('.profile-user').removeClass('hidden');
                            $('.user-profile-image').removeClass('hidden');
                            $('.div-inisial').addClass('hidden');
                            $('.user-profile-image').attr('src', response.data.user_request.url_photo);
                        } else {
                            let inisialName = inisial(response.data.user_request.name);
                            $('.profile-user').addClass('hidden');
                            if (response.data.user_request.gender == "Laki-Laki") {
                                $('.user-profile-image').addClass('hidden');
                                $('.div-inisial').removeClass('hidden flex items-center justify-center rounded-full size-24 text-lg bg-pink-100 text-pink-500 dark:bg-pink-950').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                                $('#labelInisial').text(inisialName);
                            } else {
                                $('.user-profile-image').addClass('hidden');
                                $('.div-inisial').removeClass('hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-pink-100 text-pink-500 dark:bg-pink-950');
                                $('#labelInisial').text(inisialName);
                            }
                        }


                        $('#name_view').text(response.data.user_request.name);
                        $('#position_view').text(response.data.user_request.position.position_name);
                        $('#department_view').text(response.data.user_request.department.department_name);
                        $('#user_request_view').text(response.data.user_request.name);
                        

                        
                        

                        $('#user_request_at').text(formatDate(response.data.created_at));
                        $('#approved_by_view').text(response.data.user_approved ? response.data.user_approved.name : '-');
                        $('#approved_at_view').text(formatDate(response.data.approved_at));


                        $('#type_view').text(response.data.type_leave.value1);
                        
                        if (response.data.status_leave.value3 == null && response.data.status_leave.icon != null) {
                            $('#status_view').html('<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + response.data.status_leave.icon + '"class="size-3 mr-1.5"></i>' + response.data.status_leave.value1 + '</span>');
                        } else if (response.data.status_leave.value3 == null && response.data.status_leave.icon == null) {
                            $('#status_view').html('<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + response.data.status_leave.value1 + '</span>');
                        } else if (response.data.status_leave.value3 != null && response.data.status_leave.icon != null) {
                            $('#status_view').html('<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + response.data.status_leave.value3 + '; color:' + response.data.status_leave.value2 + '"><i data-lucide="' + response.data.status_leave.icon + '"class="size-3 mr-1.5"></i>' + response.data.status_leave.value1 + '</span>');
                        } else if (response.data.status_leave.value3 != null && response.data.status_leave.icon == null) {
                            $('#status_view').html('<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + response.data.status_leave.value3 + '; color:' + response.data.status_leave.value2 + '">' + response.data.status_leave.value1 + '</span>');
                        }



                        $('#start_date_view').text(formatDate(response.data.start_date));
                        $('#end_date_view').text(formatDate(response.data.end_date));

                        $('#description_view').text(response.data.description || '-');
                        $('#reason_view').text(response.data.reason || '-');
                        hideShowCard('Leave Request Details', 'view');

                        
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        Swal.fire('Error', 'Failed to fetch data. Please try again.', 'error');
                    }
                });
            }

            function editData(guid) {
                if (failedDataEdit == null) {
                    var route = "{{ route('leave-approval-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#guid').val(response.data.guid);
                            $('#type_edit').text(response.data.type_leave.value1);
                            $('#status_edit').val(response.data.status_leave_id);
                            $('#start_date_edit').text(response.data.start_date);
                            $('#end_date_edit').text(response.data.end_date);
                            $('#description_edit').text(response.data.description);
                            $('#reason_edit').val(response.data.reason);
                                
                            let start =formatDate(response.data.start_date);
                            let end =  (formatDate(response.data.end_date));
                            // initializeDatePickerEdit(start, end);
                            $('#date_range_edit').text(start + ' - ' + end);

                            // renderChoices("type_edit", 'Select Type', false, response.data.type_leave_id);
                            renderChoices("status_edit", 'Select Status', false, response.data.status_leave_id);

                            hideShowCard('Approval Data', 'edit');


                            if (response.data.status_leave.id === statusDraft) {
                                $('#buttonDraftEdit').removeClass('hidden');
                            } else {
                                $('#buttonDraftEdit').addClass('hidden'); 
                            }
                            let statusEdit = document.getElementById("status_edit");

                            if (statusEdit) { // cek dulu biar ga null
                                if (roleGuid === roleAdmin || response.data.status_leave_id !== statusDraft) {

                                    //Hapus option Draft
                                    statusEdit.querySelectorAll("option").forEach(opt => {
                                        if (opt.value === statusDraft || opt.text === 'Draft') {
                                            opt.remove();
                                        }
                                    });
                                    const statusSelect = document.getElementById('status_edit');
                                    const reasonWrapper = document.getElementById('reason_wrapper');

                                    statusSelect.addEventListener('change', function() {
                                    const selectedText = statusSelect.options[statusSelect.selectedIndex].text;
                                    if (selectedText === "Rejected") {
                                        reasonWrapper.style.display = "block";
                                    } else {
                                        reasonWrapper.style.display = "none";
                                    }
                                    });

                                } else {
                                    statusEdit.style.display = "none";
                                }
                            }




                    },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            Swal.fire('Error', 'Failed to fetch data. Please try again.', 'error');
                        }
                    });
                }
            }

            function failedInsert() {
                if (failedData) {
                    $('#user_request_guid').val(failedData['user_request_guid']);
                    $('#approved_by_guid').val(failedData['approved_by_guid']);
                    $('#type_leave_id').val(failedData['type_leave_id']);
                    $('#start_date').val(failedData['start_date']);
                    $('#end_date').val(failedData['end_date']);
                    $('#description').val(failedData['description']);
                    $('#reason').val(failedData['reason']);
                    typeSelected = failedData['type_leave_id'];
                    openDrawerAdd();
                }
            }

            function failedEdit() {
                if (failedDataEdit) {
                    $('#guid').val(failedDataEdit['guid']);
                    $('#type_edit').val(failedDataEdit['type_edit']);
                    if ($("#status_edit").length) {
                        renderChoices("status_edit", 'Select Status', false, failedDataEdit['status_edit']);
                    }
                $('#start_date_edit').val(failedDataEdit['start_date_edit']);
                    $('#end_date_edit').val(failedDataEdit['end_date_edit']);
                    $('#description_edit').val(failedDataEdit['description_edit']);
                    $('#reason_edit').val(failedDataEdit['reason_edit']);
                    renderChoices("type_edit", 'Select Type', false, failedDataEdit['type_edit']);
                    hideShowCard('Edit Data', 'edit');
                }
            }
        
            function openModalFilter() {
                renderChoices("name_filter", 'Select Employee', true, $('#name_filter').val());
                renderChoices("type_filter", 'Select Type', true, $('#type_filter').val());
                renderChoices("status_filter", 'Select Status', true, $('#status_filter').val());

           
                toggleElementState('filterModal', true, 0);
            }

            //AGAR BISA DIAKSES DARI EXTERNAL FILE
            window.openDrawerAdd = openDrawerAdd;
            window.openModalFilter = openModalFilter;
            window.initialDataTable = initialDataTable;
            window.editData = editData;
            window.viewData = viewData;
        });
    </script>
    @endpush
</x-app-layout>