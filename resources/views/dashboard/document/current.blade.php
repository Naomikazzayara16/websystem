<x-app-layout>
    @section('title', 'Document')

    @push('page-css')

    
    <style>
        /* Ensures the table layout is consistent */
        table {
            table-layout: fixed;
            width: 100%;
        }

        .form-input {
            padding-left: 15px;
        }

        /* Prevent long file names from breaking the layout */
        .truncate-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Custom scrollbar for a cleaner look if needed */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a0aec0;
        }

        .choices__list.choices__list--single {
            display: flex;
            align-items: center;
        }

        .choices__list.choices__list--single .choices__item {
            display: flex;
            align-items: center;
        }

        .choices__list.choices__list--dropdown .choices__item {
            display: flex;
            align-items: center;
        }

        .choices__list .choices__item [data-lucide] {
            margin-right: 0.5rem; /* Space between icon and text */
            flex-shrink: 0;
        }

        /* Adjustments for dark mode for Choices.js elements */
        .choices__inner,
        .choices__list.choices__list--dropdown {
            @apply bg-white dark:bg-zink-700 dark:border-zink-600 text-gray-800 dark:text-gray-200;
        }

        .choices__item.choices__item--choice {
            @apply hover:bg-gray-100 dark:hover:bg-zink-600;
        }

        .choices__item.is-highlighted {
            @apply bg-blue-100 dark:bg-blue-800/50 text-blue-800 dark:text-blue-200;
        }

        .choices[data-type*="select-one"] .choices__inner {
            padding-bottom: 0.5rem; /* Adjust padding for better look with icons */
        }

        #warpper-scrollbar {
            overflow: visible;
        }

        table.dataTable td:first-child {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
    @endpush

    {{-- Main Content Div --}}
    <div id="document-viewer-app" class="card">
        <div class="card-body">
            <!-- Header -->
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4">
                <nav id="breadcrumbs" class="text-slate-500 dark:text-zink-200 text-sm mb-4 md:mb-0">
                    <a href="{{ route('document-view-data') }}" class="hover:text-custom-500 dark:hover:text-custom-400">
                        Home
                    </a>

                    <span class="mx-2"> > </span>

                    @if(isset($breadcrumbs) && !empty($breadcrumbs))
                        @foreach($breadcrumbs as $breadcrumb)

                            <a href="{{ route('document-folder-view-data', ['guid' => $breadcrumb['id']]) }}" class="hover:text-custom-500 dark:hover:text-custom-400">
                                {{ $breadcrumb['name'] }}
                            </a>
                            @if (!$loop->last)
                                <span class="mx-2"> > </span>
                            @endif
                        @endforeach
                    
                    @endif
                </nav>
                
            </div>

            {{-- Loading Spinner --}}
            <div id="loading" class="text-center p-20" style="display: none;">
                <svg class="animate-spin h-10 w-10 text-blue-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="mt-4 text-gray-600 dark:text-gray-400">Loading Content...</p>
            </div>

            <!-- Files and Folders List View -->

            <table id="basic_tables" class="table-data display hover group">
                <thead class="h-auto pt-1 pb-1">
                    <tr>
                        <th style="width: 30%">NAME</th>
                        <th style="width: 20%">OWNER</th>
                        <th style="width: 20%">DATE MODIFIED</th>
                        <th style="width: 15%">FILE SIZE</th>
                        <th style="width: 10%" class="text-right">ACTION</th>
                    </tr>
                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                </thead>
            </table>    
        
        </div>
    </div>


    <!-- MODALS SECTION  -->

    <!-- Upload File Modal -->
    <div id="upload-file-modal" modal-center class="fixed flex  flex-col  transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <form id="form-upload-file" method="post" enctype="multipart/form-data" action="{{ route('files-add-data') }}" data-action-form-class="add-file">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Upload File</h5>
                <button type="button" data-modal-close="upload-file-modal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="office_filter" class="inline-block mb-2 text-base font-medium">Upload File</label>
                            
                            @csrf
                                <input type="hidden" name="guid" id="upload-parent-guid">
                                
                                <input type="file" name="file" id="file-input" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            @error('file')
                            <span class=" text-sm text-red-400">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                <button type="reset" data-modal-close="upload-file-modal" id="cancel-upload-file" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                <button type="submit" id="submit-upload-file" class="flex items-center text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">
                    <div id="loading-upload-file" class="hidden">
                        <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    Upload
                </button>
            </div>
            </form>
        </div>
    </div>

    <!-- Create Folder -->
    <div id="create-folder-modal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <form id="form-create-folder" method="post" action="{{ route('folders-add-data') }}" data-action-form-class="add-folder">
            @csrf
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                    <h5>Create New Folder</h5>
                    <button type="button" data-modal-close="create-folder-modal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500">
                        <i data-lucide="x" class="size-5"></i>
                    </button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                    <div class="grid grid-cols-1 gap-5">
                        <div>
                            <label for="folder-name-input" class="inline-block mb-2 text-base font-medium">Folder Name <span class="text-red-400 ">*</span></label>
                            <input id='folder-parent-id' name="parent_id" type="hidden" value="{{ old('parent_id') }}"/>

                            <input  
                             id="folder-created-by" name="created_by" type="hidden" value="{{ old('created_by') }}"/>
                            <input  
                             id="folder-name-input"  name="name" class="form-input border-slate-200 placeholder:pl-3 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" autocomplete="off" placeholder="Enter folder name" value="{{ old('name') }}" type="text" >
                             @error('name')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="folder-icon-select" class="inline-block mb-2 text-base font-medium">Folder Icon </label>
                            
                            <select value="{{ old('icon') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" 
                            onreset="set choice to folder
                            
                            "
                                id="choices-folder-icon-edit">
                            </select>
                            
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                    <button type="button" data-modal-close="create-folder-modal" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 ...">Cancel</button>
                    <button type="submit" id="submit-create-folder" class="flex items-center text-white btn bg-custom-500 border-custom-500 ...">
                        <div id="loading-create-folder" class="hidden mr-2">
                            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        Create Folder
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div id="filterModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 class="text-16">Filtering Data</h5>
                    <button data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="">
                            <div>
                                <label for="type_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                                <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                    <option value="">- No selected -</option>
                                    
                                    <option value="files">Files</option>
                                    <option value="folder">Folder</option>
                                    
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

    
    <!-- File Viewer Modal -->
    <div id="file-viewer-modal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="card">
            <div class="card-body">
                <header class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-zink-600">
                    <h2 id="file-viewer-title" class="text-xl font-bold text-gray-800 dark:text-gray-200 truncate-name">File Viewer</h2>
                    <button id="close-file-viewer" class="text-gray-400 hover:text-red-500 transition rounded-full p-1" data-modal-close="file-viewer-modal">
                        <i data-lucide="x" class="h-6 w-6"></i>
                    </button>
                </header>
                <div id="file-viewer-body" class="flex-grow max-h-[600px] min-h-[400px] mt-10 p-2 justify-center overflow-auto"></div>
            </div>
        </div>
    </div>

    <!-- Remove Confirmation Modal -->
    <div id="remove-confirmation-modal" class="hidden fixed inset-0 bg-black bg-opacity-60 items-center justify-center z-[1000] p-4">
        <div class="bg-white dark:bg-zink-700 rounded-lg p-6 shadow-2xl w-full max-w-md transform transition-all scale-95 opacity-0" id="remove-confirmation-modal-content">
            <div class="text-center">
                <i data-lucide="alert-triangle" class="h-12 w-12 mx-auto text-red-500"></i>
                <h3 class="mt-4 text-lg font-semibold text-gray-800 dark:text-gray-200">Are you sure?</h3>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    Do you really want to remove "<span id="item-to-remove-name" class="font-bold"></span>"? This action cannot be undone.
                </p>
            </div>
            <div class="mt-6 flex justify-center space-x-4">
                <button id="cancel-remove-btn" class="bg-gray-200 dark:bg-zink-600 text-gray-800 dark:text-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-zink-500 transition">
                    Cancel
                </button>
                <button id="confirm-remove-btn" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition flex items-center">
                    <span>Remove</span>
                </button>
            </div>
        </div>
    </div>

    <div id="edit-modal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
        <form id="form-edit-item" method="post">
            @csrf
            @method('PUT')
            <input type="hidden" name="guid" id="edit-item-guid">
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 id="edit-modal-title">Edit Item</h5>
                    <button type="button" data-modal-close="edit-modal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="p-4 space-y-5">
                    <div>
                        <label for="edit-item-name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400">*</span></label>
                        <input id="edit-item-name" name="name" class="form-input" placeholder="Enter name" value="{{ old('name') }}" type="text">
                        @error('name')<span class="text-sm text-red-400">{{ $message }}</span>@enderror
                    </div>
                    <div id="edit-icon-section" class="hidden">
                        <label for="choices-folder-icon-edit" class="inline-block mb-2 text-base font-medium">Folder Icon</label>
                        <select class="form-input" name="icon" id="choices-folder-icon-edit"></select>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                    <button type="button" data-modal-close="edit-modal" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600">Cancel</button>
                    <button type="submit" class="text-white btn bg-custom-500 border-custom-500">Save Changes</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Move Item Modal  -->
    <div id="move-item-modal" class="hidden fixed inset-0 bg-black bg-opacity-60  items-center justify-center z-[1000] p-4">
        <div class="bg-white dark:bg-zink-700 rounded-lg p-6 shadow-2xl w-full max-w-lg transform transition-all scale-95 opacity-0" id="move-item-modal-content">
            <h2 id="move-modal-title" class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-200">Move Item</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-4">Move "<span id="item-to-move-name-modal" class="font-semibold"></span>" to:</p>

            <div class="flex items-center justify-between mb-2 p-2 bg-gray-50 dark:bg-zink-600/50 rounded-t-lg border-b dark:border-zink-600">
                <nav id="move-modal-breadcrumbs" class="text-gray-600 dark:text-gray-300 text-sm flex-grow"></nav>
            </div>

            <div class="border border-gray-300 dark:border-zink-600 rounded-b-lg overflow-hidden mb-4 min-h-[200px] max-h-[300px] overflow-y-auto">
                <div id="move-modal-content-area" class="p-2">
                    <div id="move-modal-loading" class="text-center py-10">
                        <i data-lucide="loader-2" class="animate-spin h-8 w-8 text-blue-500 mx-auto"></i>
                    </div>
                    <ul id="move-modal-folder-list" class="space-y-1"></ul>
                    <div id="move-modal-empty-state" class="text-center py-10 hidden">
                        <i data-lucide="folder-search" class="h-12 w-12 mx-auto text-gray-300 dark:text-zink-500"></i>
                        <p class="mt-2 text-sm text-gray-500">No subfolders here.</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end items-center">
            
                <div class="flex space-x-3">
                    <button type="button" id="cancel-move-btn" class="bg-gray-200 dark:bg-zink-600 text-gray-800 dark:text-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-zink-500 transition">Cancel</button>
                    <button type="button" id="confirm-move-btn" class="bg-custom-600 text-white px-4 py-2 rounded-lg hover:bg-custom-700 transition">Move Here</button>
                </div>
            </div>
        </div>
    </div>

@push('page-js')
<script src="https://unpkg.com/lucide@latest"></script>
<script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="{{ asset('./assets/js/contents/index.js') }}"></script>
<script>
    $(document).ready(function (){
    
        const ROUTES = {
            getContents: "{{ route('document-datatable-data', ['guid' => ':guid']) }}",
            createFolder: "{{ route('folders-add-data') }}",
            linkFileToFolder: "{    { route('folders-attach-file', ['guid' => ':guid']) }}",
            
            deleteFolder : "{{ route('folders-delete-data', ['guid' => ':id']) }}",
            deleteFile: "{{ route('files-delete-data', ['file' => ':id']) }}",
            updateFolder : "{{ route('folders-edit-data', ['guid' => ':id']) }}",
            updateFile : "{{ route('files-edit-data', ['file' => ':id']) }}",
            updateFolderIcon : "{{ route('folders-edit-icon-data', ['guid' => ':id']) }}",
            moveItem: "{{ route('folders-move') }}"
        };
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const PDFJS_VIEWER_URL = '{{ asset('assets/libs/pdfjs/web/viewer.html') }}'; // Make sure this path is correct

        // STATE
        let currentFolderId = null;
        
        let isCreatingFolder = false;
        let isRenaming = false;
        let itemToMove = null;
        let moveModalCurrentFolderId = null;
        let moveModalPath = [];

        var access = <?php echo json_encode(session('permission_access')); ?>;
        var failedDataCreateFolder = <?php echo json_encode(session('data_failed_create_folder')); ?>;
        var failedDataUploadFile = <?php echo json_encode(session('data_failed_upload_file')); ?>;

        var failedEditFolder = <?php echo json_encode(session('data_failed_edit_folder')); ?>;

        var failedEditFile = <?php echo json_encode(session('data_failed_edit_file')); ?>;
        
        
        initialDataTable(true);
        failedInsert();
        const urlParams = new URLSearchParams(window.location.search);

        if(urlParams.has("add-folder")){
            openCreateFolderModal();
        }

        if(urlParams.has("add-file")){
            openUploadFileModal();
        }

        $('#basic_tables').on('click', '.link-file-viewer', function() {
            const dataset = $(this).data(); 
            openFileViewer(dataset);      
        });

        // Upload File Form and Modal

        $(document).on('submit', '[data-action-form-class]', function(e) {
            e.preventDefault();
        
            const type = $(this).data('action-form-class');
            let loadingSpinner, submitBtn;
            switch(type) {
                
                case 'add-folder':
                    if (access.document.is_create) {
                        loadingSpinner = $('#loading-create-folder');
                        submitBtn = $('#submit-create-folder');
                    } else {
                        showToast('error', 'You do not have permission to create folders.');
                    }
                    break;
                case 'add-file':
                    if (access.document.is_create) {
                        loadingSpinner = $('#loading-upload-file');
                        submitBtn = $('#submit-upload-file');
                    } else {
                        showToast('error', 'You do not have permission to upload files.');
                    }
                    break;
                default:
                    console.warn('Unknown form action class:', type);
            }
            if(loadingSpinner){
                loadingSpinner.removeClass('hidden');
            }
            if(submitBtn){
                submitBtn.prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');
            }
        });

        function failedInsert(){
            if(failedDataCreateFolder){
                $('#folder-name-input').val(failedDataCreateFolder['folder-name-input']);
                openCreateFolderModal();
            }

            if(failedDataUploadFile){
                $('#file-input').val(failedDataUploadFile['file-input']);
                openUploadFileModal();
            }
        }


        // Create Folder Modal
        // DOM ELEMENTS 
        const app = document.getElementById('document-viewer-app');
        if (!app) return;

        
        const loadingSpinner = document.getElementById('loading');

        //Delete Confirmation
        const removeModal = document.getElementById('remove-confirmation-modal');
        const removeModalContent = document.getElementById('remove-confirmation-modal-content');
        const cancelRemoveBtn = document.getElementById('cancel-remove-btn');
        const confirmRemoveBtn= document.getElementById('confirm-remove-btn');
        const itemNameSpan = document.getElementById('item-to-remove-name');

        // Change Icon elements
        const iconSelect = document.getElementById('icon-select');
        const confirmIconChangeBtn = document.getElementById('confirm-icon-change');
        const cancelIconChangeBtn = document.getElementById('cancel-icon-change')
        const changeIconModal = document.getElementById('change-icon-modal');
        const changeIconModalContent = document.getElementById('change-icon-modal-content');
        
        // Moving Items
        const moveItemModal = document.getElementById('move-item-modal');
        const moveItemModalContent = document.getElementById('move-item-modal-content');
        const moveModalTitle = document.getElementById('move-modal-title');
        const itemToMoveNameModal = document.getElementById('item-to-move-name-modal');
        const moveModalBreadcrumbs = document.getElementById('move-modal-breadcrumbs');
        const moveModalCreateFolderBtn = document.getElementById('move-modal-create-folder-btn');
        const moveModalLoading = document.getElementById('move-modal-loading');
        const moveModalFolderList = document.getElementById('move-modal-folder-list');
        const moveModalEmptyState = document.getElementById('move-modal-empty-state');
        const cancelMoveBtn = document.getElementById('cancel-move-btn');
        const confirmMoveBtn = document.getElementById('confirm-move-btn');

        //#endregion

        //#region Utils

        // Functions

        function escapeHtml(str) {
            if (!str) return '';
            return str.toString().replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[m]);
        };

        function truncateText(text, maxLength = 30) {
            if (!text) return '';
            if (text.length <= maxLength) return text;
            return text.slice(0, maxLength - 3) + '...';
        }
        
        function formatBytes(bytes, decimals = 2){
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }

        function formatDate(dateString)  { 
            if (!dateString) return '—';
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }        

        function getIconForFile(extension) {
            const ext = extension?.toLowerCase();
            const iconMap = {
                // Images
                'png': 'image', 'jpg': 'image', 'jpeg': 'image', 'gif': 'image', 'webp': 'image', 'svg': 'image',
                // Documents
                'pdf': 'file-text', 'doc': 'file-text', 'docx': 'file-text', 'txt': 'file-text',
                // Spreadsheets
                'xls': 'sheet', 'xlsx': 'sheet', 'csv': 'sheet',
                // Presentations
                'ppt': 'presentation', 'pptx': 'presentation',
                // Archives
                'zip': 'file-archive', 'rar': 'file-archive', '7z': 'file-archive',
                // Code
                'html': 'code-2', 'css': 'code-2', 'js': 'code-2', 'php': 'code-2', 'json': 'braces',
                // t
                'default': 'file'
            };
            return iconMap[ext] || iconMap['default'];
        };

        function openFileViewer(dataset) {
            const { id, url, name, extension } = dataset;
            const fileViewerBody = $('#file-viewer-body');
            const fileViewerTitle = $('#file-viewer-title');

            fileViewerBody.empty().removeClass('flex items-center');
            fileViewerTitle.text(`${truncateText(escapeHtml(name.replace(/%20/g, ' ')), 50)}`);
            if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(extension)) {
                fileViewerBody.html(`<img src="${url}" alt="${escapeHtml(name)}" class="max-w-full max-h-full object-contain">`);
                fileViewerBody.addClass('flex items-center');

            } else if (extension === 'pdf') {
                const iframe = document.createElement('iframe');
                iframe.src = `${PDFJS_VIEWER_URL}?file=${encodeURIComponent(url)}`;
                iframe.className = 'w-full h-[600px] border-0';
                fileViewerBody.append(iframe);

            } else {
                // Fallback for unsupported preview types
                fileViewerBody.html(`
                    <div class="text-center">
                        <i data-lucide="file-question" class="h-24 w-24 mx-auto text-gray-400"></i>
                        <h3 class="mt-4 text-lg font-medium text-gray-600 dark:text-gray-300">Preview not available</h3>
                        <p class="mt-1 text-sm text-gray-500">You can download the file to view it.</p>
                        <a href="${url}" target="_blank" download class="mt-6 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                        <i data-lucide="download" class="h-5 w-5 mr-2"></i> Download
                        </a>
                    </div>`);
                lucide.createIcons();
            }
            toggleElementState('file-viewer-modal', true, 0);
        }

        //#endregion

        //#region POST

        async function performMove() {
            if (!itemToMove) return;

            // Check if we are trying to move to the same location
            if (itemToMove.parent_id === moveModalCurrentFolderId) {
                showToast('error', "Item is already in this location.")
                return;
            }

            confirmMoveBtn.disabled = true;
            confirmMoveBtn.innerHTML = `<i data-lucide="loader-2" class="animate-spin h-5 w-5"></i>`;
            lucide.createIcons();

            try {
                const response = await fetch(ROUTES.moveItem, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        item_id: itemToMove.id,
                        item_type: itemToMove.type,
                        destination_folder_id: moveModalCurrentFolderId
                    })
                });
                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Failed to move item.');
                }
                toggleModal(moveItemModal, moveItemModalContent, false);
                // Refresh main view
                $('#basic_tables').DataTable().ajax.reload()
                showToast('success', 'Item moved successfully!');
            } catch (error) {
                console.error('Move failed:', error);
                showToast('error', `Error: ${error.message}`);
            } finally {
                confirmMoveBtn.disabled = false;
                confirmMoveBtn.textContent = 'Move Here';
            }
        }

        function initialize() {
            const initialData = @json($initialData);
            if (initialData && initialData.current_folder) {
                currentFolderId = initialData.current_folder.id;
            }
            lucide.createIcons();
        }



        // Functions
        function initialDataTable(isFilter) {

            
            let url = currentFolderId 
                ? "{{ route('document-datatable-data', ['guid' => ':guid']) }}".replace(':guid', currentFolderId)
                : "{{ route('document-datatable-data') }}";

            let listFilter = ["type_filter"];

            const columns = [                
                {
                    data: 'display_name', name: 'display_name',
                    render: function(data, type, row) {
                        const icon = row.type === 'folder' ? (row.icon || 'folder') : getIconForFile(row.extension);
                        const iconColor = row.type === 'folder' ? 'text-custom-500' : 'text-slate-500';
                        const nameElement = `<span class="truncate-name">${escapeHtml(data)}</span>`;

                        let linkElement;

                        if (row.type === 'folder') {
                            const href = `{{ route('document-folder-view-data', ['guid' => ':guid']) }}`.replace(':guid', row.id);
                            linkElement = `<a href="${href}" class="flex items-center gap-2 hover:text-custom-500">${nameElement}</a>`;
                        } else {                            
                            linkElement = `<button type="button" class="flex items-center gap-2 hover:text-custom-500 link-file-viewer" 
                                data-id="${row.id}"
                                data-url="${row.url}"
                                data-name="${row.display_name}"
                                data-extension="${row.extension}">
                                ${nameElement}
                            </button>`;
                        }
                        
                        return `<div class="flex items-center gap-2"><i data-lucide="${icon}" class="size-4 shrink-0 ${iconColor}"></i>${linkElement}</div>`;
                    }
                },
                { data: 'owner', name: 'owner' },
                { data: 'updated_at', name: 'updated_at', render: data => formatDate(data) },
                { data: 'size', name: 'size', render: (data, type, row) => row.type === 'file' ? formatBytes(data) : '—' },
                {
                data: 'action', name: 'action', orderable: false, searchable: false, className: "text-right",
                    render: function(data, type, row) {
                        let html = "";
                        html += `
                        <div class="flex justify-center items-center">
                            <div class="relative dropdown">
                                <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-lucide="more-horizontal" class="size-3"></i>
                                </button>
                                <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;
                        if (access.document.is_update) {
                            html += `<li><a href="#" class="edit-data flex items-center  px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-guid="${row.guid}" data-type="${row.type}" data-name="${row.display_name}"><i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit</a></li>`;
                        }
                        if (access.document.is_delete) {
                            html += `<li><a href="#" class="delete-data flex items-center block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-guid="${row.guid}" data-name="${row.display_name}"><i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete</a></li>`;
                        }

                        if(access.document.is_read){
                            html += `<li><a href="#" class="read-data flex items-center px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500" data-guid="${row.guid}" data-name="${row.display_name}"><i data-lucide="download" class="inline-block size-3 mr-1"></i> Download</a></li>`;
                        }
                        html += `</div>`;
                        return html;
                    }
                }

                
            ];
            
            // Define the buttons using the pattern from your Office page
            let buttons = access.document.is_create ? [ 
            {
                text: '<i data-lucide="folder-plus" class="inline-block size-3 mr-1"></i><span>New Folder</span>',
                className: "mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10",
                action: function() { 
                    openCreateFolderModal();
                }
            }, {
                text: '<i data-lucide="upload" class="inline-block size-3 mr-1"></i><span>Upload File</span>',
                className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                action: function() { 
                    openUploadFileModal();
                }
            },
            ] : [];

            filterButton = {
                text : '<i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span>',
                className : "transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300",
                action: function() {
                    openModalFilter();  
                }
            }

            access.document.is_read && buttons.push(filterButton);

            loadDataTableWithButton({
                tableId: '#basic_tables',
                ajaxUrl: url,
                columns: columns,
                button: buttons,
                guid : null,
                isFilter : isFilter,
                filters : listFilter,
            });

            
        }


        function openModalFilter(){
            renderChoices('type_filter', 'Select Type', true, $('#type_filter').val());
            toggleElementState('filter-modal', true, 0);
        }


        function openCreateFolderModal() {
            const form = document.getElementById('form-create-folder');
            form.reset();
            const iconSelectElement = document.getElementById('choices-folder-icon-edit');
            $('#folder-parent-id').val(currentFolderId);
            $('#folder-created-by').val({{ auth()->user()->id }});

            if (iconSelectElement) {
                renderChoicesDefault(iconSelectElement);
                
                // Set a default icon
                if (iconSelectElement.choicesInstance) {
                    iconSelectElement.choicesInstance.setChoiceByValue('folder');
                }

                setTimeout(() => {
                    const iconsInChoice = iconSelectElement.closest('.choices').querySelectorAll('[data-lucide]');
                    lucide.createIcons({
                        nodes: iconsInChoice
                    });
                }, 10); 
            }

            toggleElementState('create-folder-modal', true, 0);
        }

        function openEditModal(dataset) {
            const { guid, name, type, icon } = dataset;
            const form = $('#form-edit-item');
            form[0].reset();
            
            // Set form action and fields
            const actionUrl = type === 'folder' ? ROUTES.updateFolder.replace(':id', guid) : ROUTES.updateFile.replace(':id', guid);
            form.attr('action', actionUrl);
            $('#edit-item-guid').val(guid);
            $('#edit-item-name').val(unescape(name));
            $('#edit-modal-title').text(`Edit ${type.charAt(0).toUpperCase() + type.slice(1)}`);

            // Show/hide icon selector
            if (type === 'folder') {
                $('#edit-icon-section').show();
                renderChoicesDefault($('#choices-folder-icon-edit')[0], icon || 'folder');
            } else {
                $('#edit-icon-section').hide();
            }
            toggleElementState('edit-modal', true);
        }
        
        function openDeleteModal(dataset) {
            const { guid, name, type } = dataset;
            const form = $('#form-delete-item');
            const actionUrl = type === 'folder' ? ROUTES.deleteFolder.replace(':id', guid) : ROUTES.deleteFile.replace(':id', guid);
            form.attr('action', actionUrl);
            $('#delete-item-name').text(unescape(name));
            toggleElementState('delete-modal', true);
        }

        function openUploadFileModal() {
            const form = document.getElementById('form-upload-file');
            form.reset();
            $('#upload-parent-guid').val(currentFolderId);

            document.getElementById('loading-upload-file').classList.add('hidden');
            toggleElementState('upload-file-modal', true, 0);
        }


        //#region PUT
        async function updateItemName(id, type, newName) {
            let url = '';
            if (type === 'folder') {
                url = ROUTES.updateFolder.replace(':id', id);
            } else if (type === 'file') {
                url = ROUTES.updateFile.replace(':id', id);
            } else {
                return; // Should not happen
            }

            try {
                const response = await fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ name: newName })
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Failed to rename the item.');
                }
                

                showToast('success', `Successfully rename to ${newName}`)
                $('#basic_tables').DataTable().ajax.reload()

            } catch (error) {
                console.error('Rename failed:', error);
                showToast('error', `Error: ${error.message}`);
                
            } finally {
                isRenaming = false;
            }
        }

        async function updateFolderIcon(folderId,  newIcon){
            
            try{
                const url = ROUTES.updateFolderIcon.replace(':id', folderId);
                const response = await fetch(url, {
                    method : 'PUT',
                    headers : {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({icon : newIcon})
                    
                });
                
                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Failed to rename the item.');
                }
                
                showToast('success', `Successfully Change icon to ${newIcon}`)
                $('#basic_tables').DataTable().ajax.reload()

            }catch(error){
                console.error('Rename failed:', error);
                showToast('error', `Error: ${error.message}`);
            }finally {
                toggleModal(changeIconModal, changeIconModalContent, false); // Close the modal
            }

        }

        //#endregion

        //#region DELETE
        async function deleteItem() {
            const id = confirmRemoveBtn.dataset.id;
            const type = confirmRemoveBtn.dataset.type;

            let url = '';
            if (type === 'folder') {
                url = ROUTES.deleteFolder.replace(':id', id);
            } else if (type === 'file') {
                url = ROUTES.deleteFile.replace(':id', id);
            } else {
                console.error('Unknown item type for deletion');
                return;
            }

            try {
                
                const response = await fetch(url, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
                });
                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Failed to delete the item.');
                }
                toggleModal(removeModal, removeModalContent, false);
                // alert('Item removed successfully.'); 
                showToast('success', 'Item removed successfully');
                $('#basic_tables').DataTable().ajax.reload()// Refresh the list
            } catch (error) {
                console.error('Deletion failed:', error);
                showToast('error', `Error: ${error.message}`);
            }
        }

        //#endregion

        //#region UI Methods

        // Handle Rendering the List of Items in the current Folder ID
        
        async function openMoveModal(item) {
            itemToMove = item;
            itemToMoveNameModal.textContent = item.name;
            moveModalTitle.textContent = `Move ${item.type === 'folder' ? 'Folder' : 'File'}`;
            
            // Start navigation at the item's current parent folder
            moveModalCurrentFolderId = item.parent_id || null;
            toggleModal(moveItemModal, moveItemModalContent, true);
            await navigateMoveModal(moveModalCurrentFolderId);
        }

        async function navigateMoveModal(folderId) {
            moveModalCurrentFolderId = folderId;
            moveModalLoading.style.display = 'block';
            moveModalFolderList.innerHTML = '';
            moveModalEmptyState.style.display = 'none';

            let url = ROUTES.getContents;
            url = folderId ? url.replace(':guid', folderId) : url.replace('/:guid', '');

            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error('Failed to fetch folder contents.');
                const data = await response.json();
                
                moveModalPath = data.breadcrumbs || [];
                renderMoveModalUI(data.folders);
            } catch (error) {
                console.error("Move modal navigation error:", error);
                moveModalFolderList.innerHTML = `<li class="p-4 text-center text-red-500">Could not load folders.</li>`;
            } finally {
                moveModalLoading.style.display = 'none';
            }
        }

        function renderMoveModalUI(folders) {
            moveModalFolderList.innerHTML = '';
            
            // Render Breadcrumbs
            moveModalBreadcrumbs.innerHTML = '';
            const rootLink = document.createElement('a');
            rootLink.href = '#';
            rootLink.textContent = 'My Drive';
            rootLink.className = 'hover:text-blue-500';
            rootLink.addEventListener('click', (e) => { e.preventDefault(); navigateMoveModal(null); });
            moveModalBreadcrumbs.appendChild(rootLink);

            moveModalPath.forEach(crumb => {
                moveModalBreadcrumbs.insertAdjacentHTML('beforeend', ' <span class="mx-2 text-gray-400">/</span> ');
                const crumbLink = document.createElement('a');
                crumbLink.href = '#';
                crumbLink.textContent = crumb.name;
                crumbLink.className = 'hover:text-blue-500';
                crumbLink.addEventListener('click', (e) => { e.preventDefault(); navigateMoveModal(crumb.id); });
                moveModalBreadcrumbs.appendChild(crumbLink);
            });

            // Render Folder List
            if (folders.length === 0) {
                moveModalEmptyState.style.display = 'block';
            } else {
                folders.forEach(folder => {
                    const li = document.createElement('li');
                    const isSelf = itemToMove.type === 'folder' && itemToMove.id === folder.id;

                    li.className = `flex items-center justify-between p-2 rounded-md hover:bg-gray-100 dark:hover:bg-zink-600 ${isSelf ? 'opacity-50' : 'cursor-pointer'}`;
                    
                    li.innerHTML = `
                        <div class="flex gap-3 items-center truncate">
                            <i data-lucide="${folder.icon || 'folder'}" class="h-5 w-5  text-blue-500 flex-shrink-0"></i>
                            <span class="truncate">${escapeHtml(folder.name)}</span>
                        </div>
                        <button class="text-gray-500 hover:text-blue-600 p-1 rounded-full ${isSelf ? 'hidden' : ''}" data-folder-id="${folder.id}">
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </button>
                    `;
                    
                    if (!isSelf) {
                        // Add click listener to the whole list item to navigate
                        li.addEventListener('click', (e) => {
                            // If the right-arrow button was clicked, navigate. Otherwise, do nothing.
                            if (e.target.closest('button')) {
                                navigateMoveModal(folder.id);
                            }
                        });
                    }
                    moveModalFolderList.appendChild(li);
                });
            }
            lucide.createIcons();
        }

        function showRemoveConfirmation(item) {
            console.log(item);
            itemNameSpan.textContent = item.name;
            confirmRemoveBtn.dataset.id = item.id;
            confirmRemoveBtn.dataset.type = item.type;
            toggleModal(removeModal, removeModalContent, true);
            lucide.createIcons();
        }


       
        // Change Icon
        function renderIconGrid(filter = '') {
            iconGrid.innerHTML = '';
            const filteredIcons = allLucideIcons.filter(icon => icon.includes(filter.toLowerCase()));

            filteredIcons.forEach(iconName => {
                const iconItem = document.createElement('div');
                iconItem.className = 'icon-item';
                iconItem.dataset.icon = iconName;
                iconItem.innerHTML = `<i data-lucide="${iconName}"></i><span>${iconName}</span>`;

                if (selectedIcon === iconName) {
                    iconItem.classList.add('selected');
                }

                iconItem.addEventListener('click', () => {
                    // Deselect previous
                    const prevSelected = iconGrid.querySelector('.icon-item.selected');
                    if (prevSelected) {
                        prevSelected.classList.remove('selected');
                    }
                    // Select current
                    iconItem.classList.add('selected');
                    selectedIcon = iconName;
                    confirmIconChangeBtn.disabled = false;
                });
                iconGrid.appendChild(iconItem);
            });
            lucide.createIcons();
        }

        function renderChoicesDefault(elementChoices) {
            Object.keys(lucide.icons).forEach(item => {
                if (!elementChoices.querySelector(`option[value="${item.toLowerCase()}"]`)) {
                    const iconName = item.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase();
                    const option = new Option(iconName, iconName, false, false);
                    option.setAttribute('data-value', iconName);
                    elementChoices.append(option);
                }
            });

            if (elementChoices.choicesInstance) {
                elementChoices.choicesInstance.destroy();
            }

            const choices = new Choices(elementChoices, {
                searchEnabled: true,
                callbackOnCreateTemplates: function(template) {
                    return {
                        item: (classNames, data) => {
                            return template(`
                                <div class="${classNames.item} ${data.highlighted ? classNames.highlightedState : classNames.itemSelectable}" data-item data-id="${data.id}" data-value="${data.value}" ${data.active ? 'aria-selected="true"' : ''} ${data.disabled ? 'aria-disabled="true"' : ''}>
                                    <div class="flex items-center">
                                        <i data-lucide="${data.value}" class="stroke-2 text-xs w-4 h-4 text-gray-400 mr-2"></i>
                                        <span>${data.label}</span>
                                    </div>
                                </div>
                            `);
                        },
                        choice: (classNames, data) => {
                            return template(`
                                <div class="${classNames.item} ${classNames.itemChoice} ${data.disabled ? classNames.itemDisabled : classNames.itemSelectable}" data-choice data-id="${data.id}" data-value="${data.value}">
                                    <div class="flex items-center">
                                        <i data-lucide="${data.value}" class="pl-2 stroke-2 text-gray-400 mr-2"></i>
                                        <span>${data.label}</span>
                                    </div>
                                </div>
                            `);
                        },
                    };
                },
            });

            // This is important for re-initialization
            elementChoices.choicesInstance = choices;

            elementChoices.addEventListener('change', function() {
                setTimeout(() => {
                    const iconsInChoices = elementChoices.closest('.choices').querySelectorAll('[data-lucide]');
                    lucide.createIcons({
                        nodes: iconsInChoices
                    });
                }, 0);
            });
        }
        function openChangeIconModal(folder) {
            folderToChangeIcon = folder;

            // Initialize Choices.js dropdown
            renderChoicesDefault(iconSelect);

            // Set the current folder's icon as selected in the dropdown
            if (folder.icon && iconSelect.choicesInstance) {
                iconSelect.choicesInstance.setChoiceByValue(folder.icon);
                confirmIconChangeBtn.disabled = false; // Enable button if an icon is already selected
            } else {
                confirmIconChangeBtn.disabled = true; // Disable if no icon or no valid selection
            }

            // toggleModal(changeIconModal, changeIconModalContent, true);
        }


        // Renaming
        function cancelRename(cell, originalContent) {
            if (!isRenaming) return; // Prevent multiple cancellations
            cell.innerHTML = originalContent;
            isRenaming = false;
        }

        //Delete Confirmation
        // cancelRemoveBtn.addEventListener('click', () => toggleModal(removeModal, removeModalContent, false));
        confirmRemoveBtn.addEventListener('click', deleteItem); 


        //Change Icon Confirmation
        confirmIconChangeBtn.addEventListener('click', () => {
            if (folderToChangeIcon && iconSelect.choicesInstance) {
                const selectedIconValue = iconSelect.choicesInstance.getValue(true);
                if (selectedIconValue) {
                    // This is the function that actually sends the update to the backend
                    updateFolderIcon(folderToChangeIcon.id, selectedIconValue);
                } else {
                    showToast('error', 'Please select an icon.');
                }
            }
        });
        // cancelIconChangeBtn.addEventListener('click', () => toggleModal(changeIconModal, changeIconModalContent, false));
        

        // File Viewer close button
        // closeFileViewerBtn.addEventListener('click', () => toggleModal(fileViewerModal, fileViewerModalContent, false));

        

        //Move Button
         cancelMoveBtn.addEventListener('click', () => {
            // toggleModal(moveItemModal, moveItemModalContent, false);
            itemToMove = null;
            selectedDestinationFolderId = null;
        });

        confirmMoveBtn.addEventListener('click', performMove);
        moveItemModal.addEventListener('click', (e) => {
            if (e.target === moveItemModal) {
                // toggleModal(moveItemModal, moveItemModalContent, false);
                itemToMove = null;
                selectedDestinationFolderId = null;
            }
        });

        //#endregion
    
        
    })

</script>
@endpush
</x-app-layout>
