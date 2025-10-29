<x-app-layout>
    @section('title', 'Office')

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

        #drawer-add {
            width: 100%;
        }

        #image_view {
            width: 20%;
            height: auto;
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

        @media (min-width: 768px) {
            #drawer-edit {
                width: 35%;
            }

            #drawer-add {
                width: 35%;
            }
        }

        @media (min-width: 1024px) {
            #drawer-edit {
                width: 35%;
            }

            #drawer-add {
                width: 35%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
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
                                    <li class="active" id="office-tab">
                                        <a href="{{ route('office-view-data') }}" class="active transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Office</span></a>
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
                                    <span data-key="t-menu">CONFIGURATION</span>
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
                            <table id="basic_tables" class="display hover group">
                                <thead class="h-auto pt-1 pb-1">
                                    <tr>
                                        <th style="width: 50px;">NO</th>
                                        <th style="width: 32%;">NAME</th>
                                        <th style="width: 32%;">ADDRESS</th>
                                        <th style="width: 21%;">PHONE</th>
                                        <th style="width: 15px">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formAdd" class="flex flex-col h-full" action="{{ route('office-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
            @csrf
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h4>Add Office</h4>
                <button type="reset" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                        <div class="xl:col-span-12">
                            <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image">
                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                    <input id="profile-img-file-input" name="url_image" type="file" class="hidden profile-img-file-input" data-change-image="add">
                                    <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                    </label>
                                </div>
                            </div>
                            <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                            @error('url_image')
                            <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="code" class="inline-block text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('code') }}" id="code" type="text" name="code" class="form-input mt-1 mb-1 {{ $errors->has('code') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                @error('code')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="office_name" class="inline-block text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('office_name') }}" id="office_name" type="text" name="office_name" class="form-input mt-1 mb-1 {{ $errors->has('office_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                @error('office_name')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="city_edit" class="inline-block text-base font-medium">City <span class="text-red-400 ">*</span></label>
                            <select class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 choices__input" name="city" id="city">
                                @foreach($region->where('type', 'city') as $item)
                                <option value="{{ $item->id }}">{{ $item->region_name }}</option>
                                @endforeach
                            </select>
                            @error('city')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="city_edit" class="inline-block text-base font-medium">Province <span class="text-red-400 ">*</span></label>
                            <select class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 choices__input" name="province" id="province">
                                @foreach($region->where('type', 'province') as $item)
                                <option value="{{ $item->id }}">{{ $item->region_name }}</option>
                                @endforeach
                            </select>
                            @error('province')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <label for="city_edit" class="inline-block text-base font-medium">Country <span class="text-red-400 ">*</span></label>
                            <select class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 choices__input" name="country" id="country">
                                @foreach($region->where('type', 'country') as $item)
                                <option value="{{ $item->id }}">{{ $item->region_name }}</option>
                                @endforeach
                            </select>
                            @error('country')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="address" class="inline-block text-base font-medium">Address<span class="text-red-400 ">*</span></label>
                                <textarea class="mt-1 mb-1 form-input {{ $errors->has('address') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address" name="address" rows="3"></textarea>
                                @error('address')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="phone" class="inline-block text-base font-medium">Phone</label>
                                <input type="text" value="{{ old('phone') }}" name="phone" id="phone" class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="website" class="inline-block text-base font-medium">Website</label>
                                <input type="text" value="{{ old('website') }}" name="website" id="website" class="mt-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Website">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="socmed1" class="inline-block text-base font-medium">Socmed 1</label>
                                <input type="text" value="{{ old('socmed1') }}" name="socmed1" id="socmed1" class="mt-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Socmed 1">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="socmed2" class="inline-block text-base font-medium">Socmed 2</label>
                                <input type="text" value="{{ old('socmed2') }}" name="socmed2" id="socmed2" class="mt-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Socmed 2">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="socmed3" class="inline-block text-base font-medium">Socmed 3</label>
                                <input type="text" value="{{ old('socmed3') }}" name="socmed3" id="socmed3" class="mt-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Socmed 3">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="latitude" class="inline-block text-base font-medium">Latitude<span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('latitude') }}" name="latitude" id="latitude" class="mt-1 mb-1 {{ $errors->has('latitude') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Latitude">
                                @error('latitude')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="longitude" class="inline-block text-base font-medium">Longitude<span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('longitude') }}" name="longitude" id="longitude" class="mt-1 mb-1 {{ $errors->has('longitude') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Longitude">
                                @error('longitude')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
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
        <form id="formEdit" class="flex flex-col h-full" action="{{ route('office-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h4>Edit Office</h4>
                <button type="reset" data-drawer-close="drawer-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                        <div class="xl:col-span-12">
                            <div class="mb-1 relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image-edit">
                                <div class="div-inisial-edit hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="labelInisialEdit"></label></div>
                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                    <input id="profile-img-file-input-edit" name="url_image_edit" type="file" class="hidden profile-img-file-input-edit" data-change-image="edit">
                                    <label for="profile-img-file-input-edit" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                    </label>
                                </div>
                            </div>
                            <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                            @error('url_image_edit')
                            <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <input value="{{ old('guid_edit') }}" id="guid_edit" type="hidden" name="guid_edit" class="form-input mt-1 mb-1 {{ $errors->has('code_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                <label for="code" class="inline-block text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('code_edit') }}" id="code_edit" type="text" name="code_edit" class="form-input mt-1 mb-1 {{ $errors->has('code_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                @error('code_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="office_name" class="inline-block text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('office_name_edit') }}" id="office_name_edit" type="text" name="office_name_edit" class="form-input mt-1 mb-1 {{ $errors->has('office_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                @error('office_name_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="city_edit" class="inline-block text-base font-medium">City <span class="text-red-400 ">*</span></label>
                            <select class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 choices__input" name="city_edit" id="city_edit">
                                @foreach($region->where('type', 'city') as $item)
                                <option value="{{ $item->id }}">{{ $item->region_name }}</option>
                                @endforeach
                            </select>
                            @error('city_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="city_edit" class="inline-block text-base font-medium">Province <span class="text-red-400 ">*</span></label>
                            <select class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 choices__input" name="province_edit" id="province_edit">
                                @foreach($region->where('type', 'province') as $item)
                                <option value="{{ $item->id }}">{{ $item->region_name }}</option>
                                @endforeach
                            </select>
                            @error('province_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <label for="city_edit" class="inline-block text-base font-medium">Country <span class="text-red-400 ">*</span></label>
                            <select class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 choices__input" name="country_edit" id="country_edit">
                                @foreach($region->where('type', 'country') as $item)
                                <option value="{{ $item->id }}">{{ $item->region_name }}</option>
                                @endforeach
                            </select>
                            @error('country_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="address" class="inline-block text-base font-medium">Address<span class="text-red-400 ">*</span></label>
                                <textarea class="mt-1 mb-1 form-input {{ $errors->has('address_edit') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address_edit" name="address_edit" rows="3"></textarea>
                                @error('address_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="phone_edit" class="inline-block mb-2 text-base font-medium">Phone</label>
                                <input type="text" value="{{ old('phone_edit') }}" name="phone_edit" id="phone_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="website_edit" class="inline-block mb-2 text-base font-medium">Website</label>
                                <input type="text" value="{{ old('website_edit') }}" name="website_edit" id="website_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Website">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="socmed1_edit" class="inline-block mb-2 text-base font-medium">Socmed 1</label>
                                <input type="text" value="{{ old('socmed1_edit') }}" name="socmed1_edit" id="socmed1_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Socmed 1">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="socmed2_edit" class="inline-block mb-2 text-base font-medium">Socmed 2</label>
                                <input type="text" value="{{ old('socmed2_edit') }}" name="socmed2_edit" id="socmed2_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Inpur Socmed 2">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="socmed3_edit" class="inline-block mb-2 text-base font-medium">Socmed 3</label>
                                <input type="text" value="{{ old('socmed3_edit') }}" name="socmed3_edit" id="socmed3_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Socmed 3">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="latitude" class="inline-block text-base font-medium">Latitude<span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('latitude_edit') }}" name="latitude_edit" id="latitude_edit" class="mt-1 mb-1 {{ $errors->has('latitude_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Latitude">
                                @error('latitude_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="longitude" class="inline-block text-base font-medium">Longitude<span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('longitude_edit') }}" name="longitude_edit" id="longitude_edit" class="mt-1 mb-1 {{ $errors->has('longitude_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Longitude">
                                @error('longitude_edit')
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
                <div class="flex justify-center items-center">
                    <div id="div-image" class="size-24 overflow-hidden hidden">
                        <img id="image" alt="" class="object-cover w-full h-full rounded-md">
                    </div>
                    <div id="div-inisial" class="flex items-center justify-center rounded-md size-24 bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="inisial_view" class="text-lg"></label></div>
                </div>
                <p class="text-slate-400 dark:text-slate-200 mt-6">Name</p>
                <h6 id="office_name_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Address</p>
                <h6 id="address_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Phone</p>
                <h6 id="phone_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Website</p>
                <h6 id="website_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Socmed 1</p>
                <h6 id="socmed1_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Socmed 2</p>
                <h6 id="socmed2_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Socmed 3</p>
                <h6 id="socmed3_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Longitude</p>
                <h6 id="longitude_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Latitude</p>
                <h6 id="latitude_view"></h6>
            </div>
        </div>
    </div>
    <!-- MODAL VIEW -->
    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('./assets/libs/dropzone/dropzone-min.js') }}"></script>
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var provinceSelected = null;
            var countrySelected = null;
            var citySelected = null;
            var url = null;
            let isOpen = false;

            initialDataTable(false);
            failedInsert();
            failedEdit();

            ///ACTION BUTTON IN DATATABLE
            actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('office-view-data') }}");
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

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");
                editData(guid);
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                swal("{{ route('office-view-data') }}", guid);
            }

            if (urlParams.has("view")) {
                const guid = urlParams.get("view");

                viewData(guid);
            }

            //FUNCTION
            function openDrawerAdd() {
                renderChoices("city", 'Select City', false, citySelected);
                renderChoices("province", 'Select Province', false, provinceSelected);
                renderChoices("country", 'Select Country', false, countrySelected);

                toggleElementState('drawer-add', true, 0);
            }

            function initialDataTable(isFilter) {
                let url = "{{ route('office-datatable-data') }}";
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
                            html += '<div class="flex items-center gap-4">'
                            if (data['url_image'] != null) {
                                html += '<div class="w-10 h-10 overflow-hidden">'
                                html += '<img src="' + data['url_image'] + '" alt="" class="object-cover w-full h-full rounded-md"></div>'
                            } else {
                                let inisialNama = inisial(data['office_name']);
                                html += '<div class="flex items-center justify-center rounded-md size-10 bg-custom-100 text-custom-500 dark:bg-custom-950">' + inisialNama + '</div>'
                            }

                            html += '<div class="grow">'
                            html += '<h6>' + data['office_name'] + '</h6>'
                            html += '<p class="text-slate-400 dark:text-slate-200">' + (data['code'] != null ? data['code'] : '-') + '</p>'
                            html += '</div>'

                            return html;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            let html = '';

                            html += '<div class="grow">'
                            html += '<p>' + (data['address'] != null ? data['address'] : '-') + '</p>'
                            html += '<p class="text-slate-400 dark:text-slate-200">' + data['city']['region_name'] + ', ' + data['province']['region_name'] + ', ' + data['country']['region_name'] + '</p>'
                            html += '</div>'

                            return html;
                        }
                    },
                    {
                        data: 'phone',
                        orderable: false,
                        render: function(data, type, row) {
                            if (data != null) {
                                if (data.startsWith('0')) {
                                    return '+62 ' + data.substr(1, 4) + '-' + data.substr(5, 4) + '-' +
                                        data.substr(9);
                                } else if (data.startsWith('8')) {
                                    return '+62 ' + data.substr(0, 4) + '-' + data.substr(5, 4) + '-' +
                                        data.substr(9);
                                } else if (data.startsWith('62')) {
                                    return '+62 ' + data.substr(2, 4) + '-' + data.substr(5, 4) + '-' +
                                        data.substr(9);
                                } else {
                                    return data;
                                }
                            } else {
                                return '-'
                            }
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
                                               <a href="{{ route('office-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                </a>
                                         </li>`;
                            }

                            if (access['configuration-masterdata']['is_update'] == true) {
                                html += `<li>
                                            <a href="{{ route('office-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                            }

                            if (access['configuration-masterdata']['is_delete'] == true) {
                                html += `<li>
                                            <a href="{{ route('office-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                            </a>
                                        </li>`;
                            }

                            html += '</div>'

                            return html;
                        },
                        orderable: false,
                        searchable: false
                    }
                ];

                let button = access['configuration-masterdata']['is_create'] ? [{
                        text: '<i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>',
                        className: "mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10",
                        action: function(e, dt, node, config) {
                            window.location.href = "{{ route('export-office-data') }}";
                        }
                    },
                    {
                        text: `<a href="{{ route('office-view-data') }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>`,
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

                var route = "{{ route('office-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {

                        if (response.data.url_image) {
                            $('#div-image').removeClass('hidden');
                            $('#div-inisial').addClass('hidden');
                            $('#image').attr('src', response.data.url_image);
                        } else {
                            $('#div-image').addClass('hidden');
                            $('#div-inisial').removeClass('hidden');

                            var name = inisial(response.data.office_name);
                            $('#inisial_view').text(name);
                        }

                        $('#office_name_view').text(response.data.office_name);
                        $('#address_view').text(response.data.address != null ? response.data.address + ', ' + response.data.city.region_name + ', ' + response.data.province.region_name : '-');
                        $('#phone_view').text(response.data.phone != null ? response.data.phone : '-');
                        $('#website_view').text(response.data.website != null ? response.data.website : '-');
                        $('#socmed1_view').text(response.data.socmed1 != null ? response.data.socmed1 : '-');
                        $('#socmed2_view').text(response.data.socmed2 != null ? response.data.socmed2 : '-');
                        $('#socmed3_view').text(response.data.socmed3 != null ? response.data.socmed3 : '-');
                        $('#latitude_view').text(response.data.latitude);
                        $('#longitude_view').text(response.data.longitude);

                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(guid) {
                if (failedDataEdit == null) {

                    var route = "{{ route('office-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            console.log(response.data);
                            if (response.data.url_image != null) {
                                $('.profile-user-edit').removeClass('hidden');
                                $('.user-profile-image-edit').attr('src', response.data.url_image);
                                $('#image-prev-edit').val(response.data.url_image);
                                $('.user-profile-image-edit').removeClass('hidden');
                                $('.div-inisial-edit').addClass('hidden');
                            } else {
                                let inisialName = inisial(response.data.office_name);
                                $('.profile-user-edit').removeClass('hidden');
                                $('.user-profile-image-edit').addClass('hidden');
                                $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                                $('#labelInisialEdit').text(inisialName);
                            }

                            $('#code_edit').val(response.data.code);
                            $('#office_name_edit').val(response.data.office_name);
                            $('#guid_edit').val(response.data.guid);
                            $('#address_edit').val(response.data.address);
                            $('#phone_edit').val(response.data.phone);
                            $('#website_edit').val(response.data.website);
                            $('#socmed1_edit').val(response.data.socmed1);
                            $('#socmed2_edit').val(response.data.socmed2);
                            $('#socmed3_edit').val(response.data.socmed3);
                            $('#latitude_edit').val(response.data.latitude);
                            $('#longitude_edit').val(response.data.longitude);

                            renderChoices("city_edit", 'Select City', false, response.data.city_id);
                            renderChoices("province_edit", 'Select Province', false, response.data.province_id);
                            renderChoices("country_edit", 'Select Country', false, response.data.country_id);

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
                    $('#office_name').val(failedData['office_name']);
                    $('#address').val(failedData['address']);
                    $('#phone').val(failedData['phone']);
                    $('#website').val(failedData['website']);
                    $('#socmed1').val(failedData['socmed1']);
                    $('#socmed2').val(failedData['socmed2']);
                    $('#socmed3').val(failedData['socmed3']);
                    $('#latitude').val(failedData['latitude']);
                    $('#longitude').val(failedData['longitude']);

                    openDrawerAdd();
                }
            }

            function failedEdit() {

                if (failedDataEdit) {
                    if (failedDataEdit['url_image_edit'] != null) {
                        $('.profile-user-edit').removeClass('hidden');
                        $('.user-profile-image-edit').attr('src', failedDataEdit['url_image_edit']);
                        $('#image-prev-edit').val(failedDataEdit['url_image_edit']);
                        $('.user-profile-image-edit').removeClass('hidden');
                        $('.div-inisial-edit').addClass('hidden');
                    } else {
                        let inisialName = inisial(failedDataEdit['office_name_edit']);
                        $('.profile-user-edit').removeClass('hidden');
                        $('.user-profile-image-edit').addClass('hidden');
                        $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                        $('#labelInisialEdit').text(inisialName);
                    }


                    $('#code_edit').val(failedDataEdit['code_edit']);
                    $('#office_name_edit').val(failedDataEdit['office_name_edit']);
                    renderChoices("city_edit", 'Select City', false, failedDataEdit['city_edit']);
                    renderChoices("province_edit", 'Select Province', false, failedDataEdit['province_edit']);
                    renderChoices("country_edit", 'Select Country', false, failedDataEdit['country_edit']);
                    $('#address_edit').val(failedDataEdit['address_edit']);
                    $('#phone_edit').val(failedDataEdit['phone_edit']);
                    $('#website_edit').val(failedDataEdit['website_edit']);
                    $('#socmed1_edit').val(failedDataEdit['socmed1_edit']);
                    $('#socmed2_edit').val(failedDataEdit['socmed2_edit']);
                    $('#socmed3_edit').val(failedDataEdit['socmed3_edit']);
                    $('#latitude_edit').val(failedDataEdit['latitude_edit']);
                    $('#longitude_edit').val(failedDataEdit['longitude_edit']);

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