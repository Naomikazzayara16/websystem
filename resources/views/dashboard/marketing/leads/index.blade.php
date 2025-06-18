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
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                    <div class="card-body rounded-lg">
                        <div class="flex justify-between text-center items-center w-full">
                            <div class="w-full max-w-[300px] xl:max-w-[30rem]">
                                <div class="relative ltr:ml-2 group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                    <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                        placeholder="Search" autocomplete="off">
                                    <i data-lucide="search"
                                        class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                </div>
                            </div>
                            <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                            <a href="{{ route('export.leads.data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                            </a>
                            @php
                            $access = session('permission_access');
                            @endphp
                            @if ($access['marketing-leads']['is_create'])
                            <a id="btnAddData" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="xl:col-span-6">
                <div class="card rounded-lg h-20">
                    <div class="card-body rounded-lg">
                        <div class="flex justify-between">
                            <div class="flex justify-start">
                                <h5 id="header">Analytics</h5>
                            </div>
                            <div id="div-back" class="hidden flex justify-end">
                                <button id="btnBack" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="card rounded-lg max-w-4xl overflow-auto">
                    <div class="card-body rounded-lg max-w-4xl">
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
            <div class="xl:col-span-6">
                <div class="card rounded-lg max-w-full">
                    <div class="card-body rounded-lg">
                        <div id="div-dashboard" class="flex flex-col h-full">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                <div class="xl:col-span-3 flex flex-col bg-purple-100 rounded-md p-6">
                                    <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                        <i data-lucide="file-edit"></i>
                                    </div>
                                    <div class="mt-4">
                                        <p class="text-slate-400 text-xs">Total</p>
                                        <h5>{{ $total }}</h5>
                                    </div>
                                </div>

                                @foreach ($offices as $item)
                                @php
                                $officeName = $item->office_name ?? '-';
                                $colors = [
                                'WIT Bandung' => ['bg' => 'bg-custom-100', 'icon' => 'bg-custom-500'],
                                'WIT Jakarta' => ['bg' => 'bg-orange-100', 'icon' => 'bg-orange-500'],
                                'WIT Surabaya' => ['bg' => 'bg-green-100', 'icon' => 'bg-green-500'],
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
                                        <h5>{{ $item->total_leads }}</h5>
                                    </div>
                                </div>
                                @endforeach

                                <div class="xl:col-span-6 flex flex-col font-medium">
                                    Type
                                </div>

                                <div class="xl:col-span-6 flex flex-col font-medium">
                                    Category
                                </div>

                                <div class="xl:col-span-6 flex flex-col">
                                    <div id="typeChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                </div>

                                <div class="xl:col-span-6 flex flex-col mr-2">
                                    <div id="categoryChart" class="apex-charts w-full h-full"></div>
                                </div>

                                <div class="xl:col-span-12 flex flex-col font-medium">
                                    Status
                                </div>

                                <div class="xl:col-span-12 flex flex-col">
                                    <div id="statusChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                </div>
                            </div>
                        </div>
                        <div id="div-add" class="hidden">
                            <form id="formAdd" class="flex flex-col h-full" action="{{ route('leads-add-data') }}" method="POST" enctype="multipart/form-data">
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
                                        <label for="email" class="inline-block mb-2 text-base font-medium">Name</label>
                                        <input type="text" name="leads_name" value="{{ old('leads_name') }}" id="leads_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                        @error('leads_name')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="leads_type" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('leads_type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_type" id="leads_type">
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
                                            </select>
                                            @error('client_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('pic_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                            </select>
                                            @error('pic_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="network_guid" class="inline-block mb-2 text-base font-medium">Network<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('network_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="network_guid" id="network_guid">
                                            </select>
                                            @error('network_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-right justify-end gap-2 mt-4">
                                    <button type="reset" id="cancelAdd" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
                            <form id="formEdit" class="flex flex-col h-full" action="{{ route('leads-edit-data') }}" method="POST" enctype="multipart/form-data">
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
                                            </select>
                                            @error('client_guid_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="pic_guid_edit" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('pic_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid_edit" id="pic_guid_edit">
                                            </select>
                                            @error('pic_guid_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="network_guid_edit" class="inline-block mb-2 text-base font-medium">Network<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('network_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="network_guid_edit" id="network_guid_edit">
                                            </select>
                                            @error('network_guid_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12">
                                        <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                                        <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description_edit" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="flex items-right justify-end gap-2 mt-4">
                                    <button type="reset" id="cancelEdit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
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
                                <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium mt-4">
                                    General Information
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">Company</div>
                                    <label id="company_view">-</label>
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">Client</div>
                                    <label id="client_view">-</label>
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">Network</div>
                                    <label id="network_view">-</label>
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">Category</div>
                                    <label id="category_view">-</label>
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">Type</div>
                                    <label id="type_view">-</label>
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">TOP</div>
                                    <label id="top_view">-</label>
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
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Client</label>
                                <select value="{{ old('client_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="client_filter" id="client_filter">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">PIC</label>
                                <select value="{{ old('pic_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="pic_filter" id="pic_filter">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                                <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                                <select value="{{ old('category_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_filter" id="category_filter">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                                <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                    <button type="reset" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <!-- apexcharts js -->
    <script src="{{ asset( './assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        let isOpen = false;

        $(document).ready(function() {
            var elementLeadsType = document.getElementById('leads_type');
            var elementLeadsCategory = document.getElementById('leads_category');
            var elementLeadsTop = document.getElementById('leads_top');
            var elementLeadsStatus = document.getElementById('leads_status');
            var elementPic = document.getElementById('pic_guid');
            var elementCompany = document.getElementById('company_guid');
            var elementClient = document.getElementById('client_guid');
            var elementOffice = document.getElementById('office_guid');
            var elementNetwork = document.getElementById('network_guid');
            var elementLeadsTypeEdit = document.getElementById('leads_type_edit');
            var elementLeadsCategoryEdit = document.getElementById('leads_category_edit');
            var elementLeadsTopEdit = document.getElementById('leads_top_edit');
            var elementLeadsStatusEdit = document.getElementById('leads_status_edit');
            var elementPicEdit = document.getElementById('pic_guid_edit');
            var elementCompanyEdit = document.getElementById('company_guid_edit');
            var elementClientEdit = document.getElementById('client_guid_edit');
            var elementOfficeEdit = document.getElementById('office_guid_edit');
            var elementNetworkEdit = document.getElementById('network_guid_edit');
            var elementLeadsTypeFilter = document.getElementById('type_filter');
            var elementLeadsCategoryFilter = document.getElementById('category_filter');
            var elementLeadsStatusFilter = document.getElementById('status_filter');
            var elementPicFilter = document.getElementById('pic_filter');
            var elementClientFilter = document.getElementById('client_filter');
            var elementOfficeFilter = document.getElementById('office_filter');
            const leads_type = $('#leads_type');
            const leads_category = $('#leads_category');
            const leads_status = $('#leads_status');
            const leads_top = $('#leads_top');
            const pic = $('#pic_guid');
            const network = $('#network_guid');
            const company = $('#company_guid');
            const client_add = $('#client_guid');
            const office = $('#office_guid');
            const leads_type_edit = $('#leads_type_edit');
            const leads_category_edit = $('#leads_category_edit');
            const leads_status_edit = $('#leads_status_edit');
            const leads_top_edit = $('#leads_top_edit');
            const pic_edit = $('#pic_guid_edit');
            const network_edit = $('#network_guid_edit');
            const company_edit = $('#company_guid_edit');
            const client_edit = $('#client_guid_edit');
            const office_edit = $('#office_guid_edit');
            const type_filter = $('#type_filter');
            const category_filter = $('#category_filter');
            const status_filter = $('#status_filter');
            const pic_filter = $('#pic_filter');
            const client_filter = $('#client_filter');
            const office_filter = $('#office_filter');
            const urlParams = new URLSearchParams(window.location.search);
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var leadsTypeEdit = null;
            var leadsCategoryEdit = null;
            var leadsStatusEdit = null;
            var leadsTopEdit = null;
            var officeSelectedEdit = null;
            var companySelectedEdit = null;
            var clientSelectedEdit = null;
            var picSelectedEdit = null;
            var networkSelectedEdit = null;
            var officeSelectedFilter = null;
            var clientSelectedFilter = null;
            var picSelectedFilter = null;
            var statuSelectedFilter = null;
            var typeSelectedFilter = null;
            var categorySelectedFilter = null;
            var typeLabels = @json($typeLabels);
            var typeData = @json($typeData);
            var categoryLabels = @json($categoryLabels);
            var categoryData = @json($categoryData);
            var statusLabels = @json($statusLabels);
            var statusData = @json($statusData);

            failedInsert();
            failedEdit();

            initialDataTable(false);

            //ACTION BY BUTTON DATATABLE
            $("#basic_tables").on('click', '.view-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                viewData(guid);
            });

            $("#basic_tables").on('click', '.edit-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                editData(guid);
            });

            $("#basic_tables").on("click", ".delete-data", function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                var route = "{{ route('leads-delete-data', ['guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', guid);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
                        cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20',
                    },
                    buttonsStyling: false,
                    showCloseButton: true,
                    willClose: () => {}
                }).then(function(result) {
                    if (result.value) {
                        Swal.fire({
                            title: "Deleting...",
                            text: "Please wait while we delete the data.",
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        });
                        fetch(route, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                window.location.href = "{{ route('leads-view-data') }}";
                            })
                            .catch(error => {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'There was a problem deleting your file.',
                                    icon: 'error',
                                    customClass: {
                                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                                    },
                                });
                            });
                    }
                });
            });

            //CHART DASHBOARD
            var options = {
                series: typeData,
                labels: typeLabels,
                chart: {
                    height: 350,
                    type: 'pie',
                    offsetY: -10,
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        const value = opts.w.config.series[opts.seriesIndex];
                        return `${value}`;
                    },
                    style: {
                        fontSize: '10px',
                        fontWeight: 'bold',
                    }
                },
                colors: getColor(typeLabels.length),
                fill: {
                    opacity: 1
                },
                states: {
                    hover: {
                        filter: {
                            type: 'none'
                        }
                    }
                },
                tooltip: {
                    theme: "custom",
                    fillSeriesColor: false,
                    custom: function({
                        seriesIndex,
                        w
                    }) {
                        return `
                            <div style="
                                background: #f1f5f9; 
                                color: #64748b; 
                                padding: 5px 10px; 
                                border-radius: 5px; 
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                            ">
                                ${w.globals.labels[seriesIndex]}: ${w.globals.series[seriesIndex]}
                            </div>
                        `;
                    }
                },
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    markers: {
                        width: 10,
                        height: 10
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 2
                    }
                },
            };

            var chart = new ApexCharts(document.querySelector("#typeChart"), options);
            chart.render();

            var options2 = {
                series: categoryData,
                labels: categoryLabels,
                chart: {
                    height: 350,
                    type: 'pie',
                    offsetY: -10
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        const value = opts.w.config.series[opts.seriesIndex];
                        return `${value}`;
                    },
                    style: {
                        fontSize: '10px',
                        fontWeight: 'bold',
                    }
                },
                colors: getColor(categoryLabels.length),
                fill: {
                    opacity: 1
                },
                states: {
                    hover: {
                        filter: {
                            type: 'none'
                        }
                    }
                },
                tooltip: {
                    theme: "custom",
                    fillSeriesColor: false,
                    custom: function({
                        seriesIndex,
                        w
                    }) {
                        return `
                            <div style="
                                background: #f1f5f9; 
                                color: #64748b; 
                                padding: 5px 10px; 
                                border-radius: 5px; 
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                            ">
                                ${w.globals.labels[seriesIndex]}: ${w.globals.series[seriesIndex]}
                            </div>
                        `;
                    }
                },
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    markers: {
                        width: 10,
                        height: 10
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 2
                    }
                },
            };

            var chart2 = new ApexCharts(document.querySelector("#categoryChart"), options2);
            chart2.render();

            var options3 = {
                series: [{
                    name: 'Leads',
                    data: statusData
                }],
                chart: {
                    height: 350,
                    type: 'bar',
                },
                plotOptions: {
                    bar: {
                        borderRadius: 10,
                        dataLabels: {
                            position: 'top',
                        },
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val;
                    },
                    offsetY: -20,
                    style: {
                        fontSize: '12px',
                        colors: ["#304758"]
                    }
                },
                xaxis: {
                    categories: statusLabels,
                    position: 'top',
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    crosshairs: {
                        fill: {
                            type: 'gradient',
                            gradient: {
                                colorFrom: '#D8E3F0',
                                colorTo: '#BED1E6',
                                stops: [0, 100],
                                opacityFrom: 0.4,
                                opacityTo: 0.5,
                            }
                        }
                    },
                    tooltip: {
                        enabled: true,
                    }
                },
                yaxis: {
                    max: 70,
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false,
                    },
                    labels: {
                        show: false,
                        formatter: function(val) {
                            return val;
                        }
                    }
                },
                colors: ['#FF7F50'],
            };

            var chart3 = new ApexCharts(document.querySelector("#statusChart"), options3);
            chart3.render();
            //END

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                var route = "{{ route('leads-delete-data', ['guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', guid);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
                        cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20',
                    },
                    buttonsStyling: false,
                    showCloseButton: true,
                    willClose: () => {}
                }).then(function(result) {
                    if (result.value) {
                        Swal.fire({
                            title: "Deleting...",
                            text: "Please wait while we delete the data.",
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        });
                        fetch(route, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                window.location.href = "{{ route('leads-view-data') }}";
                            })
                            .catch(error => {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'There was a problem deleting your file.',
                                    icon: 'error',
                                    customClass: {
                                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                                    },
                                });
                            });
                    }
                });
            }

            if (urlParams.has("view")) {
                const guid = urlParams.get("view");

                viewData(guid);
            }

            //START ACTION BUTTON
            $('#btnAddData').on('click', function(e) {
                e.preventDefault();

                openDrawerAdd();
            });

            $('#btnBack').on('click', function(e) {
                e.preventDefault();

                $('#header').text('Analytics');

                $('#div-back').addClass('hidden');

                if (!$('#div-add').hasClass('hidden')) {
                    $('#div-add').addClass('hidden');
                }

                if (!$('#div-edit').hasClass('hidden')) {
                    $('#div-edit').addClass('hidden');
                }

                if (!$('#div-view').hasClass('hidden')) {
                    $('#div-view').addClass('hidden');
                }

                $('#div-dashboard').removeClass('hidden');

            });

            $('#cancelAdd').on('click', function(e) {
                e.preventDefault();

                $('#header').text('Analytics');

                $('#div-back').addClass('hidden');

                if (!$('#div-add').hasClass('hidden')) {
                    $('#div-add').addClass('hidden');
                }

                if (!$('#div-edit').hasClass('hidden')) {
                    $('#div-edit').addClass('hidden');
                }

                if (!$('#div-view').hasClass('hidden')) {
                    $('#div-view').addClass('hidden');
                }

                $('#div-dashboard').removeClass('hidden');

            });

            $('#cancelEdit').on('click', function(e) {
                e.preventDefault();

                $('#header').text('Analytics');

                $('#div-back').addClass('hidden');

                if (!$('#div-add').hasClass('hidden')) {
                    $('#div-add').addClass('hidden');
                }

                if (!$('#div-edit').hasClass('hidden')) {
                    $('#div-edit').addClass('hidden');
                }

                if (!$('#div-view').hasClass('hidden')) {
                    $('#div-view').addClass('hidden');
                }

                $('#div-dashboard').removeClass('hidden');

            });
            //END

            //FOR DROPDOWN ACTION BUTTON DATATABLE
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

                console.log('client_guid before submit:', $('#client_guid').val());

                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });
            //END

            //FOR DROPDOWN ACTION BUTTON DATATABLE
            $(document).on('click', '.dropdown-toggle-action', function(e) {
                e.preventDefault();
                const menu = $(this).siblings('.dropdown-menu-action');

                $('.dropdown-menu-action').not(menu).addClass('hidden');

                menu.toggleClass('hidden');
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu-action').addClass('hidden');
                }
            });
            //END

            //FOR ACTION INPUT SEARCH
            $('#customSearch').on('change', function() {
                initialDataTable(true);
            });
            //END

            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                officeSelectedFilter = null;
                clientSelectedFilter = null;
                picSelectedFilter = null;
                statuSelectedFilter = null;
                typeSelectedFilter = null;
                categorySelectedFilter = null;
                listOffice("filter");
                listClient("filter");
                listPic("filter");
                listLeadsType("filter");
                listLeadsCategory("filter");
                listLeadsStatus("filter");
            });

            $(document).on('click', '#apply-filter', function(e) {
                if (($('#office_filter').val() != '') || ($('#clienr_filter').val() != '') || ($('#pic_filter').val() != '') || ($('#status_filter').val() != '') || ($('#type_filter').val() != '') || ($('#category_filter').val() != '')) {

                    officeSelectedFilter = office_filter.val();
                    clientSelectedFilter = client_filter.val();
                    picSelectedFilter = pic_filter.val();
                    statuSelectedFilter = status_filter.val();
                    typeSelectedFilter = type_filter.val();
                    categorySelectedFilter = type_filter.val();

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                } else {

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                }
            });

            $("#filterBtnWrapper").on("click", function() {
                openModal();
            });
            //END

            // RENDER CHOICES DIVISION
            const initialChoicesInstance = new Choices(client[0], {
                searchEnabled: true,
                removeItemButton: true,
                placeholderValue: "Select Cllent"
            });
            client.data('choices', initialChoicesInstance);

            //UPDATE LIST DIVISION SESUAI DEPARTMENT
            company.on('change', function() {
                listClient(company.val());
            });

            //FUNCTION
            function initialDataTable(isFilter) {

                let listFilter = [];

                if ($('#office_filter').val()) listFilter.push($('#office_filter option:selected').text());
                if ($('#client_filter').val()) listFilter.push($('#client_filter option:selected').text());
                if ($('#pic_filter').val()) listFilter.push($('#pic_filter option:selected').text());
                if ($('#type_filter').val()) listFilter.push($('#type_filter option:selected').text());
                if ($('#category_filter').val()) listFilter.push($('#category_filter option:selected').text());
                if ($('#status_filter').val()) listFilter.push($('#status_filter option:selected').text());

                if (listFilter.length > 0) {
                    $("#listFilterBtnWrapper").html(`
                        <div id="listFilterContainer" class="h-10 flex flex-wrap gap-2 items-center ml-2 p-2 border border-purple-200 bg-white rounded-md">
                        </div>
                    `);

                    listFilter.forEach(function(item) {
                        $("#listFilterContainer").append(`
                            <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">
                                ${item}
                            </span>
                        `);
                    });
                    $('#listFilterBtnWrapper').addClass('mb-2');
                } else {
                    $("#listFilterBtnWrapper").html('');
                    $('#listFilterBtnWrapper').removeClass('mb-2');
                }

                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: false,
                    paging: true,
                    length: false,
                    order: [],
                    autoWidth: false,
                    ajax: {
                        "url": "{{ route('leads-datatable-data') }}",
                        "type": "GET",
                        "data": function(d) {
                            return $.extend({}, d, {
                                search: $('#customSearch').val(),
                                draw: d.draw,
                                start: d.start,
                                length: d.length,
                                pic: $('#pic_filter').val(),
                                client: $('#client_filter').val(),
                                office: $('#office_filter').val(),
                                status: $('#status_filter').val(),
                                type: $('#type_filter').val(),
                                category: $('#category_filter').val(),
                            });
                        },
                        "dataSrc": function(json) {
                            return json.data;
                        }
                    },
                    columns: [{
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
                                html += '<p class="text-slate-400 dark:text-slate-200">' + data['office'] != null ? data['office']['office_name'] : '-' + '</p>';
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
                                return (!data['leads_status']['value3'] && data['leads_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['leads_status']['icon'] + '" class="size-3 mr-1.5"></i>' + data['leads_status']['value1'] + '</span>' : (!data['leads_status']['value3'] && !data['leads_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['leads_status']['value1'] + '</span>' : (data['leads_status']['value3'] && data['leads_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['leads_status']['value3'] + '; color:' + data['leads_status']['value2'] + '"><i data-lucide="' + data['leads_status']['icon'] + '" class="size-3 mr-1.5"></i>' + data['leads_status']['value1'] + '</span>' : (data['leads_status']['value3'] && !data['leads_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['leads_status']['value3'] + '; color:' + data['leads_status']['value2'] + '">' + data['leads_status']['value1'] + '</span>' : '-';
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += `
                                    <div class="flex justify-center items-center">
                                        <div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                if (access['marketing-leads']['is_read'] == true) {
                                    html += `<li>
                                               <a href="{{ route('leads-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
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
                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start" <"#filterBtnWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper">>>t<"flex justify-between items-center"ip>>',
                    initComplete: function() {
                        $('#basic_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                    },
                    displayLength: 10,
                    lengthChange: false
                });
            }

            function viewData(guid) {
                var route = "{{ route('leads-detail-data', ['guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#name_view').text(response.data.leads_name);
                        $('#code_view').text(response.data.leads_number);

                        $('#type_view').text(response.data.leads_type.value1);
                        $('#category_view').text(response.data.leads_category.value1);
                        $('#top_view').text(response.data.leads_top.value1);

                        if (response.data.leads_status) {
                            let typeDetail = response.data.leads_status;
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
                        $('#pic_view').text(response.data.leads_pic.name);
                        $('#network_view').text(response.data.network.network_name);

                        //PENGATURAN CONTENT CARD
                        $('#header').text('Employee Detail');
                        $('#div-back').removeClass('hidden');

                        if (!$('#div-add').hasClass('hidden')) {
                            $('#div-add').addClass('hidden');
                        }

                        if (!$('#div-dahsboard').hasClass('hidden')) {
                            $('#div-dashboard').addClass('hidden');
                        }

                        if (!$('#div-edit').hasClass('hidden')) {
                            $('#div-edit').addClass('hidden');
                        }

                        if (!$('#div-view').hasClass('hidden')) {
                            $('#div-view').addClass('hidden');
                        }

                        $('#div-view').removeClass('hidden');

                        $('.dropdown-menu-action').addClass('hidden');
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listExcel() {
                setTimeout(() => {
                    let dropdown = $('#element-excel');
                    dropdown.appendTo('#excelWrapper');

                    if (isOpen) {
                        dropdown.removeClass('block').addClass('hidden')
                        isOpen = false;
                    } else {
                        dropdown.removeClass('hidden').addClass('block');
                        isOpen = true;
                    }

                }, 100);
            }

            function openDrawerAdd() {
                listLeadsType("add");
                listLeadsCategory("add");
                listLeadsTop("add");
                listLeadsStatus("add");
                listOffice("add");
                listCompany("add");
                listClient("add");
                listPIC("add");
                listNetwork("add");

                $('#header').text('Add Data');
                $('#div-back').removeClass('hidden');

                if (!$('#div-dashboard').hasClass('hidden')) {
                    $('#div-dashboard').addClass('hidden');
                }

                if (!$('#div-edit').hasClass('hidden')) {
                    $('#div-edit').addClass('hidden');
                }

                if (!$('#div-view').hasClass('hidden')) {
                    $('#div-view').addClass('hidden');
                }

                $('#div-add').removeClass('hidden');
            }

            function listPIC(type) {
                pic.empty();
                pic_edit.empty();
                pic_filter.empty();

                $.ajax({
                    url: "{{ route('employee-dropdown-data') }}",
                    method: 'GET',
                    success: function(response) {
                        pic_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(user) {
                            const option = new Option(user.name, user.guid, false, false);
                            if (type === "add") {
                                pic.append(option);
                            } else if (type == 'edit') {
                                pic_edit.append(option);
                            } else {
                                pic_filter.append(option);
                            }
                        });

                        if (type == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementPic);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(pic[0], {
                                placeholderValue: 'Select Pic',
                                searchEnabled: true
                            });
                            pic.data('choices', newChoicesInstance);

                            if (failedData['pic_guid']) {
                                const choicesInstance = pic.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['pic_guid'].toString());
                                }
                            }
                        } else if (type == 'edit') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementPicEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(pic_edit[0], {
                                placeholderValue: 'Select Pic',
                                searchEnabled: true
                            });
                            pic_edit.data('choices', newChoicesInstance);

                            if (picSelectedEdit) {
                                const choicesInstance = pic_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(picSelectedEdit.toString());
                                }
                            }
                        } else {
                            // Inisialisasi ulang Choices
                            const $element = $(elementPicFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(pic_filter[0], {
                                placeholderValue: 'Select Pic',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            pic_filter.data('choices', newChoicesInstance);

                            if (picSelectedFilter) {
                                const choicesInstance = pic_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(picSelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listNetwork(type) {
                network.empty();
                network_edit.empty();

                $.ajax({
                    url: "{{ route('network-dropdown-data') }}",
                    method: 'GET',
                    success: function(response) {

                        if (response.data != null) {
                            response.data.forEach(function(item) {
                                const option = new Option(item.network_name, item.guid, false, false);

                                if (type == 'add') {
                                    network.append(option);
                                } else {
                                    network_edit.append(option);
                                }
                            });

                            if (type == 'add') {
                                // Inisialisasi ulang Choices
                                const $element = $(elementNetwork);
                                const choicesInstance = $element.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.destroy();
                                }

                                const newChoicesInstance = new Choices(network[0], {
                                    placeholderValue: 'Select Network',
                                    searchEnabled: true
                                });
                                network.data('choices', newChoicesInstance);

                                if (failedData['network_guid']) {
                                    const choicesInstance = network.data('choices');
                                    if (choicesInstance) {
                                        choicesInstance.setChoiceByValue(failedData['network_guid'].toString());
                                    }
                                }
                            } else {
                                // Inisialisasi ulang Choices
                                const $element = $(elementNetworkEdit);
                                const choicesInstance = $element.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.destroy();
                                }

                                const newChoicesInstance = new Choices(network_edit[0], {
                                    placeholderValue: 'Select Network',
                                    searchEnabled: true
                                });
                                network_edit.data('choices', newChoicesInstance);

                                if (networkSelectedEdit) {
                                    const choicesInstance = network_edit.data('choices');
                                    if (choicesInstance) {
                                        choicesInstance.setChoiceByValue(networkSelectedEdit.toString());
                                    }
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeadsType(type) {
                leads_type.empty();
                leads_type_edit.empty();
                type_filter.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '5']) }}",
                    method: 'GET',
                    success: function(response) {
                        type_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);

                            if (type == 'add') {
                                leads_type.append(option);
                            } else if (type == 'edit') {
                                leads_type_edit.append(option);
                            } else {
                                type_filter.append(option);
                            }
                        });

                        if (type == 'add') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsType);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_type.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_type[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads Type',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            leads_type.data('choices', newChoicesInstance);

                            if (failedData['leads_type']) {
                                const choicesInstance = leads_type.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['leads_type'].toString());
                                }
                            }
                        } else if (type == 'edit') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsTypeEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_type_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_type_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads Type',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            leads_type_edit.data('choices', newChoicesInstance);

                            if (leadsTypeEdit) {
                                const choicesInstance = leads_type_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(leadsTypeEdit.toString());
                                }
                            }
                        } else {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsTypeFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                type_filter.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(type_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads Type',
                                shouldSort: false,
                                shouldSortItems: false,
                                removeItemButton: true
                            });

                            type_filter.data('choices', newChoicesInstance);

                            if (typeSelectedFilter) {
                                const choicesInstance = type_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(typeSelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeadsCategory(type) {
                leads_category.empty();
                leads_category_edit.empty();
                category_filter.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '8']) }}",
                    method: 'GET',
                    success: function(response) {
                        category_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);

                            if (type == 'add') {
                                leads_category.append(option);
                            } else if (type == 'edit') {
                                leads_category_edit.append(option);
                            } else {
                                category_filter.append(option);
                            }
                        });

                        if (type == 'add') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsCategory);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_category.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_category[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads category',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            leads_category.data('choices', newChoicesInstance);

                            if (failedData['leads_category']) {
                                const choicesInstance = leads_category.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['leads_category'].toString());
                                }
                            }
                        } else if (type == 'edit') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsCategoryEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_category_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_category_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads category',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            leads_category_edit.data('choices', newChoicesInstance);

                            if (leadsCategoryEdit) {
                                const choicesInstance = leads_category_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(leadsCategoryEdit.toString());
                                }
                            }
                        } else {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsCategoryFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                category_filter.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(category_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads category',
                                shouldSort: false,
                                shouldSortItems: false,
                                removeItemButton: true
                            });

                            category_filter.data('choices', newChoicesInstance);

                            if (categorySelectedFilter) {
                                const choicesInstance = category_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(categorySelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeadsTop(type) {
                leads_top.empty();
                leads_top_edit.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '6']) }}",
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);

                            if (type == 'add') {
                                leads_top.append(option);
                            } else {
                                leads_top_edit.append(option);
                            }
                        });

                        if (type == 'add') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsTop);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_top.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_top[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads TOP',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            leads_top.data('choices', newChoicesInstance);

                            if (failedData['leads_top']) {
                                const choicesInstance = leads_top.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['leads_top'].toString());
                                }
                            }
                        } else {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsTopEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_top_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_top_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads TOP',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            leads_top_edit.data('choices', newChoicesInstance);

                            if (leadsTopEdit) {
                                const choicesInstance = leads_top_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(leadsTopEdit.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeadsStatus(type) {
                leads_status.empty();
                leads_status_edit.empty();
                status_filter.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '15']) }}",
                    method: 'GET',
                    success: function(response) {
                        status_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);

                            if (type == 'add') {
                                leads_status.append(option);
                            } else if (type == 'edit') {
                                leads_status_edit.append(option);
                            } else {
                                status_filter.append(option);
                            }
                        });

                        if (type == 'add') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsStatus);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_status.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_status[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads Status',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            leads_status.data('choices', newChoicesInstance);

                            if (failedData['leads_status']) {
                                const choicesInstance = leads_status.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['leads_status'].toString());
                                }
                            }
                        } else if (type == 'edit') {
                            const $element = $(elementLeadsStatusEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_status_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_status_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads Status',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            leads_status_edit.data('choices', newChoicesInstance);

                            if (leadsStatusEdit) {
                                const choicesInstance = leads_status_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(leadsStatusEdit.toString());
                                }
                            }
                        } else {
                            const $element = $(elementLeadsStatusFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                status_filter.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(status_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads Status',
                                shouldSort: false,
                                shouldSortItems: false,
                                removeItemButton: true
                            });

                            status_filter.data('choices', newChoicesInstance);

                            if (statuSelectedFilter) {
                                const choicesInstance = status_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(statuSelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listCompany(type) {
                company.empty();
                company_edit.empty();

                $.ajax({
                    url: "{{ route('company-dropdown-data') }}",
                    method: 'GET',
                    success: function(response) {
                        if (response.data) {
                            response.data.forEach(function(item) {
                                const option = new Option(item.company_name, item.guid, false, false);

                                if (type == 'add') {
                                    company.append(option);
                                } else {
                                    company_edit.append(option);
                                }
                            });
                        }

                        if (type == 'add') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementCompany);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                company.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(company[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Company'
                            });

                            company.data('choices', newChoicesInstance);

                            if (failedData['company_guid']) {
                                const choicesInstance = company.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['company_guid'].toString());
                                }
                            }
                        } else {
                            // Inisialisasi ulang Choices
                            const $element = $(elementCompanyEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                company_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(company_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Company'
                            });

                            company_edit.data('choices', newChoicesInstance);

                            if (companySelectedEdit) {
                                const choicesInstance = company_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(companySelectedEdit.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listClient(type) {
                client_add.empty();
                client_edit.empty();
                client_filter.empty();

                $.ajax({
                    url: "{{ route('client-dropdown-data') }}",
                    method: 'GET',
                    success: function(response) {
                        client_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.client_name + ' (' + item.company.company_name + ')', item.guid, false, false);

                            if (type == 'add') {
                                client_add.append(option);
                            } else if (type == 'edit') {
                                client_edit.append(option);
                            } else {
                                client_filter.append(option);
                            }
                        });

                        if (type == 'add') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementClient);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                client_add.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(client_add[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Client',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            client_add.data('choices', newChoicesInstance);

                            if (failedData['client_guid']) {
                                const choicesInstance = client_add.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['client_guid'].toString());
                                }
                            }
                        } else if (type == 'edit') {
                            const $element = $(elementClientEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                client_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(client_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Client',
                                shouldSort: false,
                                shouldSortItems: false
                            });

                            client_edit.data('choices', newChoicesInstance);

                            if (clientSelectedEdit) {
                                const choicesInstance = client_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(clientSelectedEdit.toString());
                                }
                            }
                        } else if (type == 'filter') {
                            const $element = $(elementClientFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                client_filter.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(client_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Client',
                                shouldSort: false,
                                shouldSortItems: false,
                                removeItemButton: true
                            });

                            client_filter.data('choices', newChoicesInstance);

                            if (clientSelectedFilter) {
                                const choicesInstance = client_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(clientSelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listOffice(type) {
                office.empty();
                office_edit.empty();
                office_filter.empty();

                $.ajax({
                    url: "{{ route('masterdata.office.list.data') }}",
                    method: 'GET',
                    success: function(response) {
                        office_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(office1) {
                            const option = new Option(office1.office_name, office1.guid, false, false);

                            if (type == 'add') {
                                office.append(option);
                            } else if (type == 'edit') {
                                office_edit.append(option);
                            } else {
                                office_filter.append(option);
                            }
                        });

                        if (type == 'add') {
                            // Inisialisasi ulang Choices
                            const $element = $(elementOffice);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(office[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Office'
                            });

                            office.data('choices', newChoicesInstance);

                            if (failedData['office_guid']) {
                                const choicesInstance = office.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['office_guid'].toString());
                                }
                            }
                        } else if (type == 'edit') {
                            const $element = $(elementOfficeEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(office_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Office'
                            });

                            office_edit.data('choices', newChoicesInstance);

                            if (officeSelectedEdit) {
                                const choicesInstance = office_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(officeSelectedEdit.toString());
                                }
                            }
                        } else {
                            const $element = $(elementOfficeFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(office_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Office',
                                removeItemButton: true
                            });

                            office_filter.data('choices', newChoicesInstance);

                            if (officeSelectedFilter) {
                                const choicesInstance = office_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(officeSelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function renderChoices(element) {
                const $element = $(element);

                const choicesInstance = $element.data('choices');

                if (choicesInstance) {
                    choicesInstance.destroy();
                }

                const newChoicesInstance = new Choices(element, {
                    searchEnabled: false
                });
                $element.data('choices', newChoicesInstance);
            }

            function editData(guid) {
                if (failedDataEdit == null) {

                    var route = "{{ route('leads-detail-data', ['guid' => '__GUID__']) }}";
                    route = route.replace('__GUID__', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            console.log(response.data);
                            $('#leads_name_edit').val(response.data.leads_name);
                            $('#leads_number_edit').val(response.data.leads_number);
                            $('#guid').val(response.data.guid);

                            officeSelectedEdit = response.data.office_guid;
                            companySelectedEdit = response.data.company_guid;
                            clientSelectedEdit = response.data.client_guid;
                            picSelectedEdit = response.data.pic_guid;
                            networkSelectedEdit = response.data.network_guid;
                            leadsTypeEdit = response.data.type_leads_id;
                            leadsTopEdit = response.data.top_leads_id;
                            leadsCategoryEdit = response.data.category_leads_id;
                            leadsStatusEdit = response.data.status_leads_id;
                            listLeadsType("edit");
                            listLeadsCategory("edit");
                            listLeadsTop("edit");
                            listLeadsStatus("edit");
                            listOffice("edit");
                            listCompany("edit");
                            listClient("edit");
                            listPIC("edit");
                            listNetwork("edit");
                            $('#description_edit').val(response.data.description);
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });

                    //PENGATURAN CONTENT CARD
                    $('#header').text('Edit Data');
                    $('#div-back').removeClass('hidden');

                    if (!$('#div-add').hasClass('hidden')) {
                        $('#div-add').addClass('hidden');
                    }

                    if (!$('#div-dashboard').hasClass('hidden')) {
                        $('#div-dashboard').addClass('hidden');
                    }

                    if (!$('#div-view').hasClass('hidden')) {
                        $('#div-view').addClass('hidden');
                    }

                    $('#div-edit').removeClass('hidden');

                    $('.dropdown-menu-action').addClass('hidden');
                }
            }

            function failedInsert() {

                if (failedData) {
                    $('#leads_number').val(failedData['leads_number']);
                    $('#leads_name').val(failedData['leads_name']);
                    $('#description').val(failedData['description']);
                    openDrawerAdd();
                }
            }

            function failedEdit() {
                if (failedDataEdit) {
                    $('#leads_name_edit').val(failedDataEdit['leads_name_edit']);
                    $('#leads_number_edit').val(failedDataEdit['leads_number_edit']);
                    $('#guid').val(failedDataEdit['guid']);

                    officeSelectedEdit = failedDataEdit['office_guid_edit'];
                    companySelectedEdit = failedDataEdit['company_guid_edit'];
                    clientSelectedEdit = failedDataEdit['client_guid_edit'];
                    picSelectedEdit = failedDataEdit['pic_guid_edit'];
                    networkSelectedEdit = failedDataEdit['network_guid_edit'];
                    leadsTypeEdit = failedDataEdit['leads_type_edit'];
                    leadsTopEdit = failedDataEdit['leads_top_edit'];
                    leadsCategoryEdit = failedDataEdit['leads_category_edit'];
                    leadsStatusEdit = failedDataEdit['leads_status_edit'];
                    listLeadsType("edit");
                    listLeadsCategory("edit");
                    listLeadsTop("edit");
                    listLeadsStatus("edit");
                    listOffice("edit");
                    listCompany("edit");
                    listClient("edit");
                    listPIC("edit");
                    listNetwork("edit");
                    $('#description').val(failedDataEdit['description']);

                    //PENGATURAN CONTENT CARD
                    $('#header').text('Edit Data');
                    $('#div-back').removeClass('hidden');

                    if (!$('#div-add').hasClass('hidden')) {
                        $('#div-add').addClass('hidden');
                    }

                    if (!$('#div-dashboard').hasClass('hidden')) {
                        $('#div-dashboard').addClass('hidden');
                    }

                    if (!$('#div-view').hasClass('hidden')) {
                        $('#div-view').addClass('hidden');
                    }

                    $('#div-edit').removeClass('hidden');

                    $('.dropdown-menu-action').addClass('hidden');
                }
            }

            //FOR DRAWER AND MODAL
            function toggleElementState(elementId, show, delay) {
                const bodyElement = document.body;

                if (document.getElementById("backDropDiv")) {
                    var backDropOverlay = document.getElementById("backDropDiv");
                } else {
                    var backDropOverlay = document.createElement('div');
                    backDropOverlay.className = 'fixed inset-0 bg-slate-900/40 dark:bg-zink-800/70 z-[1003] backdrop-overlay hidden';
                    backDropOverlay.id = 'backDropDiv';
                }
                const element = document.getElementById(elementId);
                if (element) {
                    if (!show) {
                        element.classList.add('show');
                        backDropOverlay.classList.add('hidden');
                        setTimeout(() => {
                            element.classList.add("hidden");
                        }, 350);
                    } else {
                        element.classList.remove("hidden");
                        setTimeout(() => {
                            element.classList.remove('show');
                            backDropOverlay.classList.remove('hidden');
                        }, delay);
                    }
                    bodyElement.classList.toggle('overflow-hidden', show);
                    if (show) {
                        openDrawerId = elementId;
                        openModalId = elementId;
                    } else {
                        openDrawerId = null;
                        openModalId = null;
                    }
                }

                backDropOverlay?.addEventListener('click', function() {
                    if (openDrawerId) {
                        toggleElementState(openDrawerId, false, 0);
                    }
                    if (openModalId) {
                        toggleElementState(openModalId, false, 200);
                    }
                });
            }

            function openModal() {
                listOffice("filter");
                listClient("filter");
                listPIC("filter");
                listLeadsType("filter");
                listLeadsCategory("filter");
                listLeadsStatus("filter");
                toggleElementState('filterModal', true, 0);
            }

            function getColor(count) {
                const colors = [];
                const hueStep = 360 / count;

                for (let i = 0; i < count; i++) {
                    const hue = Math.round(i * hueStep);
                    colors.push(`hsl(${hue}, 65%, 60%)`);
                }

                return colors;
            }
        });
    </script>
    @endpush
</x-app-layout>