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

        #drawer-edit {
            width: 35%;
        }

        #drawer-add {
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
                                <li id="tab-list" class="group">
                                    <a href="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=list" data-tab-toggle data-target="list_tab" class="flex items-center inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]"><i data-lucide="list" class="inline-block size-4 mr-1"></i> <span>List</span></a>
                                </li>
                                <li id="tab-kanban" class="group active">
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

                        <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center">

                        </div>
                        <!-- BUTTON FILTER -->
                        <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                        <!-- END BUTTON FILTER -->

                        <!-- BUTTON GROUP BY -->
                        <form id="formGroupBy" class="flex flex-col h-full" action="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=kanban" method="GET">
                            <div class="relative dropdown">
                                <button type="button" class="text-white dropdown-toggle btn flex items-center text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10" id="dropdownGroupByButton" data-bs-toggle="dropdown"><i data-lucide="menu-square" class="inline-block size-4 mr-2"></i><span class="d-none d-sm-inline-block">Group By</span> <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>

                                <ul class="absolute z-50 hidden p-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="dropdownGroupByButton">
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'type' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="type" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Type
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'level' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="level" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Level
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'feature' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="feature" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Feature
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'category' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="category" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Category
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'start_date' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="start_date" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Start Date
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'due_date' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="due_date" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Due Date
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'assignee' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="assignee" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Assignee
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'priority' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="priority" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Priority
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'status' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="status" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Status
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'request_by' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="request_by" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Request By
                                        </button>
                                    </li>
                                    <li class="px-2 py-1 pl-4 pr-4 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100 {{ $dataGroup === 'request_date' ? 'bg-slate-100 dark:bg-zink-500' : '' }}">
                                        <button type="button" name="group_by" value="request_date" class="group_by w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                            Request Date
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
                                <input id="view" type="hidden" name="view" value="kanban" class="form-input mt-1 mb-1 {{ $errors->has('view') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ $listFilter['type'] }}" id="type_filter" type="hidden" name="type" class="form-input mt-1 mb-1 {{ $errors->has('type') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ $listFilter['category'] }}" id="category_filter" type="hidden" name="category" class="form-input mt-1 mb-1 {{ $errors->has('category') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ $listFilter['priority'] }}" id="priority_filter" type="hidden" name="priority" class="form-input mt-1 mb-1 {{ $errors->has('priority') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ $listFilter['status'] }}" id="status_filter" type="hidden" name="status" class="form-input mt-1 mb-1 {{ $errors->has('status') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ $listFilter['level'] }}" id="level_filter" type="hidden" name="level" class="form-input mt-1 mb-1 {{ $errors->has('level') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ $listFilter['assignee'] }}" id="assignee_filter" type="hidden" name="assignee" class="form-input mt-1 mb-1 {{ $errors->has('assignee') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            </div>
                        </form>
                        <!-- END BUTTON GROUP BY -->

                        <!-- BUTTON ADD -->
                        @php
                        $access = session('permission_access');
                        @endphp
                        @if ($access['project-board']['is_create'])
                        <a id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" href="{{ url()->current() }}?view=kanban&add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                        @endif
                        <!-- END BUTTON ADD -->
                    </div>
                </div>
            </div>
        </div>
        <!-- END TAB HEADER ACTION -->

        <!-- KANBAN -->
        <div class="w-full">
            @if($taskList->count() > 0)
            <div class="flex-1 overflow-x-auto overflow-y-hidden tab-pane" id="kanban_view">
                <div id="board-list" class="flex space-x-4 min-h-custom">
                    @foreach($taskList as $data)
                    <div class="bg-white rounded rounded-lg w-[400px] min-w-[400px] flex-shrink-0 h-full max-h-[80rem] border border-slate-200">
                        <!-- Title Kanban -->
                        <div class="p-4 shadow shadow-sm">
                            <div class="flex justify-between space-x-4">
                                <div class="flex justify-start w-full">
                                    <button class="btn-board bg-white w-full btn text-left p-0" data-guid="{{ $data['guid'] }}">
                                        <h5 class="text-md font-bold">{{ $data['title_group'] }}</h5>
                                    </button>
                                    <form action="{{ route('board-edit-data') }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input value="{{ $data['guid'] }}" type="hidden" name="guid" data-guid="{{ $data['guid'] }}" class="hidden input-board form-input mb-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                        <input value="{{ $data['title_group'] }}" id="title" type="text" name="title" data-guid="{{ $data['guid'] }}" class="hidden w-full input-board form-input mb-1 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                    </form>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <!-- Cards -->
                        <div id="board-{{ $data['guid'] }}" data-guid="{{ $data['guid'] }}" class="kanban-list p-4 overflow-y-auto max-h-[540px]">
                            @if(!empty($data['list_data']) && $data['list_data']->count() > 0)
                            @foreach ($data['list_data'] as $item)
                            <div data-id="board-{{ $data['guid'] }}-{{ $loop->iteration }}" data-guid="{{ $item->guid }}" class="kanban-card cursor-pointer card border border-slate-200 w-full overflow-y-auto rounded rounded-lg shadow shadow-sm p-4 w-full">
                                <div class="flex justify-between">
                                    <div class="flex justify-start w-full">
                                        <p class="text-md">{{ $item->task }}</p>
                                    </div>
                                    <div class="flex justify-end">
                                        <div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">
                                                <li>
                                                    <a href="{{ route('task-view-data', ['board_guid' => $board->guid ]) }}?view=kanban&edit={{ $item->guid }}" data-guid="{{ $item->guid }}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                        <i data-lucide="edit" class="inline-block size-3 mr-1"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('task-view-data', ['board_guid' => $board->guid ]) }}?view=kanban&delete={{ $item->guid }}" data-guid="{{ $item->guid }}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                        <i data-lucide="trash2" class="inline-block size-3 mr-1"></i> Delete
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-xs mt-2">
                                    <p class="text-slate-400 text-sm">Request By<span class="ml-3 mr-1">:</span> {{ $item->requester }}</p>
                                    @php
                                    $dueDate = \Carbon\Carbon::parse($item->due_date);
                                    $startDate = \Carbon\Carbon::parse($item->start_date);
                                    $diffInDays = now()->startOfDay()->diffInDays($dueDate, false); // false = biar minus kalau sudah lewat
                                    @endphp
                                    <p class="text-slate-400 text-sm">
                                        Due Date <span class="ml-6 mr-1">:</span> {{ $dueDate->format('d M Y') }}
                                    </p>
                                </div>
                                <div class="flex space-x-2 mt-2">
                                    <!-- PRIORITY -->
                                    <div class="badge" data-icon="{{ $item->priority->icon }}" data-value1="{{ $item->priority->value1 }}" data-value2="{{ $item->priority->value2 }}" data-value3="{{ $item->priority->value3 }}"></div>

                                    <!-- STATUS -->
                                    <div class="badge" data-icon="{{ $item->status->icon }}" data-value1="{{ $item->status->value1 }}" data-value2="{{ $item->status->value2 }}" data-value3="{{ $item->status->value3 }}"></div>

                                    <!-- REMINDER DEADLINE -->
                                    @if($diffInDays <= 7 && $item->percentage_progress < 100)
                                            <div class="badge" data-icon="clock" data-value1="{{ $diffInDays > 0 ? $diffInDays . ' days left' : ($diffInDays == 0 ? 'today' : abs($diffInDays) . ' days ago') }}" data-value2="{{ $diffInDays >= 3 ? 'rgb(36 151 130 / 1)' : 'rgb(239 68 68 / 1)' }}" data-value3="{{ $diffInDays >= 3 ? 'rgb(210 244 238 / 1)' : 'rgb(254 226 226 / var(--tw-bg-opacity))'}}">
                                </div>
                                @endif
                            </div>
                            <div class="mt-2">
                                <!-- PROGRESS BAR -->
                                <p class="text-slate-400 text-right">{{ $item->percentage_progress }}%</p>
                                <div class="w-full bg-slate-200 rounded-full h-2.5 mb-4 dark:bg-zink-600">
                                    <div class="{{ $item->percentage_progress <= 25 ? 'bg-red-500' :  ($item->percentage_progress <= 50 ? 'bg-orange-500' : ($item->percentage_progress <= 75 ? 'bg-yellow-500' : ($item->percentage_progress < 100 ? 'bg-custom-500' : 'bg-green-500'))) }} h-2.5 rounded-full animate-progress" style="width: {{ $item->percentage_progress }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div class="hidden kanban-empty flex items-center justify-center text-slate-500 dark:text-slate-400">
                            <div class="flex flex-col justify-center items-center p-4">
                                <i data-lucide="clipboard-check" class="size-12 text-slate-300 mb-2"></i>
                                <p class="text-md text-slate-400 font-medium">No Task Available</p>
                            </div>
                        </div>
                        @else
                        <div class="kanban-empty-default flex items-center justify-center text-slate-500 dark:text-slate-400">
                            <div class="flex flex-col justify-center items-center p-4">
                                <i data-lucide="clipboard-check" class="size-12 text-slate-300 mb-2"></i>
                                <p class="text-md text-slate-400 font-medium">No Task Available</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="w-full h-[550px] flex items-center justify-center text-slate-500 dark:text-slate-400">
                <div class="flex flex-col justify-center items-center">
                    <i data-lucide="clipboard-check" class="size-28 text-slate-300 mb-2"></i>
                    <p class="text-lg text-slate-400 font-medium">No Task Available</p>
                </div>
            </div>
            @endif
        </div>
    </div>
    <!-- END KANBAN -->
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formAdd" class="flex flex-col h-full" action="{{ route('task-add-data') }}" method="POST" data-action-form-class="add">
            @csrf
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Add Task</h5>
                <button type="reset" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-6">
                            <label for="type" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                            <input type="hidden" name="board_guid" id="board_guid" class="form-input border-slate-200 dark:border-zink-500 focus:border-custom-500 focus:outline-none" value="{{ $board->guid }}">
                            <input id="view" type="hidden" name="view" value="kanban" class="form-input mt-1 mb-1 {{ $errors->has('view') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <select name="type_id" id="type" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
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
                            <select name="category_id" id="category" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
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
                            <select name="level_id" id="level" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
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
                            <select name="priority_id" id="priority" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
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
                            <label for="edit_assignee_guid" class="inline-block mb-2 text-base font-medium">Assignee <span class="text-red-400 ">*</span></label>
                            <select name="assignee_guid" id="assignee_guid" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                                @foreach($projectMembers as $item)
                                <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('assignee_guid')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="status" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                            <select name="status_id" id="status" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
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

    <div id="drawer-edit" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formEdit" action="{{ route('task-edit-data', ['board_guid' => $board->guid]) }}" method="POST" data-action-form-class="edit">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Edit Task</h5>
                <button type="reset" data-drawer-close="drawer-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>

            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-6">
                            <label for="type" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                            <input type="hidden" name="guid" id="guid" class="form-input border-slate-200 dark:border-zink-500 focus:border-custom-500 focus:outline-none">
                            <input id="view" type="hidden" name="view" value="kanban" class="form-input mt-1 mb-1 {{ $errors->has('view') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <select name="type_id_edit" id="type_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                                <option value="">- No selected -</option>
                                @foreach($taskType as $type)
                                <option value="{{ $type->id }}">{{ $type->value1 }}</option>
                                @endforeach
                            </select>
                            @error('type_id_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="category" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400 ">*</span></label>
                            <select name="category_id_edit" id="category_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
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
                            <label for="feature" class="inline-block mb-2 text-base font-medium">Feature <span class="text-red-400 ">*</span></label>
                            <input name="feature_edit" id="feature_edit" class="form-input {{ $errors->has('feature_edit') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Feature" value="{{ old('feature') }}">
                            @error('feature_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <label for="task" class="inline-block mb-2 text-base font-medium">Task <span class="text-red-400 ">*</span></label>
                            <input name="task_edit" id="task_edit" class="form-input {{ $errors->has('task_edit') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Task" value="{{ old('task') }}">
                            @error('task_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="level" class="inline-block mb-2 text-base font-medium">Level <span class="text-red-400 ">*</span></label>
                            <select name="level_id_edit" id="level_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                                <option value="">- No selected -</option>
                                @foreach($taskLevel as $level)
                                <option value="{{ $level->id }}">{{ $level->value1 }}</option>
                                @endforeach
                            </select>
                            @error('level_id_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="priority" class="inline-block mb-2 text-base font-medium">Priority <span class="text-red-400 ">*</span></label>
                            <select name="priority_id_edit" id="priority_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                                <option value="">- No selected -</option>
                                @foreach($taskPriority as $priority)
                                <option value="{{ $priority->id }}">{{ $priority->value1 }}</option>
                                @endforeach
                            </select>
                            @error('priority_id_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date <span class="text-red-400 ">*</span></label>
                            <input type="text" name="start_date_edit" id="start_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                            @error('start_date_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date <span class="text-red-400 ">*</span></label>
                            <input type="text" name="due_date_edit" id="due_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                            @error('due_date_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-12">
                            <label for="edit_assignee_guid" class="inline-block mb-2 text-base font-medium">Assignee <span class="text-red-400 ">*</span></label>
                            <select name="assignee_guid_edit" id="assignee_guid_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                                @foreach($projectMembers as $item)
                                <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('assignee_guid_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="status" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                            <select name="status_id_edit" id="status_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                                <option value="">- No selected -</option>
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
                            <label for="requester" class="inline-block mb-2 text-base font-medium">Requester <span class="text-red-400 ">*</span></label>
                            <input name="requester_edit" id="requester_edit" class="form-input {{ $errors->has('requester_edit') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Requester" value="{{ old('requester') }}">
                            @error('requester_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <label for="request_date" class="inline-block mb-2 text-base font-medium">Request Date <span class="text-red-400 ">*</span></label>
                            <input type="text" name="request_date_edit" id="request_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="d M Y" data-altFormat="d M Y" data-altInput="true" placeholder="Select Date" readonly>
                            @error('request_date_edit')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

                        <button id="buttonEdit" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <div id="loadingUpdate" class="hidden">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            Submit
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="filterModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <form id="formFilter" class="flex flex-col h-full" action="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=kanban" method="GET">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 class="text-16">Filtering Data</h5>
                    <button type="button" data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-6">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                                <input id="group_by_filter" type="hidden" name="group_by" value="{{ $dataGroup }}" class="form-input mt-1 mb-1 {{ $errors->has('group_by') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input id="view" type="hidden" name="view" value="kanban" class="form-input mt-1 mb-1 {{ $errors->has('view') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <select value="{{ old('type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type" id="filter_type">
                                    <option value="">- No selected -</option>
                                    @foreach($taskType as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                                <select value="{{ old('category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category" id="filter_category">
                                    <option value="">- No selected -</option>
                                    @foreach($taskCategory as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Level</label>
                                <select value="{{ old('level') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="level" id="filter_level">
                                    <option value="">- No selected -</option>
                                    @foreach($taskLevel as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="priority" class="inline-block mb-2 text-base font-medium">Priority</label>
                                <select value="{{ old('priority') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="priority" id="filter_priority">
                                    <option value="">- No selected -</option>
                                    @foreach($taskPriority as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                                <select value="{{ old('status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status" id="filter_status">
                                    <option value="">- No selected -</option>
                                    @foreach($taskStatus as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="assignee" class="inline-block mb-2 text-base font-medium">Assignee</label>
                                <select value="{{ old('assignee') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="assignee" id="filter_assignee">
                                    <option value="">- No selected -</option>
                                    @foreach($projectMembers as $item)
                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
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

    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('assets/js/contents/index.js') }}"></script>
    <script src="{{ asset('assets/libs/sortable/Sortable.min.js') }}"></script>
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var access = @json(session('permission_access'));
            var failedData = @json(session('data_failed'));
            var failedDataEdit = @json(session('data_failed_edit'));
            const urlParams = new URLSearchParams(window.location.search);
            var typeSelected = null;
            var levelSelected = null;
            var statusSelected = null;
            var categorySelected = null;
            var prioritySelected = null;
            var assigneeSelected = null;

            initialChoicesFilter();
            dragDop();
            generateBadge();
            failedInsert();
            failedEdit();
            initializeProgressBars();
            loadListFilter();

            //UPDATE BUTTON TITLE BOARD TO BE INPUT TEXT
            $('.btn-board').on('click', function(e) {
                e.preventDefault();

                const guid = $(this).data('guid');

                $(this).addClass('hidden');
                let input = $(`.input-board[data-guid="${guid}"]`);
                input.removeClass('hidden');
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.input-board, .btn-board').length) {
                    $('.input-board').each(function() {
                        if (!$(this).hasClass('hidden')) {
                            let guid = $(this).data('guid');
                            $(this).addClass('hidden');
                            $(`.btn-board[data-guid="${guid}"]`).removeClass('hidden');
                        }
                    });
                }
            });
            //END

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                const guid = urlParams.get("add");

                openDrawerAdd();
            }

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");
                editData(guid);
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                var routeDelete = "{{  route('task-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);
                var redirectRoute = "{{  route('task-view-data', ['board_guid' => $board->guid]) }}?view=kanban";

                swalV2(routeDelete, redirectRoute);
            }
            //END

            //ACTION BUTTON CRUD
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();

                editData($(this).data('guid'));
            });

            $(document).on('click', '.delete-data', function(e) {
                e.preventDefault();

                var routeDelete = "{{  route('task-delete-data', ['guid' => 'GUID']) }}".replace('GUID', $(this).data("guid"));
                var redirectRoute = "{{  route('task-view-data', ['board_guid' => $board->guid]) }}?view=kanban";

                swalV2(routeDelete, redirectRoute);
            });
            //END

            //GROUP BY
            /** ACTION GROUP BY  AND SAVE TO LOCAL STORAGE */
            $('.group_by').on('click', function(e) {
                e.preventDefault();

                if ($(this).val() != null) {
                    $('#group_by').val($(this).val());
                    $('#group_by_filter').val($(this).val());

                    const expireDate = new Date();
                    expireDate.setFullYear(expireDate.getFullYear() + 10);
                    document.cookie = `taskGroupBy=${$(this).val()}; path=/; expires=${expireDate.toUTCString()}; SameSite=Strict`;

                    $('#dropdownGroupByButton').html(`
                        <i data-lucide="menu-square" class="inline-block size-4 mr-2"></i>
                        <span class="d-none d-sm-inline-block">${$(this).text()}</span> 
                        <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i>
                    `);
                }
                setTimeout(function() {
                    $('#formGroupBy')[0].submit();
                }, 500);
            });

            //SET VALUE GROUP BY SELECTED
            if ($('#group_by').val()) {
                const rawText = $('#group_by').val();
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

                lucide.createIcons();
            }

            /** RESET TO COOKIE */
            $('#formGroupBy').on('reset', function(e) {
                e.preventDefault();

                if ($('#group_by').val() != null) {
                    $('#group_by').val('');
                    document.cookie = `taskGroupBy=; path=/; expires=${expireDate.toUTCString()}; SameSite=Strict`;

                    $('#dropdownGroupByButton').html(`
                        <i data-lucide="menu-square" class="inline-block size-4 mr-2"></i>
                        <span class="d-none d-sm-inline-block">Group By</span> 
                        <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i>
                    `);
                }

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });
            //END

            //FUNCTION

            function dragDop() {
                document.querySelectorAll(".kanban-list").forEach(function(el) {
                    if (el.dataset.sortableInit)
                        return; // sudah pernah diinisialisasi

                    new Sortable(el, {
                        group: "kanban", //to other canban
                        // group: { name: "kanban", pull: false, put: false }, //in one canban
                        animation: 150,
                        ghostClass: "bg-slate-100",
                        filter: ".kanban-empty, .kanban-empty-default",
                        preventOnFilter: false,
                        emptyInsertThreshold: 10,
                        onEnd(evt) {
                            const boardID = evt.to.id; //get the destination board id
                            const orderedIds = Array.from(evt.to.querySelectorAll(".kanban-card")) //get list card from te destination board
                                .map(card => card.dataset.id);

                            const toBoardGuid = evt.to.dataset.guid; //data update
                            const taskGuid = evt.item.dataset.guid; //data id will be updated

                            $.ajax({
                                url: "{{ route('task-edit-detail-data') }}",
                                type: 'PUT',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                data: {
                                    guid: taskGuid,
                                    data: toBoardGuid,
                                    group_by: $('#group_by').val()
                                },
                                success: function(response) {

                                    const toList = evt.to;
                                    $(toList).html(response.data);

                                    toggleEmpty(evt.from);
                                    toggleEmpty(evt.to);

                                    generateBadge();

                                    //Set to storage browser
                                    localStorage.setItem(boardID, JSON.stringify(orderedIds));
                                }
                            });
                        },
                        onAdd(evt) {
                            toggleEmpty(evt.from);
                            toggleEmpty(evt.to);
                        },
                        onRemove(evt) {
                            toggleEmpty(evt.from);
                            toggleEmpty(evt.to);
                        }
                    });

                    el.dataset.sortableInit = "true";
                });
            }

            function toggleEmpty(boardEl) {
                const placeholders = boardEl.querySelectorAll(".kanban-empty, .kanban-empty-default");

                if (boardEl.querySelectorAll(".kanban-card").length === 0) {
                    placeholders.forEach(ph => ph.classList.remove("hidden"));
                } else {
                    placeholders.forEach(ph => ph.classList.add("hidden"));
                }

                dragDop();
            }

            function openDrawerAdd() {
                $('#taskProgress').val(0);
                $('#percentage_progress').val(0);
                $('#progressValue').text('0');
                $('#taskProgress').css('--value', '0%');
                renderChoices('type', 'Select Type', false, typeSelected);
                renderChoices('level', 'Select Level', false, levelSelected);
                renderChoices('category', 'Select Category', false, categorySelected);
                renderChoices('priority', 'Select Priority', false, prioritySelected);
                renderChoices('status', 'Select Status', false, statusSelected);
                renderChoices('assignee_guid', 'Select Assignee', false, assigneeSelected);

                toggleElementState('drawer-add', true, 0);
            }

            function openModalFilter() {

                toggleElementState('filterModal', true, 0);
            }

            function initialChoicesFilter() {
                renderChoices("filter_type", 'Select Type', true, "{{ $listFilter['type'] }}");
                renderChoices("filter_level", 'Select Level', true, "{{ $listFilter['level'] }}");
                renderChoices("filter_category", 'Select Category', true, "{{ $listFilter['category'] }}");
                renderChoices("filter_assignee", 'Select Assignee', true, "{{ $listFilter['assignee'] }}");
                renderChoices("filter_priority", 'Select Priority', true, "{{ $listFilter['priority'] }}");
                renderChoices("filter_status", 'Select Status', true, "{{ $listFilter['status'] }}");
            }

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

            function editData(guid) {
                if (failedDataEdit == null) {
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
                }
            }

            function failedInsert() {
                if (failedData) {
                    $('#board_guid').val(failedData['board_guid']);
                    $('#project_guid').val(failedData['project_guid']);
                    $('#feature').val(failedData['feature'] || '');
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

                    typeSelected = failedData['type_id'];
                    levelSelected = failedData['level_id'];
                    categorySelected = failedData['category_id'];
                    assigneeSelected = failedData['assignee_guid'];
                    prioritySelected = failedData['priority_id'];
                    statusSelected = failedData['status_id'];

                    openDrawerAdd();
                }
            }

            function failedEdit() {
                if (failedDataEdit) {
                    $('#guid').val(failedDataEdit['guid'] || '');
                    $('#feature_edit').val(failedDataEdit['feature_edit'] || '');
                    $('#project_guid_edit').val(failedDataEdit['project_guid_edit'] || '');
                    $('#task_edit').val(failedDataEdit['task_edit'] || '');
                    $('#edit_percentage_progress').val(failedDataEdit['percentage_progress_edit'] || '');
                    $('#requester_edit').val(failedDataEdit['requester_edit'] || '');

                    if (failedDataEdit['start_date_edit']) {
                        let date = failedDataEdit['start_date_edit'];

                        const datePicker = document.getElementById("start_date_edit");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            altInput: true,
                            altFormat: "d M Y",
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

                    if (failedDataEdit['due_date_edit']) {
                        let date = failedDataEdit['due_date_edit'];

                        const datePicker = document.getElementById("due_date_edit");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            altInput: true,
                            altFormat: "d M Y",
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

                    if (failedDataEdit['request_date_edit']) {
                        let date = failedDataEdit['request_date_edit'];

                        const datePicker = document.getElementById("request_date_edit");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            altInput: true,
                            altFormat: "d M Y",
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

                    const progressValue = parseInt(failedDataEdit['percentage_progress_edit']) || 0;
                    $('#editTaskProgress').val(progressValue);
                    $('#editProgressValue').text(progressValue);
                    $('#editTaskProgress').css('--value', progressValue + '%');

                    renderChoices('type_edit', 'Select Type', false, failedDataEdit['type_id_edit']);
                    renderChoices('level_edit', 'Select Level', false, failedDataEdit['level_id_edit']);
                    renderChoices('category_edit', 'Select Category', false, failedDataEdit['category_id_edit']);
                    renderChoices('priority_edit', 'Select Priority', false, failedDataEdit['priority_id_edit']);
                    renderChoices('status_edit', 'Select Status', false, failedDataEdit['status_id_edit']);


                    //LOOPING DATA ASSIGNER
                    const $assignee = $('#assignee_guid_edit');
                    $assignee.empty();
                    projectMember.filter(m => m.project_guid === failedDataEdit['project_guid_edit'])
                        .forEach(m => {
                            $assignee.append(`<option value="${m.pic_guid}">${m.project_member.name}</option>`);
                        });
                    renderChoices('assignee_guid_edit', 'Select Assignee', false, failedDataEdit['assignee_guid_edit']);
                    //END

                    toggleElementState('editModal', true, 0);
                }
            }

            function loadListFilter() {
                $('#listFilterContainer').empty('');
                let isFilter = false;

                console.log($('#filter_type').val());
                if ($('#filter_type').val()) {
                    isFilter = true;
                    console.log($('#filter_type').val());
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#filter_type option:selected').text() + '<span>');
                }

                if ($('#filter_category').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#filter_category option:selected').text() + '<span>');
                }

                if ($('#filter_level').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#filter_level option:selected').text() + '<span>');
                }

                if ($('#filter_priority').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#filter_priority option:selected').text() + '<span>');
                }

                if ($('#filter_status').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#filter_status option:selected').text() + '<span>');
                }

                if ($('#filter_assignee').val()) {
                    isFilter = true;
                    $('#listFilterContainer').append('<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">' + $('#filter_assignee option:selected').text() + '<span>');
                }

                if (!isFilter) {
                    $('#listFilterContainer').empty('');
                }
            }

            window.openModalFilter = openModalFilter;
            window.openDrawerAdd = openDrawerAdd;
        });
    </script>
    @endpush
</x-app-layout>