<x-app-layout>
    @section('title', 'Dashboard Project')

    @push('page-css')
        <style>
            #responseTimes,
            #pagesInteraction,
            #platformPerspective,
            #userDeviceCharts,
            #satisfactionRate,
            #dailyVisitInsights,
            #subscriptionDistribution,
            #lineWithDataLabel {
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
        </style>
    @endpush

    <!-- Content Start -->
    <div class="grid grid-cols-12 gap-x-5">
        <!-- Row 1: KPI Cards -->
        <div class="order-1 md:col-span-6 lg:col-span-3 xl:col-span-3 col-span-12 bg-green-100 dark:bg-green-500/20 card group-data-[skin=bordered]:border-green-500/20 relative overflow-hidden">
            <div class="card-body">
                <h2 class="text-lg font-semibold mb-3">Active Projects</h2>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-green-200/50 dark:text-green-500/20 ltr:-right-10 rtl:-left-10"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"></path></svg>
                <div class="flex items-center justify-center bg-green-500 rounded-md size-12 text-15 text-green-50">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="folder" class="lucide lucide-folder"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"></path></svg>
                </div>
                <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="142">142</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    71%
                                </span>
                            </div>
                <p class="text-slate-500 dark:text-slate-200"> Your running projects out of 200 projects</p>
            </div>
        </div><!--end col-->
        
        <div class="order-1 md:col-span-6 lg:col-span-3 xl:col-span-3 col-span-12 bg-orange-100 dark:bg-orange-500/20 card group-data-[skin=bordered]:border-orange-500/20 relative overflow-hidden">
            <div class="card-body">
                <h2 class="text-lg font-semibold mb-3">Finished Projects</h2>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-orange-200/50 dark:text-orange-500/20 ltr:-right-10 rtl:-left-10"><circle cx="12" cy="12" r="10"></circle><polygon points="10,8 16,12 10,16 10,8"></polygon></svg>
                <div class="flex items-center justify-center bg-orange-500 rounded-md size-12 text-15 text-orange-50">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="play-circle" class="lucide lucide-play-circle"><circle cx="12" cy="12" r="10"></circle><polygon points="10,8 16,12 10,16 10,8"></polygon></svg>
                </div>
                <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="87">87</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                <p class="text-slate-500 dark:text-slate-200">Your finished projects out of 200 projects</p>
            </div>
        </div><!--end col-->
        
        <div class="order-1 md:col-span-6 lg:col-span-3 xl:col-span-3 col-span-12 bg-sky-100 dark:bg-sky-500/20 card group-data-[skin=bordered]:border-sky-500/20 relative overflow-hidden">
            <div class="card-body">
                <h2 class="text-lg font-semibold mb-3">Active Tasks</h2>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-sky-200/50 dark:text-sky-500/20 ltr:-right-10 rtl:-left-10"><line x1="19" y1="5" x2="5" y2="19"></line><circle cx="6.5" cy="6.5" r="2.5"></circle><circle cx="17.5" cy="17.5" r="2.5"></circle></svg>
                <div class="flex items-center justify-center rounded-md size-12 bg-sky-500 text-15 text-sky-50">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="percent" class="lucide lucide-percent"><line x1="19" y1="5" x2="5" y2="19"></line><circle cx="6.5" cy="6.5" r="2.5"></circle><circle cx="17.5" cy="17.5" r="2.5"></circle></svg>
                </div>
                <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="67">67</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                <p class="text-slate-500 dark:text-slate-200">Your active tasks out of 100 tasks</p>
            </div>
        </div><!--end col-->
        
        <div class="order-1 md:col-span-6 lg:col-span-3 xl:col-span-3 col-span-12 bg-purple-100 dark:bg-purple-500/20 card group-data-[skin=bordered]:border-purple-500/20 relative overflow-hidden">
            <div class="card-body">
                <h2 class="text-lg font-semibold mb-3">Finished Tasks</h2>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-checks absolute top-0 stroke-1 size-32 text-purple-200/50 dark:text-purple-500/20 ltr:-right-10 rtl:-left-10"><path d="m3 17 2 2 4-4"></path><path d="m3 7 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path></svg>
                <div class="flex items-center justify-center bg-purple-500 rounded-md size-12 text-15 text-purple-50">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-checks" class="lucide lucide-list-checks"><path d="m3 17 2 2 4-4"></path><path d="m3 7 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path></svg>
                </div>
                <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="90">90</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                <p class="text-slate-500 dark:text-slate-200">Your finished tasks out of 200 tasks</p>
            </div>
        </div><!--end col-->

        <!-- Row 2: Charts  -->
        <div class="order-2 col-span-12 md:col-span-12 lg:col-span-6 card">
            <div class="card-body">
                <div class="flex items-center gap-2 mb-3">
                    <h6 class="text-15 grow">Project by Type</h6>
                </div>
                <div id="projectTypeChart" class="apex-charts" data-chart-colors="[&quot;bg-custom-500&quot;]" dir="ltr"></div>
            </div>
        </div><!--end col-->
        
        <div class="order-2 col-span-12 md:col-span-12 lg:col-span-6 card">
            <div class="card-body">
                <div class="flex items-center gap-2 mb-3">
                    <h6 class="text-15 grow">Project Category</h6>
                </div>
                <div id="platformPerspective" class="apex-charts" data-chart-colors="[&quot;bg-custom-500&quot;]" dir="ltr"></div>
            </div>
        </div><!--end col-->

        <!-- Row 3: Analytics -->
        <div class="order-3 col-span-12 md:col-span-12 lg:col-span-6 flex gap-4">
            <!-- Project Status Card -->
            <div class="card flex-1">
                <div class="card-body">
                    <h6 class="mb-3 text-15">Project Status</h6>
                    <div id="projectStatusChart" class="apex-charts" data-chart-colors="[&quot;bg-green-500&quot;, &quot;bg-red-500&quot;, &quot;bg-orange-500&quot;]" dir="ltr"></div>
                </div>
            </div>
            
            <!-- Task Status Card -->
            <div class="card flex-1">
                <div class="card-body">
                    <h6 class="mb-3 text-15">Task Status</h6>
                    <div id="taskStatusChart" class="apex-charts" data-chart-colors="[&quot;bg-emerald-500&quot;, &quot;bg-rose-500&quot;, &quot;bg-violet-500&quot;]" dir="ltr"></div>
                </div>
            </div>
        </div><!--end col-->

        <div class="order-3 col-span-12 md:col-span-12 lg:col-span-6 card">
            <div class="card-body">
                <h6 class="mb-3 text-15">Tasks by Assignee</h6>
                <div id="tasksByAssigneeChart" class="apex-charts" data-chart-colors="[&quot;bg-blue-500&quot;]" dir="ltr"></div>
            </div>
        </div><!--end col-->
                    
    </div>
    <!-- Content End -->

    @push('page-js')
        <!-- Load core libraries first -->
        <script src="assets/libs/choices.js/public/assets/scripts/choices.min.js"></script>
        
        <!-- Load ApexCharts -->
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
        
        <!-- Project Dashboard Charts Initialization -->
        <script>
            // Project by Status Chart
            function initProjectStatusChart() {
                const chartElement = document.querySelector("#projectStatusChart");
                if (!chartElement) {
                    console.warn('Project Status chart container not found');
                    return;
                }

                var options = {
                    series: [87, 24, 31],
                    labels: ['On Going', 'Not Started', 'Finished'],
                    chart: {
                        height: 270,
                        type: 'donut',
                    },
                    plotOptions: {
                        pie: {
                            startAngle: -90,
                            donut: {
                                size: '75%'
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    fill: {
                        type: 'gradient',
                    },
                    colors: ['#10b981', '#ef4444', '#f97316'], // Green, Red, Orange
                    legend: {
                        formatter: function (val, opts) {
                            return val 
                        },
                        position: 'bottom'
                    }
                };

                var chart = new ApexCharts(chartElement, options);
                chart.render();
                chartElement._chart = chart;
            }

            // Project by Type Chart 
            function initProjectTypeChart() {
                const chartElement = document.querySelector("#projectTypeChart");
                if (!chartElement) {
                    console.warn('Project Type chart container not found');
                    return;
                }

                var options = {
                    series: [
                        {
                            data: [
                                {
                                    x: 'Project',
                                    y: 58
                                },
                                {
                                    x: 'Product',
                                    y: 34
                                },
                                {
                                    x: 'Infrastructure',
                                    y: 28
                                },
                                {
                                    x: 'MaaS',
                                    y: 15
                                },
                                {
                                    x: 'Procurement',
                                    y: 7
                                }
                            ]
                        }
                    ],
                    legend: {
                        show: false
                    },
                    chart: {
                        height: 270,
                        type: 'treemap',
                        toolbar: {
                            show: false
                        }
                    },
                    colors: [
                        '#4285f4', // Blue (primary)
                        '#5a9fd4', // Blue (lighter)
                        '#6bb6ff', // Blue (lighter)
                        '#87ceeb', // Blue (lightest)
                        '#a4d4f4'  // Blue (very light)
                    ],
                    plotOptions: {
                        treemap: {
                            distributed: true,
                            enableShades: false
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontSize: '12px',
                            fontWeight: 'bold',
                            colors: ['#fff']
                        },
                        formatter: function(text, op) {
                            return [text, op.value]
                        },
                        offsetY: -4
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val + " projects"
                            }
                        }
                    }
                };

                var chart = new ApexCharts(chartElement, options);
                chart.render();
                chartElement._chart = chart;
            }

            // Task by Status Chart
            function initTaskStatusChart() {
                const chartElement = document.querySelector("#taskStatusChart");
                if (!chartElement) {
                    console.warn('Task Status chart container not found');
                    return;
                }

                var options = {
                    series: [60, 25, 15],
                    labels: ['In Progress', 'Review', 'Done'],
                    chart: {
                        height: 270,
                        type: 'donut',
                    },
                    plotOptions: {
                        pie: {
                            startAngle: -90,
                            donut: {
                                size: '75%'
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    fill: {
                        type: 'gradient',
                    },
                    colors: ['#10b981', '#3b82f6', '#f97316'], // Green, Blue, Orange
                    legend: {
                        formatter: function (val, opts) {
                            return val 
                        },
                        position: 'bottom'
                    }
                };

                var chart = new ApexCharts(chartElement, options);
                chart.render();
                chartElement._chart = chart;
            }

            // Tasks by Assignee Chart (Bar Chart)
            function initTasksByAssigneeChart() {
                const chartElement = document.querySelector("#tasksByAssigneeChart");
                if (!chartElement) {
                    console.warn('Tasks by Assignee chart container not found');
                    return;
                }

                var options = {
                    series: [{
                        name: 'Tasks Assigned',
                        data: [45, 38, 35, 28, 25, 22, 18, 15]
                    }],
                    chart: {
                        type: 'bar',
                        height: 270,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            borderRadius: 4,
                            horizontal: false,
                            columnWidth: '60%',
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    colors: ['#3b82f6'],
                    xaxis: {
                        categories: ['John Doe', 'Sarah Wilson', 'Mike Johnson', 'Emily Davis', 'Alex Brown', 'Lisa Chen', 'David Lee', 'Anna Smith'],
                        labels: {
                            style: {
                                fontSize: '12px'
                            },
                            rotate: -45
                        }
                    },
                    yaxis: {
                        title: {
                            text: 'Number of Tasks'
                        }
                    },
                    grid: {
                        show: true,
                        borderColor: '#e2e8f0',
                        strokeDashArray: 0,
                        position: 'back',
                        xaxis: {
                            lines: {
                                show: false
                            }
                        },
                        yaxis: {
                            lines: {
                                show: true
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val + " tasks"
                            }
                        }
                    }
                };

                var chart = new ApexCharts(chartElement, options);
                chart.render();
                chartElement._chart = chart;
            }

            function initializeProjectCharts() {
                if (typeof ApexCharts !== 'undefined') {
                    // Project Charts
                    initProjectStatusChart();
                    initProjectTypeChart();
                    
                    // Task Charts
                    initTaskStatusChart();
                    initTasksByAssigneeChart();
                    
                    console.log('Project and Task dashboard charts initialized');
                    window.projectChartsInitialized = true;
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                if (typeof ApexCharts !== 'undefined') {
                    initializeProjectCharts();
                } else {
                    setTimeout(function() {
                        if (typeof ApexCharts !== 'undefined') {
                            initializeProjectCharts();
                        }
                    }, 1000);
                }
            });
        </script>
        
        <!-- Load analytics initialization last -->
        <script src="assets/js/pages/dashboards-analytics.init.js"></script>
        
        <script>
            (function() {
                let attempts = 0;
                const maxAttempts = 10;
                
                function ensureChartsInitialized() {
                    attempts++;
                    
                    if (typeof ApexCharts !== 'undefined' && !window.chartsInitialized) {
                        const containers = document.querySelectorAll('#responseTimes, #pagesInteraction, #userDeviceCharts, #satisfactionRate');
                        if (containers.length > 0) {
                            if (typeof initializeAllCharts === 'function') {
                                initializeAllCharts();
                                return;
                            }
                        }
                    }
                    
                    if (attempts < maxAttempts && !window.chartsInitialized) {
                        setTimeout(ensureChartsInitialized, 200);
                    }
                }
                
                setTimeout(ensureChartsInitialized, 300);
            })();
        </script>
    @endpush
</x-app-layout>