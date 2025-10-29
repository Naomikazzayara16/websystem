<x-app-layout>
    @section('title', 'Division')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        #drawer-edit {
            width: 100%;
        }

        .leaflet-map {
            height: 400px;
        }

        #drawer-add {
            width: 100%;
        }

        .choices {
            margin-bottom: 0.25rem !important;
        }

        table.dataTable thead th {
            height: auto !important;
            padding-top: 0.60rem;
            padding-bottom: 0.60rem;
            white-space: normal;
        }

        @media (min-width: 768px) {
            #drawer-edit {
                width: 30%;
            }

            #drawer-add {
                width: 30%;
            }
        }

        @media (min-width: 1024px) {
            #drawer-edit {
                width: 30%;
            }

            #drawer-add {
                width: 30%;
            }
        }
    </style>

    @endpush

    <!-- CONTENT START-->
    <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
        <div class="xl:col-span-3">
            <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                <div class="card rounded-lg w-full">
                    <div class="card-body w-full rounded-lg">
                        <ul>
                            <!-- STRUCTURE -->
                            <li data-index="1" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">STRUCTURE</span>
                                <i data-lucide="chevron-down" class="icon size-5"></i>
                            </li>
                            <ul id="list-1">
                                <li id="office-tab">
                                    <a href="{{ route('office-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Office</span></a>
                                </li>
                                <li class="group" id="department-tab">
                                    <a href="{{ route('department-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Department</span></a>
                                </li>
                                <li class="active" id="division-tab">
                                    <a href="{{ route('division-view-data') }}" class="active transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Division</span></a>
                                </li>
                                <li class="group" id="position-tab">
                                    <a href="{{ route('position-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Position</span></a>
                                </li>
                            </ul>
                            <!-- END STRUCTURE -->

                            <!-- EMPLOYEE -->
                            <li data-index="2" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">EMPLOYEE</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-2" class="hidden">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Employee '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Employee ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END EMPLOYEE -->

                            <!-- LEAVE -->
                            <li data-index="3" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">LEAVE</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-3" class="hidden">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Leave '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Leave ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END LEAVE -->

                            <!-- PUBLIC HOLIDAY -->
                            <li data-index="4" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">PUBLIC HOLIDAY</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-4" class="hidden">
                                <li class="active" id="office-tab">
                                    <a href="{{ route('public-holiday-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Public Holiday</span></a>
                                </li>
                            </ul>
                            <!-- END PUBLIC HOLIDAY -->

                            <!-- PROJECT -->
                            <li data-index="5" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">PROJECT</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-5" class="hidden">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Project '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Project ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END PROJECT -->

                            <!-- LEADS -->
                            <li data-index="6" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">LEADS</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-6" class="hidden">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Leads '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Leads ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END LEADS -->

                            <!-- TASK -->
                            <li data-index="7" class=" toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">Task</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-7" class="hidden">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Task '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Task ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END TASK -->

                            <!-- PRODUCT -->
                            <li data-index="8" class=" toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">PRODUCT</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-8" class="hidden">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Product ') && !Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Product Commercial'))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Product ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END PRODUCT -->

                            <!-- PRODUCT COMMERCIAL -->
                            <li data-index="9" class=" toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">PRODUCT COMMERCIAL</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-9" class="hidden">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Product Commercial'))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Product Commercial ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END PRODUCT COMMERCIAL-->

                            <!-- CONFIGURATION -->
                            <li data-index="10" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">Configuration</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-10" class="hidden">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Configuration '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Configuration ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END CONFIGURATION -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="xl:col-span-9">
            <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                <div class="card rounded-lg w-full">
                    <div class="card-body rounded-lg">
                        <table id="basic_tables" class="table-data display hover group" style="width:100%">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">NO</th>
                                    <th style="width: 26%;">NAME</th>
                                    <th style="width: 25%;">DEPARTMENT</th>
                                    <th style="width: 25%;">HEAD DIVISION</th>
                                    <th style="width: 35%;">DESCRIPTION</th>
                                    <th style="width: 15px;">ACTION</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formAdd" class="flex flex-col h-full" action="{{ route('division-add-data') }}" method="POST" data-action-form-class="add">
            @csrf
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h4>Add Division</h4>
                <button type="reset" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                        <div class="xl:col-span-6">
                            <div>
                                <label for="code" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('code') }}" id="code" type="text" name="code" class="form-input mt-1 mb-1 {{ $errors->has('code') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                @error('code')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="division_name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('division_name') }}" id="division_name" type="text" name="division_name" class="form-input mt-1 mb-1 {{ $errors->has('division_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                @error('division_name')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department <span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid" id="department_guid">
                                    @foreach($departments as $item)
                                    <option value="{{ $item->guid }}">{{ $item->department_name }}</option>
                                    @endforeach
                                </select>
                                @error('department_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="head_division_guid" class="inline-block mb-2 text-base font-medium">Head Division</label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="head_division_guid" id="head_division_guid">
                                    <option value="">- No selected -</option>
                                    @foreach($users as $item)
                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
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
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
                </div>
            </div>
        </form>
    </div>
    <div id="drawer-edit" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formEdit3" class="flex flex-col h-full" action="{{ route('division-edit-data') }}" method="POST" data-action-form-class="edit">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h4>Edit Division</h4>
                <button type="reset" data-drawer-close="drawer-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                        <div class="xl:col-span-6">
                            <div>
                                <label for="code_edit" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('code_edit') }}" id="code_edit" type="text" name="code_edit" class="form-input mt-1 mb-1 {{ $errors->has('code_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                @error('code_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="division_name_edit" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input id="guid_division" type="hidden" name="guid_division" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ old('division_name_edit') }}" id="division_name_edit" type="text" name="division_name_edit" class="form-input mt-1 mb-1 {{ $errors->has('division_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                @error('division_name_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="department_guid_edit" class="inline-block mb-2 text-base font-medium">Department <span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid_edit" id="department_guid_edit">
                                    @foreach($departments as $item)
                                    <option value="{{ $item->guid }}">{{ $item->department_name }}</option>
                                    @endforeach
                                </select>
                                @error('department_guid_edit')
                                <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="head_division_guid_edit" class="inline-block mb-2 text-base font-medium">Head Division</label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="head_division_guid_edit" id="head_division_guid_edit">
                                    <option value="">- No selected -</option>
                                    @foreach($users as $item)
                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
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
                        <button type="reset" data-drawer-close="drawer-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
    <!-- MODAL VIEW -->
    <div id="viewModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen lg:w-[55rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">View Data</h5>
                <button data-modal-close="viewModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <p class="text-slate-400 dark:text-slate-200">Code</p>
                <h6 id="code_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Division</p>
                <h6 id="division_name_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Department</p>
                <h6 id="department_name_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Head Division</p>
                <h6 id="head_division_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Description</p>
                <h6 id="description_view"></h6>
            </div>
        </div>
    </div>
    <!-- MODAL VIEW -->
    <!-- CONTENT END -->
    @push('page-js')
    <script src="{{ asset('./assets/libs/jquery/jquery.js') }}"></script>
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var headDivisionSelected = null;
            var departmentSelected = null;
            const urlParams = new URLSearchParams(window.location.search);

            initialDataTable(false);

            failedInsert();
            failedEdit();

            ///ACTION BUTTON IN DATATABLE
            actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('division-view-data') }}");
            //END

            //HANDLING DROPDOWN MENU
            $('.toggle-button').on('click', function(e) {
                e.preventDefault();
                const index = $(this).data('index');
                const $icon = $(this).find('.icon');
                const $list = $('#list-' + index);

                const wasOpen = !$list.hasClass('hidden');

                $('ul[id^="list-"]').addClass('hidden');
                $('.toggle-button .icon').attr('data-lucide', 'chevron-right');

                if (!wasOpen) {
                    $list.removeClass('hidden');
                    $icon.attr('data-lucide', 'chevron-down');
                }

                lucide.createIcons();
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

                editData(guid);
            }

            if (urlParams.has("delete-division")) {
                const guid = urlParams.get("delete-division");

                swal("{{ route('division-view-data') }}", guid);
            }

            //FUNCTION
            function openDrawerAdd() {
                renderChoices("department_guid", 'Select Department', false, departmentSelected);
                renderChoices("head_division_guid", 'Select Head Division', true, headDivisionSelected);

                toggleElementState('drawer-add', true, 0);
            }

            function initialDataTable(isFilter) {
                let url = "{{ route('division-datatable-data') }}";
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
                            html += '<h6>' + data['division_name'] + '</h6>'
                            html += '<p class="text-slate-400 dark:text-slate-200">' + (data['code'] != null ? data['code'] : '-') + '</p>'
                            html += '</div>'

                            return html;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {

                            if (data['department']) {
                                let html = '';

                                html += '<div class="grow">'
                                html += '<p>' + data['department']['department_name'] + '</p>'
                                html += '<p class="text-slate-400 dark:text-slate-200">' + (data['department']['code'] != null ? data['department']['code'] : '-') + '</p>'
                                html += '</div>'

                                return html;
                            } else {
                                return '-'
                            }
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {

                            if (data['user'] != null) {
                                let html = '';

                                html += '<div class="grow">'
                                html += '<p>' + (data['user'] != null ? data['user']['name'] : "-") + '</p>'
                                html += '<p class="text-slate-500 dark:text-slate-200">' + (data['user']['position'] != null ? data['user']['position']['position_name'] : '-') + '</p>';
                                html += '</div>'

                                return html;
                            } else {
                                return '-';
                            }

                        }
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
                            let html = '';

                            html += `
                                    <div class="flex justify-center items-center">
                                        <div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                            if (access['configuration-masterdata']['is_read'] == true) {
                                html += `<li>
                                               <a href="{{ route('division-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                </a>
                                         </li>`;
                            }

                            if (access['configuration-masterdata']['is_update'] == true) {
                                html += `<li>
                                            <a href="{{ route('division-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                            }

                            if (access['configuration-masterdata']['is_delete'] == true) {
                                html += `<li>
                                            <a href="{{ route('division-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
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

                let button = access['configuration-masterdata']['is_create'] ? [{
                        text: '<i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>',
                        className: "mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10",
                        action: function(e, dt, node, config) {
                            window.location.href = "{{ route('export-division-data') }}";
                        }
                    },
                    {
                        text: `<a href="{{ route('department-view-data') }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>`,
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        }
                    }
                ] : [];

                loadDataTableWithButton({
                    tableId: '#basic_tables',
                    ajaxUrl: url,
                    filters: listFilter,
                    columns: columns,
                    guid: null,
                    isFilter: isFilter,
                    button: button
                });
            }

            function viewData(guid) {
                var route = "{{ route('division-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#code_view').text(response.data.code);
                        $('#division_name_view').text(response.data.division_name);
                        $('#department_name_view').text(response.data.department != null ? response.data.department.department_name : "-");
                        $('#head_division_view').text(response.data.user != null ? response.data.user.name : '-');
                        $('#description_view').text(response.data.description != null ? response.data.description : '-');

                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(guid) {
                if (failedDataEdit == null) {

                    var route = "{{ route('division-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#code_edit').val(response.data.code);
                            $('#division_name_edit').val(response.data.division_name);
                            $('#guid_division').val(guid);
                            $('#description_edit').val(response.data.description);

                            renderChoices("department_guid_edit", 'Select Department', false, response.data.department_guid);
                            renderChoices("head_division_guid_edit", 'Select Head Division', true, response.data.head_division_guid);

                            toggleElementState('drawer-edit', true, 0);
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
                    $('#division_name').val(failedData['division_name']);
                    $('#description').val(failedData['description']);

                    departmentSelected = failedData['department_guid'];
                    headDivisionSelected = failedData['head_division_guid'];
                    openDrawerAdd();
                }
            }

            function failedEdit() {

                if (failedDataEdit) {
                    $('#code_edit').val(failedDataEdit['code_edit']);
                    $('#guid_division').val(failedDataEdit['guid_division']);
                    $('#division_name_edit').val(failedDataEdit['division_name_edit']);
                    renderChoices("department_guid_edit", 'Select Department', false, failedDataEdit['department_guid_edit']);
                    renderChoices("head_division_guid_edit", 'Select Head Division', true, failedDataEdit['head_division_guid_edit']);
                    $('#description_edit').val(failedDataEdit['description_edit']);

                    toggleElementState('drawer-edit', true, 0);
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