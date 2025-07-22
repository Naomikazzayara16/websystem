<x-app-layout>
    @section('title', 'Leads Details')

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

        .btn {
            cursor: pointer;
        }

        .wrap-div {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            max-width: 100%;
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
                                    <h6>{{ $data->leads_name }}</h6>
                                    <p class="text-slate-500 dark:text-zink-200">{{ $data->leads_number }}</p>
                                </div>
                                <button id="button-edit" type="button" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i data-lucide="file-edit" class="inline-block size-4 mr-1"></i><span class="align-middle">Edit</span></button>
                                <a id="button-cancel-edit" href="{{ route('project-view-page', ['guid' => $data->guid]) }}" class="hidden flex items-center justify-center text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50"><span class="d-none d-sm-inline-block">Cancel</span></a>
                                <button id="button-save" type="click" class="hidden flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    <div id="loadingUpdate" class="hidden">
                                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </div>
                                    <div id="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="save" class="lucide lucide-save inline-block mr-1 size-4">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                            <polyline points="7 3 7 8 15 8"></polyline>
                                        </svg>
                                    </div>
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-lg w-full overflow-auto">
                        <div class="card-body rounded-lg w-full overflow-hidden">
                            <form id="formEdit" action="" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                                    <div class="xl:col-span-6">
                                        <input value="{{ $data->guid }}" id="guid" type="hidden" name="guid" class="form-input mt-1 mb-1 {{ $errors->has('guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                        <div id="LeadsStatusJob">
                                            <table class="w-full whitespace-normal break-words">
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Category</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-dropdown-category" class="relative dropdown">
                                                                <button type="button" class="py-1 text-xs relative px-1.5 text-white dropdown-toggle btn bg-orange-500 border-orange-500 hover:text-white hover:bg-orange-600 hover:border-orange-600 focus:text-white focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 active:text-white active:bg-orange-600 active:border-orange-600 active:ring active:ring-orange-100 dark:ring-orange-400/20" id="type" data-bs-toggle="type">{{ $data->category->value1 }} <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>
                                                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="category">
                                                                    @foreach($categories as $item)
                                                                    <li class="px-2 py-1 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                                                        <button type="button" name="category" value="{{ $item->id }}" class="leads_category w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                                            {{ $item->value1 }}
                                                                        </button>
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            <select value="{{ old('leads_category') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_category" id="leads_category">
                                                                @foreach($categories as $item)
                                                                <option value="{{ $item->id }}" {{ $data->category_leads_id == $item->id ? 'selected' : ''}}>{{ $item->value1 }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-dropdown-status" class="relative dropdown">
                                                                <button type="button" class="py-1 text-xs relative px-1.5 text-white dropdown-toggle btn bg-yellow-500 border-yellow-500 hover:text-white hover:bg-yellow-600 hover:border-yellow-600 focus:text-white focus:bg-yellow-600 focus:border-yellow-600 focus:ring focus:ring-yellow-100 active:text-white active:bg-yellow-600 active:border-yellow-600 active:ring active:ring-yellow-100 dark:ring-yellow-400/20" id="dropdownMenuForm" data-bs-toggle="dropdown">{{ $data->status->value1 }} <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>
                                                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdownMenuForm">
                                                                    @foreach($status as $item)
                                                                    <li class="px-2 py-1 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                                                        <button type="button" name="status" value="{{ $item->id }}" class="leads_status w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                                            {{ $item->value1 }}
                                                                        </button>
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            <select value="{{ old('leads_status') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_status" id="leads_status">
                                                                @foreach($status as $item)
                                                                <option value="{{ $item->id }}" {{ $data->status_leads_id == $item->id ? 'selected' : ''}}>{{ $item->value1 }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div id="LeadsPIC">
                                            <table class="w-full whitespace-normal break-words">
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr class="bg-slate-100 dark:bg-zink-600">
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">PIC</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500"> </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td id="column-pic" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-pic">{{ $data->pic->name }}</div>
                                                            <select value="{{ old('pic_guid') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                                                @foreach($users as $item)
                                                                <option value="{{ $item->guid }}" {{ $data->pic_guid == $item->guid ? 'selected' : '' }}>{{ $item->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td id="div-detail-pic" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div>
                                                                <a href="#" class="items-center gap-2">
                                                                    <a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">{{ $data->pic->phone_number }}</a><br>
                                                                    <a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">{{ $data->pic->email }}</a>
                                                                </a>
                                                            </div>
                                                            <div id="div-input-detail-pic" class="hidden">
                                                                <input type="text" name="phone_pic" value="{{ $data->pic->phone_number }}" id="phone_pic" class="form-input mb-1 {{ $errors->has('phone_pic') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone">
                                                                <input type="email" name="email_pic" value="{{ $data->pic->email }}" id="email_pic" class="form-input mb-1 {{ $errors->has('email_pic') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div id="LeadsDate">
                                            <table class="w-full whitespace-normal break-words">

                                                <!-- KICK OFF-->
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Start Date</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">End Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-start-date">
                                                                {{ \Carbon\Carbon::parse($data->start_date)->format('d M Y') }}
                                                            </div>
                                                            <div id="div-input-start-date" class="hidden">
                                                                <input type="text" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                            </div>
                                                        </td>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-end-date">
                                                                {{ $data->end_date != null ? \Carbon\Carbon::parse($data->end_date)->format('d M Y') : '-' }}
                                                            </div>
                                                            <div id="div-input-end-date" class="hidden">
                                                                <input type="text" name="end_date" id="end_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Price</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500"></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td colspan="2" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-price">
                                                                Rp {{ number_format($data->price, 0, ',', '.') }}
                                                            </div>
                                                            <div id="div-input-price" class="hidden">
                                                                <input type="text" name="price" id="price" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20">
                        <div class="card-body rounded-lg">
                            <div class="flex justify-center items-center gap-3">
                                <ul id="tab-menu" class="flex flex-wrap w-full text-sm font-medium text-center dark:border-zink-500 nav-tabs">
                                    <li id="tab-activities" class="group {{  session('section') == 'activity' ? 'active' : ''}}">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="activity_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Activity</a>
                                    </li>
                                    <li id="tab-document" class="group {{  session('section') == 'document' ? 'active' : ''}}">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="document_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Document</a>
                                    </li>
                                    <li id="tab-notes" class="group {{  session('section') == 'notes' ? 'active' : ''}}">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="notes_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Notes</a>
                                    </li>
                                </ul>
                                <a href="{{ route('leads-view-data') }}" id="button-cancel" type="button" class="flex items-center text-custom-500 hover:text-custom-800 text-[16px]">
                                    <span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg w-full">
                            <!-- TAB ACTIVITY -->
                            <div class="{{ session('section') == 'activity' ? 'block' : 'hidden'}} tab-pane" id="activity_tab">
                                <div id="main-activity" class="relative">
                                    <div class="flex items-center gap-3">
                                        <div class="grow">
                                            <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                                        </div>
                                        @php
                                        $access = session('permission_access');
                                        @endphp
                                        @if ($access['marketing-leads']['is_create'])
                                        <button id="button-add-activity" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                        @endif
                                    </div>
                                    <div id="list-activity" class="grid grid-cols-1 gap-5 xl:grid-cols-12 mt-8">
                                        <div class="xl:col-span-12 text-lg text-center mt-2 mb-4">
                                            <label class="text-slate-400">No activity available</label>
                                        </div>
                                    </div>
                                </div>
                                <div id="add-activity" class="hidden">
                                    <form id="formAddActivity" action="{{ route('leads-activity-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="title" class="inline-block mb-2 text-base font-medium">Title <span class="text-red-400 ">*</span></label>
                                                    <input value="{{ old('title') }}" id="title" type="text" name="title" class="form-input mb-1 {{ $errors->has('title') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                                    <input value="{{ $data->guid }}" id="leads_guid_activity" type="hidden" name="leads_guid_activity" class="form-input mt-1 mb-1 {{ $errors->has('leads_guid_activity') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    @error('title')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <label for="job_activity" class="inline-block mb-2 text-base font-medium">Job <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="job_activity" id="job_activity">
                                                    @foreach($jobs as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('job_activity')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <label for="status_activity" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_activity" id="status_activity">
                                                    @foreach($statusActivity as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('status_activity')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-12">
                                                <label for="pic_activity" class="inline-block mb-2 text-base font-medium">PIC <span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('pic_activity') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_activity" id="pic_activity">
                                                    @foreach($users as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('pic_activity')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="start_date_activity" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                                                    <input type="text" name="start_date_activity" id="start_date_activity" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d H:i" placeholder="Select Date">
                                                    @error('start_date_activity')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="end_date_activity" class="inline-block mb-2 text-base font-medium">End Date<span class="text-red-400">*</span></label>
                                                    <input type="text" name="end_date_activity" id="end_date_activity" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d H:i" placeholder="Select Date">
                                                    @error('end_date_activity')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="description_activity" class="inline-block mb-2 text-base font-medium">Description</label>
                                                    <textarea class="ckeditor-classic form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_activity" name="description_activity" rows="3"></textarea>
                                                    @error('description_activity')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="button-cancel-activity" data-cancel-tab-class="activity" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

                                            <button id="button-save-activity" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-save-activity" class="hidden">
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
                                <div id="edit-activity" class="hidden">
                                    <form id="formEditActivity" action="{{ route('leads-activity-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="title_edit" class="inline-block mb-2 text-base font-medium">Title <span class="text-red-400 ">*</span></label>
                                                    <input value="{{ old('title_edit') }}" id="title_edit" type="text" name="title_edit" class="form-input mb-1 {{ $errors->has('title_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                                    <input id="activity_guid" type="hidden" name="activity_guid" class="form-input mt-1 mb-1 {{ $errors->has('activity_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    <input value="{{ $data->guid }}" id="leads_guid_activity_edit" type="hidden" name="leads_guid_activity_edit" class="form-input mt-1 mb-1 {{ $errors->has('leads_guid_activity_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    @error('title_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <label for="job_activity" class="inline-block mb-2 text-base font-medium">Job <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="job_activity_edit" id="job_activity_edit">
                                                    @foreach($jobs as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('job_activity_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <label for="status_activity" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_activity_edit" id="status_activity_edit">
                                                    @foreach($statusActivity as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('status_activity_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-12">
                                                <label for="pic_activity_edit" class="inline-block mb-2 text-base font-medium">PIC <span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('pic_activity_edit') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_activity_edit" id="pic_activity_edit">
                                                    @foreach($users as $item)
                                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('pic_activity_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="start_date_activity_edit" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                                                    <input type="text" name="start_date_activity_edit" id="start_date_activity_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d H:i" placeholder="Select Date">
                                                    @error('start_date_activity_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="end_date_activity_edit" class="inline-block mb-2 text-base font-medium">End Date<span class="text-red-400">*</span></label>
                                                    <input type="text" name="end_date_activity_edit" id="end_date_activity_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d H:i" placeholder="Select Date">
                                                    @error('end_date_activity_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="description_activity_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                                                    <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_activity_edit" name="description_activity_edit" rows="3"></textarea>
                                                    @error('description_activity_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="button-cancel-edit-activity" data-cancel-tab-class="activity" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                            <button type="button" id="button-delete-activity" class="text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20">Delete</button>
                                            <button id="button-edit-activity" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-edit-activity" class="hidden">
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
                            </div>

                            <!-- TAB DOCMENT -->
                            <div id="document_tab" class="{{ session('section') == 'document' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-document">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-4">
                                        <div class="xl:col-span-4">
                                            <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                                <input id="search-document" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                                    placeholder="Search" autocomplete="off">
                                                <i data-lucide="search"
                                                    class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-5">
                                        </div>
                                        <div class="xl:col-span-3 flex justify-end">
                                            @php
                                            $access = session('permission_access');
                                            @endphp
                                            @if ($access['marketing-leads']['is_create'])
                                            <button id="button-add-document" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <table id="document_tables" class="table-data w-full display hover group">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th style="width: 50px;">NO</th>
                                                        <th>NAME</th>
                                                        <th>URL</th>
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
                                <div id="add-document" class="hidden">
                                    <form id="formAddDocument" class="flex flex-col h-full" action="{{ route('leads-document-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="leads_guid_document" type="hidden" name="leads_guid_document" class="form-input mt-1 mb-1 {{ $errors->has('leads_document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="document_name" class="inline-block mb-2 text-base font-medium">Name</label>
                                                    <input id="document_name" type="text" name="document_name" class="form-input mt-1 mb-1 {{ $errors->has('document_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    @error('document_name')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="url_document" class="inline-block mb-2 text-base font-medium">URL<span class="text-red-400 ">*</span></label>
                                                    <input id="url_document" type="text" name="url_document" class="form-input mt-1 mb-1 {{ $errors->has('url_document') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    @error('url_document')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="document">Cancel</button>

                                            <button id="button-save-document" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-save-document" class="hidden">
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
                                <div id="edit-document" class="hidden">
                                    <form id="formEditDocument" class="flex flex-col h-full" action="{{ route('leads-document-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="document_name_edit" class="inline-block mb-2 text-base font-medium">Name</label>
                                                    <input id="document_name_edit" type="text" name="document_name_edit" class="form-input mt-1 mb-1 {{ $errors->has('document_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    <input id="document_guid" type="hidden" name="document_guid" class="form-input mt-1 mb-1 {{ $errors->has('document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    <input value="{{ $data->guid }}" id="leads_guid_document_edit" type="hidden" name="leads_guid_document_edit" class="form-input mt-1 mb-1 {{ $errors->has('document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    @error('document_guid')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="url_document_edit" class="inline-block mb-2 text-base font-medium">URL<span class="text-red-400 ">*</span></label>
                                                    <input id="url_document_edit" type="text" name="url_document_edit" class="form-input mt-1 mb-1 {{ $errors->has('url_document_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    @error('url_document_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="btn-cancel-document-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="document">Cancel</button>

                                            <button id="button-edit-document" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-edit-document" class="hidden">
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
                                <div id="view-document" class="hidden">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                            General Information
                                        </div>
                                        <div class="xl:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Name</div>
                                            <label id="document_view">-</label>
                                        </div>
                                        <div class="xl:col-span-8 flex flex-col">
                                            <div class="text-slate-400 text-xs">URL</div>
                                            <a id="url_document_view">-</a>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="document">Cancel</button>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB NOTES -->
                            <div id="notes_tab" class="{{ session('section') == 'notes' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-notes">
                                    <form id="formAddNotes" class="flex flex-col h-full" action="{{ route('leads-note-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-4">
                                            <div class="col-span-12 flex gap-2">
                                                @if(Auth()->user()->url_image)
                                                    <img src="{{ $item->creator->url_image }}" alt="" class="rounded-full h-9">
                                                @else
                                                    @php
                                                        $fullName = explode(' ', Auth()->user()->name);
                                                        $initials = '';

                                                        if (isset($fullName[0])) {
                                                        $initials .= strtoupper(substr($fullName[0], 0, 1));
                                                        }

                                                        if (isset($fullName[1])) {
                                                        $initials .= strtoupper(substr($fullName[1], 0, 1));
                                                        }
                                                    @endphp

                                                    @if(Auth()->user()->gender == 'Laki-Laki')
                                                        <div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 dark:bg-custom-950">{{ $initials }}</div>
                                                    @else
                                                        <div class="flex items-center justify-center rounded-full size-10 bg-pink-100 text-pink-500 dark:bg-pink-500/20">{{ $initials }}</div>
                                                    @endif
                                                @endif

                                                <div class="flex-1">
                                                    <input value="{{ $data->guid }}" id="leads_guid_notes" type="hidden" name="leads_guid_notes" class="form-input mt-1 mb-1 {{ $errors->has('document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                <textarea class="ckeditor-classic w-full form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="notes" name="notes" rows="3"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-span-12 flex justify-end">
                                                <button id="button-save-notes" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-save-notes" class="hidden">
                                                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                    </div>
                                                    Save
                                                </button>
                                            </div>
                                            <div class="col-span-12">
                                                <hr>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div id="view-notes">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="text-lg font-medium relative">
                                            <label>Notes</label>
                                            <span class="absolute flex items-center justify-center w-[16px] h-[16px] text-xs text-white bg-red-400 border-white rounded-full -top-1.5 -right-8">
                                                {{ $notes->count() }}
                                            </span>
                                        </div>
                                        @foreach($notes as $item)
                                        <div class="col-span-12">
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td class="pr-2">
                                                            @if($item->creator->url_photo)
                                                            <div class="w-10 h-10 rounded-full overflow-hidden">
                                                                <img src="{{ $item->creator->url_photo }}" alt="" class="object-cover w-full h-full rounded-full ">
                                                            </div>
                                                            @else
                                                                @php
                                                                $fullName = explode(' ', $item->creator->name);
                                                                $initials = '';

                                                                if (isset($fullName[0])) {
                                                                $initials .= strtoupper(substr($fullName[0], 0, 1));
                                                                }

                                                                if (isset($fullName[1])) {
                                                                $initials .= strtoupper(substr($fullName[1], 0, 1));
                                                                }
                                                                @endphp

                                                                @if($item->creator->gender == 'Laki-Laki')
                                                                <div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 dark:bg-custom-950">{{ $initials }}</div>
                                                                @else
                                                                <div class="flex items-center justify-center rounded-full size-10 bg-pink-100 text-pink-500 dark:bg-custom-500/20">{{ $initials }}</div>
                                                                @endif
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <h6 class="flex items-center gap-2">
                                                                {{ $item->creator->name }}
                                                                <span class="text-xs text-slate-500 dark:text-zink-300">{{ $item->created_at->diffForHumans() }}</span>
                                                            </h6>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pr-2"></td>
                                                        <td class="text-slate-500">{!! $item->notes !!}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        @endforeach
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
                                <label for="pic_filter" class="inline-block mb-2 text-base font-medium">PIC</label>
                                <select value="{{ old('pic_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="pic_filter" id="pic_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($users as $item)
                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="job_guid" class="inline-block mb-2 text-base font-medium">Job</label>
                                <select value="{{ old('job_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="job_filter" id="job_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($jobs as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                                <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($statusActivity as $item)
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
    </div>

    @push('page-js')
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('./assets/libs/fullcalendar/index.global.min.js') }}"></script>
    <script src="{{ asset('./assets/js/pages/apps-calendar.init.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>
    <script src="{{ asset('./assets/libs/%40ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
    <script src="{{ asset('./assets/js/pages/form-editor-classic.init.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            var failedDataActivity = <?php echo json_encode(session('data_failed_activity')); ?>;
            var failedDataEditActivity = <?php echo json_encode(session('data_failed_edit_activity')); ?>;
            var failedDataDocument = <?php echo json_encode(session('data_failed_document')); ?>;
            var failedDataEditDocument = <?php echo json_encode(session('data_failed_edit_document')); ?>;
            var picActivitySelected = null;
            var jobActivitySelected = null;
            var statusActivitySelected = null;
            let editorInstance;

            failedInsert();
            failedEdit();
            initialDataActivity();
            initialDataTableDocument()

            //PROJECT ACTIVITY
            /** SHOW LIST DATA */
            function initialDataActivity(picSelected = null, statusSelected = null, jobSelected = null) {
                $('#list-activity').empty();
                $.ajax({
                    url: "{{ route('leads-activity-dropdown-data') }}",
                    method: 'GET',
                    data: {
                        'guid': "{{ $data->guid }}",
                        'pic': picSelected,
                        'job': jobSelected,
                        'status': statusSelected
                    },
                    success: function(response) {
                        if (response.data.length > 0) {
                            let nonDone = response.data.filter(item => item.status_activity_id != 93);
                            let done = response.data.filter(item => item.status_activity_id == 93);

                            let sortedData = [...nonDone, ...done];

                            sortedData.forEach(item => {
                                let html = '';
                                let initial = inisial(item.pic.name);
                                let startDate = new Date(item.start_date.replace(' ', 'T'));
                                let endDate = new Date(item.end_date);
                                startDate = startDate.toLocaleString('en-GB', {
                                    day: '2-digit',
                                    month: 'short',
                                    year: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                }).replace(',', '');
                                endDate = endDate.toLocaleString('en-GB', {
                                    day: '2-digit',
                                    month: 'short',
                                    year: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                }).replace(',', '');

                                html += `<div class="xl:col-span-12">
                                            <button class="button-edit-activity w-full h-full text-left" data-guid="${item.guid}">
                                                <div class="card ${item.status_activity_id == 93 ? 'bg-green-50' : 'bg-orange-50' } rounded-lg">
                                                    <div class="card-body ${item.status_activity_id == 93 ? 'bg-green-50' : 'bg-orange-50' } rounded-lg">
                                                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                                                            <div class="lg:col-span-12">
                                                                <div class="flex justify-between">
                                                                    <div class="flex flex-col justify-end">
                                                                        <div class="flex space-x-2">
                                                                            <h5 class="mb-1 text-16 ${item.status_activity_id == 93 ? 'text-slate-400' : '' }">${item.title}</h5>
                                                                        </div>

                                                                        <div class="flex space-x-2">
                                                                            <div>
                                                                                <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center status ${item.job.value3 != null ? '' : 'bg-yellow-100 border-yellow-400 dark:bg-green-500/20 '} ${item.job.value2 != null ? item.job.value2 : 'text-yellow-500' } " ${ item.job.value2 != null ? 'style="background-color:' + item.job.value3 + '; border-color:' +  item.job.value3 + '; color:' + item.job.value2 + ';"' : ''}>
                                                                                    ${item.job.icon != null ? `<i data-lucide="${item.job.icon}" class="size-3 mr-1.5"></i>` : ''}
                                                                                    ${item.job.value1}
                                                                                </span>
                                                                            </div>

                                                                            <div>
                                                                               <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status ${item.status.value3 != null ? '' : 'bg-slate-100 dark:bg-green-500/20 '} ${item.job.value2 != null ? item.job.value2 : 'text-slate-500' } " ${ item.status.value2 != null ? 'style="background-color:' + item.status.value3 + '; border-color:' +  item.status.value3 + '; color:' + item.status.value2 + ';"' : ''}>
                                                                                    ${item.status.icon != null ? `<i data-lucide="${item.status.icon}" class="size-3 mr-1.5"></i>` : ''}
                                                                                    ${item.status.value1}
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex justify-end">
                                                                        ${item.pic.gender == 'Laki-Laki' ? '<div data-tooltip="default" data-tooltip-content="' + item.pic.name + '" class="flex items-center justify-center rounded-full size-12 text-15 bg-custom-100 text-custom-500 dark:bg-custom-950">' + initial + '</div>' : '<div data-tooltip="default" data-tooltip-content="' + item.pic.name + '"class="flex items-center justify-center rounded-full size-12 text-15 bg-pink-100 text-pink-500 dark:bg-pink-950">' + initial + '</div>'}
                                                                    </div>
                                                                </div>

                                                                <div class="flex items-center gap-2 mt-6">
                                                                    <div class="flex items-center text-slate-400">
                                                                        <i data-lucide="calendar-clock" class="size-4 mr-1.5"></i>
                                                                        <span>${startDate + ' - ' + endDate}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </button>
                                        </div>`

                                $('#list-activity').append(html);
                                lucide.createIcons();
                                tippy('[data-tooltip]', {
                                    content(reference) {
                                        return reference.getAttribute('data-tooltip-content');
                                    }
                                });
                            });
                        } else {
                            $('#list-activity').append('<div class="xl:col-span-12 text-lg text-center mt-2 mb-4"> <label class="text-slate-400">No activity available</label> </div>');
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            /** SHOW DIV ADD */
            function openAddActivity() {
                flatpickr("#start_date_activity", {
                    enableTime: true,
                    time_24hr: true,
                    altInput: true,
                    altFormat: "d M Y H:i",
                    dateFormat: "Y-m-d H:i"
                });

                flatpickr("#end_date_activity", {
                    enableTime: true,
                    time_24hr: true,
                    altInput: true,
                    altFormat: "d M Y H:i",
                    dateFormat: "Y-m-d H:i"
                });

                renderChoices('pic_activity', 'Select PIC', false, picActivitySelected);
                renderChoices('job_activity', 'Select Job', false, jobActivitySelected);
                renderChoices('status_activity', 'Select Status', false, statusActivitySelected);

                $('#main-activity').addClass('hidden');
                $('#add-activity').removeClass('hidden');
            }

            $('#button-add-activity').on('click', function(e) {
                e.preventDefault();

                openAddActivity();
            });

            /** LOAD EDIT DATA */
            $(document).on('click', '.button-edit-activity', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                editDataActivity(guid);
            });

            function editDataActivity(guid) {
                var route = "{{ route('leads-activity-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#title_edit').val(response.data.title);
                        $('#activity_guid').val(response.data.guid);

                        if (editorInstance) {
                            if (response.data.description) {
                                editorInstance.setData(response.data.description);
                            } else {
                                editorInstance.setData('');
                            }
                        } else {
                            ClassicEditor
                                .create(document.querySelector('#description_activity_edit'))
                                .then(editor => {
                                    editorInstance = editor;

                                    if (response.data.description) {
                                        editor.setData(response.data.description);
                                    } else {
                                        editor.setData('');
                                    }
                                })
                                .catch(error => {
                                    console.error(error);
                                });
                        }

                        renderChoices("status_activity_edit", 'Select Status', false, response.data.status_activity_id);
                        renderChoices("job_activity_edit", 'Select Status', false, response.data.job_activity_id);
                        renderChoices("pic_activity_edit", 'Select PIC', false, response.data.pic_guid);

                        if (response.data.start_date) {
                            let date = response.data.start_date;
                            const datePicker = document.getElementById("start_date_activity_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                enableTime: true,
                                time_24hr: true,
                                altInput: true,
                                altFormat: "d M Y H:i",
                                dateFormat: "Y-m-d H:i",
                                defaultDate: date,
                            });
                        }

                        if (response.data.end_date) {
                            let date = response.data.end_date;

                            const datePicker = document.getElementById("end_date_activity_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                enableTime: true,
                                time_24hr: true,
                                altInput: true,
                                altFormat: "d M Y H:i",
                                dateFormat: "Y-m-d H:i",
                                defaultDate: date,
                            });
                        }

                        $('#main-activity').addClass('hidden');
                        $('#edit-activity').removeClass('hidden');
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            /** LOADING DISABLED BUTTON */
            $('#formAddActivity').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loading-save-activity').classList.remove('hidden');
                $('#button-save-activity').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEditActivity').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loading-edit-activity').classList.remove('hidden');
                $('#button-edit-activity').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            /** DELETE */
            $('#button-delete-activity').on('click', function(e) {
                e.preventDefault();

                var routeDelete = "{{  route('leads-activity-delete-data', ['guid' => 'GUID']) }}".replace('GUID', $('#activity_guid').val());
                var redirectRoute = "{{  route('leads-view-page', ['guid' => $data->guid]) }}";

                swalV2(routeDelete, redirectRoute);
            });

            //FILTERING
            function openModalFilter() {
                renderChoices("pic_filter", 'Select PIC', true, $('#pic_filter').val());
                renderChoices("job_filter", 'Select Job', true, $('#job_filter').val());
                renderChoices("status_filter", 'Select Status', true, $('#status_filter').val());

                toggleElementState('filterModal', true, 0);
            }

            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices("pic_filter", 'Select PIC', true, null);
                renderChoices("job_filter", 'Select Job', true, null);
                renderChoices("status_filter", 'Select Status', true, null);
            });

            $(document).on('click', '#apply-filter', function(e) {
                initialDataActivity($('#pic_filter').val(), $('#status_filter').val(), $('#job_filter').val())
                toggleElementState('filterModal', false, 0);
            });
            //END

            //LEADS DOCUMENT
            /** SHOW DATATABLE */
            function initialDataTableDocument() {

                let url = "{{ route('leads-document-datatable-data') }}";
                let access_list = access['marketing-leads'];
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
                            return data['document_name'];
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return `<a href="${data['url_document']}" target="_blank" class="text-blue-500 underline">View Document</a>`;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            let html = `<div class="relative dropdown">
                                                        <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i data-lucide="more-horizontal" class="size-3"></i>
                                                        </button>
                                                        <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                            if (access['marketing-leads']['is_read']) {
                                html += `<li>
                                                        <a data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                            }


                            if (access['marketing-leads']['is_update']) {
                                html += `<li>
                                                        <a data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                            }

                            if (access['marketing-leads']['is_delete']) {
                                html += `<li>
                                                        <a data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                                        </a>
                                                    </li>`;
                            }

                            html += `</ul></div>`;
                            return html;
                        }
                    }
                ];

                loadDataTable({
                    tableId: '#document_tables',
                    ajaxUrl: url,
                    filters: [],
                    columns: columns,
                    guid: "{{ $data->guid }}",
                    searchID: 'search-document'
                });
            }

            /** SHOW DIV ADD */
            function openAddDocument() {
                $('#main-document').addClass('hidden');
                $('#add-document').removeClass('hidden');
            }

            $('#button-add-document').on('click', function(e) {
                e.preventDefault();
                openAddDocument();
            });

            /** LOAD EDIT DATA */
            $("#document_tables").on('click', '.edit-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                var route = "{{ route('leads-document-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#document_guid').val(response.data.guid);
                        $('#document_name_edit').val(response.data.document_name);
                        $('#url_document_edit').val(response.data.url_document);

                        $('#main-document').addClass('hidden');
                        $('#edit-document').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOAD DELETE DATA */
            $("#document_tables").on('click', '.delete-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                var routeDelete = "{{  route('leads-document-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                var redirectRoute = "{{  route('leads-view-page', ['guid' => $data->guid]) }}";

                swalV2(routeDelete, redirectRoute);
            });

            /** LOAD VIEW DATA */
            $("#document_tables").on('click', '.view-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                var route = "{{ route('leads-document-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#document_view').text(response.data.document_name);
                        $('#url_document_view').html(
                            `<a href="${response.data.url_document}" target="_blank" class="text-blue-500 underline">View Document</a>`
                        );

                        $('#main-document').addClass('hidden');
                        $('#view-document').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOADING DISABLED BUTTON */
            $('#formAddDocument').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-save-document').classList.remove('hidden');
                $('#button-save-document').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);

            });

            $('#formEditDocument').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loading-edit-document').classList.remove('hidden');
                $('#button-edit-document').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            /** SEARCH BUTTON */
            $('#search-document').on('change', function(e) {
                e.preventDefault();

                initialDataTableDocument();
            });
            //END

            //LEADS NOTES
            /** LOADING DISABLED BUTTON */
            $('#formAddNotes').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-save-notes').classList.remove('hidden');
                $('#button-save-notes').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);

            });

            //FUNCTION GENERAL
            function failedInsert() {
                if (failedDataActivity) {
                    $('#title').val(failedDataActivity['title']);

                    if (failedDataActivity['start_date_activity']) {
                        let date = failedDataActivity['start_date_activity'];

                        const datePicker = document.getElementById("start_date_activity");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            enableTime: true,
                            time_24hr: true,
                            altInput: true,
                            altFormat: "d M Y H:i",
                            dateFormat: "Y-m-d H:i",
                            defaultDate: date,
                        });
                    }

                    if (failedDataActivity['end_date_activity']) {
                        let date = failedDataActivity['end_date_activity'];

                        const datePicker = document.getElementById("end_date_activity");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            enableTime: true,
                            time_24hr: true,
                            altInput: true,
                            altFormat: "d M Y H:i",
                            dateFormat: "Y-m-d H:i",
                            defaultDate: date,
                        });
                    }

                    statusActivitySelected = failedDataActivity['status_activity'];
                    jobActivitySelected = failedDataActivity['job_activity'];
                    picActivitySelected = failedDataActivity['pic_activity'];

                    openAddActivity();
                } else if (failedDataDocument) {
                    $('#document_name').val(failedDataDocument['document_name']);
                    $('#url_document').val(failedDataDocument['url_document']);

                    openAddDocument();
                }
            }

            function failedEdit() {
                if (failedDataEditActivity) {
                    $('#title_edit').val(failedDataEditActivity['title_edit']);
                    $('#activity_guid').val(failedDataEditActivity['activity_guid']);
                    $('#leads_guid_activity_edit').val(failedDataEditActivity['leads_guid_activity_edit']);

                    if (failedDataEditActivity['start_date_activity_edit']) {
                        let date = failedDataEditActivity['start_date_activity_edit'];

                        const datePicker = document.getElementById("start_date_activity_edit");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            enableTime: true,
                            time_24hr: true,
                            altInput: true,
                            altFormat: "d M Y H:i",
                            dateFormat: "Y-m-d H:i",
                            defaultDate: date,
                        });
                    }

                    if (failedDataEditActivity['end_date_activity_edit']) {
                        let date = failedDataEditActivity['end_date_activity_edit'];

                        const datePicker = document.getElementById("end_date_activity_edit");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            enableTime: true,
                            time_24hr: true,
                            altInput: true,
                            altFormat: "d M Y H:i",
                            dateFormat: "Y-m-d H:i",
                            defaultDate: date,
                        });
                    }

                    renderChoices("job_activity_edit", 'Select Job', false, failedDataEditActivity['job_activity_edit']);
                    renderChoices("status_activity_edit", 'Select Status', false, failedDataEditActivity['status_activity_edit']);
                    renderChoices("pic_activity_edit", 'Select PIC', false, failedDataEditActivity['pic_activity_edit']);

                    $('#main-activity').addClass('hidden');
                    $('#edit-activity').removeClass('hidden');
                } else if (failedDataEditDocument) {
                    $('#document_guid').val(failedDataEditDocument['document_guid']);
                    $('#document_name_edit').val(failedDataEditDocument['document_name_edit']);
                    $('#url_document_edit').val(failedDataEditDocument['url_document_edit']);

                    $('#main-document').addClass('hidden');
                    $('#edit-document').removeClass('hidden');
                }
            }

            //AGAR BISA DIAKSES DARI EXTERNAL FILE
            window.openModalFilter = openModalFilter;
        });
    </script>
    @endpush
</x-app-layout>