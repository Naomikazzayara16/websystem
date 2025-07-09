<x-app-layout>
    @section('title', 'Board List')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        select option[selected] {
            color: #a0aec0;
        }

        #drawerEnd {
            width: 100%;
        }

        .leaflet-map {
            height: 400px;
        }

        #drawer-add {
            width: 30%;
        }

        #drawer-edit {
            width: 30%;
        }
    </style>
    @endpush

    <div class="container-fluid">
        <div class="grid grid-cols-1 mb-5">
                    <div class="flex flex-wrap items-center bg-transparent justify-between gap-5 mb-5">

                        <div class="relative grow">
                            <input id="customSearch" type="text" class="w-1/2 py-2 pr-8 text-sm text-slate-600 bg-white border border-slate-200 rounded pl-8 placeholder:text-slate-400 focus-visible:outline-0 focus:border-blue-400 dark:bg-zink-700 dark:border-zink-500 dark:text-zink-100 dark:placeholder:text-zink-400"
                                placeholder="Search boards..." autocomplete="off">
                            <i data-lucide="search"
                            class="inline-block size-4 absolute left-3 translate-y-1/2 text-slate-500 dark:text-zink-200"></i>
                        </div>

                        <div class="flex-shrink-0">
                            <button type="button" data-drawer-target="drawer-add" data-drawer-show="drawer-add" id="btnAddBoard" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 hidden">
                                <i class="ri-add-line align-middle"></i> Add Board
                            </button>
                        </div>

                    </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5" id="board-list">
            @foreach($boards as $board)
            <div class="card">
                <div class="card-body">
                    <div class="flex justify-between items-center mb-3">
                        <h5 class="text-15 mb-0 truncate max-w-[200px]">{{ $board->name }}</h5>
                        <div class="relative dropdown">
                            <button class="flex items-center justify-center size-[30px] p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" aria-expanded="false">
                                <i data-lucide="more-horizontal" class="size-3"></i>
                            </button>
                            
                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu min-w-[10rem] dark:bg-zink-600 right-0">
                                <li>
                                    <a class="block w-full px-4 py-1.5 text-sm text-slate-500 hover:bg-slate-100 hover:text-slate-700 dark:text-zink-200 dark:hover:bg-zink-500 dark:hover:text-zink-50" href="#" data-drawer-target="drawer-edit" data-drawer-show="drawer-edit"
                                    data-board-id="{{ $board->guid }}"
                                    data-board-name="{{ $board->name }}"
                                    data-project-guid="{{ $board->project_guid }}">
                                        <i class="inline-block size-3 ltr:mr-1 rtl:ml-1 ri-pencil-line"></i> Edit
                                    </a>
                                </li>
                                <li>
                                    <a class="block w-full px-4 py-1.5 text-sm text-red-500 hover:bg-slate-100 hover:text-red-700" href="#" onclick="confirmDelete('{{ $board->guid }}')">
                                        <i class="inline-block size-3 ltr:mr-1 rtl:ml-1 ri-delete-bin-line"></i> Delete
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="text-slate-500 dark:text-zink-200 truncate mb-2">
                        Project: {{ $board->project->project_name ?? 'N/A' }}
                    </p>
                    <p class="text-slate-400 dark:text-zink-300 text-sm mb-3">
                        Created: {{ $board->created_at->format('M d, Y') }}
                    </p>
                    <div class="flex justify-end pt-2">
                        <a href="{{ route('task-index', ['id' => $board->guid]) }}"
                        class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <i data-lucide="list-todo" class="size-4"></i> Detail Task
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
            <h5 class="text-16">Add New Board</h5>
            <button data-drawer-close="drawer-add" class="transition-all duration-200 ease-linear text-slate-500 hover:text-slate-800">
                <i class="ri-close-line size-5"></i>
            </button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <form action="{{ route('board-insert') }}" method="POST" data-action-form-class="add">
                @csrf
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <label for="name" class="inline-block mb-2 text-base font-medium">Board Name <span class="text-red-500">*</span></label>
                        <input type="text" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" 
                            id="name" name="name" required placeholder="Enter board name">
                    </div>
                    <div class="xl:col-span-12">
                        <label for="project_guid" class="inline-block mb-2 text-base font-medium">Project <span class="text-red-500">*</span></label>
                        
                        <select class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" 
                                id="project_guid" name="project_guid" required>
                            <option value="">Select Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->guid }}">{{ $project->project_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 mt-4">
                    <button type="reset" data-drawer-close="drawer-add" 
                            class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
                        Cancel
                    </button>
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
            </form>
        </div>
    </div>

    <div id="drawer-edit" drawer-end class="fixed inset-y-0 flex flex-col transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
            <h5 class="text-16">Edit Board</h5>
            <button data-drawer-close="drawer-edit" class="transition-all duration-200 ease-linear text-slate-500 hover:text-slate-800">
                <i class="ri-close-line size-5"></i>
            </button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <form id="editBoardForm" method="POST" data-action-form-class="edit">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <label for="editBoardName" class="inline-block mb-2 text-base font-medium">Board Name <span class="text-red-500">*</span></label>
                        <input type="text" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" 
                            id="editBoardName" name="name" required>
                    </div>
                    <div class="xl:col-span-12">
                        <label for="editProjectGuid" class="inline-block mb-2 text-base font-medium">Project <span class="text-red-500">*</span></label>
                        <select class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" 
                                id="editProjectGuid" name="project_guid" required>
                            <option value="">Select Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->guid }}">{{ $project->project_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 mt-4">
                    <button type="reset" data-drawer-close="drawer-edit" 
                            class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
                        Cancel
                    </button>
                    <button type="submit" id="buttonEdit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingUpdate" class="hidden">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('page-js')
    <script src="{{ asset('assets/js/contents/index.js') }}"></script>
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        var access = @json(session('permission_access'));
        $(document).ready(function() {
            let button = access['project-board'] && access['project-board']['is_create'] == 1 ? [
                $('#btnAddBoard').removeClass('hidden')
            ] : [
                $('#btnAddBoard').addClass('hidden')
            ];
        });

        // Dropdown 
        document.querySelectorAll('.dropdown button').forEach(button => {
            button.addEventListener('click', function (e) {
                e.stopPropagation(); 

                const dropdown = this.closest('.dropdown');
                const menu = dropdown.querySelector('.dropdown-menu');

                document.querySelectorAll('.dropdown-menu').forEach(dm => {
                    if (dm !== menu) dm.classList.add('hidden');
                });

                menu.classList.toggle('hidden');
            });
        });

        // Search
        document.querySelector('#customSearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const boards = document.querySelectorAll('#board-list .card');

            boards.forEach(board => {
                const title = board.querySelector('h5').textContent.toLowerCase();
                const project = board.querySelector('p').textContent.toLowerCase();

                if (title.includes(searchTerm) || project.includes(searchTerm)) {
                    board.style.display = '';
                } else {
                    board.style.display = 'none';
                }
            });
        });

        // Edit 
        document.querySelectorAll('[data-drawer-target="drawer-edit"]').forEach(button => {
            button.addEventListener('click', function() {
                const boardId = this.getAttribute('data-board-id');
                const boardName = this.getAttribute('data-board-name');
                const projectGuid = this.getAttribute('data-project-guid');

                document.querySelector('#editBoardForm').action = `board/board/${boardId}`;
                document.querySelector('#editBoardName').value = boardName;
                document.querySelector('#editProjectGuid').value = projectGuid;
                renderChoices('editProjectGuid', 'Select Project', false, projectGuid);
            });
        });

        function openDrawerAdd() {
            renderChoices('project_guid', 'Select Project', false, null);
            document.getElementById('drawer-add').classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('drawer-add').classList.remove('show');
            }, 0);
            document.body.classList.add('overflow-hidden');
        }

        document.querySelectorAll('[data-drawer-target="drawer-add"]').forEach(button => {
            button.addEventListener('click', openDrawerAdd);
        });

        // Delete 
        function confirmDelete(boardId) {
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
            }).then(function(result) {
                if (result.value) {
                    fetch(`/board/boards/${boardId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json' 
                        }
                    })
                    .then(response => {
                        return response.json().then(data => ({ status: response.status, body: data }));
                    })
                    .then(data => {
                        if (data.status === 200) {
                            Swal.fire({
                            title: 'Deleted!',
                            text: data.body.message, 
                            icon: 'success'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            throw new Error(data.body.message || 'Something went wrong');
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            title: 'Error!',
                            text: error.message || 'There was a problem deleting the data.',
                            icon: 'error'
                        });
                    });
                }
            });
        }
    </script>
    @endpush
</x-app-layout>