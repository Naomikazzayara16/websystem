<x-app-layout>
    @section('title', 'Project Detail')
    @section('title-right')
    <a href="/project-list" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></a>
    @endsection
    @push('page-css')
    <style>

    </style>
    @endpush

    <!-- Content Start -->
    <div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3 2xl:grid-cols-3">
            <div class="xl:col-span-2">
                <div class="relative card">
                    <div class="card-body">
                        <p class="absolute inline-block px-5 py-1 text-xs ltr:left-0 rtl:right-0 text-green-600 bg-green-100 dark:bg-green-500/20 top-5 ltr:rounded-e rtl:rounded-l">General Detail</p>
                        <div class="flex items-center justify-end">
                        </div>
                        <div class="mt-4 text-center">
                            <div class="flex justify-center">
                                @if($data->url_image != null)
                                <div class="overflow-hidden rounded-full shadow-md size-24 bg-slate-100">
                                    <img src="{{ $data->url_image }}" alt="" class="object-cover w-full h-full rounded-full ">
                                </div>
                                @else
                                @php
                                $inisial = strtoupper(substr($data->project_name, 0, 2));
                                @endphp
                                <div class="flex items-center justify-center rounded-full size-24 text-2xl bg-custom-100 text-custom-500 ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-custom-900 dark:bg-custom-950"> {{ $inisial }}</div>
                                @endif
                            </div>
                            <h4 class="mt-4 mb-2 font-semibold">{{ $data->project_name }} </h4>
                            <div class="text-slate-500 dark:text-zink-200">
                                <p class="mb-1 text-red-500">{{ $data->office->office_name }}</p>
                                <p>{{ $data->project_type->value1 }} | {{ $data->project_category->value1 }}</p>
                                <span class="px-3 py-1 my-4 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                    @php
                                    $backgroundColor=$data->project_status->value2;
                                    $textColor = $data->project_status->value3 ?? '#FFFFFF';
                                    @endphp
                                    style="background-color: {{ $backgroundColor }}; color: {{ $textColor }};">
                                    @if($data->project_status->icon)
                                        <i data-lucide="{{ $data->project_status->icon ?? 'check-circle' }}" class="size-3 mr-1.5"></i>
                                    @endif
                                    {{ $data->project_status->value1 }}
                                </span>
                            </div>
                        </div>
                        <hr>
                        <div class="grid grid-cols-3 gap-6 flex justify-center place-items-center mx-auto max-w-4xl divide-x divide-slate-200 dark:divide-zink-500 rtl:divide-x-reverse">
                            <div class="px-5">
                                <h6 class="mb-4 mt-4 text-15">Periode</h6>
                                <div class="flex items-center gap-3 pb-3">
                                    <div class="flex items-center justify-center rounded-full size-10 bg-slate-100 dark:bg-zink-600">
                                        <i data-lucide="calendar" class="size-5 text-slate-500 dark:text-zink-200"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm">Start Date</h6>
                                        <p class="text-slate-500 dark:text-zink-200">{{ \Carbon\Carbon::parse($data->start_date)->format('d F Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 pb-3">
                                    <div class="flex items-center justify-center rounded-full size-10 bg-slate-100 dark:bg-zink-600">
                                        <i data-lucide="calendar-check" class="size-5 text-slate-500 dark:text-zink-200"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm">Due Date</h6>
                                        <p class="text-slate-500 dark:text-zink-200">{{ \Carbon\Carbon::parse($data->start_date)->format('d F Y') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="px-5">
                                <h6 class="mb-4 mt-4 text-15">PIC</h6>
                                <div class="flex items-center gap-3 pb-3">
                                    <div class="flex items-center justify-center rounded-full size-10 bg-slate-100 dark:bg-zink-600">
                                        <i data-lucide="user" class="size-5 text-slate-500 dark:text-zink-200"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm">Commercial</h6>
                                        <p class="text-slate-500 dark:text-zink-200">{{ $data->project_commercial->name }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 pb-3">
                                    <div class="flex items-center justify-center rounded-full size-10 bg-slate-100 dark:bg-zink-600">
                                        <i data-lucide="user" class="size-5 text-slate-500 dark:text-zink-200"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm">Pic</h6>
                                        <p class="text-slate-500 dark:text-zink-200">{{ $data->project_pic->name }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="px-5">
                                <h6 class="mb-4 mt-4 text-15">Client</h6>
                                <div class="flex items-center gap-3 pb-3">
                                    <div class="flex items-center justify-center rounded-full size-10 bg-slate-100 dark:bg-zink-600">
                                        <i data-lucide="user" class="size-5 text-slate-500 dark:text-zink-200"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm">Client Pic</h6>
                                        <p class="text-slate-500 dark:text-zink-200">{{ $data->client->client_name }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 pb-3">
                                    <div class="flex items-center justify-center rounded-full size-10 bg-slate-100 dark:bg-zink-600">
                                        <i data-lucide="building" class="size-5 text-slate-500 dark:text-zink-200"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm">Company</h6>
                                        <p class="text-slate-500 dark:text-zink-200">{{ $data->company->company_name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="xl:col-span-1 relative card">
                <div class="card-body">
                    <p class="absolute inline-block px-5 py-1 text-xs ltr:left-0 rtl:right-0 text-yellow-600 bg-yellow-100 dark:bg-yellow-500/20 top-5 ltr:rounded-e rtl:rounded-l">Platform Detail</p>
                    <div class="flex items-center justify-end">
                    </div>

                    <h6 class="mb-4 mt-8 text-center text-15">Platform List</h6>
                    @if ($data->project_platform->isNotEmpty())
                    <ul class="list-disc list-inside text-slate-500 dark:text-zink-200">
                        @foreach($data->project_platform as $item)
                        <li>{{ $item->project_platform->value1 }}</li>
                        @endforeach
                    </ul>
                    @else
                    <p class="text-slate-500 dark:text-zink-200">No platform available.</p>
                    @endif

                    <p class="absolute inline-block px-5 py-1 text-xs ltr:left-0 rtl:right-0 text-orange-600 bg-orange-100 dark:bg-orange-500/20 mt-8 ltr:rounded-e rtl:rounded-l">
                        Integration Detail
                    </p>
                    <h6 class="mb-4 text-center text-15" style="margin-top: 4.5rem;">Integration List</h6>
                    @if ($data->project_integration->isNotEmpty())
                    <ul class="list-disc list-inside text-slate-500 dark:text-zink-200">
                        @foreach($data->project_integration as $item)
                        <li>{{ $item->project_integration->value1 }}</li>
                        @endforeach
                    </ul>
                    @else
                    <p class="text-slate-500 dark:text-zink-200">No integration available.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 2xl:grid-cols-2">
            <div class="relative card">
                <div class="card-body">
                    <p class="absolute inline-block px-5 py-1 text-xs ltr:left-0 rtl:right-0 text-purple-600 bg-purple-100 dark:bg-purple-500/20 top-5 ltr:rounded-e rtl:rounded-l">Progress Detail</p>
                    <div class="flex items-center justify-end">
                    </div>
                    <div class="mt-4 text-center my-4">
                        <div class="flex justify-center">
                            <div id="semiDonut" dir="ltr"></div>
                        </div>
                    </div>
                    <hr>
                    <div class="divide-y divide-slate-200 dark:divide-zink-500">
                        <div class="my-4">
                            <h6 class="mb-4 mt-4 text-15">Progress List</h6>
                            @if ($data->project_progress->whereNotNull('progress')->isNotEmpty())
                            <ul class="list-disc list-outside text-slate-500 dark:text-zink-200" style="margin-left:1rem">
                                @foreach($data->project_progress as $item)
                                <li>
                                    {{ $item->progress }}
                                </li>
                                @endforeach
                            </ul>
                            @else
                            <p class="text-slate-500 dark:text-zink-200 ml-4">No progress available.</p>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <div class="my-4">
                        <h6 class="mb-4 mt-4 text-15">Issue List</h6>
                        @if ($data->project_progress->whereNotNull('issue')->isNotEmpty())
                        <ul class="list-disc list-outside text-slate-500 dark:text-zink-200" style="margin-left:1rem">
                            @foreach($data->project_progress as $item)
                            <li>
                                {{ $item->issue }}
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <p class="text-slate-500 dark:text-zink-200 ml-4">No issue available.</p>
                        @endif
                    </div>
                    <hr>
                    <div class="my-4">
                        <h6 class="mb-4 mt-4 text-15">Change Request List</h6>
                        @if ($data->project_progress->whereNotNull('change_request')->isNotEmpty())
                        <ul class="list-disc list-outside text-slate-500 dark:text-zink-200" style="margin-left:1rem">
                            @foreach($data->project_progress as $item)
                            @if($item->change_request)
                            <li>{{ $item->change_request }}</li>
                            @endif
                            @endforeach
                        </ul>
                        @else
                        <p class="text-slate-500 dark:text-zink-200 ml-4">No change request available.</p>
                        @endif
                    </div>
                    <hr>
                    <div class="my-4">
                        <h6 class="mb-4 mt-4 text-15">Notes List</h6>
                        @if ($data->project_progress->whereNotNull('notes')->isNotEmpty())
                        <ul class="list-disc list-outside text-slate-500 dark:text-zink-200" style="margin-left:1rem">
                            @foreach($data->project_progress as $item)
                            @if($item->notes)
                            <li>{{ $item->notes }}</li>
                            @endif
                            @endforeach
                        </ul>
                        @else
                        <p class="text-slate-500 dark:text-zink-200 ml-4">No notes available.</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="relative card">
                <div class="card-body">
                    <p class="absolute inline-block px-5 py-1 text-xs ltr:left-0 rtl:right-0 text-red-600 bg-red-100 dark:bg-red-500/20 top-5 ltr:rounded-e rtl:rounded-l">Member Detail</p>
                    <div class="flex items-center justify-end">
                    </div>
                    <div class="mt-4 text-center my-4">
                        <!-- Project Manager -->
                        <div class="flex justify-center mb-6">
                            @if($data->project_pm->url_image != null)
                            <div class="overflow-hidden rounded-full shadow-md size-14 bg-slate-100">
                                <img src="{{ $data->project_pm->url_image }}" alt="" class="object-cover w-full h-full rounded-full ">
                            </div>
                            @else
                            @php
                                $inisial = strtoupper(substr($data->project_pm->name, 0, 2));
                            @endphp
                            <div class="flex flex-col items-center">
                                <div class="flex items-center justify-center rounded-full size-14 bg-custom-100 text-custom-500 ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-custom-900 dark:bg-custom-950" data-tooltip="default" data-tooltip-content="{{ $data->project_pm->name }}">
                                    {{ $inisial }}
                                </div>
                                <p class="text-sm text-slate-500 dark:text-zink-200 mt-2">Project Manager</p>
                            </div>
                            @endif
                        </div>
                        <hr>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 justify-center" style="margin-top:3rem;">
                            @foreach($data->project_member as $item)
                            @if($item->project_member->url_photo != null)
                            <div class="flex flex-col items-center">
                                <div class="overflow-hidden rounded-full shadow-md size-14 bg-slate-100">
                                    <img src="{{ $item->project_member->url_photo }}" alt="" class="object-cover w-full h-full rounded-full" data-tooltip="member-image" data-tooltip-content="{{ $item->project_member->name }}">
                                </div>
                                <p class="text-sm text-slate-500 dark:text-zink-200 mt-2">{{ $item->project_job->value1 }}</p>
                            </div>
                            @else
                                @php
                                $inisialMember = strtoupper(substr($item->project_member->name, 0, 2));
                                @endphp
                                <div class="flex flex-col items-center">
                                    <div class="flex items-center justify-center rounded-full size-14 bg-custom-100 text-custom-500 ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-custom-900 dark:bg-custom-950" data-tooltip="member" data-tooltip-content="{{ $item->project_member->name }}">
                                        {{ $inisialMember }}
                                    </div>
                                    <p class="text-sm text-slate-500 dark:text-zink-200 mt-2">{{ $item->project_job->value1 }}</p>
                                </div>
                            @endif
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <!-- apexcharts js -->
    <script src="{{ asset( './assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- pie init js-->
    <script src="{{ asset( './assets/js/pages/apexcharts-pie.init.js') }}"></script>
    <script>
        $(document).ready(function() {

            var semiDonut = document.querySelector("#semiDonut");
            const progress = "{{ $data->progress }}";
            const onGoing = 100 - parseInt(progress);

            var options = {
                series: [parseInt(progress), onGoing],
                labels: ['Complate', 'On Going'],
                chart: {
                    height: 280,
                    type: 'donut'
                },
                plotOptions: {
                    pie: {
                        startAngle: -90,
                        endAngle: 90,
                        offsetY: 5
                    }
                },
                dataLabels: {
                    enabled: false
                },
                grid: {
                    padding: {
                        bottom: -110
                    }
                },
                colors: ['#f97316', '#bfdbfe'],
                fill: {
                    opacity: 1
                },
                states: {
                    hover: {
                        filter: {
                            type: 'none'
                        }
                    }
                },
                tooltip: {
                    theme: "custom",
                    fillSeriesColor: false,
                    custom: function({
                        seriesIndex,
                        w
                    }) {
                        return `
                            <div style="
                                background: #f1f5f9; 
                                color: #64748b; 
                                padding: 5px 10px; 
                                border-radius: 5px; 
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                            ">
                                ${w.globals.labels[seriesIndex]}: ${w.globals.series[seriesIndex]}%
                            </div>
                        `;
                    }
                },
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    markers: {
                        width: 10,
                        height: 10
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 2
                    }
                },
            };

            var chart = new ApexCharts(document.querySelector("#semiDonut"), options);
            chart.render();
        });
    </script>
    @endpush
</x-app-layout>