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
                                <h5><span class="counter-value" data-target="{{ $activeProjects }}">{{ number_format($activeProjects) }}</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    71%
                                </span>
                            </div>
                <p class="text-slate-500 dark:text-slate-200"> Your active projects out of {{ number_format($totalProjects) }} projects</p>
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
                                <h5><span class="counter-value" data-target="{{ $finishedProjects }}">{{ number_format($finishedProjects) }}</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                <p class="text-slate-500 dark:text-slate-200">Your finished projects out of {{ number_format($totalProjects) }} projects</p>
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
                                <h5><span class="counter-value" data-target="{{ $activeTasks }}">{{ number_format($activeTasks) }}</h5>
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
        </div><!--end col-->
        
        <div class="order-1 md:col-span-6 lg:col-span-3 xl:col-span-3 col-span-12 bg-purple-100 dark:bg-purple-500/20 card group-data-[skin=bordered]:border-purple-500/20 relative overflow-hidden">
            <div class="card-body">
                <h2 class="text-lg font-semibold mb-3">Finished Tasks</h2>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-checks absolute top-0 stroke-1 size-32 text-purple-200/50 dark:text-purple-500/20 ltr:-right-10 rtl:-left-10"><path d="m3 17 2 2 4-4"></path><path d="m3 7 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path></svg>
                <div class="flex items-center justify-center bg-purple-500 rounded-md size-12 text-15 text-purple-50">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-checks" class="lucide lucide-list-checks"><path d="m3 17 2 2 4-4"></path><path d="m3 7 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path></svg>
                </div>
                <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="{{ $finishedTasks }}">{{ number_format($finishedTasks) }}</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                <p class="text-slate-500 dark:text-slate-200">Your finished tasks out of {{ number_format($totalTasks) }} tasks</p>
            </div>
        </div><!--end col-->

        <!-- Row 2: Charts  -->
        <div class="order-2 col-span-12 md:col-span-12 lg:col-span-6 card">
            <div class="card-body">
                <div class="flex items-center gap-2 mb-3">
                    <h6 class="text-15 grow">Project Type</h6>
                </div>
                <div id="projectTypeChart" class="apex-charts" data-chart-colors="[&quot;bg-custom-500&quot;]" dir="ltr"></div>
            </div>
        </div><!--end col-->
        
        <div class="order-2 col-span-12 md:col-span-12 lg:col-span-6 card">
            <div class="card-body">
                <div class="flex items-center gap-2 mb-3">
                    <h6 class="text-15 grow">Project Category</h6>
                </div>
                <div id="projectCategoryChart" class="apex-charts" data-chart-colors="[&quot;bg-custom-500&quot;]" dir="ltr"></div>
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
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
        <script src="assets/js/contents/index.js"></script>
        
        <script>
            // Project by Status Chart
            function initProjectStatusChart() {
                const chartElement = document.querySelector("#projectStatusChart");
                if (!chartElement) {
                    console.warn('Project Status chart container not found');
                    return;
                }

                // Use Real Database Data
                var projectStatusLabels = {!! $projectStatusLabelsJson !!};
                var projectStatusSeries = {!! $projectStatusSeriesJson !!};
                var projectStatusColors = {!! $projectStatusColorsJson !!};

                donutChart(
                    'projectStatusChart',
                    projectStatusSeries,
                    projectStatusLabels,
                    310,
                    projectStatusColors,
                    'projects' 
                );
            }

            // Project by Type Chart 
            function initProjectTypeChart() {
                const chartElement = document.querySelector("#projectTypeChart");
                if (!chartElement) {
                    console.warn('Project Type chart container not found');
                    return;
                }

                // Use Real Database Data
                var projectTypeData = {!! $projectTypeDataJson !!};
                var projectTypeColors = {!! $projectTypeColorsJson !!};

                treemapChart(
                    'projectTypeChart', 
                    projectTypeData,  
                    null,          
                    270, 
                    projectTypeColors,
                    'projects' 
                );
            }

            // Project by Category Chart 
            function initProjectCategoryChart() {
                const chartElement = document.querySelector("#projectCategoryChart");
                if (!chartElement) {
                    console.warn('Project Category chart container not found');
                    return;
                }

                // Use Real Database Data
                var projectCategoryData = {!! $projectCategoryDataJson !!};
                var projectCategoryColors = {!! $projectCategoryColorsJson !!};
                console.log('category colors', projectCategoryColors);

                treemapChart(
                    'projectCategoryChart', 
                    projectCategoryData,  
                    null,          
                    270, 
                    projectCategoryColors, 
                    'projects'
                );
            }

            // Task by Status Chart
            function initTaskStatusChart() {
                const chartElement = document.querySelector("#taskStatusChart");
                if (!chartElement) {
                    console.warn('Task Status chart container not found');
                    return;
                }

                // Use Real Database Data
                var taskStatusLabels = {!! $taskStatusLabelsJson !!};
                var taskStatusSeries = {!! $taskStatusSeriesJson !!};
                var taskStatusColors = {!! $taskStatusColorsJson !!};

                donutChart(
                    'taskStatusChart',
                    taskStatusSeries,
                    taskStatusLabels,
                    270,
                    taskStatusColors,
                    'tasks'
                );
            }

            // Tasks by Assignee Chart (Bar Chart)
            function initTasksByAssigneeChart() {
                const chartElement = document.querySelector("#tasksByAssigneeChart");
                if (!chartElement) {
                    console.warn('Tasks by Assignee chart container not found');
                    return;
                }

                // Use Real Database Data
                var taskAssigneeLabels = {!! $taskAssigneeLabelsJson !!};
                var taskAssigneeSeries = {!! $taskAssigneeSeriesJson !!};
                var taskAssigneeColors = {!! $taskAssigneeColorsJson !!};

                verticalBarChart(
                    'tasksByAssigneeChart',
                    taskAssigneeSeries,
                    taskAssigneeLabels,
                    270,
                    taskAssigneeColors
                );
            }

            function initializeProjectCharts() {
                if (typeof ApexCharts !== 'undefined') {
                    // Project Charts
                    initProjectStatusChart();
                    initProjectTypeChart();
                    initProjectCategoryChart();
                    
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
    @endpush
</x-app-layout>