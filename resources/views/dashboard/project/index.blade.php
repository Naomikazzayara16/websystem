<x-app-layout>
    @section('title', 'Project')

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

        #projectProgress {
            padding-left: 0px;
            appearance: none;
            width: 100%;
            height: 6px;
            background: linear-gradient(to right, rgb(59 130 246) 0%, rgb(59 130 246) var(--value), #fff var(--value), #fff 100%);
            border-radius: 10px;
            outline: none;
        }

        #projectProgress::-webkit-slider-thumb {
            appearance: none;
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246);
            border-radius: 50%;
            cursor: pointer;
        }

        #projectProgress::-moz-range-thumb {
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246)e;
            border-radius: 50%;
            cursor: pointer;
        }

        #projectProgress::-ms-thumb {
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246);
            border-radius: 50%;
            cursor: pointer;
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
                                <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                    <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                        placeholder="Search" autocomplete="off">
                                    <i data-lucide="search"
                                        class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                </div>
                            </div>
                            <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                            <a href="{{ route('export.project.data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                            </a>
                            @php
                            $access = session('permission_access');
                            @endphp
                            @if ($access['project-project-list']['is_create'])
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
                                <ul id="tab-menu" class="hidden flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                                    <li class="group active">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="project" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="edit" class="inline-block mr-1 size-4"></i> <span class="align-middle">Project</span></a>
                                    </li>
                                    <li class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="member" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="user-2" class="inline-block mr-1 size-4"></i> <span class="align-middle">Member</span></a>
                                    </li>
                                    <li class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="platform" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="tablet-smartphone" class="inline-block mr-1 size-4"></i> <span class="align-middle">Platform</span></a>
                                    </li>
                                    <li class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="integration" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="arrow-left-right" class="inline-block mr-1 size-4"></i> <span class="align-middle">Integration</span></a>
                                    </li>
                                    <li class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="progress" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="signal" class="inline-block mr-1 size-4"></i> <span class="align-middle">Progress</span></a>
                                    </li>
                                </ul>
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
                                    <th style="width:10%">CLIENT</th>
                                    <th style="width:25%">PROJECT MANAGER</th>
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
                                <div class="xl:col-span-12">
                                   <h4>Mini Dashboard</h4>
                                </div>
                            </div>
                        </div>
                        <div id="div-add" class="hidden">
                            <form id="formAdd" class="flex flex-col h-full" action="{{ route('project-add-data') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                    <div class="xl:col-span-12">
                                        <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                            <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image">
                                            <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                <input id="profile-img-file-input" name="url_image" type="file" class="hidden profile-img-file-input">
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
                                            <label for="name" class="inline-block mb-2 text-base font-medium">Number <span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('project_number') }}" id="project_number" type="text" name="project_number" class="form-input mt-1 mb-1 {{ $errors->has('project_number') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            @error('project_number')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="leads_guid" class="inline-block mb-2 text-base font-medium">Leads</label>
                                            <select value="{{ old('leads_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_guid" id="leads_guid">
                                            </select>
                                            @error('leads_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12">
                                        <label for="email" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                        <input type="text" name="project_name" value="{{ old('project_name') }}" id="project_name" class="form-input mt-1 mb-1 {{ $errors->has('project_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                        @error('project_name')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="project_type" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('project_type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_type" id="project_type">
                                            </select>
                                            @error('project_type')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="project_category" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('project_category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_category" id="project_category">
                                            </select>
                                            @error('project_category')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="project_top" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('project_top') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_top" id="project_top">
                                            </select>
                                            @error('project_top')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="project_status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('project_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_status" id="project_status">
                                            </select>
                                            @error('project_status')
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
                                            <label for="commercial_guid" class="inline-block mb-2 text-base font-medium">Commercial<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('commercial_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="commercial_guid" id="commercial_guid">
                                            </select>
                                            @error('commercial_guid')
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
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="pm_guid" class="inline-block mb-2 text-base font-medium">Project Manager<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('pm_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pm_guid" id="pm_guid">
                                            </select>
                                            @error('pm_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                                            <input type="text" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                            @error('start_date')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date<span class="text-red-400">*</span></label>
                                            <input type="text" name="due_date" id="due_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                            @error('due_date')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6" hidden>
                                        <div>
                                            <label for="end_date" class="inline-block mb-2 text-base font-medium">End Date</label>
                                            <input type="text" name="end_date" id="end_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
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
                            <div class="tab-content">
                                <div class="block tab-pane" id="project">
                                    <form id="formEdit" class="flex flex-col h-full" action="{{ route('project-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12">
                                                <div class="mb-1 relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                                    <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image-edit">
                                                    <div class="div-inisial-edit hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="labelInisialEdit"></label></div>
                                                    <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                        <input id="profile-img-file-input-edit" name="url_image_edit" type="file" class="hidden profile-img-file-input">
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
                                                    <label for="name" class="inline-block mb-2 text-base font-medium">Number <span class="text-red-400 ">*</span></label>
                                                    <input value="{{ old('project_number_edit') }}" id="project_number_edit" type="text" name="project_number_edit" class="form-input mt-1 mb-1 {{ $errors->has('project_number_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input mt-1 mb-1 {{ $errors->has('guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    @error('project_number_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="leads_guid_edit" class="inline-block mb-2 text-base font-medium">Leads</label>
                                                    <select value="{{ old('leads_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_guid_edit" id="leads_guid_edit">
                                                    </select>
                                                    @error('leads_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <label for="email" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                <input type="text" name="project_name_edit" value="{{ old('project_name_edit') }}" id="project_name_edit" class="form-input mt-1 mb-1 {{ $errors->has('project_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                @error('project_name_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_type_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_type_edit" id="project_type_edit">
                                                    </select>
                                                    @error('project_type_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_category_edit" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_category_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_category_edit" id="project_category_edit">
                                                    </select>
                                                    @error('project_category_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_top" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_top_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_top_edit" id="project_top_edit">
                                                    </select>
                                                    @error('project_top_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_status_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_status_edit" id="project_status_edit">
                                                    </select>
                                                    @error('project_status_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('office_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid_edit" id="office_guid_edit">
                                                    </select>
                                                    @error('office_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="company_guid" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('company_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid_edit" id="company_guid_edit">
                                                    </select>
                                                    @error('company_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="client_guid" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('client_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid_edit" id="client_guid_edit">
                                                    </select>
                                                    @error('client_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="commercial_guid" class="inline-block mb-2 text-base font-medium">Commercial<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('commercial_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="commercial_guid_edit" id="commercial_guid_edit">
                                                    </select>
                                                    @error('commercial_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('pic_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid_edit" id="pic_guid_edit">
                                                    </select>
                                                    @error('pic_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="pm_guid" class="inline-block mb-2 text-base font-medium">Project Manager<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('pm_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pm_guid_edit" id="pm_guid_edit">
                                                    </select>
                                                    @error('pm_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                                                    <input type="text" name="start_date_edit" id="start_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                    @error('start_date_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date<span class="text-red-400">*</span></label>
                                                    <input type="text" name="due_date_edit" id="due_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                    @error('due_date_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="progress" class="inline-block mb-2 text-base font-medium">Progress</label>
                                                    <div class="text-sm font-medium text-custom-500 dark:text-custom-300">
                                                        <input type="range" id="projectProgress" min="0" max="100" class="form-input border-slate-100 dark:border-zink-500 focus:outline-none focus:border-orange-300 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200 w-full">
                                                        <small id="progressValue" class="text-muted"></small><span class="text-muted">%</span>
                                                        <input id="progress" type="hidden" name="progress" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Number">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                                                    <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_edit" name="description_edit" rows="3"></textarea>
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
                                <div class="hidden tab-pane" id="member">
                                    <div class="flex justify-end mb-2">
                                        <button id="btnAddDataMember" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100" ><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                    </div>
                                    <div id="tabel-member">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12">
                                                <table id="member_tables" class="table-data w-full display hover group">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th style="width: 50px;">NO</th>
                                                            <th>PROJECT</th>
                                                            <th>PROJECT JOB</th>
                                                            <th>PIC</th>
                                                            <th>MAIN MEMBER</th>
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
                                    <div id="add-member">
                                       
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
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">PM</label>
                                <select value="{{ old('pm_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="pm_filter" id="pm_filter">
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
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        let isOpen = false;

        $(document).ready(function() {
            var elementProjectType = document.getElementById('project_type');
            var elementProjectCategory = document.getElementById('project_category');
            var elementProjectTop = document.getElementById('project_top');
            var elementProjectStatus = document.getElementById('project_status');
            var elementPic = document.getElementById('pic_guid');
            var elementPm = document.getElementById('pm_guid');
            var elementCompany = document.getElementById('company_guid');
            var elementClient = document.getElementById('client_guid');
            var elementOffice = document.getElementById('office_guid');
            var elementCommercial = document.getElementById('commercial_guid');
            var elementLeads = document.getElementById('leads_guid');
            var elementProjectTypeEdit = document.getElementById('project_type_edit');
            var elementProjectCategoryEdit = document.getElementById('project_category_edit');
            var elementProjectTopEdit = document.getElementById('project_top_edit');
            var elementProjectStatusEdit = document.getElementById('project_status_edit');
            var elementPicEdit = document.getElementById('pic_guid_edit');
            var elementPmEdit = document.getElementById('pm_guid_edit');
            var elementCompanyEdit = document.getElementById('company_guid_edit');
            var elementClientEdit = document.getElementById('client_guid_edit');
            var elementOfficeEdit = document.getElementById('office_guid_edit');
            var elementCommercialEdit = document.getElementById('commercial_guid_edit');
            var elementLeadsEdit = document.getElementById('leads_guid_edit');
            var elementProjectTypeFilter = document.getElementById('project_type_filter');
            var elementProjectCategoryFilter = document.getElementById('project_category_filter');
            var elementProjectStatusFilter = document.getElementById('project_status_filter');
            var elementPmFilter = document.getElementById('pm_guid_filter');
            var elementClientFilter = document.getElementById('client_guid_filter');
            var elementOfficeFilter = document.getElementById('office_guid_filter');
            
            const leads = $('#leads_guid');
            const project_type = $('#project_type');
            const project_category = $('#project_category');
            const project_status = $('#project_status');
            const project_top = $('#project_top');
            const pic = $('#pic_guid');
            const pm = $('#pm_guid');
            const commercial = $('#commercial_guid');
            const company = $('#company_guid');
            const client = $('#client_guid');
            const office = $('#office_guid');
            const leads_edit = $('#leads_guid_edit');
            const project_type_edit = $('#project_type_edit');
            const project_category_edit = $('#project_category_edit');
            const project_status_edit = $('#project_status_edit');
            const project_top_edit = $('#project_top_edit');
            const pic_edit = $('#pic_guid_edit');
            const pm_edit = $('#pm_guid_edit');
            const commercial_edit = $('#commercial_guid_edit');
            const company_edit = $('#company_guid_edit');
            const client_edit = $('#client_guid_edit');
            const office_edit = $('#office_guid_edit');
            const project_type_filter = $('#type_filter');
            const project_category_filter = $('#category_filter');
            const project_status_filter= $('#status_filter');
            const pm_filter = $('#pm_filter');
            const client_filter = $('#client_filter');
            const office_filter = $('#office_filter');
            
            var leadsType = null;
            var leadsCategory = null;
            var leadsTop = null;
            var officeSelected = null;
            var companySelected = null;
            var clientSelected = null;
            var picSelected = null;
            var commercialSelected = null;
            var pmSelected = null;
            var projectTypeEdit = null;
            var projectCategoryEdit = null;
            var projectTopEdit = null;
            var officeSelectedEdit = null;
            var companySelectedEdit = null;
            var clientSelectedEdit = null;
            var picSelectedEdit = null;
            var commercialSelectedEdit = null;
            var pmSelectedEdit = null;
            var projectTypeFilter = null;
            var projectStatusFilter = null;
            var projectCategoryFilter = null;
            var officeSelectedFilter = null;
            var clientSelectedFilter = null;
            var pmSelectedFilter = null;
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            const urlParams = new URLSearchParams(window.location.search);

            failedInsert();
            initialDataTable(false);

            //PROGRESS
            const slider = document.getElementById('projectProgress');

            function updateSliderBackground(valueData = null) {
                const value = (slider.value - slider.min) / (slider.max - slider.min) * 100;
                slider.style.setProperty('--value', `${value}%`);
            }

            slider.addEventListener('input', updateSliderBackground);

            updateSliderBackground();

            function updateProgressValue(progressValue = null) {
                progressValue = parseFloat($('#projectProgress').val()).toFixed(2);
                $('#progress').val(progressValue);
                $('#progressValue').text(progressValue).css('color', 'rgb(59, 130, 246)');
            }


            $('#projectProgress').on('input', function() {
                updateProgressValue();
            });
            //END

            //ACTION BY BUTTON DATATABLE
            $("#basic_tables").on("click", ".edit-data", function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                editData(guid);
            });

            $("#basic_tables").on("click", ".delete-data", function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                var route = "{{ route('project-delete-data', ['guid' => '__GUID__']) }}";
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
                                window.location.href = "{{ route('project-view-data') }}";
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

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                var route = "{{ route('project-delete-data', ['guid' => '__GUID__']) }}";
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
                                window.location.href = "{{ route('project-view-data') }}";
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

                $('#tab-menu').addClass('hidden');
                $('#header').removeClass('hidden');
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

            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                officeSelectedFilter = null;
                clientSelectedFilter = null;
                pmSelectedFilter = null;
                projectTypeFilter = null;
                categorySelectedFilter = null;
                statuSelectedFilter = null;
                listOffice("filter");
                listClient("filter");
                listPICPM("filter");
                listProjectType("filter");
                listProjectCategory("filter");
                listProjectStatus("filter");
            });

            $(document).on('click', '#apply-filter', function(e) {
               if (($('#office_filter').val() != '') || ($('#client_filter').val() != '') || ($('#pm_filter').val() != '') || ($('#status_filter').val() != '') || ($('#type_filter').val() != '') || ($('#category_filter').val() != '')) {

                    officeSelectedFilter = office_filter.val();
                    clientSelectedFilter = client_filter.val();
                    pmSelectedFilter = pm_filter.val();
                    projectStatusFilter = project_status_filter.val();
                    projectTypeFilter = project_type_filter.val();
                    projectCategoryFilter = project_category_filter.val();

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

            //FOR ACTION INPUT SEARCH
            $('#customSearch').on('change', function() {
                initialDataTable(true);
            });
            //END

            //CREATE MEMBER
            // $('#btnAddDataMember').on('click', function(e) {
            //     e.preventDefault();

            //     $('#add-member').removeClass('hidden');
            //     $('#tabel-member').addClass('hidden');
            // });
            //END

            //RENDER IMAGE
            document.getElementById('profile-img-file-input').addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.querySelector('.user-profile-image').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });

            document.getElementById('profile-img-file-input-edit').addEventListener('change', function(event) {
                $('.user-profile-image-edit').removeClass('hidden');
                $('.div-inisial-edit').addClass('hidden');
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.querySelector('.user-profile-image-edit').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
            //END
            
            leads.on('change', function() {
                const guid = leads.val();

                var route = "{{ route('leads-detail-data', ['guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', guid);

                if (guid) {
                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {

                            $('#project_name').val(response.data.leads_name);
                            $('#leads_number').val(response.data.leads_number);
                            $('#guid').val(response.data.guid);

                            officeSelected = response.data.office_guid;
                            companySelected = response.data.company_guid;
                            clientSelected = response.data.client_guid;
                            picSelected = response.data.pic_guid;
                            leadsType = response.data.type_leads_id;
                            leadsTop = response.data.top_leads_id;
                            leadsCategory = response.data.category_leads_id;

                            listProjectType();
                            listProjectCategory();
                            listProjectTop();
                            listProjectStatus();
                            listOffice();
                            listCompany();
                            listClient(companySelected);
                            listPICPM("add");

                            $('#description').val(response.data.description);
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                } else {
                    $('#project_name').val('');
                    $('#leads_number').val('');
                    $('#guid').val('');

                    officeSelected = null;
                    companySelected = null;
                    clientSelected = null;
                    picSelected = null;
                    leadsType = null;
                    leadsTop = null;
                    leadsCategory = null;

                    $('#description').val('');

                    listProjectType();
                    listProjectCategory();
                    listProjectTop();
                    listProjectStatus();
                    listOffice();
                    listCompany();
                    listClient(null);
                    listPICPM("add");
                }
            });

            //FUNCTION
            function initialDataTable(isFilter) {

                let listFilter = [];

                if ($('#office_filter').val()) listFilter.push($('#office_filter option:selected').text());
                if ($('#client_filter').val()) listFilter.push($('#client_filter option:selected').text());
                if ($('#pm_filter').val()) listFilter.push($('#pm_filter option:selected').text());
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
                        "url": "{{ route('project-datatable-data') }}",
                        "type": "GET",
                        "data": function(d) {
                            return $.extend({}, d, {
                                search: $('#customSearch').val(),
                                draw: d.draw,
                                start: d.start,
                                length: d.length,
                                pm: $('#pm_filter').val(),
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
                                let progress = Math.round(parseFloat(data['progress']) * 100);
                                let label = progress + '%';

                                html += '<div class="grow">';
                                html += '<h6>' + data['project_name'] + '</h6>';
                                html += '<p class="text-slate-500 dark:text-zink-200">' + data['project_number'] + '</p>';
                                html += '<div class="flex space-x-2 mt-2">';
                                
                                html += (!data['project_status']['value3'] && data['project_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['project_status']['icon'] + '" class="size-3 mr-1.5"></i>' + data['project_status']['value1'] + '</span>' : (!data['project_status']['value3'] && !data['project_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['project_status']['value1'] + '</span>' : (data['project_status']['value3'] && data['project_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent inline-flex items-center status" style="background-color:' + data['project_status']['value3'] + '; color:' + data['project_status']['value2'] + '"><i data-lucide="' + data['project_status']['icon'] + '" class="size-3 mr-1.5"></i>' + data['project_status']['value1'] + '</span>' : (data['project_status']['value3'] && !data['project_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent inline-flex items-center status" style="background-color:' + data['project_status']['value3'] + '; color:' + data['project_status']['value2'] + '">' + data['project_status']['value1'] + '</span>' : '-';
                               

                                html += `<span class="px-2.5 py-0.5 inline-block text-xs font-medium rounded border border-transparent ${
                                    progress <= 25 ? 'bg-red-100 text-red-500 dark:bg-red-500/20' :
                                    progress <= 50 ? 'bg-orange-100 text-orange-500 dark:bg-orange-500/20' :
                                    progress <= 75 ? 'bg-yellow-100 text-yellow-500 dark:bg-yellow-500/20' :
                                    progress < 100  ? 'bg-blue-100 text-blue-500 dark:bg-blue-500/20' :
                                                    'bg-green-100 text-green-500 dark:bg-green-500/20'
                                }">${label}</span>`;

                                html += '</div>';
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
                                let html = '';

                                html += '<div class="grow">'
                                html += '<p>' + (data['project_pm'] != null ? data['project_pm']['name'] : "-") + '</p>'
                                html += '<p class="text-slate-400 dark:text-slate-200">' + (data['project_pm']['position'] != null ? data['project_pm']['position']['position_name'] : '-') + '</p>';
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';
                                    html += `<div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                if(access['user']['is_read']){
                                    html += `<li>
                                               <a href="{{ route('project-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                </a>
                                         </li>`;
                                }


                                if(access['user']['is_update']){
                                    html += `<li>
                                            <a href="{{ route('project-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                                }

                                if(access['user']['is_delete']){
                                    html += `<li>
                                            <a href="{{ route('project-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                            </a>
                                        </li>`;
                                }
                                            
                                html += `</ul>
                                        </div>
                                    </div>`;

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

            function initialDataTableMember() {

                var route = "{{ route('project-list.member.get.data', ['project_guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', $('#guid').val());


                $('#member_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: false,
                    paging: true,
                    length: false,
                    order: [],
                    autoWidth: false,
                    ajax: {
                        "url": route,
                        "type": "GET"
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
                                return data['project']['project_name'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_job']['value1'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_member'] != null ? data['project_member']['name'] : '-';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['is_main_member'] ? 'TRUE' : 'FALSE';
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['project-project-list']['is_read'] == true) {
                                    html += '<a href="' + window.location.href + '?view=' + data['project_job_id'] + '&guid=' + data['pic_guid'] + '" target="_blank" data-id="' + data['project_job_id'] + '"data-guid="' + data['pic_guid'] + '"class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }

                                if (access['project-project-list']['is_update'] == true) {
                                    html += '<a href="' + window.location.href + '?edit=' + data['project_job_id'] + '&guid=' + data['pic_guid'] + '" target="_blank" data-id="' + data['project_job_id'] + '"data-guid="' + data['pic_guid'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="inline-block size-3"></i> </a>';
                                }

                                if (access['project-project-list']['is_delete'] == true) {
                                    html += '<a href="' + window.location.href + '?delete=' + data['project_job_id'] + '&guid=' + data['pic_guid'] + '" target="_blank" data-id="' + data['project_job_id'] + '"data-guid="' + data['pic_guid'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-red-100 text-red-500 hover:text-red-200 hover:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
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
                        $('#member_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                    },
                    displayLength: 10,
                    lengthChange: false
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
                listLeads("add");
                listProjectType("add");
                listProjectCategory("add");
                listProjectTop("add");
                listProjectStatus("add");
                listOffice("add");
                listCompany("add");
                listClient("add");
                listPICPM("add");

                $('#tab-menu').addClass('hidden');
                $('#header').removeClass('hidden');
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

            function listPICPM(tipe) {
                pic.empty();
                pic_edit.empty();
                pm.empty();
                pm_edit.empty();
                pm_filter.empty();
                commercial.empty();
                commercial_edit.empty();

                $.ajax({
                    url: "{{ route('employee-dropdown-data') }}",
                    method: 'GET',
                    success: function(response) {
                        commercial.append(new Option('', undefined, false, false));
                        pm_filter.append(new Option('', undefined, false, false));
                        response.data.forEach(function(user) {
                            const option = new Option(user.name, user.guid, false, false);
                            const option2 = new Option(user.name, user.guid, false, false);
                            const option3 = new Option(user.name, user.guid, false, false);
                            if (tipe === "add") {
                                pic.append(option);
                                pm.append(option2);
                                commercial.append(option3);
                            }
                            else if (tipe === "edit") {
                                pic_edit.append(option);
                                pm_edit.append(option2);
                                commercial_edit.append(option3);
                            }
                            else{
                                pm_filter.append(option);
                            }
                        });

                        if (tipe == "add") {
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

                            if (picSelected) {
                                const choicesInstance = pic.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(picSelected.toString());
                                }
                            }

                            const $element2 = $(elementPm);
                            const choicesInstance2 = $element2.data('choices');
                            if (choicesInstance2) {
                                choicesInstance2.destroy();
                            }

                            const newChoicesInstance2 = new Choices(pm[0], {
                                placeholderValue: 'Select PM',
                                searchEnabled: true,
                            });
                            pm.data('choices', newChoicesInstance2);

                            if (pmSelected) {
                                const choicesInstance = pm.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(pmSelected.toString());
                                }
                            }

                            const $element3 = $(elementCommercial);
                            const choicesInstance3 = $element3.data('choices');
                            if (choicesInstance3) {
                                choicesInstance3.destroy();
                            }

                            const newChoicesInstance3 = new Choices(commercial[0], {
                                placeholderValue: 'Select Commercial',
                                searchEnabled: true
                            });
                            commercial.data('choices', newChoicesInstance3);

                            if (commercialSelected) {
                                const choicesInstance = commercial.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(commercialSelected.toString());
                                }
                            }
                        }
                        else if (tipe == "edit") {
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

                            const $element2 = $(elementPmEdit);
                            const choicesInstance2 = $element2.data('choices');
                            if (choicesInstance2) {
                                choicesInstance2.destroy();
                            }

                            const newChoicesInstance2 = new Choices(pm_edit[0], {
                                placeholderValue: 'Select PM',
                                searchEnabled: true,
                            });
                            pm_edit.data('choices', newChoicesInstance2);

                            if (pmSelectedEdit) {
                                const choicesInstance = pm_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(pmSelectedEdit.toString());
                                }
                            }

                            const $element3 = $(elementCommercialEdit);
                            const choicesInstance3 = $element3.data('choices');
                            if (choicesInstance3) {
                                choicesInstance3.destroy();
                            }

                            const newChoicesInstance3 = new Choices(commercial_edit[0], {
                                placeholderValue: 'Select Commercial',
                                searchEnabled: true
                            });
                            commercial_edit.data('choices', newChoicesInstance3);

                            if (commercialSelectedEdit) {
                                const choicesInstance = commercial_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(commercialSelectedEdit.toString());
                                }
                            }
                        }
                        else {
                            const $element2 = $(elementPmFilter);
                            const choicesInstance2 = $element2.data('choices');
                            if (choicesInstance2) {
                                choicesInstance2.destroy();
                            }

                            const newChoicesInstance2 = new Choices(pm_filter[0], {
                                placeholderValue: 'Select PM',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            pm_filter.data('choices', newChoicesInstance2);

                            if (pmSelectedFilter) {
                                const choicesInstance = pm_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(pmSelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProjectType(type) {
                project_type.empty();
                project_type_edit.empty();
                project_type_filter.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '5']) }}",
                    method: 'GET',
                    success: function(response) {
                        project_type_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            
                            if(type == "add"){
                                project_type.append(option);
                            }else if(type == "edit"){
                                project_type_edit.append(option);
                            }else {
                                project_type_filter.append(option);
                            }
                        });

                        if(type == "add"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectType);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_type.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_type[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project Type'
                            });

                            project_type.data('choices', newChoicesInstance);

                            if (leadsType) {
                                const choicesInstance = project_type.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(leadsType.toString());
                                }
                            }
                        }
                        else if(type == "edit"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectTypeEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_type_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_type_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project Type'
                            });

                            project_type_edit.data('choices', newChoicesInstance);

                            if (projectTypeEdit) {
                                const choicesInstance = project_type_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(projectTypeEdit.toString());
                                }
                            }
                        }
                        else{
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectTypeFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_type_filter.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_type_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project Type',
                                removeItemButton:true
                            });

                            project_type_filter.data('choices', newChoicesInstance);

                            if (projectTypeFilter) {
                                const choicesInstance = project_type_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(projectTypeFilter.toString());
                                }
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProjectCategory(type) {
                project_category.empty();
                project_category_edit.empty();
                project_category_filter.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '8']) }}",
                    method: 'GET',
                    success: function(response) {
                        project_category_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            
                            if(type == "add"){
                                project_category.append(option);
                            } else if(type == "edit"){
                                project_category_edit.append(option);
                            } else{
                                project_category_filter.append(option);
                            }
                        });

                        if(type == "add"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectCategory);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_category.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_category[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project category'
                            });

                            project_category.data('choices', newChoicesInstance);

                            if (leadsCategory) {
                                const choicesInstance = project_category.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(leadsCategory.toString());
                                }
                            }
                        }  
                        else if(type == "edit"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectCategoryEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_category_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_category_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project category'
                            });

                            project_category_edit.data('choices', newChoicesInstance);

                            if (projectCategoryEdit) {
                                const choicesInstance = project_category_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(projectCategoryEdit.toString());
                                }
                            }
                        }
                        else {
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectCategoryFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_category_filter.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_category_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project category',
                                removeItemButton: true
                            });

                            project_category_filter.data('choices', newChoicesInstance);

                            if (projectCategoryFilter) {
                                const choicesInstance = project_category.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(projectCategoryFilter.toString());
                                }
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProjectTop(type) {
                project_top.empty();
                project_top_edit.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '6']) }}",
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            
                            if(type == "add"){
                                project_top.append(option);
                            }
                            else if(type == "edit"){
                                project_top_edit.append(option);
                            }
                        });

                        
                        if(type == "add"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectTop);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_top.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_top[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project TOP'
                            });

                            project_top.data('choices', newChoicesInstance);

                            if (leadsTop) {
                                const choicesInstance = project_top.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(leadsTop.toString());
                                }
                            }
                        }
                        else if(type == "edit"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectTopEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_top_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_top_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project TOP'
                            });

                            project_top_edit.data('choices', newChoicesInstance);

                            if (projectTopEdit) {
                                const choicesInstance = project_top_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(projectTopEdit.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeads(type) {
                leads.empty();
                leads_edit.empty();

                $.ajax({
                    url: "{{ route('leads-dropdown-data') }}",
                    method: 'GET',
                    success: function(response) {

                        if (response.data.length >= 0) {
                            leads.append(new Option('- No Selected -', '', false, false));
                            response.data.forEach(function(item) {
                                const option = new Option(item.leads_name, item.guid, false, false);
                                
                                if(type == "add"){
                                    leads.append(option);
                                }
                                else if(type == "edit"){
                                    leads_edit.append(option);
                                }
                            });
                        }

                        if(type == "add"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeads);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads',
                                shouldSort: false,
                                shouldSortItems: false
                            });
                            leads.data('choices', newChoicesInstance);

                            if (failedData['leads_guid']) {
                                const choicesInstance = leads.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['leads_guid'].toString());
                                }
                            }
                        }
                        else if(type == "edit"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads',
                                shouldSort: false,
                                shouldSortItems: false
                            });
                            leads_edit.data('choices', newChoicesInstance);
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProjectStatus(type) {
                project_status.empty();
                project_status_edit.empty();
                project_status_filter.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '4']) }}",
                    method: 'GET',
                    success: function(response) {
                         project_status_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            
                            if(type == "add"){
                                project_status.append(option);
                            }
                            else if(type == "edit"){
                                project_status_edit.append(option);
                            }
                            else{
                                project_status_filter.append(option);
                            }
                        });

                        if(type == "add"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectStatus);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_status.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_status[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project Status'
                            });
                            project_status.data('choices', newChoicesInstance);

                            if (failedData['project_status']) {
                                const choicesInstance = project_status.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['project_status'].toString());
                                }
                            }
                        }
                        else if(type == "edit"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectStatusEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_status_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_status_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project Status'
                            });
                            project_status_edit.data('choices', newChoicesInstance);

                            if (elementProjectStatusEdit) {
                                const choicesInstance = project_status_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(projectStatusEdit.toString());
                                }
                            }
                        }
                        else{
                            // Inisialisasi ulang Choices
                            const $element = $(elementProjectStatusFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                project_status_filter.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(project_status_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Project Status',
                                removeItemButton: true
                            });
                            project_status_filter.data('choices', newChoicesInstance);

                            if (projectStatusFilter) {
                                const choicesInstance = project_status_filter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(projectStatusFilter.toString());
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
                                
                                if(type == "add"){
                                    company.append(option);
                                }
                                else if(type == "edit"){
                                    company_edit.append(option);
                                }
                            });
                        }

                        if(type == "add"){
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

                            if (companySelected) {
                                const choicesInstance = company.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(companySelected.toString());
                                }
                            }
                        }
                        else if(type == "edit"){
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
                client.empty();
                client_edit.empty();
                client_filter.empty();

                $.ajax({
                    url: "{{ route('client-dropdown-data') }}",
                    method: 'GET',
                    success: function(response) {
                        client_filter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.client_name + ' (' + item.company.company_name + ')', item.guid, false, false);
                            
                            if(type == "add"){
                                client.append(option);
                            }
                            else if(type == "edit"){
                                client_edit.append(option);
                            }
                            else{
                                client_filter.append(option);
                            }
                        });

                        if(type == "add"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementClient);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(client[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Client'
                            });

                            client.data('choices', newChoicesInstance);

                            if (clientSelected) {
                                const choicesInstance = client.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(clientSelected.toString());
                                }
                            }
                        }
                        else if(type == "edit"){
                            // Inisialisasi ulang Choices
                            const $element = $(elementClientEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(client_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Client'
                            });

                            client_edit.data('choices', newChoicesInstance);

                            if (clientSelectedEdit) {
                                const choicesInstance = client_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(clientSelectedEdit.toString());
                                }
                            }
                        }
                        else{
                            // Inisialisasi ulang Choices
                            const $element = $(elementClientFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(client_filter[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Client',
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
                            
                            if(type == "add"){
                                office.append(option);
                            }
                            else if(type == "edit"){
                                office_edit.append(option);
                            }
                            else{
                                office_filter.append(option);
                            }
                        });

                        if(type == "add"){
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

                            if (officeSelected) {
                                const choicesInstance = office.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(officeSelected.toString());
                                }
                            }
                        }
                        else if(type == "edit"){
                            // Inisialisasi ulang Choices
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
                        }
                        else{
                            // Inisialisasi ulang Choices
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

            function openModal() {
                listOffice("filter");
                listClient("filter");
                listPICPM("filter");
                listProjectType("filter");
                listProjectCategory("filter");
                listProjectStatus("filter");
                toggleElementState('filterModal', true, 0);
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

            function inisial(name) {
                let namaPanjang = name.trim().split(/\s+/);
                var inisial = "";

                for (i = 0; i < Math.min(2, namaPanjang.length); i++) {
                    inisial += namaPanjang[i][0].toUpperCase();
                }

                return inisial;
            }

             function editData(guid) {
                if (failedDataEdit == null) {
                    var route = "{{ route('project-detail-data', ['guid' => '__GUID__']) }}";
                    route = route.replace('__GUID__', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            if (response.data.url_image != null) {
                                $('.profile-user').removeClass('hidden');
                                $('.user-profile-image-edit').attr('src', response.data.url_image);
                                $('#image-prev-edit').val(response.data.url_image);
                                $('.user-profile-image-edit').removeClass('hidden');
                                $('.div-inisial-edit').addClass('hidden');
                            } else {
                                let inisialName = inisial(response.data.project_name);
                                    $('.profile-user').removeClass('hidden');
                                    $('.user-profile-image-edit').addClass('hidden');
                                    $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                                    $('#labelInisialEdit').text(inisialName);
                            }

                            $('#project_name_edit').val(response.data.project_name);
                            $('#projectProgress').val(response.data.progress);
                            $('#project').val(response.data.progress);
                            $('#progressValue').text(response.data.progress);
                            $('#project_number_edit').val(response.data.project_number);
                            projectNumber = response.data.project_number;
                            $('#guid').val(response.data.guid);

                            officeSelectedEdit = response.data.office_guid;
                            companySelectedEdit = response.data.company_guid;
                            clientSelectedEdit = response.data.client_guid;
                            picSelectedEdit = response.data.pic_guid;
                            pmSelectedEdit = response.data.pm_guid;
                            commercialSelectedEdit = response.data.commercial_guid;
                            projectTypeEdit = response.data.type_project_id;
                            projectTopEdit = response.data.top_project_id;
                            projectCategoryEdit = response.data.category_project_id;
                            projectStatusEdit = response.data.status_project_id;
                            leadsSelectedEdit = response.data.leads_guid;
                            listLeads("edit");
                            listProjectType("edit");
                            listProjectCategory("edit");
                            listProjectTop("edit");
                            listProjectStatus("edit");
                            listOffice("edit");
                            listCompany("edit");
                            listClient("edit");
                            listPICPM("edit");


                            if (response.data.start_date) {
                                let date = response.data.start_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("start_date_edit");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

                            if (response.data.due_date) {
                                let date = response.data.due_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("due_date_edit");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

                            initialDataTableMember();

                             //PENGATURAN CONTENT CARD
                            $('#header').addClass('hidden');
                            $('#tab-menu').removeClass('hidden');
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
                    $('#project_number').val(failedData['project_number']);
                    $('#project_name').val(failedData['project_name']);
                    $('#description').val(failedData['description']);
                    leadsCategory = failedData['project_category'];
                    leadsTop = failedData['project_top'];
                    leadsType = failedData['project_type'];
                    picSelected = failedData['pic_guid'];
                    clientSelected = failedData['client_guid'];
                    companySelected = failedData['company_guid'];
                    officeSelected = failedData['office_guid'];
                    pmSelected = failedData['pm_guid'];
                    commercialSelected = failedData['commercial_guid'];

                    if (failedData['start_date']) {
                        let date = failedData['start_date'];

                        // Tentukan elemen input date
                        const datePicker = document.getElementById("start_date");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

                    if (failedData['due_date']) {
                        let date = failedData['due_date'];

                        // Tentukan elemen input date
                        const datePicker = document.getElementById("due_date");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

                    openDrawerAdd();
                }
            }

        });
    </script>
    @endpush
</x-app-layout>