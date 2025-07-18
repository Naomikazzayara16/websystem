<x-app-layout>
    @section('title', 'Leads')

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
                                @if ($access['marketing-leads']['is_create'])
                                <a id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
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
                                        <th style="width: 30%">CONTACT</th>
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
                                    <div class="xl:col-span-3 flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                            <i data-lucide="file-edit"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Total</p>
                                            <h5>{{ $total }}</h5>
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
                                        <label class="mb-4">Type</label>
                                        <div id="typeChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                        <div id="typeChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>

                                    <div class="xl:col-span-6 flex flex-col mr-2">
                                        <label class="mb-4">Category</label>
                                        <div id="categoryChart" class="apex-charts w-full h-full"></div>
                                        <div id="categoryChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-12 mb-9">
                                    <div class="col-span-12 flex flex-col">
                                        Status
                                        <div id="statusChart" class="apex-charts w-full h-full" data-chart-colors='["bg-orange-500"]' dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                            <div id="div-add" class="hidden">
                                <form id="formAdd" class="flex flex-col h-full" action="{{ route('leads-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Number<span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('leads_number') }}" id="leads_number" type="text" name="leads_number" class="form-input mb-1 {{ $errors->has('leads_number') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                @error('leads_number')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <label for="email" class="inline-block mb-2 text-base font-medium">Name<span class="text-red-400 ">*</span></label>
                                            <input type="text" name="leads_name" value="{{ old('leads_name') }}" id="leads_name" class="form-input {{ $errors->has('leads_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                            @error('leads_name')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_type" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('leads_type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_type" id="leads_type">
                                                    @foreach($types as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('leads_type')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_category" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('leads_category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_category" id="leads_category">
                                                    @foreach($categories as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('leads_category')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_top" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('leads_top') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_top" id="leads_top">
                                                    @foreach($tops as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('leads_top')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('leads_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_status" id="leads_status">
                                                    @foreach($status as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('leads_status')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                                    @foreach($offices as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->office_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('office_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="company_guid" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('company_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid" id="company_guid">
                                                    @foreach($companies as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->company_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('company_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="client_guid" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('client_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid" id="client_guid">
                                                    @foreach($clients as $item)
                                                    <option value="{{ $item->guid }}" data-email="{{ $item->email }}">{{ $item->client_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('client_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Client Email</label>
                                                <input value="{{ old('client_email') }}" id="client_email" type="text" name="client_email" class="form-input mb-1 {{ $errors->has('client_emal') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Client Email">
                                                @error('client_email')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('pic_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                                    @foreach($users as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('pic_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="network_guid" class="inline-block mb-2 text-base font-medium">Network<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('network_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="network_guid" id="network_guid">
                                                    @foreach($networks as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->network_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('network_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Price<span class="text-red-400 ">*</span></label>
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
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Quotation Number</label>
                                                <input value="{{ old('quotation_number') }}" id="quotation_number" type="text" name="quotation_number" class="form-input mb-1 {{ $errors->has('quotation_number') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Quotation Number">
                                                @error('quotation_number')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_status" class="inline-block mb-2 text-base font-medium">Sender</label>
                                                <select value="{{ old('sender_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="sender_guid" id="sender_guid">
                                                    <option value="">- No selected -</option>
                                                    @foreach($users as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('sender_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="quotation_publish" class="inline-block mb-2 text-base font-medium">Quotation Publish</label>
                                                <input type="text" name="quotation_publish" id="quotation_publish" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date" disabled>
                                                @error('quotation_publish')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="leads_status" class="inline-block mb-2 text-base font-medium">Portofolio Publish</label>
                                                <select value="{{ old('portofolio_publish') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="portofolio_publish" id="portofolio_publish">
                                                    <option value="1">True</option>
                                                    <option value="0">False</option>
                                                </select>
                                                @error('portofolio_publish')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="description" class="inline-block mb-2 text-base font-medium">Description<span class="text-red-400 ">*</span></label>
                                                <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="3"></textarea>
                                                @error('description')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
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
                                <form id="formEdit" class="flex flex-col h-full" action="{{ route('leads-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Number<span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('leads_number_edit') }}" id="leads_number_edit" type="text" name="leads_number_edit" class="form-input mb-1 {{ $errors->has('leads_number_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                @error('leads_number_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <label for="email" class="inline-block mb-2 text-base font-medium">Name</label>
                                            <input type="text" name="leads_name_edit" value="{{ old('leads_name_edit') }}" id="leads_name_edit" class="form-input mb-1 {{ $errors->has('leads_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                            @error('leads_name_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('leads_type_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_type_edit" id="leads_type_edit">
                                                    @foreach($types as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('leads_type_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_category_edit" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('leads_category_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_category_edit" id="leads_category_edit">
                                                    @foreach($categories as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('leads_category_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_top_edit" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('leads_top_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_top_edit" id="leads_top_edit">
                                                    @foreach($tops as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('leads_top_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_status_edit" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('leads_status_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_status_edit" id="leads_status_edit">
                                                    @foreach($status as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('leads_status_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="office_guid_edit" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('office_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid_edit" id="office_guid_edit">
                                                    @foreach($offices as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->office_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('office_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="company_guid_edit" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('company_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid_edit" id="company_guid_edit">
                                                    @foreach($companies as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->company_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('company_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="client_guid_edit" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('client_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid_edit" id="client_guid_edit">
                                                    @foreach($clients as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->client_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('client_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Client Email</label>
                                                <input value="{{ old('client_email_edit') }}" id="client_email_edit" type="text" name="client_email_edit" class="form-input mb-1 {{ $errors->has('client_email_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Client Email">
                                                @error('client_email_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="pic_guid_edit" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('pic_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid_edit" id="pic_guid_edit">
                                                    @foreach($users as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('pic_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="network_guid_edit" class="inline-block mb-2 text-base font-medium">Network<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('network_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="network_guid_edit" id="network_guid_edit">
                                                    @foreach($networks as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->network_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('network_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Price<span class="text-red-400 ">*</span></label>
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                    <input type="text" id="price_edit" name="price_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                </div>
                                                @error('price_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Quotation Number</label>
                                                <input value="{{ old('quotation_number_edit') }}" id="quotation_number_edit" type="text" name="quotation_number_edit" class="form-input mb-1 {{ $errors->has('quotation_number_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Quotation Number">
                                                @error('quotation_number_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="leads_status" class="inline-block mb-2 text-base font-medium">Sender</label>
                                                <select value="{{ old('sender_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="sender_guid_edit" id="sender_guid_edit">
                                                    <option value="">- No selected -</option>
                                                    @foreach($users as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('sender_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="quotation_publish" class="inline-block mb-2 text-base font-medium">Quotation Publish</label>
                                                <input type="text" name="quotation_publish_edit" id="quotation_publish_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date" disabled>
                                                @error('quotation_publish_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="leads_status" class="inline-block mb-2 text-base font-medium">Portofolio Publish</label>
                                                <select value="{{ old('portofolio_publish_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="portofolio_publish_edit" id="portofolio_publish_edit">
                                                    <option value="1">True</option>
                                                    <option value="0">False</option>
                                                </select>
                                                @error('portofolio_publish_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description<span class="text-red-400 ">*</span></label>
                                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_edit" name="description_edit" rows="3"></textarea>
                                            @error('description_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelEdit" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
                                            Cancel
                                        </button>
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
                                </form>
                            </div>
                            <div id="div-view" class="hidden flex flex-col h-full">
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="xl:col-span-6 flex items-center">
                                        <div class="ml-2 flex flex-col justify-center items-start">
                                            <h5 id="name_view" class="mb-1"></h5>
                                            <div class="flex space-x-2">
                                                <label id="office_view" class="text-slate-400"></label>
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
                                            <div class="text-slate-400 mr-2 w-16">Pic:</div>
                                            <div id="pic_view">-</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                        General Information
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Company</div>
                                        <label id="company_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Client</div>
                                        <label id="client_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Network</div>
                                        <label id="network_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Category</div>
                                        <label id="category_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Type</div>
                                        <label id="type_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">TOP</div>
                                        <label id="top_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Email</div>
                                        <label id="email_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Price</div>
                                        <label id="price_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Quotation Number</div>
                                        <label id="quotation_number_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Sender</div>
                                        <label id="sender_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Quotation Publish</div>
                                        <label id="quotation_publish_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Portofolio Publish</div>
                                        <label id="portofolio_publsih_view">-</label>
                                    </div>
                                    <div class="col-span-12 flex flex-col">
                                        <div class="text-slate-400 text-xs">Description</div>
                                        <label id="description_view">-</label>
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
            var typeLabels = @json($typeLabels);
            var typeData = @json($typeData);
            var categoryLabels = @json($categoryLabels);
            var categoryData = @json($categoryData);
            var statusLabels = @json($statusLabels);
            var statusData = @json($statusData);

            failedInsert();
            failedEdit();

            initialDataTable(false);

            //ACTION BUTTON IN DATATABLE
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
            // actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('leads-view-data') }}");
            //END

            //CHART DASHBOARD
            pieChart('typeChart', typeData, typeLabels, 300, 250, 'leads');
            pieChart('categoryChart', categoryData, categoryLabels, 300, 250, 'leads');
            barChart('statusChart', statusData, statusLabels, 350);
            //END

            //FORMAT PRICE
            inputDecimal('price');
            inputDecimal('price_edit');
            //END

            //ENABLE DATE
            $('#sender_guid').on('change', function() {
                $('#quotation_publish').prop('disabled', false);

                flatpickr(document.getElementById("quotation_publish"), {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d"
                });
            });

            $('#sender_guid_edit').on('change', function() {
                $('#quotation_publish_edit').prop('disabled', false);

                flatpickr(document.getElementById("quotation_publish_edit"), {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d"
                });
            });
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

            //EMAIL CLIENT
            $('#client_guid').on('change', function() {
                let selectedOption = $(this).find('option:selected');
                let email = selectedOption.data('email');

                $('#client_email').val(email);
            });

            $('#client_guid_edit').on('change', function() {
                let selectedOption = $(this).find('option:selected');
                let email = selectedOption.data('email');

                $('#client_email_edit').val(email);
            });

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");

                editData(guid);
            }

            if (urlParams.has("view")) {
                const guid = urlParams.get("view");

                viewData(guid);
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                var route = "{{ route('leads-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                swal("{{ route('leads-view-data') }}", guid);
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

                let url = "{{ route('leads-datatable-data') }}";
                let listFilter = ['office', 'client', 'pic', 'type', 'category', 'status'];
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
                            html += '<h6>' + data['leads_name'] + '</h6>';
                            html += '<p class="text-slate-400 dark:text-slate-200">' + (data['office'] != null ? data['office']['office_name'] : '-') + '</p>';
                            html += '</div>';

                            return html;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            let html = '';
                            html += '<div class="grow">'
                            html += '<p>' + (data['client'] != null ? data['client']['client_name'] : "-") + '</p>'
                            html += '<p class="text-slate-400 dark:text-slate-200">' + (data['company'] != null ? data['company']['company_name'] : "-") + '</p>'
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

                            let route = "{{ route('leads-view-page', ['guid' => 'GUID']) }}".replace('GUID', data['guid']);
                            html += `
                                    <div class="flex justify-center items-center">
                                        <div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                            if (access['marketing-leads']['is_read'] == true) {
                                html += `<li>
                                                        <a href="${route}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                            }

                            if (access['marketing-leads']['is_update'] == true) {
                                html += `<li>
                                            <a href="{{ route('leads-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                            }

                            if (access['marketing-leads']['is_delete'] == true) {
                                html += `<li>
                                            <a href="{{ route('leads-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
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

            function openDrawerAdd() {
                renderChoices("leads_type", 'Select Type', false, typeSelected);
                renderChoices("leads_category", 'Select Category', false, categorySelected);
                renderChoices("leads_top", 'Select TOP', false, topSelected);
                renderChoices("leads_status", 'Select Status', false, statusSelected);
                renderChoices("office_guid", 'Select Office', false, officeSelected);
                renderChoices("company_guid", 'Select Company', false, companySelected);
                renderChoices("client_guid", 'Select Client', false, clientSelected);
                renderChoices("pic_guid", 'Select PIC', false, picSelected);
                renderChoices("network_guid", 'Select Network', false, networkSelected);
                renderChoices("sender_guid", 'Select Sender', true, senderSelected);
                renderChoices("portofolio_publish", 'Select Postofolio Publish', false, portofolioSelected);

                hideShowCard('Add Data', 'add');
            }

            function viewData(guid) {
                var route = "{{ route('leads-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#name_view').text(response.data.leads_name);
                        $('#code_view').text(response.data.leads_number);

                        $('#type_view').text(response.data.type.value1);
                        $('#category_view').text(response.data.category.value1);
                        $('#top_view').text(response.data.top.value1);
                        $('#description_view').text(response.data.description != null ? response.data.description : '-');

                        if (response.data.status) {
                            let typeDetail = response.data.status;
                            let typeViewHTML = '';

                            if (typeDetail.value2 == null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                       ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 == null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                      <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        ${typeDetail.value1}
                                    </span>
                                `;
                            }

                            $('#status_view').html(typeViewHTML);
                        } else {
                            $('#status_view').html('-');
                        }

                        lucide.createIcons();

                        $('#company_view').text(response.data.company.company_name);
                        $('#office_view').text(response.data.office.office_name);
                        $('#client_view').text(response.data.client.client_name);
                        $('#pic_view').text(response.data.pic.name);
                        $('#network_view').text(response.data.network.network_name);
                        $('#email_view').text(response.data.client_email != null ? response.data.client_email : '-');
                        $('#price_view').text('Rp. ' + response.data.price.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                        $('#sender_view').text(response.data.sender != null ? response.data.sender.name : '-');

                        $('#quotation_publish_view').text('-');
                        if (response.data.quotation_publish) {
                            const date = new Date(response.data.quotation_publish);
                            const options = {
                                day: 'numeric',
                                month: 'short',
                                year: 'numeric'
                            };
                            const formatted = date.toLocaleDateString('en-GB', options);
                            $('#quotation_publish_view').text(formatted);
                        }

                        $('#quotation_number_view').text(response.data.quotation_number != null ? response.data.quotation_number : '-');
                        $('#portofolio_publsih_view').text(response.data.portofolio_publish ? 'True' : 'False');

                        hideShowCard('Leads Details', 'view');
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(guid) {
                if (failedDataEdit == null) {

                    var route = "{{ route('leads-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#leads_name_edit').val(response.data.leads_name);
                            $('#leads_number_edit').val(response.data.leads_number);
                            $('#guid').val(response.data.guid);
                            $('#client_email_edit').val(response.data.client_email != null ? response.data.client_email : response.data.client.email);

                            renderChoices("leads_type_edit", 'Select Type', false, response.data.type_leads_id);
                            renderChoices("leads_category_edit", 'Select Category', false, response.data.category_leads_id);
                            renderChoices("leads_top_edit", 'Select TOP', false, response.data.top_leads_id);
                            renderChoices("leads_status_edit", 'Select Status', false, response.data.status_leads_id);
                            renderChoices("office_guid_edit", 'Select Office', false, response.data.office_guid);
                            renderChoices("company_guid_edit", 'Select Company', false, response.data.company_guid);
                            renderChoices("client_guid_edit", 'Select Client', false, response.data.client_guid);
                            renderChoices("pic_guid_edit", 'Select PIC', false, response.data.pic_guid);
                            renderChoices("network_guid_edit", 'Select Network', false, response.data.network_guid);
                            renderChoices("sender_guid_edit", 'Select Sender', true, response.data.sender_guid);
                            renderChoices("portofolio_publish_edit", 'Select Postofolio Publish', false, response.data.portofolio_publish.toString());
                            $('#description_edit').val(response.data.description);

                            $('#price_edit').val(response.data.price.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));

                            $('#quotation_number_edit').val(response.data.quotation_number);

                            $('#quotation_publish_edit').prop('disabled', response.data.sender_guid != null ? false : true);

                            $('#quotation_publish_edit').val('');
                            if (response.data.quotation_publish) {
                                let date = response.data.quotation_publish;
                                const datePicker = document.getElementById("quotation_publish_edit");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    altInput: true,
                                    altFormat: "d M Y",
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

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
                    $('#leads_number').val(failedData['leads_number']);
                    $('#leads_name').val(failedData['leads_name']);
                    $('#description').val(failedData['description']);
                    $('#client_email').val(failedData['client_email']);

                    typeSelected = failedData['leads_type'];
                    statusSelected = failedData['leads_status'];
                    topSelected = failedData['leads_top'];
                    categorySelected = failedData['leads_category'];
                    officeSelected = failedData['office_guid'];
                    companySelected = failedData['company_guid'];
                    clientSelected = failedData['client_guid'];
                    picSelected = failedData['pic_guid'];
                    networkSelected = failedData['network_guid'];
                    senderSelected = failedData['sender_guid'];
                    portofolioSelected = failedData['portofolio_publish'];

                    if (senderSelected) {
                        $('#quotation_publish').prop('disabled', false);
                        $('#quotation_publish').val(failedData['quotation_publish']);
                    }

                    $('#price').val(failedData['price']);
                    openDrawerAdd();
                }
            }

            function failedEdit() {
                if (failedDataEdit) {
                    $('#leads_name_edit').val(failedDataEdit['leads_name_edit']);
                    $('#leads_number_edit').val(failedDataEdit['leads_number_edit']);
                    $('#guid').val(failedDataEdit['guid']);
                    $('#client_email').val(failedDataEdit['client_email_edit']);

                    renderChoices("leads_type_edit", 'Select Type', false, failedDataEdit['leads_type_edit']);
                    renderChoices("leads_category_edit", 'Select Category', false, failedDataEdit['leads_category_edit']);
                    renderChoices("leads_top_edit", 'Select TOP', false, failedDataEdit['leads_top_edit']);
                    renderChoices("leads_status_edit", 'Select Status', false, failedDataEdit['leads_status_edit']);
                    renderChoices("office_guid_edit", 'Select Office', false, failedDataEdit['office_guid_edit']);
                    renderChoices("company_guid_edit", 'Select Company', false, failedDataEdit['company_guid_edit']);
                    renderChoices("client_guid_edit", 'Select Client', false, failedDataEdit['client_guid_edit']);
                    renderChoices("pic_guid_edit", 'Select PIC', false, failedDataEdit['pic_guid_edit']);
                    renderChoices("network_guid_edit", 'Select Network', false, failedDataEdit['network_guid_edit']);
                    renderChoices("sender_guid_edit", 'Select Sender', true, failedDataEdit['sender_guid_edit']);
                    renderChoices("portofolio_publish_edit", 'Select Postofolio Publish', false, failedDataEdit['portofolio_publish_edit']);
                    $('#description_edit').val(failedDataEdit['description_edit']);

                    $('#price_edit').val(failedDataEdit['price_edit']);

                    $('#quotation_number_edit').val(failedDataEdit['quotation_number_edit']);

                    if (failedDataEdit['quotation_publish_edit']) {
                        let date = failedDataEdit['quotation_publish_edit'];

                        $('#quotation_publish_edit').prop('disabled', false);
                        const datePicker = document.getElementById("quotation_publish_edit");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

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