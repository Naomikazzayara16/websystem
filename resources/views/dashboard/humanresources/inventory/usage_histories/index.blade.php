<script></script>
<x-app-layout>
    @section('title', 'Inventory Usage History')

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

        /* Ensure proper responsive grid behavior */
        .analytics-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: 1fr;
        }

        @media (min-width: 640px) {
            .analytics-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .analytics-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1536px) {
            .analytics-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Prevent card content overflow */
        .analytics-card {
            min-width: 0;
            word-wrap: break-word;
            overflow: hidden;
        }

        .analytics-card h5 {
            word-break: break-word;
            overflow-wrap: break-word;
            font-size: 1.125rem;
            line-height: 1.4;
        }

        .analytics-card p {
            font-size: 0.75rem;
            line-height: 1.2;
        }

        /* Ensure cards don't exceed container width */
        #div-dashboard .card-body {
            overflow-x: hidden;
        }

        /* Responsive text sizing for smaller containers */
        @media (max-width: 1535px) {
            .analytics-card h5 {
                font-size: 1rem;
            }
            .analytics-card p {
                font-size: 0.7rem;
            }
        }

        /* Ensure no horizontal overflow on main containers */
        .xl\\:col-span-6 {
            overflow-x: hidden;
        }

        .card-body {
            overflow-x: hidden;
        }

        /* Additional responsive adjustments for very small containers */
        @media (max-width: 1279px) {
            .analytics-card {
                padding: 0.75rem;
            }
            .analytics-card h5 {
                font-size: 0.9rem;
            }
        }

        /* Fix vertical overflow issues */
        #div-dashboard {
            max-height: calc(100vh - 200px);
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Ensure analytics container doesn't exceed viewport */
        .xl\\:col-span-6 .card {
            max-height: calc(100vh - 120px);
        }

        .xl\\:col-span-6 .card-body {
            max-height: calc(100vh - 160px);
            overflow-y: auto;
        }

        /* Compact spacing for better vertical fit */
        .analytics-grid {
            gap: 0.75rem;
        }

        @media (max-height: 800px) {
            .analytics-card {
                padding: 0.5rem;
            }
            .analytics-card .mt-3 {
                margin-top: 0.5rem;
            }
            #div-dashboard {
                max-height: calc(100vh - 150px);
            }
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
                                @php
                                $access = session('permission_access');
                                @endphp
                                @if ($access['finance-inventory']['is_read'])
                                <a href="#" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                    <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export Usage History</span>
                                </a>
                                @endif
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
                <div class="mb-5">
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
                            <div id="div-dashboard" class="flex flex-col overflow-y-auto max-h-[calc(100vh-200px)]">
                                <!-- Main KPI Cards -->
                                <div class="analytics-grid mb-6">
                                    <div class="analytics-card flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-4">
                                        <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-8">
                                            <i data-lucide="package" class="size-4"></i>
                                        </div>
                                        <div class="mt-3">
                                            <p class="text-slate-400 text-xs">Total Items</p>
                                            <h5 class="truncate">{{ $total }}</h5>
                                        </div>
                                    </div>
                                    <div class="analytics-card flex flex-col bg-sky-100 dark:bg-sky-500/20 rounded-md p-4">
                                        <div class="flex justify-center items-center bg-sky-500 text-white rounded-md size-8">
                                            <i data-lucide="coins" class="size-4"></i>
                                        </div>
                                        <div class="mt-3">
                                            <p class="text-slate-400 text-xs">Total Asset Value</p>
                                            <h5 class="truncate">Rp <span id="kpi_total_value">{{ number_format($totalAssetValue, 0, ',', '.') }}</span></h5>
                                        </div>
                                    </div>
                                    <div class="analytics-card flex flex-col bg-emerald-100 dark:bg-emerald-500/20 rounded-md p-4">
                                        <div class="flex justify-center items-center bg-emerald-500 text-white rounded-md size-8">
                                            <i data-lucide="calendar" class="size-4"></i>
                                        </div>
                                        <div class="mt-3">
                                            <p class="text-slate-400 text-xs">Avg Useful Life (years)</p>
                                            <h5 class="truncate"><span id="kpi_avg_useful_life">{{ number_format($avgUsefulLife, 1) }}</span></h5>
                                        </div>
                                    </div>
                                </div>

                                <!-- Office Summary Cards -->
                                @if(isset($summaryOffices) && count($summaryOffices) > 0)
                                <div class="analytics-grid mb-6">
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

                                    <div class="analytics-card flex flex-col {{ $color['bg'] }} rounded-md p-4">
                                        <div class="flex justify-center items-center {{ $color['icon'] }} text-white rounded-md size-8">
                                            <i data-lucide="building" class="size-4"></i>
                                        </div>
                                        <div class="mt-3">
                                            <p class="text-slate-400 text-xs truncate">{{ $officeName }}</p>
                                            <h5 class="truncate">{{ $item->total_items ?? 0 }}</h5>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            <div id="div-add" class="hidden overflow-y-auto max-h-[calc(100vh-200px)]">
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
                            <div id="div-edit" class="hidden overflow-y-auto max-h-[calc(100vh-200px)]">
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
                                        <input type="text" id="img_url_edit" name="img_url_edit">
                                        <input type="text" id="dokumen_url_edit" name="dokumen_url_edit">
                                        <textarea id="description_edit" name="description_edit"></textarea>
                                        </div>

                                    <!-- Inventory Details Display -->
                                    <div class="w-full mb-6 p-4">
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
                                    <input type="hidden" id="usage_histories_json" name="usage_histories_json">

                                    <!-- Usage Histories Section (Preview) -->
                                    <div class="col-span-12 flex items-center justify-between bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                        <span>Usage Histories</span>
                                        <button type="button" id="btnAddUsageHistory" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                            <i data-lucide="plus" class="inline-block size-3 mr-1"></i>Add
                                        </button>
                                    </div>
                                    <div id="usage_histories_table_container" class="col-span-12 mb-4 hidden">
                                        <table id="usage_histories_table" class="table-data w-full display hover group">
                                            <thead>
                                                <tr class="text-center">
                                                    <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500" rowspan="1" colspan="1" aria-label="Date">Date</th>
                                                    <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500" rowspan="1" colspan="1" aria-label="Old User">Old User</th>
                                                    <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500" rowspan="1" colspan="1" aria-label="New User">New User</th>
                                                    <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500" rowspan="1" colspan="1" aria-label="Old Room">Old Room</th>
                                                    <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500" rowspan="1" colspan="1" aria-label="New Room">New Room</th>
                                                    <th class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500 sorting_disabled bg-slate-200/50 font-semibold text-left dark:text-zink-50 dark:bg-zink-600 dark:group-[.bordered]:border-zink-500 px-3 py-2.5 text-slate-500" rowspan="1" colspan="1" aria-label="Action">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                                        </table>
                                        <div id="usage-histories-empty" class="hidden text-center p-3 text-slate-500 dark:text-slate-400">No usage histories found</div>
                                    </div>
                                    <!-- Inline Add Usage History Card (outside of edit card) -->
                                    <div id="addUsageHistoryCard" class="card rounded-lg w-full hidden shadow-none">
                                        <div class="card-body rounded-lg w-full">
                                            <div class="mt-4">
                                                <div id="formAddUsageHistory" class="flex flex-col">
                                                    @csrf
                                                    <input type="hidden" id="usage_inventory_guid" name="inventory_guid" />
                                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                        <div class="xl:col-span-6">
                                                            <div>
                                                                <label for="usage_old_user_guid" class="inline-block mb-2 text-base font-medium">Old User<span class="text-red-400">*</span></label>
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
                                                                <label for="usage_new_user_guid" class="inline-block mb-2 text-base font-medium">New User<span class="text-red-400">*</span></label>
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
                                                                <label for="usage_old_room_guid" class="inline-block mb-2 text-base font-medium">Old Room<span class="text-red-400">*</span></label>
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
                                                                <label for="usage_new_room_guid" class="inline-block mb-2 text-base font-medium">New Room<span class="text-red-400">*</span></label>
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
                                                                <label for="usage_status_usage_id" class="inline-block mb-2 text-base font-medium">Status Usage<span class="text-red-400">*</span></label>
                                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_usage_id" id="usage_status_usage_id">
                                                                    <option value="">- No selected -</option>
                                                                    @foreach($statuses as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex items-center justify-end gap-2 mt-4">
                                                    <button type="button" id="cancelAddUsageHistory" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-500 dark:hover:bg-zink-500 dark:border-zink-500 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                                    <button type="button" id="btnSaveUsageHistory" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Buttons under histories -->
                                    <div class="card-body rounded-lg w-full">
                                        <div class="flex items-center justify-end gap-2 mt-4">
                                            <button type="button" id="cancel-inventory-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                            <button type="submit" id="save-inventory-edit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <span id="buttonEdit">Save</span>
                                                <div id="loadingUpdate" class="hidden">
                                                    <div class="flex items-center justify-center">
                                                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                                                        <span class="ml-2">Saving...</span>
                                                    </div>
                                                </div>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div id="div-view" class="hidden flex flex-col overflow-y-auto max-h-[calc(100vh-200px)]">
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

                                <!-- Usage Histories Section -->
                                <div class="w-full mb-6">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mb-4">
                                        Usage History
                                    </div>
                                    <div id="usage_histories_view_table_container" class="col-span-12 mb-4 hidden">
                                        <div class="overflow-x-auto">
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
                                    </div>
                                    <div id="usage-histories-view-empty" class="text-center p-3 text-slate-500 dark:text-slate-400 hidden">No usage histories found</div>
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

        <!-- Add Usage History End -->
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

            // Charts removed on this page per requirements

            //FORMAT PRICE
            inputDecimal('price');
            inputDecimal('price_edit');
            inputDecimal('residual_value');
            inputDecimal('residual_value_edit');
            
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
                if (document.getElementById("user_guid")) {
                    renderChoices("user_guid", 'Select User', false, null);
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

                        // Load usage histories for view
                        loadUsageHistoriesView(data.guid);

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
                    // Reset staged arrays when opening edit form
                    stagedUsageHistories = [];

                    var route = "{{ route('finance-inventory-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                    console.log('Fetching data for edit from route:', route);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            console.log('Edit data received:', response);
                            const data = response.data;
                            $('#guid').val(data.guid);

                            // Set hidden form values
                            $('#inventories_name_edit').val(data.inventories_name ?? '');
                            $('#brand_edit').val(data.brand ?? '');
                            $('#purchase_date_edit').val(data.purchase_date ?? '');
                            
                            // Set category
                            $('#category_inventories_id_edit').val(data.category_inventories_id);
                            // Set status
                            $('#status_inventories_id_edit').val(data.status_inventories_id);
                            // Set vendor
                            $('#vendor_guid_edit').val(data.vendor_guid);
                            // Set user
                            $('#user_guid_edit').val(data.user_guid ?? (data.user ? data.user.guid : null));
                            // Set room
                            $('#room_guid_edit').val(data.room_guid ?? null);
                            
                            $('#price_edit').val((data.price ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            $('#residual_value_edit').val((data.residual_value ?? 0).toString().replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            $('#useful_life_edit').val(data.useful_life ?? 0);
                            $('#existing_inventory_code_edit').val(data.existing_inventory_code ?? '');
                            $('#img_url_edit').val(data.img_url ?? '');
                            $('#dokumen_url_edit').val(data.dokumen_url ?? '');

                            $('#description_edit').val(data.description ?? '');

                            // Set display values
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
                            $.get("{{ route('finance-inventory-usage-histories', ['guid' => 'GUID']) }}".replace('GUID', data.guid))
                            .done(function(usageRes) {
                                console.log('Loading existing usage histories:', usageRes.data);
                                stagedUsageHistories = (usageRes.data || []).map(function(h){
                                    return {
                                        guid: h.guid || null,
                                        inventory_guid: data.guid,
                                        date: h.date || null,
                                        old_user_guid: h.old_user ? h.old_user.guid : null,
                                        new_user_guid: h.new_user ? h.new_user.guid : null,
                                        old_user_name: h.old_user ? h.old_user.name : null,
                                        new_user_name: h.new_user ? h.new_user.name : null,
                                        old_room_guid: h.old_room_guid || (h.old_room ? h.old_room.guid : null),
                                        new_room_guid: h.new_room_guid || (h.new_room ? h.new_room.guid : null),
                                        old_room_name: h.old_room ? h.old_room.room_name : null,
                                        new_room_name: h.new_room ? h.new_room.room_name : null,
                                        status_usage_id: h.status_usage_id || null
                                    };
                                });
                                console.log('Staged usage histories after loading:', stagedUsageHistories);
                                renderUsagePreview();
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

            // Usage staging arrays
            var stagedUsageHistories = [];
            

            function syncHiddenHistories() {
                console.log('Syncing staged usage histories to hidden field:', stagedUsageHistories);
                $('#usage_histories_json').val(JSON.stringify(stagedUsageHistories));
            }

            function renderUsagePreview() {
                destroyIfExists('#usage_histories_table');
                var tbody = $('#usage_histories_table tbody');
                tbody.empty();
                if (stagedUsageHistories.length > 0) {
                    $('#usage-histories-empty').addClass('hidden');
                    $('#usage_histories_table_container').removeClass('hidden');
                    $('#usage_histories_table_container').closest('.card').removeClass('hidden');
                    stagedUsageHistories.forEach(function(h, idx) {
                        var tr = $('<tr></tr>');
                        tr.append('<td class="text-center">' + (h.date || '-') + '</td>');
                        tr.append('<td>' + (h.old_user_name || '-') + '</td>');
                        tr.append('<td>' + (h.new_user_name || '-') + '</td>');
                        tr.append('<td>' + (h.old_room_name || '-') + '</td>');
                        tr.append('<td>' + (h.new_room_name || '-') + '</td>');
                        var actionHtml = '';
                        actionHtml += '<td class="text-center">';
                        actionHtml += '  <div class="flex justify-center items-center">';
                        actionHtml += '    <div class="relative dropdown">';
                        actionHtml += '      <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">';
                        actionHtml += '        <i data-lucide="more-horizontal" class="size-3"></i>';
                        actionHtml += '      </button>';
                        actionHtml += '      <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">';
                        actionHtml += '        <li><a href="#" class="block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-action="remove-usage" data-index="'+idx+'"><i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete</a></li>';
                        actionHtml += '      </ul>';
                        actionHtml += '    </div>';
                        actionHtml += '  </div>';
                        actionHtml += '</td>';
                        tr.append(actionHtml);
                        tbody.append(tr);
                    });
                    // Use the same initialization style as list tables
                    initDataTableBasic('#usage_histories_table');
                } else {
                    $('#usage_histories_table_container').addClass('hidden');
                    $('#usage-histories-empty').removeClass('hidden');
                }
                syncHiddenHistories();
            }

            

            // Usage History handlers (changed to staging)
            $(document).on('click', '#btnAddUsageHistory', function() {
                $('#usage_inventory_guid').val($('#guid').val());
                
                // Show the form first
                document.getElementById('addUsageHistoryCard').classList.remove('hidden');
                document.getElementById('usage_histories_table_container').classList.add('hidden');
                document.getElementById('usage-histories-empty').classList.add('hidden');
                // Hide main Save/Cancel while inline add is open
                $('#save-inventory-edit, #cancel-inventory-edit').addClass('hidden');
                
                // Initialize choices for usage history modal after form is visible
                setTimeout(function() {
                    renderChoices('usage_old_user_guid', 'Select Old User', true, null);
                    renderChoices('usage_new_user_guid', 'Select New User', true, null);
                    renderChoices('usage_status_usage_id', 'Select Status Usage', true, null);
                    renderChoices('usage_old_room_guid', 'Select Room', true, null);
                    renderChoices('usage_new_room_guid', 'Select Room', true, null);
                }, 100);
            });


            $(document).on('click', '#btnSaveUsageHistory', function() {
                var oldUserGuid = $('#usage_old_user_guid').val();
                var newUserGuid = $('#usage_new_user_guid').val();
                var oldUserName = $('#usage_old_user_guid option:selected').text() || '';
                var newUserName = $('#usage_new_user_guid option:selected').text() || '';
                var oldRoomGuid = $('#usage_old_room_guid').val();
                var newRoomGuid = $('#usage_new_room_guid').val();
                var oldRoomName = $('#usage_old_room_guid option:selected').text() || '';
                var newRoomName = $('#usage_new_room_guid option:selected').text() || '';
                var dateVal = $('#usage_date').val();
                var statusUsageId = $('#usage_status_usage_id').val();
                
                // Validasi semua field wajib
                if (!dateVal) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({icon:'warning', title:'Date is required', text:'Please select a date for the usage history.'});
                    } else {
                        alert('Date is required');
                    }
                    return;
                }
                
                if (!oldUserGuid && !newUserGuid) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({icon:'warning', title:'User selection required', text:'Please select at least one user (old user or new user).'});
                    } else {
                        alert('Please select at least one user (old user or new user).');
                    }
                    return;
                }
                
                if (!oldRoomGuid && !newRoomGuid) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({icon:'warning', title:'Room selection required', text:'Please select at least one room (old room or new room).'});
                    } else {
                        alert('Please select at least one room (old room or new room).');
                    }
                    return;
                }
                
                if (!statusUsageId) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({icon:'warning', title:'Status Usage is required', text:'Please select a status usage for the usage history.'});
                    } else {
                        alert('Status Usage is required');
                    }
                    return;
                }
                var payload = {
                    inventory_guid: $('#guid').val(),
                    date: dateVal,
                    old_user_guid: oldUserGuid || null,
                    new_user_guid: newUserGuid || null,
                    old_user_name: oldUserGuid ? oldUserName : null,
                    new_user_name: newUserGuid ? newUserName : null,
                    old_room_guid: oldRoomGuid || null,
                    new_room_guid: newRoomGuid || null,
                    old_room_name: oldRoomGuid ? oldRoomName : null,
                    new_room_name: newRoomGuid ? newRoomName : null,
                    status_usage_id: $('#usage_status_usage_id').val() || null
                };

                // Check for duplicates in staged data
                var isDuplicate = stagedUsageHistories.some(function(existing) {
                    return existing.date === payload.date &&
                           existing.old_user_guid === payload.old_user_guid &&
                           existing.new_user_guid === payload.new_user_guid &&
                           existing.old_room_guid === payload.old_room_guid &&
                           existing.new_room_guid === payload.new_room_guid &&
                           existing.status_usage_id === payload.status_usage_id;
                });

                if (isDuplicate) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({icon:'warning', title:'Duplicate Entry', text:'This usage history already exists in the list.'});
                    } else {
                        alert('This usage history already exists in the list.');
                    }
                    return;
                }

                stagedUsageHistories.push(payload);
                console.log('Added new usage history to staged data:', payload);
                console.log('Current staged usage histories:', stagedUsageHistories);
                document.getElementById('addUsageHistoryCard').classList.add('hidden');
                // Reset fields in add-usage block (it's a div, not a form)
                (function resetAddUsageFields(){
                    var $wrap = $('#formAddUsageHistory');
                    $wrap.find('input[type="text"]').val('');
                    $wrap.find('select').each(function(){
                        var $sel = $(this);
                        $sel.val('');
                        // reset Choices if applied
                        var inst = $sel.data('choices');
                        if (inst) { inst.removeActiveItems(); this.value=''; $sel.trigger('change'); }
                    });
                })();
                renderUsagePreview();
                // show table back based on staged data length
                if (stagedUsageHistories.length > 0) {
                    document.getElementById('usage_histories_table_container').classList.remove('hidden');
                    document.getElementById('usage-histories-empty').classList.add('hidden');
                } else {
                    document.getElementById('usage_histories_table_container').classList.add('hidden');
                    document.getElementById('usage-histories-empty').classList.remove('hidden');
                }
                // Show main Save/Cancel again
                $('#save-inventory-edit, #cancel-inventory-edit').removeClass('hidden');
            });

            $(document).on('click', '#cancelAddUsageHistory', function(){
                document.getElementById('addUsageHistoryCard').classList.add('hidden');
                if (stagedUsageHistories.length > 0) {
                    document.getElementById('usage_histories_table_container').classList.remove('hidden');
                } else {
                    document.getElementById('usage-histories-empty').classList.remove('hidden');
                }
                // Show main Save/Cancel again
                $('#save-inventory-edit, #cancel-inventory-edit').removeClass('hidden');
            });

            

            // Remove handlers for preview rows
            $(document).on('click', '[data-action="remove-usage"]', function(e) {
                e.preventDefault();
                var idx = parseInt($(this).attr('data-index'), 10);
                if (!isNaN(idx)) {
                    stagedUsageHistories.splice(idx, 1);
                    renderUsagePreview();
                }
                $('.dropdown-menu, .dropdown-menu-action').addClass('hidden').removeClass('block');
            });
            

            // Removed makeInventoryFormReadonly; inputs will be visually hidden and values preserved for submit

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
                        { targets: 'tbody td', className: 'whitespace-normal' } // Only apply to tbody cells, not headers
                    ],
                    initComplete: function () {
                        // Don't modify header classes for usage histories table as they are already properly styled
                        if (tableSelector !== '#usage_histories_table') {
                            $(`${tableSelector} thead th`).removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                        }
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

            function loadUsageHistories(inventoryGuid) {
                $.ajax({
                    url: "{{ route('finance-inventory-usage-histories', ['guid' => 'GUID']) }}".replace('GUID', inventoryGuid),
                    method: 'GET',
                    success: function(response) {
                        destroyIfExists('#usage_histories_table');
                        var tbody = $('#usage_histories_table tbody');
                        tbody.empty();
                        if (response.data && response.data.length > 0) {
                            $('#usage-histories-empty').addClass('hidden');
                            $('#usage_histories_table_container').removeClass('hidden');
                            response.data.forEach(function(history) {
                                var tr = $('<tr></tr>');
                                tr.append('<td class="text-center">' + (history.date || '-') + '</td>');
                        tr.append('<td>' + (history.old_user ? history.old_user.name : '-') + '</td>');
                        tr.append('<td>' + (history.new_user ? history.new_user.name : '-') + '</td>');
                        tr.append('<td>' + (history.old_room ? history.old_room.room_name : '-') + '</td>');
                        tr.append('<td>' + (history.new_room ? history.new_room.room_name : '-') + '</td>');
                                tbody.append(tr);
                            });
                            initDataTableBasic('#usage_histories_table');
                        } else {
                            $('#usage_histories_table_container').addClass('hidden');
                            $('#usage-histories-empty').removeClass('hidden');
                        }
                    },
                    error: function(xhr) {
                        console.error("Error loading usage histories", xhr);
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

            
            //AGAR BISA DIAKSES DARI EXTERNAL FILE
            window.openDrawerAdd = openDrawerAdd;
            window.openModalFilter = openModalFilter;
            window.initialDataTable = initialDataTable;
            window.editData = editData;
            window.viewData = viewData;
            
            // Debug: Check if hideShowCard is available
            console.log('hideShowCard function available:', typeof hideShowCard);
            console.log('actionButtonDatatableClick function available:', typeof actionButtonDatatableClick);
            console.log('viewData function available:', typeof viewData);
            console.log('editData function available:', typeof editData);

            // Sync staged data before submit
            $('#formEdit').on('submit', function() {
                // Ensure hidden guid is posted even in readonly mode
                $('#guid').prop('disabled', false);
                syncHiddenHistories();
            });

            // Reset staged arrays after successful form submission
            $('#formEdit').on('ajaxSuccess', function() {
                stagedUsageHistories = [];
            });

            // Cancel button navigates back to list without saving staged data
            $(document).on('click', '#cancel-inventory-edit', function(e){
                e.preventDefault();
                // Reset staged arrays when canceling
                stagedUsageHistories = [];
                window.location.href = "{{ route('finance-inventory-view-data') }}";
            });
        });
    </script>
    @endpush
</x-app-layout>
