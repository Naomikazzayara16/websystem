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
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                    <div class="card-body rounded-lg">
                        <div class="flex justify-between text-center items-center w-full">
                            <div class="w-full max-w-[300px] xl:max-w-2xl">
                                <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                    <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                        placeholder="Search" autocomplete="off">
                                    <i data-lucide="search"
                                        class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                </div>
                            </div>
                            <a href="{{ route('export.client.data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                            </a>
                            @php
                                $access = session('permission_access');
                            @endphp
                            @if ($access['marketing-client']['is_create'])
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
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-4">
            <div class="xl:col-span-6">
                <div class="card rounded-lg max-w-4xl overflow-auto">
                    <div class="card-body rounded-lg max-w-4xl">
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
            <div class="xl:col-span-6">
                <div class="card rounded-lg max-w-full">
                    <div class="card-body rounded-lg">
                        <div id="div-dashboard" class="flex flex-col h-full">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                <div class="xl:col-span-4 flex flex-col bg-purple-100 rounded-md p-6">
                                    <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                        <i data-lucide="user"></i>
                                    </div>
                                    <div class="mt-4">
                                        <p class="text-slate-400 text-xs">Total</p>
                                        <h5>{{ $total }}</h5>
                                    </div>
                                </div>

                                <div class="xl:col-span-4 flex flex-col bg-green-100 rounded-md p-6">
                                    <div class="flex justify-center items-center bg-green-500 text-white rounded-md size-10">
                                        <i data-lucide="user"></i>
                                    </div>
                                    <div class="mt-4">
                                        <p class="text-slate-400 text-xs">This Month</p>
                                        <h5>{{ $newThisMonth }}</h5>
                                    </div>
                                </div>

                                <div class="xl:col-span-4 flex flex-col bg-orange-100 rounded-md p-6">
                                    <div class="flex justify-center items-center bg-orange-500 text-white rounded-md size-10">
                                        <i data-lucide="user"></i>
                                    </div>
                                    <div class="mt-4">
                                        <p class="text-slate-400 text-xs">Last Month</p>
                                        <h5>{{ $lastMonth }}</h5>
                                    </div>
                                </div>

                                <div class="xl:col-span-6 flex flex-col bg-yellow-100 rounded-md p-6">
                                    <div class="flex justify-center items-center bg-yellow-500 text-white rounded-md size-10">
                                        <i data-lucide="user"></i>
                                    </div>
                                    <div class="mt-4">
                                        <p class="text-slate-400 text-xs">This Year</p>
                                        <h5>{{ $thisYear }}</h5>
                                    </div>
                                </div>

                                <div class="xl:col-span-6 flex flex-col bg-red-100 rounded-md p-6">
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
                            <form id="formAdd" class="flex flex-col h-full" action="{{ route('client-add-data') }}" method="POST" enctype="multipart/form-data">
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
                                            <label for="url_legal" class="inline-block mb-2 text-base font-medium">Url Legal</label>
                                            <input id="url_legal" name="url_legal" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                            @error('url_legal')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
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
                            <form id="formEdit" class="flex flex-col h-full" action="{{ route('client-edit-data') }}" method="POST" enctype="multipart/form-data">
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
                                            <label for="url_legal_edit" class="inline-block mb-2 text-base font-medium">Url Legal</label>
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
                                <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium mt-4">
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
                                 <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                    Document Information
                                </div>
                                 <div class="xl:col-span-6 flex flex-col">
                                    <div class="text-slate-400 text-xs">URL Legal</div>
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
    <script src="{{ asset('./assets/libs/dropzone/dropzone-min.js') }}"></script>
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        const urlParams = new URLSearchParams(window.location.search);
        let isOpen = false;

        $(document).ready(function() {

            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var elementCompanyEdit = document.getElementById('company_edit');
            const companyEdit = $('#company_edit');
            var elementCompany = document.getElementById('company');
            const company = $('#company');
            var companySelected = null;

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

                var route = "{{ route('client-delete-data', ['guid' => '__GUID__']) }}";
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
                                window.location.href = "{{ route('client-view-data') }}";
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

                var route = "{{ route('client-delete-data', ['guid' => '__GUID__']) }}";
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
                                window.location.href = "{{ route('client-view-data') }}";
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

             //ACTION FOR DISABLED BUTTON
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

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

            function initialDataTable(isFilter) {

                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: false,
                    paging: true,
                    length: false,
                    order: [],
                    ajax: {
                        "url": "{{ route('client-datatable-data') }}",
                        "type": "GET",
                        "data": function(d) {
                            return $.extend({}, d, {
                                search: $('#customSearch').val(),
                                draw: d.draw,
                                start: d.start,
                                length: d.length
                            });
                        },
                        "dataSrc": function(json) {
                            return json.data;
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false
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
                                    if(phone != '-' || data['email'] != null){
                                        html += '<div class="grow">'
                                        html += '<p>' + (data['email'] != null ? data['email'] : "-") + '</p>'
                                        html += '<p class="text-slate-400 dark:text-slate-200">' + phone + '</p>'
                                        html += '</div>';
                                    }
                                    else{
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
                                            <a href="{{ route('company-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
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
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"<"#filterBtnWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper">>>t<"flex justify-between items-center"ip>>',
                    initComplete: function() {
                        $('#basic_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                    },
                    displayLength: 10,
                    lengthChange: false
                });
            }

            function openDrawerAdd() {
                listCompany('add');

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

            function viewData(guid) {

                var route = "{{ route('client-detail-data', ['guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', guid);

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

                         //PENGATURAN CONTENT CARD
                        $('#header').text('Client Detail');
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

             function editData(guid) {
                if (failedDataEdit == null) {
                    var route = "{{ route('client-detail-data', ['guid' => '__GUID__']) }}";
                    route = route.replace('__GUID__', guid);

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

                            companySelected = response.data.company_guid;

                            listCompany('edit');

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

            function listCompany(tipe) {
                company.empty();
                companyEdit.empty();

                $.ajax({
                    url: "{{ route('company-dropdown-data') }}",
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.company_name, item.guid, false, false);
                            if (tipe === "add") {
                                company.append(option);
                            } else if (tipe === "edit") {
                                companyEdit.append(option);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementCompany);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(company[0], {
                                placeholderValue: 'Select Company',
                                searchEnabled: true,
                            });
                            company.data('choices', newChoicesInstance);

                            if (failedData['company']) {
                                const choicesInstance = company.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['company'].toString());
                                }
                            }

                        } else if (tipe == "edit") {
                            const $element = $(elementCompanyEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(companyEdit[0], {
                                placeholderValue: 'Select Company',
                                searchEnabled: true,
                            });
                            companyEdit.data('choices', newChoicesInstance);

                            if (companySelected) {
                                const choicesInstance = companyEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(companySelected.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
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

                    companySelected = failedDataEdit['company_edit'];
                    listCompany('edit');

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
                }
            }
        });
    </script>
    @endpush
</x-app-layout>