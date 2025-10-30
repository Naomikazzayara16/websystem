<x-app-layout>
    @section('title', 'Rooms')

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

    <!-- Content Start -->
    <div class="grid grid-cols-12 xl:flex-row gap-x-5">
        <div class="col-span-12 lg:col-span-3 2xl:col-span-2 shrink-0 card">
            <div class="card-body">
                <ul>
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">STRUCTURE</span>
                    </li>
                    <li id="office-tab">
                        <a href="{{ route('office-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-2 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Office</span></a>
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
                    <li class="group" id="room-tab">
                        <a href="{{ route('room-view-data') }}" class="active transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Room</span></a>
                    </li>
                    <li class="group" id="vendor-tab">
                        <a href="{{ route('vendor-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Vendor</span></a>
                    </li>
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">PROJECT</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Project '))
                    <li class="group">
                        <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Project ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">LEADS</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Leads '))
                    <li class="group">
                        <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Leads ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">TASK</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Task '))
                    <li class="group">
                        <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Task ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">EMPLOYEE</span>
                    </li>
                    @foreach($data as $item)
                    @if(Illuminate\Support\Str::startsWith($item->parameter_master_name, 'Employee '))
                    <li class="group">
                        <a href="{{ route('parameter-detail-view-data', [ 'id' => $item->id]) }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">{{ Illuminate\Support\Str::after($item->parameter_master_name, 'Employee ') }}</span></a>
                    </li>
                    @endif
                    @endforeach
                    <li class=" text-[11px] text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">PRODUCT</span>
                    </li>
                    <li class="group">
                        <a href="{{ route('product-tag-view-data') }}" class="transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><span class="align-middle">Tag</span></a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-span-12 lg:col-span-9 2xl:col-span-10 grow card">
            <div class="card-body">
                <table id="basic_tables" class="table-data display hover group" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width: 50px;">NO</th>
                            <th>NAME</th>
                            <th>FLOOR</th>
                            <th>OFFICE</th>
                            <th>ADDRESS</th>
                            <th style="width: 20px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                </table>
            </div>
        </div>

        <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
            <form id="formAdd" class="flex flex-col h-full" action="{{ route('room-add-data') }}" method="POST" data-action-form-class="add">
                @csrf
                <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                    <h5>Add Room</h5>
                    <button type="reset" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                </div>
                <div class="h-full p-4 overflow-y-auto">
                    <div class="card-body">
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="room_name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                    <input value="{{ old('room_name') }}" id="room_name" type="text" name="room_name" class="form-input mt-1 mb-1 {{ $errors->has('room_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                    @error('room_name')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                            </div>
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="floor" class="inline-block mb-2 text-base font-medium">Floor <span class="text-red-400 ">*</span></label>
                                    <input value="{{ old('floor') }}" id="floor" type="text" name="floor" class="form-input mt-1 mb-1 {{ $errors->has('floor') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Floor">
                                    @error('floor')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office <span class="text-red-400 ">*</span></label>
                                    <select id="office_guid" name="office_guid" class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 choices__input">
                                        <option value="">Select Office</option>
                                        @foreach($offices as $office)
                                        <option value="{{ $office->guid }}" {{ old('office_guid') == $office->guid ? 'selected' : '' }}>{{ $office->office_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('office_guid')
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
            <form id="formEdit" class="flex flex-col h-full" action="{{ route('room-edit-data') }}" method="POST" data-action-form-class="edit">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                    <h5>Edit Room</h5>
                    <button type="reset" data-drawer-close="drawer-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                </div>
                <div class="h-full p-4 overflow-y-auto">
                    <div class="card-body">
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="room_name_edit" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                    <input id="guid_room" type="hidden" name="guid_room" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                    <input value="{{ old('room_name_edit') }}" id="room_name_edit" type="text" name="room_name_edit" class="form-input mt-1 mb-1 {{ $errors->has('room_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                    @error('room_name_edit')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                            </div>
                            <div class="xl:col-span-6">
                                <div>
                                    <label for="floor_edit" class="inline-block mb-2 text-base font-medium">Floor <span class="text-red-400 ">*</span></label>
                                    <input value="{{ old('floor_edit') }}" id="floor_edit" type="text" name="floor_edit" class="form-input mt-1 mb-1 {{ $errors->has('floor_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Floor">
                                    @error('floor_edit')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="office_guid_edit" class="inline-block mb-2 text-base font-medium">Office <span class="text-red-400 ">*</span></label>
                                    <select id="office_guid_edit" name="office_guid_edit" class="mt-1 mb-1 form-input border-slate-200 dark:border-zink-500 choices__input">
                                        <option value="">Select Office</option>
                                        @foreach($offices as $office)
                                        <option value="{{ $office->guid }}" {{ old('office_guid_edit') == $office->guid ? 'selected' : '' }}>{{ $office->office_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('office_guid_edit')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                            </div>
                        </div>

                        <div class="flex items-right justify-end gap-2 mt-4">
                            <button type="reset" id="close-drawer" data-drawer-close="drawer-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
                    <h6 id="room_name_view"></h6>

                    <p class="mt-4 text-slate-400 dark:text-slate-200">Floor</p>
                    <h6 id="floor_view"></h6>

                    <p class="mt-4 text-slate-400 dark:text-slate-200">Office</p>
                    <h6 id="office_name_view"></h6>

                    <p class="mt-4 text-slate-400 dark:text-slate-200">Address</p>
                    <h6 id="address_view"></h6>
                </div>
            </div>
        </div>
        <!-- MODAL VIEW -->
    </div>
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;

            initialDataTable(false);

            // Enhance Office dropdowns with Choices to match global style
            try {
                if (typeof renderChoices === 'function') {
                    renderChoices('office_guid', 'Select Office', false, $('#office_guid').val());
                    renderChoices('office_guid_edit', 'Select Office', false, $('#office_guid_edit').val());
                }
            } catch(e) { /* noop if Choices not loaded here */ }
            failedInsert();
            failedEdit();

            ///ACTION BUTTON IN DATATABLE
            actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', null);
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
                const routeDelete = "{{ route('room-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                swal(routeDelete, guid);
            }

            //FUNCTION
            function openDrawerAdd() {

                toggleElementState('drawer-add', true, 0);
            }

            function initialDataTable(isFilter) {
                let url = "{{ route('room-datatable-data') }}";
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
                                html += '<h6>' + (data['room_name'] ?? '-') + '</h6>'
                                html += '<p class="text-slate-400 dark:text-slate-200">' + (data['room_code'] ? data['room_code'] : '-') + '</p>'
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['floor'] != null ? data['floor'] : "-";
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['office_name'] ? data['office_name'] : "-";
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['address'] ? data['address'] : "-";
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
                                               <a href="{{ route('room-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                </a>
                                         </li>`;
                                }

                                if (access['configuration-masterdata']['is_update'] == true) {
                                    html += `<li>
                                            <a href="{{ route('room-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                                }

                                if (access['configuration-masterdata']['is_delete'] == true) {
                                     const deleteHref = `{{ route('room-delete-data', ['guid' => 'GUID']) }}`.replace('GUID', data['guid']);
                                     html += `<li>
                                            <a href="${deleteHref}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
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
                                window.location.href = "{{ route('export-room-data') }}";
                            }
                        },
                        {
                            text: `<a href="{{ route('room-view-data') }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>`,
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
                var route = "{{ route('room-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#room_name_view').text(response.data.room_name ?? '-');
                        $('#floor_view').text(response.data.floor != null ? response.data.floor : '-');
                        $('#office_name_view').text(response.data.office_name ? response.data.office_name : '-');
                        $('#address_view').text(response.data.address ? response.data.address : '-');

                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(guid){
                if(failedDataEdit == null){
                    var route = "{{ route('room-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#room_name_edit').val(response.data.room_name);
                            $('#floor_edit').val(response.data.floor);
                            $('#office_guid_edit').val(response.data.office_guid);
                            try { if (typeof renderChoices === 'function') { renderChoices('office_guid_edit', 'Select Office', false, response.data.office_guid); } } catch(e){}
                            $('#guid_room').val(guid);

                            toggleElementState('drawer-edit', true, 0);
                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                }
            }

            function failedInsert() {

                if (failedData) {
                    $('#room_name').val(failedData['room_name']);
                    $('#floor').val(failedData['floor']);
                    $('#office_guid').val(failedData['office_guid']);
                    openDrawerAdd();
                }
            }

            function failedEdit() {

                if (failedDataEdit) {
                    $('#guid_room').val(failedDataEdit['guid_room']);
                    $('#room_name_edit').val(failedDataEdit['room_name_edit']);
                    $('#floor_edit').val(failedDataEdit['floor_edit']);
                    $('#office_guid_edit').val(failedDataEdit['office_guid_edit']);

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