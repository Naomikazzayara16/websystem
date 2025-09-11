<x-app-layout>
    @section('title', 'My Dashboard')

    @push('page-css')
        <style>
            /* #responseTimes,
            #pagesInteraction,
            #platformPerspective,
            #userDeviceCharts,
            #satisfactionRate,
            #dailyVisitInsights,
            #subscriptionDistribution,
            #lineWithDataLabel,
            #taskDistributionChart,
            #pmProjectsByStatus,
            #picProjectsByStatus,
            #leadsByStatusAsPic {
                min-height: 200px;
                position: relative;
            }

            .chart-container:empty {
                background-color: #f8f9fa;
                background-image: linear-gradient(45deg, transparent 40%, rgba(255,255,255,0.5) 50%, transparent 60%);
                background-size: 20px 20px;
                animation: chart-loading 1s ease-in-out infinite;
            }
            
            @keyframes chart-loading {
                0% {
                    background-position: -20px 0;
                }
                100% {
                    background-position: 20px 0;
                }
            }
            
            .apexcharts-canvas {
                visibility: visible !important;
            } */
            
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

            #filterTagsContainer, #sortTagsContainer {
                display: flex;
                align-items: center;
                flex-wrap: nowrap;
            }

            #filterTagsContainer > div, #sortTagsContainer > div {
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

            #filterTagsList span{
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
                    <div class="flex items-center gap-4">
                        @if(!empty(auth()->user()->url_photo))
                            <div class="bg-slate-100 rounded-full">
                                <img src="{{ auth()->user()->url_photo }}" alt="" class="w-[37.5px] h-[37.5px] rounded-full object-cover object-center">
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="home" class="lucide lucide-home size-5 text-slate-500 dark:text-zink-200"><path d="M3 9.5V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9.5"></path><path d="m12 3.5-8.5 7.5"></path><path d="M21.5 9.5v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9.5"></path></svg>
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-green-200/50 dark:text-green-500/20 ltr:-right-10 rtl:-left-10"><path d="M6 5v11"></path><path d="M12 5v6"></path><path d="M18 5v14"></path></svg>
                            <div class="flex items-center justify-center bg-green-500 rounded-md size-12 text-15 text-green-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-orange-200/50 dark:text-orange-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                        <div class="flex items-center justify-center bg-orange-500 rounded-md size-12 text-15 text-orange-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="cog" class="lucide lucide-cog"><path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"></path><path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"></path><path d="M12 2v2"></path><path d="M12 22v-2"></path><path d="m17 20.66-1-1.73"></path><path d="M11 10.27 7 3.34"></path><path d="m20.66 17-1.73-1"></path><path d="m3.34 7 1.73 1"></path><path d="M14 12h8"></path><path d="M2 12h2"></path><path d="m20.66 7-1.73 1"></path><path d="m3.34 17 1.73-1"></path><path d="m17 3.34-1 1.73"></path><path d="m11 13.73-4 6.93"></path></svg>
                        </div>                            <div class="flex items-center mt-5 mb-2 gap-2">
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-sky-200/50 dark:text-sky-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                        <div class="flex items-center justify-center rounded-md size-12 bg-sky-500 text-15 text-sky-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="coins" class="lucide lucide-coins"><circle cx="8" cy="8" r="6"></circle><path d="M18.09 10.37A6 6 0 1 1 10.34 18"></path><path d="M7 6h1v4"></path><path d="m16.71 13.88.7.71-2.82 2.82"></path></svg>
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
                    <div class="flex items-center gap-3">
                        <h6 class="text-15 grow">Tasks</h6>
                        
                        <div class="flex items-center gap-3">
                            <!-- Filter and Sort-by Tags Containers -->
                            <div class="flex gap-3">
                                <div id="filterTagsContainer"></div>
                                <div id="sortTagsContainer"></div>
                            </div>

                            <div class="flex gap-2">
                                <button data-modal-target="filterModal" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 dt-tool-btn">
                                    <i data-lucide="filter" class="inline-block size-4 ltr:mr-1 rtl:ml-1"></i>
                                    <span class="align-middle">Filter</span>
                                </button>
                                
                                <button data-modal-target="sortByModal" class="btn-sort-by transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 dt-tool-btn">
                                    <i data-lucide="arrow-up-down" class="inline-block size-4 ltr:mr-1 rtl:ml-1"></i>
                                    <span class="align-middle">Sort By</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table id="tasks-table" class="w-full">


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
                        <label for="project_filter" class="inline-block mb-2 text-base font-medium">Project Name</label>
                        <select class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="project_filter" id="project_filter" multiple>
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
                            <select value="{{ old('sort_column') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="sort_column" id="sort_column">
                                <option value="">Select Column</option>
                                <option value="project_name">Project Name</option>
                                <option value="feature_name">Feature Name</option>
                                <option value="task_name">Task Name</option>
                                <option value="type">Type</option>
                                <option value="level">Level</option>
                                <option value="category">Category</option>
                                <option value="start_date">Start Date</option>
                                <option value="due_date">Due Date</option>
                                <option value="assignee_name">Assignee</option>
                                <option value="priority">Priority</option>
                                <option value="progress">Progress</option>
                                <option value="status">Status</option>
                                <option value="requester_name">Requested By</option>
                                <option value="request_date">Requested Date</option>
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12 mt-4">
                        <div>
                            <label for="sort_direction" class="inline-block mb-2 text-base font-medium">Sort Direction</label>
                            <select value="{{ old('sort_direction') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="sort_direction" id="sort_direction">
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

    @push('page-js')
        <script src="assets/js/contents/index.js"></script>
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
        <script src="assets/js/pages/dashboards-analytics.init.js"></script>
        

        <!-- Task Distribution Chart -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {     
                let sortColumnChoices = null;
                let sortDirectionChoices = null;
                
                if (typeof Choices !== 'undefined') {
                    const sortColumnElement = document.getElementById('sort_column');
                    const sortDirectionElement = document.getElementById('sort_direction');
                    
                    if (sortColumnElement) {
                        sortColumnChoices = new Choices(sortColumnElement, {
                            searchEnabled: false,
                            itemSelectText: '',
                            shouldSort: false
                        });
                    }
                    
                    if (sortDirectionElement) {
                        sortDirectionChoices = new Choices(sortDirectionElement, {
                            searchEnabled: false,
                            itemSelectText: '',
                            shouldSort: false
                        });
                    }
                }
                
                // Initialize filter dropdown for multi-selection
                let projectFilterChoices = null;
                
                if (typeof Choices !== 'undefined') {
                    const projectFilterElement = document.getElementById('project_filter');
                    if (projectFilterElement) {
                        projectFilterChoices = new Choices(projectFilterElement, {
                            searchEnabled: true,
                            removeItemButton: true,
                            placeholder: true,
                            placeholderValue: 'Select Project',
                            itemSelectText: '',
                            shouldSort: false
                        });
                    }
                }
                
                // Initialize Task Distribution Chart
                function initTaskDistributionChart() {
                    if (typeof ApexCharts === 'undefined') {
                        setTimeout(initTaskDistributionChart, 100);
                        return;
                    }

                    const taskContainer = document.querySelector('#taskDistributionChart');
                    if (!taskContainer) return;

                    // if data is empty
                    @if(isset($taskDistributionData['isEmpty']) && $taskDistributionData['isEmpty'])
                        taskContainer.innerHTML = '<div class="flex items-center justify-center h-64 text-slate-500 dark:text-slate-400">' +
                                                '<div class="text-center">' +
                                                '<svg class="w-16 h-16 mx-auto mb-4 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                                                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>' +
                                                '</svg>' +
                                                '<p class="text-lg font-medium">{{ $taskDistributionData['emptyMessage'] ?? 'No tasks for you' }}</p>' +
                                                '</div>' +
                                                '</div>';
                    @else
                        var taskDistributionSeries = {!! $taskDistributionData['seriesJson'] !!};
                        var taskDistributionCategories = {!! $taskDistributionData['categoriesJson'] !!};
                        var taskDistributionColors = {!! $taskDistributionData['colorsJson'] !!};
                        
                        // if (!taskDistributionColors || taskDistributionColors.length === 0) {
                        //     taskDistributionColors = ['rgba(0,143,251,1)', 'rgba(255,69,96,1)', 'rgba(254,176,25,1)', 'rgba(0,227,150,1)'];
                        // }

                        stackedBarChart(
                            'taskDistributionChart',
                            taskDistributionSeries,
                            taskDistributionCategories,
                            350,
                            taskDistributionColors,
                            true,
                            'Number of Tasks', 
                            'Projects' 
                        );
                    @endif
                }

                setTimeout(initTaskDistributionChart, 500);

                const tasksTableData = @json($tasksTableData);
                
                function getColorForValue(value, type) {
                    const defaultColors = {
                        'type': ['#0ea5e9', '#f97316', '#10b981', '#8b5cf6', '#ec4899'],
                        'level': ['#06b6d4', '#ef4444', '#f59e0b', '#84cc16', '#6366f1'],
                        'category': ['#eab308', '#14b8a6', '#8b5cf6', '#f97316', '#3b82f6'],
                        'priority': ['#dc2626', '#ea580c', '#facc15', '#22c55e', '#0ea5e9'],
                        'status': ['#6b7280', '#f59e0b', '#3b82f6', '#059669', '#dc2626']
                    };
                    
                    const colorArray = defaultColors[type] || ['#0ea5e9', '#f97316', '#10b981', '#8b5cf6', '#ec4899'];
                    const hash = value.split('').reduce((a, b) => {
                        a = ((a << 5) - a) + b.charCodeAt(0);
                        return a & a;
                    }, 0);
                    
                    return colorArray[Math.abs(hash) % colorArray.length];
                }
                
                // Badge rendering function
                function renderBadge(value, color, type) {
                    if (!value || value === 'N/A') {
                        return '<span class="text-slate-400">N/A</span>';
                    }
                    
                    const finalColor = color || getColorForValue(value, type);
                    function hexToRgb(hex) {
                        const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
                        return result ? {
                            r: parseInt(result[1], 16),
                            g: parseInt(result[2], 16),
                            b: parseInt(result[3], 16)
                        } : {r: 100, g: 116, b: 139}; 
                    }
                    
                    const rgb = hexToRgb(finalColor);
                    const bgColor = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.1)`;
                    const textColor = finalColor;
                    
                    return `<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center" style="background-color: ${bgColor}; color: ${textColor};">${value}</span>`;
                }
                
                function initializeTasksTable(data = null) {
                    const tableData = data || tasksTableData;
                    
                    try {
                        const tableElement = document.getElementById('tasks-table');

                        if ($.fn.DataTable.isDataTable('#tasks-table')) {
                            $('#tasks-table').DataTable().destroy();
                        }

                        $('#tasks-table').empty();

                        const tableColumns = [
                            { 
                                data: null, 
                                title: 'No',
                                render: function(data, type, row, meta) {
                                    return meta.row + 1;
                                }
                            },
                            { data: 'project_name', title: 'Project Name',
                                render: function(data, type, row) {
                                    if (!data || data === 'N/A') {
                                        return '<span class="text-slate-400">N/A</span>';
                                    }
                                    return `<div class="max-w-[200px] whitespace-normal break-words">${data}</div>`;
                                }
                            },
                            { data: 'feature_name', title: 'Feature' },
                            { data: 'task_name', title: 'Task' },
                            { data: 'type', title: 'Type',
                                render: function(data, type, row) {
                                    return (!row.type.value3 && row.type.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + row.type.icon + '" class="size-3 mr-1.5"></i>' + row.type.value1 + '</span>' : (!row.type.value3 && !row.type.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + row.type.value1 + '</span>' : (row.type.value3 && row.type.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.type.value3 + '; color:' + row.type.value2 + '"><i data-lucide="' + row.type.icon + '" class="size-3 mr-1.5"></i>' + row.type.value1 + '</span>' : (row.type.value3 && !row.type.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.type.value3 + '; color:' + row.type.value2 + '">' + row.type.value1 + '</span>' : '-';
                                } 
                            },
                            { data: 'level', title: 'Level',
                                render: function(data, type, row) {
                                    return (!row.level.value3 && row.level.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + row.level.icon + '" class="size-3 mr-1.5"></i>' + row.level.value1 + '</span>' : (!row.level.value3 && !row.level.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + row.level.value1 + '</span>' : (row.level.value3 && row.level.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.level.value3 + '; color:' + row.level.value2 + '"><i data-lucide="' + row.level.icon + '" class="size-3 mr-1.5"></i>' + row.level.value1 + '</span>' : (row.level.value3 && !row.level.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.level.value3 + '; color:' + row.level.value2 + '">' + row.level.value1 + '</span>' : '-';
                                } 
                            },
                            { data: 'category', title: 'Category',
                                render: function(data, type, row) {
                                    return (!row.category.value3 && row.category.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + row.category.icon + '" class="size-3 mr-1.5"></i>' + row.category.value1 + '</span>' : (!row.category.value3 && !row.category.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + row.category.value1 + '</span>' : (row.category.value3 && row.category.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.category.value3 + '; color:' + row.category.value2 + '"><i data-lucide="' + row.category.icon + '" class="size-3 mr-1.5"></i>' + row.category.value1 + '</span>' : (row.category.value3 && !row.category.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.category.value3 + '; color:' + row.category.value2 + '">' + row.category.value1 + '</span>' : '-';
                                } 
                            },
                            { data: 'start_date', title: 'Start Date' },
                            { data: 'due_date', title: 'Due Date' },
                            { data: 'assignee_name', title: 'Assignee' },
                            { data: 'priority', title: 'Priority',
                                render: function(data, type, row) {
                                    return (!row.priority.value3 && row.priority.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + row.priority.icon + '" class="size-3 mr-1.5"></i>' + row.priority.value1 + '</span>' : (!row.priority.value3 && !row.priority.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + row.priority.value1 + '</span>' : (row.priority.value3 && row.priority.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.priority.value3 + '; color:' + row.priority.value2 + '"><i data-lucide="' + row.priority.icon + '" class="size-3 mr-1.5"></i>' + row.priority.value1 + '</span>' : (row.priority.value3 && !row.priority.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.priority.value3 + '; color:' + row.priority.value2 + '">' + row.priority.value1 + '</span>' : '-';
                                }  
                            },
                            { 
                                data: 'progress', 
                                title: 'Progress',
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
                            { data: 'status', title: 'Status',
                                render: function(data, type, row) {
                                    return (!row.status.value3 && row.status.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + row.status.icon + '" class="size-3 mr-1.5"></i>' + row.status.value1 + '</span>' : (!row.status.value3 && !row.status.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + row.status.value1 + '</span>' : (row.status.value3 && row.status.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.status.value3 + '; color:' + row.status.value1 + '"><i data-lucide="' + row.status.icon + '" class="size-3 mr-1.5"></i>' + row.status.value1 + '</span>' : (row.status.value3 && !row.status.icon) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + row.status.value3 + '; color:' + row.status.value1 + '">' + row.status.value1 + '</span>' : '-';
                                } 
                            },
                            { data: 'requester_name', title: 'Requested By' },
                            { data: 'request_date', title: 'Requested Date' }
                        ];

                        if (typeof initializeSimpleDataTable === 'function') {
                            initializeSimpleDataTable('#tasks-table', tableData, tableColumns);
                        } else if (typeof $ !== 'undefined' && $.fn.DataTable) {
                            $('#tasks-table').DataTable({
                                data: tableData,
                                columns: tableColumns,
                                responsive: true,
                                ordering: false,
                                searching: true,
                                paging: false,
                                info: false,
                                lengthChange: false
                            });
                        } else {
                            console.warn('No DataTable implementation available');
                        }
                    } catch (error) {
                        console.error('Error initializing tasks table:', error);
                    }
                }

                initializeTasksTable();
                
                function populateFilterOptions() {
                    const projectNames = new Set();
                    
                    tasksTableData.forEach(row => {
                        if (row.project_name && row.project_name !== 'N/A') {
                            projectNames.add(row.project_name);
                        }
                    });

                    const projectSelectElement = document.getElementById('project_filter');
                    if (projectSelectElement) {
                        projectSelectElement.innerHTML = '';

                        Array.from(projectNames).sort().forEach(projectName => {
                            const option = document.createElement('option');
                            option.value = projectName;
                            option.textContent = projectName;
                            projectSelectElement.appendChild(option);
                        });

                        if (projectFilterChoices) {
                            projectFilterChoices.destroy();
                            projectFilterChoices = new Choices(projectSelectElement, {
                                searchEnabled: true,
                                removeItemButton: true,
                                placeholder: true,
                                placeholderValue: 'Select project names...',
                                itemSelectText: '',
                                shouldSort: false
                            });
                        }
                    }
                }
                
                // Initialize filter options
                populateFilterOptions();
                
                // Filter functionality
                const applyFilterButton = document.getElementById('apply-filter');
                if (applyFilterButton) {
                    applyFilterButton.addEventListener('click', function() {
                        let filteredData = [...tasksTableData];
                        
                        const selectedProjects = projectFilterChoices ? projectFilterChoices.getValue(true) : [];
                        
                        if (selectedProjects && selectedProjects.length > 0) {
                            filteredData = filteredData.filter(row => {
                                return row.project_name && selectedProjects.includes(row.project_name);
                            });
                        }
                        
                        initializeTasksTable(filteredData);
                        
                        const closeButton = document.querySelector('[data-modal-close="filterModal"]');
                        if (closeButton) {
                            closeButton.click();
                                                                                             }
                    });
                }
                
                // Reset filter functionality
                const resetFilterButton = document.getElementById('reset-filter');
                if (resetFilterButton) {
                    resetFilterButton.addEventListener('click', function() {
                        if (projectFilterChoices) {
                            projectFilterChoices.removeActiveItems();
                        }

                        initializeTasksTable();
                    });
                } 
                
                const applySortButton = document.getElementById('apply-sort');
                if (applySortButton) {
                    applySortButton.addEventListener('click', function() {
                        let sortColumn, sortDirection;
                        
                        if (sortColumnChoices && sortDirectionChoices) {
                            sortColumn = sortColumnChoices.getValue(true);
                            sortDirection = sortDirectionChoices.getValue(true);
                        } else {
                            sortColumn = document.getElementById('sort_column').value;
                            sortDirection = document.getElementById('sort_direction').value;
                        }
                        
                        if (!sortColumn) {
                            alert('Please select a column to sort by');
                            return;
                        }
                        
                        let sortedData = [...tasksTableData];
                        
                        sortedData.sort(function(a, b) {
                            let aVal = a[sortColumn];
                            let bVal = b[sortColumn];
                            
                            if (aVal === null || aVal === undefined || aVal === 'N/A') aVal = '';
                            if (bVal === null || bVal === undefined || bVal === 'N/A') bVal = '';
                            
                            if (sortColumn === 'start_date' || sortColumn === 'due_date' || sortColumn === 'request_date') {
                                if (aVal === '' || aVal === 'N/A') aVal = new Date(0);
                                else aVal = new Date(aVal);
                                
                                if (bVal === '' || bVal === 'N/A') bVal = new Date(0);
                                else bVal = new Date(bVal);
                            }
                            else if (sortColumn === 'progress') {
                                aVal = parseInt(String(aVal).replace('%', '')) || 0;
                                bVal = parseInt(String(bVal).replace('%', '')) || 0;
                            }
                            else {
                                const aNum = parseFloat(aVal);
                                const bNum = parseFloat(bVal);
                                
                                if (!isNaN(aNum) && !isNaN(bNum)) {
                                    aVal = aNum;
                                    bVal = bNum;
                                } else {
                                    aVal = String(aVal).toLowerCase();
                                    bVal = String(bVal).toLowerCase();
                                }
                            }
                            
                            let result;
                            if (aVal < bVal) result = -1;
                            else if (aVal > bVal) result = 1;
                            else result = 0;
                            
                            return sortDirection === 'desc' ? -result : result;
                        });
                        
                        initializeTasksTable(sortedData);
                        
                        const closeButton = document.querySelector('[data-modal-close="sortByModal"]');
                        if (closeButton) {
                            closeButton.click();
                        }
                    });
                }
                
                // Reset sort functionality
                const resetSortButton = document.getElementById('reset-sort');
                if (resetSortButton) {
                    resetSortButton.addEventListener('click', function() {
                        if (sortColumnChoices && sortDirectionChoices) {
                            sortColumnChoices.setChoiceByValue('');
                            sortDirectionChoices.setChoiceByValue('asc');
                        } else {
                            document.getElementById('sort_column').value = '';
                            document.getElementById('sort_direction').value = 'asc';
                        }
                        
                        initializeTasksTable();
                    });
                }
                
                // Functions to handle filter and sort-by tags 
                function updateTaskIndexStyleTags() {
                    const filterContainer = document.getElementById('filterTagsContainer');
                    const sortContainer = document.getElementById('sortTagsContainer');
                    
                    if (!filterContainer || !sortContainer) return;
                    
                    // Clear containers
                    filterContainer.innerHTML = '';
                    sortContainer.innerHTML = '';
                    
                    let hasFilterTags = false;
                    let hasSortTags = false;
                    
                    // Filter tags
                    if (projectFilterChoices) {
                        const selectedProjects = projectFilterChoices.getValue(true);
                        if (selectedProjects && selectedProjects.length > 0) {
                            hasFilterTags = true;
                            
                            // Create filter tags container
                            filterContainer.innerHTML = `
                                <div class="flex gap-2 items-center p-2 border border-purple-200 bg-white rounded-md">
                                    <div id="filterTagsList" class="flex gap-2"></div>
                                </div>
                            `;
                            
                            const filterTagsList = document.getElementById('filterTagsList');
                            selectedProjects.forEach(project => {
                                filterTagsList.innerHTML += `
                                    <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">
                                        ${project}
                                    </span>
                                `;
                            });
                        }
                    }
                    
                    // Sort-by tags
                    if (sortColumnChoices && sortDirectionChoices) {
                        const selectedColumn = sortColumnChoices.getValue(true);
                        const selectedDirection = sortDirectionChoices.getValue(true);
                        
                        if (selectedColumn && selectedDirection) {
                            hasSortTags = true;
                            
                            const columnDisplayNames = {
                                'project_name': 'Project Name',
                                'feature_name': 'Feature Name',
                                'task_name': 'Task Name',
                                'type': 'Type',
                                'level': 'Level',
                                'category': 'Category',
                                'start_date': 'Start Date',
                                'due_date': 'Due Date',
                                'assignee_name': 'Assignee',
                                'priority': 'Priority',
                                'progress': 'Progress',
                                'status': 'Status',
                                'requester_name': 'Requested By',
                                'request_date': 'Requested Date'
                            };
                            
                            const displayColumn = columnDisplayNames[selectedColumn] || selectedColumn;
                            const displayDirection = selectedDirection.toUpperCase();
                            
                            // Create sort tags container
                            sortContainer.innerHTML = `
                                <div class="flex flex-wrap gap-2 items-center p-2 border border-orange-200 bg-white rounded-md">
                                    <div id="sortTagsList" class="flex flex-wrap gap-2"></div>
                                </div>
                            `;
                            
                            const sortTagsList = document.getElementById('sortTagsList');
                            sortTagsList.innerHTML = `
                                <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-orange-100 border-orange-200 text-orange-500 dark:bg-orange-500/20 dark:border-orange-500/20">
                                    ${displayColumn} (${displayDirection})
                                </span>
                            `;
                        }
                    }
                    
                    // Show/hide containers 
                    filterContainer.style.display = hasFilterTags ? 'block' : 'none';
                    sortContainer.style.display = hasSortTags ? 'block' : 'none';
                }
                
                // Remove tag functions
                window.removeFilterTag = function(projectName) {
                    if (projectFilterChoices) {
                        const currentValues = projectFilterChoices.getValue(true);
                        const newValues = currentValues.filter(value => value !== projectName);
                        projectFilterChoices.removeActiveItems();
                        if (newValues.length > 0) {
                            newValues.forEach(value => {
                                projectFilterChoices.setChoiceByValue(value);
                            });
                        }
                        updateTaskIndexStyleTags();
                    }
                };
                
                window.removeSortTag = function() {
                    if (sortColumnChoices && sortDirectionChoices) {
                        sortColumnChoices.setChoiceByValue('');
                        sortDirectionChoices.setChoiceByValue('asc');
                        updateTaskIndexStyleTags();
                    }
                };
                
                // Event listeners for apply/reset buttons only
                document.getElementById('apply-filter').addEventListener('click', function() {
                    updateTaskIndexStyleTags();
                });
                
                document.getElementById('reset-filter').addEventListener('click', function() {
                    if (projectFilterChoices) {
                        projectFilterChoices.removeActiveItems();
                    }
                    updateTaskIndexStyleTags();
                });
                
                const applySortBtn = document.getElementById('apply-sort');
                const resetSortBtn = document.getElementById('reset-sort');
                
                if (applySortBtn) {
                    applySortBtn.addEventListener('click', function() {
                        updateTaskIndexStyleTags();
                    });
                }
                
                if (resetSortBtn) {
                    resetSortBtn.addEventListener('click', function() {
                        if (sortColumnChoices) sortColumnChoices.setChoiceByValue('');
                        if (sortDirectionChoices) sortDirectionChoices.setChoiceByValue('asc');
                        updateTaskIndexStyleTags();
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>
