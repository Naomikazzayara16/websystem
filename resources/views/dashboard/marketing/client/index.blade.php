<x-app-layout>
    @section('title', 'Client')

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
                                <a href="{{ route('export-client-data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                    <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                                </a>
                                @php
                                $access = session('permission_access');
                                @endphp
                                @if ($access['marketing-client']['is_create'])
                                <a id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-lg w-full overflow-auto">
                        <div class="card-body rounded-lg w-full">
                            <table id="basic_tables" class="table-data w-full display hover group">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 50px;">NO</th>
                                        <th>NAME</th>
                                        <th style="width: 30%">CONTACT</th>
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
                        <div class="card-body rounded-lg">
                            <div id="div-dashboard" class="flex flex-col h-full">
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-9">
                                    <div class="xl:col-span-4 md:col-span-4 flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                            <i data-lucide="user"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Total</p>
                                            <h5>{{ $total }}</h5>
                                        </div>
                                    </div>

                                    <div class="xl:col-span-4 md:col-span-4 flex flex-col bg-green-100 dark:bg-green-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-green-500 text-white rounded-md size-10">
                                            <i data-lucide="user"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">This Month</p>
                                            <h5>{{ $newThisMonth }}</h5>
                                        </div>
                                    </div>

                                    <div class="xl:col-span-4 md:col-span-4 flex flex-col bg-orange-100 dark:bg-orange-950 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-orange-500 text-white rounded-md size-10">
                                            <i data-lucide="user"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Last Month</p>
                                            <h5>{{ $lastMonth }}</h5>
                                        </div>
                                    </div>

                                    <div class="xl:col-span-6 md:col-span-6 flex flex-col bg-yellow-100 dark:bg-yellow-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-yellow-500 text-white rounded-md size-10">
                                            <i data-lucide="user"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">This Year</p>
                                            <h5>{{ $thisYear }}</h5>
                                        </div>
                                    </div>

                                    <div class="xl:col-span-6 md:col-span-6 flex flex-col bg-red-100 dark:bg-red-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-red-500 text-white rounded-md size-10">
                                            <i data-lucide="user"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Last Year</p>
                                            <h5>{{ $lastYear }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="div-add" class="hidden">
                                <form id="formAdd" class="flex flex-col h-full" action="{{ route('client-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="code" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('code') }}" id="code" type="text" name="code" class="form-input mb-1 {{ $errors->has('code') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                                @error('code')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="company" class="inline-block mb-2 text-base font-medium">Company <span class="text-red-400 ">*</span></label>
                                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company" id="company">
                                                @foreach($companies as $item)
                                                <option value="{{ $item->guid }}">{{ $item->company_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('company')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('client_name') }}" id="client_name" type="text" name="client_name" class="form-input mb-1 {{ $errors->has('client_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                @error('client_name')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="npwp" class="inline-block mb-2 text-base font-medium">NPWP</label>
                                            <input type="text" name="npwp" value="{{ old('npwp') }}" id="npwp" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Npwp">
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="id_card" class="inline-block mb-2 text-base font-medium">ID Card</label>
                                            <input type="text" name="id_card" value="{{ old('id_card') }}" id="id_card" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input ID Card">
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="email" class="inline-block mb-2 text-base font-medium">Email</label>
                                            <input type="email" name="email" value="{{ old('email') }}" id="email" class="form-input mb-1 {{ $errors->has('email') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                            @error('email')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="phone_number" class="inline-block mb-2 text-base font-medium">Phone</label>
                                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" id="phone_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone Number">
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="url_legal" class="inline-block mb-2 text-base font-medium">Document Legal</label>
                                                <input id="url_legal" name="url_legal" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                                @error('url_legal')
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
                                <form id="formEdit" class="flex flex-col h-full" action="{{ route('client-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="xl:col-span-6">
                                            <div>
                                                <input id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                                <label for="code_edit" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('code_edit') }}" id="code_edit" type="text" name="code_edit" class="form-input mb-1 {{ $errors->has('code_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                                @error('code_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="company_edit" class="inline-block mb-2 text-base font-medium">Company <span class="text-red-400 ">*</span></label>
                                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_edit" id="company_edit">
                                                @foreach($companies as $item)
                                                <option value="{{ $item->guid }}">{{ $item->company_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('company_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="name_edit" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('client_name_edit') }}" id="client_name_edit" type="text" name="client_name_edit" class="form-input mb-1 {{ $errors->has('client_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                @error('client_name_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="npwp_edit" class="inline-block mb-2 text-base font-medium">NPWP</label>
                                            <input type="text" name="npwp_edit" value="{{ old('npwp_edit') }}" id="npwp_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Npwp">
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="id_card_edit" class="inline-block mb-2 text-base font-medium">ID Card</label>
                                            <input type="text" name="id_card_edit" value="{{ old('id_card_edit') }}" id="id_card_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input ID Card">
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="email_edit" class="inline-block mb-2 text-base font-medium">Email</label>
                                            <input type="email" name="email_edit" value="{{ old('email') }}" id="email_edit" class="form-input mb-1 {{ $errors->has('email_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                            @error('email_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="phone_number_edit" class="inline-block mb-2 text-base font-medium">Phone</label>
                                            <input type="text" name="phone_number_edit" value="{{ old('phone_number_edit') }}" id="phone_number_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone Number">
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="url_legal_edit" class="inline-block mb-2 text-base font-medium">Document Legal</label>
                                                <input id="url_legal_edit" name="url_legal_edit" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                                <input id="url_legal_edit_prev" name="url_legal_edit_prev" type="hidden" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                                <div class="flex items-center gap-3" id="document-preview-wrapper" style="display: none;">
                                                    <a href="#" id="document-preview-link" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                                        <i id="file-icon" class="mt-2 block text-2xl leading-none mb-0"></i>
                                                        <p id="file-name" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                                                    </a>
                                                </div>
                                                @error('url_legal_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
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
                                                <label id="company_name_view" class="text-slate-400"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col justify-center items-center border-l border-gray-300 pl-5">
                                        <div class="flex w-full">
                                            <div class="text-slate-400 mr-2 w-14">Code:</div>
                                            <label id="code_view">-</label>
                                        </div>
                                        <div class="flex w-full mt-2">
                                            <div class="text-slate-400 mr-2 w-16">Phone:</div>
                                            <div id="phone_view">-</div>
                                        </div>
                                        <div class="flex w-full mt-2">
                                            <div class="text-slate-400 mr-2 w-16">Email:</div>
                                            <div id="email_view">-</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                        General Information
                                    </div>
                                    <div class="xl:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">NPWP</div>
                                        <label id="npwp_view">-</label>
                                    </div>
                                    <div class="xl:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">ID Card</div>
                                        <label id="id_card_view">-</label>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <div class="text-slate-400 text-xs">Address</div>
                                        <label id="id_card_view">-</label>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-8">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium">
                                        Document Information
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <div class="text-slate-400 text-xs">Document Legal</div>
                                        <label id="document_view">-</label>
                                        <div class="flex items-center gap-3" id="document-preview-wrapper-view" style="display: none;">
                                            <a href="#" id="document-preview-link-view" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                                <i id="file-icon-view" class="mt-2 block text-2xl leading-none mb-0"></i>
                                                <p id="file-name-view" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Content End -->

        @push('page-js')
        <!-- Sweet Alerts js -->
        <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
        <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

        <script>
            $(document).ready(function() {

                var access = <?php echo json_encode(session('permission_access')); ?>;
                const urlParams = new URLSearchParams(window.location.search);
                var failedData = <?php echo json_encode(session('data_failed')); ?>;
                var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
                var companySelected = null;

                failedInsert();
                failedEdit();
                initialDataTable(false);

                ///ACTION BUTTON IN DATATABLE
                actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
                actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
                actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('client-view-data') }}");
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

                    editData(guid);
                }

                if (urlParams.has("delete")) {
                    const guid = urlParams.get("delete");

                    var route = "{{ route('client-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    swal("{{ route('client-view-data') }}", guid);
                }
                //END

                function initialDataTable(isFilter) {

                    let url = "{{ route('client-datatable-data') }}";
                    let listFilter = [];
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

                                html += '<div class="grow">'
                                html += '<h6>' + data['client_name'] + '</h6>'
                                html += '<p class="text-slate-400 dark:text-slate-200">' + (data['company'] != null ? data['company']['company_name'] : '-') + '</p>'
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                let phone = data['phone_number'] != null ? data['phone_number'].startsWith('0') ? '+62 ' + data['phone_number'].substr(1, 4) + '-' + data['phone_number'].substr(5, 4) + '-' + data['phone_number'].substr(9) : data['phone_number'].startsWith('8') ? '+62 ' + data['phone_number'].substr(0, 4) + '-' + data['phone_number'].substr(5, 4) + '-' + data['phone_number'].substr(9) : data['phone_number'].startsWith('62') ? '+62 ' + data['phone_number'].substr(2, 4) + '-' + data['phone_number'].substr(5, 4) + '-' + data['phone_number'].substr(9) : data['phone_number'] : '-';

                                let html = '';
                                if (phone != '-' || data['email'] != null) {
                                    html += '<div class="grow">'
                                    html += '<p>' + (data['email'] != null ? data['email'] : "-") + '</p>'
                                    html += '<p class="text-slate-400 dark:text-slate-200">' + phone + '</p>'
                                    html += '</div>';
                                } else {
                                    html += '-';
                                }
                                return html;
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

                                if (access['marketing-client']['is_read'] == true) {
                                    html += `<li>
                                               <a href="{{ route('client-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                </a>
                                         </li>`;
                                }

                                if (access['marketing-client']['is_update'] == true) {
                                    html += `<li>
                                            <a href="{{ route('client-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                                }

                                if (access['marketing-client']['is_delete'] == true) {
                                    html += `<li>
                                            <a href="{{ route('client-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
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
                    renderChoices("company", 'Select Company', false, companySelected);

                    hideShowCard("Add Data", "add");
                }

                function viewData(guid) {

                    var route = "{{ route('client-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#code_view').text(response.data.code);
                            $('#name_view').text(response.data.client_name);
                            $('#company_name_view').text(response.data.company.company_name);
                            $('#email_view').text(response.data.email != null ? response.data.email : '-');
                            $('#phone_view').text(response.data.phone_number ? response.data.phone_number.startsWith('0') ? '+62 ' + response.data.phone_number.substr(1, 4) + '-' + response.data.phone_number.substr(5, 4) + '-' + response.data.phone_number.substr(9) : response.data.phone_number.startsWith('8') ? '+62 ' + response.data.phone_number.substr(0, 4) + '-' + response.data.phone_number.substr(5, 4) + '-' + response.data.phone_number.substr(9) : response.data.phone_number.startsWith('62') ? '+62 ' + response.data.phone_number.substr(2, 4) + '-' + response.data.phone_number.substr(5, 4) + '-' + response.data.phone_number.substr(9) : response.data.phone_number : '-');
                            $('#address_view').text(response.data.address);
                            $('#npwp_view').text(response.data.npwp != null ? response.data.npwp : '-');
                            $('#id_card_view').text(response.data.id_card != null ? response.data.id_card : '-');

                            if (response.data.url_legal != null) {
                                $('#document_view').addClass('hidden');
                                const url = response.data.url_legal;
                                const extension = url.split('.').pop().toLowerCase();
                                const fileName = url.split('/').pop();

                                if (extension == 'pdf') {
                                    $('#file-icon-view').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                                } else if (extension == 'xlsx') {
                                    $('#file-icon-view').addClass('ri-file-excel-2-line leading-none align-middle');
                                } else if (extension == 'doc' || extension == 'docx') {
                                    $('#file-icon-view').addClass('ri-file-word-2-line leading-none align-middle');
                                }

                                $('#url_document_edit_prev_view').val(response.data.url_legal);
                                $('#file-name-view').text(fileName);
                                $('#document-preview-wrapper-view').show();
                                $('#document-preview-link-view').attr('href', response.data.url_legal);
                            } else {
                                $('#document-preview-wrapper-view').hide();
                                $('#document_view').removeClass('hidden');
                            }

                            hideShowCard("Client Details", "view");
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                }

                function editData(guid) {
                    if (failedDataEdit == null) {
                        var route = "{{ route('client-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                        $.ajax({
                            url: route,
                            method: 'GET',
                            success: function(response) {

                                $('#code_edit').val(response.data.code);
                                $('#client_name_edit').val(response.data.client_name);
                                $('#id_card_edit').val(response.data.id_card);
                                $('#email_edit').val(response.data.email);
                                $('#guid').val(response.data.guid);
                                $('#phone_number_edit').val(response.data.phone_number);
                                $('#npwp_edit').val(response.data.npwp);

                                renderChoices("company_edit", 'Select Company', false, response.data.company_guid);

                                if (response.data.url_legal != null) {
                                    const url = response.data.url_legal;
                                    const extension = url.split('.').pop().toLowerCase();
                                    const fileName = url.split('/').pop();

                                    if (extension == 'pdf') {
                                        $('#file-icon').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                                    } else if (extension == 'xlsx') {
                                        $('#file-icon').addClass('ri-file-excel-2-line leading-none align-middle');
                                    } else if (extension == 'doc' || extension == 'docx') {
                                        $('#file-icon').addClass('ri-file-word-2-line leading-none align-middle');
                                    }

                                    $('#file-name').text(fileName);
                                    $('#document-preview-wrapper').show();
                                    $('#url_legal_edit_prev').val(response.data.url_legal);
                                    $('#document-preview-link').attr('href', response.data.url_legal);
                                } else {
                                    $('#document-preview-wrapper').hide();
                                }

                                hideShowCard("Edit Data", "edit");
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
                        $('#code').val(failedData['code']);
                        $('#client_name').val(failedData['client_name']);
                        $('#phone_number').val(failedData['phone_number']);
                        $('#npwp').val(failedData['npwp']);
                        $('#email').val(failedData['email']);

                        openDrawerAdd();
                    }
                }

                function failedEdit() {

                    if (failedDataEdit) {
                        $('#code_edit').val(failedDataEdit['code_edit']);
                        $('#client_name_edit').val(failedDataEdit['client_name_edit']);
                        $('#phone_number_edit').val(failedDataEdit['phone_number_edit']);
                        $('#npwp_edit').val(failedDataEdit['npwp_edit']);
                        $('#email_edit').val(failedDataEdit['email_edit']);

                        if (failedDataEdit['url_legal_edit_prev'] != null) {
                            const url = failedDataEdit['url_legal_edit_prev'];
                            const extension = url.split('.').pop().toLowerCase();
                            const fileName = url.split('/').pop();

                            if (extension == 'pdf') {
                                $('#file-icon').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                            } else if (extension == 'xlsx') {
                                $('#file-icon').addClass('ri-file-excel-2-line leading-none align-middle');
                            } else if (extension == 'doc' || extension == 'docx') {
                                $('#file-icon').addClass('ri-file-word-2-line leading-none align-middle');
                            }

                            $('#file-name').text(fileName);
                            $('#url_legal_edit_prev').val(failedDataEdit['url_legal_edit_prev']);
                            $('#document-preview-wrapper').show();
                            $('#document-preview-link').attr('href', failedDataEdit['url_legal_edit_prev']);
                        } else {
                            $('#document-preview-wrapper').hide();
                        }

                        renderChoices("company_edit", 'Select Company', false, failedDataEdit['company_edit']);
                        hideShowCard("Edit Data", "edit");
                    }
                }

                //AGAR BISA DIAKSES DARI EXTERNAL FILE
                window.openDrawerAdd = openDrawerAdd;
                window.initialDataTable = initialDataTable;
                window.editData = editData;
                window.viewData = viewData;
            });
        </script>
        @endpush
</x-app-layout>