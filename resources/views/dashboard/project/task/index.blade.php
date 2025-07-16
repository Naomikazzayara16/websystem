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

    </style> 
    @endpush
    <!-- Content Start -->
    <div>
        <div class="card">
            <div class="card-body">
                <table id="basic_tables" class="table-data display hover group w-full nowrap min-w-full" style="width:100%">
                    <thead>
                        <tr>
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

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5 class="text-16">Add Task</h5>
            <button type="button" data-drawer-close="drawer-add">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>
        <form id="addTaskForm" action="{{ route('task-add-data') }}" method="POST" class="flex-grow overflow-y-auto" data-action-form-class="add">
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
                            <select name="type_id" id="type" class="form-input">
                                <option value="">- No selected -</option>
                                @foreach($taskType as $type)
                                    <option value="{{ $type->id }}">{{ $type->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="level" class="inline-block mb-2 text-base font-medium">Level <span class="text-red-400 ">*</span></label>
                            <select name="level_id" id="level" class="form-input">
                                <option value="">- No selected -</option>
                                @foreach($taskLevel as $level)
                                    <option value="{{ $level->id }}">{{ $level->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="feature" class="inline-block mb-2 text-base font-medium">Feature <span class="text-red-400 ">*</span></label>
                        <input name="feature" id="feature" class="form-input {{ $errors->has('feature') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Feature" value="{{ old('feature') }}">
                        @error('feature')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div>
                        <label for="task" class="inline-block mb-2 text-base font-medium">Task <span class="text-red-400 ">*</span></label>
                        <input name="task" id="task" class="form-input {{ $errors->has('task') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Task" value="{{ old('task') }}">
                        @error('task')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                        @endError
                    </div>
                    <div>
                        <label for="category" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400 ">*</span></label>
                        <select name="category_id" id="category" class="form-input choices__input">
                            <option value="">- No selected -</option>
                            @foreach($taskCategory as $category)
                                <option value="{{ $category->id }}">{{ $category->value1 }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date <span class="text-red-400 ">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                        </div>
                        <div>
                            <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date <span class="text-red-400 ">*</span></label>
                            <input type="date" name="due_date" id="due_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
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
                        </div>
                        <div>
                            <label for="priority" class="inline-block mb-2 text-base font-medium">Priority <span class="text-red-400 ">*</span></label>
                            <select name="priority_id" id="priority" class="form-input">
                                <option value="">- No selected -</option>
                                @foreach($taskPriority as $priority)
                                    <option value="{{ $priority->id }}">{{ $priority->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="status" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                            <select name="status_id" id="status" class="form-input">
                                <option value="">- No selected -</option>
                                @foreach($taskStatus as $status)
                                    <option value="{{ $status->id }}">{{ $status->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="percentage_progress" class="inline-block mb-2 text-base font-medium">Progress <span class="text-red-400 ">*</span></label>
                            <div class="text-sm font-medium text-custom-500 dark:text-custom-300">
                                <input type="range" id="taskProgress" min="0" max="100" value="0" class="form-input border-slate-100 dark:border-zink-500 focus:outline-none focus:border-orange-300 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200 w-full" style="--value: 0%;">
                                <small id="progressValue" class="text-muted">0</small><span class="text-muted">%</span>
                                <input id="percentage_progress" type="hidden" name="percentage_progress" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Task Progress" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="requester" class="inline-block mb-2 text-base font-medium">Requester <span class="text-red-400 ">*</span></label>
                        <input name="requester" id="requester" class="form-input {{ $errors->has('requester') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Requester" value="{{ old('requester') }}">
                        @error('requester')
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
            <form id="editTaskForm" action="{{ route('task-edit-data', ['guid' => ':guid']) }}" method="POST" data-action-form-class="edit">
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
                            <select name="type_id" id="edit_type" class="form-input">
                                @foreach($taskType as $type)
                                    <option value="{{ $type->id }}">{{ $type->value1 }}</option>
                                @endforeach
                            </select>
                            @error('type')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="edit_level" class="inline-block mb-2 text-base font-medium">Level <span class="text-red-400 ">*</span></label>
                            <select name="level_id" id="edit_level" class="form-input">
                                @foreach($taskLevel as $level)
                                    <option value="{{ $level->id }}">{{ $level->value1 }}</option>
                                @endforeach
                            </select>
                            @error('level')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div>
                        <label for="edit_feature" class="inline-block mb-2 text-base font-medium">Feature <span class="text-red-400 ">*</span></label>
                        <input type="text" name="feature" id="edit_feature" class="form-input">
                        @error('feature')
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
                        <select name="category_id" id="edit_category" class="form-input choices__input">
                                @foreach($taskCategory as $category)
                                    <option value="{{ $category->id }}">{{ $category->value1 }}</option>
                                @endforeach
                            </select>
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
                        <div>
                            <label for="edit_priority" class="inline-block mb-2 text-base font-medium">Priority <span class="text-red-400 ">*</span></label>
                            <select name="priority_id" id="edit_priority" class="form-input">
                                @foreach($taskPriority as $priority)
                                    <option value="{{ $priority->id }}">{{ $priority->value1 }}</option>
                                @endforeach
                            </select>
                            @error('priority')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        
                        <div>
                            <label for="edit_status" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400 ">*</span></label>
                            <select name="status_id" id="edit_status" class="form-input">
                                @foreach($taskStatus as $status)
                                    <option value="{{ $status->id }}">{{ $status->value1 }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div>
                            <label for="edit_percentage_progress" class="inline-block mb-2 text-base font-medium">Progress <span class="text-red-400 ">*</span></label>
                            <div class="text-sm font-medium text-custom-500 dark:text-custom-300">
                                <input type="range" id="editTaskProgress" min="0" max="100" value="0" class="form-input border-slate-100 dark:border-zink-500 focus:outline-none focus:border-orange-300 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200 w-full" style="--value: 0%;">
                                <small id="editProgressValue" class="text-muted">0</small><span class="text-muted">%</span>
                                <input id="edit_percentage_progress" type="hidden" name="percentage_progress" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Task Progress" value="0">
                            </div>
                            @error('percentage_progress')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        
                        <div>
                            <label for="edit_requester" class="inline-block mb-2 text-base font-medium">Requester <span class="text-red-400 ">*</span></label>
                            <input name="requester" id="edit_requester" class="form-input {{ $errors->has('requester') ? 'border-red-400 focus:border-red-400 dark:border-red-400' : 'border-slate-200 dark:border-zink-500 focus:border-custom-500' }} focus:outline-none" placeholder="Input Requester" value="{{ old('requester') }}">
                            @error('requester')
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
                                @foreach($taskType as $type)
                                    <option value="{{ $type->value1 }}">{{ $type->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="level_filter" class="inline-block mb-2 text-base font-medium">Level</label>
                            <select value="{{ old('level_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="level_filter" id="level_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskLevel as $level)
                                    <option value="{{ $level->value1 }}">{{ $level->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="category_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                            <select value="{{ old('category_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_filter" id="category_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskCategory as $category)
                                    <option value="{{ $category->value1 }}">{{ $category->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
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
                    <div class="xl:col-span-12">
                        <div>
                            <label for="priority_filter" class="inline-block mb-2 text-base font-medium">Priority</label>
                            <select value="{{ old('priority_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="priority_filter" id="priority_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskPriority as $priority)
                                    <option value="{{ $priority->value1 }}">{{ $priority->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                            <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                <option value="">- No selected -</option>
                                @foreach($taskStatus as $status)
                                    <option value="{{ $status->value1 }}">{{ $status->value1 }}</option>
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

            initializeProgressBars();

            initialDataTable(false);
            failedInsert();
            failedEdit();

            window.taskTable = $('#basic_tables').DataTable();
            
            // HANDLING URL PARAMETERS
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.has("add")) {
                openDrawerAdd();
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
            });

            $(document).on('click', '#apply-filter', function(e) {
                if (($('#type_filter').val() != '') || ($('#level_filter').val() != '') || ($('#category_filter').val() != '') || ($('#assignee_filter').val() != '') || ($('#priority_filter').val() != '') || ($('#status_filter').val() != '')) {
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
                let url = "{{ route('task-datatable-data') }}";
                let listFilter = ['type', 'level', 'category', 'assignee', 'priority', 'status', 'requester'];
                const columns = [
                    { data: 'type', name: 'type', searchable:false, orderable:false},
                    { data: 'level', name: 'level', searchable:false, orderable:false},
                    { data: 'feature', name: 'feature', searchable:true, orderable:false},
                    { data: 'task', name: 'task',searchable:true, orderable:false },
                    { data: 'category', name: 'category', searchable:false, orderable:false },
                    { 
                        data: 'start_date',
                        name: 'start_date',
                        searchable: false,
                        orderable: false,
                        render: function(data) {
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
                        render: function(data) {
                            if (!data) return '';
                            const date = new Date(data);
                            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                            return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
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
                            const progress = parseInt(data) || 0;
                            let colorClass = '';
                            let bgClass = '';
                            
                            if (progress < 25) {
                                colorClass = 'text-red-500';
                                bgClass = 'bg-red-100 dark:bg-red-500/20';
                            } else if (progress < 50) {
                                colorClass = 'text-orange-500';
                                bgClass = 'bg-orange-100 dark:bg-orange-500/20';
                            } else if (progress < 75) {
                                colorClass = 'text-yellow-500';
                                bgClass = 'bg-yellow-100 dark:bg-yellow-500/20';
                            } else {
                                colorClass = 'text-green-500';
                                bgClass = 'bg-green-100 dark:bg-green-500/20';
                            }
                            
                            return `<span class="px-2.5 py-0.5 inline-block text-xs font-medium rounded border border-transparent ${bgClass} ${colorClass}">${progress}%</span>`;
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
                                        <a href="#" class="edit-task block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-guid="${row.guid}" data-drawer-target="drawer-edit" data-drawer-show="drawer-edit">
                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                        </a>
                                    </li>
                                `;
                            }

                            if (access['project-board'] && access['project-board']['is_delete'] == 1) {
                                html += `
                                    <li>
                                        <a href="#" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-guid="${row.guid}">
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

                let button = access['project-board']['is_create'] ? [
                    {
                        text: `<a href="{{ route('task-add-data', ['guid' => $board->guid]) }}?add" target="_blank" id="btnAddTask"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>`,
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        }
                    }
                ] : [];

                let toolButtons = [
                    {
                        text: '<i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span>',
                        className: "btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300",
                        action: function(e, dt, node, config) {
                            openModalFilter();
                        }
                    }
                ]

                loadDataTableWithFilter({
                    tableId: '#basic_tables',
                    ajaxUrl: url,
                    filters: listFilter,
                    columns: columns,
                    guid: '{{ $board->guid }}',
                    toolButtons: toolButtons,
                    isFilter: isFilter,
                    button: button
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
            isFilter
        }) {
            // Destroy previously made Datatable
            if ($.fn.DataTable.isDataTable(tableId)) {
                $(tableId).DataTable().destroy();
            }

            // Handling Containers for Buttons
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
                autoWidth: true,
                scrollY: 'calc(100vh - 350px)',
                scrollCollapse: true,
                paging : false,
                info : false,
                sort : false,
                ajax: {
                    url: ajaxUrl,
                    type: 'GET',
                    data: function (d) {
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
                        });
                    },
                    dataSrc: function (json) {
                        return json.data;
                    }
                },
                columns: columns,
                drawCallback: function () {
                    lucide.createIcons();
                },
                dom:'<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end" <"#excelWrapper"> B>> t<"flex justify-between items-center"ip>>',
                buttons:button,
                initComplete: function () {
                    $('#division_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                    

                    const tableWrapper = $(this.api().table().container());
                    const searchContainer = tableWrapper.find('.dataTables_filter');

                    // Remove the Tool Buttons
                    searchContainer.find('.dt-tool-btn').remove();
                    
                    // Adding Tool Buttons
                    toolButtons.forEach(btnDef => {
                        const btn = $(`<button class="${btnDef.className} mb-4 dt-tool-btn">${btnDef.text}</button>`);
                        btn.on('click', (e) => {
                            e.preventDefault();
                            btnDef.action(e, this, btn, btnDef);
                        });
                        // Add the button next to the search bar
                        searchContainer.addClass('flex items-center gap-2').append(btn);
                    });

                    // Add filter list
                    const filterWrapper = $(`<div id="listFilterBtnWrapper"></div>`);
                    searchContainer.append(filterWrapper);

                    $('.dataTables_filter label').contents().filter(function () {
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


                    // Filter is manipulated by DOM, so we put the filtering handler here
                    handleFilter();
                
                },
                displayLength: 10,
                lengthChange: false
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

            function handleFilter(){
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

                        if (listFilter.length > 0) {
                            
                            $("#listFilterBtnWrapper").html(`
                                        <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center p-2 border border-purple-200 bg-white rounded-md">
                                        </div>
                                    `);

                            listFilter.forEach(function (item) {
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

            window.openModalFilter = openModalFilter;
            window.initialDataTable = initialDataTable;

            // Edit
            $(document).on('click', '.edit-task', function() {
                const taskId = $(this).data('guid');
                const row = window.taskTable.row($(this).closest('tr')).data();
                
                if (row) {
                    const form = $('#editTaskForm');
                    form.attr('action', `/board/task/${row.guid}`);
                    form.find('input[name="guid"]').val(row.guid);
                    form.find('input[name="feature"]').val(row.feature);
                    form.find('input[name="task"]').val(row.task);
                    form.find('input[name="category"]').val(row.category);
                    form.find('input[name="start_date"]').val(row.start_date ? row.start_date.split('T')[0] : '');
                    form.find('input[name="due_date"]').val(row.due_date ? row.due_date.split('T')[0] : '');
                    form.find('input[name="percentage_progress"]').val(row.percentage_progress);
                    form.find('input[name="request_date"]').val(row.request_date ? row.request_date.split('T')[0] : '');
                    form.find('input[name="requester"]').val(row.requester);
                    
                    const progressValue = parseInt(row.percentage_progress) || 0;
                    $('#editTaskProgress').val(progressValue);
                    $('#edit_percentage_progress').val(progressValue);
                    $('#editProgressValue').text(progressValue);
                    $('#editTaskProgress').css('--value', progressValue + '%');
                    renderChoices('edit_parent_task_guid', 'Select Parent Task (Optional)', false, row.parent_task_guid || '');
                    renderChoices('edit_type', 'Select Type', false, row.type_id);
                    renderChoices('edit_level', 'Select Level', false, row.level_id);
                    renderChoices('edit_category', 'Select Category', false, row.category);
                    renderChoices('edit_assignee_guid', 'Select Assignee', false, row.assignee_guid);
                    renderChoices('edit_priority', 'Select Priority', false, row.priority_id);
                    renderChoices('edit_status', 'Select Status', false, row.status_id);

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
                            renderChoices('edit_type', 'Select Type', false, null);
                            renderChoices('edit_level', 'Select Level', false, null);
                            renderChoices('edit_category', 'Select Category', false, null);
                            renderChoices('edit_assignee_guid', 'Select Assignee', false, null);
                            renderChoices('edit_priority', 'Select Priority', false, null);
                            renderChoices('edit_status', 'Select Status', false, null);
                        }
                        
                        toggleElementState(drawerId, false, 0);
                    });
                }
            });

            // Delete
            $(document).on('click', '.delete-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                const route = "{{ route('task-delete-data', ':id') }}".replace(':id', guid);
                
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
                                showToast('success', 'deleted data successfully');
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

        
        function failedInsert() {
            if (failedData) {
                $('#type').val(failedData['type']);
                $('#level').val(failedData['level']);
                $('#feature').val(failedData['feature']);
                $('#task').val(failedData['task']);
                $('#category').val(failedData['category']);
                $('#start_date').val(failedData['start_date']);
                $('#due_date').val(failedData['due_date']);
                $('#percentage_progress').val(failedData['percentage_progress']);
                $('#request_date').val(failedData['request_date']);
                $('#requester').val(failedData['requester']);
                
                const progressValue = parseInt(failedData['percentage_progress']) || 0;
                $('#taskProgress').val(progressValue);
                $('#progressValue').text(progressValue);
                $('#taskProgress').css('--value', progressValue + '%');
                
                renderChoices('parent_task_guid', 'Select Parent Task (Optional)', false, failedData['parent_task_guid']);
                renderChoices('type', 'Select Type', false, failedData['type']);
                renderChoices('level', 'Select Level', false, failedData['level']);
                renderChoices('category', 'Select Category', false, failedData['category']);
                renderChoices('assignee_guid', 'Select Assignee', false, failedData['assignee_guid']);
                renderChoices('priority', 'Select Priority', false, failedData['priority']);
                renderChoices('status', 'Select Status', false, failedData['status']);
                
                openDrawerAdd();
            }
        }

        function failedEdit() {
            if (failedDataEdit) {
                $('#edit_type').val(failedDataEdit['type']);
                $('#edit_level').val(failedDataEdit['level']);
                $('#edit_feature').val(failedDataEdit['feature']);
                $('#edit_task').val(failedDataEdit['task']);
                $('#edit_category').val(failedDataEdit['category']);
                $('#edit_start_date').val(failedDataEdit['start_date']);
                $('#edit_due_date').val(failedDataEdit['due_date']);
                $('#edit_percentage_progress').val(failedDataEdit['percentage_progress']);
                $('#edit_request_date').val(failedDataEdit['request_date']);
                $('#edit_requester').val(failedDataEdit['requester']);
                
                const progressValue = parseInt(failedDataEdit['percentage_progress']) || 0;
                $('#editTaskProgress').val(progressValue);
                $('#editProgressValue').text(progressValue);
                $('#editTaskProgress').css('--value', progressValue + '%');
                
                renderChoices('edit_parent_task_guid', 'Select Parent Task (Optional)', false, failedDataEdit['parent_task_guid']);
                renderChoices('edit_type', 'Select Type', false, failedDataEdit['type']);
                renderChoices('edit_level', 'Select Level', false, failedDataEdit['level']);
                renderChoices('edit_category', 'Select Category', false, failedDataEdit['category']);
                renderChoices('edit_assignee_guid', 'Select Assignee', false, failedDataEdit['assignee_guid']);
                renderChoices('edit_priority', 'Select Priority', false, failedDataEdit['priority']);
                renderChoices('edit_status', 'Select Status', false, failedDataEdit['status']);
                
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
        }

    </script>
    @endpush
</x-app-layout>