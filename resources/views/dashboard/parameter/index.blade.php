<x-app-layout>
    @section('title', $data_master->parameter_master_name . ' List')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        #drawer-new-parameter {
            width: 100%;
        }

        #drawer-add {
            width: 100%;
        }

        @media (min-width: 768px) {
            #drawer-new-parameter {
                width: 50%;
            }

            #drawer-edit-parameter {
                width: 50%;
            }
        }

        @media (min-width: 1024px) {
            #drawer-new-parameter {
                width: 50%;
            }

            #drawer-edit-parameter {
                width: 50%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div class="grid grid-cols-12 xl:flex-row gap-x-5">
        <div class="col-span-12 lg:col-span-3 2xl:col-span-2 shrink-0 card">
            <div class="card-body flex-1 overflow-auto">
                <ul>
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">STRUCTURE</span>
                    </li>
                    <li class="active" id="office-tab">
                        <a href="/masterdata/office" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2 [&.active]:pl-5"><span class="align-middle">Office</span></a>
                    </li>
                    <li class="group" id="department-tab">
                        <a href="/masterdata/department" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2 [&.active]:pl-5"><span class="align-middle">Department</span></a>
                    </li>
                    <li class="group" id="division-tab">
                        <a href="/masterdata/division" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Division</span></a>
                    </li>
                    <li class="group" id="position-tab">
                        <a href="/masterdata/position" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Position</span></a>
                    </li>
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">PROJECT</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Project '))
                    <li class="group">
                        <a href="/parameter?id={{ $item->id }}" class="{{ request('id') == $item->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Project ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">EMPLOYEE</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Employee '))
                    <li class="group">
                        <a href="/parameter?id={{ $item->id }}" class="{{ request('id') == $item->id ? 'active' : '' }} transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Employee ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col-span-12 lg:col-span-9 2xl:col-span-10 grow card">
            <div class="card-body">
                <table id="paremeter_tables" class="display hover group">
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

    <div id="drawer-edit-parameter" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5>Edit {{ $data_master->parameter_master_name }}</h5>
            <button data-drawer-close="drawer-edit-parameter"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formEdit4" action="{{ route('parameter-detail.edit.data') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                        <div class="xl:col-span-12">
                            <div>
                                <label for="parameter_master_name" class="inline-block mb-2 text-base font-medium">Parameter Master Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('parameter_master_name', $data_master->parameter_master_name) }}" id="parameter_master_name" type="text" name="parameter_master_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Parameter name">
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div class="relative flex flex-col h-full border border-slate-100 rounded-md">
                                <div class="card-body bg-slate-50 dark:bg-zink-600/50 p-4">
                                    <div class="flex items-center justify-between">
                                        <h6>{{ $data_master->parameter_master_name }} Detail</h6>
                                    </div>
                                </div>
                                <div class="relative bg-white grow">
                                    <div>
                                        <div class="card-body flex flex-col gap-3">
                                            <div id="container-param-detail">
                                                <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mt-4" style="margin-left: 1rem; margin-right: 1rem;">
                                                    <div class="xl:col-span-3">
                                                        <div>
                                                            <label for="value1" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-3">
                                                        <label for="icon" class="inline-block mb-2 text-base font-medium">Icon</label>
                                                    </div>
                                                    <div class="xl:col-span-2">
                                                        <div>
                                                            <label for="value1" class="inline-block mb-2 text-base font-medium">Value 2 </label>
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-2">
                                                        <div>
                                                            <label for="value3" class="inline-block mb-2 text-base font-medium">Value 3 </label>
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-2">
                                                        <div>
                                                            <label for="value3" class="inline-block mb-2 text-base font-medium">Order<span class="text-red-400 ">*</span></label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="entry-param-detail1" class="entry-param-detail grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mb-4" style="margin-left: 1rem; margin-right:1rem;">
                                                    <div class="xl:col-span-3">
                                                        <div>
                                                            <input type="hidden" name="id" id="id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                                            <input id="value1" type="text" name="value1" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-3">
                                                        <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" id="icon"></select>
                                                    </div>
                                                    <div class="xl:col-span-2">
                                                        <div>
                                                            <input id="value2" type="text" name="value2" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Value 2">
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-2">
                                                        <div>
                                                            <input id="value3" type="text" name="value3" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Value 3">
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-2">
                                                        <div>
                                                            <input id="order_number" type="text" name="order_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                                        </div>
                                                    </div>
                                                    <div class="hidden xl:col-span-1 flex items-center justify-start">
                                                        <div>
                                                            <button class="btn-delete-row" data-index="1"><i data-lucide="trash2" class="ml-2 transition-all duration-200 size-5 ease-linear text-orange-500 hover:text-orange-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="hidden flex justify-start">
                                    <button id="btn-add-row" class="ease-in-out w-auto inline-block mb-4 flex items-center" style="margin-left: 1rem;"><span><i data-lucide="plus" class="ml-1 transition-all size-5 duration-200 ease-linear text-green-500 hover:text-green-700 dark:text-zink-200 dark:hover:text-zink-50"></i></span><span class="transition-all duration-200 ease-linear text-green-500 hover:text-green-700">Add {{ $data_master->parameter_master_name }}</span></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-edit-parameter" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                        <button id="buttonUpdate4" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
                            <th class="py-2 font-semibold ps-0" scope="row">Parameter Name</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="parameter_detail_name_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Parameter Master</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="parameter_master_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Icon</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="icon_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Value 2</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="value2_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Value 3</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="value3_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Order Number</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="order_number_view"></label></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div id="drawer-new-parameter" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5>Add {{ $data_master->parameter_master_name }}</h5>
            <button data-drawer-close="drawer-new-parameter"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                @csrf
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="parameter_master_name_new" class="inline-block mb-2 text-base font-medium">Parameter Master Name <span class="text-red-400 ">*</span></label>
                            <input value="{{ $data_master->id }}" type="hidden" name="parameter_master_id" id="parameter_master_id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                            <input value="{{ $data_master->parameter_master_name }}" id="parameter_master_name_new" type="text" name="parameter_master_name_new" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Parameter name">
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div class="relative flex flex-col h-full border border-slate-100 rounded-md">
                            <div class="card-body bg-slate-50 dark:bg-zink-600/50 p-4">
                                <div class="flex items-center justify-between">
                                    <h6>Parameter Detail</h6>
                                </div>
                            </div>
                            <div class="relative bg-white grow">
                                <div>
                                    <div class="card-body flex flex-col gap-3">
                                        <div id="container-param-detail-new">
                                            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mt-4" style="margin-left: 1rem;">
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <label for="value1" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <label for="icon" class="inline-block mb-2 text-base font-medium">Icon</label>
                                                </div>
                                                <div class="xl:col-span-2">
                                                    <div>
                                                        <label for="value1" class="inline-block mb-2 text-base font-medium">Value 2 </label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-2">
                                                    <div>
                                                        <label for="value3" class="inline-block mb-2 text-base font-medium">Value 3 </label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-1 flex items-center justify-center">
                                                    <div>
                                                        <label for="value3" class="inline-block mb-3 text-base font-medium">Order<span class="text-red-400 ">*</span></label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-1 flex items-center justify-center">
                                                    <div>
                                                        <label for="value3" class="inline-block mb-3 text-white font-medium">Action</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="entry-param-detail-new1" class="entry-param-detail-new grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mb-4" style="margin-left: 1rem;">
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <input value="{{   old('value1-new1') }}" id="value1-new1" type="text" name="value1-new" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <select value="{{ old('icon-new') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon-new" id="icon-new1"></select>
                                                </div>
                                                <div class="xl:col-span-2">
                                                    <div>
                                                        <input value="{{ old('value2-new1') }}" id="value2-new1')" type="text" name="value2-new" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Value 2">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-2">
                                                    <div>
                                                        <input value="{{ old('value3-new1') }}" id="value3-new1" type="text" name="value3-new" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Value 3">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-1">
                                                    <div>
                                                        <input value="{{ old('order_number_new') }}" id="order_number_new1" type="text" name="order_number_new" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-1 flex items-center justify-start">
                                                    <div>
                                                        <button class="btn-delete-row-new" data-index="1"><i data-lucide="trash2" class="ml-2 transition-all duration-200 size-5 ease-linear text-orange-500 hover:text-orange-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-start">
                                <button id="btn-add-row-new" class="ease-in-out w-auto inline-block mb-4 flex items-center" style="margin-left: 1rem;"><span><i data-lucide="plus" class="ml-1 transition-all size-5 duration-200 ease-linear text-green-500 hover:text-green-700 dark:text-zink-200 dark:hover:text-zink-50"></i></span><span class="transition-all duration-200 ease-linear text-green-500 hover:text-green-700">Add New</span></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-right justify-end gap-2 mt-4">
                    <button type="reset" id="close-drawer" data-drawer-close="drawer-new-parameter" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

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
            </div>
        </div>
    </div>
    <!-- MODAL FILTER -->
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var paramSelected = null;

            initialDataTable(false);

            //DATATABLE
            $("#paremeter_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                viewData(id);
            });

            $("#paremeter_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                $.ajax({
                    url: '/parameter-detail/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        $('#id').val(response.data.id);
                        $('#value1').val(response.data.value1);
                        $('#value2').val(response.data.value2);
                        $('#value3').val(response.data.value3);
                        $('#order_number').val(response.data.order_number);
                        
                        const icon = document.getElementById("icon");
                        if (icon.choicesInstance) {
                            icon.choicesInstance.destroy();
                        }
                        icon.choicesInstance = null;
                        
                        renderChoicesDefault(icon, response.data.icon);
                        lucide.createIcons();
                        toggleElementState('drawer-edit-parameter', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            $("#paremeter_tables").on("click", ".delete-data-parameter", function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const id_master = urlParams.get('id');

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
                        fetch("/parameter-detail/" + id, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                window.location.href = '/parameter?id=' + id_master;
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
                const id = urlParams.get("view");

                viewData(id);
            }

            if (urlParams.has("edit")) {
                const id = urlParams.get("edit");

                $.ajax({
                    url: '/parameter-detail/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        $('#value1').val(response.data.value1);
                        $('#value2').val(response.data.value2);
                        $('#value3').val(response.data.value3);
                        $('#icon').val(response.data.icon);
                        $('#order_number').val(response.data.order_number);
                        $('#id').val(id);
                        
                        renderChoicesDefault(document.getElementById('icon'), response.data.icon);
                        lucide.createIcons();

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawer-edit-parameter', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            if (urlParams.has("delete-parameter-detail")) {
                const id = urlParams.get("delete-parameter-detail");
                const id_master = urlParams.get("id");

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
                        fetch("/parameter-detail/" + id, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                window.location.href = '/parameter?id=' + id_master;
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
            $('#buttonAdd4').click(function(e) {
                e.preventDefault();

                const id = urlParams.get('id');

                document.getElementById('loadingAdd4').classList.remove('hidden');
                $('#buttonAdd4').prop('disabled', true);

                const parameterDetail = [];
                $('#container-param-detail-new .entry-param-detail-new').each(function() {
                    parameterDetail.push({
                        value1: $(this).find('[name="value1-new"]').val(),
                        icon: $(this).find('[name="icon-new"]').val(),
                        value2: $(this).find('[name="value2-new"]').val(),
                        value3: $(this).find('[name="value3-new"]').val(),
                        order_number: $(this).find('[name="order_number_new"]').val()
                    });
                });


                $.ajax({
                    url: '/parameter/insert',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    data: {
                        'parameter_master_id':$('#parameter_master_id').val(),
                        'parameter_master_name': $('#parameter_master_name_new').val(),
                        'parameter_detail': parameterDetail
                    },
                    success: function(response) {
                        window.location.href = '/parameter?id=' + response.id;
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            $('#formEdit4').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate4').classList.remove('hidden');
                $('#buttonEdit4').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 100);
            });

            //RENDER CHOICES ICON
            var elementIconNew = document.getElementById('icon-new1');
            if (elementIconNew) {
                renderChoicesDefault(elementIconNew);
            }

            //ADD DELETE ROW DINAMIS
            $("#btn-add-row-new").click(function(e) {
                loadRowNew();
            });

            $(document).on("click", ".btn-delete-row-new", function(e) {
                e.preventDefault();

                const index = $(this).data('index');
                $('#entry-param-detail-new' + index).remove();
            });

            $(document).on('click', '.order-up, .order-down', function() {
                let id = $(this).data('id');
                let orderNumber = parseInt($(this).data('order'));
                let isUp = $(this).hasClass('order-up');

                let newOrder = isUp ? orderNumber - 1 : orderNumber + 1;

                $.ajax({
                    url: '/parameter-detail/order-number',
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
            function loadRow() {
                const index = parseInt($('#container-param-detail .entry-param-detail:last').attr("id").replace(/\D/g, "")) + 1;
                let newRow = `
                            <div id="entry-param-detail${index}" class="entry-param-detail grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mb-4" style="margin-left: 1rem;">
                                <div class="xl:col-span-3">
                                    <input type="hidden" name="id" id="id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                    <input type="text" name="value1" id="value1" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                </div>
                                <div class="xl:col-span-3">
                                    <select name="icon" id="icon${index}" class="form-input border-slate-200 dark:border-zink-500 choices__input"></select>
                                </div>
                                <div class="xl:col-span-2">
                                    <input type="text" name="value2" id="value2" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Value 2">
                                </div>
                                <div class="xl:col-span-2">
                                    <input type="text" name="value3" id="value3" style="margin-right:0px;" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Value 3">
                                </div>
                                <div class="xl:col-span-1">
                                    <input type="text" name="order_number" id="value3" style="margin-right:0px;" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                </div>
                                <div class="xl:col-span-1 flex items-center justify-start">
                                    <button class="btn-delete-row" data-index="${index}"><i data-lucide="trash2" class="ml-2 transition-all duration-200 ease-linear size-5 text-orange-500 hover:text-orange-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                                </div>
                            </div>`;

                $('#container-param-detail').append(newRow);

                const icon = document.getElementById('icon' + index);
                renderChoicesDefault(icon);
                lucide.createIcons();
            }

            function loadRowNew() {
                const index = parseInt($('#container-param-detail-new .entry-param-detail-new:last').attr("id").replace(/\D/g, "")) + 1;
                let newRow = `
                            <div id="entry-param-detail-new${index}" class="entry-param-detail-new grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mb-4" style="margin-left: 1rem;">
                                <div class="xl:col-span-3">
                                    <input type="hidden" name="id" id="id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                    <input type="text" name="value1-new" id="value1-new" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                </div>
                                <div class="xl:col-span-3">
                                    <select name="icon-new" id="icon-new${index}" class="form-input border-slate-200 dark:border-zink-500 choices__input"></select>
                                </div>
                                <div class="xl:col-span-2">
                                    <input type="text" name="value2-new" id="value2" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Value 2">
                                </div>
                                <div class="xl:col-span-2">
                                    <input type="text" name="value3-new" id="value3" style="margin-right:0px;" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Value 3">
                                </div>
                                <div class="xl:col-span-1">
                                    <input type="text" name="order_number_new" id="value3" style="margin-right:0px;" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                </div>
                                <div class="xl:col-span-1 flex items-center justify-start">
                                    <button class="btn-delete-row-new" data-index="${index}"><i data-lucide="trash2" class="ml-2 transition-all duration-200 ease-linear size-5 text-orange-500 hover:text-orange-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                                </div>
                            </div>`;

                $('#container-param-detail-new').append(newRow);

                const icon = document.getElementById('icon-new' + index);
                renderChoicesDefault(icon);
                lucide.createIcons();
            }

            function openDrawerAdd() {
                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-new-parameter', true, 0);
            }

            function viewData(id) {
                $.ajax({
                    url: '/parameter-detail/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        $('#parameter_detail_name_view').text(response.data.value1);
                        $('#parameter_master_view').text(response.data.parameter_master.parameter_master_name);
                        $('#icon_view').html(`<div class="flex justify-end"><i data-lucide="${response.data.icon}" class="text-xs w-4 h-4 stroke-2 text-gray-400"></i></div>`);
                        lucide.createIcons();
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

            function initialDataTable(isFilter) {
                const id = urlParams.get("id");
                $('#paremeter_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverside: true,
                    paging: true,
                    length: false,
                    order: false,
                    ajax: {
                        "url": "{{ route('parameter.get.data') }}",
                        "type": "GET",
                        "data": {
                            'id': id
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'value1',
                            orderable: false,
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
                                return data['value2'] != null ? data['value2'] : "-";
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
                                var actionsHtml = '';

                                actionsHtml += '<div class="flex gap-2">'
                                if (access['masterdata']['is_read'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '&view=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-purple-500 hover:bg-purple-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }
                                if (access['masterdata']['is_update'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '&edit=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-yellow-500 hover:bg-yellow-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="pencil" class="size-4"></i></a>';
                                }

                                if (access['masterdata']['is_delete'] == true && !data['is_default']) {
                                    actionsHtml += '<a href="' + window.location.href + '&delete-parameter-detail=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="delete-data-parameter flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-red-500 hover:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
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
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end"B>>t<"flex justify-between items-center"ip>>',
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
                            console.log(window.innerWidth);
                            if (window.innerWidth >= 1024) {
                                $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                            } else if (window.innerWidth >= 640) {
                                $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                            }
                        }

                        updateOverflow();
                    },
                    buttons: access['masterdata']['is_create'] ? [{
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        }
                    }] : [],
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

            function listParameterMaster(tipe) {
                paramEdit.empty();
                param.empty();

                $.ajax({
                    url: '/parameter-master/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.parameter_master_name, item.id, false, false);
                            if (tipe === "add") {
                                param.append(option);
                            } else if (tipe === "edit") {
                                paramEdit.append(option);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementParam);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(param[0], {
                                placeholderValue: 'Select Patrameter Master',
                                searchEnabled: true
                            });
                            param.data('choices', newChoicesInstance);
                        } else if (tipe == "edit") {
                            const $element = $(elementParamEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(paramEdit[0], {
                                placeholderValue: 'Select Parameter Master',
                                searchEnabled: true
                            });
                            paramEdit.data('choices', newChoicesInstance);

                            if (paramSelected) {
                                const choicesInstance = paramEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(paramSelected.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>