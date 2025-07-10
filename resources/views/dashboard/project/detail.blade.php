<x-app-layout>
    @section('title', 'Project Details')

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
                                @if($data->url_image)
                                <div class="shrink-0" style="width:150px;">
                                    <img src="{{$data->url_image}}" alt="" class="">
                                </div>
                                @else
                                @php
                                $words = explode(' ', trim($data->project_name));
                                $initials = '';
                                if (count($words) >= 2) {
                                $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                } elseif (count($words) === 1) {
                                $initials = strtoupper(substr($words[0], 0, 1));
                                }
                                @endphp
                                <div class="flex items-center justify-center rounded-md size-12 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950">{{ $initials }}</div>
                                @endif
                                <div class="grow">
                                    <h6>{{ $data->client->client_name }}</h6>
                                    <p class="text-slate-500 dark:text-zink-200">{{ $data->company->company_name }}</p>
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
                            <form id="formEdit" action="{{ route('project-edit-detail-data') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                                    <div class="xl:col-span-6">
                                        <input value="{{ $data->guid }}" id="guid" type="hidden" name="guid" class="form-input mt-1 mb-1 {{ $errors->has('guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                        <h6 id="label-description" class="hidden text-15 grow mb-2">Project Description</h6>
                                        @if($data->description)
                                        <div id="ProjectDescription">
                                            <h6 class="text-15 grow mb-2">Project Description</h6>
                                            <div id="div-description">
                                                <div class="max-h-[100px] overflow-hidden mb-2" id="description">
                                                    <p>{{ $data->description }}</p>
                                                </div>

                                                @if(Str::length($data->description) > 200)
                                                <a href="#" id="toggle-description" class="underline transition-all duration-200 ease-linear text-custom-500 hover:text-custom-700">See More</a>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                        <textarea class="hidden form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_edit" name="description" rows="3">{{ $data->description }}</textarea>
                                        <div id="ProjectClient" class="mt-2">
                                            <table class="w-full whitespace-normal break-words">
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Client</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500"> </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <td id="column-client" class="px-3.5 py-1.5 border-y border-slate-200 dark:border-zink-500">
                                                        <div id="div-client">{{ $data->client->client_name }}</div>
                                                        <select value="{{ old('client_guid') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid" id="client_guid">
                                                            @foreach($clients as $item)
                                                            <option value="{{ $item->guid }}" {{ $data->client_guid == $item->guid ? 'selected' : '' }}>{{ $item->client_name }} ({{ $item->company->company_name }})</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td id="div-detail-client" class="px-3.5 py-1.5 border-y border-slate-200 dark:border-zink-500">
                                                        <a href="#" class="items-center gap-2">
                                                            <a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">{{ $data->client->phone_number }}</a><br>
                                                            <a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">{{ $data->client->email }}</a>
                                                        </a>
                                                    </td>
                                                </tbody>
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr class="bg-slate-100 dark:bg-zink-600">
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">PIC</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500"> </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td id="column-commercial" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-pic">{{ $data->project_pic->name }}</div>
                                                            <select value="{{ old('pic_guid') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                                                @foreach($users as $item)
                                                                <option value="{{ $item->guid }}" {{ $data->pic_guid == $item->guid ? 'selected' : '' }}>{{ $item->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td id="div-detail-pic" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div>
                                                                <a href="#" class="items-center gap-2">
                                                                    <a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">{{ $data->project_pic->phone_number }}</a><br>
                                                                    <a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">{{ $data->project_pic->email }}</a>
                                                                </a>
                                                            </div>
                                                            <div id="div-input-detail-pic" class="hidden">
                                                                <input type="text" name="phone_pic" value="{{ $data->project_pic->phone_number }}" id="phone_pic" class="form-input mb-1 {{ $errors->has('phone_pic') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone">
                                                                <input type="email" name="email_pic" value="{{ $data->project_pic->email }}" id="email_pic" class="form-input mb-1 {{ $errors->has('email_pic') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr class="bg-slate-100 dark:bg-zink-600">
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Commercial</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500"> </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td colspan="2" id="column-commercial" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-commercial">{{ $data->project_commercial->name }}</div>
                                                            <select value="{{ old('commercial_guid') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="commercial_guid" id="commercial_guid">
                                                                @foreach($users as $item)
                                                                <option value="{{ $item->guid }}" {{ $data->commercial_guid == $item->guid ? 'selected' : '' }}>{{ $item->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr class="bg-slate-100 dark:bg-zink-600">
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Project Manager</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500"> </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td id="column-pm" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-pm">{{ $data->project_pm->name }}</div>
                                                            <select value="{{ old('pm_guid') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="pm_guid" id="pm_guid">
                                                                @foreach($users as $item)
                                                                <option value="{{ $item->guid }}" {{ $data->pm_guid == $item->guid ? 'selected' : '' }}>{{ $item->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td id="div-detail-pm" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div>
                                                                <a href="#" class="items-center gap-2">
                                                                    <a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">{{ $data->project_pm->phone_number }}</a><br>
                                                                    <a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">{{ $data->project_pm->email }}</a>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div id="ProjectStatusType" class="mb-4">
                                            <table class="w-full whitespace-normal break-words">
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Status</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Type</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-dropdown-status" class="relative dropdown">
                                                                <button type="button" class="py-1 text-xs relative px-1.5 text-white dropdown-toggle btn bg-yellow-500 border-yellow-500 hover:text-white hover:bg-yellow-600 hover:border-yellow-600 focus:text-white focus:bg-yellow-600 focus:border-yellow-600 focus:ring focus:ring-yellow-100 active:text-white active:bg-yellow-600 active:border-yellow-600 active:ring active:ring-yellow-100 dark:ring-yellow-400/20" id="dropdownMenuForm" data-bs-toggle="dropdown">{{ $data->project_status->value1 }} <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>
                                                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdownMenuForm">
                                                                    @foreach($status as $item)
                                                                    <li class="px-2 py-1 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                                                        <button type="button" name="status" value="{{ $item->id }}" class="project_status w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                                            {{ $item->value1 }}
                                                                        </button>
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            <select value="{{ old('project_status') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="project_status" id="project_status">
                                                                @foreach($status as $item)
                                                                <option value="{{ $item->id }}" {{ $data->status_project_id == $item->id ? 'selected' : ''}}>{{ $item->value1 }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                            <div id="div-dropdown-type" class="relative dropdown">
                                                                <button type="button" class="py-1 text-xs relative px-1.5 text-white dropdown-toggle btn bg-orange-500 border-orange-500 hover:text-white hover:bg-orange-600 hover:border-orange-600 focus:text-white focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 active:text-white active:bg-orange-600 active:border-orange-600 active:ring active:ring-orange-100 dark:ring-orange-400/20" id="type" data-bs-toggle="type">{{ $data->project_type->value1 }} <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>
                                                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="type">
                                                                    @foreach($types as $item)
                                                                    <li class="px-2 py-1 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                                                        <button type="button" name="status" value="{{ $item->id }}" class="project_type w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                                            {{ $item->value1 }}
                                                                        </button>
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            <select value="{{ old('project_type') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="project_type" id="project_type">
                                                                @foreach($types as $item)
                                                                <option value="{{ $item->id }}" {{ $data->type_project_id == $item->id ? 'selected' : ''}}>{{ $item->value1 }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div class="mb-4">
                                            <div class="flex items-center justify-between gap-4 mb-2">
                                                <h6>Progress</h6>
                                                <span class="text-slate-500 dark:text-zink-200">{{ $data->progress * 100 }}%</span>
                                            </div>
                                            <div class="w-full h-3.5 rounded bg-slate-200 dark:bg-zink-600">
                                                <div class="h-3.5 rounded bg-green-500" style="width: {{ ($data->progress * 100) . '%' }}"></div>
                                            </div>
                                        </div>
                                        <div id="projectBrieft">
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
                                                                {{ $data->due_date != null ? \Carbon\Carbon::parse($data->due_date)->format('d M Y') : '-' }}
                                                            </div>
                                                            <div id="div-input-end-date" class="hidden">
                                                                <input type="text" name="due_date" id="due_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <hr class="mt-4 mb-4 border border-red-500">
                                            <table class="w-full whitespace-normal break-words">
                                                <!-- PROJECT BRIEF -->
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Brief</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                            <div class="relative dropdown">
                                                                <button type="button" class="py-1 text-xs relative px-1.5 text-white dropdown-toggle btn bg-green-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" id="dropdown-brief" data-bs-toggle="dropdown-brief">Already Sent<i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>

                                                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdown-brief">
                                                                </ul>
                                                            </div>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500"><a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">Google Drive Link</a></td>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">15 Nov 2024</td>
                                                    </tr>
                                                </tbody>

                                                <!-- PROJECT REPORT -->
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Report</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                            <div class="relative dropdown">
                                                                <button type="button" class="py-1 text-xs relative px-1.5 text-white dropdown-toggle btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" id="dropdown-report" data-bs-toggle="dropdown-report">Waiting Action<i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>

                                                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdown-report">
                                                                </ul>
                                                            </div>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500"><a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">Google Drive Link</a></td>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">15 Nov 2024</td>
                                                    </tr>
                                                </tbody>

                                                <!-- DEMO LINK -->
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Link & Demo</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500"> </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td colspan="2" class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500"><a href="#!" class="transition-all duration-150 ease-linear text-custom-500 hover:text-custom-600">linkdemo.kecapptintin.com</a></td>
                                                    </tr>
                                                </tbody>
                                                <!-- WEEKLY MEETING -->
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Weekly Meeting</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Link Meeting</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">15 Nov 2024</td>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500"><a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">Link Meeting</a></td>
                                                    </tr>
                                                </tbody>

                                                <!-- QUOTATION -->
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Quotation / Deck</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                            <div class="relative dropdown">
                                                                <button type="button" class="py-1 text-xs relative px-1.5 text-white dropdown-toggle btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" id="dropdown-quotation" data-bs-toggle="dropdown-quotation">Waiting Action<i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>

                                                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdown-quotation">
                                                                </ul>
                                                            </div>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500"><a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">Google drive link</a></td>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">15 Nov 2024</td>
                                                    </tr>
                                                </tbody>

                                                <!-- NDA -->
                                                <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                                                    <tr>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">NDA</th>
                                                        <th class="px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                            <div class="relative dropdown">
                                                                <button type="button" class="py-1 text-xs relative px-1.5 text-white dropdown-toggle btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" id="dropdown-nda" data-bs-toggle="dropdown-nda">Waiting Action<i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>

                                                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdown-nda">
                                                                </ul>
                                                            </div>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <tr>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500"><a href="#!" class="transition-all duration-150 ease-linear product_code text-custom-500 hover:text-custom-600">Google drive link</a></td>
                                                        <td class="px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">15 Nov 2024</td>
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
                                    <li id="tab-member" class="group {{  session('section') == 'member' ? 'active' : ''}}">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="member_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Member</a>
                                    </li>
                                    <li id="tab-service" class="group {{  session('section') == 'service' ? 'active' : ''}}">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="service_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Service</a>
                                    </li>
                                    <li id="tab-integration" class="group {{  session('section') == 'integration' ? 'active' : ''}}">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="integration_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Integration</a>
                                    </li>
                                </ul>
                                <a href="{{ route('project-view-data') }}" id="button-cancel" type="button" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]">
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
                                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <div id='calendar-container'>
                                                <button type="hidden" id="calendarBtn"></button>
                                                <div id='calendar'>
                                                    <!-- calendar content -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button id="button-add-activity" type="button" class="z-10 absolute -bottom-4 -right-4 text-white text-xl font-medium size-14 shadow-xl rounded-full transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100">
                                        <i class="ri-add-line"></i>
                                    </button>
                                </div>
                                <div id="add-activity" class="hidden">
                                    <form id="formAddActivity" action="{{ route('activity-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="title" class="inline-block mb-2 text-base font-medium">Title <span class="text-red-400 ">*</span></label>
                                                    <input value="{{ old('title') }}" id="title" type="text" name="title" class="form-input mb-1 {{ $errors->has('title') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                                    <input value="{{ $data->guid }}" id="project_guid_activity" type="hidden" name="project_guid_activity" class="form-input mt-1 mb-1 {{ $errors->has('project_guid_activity') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    @error('title')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <label for="type_activity" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_activity" id="type_activity">
                                                    @foreach($type_activities as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('type_activity')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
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
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="url_document_activity" class="inline-block mb-2 text-base font-medium">Document</label>
                                                    <input id="url_document_activity" name="url_document_activity" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                                    @error('url_document_activity')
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
                                    <form id="formEditActivity" action="{{ route('activity-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="title_edit" class="inline-block mb-2 text-base font-medium">Title <span class="text-red-400 ">*</span></label>
                                                    <input value="{{ old('title_edit') }}" id="title_edit" type="text" name="title_edit" class="form-input mb-1 {{ $errors->has('title_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                                    <input id="activity_guid" type="hidden" name="activity_guid" class="form-input mt-1 mb-1 {{ $errors->has('activity_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    <input value="{{ $data->guid }}" id="project_guid_activity_edit" type="hidden" name="project_guid_activity_edit" class="form-input mt-1 mb-1 {{ $errors->has('project_guid_activity_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    @error('title_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <label for="type_activity" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_activity_edit" id="type_activity_edit">
                                                    @foreach($type_activities as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('type_activity_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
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
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="url_document_activity_edit" class="inline-block mb-2 text-base font-medium">Document</label>
                                                    <input id="url_document_activity_edit" name="url_document_activity_edit" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                                    <div class="flex items-center gap-3" id="document-preview-wrapper-edit" style="display: none;">
                                                        <a href="#" id="document-preview-link-edit" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                                            <i id="file-icon" class="mt-2 block text-2xl leading-none mb-0"></i>
                                                            <p id="file-name" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                                                        </a>
                                                    </div>
                                                    @error('url_document_activity_edit')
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

                            <!-- TAB MEMBER -->
                            <div id="member_tab" class="{{ session('section') == 'member' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-member">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-2">
                                        <div class="xl:col-span-4">
                                            <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                                <input id="search-member" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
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
                                            @if ($access['project-project']['is_create'])
                                            <button id="button-add-member" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <table id="member_tables" class="table-data w-full display hover group">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th style="width: 50px;">NO</th>
                                                        <th>JOB</th>
                                                        <th>MEMBER</th>
                                                        <th>STATUS</th>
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
                                <div id="add-member" class="hidden">
                                    <form id="formAddMember" class="flex flex-col h-full" action="{{ route('member-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="project_guid_member" type="hidden" name="project_guid_member" class="form-input mt-1 mb-1 {{ $errors->has('project_guid_member') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Job<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_job') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_job" id="project_job">
                                                        @foreach($jobs as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('project_job')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="pic_guid" class="inline-block mb-2 text-base font-medium">Member<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('pic_member') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_member" id="pic_member">
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('pic_member')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="is_main_member" class="inline-block mb-2 text-base font-medium">Status</label>
                                                    <div class="flex gap-2">
                                                        <div class="flex items-center gap-2">
                                                            <input id="main_member" name="is_main_member" class="border rounded-full appearance-none cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-green-500 checked:border-green-500 dark:checked:bg-green-500 dark:checked:border-green-500" type="radio" value="true" checked>
                                                            <label for="radioInline1" class="align-middle">
                                                                Main Member
                                                            </label>
                                                        </div>

                                                        <div class="flex items-center gap-2">
                                                            <input id="supporting_member" name="is_main_member" class="border rounded-full appearance-none cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-green-500 checked:border-green-500 dark:checked:bg-green-500 dark:checked:border-green-500" type="radio" value="false">
                                                            <label for="radioInline2" class="align-middle">
                                                                Supporting Member
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="member">Cancel</button>

                                            <button id="button-save-member" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-save-member" class="hidden">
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
                                <div id="edit-member" class="hidden">
                                    <form id="formEditMember" class="flex flex-col h-full" action="{{ route('member-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="project_guid_member_edit" type="hidden" name="project_guid_member_edit" class="form-input mt-1 mb-1 {{ $errors->has('project_guid_member') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Job<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_job_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_job_edit" id="project_job_edit">
                                                        @foreach($jobs as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('project_job_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="pic_guid" class="inline-block mb-2 text-base font-medium">Member<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('pic_member_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_member_edit" id="pic_member_edit">
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" name="pic_member_past" id="pic_member_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                                                    @error('pic_guid_member_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="is_main_member" class="inline-block mb-2 text-base font-medium">Status</label>
                                                    <div class="flex gap-2">
                                                        <div class="flex items-center gap-2">
                                                            <input id="main_member_edit" name="is_main_member_edit" class="border rounded-full appearance-none cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-green-500 checked:border-green-500 dark:checked:bg-green-500 dark:checked:border-green-500" type="radio" value="true">
                                                            <label for="radioInline1" class="align-middle">
                                                                Main Member
                                                            </label>
                                                        </div>

                                                        <div class="flex items-center gap-2">
                                                            <input id="supporting_member_edit" name="is_main_member_edit" class="border rounded-full appearance-none cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-green-500 checked:border-green-500 dark:checked:bg-green-500 dark:checked:border-green-500" type="radio" value="false">
                                                            <label for="radioInline2" class="align-middle">
                                                                Supporting Member
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="btn-cancel-member-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="member">Cancel</button>

                                            <button id="button-edit-member" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-edit-member" class="hidden">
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
                                <div id="view-member" class="hidden">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                            General Information
                                        </div>
                                        <div class="xl:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Member</div>
                                            <label id="pic_member_view">-</label>
                                        </div>
                                        <div class="xl:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Job</div>
                                            <label id="job_member_view">-</label>
                                        </div>
                                        <div class="xl:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Status</div>
                                            <label id="is_main_member_view">-</label>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="member">Cancel</button>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB PLATFORM -->
                            <div id="service_tab" class="{{ session('section') == 'service' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-service">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-2">
                                        <div class="xl:col-span-4">
                                            <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                                <input id="search-service" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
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
                                            @if ($access['project-project']['is_create'])
                                            <button id="button-add-service" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <table id="service_tables" class="table-data w-full display hover group">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th style="width: 50px;">NO</th>
                                                        <th>SERVICE</th>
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
                                <div id="add-service" class="hidden">
                                    <form id="formAddService" class="flex flex-col h-full" action="{{ route('service-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="project_guid_service" type="hidden" name="project_guid_service" class="form-input mt-1 mb-1 {{ $errors->has('project_guid_service') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="project_service_id" class="inline-block mb-2 text-base font-medium">Platform<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_service') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_service" id="project_service">
                                                        @foreach($services as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('project_service')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <label for="project_service_id" class="inline-block mb-2 text-base font-medium">Description</label>
                                                <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_service" name="description_service" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="service">Cancel</button>

                                            <button id="button-save-service" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-save-service" class="hidden">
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
                                <div id="edit-service" class="hidden">
                                    <form id="formEditService" class="flex flex-col h-full" action="{{ route('service-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="project_guid_service_edit" type="hidden" name="project_guid_service_edit" class="form-input mt-1 mb-1 {{ $errors->has('project_guidservice_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Platform<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_service_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_service_edit" id="project_service_edit">
                                                        @foreach($services as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" name="project_service_past" id="project_service_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                                                    @error('project_service_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <label for="project_service_id" class="inline-block mb-2 text-base font-medium">Description</label>
                                                <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_service_edit" name="description_service_edit" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="btn-cancel-service-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="service">Cancel</button>

                                            <button id="button-edit-service" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-edit-service" class="hidden">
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
                                <div id="view-service" class="hidden">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                        <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                            General Information
                                        </div>
                                        <div class="xl:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Platform</div>
                                            <label id="service_view">-</label>
                                        </div>
                                        <div class="xl:col-span-8 flex flex-col">
                                            <div class="text-slate-400 text-xs">Description</div>
                                            <label id="description_service_view">-</label>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="service">Cancel</button>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB INTEGRATION -->
                            <div id="integration_tab" class="{{ session('section') == 'integration' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-integration">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-2">
                                        <div class="xl:col-span-4">
                                            <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                                <input id="search-integration" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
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
                                            @if ($access['project-project']['is_create'])
                                            <button id="button-add-integration" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                        <div class="xl:col-span-12">
                                            <table id="integration_tables" class="table-data w-full display hover group">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th style="width: 50px;">NO</th>
                                                        <th>INTEGRATION</th>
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
                                <div id="add-integration" class="hidden">
                                    <form id="formAddIntegration" class="flex flex-col h-full" action="{{ route('integration-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="project_guid_integration" type="hidden" name="project_guid_integration" class="form-input mt-1 mb-1 {{ $errors->has('project_guid_service') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="project_service_id" class="inline-block mb-2 text-base font-medium">Integration<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_integration') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_integration" id="project_integration">
                                                        @foreach($integrations as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('project_integration')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="btn-cancel-integration" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="integration">Cancel</button>

                                            <button id="button-save-integration" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-save-integration" class="hidden">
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
                                <div id="edit-integration" class="hidden">
                                    <form id="formEditIntegration" class="flex flex-col h-full" action="{{ route('integration-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="project_guid_integration_edit" type="hidden" name="project_guid_integration_edit" class="form-input mt-1 mb-1 {{ $errors->has('project_guid_service') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Integration<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_integration_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_integration_edit" id="project_integration_edit">
                                                        @foreach($integrations as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" name="project_integration_past" id="project_integration_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                                                    @error('project_integration_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="btn-cancel-integration-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="integration">Cancel</button>

                                            <button id="button-edit-integration" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-edit-integration" class="hidden">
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
                                <div id="view-integration" class="hidden">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-8">
                                        <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                            General Information
                                        </div>
                                        <div class="xl:col-span-6 flex flex-col">
                                            <div class="text-slate-400 text-xs">Project Name</div>
                                            <label id="project_name_integration_view">-</label>
                                        </div>
                                        <div class="xl:col-span-6 flex flex-col">
                                            <div class="text-slate-400 text-xs">Integration</div>
                                            <label id="integration_view">-</label>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="integration">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
            var picActivitySelected = null;
            var typeActivitySelected = null;
            var activitiesList = @json($activities);
            let editorInstance;

            failedInsert();
            failedEdit();
            loadActivitiesInCalendar();
            initialDataTableMember();
            initialDataTableService();
            initialDataTableIntegration();

            //RENDER CALENDAR KETIKA ADA ACTION DI TAB LAIN
            $('[data-tab-toggle]').on('click', function() {
                var target = $(this).data('target');

                $('.tab-pane').addClass('hidden');
                $('#' + target).removeClass('hidden');

                if (target === 'activity_tab') {
                    calendar.render();
                }
            });

            //HIDE SHOW DESCRIPTION
            $('#toggle-description').on('click', function(e) {
                e.preventDefault();
                if ($('#description').hasClass('max-h-[100px]')) {
                    $('#description').removeClass('max-h-[100px] overflow-hidden');
                    $('#toggle-description').innerText = 'See Less';
                } else {
                    $('#description').addClass('max-h-[100px] overflow-hidden');
                    $('#toggle-description').innerText = 'See More';
                }
            });

            //UPDATE STATUS
            $('.project_status').on('click', function(e) {
                e.preventDefault();

                $('#project_status').val($(this).val());
                setTimeout(function() {
                    $('#formEdit')[0].submit();
                }, 500);
            });

            //UPDATE TYPE
            $('.project_type').on('click', function(e) {
                e.preventDefault();

                $('#project_type').val($(this).val());
                setTimeout(function() {
                    $('#formEdit')[0].submit();
                }, 500);
            });

            //UPDATE MENJADI INPUT SAAT EDIT
            $('#button-edit').on('click', function(e) {
                e.preventDefault();

                //DESCRIPTION
                if ($('#description_edit').val() == '') {
                    $('#label-description').removeClass('hidden');
                }
                $('#div-description').addClass('hidden');
                $('#description_edit').removeClass('hidden');

                //CLIENT
                renderChoices('client_guid', 'Select Client', false, $('#client_guid').val());
                $('#div-client').addClass('hidden');
                $('#client_guid').removeClass('hidden');
                $('#column-client').attr('colspan', 2);
                $('#div-detail-client').addClass('hidden');

                //STATUS
                renderChoices('project_status', 'Select Status', false, $('#project_status').val());
                $('#div-dropdown-status').addClass('hidden');
                $('#project_status').removeClass('hidden');

                //STATUS
                renderChoices('project_type', 'Select Status', false, $('#project_type').val());
                $('#div-dropdown-type').addClass('hidden');
                $('#project_type').removeClass('hidden');

                //TYPE
                renderChoices('project_type', 'Select Type', false, $('#project_type').val());
                $('#div-type').addClass('hidden');
                $('#project_type').removeClass('hidden');

                //PIC
                renderChoices('pic_guid', 'Select PIC', false, $('#pic_guid').val());
                $('#div-pic').addClass('hidden');
                $('#pic_guid').removeClass('hidden');
                $('#div-detail-pic').addClass('hidden');
                $('#column-pic').attr('colspan', 2);

                //COMMERCIAL
                renderChoices('commercial_guid', 'Select Commercial', false, $('#commercial_guid').val());
                $('#div-commercial').addClass('hidden');
                $('#commercial_guid').removeClass('hidden');
                $('#div-detail-commercial').addClass('hidden');
                $('#column-commercial').attr('colspan', 2);

                //PM
                renderChoices('pm_guid', 'Select Project Manager', false, $('#pm_guid').val());
                $('#div-pm').addClass('hidden');
                $('#pm_guid').removeClass('hidden');
                $('#div-detail-pm').addClass('hidden');
                $('#column-pm').attr('colspan', 2);

                //START DATE
                $('#div-start-date').addClass('hidden');
                $('#div-input-start-date').removeClass('hidden');
                flatpickr("#start_date", {
                    enableTime: true,
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d",
                    defaultDate: new Date("{{ $data->start_date }}")
                });

                //END DATE
                $('#div-end-date').addClass('hidden');
                $('#div-input-end-date').removeClass('hidden');
                flatpickr("#due_date", {
                    enableTime: true,
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d",
                    defaultDate: new Date("{{ $data->due_date }}")
                });

                $('#button-save').removeClass('hidden');
                $('#button-edit').addClass('hidden');
                $('#button-cancel-edit').removeClass('hidden');
            });

            //ACTION SAVE
            $('#button-save').on('click', function(e) {
                e.preventDefault();

                $('#icon').addClass('hidden');
                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#button-save').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    $('#formEdit')[0].submit();
                }, 500);
            });

            //UPDATE DATA PIC
            $('#pic_guid').on('change', function() {

                var route = "{{ route('employee-detail-data', ['guid' => 'GUID']) }}".replace('GUID', $(this).val());

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#phone_pic').val(response.data.phone_number);
                        $('#email_pic').val(response.data.email);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            //UPDATE DATA PM
            $('#pm_guid').on('change', function() {

                var route = "{{ route('employee-detail-data', ['guid' => 'GUID']) }}".replace('GUID', $(this).val());

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#phone_pm').val(response.data.phone_number);
                        $('#email_pm').val(response.data.email);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });


            //PROJECT ACTIVITY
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
                renderChoices('type_activity', 'Select Type', false, typeActivitySelected);

                $('#main-activity').addClass('hidden');
                $('#add-activity').removeClass('hidden');
            }

            $('#button-add-activity').on('click', function(e) {
                e.preventDefault();

                openAddActivity();
            });

            /** LOAD EDIT DATA */
            function editDataActivity(guid) {
                var route = "{{ route('activity-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#title_edit').val(response.data.title);
                        $('#activity_guid').val(response.data.guid);

                        if (editorInstance) {
                            editorInstance.setData(response.data.description);
                        } else {
                            ClassicEditor
                                .create(document.querySelector('#description_activity_edit'))
                                .then(editor => {
                                    editorInstance = editor;
                                    editor.setData(response.data.description);
                                })
                                .catch(error => {
                                    console.error(error);
                                });
                        }

                        renderChoices("type_activity_edit", 'Select Type', false, response.data.type_activity_id);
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

                var route = "{{  route('activity-delete-data', ['guid' => 'GUID']) }}".replace('GUID', $('#activity_guid').val());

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
                                    'contentType': 'application/x-www-form-urlencoded',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                Swal.close();
                                window.location.reload();
                                showToast('success', 'Deleted data successfully');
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

            /** INSERT ACTIVITIES TO CALENDAR */
            function loadActivitiesInCalendar() {
                if (activitiesList) {
                    activitiesList.forEach(function(item) {
                        const newEvent = {
                            title: '(' + item.type.value1 + ') ' + item.title,
                            start: item.start_date,
                            end: item.end_date,
                            className: item.type.order_number == 1 ? 'w-[100%] text-purple-500 !bg-purple-100 dark:!bg-purple-500/20 border-none rounded-md py-1.5 px-3' : 'text-green-500 w-[100%] !bg-green-100 dark:!bg-green-500/20 border-none rounded-md py-1.5 px-3',
                            extendedProps: {
                                source: 'activity',
                                activityId: item.guid,
                                actionType: 'open-detail'
                            }
                        };
                        calendar.addEvent(newEvent);
                    });
                }
            }
            //END

            //PROJECT MEMBER
            /** SHOW DATATABLE */
            function initialDataTableMember() {

                let url = "{{ route('member-datatable-data') }}";
                let access_list = access['project-project'];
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
                            return data['is_main_member'] ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-green-100 border-transparent text-green-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center"><i data-lucide="check-circle" class="size-3 mr-1.5"></i>Main Member</span>' : '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-custom-100 border-transparent text-custom-500 dark:bg-custom-500/20 dark:border-transparent inline-flex items-center"><i data-lucide="check-circle" class="size-3 mr-1.5"></i>Supporting Member</span>';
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

                            if (access['project-project']['is_read']) {
                                html += `<li>
                                                        <a data-guid="${data['pic_guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                            }


                            if (access['project-project']['is_update']) {
                                html += `<li>
                                                        <a data-guid="${data['pic_guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                            }

                            if (access['project-project']['is_delete']) {
                                html += `<li>
                                                        <a data-guid="${data['pic_guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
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
                    tableId: '#member_tables',
                    ajaxUrl: url,
                    filters: [],
                    columns: columns,
                    guid: "{{ $data->guid }}",
                    searchID: 'search-member'
                });
            }

            /** SHOW DIV ADD */
            function openAddMember() {
                $('#project_name_member').val("{{ $data->project_name }}");
                renderChoices('project_job', 'Select Job', false, null);
                renderChoices('pic_member', 'Select PIC', false, null);

                $('#main-member').addClass('hidden');
                $('#add-member').removeClass('hidden');
            }

            $('#button-add-member').on('click', function(e) {
                e.preventDefault();
                openAddMember();
            });

            /** LOAD EDIT DATA */
            $("#member_tables").on('click', '.edit-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                var route = "{{ route('member-detail-data', ['project_guid' => $data->guid, 'pic_guid' => 'PIC']) }}".replace('PIC', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#pic_member_past').val(response.data.pic_guid);
                        renderChoices('project_job_edit', 'Select Job', false, response.data.project_job_id);
                        renderChoices('pic_member_edit', 'Select PIC', false, response.data.pic_guid);

                        if (response.data.is_main_member) {
                            $('#main_member_edit').prop('checked', true);
                        } else {
                            $('#supporting_member_edit').prop('checked', true);
                        }

                        $('#main-member').addClass('hidden');
                        $('#edit-member').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOAD DELETE DATA */
            $("#member_tables").on('click', '.delete-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                var route = "{{ route('member-delete-data', ['project_guid' => $data->guid, 'pic_guid' => 'PIC']) }}".replace('PIC', guid);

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
                                    'contentType': 'application/x-www-form-urlencoded',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                Swal.close();
                                initialDataTableMember();
                                showToast('success', 'Deleted data successfully');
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

            /** LOAD VIEW DATA */
            $("#member_tables").on('click', '.view-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                var route = "{{ route('member-detail-data', ['project_guid' => $data->guid, 'pic_guid' => 'PIC']) }}".replace('PIC', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#pic_member_view').text(response.data.project_member.name);
                        $('#job_member_view').text(response.data.project_job.value1);
                        $('#is_main_member_view').text(response.data.is_main_member == 1 ? 'Member' : 'Supporting Member');

                        $('#main-member').addClass('hidden');
                        $('#view-member').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOADING DISABLED BUTTON */
            $('#formAddMember').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loading-save-member').classList.remove('hidden');
                $('#button-save-member').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEditMember').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-edit-member').classList.remove('hidden');
                $('#button-edit-member').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            /** SEARCH BUTTON */
            $('#search-member').on('change', function(e) {
                e.preventDefault();

                initialDataTableMember();
            });
            //END

            //PROJECT SERVICE
            /** SHOW DATATABLE */
            function initialDataTableService() {

                let url = "{{ route('service-datatable-data') }}";
                let access_list = access['project-project'];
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
                            return data['service']['value1'];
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

                            if (access['project-project']['is_read']) {
                                html += `<li>
                                                        <a data-id="${data['project_service_id']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                            }


                            if (access['project-project']['is_update']) {
                                html += `<li>
                                                        <a data-id="${data['project_service_id']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                            }

                            if (access['project-project']['is_delete']) {
                                html += `<li>
                                                        <a data-id="${data['project_service_id']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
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
                    tableId: '#service_tables',
                    ajaxUrl: url,
                    filters: [],
                    columns: columns,
                    guid: "{{ $data->guid }}",
                    searchID: 'search-service'
                });
            }

            /** SHOW DIV ADD */
            function openAddService() {
                renderChoices('project_service', 'Select Service', false, null);

                $('#main-service').addClass('hidden');
                $('#add-service').removeClass('hidden');
            }

            $('#button-add-service').on('click', function(e) {
                e.preventDefault();
                openAddService();
            });

            /** LOAD EDIT DATA */
            $("#service_tables").on('click', '.edit-data', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                var route = "{{ route('service-detail-data', ['project_guid' => $data->guid, 'project_service_id' => 'ID']) }}".replace('ID', id);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#project_service_past').val(response.data.project_service_id);
                        $('#description_service_edit').val(response.data.description);
                        renderChoices('project_service_edit', 'Select Service', false, response.data.project_service_id);

                        $('#main-service').addClass('hidden');
                        $('#edit-service').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOAD DELETE DATA */
            $("#service_tables").on('click', '.delete-data', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                var route = "{{ route('service-delete-data', ['project_guid' => $data->guid, 'project_service_id' => 'ID']) }}".replace('ID', id);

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
                                    'contentType': 'application/x-www-form-urlencoded',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                Swal.close();
                                initialDataTableService();
                                showToast('success', 'Deleted data successfully');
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

            /** LOAD VIEW DATA */
            $("#service_tables").on('click', '.view-data', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                var route = "{{ route('service-detail-data', ['project_guid' => $data->guid, 'project_service_id' => 'ID']) }}".replace('ID', id);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#description_service_view').text(response.data.description);
                        $('#service_view').text(response.data.service.value1);

                        $('#main-service').addClass('hidden');
                        $('#view-service').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOADING DISABLED BUTTON */
            $('#formAddService').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-save-service').classList.remove('hidden');
                $('#button-save-service').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);

            });

            $('#formEditService').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loading-edit-service').classList.remove('hidden');
                $('#button-edit-service').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            /** SEARCH BUTTON */
            $('#search-service').on('change', function(e) {
                e.preventDefault();

                initialDataTableService();
            });
            //END

            //PROJECT INTEGRATION
            /** SHOW DATATABLE */
            function initialDataTableIntegration() {

                let url = "{{ route('integration-datatable-data') }}";
                let access_list = access['project-project'];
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
                            return data['project_integration']['value1'];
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

                            if (access['project-project']['is_read']) {
                                html += `<li>
                                                        <a data-id="${data['project_development_id']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                            }


                            if (access['project-project']['is_update']) {
                                html += `<li>
                                                        <a data-id="${data['project_development_id']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                            }

                            if (access['project-project']['is_delete']) {
                                html += `<li>
                                                        <a data-id="${data['project_development_id']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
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
                    tableId: '#integration_tables',
                    ajaxUrl: url,
                    filters: [],
                    columns: columns,
                    guid: "{{ $data->guid }}",
                    searchID: 'search-integration'
                });
            }

            /** SHOW DIV ADD */
            function openAddIntegration() {
                renderChoices('project_integration', 'Select Integration', false, null);

                $('#main-integration').addClass('hidden');
                $('#add-integration').removeClass('hidden');
            }

            $('#button-add-integration').on('click', function(e) {
                e.preventDefault();
                openAddIntegration();
            });

            /** LOAD EDIT DATA */
            $("#integration_tables").on('click', '.edit-data', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                var route = "{{ route('integration-detail-data', ['project_guid' => $data->guid, 'project_development_id' => 'ID']) }}".replace('ID', id);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#project_integration_past').val(response.data.project_development_id);
                        renderChoices('project_integration_edit', 'Select Platform', false, response.data.project_development_id);

                        $('#main-integration').addClass('hidden');
                        $('#edit-integration').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOAD DELETE DATA */
            $("#integration_tables").on('click', '.delete-data', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                var route = "{{ route('integration-delete-data', ['project_guid' => $data->guid, 'project_development_id' => 'ID']) }}".replace('ID', id);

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
                                    'contentType': 'application/x-www-form-urlencoded',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                Swal.close();
                                initialDataTableIntegration();
                                showToast('success', 'Deleted data successfully');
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

            /** LOAD VIEW DATA */
            $("#integration_tables").on('click', '.view-data', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                var route = "{{ route('integration-detail-data', ['project_guid' => $data->guid, 'project_development_id' => 'ID']) }}".replace('ID', id);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#project_name_integration_view').text($('#project_name_edit').val());
                        $('#integration_view').text(response.data.project_integration.value1);

                        $('#main-integration').addClass('hidden');
                        $('#view-integration').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOADING DISABLED BUTTON */
            $('#formAddIntegration').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-save-integration').classList.remove('hidden');
                $('#button-save-integration').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);

            });

            $('#formEditIntegration').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loading-edit-integration').classList.remove('hidden');
                $('#button-edit-integration').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            /** SEARCH BUTTON */
            $('#search-integration').on('change', function(e) {
                e.preventDefault();

                initialDataTableIntegration();
            });
            //END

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

                    typeActivitySelected = failedDataActivity['type_activity'];
                    picActivitySelected = failedDataActivity['pic_activity'];

                    openAddActivity();
                }
            }

            function failedEdit() {
                if (failedDataEditActivity) {
                    $('#title_edit').val(failedDataEditActivity['title_edit']);
                    $('#activity_guid').val(failedDataEditActivity['activity_guid']);
                    $('#project_guid_activity_edit').val(failedDataEditActivity['project_guid_activity_edit']);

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

                    renderChoices("type_activity_edit", 'Select Type', false, failedDataEditActivity['type_activity_edit']);
                    renderChoices("pic_activity_edit", 'Select PIC', false, failedDataEditActivity['pic_activity_edit']);

                    $('#main-activity').addClass('hidden');
                    $('#edit-activity').removeClass('hidden');
                }
            }

            window.editDataActivity = editDataActivity;
        });
    </script>
    @endpush
</x-app-layout>