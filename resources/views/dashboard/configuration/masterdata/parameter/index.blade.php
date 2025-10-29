<x-app-layout>
    @section('title', $data_master->parameter_master_name ?? '')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        #drawer-add {
            width: 100%;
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
            #drawer-add {
                width: 30%;
            }

            #drawer-edit {
                width: 30%;
            }
        }

        @media (min-width: 1024px) {
            #drawer-add {
                width: 30%;
            }

            #drawer-edit {
                width: 30%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
        <div class="xl:col-span-3">
            <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                <div class="card rounded-lg w-full">
                    <div class="card-body w-full rounded-lg">
                        <ul>
                            <!-- STRUCTURE -->
                            <li data-index="1" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">STRUCTURE</span>
                                <i data-lucide="chevron-right" class="icon size-5"></i>
                            </li>
                            <ul id="list-1" class="hidden">
                                <li class="group" id="office-tab">
                                    <a href="{{ route('office-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Office</span></a>
                                </li>
                                <li class="group" id="department-tab">
                                    <a href="{{ route('department-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Department</span></a>
                                </li>
                                <li class="group" id="division-tab">
                                    <a href="{{ route('division-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Division</span></a>
                                </li>
                                <li class="group" id="position-tab">
                                    <a href="{{ route('position-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Position</span></a>
                                </li>
                            </ul>
                            <!-- END STRUCTURE -->

                            <!-- EMPLOYEE -->
                            <li data-index="2" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">EMPLOYEE</span>
                                <i data-lucide="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Employee ') ? 'chevron-down' : 'chevron-right'}}" class="icon size-5"></i>
                            </li>
                            <ul id="list-2" class="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Employee ') ? '' : 'hidden'}}">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Employee '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="{{ $item->id == $data_master->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Employee ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END EMPLOYEE -->

                            <!-- LEAVE -->
                            <li data-index="3" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">LEAVE</span>
                                <i data-lucide="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Leave ') ? 'chevron-down' : 'chevron-right'}}" class="icon size-5"></i>
                            </li>
                            <ul id="list-3" class="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Leave ') ? '' : 'hidden'}}">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Leave '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="{{ $item->id == $data_master->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Leave ') }}</span></a>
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
                                <i data-lucide="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Project ') ? 'chevron-down' : 'chevron-right'}}" class="icon size-5"></i>
                            </li>
                            <ul id="list-5" class="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Project ') ? '' : 'hidden'}}">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Project '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="{{ $item->id == $data_master->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Project ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END PROJECT -->

                            <!-- LEADS -->
                            <li data-index="6" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">LEADS</span>
                                <i data-lucide="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Leads ') ? 'chevron-down' : 'chevron-right'}}" class="icon size-5"></i>
                            </li>
                            <ul id="list-6" class="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Leads ') ? '' : 'hidden'}}">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Leads '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="{{ $item->id == $data_master->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Leads ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END LEADS -->

                            <!-- TASK -->
                            <li data-index="7" class=" toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">Task</span>
                                <i data-lucide="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Task ') ? 'chevron-down' : 'chevron-right'}}" class="icon size-5"></i>
                            </li>
                            <ul id="list-7" class="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Task ') ? '' : 'hidden'}}">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Task '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="{{ $item->id == $data_master->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Task ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END TASK -->

                            <!-- PRODUCT -->
                            <li data-index="8" class=" toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">PRODUCT</span>
                                <i data-lucide="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Product ') && !Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Product Commercial') ? 'chevron-down' : 'chevron-right'}}" class="icon size-5"></i>
                            </li>
                            <ul id="list-8" class="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Product ') && !Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Product Commercial') ? '' : 'hidden'}}">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Product ') && !Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Product Commercial'))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="{{ $item->id == $data_master->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Product ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END PRODUCT -->

                            <!-- PRODUCT COMMERCIAL -->
                            <li data-index="9" class=" toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">PRODUCT COMMERCIAL</span>
                                <i data-lucide="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Product Commercial') ? 'chevron-down' : 'chevron-right'}}" class="icon size-5"></i>
                            </li>
                            <ul id="list-9" class="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Product Commercial ') ? '' : 'hidden'}}">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Product Commercial'))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="{{ $item->id == $data_master->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Product Commercial ') }}</span></a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <!-- END PRODUCT COMMERCIAL-->

                            <!-- CONFIGURATION -->
                            <li data-index="10" class="toggle-button text-[12px] flex justify-between cursor-pointer mt-4 text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                                <span data-key="t-menu">CONFIGURATION</span>
                                <i data-lucide="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Configuration ') ? 'chevron-down' : 'chevron-right'}}" class="icon size-5"></i>
                            </li>
                            <ul id="list-10" class="{{ Illuminate\Support\Str::startsWith($data_master->parameter_master_name, 'Configuration ') ? '' : 'hidden'}}">
                                @foreach($data as $item)
                                @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Configuration '))
                                <li class="group">
                                    <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="{{ $item->id == $data_master->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Configuration ') }}</span></a>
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
                        <table id="basic_tables" class="display hover group">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">NO</th>
                                    <th>NAME</th>
                                    <th>ICON</th>
                                    <th>VALUE 2</th>
                                    <th>VALUE 3</th>
                                    <th>ORDER</th>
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
        <form id="formAdd" class="flex flex-col h-full" action="{{ route('parameter-detail-add-data') }}" method="POST" data-action-form-class="add">
            @csrf
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Add {{ $data_master->parameter_master_name ?? '' }}</h5>
                <button type="reset" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                        <div class="xl:col-span-12 hidden">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Parameter Master Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ $data_master->id  ?? ''}}" type="hidden" name="parameter_master_id" id="parameter_master_id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                <input value="{{ $data_master->parameter_master_name ?? ''}}" id="parameter_master_name_new" type="text" name="parameter_master_name_new" class="form-input mt-1 mb-1 {{ $errors->has('parameter_master_name_new') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code" disabled>
                                @error('parameter_master_name_new')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('value1')  }}" id="value1" type="text" name="value1" class="form-input mt-1 mb-1 {{ $errors->has('value1') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                @error('value1')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Icon</label>
                                <select value="{{ old('icon') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" id="icon"></select>
                                @error('icon')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Value 2</label>
                                <input value="{{ old( 'value2' ) }}" id="value2" type="text" name="value2" class="form-input mt-1 mb-1 {{ $errors->has('value2') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Value 2">
                                @error('value2')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Value 3</label>
                                <input value="{{ old( 'value3' ) }}" id="value3" type="text" name="value3" class="form-input mt-1 mb-1 {{ $errors->has('value3') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Value 3">
                                @error('value3')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input value="{{ old( 'order_number' ) }}" id="order_number" type="number" name="order_number" class="form-input mt-1 mb-1 {{ $errors->has('order_number') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Order Number">
                                @error('order_number')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                    </div>

                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
        <form id="formEdit" action="{{ route('parameter-detail-edit-data') }}" method="POST" data-action-form-class="edit">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Edit {{ $data_master->parameter_master_name ?? '' }}</h5>
                <button type="reset" data-drawer-close="drawer-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                        <div class="xl:col-span-12 hidden">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Parameter Master Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('id') }}" type="hidden" name="id" id="id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                <input value="{{ $data_master->parameter_master_name ?? ''}}" id="parameter_master_name_new" type="text" name="parameter_master_name_new" class="form-input mt-1 mb-1 {{ $errors->has('parameter_master_name_new') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code" disabled>
                                @error('parameter_master_name_new')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ $data_master->value1 ?? ''}}" id="value1_edit" type="text" name="value1_edit" class="form-input mt-1 mb-1 {{ $errors->has('value1_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                @error('value1_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Icon</label>
                                <select value="{{ old('icon_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon_edit" id="icon_edit"></select>
                                @error('icon_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Value 2</label>
                                <input value="{{ old( 'value2' ) }}" id="value2_edit" type="text" name="value2_edit" class="form-input mt-1 mb-1 {{ $errors->has('value2_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Value 2">
                                @error('value2_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Value 3</label>
                                <input value="{{ old( 'value3' ) }}" id="value3_edit" type="text" name="value3_edit" class="form-input mt-1 mb-1 {{ $errors->has('value3_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Value 3">
                                @error('value3_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input value="{{ old( 'order_number_edit' ) }}" id="order_number_edit" type="number" name="order_number_edit" class="form-input mt-1 mb-1 {{ $errors->has('order_number_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Order Number">
                                @error('order_number_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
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
                <p class="text-slate-400 dark:text-slate-200">Name</p>
                <h6 id="parameter_name_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Parameter Master Name</p>
                <h6 id="parameter_master_name_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Icon</p>
                <h6 id="icon_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Value 2</p>
                <h6 id="value2_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Value 3</p>
                <h6 id="value3_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Order Number</p>
                <h6 id="order_number_view"></h6>
            </div>
        </div>
    </div>
    <!-- MODAL VIEW -->
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var paramSelected = null;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var failedData = <?php echo json_encode(session('data_failed')); ?>;

            initialDataTable(false);
            failedInsert();
            failedEdit();

            //RENDER CHOICES ICON
            var elementIcon = document.getElementById('icon');
            if (elementIcon) {
                renderChoicesDefault(elementIcon);
            }

            ///ACTION BUTTON IN DATATABLE
            actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);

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

            $("#basic_tables").on('click', '.delete-data', function(e) {
                e.preventDefault();
                const id = $(this).data('guid');
                var route = "{{ route('parameter-detail-delete-data', ['id' => 'ID']) }}".replace('ID', id);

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
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                window.location.href = "{{ route('parameter-detail-view-data', ['id' => 'ID']) }}".replace('ID', window.location.href.split('/').pop());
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
                const id = urlParams.get("view");

                viewData(id);
            }

            if (urlParams.has("edit")) {
                const id = urlParams.get("edit");

                editData(id);
            }

            if (urlParams.has("delete-parameter-detail")) {
                const id = urlParams.get("delete-parameter-detail");
                const id_master = urlParams.get("id");

                var route = "{{ route('parameter-detail-delete-data', ['id' => 'ID']) }}".replace('ID', id);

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
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }

                                return response.json().catch(() => ({}));
                            })
                            .then(data => {
                                window.location.href = "{{ route('parameter-detail-view-data', ['id' => 'ID']) }}".replace('ID', window.location.href.split('/').pop());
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

            $(document).on('click', '.order-up, .order-down', function() {
                let id = $(this).data('id');
                let orderNumber = parseInt($(this).data('order'));
                let isUp = $(this).hasClass('order-up');

                let newOrder = isUp ? orderNumber - 1 : orderNumber + 1;

                $.ajax({
                    url: "{{ route('parameter-detail-number-data') }}",
                    type: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    data: {
                        id: id,
                        order_number: newOrder,
                    },
                    success: function(response) {
                        $('.dataTable').DataTable().ajax.reload();
                    }
                });
            });

            //FUNCTION
            function openDrawerAdd() {
                toggleElementState('drawer-add', true, 0);
            }

            function initialDataTable(isFilter) {
                let url = "{{ route('parameter-detail-datatable-data') }}";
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
                            return `<h6>${data['value1']}</h6>`
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return `<td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 icon">${row.icon != null ? `<i data-lucide="${row.icon}" class="size-4 items-center stroke-2 text-gray-400"> </i>` : "-"}</td>`
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            const value = data['value2'];
                            if (value && value.startsWith('#') && value.length === 7) {
                                return `
                                        <span class="items-center inline-block w-6 h-6 align-middle mr-2" style="background-color: ${value};"></span>
                                    `;
                            } else {
                                return value != null ? value : "-";
                            }
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return data['value3'] != null ? data['value3'] : "-";
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return `
                                    <div class="flex items-center space-x-2">
                                        <span class="order-number">${data['order_number']}</span>
                                        <div class="ml-2 flex flex-col gap-0 items-center">
                                            <button class="order-up flex items-center justify-center transition-all duration-200 ease-linear rounded-md remove-item-btn text-slate-500 hover:text-green-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500" data-id="${data['id']}" data-order="${data['order_number']}">
                                                <i data-lucide="chevron-up" class="size-4"></i>
                                            </button>
                                            <button class="order-down flex items-center justify-center transition-all duration-200 ease-linear rounded-md remove-item-btn text-slate-500 hover:text-green-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500" data-id="${data['id']}" data-order="${data['order_number']}">
                                                <i data-lucide="chevron-down" class="size-4"></i>
                                            </button>
                                        </div>
                                    </div>
                                `;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            let route = "{{ route('parameter-detail-view-data', ['id' => 'ID']) }}".replace('ID', data['parameter_master_id']);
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
                                               <a href="${route}?view=${data['id']}" data-guid="${data['id']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                </a>
                                         </li>`;
                            }

                            if (access['configuration-masterdata']['is_update'] == true) {
                                html += `<li>
                                            <a href="${route}?edit=${data['id']}" data-guid="${data['id']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                            }

                            if (access['configuration-masterdata']['is_delete'] == true) {
                                html += `<li>
                                            <a href="${route}?delete=${data['id']}" data-guid="${data['id']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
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
                    text: `<a href="{{ route('parameter-detail-view-data', ['id' => $data_master->id] ) }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>`,
                    className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                    action: function(e, dt, node, config) {
                        openDrawerAdd();
                    }
                }] : [];
                
                loadDataTableWithButton({
                    tableId: '#basic_tables',
                    ajaxUrl: url,
                    filters: listFilter,
                    columns: columns,
                    guid: window.location.href.split('/').pop(),
                    isFilter: isFilter,
                    button: button
                });
            }

            function viewData(id) {
                var route = "{{ route('parameter-detail-data', ['id' => 'ID']) }}".replace('ID', id);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#parameter_name_view').text(response.data.value1);
                        $('#parameter_master_name_view').text(response.data.parameter_master.parameter_master_name);
                        if (response.data.icon != null) {
                            $('#icon_view').html(`<div class="flex justify-start"><i data-lucide="${response.data.icon}" class="stroke-2"></i></div>`)
                            lucide.createIcons();
                        } else {
                            $('#icon_view').text("-");
                        }
                        $('#order_number_view').text(response.data.order_number);
                        $('#value2_view').text(response.data.value2 != null ? response.data.value2 : "-");
                        $('#value3_view').text(response.data.value3 != null ? response.data.value3 : "-");


                        document.body.classList.add("overflow-hidden");
                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(id) {
                if (failedDataEdit == null) {

                    var route = "{{ route('parameter-detail-data', ['id' => 'ID']) }}".replace('ID', id);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#id').val(response.data.id);
                            $('#value1_edit').val(response.data.value1);
                            $('#value2_edit').val(response.data.value2);
                            $('#value3_edit').val(response.data.value3);
                            $('#order_number_edit').val(response.data.order_number);

                            const icon = document.getElementById("icon_edit");
                            if (icon.choicesInstance) {
                                icon.choicesInstance.destroy();
                            }
                            icon.choicesInstance = null;

                            renderChoicesDefault(icon, response.data.icon);
                            lucide.createIcons();
                            toggleElementState('drawer-edit', true, 0);
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                }
            }

            function renderChoicesDefault(elementChoices, iconSelected = null) {
                elementChoices.append(new Option('', undefined, false, false));
                Object.keys(lucide.icons).forEach(item => {
                    if (!elementChoices.querySelector(`option[value="${item.toLowerCase()}"]`)) {
                        const iconName = item.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase();
                        const option = new Option(iconName, iconName, false, false);
                        option.setAttribute('data-value', iconName);
                        elementChoices.append(option);
                    }
                });

                const choices = new Choices(elementChoices, {
                    searchEnabled: true,
                    callbackOnCreateTemplates: function(template) {
                        return {
                            item: (classNames, data) => {
                                return template(`
                                                    <div class="${classNames.item} ${data.highlighted ? classNames.highlightedState : classNames.itemSelectable}" 
                                                        data-item data-id="${data.id}" data-value="${data.value}" 
                                                        ${data.active ? 'aria-selected="true"' : ''} 
                                                        ${data.disabled ? 'aria-disabled="true"' : ''}>
                                                        <div class="flex items-center">
                                                            <i data-lucide="${data.value}" class="stroke-2 text-xs w-4 h-4 text-gray-400 mr-2"></i>
                                                            <span>${data.label}</span>
                                                        </div>
                                                    </div>
                                                `);
                            },
                            choice: (classNames, data) => {
                                return template(`
                                                    <div class="${classNames.item} ${classNames.itemChoice} ${data.disabled ? classNames.itemDisabled : classNames.itemSelectable}"  data-choice data-id="${data.id}" data-value="${data.value}">
                                                        <div class="flex items-center">
                                                            <i data-lucide="${data.value}" class="pl-2 stroke-2 text-gray-400 mr-2"></i>
                                                            <span>${data.label}</span>
                                                        </div>
                                                    </div>
                                                `);
                            },
                        };
                    },
                });

                if (iconSelected) {
                    choices.setChoiceByValue(iconSelected);
                }

                elementChoices.addEventListener('change', function() {
                    setTimeout(() => {
                        const iconsInChoices = elementChoices.closest('.choices').querySelectorAll('[data-lucide]');
                        lucide.createIcons(iconsInChoices);
                    }, 0);
                });
            }

            function renderChoices(element, placeholder) {
                const $element = $(element);

                const choicesInstance = $element.data('choices');

                if (choicesInstance) {
                    choicesInstance.destroy();
                }

                const newChoicesInstance = new Choices(element, {
                    searchEnabled: false,
                    placeholderValue: placeholder
                });
                $element.data('choices', newChoicesInstance);
            }

            function failedEdit() {

                if (failedDataEdit) {
                    $('#parameter_master_name_edit').val(failedDataEdit['parameter_master_name_edit']);
                    $('#id').val(failedDataEdit['id']);
                    $('#value1_edit').val(failedDataEdit['value1_edit']);
                    $('#value2_edit').val(failedDataEdit['value2_edit']);
                    $('#value3_edit').val(failedDataEdit['value3_edit']);
                    $('#order_number_edit').val(failedDataEdit['order_number_edit']);

                    const icon = document.getElementById("icon_edit");
                    if (icon.choicesInstance) {
                        icon.choicesInstance.destroy();
                    }
                    icon.choicesInstance = null;

                    renderChoicesDefault(icon, failedDataEdit['icon_edit']);
                    lucide.createIcons();
                    toggleElementState('drawer-edit', true, 0);
                }
            }

            function failedInsert() {

                if (failedData) {
                    $('#parameter_master_name_new').val(failedData['parameter_master_name_new']);
                    $('#parameter_master_id').val(failedData['parameter_master_id']);
                    $('#value1').val(failedData['value1']);
                    $('#value2').val(failedData['value2']);
                    $('#value3').val(failedData['value3']);
                    $('#order_number').val(failedData['order_number']);

                    const icon = document.getElementById("icon");
                    if (icon.choicesInstance) {
                        icon.choicesInstance.destroy();
                    }
                    icon.choicesInstance = null;

                    renderChoicesDefault(icon, failedData['icon']);
                    lucide.createIcons();
                    toggleElementState('drawer-add', true, 0);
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