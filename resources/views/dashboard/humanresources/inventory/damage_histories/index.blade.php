<x-app-layout>
    @section('title', 'Inventory Damage History')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        table.dataTable thead th {
            height: auto !important;
            padding-top: 0.60rem;
            padding-bottom: 0.60rem;
            white-space: normal;
        }

        .choices {
            margin-bottom: 0 !important;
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
                                <a href="{{ route('export-leads-data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                    <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                                </a>
                                @php
                                $access = session('permission_access');
                                @endphp
                                @if ($access['finance-inventory']['is_create'])
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-lg w-full overflow-auto">
                        <div class="card-body rounded-lg w-full">
                            <div class="flex space-x-2">
                                <div id="listFilterBtnWrapper"></div>
                            </div>
                            <table id="basic_tables" class="table-data w-full display hover group">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 50px;">NO</th>
                                        <th>NAME</th>
                                        <th>CODE</th>
                                        <th style="width: 30%">VENDOR</th>
                                        <th style="width: 10%">STATUS</th>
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
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-8">
                                    <div class="xl:col-span-4 flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                            <i data-lucide="file-edit"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Total</p>
                                            <h5>{{ $total }}</h5>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-4 flex flex-col bg-sky-100 dark:bg-sky-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-sky-500 text-white rounded-md size-10">
                                            <i data-lucide="coins"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Total Asset Value</p>
                                            <h5>Rp <span id="kpi_total_value">{{ number_format($totalAssetValue, 0, ',', '.') }}</span></h5>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-4 flex flex-col bg-emerald-100 dark:bg-emerald-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-emerald-500 text-white rounded-md size-10">
                                            <i data-lucide="calendar"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Avg Useful Life (years)</p>
                                            <h5><span id="kpi_avg_useful_life">{{ number_format($avgUsefulLife, 1) }}</span></h5>
                                        </div>
                                    </div>

                                    @foreach ($summaryOffices as $item)
                                    @php
                                    $officeName = $item->office_name ?? '-';
                                    $colors = [
                                    'WIT Bandung' => ['bg' => 'bg-custom-100 dark:bg-custom-950', 'icon' => 'bg-custom-500'],
                                    'WIT Jakarta' => ['bg' => 'bg-orange-100 dark:bg-orange-950', 'icon' => 'bg-orange-500'],
                                    'WIT Surabaya' => ['bg' => 'bg-green-100 dark:bg-green-500/20', 'icon' => 'bg-green-500'],
                                    'default' => ['bg' => 'bg-gray-100', 'icon' => 'bg-gray-500'],
                                    ];
                                    $color = $colors[$officeName] ?? $colors['default'];
                                    @endphp

                                    <div class="xl:col-span-3 flex flex-col {{ $color['bg'] }} rounded-md p-6">
                                        <div class="flex justify-center items-center {{ $color['icon'] }} text-white rounded-md size-10">
                                            <i data-lucide="file-edit"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">{{ $officeName }}</p>
                                            <h5>{{ $item->total_leads}}</h5>
                                        </div>
                                    </div>
                                    @endforeach

                                    
                                </div>
                            </div>
                            <div id="div-add" class="hidden">
                                <form id="formAdd" class="flex flex-col" action="{{ route('finance-inventory-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
                                    @csrf
                                    <div class="card rounded-lg w-full">
                                    <div class="card-body rounded-lg w-full grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="inventories_name" class="inline-block mb-2 text-base font-medium">Inventory Name<span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('inventories_name') }}" id="inventories_name" type="text" name="inventories_name" class="form-input mb-1 {{ $errors->has('inventories_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Inventory Name">
                                                @error('inventories_name')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="brand" class="inline-block mb-2 text-base font-medium">Brand</label>
                                                <input value="{{ old('brand') }}" id="brand" type="text" name="brand" class="form-input mb-1 {{ $errors->has('brand') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Brand">
                                                @error('brand')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="purchase_date" class="inline-block mb-2 text-base font-medium">Purchase Date</label>
                                                <input type="text" name="purchase_date" id="purchase_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                @error('purchase_date')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="category_inventories_id" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('category_inventories_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="category_inventories_id" id="category_inventories_id">
                                                    @foreach($categories as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('category_inventories_id')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="status_inventories_id" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('status_inventories_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_inventories_id" id="status_inventories_id">
                                                    @foreach($statuses as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('status_inventories_id')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="room_guid" class="inline-block mb-2 text-base font-medium">Room</label>
                                                <select id="room_guid" name="room_guid" class="form-input border-slate-200 dark:border-zink-500 choices__input">
                                                    <option value="">Select Room</option>
                                                    @foreach($rooms as $room)
                                                    <option value="{{ $room->guid }}">{{ $room->room_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('room_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-12 grid grid-cols-12 gap-5">
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="price" class="inline-block mb-2 text-base font-medium">Price<span class="text-red-400 ">*</span></label>
                                                    <div class="flex items-center">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                        <input type="text" id="price" name="price" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                    </div>
                                                    @error('price')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            
                                        </div>


                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="existing_inventory_code" class="inline-block mb-2 text-base font-medium">Existing Inventory Code</label>
                                                <input value="{{ old('existing_inventory_code') }}" id="existing_inventory_code" type="text" name="existing_inventory_code" class="form-input mb-1 {{ $errors->has('existing_inventory_code') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                                @error('existing_inventory_code')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="vendor_guid" class="inline-block mb-2 text-base font-medium">Vendor</label>
                                                <select value="{{ old('vendor_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="vendor_guid" id="vendor_guid">
                                                    @foreach($vendorOptions as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->vendor_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('vendor_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        

                                        

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="img_url" class="inline-block mb-2 text-base font-medium">Image</label>
                                                <input type="file" id="img_url" name="img_url" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                                                @error('img_url')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="dokumen_url" class="inline-block mb-2 text-base font-medium">Document</label>
                                                <input type="file" id="dokumen_url" name="dokumen_url" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                                                @error('dokumen_url')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                                                <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="3"></textarea>
                                                @error('description')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="flex items-center justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelAdd" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

                                        <button id="buttonAdd" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                            <div id="loadingAdd" class="hidden">
                                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                            Save
                                        </button>
                                    </div>
                                </form>
                                
                            </div>
                            <div id="div-edit" class="hidden">
                                <form id="formEdit" class="flex flex-col" action="{{ route('finance-inventory-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                    @csrf
                                    @method('PUT')
                                    <input id="guid" name="guid" type="hidden" />
                                    
                                    <!-- Hidden form fields for edit data -->
                                    <div class="hidden">
                                        <input id="inventories_name_edit" type="text" name="inventories_name_edit">
                                        <input id="brand_edit" type="text" name="brand_edit">
                                        <select name="category_inventories_id_edit" id="category_inventories_id_edit">
                                            @foreach($categories as $item)
                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                            @endforeach
                                        </select>
                                        <select name="status_inventories_id_edit" id="status_inventories_id_edit">
                                            @foreach($statuses as $item)
                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                            @endforeach
                                        </select>
                                        <select name="user_guid_edit" id="user_guid_edit">
                                            @foreach($users as $item)
                                            <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <select id="room_guid_edit" name="room_guid_edit">
                                            <option value="">Select Room</option>
                                            @foreach($rooms as $room)
                                            <option value="{{ $room->guid }}">{{ $room->room_name }}</option>
                                            @endforeach
                                        </select>
                                        <select name="vendor_guid_edit" id="vendor_guid_edit">
                                            @foreach($vendorOptions as $item)
                                            <option value="{{ $item->guid }}">{{ $item->vendor_name }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="purchase_date_edit" id="purchase_date_edit">
                                        <input id="useful_life_edit" type="number" name="useful_life_edit">
                                        <input id="existing_inventory_code_edit" type="text" name="existing_inventory_code_edit">
                                        <input type="text" id="price_edit" name="price_edit">
                                        <input type="text" id="residual_value_edit" name="residual_value_edit">
                                        <textarea id="description_edit" name="description_edit"></textarea>
                                    </div>

                                    <!-- Inventory Details Display -->
                                    <div class="w-full mb-6">
                                        <div class="w-full">
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-1">
                                                <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                                    Inventory Details
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Inventory Name</div>
                                                    <label id="inventories_name_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Brand</div>
                                                    <label id="brand_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Category</div>
                                                    <label id="category_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Status</div>
                                                    <label id="status_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">User</div>
                                                    <label id="user_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Room</div>
                                                    <label id="room_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Vendor</div>
                                                    <label id="vendor_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Purchase Date</div>
                                                    <label id="purchase_date_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Useful Life (years)</div>
                                                    <label id="useful_life_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Existing Inventory Code</div>
                                                    <label id="existing_inventory_code_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Price</div>
                                                    <label id="price_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Residual Value</div>
                                                    <label id="residual_value_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Current Book Value</div>
                                                    <label id="current_book_value_display">-</label>
                                                </div>
                                                <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Accumulated Depreciation</div>
                                                    <label id="current_accumulated_depreciation_display">-</label>
                                                </div>
                                                <div class="col-span-12 flex flex-col">
                                                    <div class="text-slate-400 text-xs">Description</div>
                                                    <label id="description_display">-</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Hidden JSON fields for staged histories -->
                                    <input type="hidden" id="damage_histories_json" name="damage_histories_json">

                                    <!-- Damage Histories Section (Preview) -->
                                    <div class="col-span-12 flex items-center justify-between bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                        <span>Damage Histories</span>
                                        <button type="button" id="btnAddDamageHistory" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                            <i data-lucide="plus" class="inline-block size-3 mr-1"></i>Add
                                        </button>
                                    </div>
                                    <div id="damage_histories_table_container" class="col-span-12 mb-4 hidden">
                                        <!-- Legend for damage histories -->
                                        <div class="mb-3 p-2 bg-gray-50 dark:bg-gray-800 rounded-md text-sm">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex items-center">
                                                    <div class="w-4 h-4 bg-slate-50 dark:bg-slate-700 border rounded mr-2"></div>
                                                    <span class="text-xs text-slate-600 dark:text-slate-300">Saved Records</span>
                                                </div>
                                                <div class="flex items-center">
                                                    <div class="w-4 h-4 bg-blue-50 dark:bg-blue-900/20 border rounded mr-2"></div>
                                                    <span class="text-xs text-slate-600 dark:text-slate-300">New Records (not saved yet)</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="damage_histories_table_wrapper" class="dataTables_wrapper dt-tailwindcss no-footer">
                                            <div id="warpper-scrollbar" class="overflow-x-auto">
                                                <table id="damage_histories_table" class="table-data w-full display hover group dataTable text-sm align-middle whitespace-nowrap">
                                                    <thead class="border-b border-slate-200 dark:border-zink-500">
                                                        <tr class="text-center">
                                                            <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500 whitespace-normal" rowspan="1" colspan="1">Date of Damage</th>
                                                            <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500 whitespace-normal" rowspan="1" colspan="1">Repair Date</th>
                                                            <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500 whitespace-normal" rowspan="1" colspan="1">Status</th>
                                                            <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500 whitespace-normal" rowspan="1" colspan="1">Description</th>
                                                            <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500 whitespace-normal" rowspan="1" colspan="1">Repair Cost</th>
                                                            <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500 whitespace-normal" rowspan="1" colspan="1">User Repair</th>
                                                            <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500 whitespace-normal" rowspan="1" colspan="1">User Last</th>
                                                            <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500 whitespace-normal" rowspan="1" colspan="1">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div id="damage-histories-empty" class="hidden text-center p-3 text-slate-500 dark:text-slate-400">No damage histories found</div>
                                    </div>


                                    <!-- Inline Add Damage History Card (inside edit card) -->
                                    <div id="addDamageHistoryCard" class="card rounded-lg w-full hidden shadow-none">
                                        <div class="card-body rounded-lg w-full">
                                            <div class="mt-4">
                                                <div id="formAddDamageHistory" class="flex flex-col">
                                                    @csrf
                                                    <input type="hidden" id="damage_inventory_guid" name="inventory_guid" />
                                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                        <div class="xl:col-span-6">
                                                            <div>
                                                                <label for="damage_date_of_damage" class="inline-block mb-2 text-base font-medium">Date of Damage<span class="text-red-400">*</span></label>
                                                                <input type="text" name="date_of_damage" id="damage_date_of_damage" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6">
                                                            <div>
                                                                <label for="damage_repair_date" class="inline-block mb-2 text-base font-medium">Repair Date</label>
                                                                <input type="text" name="repair_date" id="damage_repair_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6">
                                                            <div>
                                                                <label for="damage_completion_date_of_repair" class="inline-block mb-2 text-base font-medium">Completion Date of Repair</label>
                                                                <input type="text" name="completion_date_of_repair" id="damage_completion_date_of_repair" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6">
                                                            <div>
                                                                <label for="damage_status_damage_id" class="inline-block mb-2 text-base font-medium">Status</label>
                                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_damage_id" id="damage_status_damage_id">
                                                                    <option value="">- No selected -</option>
                                                                    @foreach($statuses as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6">
                                                            <div>
                                                                <label for="damage_user_repair_guid" class="inline-block mb-2 text-base font-medium">User Repair</label>
                                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="user_repair_guid" id="damage_user_repair_guid">
                                                                    <option value="">- No selected -</option>
                                                                    @foreach($users as $item)
                                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6">
                                                            <div>
                                                                <label for="damage_user_last_guid" class="inline-block mb-2 text-base font-medium">User Last</label>
                                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="user_last_guid" id="damage_user_last_guid">
                                                                    <option value="">- No selected -</option>
                                                                    @foreach($users as $item)
                                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6">
                                                            <div>
                                                                <label for="damage_repair_cost" class="inline-block mb-2 text-base font-medium">Repair Cost</label>
                                                                <input type="text" id="damage_repair_cost" name="repair_cost" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="0">
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-12">
                                                            <div>
                                                                <label for="damage_description" class="inline-block mb-2 text-base font-medium">Description<span class="text-red-400">*</span></label>
                                                                <textarea id="damage_description" name="description" rows="3" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex items-center justify-end gap-2 mt-4">
                                                    <button type="button" id="cancelAddDamageHistory" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-500 dark:hover:bg-zink-500 dark:border-zink-500 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                                    <button type="button" id="btnSaveDamageHistory" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Buttons under histories -->
                                    <div class="card-body rounded-lg w-full">
                                        <div class="flex items-center justify-end gap-2 mt-4">
                                            <button type="button" id="cancel-inventory-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                            <button type="submit" id="buttonEdit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loadingUpdate" class="hidden">
                                                    <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                </div>
                                                Save
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div id="div-view" class="hidden flex flex-col h-full overflow-y-auto">
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="xl:col-span-6 flex items-center">
                                        <div class="ml-2 flex flex-col justify-center items-start">
                                            <h5 id="name_view" class="mb-1"></h5>
                                            <div class="flex space-x-2">
                                                <label id="user_view" class="text-slate-400"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col justify-center items-center border-l border-gray-300 pl-5">
                                        <div class="flex w-full">
                                            <div class="text-slate-400 mr-2 w-14">Code:</div>
                                            <label id="code_view">-</label>
                                        </div>
                                        <div class="flex w-full mt-2">
                                            <div class="text-slate-400 mr-2 w-16">Status:</div>
                                            <div id="status_view">-</div>
                                        </div>
                                        <div class="flex w-full mt-2">
                                            <div class="text-slate-400 mr-2 w-16">Vendor:</div>
                                            <div id="vendor_view">-</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- General Information Section -->
                                <div class="w-full mb-6 p-4">
                                    <div class="w-full">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-1">
                                            <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                                General Information
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Vendor</div>
                                                <label id="vendor_view_2">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Category</div>
                                                <label id="category_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">User</div>
                                                <label id="user_view_2">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Brand</div>
                                                <label id="brand_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Purchase Date</div>
                                                <label id="purchase_date_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Price</div>
                                                <label id="price_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Useful Life (years)</div>
                                                <label id="useful_life_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Current Book Value</div>
                                                <label id="current_book_value_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Residual Value</div>
                                                <label id="residual_value_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Accumulated Depreciation</div>
                                                <label id="current_accumulated_depreciation_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                                <div class="text-slate-400 text-xs">Existing Inventory Code</div>
                                                <label id="existing_inventory_code_view">-</label>
                                            </div>
                                            <div class="col-span-12 flex flex-col">
                                                <div class="text-slate-400 text-xs">Description</div>
                                                <label id="description_view">-</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Damage Histories Section -->
                                <div class="w-full p-4">
                                    <div class="w-full">
                                        <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium">
                                            Damage History
                                        </div>
                                        <div class="mt-4">
                                            <div id="damage_histories_view_table_container" class="col-span-12 mb-4 hidden">
                                                <div class="overflow-x-auto">
                                                <table id="damage_histories_view_table" class="table-data w-full display hover group">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th>Date of Damage</th>
                                                            <th>Repair Date</th>
                                                            <th>Status</th>
                                                            <th>Description</th>
                                                            <th>Repair Cost</th>
                                                            <th>User Repair</th>
                                                            <th>User Last</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                                                </table>
                                                </div>
                                            </div>
                                            <div id="damage-histories-view-empty" class="text-center p-3 text-slate-500 dark:text-slate-400 hidden">No damage histories found</div>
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
                                <label for="office_filter" class="inline-block mb-2 text-base font-medium">Office</label>
                                <select value="{{ old('office_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="office_filter" id="office_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($offices as $item)
                                    <option value="{{ $item->guid }}">{{ $item->office_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Client</label>
                                <select value="{{ old('client_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="client_filter" id="client_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($clients as $item)
                                    <option value="{{ $item->guid }}">{{ $item->client_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">PIC</label>
                                <select value="{{ old('pic_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="pic_filter" id="pic_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($users as $item)
                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                                <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($types as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Category</label>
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
                                    @foreach($status as $item)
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


        <!-- Add Damage History End -->
    </div>
    <!-- Content End -->
    

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- apexcharts js -->
    <script src="{{ asset( './assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

    <script>
            // Global error handler
            window.addEventListener('error', function(e) {
                console.error('Global JavaScript Error:', e.error);
                console.error('Error details:', e.filename, e.lineno, e.colno);
                
                // Reset loading state on any error
                var loadingElement = document.getElementById('loadingSave');
                var saveButton = document.getElementById('save-inventory-edit');
                
                if (loadingElement) {
                    loadingElement.classList.add('hidden');
                }
                if (saveButton) {
                    saveButton.disabled = false;
                }
            });
            
            // Unhandled promise rejection handler
            window.addEventListener('unhandledrejection', function(e) {
                console.error('Unhandled Promise Rejection:', e.reason);
                
                // Reset loading state on promise rejection
                var loadingElement = document.getElementById('loadingSave');
                var saveButton = document.getElementById('save-inventory-edit');
                
                if (loadingElement) {
                    loadingElement.classList.add('hidden');
                }
                if (saveButton) {
                    saveButton.disabled = false;
                }
            });

            $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            try {
                if (!access || !access['finance-inventory']) {
                    access = access || {};
                    access['finance-inventory'] = { is_read: 0, is_update: 0, is_delete: 0, is_create: 0 };
                }
            } catch(e) {
                access = { 'finance-inventory': { is_read: 0, is_update: 0, is_delete: 0, is_create: 0 } };
            }
            const urlParams = new URLSearchParams(window.location.search);
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var officeSelected = null;
            var companySelected = null;
            var clientSelected = null;
            var picSelected = null;
            var networkSelected = null;
            var statusSelected = null;
            var typeSelected = null;
            var categorySelected = null;
            var topSelected = null;
            var senderSelected = null;
            var portofolioSelected = null;
            var categoryLabels = @json($categoryLabels);
            var categoryData = @json($categoryData);
            var roomLabels = @json($roomLabels);
            var roomData = @json($roomData);
            var monthlyLabels = @json($monthlyLabels);
            var monthlyData = @json($monthlyData);
            var stackedCategoryLabels = @json($stackedCategoryLabels);
            var stackedPriceData = @json($stackedPriceData);
            var stackedResidualData = @json($stackedResidualData);
            var depreciationLabels = @json($depreciationLabels);
            var depreciationData = @json($depreciationData);
            var vendorCountLabels = @json($vendorCountLabels);
            var vendorCountData = @json($vendorCountData);
            var vendorValueLabels = @json($vendorValueLabels);
            var vendorValueData = @json($vendorValueData);

            failedInsert();
            failedEdit();

            initialDataTable(false);

            //ACTION BUTTON IN DATATABLE
            console.log('Setting up action buttons for datatable');
            
            // Debug: Check if action buttons exist in DOM
            setTimeout(function() {
                console.log('=== DOM ELEMENTS CHECK ===');
                console.log('View buttons found:', $('.view-data').length);
                console.log('Edit buttons found:', $('.edit-data').length);
                console.log('Delete buttons found:', $('.delete-data').length);
                console.log('All action buttons:', $('[data-guid]').length);
                
                // Check if buttons have proper data attributes
                $('[data-guid]').each(function(index) {
                    console.log(`Button ${index}:`, {
                        element: this,
                        guid: $(this).data('guid'),
                        classes: this.className,
                        href: this.href
                    });
                });
            }, 1000);
            
            // Direct event binding as fallback
            $(document).on('click', '.view-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                console.log('=== VIEW BUTTON CLICKED ===');
                console.log('View button clicked, guid:', guid);
                console.log('Element:', this);
                console.log('viewData function available:', typeof viewData);
                if (typeof viewData === 'function') {
                    viewData(guid);
                } else {
                    console.error('viewData function not available');
                }
            });
            
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                console.log('=== EDIT BUTTON CLICKED ===');
                console.log('Edit button clicked, guid:', guid);
                console.log('Element:', this);
                console.log('editData function available:', typeof editData);
                if (typeof editData === 'function') {
                    editData(guid);
                } else {
                    console.error('editData function not available');
                }
            });
            
            try {
                // Wait for functions to be available
                setTimeout(function() {
                    if (typeof actionButtonDatatableClick === 'function') {
                        actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null);
                        actionButtonDatatableClick('basic_tables', 'view-data', 'view', null);
                        actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('finance-inventory-view-data') }}");
                        console.log('Action buttons setup completed');
                    } else {
                        console.error('actionButtonDatatableClick function not available');
                    }
                    
                    // Double check that editData is available
                    if (typeof window.editData === 'function') {
                        console.log('window.editData is available');
                    } else {
                        console.error('window.editData is not available');
                    }
                }, 200);
            } catch (e) { console.error('Failed to bind action buttons', e); }
            //END

            // Charts removed on this page per requirements

            //FORMAT PRICE
            try {
                inputDecimal('price');
            } catch (e) { console.error('Error initializing inputDecimal for price:', e); }
            
            try {
                inputDecimal('price_edit');
            } catch (e) { console.error('Error initializing inputDecimal for price_edit:', e); }
            
            // inputDecimal('residual_value'); // Field not available in damage histories page
            
            try {
                inputDecimal('residual_value_edit');
            } catch (e) { console.error('Error initializing inputDecimal for residual_value_edit:', e); }
            
            // inputDecimal('damage_repair_cost'); // Moved to form initialization
            //END

            //ENABLE DATE
            if ($('#sender_guid').length) {
                $('#sender_guid').on('change', function() {
                    $('#quotation_publish').prop('disabled', false);
                    flatpickr(document.getElementById("quotation_publish"), {
                        altInput: true,
                        altFormat: "d M Y",
                        dateFormat: "Y-m-d"
                    });
                });
            }

            if ($('#sender_guid_edit').length) {
                $('#sender_guid_edit').on('change', function() {
                    $('#quotation_publish_edit').prop('disabled', false);
                    flatpickr(document.getElementById("quotation_publish_edit"), {
                        altInput: true,
                        altFormat: "d M Y",
                        dateFormat: "Y-m-d"
                    });
                });
            }
            //END

            //ACTION DISABLE QUOTATION PUBLISH
            $(document).on('mousedown', '.choices__button', function() {
                $('#quotation_publish').val('');
                $('#quotation_publish').prop('disabled', true);

                $('#quotation_publish_edit').val('');
                $('#quotation_publish_edit').prop('disabled', true);

                flatpickr(document.getElementById("quotation_publish"), {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d"
                });

                flatpickr(document.getElementById("quotation_publish_edit"), {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d"
                });
            });

            // Vendor dropdown is parameter-based; no extra info fields now

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            // Open add drawer on button click without navigating
            if ($('#btnAddData').length) {
                $('#btnAddData').on('click', function (e) {
                    e.preventDefault();
                    openDrawerAdd();
                });
            }

            function openDrawerAdd() {
                // Initialize inventory-specific choices
                if (document.getElementById("category_inventories_id")) {
                    renderChoices("category_inventories_id", 'Select Category', false, null);
                }
                if (document.getElementById("status_inventories_id")) {
                    renderChoices("status_inventories_id", 'Select Status', false, null);
                }
                if (document.getElementById("vendor_guid")) {
                    renderChoices("vendor_guid", 'Select Vendor', false, null);
                }
                if (document.getElementById("room_guid")) {
                    renderChoices("room_guid", 'Select Room', true, null);
                }

                hideShowCard('Add Data', 'add');
            }

            try {
                if (urlParams.has("edit")) {
                    const guid = urlParams.get("edit");
                    if (guid) { editData(guid); }
                }

                if (urlParams.has("view")) {
                    const guid = urlParams.get("view");
                    if (guid) { viewData(guid); }
                }
            } catch (e) {
                console.error('Error handling URL params', e);
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                var route = "{{ route('finance-inventory-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                swal(route, guid);
            }

            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices("office_filter", 'Select Office', true, null);
                renderChoices("client_filter", 'Select Client', true, null);
                renderChoices("pic_filter", 'Select PIC', true, null);
                renderChoices("type_filter", 'Select Type', true, null);
                renderChoices("category_filter", 'Select Category', true, null);
                renderChoices("status_filter", 'Select Status', true, null);
            });

            $(document).on('click', '#apply-filter', function(e) {
                if (($('#office_filter').val() != '') || ($('#client_filter').val() != '') || ($('#pic_filter').val() != '') || ($('#status_filter').val() != '') || ($('#type_filter').val() != '') || ($('#category_filter').val() != '')) {

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                } else {

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                }
            });
            //END

            //FUNCTION
            function initialDataTable(isFilter) {

                let url = "{{ route('finance-inventory-datatable-data') }}";
                let listFilter = ['category', 'status', 'user', 'vendor'];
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


                            html += '<div class="grow">';
                            html += '<h6>' + (data['inventories_name'] ?? '-') + '</h6>';
                            html += '<p class="text-slate-400 dark:text-slate-200">' + (data['brand'] ?? '-') + '</p>';
                            html += '</div>';

                            return html;
                        }
                    },
                    {
                        data: 'existing_inventory_code',
                        orderable: false,
                        render: function(data, type, row) {
                            return row['existing_inventory_code'] ?? '-';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            let html = '';
                            html += '<div class="grow">'
                            html += '<p>' + (data['vendor'] != null ? (data['vendor']['vendor_name'] ?? "-") : "-") + '</p>'
                            html += '</div>'

                            return html;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return (!data['status']['value3'] && data['status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['status']['icon'] + '" class="size-3 mr-1.5"></i>' + data['status']['value1'] + '</span>' : (!data['status']['value3'] && !data['status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['status']['value1'] + '</span>' : (data['status']['value3'] && data['status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['status']['value3'] + '; color:' + data['status']['value2'] + '"><i data-lucide="' + data['status']['icon'] + '" class="size-3 mr-1.5"></i>' + data['status']['value1'] + '</span>' : (data['status']['value3'] && !data['status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['status']['value3'] + '; color:' + data['status']['value2'] + '">' + data['status']['value1'] + '</span>' : '-';
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            let html = '';

                            let route = "{{ route('finance-inventory-view-data') }}?view=" + data['guid'];
                            html += `
                                    <div class="flex justify-center items-center">
                                        <div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                            if (access['finance-inventory']['is_read'] == true) {
                                html += `<li>
                                                        <a href="${route}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                            }

                            if (access['finance-inventory']['is_update'] == true) {
                                html += `<li>
                                            <a href="{{ route('finance-inventory-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                            }

                            if (access['finance-inventory']['is_delete'] == true) {
                                const delRoute = "{{ route('finance-inventory-delete-data', ['guid' => 'GUID']) }}".replace('GUID', data['guid']);
                                html += `<li>
                                            <a href="${delRoute}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                            </a>
                                        </li>`;
                            }

                            html += '</div>'

                            return html;
                        },
                        orderable: false,
                        searchable: false
                    },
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

            function viewData(guid) {
                console.log('viewData called with guid:', guid);
                console.log('Current page elements check:');
                console.log('- #div-view exists:', $('#div-view').length > 0);
                console.log('- #div-edit exists:', $('#div-edit').length > 0);
                console.log('- #div-add exists:', $('#div-add').length > 0);
                
                var route = "{{ route('finance-inventory-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                console.log('Fetching data from route:', route);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        console.log('Data received:', response);
                        const data = response.data;

                        $('#name_view').text(data.inventories_name ?? '-');
                        $('#code_view').text(data.existing_inventory_code ?? '-');

                        // status badge from parameter_details like in table
                        if (data.status) {
                            let s = data.status;
                            let html = (!s.value3 && s.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="'+ s.icon +'" class="size-3 mr-1.5"></i>'+ s.value1 +'</span>' : (!s.value3 && !s.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">'+ s.value1 +'</span>' : (s.value3 && s.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:'+ s.value3 +'; color:'+ s.value2 +'"><i data-lucide="'+ s.icon +'" class="size-3 mr-1.5"></i>'+ s.value1 +'</span>' : (s.value3 && !s.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:'+ s.value3 +'; color:'+ s.value2 +'">'+ s.value1 +'</span>' : '-';
                            $('#status_view').html(html);
                        } else {
                            $('#status_view').html('-');
                        }

                        lucide.createIcons();

                        $('#vendor_view').text(data.vendor ? (data.vendor.vendor_name ?? '-') : '-');
                        $('#vendor_view_2').text(data.vendor ? (data.vendor.vendor_name ?? '-') : '-');
                        $('#user_view').text(data.user ? (data.user.name ?? '-') : '-');
                        $('#user_view_2').text(data.user ? (data.user.name ?? '-') : '-');
                        $('#category_view').text(data.category ? (data.category.value1 ?? '-') : '-');
                        $('#brand_view').text(data.brand ?? '-');
                        $('#purchase_date_view').text(data.purchase_date ?? '-');
                        let priceStr = (data.price ?? 0).toString();
                        $('#price_view').text('Rp. ' + priceStr.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                        $('#useful_life_view').text((data.useful_life ?? 0) + ' years');
                        let residualStr = (data.residual_value ?? 0).toString();
                        $('#residual_value_view').text('Rp. ' + residualStr.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                        
                        // Display current depreciation values
                        $('#current_book_value_view').text('Rp. ' + ((data.current_book_value ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.')));
                        $('#current_accumulated_depreciation_view').text('Rp. ' + ((data.current_accumulated_depreciation ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.')));
                        $('#existing_inventory_code_view').text(data.existing_inventory_code ?? '-');
                        $('#description_view').text(data.description ?? '-');

                        // Load damage histories for view
                        loadDamageHistoriesView(data.guid);

                        console.log('Calling hideShowCard for view');
                        console.log('hideShowCard function available:', typeof hideShowCard);
                        console.log('Elements before hideShowCard:');
                        console.log('- #div-dashboard visible:', !$('#div-dashboard').hasClass('hidden'));
                        console.log('- #div-view visible:', !$('#div-view').hasClass('hidden'));
                        console.log('- #div-edit visible:', !$('#div-edit').hasClass('hidden'));
                        console.log('- #div-add visible:', !$('#div-add').hasClass('hidden'));
                        
                        if (typeof hideShowCard === 'function') {
                            hideShowCard('Inventory Details', 'view');
                            console.log('hideShowCard called successfully');
                            
                            // Check elements after hideShowCard
                            setTimeout(function() {
                                console.log('Elements after hideShowCard:');
                                console.log('- #div-dashboard visible:', !$('#div-dashboard').hasClass('hidden'));
                                console.log('- #div-view visible:', !$('#div-view').hasClass('hidden'));
                                console.log('- #div-edit visible:', !$('#div-edit').hasClass('hidden'));
                                console.log('- #div-add visible:', !$('#div-add').hasClass('hidden'));
                            }, 100);
                        } else {
                            console.error('hideShowCard function not available');
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(guid) {
                console.log('editData called with guid:', guid);
                console.log('Current page elements check:');
                console.log('- #div-view exists:', $('#div-view').length > 0);
                console.log('- #div-edit exists:', $('#div-edit').length > 0);
                console.log('- #div-add exists:', $('#div-add').length > 0);
                
                if (failedDataEdit == null) {

                    var route = "{{ route('finance-inventory-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                    console.log('Fetching data for edit from route:', route);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            console.log('Edit data received:', response);
                            const data = response.data;
                            $('#guid').val(data.guid);

                            $('#inventories_name_edit').val(data.inventories_name ?? '');
                            $('#brand_edit').val(data.brand ?? '');
                            $('#purchase_date_edit').val(data.purchase_date ?? '');
                            flatpickr(document.getElementById('purchase_date_edit'), {
                                altInput: true,
                                altFormat: 'd M Y',
                                dateFormat: 'Y-m-d',
                                defaultDate: data.purchase_date ?? null,
                            });

                            renderChoices('category_inventories_id_edit', 'Select Category', false, data.category_inventories_id);
                            renderChoices('status_inventories_id_edit', 'Select Status', false, data.status_inventories_id);
                            renderChoices('vendor_guid_edit', 'Select Vendor', false, data.vendor_guid);
                            renderChoices('user_guid_edit', 'Select User', false, data.user_guid ?? (data.user ? data.user.guid : null));
                            renderChoices('room_guid_edit', 'Select Room', true, data.room_guid ?? null);
                            $('#price_edit').val((data.price ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            $('#residual_value_edit').val((data.residual_value ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            $('#useful_life_edit').val(data.useful_life ?? 0);
                            $('#existing_inventory_code_edit').val(data.existing_inventory_code ?? '');

                            $('#description_edit').val(data.description ?? '');

                            // Set display values for inventory details
                            $('#inventories_name_display').text(data.inventories_name ?? '-');
                            $('#brand_display').text(data.brand ?? '-');
                            $('#category_display').text(data.category ? (data.category.value1 ?? '-') : '-');
                            $('#status_display').text(data.status ? (data.status.value1 ?? '-') : '-');
                            $('#user_display').text(data.user ? (data.user.name ?? '-') : '-');
                            $('#room_display').text(data.room ? (data.room.room_name ?? '-') : '-');
                            $('#vendor_display').text(data.vendor ? (data.vendor.vendor_name ?? '-') : '-');
                            $('#purchase_date_display').text(data.purchase_date ?? '-');
                            $('#useful_life_display').text((data.useful_life ?? 0) + ' years');
                            $('#existing_inventory_code_display').text(data.existing_inventory_code ?? '-');
                            
                            let priceStrEdit = (data.price ?? 0).toString();
                            $('#price_display').text('Rp ' + priceStrEdit.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            let residualStrEdit = (data.residual_value ?? 0).toString();
                            $('#residual_value_display').text('Rp ' + residualStrEdit.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            // Display current depreciation values
                            $('#current_book_value_display').text('Rp ' + ((data.current_book_value ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.')));
                            $('#current_accumulated_depreciation_display').text('Rp ' + ((data.current_accumulated_depreciation ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.')));
                            
                            $('#description_display').text(data.description ?? '-');

                            // Initialize preview tables with current DB data as staged items
                            $.get("{{ route('finance-inventory-damage-histories', ['guid' => 'GUID']) }}".replace('GUID', data.guid))
                            .done(function(damageRes) {
                                stagedDamageHistories = (damageRes.data || []).map(function(h){
                                    var cost = h.repair_cost != null ? parseInt(h.repair_cost, 10) : null;
                                    return {
                                        guid: h.guid || null,
                                        inventory_guid: data.guid,
                                        date_of_damage: h.date_of_damage || null,
                                        description: h.description || null,
                                        repair_date: h.repair_date || null,
                                        completion_date_of_repair: h.completion_date_of_repair || null,
                                        repair_cost: cost,
                                        repair_cost_label: cost != null ? ('Rp ' + cost.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')) : 'Rp 0',
                                        status_damage_id: h.status_damage_id || null,
                                        status_damage_name: h.status_damage ? h.status_damage.value1 : null,
                                        user_repair_guid: h.user_repair ? h.user_repair.guid : null,
                                        user_repair_name: h.user_repair ? h.user_repair.name : null,
                                        user_last_guid: h.user_last ? h.user_last.guid : null,
                                        user_last_name: h.user_last ? h.user_last.name : null,
                                        
                                    };
                                });
                                renderDamagePreview();
                            });

                            console.log('Calling hideShowCard for edit');
                            console.log('hideShowCard function available:', typeof hideShowCard);
                            console.log('Elements before hideShowCard:');
                            console.log('- #div-dashboard visible:', !$('#div-dashboard').hasClass('hidden'));
                            console.log('- #div-view visible:', !$('#div-view').hasClass('hidden'));
                            console.log('- #div-edit visible:', !$('#div-edit').hasClass('hidden'));
                            console.log('- #div-add visible:', !$('#div-add').hasClass('hidden'));
                            
                            if (typeof hideShowCard === 'function') {
                                hideShowCard('Edit Data', 'edit');
                                console.log('hideShowCard called successfully');
                                
                                // Check elements after hideShowCard
                                setTimeout(function() {
                                    console.log('Elements after hideShowCard:');
                                    console.log('- #div-dashboard visible:', !$('#div-dashboard').hasClass('hidden'));
                                    console.log('- #div-view visible:', !$('#div-view').hasClass('hidden'));
                                    console.log('- #div-edit visible:', !$('#div-edit').hasClass('hidden'));
                                    console.log('- #div-add visible:', !$('#div-add').hasClass('hidden'));
                                }, 100);
                            } else {
                                console.error('hideShowCard function not available');
                            }
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                }
            }

            function failedInsert() {
                if (failedData) {
                    openDrawerAdd();
                }
            }

            function failedEdit() {
                if (failedDataEdit) {
                    hideShowCard('Edit Data', 'edit');
                }
            }

            function openModalFilter() {
                renderChoices("office_filter", 'Select Office', true, $('#office_filter').val());
                renderChoices("client_filter", 'Select Client', true, $('#client_filter').val());
                renderChoices("pic_filter", 'Select PIC', true, $('#pic_filter').val());
                renderChoices("type_filter", 'Select Type', true, $('#type_filter').val());
                renderChoices("category_filter", 'Select Category', true, $('#category_filter').val());
                renderChoices("status_filter", 'Select Status', true, $('#status_filter').val());
                toggleElementState('filterModal', true, 0);
            }

            // Damage staging arrays
            var stagedDamageHistories = [];

            function syncHiddenHistories() {
                var jsonField = document.getElementById('damage_histories_json');
                if (jsonField) {
                    jsonField.value = JSON.stringify(stagedDamageHistories);
                } else {
                    console.error('damage_histories_json field not found');
                }
            }

            function renderDamagePreview() {
                destroyIfExists('#damage_histories_table');
                var tbody = $('#damage_histories_table tbody');
                tbody.empty();
                if (stagedDamageHistories.length > 0) {
                    $('#damage-histories-empty').addClass('hidden');
                    $('#damage_histories_table_container').removeClass('hidden');
                    stagedDamageHistories.forEach(function(h, idx) {
                        var tr = $('<tr></tr>');
                        // Apply template row classes (stripe/hover/selected)
                        tr.addClass('group-[.stripe]:even:bg-slate-50 group-[.stripe]:dark:even:bg-zink-600 transition-all duration-150 ease-linear group-[.hover]:hover:bg-slate-50 dark:group-[.hover]:hover:bg-zink-600 [&.selected]:bg-custom-500 dark:[&.selected]:bg-custom-500 [&.selected]:text-custom-50 dark:[&.selected]:text-custom-50');

                        // Add visual indication for saved vs new items
                        if (h.guid) {
                            tr.addClass('bg-slate-50 dark:bg-slate-700'); // Saved items have different background
                        } else {
                            tr.addClass('bg-blue-50 dark:bg-blue-900/20'); // New items have blue tint
                        }
                        // Append cells with template cell classes
                        var tdBase = ' p-3 group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 whitespace-normal';
                        tr.append('<td class="text-center' + tdBase + '">' + (h.date_of_damage || '-') + '</td>');
                        tr.append('<td class="text-center' + tdBase + '">' + (h.repair_date || '-') + '</td>');
                        tr.append('<td class="' + tdBase.trim() + '">' + (h.status_damage_name || '-') + '</td>');
                        tr.append('<td class="' + tdBase.trim() + '">' + (h.description || '-') + '</td>');
                        tr.append('<td class="text-right' + tdBase + '">' + (h.repair_cost_label || 'Rp 0') + '</td>');
                        tr.append('<td class="' + tdBase.trim() + '">' + (h.user_repair_name || '-') + '</td>');
                        tr.append('<td class="' + tdBase.trim() + '">' + (h.user_last_name || '-') + '</td>');
                        var actionHtmlD = '';
                        actionHtmlD += '<td class="text-center' + tdBase + '">';
                        actionHtmlD += '  <div class="flex justify-center items-center">';
                        
                        if (h.guid) {
                            // Saved items show a "saved" indicator instead of delete button
                            actionHtmlD += '    <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Saved</span>';
                        } else {
                            // New items show delete button
                            actionHtmlD += '    <div class="relative dropdown">';
                            actionHtmlD += '      <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">';
                            actionHtmlD += '        <i data-lucide="more-horizontal" class="size-3"></i>';
                            actionHtmlD += '      </button>';
                            actionHtmlD += '      <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">';
                            actionHtmlD += '        <li><a href="#" class="block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-action="remove-damage" data-index="'+idx+'"><i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete</a></li>';
                            actionHtmlD += '      </ul>';
                            actionHtmlD += '    </div>';
                        }
                        
                        actionHtmlD += '  </div>';
                        actionHtmlD += '</td>';
                        tr.append(actionHtmlD);
                        tbody.append(tr);
                    });
                    initDataTableBasic('#damage_histories_table');
                } else {
                    $('#damage_histories_table_container').addClass('hidden');
                    $('#damage-histories-empty').removeClass('hidden');
                }
                syncHiddenHistories();
            }


            // Damage History handlers (changed to staging)
            
            // Debug: Check if elements exist
            setTimeout(function() {
                console.log('=== ELEMENT CHECK ===');
                console.log('Button btnAddDamageHistory exists:', $('#btnAddDamageHistory').length);
                console.log('Form addDamageHistoryCard exists:', $('#addDamageHistoryCard').length);
                console.log('Button element:', document.getElementById('btnAddDamageHistory'));
                console.log('Form element:', document.getElementById('addDamageHistoryCard'));
            }, 2000);

            $(document).on('click', '#btnAddDamageHistory', function() {
                console.log('=== ADD DAMAGE HISTORY BUTTON CLICKED ===');
                
                const formElement = document.getElementById('addDamageHistoryCard');
                console.log('Form element found:', formElement !== null);
                
                if (formElement) {
                    // Remove hidden class to show the form (simple approach like usage histories)
                    formElement.classList.remove('hidden');
                    console.log('Form should now be visible');
                    
                    // Hide edit form buttons
                    $('#cancel-inventory-edit, #buttonEdit').addClass('hidden');
                    console.log('Edit form buttons hidden');
                } else {
                    console.error('Form element not found!');
                }
                
                $('#damage_inventory_guid').val($('#guid').val());
                // Initialize choices for damage history modal
                try {
                    renderChoices('damage_status_damage_id', 'Select Status Damage', true, null);
                } catch (e) { console.error('Error initializing renderChoices for damage_status_damage_id:', e); }
                
                try {
                    renderChoices('damage_user_repair_guid', 'Select User Repair', true, null);
                } catch (e) { console.error('Error initializing renderChoices for damage_user_repair_guid:', e); }
                
                try {
                    renderChoices('damage_user_last_guid', 'Select User Last', true, null);
                } catch (e) { console.error('Error initializing renderChoices for damage_user_last_guid:', e); }
                
                // Initialize flatpickr for date fields
                setTimeout(function() {
                    if (document.getElementById('damage_date_of_damage')) {
                        try {
                            flatpickr(document.getElementById('damage_date_of_damage'), {
                                altInput: true,
                                altFormat: 'd M Y',
                                dateFormat: 'Y-m-d'
                            });
                        } catch (e) {
                            console.error('Error initializing flatpickr for damage_date_of_damage:', e);
                        }
                    }
                    if (document.getElementById('damage_repair_date')) {
                        try {
                            flatpickr(document.getElementById('damage_repair_date'), {
                                altInput: true,
                                altFormat: 'd M Y',
                                dateFormat: 'Y-m-d'
                            });
                        } catch (e) {
                            console.error('Error initializing flatpickr for damage_repair_date:', e);
                        }
                    }
                    if (document.getElementById('damage_completion_date_of_repair')) {
                        try {
                            flatpickr(document.getElementById('damage_completion_date_of_repair'), {
                                altInput: true,
                                altFormat: 'd M Y',
                                dateFormat: 'Y-m-d'
                            });
                        } catch (e) {
                            console.error('Error initializing flatpickr for damage_completion_date_of_repair:', e);
                        }
                    }
                }, 100);
                
                // Initialize inputDecimal for repair cost field
                if (document.getElementById('damage_repair_cost')) {
                    try {
                        inputDecimal('damage_repair_cost');
                    } catch (e) {
                        console.error('Error initializing inputDecimal for damage_repair_cost:', e);
                    }
                }
                
                // Hide other elements (simple approach like usage histories)
                document.getElementById('damage_histories_table_container').classList.add('hidden');
                document.getElementById('damage-histories-empty').classList.add('hidden');
                // Hide main Save/Cancel while inline add is open
                $('#save-inventory-edit, #cancel-inventory-edit').addClass('hidden');
                
                console.log('Add damage history form should now be visible');
            });

            // Save Damage History (stage only; persist on Save Edit)
            $(document).on('click', '#btnSaveDamageHistory', function() {
                var guid = $('#damage_inventory_guid').val() || $('#guid').val() || null;
                var repairRaw = ($('#damage_repair_cost').val() || '').toString();
                var repairNum = repairRaw ? parseInt(repairRaw.replace(/[^0-9]/g, ''), 10) : null;
                var statusDamageId = $('#damage_status_damage_id').val();
                var userRepairGuid = $('#damage_user_repair_guid').val();
                var userLastGuid = $('#damage_user_last_guid').val();
                var payload = {
                    inventory_guid: guid,
                    date_of_damage: $('#damage_date_of_damage').val() || null,
                    description: $('#damage_description').val() || null,
                    repair_date: $('#damage_repair_date').val() || null,
                    completion_date_of_repair: $('#damage_completion_date_of_repair').val() || null,
                    repair_cost: repairNum,
                    repair_cost_label: repairNum != null ? ('Rp ' + repairNum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')) : 'Rp 0',
                    status_damage_id: statusDamageId || null,
                    status_damage_name: statusDamageId ? $('#damage_status_damage_id option:selected').text() : null,
                    user_repair_guid: userRepairGuid || null,
                    user_repair_name: userRepairGuid ? $('#damage_user_repair_guid option:selected').text() : null,
                    user_last_guid: userLastGuid || null,
                    user_last_name: userLastGuid ? $('#damage_user_last_guid option:selected').text() : null
                };

                if (!payload.inventory_guid) { alert('Inventory is required'); return; }
                if (!payload.date_of_damage) { alert('Date of Damage is required'); return; }
                if (!payload.description) { alert('Description is required'); return; }

                stagedDamageHistories.push(payload);
                syncHiddenHistories();
                
                // Hide the form properly (simple approach like usage histories)
                document.getElementById('addDamageHistoryCard').classList.add('hidden');
                
                var form = document.getElementById('formAddDamageHistory');
                if (form && typeof form.reset === 'function') { form.reset(); }
                renderDamagePreview();
                if (stagedDamageHistories.length > 0) {
                    document.getElementById('damage_histories_table_container').classList.remove('hidden');
                    document.getElementById('damage-histories-empty').classList.add('hidden');
                }
                // Show main Save/Cancel again
                $('#buttonEdit, #cancel-inventory-edit').removeClass('hidden');
            });


            $(document).on('click', '#cancelAddDamageHistory', function(){
                // Simple approach like usage histories
                document.getElementById('addDamageHistoryCard').classList.add('hidden');
                
                if (stagedDamageHistories.length > 0) {
                    document.getElementById('damage_histories_table_container').classList.remove('hidden');
                } else {
                    document.getElementById('damage-histories-empty').classList.remove('hidden');
                }
                // Show main Save/Cancel again
                $('#buttonEdit, #cancel-inventory-edit').removeClass('hidden');
            });

            // Remove handlers for preview rows
            $(document).on('click', '[data-action="remove-damage"]', function(e) {
                e.preventDefault();
                var idx = parseInt($(this).attr('data-index'), 10);
                if (!isNaN(idx) && idx < stagedDamageHistories.length) {
                    var item = stagedDamageHistories[idx];
                    // Only allow removal of items that don't have guid (new items not yet saved)
                    if (!item.guid) {
                        stagedDamageHistories.splice(idx, 1);
                        renderDamagePreview();
                    } else {
                        // Show message that saved items cannot be deleted from here
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Cannot Delete',
                                text: 'This damage history is already saved and cannot be deleted from here. Please use the main damage histories management to delete saved records.'
                            });
                        } else {
                            alert('This damage history is already saved and cannot be deleted from here.');
                        }
                    }
                }
                $('.dropdown-menu, .dropdown-menu-action').addClass('hidden').removeClass('block');
            });

            // Sync staged data before submit - using global handler from index.js
            $('#formEdit').on('submit', function(e) {
                console.log('=== FORM EDIT SUBMISSION STARTED ===');
                console.log('Staged damage histories:', stagedDamageHistories);
                
                // Ensure hidden fields are not disabled before submit
                try {
                    $('#formEdit .hidden input, #formEdit .hidden select, #formEdit .hidden textarea').prop('disabled', false);
                    console.log('Hidden fields enabled successfully');
                } catch (e) {
                    console.error('Error enabling hidden fields:', e);
                }
                
                // Sync staged histories
                syncHiddenHistories();
                
                // Debug: Check JSON field value
                var jsonField = document.getElementById('damage_histories_json');
                if (jsonField) {
                    console.log('Synced damage histories JSON:', jsonField.value);
                } else {
                    console.error('damage_histories_json field not found for logging');
                }
                
                // Check if form has required data
                var guid = $('#guid').val();
                console.log('GUID value:', guid);
                
                if (!guid) {
                    e.preventDefault();
                    alert('Error: Inventory GUID is missing');
                    return false;
                }
                
                // Debug: Check all form data
                try {
                    var formData = new FormData(this);
                    console.log('=== FORM DATA DEBUG ===');
                    for (var pair of formData.entries()) {
                        console.log(pair[0] + ': ' + pair[1]);
                    }
                } catch (e) {
                    console.error('Error creating FormData:', e);
                }
                
                // Check if form has all required fields
                var requiredFields = [
                    'inventories_name_edit',
                    'category_inventories_id_edit', 
                    'status_inventories_id_edit',
                    'price_edit'
                ];
                
                console.log('=== REQUIRED FIELDS CHECK ===');
                var missingFields = [];
                requiredFields.forEach(function(fieldName) {
                    var field = document.querySelector('[name="' + fieldName + '"]');
                    var value = field ? field.value : null;
                    console.log(fieldName + ':', value);
                    if (!value || value.trim() === '') {
                        missingFields.push(fieldName);
                    }
                });
                
                if (missingFields.length > 0) {
                    e.preventDefault();
                    alert('Error: Missing required fields: ' + missingFields.join(', '));
                    return false;
                }
                
                console.log('Form submission proceeding with GUID:', guid);
                console.log('Form will submit to:', this.action);
            });
            

            // Cancel edit: only clear new staged histories (keep existing ones from DB)
            $(document).on('click', '#cancel-inventory-edit', function(e){
                e.preventDefault();
                // Only remove staged items that don't have guid (new items not yet saved)
                stagedDamageHistories = stagedDamageHistories.filter(function(item) {
                    return item.guid && item.guid !== null;
                });
                syncHiddenHistories();
                // Navigate back to damage histories list page
                window.location.href = "{{ route('finance-inventory-damage-histories-index') }}";
            });

            function destroyIfExists(tableSelector) {
                if ($.fn.DataTable.isDataTable(tableSelector)) {
                    $(tableSelector).DataTable().clear().destroy();
                }
            }

            function initDataTableBasic(tableSelector) {
                $(tableSelector).DataTable({
                    destroy: true,
                    processing: false,
                    serverSide: false,
                    paging: false,
                    searching: false,
                    info: false,
                    lengthChange: false,
                    order: [],
                    autoWidth: false,
                    dom: 't',
                    columnDefs: [
                        { targets: '_all', className: 'whitespace-normal' }
                    ],
                    initComplete: function () {
                        $(`${tableSelector} thead th`).removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                        // Wrap table with the same wrapper id used in list tables for consistent overflow styling
                        if (!$(tableSelector).parent().hasClass('overflow-x-auto') && !$(tableSelector).parent('#warpper-scrollbar').length) {
                            let wrapper = $('<div id="warpper-scrollbar" class="overflow-x-auto"></div>');
                            $(tableSelector).wrap(wrapper);
                        }
                        // Match overflow behavior from list tables
                        function updateOverflow() {
                            if (window.innerWidth >= 1024) {
                                $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                            } else if (window.innerWidth >= 640) {
                                $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                            }
                        }
                        updateOverflow();
                        $(window).off('resize.initDTBasic').on('resize.initDTBasic', function(){
                            updateOverflow();
                        });
                    },
                    drawCallback: function () {
                        if (typeof lucide !== 'undefined' && lucide.createIcons) {
                            lucide.createIcons();
                        }
                    }
                });
            }

            function loadDamageHistories(inventoryGuid) {
                $.ajax({
                    url: "{{ route('finance-inventory-damage-histories', ['guid' => 'GUID']) }}".replace('GUID', inventoryGuid),
                    method: 'GET',
                    success: function(response) {
                        destroyIfExists('#damage_histories_table');
                        var tbody = $('#damage_histories_table tbody');
                        tbody.empty();
                        if (response.data && response.data.length > 0) {
                            $('#damage-histories-empty').addClass('hidden');
                            $('#damage_histories_table_container').removeClass('hidden');
                            response.data.forEach(function(history) {
                                var tr = $('<tr></tr>');
                                tr.addClass('group-[.stripe]:even:bg-slate-50 group-[.stripe]:dark:even:bg-zink-600 transition-all duration-150 ease-linear group-[.hover]:hover:bg-slate-50 dark:group-[.hover]:hover:bg-zink-600 [&.selected]:bg-custom-500 dark:[&.selected]:bg-custom-500 [&.selected]:text-custom-50 dark:[&.selected]:text-custom-50');
                                var tdBase = ' p-3 group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 whitespace-normal';
                                tr.append('<td class="text-center' + tdBase + '">' + (history.date_of_damage || '-') + '</td>');
                                tr.append('<td class="text-center' + tdBase + '">' + (history.repair_date || '-') + '</td>');
                                tr.append('<td class="' + tdBase.trim() + '">' + (history.status_damage ? history.status_damage.value1 : '-') + '</td>');
                                tr.append('<td class="' + tdBase.trim() + '">' + (history.description || '-') + '</td>');
                                tr.append('<td class="text-right' + tdBase + '">' + (history.repair_cost ? ('Rp ' + history.repair_cost.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')) : 'Rp 0') + '</td>');
                                tr.append('<td class="' + tdBase.trim() + '">' + (history.user_repair ? history.user_repair.name : '-') + '</td>');
                                tr.append('<td class="' + tdBase.trim() + '">' + (history.user_last ? history.user_last.name : '-') + '</td>');
                                // Add action column to match table header count
                                tr.append('<td class="text-center' + tdBase + '">-</td>');
                                tbody.append(tr);
                            });
                            initDataTableBasic('#damage_histories_table');
                        } else {
                            $('#damage_histories_table_container').addClass('hidden');
                            $('#damage-histories-empty').removeClass('hidden');
                        }
                    },
                    error: function(xhr) {
                        console.error("Error loading damage histories", xhr);
                    }
                });
            }

            function loadDamageHistoriesView(inventoryGuid) {
                $.ajax({
                    url: "{{ route('finance-inventory-damage-histories', ['guid' => 'GUID']) }}".replace('GUID', inventoryGuid),
                    method: 'GET',
                    success: function(response) {
                        destroyIfExists('#damage_histories_view_table');
                        var tbody = $('#damage_histories_view_table tbody');
                        tbody.empty();
                        if (response.data && response.data.length > 0) {
                            $('#damage-histories-view-empty').addClass('hidden');
                            $('#damage_histories_view_table_container').removeClass('hidden');
                            response.data.forEach(function(history) {
                                var tr = $('<tr></tr>');
                                tr.addClass('group-[.stripe]:even:bg-slate-50 group-[.stripe]:dark:even:bg-zink-600 transition-all duration-150 ease-linear group-[.hover]:hover:bg-slate-50 dark:group-[.hover]:hover:bg-zink-600 [&.selected]:bg-custom-500 dark:[&.selected]:bg-custom-500 [&.selected]:text-custom-50 dark:[&.selected]:text-custom-50');
                                var tdBase = ' p-3 group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 whitespace-normal';
                                tr.append('<td class="text-center' + tdBase + '">' + (history.date_of_damage || '-') + '</td>');
                                tr.append('<td class="text-center' + tdBase + '">' + (history.repair_date || '-') + '</td>');
                                tr.append('<td class="' + tdBase.trim() + '">' + (history.status_damage ? history.status_damage.value1 : '-') + '</td>');
                                tr.append('<td class="' + tdBase.trim() + '">' + (history.description || '-') + '</td>');
                                tr.append('<td class="text-right' + tdBase + '">' + (history.repair_cost ? ('Rp ' + history.repair_cost.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')) : 'Rp 0') + '</td>');
                                tr.append('<td class="' + tdBase.trim() + '">' + (history.user_repair ? history.user_repair.name : '-') + '</td>');
                                tr.append('<td class="' + tdBase.trim() + '">' + (history.user_last ? history.user_last.name : '-') + '</td>');
                                tbody.append(tr);
                            });
                            initDataTableBasic('#damage_histories_view_table');
                        } else {
                            $('#damage_histories_view_table_container').addClass('hidden');
                            $('#damage-histories-view-empty').removeClass('hidden');
                        }
                    },
                    error: function(xhr) {
                        console.error("Error loading damage histories", xhr);
                    }
                });
            }



            //AGAR BISA DIAKSES DARI EXTERNAL FILE
            window.openDrawerAdd = openDrawerAdd;
            window.openModalFilter = openModalFilter;
            window.initialDataTable = initialDataTable;
            window.editData = editData;
            window.viewData = viewData;
            
            // Make sure functions are available immediately
            if (typeof editData === 'function') {
                console.log('editData function is available');
            } else {
                console.error('editData function is not available');
            }
            
            // Debug: Check if hideShowCard is available
            console.log('hideShowCard function available:', typeof hideShowCard);
            console.log('actionButtonDatatableClick function available:', typeof actionButtonDatatableClick);
            console.log('viewData function available:', typeof viewData);
            console.log('editData function available:', typeof editData);
        });
    </script>
    @endpush
</x-app-layout>