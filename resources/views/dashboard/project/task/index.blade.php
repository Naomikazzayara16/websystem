<x-app-layout>
    @section('title', 'Task Management')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        .choices {
            margin-bottom: 0 !important;
        }

        .wrap-div {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            max-width: 100%;
        }

        #drawerEnd {
            width: 100%;
        }

        #drawer-add, #drawer-edit {
            width: 35%;
        }

        #warpper-scrollbar {
            overflow:visible;
        }

        #listFilterBtnWrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        #listFilterBtnWrapper .dt-buttons {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            flex-wrap: wrap;
        }

        #listFilterBtnWrapper .dt-button {
            white-space: nowrap;
            min-width: fit-content;
        }

    </style> 
    @endpush
    <!-- Content Start -->
    <div>
        <div class="card">
            <div class="card-body">
                <div id="listFilterBtnWrapper"></div>
                    <table id="basic_tables" class="table-data display hover group w-full nowrap min-w-full" style="width:100%">
                        <thead>
                            <tr>
                                <th>TYPE</th>
                                <th>LEVEL</th>
                                <th>FEATURES</th>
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

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5 class="text-16">Add Task</h5>
            <button type="button" data-drawer-close="drawer-add">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>
        <form id="addTaskForm" action="{{ route('task-insert') }}" method="POST" class="flex-grow overflow-y-auto" data-action-form-class="add">
                @csrf
                <input type="hidden" name="board_guid" value="{{ $board->guid }}">
            <div class="p-4">
                <div class="grid grid-cols-1 gap-4">
                    <div class="hidden">
                        <label for="parent_task_guid" class="inline-block mb-2 text-base font-medium">Parent Task <span class="text-sm text-gray-500">(Optional)</span></label>
                        <select name="parent_task_guid" id="parent_task_guid" class="form-input">
                            <option value="">None (Main Task)</option>
                            @foreach($tasks as $task)
                                <option value="{{ $task->guid }}">{{ $task->task }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="type" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                            <select name="type" id="type" class="form-input">
                                <option value="">Select Type</option>
                                <option value="In Scope">In Scope</option>
                                <option value="Revision">Revision</option>
                                <option value="New Features">New Features</option>
                            </select>
                            @error('type')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="level" class="inline-block mb-2 text-base font-medium">Level <span class="text-red-400 ">*</span></label>
                            <select name="level" id="level" class="form-input">
                                <option value="">Select Level</option>
                                <option value="Minor">Minor</option>
                                <option value="Moderate">Moderate</option>
                                <option value="Major">Major</option>
                            </select>
                            @error('level')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div>
                        <label for="features" class="inline-block mb-2 text-base font-medium">Features <span class="text-red-400 ">*</span></label>
                        <input type="text" name="features" id="features" class="form-input" placeholder="Input Feature Name">
                        @error('features')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div>
                        <label for="task" class="inline-block mb-2 text-base font-medium">Task <span class="text-red-400 ">*</span></label>
                        <input name="task" id="task" rows="3" class="form-input" placeholder="Input Task Name"></input>
                        @error('task')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div>
                        <label for="category" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400 ">*</span></label>
                        <input type="text" name="category" id="category" class="form-input" placeholder="Input Category">
                        @error('category')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date <span class="text-red-400 ">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            @error('start_date')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date <span class="text-red-400 ">*</span></label>
                            <input type="date" name="due_date" id="due_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            @error('due_date')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="assignee_guid" class="inline-block mb-2 text-base font-medium">Assignee <span class="text-red-400 ">*</span></label>
                            <select name="assignee_guid" id="assignee_guid" class="form-input">
                                @foreach($users as $user)
                                    <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('assignee_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="priority" class="inline-block mb-2 text-base font-medium">Priority <span class="text-red-400 ">*</span></label>
                            <select name="priority" id="priority" class="form-input">
                                <option value="">Select Priority</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                            @error('priority')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="status" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                            <select name="status" id="status" class="form-input">
                                <option value="">Select Status</option>
                                <option value="In progress">In Progress</option>
                                <option value="Review">Review</option>
                                <option value="Done">Done</option>
                            </select>
                            @error('status')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="percentage_progress" class="inline-block mb-2 text-base font-medium">Progress (%) <span class="text-red-400 ">*</span></label>
                            <input type="number" name="percentage_progress" id="percentage_progress" class="form-input" min="0" max="100" value="0">
                            @error('percentage_progress')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="requester_guid" class="inline-block mb-2 text-base font-medium">Requester <span class="text-red-400 ">*</span></label>
                            <select name="requester_guid" id="requester_guid" class="form-input">
                                @foreach($users as $user)
                                    <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('requester_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="request_date" class="inline-block mb-2 text-base font-medium">Request Date <span class="text-red-400 ">*</span></label>
                            <input type="date" name="request_date" id="request_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            @error('request_date')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-4 border-t border-slate-200 dark:border-zink-500">
                    <button type="button" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                    <button type="submit" id="buttonAdd" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
            <form id="editTaskForm" method="POST" data-action-form-class="edit">
                @csrf
                @method('PUT')
                <input type="hidden" name="guid" id="edit_guid">
                <div class="grid grid-cols-1 gap-4">
                    <div class="hidden">
                        <label for="edit_parent_task_guid" class="inline-block mb-2 text-base font-medium">Parent Task <span class="text-sm text-gray-500">(Optional)</span></label>
                        <select name="parent_task_guid" id="edit_parent_task_guid" class="form-input">
                            <option value="">None (Main Task)</option>
                            @foreach($tasks as $task)
                                <option value="{{ $task->guid }}">{{ $task->task }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="edit_type" class="inline-block mb-2 text-base font-medium">Type <span class="text-red-400 ">*</span></label>
                            <select name="type" id="edit_type" class="form-input">
                                <option value="">Select Type</option>
                                <option value="In Scope">In Scope</option>
                                <option value="Revision">Revision</option>
                                <option value="New Features">New Features</option>
                            </select>
                            @error('type')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="edit_level" class="inline-block mb-2 text-base font-medium">Level <span class="text-red-400 ">*</span></label>
                            <select name="level" id="edit_level" class="form-input">
                                <option value="">Select Level</option>
                                <option value="Minor">Minor</option>
                                <option value="Moderate">Moderate</option>
                                <option value="Major">Major</option>
                            </select>
                            @error('level')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div>
                        <label for="edit_features" class="inline-block mb-2 text-base font-medium">Features <span class="text-red-400 ">*</span></label>
                        <input type="text" name="features" id="edit_features" class="form-input">
                        @error('features')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div>
                        <label for="edit_task" class="inline-block mb-2 text-base font-medium">Task <span class="text-red-400 ">*</span></label>
                        <input name="task" id="edit_task" rows="3" class="form-input"></input>
                        @error('task')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div>
                        <label for="edit_category" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400 ">*</span></label>
                        <input type="text" name="category" id="edit_category" class="form-input">
                        @error('category')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="edit_start_date" class="inline-block mb-2 text-base font-medium">Start Date <span class="text-red-400 ">*</span></label>
                            <input type="date" name="start_date" id="edit_start_date" class="form-input">
                            @error('start_date')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="edit_due_date" class="inline-block mb-2 text-base font-medium">Due Date <span class="text-red-400 ">*</span></label>
                            <input type="date" name="due_date" id="edit_due_date" class="form-input">
                            @error('due_date')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="edit_assignee_guid" class="inline-block mb-2 text-base font-medium">Assignee <span class="text-red-400 ">*</span></label>
                            <select name="assignee_guid" id="edit_assignee_guid" class="form-input">
                                @foreach($users as $user)
                                    <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('assignee_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="edit_priority" class="inline-block mb-2 text-base font-medium">Priority <span class="text-red-400 ">*</span></label>
                            <select name="priority" id="edit_priority" class="form-input">
                                <option value="">Select Priority</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                            @error('priority')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        
                        <div>
                            <label for="edit_status" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                            <select name="status" id="edit_status" class="form-input">
                                <option value="">Select Status</option>
                                <option value="In progress">In Progress</option>
                                <option value="Review">Review</option>
                                <option value="Done">Done</option>
                            </select>
                            @error('status')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="edit_percentage_progress" class="inline-block mb-2 text-base font-medium">Progress (%) <span class="text-red-400 ">*</span></label>
                            <input type="number" name="percentage_progress" id="edit_percentage_progress" class="form-input" min="0" max="100" value="0">
                            @error('percentage_progress')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        
                        <div>
                            <label for="edit_requester_guid" class="inline-block mb-2 text-base font-medium">Requester <span class="text-red-400 ">*</span></label>
                            <select name="requester_guid" id="edit_requester_guid" class="form-input">
                                @foreach($users as $user)
                                    <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('requester_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="edit_request_date" class="inline-block mb-2 text-base font-medium">Request Date <span class="text-red-400 ">*</span></label>
                            <input type="date" name="request_date" id="edit_request_date" class="form-input">
                            @error('request_date')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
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
                            <label for="type_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                            <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                <option value="">- No selected -</option>
                                <option value="In Scope">In Scope</option>
                                <option value="Revision">Revision</option>
                                <option value="New Features">New Features</option>
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="level_filter" class="inline-block mb-2 text-base font-medium">Level</label>
                            <select value="{{ old('level_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="level_filter" id="level_filter">
                                <option value="">- No selected -</option>
                                <option value="Minor">Minor</option>
                                <option value="Moderate">Moderate</option>
                                <option value="Major">Major</option>
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="assignee_filter" class="inline-block mb-2 text-base font-medium">Assignee</label>
                            <select value="{{ old('assignee_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="assignee_filter" id="assignee_filter">
                                <option value="">- No selected -</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="priority_filter" class="inline-block mb-2 text-base font-medium">Priority</label>
                            <select value="{{ old('priority_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="priority_filter" id="priority_filter">
                                <option value="">- No selected -</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                            <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                <option value="">- No selected -</option>
                                <option value="In progress">In Progress</option>
                                <option value="Review">Review</option>
                                <option value="Done">Done</option>
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="requester_filter" class="inline-block mb-2 text-base font-medium">Requester</label>
                            <select value="{{ old('requester_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="requester_filter" id="requester_filter">
                                <option value="">- No selected -</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->guid }}">{{ $user->name }}</option>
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
    </div>

    @push('page-js')
    <script src="{{ asset('assets/js/contents/index.js') }}"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        var access = @json(session('permission_access'));
        var failedData = @json(session('data_failed'));
        var failedDataEdit = @json(session('data_failed_edit'));
        $(document).ready(function() {
            let button = access['project-board'] && access['project-board']['is_create'] == 1 ? (
                $('#btnAddTask').removeClass('hidden').addClass('flex')
            ) : (
                $('#btnAddTask').addClass('hidden')
            );

            initialDataTable(false);
            failedInsert();
            failedEdit();

            window.taskTable = $('#basic_tables').DataTable();

            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices("type_filter", 'Select Type', true, null);
                renderChoices("level_filter", 'Select Level', true, null);
                renderChoices("assignee_filter", 'Select Assignee', true, null);
                renderChoices("priority_filter", 'Select Priority', true, null);
                renderChoices("status_filter", 'Select Status', true, null);
                renderChoices("requester_filter", 'Select Requester', true, null);
            });

            $(document).on('click', '#apply-filter', function(e) {
                if (($('#type_filter').val() != '') || ($('#level_filter').val() != '') || ($('#assignee_filter').val() != '') || ($('#priority_filter').val() != '') || ($('#status_filter').val() != '') || ($('#requester_filter').val() != '')) {
                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                } else {
                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                }
            });

            //MODAL CLOSE HANDLER
            document.querySelectorAll('[data-modal-close]').forEach(element => {
                const modalId = element.getAttribute('data-modal-close');
                if (modalId) {
                    element.addEventListener('click', function() {
                        toggleElementState(modalId, false, 0);
                    });
                }
            });

            //FUNCTION
            function initialDataTable(isFilter) {
                let url = "{{ route('task-get-data') }}";
                let listFilter = ['type', 'level', 'assignee', 'priority', 'status', 'requester'];
                const columns = [
                    { data: 'type', name: 'type', searchable:false, orderable:false},
                    { data: 'level', name: 'level', searchable:false, orderable:false},
                    { data: 'features', name: 'features', searchable:true, orderable:false},
                    { data: 'task', name: 'task',searchable:true, orderable:false },
                    { data: 'category', name: 'category', searchable:false, orderable:false },
                    { 
                        data: 'start_date',
                        name: 'start_date',
                        searchable: false,
                        orderable: false,
                        render: function(data) {
                            return data ? data.split('T')[0] : '';
                        }
                    },
                    { 
                        data: 'due_date',
                        name: 'due_date',
                        searchable: false,
                        orderable: false,
                        render: function(data) {
                            return data ? data.split('T')[0] : '';
                        }
                    },
                    { data: 'assignee_name', name: 'assignee.name', searchable:false, orderable:false },
                    { data: 'priority', name: 'priority', searchable:false, orderable:false },
                    { 
                        data: 'percentage_progress',
                        name: 'percentage_progress',
                        searchable: false,
                        orderable: false,
                        render: function(data) {
                            return data + '%';
                        }
                    },
                    { data: 'status', name: 'status', searchable:false, orderable:false },
                    { data: 'requester_name', name: 'requester.name', searchable:false, orderable:false },
                    { 
                        data: 'request_date',
                        name: 'request_date',
                        searchable: false,
                        orderable: false,
                        render: function(data) {
                            return data ? data.split('T')[0] : '';
                        }
                    },
                    { 
                        data: null, 
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) { 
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
                                html += `
                                    <li>
                                        <a href="#" class="edit-task block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-task-id="${row.guid}" data-drawer-target="drawer-edit" data-drawer-show="drawer-edit">
                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                        </a>
                                    </li>
                                `;
                            }

                            if (access['project-board'] && access['project-board']['is_delete'] == 1) {
                                html += `
                                    <li>
                                        <a href="#" class="delete-task block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-task-id="${row.guid}">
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

                let button = access['project-board']['is_create'] ? [{
                        text: '<i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span>',
                        className: "mr-2 btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300",
                        action: function(e, dt, node, config) {
                            openModalFilter();
                        }
                    },
                    {
                        text: `<a href="{{ route('task-insert', ['id' => $board->guid]) }}?add" target="_blank" id="btnAddTask"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>`,
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        }
                    }
                ] : [];

                loadDataTableWithButton({
                    tableId: '#basic_tables',
                    ajaxUrl: url,
                    filters: listFilter,
                    columns: columns,
                    guid: '{{ $board->guid }}',
                    isFilter: isFilter,
                    button: button
                });
            }

            function openModalFilter() {
                renderChoices("type_filter", 'Select Type', true, $('#type_filter').val());
                renderChoices("level_filter", 'Select Level', true, $('#level_filter').val());
                renderChoices("assignee_filter", 'Select Assignee', true, $('#assignee_filter').val());
                renderChoices("priority_filter", 'Select Priority', true, $('#priority_filter').val());
                renderChoices("status_filter", 'Select Status', true, $('#status_filter').val());
                renderChoices("requester_filter", 'Select Requester', true, $('#requester_filter').val());

                toggleElementState('filterModal', true, 0);
            }

            window.openModalFilter = openModalFilter;
            window.initialDataTable = initialDataTable;

            // Edit
            $(document).on('click', '.edit-task', function() {
                const taskId = $(this).data('task-id');
                const row = window.taskTable.row($(this).closest('tr')).data();
                
                if (row) {
                    const form = $('#editTaskForm');
                    form.attr('action', `/task-management/${row.guid}`);
                    form.find('input[name="guid"]').val(row.guid);
                    form.find('input[name="features"]').val(row.features);
                    form.find('input[name="task"]').val(row.task);
                    form.find('input[name="category"]').val(row.category);
                    form.find('input[name="start_date"]').val(row.start_date ? row.start_date.split('T')[0] : '');
                    form.find('input[name="due_date"]').val(row.due_date ? row.due_date.split('T')[0] : '');
                    form.find('input[name="percentage_progress"]').val(row.percentage_progress);
                    form.find('input[name="request_date"]').val(row.request_date ? row.request_date.split('T')[0] : '');
                    renderChoices('edit_parent_task_guid', 'Select Parent Task (Optional)', false, row.parent_task_guid || '');
                    renderChoices('edit_type', 'Select Type', false, row.type);
                    renderChoices('edit_level', 'Select Level', false, row.level);
                    renderChoices('edit_assignee_guid', 'Select Assignee', false, row.assignee_guid);
                    renderChoices('edit_priority', 'Select Priority', false, row.priority);
                    renderChoices('edit_status', 'Select Status', false, row.status);
                    renderChoices('edit_requester_guid', 'Select Requester', false, row.requester_guid);

                    toggleElementState('drawer-edit', true, 0);
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load task data',
                        icon: 'error'
                    });
                }
            });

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
                            renderChoices('parent_task_guid', 'Select Parent Task (Optional)', false, null);
                            renderChoices('type', 'Select Type', false, null);
                            renderChoices('level', 'Select Level', false, null);
                            renderChoices('assignee_guid', 'Select Assignee', false, null);
                            renderChoices('priority', 'Select Priority', false, null);
                            renderChoices('status', 'Select Status', false, null);
                            renderChoices('requester_guid', 'Select Requester', false, null);
                        } else if (drawerId === 'drawer-edit') {
                            $('#editTaskForm')[0].reset();
                            renderChoices('edit_parent_task_guid', 'Select Parent Task (Optional)', false, null);
                            renderChoices('edit_type', 'Select Type', false, null);
                            renderChoices('edit_level', 'Select Level', false, null);
                            renderChoices('edit_assignee_guid', 'Select Assignee', false, null);
                            renderChoices('edit_priority', 'Select Priority', false, null);
                            renderChoices('edit_status', 'Select Status', false, null);
                            renderChoices('edit_requester_guid', 'Select Requester', false, null);
                        }
                        
                        toggleElementState(drawerId, false, 0);
                    });
                }
            });

            // Delete
            $(document).on('click', '.delete-task', function(e) {
                e.preventDefault();
                const taskId = $(this).data('task-id');
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
                        cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20'
                    },
                    buttonsStyling: false
                }).then(function(result) {
                    if (result.value) {
                        $.ajax({
                            url: '{{ route("task-destroy", ":id") }}'.replace(':id', taskId),
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'Accept': 'application/json'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        title: 'Deleted!',
                                        text: response.message,
                                        icon: 'success'
                                    }).then(() => {
                                        initialDataTable(true);
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: response.message || 'Failed to delete task',
                                        icon: 'error'
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Error:', error);
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Failed to delete task',
                                    icon: 'error'
                                });
                            }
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
        });

        function openDrawerAdd() {
            if (!failedData) {
                $('#addTaskForm')[0].reset();
                renderChoices('parent_task_guid', 'Select Parent Task (Optional)', false, null);
                renderChoices('type', 'Select Type', false, null);
                renderChoices('level', 'Select Level', false, null);
                renderChoices('assignee_guid', 'Select Assignee', false, null);
                renderChoices('priority', 'Select Priority', false, null);
                renderChoices('status', 'Select Status', false, null);
                renderChoices('requester_guid', 'Select Requester', false, null);
            }
            toggleElementState('drawer-add', true, 0);
        }

        
        function failedInsert() {
            if (failedData) {
                $('#type').val(failedData['type']);
                $('#level').val(failedData['level']);
                $('#features').val(failedData['features']);
                $('#task').val(failedData['task']);
                $('#category').val(failedData['category']);
                $('#start_date').val(failedData['start_date']);
                $('#due_date').val(failedData['due_date']);
                $('#percentage_progress').val(failedData['percentage_progress']);
                $('#request_date').val(failedData['request_date']);
                renderChoices('parent_task_guid', 'Select Parent Task (Optional)', false, failedData['parent_task_guid']);
                renderChoices('type', 'Select Type', false, failedData['type']);
                renderChoices('level', 'Select Level', false, failedData['level']);
                renderChoices('assignee_guid', 'Select Assignee', false, failedData['assignee_guid']);
                renderChoices('requester_guid', 'Select Requester', false, failedData['requester_guid']);
                renderChoices('priority', 'Select Priority', false, failedData['priority']);
                renderChoices('status', 'Select Status', false, failedData['status']);
                
                openDrawerAdd();
            }
        }

        function failedEdit() {
            if (failedDataEdit) {
                $('#edit_type').val(failedDataEdit['type']);
                $('#edit_level').val(failedDataEdit['level']);
                $('#edit_features').val(failedDataEdit['features']);
                $('#edit_task').val(failedDataEdit['task']);
                $('#edit_category').val(failedDataEdit['category']);
                $('#edit_start_date').val(failedDataEdit['start_date']);
                $('#edit_due_date').val(failedDataEdit['due_date']);
                $('#edit_percentage_progress').val(failedDataEdit['percentage_progress']);
                $('#edit_request_date').val(failedDataEdit['request_date']);
                renderChoices('edit_parent_task_guid', 'Select Parent Task (Optional)', false, failedDataEdit['parent_task_guid']);
                renderChoices('edit_type', 'Select Type', false, failedDataEdit['type']);
                renderChoices('edit_level', 'Select Level', false, failedDataEdit['level']);
                renderChoices('edit_assignee_guid', 'Select Assignee', false, failedDataEdit['assignee_guid']);
                renderChoices('edit_requester_guid', 'Select Requester', false, failedDataEdit['requester_guid']);
                renderChoices('edit_priority', 'Select Priority', false, failedDataEdit['priority']);
                renderChoices('edit_status', 'Select Status', false, failedDataEdit['status']);
                
                toggleElementState('drawer-edit', true, 0);
            }
        }

        window.openDrawerAdd = openDrawerAdd;

    </script>
    @endpush
</x-app-layout>