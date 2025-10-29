<x-app-layout>
    @section('title', 'Dashboard Marketing')

    @push('page-css')
        <style>
            #responseTimes,
            #pagesInteraction,
            #leadsCategory,
            #userDeviceCharts,
            #satisfactionRate,
            #dailyVisitInsights,
            #subscriptionDistribution,
            #leadsDistributionChart,
            #leadsReportChart {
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

            .dataTables_wrapper .sorting:before,
            .dataTables_wrapper .sorting:after,
            .dataTables_wrapper .sorting_asc:before,
            .dataTables_wrapper .sorting_asc:after,
            .dataTables_wrapper .sorting_desc:before,
            .dataTables_wrapper .sorting_desc:after {
                display: none !important;
            }
            
            .dataTables_wrapper .sorting {
                cursor: default !important;
            }

            #task-table_paginate {
                display: none !important;
            }

        </style>
    @endpush

    <!-- Content Start -->
    <div class="grid grid-cols-12 gap-x-5">
                    <!-- Row 1: -->
                    <!-- KPI Cards -->
                    <div class="order-1 md:col-span-6 lg:col-span-3 col-span-12 2xl:order-1 bg-green-100 dark:bg-green-500/20 card 2xl:col-span-2 group-data-[skin=bordered]:border-green-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Total Companies</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-green-200/50 dark:text-green-500/20 ltr:-right-10 rtl:-left-10"><path d="M6 5v11"></path><path d="M12 5v6"></path><path d="M18 5v14"></path></svg>
                            <div class="flex items-center justify-center bg-green-500 rounded-md size-12 text-15 text-green-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <h5 class="mt-5 mb-2"><span class="counter-value" data-target="{{ $totalCompanies }}">{{ number_format($totalCompanies) }}</span></h5>
                            <p class="text-slate-500 dark:text-slate-200">Companies added to the system</p>
                        </div>
                    </div><!--end col-->
                    
                    <div class="order-2 md:col-span-6 lg:col-span-3 col-span-12 2xl:order-1 bg-orange-100 dark:bg-orange-500/20 card 2xl:col-span-2 group-data-[skin=bordered]:border-orange-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Total Clients</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-orange-200/50 dark:text-orange-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                            <div class="flex items-center justify-center bg-orange-500 rounded-md size-12 text-15 text-orange-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="cog" class="lucide lucide-cog"><path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"></path><path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"></path><path d="M12 2v2"></path><path d="M12 22v-2"></path><path d="m17 20.66-1-1.73"></path><path d="M11 10.27 7 3.34"></path><path d="m20.66 17-1.73-1"></path><path d="m3.34 7 1.73 1"></path><path d="M14 12h8"></path><path d="M2 12h2"></path><path d="m20.66 7-1.73 1"></path><path d="m3.34 17 1.73-1"></path><path d="m17 3.34-1 1.73"></path><path d="m11 13.73-4 6.93"></path></svg>
                            </div>
                            <h5 class="mt-5 mb-2"><span class="counter-value" data-target="{{ $totalClients }}">{{ number_format($totalClients) }}</span></h5>
                            <p class="text-slate-500 dark:text-slate-200">Clients added to the system</p>
                        </div>
                    </div><!--end col-->
                    
                    <!-- Leads Distribution Chart -->
                    <div class="order-5 col-span-12 md:col-span-6 lg:col-span-4 2xl:order-1 2xl:col-span-4 2xl:row-span-2 card flex-1">
                        <div class="card-body">
                            <h6 class="mb-3 text-15">Leads Distribution</h6>
                            <div id="leadsDistributionChart" class="apex-charts" data-chart-colors="[&quot;bg-emerald-500&quot;, &quot;bg-blue-500&quot;, &quot;bg-orange-500&quot;]" dir="ltr"></div>
                        </div>
                    </div><!--end col-->
                    
                    <!-- Leads Status Chart -->
                    <div class="order-6 col-span-12 md:col-span-6 lg:col-span-4 2xl:order-1 2xl:col-span-4 2xl:row-span-2 card">
                        <div class="card-body h-full flex flex-col">
                            <div class="flex items-center gap-4 mb-3">
                                <h6 class="text-15 grow">Leads Status</h6>
                            </div>
                            <div class="flex-1">
                                <div id="leadsStatusFunnel" class="apex-charts h-full" data-chart-colors="[&quot;bg-red-500&quot;, &quot;bg-orange-500&quot;, &quot;bg-yellow-500&quot;, &quot;bg-blue-500&quot;, &quot;bg-purple-500&quot;, &quot;bg-green-500&quot;, &quot;bg-custom-500&quot;]" dir="ltr" style="min-height: 400px;"></div>
                            </div>
                        </div>
                    </div><!--end col-->
                    
                    <!-- Total Deals -->
                    <div class="order-3 md:col-span-6 lg:col-span-3 col-span-12 2xl:order-1 bg-sky-100 dark:bg-sky-500/20 card 2xl:col-span-2 group-data-[skin=bordered]:border-sky-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Total Deals</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-sky-200/50 dark:text-sky-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                            <div class="flex items-center justify-center rounded-md size-12 bg-sky-500 text-15 text-sky-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="coins" class="lucide lucide-coins"><circle cx="8" cy="8" r="6"></circle><path d="M18.09 10.37A6 6 0 1 1 10.34 18"></path><path d="M7 6h1v4"></path><path d="m16.71 13.88.7.71-2.82 2.82"></path></svg>
                            </div>
                            <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="{{ $totalDeals }}">{{ number_format($totalDeals) }}</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                            
                            <p class="text-slate-500 dark:text-slate-200">Deals out of {{ number_format($totalLeads) }} leads</p>
                        </div>
                    </div><!--end col-->
                    
                    <!-- Total Non-Deals -->
                    <div class="order-4 md:col-span-6 lg:col-span-3 col-span-12 2xl:order-1 bg-purple-100 dark:bg-purple-500/20 card 2xl:col-span-2 group-data-[skin=bordered]:border-purple-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Total Non-Deals</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-purple-200/50 dark:text-purple-500/20 ltr:-right-10 rtl:-left-10"><path d="M6 5v11"></path><path d="M12 5v6"></path><path d="M18 5v14"></path></svg>
                            <div class="flex items-center justify-center bg-purple-500 rounded-md size-12 text-15 text-purple-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="{{ $totalNonDeals }}">{{ number_format($totalNonDeals) }}</h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                            <p class="text-slate-500 dark:text-slate-200">Non-Deals out of {{ number_format($totalLeads) }} leads</p>
                        </div>
                    </div><!--end col-->

                    <!-- Row 2 -->
                    <div class="order-7 col-span-12 lg:col-span-4 card">
                        <div class="card-body">
                            <h6 class="mb-2 text-15">Leads Reports</h6>
                            <h7 class="text-sm font-medium text-slate-400 dark:text-slate-300 mb-3 block sticky top-0 bg-white dark:bg-zink-700 py-1 z-10">This Year</h7>
                            <div id="leadsReportChart" class="apex-charts" data-chart-colors="[&quot;bg-custom-500&quot;, &quot;bg-green-500&quot;]" dir="ltr"></div>
                        </div>
                    </div><!--end col-->
                    <div class="order-8 col-span-12 lg:col-span-8 card">
                        <div class="card-body">
                            <div class="flex items-center gap-2 mb-3">
                                <h6 class="text-15 grow">Leads Category</h6>
                                
                            </div>
                            <div id="leadsCategory" class="apex-charts" data-chart-colors="[&quot;bg-custom-500&quot;]" dir="ltr"></div>
                            <div id="chartdiv"></div>
                        </div>
                    </div><!--end col-->

                    <!-- Row 3 -->
                    <!-- Most Valuable Clients Table -->
                    <div class="order-9 col-span-12 lg:col-span-6 card">
                        <div class="card-body">
                            <div class="grid items-center grid-cols-1 gap-3 xl:grid-cols-12 mb-4">
                                <div class="xl:col-span-12">
                                    <h6 class="text-15">Top 10 Valuable Clients</h6>
                                </div><!--end col-->
                            </div><!--end grid-->
                    
                            <table id="valuable_clients_table" class="table-data w-full display hover group">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Client's Name</th>
                                        <th>Total Leads</th>
                                        <th>Total Deals</th>
                                        <th>Total Income</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                            
                        </div>
                    </div><!--end col-->
                    
                    <!-- PIC Performance Report Table -->
                    <div class="order-10 col-span-12 lg:col-span-6 card">
                        <div class="card-body">
                            <div class="grid items-center grid-cols-1 gap-3 xl:grid-cols-12 mb-4">
                                <div class="xl:col-span-12">
                                    <h6 class="text-15">Top 10 PIC Performance</h6>
                                </div><!--end col-->
                            </div><!--end grid-->
                    
                            <table id="pic_performance_table" class="table-data w-full display hover group">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>PIC</th>
                                        <th>Total Leads</th>
                                        <th>Hot Call</th>
                                        <th>Warm Call</th>
                                        <th>Cold Call</th>
                                        <th>Not Started</th>
                                        <th>Pitching</th>
                                        <th>Follow Up</th>
                                        <th>Deals</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div><!--end col-->
                        
                
    <!-- Content End -->

    @push('page-js')
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
        <script src="assets/js/contents/index.js"></script>
        
        <script>
            $(document).ready(function() {
                var statusNamesLeads = @json($statusNamesJson);
                var statusCountsLeads = @json($statusCountsJson);
                var statusColorsLeads = @json($statusColorsJson);
                var seriedDataLeads = @json($officeCountsJson);
                var labelsDataLeads = @json($officeNamesJson);
                var seriesDataSummaryLeads = @json($totalLeadsDataJson);
                var seriesDataSummaryLeadsDeals = @json($dealsDataJson);
                var labelsDataSummaryLeads = @json($monthLabelsJson);
                var seriesDataCategoryLeads = @json($categoryDataJson);
                var colorsDataCategoryLeads = @json($categoryColorsJson);
                var valuableClientsData = @json($topClientsDataJson);
                let picPerformanceData = @json($topPicsDataJson);

                //CHART BAR STATUS LEADS
                barChart('leadsStatusFunnel', statusCountsLeads, statusNamesLeads, 400, statusColorsLeads);

                //CHART DONUT LEADS BY OFFICE
                donutChart('leadsDistributionChart', seriedDataLeads, labelsDataLeads, 400, [], 'leads');

                //CHART COMPARE TOTAL LEADS AND DEALS LEADS
                doubleLineChart('leadsReportChart', seriesDataSummaryLeads, seriesDataSummaryLeadsDeals, labelsDataSummaryLeads, 235, ['#8f1537', '#10b981'], 'Total Leads', 'Deals');

                //CHART COMPARE TOTAL LEADS AND DEALS LEADS
                treemapChart('leadsCategory', seriesDataCategoryLeads, null, 270, colorsDataCategoryLeads, 'leads');

                initialDataTablePICPerformance();
                initialDataTableValueableClient();

                //FUNCTION
                function initialDataTableValueableClient(){
                    let columns = [
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function (data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return `
                                    <div class="grow">
                                        <h6>${data.client_name}</h6>
                                        <p class="text-slate-400 dark:text-slate-200">${row.company_name || 'N/A'}</p>
                                    </div>
                                `;
                            }
                        },
                        {
                            data: 'total_leads',
                            orderable: false,
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        {
                            data: 'total_deals',
                            orderable: false,
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        {
                            data: 'total_income',
                            orderable: false,
                            render: function(data, type, row) {
                                return 'Rp ' + parseFloat(data).toLocaleString('id-ID', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }
                        }
                    ];

                    loadDataTable({
                        tableId: '#valuable_clients_table',
                        isData: true,
                        dataSource: valuableClientsData,
                        ajaxUrl: null,
                        filters: [],
                        sorts: [],
                        isSort: false,
                        columns: columns,
                        guid: null,
                        isFilter: true,
                        overFlow:false
                    });
                }

                function initialDataTablePICPerformance(){
                    let columns = [
                        { 
                            data: null, 
                            orderable: false, 
                            searchable: false, 
                            render: function (data, type, row, meta) { 
                                return meta.row + 1; 
                            } 
                        },
                        { 
                            data: 'pic_name',
                            orderable: false, 
                            render: function(data, type, row) {
                                let html = '';

                                html += '<div class="flex items-center gap-4">'

                                if (row['photo_url'] != null) {
                                    html += data['gender'] == 'Laki-Laki' ? '<div class="w-10 h-10 rounded-full overflow-hidden"> <img src="' + data['url_photo'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>' : '<div class="w-10 h-10 rounded-full overflow-hidden"> <img src="' + row['url_photo'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>'
                                } else {
                                    let inisialNama = row['pic_name'].split(' ').map(name => name.charAt(0)).join('').substring(0, 2);

                                    html += row['gender'] == 'Laki-Laki' ? '<div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 dark:bg-custom-950">' + inisialNama + '</div>' : data['gender'] == 'Perempuan' ? '<div class="flex items-center justify-center rounded-full size-10 bg-pink-100 text-pink-500 dark:bg-pink-500/20">' + inisialNama + '</div>' : '<div class="flex items-center justify-center rounded-full size-10 bg-slate-100 text-slate-500 dark:bg-slate-500/20">' + inisialNama + '</div>';
                                }

                                html += '<div class="grow">'
                                html += '<h6>' + row['pic_name'] + '</h6>'
                                html += '<p class="text-slate-500 dark:text-zink-200">' + (row['position'] != null ? row['position'] : "-") + '</p>'
                                html += '</div>'

                                return html;
                            }
                        },
                        { 
                            data: 'total_leads', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'hot_call', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'warm_call', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'cold_call', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'not_started', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'pitching', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'follow_up', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'total_deals', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return parseInt(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'total_price', 
                            orderable: false, 
                            render: function(data, type, row) {
                                return 'Rp ' + parseFloat(data).toLocaleString('id-ID', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }
                        }
                    ];

                    loadDataTable({
                        tableId: '#pic_performance_table',
                        isData: true,
                        dataSource: picPerformanceData,
                        ajaxUrl: null,
                        filters: [],
                        sorts: [],
                        isSort: false,
                        columns: columns,
                        guid: null,
                        isFilter: true,
                        overFlow: true
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>