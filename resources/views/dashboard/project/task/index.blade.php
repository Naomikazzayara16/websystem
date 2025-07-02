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

        #drawer-add-task, #drawer-edit-task {
            width: 30%;
        }

        .subtask-row {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .dark .subtask-row {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .dataTables_wrapper .dataTables_filter {
            float: none;
            text-align: left;
        }

        .dataTables_wrapper .dataTables_filter input {
            width: 300px;
            margin-left: 0;
        }

        .table-data thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .dark .table-data thead th {
            background-color: #1e293b;
            color: #e2e8f0;
            border-bottom-color: #334155;
        }

        .table-data tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }

        .table-data tbody tr:hover {
            background-color: #f1f5f9;
        }

        .dark .table-data tbody tr:hover {
            background-color: #1e293b;
        }

        .dataTables_length select {
            background: none !important;
            background-image: none !important; 
        }

        table.dataTable thead th.sorting,
        table.dataTable thead th.sorting_asc,
        table.dataTable thead th.sorting_desc {
            background-image: none !important;
            background-repeat: no-repeat;
            background-position: center right;
            background-size: 0 !important;
        }

    </style> 
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card">
            <div class="card-body">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-4">
                    <div class="relative grow">
                        <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-slate-600 bg-white border border-slate-200 rounded pl-8 placeholder:text-slate-400 focus-visible:outline-0 focus:border-blue-400 dark:bg-zink-700 dark:border-zink-500 dark:text-zink-100 dark:placeholder:text-zink-400"
                            placeholder="Search task" autocomplete="off">
                        <i data-lucide="search"
                        class="inline-block size-4 absolute left-3 translate-y-1/2 text-slate-500 dark:text-zink-200"></i>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" data-drawer-target="drawer-add-task" data-drawer-show="drawer-add-task" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100">
                            <i class="align-bottom ri-add-line me-1"></i> Add Task
                        </button>
                    </div>
                </div>

                <div id="wrapper-scrollbar">
                    <table id="task-table" class="table-data display hover group w-full">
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
    </div>

    <!-- Add Task Drawer -->
    <div id="drawer-add-task" drawer-end class="fixed inset-y-0 flex flex-col transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5 class="text-16">Add Task</h5>
            <button type="button" data-drawer-close="drawer-add-task">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>
        <form id="addTaskForm" method="POST" class="flex-grow overflow-y-auto">
                @csrf
                <input type="hidden" name="board_guid" value="{{ $board->guid }}">
            <div class="p-4">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="parent_task_guid" class="inline-block mb-2 text-base font-medium">Parent Task</label>
                        <select name="parent_task_guid" id="parent_task_guid" class="form-input">
                            <option value="">None (Main Task)</option>
                            @foreach($tasks as $task)
                                <option value="{{ $task->guid }}">{{ $task->task }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="type" class="inline-block mb-2 text-base font-medium">Type</label>
                        <select name="type" id="type" class="form-input" required>
                            <option value="">Select Type</option>
                            <option value="In Scope">In Scope</option>
                            <option value="Revision">Revision</option>
                            <option value="New Features">New Features</option>
                        </select>
                    </div>
                    <div>
                        <label for="level" class="inline-block mb-2 text-base font-medium">Level</label>
                        <select name="level" id="level" class="form-input" required>
                            <option value="">Select Level</option>
                            <option value="Minor">Minor</option>
                            <option value="Moderate">Moderate</option>
                            <option value="Major">Major</option>
                        </select>
                    </div>
                    <div>
                        <label for="features" class="inline-block mb-2 text-base font-medium">Features</label>
                        <input type="text" name="features" id="features" class="form-input" required>
                    </div>
                    <div>
                        <label for="task" class="inline-block mb-2 text-base font-medium">Task</label>
                        <textarea name="task" id="task" rows="3" class="form-input" required></textarea>
                    </div>
                    <div>
                        <label for="category" class="inline-block mb-2 text-base font-medium">Category</label>
                        <input type="text" name="category" id="category" class="form-input" required>
                    </div>
                    <div>
                        <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-input" required>
                    </div>
                    <div>
                        <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="form-input" required>
                    </div>
                    <div>
                        <label for="assignee_guid" class="inline-block mb-2 text-base font-medium">Assignee</label>
                        <select name="assignee_guid" id="assignee_guid" class="form-input" required>
                            @foreach($users as $user)
                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="priority" class="inline-block mb-2 text-base font-medium">Priority</label>
                        <select name="priority" id="priority" class="form-input" required>
                            <option value="">Select Priority</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div>
                        <label for="percentage_progress" class="inline-block mb-2 text-base font-medium">Progress (%)</label>
                        <input type="number" name="percentage_progress" id="percentage_progress" class="form-input" min="0" max="100" value="0" required>
                    </div>
                    <div>
                        <label for="status" class="inline-block mb-2 text-base font-medium">Status</label>
                        <select name="status" id="status" class="form-input" required>
                            <option value="">Select Status</option>
                            <option value="In progress">In Progress</option>
                            <option value="Review">Review</option>
                            <option value="Done">Done</option>
                        </select>
                    </div>
                    <div>
                        <label for="requester_guid" class="inline-block mb-2 text-base font-medium">Requester</label>
                        <select name="requester_guid" id="requester_guid" class="form-input" required>
                            @foreach($users as $user)
                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="request_date" class="inline-block mb-2 text-base font-medium">Request Date</label>
                        <input type="date" name="request_date" id="request_date" class="form-input" required>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-4 border-t border-slate-200 dark:border-zink-500">
                    <button type="button" data-drawer-close="drawer-add-task" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100">Cancel</button>
                    <button type="submit" form="addTaskForm" id="submitAddTaskButton" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100">
                        Add Task
                    </button>
                </div>
                </div>
            </form>
    </div>

    <!-- Edit Task Drawer -->
    <div id="drawer-edit-task" drawer-end class="fixed inset-y-0 flex flex-col transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5 class="text-16">Edit Task</h5>
            <button type="button" data-drawer-close="drawer-edit-task">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>
        <form id="editTaskForm" class="flex-grow overflow-y-auto p-4">
            <input type="hidden" name="guid" id="edit_guid">
            <div class="grid grid-cols-1 gap-4">
                <div>
                        <label for="edit_parent_task_guid" class="inline-block mb-2 text-base font-medium">Parent Task</label>
                    <select name="parent_task_guid" id="edit_parent_task_guid" class="form-input">
                            <option value="">None (Main Task)</option>
                            @foreach($tasks as $task)
                                <option value="{{ $task->guid }}">{{ $task->task }}</option>
                            @endforeach
                        </select>
                    </div>
                <div>
                        <label for="edit_type" class="inline-block mb-2 text-base font-medium">Type</label>
                    <select name="type" id="edit_type" class="form-input" required>
                            <option value="">Select Type</option>
                        <option value="In Scope">In Scope</option>
                        <option value="Revision">Revision</option>
                        <option value="New Features">New Features</option>
                        </select>
                    </div>
                <div>
                        <label for="edit_level" class="inline-block mb-2 text-base font-medium">Level</label>
                    <select name="level" id="edit_level" class="form-input" required>
                            <option value="">Select Level</option>
                        <option value="Minor">Minor</option>
                        <option value="Moderate">Moderate</option>
                        <option value="Major">Major</option>
                        </select>
                    </div>
                <div>
                    <label for="edit_features" class="inline-block mb-2 text-base font-medium">Features</label>
                    <input type="text" name="features" id="edit_features" class="form-input" required>
                    </div>
                <div>
                    <label for="edit_task" class="inline-block mb-2 text-base font-medium">Task</label>
                    <textarea name="task" id="edit_task" rows="3" class="form-input" required></textarea>
                    </div>
                <div>
                        <label for="edit_category" class="inline-block mb-2 text-base font-medium">Category</label>
                    <input type="text" name="category" id="edit_category" class="form-input" required>
                    </div>
                <div>
                    <label for="edit_start_date" class="inline-block mb-2 text-base font-medium">Start Date</label>
                    <input type="date" name="start_date" id="edit_start_date" class="form-input" required>
                    </div>
                <div>
                    <label for="edit_due_date" class="inline-block mb-2 text-base font-medium">Due Date</label>
                    <input type="date" name="due_date" id="edit_due_date" class="form-input" required>
                    </div>
                <div>
                    <label for="edit_assignee_guid" class="inline-block mb-2 text-base font-medium">Assignee</label>
                    <select name="assignee_guid" id="edit_assignee_guid" class="form-input" required>
                            @foreach($users as $user)
                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                <div>
                    <label for="edit_priority" class="inline-block mb-2 text-base font-medium">Priority</label>
                    <select name="priority" id="edit_priority" class="form-input" required>
                            <option value="">Select Priority</option>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        </select>
                    </div>
                <div>
                    <label for="edit_percentage_progress" class="inline-block mb-2 text-base font-medium">Progress (%)</label>
                    <input type="number" name="percentage_progress" id="edit_percentage_progress" class="form-input" min="0" max="100" value="0" required>
                    </div>
                <div>
                        <label for="edit_status" class="inline-block mb-2 text-base font-medium">Status</label>
                    <select name="status" id="edit_status" class="form-input" required>
                            <option value="">Select Status</option>
                        <option value="In progress">In Progress</option>
                        <option value="Review">Review</option>
                        <option value="Done">Done</option>
                        </select>
                    </div>
                <div>
                    <label for="edit_requester_guid" class="inline-block mb-2 text-base font-medium">Requester</label>
                    <select name="requester_guid" id="edit_requester_guid" class="form-input" required>
                            @foreach($users as $user)
                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                <div>
                    <label for="edit_request_date" class="inline-block mb-2 text-base font-medium">Request Date</label>
                    <input type="date" name="request_date" id="edit_request_date" class="form-input" required>
                </div>
                </div>
            </form>
        <div class="flex items-center justify-end gap-2 p-4 border-t border-slate-200 dark:border-zink-500">
            <button type="button" data-drawer-close="drawer-edit-task" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100">Cancel</button>
            <button type="submit" form="editTaskForm" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100">
                Update Task
            </button>
        </div>
    </div>

    <!-- Content End -->
    </div>

    @push('page-js')
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>    
        console.log('Main script loaded');
        let taskTable;

        $(document).ready(function() {
            // Initialize DataTable
            taskTable = $('#task-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("task-get-data") }}',
                    data: function(d) {
                        d.board_id = '{{ $board->guid }}';
                    }
                },
                columns: [
                    { data: 'type', name: 'type' },
                    { data: 'level', name: 'level' },
                    { data: 'features', name: 'features' },
                    { data: 'task', name: 'task' },
                    { data: 'category', name: 'category' },
                    { 
                        data: 'start_date',
                        name: 'start_date',
                        render: function(data) {
                            return data ? data.split('T')[0] : '';
                        }
                    },
                    { 
                        data: 'due_date',
                        name: 'due_date',
                        render: function(data) {
                            return data ? data.split('T')[0] : '';
                        }
                    },
                    { data: 'assignee_name', name: 'assignee.name' },
                    { data: 'priority', name: 'priority' },
                    { 
                        data: 'percentage_progress',
                        name: 'percentage_progress',
                        render: function(data) {
                            return data + '%';
                        }
                    },
                    { data: 'status', name: 'status' },
                    { data: 'requester_name', name: 'requester.name' },
                    { 
                        data: 'request_date',
                        name: 'request_date',
                        render: function(data) {
                            return data ? data.split('T')[0] : '';
                        }
                    },
                    { 
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <div class="flex gap-2">
                                    <button type="button" class="edit-task flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500" data-task-id="${row.guid}" data-drawer-target="drawer-edit-task" data-drawer-show="drawer-edit-task">
                                        <i data-lucide="pencil" class="size-4"></i>
                                    </button>
                                    <button type="button" class="delete-task flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-red-100 text-red-500 hover:text-red-500 hover:bg-red-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-500" data-task-id="${row.guid}">
                                        <i data-lucide="trash-2" class="size-4"></i>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                drawCallback: function() {
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                },
                initComplete: function() {
                    $('#customSearch').on('keyup', function() {
                        taskTable.search(this.value).draw();
                    });
                    $('.dataTables_filter').hide();
                }
            });

            // Edit
            $(document).on('click', '.edit-task', function() {
                const taskId = $(this).data('task-id');
                const row = taskTable.row($(this).closest('tr')).data();
                
                if (row) {
                    const form = $('#editTaskForm');
                    form.find('input[name="guid"]').val(row.guid);
                    form.find('select[name="parent_task_guid"]').val(row.parent_task_guid || '');
                    form.find('select[name="type"]').val(row.type);
                    form.find('select[name="level"]').val(row.level);
                    form.find('input[name="features"]').val(row.features);
                    form.find('textarea[name="task"]').val(row.task);
                    form.find('input[name="category"]').val(row.category);
                    form.find('input[name="start_date"]').val(row.start_date ? row.start_date.split('T')[0] : '');
                    form.find('input[name="due_date"]').val(row.due_date ? row.due_date.split('T')[0] : '');
                    form.find('select[name="assignee_guid"]').val(row.assignee_guid);
                    form.find('select[name="priority"]').val(row.priority);
                    form.find('input[name="percentage_progress"]').val(row.percentage_progress);
                    form.find('select[name="status"]').val(row.status);
                    form.find('select[name="requester_guid"]').val(row.requester_guid);
                    form.find('input[name="request_date"]').val(row.request_date ? row.request_date.split('T')[0] : '');

                    toggleElementState('drawer-edit-task', true, 0);
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load task data',
                        icon: 'error'
                    });
                }
            });

            function toggleElementState(elementId, show, delay) {
                const bodyElement = document.body;

                if (document.getElementById("backDropDiv")) {
                    var backDropOverlay = document.getElementById("backDropDiv");
                } else {
                    var backDropOverlay = document.createElement('div');
                    backDropOverlay.className = 'fixed inset-0 bg-slate-900/40 dark:bg-zink-800/70 z-[1003] backdrop-overlay hidden';
                    backDropOverlay.id = 'backDropDiv';
                }
                const element = document.getElementById(elementId);
                if (element) {
                    if (!show) {
                        element.classList.add('show');
                        backDropOverlay.classList.add('hidden');
                        setTimeout(() => {
                            element.classList.add("hidden");
                        }, 350);
                    } else {
                        element.classList.remove("hidden");
                        setTimeout(() => {
                            element.classList.remove('show');
                            backDropOverlay.classList.remove('hidden');
                        }, delay);
                    }
                    bodyElement.classList.toggle('overflow-hidden', show);
                    if (show) {
                        openDrawerId = elementId;
                        openModalId = elementId;
                    } else {
                        openDrawerId = null;
                        openModalId = null;
                    }
                }

                backDropOverlay?.addEventListener('click', function() {
                    if (openDrawerId) {
                        toggleElementState(openDrawerId, false, 0);
                    }
                    if (openModalId) {
                        toggleElementState(openModalId, false, 200);
                    }
                });
            }

            let openDrawerId = null;
            let openModalId = null;

            document.querySelectorAll('[data-drawer-close]').forEach(element => {
                const drawerId = element.getAttribute('data-drawer-close');
                if (drawerId) {
                    element.addEventListener('click', function() {
                        toggleElementState(drawerId, false, 0);
                    });
                }
            });

            // Submit Edit Task Form
            $('#editTaskForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const formData = form.serializeArray();
                const formDataObj = {};
                formData.forEach(field => {
                    formDataObj[field.name] = field.value;
                });
                console.log('Edit Task Form Data:', formDataObj);
                const requiredFields = [
                    'guid',
                    'type',
                    'level',
                    'features',
                    'task',
                    'category',
                    'start_date',
                    'due_date',
                    'assignee_guid',
                    'priority',
                    'status',
                    'requester_guid',
                    'request_date'
                ];
                const missingFields = requiredFields.filter(field => !formDataObj[field]);
                if (missingFields.length > 0) {
                    console.error('Missing required fields:', missingFields);
                    Swal.fire({
                        title: 'Error!',
                        text: `Please fill in all required fields: ${missingFields.join(', ')}`,
                        icon: 'error'
                    });
                    return;
                }
                Swal.fire({
                    title: 'Updating task...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });
                $.ajax({
                    url: '{{ route("task-update", ":id") }}'.replace(':id', form.find('input[name="guid"]').val()),
                    method: 'PUT',
                    data: form.serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        console.log('Success Response:', response);
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: response.message,
                                icon: 'success'
                            }).then(() => {
                                taskTable.ajax.reload();
                                form[0].reset();
                                // Close the drawer using toggleElementState
                                toggleElementState('drawer-edit-task', false, 0);
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Failed to update task',
                                icon: 'error'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error Status:', status);
                        console.error('Error:', error);
                        console.error('Response:', xhr.responseText);

                        let errorMessage = 'Failed to update task';
                        try {
                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.errors) {
                                    errorMessage = Object.values(xhr.responseJSON.errors).flat().join('\n');
                                } else if (xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }
                            } else if (xhr.status === 419) {
                                errorMessage = 'Your session has expired. Please refresh the page and try again.';
                            } else if (xhr.status === 500) {
                                errorMessage = 'Internal server error. Please try again later.';
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                        }
                        Swal.fire({
                            title: 'Error!',
                            text: errorMessage,
                            icon: 'error'
                        });
                    },
                    complete: function() {
                        console.log('Request completed');
                    }
                });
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
                                        taskTable.ajax.reload();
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

                if (typeof taskTable !== 'undefined') {
                    taskTable.on('draw', function() {
                        initializeDrawers();
                    });
                }
            });
        });
    </script>
    @endpush
</x-app-layout>