<x-app-layout>
    @section('title', 'Task')

    @push('page-css')
    <style>
        .choices__list {
            padding-left: 0px;
        }

        .choices {
            margin-bottom: 0 !important;
        }

        #drawer-add,
        #drawer-edit {
            width: 35%;
        }

        #taskProgress {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 100% !important;
            height: 16px !important;
            background: linear-gradient(to right, rgb(59 130 246) 0%, rgb(59 130 246) var(--value, 0%), #e2e8f0 var(--value, 0%), #e2e8f0 100%) !important;
            border-radius: 8px !important;
            outline: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        #taskProgress::-webkit-slider-thumb {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 16px !important;
            height: 16px !important;
            background: white !important;
            border: 2px solid rgb(59 130 246) !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 0px !important;
        }

        #taskProgress::-moz-range-thumb {
            width: 16px !important;
            height: 16px !important;
            background: white !important;
            border: 2px solid rgb(59 130 246) !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 0px !important;
        }

        #taskProgress::-webkit-slider-track {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 100% !important;
            height: 16px !important;
            background: transparent !important;
            border-radius: 8px !important;
            border: none !important;
        }

        #taskProgress::-moz-range-track {
            width: 100% !important;
            height: 16px !important;
            background: transparent !important;
            border-radius: 8px !important;
            border: none !important;
        }

        #editTaskProgress {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 100% !important;
            height: 16px !important;
            background: linear-gradient(to right, rgb(59 130 246) 0%, rgb(59 130 246) var(--value, 0%), #e2e8f0 var(--value, 0%), #e2e8f0 100%) !important;
            border-radius: 8px !important;
            outline: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        #editTaskProgress::-webkit-slider-thumb {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 16px !important;
            height: 16px !important;
            background: white !important;
            border: 2px solid rgb(59 130 246) !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 0px !important;
        }

        #editTaskProgress::-moz-range-thumb {
            width: 16px !important;
            height: 16px !important;
            background: white !important;
            border: 2px solid rgb(59 130 246) !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 0px !important;
        }

        #editTaskProgress::-webkit-slider-track {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 100% !important;
            height: 16px !important;
            background: transparent !important;
            border-radius: 8px !important;
            border: none !important;
        }

        #editTaskProgress::-moz-range-track {
            width: 100% !important;
            height: 16px !important;
            background: transparent !important;
            border-radius: 8px !important;
            border: none !important;
        }

        .group-header-row {
            background-color: #ffffff !important;
            font-weight: 300 !important;
            border-bottom: 1px solid #e2e8f0 !important;
            cursor: pointer !important;
            transition: background-color 0.2s ease !important;
        }

        .group-header-row:hover {
            background-color: #f8fafc !important;
        }

        .group-header-row td {
            background-color: inherit !important;
            border-bottom: inherit !important;
            vertical-align: middle !important;
            padding: 8px 12px !important;
        }

        .group-child-row {
            background-color: #ffffff !important;
            transition: background-color 0.2s ease !important;
        }

        .group-child-row:hover {
            background-color: #f8fafc !important;
        }

        .dark .group-header-row {
            background-color: #0f172a !important;
            border-bottom: 1px solid #334155 !important;
        }

        .dark .group-header-row:hover {
            background-color: #1e293b !important;
        }

        .dark .group-header-row td {
            background-color: inherit !important;
            border-bottom: inherit !important;
        }

        .dark .group-child-row {
            background-color: #0f172a !important;
        }

        .dark .group-child-row:hover {
            background-color: #1e293b !important;
        }

        .group-by-cell {
            font-weight: 600 !important;
            color: #1e40af !important;
            background-color: transparent !important;
            border-right: none !important;
            vertical-align: middle !important;
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            padding: 8px 12px !important;
        }

        .dark .group-by-cell {
            color: #60a5fa !important;
            background-color: transparent !important;
        }

        .group-by-empty-cell {
            border-right: none !important;
            background-color: transparent !important;
        }

        .dark .group-by-empty-cell {
            border-right: none !important;
            background-color: transparent !important;
        }

        .group-toggle-btn {
            background: none !important;
            border: none !important;
            cursor: pointer !important;
            padding: 4px !important;
            margin-right: 6px !important;
            margin-top: 0px !important;
            border-radius: 4px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 20px !important;
            height: 20px !important;
            color: #1e40af !important;
            transition: all 0.2s ease !important;
            flex-shrink: 0 !important;
        }

        .group-toggle-btn:hover {
            background-color: rgba(30, 64, 175, 0.1) !important;
        }

        .dark .group-toggle-btn {
            color: #60a5fa !important;
        }

        .dark .group-toggle-btn:hover {
            background-color: rgba(96, 165, 250, 0.1) !important;
        }

        .group-collapsed {
            display: none !important;
        }

        .group-toggle-icon {
            transition: transform 0.2s ease !important;
            width: 16px !important;
            height: 16px !important;
        }

        .group-toggle-icon.collapsed {
            transform: rotate(-90deg) !important;
        }

        .group-header-row td:last-child {
            display: none !important;
        }

        .group-header-row td:not(:last-child) {
            background-color: inherit !important;
        }

        #group-by-header.sorting,
        #group-by-header.sorting_asc,
        #group-by-header.sorting_desc,
        #group-by-header.no-sort {
            background-image: none !important;
        }

        #group-by-header.sorting:after,
        #group-by-header.sorting_asc:after,
        #group-by-header.sorting_desc:after,
        #group-by-header.no-sort:after {
            display: none !important;
        }

        #group-by-header,
        #group-by-header.no-sort {
            cursor: default !important;
        }

        .dataTables_wrapper table td {
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            max-width: 200px;
            overflow-wrap: break-word !important;
            line-height: 1.4 !important;
            padding: 8px 12px !important;
        }

        .dataTables_wrapper table th {
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            line-height: 1.4 !important;
            padding: 8px 12px !important;
        }

        .dataTables_wrapper table {
            table-layout: auto !important;
            width: 100% !important;
        }

        .dataTables_wrapper table td:nth-child(1) {
            /* GROUP BY column */
            min-width: 60px;
            max-width: 60px;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        .dataTables_wrapper table th:nth-child(1) {
            /* GROUP BY header */
            min-width: 120px;
            max-width: 120px;
        }

        .dataTables_wrapper table td:nth-child(2) {
            /* Type column */
            min-width: 80px;
            max-width: 100px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table td:nth-child(3) {
            /* Level column */
            min-width: 85px;
            max-width: 85px;
        }

        .dataTables_wrapper table th:nth-child(3) {
            /* Level column */
            min-width: 85px;
            max-width: 85px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table th:nth-child(4) {
            /* Feature column */
            min-width: 100px;
            max-width: 100px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table td:nth-child(4) {
            /* Feature column */
            min-width: 100px;
            max-width: 100px;
        }

        .dataTables_wrapper table td:nth-child(5) {
            /* Task column */
            min-width: 100px;
            max-width: 200px;
        }

        .dataTables_wrapper table td:nth-child(6) {
            /* Category column */
            min-width: 100px;
            max-width: 120px;
        }

        .dataTables_wrapper table th:nth-child(6) {
            /* Category column */
            min-width: 100px;
            max-width: 120px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table td:nth-child(7),
        .dataTables_wrapper table td:nth-child(8) {
            /* Date columns */
            min-width: 100px;
            max-width: 120px;
        }

        .dataTables_wrapper table td:nth-child(9) {
            /* Assignee column */
            min-width: 100px;
            max-width: 150px;
        }

        .dataTables_wrapper table th:nth-child(9) {
            /* Assignee column */
            min-width: 100px;
            max-width: 150px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table th:nth-child(10) {
            /* Priority column */
            min-width: 60px;
            max-width: 120px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table td:nth-child(10) {
            /* Priority column */
            min-width: 60px;
            max-width: 120px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table td:nth-child(11) {
            /* Progress column */
            min-width: 80px;
            max-width: 100px;
        }

        .dataTables_wrapper table th:nth-child(11) {
            /* Progress th column */
            min-width: 80px;
            max-width: 120px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table td:nth-child(12) {
            /* Status column */
            min-width: 100px;
            max-width: 100px;
            white-space: wrap !important;
        }

        .dataTables_wrapper table td:nth-child(13) {
            /* Requested By column */
            min-width: 110px;
            max-width: 110px;
            white-space: wrap !important;
            overflow-wrap: break-word !important;
        }

        .dataTables_wrapper table td:nth-child(14) {
            /* Req Date column */
            min-width: 100px;
            max-width: 120px;
        }

        .dataTables_wrapper table th:nth-child(15) {
            /* Actions th column */
            min-width: 80px;
            max-width: 100px;
            white-space: nowrap !important;
        }

        .dataTables_wrapper table td:nth-child(15) {
            /* Actions column */
            min-width: 80px;
            max-width: 100px;
        }

        .dataTables_wrapper table tbody tr {
            height: auto !important;
            min-height: 50px;
        }

        .dataTables_wrapper table tbody td {
            vertical-align: middle !important;
            padding: 8px 12px !important;
        }

        .group-header-row td {
            padding: 10px !important;
        }

        .dataTables_wrapper table td {
            hyphens: auto;
            word-spacing: normal;
        }

        .dataTables_wrapper table td br {
            line-height: 1.2;
        }

        .dataTables_wrapper {
            overflow: visible !important;
        }

        .dataTables_wrapper .dataTables_scrollHead,
        .dataTables_wrapper .dataTables_scrollBody,
        .dataTables_wrapper .dataTables_scroll {
            overflow: visible !important;
        }

        .dataTables_wrapper table {
            width: 100% !important;
            margin: 0 !important;
        }

        .group-by-cell {
            white-space: nowrap !important;
            overflow: visible !important;
            text-overflow: unset !important;
        }

        /* Hide scrollbar */
        ::-webkit-scrollbar {
            width: 0px;
            height: 0px;
        }
    </style>
    @endpush
    <!-- Content Start -->
    <div>
        <!-- TAB HEADER ACTION -->
        <div class="card rounded-lg">
            <div class="card-body rounded-lg">
                <div class="flex justify-between">
                    <div class="flex justify-start">
                        <div class="flex justify-center items-center gap-3">
                            <ul id="tab-menu" class="flex flex-wrap w-full text-sm font-medium text-center dark:border-zink-500 nav-tabs">
                                <li id="tab-list" class="group active">
                                    <a href="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=list" data-tab-toggle data-target="list_tab" class="flex items-center inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]"><i data-lucide="list" class="inline-block size-4 mr-1"></i> <span>List</span></a>
                                </li>
                                <li id="tab-kanban" class="group">
                                    <a href="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=kanban" data-tab-toggle data-target="kanban_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]"><i data-lucide="kanban-square" class="inline-block size-4 mr-1"></i>Kanban</a>
                                </li>
                                <li id="tab-gallery" class="group">
                                    <a href="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=gallery" data-tab-toggle data-target="gallery_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]"><i data-lucide="grid" class="inline-block size-4 mr-1"></i>Gallery</a>
                                </li>
                                <li id="tab-ganttchart" class="group">
                                    <a href="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=ganttchart" data-tab-toggle data-target="ganttchart_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]"><i data-lucide="align-start-vertical" class="inline-block size-4 mr-1"></i>Gantt chart</a>
                                </li>
                                <li id="tab-calendar" class="group">
                                    <a href="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=calendar" data-tab-toggle data-target="calendar_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]"><i data-lucide="calendar" class="inline-block size-4 mr-1"></i>Calendar</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2">

                        <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center"></div>

                        <!-- BUTTON FILTER -->
                        <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                        <!-- END BUTTON FILTER -->

                        <!-- BUTTON GROUP BY -->
                        <form id="formGroupBy" class="flex flex-col h-full" action="{{ route('task-view-data', ['board_guid' => $board->guid]) }}" method="GET">
                            <div class="relative dropdown">
                                <button type="button" class="text-white dropdown-toggle btn flex items-center text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10" id="dropdownGroupByButton" data-bs-toggle="dropdown"><i data-lucide="menu-square" class="inline-block size-4 mr-2"></i><span class="d-none d-sm-inline-block">Group By</span> <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>

                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdownGroupByButton">
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                        <button type="button" data-group-by="type" class="group-by-option w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Type
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                        <button type="button" data-group-by="level" class="group-by-option w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Level
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                        <button type="button" data-group-by="category" class="group-by-option w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Category
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                        <button type="button" data-group-by="assignee" class="group-by-option w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Assignee
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                        <button type="button" data-group-by="priority" class="group-by-option w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Priority
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                        <button type="button" data-group-by="status" class="group-by-option w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Status
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                        <button type="button" data-group-by="start_date" class="group-by-option w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Start Date
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                        <button type="button" data-group-by="due_date" class="group-by-option w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Due Date
                                        </button>
                                    </li>
                                    <li class="mt-2 border-t border-slate-200 dark:text-zink-200 hover:bg-slate-100 dark:border-zink-500">
                                        <button type="button" data-group-by="" class="group-by-option px-4 py-1.5 w-full text-left text-sm truncate text-slate-500 dark:text-zink-200 cursor-pointer">
                                            Reset
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </form>
                        <!-- END BUTTON GROUP BY -->

                        <!-- BUTTON ADD -->
                        @php
                        $access = session('permission_access');
                        @endphp
                        @if ($access['project-board']['is_create'])
                        <a id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                        @endif
                        <!-- END BUTTON ADD -->
                    </div>
                </div>
            </div>
        </div>
        <!-- END TAB HEADER ACTION -->
        <div class="max-h-[40rem] overflow-x-auto">
        <div class="card">
            <div class="card-body">
                <table id="basic_tables" class="table-data display hover group w-full min-w-full" style="width:100%">
                    <thead>
                        <tr>
                            <th id="group-by-header" style="display: none;">GROUP BY</th>
                            <th>TYPE</th>
                            <th>LEVEL</th>
                            <th>FEATURE</th>
                            <th>TASK</th>
                            <th>CATEGORY</th>
                            <th>START DATE</th>
                            <th>DUE DATE</th>
                            <th>ASSIGNEE</th>
                            <th>PRIORITY</th>
                            <th>PROGRESS</th>
                            <th>STATUS</th>
                            <th>REQUESTED BY</th>
                            <th>REQUEST DATE</th>
                            <th style="width: 10%;">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500">
                    </tbody>
                </table>
            </div>
        </div>
        </div>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5 class="text-16">Add Task</h5>
            <button type="button" data-drawer-close="drawer-add">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>
        <form id="addTaskForm" action="{{ route('task-add-data') }}" method="POST" class="flex flex-col h-full" data-action-form-class="add">
            @csrf
            <input type="hidden" name="board_guid" value="{{ $board->guid }}">
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="hidden">
                            <label for="parent_task_guid" class="inline-block mb-2 text-base font-medium">Parent Task <span class="text-sm text-gray-500">(Optional)</span></label>
                            <select name="parent_task_guid" id="parent_task_guid" class="form-input">

                            </select>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="type" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                            <input type="hidden" name="type_ui" id="type_ui" value="card" class="form-input border-slate-200 dark:border-zink-500 focus:border-custom-500 focus:outline-none">
                            <input id="view" type="hidden" name="view" value="list" class="form-input mt-1 mb-1 {{ $errors->has('view') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <select name="type_id" id="type" class="form-input">
                                <option value="">- No selected -</option>
                                @foreach($taskType as $type)
                                <option value="{{ $type->id }}">{{ $type->value1 }}</option>
                                @endforeach
                            </select>
                            @error('type_id')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="category" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400 ">*</span></label>
                            <select name="category_id" id="category" class="form-input choices__input">
                                <option value="">- No selected -</option>
                                @foreach($taskCategory as $category)
                                <option value="{{ $category->id }}">{{ $category->value1 }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <label for="feature" class="inline-block mb-2 text-base font-medium">Feature <span class="text-red-400 ">*</span></label>
                            <input name="feature" id="feature" class="form-input {{ $errors->has('feature') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Feature" value="{{ old('feature') }}">
                            @error('feature')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <label for="task" class="inline-block mb-2 text-base font-medium">Task <span class="text-red-400 ">*</span></label>
                            <input name="task" id="task" class="form-input {{ $errors->has('task') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Task" value="{{ old('task') }}">
                            @error('task')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="level" class="inline-block mb-2 text-base font-medium">Level <span class="text-red-400 ">*</span></label>
                            <select name="level_id" id="level" class="form-input">
                                <option value="">- No selected -</option>
                                @foreach($taskLevel as $level)
                                <option value="{{ $level->id }}">{{ $level->value1 }}</option>
                                @endforeach
                            </select>
                            @error('level_id')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="priority" class="inline-block mb-2 text-base font-medium">Priority <span class="text-red-400 ">*</span></label>
                            <select name="priority_id" id="priority" class="form-input">
                                <option value="">- No selected -</option>
                                @foreach($taskPriority as $priority)
                                <option value="{{ $priority->id }}">{{ $priority->value1 }}</option>
                                @endforeach
                            </select>
                            @error('priority_id')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date <span class="text-red-400 ">*</span></label>
                            <input type="text" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                            @error('start_date')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date <span class="text-red-400 ">*</span></label>
                            <input type="text" name="due_date" id="due_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                            @error('due_date')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <label for="assignee_guid" class="inline-block mb-2 text-base font-medium">Assignee <span class="text-red-400 ">*</span></label>
                            <select name="assignee_guid" id="assignee_guid" class="form-input">
                                @foreach($projectRelationMembers as $prm)
                                @if($prm->project_member)
                                <option value="{{ $prm->project_member->guid }}">
                                    {{ $prm->project_member->name }}
                                </option>
                                @endif
                                @endforeach
                            </select>
                            @error('assignee_guid')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="status" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                            <select name="status_id" id="status" class="form-input">
                                <option value="">- No selected -</option>
                                @foreach($taskStatus as $status)
                                <option value="{{ $status->id }}">{{ $status->value1 }}</option>
                                @endforeach
                            </select>
                            @error('status_id')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="percentage_progress" class="inline-block mb-2 text-base font-medium">Progress <span class="text-red-400 ">*</span></label>
                            <div class="text-sm font-medium text-custom-500 dark:text-custom-300">
                                <input type="range" id="taskProgress" min="0" max="100" value="0" class="form-input border-slate-100 dark:border-zink-500 focus:outline-none focus:border-orange-300 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200 w-full" style="--value: 0%;">
                                <small id="progressValue" class="text-muted">0</small><span class="text-muted">%</span>
                                <input id="percentage_progress" type="hidden" name="percentage_progress" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Task Progress" value="0">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="requester" class="inline-block mb-2 text-base font-medium">Requester <span class="text-red-400 ">*</span></label>
                            <input name="requester" id="requester" class="form-input {{ $errors->has('requester') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Requester" value="{{ old('requester') }}">
                            @error('requester')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="request_date" class="inline-block mb-2 text-base font-medium">Request Date <span class="text-red-400 ">*</span></label>
                            <input type="text" name="request_date" id="request_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                            @error('request_date')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

                        <button id="buttonAdd" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <div id="loadingAdd" class="hidden">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="drawer-edit" drawer-end class="fixed inset-y-0 flex flex-col transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
            <h5 class="text-16">Edit Task</h5>
            <button type="button" data-drawer-close="drawer-edit" class="transition-all duration-200 ease-linear text-slate-500 hover:text-slate-800">
                <i class="ri-close-line size-5"></i>
            </button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <form id="editTaskForm" action="{{ route('task-edit-data') }}" method="POST" data-action-form-class="edit">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="hidden">
                        <label for="edit_parent_task_guid" class="inline-block mb-2 text-base font-medium">Parent Task <span class="text-sm text-gray-500">(Optional)</span></label>
                        <input id="view" type="hidden" name="view" value="list" class="form-input mt-1 mb-1 {{ $errors->has('view') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                        <input type="hidden" name="guid" id="guid" class="form-input {{ $errors->has('guid') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none">
                        <select name="parent_task_guid_edit" id="edit_parent_task_guid" class="form-input">

                        </select>
                    </div>
                    <div class="xl:col-span-6">
                        <label for="edit_type" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                        <select name="type_id_edit" id="type_edit" class="form-input">
                            @foreach($taskType as $type)
                            <option value="{{ $type->id }}">{{ $type->value1 }}</option>
                            @endforeach
                        </select>
                        @error('type_id_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="category_edit" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400 ">*</span></label>
                        <select name="category_id_edit" id="category_edit" class="form-input choices__input">
                            <option value="">- No selected -</option>
                            @foreach($taskCategory as $category)
                            <option value="{{ $category->id }}">{{ $category->value1 }}</option>
                            @endforeach
                        </select>
                        @error('category_id_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-12">
                        <label for="feature_edit" class="inline-block mb-2 text-base font-medium">Feature <span class="text-red-400 ">*</span></label>
                        <input type="text" name="feature_edit" id="feature_edit" class="form-input {{ $errors->has('feature_edit') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Feature" value="{{ old('feature') }}">
                        @error('feature_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-12">
                        <label for="task_edit" class="inline-block mb-2 text-base font-medium">Task <span class="text-red-400 ">*</span></label>
                        <input name="task_edit" id="task_edit" rows="3" class="form-input {{ $errors->has('task_edit') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Task" value="{{ old('task') }}">
                        @error('task_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="edit_level" class="inline-block mb-2 text-base font-medium">Level <span class="text-red-400 ">*</span></label>
                        <select name="level_id_edit" id="level_edit" class="form-input">
                            @foreach($taskLevel as $level)
                            <option value="{{ $level->id }}">{{ $level->value1 }}</option>
                            @endforeach
                        </select>
                        @error('level_id_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="priority_id_edit" class="inline-block mb-2 text-base font-medium">Priority <span class="text-red-400 ">*</span></label>
                        <select name="priority_id_edit" id="priority_edit" class="form-input">
                            @foreach($taskPriority as $priority)
                            <option value="{{ $priority->id }}">{{ $priority->value1 }}</option>
                            @endforeach
                        </select>
                        @error('priority_id_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="start_date_edit" class="inline-block mb-2 text-base font-medium">Start Date <span class="text-red-400 ">*</span></label>
                        <input type="text" name="start_date_edit" id="start_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                        @error('start_date_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="due_date_edit" class="inline-block mb-2 text-base font-medium">Due Date <span class="text-red-400 ">*</span></label>
                        <input type="text" name="due_date_edit" id="due_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                        @error('due_date_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-12">
                        <label for="assignee_guid_edit" class="inline-block mb-2 text-base font-medium">Assignee <span class="text-red-400 ">*</span></label>
                        <select name="assignee_guid_edit" id="assignee_guid_edit" class="form-input">
                            @foreach($projectRelationMembers as $prm)
                            @if($prm->project_member)
                            <option value="{{ $prm->project_member->guid }}">
                                {{ $prm->project_member->name }}
                            </option>
                            @endif
                            @endforeach
                        </select>
                        @error('assignee_guid_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="status_id_edit" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                        <select name="status_id_edit" id="status_edit" class="form-input">
                            @foreach($taskStatus as $status)
                            <option value="{{ $status->id }}">{{ $status->value1 }}</option>
                            @endforeach
                        </select>
                        @error('status_id_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="edit_percentage_progress" class="inline-block mb-2 text-base font-medium">Progress <span class="text-red-400 ">*</span></label>
                        <div class="text-sm font-medium text-custom-500 dark:text-custom-300">
                            <input type="range" id="editTaskProgress" min="0" max="100" value="0" class="form-input border-slate-100 dark:border-zink-500 focus:outline-none focus:border-orange-300 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200 w-full" style="--value: 0%;">
                            <small id="editProgressValue" class="text-muted">0</small><span class="text-muted">%</span>
                            <input id="edit_percentage_progress" type="hidden" name="percentage_progress_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Task Progress" value="0">
                        </div>
                        @error('percentage_progress_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="requester_edit" class="inline-block mb-2 text-base font-medium">Requester <span class="text-red-400 ">*</span></label>
                        <input name="requester_edit" id="requester_edit" class="form-input {{ $errors->has('requester_edit') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Requester" value="{{ old('requester') }}">
                        @error('requester_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="xl:col-span-6">
                        <label for="requester_date_edit" class="inline-block mb-2 text-base font-medium">Request Date <span class="text-red-400 ">*</span></label>
                        <input type="text" name="request_date_edit" id="request_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                        @error('request_date_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 mt-4">
                    <button type="reset" data-drawer-close="drawer-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                    <button type="submit" id="buttonEdit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingUpdate" class="hidden">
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

    <div id="filterModal" modal-center class="fixed flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Filtering Data</h5>
                <button data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-6">
                        <div>
                            <label for="type_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                            <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskType as $type)
                                <option value="{{ $type->id }}">{{ $type->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="category_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                            <select value="{{ old('category_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_filter" id="category_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskCategory as $category)
                                <option value="{{ $category->id }}">{{ $category->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="level_filter" class="inline-block mb-2 text-base font-medium">Level</label>
                            <select value="{{ old('level_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="level_filter" id="level_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskLevel as $level)
                                <option value="{{ $level->id }}">{{ $level->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="priority_filter" class="inline-block mb-2 text-base font-medium">Priority</label>
                            <select value="{{ old('priority_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="priority_filter" id="priority_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskPriority as $priority)
                                <option value="{{ $priority->id }}">{{ $priority->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                            <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskStatus as $status)
                                <option value="{{ $status->id }}">{{ $status->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="assignee_filter" class="inline-block mb-2 text-base font-medium">Assignee</label>
                            <select value="{{ old('assignee_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="assignee_filter" id="assignee_filter">
                                <option value="">- No selected -</option>
                                @foreach($projectRelationMembers as $prm)
                                @if($prm->project_member)
                                <option value="{{ $prm->project_member->guid }}">
                                    {{ $prm->project_member->name }}
                                </option>
                                @endif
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
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('assets/js/contents/index.js') }}"></script>
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var access = @json(session('permission_access'));
            var failedData = @json(session('data_failed'));
            var failedDataEdit = @json(session('data_failed_edit'));
            const urlParams = new URLSearchParams(window.location.search);
            window.taskTable = $('#basic_tables').DataTable();
            window.currentGroupBy = getCookie('taskGroupBy') || null;

            initializeProgressBars();
            initialDataTable(false);
            failedInsert();
            failedEdit();

            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");
                editData(guid);
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                var routeDelete = "{{  route('task-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                var redirectRoute = "{{  route('task-view-data', ['board_guid' => $board->guid]) }}?view=list";

                swalV2(routeDelete, redirectRoute);
            }

            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices("type_filter", 'Select Type', true, null);
                renderChoices("level_filter", 'Select Level', true, null);
                renderChoices("category_filter", 'Select Category', true, null);
                renderChoices("assignee_filter", 'Select Assignee', true, null);
                renderChoices("priority_filter", 'Select Priority', true, null);
                renderChoices("status_filter", 'Select Status', true, null);
                $('#requester_filter').val('');
            });

            $(document).on('click', '#apply-filter', function(e) {
                initialDataTable(true);
                toggleElementState('filterModal', false, 0);
            });
            //END

            //GROUPBY DROPDOWN HANDLING CHEVRON
            $(document).on('click', '.group-by-option', function(e) {
                e.preventDefault();

                const selectedColumn = $(this).data('group-by');

                // Update the dropdown button text to show selected option
                const buttonText = selectedColumn ? $(this).text() : 'Group By';
                $('#dropdownGroupByButton').html(`
                    <i data-lucide="menu-square" class="inline-block size-4 mr-2"></i>
                    <span class="d-none d-sm-inline-block">${buttonText}</span> 
                    <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i>
                `);

                // Close dropdown
                $('.dropdown-menu').addClass('hidden');

                if (selectedColumn) {
                    // Save selected column to cookie
                    const expireDate = new Date();
                    expireDate.setFullYear(expireDate.getFullYear() + 10);
                    document.cookie = `taskGroupBy=${selectedColumn}; path=/; expires=${expireDate.toUTCString()}; SameSite=Strict`;
                    window.currentGroupBy = selectedColumn;
                } else {
                    // Reset grouping
                    const expireDate = new Date();
                    expireDate.setFullYear(expireDate.getFullYear() + 10);
                    document.cookie = `taskGroupBy=; path=/; expires=${expireDate.toUTCString()}; SameSite=Strict`;
                    window.currentGroupBy = null;
                }

                // Refresh datatable with/without grouping
                initialDataTable(true);

                // Re-initialize lucide icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
            
            if (window.currentGroupBy) {
                const rawText = window.currentGroupBy;
                const formattedText = rawText
                    .replace(/_/g, ' ')
                    .split(' ')
                    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                    .join(' ');

                $('#dropdownGroupByButton').html(`
                    <i data-lucide="menu-square" class="inline-block size-4 mr-2"></i>
                    <span class="d-none d-sm-inline-block">${formattedText}</span> 
                    <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i>
                `);
            }
            //END

            //FUNCTION
            function initialDataTable(isFilter) {
                let url = "{{ route('task-datatable-data') }}";
                let listFilter = ['type', 'level', 'category', 'assignee', 'priority', 'status', 'requester'];

                const currentGroupBy = window.currentGroupBy;
                const baseColumns = [{
                        data: 'type',
                        name: 'type',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'level',
                        name: 'level',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'feature',
                        name: 'feature',
                        searchable: true,
                        orderable: false
                    },
                    {
                        data: 'task',
                        name: 'task',
                        searchable: true,
                        orderable: false
                    },
                    {
                        data: 'category',
                        name: 'category',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'start_date',
                        name: 'start_date',
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row) {
                            if (row.is_group_header) return '';
                            if (!data) return '';
                            const date = new Date(data);
                            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                            return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
                        }
                    },
                    {
                        data: 'due_date',
                        name: 'due_date',
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row) {
                            if (row.is_group_header) return '';
                            if (!data) return '';
                            const date = new Date(data);
                            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                            return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
                        }
                    },
                    {
                        data: 'assignee_name',
                        name: 'assignee.name',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'priority',
                        name: 'priority',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'percentage_progress',
                        name: 'percentage_progress',
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row) {
                            if (row.is_group_header) {
                                return '';
                            }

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
                        data: 'status',
                        name: 'status',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'requester_name',
                        name: 'requester.name',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'request_date',
                        name: 'request_date',
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row) {
                            if (row.is_group_header) return '';
                            if (!data) return '';
                            const date = new Date(data);
                            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                            return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
                        }
                    },
                    {
                        data: null,
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (row.is_group_header) {
                                return '';
                            }

                            let html = '';
                            html += `
                                <div class="flex justify-center items-center">
                                    <div class="relative dropdown">
                                        <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i data-lucide="more-horizontal" class="size-3"></i>
                                        </button>
                                        <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">
                            `;

                            if (access['project-board']['is_update'] == true) {
                                let route = "{{ route('task-view-data', ['board_guid' => $board->guid]) }}" + `?view=list&edit=${data.guid}`;
                                html += `
                                    <li>
                                        <a href="${route}" data-guid="${data.guid}" class="edit-task block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-guid="${row.guid}" data-drawer-target="drawer-edit" data-drawer-show="drawer-edit">
                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                        </a>
                                    </li>
                                `;
                            }

                            if (access['project-board'] && access['project-board']['is_delete'] == 1) {
                                let route = "{{ route('task-view-data', ['board_guid' => $board->guid]) }}" + `?view=list&delete=${data.guid}`;
                                html += `
                                    <li>
                                        <a href="${route}" data-guid="${data.guid}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-guid="${row.guid}">
                                            <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                        </a>
                                    </li>
                                `;
                            }

                            html += `
                                        </ul>
                                    </div>
                                </div>
                            `;
                            return html;
                        }
                    }
                ];

                let columns = [];

                // Inject Group By Column 
                columns.push({
                    data: 'group_by_value',
                    name: 'group_by_value',
                    searchable: false,
                    orderable: false,
                    visible: !!currentGroupBy,
                    render: function(data, type, row) {
                        if (!currentGroupBy) return '';

                        if (row.is_group_header) {
                            return `
                                <div class="group-by-cell">
                                    <button class="group-toggle-btn" data-group-id="${row.group_id}">
                                        <i class="group-toggle-icon" data-lucide="chevron-down"></i>
                                    </button>
                                    <span class="font-semibold">${data}</span>
                                </div>
                            `;
                        } else {
                            return `<div class="group-by-empty-cell">&nbsp;</div>`;
                        }
                    }
                });

                baseColumns.forEach(col => {
                    columns.push({
                        ...col,
                        render: function(data, type, row) {
                            const originalResult = col.render ? col.render(data, type, row) : data;
                            return originalResult;
                        }
                    });
                });

                loadDataTableWithFilter({
                    tableId: '#basic_tables',
                    ajaxUrl: url,
                    filters: listFilter,
                    columns: columns,
                    guid: '{{ $board->guid }}',
                    toolButtons: [],
                    isFilter: isFilter,
                    button: [],
                    groupBy: currentGroupBy
                });
            }

            function loadDataTableWithFilter({
                tableId = '#basic_tables',
                ajaxUrl,
                filters = [],
                columns = [],
                toolButtons = [],
                button = [],
                guid,
                isFilter,
                groupBy = null
            }) {
                // Destroy previous datatable
                if ($.fn.DataTable.isDataTable(tableId)) {
                    $(tableId).DataTable().destroy();
                }

                // Containers for buttons
                const controlsContainer = $('#datatable-controls-container');
                controlsContainer.empty().html(`
                <div class="dt-controls-wrapper flex flex-col md:flex-row justify-between items-center mb-4">
                    <div class="dt-left-actions flex items-center gap-2"></div>
                    <div class="dt-right-actions flex items-center gap-2"></div>
                </div>
            `);


                //END

                $(tableId).DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    paging: true,
                    order: [],
                    autoWidth: false,
                    paging: false,
                    info: false,
                    sort: false,
                    ajax: {
                        url: ajaxUrl,
                        type: 'GET',
                        data: function(d) {
                            const filterData = {};
                            filters.forEach(id => {
                                filterData[id] = isFilter ? $(`#${id}_filter`).val() : null;
                            });
                            return Object.assign({}, d, filterData, {
                                search: d.search.value,
                                id: guid,
                                draw: d.draw,
                                start: d.start,
                                length: d.length,
                                groupBy: groupBy
                            });
                        },
                        dataSrc: function(json) {
                            // Handle grouped data
                            if (groupBy && json.data) {
                                let flatData = [];
                                json.data.forEach((group, groupIndex) => {
                                    if (group.tasks && group.tasks.length > 0) {
                                        const groupId = `group_${groupIndex}`;
                                        // Add group header row
                                        flatData.push({
                                            group_by_value: group.group_name,
                                            is_group_header: true,
                                            is_first_in_group: false,
                                            group_id: groupId,
                                            type: '',
                                            level: '',
                                            feature: '',
                                            task: '',
                                            category: '',
                                            start_date: '',
                                            due_date: '',
                                            assignee_name: '',
                                            priority: '',
                                            percentage_progress: '',
                                            status: '',
                                            requester_name: '',
                                            request_date: '',
                                            guid: null
                                        });

                                        // Inject all tasks
                                        group.tasks.forEach((task, index) => {
                                            flatData.push({
                                                ...task,
                                                is_first_in_group: false,
                                                is_group_header: false,
                                                group_by_value: '',
                                                group_id: groupId
                                            });
                                        });
                                    }
                                });

                                return flatData;
                            }

                            if (json.data) {
                                return json.data.map(item => ({
                                    ...item,
                                    is_first_in_group: false,
                                    is_group_header: false,
                                    group_by_value: ''
                                }));
                            }
                            return [];
                        }
                    },
                    columns: columns,
                    createdRow: function(row, data, dataIndex) {
                        // Handle group header rows
                        if (data.is_group_header) {
                            $(row).addClass('group-header-row');
                            $(row).attr('data-group-id', data.group_id);
                            $(row).find('td:last-child').hide();
                        } else if (groupBy) {
                            $(row).addClass('group-child-row');
                            if (data.group_id) {
                                $(row).attr('data-group-id', data.group_id);
                            }
                        }
                    },
                    drawCallback: function() {
                        lucide.createIcons();

                        const api = this.api();
                        setTimeout(() => {
                            api.columns.adjust();
                        }, 100);
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end" <"#excelWrapper"> B>> t<"flex justify-between items-center"ip>>',
                    buttons: [],
                    initComplete: function() {
                        $('#division_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');

                        // Force column alignment
                        const api = this.api();
                        api.columns.adjust();

                        // Update table headers based on grouping
                        const currentGroupBy = window.currentGroupBy;
                        if (currentGroupBy) {
                            const headerMap = {
                                'type': 'TYPE',
                                'level': 'LEVEL',
                                'feature': 'FEATURE',
                                'task': 'TASK',
                                'category': 'CATEGORY',
                                'priority': 'PRIORITY',
                                'status': 'STATUS',
                                'assignee_name': 'ASSIGNEE',
                                'requester_name': 'REQUESTED BY',
                                'start_date': 'START DATE',
                                'due_date': 'DUE DATE',
                                'request_date': 'REQUEST DATE'
                            };

                            const groupByLabel = headerMap[currentGroupBy] || currentGroupBy.toUpperCase();
                            $('#group-by-header').removeClass('sorting sorting_asc sorting_desc')
                                .addClass('no-sort')
                                .off('click.DT');

                            $('#group-by-header').show().text('GROUP BY: ' + groupByLabel);

                            // Show group by column
                            this.api().column(0).visible(true);


                        } else {
                            // Hide group by header and column when reset (no grouping)
                            $('#group-by-header').hide();
                            this.api().column(0).visible(false);
                        }

                        const tableWrapper = $(this.api().table().container());

                        $('.dataTables_filter label').contents().filter(function() {
                            return this.nodeType === 3;
                        }).remove();


                        $('.dataTables_filter input')
                            .wrap('<div class="relative xl:w-3/6"></div>')
                            .attr('placeholder', 'Search')
                            .addClass('pl-12 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500')
                            .before(`
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
                                                <circle cx="11" cy="11" r="8"></circle>
                                                <path d="m21 21-4.3-4.3"></path>
                                            </svg>
                                        </div>
                                    `);


                        $('#excelWrapper').addClass('relative dropdown')
                        $(".btn-excel").appendTo("#excelWrapper");

                        handleFilter();

                        setTimeout(() => {
                            api.columns.adjust();
                        }, 200);
                    },
                    displayLength: 10,
                    lengthChange: false
                });

                // Store table reference globally
                window.taskTable = $(tableId).DataTable();

                $(window).off('resize.datatables').on('resize.datatables', function() {
                    if (window.taskTable) {
                        setTimeout(() => {
                            window.taskTable.columns.adjust();
                        }, 100);
                    }
                });

                $('.dataTables_filter input').css({
                    'display': 'flex',
                    'align-items': 'center',
                    'margin-left': '0rem',
                    'margin-right': '0rem',
                    'margin-bottom': '1rem',
                    'padding-left': '2.5rem',
                    'padding-right': '2.5rem',
                });

                function handleFilter() {
                    if (isFilter) {
                        if (filters.length > 0) {
                            let listFilter = [];

                            filters.forEach(id => {
                                if ($(`#${id}_filter`).length) {
                                    console.log("Filt: ", $(`#${id}_filter`).val());
                                }
                                if ($(`#${id}_filter`).val()) {
                                    listFilter.push($(`#${id}_filter option:selected`).text());
                                }
                            })

                            console.log("List Filter: ", listFilter);

                            $("#listFilterContainer").empty();
                            if (listFilter.length > 0) {

                                listFilter.forEach(function(item) {
                                    $("#listFilterContainer").append(`
                                            <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">
                                                ${item}
                                            </span>
                                        `);
                                });
                                $('#listFilterBtnWrapper').addClass('mb-4 inline-block');
                            } else {
                                $("#listFilterBtnWrapper").html('');
                                $('#listFilterBtnWrapper').removeClass('mb-4');
                            }
                        }
                    }
                }

            }

            function openModalFilter() {
                renderChoices("type_filter", 'Select Type', true, $('#type_filter').val());
                renderChoices("level_filter", 'Select Level', true, $('#level_filter').val());
                renderChoices("category_filter", 'Select Category', true, $('#category_filter').val());
                renderChoices("assignee_filter", 'Select Assignee', true, $('#assignee_filter').val());
                renderChoices("priority_filter", 'Select Priority', true, $('#priority_filter').val());
                renderChoices("status_filter", 'Select Status', true, $('#status_filter').val());

                toggleElementState('filterModal', true, 0);
            }

            // Edit
            $(document).on('click', '.edit-task', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                var route = "{{ route('task-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        console.log(response.data);
                        $('#task_edit').val(response.data.task);
                        $('#feature_edit').val(response.data.feature);
                        $('#project_guid_edit').val(response.data.board.project_guid);
                        $('#requester_edit').val(response.data.requester);
                        $('#guid').val(response.data.guid);

                        const progressValue = parseInt(response.data.percentage_progress) || 0;
                        $('#editTaskProgress').val(progressValue);
                        $('#edit_percentage_progress').val(progressValue);
                        $('#editProgressValue').text(progressValue);
                        $('#editTaskProgress').css('--value', progressValue + '%');

                        renderChoices('type_edit', 'Select Type', false, response.data.type_task_id);
                        renderChoices('level_edit', 'Select Level', false, response.data.level_task_id);
                        renderChoices('category_edit', 'Select Category', false, response.data.category_task_id);
                        renderChoices('priority_edit', 'Select Priority', false, response.data.priority_task_id);
                        renderChoices('status_edit', 'Select Status', false, response.data.status_task_id);
                        renderChoices('assignee_guid_edit', 'Select Assignee', false, response.data.assignee_guid);

                        if (response.data.start_date) {
                            let date = response.data.start_date;

                            const datePicker = document.getElementById("start_date_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        if (response.data.due_date) {
                            let date = response.data.due_date;

                            const datePicker = document.getElementById("due_date_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        if (response.data.request_date) {
                            let date = response.data.request_date;

                            const datePicker = document.getElementById("request_date_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        toggleElementState('drawer-edit', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            function editData(guid){
                var route = "{{ route('task-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#task_edit').val(response.data.task);
                        $('#feature_edit').val(response.data.feature);
                        $('#project_guid_edit').val(response.data.board.project_guid);
                        $('#requester_edit').val(response.data.requester);
                        $('#guid').val(response.data.guid);

                        const progressValue = parseInt(response.data.percentage_progress) || 0;
                        $('#editTaskProgress').val(progressValue);
                        $('#edit_percentage_progress').val(progressValue);
                        $('#editProgressValue').text(progressValue);
                        $('#editTaskProgress').css('--value', progressValue + '%');

                        renderChoices('type_edit', 'Select Type', false, response.data.type_task_id);
                        renderChoices('level_edit', 'Select Level', false, response.data.level_task_id);
                        renderChoices('category_edit', 'Select Category', false, response.data.category_task_id);
                        renderChoices('priority_edit', 'Select Priority', false, response.data.priority_task_id);
                        renderChoices('status_edit', 'Select Status', false, response.data.status_task_id);
                        renderChoices('assignee_guid_edit', 'Select Assignee', false, response.data.assignee_guid);

                        if (response.data.start_date) {
                            let date = response.data.start_date;

                            const datePicker = document.getElementById("start_date_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        if (response.data.due_date) {
                            let date = response.data.due_date;

                            const datePicker = document.getElementById("due_date_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        if (response.data.request_date) {
                            let date = response.data.request_date;

                            const datePicker = document.getElementById("request_date_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        toggleElementState('drawer-edit', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            let openDrawerId = null;
            let openModalId = null;

            document.querySelectorAll('[data-drawer-close]').forEach(element => {
                const drawerId = element.getAttribute('data-drawer-close');
                if (drawerId) {
                    element.addEventListener('click', function() {
                        document.querySelectorAll('.text-red-400').forEach(errorSpan => {
                            if (errorSpan.classList.contains('text-sm')) {
                                errorSpan.textContent = '';
                            }
                        });

                        // RESET FORM
                        if (drawerId === 'drawer-add') {
                            $('#addTaskForm')[0].reset();
                            $('#taskProgress').val(0);
                            $('#percentage_progress').val(0);
                            $('#progressValue').text('0');
                            $('#taskProgress').css('--value', '0%');
                            renderChoices('parent_task_guid', 'Select Parent Task (Optional)', false, null);
                            renderChoices('type', 'Select Type', false, null);
                            renderChoices('level', 'Select Level', false, null);
                            renderChoices('category', 'Select Category', false, null);
                            renderChoices('assignee_guid', 'Select Assignee', false, null);
                            renderChoices('priority', 'Select Priority', false, null);
                            renderChoices('status', 'Select Status', false, null);
                        } else if (drawerId === 'drawer-edit') {
                            $('#editTaskForm')[0].reset();
                            $('#editTaskProgress').val(0);
                            $('#edit_percentage_progress').val(0);
                            $('#editProgressValue').text('0');
                            $('#editTaskProgress').css('--value', '0%');
                            renderChoices('edit_parent_task_guid', 'Select Parent Task (Optional)', false, null);
                            renderChoices('type_id_edit', 'Select Type', false, null);
                            renderChoices('level_id_edit', 'Select Level', false, null);
                            renderChoices('category_edit', 'Select Category', false, null);
                            renderChoices('assignee_guid_edit', 'Select Assignee', false, null);
                            renderChoices('priority_id_edit', 'Select Priority', false, null);
                            renderChoices('status_id_edit', 'Select Status', false, null);
                        }

                        toggleElementState(drawerId, false, 0);
                    });
                }
            });

            // Delete
            $(document).on('click', '.delete-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                const route = "{{ route('task-delete-data', ['guid' => 'GUID' ]) }}".replace('GUID', guid);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
                        cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20',
                    },
                    buttonsStyling: false,
                    showCloseButton: true,
                    willClose: () => {}
                }).then(function(result) {
                    if (result.value) {
                        Swal.fire({
                            title: "Deleting...",
                            text: "Please wait while we delete the data.",
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        });

                        fetch(route, {
                                method: 'DELETE',
                                headers: {
                                    'contentType': 'application/x-www-form-urlencoded',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                return response.json();
                            })
                            .then(data => {
                                Swal.close();
                                initialDataTable(true);
                                showToast('success', 'Deleted data successfully');
                            })
                            .catch(error => {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'There was a problem deleting your task.',
                                    icon: 'error',
                                    customClass: {
                                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                                    },
                                });
                            });
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const initializeDrawers = () => {
                    const drawerButtons = document.querySelectorAll('[data-drawer-target]');
                    drawerButtons.forEach(button => {
                        const targetId = button.getAttribute('data-drawer-target');
                        const drawerElement = document.getElementById(targetId);
                        if (drawerElement) {
                            const drawer = new Drawer(drawerElement, {
                                placement: 'right',
                                backdrop: true,
                                bodyScrolling: false,
                                edge: false,
                                edgeOffset: '',
                                onHide: () => {
                                    console.log('Drawer is hidden');
                                },
                                onShow: () => {
                                    console.log('Drawer is shown');
                                }
                            });

                            button.addEventListener('click', () => {
                                drawer.show();
                            });
                        }
                    });
                };

                initializeDrawers();

                if (typeof window.taskTable !== 'undefined' && window.taskTable) {
                    window.taskTable.on('draw', function() {
                        initializeDrawers();
                    });
                }
            });

            function openDrawerAdd() {
                if (!failedData) {
                    $('#addTaskForm')[0].reset();
                    $('#taskProgress').val(0);
                    $('#percentage_progress').val(0);
                    $('#progressValue').text('0');
                    $('#taskProgress').css('--value', '0%');
                    renderChoices('parent_task_guid', 'Select Parent Task (Optional)', false, null);
                    renderChoices('type', 'Select Type', false, null);
                    renderChoices('level', 'Select Level', false, null);
                    renderChoices('category', 'Select Category', false, null);
                    renderChoices('assignee_guid', 'Select Assignee', false, null);
                    renderChoices('priority', 'Select Priority', false, null);
                    renderChoices('status', 'Select Status', false, null);
                }
                toggleElementState('drawer-add', true, 0);
            }


            function setDateFieldValue(fieldId, dateValue, retryCount = 0) {
                const maxRetries = 5;
                const retryDelay = 200;

                const datePicker = document.getElementById(fieldId)?._flatpickr;

                if (datePicker) {
                    datePicker.setDate(dateValue);
                } else if (retryCount < maxRetries) {
                    // If Flatpickr not ready, retry after a short delay
                    setTimeout(() => {
                        setDateFieldValue(fieldId, dateValue, retryCount + 1);
                    }, retryDelay);
                } else {
                    // Final fallback - set value directly on input
                    $(`#${fieldId}`).val(dateValue);
                }
            }

            function failedInsert() {
                if (failedData) {
                    $('#feature').val(failedData['feature'] || '');
                    $('#type_ui').val(failedData['type_ui'] || '');
                    $('#task').val(failedData['task'] || '');
                    $('#percentage_progress').val(failedData['percentage_progress'] || '');
                    $('#requester').val(failedData['requester'] || '');
                    if (failedData['start_date']) {
                        setDateFieldValue('start_date', failedData['start_date']);
                    }
                    if (failedData['due_date']) {
                        setDateFieldValue('due_date', failedData['due_date']);
                    }
                    if (failedData['request_date']) {
                        setDateFieldValue('request_date', failedData['request_date']);
                    }

                    const progressValue = parseInt(failedData['percentage_progress']) || 0;
                    $('#taskProgress').val(progressValue);
                    $('#progressValue').text(progressValue);
                    $('#taskProgress').css('--value', progressValue + '%');

                    renderChoices('parent_task_guid', 'Select Parent Task (Optional)', false, failedData['parent_task_guid'] || null);
                    if (failedData['type_id']) {
                        renderChoices('type', 'Select Type', false, failedData['type_id']);
                    } else {
                        renderChoices('type', 'Select Type', false, null);
                    }
                    if (failedData['level_id']) {
                        renderChoices('level', 'Select Level', false, failedData['level_id']);
                    } else {
                        renderChoices('level', 'Select Level', false, null);
                    }
                    if (failedData['category_id']) {
                        renderChoices('category', 'Select Category', false, failedData['category_id']);
                    } else {
                        renderChoices('category', 'Select Category', false, null);
                    }
                    if (failedData['assignee_guid']) {
                        renderChoices('assignee_guid', 'Select Assignee', false, failedData['assignee_guid']);
                    } else {
                        renderChoices('assignee_guid', 'Select Assignee', false, null);
                    }
                    if (failedData['priority_id']) {
                        renderChoices('priority', 'Select Priority', false, failedData['priority_id']);
                    } else {
                        renderChoices('priority', 'Select Priority', false, null);
                    }
                    if (failedData['status_id']) {
                        renderChoices('status', 'Select Status', false, failedData['status_id']);
                    } else {
                        renderChoices('status', 'Select Status', false, null);
                    }

                    openDrawerAdd();
                }
            }

            function failedEdit() {
                if (failedDataEdit) {
                    $('#guid').val(failedDataEdit['guid'] || '');
                    $('#feature_edit').val(failedDataEdit['feature_edit'] || '');
                    $('#task_edit').val(failedDataEdit['task_edit'] || '');
                    $('#edit_percentage_progress').val(failedDataEdit['percentage_progress_edit'] || '');
                    $('#requester_edit').val(failedDataEdit['requester_edit'] || '');
                    if (failedDataEdit['start_date_edit']) {
                        setDateFieldValue('start_date_edit', failedDataEdit['start_date_edit']);
                    }
                    if (failedDataEdit['due_date_edit']) {
                        setDateFieldValue('due_date_edit', failedDataEdit['due_date_edit']);
                    }
                    if (failedDataEdit['request_date_edit']) {
                        setDateFieldValue('request_date_edit', failedDataEdit['request_date_edit']);
                    }

                    const progressValue = parseInt(failedDataEdit['percentage_progress_edit']) || 0;
                    $('#editTaskProgress').val(progressValue);
                    $('#editProgressValue').text(progressValue);
                    $('#editTaskProgress').css('--value', progressValue + '%');

                    renderChoices('edit_parent_task_guid', 'Select Parent Task (Optional)', false, failedDataEdit['parent_task_guid'] || null);
                    renderChoices('type_edit', 'Select Type', false, failedDataEdit['type_id_edit']);
                    renderChoices('level_edit', 'Select Level', false, failedDataEdit['level_id_edit']);
                    renderChoices('category_edit', 'Select Category', false, failedDataEdit['category_id_edit']);
                    renderChoices('assignee_guid_edit', 'Select Assignee', false, failedDataEdit['assignee_guid_edit']);
                    renderChoices('priority_edit', 'Select Priority', false, failedDataEdit['priority_id_edit']);
                    renderChoices('status_edit', 'Select Status', false, failedDataEdit['status_id_edit']);
                    toggleElementState('drawer-edit', true, 0);
                }
            }

            window.openDrawerAdd = openDrawerAdd;

            function initializeProgressBars() {
                $('#taskProgress').on('input', function() {
                    const value = $(this).val();
                    $('#percentage_progress').val(value);
                    $('#progressValue').text(value);
                    $(this).css('--value', value + '%');
                });

                $('#editTaskProgress').on('input', function() {
                    const value = $(this).val();
                    $('#edit_percentage_progress').val(value);
                    $('#editProgressValue').text(value);
                    $(this).css('--value', value + '%');
                });

                const initialProgress = $('#taskProgress').val() || 0;
                $('#progressValue').text(initialProgress);
                $('#taskProgress').css('--value', initialProgress + '%');

                const initialEditProgress = $('#editTaskProgress').val() || 0;
                $('#editProgressValue').text(initialEditProgress);
                $('#editTaskProgress').css('--value', initialEditProgress + '%');

                // Group toggle functionality
                $(document).on('click', '.group-toggle-btn', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const groupId = $(this).data('group-id');
                    const icon = $(this).find('.group-toggle-icon');
                    const childRows = $(`.group-child-row[data-group-id="${groupId}"]`);

                    if (childRows.hasClass('group-collapsed')) {
                        childRows.removeClass('group-collapsed');
                        icon.removeClass('collapsed');
                    } else {
                        childRows.addClass('group-collapsed');
                        icon.addClass('collapsed');
                    }

                    lucide.createIcons();
                });
            }

            function getCookie(name) {
                const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
                if (match) return match[2];
                return null;
            }

            window.openModalFilter = openModalFilter;
            window.initialDataTable = initialDataTable;
        });
    </script>
    @endpush
</x-app-layout>