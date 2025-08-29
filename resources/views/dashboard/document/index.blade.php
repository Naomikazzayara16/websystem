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

        table.dataTable thead th.sorting::before,
        table.dataTable thead th.sorting::after {
            display: none !important;
        }

        table.dataTable .dataTableScrollBody{
            overflow-y: visible;
            overflow: hidden;
        }
        
        table.dataTable td:first-child {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .folder-tree-container {
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .sidebar-item:hover, .sidebar-item a:hover {
            background-color: #f3f4f6; /* light gray */
            text-decoration: none;
        }
        .dark .sidebar-item:hover, .dark .sidebar-item a:hover {
            background-color: #374151; /* dark gray */
        }

        .sidebar-item.active {
            background-color: #eef2ff; /* light indigo */
            color: #4f46e5; /* indigo */
            font-weight: 600;
        }
        .dark .sidebar-item.active {
            background-color: #3730a3; /* dark indigo */
            color: #e0e7ff;
        }

        .sidebar-item .folder-name {
            flex-grow: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .accordion-toggle.open {
            transform: rotate(90deg) translateY(-2px) translateX(-4px);
        }
        .accordion-toggle {
            transition: transform 0.2s ease-in-out;
            
        }

        .dataTables_scrollBody{
            overflow: visible !important; 
        }

        .truncate-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
    @endpush

    {{-- Main Content Div --}}
    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-3 2xl:col-span-2 shrink-0 card">
            <div class="card-body flex-1 overflow-auto">
                
                <!-- Tags Section -->
                <div>
                    <div class="text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">
                        <span data-key="t-menu">Pinned</span>
                    </div>
                    <ul>
                        @if(!empty($initialData['pinned_folders']))
                            @foreach($initialData['pinned_folders'] as $folder)
                                <li>
                                    <a href="{{ route('document-folder-view-data', ['guid' => $folder['id']]) }}" class="relative flex-grow flex items-center ltr:pl-1 rtl:pr-3 py-2.5 text-vertical-menu-item-font-size font-normal  hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover text-slate-500 truncate">
                                        <i data-lucide="{{ $folder['icon'] ?? 'folder' }}" class="size-4 mr-2"></i>
                                        <span class="folder-name flex-grow truncate">{{ $folder['name'] }}</span>
                                        <div class="relative z-10 shrink-0 p-2 rtl:ml-1 rounded-md">
                                            <i data-lucide="pin" class="size-4 ml-2 text-gray-400"></i>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        @endif
                        
                    </ul>
                </div>
                
                <!-- Structure Section -->
                <div class="mt-6">
                    <h6 class="text-vertical-menu-item group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern uppercase font-medium text-[11px] cursor-default tracking-wider inline-block group-data-[sidebar-size=md]:block group-data-[sidebar-size=md]:underline group-data-[sidebar-size=md]:text-center group-data-[sidebar=dark]:dark:text-zink-200">Structure</h6>
                    <ul id="folder-tree" class="folder-tree-container overflow-hidden">
            
                    </ul>
                </div>
                
            </div>
        </div>
        
        <div class="col-span-12 lg:col-span-10">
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

            
                    <!-- Files and Folders List View -->
                    <div id="warpper-scrollbar" class="overflow-x-auto"></div>
                        <table id="basic_tables" class="table-data display hover group">
                            <thead class="h-auto pt-1 pb-1">
                                <tr>
                                    <th style="width: 30%">NAME</th>
                                    <th style="width: 15%" class="text-center">OWNER</th>
                                    <th style="width: 15%">DATE CREATED</th>
                                    <th style="width: 15    %">DATE MODIFIED</th>
                                    <th style="width: 15%">FILE SIZE</th>
                                    <th style="width: 10%" class="text-center">ACTION</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                        </table>    
                    </div>
                
                </div>
            </div>
        </div>
    </div>


    <!-- MODALS SECTION  -->

    <!-- Upload File Modal -->
    <div id="upload-file-modal" modal-center class="fixed flex  flex-col  transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <form id="form-upload-file" method="post" enctype="multipart/form-data" action="{{ route('file-add-data') }}" data-action-form-class="add-file">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Upload File</h5>
                <button type="button" data-modal-close="upload-file-modal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="file-input" class="inline-block mb-2 text-base font-medium">Upload File</label>
                            
                            @csrf
                            <input type="hidden" name="guid" id="upload-parent-guid">
                            
                            <input type="file" name="file" id="file-input" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">

                            <span class="flex mt-2 mb-1 items-center justify-start text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG, PDF, XLSX, CSV, MP4</span>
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
                    <div id="loading-upload-file" class="hidden mr-2">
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
        <form id="form-create-folder" method="post" action="{{ route('folder-add-data') }}" data-action-form-class="add-folder">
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
                            
                            <select value="{{ old('icon') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" id="choices-folder-icon-create">
                            </select>
                            
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                    <button type="button" data-modal-close="create-folder-modal" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                    <button type="submit" id="submit-create-folder" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20.">
                        <div id="loading-create-folder" class="hidden mr-2">
                            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        Create
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div id="filter-modal" modal-center class="fixed flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Filter Data</h5>
                <button data-modal-close="filter-modal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>        
            <div class="grid grid-cols-1 gap-5 p-4">
                <div>
                    <label for="type_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                    <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                        <option value="">- No Selected -</option>
                        <option value="folder">Folder</option>
                        <option value="file">File</option>
                    </select>
                </div>
                <div>
                    <label for="created_by_filter" class="inline-block mb-2 text-base font-medium">Owner</label>
                    <select value="{{ old('created_by_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="created_by_filter" id="created_by_filter">
                        <option value="">- No Selected -</option>
                    
                        @foreach ($users as $user)
                            <option value="{{ $user->guid }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                <button type="button" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                <button type="button" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
            </div>
        </div>
    </div>
    
    <!-- File Viewer Modal -->
    <div id="file-viewer-modal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="card">
            <div class="card-body">
                <header class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-zink-600 ">
                    <h2 id="file-viewer-title" class="text-lg font-bold text-gray-800 dark:text-gray-200 truncate-name">File Viewer</h2>
                    <button id="close-file-viewer" class="text-gray-400 hover:text-red-500 transition rounded-full p-1" data-modal-close="file-viewer-modal">
                        <i data-lucide="x" class="h-6 w-6"></i>
                    </button>
                </header>
                <div id="file-viewer-body" class="flex-grow max-h-[600px] min-h-[400px] mt-10 p-2 justify-center overflow-auto"></div>
            </div>
        </div>
    </div>

    <!-- Folder and File Edit Modal -->
    <div id="edit-modal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
        <form id="form-edit-item" method="post" data-action-form-class="edit-item">
            @csrf
            @method('PUT')
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <input type="hidden" name="guid" id="edit-item-guid">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 id="edit-modal-title">Edit Item</h5>
                    <button type="reset" data-modal-close="edit-modal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="p-4">
                    <div>
                        <label for="edit-item-name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400">*</span></label>
                        <input id="edit-item-name" name="name" class="form-input" placeholder="Enter name" value="{{ old('name') }}" type="text">
                        <input type="hidden" id="edit-item-original-extension">
                        @error('name')<span id="edit-item-error" class="text-sm text-red-400">{{ $message }}</span>@enderror
                    </div>
                    <div id="edit-item-icon" class="hidden">
                        <label for="choices-folder-icon-edit" class="inline-block mb-2 text-base font-medium">Folder Icon</label>
                        <select class="form-input" name="icon" id="choices-folder-icon-edit"></select>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                    <button type="button" data-modal-close="edit-modal" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                    <button type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingUpdate" class="hidden">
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

    <!-- Move Item Modal -->
    <div id="move-item-modal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
        <form id="form-move-item" method="post" action="{{ route('document-move') }}" data-action-form-class="move-item">
            @csrf
            
            <input type="hidden" name="item_id" id="move-item-id">
            <input type="hidden" name="item_type" id="move-item-type">
            <input type="hidden" name="destination_folder_id" id="move-destination-folder-id">

            <div class="card w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full ">
                <div class="card-body">
                    <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                        <h5 id="move-modal-title" class="text-16">Move Item</h5>
                        <button type="button" data-modal-close="move-item-modal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500">
                            <i data-lucide="x" class="size-5"></i>
                        </button>
                    </div>

                    <div class="p-4 flex flex-col ">
                        <p class="text-slate-500 pb-2 dark:text-zink-200">Move "<span id="item-to-move-name-modal" class="font-semibold text-slate-800 dark:text-zink-50"></span>" to:</p>
                        
                        <div class="flex items-center p-2 rounded-t-md bg-slate-50 dark:bg-zink-700">
                            <button type="button" id="btn-move-back" class="p-1.5 rounded-md text-slate-500 hover:bg-slate-200 dark:text-zink-200 dark:hover:bg-zink-500 mr-2">
                                <i data-lucide="arrow-left" class="size-4"></i>
                            </button>
                            <nav id="move-modal-breadcrumbs" class="flex-grow text-sm text-slate-500 dark:text-zink-200"></nav>
                        </div>

                        <div class="border rounded-md border-slate-200 dark:border-zink-500 min-h-[250px] max-h-[250px] overflow-y-auto">
                            <div id="move-modal-content-area" class="p-2">
                                <div id="move-modal-loading" class="flex items-center justify-center py-10">
                                    <i data-lucide="loader-2" class="animate-spin size-8 text-custom-500"></i>
                                </div>
                                <ul id="move-modal-folder-list" class="space-y-1"></ul>
                                <div id="move-modal-empty-state" class="hidden py-10 text-center">
                                    <i data-lucide="folder-search" class="size-12 mx-auto text-slate-300 dark:text-zink-500"></i>
                                    <p class="mt-2 text-sm text-slate-500">No folders here</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                        <button type="button" data-modal-close="move-item-modal" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>
                        
                        <button type="submit" id="submit-move-btn" class="flex items-center text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">
                        <div id="loading-move-item" class="hidden">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>        
                        Move
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@push('page-js')
<script src="https://unpkg.com/lucide@latest"></script>
<script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('./assets/js/contents/index.js') }}"></script>
<script>
    $(document).ready(function (){
        

        // Variables
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const PDFJS_VIEWER_URL = '{{ asset('assets/libs/pdfjs/web/viewer.html') }}'; 
        
        let currentFolderId = null;
        let itemToMove = null;
        let moveModalCurrentFolderId = null;
        let moveModalBreadcrumbsStack = [];

        var access = <?php echo json_encode(session('permission_access')); ?>;
        
        // Failed Vairables
        var failedEditDocument = <?php echo json_encode(session('data_failed_edit_document'))?>;
        var failedDataCreateFolder = <?php echo json_encode(session('data_failed_create_folder')); ?>;
        var failedDataUploadFile = <?php echo json_encode(session('data_failed_upload_file')); ?>;
        var failedDataUploadFileExtension = <?php echo json_encode(session('data_failed_upload_file_extension'));?>
        
        const urlParams = new URLSearchParams(window.location.search);
        const CURRENT_URL = "{{ url()->current() }}";
        const breadcrumbs = @json($breadcrumbs ?? []);
        const breadcrumbIds = breadcrumbs.map(b => b.id);
        
        initialDataTable(true);
        loadAndRenderFolders($('#folder-tree'));
        failedInsert();
        failedEdit();
        
        if(urlParams.has("add-folder")){
            openCreateFolderModal();
        }

        if(urlParams.has("add-file")){
            openUploadFileModal();
        }
        
        customActionButtonDatatableClick('basic_tables', 'edit-data', 'edit');
        customActionButtonDatatableClick('basic_tables', 'delete-data', 'delete')
        customActionButtonDatatableClick('basic_tables', 'link-file-viewer', 'view');
        customActionButtonDatatableClick('basic_tables', 'move-data', 'move');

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
                case 'move-item':
                    if(access.document.is_update){
                        loadingSpinner = $('#loading-move-item');
                        submitBtn = $('#submit-move-item')
                    }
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

        // Filter Action
        $(document).on('click', '#apply-filter', function(e){
            toggleElementState('filter-modal', false, null);
            initialDataTable(true);
        })
        $(document).on('click', '#reset-filter', function(e){
            e.preventDefault();
            renderChoices('type_filter', 'Select Type', true, null);
            renderChoices('created_by_filter', 'Select Owner', true, null);
        })

        
        // Move Action
        $(document).on('click', '#btn-move-back', function(e){
            if (moveModalBreadcrumbsStack.length > 1) {

                const parentFolder = moveModalBreadcrumbsStack[moveModalBreadcrumbsStack.length - 2];
                loadFoldersForMoveModal(parentFolder.id);
            }
        })
                 
        $('#move-modal-folder-list').on('click', 'li', function() {
            const folderId = $(this).data('folder-id');                        
            loadFoldersForMoveModal(folderId);
        });
        
        $('#move-modal-breadcrumbs').on('click', 'a', function(e) {
            e.preventDefault();
            const folderId = $(this).data('folder-id') === '' ? null : $(this).data('folder-id');
            loadFoldersForMoveModal(folderId);
        });                    
        
    
        // Subfolder Tree Action
        $('#folder-tree').on('click', '.accordion-toggle', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const button = $(this);
            const dropdownContainer = button.closest('li').find('.dropdown-content');
            
            if (dropdownContainer.length === 0) {
                console.error("Could not find the dropdown content for this button.");
                return; 
            }

            const subFoldersList = dropdownContainer.find('ul.sub-folders');
            
            button.toggleClass('open');
            dropdownContainer.toggleClass('hidden');

            if (!dropdownContainer.hasClass('hidden') && !subFoldersList.data('loaded')) {
                const parentGuid = subFoldersList.data('parent-guid');
                if (parentGuid) {
                    loadAndRenderFolders(subFoldersList, parentGuid);
                    subFoldersList.data('loaded', true);
                }
            }
        });

        // Edit Form Action
         $('#form-edit-item').on('submit', function() {
            const nameInput = $('#edit-item-name');
            const extension = $('#edit-item-original-extension').val();
            
            if (extension) {
                const currentName = nameInput.val();
                const newFullName = `${currentName}.${extension}`;
                nameInput.val(newFullName);
            }
           
        });

        // Initializer Function
        // Function done when the page initialized

        // Subfolder Tree
        function renderFolderList(folders, container) {            
            const linkClasses = `relative flex-grow flex items-center  py-2.5 text-vertical-menu-item-font-size font-normal  hover:text-vertical-menu-item-hover group-data-[sidebar=dark]:text-vertical-menu-item-dark group-data-[sidebar=dark]:hover:text-vertical-menu-item-hover-dark group-data-[sidebar=dark]:dark:hover:text-custom-500 group-data-[sidebar=brand]:text-vertical-menu-item-brand group-data-[sidebar=brand]:hover:text-vertical-menu-item-hover-brand group-data-[sidebar=modern]:text-vertical-menu-item-modern group-data-[sidebar=modern]:hover:text-vertical-menu-item-hover-modern group-data-[sidebar=dark]:dark:text-zink-200 [&.active]:text-vertical-menu-item-hover`;
            const wrapperClasses = `px-3 flex items-center mx-0 my-1 rounded-md transition-all duration-75 ease-linear hover:bg-vertical-menu-item-bg-hover group-data-[sidebar=dark]:hover:bg-vertical-menu-item-bg-hover-dark group-data-[sidebar=dark]:dark:hover:bg-zink-600 group-data-[sidebar=brand]:hover:bg-vertical-menu-item-bg-hover-brand group-data-[sidebar=modern]:hover:bg-vertical-menu-item-bg-hover-modern`;
            const activeWrapperClasses = `text-slate-500 [&.active]:text-custom-500 transition-all duration-300 ease-linear  dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-1 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active! [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2`;

            let html = '';
            if (folders.length === 0) { container.empty(); return; }

            folders.forEach(folder => {
                const hasSubfolders = folder.sub_folders_count > 0;
                const isCurrentView = folder.id === currentFolderId;
                const isActiveParent = breadcrumbIds.includes(folder.id);

                html += '<li>';
                html += `<div class="overflow-hidden ${wrapperClasses} ${activeWrapperClasses} ${isCurrentView ? 'active' : ''}">`;
                
                html += `<a href="{{ route('document-folder-view-data', ['guid' => '']) }}/${folder.id}" class="${linkClasses} w-full  min-w-0 ">
                            <span class="min-w-[1.75rem] inline-block text-start text-[16px]"><i data-lucide="${folder.icon || 'folder'}" class="h-4 text-[16px]"></i></span>
                            <span class="align-middle truncate-text">${escapeHtml(folder.name)}</span>
                        </a>`;

                if (hasSubfolders) {
                    html += `<button type="button" class="accordion-toggle relative z-10 shrink-0 pl-2 items-end flex rtl:ml-1 rounded-md hover:bg-slate-500/10 ${isActiveParent ? 'open' : ''}">
                                <i data-lucide="chevron-right" class="size-4"></i>
                             </button>`;
                }
                html += '</div>';
                
                if (hasSubfolders) {
                    html += `<div class="dropdown-content ${isActiveParent ? '' : 'hidden'}">
                                <ul class="sub-folders ml-5 pl-4 " data-parent-guid="${folder.id}">
                                    ${isActiveParent ? '<li>Loading...</li>' : ''}
                                </ul>
                            </div>`;
                }
                html += '</li>';
            });
            container.html(html);
            lucide.createIcons();

            container.find('.dropdown-content:not(.hidden) .sub-folders').each(function() {
                const list = $(this);
                if (!list.data('loaded')) {
                    const parentGuid = list.data('parent-guid');
                    loadAndRenderFolders(list, parentGuid);
                    list.data('loaded', true);
                }
            });
        }

        // DATATABLE
        function initialDataTable(isFilter) {
            filters = ['type', 'created_by'];
            // Handle Initial Data from controller
            let initialData = @json($initialData);
            if (initialData && Object.keys(initialData).length > 0) {                  
                currentFolderId = initialData.current_folder ? initialData.current_folder.id : null;
            }

            let url = currentFolderId 
                ? "{{ route('document-datatable-data', ['guid' => ':guid']) }}".replace(':guid', currentFolderId)
                : "{{ route('document-datatable-data') }}";
            
            
            const columns = [                
                {
                    data: 'display_name', name: 'display_name',
                    orderable : false,
                    searchable : false,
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
                                data-guid="${row.guid}"
                                data-url="${row.url}"
                                data-name="${row.display_name}"
                                data-extension="${row.extension}">
                                ${removeExtension(nameElement)}
                            </button>`;
                        }
                        
                        return `<div class="flex items-center gap-2"><i data-lucide="${icon}" class="size-4 shrink-0 ${iconColor}"></i>${linkElement}</div>`;
                    }
                },
                { data: 'owner', name: 'owner', orderable : false,
                    render : function(data, type, row) {
                        return `<div class="w-full flex items-center justify-center"><span class="text-center">${data}</span></div>`;
                    }
                },
                {
                    data: 'created_at', name : 'created_at', orderable : false, render: data => formatDate(data)
                },
                { data: 'updated_at', name: 'updated_at', orderable : false, render: data => formatDate(data) },
                { data: 'size', name: 'size', render: (data, type, row) => row.type === 'file' ? formatBytes(data) : '—' },
                {
                data: 'action', name: 'action', orderable : false, orderable: false, searchable: false, className: "text-center",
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
                            if(row.type === 'file'){
                                html += `<li><a href="#" data-name="${row.source_name}" data-guid="${row.guid}" data-type="file" class="edit-data flex justify-start items-center block px-4 flex justify-start items-center py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 "><i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Rename</a></li>`;
                            }else{ 
                                // Rename 
                                html += `<li><a href="#" data-name="${row.name}" data-guid="${row.id}" data-edit-action="rename" data-type="folder"  class="edit-data block px-4 flex justify-start items-center py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Rename</a></li>`;
                                // Change Icon
                                html += `<li><a href="#" data-name="${row.name}" data-icon="${row.icon || 'folder'}" data-guid="${row.id}" data-edit-action="change-icon" data-type="folder" class="edit-data  block px-4 flex justify-start items-center py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><i data-lucide="image" class="inline-block size-3 mr-1"></i> Edit Icon</a></li>`;
                            }
                        }
                        if (access.document.is_update) {
                            const guid = type === 'folder' ? row.id : row.guid;

                            if(row.type === 'file'){

                                html += `<li><a href="#" data-guid="${guid}" data-name="${row.source_name}" data-type="${row.type}"  class="move-data block px-4 flex justify-start items-center py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 "><i data-lucide="move" class="inline-block size-3 mr-1"></i> Move</a></li>`;
                            }else{
                                html += `<li><a href="#" data-guid="${guid}" data-name="${row.name}" data-type="${row.type}"  class="move-data block px-4 flex justify-start items-center py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 "><i data-lucide="move" class="inline-block size-3 mr-1"></i> Move</a></li>`;
                            }
                        }
                        if(row.type === 'folder' && access.document.is_read){
                            const guid = row.guid;
                            const route = "{{ route('folder-pin-data', ['guid'=> ':guid']) }}".replace(':guid', guid);

                            if(!row.is_pinned){
                                html += `<li>
                                <form method="POST" action="${route}" class="pin-data-form">
                                    @csrf
                                    <button type="submit" class="pin-data block px-4 flex justify-start items-center py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 w-full">
                                        <i data-lucide="pin" class="inline-block size-3 mr-1"></i> Pin
                                    </button>
                                </form>
                                </li>`;
                            }else{
                                html += `<li>
                                <form method="POST" action="${route}" class="pin-data-form">
                                    @csrf
                                    <button type="submit" class="pin-data block px-4 flex justify-start items-center py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 w-full">
                                        <i data-lucide="pin-off" class="inline-block size-3 mr-1"></i> Unpin
                                    </button>
                                </form>
                                </li>`;
                            }

        
                        }
                        if (row.type === 'file' && access.document.is_read) {
                            const guid = row.guid;

                            const route = "{{ route('file-download', ['guid' => ':guid']) }}".replace(':guid', guid)
                            html += `<li><a href=${route} class="download-data block flex items-center justify-start px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><i data-lucide="download" class="inline-block size-3 mr-1"></i> Download</a></li>`;
                        }
                        if (access.document.is_delete) {
                            const guid = row.type === 'folder' ? row.id : row.guid;
                            html += `<li><a href="#" data-type=${row.type} data-guid=${guid} class="delete-data block px-4 flex justify-start items-center py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 "><i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete</a></li>`;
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

            if (access.document.is_read) {
                buttons.push();
            }

            let toolButtons = []

            toolButtons.push({
                    text: '<i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span>',
                    className: "btn-dt-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300",
                    action: function() {
                        openFilterModal();
                    }
                });
                
            loadDocumentDataTable({
                tableId: '#basic_tables',
                ajaxUrl: url,
                columns: columns,
                button: buttons,
                filters : filters,
                toolButtons: toolButtons,    
                isFilter: isFilter,
            });

            lucide.createIcons()
        }

        function failedInsert(){
            if(failedDataCreateFolder){
                $('#folder-name-input').val(failedDataCreateFolder['folder-name-input']);
                openCreateFolderModal();
            }

            if(failedDataUploadFile){
                $('#file-input').val(failedDataUploadFile['file-input']);
                openUploadFileModal();
            }
            else if(failedDataUploadFileExtension){
                $('#file-input').val(failedDataUploadFileExtension['file-input']);
                openUploadFileModal();
            }
        }

        function failedEdit(){
            if(failedEditDocument){
                const { guid, type, icon } = failedEditDocument;
                $('#edit-item-name').val(failedEditDocument['edit-item-name'])
                

                if(guid){
                    const editAction = failedEditDocument['edit-action'];
                    openEditModal(guid, name, type, icon, editAction);
                }
            }
        }

        

        // Action Function                

        function loadDocumentDataTable({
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
                
                scrollCollapse: true,
                paging : false,
                autoHeight : true,
                info : false,
                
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

                    // Remove the TOol Buttons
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
                    
                    function updateOverflow() {
                        if (window.innerWidth >= 1024) {
                            $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                        } else if (window.innerWidth >= 640) {
                            $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                        }
                    }

                    updateOverflow();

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
                            }
                            if ($(`#${id}_filter`).val()) {
                                listFilter.push($(`#${id}_filter option:selected`).text());
                            }
                        })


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

        // Action Button
        // Edit Action
        function openEditModal(guid, name, type, icon, editAction) { 
            
            // Handle Reset Form
            const form = $('#form-edit-item');
            form[0].reset();


            // Handle For Action
            const actionRoute = type === 'folder' ? "{{ route('folder-edit-data', ['guid'=> ':guid']) }}".replace(':guid', guid) : "{{ route('file-edit-data', ['guid'=>':guid']) }}".replace(':guid', guid);            
            form.attr('action', actionRoute);            


            // Handle Input Value
            $('#edit-item-guid').val(guid);
            $('#edit-item-name').val(unescape(name));

            const modalTitle = $('#edit-modal-title');
            const nameSection = $('#edit-item-name').closest('div');
            const iconSection = $('#edit-item-icon');
            const originalExtensionInput = $('#edit-item-original-extension');

            // Handle setup
            nameSection.hide();
            iconSection.hide();
            
            // Handle Rename
            if(type === 'file'){
                modalTitle.text('Rename');
                nameSection.show();

                const lastDot = name.lastIndexOf('.');
                const baseName = (lastDot === -1) ? name : name.substring(0, lastDot);

                console.log("Basename: ",baseName);
                const extension = (lastDot === -1) ? '' : name.substring(lastDot);

                $('#edit-item-name').val(unescape(baseName));
                originalExtensionInput.val(extension.substring(1));
            }
            if(type === 'folder' && editAction && editAction === 'rename'){
                modalTitle.text('Rename');
                nameSection.show();
            }

            // Handle Edit Icon
            if(type === 'folder' && editAction && editAction === 'change-icon'){
                modalTitle.text('Edit Folder Icon');
                iconSection.show();
    
                const iconSelectElement = document.getElementById('choices-folder-icon-edit');
                if (iconSelectElement) {
                    renderChoicesDefault(iconSelectElement);
                    if (iconSelectElement.choicesInstance) {
                        iconSelectElement.choicesInstance.setChoiceByValue(icon || 'folder');
                    }
                    setTimeout(() => {
                        const iconsInChoice = iconSelectElement.closest('.choices').querySelectorAll('[data-lucide]');
                        lucide.createIcons({ nodes: iconsInChoice });
                    }, 10);
                }            
            }
            
            toggleElementState('edit-modal', true, 0);
        }

        // Move Item Action
        function openMoveModal(guid, name, type) {
            itemToMove = { guid, name, type };

            $('#move-item-id').val(guid);
            $('#move-item-type').val(type);
            $('#item-to-move-name-modal').text(truncateText(name, 30));
            
            toggleElementState('move-item-modal', true);
            loadFoldersForMoveModal(currentFolderId);         
        }

        // Open Filter Action
        function openFilterModal(){
            renderChoices('type_filter', 'Select Type', true, $('#type_filter').val());
            renderChoices('created_by_filter', 'Select Owner', true, $('#created_by_filter').val());
            
            toggleElementState('filter-modal', true, 0);
        }        

        // Delete Item Action
        function deleteData(guid, type){
            const route = type === 'folder' ? "{{ route('folder-delete-data', ['guid' => ':guid']) }}".replace(':guid', guid) : "{{ route('file-delete-data', ['guid' => ':guid']) }}".replace(':guid', guid);
            
            
            customSwal(route);
        }


        // Create Folder Action
        function openCreateFolderModal() {
            const form = document.getElementById('form-create-folder');
            form.reset();

            const iconSelectElement = document.getElementById('choices-folder-icon-create');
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
             

        // Upload File Action
        function openUploadFileModal() {
            const form = document.getElementById('form-upload-file');
            form.reset();
            const loadingFormFile = document.getElementById('loading-upload-file');

            $('#upload-parent-guid').val(currentFolderId);
            loadingFormFile.classList.add('hidden');
            toggleElementState('upload-file-modal', true, 0);
        }

        // View File Action
        function openFileViewer(guid, url, name, extension) {
            const fileViewerTitle = $('#file-viewer-title');
            const fileViewerBody = $('#file-viewer-body');
            fileViewerTitle.text(name);
            fileViewerBody.empty();

            if (IsImage(extension)) {
                fileViewerBody.html(`<img src="${url}" alt="${escapeHtml(name)}" class="max-w-full flex items-center max-h-full object-contain">`);

            } else if (IsPdf(extension)) {
                const iframe = document.createElement('iframe');
                iframe.src = `${PDFJS_VIEWER_URL}?file=${encodeURIComponent(url)}`;
                iframe.className = 'w-full h-[600px] border-0';

                fileViewerBody.append(iframe);

            } else {
                fileViewerBody.html(`<div class="text-center">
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


        // HELPER FUNCTIONS

        // Move Function Helper : Render Breadcrumbs
        function renderMoveModalBreadcrumbs(breadcrumbs) {
            const breadcrumbsNav = $('#move-modal-breadcrumbs');
            breadcrumbsNav.empty();
            moveModalBreadcrumbsStack.length = 0;

            const homeCrumb = $('<a href="#" class="font-semibold hover:text-custom-500" data-folder-id="">Home</a>');
            breadcrumbsNav.append(homeCrumb);
            moveModalBreadcrumbsStack.push({ id: null, name: 'Home' });

            breadcrumbs.forEach(crumb => {
                breadcrumbsNav.append('<span class="mx-2 text-slate-300">/</span>');
                const crumbLink = $(`<a href="#" class="hover:text-custom-500" data-folder-id="${crumb.id}">${truncateText(escapeHtml(crumb.name), 20)}</a>`);
                breadcrumbsNav.append(crumbLink);
                moveModalBreadcrumbsStack.push(crumb);
            });
            
            $('#btn-move-back').prop('disabled', breadcrumbs.length === 0);
        }

        // Move Function Helper : Render Folder in the content
        function loadFoldersForMoveModal(folderId) {
            moveModalCurrentFolderId = folderId;
            
            $('#move-destination-folder-id').val(folderId);

            $('#move-modal-loading').show();
            $('#move-modal-folder-list').hide().empty();
            $('#move-modal-empty-state').hide();

            const url = folderId
                ? `{{ route('folder-tree-data', ['guid' => ':guid']) }}`.replace(':guid', folderId)
                : `{{ route('folder-tree-data') }}`;

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    renderMoveModalBreadcrumbs(data.breadcrumbs);
                    const folderList = $('#move-modal-folder-list');

                     folderList.empty();
                    
                    if (data.folders.length > 0) {
                        data.folders.forEach(folder => {
                            if (folder.id !== itemToMove.guid) {
                                const listItem = `
                                    <li class="p-2 flex gap-2 rounded-md hover:bg-slate-100 dark:hover:bg-zink-600 cursor-pointer flex items-center" data-folder-id="${folder.id}">
                                        <i data-lucide="${folder.icon || 'folder'}" class="h-4  mr-3 text-custom-500"></i>
                                        <span class="truncate-name flex-grow">${escapeHtml(folder.name)}</span>
                                    </li>`;
                                folderList.append(listItem);
                            }
                        });
                    }

                    console.log("Folder list: ",folderList);

                    if(folderList.children().length > 0){
                        $('#move-modal-empty-state').hide();
                    }else{
                        $('#move-modal-empty-state').show();
                    }
                },
                error: function() {
                    $('#move-modal-folder-list').html('<p class="text-red-500 text-center">Failed to load folders.</p>');
                },
                complete: function() {
                    $('#move-modal-loading').hide();
                    $('#move-modal-folder-list').show();
                    lucide.createIcons();
                }
            });
        }

        // Subfolder Tree Helper Function : Render the Subfolders of a parentGUID
        function loadAndRenderFolders(container, parentGuid = '') {
            let url = parentGuid 
                ? '{{ route('folder-tree-data', ['guid' => ':guid']) }}'.replace(':guid', parentGuid)
                : `{{ route('folder-tree-data') }}`;

            container.html('<li><div class="flex items-center justify-center p-2"><i data-lucide="loader-2" class="animate-spin size-5 text-slate-400"></i></div></li>');
            lucide.createIcons();

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    const {folders} = data;
                    renderFolderList(folders, container);
                },
                error: function() {
                    container.html('<li><p class="p-2 text-red-500">Failed to load.</p></li>');
                }
            });
        }


        // Utility Function

        // Setup Datatable
        function customActionButtonDatatableClick(id, className, type){
            $(`#${id}`).on("click", `.${className}`, function(e){
                e.preventDefault();
                
                const guid = $(this).data('guid') ;
                if(type === "edit"){
                    const name = $(this).data('name')
                    const itemType = $(this).data('type')
                    const icon = $(this).data('icon')
                    const editAction = $(this).data('edit-action'); 
                    
                    openEditModal(guid, name, itemType, icon, editAction);
                }
                else if(type === "delete"){
                    const itemType = $(this).data('type')
                    
                    deleteData(guid, itemType);
                }
                // View Files
                else if(type === 'view'){
                    
                    const name = $(this).data('name')
                    const url = $(this).data('url')
                    const extension = $(this).data('extension')
                    openFileViewer(guid, url, name, extension);
                }

                else if(type === 'move'){
                    const name = $(this).data('name')
                    const itemType=  $(this).data('type');     
                    
                    openMoveModal(guid, name, itemType);
                }
            })
        }

        // Check whteher an extension is considered an image
        function IsImage(extension){
            return ['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(extension);
        }

        // Check whether an extension is considered a pdf
        function IsPdf(extension){
            return extension === 'pdf'
        }

        // Render Choices for select element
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


        // Remove the extension (e.g : hi.png become hi)
        function removeExtension(filename) {
            if (!filename) return '';
            const lastDot = filename.lastIndexOf('.');
            if (lastDot === -1) return filename;
            return filename.substring(0, lastDot);
        }

        // Make any text not executed as an html (e.g: <div> won't be counted as html instead only just text)
         function escapeHtml(str) {
            if (!str) return '';
            return str.toString().replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[m]);
        };
    
        // Make text has elipsis after *maxLength* (e.g : hello become he...)
        function truncateText(text, maxLength = 30) {
            if (!text) return '';
            if (text.length <= maxLength) return text;
            return text.slice(0, maxLength - 3) + '...';
        }


        // Open the Swal Confirmation for deletion
        function customSwal(route){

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
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            }
                        })
                        .then(response => {
                            console.log(response.json());
                        })
                        .then(data => {
                            Swal.close();
                            initialDataTable(false);
                            showToast('success', 'Deleted data successfully');
                        })
                        .catch(error => {
                            Swal.fire({
                                title: 'Error!',
                                text: 'There was a problem deleting your file.',
                                icon: 'error',
                                customClass: {
                                    confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                                },
                            });
                        });
                }
            });
        }

        
        // Used to parse bytes for Image fileType
        function formatBytes(bytes, decimals = 2){
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }

        // Formatting for Date into (MM DD, YYYY) (e.g: 18 Jul, 2025)
        function formatDate(dateString) {
            if (!dateString) return '—';
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = date.toLocaleString('default', { month: 'short' });
            const year = date.getFullYear();
            return `${day} ${month} ${year}`;
        }

        // Get the icon for certain extension
        function getIconForFile(extension) {
            const ext = extension?.toLowerCase();
            const iconMap = {
                // Images
                'png': 'image', 'jpg': 'image', 'jpeg': 'image', 'gif': 'image', 'webp': 'image', 'svg': 'image',
                'pdf': 'file-text',
                'xls': 'sheet', 'xlsx': 'sheet', 'csv': 'sheet',
                'ppt': 'presentation', 'pptx': 'presentation',
                'default': 'file'
            };
            return iconMap[ext] || iconMap['default'];
        };   
    });

</script>
@endpush
</x-app-layout>
