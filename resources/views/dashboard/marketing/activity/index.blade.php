<x-app-layout>
    @section('title', 'Activity')

    @push('page-css')
    <style>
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
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card">
            <div class="card-body">
                <div class="grid grid-cols-1 gap-x-5 md:col-span-12 xl:grid-cols-12">
                    <div class="xl:col-span-12 md:col-span-12 mb-4">
                        <div class="flex justify-between">
                            <div class="flex justify-start space-x-2">
                                <form id="formGroupBy" class="flex flex-col h-full" action="{{ route('activity-view-data') }}" method="GET">
                                    <div class="relative dropdown">
                                        <button type="button" class="text-white dropdown-toggle btn flex items-center text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10" id="dropdownMenuButton" data-bs-toggle="dropdown"><span class="d-none d-sm-inline-block">Group By</span> <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>

                                        <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdownMenuButton">
                                            <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'leads_number' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                                <button type="button" name="group_by" value="leads_number" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                    Leads
                                                </button>
                                            </li>
                                            <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'pic' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                                <button type="button" name="group_by" value="pic" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                    PIC
                                                </button>
                                            </li>
                                            <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'type' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                                <button type="button" name="group_by" value="type" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                    Type
                                                </button>
                                            </li>
                                            <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'status' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                                <button type="button" name="group_by" value="status" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                    Status
                                                </button>
                                            </li>
                                            <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'start_date' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                                <button type="button" name="group_by" value="start_date" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                    Start Date
                                                </button>
                                            </li>
                                            <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'end_date' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                                <button type="button" name="group_by" value="end_date" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                    End Date
                                                </button>
                                            </li>
                                            <li class="mt-2 border-t border-slate-200 dark:text-zink-200 hover:bg-slate-100 dark:border-zink-500">
                                                <button type="reset" class="px-4 py-1.5 w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                    Reset
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                    <div>
                                        <input id="group_by" type="hidden" name="group_by" value="{{ $dataGroup }}" class="form-input mt-1 mb-1 {{ $errors->has('group_by') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                        <input id="type_filter" type="hidden" name="type" class="form-input mt-1 mb-1 {{ $errors->has('type') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                        <input id="leads_filter" type="hidden" name="leads" class="form-input mt-1 mb-1 {{ $errors->has('leads') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                        <input id="pic_filter" type="hidden" name="pic" class="form-input mt-1 mb-1 {{ $errors->has('pic') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                        <input id="status_filter" type="hidden" name="status" class="form-input mt-1 mb-1 {{ $errors->has('status') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                    </div>
                                </form>
                                <button id="filterBtnWrapper" data-modal-target="filterModal" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                            </div>
                            <div class="flex justify-end">
                                @if($is_filter)
                                <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center">
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="xl:col-span-12 md:col-span-12">
                        @if(!$dataGroup)
                        @if($data->count() > 0)
                        <table class="w-full">
                            <thead class="ltr:text-left rtl:text-right">
                                <tr>
                                    <th class="px-3.5 py-2.5 font-semibold text-slate-500">Title</th>
                                    <th class="px-3.5 py-2.5 font-semibold text-slate-500">Type</th>
                                    <th class="px-3.5 py-2.5 font-semibold text-slate-500">Leads</th>
                                    <th class="px-3.5 py-2.5 font-semibold text-slate-500">PIC</th>
                                    <th class="px-3.5 py-2.5 font-semibold text-slate-500">Start Date</th>
                                    <th class="px-3.5 py-2.5 font-semibold text-slate-500">Due Date</th>
                                    <th class="px-3.5 py-2.5 font-semibold text-slate-500">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                <tr class="relative rounded-md after:absolute after:border-2.5 after:left-0 after:top-0 after:bottom-0 after:border-transparent [&.active]:after:border-orange-500 active">
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 rounded">
                                        <h6 class="dark:text-zink-100 max-w-[300px] break-words">{{ $item->title }}</h6>
                                        <div id="description-{{ $loop->index}}" class="rich-text-content text-xs text-slate-500 dark:text-zink-200 max-h-[18px] truncate xl:max-w-[280px] md:max-w-[250px]"> {!! $item->description !!} </div>
                                        @if(Str::length($item->description) > 100)<button data-index="{{ $loop->index}}" id="toggle-description-{{ $loop->index}}" class="toggle-description text-blue-500 text-xs items-left font-medium hover:underline">Show More</button>@endif
                                    </td>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status
                                                                        {{ $item->type->value3 == null ? 'bg-slate-100  dark:bg-slate-500/20' : '' }}
                                                                        {{ $item->type->value2 == null ? 'text-slate-500' : '' }}"
                                            @if($item->type->value3 && $item->type->value2) style="background-color: {{ $item->type->value3 }}; color: {{ $item->type->value2 }};"
                                            @endif
                                            >
                                            @if($item->type->icon)
                                            <i data-lucide="{{ $item->type->icon }}" class="size-3 mr-1.5"></i>
                                            @endif
                                            {{ $item->type->value1 }}
                                        </span>
                                    </td>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 grow">
                                        <h6 class="mb-1">{{ $item->leads->leads_name }}</h6>
                                        <p class="text-slate-400 dark:text-zink-200">{{ $item->leads->leads_number }}</p>
                                    </td>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                        <h6 class="mb-1">{{ $item->pic->name }}</h6>
                                        <p class="text-slate-400 dark:text-zink-200">{{ $item->pic->position->position_name }}</p>
                                    </td>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ \Carbon\Carbon::parse($item->start_date)->format('d M Y') }}</td>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ \Carbon\Carbon::parse($item->end_date)->format('d M Y') }}</td>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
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
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                        <div class="text-center mt-8 mb-8 text-lg text-center text-slate-400">
                            No activity available
                        </div>
                        @endif
                        @else
                        @foreach($data as $groupIndex => $item)
                        <table class="w-full mb-4">
                            <thead class="ltr:text-left rtl:text-right">
                                <tr>
                                    <th class="{{ $item['text-color'] == null ? 'text-slate-400' : '' }} text-lg font-semibold"
                                        @if($item['text-color']) style="color: {{ $item['text-color'] }}; width: 30%;" @endif>
                                        <div class="flex space-x-2">
                                            <button type="button" class="toggle-button" data-index="{{ $loop->iteration }}">
                                                <i class="icon" data-lucide="chevron-down"></i>
                                            </button>
                                            <span>
                                                @if($dataGroup != 'start_date' && $dataGroup != 'end_date')
                                                {{ $item['title-group'] }}
                                                @else
                                                {{ \Carbon\Carbon::parse($item['title-group'])->format('d M Y') }}
                                                @endif
                                            </span>
                                        </div>
                                    </th>
                                    <th style="width: 10%;" class="px-3.5 py-2.5 font-semibold text-slate-500">Type</th>
                                    <th style="width: 12%;" class="px-3.5 py-2.5 font-semibold text-slate-500">Leads</th>
                                    <th style="width: 18%;" class="px-3.5 py-2.5 font-semibold text-slate-500">PIC</th>
                                    <th style="width: 10%;" class="px-3.5 py-2.5 font-semibold text-slate-500">Start Date</th>
                                    <th style="width: 10%;" class="px-3.5 py-2.5 font-semibold text-slate-500">Due Date</th>
                                    <th style="width: 10%;" class="px-3.5 py-2.5 font-semibold text-slate-500">Status</th>
                                </tr>
                            </thead>
                            <tbody id="dropdown-{{ $loop->iteration }}">
                                <tr>
                                    <td colspan="7" class="p-0">
                                        <div class="ml-7">
                                            <table class="w-full">
                                                <tbody>
                                                    @foreach($item['activity_list'] as $activityIndex => $activity)
                                                    @php
                                                    $index = $groupIndex . '-' . $activityIndex;
                                                    @endphp
                                                    <tr class="relative rounded-md after:absolute after:border-2.5 after:left-0 after:top-0 after:bottom-0 after:border-transparent [&.active]:after:border-orange-500 active">
                                                        <td style="width: 28%;" class="pl-8 px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                            <h6 class="dark:text-zink-100 max-w-[300px] break-words">{{ $activity->title }}</h6>
                                                            <div id="description-{{ $index}}" class="rich-text-content text-xs text-slate-500 dark:text-zink-200 max-h-[18px] truncate xl:max-w-[280px] md:max-w-[250px]"> {!! $activity->description !!} </div>
                                                            @if(Str::length($activity->description) > 100)<button data-index="{{ $index}}" id="toggle-description-{{ $index}}" class="toggle-description text-blue-500 text-xs items-left font-medium hover:underline">Show More</button>@endif
                                                        </td>
                                                        <td style="width: 11%;" class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status
                                                                                {{ $activity->type->value3 == null ? 'bg-slate-100  dark:bg-slate-500/20' : '' }}
                                                                                {{ $activity->type->value2 == null ? 'text-slate-500' : '' }}"
                                                                @if($activity->type->value3 && $activity->type->value2) style="background-color: {{ $activity->type->value3 }}; color: {{ $activity->type->value2 }};"
                                                                @endif
                                                                >
                                                                @if($activity->type->icon)
                                                                <i data-lucide="{{ $activity->type->icon }}" class="size-3 mr-1.5"></i>
                                                                @endif
                                                                {{ $activity->type->value1 }}
                                                            </span>
                                                        </td>
                                                        <td style="width: 12%;" class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                            <h6 class="mb-1">{{ $activity->leads->leads_name }}</h6>
                                                            <p class="text-slate-400 dark:text-zink-200">{{ $activity->leads->leads_number }}</p>
                                                        </td>
                                                        <td style="width: 18.5%;" class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                            <h6 class="mb-1">{{ $activity->pic->name }}</h6>
                                                            <p class="text-slate-400 dark:text-zink-200">{{ $activity->pic->position->position_name }}</p>
                                                        </td>
                                                        <td style="width: 10%;" class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ \Carbon\Carbon::parse($activity->start_date)->format('d M Y') }}</td>
                                                        <td style="width: 10%;" class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ \Carbon\Carbon::parse($activity->end_date)->format('d M Y') }}</td>
                                                        <td style="width: 10%;" class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status
                                                                                {{ $activity->status->value3 == null ? 'bg-slate-100  dark:bg-slate-500/20' : '' }}
                                                                                {{ $activity->status->value2 == null ? 'text-slate-500' : '' }}"
                                                                @if($activity->status->value3 && $activity->status->value2) style="background-color: {{ $activity->status->value3 }}; color: {{ $activity->status->value2 }};"
                                                                @endif
                                                                >
                                                                @if($activity->status->icon)
                                                                <i data-lucide="{{ $activity->status->icon }}" class="size-3 mr-1.5"></i>
                                                                @endif
                                                                {{ $activity->status->value1 }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        @endforeach
                        @if($data->count() == 0)
                        <div class="text-center mt-8 mb-8 text-lg text-center text-slate-400">
                            No activity available
                        </div>
                        @endif
                        @endif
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
            <form id="formFilter" class="flex flex-col h-full" action="{{ route('activity-view-data') }}" method="GET">
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Leads</label>
                                <input id="group_by_hidden" value="{{ $dataGroup }}" type="hidden" name="group_by" class="form-input mt-1 mb-1 {{ $errors->has('guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <select value="{{ old('leads') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="leads" id="leads">
                                    <option value="">- No selected -</option>
                                    @foreach($leads as $item)
                                    <option value="{{ $item->guid }}">{{ $item->leads_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">PIC</label>
                                <select value="{{ old('pic') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="pic" id="pic">
                                    <option value="">- No selected -</option>
                                    @foreach($users as $item)
                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                                <select value="{{ old('type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type" id="type">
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
                                <select value="{{ old('status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status" id="status">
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
                    <button type="reset" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                    <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Filter End -->
    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>
    <script>
        $(document).ready(function() {
            loadFromStorage();

            //FILTERING
            /** RENDER CHOICES FILTER */
            renderChoices("type", 'Select Type', true, "{{ $type_filter }}");
            renderChoices("status", 'Select Status', true, "{{ $status_filter }}");
            renderChoices("pic", 'Select PIC', true, "{{ $pic_filter }}");
            renderChoices("leads", 'Select Leads', true, "{{ $leads_filter }}");

            /** LOAD LIST FILTER */
            loadListFilter();
            //END

            //GROUP BY
            /** ACTION GROUP BY  AND SAVE TO LOCAL STORAGE */
            $('.group_by').on('click', function(e) {
                e.preventDefault();

                if ($(this).val() != null) {
                    $('#group_by').val($(this).val());
                    $('#group_by_hidden').val($(this).val());
                    $('#type_filter').val('{{ $type_filter }}');
                    $('#status_filter').val('{{ $status_filter }}');
                    $('#pic_filter').val('{{ $pic_filter }}');
                    $('#leads_filter').val('{{ $leads_filter }}');
                    localStorage.setItem('activityGroupBy', $('#group_by').val());
                }
                setTimeout(function() {
                    $('#formGroupBy')[0].submit();
                }, 500);
            });

            /** HIDE SHOW LIST */
            $('.toggle-button').on('click', function(e) {
                e.preventDefault();
                const index = $(this).data('index');
                const $icon = $(this).find('.icon');
                $('#dropdown-' + index).toggleClass('hidden');

                if ($('#dropdown-' + index).hasClass('hidden')) {
                    $icon.attr('data-lucide', 'chevron-right');
                } else {
                    $icon.attr('data-lucide', 'chevron-down');
                }

                lucide.createIcons();
            });

            /** RESET TO LOCAL STORAGE */
            $('#formGroupBy').on('reset', function(e) {
                e.preventDefault();
                
                if ($('#group_by').val() != null) {
                    $('#group_by').val('');
                    localStorage.removeItem('activityGroupBy');
                }

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });
            //END

            //HIDE SHOW DESCRIPTION
            $('.toggle-description').on('click', function(e) {
                e.preventDefault();
                const index = $(this).data('index');
                if ($('#description-' + index).hasClass('max-h-[18px]')) {
                    $('#description-' + index).removeClass('max-h-[18px] truncate');
                    $('#toggle-description-' + index).text('Less More')
                } else {
                    $('#description-' + index).addClass('max-h-[18px] truncate');
                    $('#toggle-description-' + index).text('Show More')
                }
            });
            //END

            //FUNCTION
            function loadFromStorage() {
                const storedGroup = localStorage.getItem('activityGroupBy');

                const urlParams = new URLSearchParams(window.location.search);
                const urlGroupBy = urlParams.get('group_by');
                $('#group_by').val(storedGroup);

                if (storedGroup && !urlGroupBy && (urlParams.get('type') == null && urlParams.get('pic') == null && urlParams.get('leads') == null && urlParams.get('status') == null)) {

                    $('#formGroupBy')[0].submit();
                }
            }

            function loadListFilter() {
                let isFilter = false;

                if ($('#leads').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#leads option:selected').text() + '<span>');
                }

                if ($('#pic').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#pic option:selected').text() + '<span>');
                }

                if ($('#type').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#type option:selected').text() + '<span>');
                }

                if ($('#status').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#status option:selected').text() + '<span>');
                }

                if (!isFilter) {
                    $('#listFilterContainer').append('');
                }
            }
        });
    </script>
    @endpush
</x-app-layout>