<x-app-layout>
    @section('title', 'My Dashboard')

    @push('page-css')
    <style>
        .dataTables_filter {
            display: none !important;
        }

        .dataTables_info {
            display: none;
        }

        #tasks-table_paginate {
            display: none !important;
        }

        #tasks-table_length {
            display: none !important;
        }

        #task-table_info {
            display: none !important;
        }

        #filterTagsContainer,
        #sortTagsContainer {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
        }

        #filterTagsContainer>div,
        #sortTagsContainer>div {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            flex-wrap: nowrap;
        }

        .tag-remove-btn {
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            line-height: 1;
        }

        #filterTagsList span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 300px;
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="card">
                <div class="card-body">
                    <div class="flex items-center gap-3">
                        @if(!empty(auth()->user()->url_photo))
                        <div class="bg-slate-100 rounded-full">
                            <img src="{{ auth()->user()->url_photo }}" alt="" class="size-12 rounded-full object-cover object-center">
                        </div>
                        @else
                        @php
                        $words = explode(' ', trim(auth()->user()->name));
                        $initials = '';
                        if (count($words) >= 2) {
                        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                        } elseif (count($words) === 1) {
                        $initials = strtoupper(substr($words[0], 0, 1));
                        }
                        @endphp
                        @if(auth()->user()->gender == 'Laki-Laki')
                        <div class="flex items-center justify-center w-[37.5px] h-[37.5px] rounded-full bg-custom-100 text-custom-500 dark:bg-custom-950">
                            {{ $initials }}
                        </div>
                        @else
                        <div class="flex items-center justify-center w-[37.5px] h-[37.5px] rounded-full bg-pink-100 text-pink-500 dark:bg-pink-950">
                            {{ $initials }}
                        </div>
                        @endif
                        @endif
                        <div class="flex-1">
                            <h5 class="text-15 font-semibold text-slate-800 dark:text-zink-100 mb-1">{{ auth()->user()->name }}</h5>
                            <p class="text-13 text-slate-500 dark:text-slate-400">{{ auth()->user()->position->position_name }}</p>
                        </div>
                    </div>
                    <div class="border-t border-slate-200 dark:border-zink-600 my-4"></div>
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="home" class="lucide lucide-home size-5 text-slate-500 dark:text-zink-200">
                            <path d="M3 9.5V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9.5"></path>
                            <path d="m12 3.5-8.5 7.5"></path>
                            <path d="M21.5 9.5v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9.5"></path>
                        </svg>
                    </div>

                </div>
            </div>

            <!-- Attendance Summary Card -->
            <div class="card" style="height: 850px;">
                <div class="card-body flex flex-col h-full">
                    <div class="mb-4">
                        <h6 class="text-15 font-semibold flex-shrink-0">Attendance Summary</h6>
                        <h7 class="text-xs font-medium text-slate-400 dark:text-slate-300 mb-3 block sticky top-0 bg-white dark:bg-zink-700 py-1 z-10">This Month</h7>
                    </div>
                    <div class="mb-4 flex-shrink-0">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-3 bg-green-50 dark:bg-green-500/10 rounded">
                                <div class="text-xl font-semibold text-green-600 dark:text-green-400">28</div>
                                <div class="text-xs text-slate-600 dark:text-slate-300">Total Check In</div>
                            </div>
                            <div class="text-center p-3 bg-red-50 dark:bg-red-500/10 rounded">
                                <div class="text-xl font-semibold text-red-600 dark:text-red-400">28</div>
                                <div class="text-xs text-slate-600 dark:text-slate-300">Total Check Out</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto min-h-0">
                        <div class="pr-2">
                            <div class="flex flex-col mt-2">
                                <!-- Today - Jul 31 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">31 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400  text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 30 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">30 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 29 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">29 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">Work From Home</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-purple-100 text-purple-800 border-purple-100 dark:bg-purple-500/20 dark:text-purple-300 dark:border-purple-500/20">
                                                            WFH
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 09:15 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:45 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 28 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">28 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 27 (Weekend - Absent) -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">27 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 26 (Weekend - Absent) -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">26 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 25 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">25 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 24 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">24 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">Work From Home</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-purple-100 text-purple-800 border-purple-100 dark:bg-purple-500/20 dark:text-purple-300 dark:border-purple-500/20">
                                                            WFH
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 23 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">23 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 22 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">22 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">Work From Home</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-purple-100 text-purple-800 border-purple-100 dark:bg-purple-500/20 dark:text-purple-300 dark:border-purple-500/20">
                                                            WFH
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:28 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:28 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 15 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">15 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 10 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">10 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">Work From Home</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-purple-100 text-purple-800 border-purple-100 dark:bg-purple-500/20 dark:text-purple-300 dark:border-purple-500/20">
                                                            WFH
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:26 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:26 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 05 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">05 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 before:absolute ltr:before:border-l ltr:before:left-[.22rem] rtl:before:border-r before:border-slate-200 rtl:before:right-[.22rem] before:top-1.5 before:-bottom-1.5 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5 pb-4 dark:before:border-zink-500">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jul 01 -->
                                <div class="grid grid-cols-12 md:grid-cols-12 xl:grid-cols-12">
                                    <div class="xl:col-span-2 md:col-span-1 flex flex-col text-center">
                                        <div class="text-slate-400 font-medium text-sm">01 Jul</div>
                                        <div class="text-slate-400 text-xs">2025</div>
                                    </div>
                                    <div class="xl:col-span-10 md:col-span-10 flex">
                                        <div class="relative ltr:pl-6 rtl:pr-6 after:absolute after:w-2 after:h-2 after:bg-custom-500 after:rounded-full ltr:after:left-0 rtl:after:right-0 after:top-1.5">
                                        </div>
                                        <div class="flex flex-col border rounded-md border-slate-200 dark:border-zink-500 w-full mb-2">
                                            <div class="p-2">
                                                <div class="flex justify-between">
                                                    <div class="flex flex-col justify-start">
                                                        <h6 class="text-sm font-semibold">WIT Jakarta</h6>
                                                    </div>
                                                    <div class="flex flex-col items-end">
                                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border inline-flex items-center bg-sky-100 text-sky-800 border-sky-100 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/20">
                                                            WFO
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                                <div class="flex justify-between items-center">
                                                    <div class="flex justify-start space-x-4">
                                                        <div class="flex items-center text-green-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check In: 08:30 AM</span>
                                                        </div>
                                                        <div class="flex items-center text-red-400 text-xs">
                                                            <i data-lucide="clock" class="size-3 mr-1"></i>
                                                            <span>Check Out: 05:30 PM</span>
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
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-span-12 lg:col-span-8 space-y-4">
            <!-- Row 1: KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-green-100 dark:bg-green-500/20 card group-data-[skin=bordered]:border-green-500/20 relative overflow-hidden">
                    <div class="card-body">
                        <h2 class="text-lg font-semibold mb-3">Total Leads</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-green-200/50 dark:text-green-500/20 ltr:-right-10 rtl:-left-10">
                            <path d="M6 5v11"></path>
                            <path d="M12 5v6"></path>
                            <path d="M18 5v14"></path>
                        </svg>
                        <div class="flex items-center justify-center bg-green-500 rounded-md size-12 text-15 text-green-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" class="lucide lucide-users">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <div class="flex items-center mt-5 mb-2 gap-2">
                            <h5><span class="counter-value" data-target="{{ $totalDeals }}">{{ number_format($totalDeals) }}</span></h5>
                            <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                    <polyline points="16 17 22 17 22 11"></polyline>
                                </svg>
                                6.8%
                            </span>
                        </div>
                        <p class="text-slate-500 dark:text-slate-200">Your deal leads out of {{ number_format($totalLeads) }} total leads</p>
                    </div>
                </div>

                <div class="bg-orange-100 dark:bg-orange-500/20 card group-data-[skin=bordered]:border-orange-500/20 relative overflow-hidden">
                    <div class="card-body">
                        <h2 class="text-lg font-semibold mb-3">Total Projects</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-orange-200/50 dark:text-orange-500/20 ltr:-right-10 rtl:-left-10">
                            <path d="M3 6h18"></path>
                            <path d="M7 12h10"></path>
                            <path d="M10 18h4"></path>
                        </svg>
                        <div class="flex items-center justify-center bg-orange-500 rounded-md size-12 text-15 text-orange-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="cog" class="lucide lucide-cog">
                                <path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"></path>
                                <path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"></path>
                                <path d="M12 2v2"></path>
                                <path d="M12 22v-2"></path>
                                <path d="m17 20.66-1-1.73"></path>
                                <path d="M11 10.27 7 3.34"></path>
                                <path d="m20.66 17-1.73-1"></path>
                                <path d="m3.34 7 1.73 1"></path>
                                <path d="M14 12h8"></path>
                                <path d="M2 12h2"></path>
                                <path d="m20.66 7-1.73 1"></path>
                                <path d="m3.34 17 1.73-1"></path>
                                <path d="m17 3.34-1 1.73"></path>
                                <path d="m11 13.73-4 6.93"></path>
                            </svg>
                        </div>
                        <div class="flex items-center mt-5 mb-2 gap-2">
                            <h5><span class="counter-value" data-target="{{ $activeProjects }}">{{ number_format($activeProjects) }}</span></h5>
                            <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                    <polyline points="16 17 22 17 22 11"></polyline>
                                </svg>
                                12.3%
                            </span>
                        </div>
                        <p class="text-slate-500 dark:text-slate-200">Your active projects out of {{ number_format($totalProjects) }} projects</p>
                    </div>
                </div>

                <div class="bg-sky-100 dark:bg-sky-500/20 card group-data-[skin=bordered]:border-sky-500/20 relative overflow-hidden">
                    <div class="card-body">
                        <h2 class="text-lg font-semibold mb-3">Total Tasks</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-sky-200/50 dark:text-sky-500/20 ltr:-right-10 rtl:-left-10">
                            <path d="M3 6h18"></path>
                            <path d="M7 12h10"></path>
                            <path d="M10 18h4"></path>
                        </svg>
                        <div class="flex items-center justify-center rounded-md size-12 bg-sky-500 text-15 text-sky-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="coins" class="lucide lucide-coins">
                                <circle cx="8" cy="8" r="6"></circle>
                                <path d="M18.09 10.37A6 6 0 1 1 10.34 18"></path>
                                <path d="M7 6h1v4"></path>
                                <path d="m16.71 13.88.7.71-2.82 2.82"></path>
                            </svg>
                        </div>
                        <div class="flex items-center mt-5 mb-2 gap-2">
                            <h5><span class="counter-value" data-target="{{ $activeTasks }}">{{ number_format($activeTasks) }}</span></h5>
                            <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                    <polyline points="16 17 22 17 22 11"></polyline>
                                </svg>
                                8.5%
                            </span>
                        </div>
                        <p class="text-slate-500 dark:text-slate-200">Your active tasks out of {{ number_format($totalTasks) }} tasks</p>
                    </div>
                </div>
            </div>

            <!-- Row 2: Top Tasks Table -->
            <div class="card">
                <div class="card-body">
                    <div class="flex items-center gap-3 mb-4">
                        <h6 class="text-15 grow">Tasks</h6>

                        <div class="flex items-center gap-3">
                            <!-- Filter and Sort-by Tags Containers -->
                            <div class="flex gap-3">
                                <div id="listFilterBtnWrapper"></div>
                                <div id="sortTagsContainer"></div>
                            </div>

                            <div class="flex gap-2">
                                <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 dt-tool-btn">
                                    <i data-lucide="filter" class="inline-block size-4 ltr:mr-1 rtl:ml-1"></i>
                                    <span class="align-middle">Filter</span>
                                </button>

                                <button id="btn-sort-by" class="btn-sort-by transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 dt-tool-btn">
                                    <i data-lucide="arrow-up-down" class="inline-block size-4 ltr:mr-1 rtl:ml-1"></i>
                                    <span class="align-middle">Sort By</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table id="tasks-table" class="table-data w-full display hover group">
                            <thead>
                                <tr class="text-center">
                                    <th style="width: 50px;">NO</th>
                                    <th>Project</th>
                                    <th>Feature</th>
                                    <th>Task</th>
                                    <th>Type</th>
                                    <th>Level</th>
                                    <th>Category</th>
                                    <th>Start Date</th>
                                    <th>Due Date</th>
                                    <th>Assigne</th>
                                    <th>Priority</th>
                                    <th>Progress</th>
                                    <th>Status</th>
                                    <th>Requested</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-zink-500">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Row 3: Task Distribution Chart -->
            <div class="card">
                <div class="card-body">
                    <div class="flex items-center gap-4 mb-4">
                        <h6 class="text-15 font-semibold grow">Project Task Distribution</h6>
                    </div>
                    <div id="taskDistributionChart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
            <!-- Content End -->

            <!-- MODAL FILTER -->
            <div id="filterModal" modal-center class="fixed flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
                <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                    <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                        <h5 class="text-16">Filter Data</h5>
                        <button data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                    </div>
                    <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                        <div class="grid grid-cols-1 gap-5">
                            <div>
                                <label for="project_filter" class="inline-block mb-2 text-base font-medium">Project</label>
                                <select name="project_filter[]" id="project_filter" multiple class="form-input border-slate-200 dark:border-zink-500">
                                    @foreach($projects as $item)
                                    <option value="{{ $item->guid }}">{{ $item->project_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                        <button type="reset" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                        <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
                    </div>
                </div>
            </div>

            <!-- MODAL SORT BY -->
            <div id="sortByModal" modal-center class="fixed flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
                <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                    <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                        <h5 class="text-16">Sort By</h5>
                        <button data-modal-close="sortByModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                    </div>
                    <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="sort_column" class="inline-block mb-2 text-base font-medium">Sort Column</label>
                                    <select value="{{ old('column_sort') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="column_sort" id="column_sort">
                                        <option value="">Select Column</option>
                                        <option value="project_name">Project</option>
                                        <option value="feature">Feature</option>
                                        <option value="task">Task</option>
                                        <option value="type">Type</option>
                                        <option value="level">Level</option>
                                        <option value="category">Category</option>
                                        <option value="start_date">Start Date</option>
                                        <option value="due_date">Due Date</option>
                                        <option value="assignee_name">Assignee</option>
                                        <option value="priority">Priority</option>
                                        <option value="percentage_progress">Progress</option>
                                        <option value="status">Status</option>
                                        <option value="requester">Requested</option>
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="sort_direction" class="inline-block mb-2 text-base font-medium">Sort Direction</label>
                                    <select value="{{ old('direction_sort') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="direction_sort" id="direction_sort">
                                        <option value="asc">Ascending (A-Z, 1-9)</option>
                                        <option value="desc">Descending (Z-A, 9-1)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                        <button type="reset" id="reset-sort" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                        <button type="submit" id="apply-sort" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('page-js')
    <script src="assets/js/contents/index.js"></script>
    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
    <script src="assets/js/pages/dashboards-analytics.init.js"></script>
    <!-- Task Distribution Chart -->
    <script>
        $(document).ready(function() {
            const dataTaskUser = @json($userTasks);
            const taskDistributionData = @json($taskDistributionData);

            //LOAD DATA
            initialDataTableTask(dataTaskUser);
            initTaskDistributionChart();


            //FILTERING
            $(document).on('click', '#apply-filter', function(e) {
                initialDataTableTask(true);
                let listFilter = [];

                if ($('#project_filter option:selected').length > 0) {
                    $('#project_filter option:selected').each(function() {
                        listFilter.push($(this).text());
                    });

                    $("#listFilterBtnWrapper").html(`
                            <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center p-2 border border-purple-200 bg-white rounded-md">
                            </div>
                        `);

                    listFilter.forEach(function(item) {
                        $("#listFilterContainer").append(`
                                    <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">
                                        ${item}
                                    </span>
                                `);
                    });
                } else {
                    $("#listFilterBtnWrapper").html('');
                }

                toggleElementState('filterModal', false, 0);
            });

            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices("project_filter", 'Select project', true, null);
            });
            //END

            //SHORT
            $(document).on('click', '#btn-sort-by', function(e) {
                e.preventDefault();

                openModalShortBy();
            });

            $(document).on('click', '#apply-sort', function(e) {
                e.preventDefault();
                initialDataTableTask(true);
                let listFilter = [];

                if ($('#column_sort option:selected').val()) {
                    listFilter.push($('#column_sort option:selected').text());
                }

                if ($('#direction_sort option:selected').val()) {
                    listFilter.push($('#direction_sort option:selected').text());
                }

                if (listFilter.length > 0) {
                    $("#sortTagsContainer").html(`
                            <div id="listSortContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center p-2 border border-orange-200 bg-white rounded-md">
                            </div>
                        `);

                    listFilter.forEach(function(item) {
                        $("#listSortContainer").append(`
                                    <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-orange-100 border-orange-200 text-orange-500 dark:bg-orange-500/20 dark:border-orange-500/20">
                                        ${item}
                                    </span>
                                `);
                    });
                } else {
                    $("#sortTagsContainer").html('');
                }

                toggleElementState('sortByModal', false, 0);
            });

            $(document).on('click', '#reset-sort', function(e) {
                e.preventDefault();
                renderChoices("column_sort", 'Select Sort Column', true, null);
                renderChoices("direction_sort", 'Select Sort Direction', true, null);
            });
            //END

            //FUNCTION
            function initialDataTableTask(data = null) {
                const tableData = data || dataTaskUser;

                const url = "{{ route('task-datatablev2-data') }}";
                const listFilter = ['project'];
                const listSort = ['column', 'direction'];
                const columns = [{
                        data: null,
                        searchable: false,
                        orderable: false,
                        className: "text-center",
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {

                            return `<div class="max-w-[200px] whitespace-normal break-words">${data.board.project.project_name}</div>`;
                        }
                    },
                    {
                        data: 'feature',
                        orderable: false
                    },
                    {
                        data: 'task',
                        orderable: false
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return (!data.task_type.value3 && data.task_type.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data.task_type.icon + '" class="size-3 mr-1.5"></i>' + data.task_type.value1 + '</span>' : (!data.task_type.value3 && !data.task_type.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data.task_type.value1 + '</span>' : (data.task_type.value3 && data.task_type.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_type.value3 + '; color:' + data.task_type.value2 + '"><i data-lucide="' + data.task_type.icon + '" class="size-3 mr-1.5"></i>' + data.task_type.value1 + '</span>' : (data.task_type.value3 && !data.task_type.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_type.value3 + '; color:' + data.task_type.value2 + '">' + data.task_type.value1 + '</span>' : '-';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return data.task_level ? (!data.task_level.value3 && data.task_level.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data.task_level.icon + '" class="size-3 mr-1.5"></i>' + data.task_level.value1 + '</span>' : (!data.task_level.value3 && !data.task_level.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data.task_level.value1 + '</span>' : (data.task_level.value3 && data.task_level.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_level.value3 + '; color:' + data.task_level.value2 + '"><i data-lucide="' + data.task_level.icon + '" class="size-3 mr-1.5"></i>' + data.task_level.value1 + '</span>' : (data.task_level.value3 && !data.task_level.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_level.value3 + '; color:' + data.task_level.value2 + '">' + data.task_level.value1 + '</span>' : '-' : '-';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return data.task_category ? (!data.task_category.value3 && data.task_category.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data.task_category.icon + '" class="size-3 mr-1.5"></i>' + data.task_category.value1 + '</span>' : (!data.task_category.value3 && !data.task_category.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data.task_category.value1 + '</span>' : (data.task_category.value3 && data.task_category.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_category.value3 + '; color:' + data.task_category.value2 + '"><i data-lucide="' + data.task_category.icon + '" class="size-3 mr-1.5"></i>' + data.task_category.value1 + '</span>' : (data.task_category.value3 && !data.task_category.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_category.value3 + '; color:' + data.task_category.value2 + '">' + data.task_category.value1 + '</span>' : '-' : '-';
                        }
                    },
                    {
                        data: 'start_date',
                        orderable: false,
                        render: function(data, type, row) {
                            if (!data) return '-';

                            let date = new Date(data);
                            return date.toLocaleDateString('id-ID', {
                                day: 'numeric',
                                month: 'short',
                                year: 'numeric'
                            });
                        }
                    },
                    {
                        data: 'due_date',
                        orderable: false,
                        render: function(data, type, row) {
                            if (!data) return '-';

                            let date = new Date(data);
                            return date.toLocaleDateString('id-ID', {
                                day: 'numeric',
                                month: 'short',
                                year: 'numeric'
                            });
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return data.assignee.name;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return data.task_priority ? (!data.task_priority.value3 && data.task_priority.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data.task_priority.icon + '" class="size-3 mr-1.5"></i>' + data.task_priority.value1 + '</span>' : (!data.task_priority.value3 && !data.task_priority.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data.task_priority.value1 + '</span>' : (data.task_priority.value3 && data.task_priority.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_priority.value3 + '; color:' + data.task_priority.value2 + '"><i data-lucide="' + data.task_priority.icon + '" class="size-3 mr-1.5"></i>' + data.task_priority.value1 + '</span>' : (data.task_priority.value3 && !data.task_priority.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_priority.value3 + '; color:' + data.task_priority.value2 + '">' + data.task_priority.value1 + '</span>' : '-' : '-';
                        }
                    },
                    {
                        data: 'percentage_progress',
                        orderable: false,
                        render: function(data, type, row) {
                            const progress = parseInt(data) || 0;
                            let colorClass = '';
                            let bgClass = '';

                            if (progress <= 25) {
                                colorClass = 'text-red-500';
                                bgClass = 'bg-red-100 dark:bg-red-500/20';
                            } else if (progress <= 50) {
                                colorClass = 'text-orange-500';
                                bgClass = 'bg-orange-100 dark:bg-orange-500/20';
                            } else if (progress <= 75) {
                                colorClass = 'text-yellow-500';
                                bgClass = 'bg-yellow-100 dark:bg-yellow-500/20';
                            } else if (progress < 100) {
                                colorClass = 'text-custom-500';
                                bgClass = 'bg-custom-100 dark:bg-custom-500/20';
                            } else {
                                colorClass = 'text-green-500';
                                bgClass = 'bg-green-100 dark:bg-green-500/20';
                            }

                            return `<span class="px-2.5 py-0.5 inline-block text-xs font-medium rounded border border-transparent ${bgClass} ${colorClass}">${progress}%</span>`;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return data.task_status ? (!data.task_status.value3 && data.task_status.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data.task_status.icon + '" class="size-3 mr-1.5"></i>' + data.task_status.value1 + '</span>' : (!data.task_status.value3 && !data.task_status.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data.task_status.value1 + '</span>' : (data.task_status.value3 && data.task_status.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_status.value3 + '; color:' + data.task_status.value1 + '"><i data-lucide="' + data.task_status.icon + '" class="size-3 mr-1.5"></i>' + data.task_status.value1 + '</span>' : (data.task_status.value3 && !data.task_status.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data.task_status.value3 + '; color:' + data.task_status.value1 + '">' + data.task_status.value1 + '</span>' : '-' : '-';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {

                            let date = new Date(data.request_date);
                            date = date.toLocaleDateString('id-ID', {
                                day: 'numeric',
                                month: 'short',
                                year: 'numeric'
                            });

                            let html = '';
                            html += '<div class="grow">'
                            html += '<p>' + data.requester + '</p>'
                            html += '<p class="text-slate-400 dark:text-slate-200">' + date + '</p>'
                            html += '</div>';

                            return html;
                        }
                    }
                ];


                loadDataTable({
                    tableId: '#tasks-table',
                    isData: false,
                    dataSource: null,
                    ajaxUrl: url,
                    filters: listFilter,
                    sorts: listSort,
                    isSort: true,
                    columns: columns,
                    guid: "{{ auth()->user()->guid }}",
                    isFilter: true
                });
            }

            function openModalFilter() {
                renderChoices("project_filter", 'Select Project', true, $('#project_filter').val());

                toggleElementState('filterModal', true, 0);
            }

            function openModalShortBy() {
                renderChoices("column_sort", 'Select Sort Column', true, $('#column_sort').val());
                renderChoices("direction_sort", 'Select Sort Direction', true, $('#direction_sort').val());

                toggleElementState('sortByModal', true, 0);
            }

            // Initialize Task Distribution Chart
            function initTaskDistributionChart() {
                const taskContainer = document.querySelector('#taskDistributionChart');

                if(taskDistributionData['isEmpty']){
                    taskContainer.innerHTML = '<div class="flex items-center justify-center h-64 text-slate-500 dark:text-slate-400"><div class="text-center">' +
                                                '<svg class="w-16 h-16 mx-auto mb-4 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                                                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>' +
                                                '</svg>' +
                                                '<p class="text-lg font-medium">' + taskDistributionData['emptyMessage'] + '</p>' +
                                                '</div></div>';
                }
                else{
                    var seriesData = JSON.parse(taskDistributionData['seriesJson']);
                    var labels = JSON.parse(taskDistributionData['categoriesJson']);
                    var colors = JSON.parse(taskDistributionData['colorsJson']);

                    stackedBarChart('taskDistributionChart', seriesData, labels, 350, colors, true, 'Number of Tasks', 'Projects');
                }
            }
            window.openModalFilter = openModalFilter;
        });
    </script>
    @endpush
</x-app-layout>