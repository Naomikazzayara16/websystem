<x-app-layout>
    @section('title', 'Dashboard')

    @push('page-css')
        <style>
            /* Timeline vertical line */
            .timeline-container::before {
                content: '';
                position: absolute;
                left: 60px; 
                top: 0;
                bottom: 0;
                width: 2px;
                background: transparent;
                border-left: 2px dashed #cbd5e1;
                z-index: 1;
            }
            
            .dark .timeline-container::before {
                border-left-color: #64748b;
            }

            .timeline-line {
                z-index: 0;
            }
            
            .timeline-dot {
                z-index: 10;
                margin-left: 6px; 
                position: relative;
                background-clip: padding-box; 
            }
            
            .timeline-container .flex-1.ml-8 {
                margin-left: 1.5rem !important; 
            }
            
            #responseTimes,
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
            }
            
            .dataTables_filter {
                display: none !important;
            }
            
            .dataTables_info {
                display: none;
            }

            #tasks-table_paginate {
                display: none !important;
            }

            #task-table_info {
                display: none !important;
            }
        </style>
    @endpush

    <!-- Content Start -->
    <div class="grid grid-cols-12 gap-6">
        <!-- Left Column -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <!-- Profile Card -->
            <div class="card">
                <div class="card-body">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=IA" alt="Profile" class="size-12 rounded-full border-2 border-slate-200 dark:border-zink-600">
                        </div>
                        <div class="flex-1">
                            <h5 class="text-15 font-semibold text-slate-800 dark:text-zink-100 mb-1">Andi</h5>
                            <p class="text-13 text-slate-500 dark:text-slate-400">Developer</p>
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
                    <h6 class="text-15 font-semibold mb-4 flex-shrink-0">Attendance Summary</h6>
                    <h7 class="text-sm font-medium text-slate-400 dark:text-slate-300 mb-3 block sticky top-0 bg-white dark:bg-zink-700 py-1 z-10">This Month</h7>
                    <div class="mb-4 flex-shrink-0">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-3 bg-green-50 dark:bg-green-500/10 rounded">
                                <div class="text-xl font-semibold text-green-600 dark:text-green-400">28</div>
                                <div class="text-xs text-slate-600 dark:text-slate-300">Total Check In</div>
                            </div>
                            <div class="text-center p-3 bg-sky-50 dark:bg-sky-500/10 rounded">
                                <div class="text-xl font-semibold text-sky-600 dark:text-sky-400">28</div>
                                <div class="text-xs text-slate-600 dark:text-slate-300">Total Check Out</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto min-h-0">
                        <h7 class="text-sm font-medium text-slate-400 dark:text-slate-300 mb-3 block sticky top-0 bg-white dark:bg-zink-700 py-1 z-10">Daily Attendance Log</h7>
                        <div class="pr-2">
                            <div class="relative timeline-container">
                                <div class="space-y-5">
                                    <!-- Today - Jul 31 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">31 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-500 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 30 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">30 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-500 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 29 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">29 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Work From Home</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200 dark:border-transparent">WFH</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 09:15 AM</div>
                                                    <div>Check Out: 05:45 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 28 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">28 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-500 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 27 (Weekend - Absent) -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">27 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 26 (Weekend - Absent) -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">26 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 25 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">25 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 24 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">24 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Work From Home</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200 dark:border-transparent">WFH</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 23 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">23 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 22 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">22 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Work From Home</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200 dark:border-transparent">WFH</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:28 AM</div>
                                                    <div>Check Out: 05:28 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 15 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">15 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 10 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">10 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Work From Home</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200 dark:border-transparent">WFH</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:26 AM</div>
                                                    <div>Check Out: 05:26 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 05 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">05 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jul 01 -->
                                    <div class="relative flex items-start">
                                        <div class="flex-shrink-0 w-16 text-right pr-4">
                                            <div class="text-xs font-medium text-slate-700 dark:text-slate-300">01 Jul</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">2025</div>
                                        </div>
                                        <div class="relative w-3 h-3 bg-green-400 rounded-full border-2 border-white dark:border-zink-700 shadow timeline-dot"></div>
                                        <div class="flex-1 ml-8 max-w-xs">
                                            <div class="bg-white dark:bg-zink-600 rounded-lg p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Jakarta</h4>
                                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200 dark:border-transparent">WFO</span>
                                                </div>
                                                <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <div>Check In: 08:30 AM</div>
                                                    <div>Check Out: 05:30 PM</div>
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
                                <h5><span class="counter-value" data-target="{{ $totalDeals }}">{{ $totalDeals }}</span></h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    6.8%
                                </span>
                            </div>
                            <p class="text-slate-500 dark:text-slate-200">Your deal leads out of {{ $totalLeads }} total leads</p>
                    </div>
                </div>
                
                <div class="bg-orange-100 dark:bg-orange-500/20 card group-data-[skin=bordered]:border-orange-500/20 relative overflow-hidden">
                    <div class="card-body">
                        <h2 class="text-lg font-semibold mb-3">Total Projects</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-orange-200/50 dark:text-orange-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                        <div class="flex items-center justify-center bg-orange-500 rounded-md size-12 text-15 text-orange-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="cog" class="lucide lucide-cog"><path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"></path><path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"></path><path d="M12 2v2"></path><path d="M12 22v-2"></path><path d="m17 20.66-1-1.73"></path><path d="M11 10.27 7 3.34"></path><path d="m20.66 17-1.73-1"></path><path d="m3.34 7 1.73 1"></path><path d="M14 12h8"></path><path d="M2 12h2"></path><path d="m20.66 7-1.73 1"></path><path d="m3.34 17 1.73-1"></path><path d="m17 3.34-1 1.73"></path><path d="m11 13.73-4 6.93"></path></svg>
                        </div>                            <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="103">103</span></h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    12.3%
                                </span>
                            </div>
                        <p class="text-slate-500 dark:text-slate-200">Your active projects out of 200 projects</p>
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
                            <h5><span class="counter-value" data-target="150">150</span></h5>
                            <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                    <polyline points="16 17 22 17 22 11"></polyline>
                                </svg>
                                8.5%
                            </span>
                        </div>
                        <p class="text-slate-500 dark:text-slate-200">Your active tasks out of 200 tasks</p>
                    </div>
                </div>
            </div>

            <!-- Row 2: Top Tasks Table -->
            <div class="card">
                <div class="card-body">
                    <div class="flex items-center gap-3 mb-4">
                        <h6 class="text-15 grow">Tasks</h6>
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
                <h5 class="text-16">Filtering Data</h5>
                <button data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="project_filter" class="inline-block mb-2 text-base font-medium">Project</label>
                            <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                <option value="">- No selected -</option>
                                <option value="">Project Alpha</option>
                                <option value="">Project Beta</option>
                                <option value="">Project Gamma</option>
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
                                <option value="">- Select Column -</option>
                                <option value="no">No</option>
                                <option value="project_name">Project Name</option>
                                <option value="feature_name">Feature Name</option>
                                <option value="task_name">Task Name</option>
                                <option value="type">Type</option>
                                <option value="level">Level</option>
                                <option value="category">Category</option>
                                <option value="start_date">Start Date</option>
                                <option value="due_date">Due Date</option>
                                <option value="assignee">Assignee</option>
                                <option value="priority">Priority</option>
                                <option value="progress">Progress</option>
                                <option value="status">Status</option>
                                <option value="requested_by">Requested By</option>
                                <option value="requested_date">Requested Date</option>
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
        <!-- Load core libraries first -->
        <script src="assets/libs/choices.js/public/assets/scripts/choices.min.js"></script>
        <script src="assets/libs/@popperjs/core/umd/popper.min.js"></script>
        <script src="assets/libs/tippy.js/tippy-bundle.umd.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/prismjs/prism.js"></script>
        <script src="assets/libs/lucide/umd/lucide.js"></script>
        <script src="assets/js/tailwick.bundle.js"></script>
        
        <!-- Load index.js for DataTable functions -->
        <script src="assets/js/contents/index.js"></script>
        
        <!-- Load ApexCharts before analytics init -->
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
        
        <!-- Load analytics initialization last -->
        <script src="assets/js/pages/dashboards-analytics.init.js"></script>
        

        <!-- Task Distribution Chart -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Task Distribution Chart
                function initTaskDistributionChart() {
                    if (typeof ApexCharts === 'undefined') {
                        setTimeout(initTaskDistributionChart, 100);
                        return;
                    }

                    const taskContainer = document.querySelector('#taskDistributionChart');
                    if (!taskContainer) return;

                    const options = {
                        series: [
                            {
                                name: 'Done',
                                data: [44, 35, 58, 42]
                            },
                            {
                                name: 'Review',
                                data: [13, 22, 20, 18]
                            },
                            {
                                name: 'In Progress',
                                data: [11, 15, 12, 10]
                            }
                        ],
                        chart: {
                            type: 'bar',
                            height: 350,
                            stacked: true,
                            toolbar: {
                                show: false
                            },
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 800
                            }
                        },
                        colors: ['#10b981', '#3b82f6','#ef4444'],
                        plotOptions: {
                            bar: {
                                horizontal: true,
                                columnWidth: '55%',
                                endingShape: 'rounded',
                                borderRadius: 4
                            },
                        },
                        dataLabels: {
                            enabled: true,
                            formatter: function (val) {
                                return val + ' tasks'
                            },
                            style: {
                                fontSize: '11px',
                                fontWeight: 'normal',
                                colors: ['#fff']
                            }
                        },
                        stroke: {
                            show: true,
                            width: 2,
                            colors: ['transparent']
                        },
                        xaxis: {
                            categories: ['E-Commerce Platform', 'Mobile App Development', 'API Integration', 'Database Migration'],
                            labels: {
                                style: {
                                    colors: '#64748b',
                                    fontSize: '12px'
                                }
                            },
                            title: {
                                text: 'Number of Tasks',
                                style: {
                                    color: '#64748b',
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            title: {
                                text: 'Projects',
                                style: {
                                    color: '#64748b',
                                    fontSize: '12px'
                                }
                            },
                            labels: {
                                style: {
                                    colors: '#64748b',
                                    fontSize: '12px'
                                }
                            }
                        },
                        fill: {
                            opacity: 1
                        },
                        grid: {
                            show: true,
                            borderColor: '#e2e8f0',
                            strokeDashArray: 3
                        },
                        legend: {
                            position: 'top',
                            horizontalAlign: 'right',
                            floating: false,
                            fontSize: '12px',
                            fontFamily: 'Inter, sans-serif',
                            markers: {
                                width: 12,
                                height: 12,
                                radius: 3
                            }
                        },
                        tooltip: {
                            theme: 'light',
                            y: {
                                formatter: function (val, opts) {
                                    return val + ' tasks';
                                }
                            }
                        }
                    };

                    const chart = new ApexCharts(taskContainer, options);
                    chart.render();
                }

                // Initialize the chart with a small delay
                setTimeout(initTaskDistributionChart, 500);

                // Define dummy data for tasks table
                const tasksData = [
                    {
                        id: 1,
                        project_name: "Project Alpha",
                        type: "Feature",
                        level: "High",
                        feature_name: "Security Module",
                        task_name: "Authentication System",
                        category: "Backend",
                        start_date: "01 Jul 2025",
                        due_date: "15 Jul 2025",
                        assignee_name: "John Doe",
                        priority: "High",
                        progress: "72%",
                        status: "In Progress",
                        requester_name: "Project Manager",
                        request_date: "25 Jun 2025"
                    },
                    {
                        id: 2,
                        project_name: "Project Beta",
                        type: "Bug Fix",
                        level: "Medium",
                        feature_name: "Payment System",
                        task_name: "API Integration",
                        category: "Backend",
                        start_date: "05 Jul 2025",
                        due_date: "20 Jul 2025",
                        assignee_name: "Jane Smith",
                        priority: "Medium",
                        progress: "45%",
                        status: "In Progress",
                        requester_name: "Client",
                        request_date: "30 Jun 2025"
                    },
                    {
                        id: 3,
                        project_name: "Project Gamma",
                        type: "Enhancement",
                        level: "Low",
                        feature_name: "Frontend",
                        task_name: "UI/UX Design",
                        category: "Frontend",
                        start_date: "10 Jul 2025",
                        due_date: "25 Jul 2025",
                        assignee_name: "Mike Johnson",
                        priority: "Low",
                        progress: "90%",
                        status: "Completed",
                        requester_name: "Design Team",
                        request_date: "05 Jul 2025"
                    },
                    {
                        id: 4,
                        project_name: "Project Alpha",
                        type: "Feature",
                        level: "High",
                        feature_name: "Backend",
                        task_name: "Database Migration",
                        category: "Database",
                        start_date: "15 Jul 2025",
                        due_date: "30 Jul 2025",
                        assignee_name: "Alice Lee",
                        priority: "Medium",
                        progress: "25%",
                        status: "Pending",
                        requester_name: "System Admin",
                        request_date: "10 Jul 2025"
                    },
                    {
                        id: 5,
                        project_name: "Project Beta",
                        type: "Testing",
                        level: "Medium",
                        feature_name: "Quality Assurance",
                        task_name: "Testing & QA",
                        category: "Testing",
                        start_date: "20 Jul 2025",
                        due_date: "05 Aug 2025",
                        assignee_name: "Bob Wilson",
                        priority: "High",
                        progress: "65%",
                        status: "In Progress",
                        requester_name: "QA Lead",
                        request_date: "15 Jul 2025"
                    },
                    {
                        id: 6,
                        project_name: "Project Gamma",
                        type: "Documentation",
                        level: "Low",
                        feature_name: "Documentation",
                        task_name: "Technical Documentation",
                        category: "Documentation",
                        start_date: "25 Jul 2025",
                        due_date: "10 Aug 2025",
                        assignee_name: "Sarah Davis",
                        priority: "Low",
                        progress: "30%",
                        status: "Pending",
                        requester_name: "Technical Writer",
                        request_date: "20 Jul 2025"
                    },
                    {
                        id: 7,
                        project_name: "Project Delta",
                        type: "Enhancement",
                        level: "Medium",
                        feature_name: "Performance",
                        task_name: "Performance Optimization",
                        category: "Backend",
                        start_date: "01 Aug 2025",
                        due_date: "15 Aug 2025",
                        assignee_name: "Tom Brown",
                        priority: "Medium",
                        progress: "55%",
                        status: "In Progress",
                        requester_name: "Performance Team",
                        request_date: "25 Jul 2025"
                    },
                    {
                        id: 8,
                        project_name: "Project Beta",
                        type: "Security",
                        level: "High",
                        feature_name: "Security",
                        task_name: "Security Audit",
                        category: "Security",
                        start_date: "05 Aug 2025",
                        due_date: "20 Aug 2025",
                        assignee_name: "Emily Taylor",
                        priority: "High",
                        progress: "15%",
                        status: "Pending",
                        requester_name: "Security Team",
                        request_date: "01 Aug 2025"
                    },
                    {
                        id: 9,
                        project_name: "Project Gamma",
                        type: "Feature",
                        level: "Medium",
                        feature_name: "Mobile",
                        task_name: "Mobile Responsiveness",
                        category: "Frontend",
                        start_date: "10 Aug 2025",
                        due_date: "25 Aug 2025",
                        assignee_name: "Chris Anderson",
                        priority: "Medium",
                        progress: "80%",
                        status: "In Progress",
                        requester_name: "Mobile Team",
                        request_date: "05 Aug 2025"
                    },
                    {
                        id: 10,
                        project_name: "Project Alpha",
                        type: "DevOps",
                        level: "High",
                        feature_name: "DevOps",
                        task_name: "Deployment Setup",
                        category: "DevOps",
                        start_date: "15 Aug 2025",
                        due_date: "30 Aug 2025",
                        assignee_name: "David Martinez",
                        priority: "High",
                        progress: "40%",
                        status: "In Progress",
                        requester_name: "DevOps Team",
                        request_date: "10 Aug 2025"
                    }
                ];

                // Override AJAX for tasks table to use dummy data
                const originalAjax = $.ajax;
                $.ajax = function(options) {
                    if (options.url && options.url.includes('/api/dashboard/tasks')) {
                        // Simulate server response with pagination
                        const start = parseInt(options.data?.start) || 0;
                        const length = parseInt(options.data?.length) || 10;
                        const data = tasksData.slice(start, start + length);

                        if (options.success) {
                            setTimeout(() => {
                                options.success({
                                    draw: options.data?.draw || 1,
                                    recordsTotal: tasksData.length,
                                    recordsFiltered: tasksData.length,
                                    data: data
                                });
                            }, 300);
                        }
                        return { abort: function() {} };
                    }
                    return originalAjax.apply(this, arguments);
                };

                // Initialize DataTable with Button functionality
                console.log('Checking for loadDataTableWithButton function...');
                console.log('Function available:', typeof window.loadDataTableWithButton);
                console.log('Function available (global):', typeof loadDataTableWithButton);
                
                if (typeof loadDataTableWithButton === 'function') {
                    console.log('Initializing DataTable with loadDataTableWithButton...');
                    loadDataTableWithButton({
                        ajaxUrl: '/api/dashboard/tasks', 
                        tableId: '#tasks-table', 
                        filters: [], 
                        isFilter: false, 
                        columns: [
                            { data: 'id', name: 'id', title: 'No',orderable: false },
                            { data: 'project_name', name: 'project_name', title: 'Project Name',orderable: false },
                            { data: 'feature_name', name: 'feature', title: 'Feature',orderable: false },
                            { data: 'task_name', name: 'task', title: 'Task',orderable: false },
                            { data: 'type', name: 'type', title: 'Type',orderable: false },
                            { data: 'level', name: 'level', title: 'Level',orderable: false },
                            { data: 'category', name: 'category', title: 'Category',orderable: false },
                            { data: 'start_date', name: 'start_date', title: 'Start Date',orderable: false },
                            { data: 'due_date', name: 'due_date', title: 'Due Date',orderable: false },
                            { data: 'assignee_name', name: 'assignee_name', title: 'Assignee',orderable: false },
                            { data: 'priority', name: 'priority', title: 'Priority',orderable: false },
                            { data: 'progress', name: 'percentage_progress', title: 'Progress',orderable: false },
                            { data: 'status', name: 'status', title: 'Status',orderable: false },
                            { data: 'requester_name', name: 'requester_name', title: 'Requested By',orderable: false },
                            { data: 'request_date', name: 'request_date', title: 'Requested Date',orderable: false }
                        ]
                    });
                } 
            });
        </script>
    @endpush
</x-app-layout>
