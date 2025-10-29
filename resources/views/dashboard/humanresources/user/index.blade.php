<x-app-layout>
    @section('title', 'Employee')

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
                                    <div class="relative ltr:ml-2">
                                        <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                            placeholder="Search" autocomplete="off">
                                        <i data-lucide="search"
                                            class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                    </div>
                                </div>
                                <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                                <a href="{{ route('export-user-data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                    <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                                </a>
                                @php
                                $access = session('permission_access');
                                @endphp
                                @if ($access['human-resource-employee']['is_create'])
                                <a id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-lg w-full">
                        <div class="card-body w-full rounded-lg">
                            <div class="flex space-x-2">
                                <div id="listFilterBtnWrapper"></div>
                            </div>
                            <table id="basic_tables" class="table-data w-full display hover group">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 50px;">NO</th>
                                        <th style="width: 30%;">NAME</th>
                                        <th style="width: 25%;">DEPARTMENT</th>
                                        <th>STATUS</th>
                                        <th style="width: 10px;">ACTION</th>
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
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-8">
                                    <div class="xl:col-span-3 flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-6">
                                        <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                            <i data-lucide="users"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">Total</p>
                                            <h5>{{ $total }}</h5>
                                        </div>
                                    </div>

                                    @foreach ($summaryUser as $item)
                                    @php
                                    $officeName = $item->office_name ?? '-';
                                    $colors = [
                                    'WIT Bandung' => ['bg' => 'bg-custom-100 dark:bg-custom-950', 'icon' => 'bg-custom-500'],
                                    'WIT Jakarta' => ['bg' => 'bg-orange-100 dark:bg-orange-950', 'icon' => 'bg-orange-500'],
                                    'WIT Surabaya' => ['bg' => 'bg-green-100 dark:bg-green-500/20', 'icon' => 'bg-green-500'],
                                    'default' => ['bg' => 'bg-gray-100 dark:bg-slate-500/20', 'icon' => 'bg-gray-500'],
                                    ];
                                    $color = $colors[$officeName] ?? $colors['default'];0
                                    @endphp

                                    <div class="xl:col-span-3 flex flex-col {{ $color['bg'] }} rounded-md p-6">
                                        <div class="flex justify-center items-center {{ $color['icon'] }} text-white rounded-md size-10">
                                            <i data-lucide="users"></i>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-slate-400 text-xs">{{ $officeName }}</p>
                                            <h5>{{ $item->total }}</h5>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4">Department</label>
                                        <div id="departmentChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                        <div id="departmentChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>

                                    <div class="xl:col-span-6 flex flex-col">
                                        <label class="mb-4">Gender</label>
                                        <div id="departmentGenderChart" class="apex-charts w-full"></div>
                                        <div id="departmentGenderChartLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="div-add" class="hidden">
                                <form id="formAdd" class="flex flex-col h-full" action="{{ route('employee-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image">
                                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                    <input id="profile-img-file-input" name="photo_url" type="file" class="hidden profile-img-file-input" data-change-image="add">
                                                    <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                    </label>
                                                </div>
                                            </div>
                                            <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                                            @error('photo_url')
                                            <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('name') }}" id="name" type="text" name="name" class="form-input mb-1 {{ $errors->has('name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                @error('name')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400">*</span></label>
                                                <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="office_guid" id="office_guid">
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
                                                <label for="name" class="inline-block mb-2 text-base font-medium">NIP <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('nik') }}" id="nik" type="text" name="nik" class="form-input mb-1 {{ $errors->has('nik') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input NIP">
                                                @error('nik')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="email" class="inline-block mb-2 text-base font-medium">Email <span class="text-red-400 ">*</span></label>
                                            <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-input mb-1 {{ $errors->has('email') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                            @error('email')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="phone" class="inline-block mb-2 text-base font-medium">Phone</label>
                                            <input type="text" name="phone" value="{{ old('phone') }}" id="phone" class="form-input mb-1 {{ $errors->has('phone') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone">
                                            @error('phone')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department<span class="text-red-400">*</span></label>
                                                <select value="{{ old('department_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="department_guid" id="department_guid">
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
                                                <label for="position_guid" class="inline-block mb-2 text-base font-medium">Position<span class="text-red-400">*</span></label>
                                                <select value="{{ old('position_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="position_guid" id="position_guid">
                                                    @foreach($positions as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->position_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('position_guid')
                                                <span class=" text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="division_guid" class="inline-block mb-2 text-base font-medium">Division</label>
                                                <select value="{{ old('division_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="division_guid" id="division_guid">
                                                </select>
                                                @error('division_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="role_guid" class="inline-block mb-2 text-base font-medium">Role<span class="text-red-400">*</span></label>
                                                <select value="{{ old('role_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="role_guid" id="role_guid">
                                                    @foreach($roles as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('role_guid')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400">*</span></label>
                                                <select value="{{ old('status_type_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_type_id" id="status_type_id">
                                                    @foreach($types as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('status_type_id')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <label for="status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400">*</span></label>
                                            <div class="flex items-center">
                                                <div class="relative inline-block w-12 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                                    <input type="checkbox" name="status" id="status" class="absolute block w-6 h-6 transition duration-300 ease-linear border-2 rounded-full appearance-none cursor-pointer border-slate-200 dark:border-zink-500 bg-white/80 dark:bg-zink-400 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-green-500 dark:checked:border-green-500 arrow-none" checked>
                                                    <label for="customIconSwitch" class="block h-6 overflow-hidden transition duration-300 ease-linear border rounded-full cursor-pointer border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-green-500 peer-checked/published:border-green-500"></label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <div>
                                                <label for="url_document" class="inline-block mb-2 text-base font-medium">Document</label>
                                                <input id="url_document" name="url_document" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12" hidden>
                                            <label for="generate_password" class="inline-block mb-2 text-base font-medium">Generated Password</label>
                                            <div class="flex items-center">
                                                <div class="relative inline-block w-10 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                                    <input type="checkbox" name="is_generate_password" id="is_generate_password" class="absolute block size-5 transition duration-300 ease-linear border-2 border-slate-200 dark:border-zink-500 rounded-full appearance-none cursor-pointer bg-white/80 dark:bg-zink-600 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-custom-500 dark:checked:border-custom-500 arrow-none after:absolute after:text-slate-500 dark:after:text-zink-200 after:content-['\eb99'] after:text-xs after:inset-0 after:flex after:items-center after:justify-center after:font-remix after:leading-none checked:after:text-custom-500 dark:checked:after:text-custom-500 checked:after:content-['\eb7b']" checked>
                                                    <label for="customIconSwitch" class="block h-5 overflow-hidden duration-300 ease-linear border rounded-full cursor-pointer cursor-pointertransition border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-custom-500 peer-checked/published:border-custom-500"></label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12" id="password_manual" hidden>
                                            <label for="password" class="inline-block mb-2 text-base font-medium">Password</label>
                                            <input type="password" name="password" value="{{ old('password') }}" id="password" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Password">
                                        </div>
                                        <div class="xl:col-span-12" hidden>
                                            <label for="is_notify_to_email" class="inline-block mb-2 text-base font-medium">Send Registration Data To Email</label>
                                            <div class="flex items-center">
                                                <div class="relative inline-block w-10 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                                    <input type="checkbox" name="is_notify_to_email" id="is_notify_to_email" class="absolute block size-5 transition duration-300 ease-linear border-2 border-slate-200 dark:border-zink-500 rounded-full appearance-none cursor-pointer bg-white/80 dark:bg-zink-600 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-custom-500 dark:checked:border-custom-500 arrow-none after:absolute after:text-slate-500 dark:after:text-zink-200 after:content-['\eb99'] after:text-xs after:inset-0 after:flex after:items-center after:justify-center after:font-remix after:leading-none checked:after:text-custom-500 dark:checked:after:text-custom-500 checked:after:content-['\eb7b']" checked>
                                                    <label for="customIconSwitch" class="block h-5 overflow-hidden duration-300 ease-linear border rounded-full cursor-pointer cursor-pointertransition border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-custom-500 peer-checked/published:border-custom-500"></label>
                                                </div>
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
                                <form id="formEdit" class="flex flex-col h-full" action="{{ route('employee-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="xl:col-span-12">
                                            <div class="mb-1 relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image-edit">
                                                <div class="div-inisial-edit hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="labelInisialEdit"></label></div>
                                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                    <input id="profile-img-file-input-edit" name="photo_url_edit" type="file" class="hidden profile-img-file-input" data-change-image="edit">
                                                    <label for="profile-img-file-input-edit" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                    </label>
                                                </div>
                                            </div>
                                            <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                                            @error('photo_url_edit')
                                            <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>

                                        <div class="xl:col-span-8">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                                <input value="{{ old('name_edit') }}" id="name_edit" type="text" name="name_edit" class="form-input mb-1 {{ $errors->has('name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                @error('name_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <label for="phone" class="inline-block mb-2 text-base font-medium">Phone</label>
                                            <input type="text" name="phone_edit" value="{{ old('phone_edit') }}" id="phone_edit" class="form-input mb-1 {{ $errors->has('phone_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone">
                                            @error('phone_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="birth_date" class="inline-block mb-2 text-base font-medium">Date Of Birth<span class="text-red-400">*</span></label>
                                                <input type="text" name="birth_date_edit" id="birth_date_edit" class="form-input mb-1 {{ $errors->has('birth_date_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                @error('birth_date_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="gender" class="inline-block mb-2 text-base font-medium">Gender<span class="text-red-400">*</span></label>
                                                <select value="{{ old('gender_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="gender_edit" id="gender_edit">
                                                    <option value="Laki-Laki">Laki-Laki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="religion" class="inline-block mb-2 text-base font-medium">Religion<span class="text-red-400">*</span></label>
                                                <select value="{{ old('religion_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="religion_edit" id="religion_edit">
                                                    <option value="Islam">Islam</option>
                                                    <option value="Catholicism">Catholicism</option>
                                                    <option value="Protestantism">Protestantism</option>
                                                    <option value="Hinduism">Hinduism</option>
                                                    <option value="Buddhism">Buddhism</option>
                                                    <option value="Confucianism">Confucianism</option>
                                                </select>
                                                @error('religion_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="is_main_address" class="inline-block mb-2 text-base font-medium">Main Address</label>
                                                <input type="hidden" name="address_type_edit" value="{{ old('address_typ_edite') }}" id="address_type_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                                <select value="{{ old('is_main_address_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_address_edit" id="is_main_address_edit">
                                                    <option value="1">True</option>
                                                    <option value="0">False</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-8">
                                            <div>
                                                <label for="address" class="inline-block mb-2 text-base font-medium">Address</label>
                                                <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address_edit" name="address_edit" rows="1"></textarea>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <label for="nik" class="inline-block mb-2 text-base font-medium">NIP<span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('nik_edit') }}" id="nik_edit" type="text" name="nik_edit" class="form-input mb-1 {{ $errors->has('nik_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input NIP">
                                            @error('nik_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400">*</span></label>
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
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="role_guid" class="inline-block mb-2 text-base font-medium">Role<span class="text-red-400">*</span></label>
                                                <select value="{{ old('role_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="role_guid_edit" id="role_guid_edit">
                                                    @foreach($roles as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('role_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400">*</span></label>
                                                <select value="{{ old('status_type_id_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_type_id_edit" id="status_type_id_edit">
                                                    @foreach($types as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('status_type_id_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <label for="email" class="inline-block mb-2 text-base font-medium">Email <span class="text-red-400 ">*</span></label>
                                            <input type="email" name="email_edit" value="{{ old('email_edit') }}" id="email_edit" class="form-input mb-1 {{ $errors->has('email_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                            @error('email_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department<span class="text-red-400">*</span></label>
                                                <select value="{{ old('department_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid_edit" id="department_guid_edit">
                                                    @foreach($departments as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->department_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('department_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="position_guid" class="inline-block mb-2 text-base font-medium">Position<span class="text-red-400">*</span></label>
                                                <select value="{{ old('position_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="position_guid_edit" id="position_guid_edit">
                                                    @foreach($positions as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->position_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('position_guid_edit')
                                                <span class=" text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="division_guid" class="inline-block mb-2 text-base font-medium">Division</label>
                                                <select value="{{ old('division_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="division_guid_edit" id="division_guid_edit">
                                                </select>
                                                @error('division_guid_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="bank" class="inline-block mb-2 text-base font-medium">Bank</label>
                                                <input type="text" name="bank_edit" value="{{ old('bank_edit') }}" id="bank_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Bank">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="account_number" class="inline-block mb-2 text-base font-medium">Bank Account Number</label>
                                                <input type="text" name="account_number_edit" value="{{ old('account_number_edit') }}" id="account_number_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Bank Account Number">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="npwp" class="inline-block mb-2 text-base font-medium">NPWP</label>
                                                <input type="text" name="npwp_edit" value="{{ old('npwp_edit') }}" id="npwp_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input NPWP">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <label for="status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400">*</span></label>
                                            <div class="flex items-center">
                                                <div class="relative inline-block w-12 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                                    <input type="checkbox" name="status_edit" id="status_edit" class="absolute block w-6 h-6 transition duration-300 ease-linear border-2 rounded-full appearance-none cursor-pointer border-slate-200 dark:border-zink-500 bg-white/80 dark:bg-zink-400 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-green-500 dark:checked:border-green-500 arrow-none" checked>
                                                    <label for="customIconSwitch" class="block h-6 overflow-hidden transition duration-300 ease-linear border rounded-full cursor-pointer border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-green-500 peer-checked/published:border-green-500"></label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="url_signature" class="inline-block mb-2 text-base font-medium">Signature Url</label>
                                                <input id="url_signature_edit" name="url_signature_edit" type="file" class="cursor-pointer form-file {{ $errors->has('url_signature_edit') ? ' border-red-400 dark:border-red-400 focus:outline-none focus:border-red-500 ' : ' border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 ' }}" placeholder="Enter your name">
                                                <input id="image-signature-prev-edit" name="image-signature-prev-edit" type="hidden" class="cursor-pointer form-file {{ $errors->has('url_signature_edit') ? ' border-red-400 dark:border-red-400 focus:outline-none focus:border-red-500 ' : ' border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 ' }}" placeholder="Enter your name">
                                                <img id="image-preview-edit" class="mt-2 h-24">
                                                @error('url_signature_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6">
                                            <div>
                                                <label for="url_document_edit" class="inline-block mb-2 text-base font-medium">Document</label>
                                                <input id="url_document_edit" name="url_document_edit" type="file" class="cursor-pointer form-file {{ $errors->has('url_document_edit') ? ' border-red-400 dark:border-red-400 focus:outline-none focus:border-red-500 ' : ' border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 ' }}" placeholder="Enter your name">
                                                <input id="url_document_edit_prev_edit" name="url_document_edit_prev_edit" type="hidden" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                                <div class="flex items-center gap-3" id="document-preview-wrapper-edit" style="display: none;">
                                                    <a href="#" id="document-preview-link-edit" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                                        <i id="file-icon" class="mt-2 block text-2xl leading-none mb-0"></i>
                                                        <p id="file-name" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                                                    </a>
                                                </div>
                                                @error('url_document_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelEdit" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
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
                                    <div class="xl:col-span-7 flex items-center  min-w-0">
                                        <div class="hidden relative inline-block rounded-full shadow-md size-24 bg-slate-100 profile-user shrink-0">
                                            <img src="data:image/jpeg;base64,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" alt="" class="w-full h-full object-cover border-0 rounded-full img-thumbnail user-profile-image">
                                        </div>
                                        <div class="div-inisial hidden flex items-center justify-center rounded-full size-24 bg-custom-100 text-custom-500 dark:bg-custom-950 shrink-0"><label id="labelInisial"></label></div>

                                        <div class="ml-2 flex flex-col justify-center items-start">
                                            <h5 id="name_view" class="mb-1"></h5>
                                            <div class="flex space-x-2">
                                                <label id="department_view" class="font-medium"></label><label class="text-slate-400">|</label><label id="position_view" class="text-slate-400"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-4 flex flex-col justify-center items-center border-l border-gray-300 pl-5">
                                        <div class="flex w-full">
                                            <div class="text-slate-400 mr-2 w-12">NIP:</div>
                                            <label id="nik_view">-</label>
                                        </div>
                                        <div class="flex w-full mt-2">
                                            <div class="text-slate-400 mr-2 w-12">Status:</div>
                                            <div id="status_view">-</div>
                                        </div>
                                        <div class="flex w-full mt-2">
                                            <div class="text-slate-400 mr-2 w-12">Office:</div>
                                            <label id="office_view">-</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                        Personal Information
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Phone Number</div>
                                        <label id="phone_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Email</div>
                                        <label id="email_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Birth Date</div>
                                        <label id="birth_date_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Gender</div>
                                        <label id="gender_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Religion</div>
                                        <label id="religion_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">NPWP</div>
                                        <label id="npwp_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Main Address</div>
                                        <label id="is_address_view">-</label>
                                    </div>
                                    <div class="xl:col-span-8 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Address</div>
                                        <label id="address_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Role</div>
                                        <label id="role_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Type</div>
                                        <label id="type_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Division</div>
                                        <label id="division_view">-</label>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-8">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium">
                                        Account Information
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <div class="text-slate-400 text-xs">Bank Account</div>
                                        <label id="account_view">-</label>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <div class="text-slate-400 text-xs">Bank</div>
                                        <label id="bank_view">-</label>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-8">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium">
                                        Document Information
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <div class="text-slate-400 text-xs">URL Signature</div>
                                        <img id="image-preview-view" class="mt-2 size-28 hidden">
                                        <label id="url_view">-</label>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col">
                                        <div class="text-slate-400 text-xs">Document</div>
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
                            <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department</label>
                            <select value="{{ old('department_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="department_filter" id="department_filter">
                                <option value="">- No selected -</option>
                                @foreach($departments as $item)
                                <option value="{{ $item->guid }}">{{ $item->department_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="department_guid" class="inline-block mb-2 text-base font-medium">Employee</label>
                            <select value="{{ old('name_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="name_filter" id="name_filter">
                                <option value="">- No selected -</option>
                                @foreach($listUsers as $item)
                                <option value="{{ $item->guid }}">{{ $item->name }}</option>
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
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>
    <!-- apexcharts js -->
    <script src="{{ asset( './assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var countFilter = 0;
            var nameSelected = null;
            var officeSelected = null;
            var departmentSelected = null;
            var statuSelected = null;
            var positionSelected = null;
            var statusTypeSelected = null;
            var divisionSelected = null;
            var roleSelected = null;
            var departmentLabels = @json($departmentLabels);
            var departmentData = @json($departmentData);
            const departmentGenderLabels = @json($departmentGenderLabels);
            const departmentGenderData = @json($departmentGenderData);

            initialDataTable(false);
            failedInsert();
            failedEdit();

            //ACTION BUTTON IN DATATABLE
            actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('employee-view-data') }}");
            //END

            //CHART DASHBOARD
            pieChart('departmentChart', departmentData, departmentLabels, 300, 250, 'person');
            pieChart('departmentGenderChart', departmentGenderData, departmentGenderLabels, 300, 250, 'person');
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

                swal("{{ route('employee-view-data') }}", guid);
            }
            //END

            //UPDATE LIST DIVISION SESUAI DEPARTMENT
            $('#department_guid').on('change', function() {
                initialChoices('division_guid', true, "{{ route('division-dropdown-data', ['guid' => 'GUID' ]) }}".replace('GUID', $('#department_guid').val()), 'Select Division', null, ['division_name', 'guid']);
            });

            $('#department_guid_edit').on('change', function() {
                initialChoices('division_guid_edit', true, "{{ route('division-dropdown-data', ['guid' => 'GUID' ]) }}".replace('GUID', $('#department_guid_edit').val()), 'Select Division', null, ['division_name', 'guid']);
            });

            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices("office_filter", 'Select Office', true, null);
                renderChoices("department_filter", 'Select Department', true, null);
                renderChoices("name_filter", 'Select Employee', true, null);
                renderChoices("status_filter", 'Select Status', true, null);
            });

            $(document).on('click', '#apply-filter', function(e) {
                if (($('#name_filter').val() != '') || ($('#department_filter').val() != '') || ($('#office_filter').val() != '') || ($('#status_filter').val() != '')) {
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

                let url = "{{ route('employee-datatable-data') }}";
                let listFilter = ['office', 'department', 'name', 'status'];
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

                            if (data['url_photo'] != null) {
                                html += data['gender'] == 'Laki-Laki' ? '<div class="w-10 h-10 rounded-full overflow-hidden"> <img src="' + data['url_photo'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>' : '<div class="w-10 h-10 rounded-full overflow-hidden"> <img src="' + data['url_photo'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>'
                            } else {
                                let inisialNama = inisial(data['name']);

                                html += data['gender'] == 'Laki-Laki' ? '<div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 dark:bg-custom-950">' + inisialNama + '</div>' : data['gender'] == 'Perempuan' ? '<div class="flex items-center justify-center rounded-full size-10 bg-pink-100 text-pink-500 dark:bg-pink-500/20">' + inisialNama + '</div>' : '<div class="flex items-center justify-center rounded-full size-10 bg-slate-100 text-slate-500 dark:bg-slate-500/20">' + inisialNama + '</div>';
                            }

                            html += '<div class="grow">'
                            html += '<h6>' + data['name'] + '</h6>'
                            html += '<p class="text-slate-500 dark:text-zink-200">' + (data['nik'] != null ? data['nik'] : "-") + '</p>'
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
                            html += '<p>' + (data['department'] != null ? data['department']['department_name'] : "-") + '</p>'
                            html += '<p class="text-slate-400 dark:text-slate-200 whitespace-normal break-words">' + (data['position'] != null ? data['position']['position_name'] : "") + '</p>'
                            html += '</div>'

                            return html;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {

                            return (!data['status_user']['value3'] && data['status_user']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['status_user']['icon'] + '" class="size-3 mr-1.5"></i>' + data['status_user']['value1'] + '</span>' : (!data['status_user']['value3'] && !data['status_user']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['status_user']['value1'] + '</span>' : (data['status_user']['value3'] && data['status_user']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['status_user']['value3'] + '; color:' + data['status_user']['value2'] + '"><i data-lucide="' + data['status_user']['icon'] + '" class="size-3 mr-1.5"></i>' + data['status_user']['value1'] + '</span>' : (data['status_user']['value3'] && !data['status_user']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['status_user']['value3'] + '; color:' + data['status_user']['value2'] + '">' + data['status_user']['value1'] + '</span>' : '-';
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

                            if (access['human-resource-employee']['is_read']) {
                                html += `<li>
                                               <a href="{{ route('employee-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                </a>
                                         </li>`;
                            }


                            if (access['human-resource-employee']['is_update']) {
                                html += `<li>
                                            <a href="{{ route('employee-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                            }

                            if (access['human-resource-employee']['is_delete']) {
                                html += `<li>
                                            <a href="{{ route('employee-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                            </a>
                                        </li>`;
                            }

                            html += `</ul>
                                        </div>
                                    </div>
                                    </div>`;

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
                renderChoices("office_guid", 'Select Office', false, officeSelected);
                renderChoices("department_guid", 'Select Department', false, departmentSelected);
                renderChoices("position_guid", 'Select Position', false, positionSelected);
                renderChoices("division_guid", 'Select Division', false, divisionSelected);
                renderChoices("role_guid", 'Select Role', false, roleSelected);
                renderChoices("status_type_id", 'Select Type', false, statusTypeSelected);


                hideShowCard("Add Data", "add");
            }

            function openModalFilter() {
                renderChoices("office_filter", 'Select Office', true, $('#office_filter').val());
                renderChoices("department_filter", 'Select Department', true, $('#department_filter').val());
                renderChoices("name_filter", 'Select Employee', true, $('#name_filter').val());
                renderChoices("status_filter", 'Select Status', true, $('#status_filter').val());

                toggleElementState('filterModal', true, 0);
            }

            function failedInsert() {

                if (failedData) {

                    if (failedData['photo_url']) {
                        $('.user-profile-image').attr('src', failedData['photo_url']);
                        $('.user-profile-image').removeClass('hidden');
                    }

                    $('#name').val(failedData['name']);
                    $('#nik').val(failedData['nik']);
                    $('#address').val(failedData['address']);
                    $('#phone').val(failedData['phone']);
                    $('#email').val(failedData['email']);
                    $('#is_active').prop('checked', failedData['is_active'] != null ? true : false);

                    officeSelected = failedData['office_guid'];
                    departmentSelected = failedData['department_guid'];
                    positionSelected = failedData['position_guid'];
                    divisionSelected = failedData['division_guid'];
                    statusTypeSelected = failedData['status_type_id'];
                    roleSelected = failedData['role_guid'];
                    openDrawerAdd();
                }
            }

            function failedEdit() {
                if (failedDataEdit) {

                    if (failedDataEdit['image-prev-edit'] != null) {
                        $('.user-profile-image-edit').attr('src', failedDataEdit['image-prev-edit']);
                        $('.user-profile-image-edit').removeClass('hidden');
                        $('.div-inisial-edit').addClass('hidden');
                    } else {
                        let inisialName = inisial(failedDataEdit['name_edit']);
                        if (failedDataEdit['gender_edit'] == "Laki-Laki") {
                            $('.user-profile-image-edit').addClass('hidden');
                            $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                            $('#labelInisialEdit').text(inisialName);
                        } else {
                            $('.user-profile-image-edit').addClass('hidden');
                            $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-pink-100 text-pink-500 dark:bg-pink-950');
                            $('#labelInisialEdit').text(inisialName);
                        }
                    }

                    $('#name_edit').val(failedDataEdit['name_edit']);
                    $('#nik_edit').val(failedDataEdit['nik_edit']);
                    $('#address_edit').val(failedDataEdit['address_edit']);
                    $('#phone_edit').val(failedDataEdit['phone_edit']);
                    $('#email_edit').val(failedDataEdit['email_edit']);
                    $('#guid').val(failedDataEdit['guid']);

                    renderChoices('office_guid_edit', 'Select Office', false, failedDataEdit['office_guid_edit']);
                    renderChoices('department_guid_edit', 'Select Department', false, failedDataEdit['department_guid_edit']);
                    renderChoices('position_guid_edit', 'Select Position', false, failedDataEdit['position_guid_edit']);
                    initialChoices('division_guid_edit', true, "{{ route('division-dropdown-data', ['guid' => 'GUID']) }}".replace('GUID', failedDataEdit['department_guid_edit']), 'Select division', failedDataEdit['division_guid_edit'], ['division_name', 'guid']);
                    renderChoices('role_guid_edit', 'Select Role', false, failedDataEdit['role_guid_edit']);
                    renderChoices('gender_edit', 'Select Gender', false, failedDataEdit['gender_edit']);
                    renderChoices('religion_edit', 'Select Religion', false, failedDataEdit['religion_edit']);
                    renderChoices('is_main_address_edit', 'Select Main Address', false, failedDataEdit['is_main_address_edit']);
                    renderChoices('status_type_id_edit', 'Select Type', false, failedDataEdit['status_type_id_edit']);

                    if (failedDataEdit['birth_date_edit']) {
                        let dateOfBirth = failedDataEdit['birth_date_edit'];

                        // Tentukan elemen input date
                        const datePicker = document.getElementById("birth_date_edit");
                        datePicker.value = dateOfBirth;

                        flatpickr(datePicker, {
                            dateFormat: "Y-m-d",
                            defaultDate: dateOfBirth,
                        });
                    }

                    $('#url_signature_edit').val(failedDataEdit['url_signature_edit']);
                    $('#bank_edit').val(failedDataEdit['bank_account_edit']);
                    $('#account_number_edit').val(failedDataEdit['account_number_edit']);
                    $('#address_edit').val(failedDataEdit['address_edit']);

                    if (failedDataEdit['status_edit']) {
                        $('#status_edit').prop('checked', true);
                    } else {
                        $('#status_edit').prop('checked', false);
                    }

                    if (failedDataEdit['image-signature-prev-edit']) {
                        $('#image-preview-edit').attr('src', failedDataEdit['image-signature-prev-edit']);
                    }

                    if (failedDataEdit['url_document_edit_prev_edit'] != null) {
                        const url = failedDataEdit['url_document_edit_prev_edit'];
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
                        $('#url_document_edit_prev_edit').val(failedDataEdit['url_document_edit_prev_edit']);
                        $('#document-preview-wrapper-edit').show();
                        $('#document-preview-link-edit').attr('href', failedDataEdit['url_document_edit_prev_edit']);
                    } else {
                        $('#document-preview-wrapper-edit').hide();
                    }

                    hideShowCard('Edit Data', 'edit');
                }
            }

            function viewData(guid) {
                var route = "{{ route('employee-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        if (response.data.url_photo != null) {
                            $('.profile-user-edit').removeClass('hidden');
                            $('.user-profile-image').removeClass('hidden');
                            $('.div-inisial').addClass('hidden');
                            $('.user-profile-image').attr('src', response.data.url_photo);
                        } else {
                            let inisialName = inisial(response.data.name);
                            $('.profile-user-edit').addClass('hidden');
                            if (response.data.gender == "Laki-Laki") {
                                $('.user-profile-image').addClass('hidden');
                                $('.div-inisial').removeClass('hidden flex items-center justify-center rounded-full size-24 text-lg bg-pink-100 text-pink-500 dark:bg-pink-950').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                                $('#labelInisial').text(inisialName);
                            } else {
                                $('.user-profile-image').addClass('hidden');
                                $('.div-inisial').removeClass('hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-pink-100 text-pink-500 dark:bg-pink-950');
                                $('#labelInisial').text(inisialName);
                            }
                        }

                        $('#name_view').text(response.data.name);
                        $('#department_view').text(response.data.department.department_name);
                        $('#position_view').text(response.data.position.position_name);
                        $('#nik_view').text(response.data.nik ?? '-');

                        //STATUS
                        if (response.data.status_user.value3 == null && response.data.status_user.icon != null) {
                            $('#status_view').html('<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + response.data.status_user.icon + '"class="size-3 mr-1.5"></i>' + response.data.status_user.value1 + '</span>');
                        } else if (response.data.status_user.value3 == null && response.data.status_user.icon == null) {
                            $('#status_view').html('<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + response.data.status_user.value1 + '</span>');
                        } else if (response.data.status_user.value3 != null && response.data.status_user.icon != null) {
                            $('#status_view').html('<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + response.data.status_user.value3 + '; color:' + response.data.status_user.value2 + '"><i data-lucide="' + response.data.status_user.icon + '"class="size-3 mr-1.5"></i>' + response.data.status_user.value1 + '</span>');
                        } else if (response.data.status_user.value3 != null && response.data.status_user.icon == null) {
                            $('#status_view').html('<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + response.data.status_user.value3 + '; color:' + response.data.status_user.value2 + '">' + response.data.status_user.value1 + '</span>');
                        }

                        lucide.createIcons();

                        $('#office_view').text(response.data.office.office_name);
                        $('#phone_view').text(response.data.phone_number ?? '-');
                        $('#email_view').text(response.data.email ?? '-');

                        if (response.data.birth_date) {
                            const birthDate = new Date(response.data.birth_date);

                            //DATE
                            const options = {
                                year: 'numeric',
                                month: 'short',
                                day: 'numeric'
                            }
                            const formattedDate = birthDate.toLocaleDateString('id-ID', options);
                            $('#birth_date_view').text(formattedDate);

                        }

                        if (response.data.gender) {
                            $('#gender_view').text(response.data.gender);
                        }

                        if (response.data.religion) {
                            $('#religion_view').text(response.data.religion);
                        }

                        if (response.data.address) {
                            $('#is_address_view').text('TRUE');
                        } else {
                            $('#is_address_view').text('FALSE');
                        }

                        if (response.data.address) {
                            $('#address_view').text(response.data.address);
                        }

                        if (response.data.npwp) {
                            $('#npwp_view').text(response.data.npwp)
                        }

                        $('#role_view').text(response.data.role.name);
                        $('#type_view').text(response.data.status_type.value1);

                        if (response.data.division) {
                            $('#division_view').text(response.data.division.division_name);
                        }

                        if (response.data.account_number) {
                            $('#account_view').text(response.data.account_number);
                        }

                        if (response.data.bank_account) {
                            $('#bank_view').text(response.data.bank_account);
                        }

                        if (response.data.url_signature != null) {
                            document.getElementById('image-preview-view').src = response.data.url_signature;
                            $('#image-preview-view').removeClass('hidden');
                            $('#url_view').addClass('hidden');
                        } else {
                            $('#image-preview-view').addClass('hidden');
                            $('#url_view').removeClass('hidden');
                        }

                        if (response.data.url_document != null) {
                            $('#document_view').addClass('hidden');
                            const url = response.data.url_document;
                            const extension = url.split('.').pop().toLowerCase();
                            const fileName = url.split('/').pop();


                            if (extension == 'pdf') {
                                $('#file-icon-view').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                            } else if (extension == 'xlsx') {
                                $('#file-icon-view').addClass('ri-file-excel-2-line leading-none align-middle');
                            } else if (extension == 'doc' || extension == 'docx') {
                                $('#file-icon-view').addClass('ri-file-word-2-line leading-none align-middle');
                            }

                            $('#url_document_edit_prev_view').val(response.data.url_document);
                            $('#file-name-view').text(fileName);
                            $('#document-preview-wrapper-view').show();
                            $('#document-preview-link-view').attr('href', response.data.url_document);
                        } else {
                            $('#document-preview-wrapper-view').hide();
                            $('#document_view').removeClass('hidden');
                        }

                        hideShowCard('Employee Details', 'view');
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(guid) {

                if (failedDataEdit == null) {
                    var route = "{{ route('employee-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            if (response.data.url_photo != null) {
                                $('.profile-user').removeClass('hidden');
                                $('.user-profile-image-edit').attr('src', response.data.url_photo);
                                $('#image-prev-edit').val(response.data.url_photo);
                                $('.user-profile-image-edit').removeClass('hidden');
                                $('.div-inisial-edit').addClass('hidden');
                            } else {
                                let inisialName = inisial(response.data.name);
                                if (response.data.gender == "Laki-Laki") {
                                    $('.profile-user').removeClass('hidden');
                                    $('.user-profile-image-edit').addClass('hidden');
                                    $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                                    $('#labelInisialEdit').text(inisialName);
                                } else if (response.data.gender == "Perempuan") {
                                    $('.profile-user').removeClass('hidden');
                                    $('.user-profile-image-edit').addClass('hidden');
                                    $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-pink-100 text-pink-500 dark:bg-pink-500/20');
                                    $('#labelInisialEdit').text(inisialName);
                                }
                                else {
                                    $('.profile-user').removeClass('hidden');
                                    $('.user-profile-image-edit').addClass('hidden');
                                    $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-slate-100 text-slate-500 dark:bg-slate-500/20');
                                    $('#labelInisialEdit').text(inisialName);
                                }
                            }

                            if (response.data.url_signature != null) {
                                document.getElementById('image-preview-edit').src = response.data.url_signature;
                                $('#image-signature-prev-edit').val(response.data.url_signature);
                            }

                            if (response.data.url_document != null) {
                                const url = response.data.url_document;
                                const extension = url.split('.').pop().toLowerCase();
                                const fileName = url.split('/').pop();

                                if (extension == 'pdf') {
                                    $('#file-icon').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                                } else if (extension == 'xlsx') {
                                    $('#file-icon').addClass('ri-file-excel-2-line leading-none align-middle');
                                } else if (extension == 'doc' || extension == 'docx') {
                                    $('#file-icon').addClass('ri-file-word-2-line leading-none align-middle');
                                }

                                $('#url_document_edit_prev_edit').val(response.data.url_document);
                                $('#file-name').text(fileName);
                                $('#document-preview-wrapper-edit').show();
                                $('#document-preview-link-edit').attr('href', response.data.url_document);
                            } else {
                                $('#document-preview-wrapper-edit').hide();
                            }

                            renderChoices('office_guid_edit', 'Select Office', false, response.data.office_guid);

                            $('#nik_edit').val(response.data.nik);
                            $('#name_edit').val(response.data.name);
                            $('#guid_edit').val(response.data.guid);
                            $('#email_edit').val(response.data.email);
                            $('#phone_edit').val(response.data.phone_number);
                            $('#npwp_edit').val(response.data.npwp);
                            $('#guid').val(response.data.guid);

                            renderChoices('department_guid_edit', 'Select Department', false, response.data.department_guid);

                            renderChoices('position_guid_edit', 'Select Position', false, response.data.position_guid);

                            initialChoices('division_guid_edit', true, "{{ route('division-dropdown-data', ['guid' => 'GUID']) }}".replace('GUID', response.data.department_guid), 'Select division', response.data.division_guid, ['division_name', 'guid']);

                            renderChoices('role_guid_edit', 'Select Role', false, response.data.role_guid);

                            if (response.data.birth_date) {
                                let dateOfBirth = response.data.birth_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("birth_date_edit");
                                datePicker.value = dateOfBirth;

                                flatpickr(datePicker, {
                                    altInput: true,
                                    altFormat: "d M Y",
                                    dateFormat: "Y-m-d",
                                    defaultDate: dateOfBirth,
                                });
                            }
                            else{
                                const datePicker = document.getElementById("birth_date_edit");
                                flatpickr(datePicker, {
                                    altInput: true,
                                    altFormat: "d M Y",
                                    dateFormat: "Y-m-d",
                                });
                            }

                            //GENDER
                            renderChoices('gender_edit', 'Select Gender', false, response.data.gender);

                            //RELIGION
                            renderChoices('religion_edit', 'Select Religion', false, response.data.religion);

                            $('#bank_edit').val(response.data.bank_account);
                            $('#account_number_edit').val(response.data.account_number);

                            console.log(response.data.is_main_address);
                            renderChoices('is_main_address_edit', 'Select Main Address', false, response.data.is_main_address.toString());

                            $('#address_edit').val(response.data.address);

                            renderChoices('status_type_id_edit', 'Select Type', false, response.data.status_type_id);

                            if (response.data.status_user.value1 == 'Active') {
                                $('#status_edit').prop('checked', true);
                            } else {
                                $('#status_edit').prop('checked', false);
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