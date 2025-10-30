<x-app-layout>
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
                    <div class="tab-pane block col-span-12" id="reimburse_tab">
                    <!-- Header for Reimbursement Dashboard -->
                    <div class="col-span-12">
                        <h3 class="text-xl font-semibold mt-4 mb-2">Dashboard Reimbursement</h3>
                    </div>
                    
                    <!-- Tab Menu for Reimbursement -->
                    <div class="col-span-12">
                        <div class="card rounded-lg h-20">
                            <div class="card-body rounded-lg">
                                <div class="flex justify-center items-center gap-3">
                                    <ul id="tab-menu" class="flex flex-wrap w-full text-sm font-medium text-center dark:border-zink-500 nav-tabs">
                                        <li id="tab-reimburse" class="group active">
                                            <a href="javascript:void(0);" data-tab-toggle data-target="reimburse_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Reimburse</a>
                                        </li>
                                        <li id="tab-inventory" class="group">
                                            <a href="javascript:void(0);" data-tab-toggle data-target="inventory_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Inventory</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Row 1: Reimbursement KPI Cards -->
                    <div class="col-span-12 grid grid-cols-12 gap-5">
                        <div class="md:col-span-6 lg:col-span-3 col-span-12 bg-green-100 dark:bg-green-500/20 card group-data-[skin=bordered]:border-green-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Reimbursement</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-green-200/50 dark:text-green-500/20 ltr:-right-10 rtl:-left-10"><path d="M6 5v11"></path><path d="M12 5v6"></path><path d="M18 5v14"></path></svg>
                            <div class="flex items-center justify-center bg-green-500 rounded-md size-12 text-15 text-green-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <h5 class="mt-5 mb-2"><span class="counter-value" data-target="{{ $totalReimbursement}}">{{ number_format($totalReimbursement) }}</span></h5>
                            <p class="text-slate-500 dark:text-slate-200">Total reimbursement</p>
                        </div>
                        </div>
                        
                        <div class="md:col-span-6 lg:col-span-3 col-span-12 bg-orange-100 dark:bg-orange-500/20 card group-data-[skin=bordered]:border-orange-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Submit</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-orange-200/50 dark:text-orange-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                            <div class="flex items-center justify-center bg-orange-500 rounded-md size-12 text-15 text-orange-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="cog" class="lucide lucide-cog"><path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"></path><path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"></path><path d="M12 2v2"></path><path d="M12 22v-2"></path><path d="m17 20.66-1-1.73"></path><path d="M11 10.27 7 3.34"></path><path d="m20.66 17-1.73-1"></path><path d="m3.34 7 1.73 1"></path><path d="M14 12h8"></path><path d="M2 12h2"></path><path d="m20.66 7-1.73 1"></path><path d="m3.34 17 1.73-1"></path><path d="m17 3.34-1 1.73"></path><path d="m11 13.73-4 6.93"></path></svg>
                            </div>
                            <h5 class="mt-5 mb-2"><span class="counter-value" data-target="{{ $totalPendingApproval }}">{{ number_format($totalPendingApproval) }}</span></h5>
                            <p class="text-slate-500 dark:text-slate-200">Total submitted reimburse</p>
                        </div>
                        </div>

                        <div class="md:col-span-6 lg:col-span-3 col-span-12 bg-sky-100 dark:bg-sky-500/20 card group-data-[skin=bordered]:border-sky-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Finish</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-sky-200/50 dark:text-sky-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                            <div class="flex items-center justify-center rounded-md size-12 bg-sky-500 text-15 text-sky-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="coins" class="lucide lucide-coins"><circle cx="8" cy="8" r="6"></circle><path d="M18.09 10.37A6 6 0 1 1 10.34 18"></path><path d="M7 6h1v4"></path><path d="m16.71 13.88.7.71-2.82 2.82"></path></svg>
                            </div>
                            <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="{{ $totalApproved }}">{{ number_format($totalApproved) }}</span></h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                            
                            <p class="text-slate-500 dark:text-slate-200">Total approved reimburse</p>
                        </div>
                        </div>

                        <div class="md:col-span-6 lg:col-span-3 col-span-12 bg-purple-100 dark:bg-purple-500/20 card group-data-[skin=bordered]:border-purple-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Approved Amount</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-purple-200/50 dark:text-purple-500/20 ltr:-right-10 rtl:-left-10"><path d="M6 5v11"></path><path d="M12 5v6"></path><path d="M18 5v14"></path></svg>
                            <div class="flex items-center justify-center bg-purple-500 rounded-md size-12 text-15 text-purple-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="{{ $approvedAmount }}">Rp {{ number_format($approvedAmount, 0, ',', '.') }}</span></h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                            <p class="text-slate-500 dark:text-slate-200">Total Approved Amount</p>
                        </div>
                        </div>
                    </div><!-- end 4 KPI cards row -->

                    <!-- Row 2: Reimbursement Trend & Category -->
                    <div class="col-span-12 grid grid-cols-12 gap-5">
                        <!-- Reimbursement Trend (Line) -->
                        <div class="col-span-12 lg:col-span-8 card">
                            <div class="card-body">
                                <div class="flex items-center justify-between mb-3">
                                    <h6 class="text-15">Reimbursement Trend by Month</h6>
                                    <ul class="flex flex-wrap text-sm font-medium text-center nav-tabs" id="reimbursementTrendTabs">
                                        <li class="group active" data-mode="items">
                                            <a href="javascript:void(0);" class="inline-block px-3 py-1.5 rounded-md text-slate-500 group-[.active]:bg-custom-100 group-[.active]:text-custom-500">Items</a>
                                        </li>
                                        <li class="group" data-mode="amount">
                                            <a href="javascript:void(0);" class="inline-block px-3 py-1.5 rounded-md text-slate-500 group-[.active]:bg-custom-100 group-[.active]:text-custom-500">Amount</a>
                                        </li>
                                    </ul>
                                </div>
                                <div id="reimbursementTrendChart" class="apex-charts" dir="ltr"></div>
                            </div>
                        </div>
                        <!-- Reimbursement Category (Pie) -->
                        <div class="col-span-12 lg:col-span-4 card">
                            <div class="card-body">
                                <h6 class="mb-3 text-15">Reimbursement Category</h6>
                                <div id="reimbursementCategoryPie" class="apex-charts" dir="ltr"></div>
                                <div id="reimbursementCategoryPieLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3 removed (Trend moved next to Category) -->

                    <!-- Row 4: Reimbursement Employee Summary Table -->
                    <div class="col-span-12 card">
                        <div class="card-body">
                            <h6 class="mb-3 text-15">Reimbursement by Employee</h6>
                            <table id="reimbursement_employee_table" class="table-data w-full display hover group">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Office</th>
                                        <th>Total</th>
                                        <th>Submit</th>
                                        <th>Finish</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                            </table>
                        </div>
                    </div>
                    </div><!-- end reimburse tab -->

                    <div class="tab-pane hidden col-span-12" id="inventory_tab">
                    <!-- Header for Inventory Dashboard -->
                    <div class="col-span-12">
                        <h3 class="text-xl font-semibold mt-8 mb-2">Dashboard Inventory</h3>
                    </div>
                    
                    <!-- Tab Menu for Inventory -->
                    <div class="col-span-12">
                        <div class="card rounded-lg h-20">
                            <div class="card-body rounded-lg">
                                <div class="flex justify-center items-center gap-3">
                                    <ul id="tab-menu" class="flex flex-wrap w-full text-sm font-medium text-center dark:border-zink-500 nav-tabs">
                                        <li id="tab-reimburse" class="group">
                                            <a href="javascript:void(0);" data-tab-toggle data-target="reimburse_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Reimburse</a>
                                        </li>
                                        <li id="tab-inventory" class="group active">
                                            <a href="javascript:void(0);" data-tab-toggle data-target="inventory_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Inventory</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Row 1: -->
                    <!-- KPI Cards: Inventory, Room, Office, Category (4 equal cards in a row) -->
                    <div class="col-span-12 grid grid-cols-12 gap-5">
                        <div class="md:col-span-6 lg:col-span-3 col-span-12 bg-green-100 dark:bg-green-500/20 card group-data-[skin=bordered]:border-green-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Inventory</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-green-200/50 dark:text-green-500/20 ltr:-right-10 rtl:-left-10"><path d="M6 5v11"></path><path d="M12 5v6"></path><path d="M18 5v14"></path></svg>
                            <div class="flex items-center justify-center bg-green-500 rounded-md size-12 text-15 text-green-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <h5 class="mt-5 mb-2"><span class="counter-value" data-target="{{ $totalInventoryItems }}">{{ number_format($totalInventoryItems) }}</span></h5>
                            <p class="text-slate-500 dark:text-slate-200">Total inventories</p>
                        </div>
                        </div>
                        
                        <div class="md:col-span-6 lg:col-span-3 col-span-12 bg-orange-100 dark:bg-orange-500/20 card group-data-[skin=bordered]:border-orange-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Room</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-orange-200/50 dark:text-orange-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                            <div class="flex items-center justify-center bg-orange-500 rounded-md size-12 text-15 text-orange-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="cog" class="lucide lucide-cog"><path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"></path><path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"></path><path d="M12 2v2"></path><path d="M12 22v-2"></path><path d="m17 20.66-1-1.73"></path><path d="M11 10.27 7 3.34"></path><path d="m20.66 17-1.73-1"></path><path d="m3.34 7 1.73 1"></path><path d="M14 12h8"></path><path d="M2 12h2"></path><path d="m20.66 7-1.73 1"></path><path d="m3.34 17 1.73-1"></path><path d="m17 3.34-1 1.73"></path><path d="m11 13.73-4 6.93"></path></svg>
                            </div>
                            <h5 class="mt-5 mb-2"><span class="counter-value" data-target="{{ $totalRooms }}">{{ number_format($totalRooms) }}</span></h5>
                            <p class="text-slate-500 dark:text-slate-200">Total rooms</p>
                        </div>
                        </div>

                        <div class="md:col-span-6 lg:col-span-3 col-span-12 bg-sky-100 dark:bg-sky-500/20 card group-data-[skin=bordered]:border-sky-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Office</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" class="lucide lucide-list-filter absolute top-0 stroke-1 size-32 text-sky-200/50 dark:text-sky-500/20 ltr:-right-10 rtl:-left-10"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                            <div class="flex items-center justify-center rounded-md size-12 bg-sky-500 text-15 text-sky-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="coins" class="lucide lucide-coins"><circle cx="8" cy="8" r="6"></circle><path d="M18.09 10.37A6 6 0 1 1 10.34 18"></path><path d="M7 6h1v4"></path><path d="m16.71 13.88.7.71-2.82 2.82"></path></svg>
                            </div>
                            <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="{{ $totalOffices }}">{{ number_format($totalOffices) }}</span></h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                            
                            <p class="text-slate-500 dark:text-slate-200">Total offices</p>
                        </div>
                        </div>

                        <div class="md:col-span-6 lg:col-span-3 col-span-12 bg-purple-100 dark:bg-purple-500/20 card group-data-[skin=bordered]:border-purple-500/20 relative overflow-hidden">
                        <div class="card-body">
                            <h2 class="text-lg font-semibold mb-3">Category</h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="kanban" class="lucide lucide-kanban absolute top-0 stroke-1 size-32 text-purple-200/50 dark:text-purple-500/20 ltr:-right-10 rtl:-left-10"><path d="M6 5v11"></path><path d="M12 5v6"></path><path d="M18 5v14"></path></svg>
                            <div class="flex items-center justify-center bg-purple-500 rounded-md size-12 text-15 text-purple-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <div class="flex items-center mt-5 mb-2 gap-2">
                                <h5><span class="counter-value" data-target="{{ $totalCategories }}">{{ number_format($totalCategories) }}</span></h5>
                                <span class="hidden px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-green-50 border-green-100 text-green-500 dark:bg-zink-700 dark:border-green-900 ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trending-up" class="lucide lucide-trending-up inline-block size-3 ltr:mr-1 rtl:ml-1">
                                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                                        <polyline points="16 17 22 17 22 11"></polyline>
                                    </svg>
                                    8.5%
                                </span>
                            </div>
                            <p class="text-slate-500 dark:text-slate-200">Total categories</p>
                        </div>
                        </div>
                    </div><!-- end 4 KPI cards row -->

                    <!-- Row: Office Asset & Inventory Status -->
                    <div class="col-span-12 grid grid-cols-12 gap-5">
                        <!-- Office Asset (Dual axis bars) -->
                        <div class="col-span-12 lg:col-span-8 card">
                            <div class="card-body">
                                <h6 class="mb-3 text-15">Office Asset</h6>
                                <div id="officeAssetChart" class="apex-charts" dir="ltr"></div>
                            </div>
                        </div>

                        <!-- Inventory Status (Pie) -->
                        <div class="col-span-12 lg:col-span-4 card">
                            <div class="card-body">
                                <h6 class="mb-3 text-15">Inventory Status</h6>
                                <div id="inventoryStatusPie" class="apex-charts" dir="ltr"></div>
                                <div id="inventoryStatusPieLegend" class="flex flex-wrap justify-center items-center space-x-2 mt-4"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Inventory Data Filter by Status -->
                    <div class="col-span-12 card">
                        <div class="card-body">
                            <h6 class="mb-3 text-15">Inventory Data Filter by Status</h6>
                            <table id="inventory_status_table" class="table-data w-full display hover group">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Vendor</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                            </table>
                        </div>
                    </div>
                    </div><!-- end inventory tab -->

                
    <!-- Content End -->

    @push('page-js')
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
        <script src="assets/js/contents/index.js"></script>
        
        <script>
            $(document).ready(function() {
                var officeLabels = @json($officeLabelsJson);
                var officeItemCounts = @json($officeItemCountsJson);
                var officeTotalValues = @json($officeTotalValuesJson);
                var statusPieLabels = @json($statusPieLabelsJson);
                var statusPieSeries = @json($statusPieSeriesJson);
                
                // Reimbursement data
                var reimbursementCategoryLabels = @json($categoryNamesJson);
                var reimbursementCategorySeries = @json($categoryCountsJson);
                var reimbursementStatusLabels = @json($statusNamesJson);
                var reimbursementStatusSeries = @json($statusCountsJson);
                var reimbursementSubmittedData = @json($reimbursementSubmittedDataJson);
                var reimbursementApprovedData = @json($reimbursementApprovedDataJson);
                var reimbursementRejectedData = @json($reimbursementRejectedDataJson);
                var reimbursementMonthLabels = @json($reimbursementMonthLabelsJson);

                // Office Asset Dual-Axis Bar Chart
                console.log('Office Chart Data:', {
                    labels: officeLabels,
                    itemCounts: officeItemCounts,
                    totalValues: officeTotalValues,
                    labelsLength: officeLabels.length,
                    itemCountsLength: officeItemCounts.length,
                    totalValuesLength: officeTotalValues.length,
                    itemCountsSum: officeItemCounts.reduce((a, b) => a + b, 0),
                    totalValuesSum: officeTotalValues.reduce((a, b) => a + b, 0)
                });
                
                if (officeLabels.length) {
                    dualAxisBarChart('officeAssetChart', officeItemCounts, officeTotalValues, officeLabels, 320, 'Total Items', 'Asset Value');
                } else {
                    // Show a message if no data
                    const chartContainer = document.getElementById('officeAssetChart');
                    if (chartContainer) {
                        chartContainer.innerHTML = '<div class="flex items-center justify-center h-64 text-slate-500">No office data available</div>';
                    }
                }

                // Inventory Status Pie
                if (statusPieSeries && statusPieSeries.length > 0) {
                    pieChart('inventoryStatusPie', statusPieSeries, statusPieLabels, 300, 250, 'items');
                } else {
                    // Show a message in the chart container if no data
                    const chartContainer = document.getElementById('inventoryStatusPie');
                    if (chartContainer) {
                        chartContainer.innerHTML = '<div class="flex items-center justify-center h-64 text-slate-500">No data available</div>';
                    }
                }

                // Inventory DataTable filtered by status (reuse existing columns from inventory list)
                loadDataTable({
                    tableId: '#inventory_status_table',
                    ajaxUrl: '{{ route('finance-inventory-datatable-data') }}',
                    filters: ['status'],
                    columns: [
                        { data: 'DT_RowIndex', searchable: false, orderable: false, className: 'text-center' },
                        { data: 'inventories_name', orderable: true, render: function(d,t,row){ return `<div class="grow"><h6>${row.inventories_name||'-'}</h6><p class="text-slate-400 dark:text-slate-200">${row.brand||'-'}</p></div>`; } },
                        { data: 'existing_inventory_code', orderable: true, render: function(d){ return d||'-'; } },
                        { data: null, orderable: false, render: function(data){ return data.vendor ? (data.vendor.vendor_name || '-') : '-'; } },
                        { data: null, orderable: false, render: function(data){
                            const s = data.status;
                            if (!s) return '-';
                            if (!s.value3 && s.icon) return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 inline-flex items-center status"><i data-lucide="'+s.icon+'" class="size-3 mr-1.5"></i>'+s.value1+'</span>';
                            if (!s.value3 && !s.icon) return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 inline-flex items-center status">'+s.value1+'</span>';
                            if (s.value3 && s.icon) return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:'+s.value3+'; color:'+ (s.value2||'#111')+'"><i data-lucide="'+s.icon+'" class="size-3 mr-1.5"></i>'+s.value1+'</span>';
                            if (s.value3 && !s.icon) return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:'+s.value3+'; color:'+ (s.value2||'#111')+'">'+s.value1+'</span>';
                            return '-';
                        }}
                    ],
                    isFilter: true
                });

                // Reimbursement Category Pie Chart
                if (reimbursementCategorySeries && reimbursementCategorySeries.length > 0) {
                    pieChart('reimbursementCategoryPie', reimbursementCategorySeries, reimbursementCategoryLabels, 300, 250, 'items');
                } else {
                    const chartContainer = document.getElementById('reimbursementCategoryPie');
                    if (chartContainer) {
                        chartContainer.innerHTML = '<div class="flex items-center justify-center h-64 text-slate-500">No category data available</div>';
                    }
                }

                // Reimbursement Status Pie Chart removed

                // Reimbursement Monthly Trend Line Chart with Items/Amount tabs
                function formatCurrencyIDR(value) {
                    try {
                        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value || 0);
                    } catch(e) {
                        // Fallback
                        return 'Rp ' + (value||0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    }
                }

                function formatNumberID(value) {
                    try {
                        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value || 0);
                    } catch(e) {
                        return (value||0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    }
                }

                function renderReimbursementTrend(mode) {
                    var series;
                    var overrides = undefined;
                    if (mode === 'amount') {
                        var submittedAmount = @json($reimbursementSubmittedAmountDataJson ?? []);
                        var approvedAmount = @json($reimbursementApprovedAmountDataJson ?? []);
                        series = [{ name: 'Submitted', data: submittedAmount }, { name: 'Finish', data: approvedAmount }];

                        var step = 10000000; // 10,000,000
                        var allVals = ([]).concat(submittedAmount || [], approvedAmount || []);
                        var rawMax = allVals.length ? Math.max.apply(null, allVals) : 0;
                        var maxRounded = Math.ceil(rawMax / step) * step;
                        if (maxRounded === 0) { maxRounded = step; }
                        var ticks = Math.max(5, Math.floor(maxRounded / step)); // ensure at least 5 steps
                        maxRounded = ticks * step; // align top to steps

                        overrides = {
                            yaxis: {
                                title: { text: 'Amount (IDR)' },
                                min: 0,
                                max: maxRounded,
                                tickAmount: ticks,
                                labels: { 
                                    formatter: (function(totalTicks, top){
                                        return function(v, idx){
                                            var label = formatNumberID(v);
                                            if (idx === totalTicks) { return '>' + formatNumberID(top); }
                                            return label;
                                        };
                                    })(ticks, maxRounded)
                                }
                            },
                            tooltip: {
                                y: { formatter: function(v){ return formatCurrencyIDR(v); } }
                            }
                        };
                    } else {
                        series = [{ name: 'Submitted', data: reimbursementSubmittedData }, { name: 'Finish', data: reimbursementApprovedData }];
                    }
                    multipleLineChart('reimbursementTrendChart', series, reimbursementMonthLabels, 350, ['#3B82F6', '#10B981'], overrides);
                }

                if (reimbursementMonthLabels && reimbursementMonthLabels.length > 0) {
                    renderReimbursementTrend('items');
                } else {
                    const chartContainer = document.getElementById('reimbursementTrendChart');
                    if (chartContainer) {
                        chartContainer.innerHTML = '<div class="flex items-center justify-center h-64 text-slate-500">No trend data available</div>';
                    }
                }

                // Tab switch handlers
                $(document).on('click', '#reimbursementTrendTabs li', function(){
                    var $li = $(this);
                    $li.siblings().removeClass('active');
                    $li.addClass('active');
                    var mode = $li.data('mode');
                    renderReimbursementTrend(mode);
                });

                // Commented out unused functions that reference undefined variables
                // initialDataTablePICPerformance();
                // initialDataTableValueableClient();

                // Removed unused functions that referenced undefined variables

                // Reimbursement Employee Summary DataTable
                loadDataTable({
                    tableId: '#reimbursement_employee_table',
                    ajaxUrl: '{{ route('dashboard-finance.reimbursement-employee-summary') }}',
                    filters: [],
                    columns: [
                        { data: 'DT_RowIndex', searchable: false, orderable: false, className: 'text-center' },
                        { data: null, orderable: true, render: function(row){
                            const name = row.employee_name || '-';
                            const nip = row.nip || '-';
                            const parts = (name || '').trim().split(/\s+/).filter(Boolean);
                            const initials = parts.length === 0 ? '-' : (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
                            return `
                                <div class="flex items-center gap-4">
                                    <div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 dark:bg-custom-950">${initials}</div>
                                    <div class="grow">
                                        <h6>${name}</h6>
                                        <p class="text-slate-500 dark:text-zink-200">${nip}</p>
                                    </div>
                                </div>
                            `;
                        } },
                        { data: 'office_name', orderable: true, render: function(d){ return d || '-'; } },
                        { data: 'total', orderable: true, className: 'text-center', render: function(d){ return d ?? 0; } },
                        { data: 'pending', orderable: true, className: 'text-center', render: function(d){ return d ?? 0; } },
                        { data: 'approved', orderable: true, className: 'text-center', render: function(d){ return d ?? 0; } },
                    ],
                    isFilter: false
                });
            });
        </script>
    @endpush
</x-app-layout>