<x-app-layout>
    @section('title', 'Position')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        #drawer-edit-position {
            width: 100%;
        }

        #drawer-add {
            width: 100%;
        }

        @media (min-width: 768px) {
            #drawer-edit-position {
                width: 30%;
            }

            #drawer-add-position {
                width: 30%;
            }
        }

        @media (min-width: 1024px) {
            #drawer-edit-position {
                width: 30%;
            }

            #drawer-add-position {
                width: 30%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div class="grid grid-cols-12 xl:flex-row gap-x-5">
        <div class="col-span-12 lg:col-span-3 2xl:col-span-2 shrink-0 card">
            <div class="card-body">
                <ul>
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">STRUCTURE</span>
                    </li>
                    <li class="active" id="office-tab">
                        <a href="/masterdata/office-list" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Office</span></a>
                    </li>
                    <li class="group" id="department-tab">
                        <a href="/masterdata/department-list" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Department</span></a>
                    </li>
                    <li class="group" id="division-tab">
                        <a href="/masterdata/division-list" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Division</span></a>
                    </li>
                    <li class="group" id="position-tab">
                        <a href="/masterdata/position-list" class="active transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Position</span></a>
                    </li>
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">PROJECT</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Project '))
                    <li class="group">
                        <a href="/parameter-list?id={{ $item->id }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Project ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">LEADS</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Leads '))
                    <li class="group">
                        <a href="/parameter-list?id={{ $item->id }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Leads ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">EMPLOYEE</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Employee '))
                    <li class="group">
                        <a href="/parameter-list?id={{ $item->id }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Employee ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col-span-12 lg:col-span-9 2xl:col-span-10 grow card">
            <div class="card-body">
                <table id="position_tables" class="table-data display hover group" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width: 50px;">NO</th>
                            <th style="width: 15px;">CODE</th>
                            <th>NAME</th>
                            <th>DESCRIPTION</th>
                            <th style="width: 20px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                </table>
            </div>
            <ul id="element-excel" class="absolute z-50 w-full hidden py-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="excelData">
                <li>
                    <a id="import-data" class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item-import hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200"><i data-lucide="upload" class="inline-block size-3 mr-1"></i><span>Import</span></a>
                </li>
                <li>
                    <a class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item-export hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="{{ route('export.position.data') }}"><i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span></a>
                </li>
            </ul>
        </div>

        <div id="drawer-edit-position" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Edit Position</h5>
                <button data-drawer-close="drawer-edit-position"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <form id="formEdit4" action="{{ route('masterdata.position.edit.data') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="code_edit" class="inline-block mb-2 text-base font-medium">Code</label>
                                    <input value="{{ old('code_edit') }}" id="code_edit" type="text" name="code_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="position_name_edit" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                    <input id="guid_position" type="hidden" name="guid_position" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                    <input value="{{ old('position_name_edit') }}" id="position_name_edit" type="text" name="position_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                                    <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_edit" name="description_edit" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-right justify-end gap-2 mt-4">
                            <button type="reset" id="close-drawer" data-drawer-close="drawer-edit-position" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                            <button id="buttonEdit4" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingUpdate4" class="hidden">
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
            </div>
        </div>

        <div id="drawer-add-position" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Add Position</h5>
                <button data-drawer-close="drawer-add-position"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <form id="formAdd4" action="{{ route('masterdata.position.add.data') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="code" class="inline-block mb-2 text-base font-medium">Code</label>
                                    <input value="{{ old('code') }}" id="code" type="text" name="code" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="position_name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                    <input value="{{ old('position_name') }}" id="position_name" type="text" name="position_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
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
                            <button type="reset" id="close-drawer" data-drawer-close="drawer-add-position" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                            <button id="buttonAdd4" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingAdd4" class="hidden">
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
            </div>
        </div>
        <!-- MODAL VIEW -->
        <div id="viewModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 class="text-16">Detail</h5>
                    <button data-modal-close="viewModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                    <table id="tabledetail" class="w-full ltr:text-left rtl:ext-right">
                        <tbody>
                            <tr>
                                <th class="py-2 font-semibold ps-0" scope="row">Code</th>
                                <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="code_view"></label></td>
                            </tr>
                            <tr>
                                <th class="py-2 font-semibold ps-0" scope="row">Position Name</th>
                                <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="position_name_view"></label></td>
                            </tr>
                            <tr>
                                <th class="py-2 font-semibold ps-0" scope="row">Description</th>
                                <td colspan="2" class="py-2 ps-4 text-right text-slate-500 dark:text-zink-200 align-top">
                                    <label id="description_view"></label>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- MODAL VIEW -->

        <!-- MODAL IMPORT -->
        <div id="importModal" modal-center class="fixed flex flex-col transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 class="text-16">Import Data Position</h5>
                    <button data-modal-close="importModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                    <div class="mb-4">
                        <a href="https://drive.google.com/uc?id=1SeVrtuqZMcgvAQN1NOHIFtVpgGpoJMQg&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </div>
                    <form id="formImport" action="{{ route('import.position.data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-5">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                        </div>
                        <div class="flex justify-end gap-2 mt-4">
                            <button type="reset" id="close-modal" data-modal-close="importModal" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>
                            <button id="btn-import" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport" class="hidden">
                                    <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- MODAL IMPORT -->
    </div>
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            let isOpen = false;

            initialDataTable(false);

            $("#position_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                viewData(guid);
            });

            $("#position_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                $.ajax({
                    url: '/masterdata/position-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#code_edit').val(response.data.code);
                        $('#position_name_edit').val(response.data.position_name);
                        $('#description_edit').val(response.data.description != null ? response.data.description : '');
                        $('#guid_position').val(guid);

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawer-edit-position', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            $("#position_tables").on("click", ".delete-data-position", function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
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
                        fetch("/masterdata/position-list/" + guid, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                window.location.href = '/masterdata/position-list';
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

                $.ajax({
                    url: '/masterdata/position-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#code_edit').val(response.data.code);
                        $('#position_name_edit').val(response.data.position_name);
                        $('#description_edit').val(response.data.description != null ? response.data.description : '');
                        $('#guid_position').val(guid);

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawer-edit-position', true, 0);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            if (urlParams.has("delete-position")) {
                const guid = urlParams.get("delete-position");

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
                        fetch("/masterdata/position-list/" + guid, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                window.location.href = '/masterdata/position-list';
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

            //LISTENER SUBMIT FORM ADD AND EDIT
            $('#formAdd4').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingAdd4').classList.remove('hidden');
                $('#buttonAdd4').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 100);
            });

            $('#formEdit4').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate4').classList.remove('hidden');
                $('#buttonEdit4').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 100);
            });

            $('#formImport').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport').classList.remove('hidden');
                $('#btn-import').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $(document).on('click', '.dropdown-item-import', function(e) {
                e.preventDefault();
                toggleElementState('importModal', true, 0);
            });

            //FUNCTION
            function openDrawerAdd() {
                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add-position', true, 0);
            }

            function openImportModal() {
                toggleElementState('importModal', true, 0);
            }

            function viewData(guid) {
                $.ajax({
                    url: '/masterdata/position-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#code_view').text(response.data.code != null ? response.data.code : "-");
                        $('#position_name_view').text(response.data.position_name);
                        $('#description_view').text(response.data.description != null ? response.data.description : '-');

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function initialDataTable(isFilter) {
                $('#position_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverside: true,
                    paging: true,
                    length: false,
                    order: false,
                    ajax: {
                        "url": "{{ route('masterdata.position.get.data') }}",
                        "type": "GET"
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {

                                return data['code'] != null ? data['code'] : "-";

                            }
                        },
                        {
                            data: 'position_name',
                            orderable: false,
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {

                                return data['description'] != null ? data['description'] : "-";

                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                var actionsHtml = '';

                                actionsHtml += '<div class="flex gap-2">'
                                if (access['masterdata']['is_read'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?view=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }
                                if (access['masterdata']['is_update'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?edit=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="pencil" class="size-4"></i></a>';
                                }

                                if (access['masterdata']['is_delete'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?delete-position=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="delete-data-position flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-red-100 text-red-500 hover:text-red-500 hover:bg-red-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
                                }
                                actionsHtml += '</div>'
                                return actionsHtml;
                            },
                            orderable: false,
                            searchable: false
                        },

                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end" <"#excelWrapper"> B>>t<"flex justify-between items-center"ip>>',
                    buttons: access['masterdata']['is_create'] ? [
                        {
                            text: '<i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>',
                            className: "mr-2 btn-excel text-slate-500 dropdown-toggle btn bg-slate-200 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-200 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-custom-100 dark:ring-custom-400/20",
                            action: function(e, dt, node, config) {
                                window.location.href = "{{ route('export.position.data') }}";
                            }
                        },
                        {
                            text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                            className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                            action: function(e, dt, node, config) {
                                openDrawerAdd();
                            }
                        }
                    ] : [],
                    initComplete: function() {
                        $('.dataTables_filter label').contents().filter(function() {
                            return this.nodeType === 3;
                        }).remove();
                        $('.dataTables_filter input')
                            .wrap('<div class="relative xl:w-3/6"></div>')
                            .attr('placeholder', 'Search for ...')
                            .addClass('pl-12 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500')
                            .before(`
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="8" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <path d="m21 21-4.3-4.3"></path>
                                        </svg>
                                    </div>
                                `);

                        let wrapper = $('<div id="warpper-scrollbar" class="overflow-x-auto"></div>');
                        $('.table-data').wrap(wrapper);

                        function updateOverflow() {
                            if (window.innerWidth >= 1024) {
                                $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                            } else if (window.innerWidth >= 640) {
                                $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                            }
                        }

                        updateOverflow();

                        $('#excelWrapper').addClass('relative dropdown')
                        $(".btn-excel").appendTo("#excelWrapper");
                    },
                    displayLength: 10,
                    lengthChange: false
                });

                $('.dataTables_filter input').css({
                    'display': 'flex',
                    'align-items': 'center',
                    'margin-left': '0rem',
                    'margin-right': '0rem',
                    'margin-bottom': '1rem',
                    'padding-left': '2.5rem',
                    'padding-right': '2.5rem',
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
        });
    </script>
    @endpush
</x-app-layout>