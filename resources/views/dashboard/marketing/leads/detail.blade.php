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

        .rich-text-content ol {
            list-style-type: decimal;
            padding-left: 1rem;
        }

        .rich-text-content ul {
            list-style-type: disc;
            padding-left: 1rem;
        }

        .rich-text-content li {
            margin-bottom: 0.25rem;
        }

        .ck-editor__editable_inline {
            min-height: 200px !important;
            height: auto !important;
            overflow-y: auto;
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
                                <a id="button-cancel-edit" href="{{ route('leads-view-page', ['guid' => $data->guid]) }}" class="hidden flex items-center justify-center text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50"><span class="d-none d-sm-inline-block">Cancel</span></a>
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

                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg w-full">
                            <form id="formEdit" action="{{ route('leads-edit-detail-data') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 gap-5 xl:grid-cols-12 md:grid-cols-12">
                                    <div id="div-main-description" class="{{ $data->description != null ? '' : 'hidden' }} xl:col-span-12 md:col-span-12">
                                        <input value="{{ $data->guid }}" id="guid" type="hidden" name="guid" class="form-input mt-1 mb-1 {{ $errors->has('guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                        <h6 id="label-description" class="hidden text-15 grow">Description</h6>
                                        @if($data->description)
                                        <div id="ProjectDescription">
                                            <h6 class="text-15 grow mb-2">Description</h6>
                                            <div id="div-description">
                                                <div class="max-h-[100px] overflow-hidden mb-2" id="description">
                                                    <p>{{ $data->description }}</p>
                                                </div>

                                                @if(Str::length($data->description) > 400)
                                                <button id="toggle-description" class="text-blue-500 items-left font-medium hover:underline">Show More</button>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                        <textarea class="hidden form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_edit" name="description" rows="3">{{ $data->description }}</textarea>
                                    </div>
                                    <div class="xl:col-span-6 md:col-span-6">
                                        <div class="grid grid-cols-1">
                                            <div class="bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                Office
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div id="column-office" class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-office" class="p-1">{{ $data->office->office_name }}</div>
                                                    <select value="{{ old('office_guid') }}" class="hidden w-full form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                                        @foreach($offices as $item)
                                                        <option value="{{ $item->guid }}" {{ $data->office_guid == $item->guid ? 'selected' : '' }}>{{ $item->office_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div id="div-detail-office" class="xl:col-span-1 md:col-span-1">
                                                    @if($data->office->phone != null)
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->office->phone != null ? $data->office->phone : '-' }}</p>
                                                    @else
                                                    <p class="text-custom-500 hover:text-custom-600">-</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1">
                                            <div class="bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                PIC
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div id="column-pic" class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-pic">{{ $data->pic->name }}</div>
                                                    <select class="hidden w-full form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}" {{ $data->pic_guid == $item->guid ? 'selected' : '' }}>{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div id="div-detail-pic" class="xl:col-span-1 md:col-span-1">
                                                    @if($data->pic->phone_number != null || $data->pic->email != null)
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->pic->phone_number != null ? $data->pic->phone_number : '-' }}</p>
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->pic->email ? $data->pic->email : '-' }}</p>
                                                    @else
                                                    <p class="text-custom-500 hover:text-custom-600">-</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1">
                                            <div class="bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                Network
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div id="column-network" class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-network">{{ $data->network->network_name }}</div>
                                                    <select value="{{ old('network_guid') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="network_guid" id="network_guid">
                                                        @foreach($networks as $item)
                                                        <option value="{{ $item->guid }}" {{ $data->network_guid == $item->guid ? 'selected' : '' }}>{{ $item->network_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div id="div-detail-network" class="xl:col-span-1 md:col-span-1">
                                                    @if($data->network->phone_number != null || $data->network->email != null)
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->network->phone_number != null ? $data->network->phone_number : '-' }}</p>
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->network->email ? $data->network->email : '-' }}</p>
                                                    @else
                                                    <p class="text-custom-500 hover:text-custom-600">-</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1">
                                            <div class="bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                Company
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div id="column-company" class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-company">{{ $data->company->company_name }}</div>
                                                    <select value="{{ old('company_guid') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid" id="company_guid">
                                                        @foreach($companies as $item)
                                                        <option value="{{ $item->guid }}" {{ $data->company_guid == $item->guid ? 'selected' : '' }}>{{ $item->company_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div id="div-detail-company" class="xl:col-span-1 md:col-span-1">
                                                    @if($data->company->phone_number != null || $data->company->email != null)
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->company->phone_number != null ? $data->company->phone_number : '-' }}</p>
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->company->email ? $data->company->email : '-' }}</p>
                                                    @else
                                                    <p class="text-custom-500 hover:text-custom-600">-</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1">
                                            <div class="bg-slate-100 dark:bpg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                Client
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div id="column-client" class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-client">{{ $data->client->client_name }}</div>
                                                    <select value="{{ old('client_guid') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid" id="client_guid">
                                                        @foreach($clients as $item)
                                                        <option value="{{ $item->guid }}" {{ $data->client_guid == $item->guid ? 'selected' : '' }}>{{ $item->client_name }} ( {{ $item->company->company_name }} )</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div id="div-detail-client" class="xl:col-span-1 md:col-span-1">
                                                    @if($data->client->phone_number != null || $data->client->email != null)
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->client->phone_number != null ? $data->client->phone_number : '-' }}</p>
                                                    <p class="text-custom-500 hover:text-custom-600 break-all">{{ $data->client->email ? $data->client->email : '-' }}</p>
                                                    @else
                                                    <p class="text-custom-500 hover:text-custom-600">-</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6 md:col-span-6">
                                        <div class="grid grid-cols-1">
                                            <div class="grid grid-cols-2">
                                                <div class="xl:col-span-1 md:col-span-1 bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                    Category
                                                </div>
                                                <div class="xl:col-span-1 md:col-span-1 bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                    Status
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-dropdown-category" class="relative dropdown p-0.5">
                                                        <button type="button" class="w-full flex justify-between items-center text-start py-1 text-xs px-1.5 text-white dropdown-toggle btn bg-orange-500 border-orange-500 hover:text-white hover:bg-orange-600 hover:border-orange-600 focus:text-white focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 active:text-white active:bg-orange-600 active:border-orange-600 active:ring active:ring-orange-100 dark:ring-orange-400/20" id="type" data-bs-toggle="type">{{ $data->category->value1 }} <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>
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
                                                </div>
                                                <div class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-dropdown-status" class="relative dropdown">
                                                        <button type="button" class="w-full flex justify-between items-center text-start py-1 text-xs px-1.5 text-white dropdown-toggle btn bg-yellow-500 border-yellow-500 hover:text-white hover:bg-yellow-600 hover:border-yellow-600 focus:text-white focus:bg-yellow-600 focus:border-yellow-600 focus:ring focus:ring-yellow-100 active:text-white active:bg-yellow-600 active:border-yellow-600 active:ring active:ring-yellow-100 dark:ring-yellow-400/20" id="dropdownMenuForm" data-bs-toggle="dropdown">{{ $data->status->value1 }} <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>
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
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1">
                                            <div class="grid grid-cols-2">
                                                <div class="xl:col-span-1 md:col-span-1 bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                    Start Date
                                                </div>
                                                <div class="xl:col-span-1 md:col-span-1 bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                    End Date
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-start-date" class="p-2.5">
                                                        {{ \Carbon\Carbon::parse($data->start_date)->format('d M Y') }}
                                                    </div>
                                                    <div id="div-input-start-date" class="hidden">
                                                        <input type="text" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-end-date" class="p-2.5">
                                                        {{ $data->end_date != null ? \Carbon\Carbon::parse($data->end_date)->format('d M Y') : '-' }}
                                                    </div>
                                                    <div id="div-input-end-date" class="hidden">
                                                        <input type="text" name="end_date" id="end_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1">
                                            <div class="bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                Deal Date
                                            </div>
                                            <div class="grid grid-cols-1 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div class="xl:col-span-1 md:col-span-1">
                                                    <div id="div-deal-date" class="p-2.5">
                                                        {{ $data->deal_date != null ? \Carbon\Carbon::parse($data->deal_date)->format('d M Y') : '-' }}
                                                    </div>
                                                    <div id="div-input-deal-date" class="hidden">
                                                        <input type="text" name="deal_date" id="deal_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date" {{ $data->deal_date != null ? '' : 'disabled' }}>
                                                    </div>
                                                </div>
                                            </div>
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
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <h4>Activity Records</h4>
                                        </div>
                                        <div class="flex justify-end">
                                            @php
                                            $access = session('permission_access');
                                            @endphp
                                            @if ($access['marketing-leads']['is_create'])
                                            <button id="button-add-activity" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                            @endif
                                        </div>
                                    </div>
                                    <div id="list-activity" class="flex flex-col mt-8">
                                        <div class="text-center text-lg mt-2 mb-4">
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
                                                <label for="type_activity" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_activity" id="type_activity">
                                                    @foreach($types as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('type_activity')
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
                                            <div class="xl:col-span-12 md:col-span-2">
                                                <div>
                                                    <label for="description_activity" class="inline-block mb-2 text-base font-medium">Description</label>
                                                    <textarea class="ckeditor-classic form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_activity" name="description_activity" rows="5"></textarea>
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
                                                <label for="type_activity" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_activity_edit" id="type_activity_edit">
                                                    @foreach($types as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('type_activity_edit')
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
                                            <div class="xl:col-span-12 md:col-span-2">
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

                            <!-- TAB MEMBER -->
                            <div id="member_tab" class="{{ session('section') == 'member' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-member">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-2">
                                        <div class="xl:col-span-4 md:col-span-4">
                                            <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                                <input id="search-member" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                                    placeholder="Search" autocomplete="off">
                                                <i data-lucide="search"
                                                    class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-5 md:col-span-5">
                                        </div>
                                        <div class="xl:col-span-3 md:col-span-3 flex justify-end">
                                            @php
                                            $access = session('permission_access');
                                            @endphp
                                            @if ($access['marketing-leads']['is_create'])
                                            <button id="button-add-member" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12">
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <table id="member_tables" class="table-data w-full display hover group">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th style="width: 50px;">NO</th>
                                                        <th>MEMBER</th>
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
                                    <form id="formAddMember" class="flex flex-col h-full" action="{{ route('leads-member-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="leads_guid_member" type="hidden" name="leads_guid_member" class="form-input mt-1 mb-1 {{ $errors->has('leads_guid_member') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-12">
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
                                    <form id="formEditMember" class="flex flex-col h-full" action="{{ route('leads-member-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="leads_guid_member_edit" type="hidden" name="leads_guid_member_edit" class="form-input mt-1 mb-1 {{ $errors->has('leads_guid_member') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="pic_guid" class="inline-block mb-2 text-base font-medium">Member<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('pic_member_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_member_edit" id="pic_member_edit">
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" name="pic_member_past" id="pic_member_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                                                    @error('pic_member_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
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
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-9">
                                        <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium">
                                            General Information
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Member</div>
                                            <label id="pic_member_view">-</label>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="member">Cancel</button>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB DOCMENT -->
                            <div id="document_tab" class="{{ session('section') == 'document' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-document">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <h4>Document</h4>
                                        </div>
                                        <div class="flex justify-end">
                                            @php
                                            $access = session('permission_access');
                                            @endphp
                                            @if ($access['marketing-leads']['is_create'])
                                            <button id="button-add-document" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                            @endif
                                        </div>
                                    </div>
                                    <div id="list-document" class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mt-8">
                                        <div class="col-span-12 text-center text-lg">
                                            <label class="text-slate-400">No document available</label>
                                        </div>
                                    </div>
                                </div>
                                <div id="add-document" class="hidden">
                                    <form id="formAddDocument" class="flex flex-col h-full" action="{{ route('leads-document-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input value="{{ $data->guid }}" id="leads_guid_document" type="hidden" name="leads_guid_document" class="form-input mt-1 mb-1 {{ $errors->has('leads_document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="title_document" class="inline-block mb-2 text-base font-medium">Title<span class="text-red-400 ">*</span></label>
                                                    <input id="title_document" type="text" name="title_document" class="form-input mt-1 mb-1 {{ $errors->has('title_document') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                                    @error('title_document')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <label for="type_document" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_document" id="type_document">
                                                    @foreach($typeDocument as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('type_document')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="leads_status" class="inline-block mb-2 text-base font-medium">Sender</label>
                                                    <select value="{{ old('sender_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="sender_guid" id="sender_guid">
                                                        <option value="">- No selected -</option>
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('sender_guid')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="send_date" class="inline-block mb-2 text-base font-medium">Send Date</label>
                                                    <input type="text" name="send_date" id="send_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date" disabled>
                                                    @error('send_date')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="url_document" class="inline-block mb-2 text-base font-medium">URL<span class="text-red-400 ">*</span></label>
                                                    <input id="url_document" type="text" name="url_document" class="form-input mt-1 mb-1 {{ $errors->has('url_document') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input URL">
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
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="title_document_edit" class="inline-block mb-2 text-base font-medium">Title<span class="text-red-400 ">*</span></label>
                                                    <input id="title_document_edit" type="text" name="title_document_edit" class="form-input mt-1 mb-1 {{ $errors->has('title_document_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                                    <input id="document_guid" type="hidden" name="document_guid" class="form-input mt-1 mb-1 {{ $errors->has('document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    <input value="{{ $data->guid }}" id="leads_guid_document_edit" type="hidden" name="leads_guid_document_edit" class="form-input mt-1 mb-1 {{ $errors->has('document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    @error('title_document_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <label for="type_document_edit" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_document_edit" id="type_document_edit">
                                                    @foreach($typeDocument as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('type_document_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="leads_status" class="inline-block mb-2 text-base font-medium">Sender</label>
                                                    <select value="{{ old('sender_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="sender_guid_edit" id="sender_guid_edit">
                                                        <option value="">- No selected -</option>
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('sender_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="send_date" class="inline-block mb-2 text-base font-medium">Send Date</label>
                                                    <input type="text" name="send_date_edit" id="send_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date" disabled>
                                                    @error('send_date_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="url_document_edit" class="inline-block mb-2 text-base font-medium">URL<span class="text-red-400 ">*</span></label>
                                                    <input id="url_document_edit" type="text" name="url_document_edit" class="form-input mt-1 mb-1 {{ $errors->has('url_document_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input URL">
                                                    @error('url_document_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="btn-cancel-document-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="document">Cancel</button>
                                            <button type="button" id="button-delete-document" class="text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20">Delete</button>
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
                                    <div class="flex justify-between items-center mb-8">
                                        <div class="text-lg font-medium relative">
                                            <h4>Notes</h4>
                                        </div>

                                        @php $access = session('permission_access'); @endphp
                                        @if ($access['marketing-leads']['is_create'])
                                        <button id="button-add-notes"
                                            class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100">
                                            <i class="align-bottom ri-add-line me-1"></i>
                                            <span class="d-none d-sm-inline-block">Add Data</span>
                                        </button>
                                        @endif
                                    </div>

                                    @if($notes->count() > 0)
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mt-8">
                                        @foreach($notes as $item)
                                        <div class="xl:col-span-6 md:col-span-6">
                                            <div class="w-full p-4 border rounded-md border-slate-200 dark:border-zink-500 flex flex-col">
                                                <div class="flex text-slate-600 text-sm mb-4">
                                                    <i data-lucide="user2" class="size-4 mr-1.5"></i>
                                                    <span>{{ $item->creator->name }}</span>
                                                </div>
                                                <div class="rich-text-content mb-4">
                                                    {!! $item->notes !!}
                                                </div>
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-2">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status
                                                                {{ $item->status->value3 == null ? 'bg-slate-100  dark:bg-slate-500/20' : '' }}
                                                                {{ $item->status->value2 == null ? 'text-slate-500' : '' }}"
                                                            @if($item->status->value3 && $item->status->value2) style="background-color: {{ $item->status->value3 }}; color: {{ $item->status->value2 }};"
                                                            @endif
                                                            >
                                                            @if($item->status->icon)
                                                            <i data-lucide="{{ $item->status->icon }}" class="size-3 mr-1.5"></i>
                                                            @endif
                                                            {{ $item->status->value1 }}
                                                        </span>
                                                        <div class="flex text-slate-400 text-sm">
                                                            <i data-lucide="calendar-clock" class="size-4 mr-1.5"></i>
                                                            <span>{{ $item->created_at->format('j M Y') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="flex justify-end">
                                                        <button type="button" data-guid="{{ $item->guid }}" class="button-edit-notes text-slate-500 btn text-xs bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20">Edit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="xl:col-span-12 md:col-span-12 text-lg text-center mt-4 mb-6">
                                            <label class="text-slate-400">No notes available</label>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div id="add-notes" class="hidden">
                                    <form id="formAddNotes" class="flex flex-col h-full" action="{{ route('leads-note-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-4">
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <label for="status_notes" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_notes" id="status_notes">
                                                    @foreach($statusNotes as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('status_notes')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <label for="title_document_edit" class="inline-block mb-2 text-base font-medium">Notes<span class="text-red-400 ">*</span></label>
                                                    <input value="{{ $data->guid }}" id="leads_guid_notes" type="hidden" name="leads_guid_notes" class="form-input mt-1 mb-1 {{ $errors->has('document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    <textarea class="ckeditor-classic w-full form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="notes" name="notes" rows="3"></textarea>
                                                    @error('notes')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="button-cancel-notes" data-cancel-tab-class="notes" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
                                    </form>
                                </div>
                                <div id="edit-notes" class="hidden">
                                    <form id="formEditNotes" class="flex flex-col h-full" action="{{ route('leads-note-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-4">
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <label for="status_notes_edit" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_notes_edit" id="status_notes_edit">
                                                    @foreach($statusNotes as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('status_notes_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <label for="title_document_edit" class="inline-block mb-2 text-base font-medium">Notes<span class="text-red-400 ">*</span></label>
                                                    <input value="{{ $data->guid }}" id="leads_guid_notes" type="hidden" name="leads_guid_notes" class="form-input mt-1 mb-1 {{ $errors->has('document_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    <input id="notes_guid" type="hidden" name="notes_guid" class="form-input mt-1 mb-1 {{ $errors->has('notes_guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    <textarea class="w-full form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="notes_edit" name="notes_edit" rows="3"></textarea>
                                                    @error('notes_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="button-cancel-edit-notes" data-cancel-tab-class="notes" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                                            <button type="button" id="button-delete-notes" class="text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20">Delete</button>
                                            <button id="button-edit-notes" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-edit-notes" class="hidden">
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
                                <label for="type_guid" class="inline-block mb-2 text-base font-medium">Type</label>
                                <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($types as $item)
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

        <div id="copy-toast" class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg text-sm hidden z-50">
            Link copied!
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
            var failedDataDocument = <?php echo json_encode(session('data_failed_document')); ?>;
            var failedDataEditDocument = <?php echo json_encode(session('data_failed_edit_document')); ?>;
            var failedDataNotes = <?php echo json_encode(session('data_failed_notes')); ?>;
            var failedDataEditNotes = <?php echo json_encode(session('data_failed_edit_notes')); ?>;
            var failedDataMember = <?php echo json_encode(session('data_failed_member')); ?>;
            var failedDataEditMember = <?php echo json_encode(session('data_failed_edit_member')); ?>;
            var picActivitySelected = null;
            var jobActivitySelected = null;
            var statusActivitySelected = null;
            var typeDocumentSelected = null;
            var senderSelected = null;
            var statusNotesSelected = null;
            var picMemberSelected = null;
            let editorInstance;
            let editorInstanceNotes;

            failedInsert();
            failedEdit();
            initialDataActivity();
            initialDataTableDocument()
            initialDataTableMember();

            //UPDATE MENJADI INPUT SAAT EDIT
            $('#button-edit').on('click', function(e) {
                e.preventDefault();

                //DESCRIPTION
                if ($('#description_edit').val() == '') {
                    $('#label-description').removeClass('hidden');
                }
                $('#div-main-description').removeClass('hidden');
                $('#div-description').addClass('hidden');
                $('#description_edit').removeClass('hidden');

                //office
                renderChoices('office_guid', 'Select Office', false, $('#office_guid').val());
                $('#div-office').addClass('hidden');
                $('#office_guid').removeClass('hidden');
                $('#div-detail-office').addClass('hidden');
                $('#column-office').removeClass('xl:col-span-1 md:col-span-1').addClass('xl:col-span-2 md:col-span-2');

                //PIC
                renderChoices('pic_guid', 'Select PIC', false, $('#pic_guid').val());
                $('#div-pic').addClass('hidden');
                $('#pic_guid').removeClass('hidden');
                $('#div-detail-pic').addClass('hidden');
                $('#column-pic').removeClass('xl:col-span-1 md:col-span-1').addClass('xl:col-span-2 md:col-span-2');

                //NETWORK
                renderChoices('network_guid', 'Select Network', false, $('#network_guid').val());
                $('#div-network').addClass('hidden');
                $('#network_guid').removeClass('hidden');
                $('#div-detail-network').addClass('hidden');
                $('#column-network').removeClass('xl:col-span-1 md:col-span-1').addClass('xl:col-span-2 md:col-span-2');

                //CLIENT
                renderChoices('client_guid', 'Select Client', false, $('#client_guid').val());
                $('#div-client').addClass('hidden');
                $('#client_guid').removeClass('hidden');
                $('#div-detail-client').addClass('hidden');
                $('#column-client').removeClass('xl:col-span-1 md:col-span-1').addClass('xl:col-span-2 md:col-span-2');

                //COMPANY
                renderChoices('company_guid', 'Select Company', false, $('#company_guid').val());
                $('#div-company').addClass('hidden');
                $('#company_guid').removeClass('hidden');
                $('#div-detail-company').addClass('hidden');
                $('#column-company').removeClass('xl:col-span-1 md:col-span-1').addClass('xl:col-span-2 md:col-span-2');

                //STATUS
                renderChoices('leads_status', 'Select Status', false, $('#leads_status').val());
                $('#div-dropdown-status').addClass('hidden');
                $('#leads_status').removeClass('hidden');

                //CATEGORY
                renderChoices('leads_category', 'Select Category', false, $('#leads_category').val());
                $('#div-dropdown-category').addClass('hidden');
                $('#leads_category').removeClass('hidden');

                //START DATE
                $('#div-start-date').addClass('hidden');
                $('#div-input-start-date').removeClass('hidden');
                flatpickr("#start_date", {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d",
                    defaultDate: new Date("{{ $data->start_date }}")
                });

                //END DATE
                $('#div-end-date').addClass('hidden');
                $('#div-input-end-date').removeClass('hidden');
                flatpickr("#end_date", {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d",
                    defaultDate: new Date("{{ $data->end_date }}")
                });

                //END DATE
                $('#div-deal-date').addClass('hidden');
                $('#div-input-deal-date').removeClass('hidden');
                flatpickr("#deal_date", {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d",
                    defaultDate: new Date("{{ $data->deal_date }}")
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

            //UPDATE CATEGORY
            $('.leads_category').on('click', function(e) {
                e.preventDefault();

                $('#leads_category').val($(this).val());
                setTimeout(function() {
                    $('#formEdit')[0].submit();
                }, 500);
            });

            //UPDATE STATUS
            $('.leads_status').on('click', function(e) {
                e.preventDefault();

                $('#leads_status').val($(this).val());
                setTimeout(function() {
                    $('#formEdit')[0].submit();
                }, 500);
            });

            // ENABLE DEAL DATE
            $('#leads_status').on('change', function() {
                if ($(this).val() == 64) {
                    $('#deal_date').prop('disabled', false);

                    flatpickr(document.getElementById("deal_date"), {
                        altInput: true,
                        altFormat: "d M Y",
                        dateFormat: "Y-m-d"
                    });
                } else {
                    $('#deal_date').prop('disabled', true);

                    $('#deal_date').val('');
                    flatpickr(document.getElementById("deal_date"), {
                        altInput: true,
                        altFormat: "d M Y",
                        dateFormat: "Y-m-d"
                    });
                }
            });

            //HIDE SHOW DESCRIPTION
            $('#toggle-description').on('click', function(e) {
                e.preventDefault();
                if ($('#description').hasClass('max-h-[100px]')) {
                    $('#description').removeClass('max-h-[100px] overflow-hidden');
                    $('#toggle-description').text('Less More')
                } else {
                    $('#description').addClass('max-h-[100px] overflow-hidden');
                    $('#toggle-description').text('Show More')
                }
            });

            //LEADS ACTIVITY
            /** SHOW LIST DATA */
            function initialDataActivity(picSelected = null, statusSelected = null, jobSelected = null) {
                $('#list-activity').empty();
                $.ajax({
                    url: "{{ route('leads-activity-dropdown-data', ['guid' => $data->guid]) }}",
                    method: 'GET',
                    success: function(response) {
                        if (response.data.length > 0) {

                            response.data.forEach((item, index) => {
                                let html = '';
                                let initial = inisial(item.pic.name);
                                let startDate = new Date(item.start_date.replace(' ', 'T'));
                                let endDate = new Date(item.end_date);
                                let startDateTumline = startDate.toLocaleString('en-GB', {
                                    day: '2-digit',
                                    month: 'short',
                                }).replace(',', '');

                                let yearTimeline = startDate.toLocaleString('en-GB', {
                                    year: 'numeric',
                                }).replace(',', '');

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

                                if (index == response.data.length - 1) {
                                    html = `
                                            <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                                <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                                        <div class="text-slate-400 font-medium text-lg">${startDateTumline}</div>
                                                        <div class="text-slate-400 text-sm">${yearTimeline}</div>
                                                </div>
                                                <div class="xl:col-span-10 md:col-span-10 flex">
                                                    <div class="relative ltr:pl-6 rtl:pr-6 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5">
                                                    </div>
                                                    <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                                        <div class="p-2">
                                                            <div class="flex justify-between">
                                                                <div class="flex flex-col justify-start">
                                                                    <h6 title="${item.title}">${item.title}</h6>
                                                                </div>
                                                                <div class="flex flex-col items-end">
                                                                </div>
                                                            </div>
                                                            ${item.description != null ? `
                                                                <div class="text-sm text-slate-500 overflow-hidden mt-2">
                                                                    <div id="description${index}" class="rich-text-content truncate max-h-[18px] max-w-[500px]">
                                                                        ${item.description}
                                                                    </div>
                                                                </div>
                                                                ${item.description.replace(/<[^>]*>/g, '').trim().length > 50 ? `
                                                                    <div><button id="toggle-description${index}" type="button" class="toggle-description text-blue-500 items-left text-xs font-medium hover:underline" data-index="${index}">Show More</button></div>
                                                                ` : ''}
                                                            ` : ''}
                                                            <div class="flex justify-between mt-2">
                                                                <div class="flex justify-start space-x-2">
                                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status
                                                                        ${item.type.value3 != null ? '' : 'bg-slate-100 dark:bg-slate-500/20 '}
                                                                        ${item.type.value2 != null ? item.type.value2 : 'text-slate-500'}"
                                                                        ${item.type.value2 != null ? 'style="background-color:' + item.type.value3 + '; color:' + item.type.value2 + ';"' : ''}>
                                                                        ${item.type.icon != null ? `<i data-lucide="${item.type.icon}" class="size-3 mr-1.5"></i>` : ''}
                                                                        ${item.type.value1}
                                                                    </span>
                                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status
                                                                        ${item.status.value3 != null ? '' : 'bg-slate-100 dark:bg-green-500/20 '}
                                                                        ${item.status.value2 != null ? item.status.value2 : 'text-slate-500'}"
                                                                        ${item.status.value2 != null ? 'style="background-color:' + item.status.value3 + '; border-color:' + item.status.value3 + '; color:' + item.status.value2 + ';"' : ''}>
                                                                        ${item.status.icon != null ? `<i data-lucide="${item.status.icon}" class="size-3 mr-1.5"></i>` : ''}
                                                                        ${item.status.value1}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                            <div class="flex justify-between items-center">
                                                                <div class="flex justify-start space-x-2">
                                                                    <div class="flex text-slate-400 text-sm">
                                                                        <i data-lucide="user2" class="size-4 mr-1.5"></i>
                                                                        <span>${item.pic.name}</span>
                                                                    </div>
                                                                    <div class="flex text-slate-400 text-sm">
                                                                        <i data-lucide="calendar-clock" class="size-4 mr-1.5"></i>
                                                                        <span>${startDate + ' - ' + endDate}</span>
                                                                    </div>
                                                                </div>
                                                            <div class="flex justify-end">
                                                                <button type="button" data-guid="${item.guid}" class="button-edit-activity text-slate-500 btn text-xs bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20">Edit</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>`;
                                } else {

                                    html = `
                                            <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                                <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                                        <div class="text-slate-400 font-medium text-lg">${startDateTumline}</div>
                                                        <div class="text-slate-400 text-sm">${yearTimeline}</div>
                                                </div>
                                                <div class="xl:col-span-10 md:col-span-10 flex">
                                                    <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                                    </div>
                                                    <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                                        <div class="p-2">
                                                            <div class="flex justify-between">
                                                                <div class="flex flex-col justify-start">
                                                                    <h6 title="${item.title}">${item.title}</h6>
                                                                </div>
                                                                <div class="flex flex-col items-end">
                                                                </div>
                                                            </div>
                                                            ${item.description != null ? `
                                                                <div class="text-sm text-slate-500 overflow-hidden mt-2">
                                                                    <div id="description${index}" class="rich-text-content truncate max-h-[18px] max-w-[500px]">
                                                                        ${item.description}
                                                                    </div>
                                                                </div>
                                                                ${item.description.replace(/<[^>]*>/g, '').trim().length > 50 ? `
                                                                    <div><button id="toggle-description${index}" type="button" class="toggle-description text-blue-500 items-left text-xs font-medium hover:underline" data-index="${index}">Show More</button></div>
                                                                ` : ''}
                                                            ` : ''}
                                                            <div class="flex justify-between mt-2">
                                                                <div class="flex justify-start space-x-2">
                                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status
                                                                        ${item.type.value3 != null ? '' : 'bg-slate-100 border-slate-400 dark:bg-slate-500/20 '}
                                                                        ${item.type.value2 != null ? item.type.value2 : 'text-slate-500'}"
                                                                        ${item.type.value2 != null ? 'style="background-color:' + item.type.value3 + '; border-color:' + item.type.value3 + '; color:' + item.type.value2 + ';"' : ''}>
                                                                        ${item.type.icon != null ? `<i data-lucide="${item.type.icon}" class="size-3 mr-1.5"></i>` : ''}
                                                                        ${item.type.value1}
                                                                    </span>
                                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status
                                                                        ${item.status.value3 != null ? '' : 'bg-slate-100 dark:bg-green-500/20 '}
                                                                        ${item.status.value2 != null ? item.status.value2 : 'text-slate-500'}"
                                                                        ${item.status.value2 != null ? 'style="background-color:' + item.status.value3 + '; border-color:' + item.status.value3 + '; color:' + item.status.value2 + ';"' : ''}>
                                                                        ${item.status.icon != null ? `<i data-lucide="${item.status.icon}" class="size-3 mr-1.5"></i>` : ''}
                                                                        ${item.status.value1}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                            <div class="flex justify-between items-center">
                                                                <div class="flex justify-start space-x-2">
                                                                    <div class="flex text-slate-400 text-sm">
                                                                        <i data-lucide="user2" class="size-4 mr-1.5"></i>
                                                                        <span>${item.pic.name}</span>
                                                                    </div>
                                                                    <div class="flex text-slate-400 text-sm">
                                                                        <i data-lucide="calendar-clock" class="size-4 mr-1.5"></i>
                                                                        <span>${startDate + ' - ' + endDate}</span>
                                                                    </div>
                                                                </div>
                                                            <div class="flex justify-end">
                                                                <button type="button" data-guid="${item.guid}" class="button-edit-activity text-slate-500 btn text-xs bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20">Edit</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>`;
                                }

                                $('#list-activity').append(html);
                                lucide.createIcons();
                                tippy('[data-tooltip]', {
                                    content(reference) {
                                        return reference.getAttribute('data-tooltip-content');
                                    }
                                });
                            });
                        } else {
                            $('#list-activity').append('<div class="xl:col-span-12 md:col-span-12 text-lg text-center mt-2 mb-4"> <label class="text-slate-400">No activity available</label> </div>');
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            /** HIDE SHOW DESCRIPTION */
            $(document).on('click', '.toggle-description', function(e) {
                e.preventDefault();
                const index = $(this).data('index');
                if ($('#description' + index).hasClass('max-h-[18px]')) {
                    $('#description' + index).removeClass('truncate max-h-[18px]');
                    $('#toggle-description' + index).text('Less More')
                } else {
                    $('#description' + index).addClass('truncate max-h-[18px]');
                    $('#toggle-description' + index).text('Show More')
                }
            });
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
                renderChoices('type_activity', 'Select Job', false, jobActivitySelected);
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
                        renderChoices("type_activity_edit", 'Select Status', false, response.data.type_activity_id);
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

            //LEADS MEMBER
            /** SHOW DATATABLE */
            function initialDataTableMember() {

                let url = "{{ route('leads-member-datatable-data') }}";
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
                            return data['leads_member'] != null ? data['leads_member']['name'] : '-';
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
                                                        <a data-guid="${data['pic_guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                            }


                            if (access['marketing-leads']['is_update']) {
                                html += `<li>
                                                        <a data-guid="${data['pic_guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                            }

                            if (access['marketing-leads']['is_delete']) {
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
                renderChoices('pic_member', 'Select Member', false, picMemberSelected);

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
                var route = "{{ route('leads-member-detail-data', ['leads_guid' => $data->guid, 'pic_guid' => 'PIC']) }}".replace('PIC', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#pic_member_past').val(response.data.pic_guid);
                        renderChoices('pic_member_edit', 'Select Member', false, response.data.pic_guid);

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
                var route = "{{ route('leads-member-delete-data', ['leads_guid' => $data->guid, 'pic_guid' => 'PIC']) }}".replace('PIC', guid);

                var routeDelete = "{{ route('leads-member-delete-data', ['leads_guid' => $data->guid, 'pic_guid' => 'PIC']) }}".replace('PIC', guid);
                var redirectRoute = "{{  route('leads-view-page', ['guid' => $data->guid]) }}";

                swalV2(routeDelete, redirectRoute);
            });

            /** LOAD VIEW DATA */
            $("#member_tables").on('click', '.view-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                var route = "{{ route('leads-member-detail-data', ['leads_guid' => $data->guid, 'pic_guid' => 'PIC']) }}".replace('PIC', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#pic_member_view').text(response.data.leads_member.name);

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

            //LEADS DOCUMENT
            /** SHOW DATATABLE */
            function initialDataTableDocument() {
                $('#list-document').empty();
                $.ajax({
                    url: "{{ route('leads-document-dropdown-data', ['guid' => $data->guid]) }}",
                    method: 'GET',
                    success: function(response) {
                        if (response.data.length > 0) {

                            response.data.forEach(item => {
                                let html = '';
                                let sendDate = item.send_date != null ? new Date(item.send_date.replace(' ', 'T')) : null;

                                if (sendDate) {
                                    sendDate = sendDate.toLocaleString('en-GB', {
                                        day: '2-digit',
                                        month: 'short',
                                        year: 'numeric',
                                    }).replace(',', '');
                                }

                                html = `
                                    <div class="xl:col-span-12 md:col-span-12">
                                        <div class="w-full mb-2 border rounded-md border-slate-200 dark:border-zink-500 flex flex-col">
                                            <div class="p-2 flex justify-between mb-4">
                                                <div class="flex flex-col justify-start">
                                                    <h6 class="max-w-[300px] truncate" title="${item.title}">${item.title}</h6>
                                                    <div class="flex space-x-2 items-center">
                                                        <a href="${item.url_document}" target="_blank" class="truncate max-w-[300px] max-h-[30px] text-blue-500 text-xs underline break-words mt-1">
                                                            ${item.url_document}
                                                        </a>
                                                        <i data-tooltip="default" data-tooltip-content="copy link"  data-url="${item.url_document}" class="copy-link ri ri-attachment-2 size-6 cursor-pointer"></i>
                                                    </div>
                                                </div>
                                                <div class="flex flex-col items-end">
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-2">
                                                        <div class="flex text-slate-400 text-sm">
                                                            <i data-lucide="user2" class="size-4 mr-1.5"></i>
                                                            <span>${item.sender != null ? item.sender.name : '-'}</span>
                                                        </div>
                                                    <div class="flex text-slate-400 text-sm">
                                                        <i data-lucide="calendar-clock" class="size-4 mr-1.5"></i>
                                                        <span>${sendDate ?? '-'}</span>
                                                    </div>
                                                </div>
                                                <div class="flex justify-end">
                                                    <button type="button" data-guid="${item.guid}" class="button-edit-document text-slate-500 btn text-xs bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20">Edit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>`;

                                $('#list-document').append(html);
                                lucide.createIcons();
                                tippy('[data-tooltip]', {
                                    content(reference) {
                                        return reference.getAttribute('data-tooltip-content');
                                    }
                                });
                            });
                        } else {
                            $('#list-document').append('<div class="xl:col-span-12 md:col-span-12 text-lg text-center mt-2 mb-4"> <label class="text-slate-400">No document available</label> </div>');
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            /** COPY LINK */
            $(document).on('click', '.copy-link', function() {
                const url = $(this).data('url');
                if (!url) return;

                navigator.clipboard.writeText(url)
                    .then(() => {
                        Toastify({
                            text: 'Link copied',
                            duration: 4000,
                            gravity: "bottom",
                            position: "right",
                            close: true,
                            escapeMarkup: false,
                            style: {
                                background: "rgba(0, 0, 0, 0.85)",
                                color: "#fff",
                                width: "300px",
                                maxWidth: "90%",
                                borderRadius: "8px",
                                padding: "10px",
                                fontSize: "14px",
                                display: "flex",
                                alignItems: "center",
                                justifyContent: "space-between",
                            }
                        }).showToast();
                    })
                    .catch(() => {
                        alert("Gagal menyalin link.");
                    });
            });

            /** ENABLE DATE */
            $('#sender_guid').on('change', function() {
                if($(this).val() != null && $(this).val() != ""){
                    $('#send_date').prop('disabled', false);

                    flatpickr(document.getElementById("send_date"), {
                        altInput: true,
                        altFormat: "d M Y",
                        dateFormat: "Y-m-d"
                    });
                }
                else{
                    $('#send_date').val("");
                    $('#send_date').prop('disabled', true);
                    
                    flatpickr(document.getElementById("send_date"), {
                        altInput: true,
                        altFormat: "d M Y",
                        dateFormat: "Y-m-d"
                    });
                }
            });

            $('#sender_guid_edit').on('change', function() {
                if($(this).val() != null && $(this).val() != ""){
                    $('#send_date_edit').prop('disabled', false);

                    flatpickr(document.getElementById("send_date_edit"), {
                        altInput: true,
                        altFormat: "d M Y",
                        dateFormat: "Y-m-d"
                    });
                }
                else{
                    $('#send_date_edit').val("");
                    $('#send_date_edit').prop('disabled', true);
                    
                    flatpickr(document.getElementById("send_date_edit"), {
                        altInput: true,
                        altFormat: "d M Y",
                        dateFormat: "Y-m-d"
                    });
                }
            });
            //END

            /** SHOW DIV ADD */
            function openAddDocument() {
                renderChoices('type_document', 'Select Type', false, typeDocumentSelected);
                renderChoices('sender_guid', 'Select Sender', true, senderSelected);

                $('#main-document').addClass('hidden');
                $('#add-document').removeClass('hidden');
            }

            $('#button-add-document').on('click', function(e) {
                e.preventDefault();
                openAddDocument();
            });

            /** LOAD EDIT DATA */
            $(document).on('click', '.button-edit-document', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                var route = "{{ route('leads-document-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#document_guid').val(response.data.guid);
                        $('#button-delete-document').data('guid', response.data.guid);
                        $('#title_document_edit').val(response.data.title);
                        $('#url_document_edit').val(response.data.url_document);
                        renderChoices('type_document_edit', 'Select Type', false, response.data.type_document_id);
                        renderChoices('sender_guid_edit', 'Select Sender', true, response.data.sender_guid);


                        if (response.data.send_date != null) {

                            $('#send_date_edit').prop('disabled', false);

                            let date = response.data.send_date;
                            const datePicker = document.getElementById("send_date_edit");
                            datePicker.value = date;
                            flatpickr(datePicker, {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });

                        } else {
                            $('#send_date_edit').prop('disabled', true);
                            $('#send_date_edit').val('');
                            const datePicker = document.getElementById("send_date_edit");
                            flatpickr(datePicker, {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d",
                            });

                        }

                        $('#main-document').addClass('hidden');
                        $('#edit-document').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOAD DELETE DATA */
            $("#button-delete-document").on('click', function(e) {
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
                        $('#document_view').text(response.data.title_document);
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
            /** SHOW DIV ADD */
            function openAddNotes() {
                renderChoices('status_notes', 'Select Status', false, statusNotesSelected);

                $('#main-notes').addClass('hidden');
                $('#add-notes').removeClass('hidden');
            }

            $('#button-add-notes').on('click', function(e) {
                e.preventDefault();

                openAddNotes();
            });

            /** SHOW DIV EDIT */
            $('.button-edit-notes').on('click', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                var route = "{{ route('leads-note-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#button-delete-notes').data('guid', guid);
                        $('#notes_guid').val(response.data.guid);

                        if (editorInstanceNotes) {
                            if (response.data.notes) {
                                editorInstanceNotes.setData(response.data.notes);
                            } else {
                                editorInstanceNotes.setData('');
                            }
                        } else {
                            ClassicEditor
                                .create(document.querySelector('#notes_edit'))
                                .then(editor => {
                                    editorInstanceNotes = editor;

                                    if (response.data.notes) {
                                        editor.setData(response.data.notes);
                                    } else {
                                        editor.setData('');
                                    }
                                })
                                .catch(error => {
                                    console.error(error);
                                });
                        }

                        renderChoices("status_notes_edit", 'Select Status', false, response.data.status_notes_id);

                        $('#main-notes').addClass('hidden');
                        $('#edit-notes').removeClass('hidden');
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOADING DISABLED BUTTON */
            $('#formAddNotes').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-save-notes').classList.remove('hidden');
                $('#button-save-notes').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);

            });

            $('#formEditNotes').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-edit-notes').classList.remove('hidden');
                $('#button-edit-notes').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);

            });

            /** LOAD DELETE DATA */
            $("#button-delete-notes").on('click', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                var routeDelete = "{{  route('leads-note-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                var redirectRoute = "{{  route('leads-view-page', ['guid' => $data->guid]) }}";

                swalV2(routeDelete, redirectRoute);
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
                    jobActivitySelected = failedDataActivity['type_activity'];
                    picActivitySelected = failedDataActivity['pic_activity'];

                    openAddActivity();
                } else if (failedDataDocument) {
                    $('#title_document').val(failedDataDocument['title_document']);
                    $('#url_document').val(failedDataDocument['url_document']);


                    if (failedDataDocument['sender_guid']) {
                        let date = failedDataDocument['send_date'];
                        $('#send_date').prop('disabled', false);
                        const datePicker = document.getElementById("send_date");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            enableTime: true,
                            altInput: true,   
                            altFormat: "d M Y",
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

                    typeDocumentSelected = failedDataDocument['type_document'];
                    senderSelected = failedDataDocument['sender_guid'];

                    openAddDocument();
                } else if (failedDataNotes) {
                    $('#notes').val(failedDataNotes['notes']);

                    statusNotesSelected = failedDataNotes['status_notes'];

                    openAddNotes();
                }
                else if (failedDataMember) {
                    $('#leads_guid_member').val(failedDataMember['leads_guid_member']);

                    picMemberSelected = failedDataMember['[pic_member]'];

                    openAddMember();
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

                    renderChoices("type_activity_edit", 'Select Job', false, failedDataEditActivity['type_activity_edit']);
                    renderChoices("status_activity_edit", 'Select Status', false, failedDataEditActivity['status_activity_edit']);
                    renderChoices("pic_activity_edit", 'Select PIC', false, failedDataEditActivity['pic_activity_edit']);

                    $('#main-activity').addClass('hidden');
                    $('#edit-activity').removeClass('hidden');
                } else if (failedDataEditDocument) {
                    $('#document_guid').val(failedDataEditDocument['document_guid']);
                    $('#title_document_edit').val(failedDataEditDocument['title_document_edit']);
                    $('#url_document_edit').val(failedDataEditDocument['url_document_edit']);


                    if (failedDataEditDocument['send_date_edit']) {
                        $('#send_date_edit').prop('disabled', false);

                        let date = failedDataEditDocument['send_date_edit'];

                        const datePicker = document.getElementById("send_date_edit");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            enableTime: true,
                            altFormat: "d M Y",
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    } else {
                        $('#send_date_edit').val('');
                        $('#send_date_edit').prop('disabled', true);
                    }

                    renderChoices('type_document_edit', 'Select Type', false, failedDataEditDocument['type_document_edit']);
                    renderChoices('sender_guid_edit', 'Select Sender', true, failedDataEditDocument['sender_guid_edit']);

                    $('#main-document').addClass('hidden');
                    $('#edit-document').removeClass('hidden');
                } else if (failedDataEditNotes) {
                    $('#notes_guid').val(failedDataEditNotes['notes_guid']);

                    renderChoices('status_notes', 'Select Status', false, failedDataEditNotes['status_notes_edit']);

                    if (editorInstanceNotes) {
                        if (response.data.notes) {
                            editorInstanceNotes.setData(failedDataEditNotes['notes_edit']);
                        } else {
                            editorInstanceNotes.setData('');
                        }
                    } else {
                        ClassicEditor
                            .create(document.querySelector('#notes_edit'))
                            .then(editor => {
                                editorInstanceNotes = editor;

                                if (response.data.notes) {
                                    editor.setData(failedDataEditNotes['notes_edit']);
                                } else {
                                    editor.setData('');
                                }
                            })
                            .catch(error => {
                                console.error(error);
                            });
                    }

                    $('#main-notes').addClass('hidden');
                    $('#edit-notes').removeClass('hidden');
                }
                else if(failedDataEditMember){
                    $('#pic_member_past').val(failedDataEditMember["pic_member_past"]);
                    renderChoices('pic_member_edit', 'Select Member', false, failedDataEditMember["pic_member_edit"]);

                    $('#main-member').addClass('hidden');
                    $('#edit-member').removeClass('hidden');
                }
            }

            //AGAR BISA DIAKSES DARI EXTERNAL FILE
            window.openModalFilter = openModalFilter;
        });
    </script>
    @endpush
</x-app-layout>