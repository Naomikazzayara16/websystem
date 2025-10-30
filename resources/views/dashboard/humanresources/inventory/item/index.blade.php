<x-app-layout>
    @section('title', 'Inventory')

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
                                <a id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" href="#"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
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

                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4">Inventory by Category</label>
                                        <div id="categoryChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                        <div id="categoryChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>

                                    <div class="xl:col-span-6 flex flex-col mr-2">
                                        <label class="mb-4">Inventory per Room</label>
                                        <div id="roomBarChart" class="apex-charts w-full h-full"></div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-8">
                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4">Purchases Value per Month (12M)</label>
                                        <div id="monthlyAreaChart" class="apex-charts w-full h-full"></div>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4">Initial vs Residual Value (by Category)</label>
                                        <div id="stackedValueChart" class="apex-charts w-full h-full"></div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-8">
                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4">Depreciation Trend (Aggregated)</label>
                                        <div id="depreciationChart" class="apex-charts w-full h-full"></div>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4">Vendors</label>
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                            <div>
                                                <div class="text-slate-500 text-sm mb-2">Top Vendors by Asset Count</div>
                                                <div id="vendorCountChart" class="apex-charts w-full h-full"></div>
                                            </div>
                                            <div>
                                                <div class="text-slate-500 text-sm mb-2">Top Vendors by Purchase Value</div>
                                                <div id="vendorValueChart" class="apex-charts w-full h-full"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="div-add" class="hidden">
                                <form id="formAdd" class="flex flex-col h-full" action="{{ route('finance-inventory-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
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

                                        

                                        <div class="xl:col-span-12">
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
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="residual_value" class="inline-block mb-2 text-base font-medium">Residual Value</label>
                                                    <div class="flex items-center">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                        <input type="text" id="residual_value" name="residual_value" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="0.00">
                                                    </div>
                                                    @error('residual_value')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>

                                        <div class="xl:col-span-12 grid grid-cols-12 gap-5">
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="useful_life" class="inline-block mb-2 text-base font-medium">Useful Life (Years)</label>
                                                    <input type="number" id="useful_life" name="useful_life" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="5" min="1" max="50">
                                                    @error('useful_life')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="user_guid" class="inline-block mb-2 text-base font-medium">Responsible User</label>
                                                    <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="user_guid" id="user_guid">
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('user_guid')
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
                                <form id="formEdit" class="flex flex-col h-full" action="{{ route('finance-inventory-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                    @csrf
                                    @method('PUT')
                                    <input id="guid" name="guid" type="hidden" />
                                    <div class="card rounded-lg w-full">
                                        <div class="card-body rounded-lg w-full">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="inventories_name_edit" class="inline-block mb-2 text-base font-medium">Inventory Name<span class="text-red-400 ">*</span></label>
                                                <input id="inventories_name_edit" type="text" name="inventories_name_edit" class="form-input mb-1 {{ $errors->has('inventories_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Inventory Name">
                                                @error('inventories_name_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="brand_edit" class="inline-block mb-2 text-base font-medium">Brand</label>
                                                <input id="brand_edit" type="text" name="brand_edit" class="form-input mb-1 {{ $errors->has('brand_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Brand">
                                                @error('brand_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="category_inventories_id_edit" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="category_inventories_id_edit" id="category_inventories_id_edit">
                                                    @foreach($categories as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('category_inventories_id_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="status_inventories_id_edit" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_inventories_id_edit" id="status_inventories_id_edit">
                                                    @foreach($statuses as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('status_inventories_id_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="user_guid_edit" class="inline-block mb-2 text-base font-medium">User</label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="user_guid_edit" id="user_guid_edit">
                                                    @foreach($users as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('user_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="room_guid_edit" class="inline-block mb-2 text-base font-medium">Room</label>
                                                <select id="room_guid_edit" name="room_guid_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input">
                                                    <option value="">Select Room</option>
                                                    @foreach($rooms as $room)
                                                    <option value="{{ $room->guid }}">{{ $room->room_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('room_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="vendor_guid_edit" class="inline-block mb-2 text-base font-medium">Vendor</label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="vendor_guid_edit" id="vendor_guid_edit">
                                                    @foreach($vendorOptions as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->vendor_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('vendor_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>

                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="purchase_date_edit" class="inline-block mb-2 text-base font-medium">Purchase Date</label>
                                                <input type="text" name="purchase_date_edit" id="purchase_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                @error('purchase_date_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>


						<!-- Financial Information Grid -->
						<div class="xl:col-span-12 grid grid-cols-12 gap-5">
							<div class="xl:col-span-4">
                                                <div>
                                                    <label for="price_edit" class="inline-block mb-2 text-base font-medium">Price<span class="text-red-400 ">*</span></label>
                                                    <div class="flex items-center">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                        <input type="text" id="price_edit" name="price_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600" placeholder="00.00">
                                                    </div>
                                                    @error('price_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
							</div>
							<div class="xl:col-span-4">
                                                <div>
                                                    <label for="residual_value_edit" class="inline-block mb-2 text-base font-medium">Residual Value</label>
                                                    <div class="flex items-center">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                        <input type="text" id="residual_value_edit" name="residual_value_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600" placeholder="0.00">
                                                    </div>
                                                    @error('residual_value_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
							</div>
							<div class="xl:col-span-4">
                                                <div>
                                                    <label for="useful_life_edit" class="inline-block mb-2 text-base font-medium">Useful Life (Years)</label>
                                                    <input type="number" id="useful_life_edit" name="useful_life_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600" placeholder="5" min="1" max="50">
                                                    @error('useful_life_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
							</div>
						</div>
						
						<!-- Existing Inventory Code -->
						<div class="xl:col-span-12">
							<div>
								<label for="existing_inventory_code_edit" class="inline-block mb-2 text-base font-medium">Existing Inventory Code</label>
								<input id="existing_inventory_code_edit" type="text" name="existing_inventory_code_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600" placeholder="Input Code">
								@error('existing_inventory_code_edit')
								<span class="text-sm text-red-400">{{ $message }}</span>
								@endError
							</div>
						</div>
						
                        <!-- Depreciation Summary (Read-only) moved to Overview -->

                                        <div class="xl:col-span-12">
                                            <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600" id="description_edit" name="description_edit" rows="3"></textarea>
                                            @error('description_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <!-- Usage/Damage histories moved to dedicated pages -->

                                    <!-- Usage/Damage add moved to dedicated pages -->

                                    <div class="flex items-center justify-end gap-2 mt-4 border-t border-slate-200 pt-4">
                                        <button type="reset" id="cancelEdit" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                        <button id="buttonEdit" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
                                    </div>
                                </form>
                            </div>
                            <div id="div-view" class="hidden flex flex-col h-full">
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

                                <!-- Usage Histories Section -->
                                <div class="w-full mb-6 p-4">
                                    <div class="w-full">
                                        <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium">
                                            Usage History
                                        </div>
                                        <div class="mt-4">
                                            <div id="usage_histories_view_table_container" class="col-span-12 mb-4 hidden">
                                                <table id="usage_histories_view_table" class="table-data w-full display hover group">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th>Date</th>
                                                            <th>Old User</th>
                                                            <th>New User</th>
                                                            <th>Old Room</th>
                                                            <th>New Room</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                                                </table>
                                            </div>
                                            <div id="usage-histories-view-empty" class="text-center p-3 text-slate-500 dark:text-slate-400 hidden">No usage histories found</div>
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
                                            <div id="damage-histories-view-empty" class="text-center p-3 text-slate-500 dark:text-slate-400 hidden">No damage histories found</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Depreciation Summary & Schedule (moved from Edit) -->
                                <div class="w-full mb-6 p-4">
                                    <div class="w-full">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-4">
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label class="inline-block mb-2 text-base font-medium text-slate-600">Current Book Value</label>
                                                    <div class="flex items-center">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md bg-slate-100">Rp</span>
                                                        <input type="text" id="current_book_value_display" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 bg-slate-100 dark:bg-zink-600 disabled:bg-slate-100 dark:disabled:bg-zink-600" readonly placeholder="0.00">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label class="inline-block mb-2 text-base font-medium text-slate-600">Accumulated Depreciation</label>
                                                    <div class="flex items-center">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md bg-slate-100">Rp</span>
                                                        <input type="text" id="current_accumulated_depreciation_display" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 bg-slate-100 dark:bg-zink-600 disabled:bg-slate-100 dark:disabled:bg-zink-600" readonly placeholder="0.00">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <div class="flex items-center justify-between mb-3">
                                                <label class="inline-block text-base font-medium">Depreciation Schedule</label>
                                                <button type="button" id="btn-view-depreciation" class="text-custom-500 hover:text-custom-600 text-sm">
                                                    <i data-lucide="eye" class="inline-block size-4 mr-1"></i>View Details
                                                </button>
                                            </div>
                                            <div id="depreciation-table-container" class="hidden">
                                                <div class="overflow-x-auto">
                                                    <table class="w-full text-sm">
                                                        <thead>
                                                            <tr class="bg-slate-100 dark:bg-zink-600">
                                                                <th class="px-3 py-2 text-left">Year</th>
                                                                <th class="px-3 py-2 text-right">Depreciation Amount</th>
                                                                <th class="px-3 py-2 text-right">Accumulated</th>
                                                                <th class="px-3 py-2 text-right">Current Value</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="depreciation-table-body">
                                                        </tbody>
                                                    </table>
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

        <!-- Modal Add Usage History (removed, now on usage page) -->
        <div id="modalAddUsageHistory" class="hidden">
            <div class="w-screen md:w-[40rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 class="text-16">Add Usage History</h5>
                    <button data-modal-close="modalAddUsageHistory" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                    <!-- Usage histories form removed: now on dedicated page -->
                    <div class="hidden">
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="usage_old_user_guid" class="inline-block mb-2 text-base font-medium">Old User</label>
                                    <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="old_user_guid" id="usage_old_user_guid">
                                        <option value="">- No selected -</option>
                                        @foreach($users as $item)
                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="usage_new_user_guid" class="inline-block mb-2 text-base font-medium">New User</label>
                                    <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="new_user_guid" id="usage_new_user_guid">
                                        <option value="">- No selected -</option>
                                        @foreach($users as $item)
                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="usage_old_room_guid" class="inline-block mb-2 text-base font-medium">Old Room</label>
                                    <select id="usage_old_room_guid" name="old_room_guid" class="form-input border-slate-200 dark:border-zink-500 choices__input">
                                        <option value="">Select Room</option>
                                        @foreach($rooms as $room)
                                        <option value="{{ $room->guid }}">{{ $room->room_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="usage_new_room_guid" class="inline-block mb-2 text-base font-medium">New Room</label>
                                    <select id="usage_new_room_guid" name="new_room_guid" class="form-input border-slate-200 dark:border-zink-500 choices__input">
                                        <option value="">Select Room</option>
                                        @foreach($rooms as $room)
                                        <option value="{{ $room->guid }}">{{ $room->room_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="usage_date" class="inline-block mb-2 text-base font-medium">Date<span class="text-red-400">*</span></label>
                                    <input type="text" name="date" id="usage_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                </div>
                            </div>
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="usage_status_usage_id" class="inline-block mb-2 text-base font-medium">Status Usage</label>
                                    <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_usage_id" id="usage_status_usage_id">
                                        <option value="">- No selected -</option>
                                        @foreach($statuses as $item)
                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                    <button type="button" data-modal-close="modalAddUsageHistory" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-500 dark:hover:bg-zink-500 dark:border-zink-500 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                    <button type="button" id="btnSaveUsageHistory" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Save</button>
                </div>
            </div>
        </div>
        <!-- Modal Add Usage History End -->

        <!-- Modal Add Damage History (removed, now on damage page) -->
        <div id="modalAddDamageHistory" class="hidden">
            <div class="w-screen md:w-[40rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 class="text-16">Add Damage History</h5>
                    <button data-modal-close="modalAddDamageHistory" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                    <!-- Damage histories form removed: now on dedicated page -->
                    <div class="hidden">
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
                                    <label for="damage_repair_cost" class="inline-block mb-2 text-base font-medium">Repair Cost</label>
                                    <div class="flex items-center">
                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                        <input type="text" id="damage_repair_cost" name="repair_cost" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="00.00">
                                    </div>
                                </div>
                            </div>
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="damage_status_damage_id" class="inline-block mb-2 text-base font-medium">Status Damage</label>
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
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="damage_description" class="inline-block mb-2 text-base font-medium">Description<span class="text-red-400">*</span></label>
                                    <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" id="damage_description" name="description" rows="3" placeholder="Input Description"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                    <button type="button" data-modal-close="modalAddDamageHistory" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-500 dark:hover:bg-zink-500 dark:border-zink-500 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                    <button type="button" id="btnSaveDamageHistory" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Save</button>
                </div>
            </div>
        </div>
        <!-- Modal Add Damage History End -->
    </div>
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <!-- apexcharts js -->
    <script src="{{ asset( './assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

    <script>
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
            try {
                actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null);
                actionButtonDatatableClick('basic_tables', 'view-data', 'view', null);
                actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('finance-inventory-view-data') }}");
            } catch (e) { console.error('Failed to bind action buttons', e); }
            console.log('Action buttons setup completed');
            //END

            // CHART DASHBOARD
            try {
                if (categoryData?.length) { pieChart('categoryChart', categoryData, categoryLabels, 300, 250, 'items'); }
                if (roomData?.length) { verticalBarChart('roomBarChart', 'Inventories', roomData, roomLabels, 320); }
                if (monthlyData?.length) { areaChart('monthlyAreaChart', 'Purchase Value', monthlyLabels, monthlyData, 300); }
                if (stackedPriceData?.length || stackedResidualData?.length) {
                    stackedBarChart('stackedValueChart', stackedCategoryLabels, 'Price', stackedPriceData, 'Residual', stackedResidualData, 320);
                }
                if (depreciationData?.length) { verticalBarChart('depreciationChart', 'Value', depreciationData, depreciationLabels, 300); }
                if (vendorCountData?.length) { verticalBarChart('vendorCountChart', 'Assets', vendorCountData, vendorCountLabels, 280); }
                if (vendorValueData?.length) { verticalBarChart('vendorValueChart', 'Value', vendorValueData, vendorValueLabels, 280); }
            } catch(err) { console.error('Chart init error', err); }
            // END

            //FORMAT PRICE
            inputDecimal('price');
            inputDecimal('price_edit');
            inputDecimal('residual_value');
            inputDecimal('residual_value_edit');
            inputDecimal('damage_repair_cost');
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
                if (document.getElementById("user_guid")) {
                    renderChoices("user_guid", 'Select User', false, null);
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

                        // Load usage and damage histories for view
                        loadUsageHistoriesView(data.guid);
                        loadDamageHistoriesView(data.guid);

                        console.log('Calling hideShowCard for view');
                        console.log('hideShowCard function available:', typeof hideShowCard);
                        hideShowCard('Inventory Details', 'view');
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(guid) {
                console.log('editData called with guid:', guid);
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

                            // Display current depreciation values
                            $('#current_book_value_display').val((data.current_book_value ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            $('#current_accumulated_depreciation_display').val((data.current_accumulated_depreciation ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            
                            // Load depreciation schedule if available
                            if (data.depreciations && data.depreciations.length > 0) {
                                loadDepreciationTable(data.depreciations);
                            }

                            $('#description_edit').val(data.description ?? '');

                            // Initialize preview tables with current DB data as staged items
                            $.when(
                                $.get("{{ route('finance-inventory-usage-histories', ['guid' => 'GUID']) }}".replace('GUID', data.guid)),
                                $.get("{{ route('finance-inventory-damage-histories', ['guid' => 'GUID']) }}".replace('GUID', data.guid))
                            ).done(function(usageRes, damageRes) {
                                // usageRes[0] and damageRes[0] contain response bodies
                                stagedUsageHistories = (usageRes[0].data || []).map(function(h){
                                    return {
                                        inventory_guid: data.guid,
                                        date: h.date || null,
                                        old_user_guid: h.old_user ? h.old_user.guid : null,
                                        new_user_guid: h.new_user ? h.new_user.guid : null,
                                        old_user_name: h.old_user ? h.old_user.name : null,
                                        new_user_name: h.new_user ? h.new_user.name : null,
                                        old_room_guid: h.old_room_guid || null,
                                        new_room_guid: h.new_room_guid || null,
                                        status_usage_id: h.status_usage_id || null
                                    };
                                });
                                stagedDamageHistories = (damageRes[0].data || []).map(function(h){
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
                                renderUsagePreview();
                                renderDamagePreview();
                            });

                            console.log('Calling hideShowCard for edit');
                            console.log('hideShowCard function available:', typeof hideShowCard);
                            hideShowCard('Edit Data', 'edit');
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

            // Usage/Damage add removed from item page
            var stagedUsageHistories = [];
            var stagedDamageHistories = [];
            function syncHiddenHistories() { }
            function renderUsagePreview() { }
            function renderDamagePreview() { }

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

            function loadUsageHistoriesView(inventoryGuid) {
                $.ajax({
                    url: "{{ route('finance-inventory-usage-histories', ['guid' => 'GUID']) }}".replace('GUID', inventoryGuid),
                    method: 'GET',
                    success: function(response) {
                        destroyIfExists('#usage_histories_view_table');
                        var tbody = $('#usage_histories_view_table tbody');
                        tbody.empty();
                        if (response.data && response.data.length > 0) {
                            $('#usage-histories-view-empty').addClass('hidden');
                            $('#usage_histories_view_table_container').removeClass('hidden');
                            response.data.forEach(function(history) {
                                var tr = $('<tr></tr>');
                                tr.append('<td class="text-center">' + (history.date || '-') + '</td>');
                        tr.append('<td>' + (history.old_user ? history.old_user.name : '-') + '</td>');
                        tr.append('<td>' + (history.new_user ? history.new_user.name : '-') + '</td>');
                        tr.append('<td>' + (history.old_room ? history.old_room.room_name : '-') + '</td>');
                        tr.append('<td>' + (history.new_room ? history.new_room.room_name : '-') + '</td>');
                                tbody.append(tr);
                            });
                            initDataTableBasic('#usage_histories_view_table');
                        } else {
                            $('#usage_histories_view_table_container').addClass('hidden');
                            $('#usage-histories-view-empty').removeClass('hidden');
                        }
                    },
                    error: function(xhr) {
                        console.error("Error loading usage histories", xhr);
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
                                tr.append('<td class="text-center">' + (history.date_of_damage || '-') + '</td>');
                                tr.append('<td class="text-center">' + (history.repair_date || '-') + '</td>');
                                tr.append('<td>' + (history.status_damage ? history.status_damage.value1 : '-') + '</td>');
                                tr.append('<td>' + (history.description || '-') + '</td>');
                                tr.append('<td class="text-right">' + (history.repair_cost ? ('Rp ' + history.repair_cost.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')) : 'Rp 0') + '</td>');
                                tr.append('<td>' + (history.user_repair ? history.user_repair.name : '-') + '</td>');
                                tr.append('<td>' + (history.user_last ? history.user_last.name : '-') + '</td>');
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

            // Depreciation functions
            function loadDepreciationTable(depreciations) {
                const tbody = $('#depreciation-table-body');
                tbody.empty();
                
                if (depreciations && depreciations.length > 0) {
                    depreciations.forEach(function(dep) {
                        const row = $('<tr class="border-b border-slate-200 dark:border-zink-500"></tr>');
                        row.append('<td class="px-3 py-2">' + dep.year_number + '</td>');
                        row.append('<td class="px-3 py-2 text-right">Rp ' + formatCurrency(dep.depreciation_amount) + '</td>');
                        row.append('<td class="px-3 py-2 text-right">Rp ' + formatCurrency(dep.accumulated_depreciation) + '</td>');
                        row.append('<td class="px-3 py-2 text-right">Rp ' + formatCurrency(dep.book_value) + '</td>');
                        tbody.append(row);
                    });
                } else {
                    tbody.append('<tr><td colspan="4" class="px-3 py-2 text-center text-slate-500">No depreciation data available</td></tr>');
                }
            }
            
            function formatCurrency(amount) {
                return (amount ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
            
            // Toggle depreciation table visibility
            $(document).on('click', '#btn-view-depreciation', function() {
                const container = $('#depreciation-table-container');
                const btn = $(this);
                
                if (container.hasClass('hidden')) {
                    container.removeClass('hidden');
                    btn.html('<i data-lucide="eye-off" class="inline-block size-4 mr-1"></i>Hide Details');
                } else {
                    container.addClass('hidden');
                    btn.html('<i data-lucide="eye" class="inline-block size-4 mr-1"></i>View Details');
                }
                
                // Reinitialize lucide icons
                if (typeof lucide !== 'undefined' && lucide.createIcons) {
                    lucide.createIcons();
                }
            });

            //AGAR BISA DIAKSES DARI EXTERNAL FILE
            window.openDrawerAdd = openDrawerAdd;
            window.openModalFilter = openModalFilter;
            window.initialDataTable = initialDataTable;
            window.editData = editData;
            window.viewData = viewData;
            window.loadDepreciationTable = loadDepreciationTable;
            
            // Debug: Check if hideShowCard is available
            console.log('hideShowCard function available:', typeof hideShowCard);
            console.log('actionButtonDatatableClick function available:', typeof actionButtonDatatableClick);
            console.log('viewData function available:', typeof viewData);
            console.log('editData function available:', typeof editData);
        });
    </script>
    @endpush
</x-app-layout>