<x-app-layout>
    @section('title', 'Document')

    @push('page-css')
    {{-- We'll rely mostly on TailwindCSS, but this is here for any custom tweaks --}}
    <style>
        /* Ensures the table layout is consistent */
        table {
            table-layout: fixed;
            width: 100%;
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
    </style>
    @endpush

    {{-- Main Content Div --}}
    <div id="document-viewer-app" class="p-4 sm:p-6 lg:p-8 bg-gray-100 dark:bg-zink-900 min-h-screen">
        <!-- Header -->
        <header class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4">
            {{-- Breadcrumbs will be dynamically inserted here by JS --}}
            <nav id="breadcrumbs" class="text-gray-600 dark:text-gray-300 text-sm mb-4 md:mb-0"></nav>
            
            <!-- Action Buttons & View Toggles -->
            <div class="flex items-center space-x-2">
                 <button id="create-folder-btn" class="bg-custom-500 hover:bg-custom-700 text-white font-semibold py-2 px-4 rounded-lg inline-flex items-center transition-all shadow-sm hover:shadow-md transform hover:-translate-y-px">
                    <i data-lucide="folder-plus" class="h-5 w-5 mr-2"></i>
                    <span>New Folder</span>
                </button>
                <button id="upload-file-btn" class="bg-white hover:bg-gray-50 text-gray-700 font-semibold py-2 px-4 rounded-lg inline-flex items-center transition-all shadow-sm border border-gray-300 dark:bg-zink-700 dark:text-gray-200 dark:border-zink-600 dark:hover:bg-zink-600">
                    <i data-lucide="upload" class="h-5 w-5 mr-2 text-blue-600 dark:text-blue-400"></i>
                    <span>Upload</span>
                </button>
                
            </div>
        </header>

        {{-- Loading Spinner --}}
        <div id="loading" class="text-center p-20" style="display: none;">
            <svg class="animate-spin h-10 w-10 text-blue-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="mt-4 text-gray-600 dark:text-gray-400">Loading Content...</p>
        </div>

        <!-- Files and Folders List View -->
        <div id="list-view-container" class="bg-white dark:bg-zink-700 rounded-lg shadow-md overflow-visible">
            <!-- Table will be inserted here -->
        </div>
    </div>


    <!-- MODALS SECTION  -->

    <!-- Upload File Modal -->
    <div id="upload-file-modal" class="hidden fixed h-screen w-screen inset-0 bg-black bg-opacity-60 items-center justify-center z-50 p-4">
         <div class="bg-white dark:bg-zink-700 rounded-lg p-6 shadow-2xl w-full max-w-md transform transition-all scale-95 opacity-0" id="upload-file-modal-content">
            <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-200">Upload File</h2>
            <form id="upload-file-form">
                <div id="drop-zone" class="p-6 border-2 border-dashed border-gray-300 dark:border-zink-500 rounded-lg text-center cursor-pointer hover:border-blue-500 dark:hover:border-blue-400 transition">
                    <div id="upload-prompt">
                        <i data-lucide="upload-cloud" class="h-12 w-12 mx-auto text-gray-400"></i>
                        <p class="mt-2 text-gray-500 dark:text-gray-400">Drag & drop your file here or <span class="text-blue-500 font-semibold">browse</span></p>
                    </div>
                    <div id="file-preview" class="hidden items-center text-left">
                        <i id="preview-icon" class="h-10 w-10 text-gray-500"></i>
                        <div class="ml-4 overflow-hidden">
                            <p id="preview-filename" class="font-semibold text-gray-800 dark:text-gray-200 truncate-name"></p>
                            <p id="preview-filesize" class="text-xs text-gray-500 dark:text-gray-400"></p>
                        </div>
                    </div>
                </div>
                <input type="file" name="file" id="file-input" class="hidden" required>
                <div id="upload-status" class="mt-4 text-sm text-gray-600 dark:text-gray-300 h-5"></div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" id="cancel-upload-file" class="bg-gray-200 dark:bg-zink-600 text-gray-800 dark:text-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-zink-500 transition">Cancel</button>
                    <button type="submit" class="bg-custom-600 text-white px-4 py-2 rounded-lg hover:bg-custom-700 transition flex items-center" id="submit-upload-btn">
                        <span id="upload-btn-text">Upload</span>
                        <svg id="upload-spinner" class="animate-spin -mr-1 ml-3 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- File Viewer Modal -->
    <div id="file-viewer-modal" class="hidden fixed mt-12 inset-0 bg-black bg-opacity-60 items-center justify-center z-[999] p-4">
        <div class="bg-white dark:bg-zink-800 rounded-lg shadow-2xl w-full max-w-5xl  flex flex-col transform transition-all scale-95 opacity-0" id="file-viewer-modal-content">
            <header class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-zink-600">
                <h2 id="file-viewer-title" class="text-xl font-bold text-gray-800 dark:text-gray-200 truncate-name">File Viewer</h2>
                <button id="close-file-viewer" class="text-gray-400 hover:text-red-500 transition rounded-full p-1">
                    <i data-lucide="x" class="h-6 w-6"></i>
                </button>
            </header>
            <div id="file-viewer-body" class="flex-grow max-h-[600px] min-h-[400px] mt-10 p-2 justify-center overflow-auto"></div>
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

    <!-- Change Icon Modal -->
    <div id="change-icon-modal" class="hidden fixed h-screen w-screen inset-0 bg-black bg-opacity-60 items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-zink-700 rounded-lg p-6 shadow-2xl w-full max-w-md transform transition-all scale-95 opacity-0" id="change-icon-modal-content">
            <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-200">Change Folder Icon</h2>
            <div class="mb-4">
                <label for="icon-select" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select an icon:</label>
                <select id="icon-select" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-zink-600 dark:border-zink-500 dark:text-gray-200">
                    </select>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" id="cancel-icon-change" class="bg-gray-200 dark:bg-zink-600 text-gray-800 dark:text-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-zink-500 transition">Cancel</button>
                <button type="button" id="confirm-icon-change" class="bg-custom-600 text-white px-4 py-2 rounded-lg hover:bg-custom-700 transition" disabled>Apply Icon</button>
            </div>
        </div>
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
<script>
    function load() {
    
        //#region Configuration

        // Initialization Variables
        const BASE_DOCUMENT_URL = "{{ url('document/view') }}";
        const ROUTES = {
            getContents: "{{ route('document-datatable-data', ['folder_guid' => ':folder_guid']) }}",
            createFolder: "{{ route('folders-add-data') }}",
            linkFileToFolder: "{{ route('folders-attach-file', ['folder_guid' => ':folder_guid']) }}",
            uploadImage: "{{ route('files-add-image-data') }}",
            uploadPdf: "{{ route('files-add-pdf-data') }}",
            deleteFolder : "{{ route('folders-delete-data', ['folder_guid' => ':id']) }}",
            deleteFile: "{{ route('files-delete-data', ['file' => ':id']) }}",
            updateFolder : "{{ route('folders-edit-data', ['folder_guid' => ':id']) }}",
            updateFile : "{{ route('files-edit-data', ['file' => ':id']) }}",
            updateFolderIcon : "{{ route('folders-edit-icon-data', ['folder_guid' => ':id']) }}",
            
            moveItem: "{{ route('folders-move') }}"
        };
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const PDFJS_VIEWER_URL = '{{ asset('assets/libs/pdfjs/web/viewer.html') }}'; // Make sure this path is correct

        // STATE
        let currentFolderId = null;
        let breadcrumbs = [];
        let isCreatingFolder = false;
        let isRenaming = false;
        let itemToMove = null;
        let moveModalCurrentFolderId = null;
        let moveModalPath = [];

        // DOM ELEMENTS 
        const app = document.getElementById('document-viewer-app');
        if (!app) return;

        const listContainer = document.getElementById('list-view-container');
        const loadingSpinner = document.getElementById('loading');
        const breadcrumbsEl = document.getElementById('breadcrumbs');

        // Modals
        const createFolderModal = document.getElementById('create-folder-modal');
        const uploadFileModal = document.getElementById('upload-file-modal');
        const fileViewerModal = document.getElementById('file-viewer-modal');
        
        // Modal Content Panes (for animation)
        const createFolderModalContent = document.getElementById('create-folder-modal-content');
        const uploadFileModalContent = document.getElementById('upload-file-modal-content');
        const fileViewerModalContent = document.getElementById('file-viewer-modal-content');

        // Forms & Buttons
        
        const uploadFileForm = document.getElementById('upload-file-form');
        const createFolderBtn = document.getElementById('create-folder-btn');
        const uploadFileBtn = document.getElementById('upload-file-btn');
        
        const cancelUploadFileBtn = document.getElementById('cancel-upload-file');
        const submitUploadBtn = document.getElementById('submit-upload-btn');

        // File Viewer
        const fileViewerTitle = document.getElementById('file-viewer-title');
        const fileViewerBody = document.getElementById('file-viewer-body');
        const closeFileViewerBtn = document.getElementById('close-file-viewer');

        // Upload Area
        const fileInput = document.getElementById('file-input');
        const dropZone = document.getElementById('drop-zone');
        const uploadPrompt = document.getElementById('upload-prompt');
        const filePreview = document.getElementById('file-preview');
        const previewIcon = document.getElementById('preview-icon');
        const previewFilename = document.getElementById('preview-filename');
        const previewFilesize = document.getElementById('preview-filesize');
        const uploadStatus = document.getElementById('upload-status');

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

        //  UTILITY FUNCTIONS 
        
        const escapeHtml = (str) => str.replace(/[&<>"']/g, m => ({'&': '&amp;','<': '&lt;','>': '&gt;','"': '&quot;',"'": '&#039;'})[m]);
        
        const formatBytes = (bytes, decimals = 2) => {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }

        const formatDate = (dateString) => {
            if (!dateString) return '—';
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }

        const getIconForFile = (extension) => {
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

        //#endregion

        // CORE API & RENDER FUNCTIONS 

        //#region GET API
        
        async function fetchContents(folderId = null) {
            loadingSpinner.style.display = 'block';
            listContainer.innerHTML = '';
            currentFolderId = folderId;

            const url = folderId 
                ? ROUTES.getContents.replace(':folder_guid', folderId)
                : ROUTES.getContents.replace('/:folder_guid', '');

            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error(`Network error: ${response.statusText}`);

                
                const data = await response.json();
                renderUI(data);
                
            } catch (error) {
                console.error('Error fetching contents:', error);
                listContainer.innerHTML = `<p class="text-red-500 p-8 text-center col-span-full">Error loading content. Please try again.</p>`;
            } finally {
                loadingSpinner.style.display = 'none';
            }
        }

        async function openFileViewer(dataset) {

            function cleanUp(){
                fileViewerBody.className = "flex-grow max-h-[600px] min-h-[400px] mt-2 p-2 justify-center overflow-auto";
            }

            const { id, url, name, extension } = dataset;
            fileViewerTitle.textContent = name;
            fileViewerBody.innerHTML = ''; 
            
            cleanUp()

            if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(extension)) {
                fileViewerBody.innerHTML = `<img src="${url}" alt="${escapeHtml(name)}" class="max-w-full max-h-full object-contain">`;

                fileViewerBody.classList.add('flex')
                fileViewerBody.classList.add('items-center')
            } else if (extension === 'pdf') {
                const iframe = document.createElement('iframe');
                iframe.src = `${PDFJS_VIEWER_URL}?file=${encodeURIComponent(url)}`;
                iframe.className = 'w-full h-[600px] border-0';
                fileViewerBody.appendChild(iframe);

            } else {
                // Fallback for unsupported preview types
                fileViewerBody.innerHTML = `
                    <div class="text-center">
                        <i data-lucide="file-question" class="h-24 w-24 mx-auto text-gray-400"></i>
                        <h3 class="mt-4 text-lg font-medium text-gray-600 dark:text-gray-300">Preview not available</h3>
                        <p class="mt-1 text-sm text-gray-500">You can download the file to view it.</p>
                        <a href="${url}" target="_blank" download class="mt-6 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                           <i data-lucide="download" class="h-5 w-5 mr-2"></i> Download
                        </a>
                    </div>`;
                lucide.createIcons();
            }
            toggleModal(fileViewerModal, fileViewerModalContent, true);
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
                fetchContents(currentFolderId); // Refresh main view
                showToast('success', 'Item moved successfully!');
            } catch (error) {
                console.error('Move failed:', error);
                showToast('error', `Error: ${error.message}`);
            } finally {
                confirmMoveBtn.disabled = false;
                confirmMoveBtn.textContent = 'Move Here';
            }
        }

       
        async function createFolder(form) {
            const formData = new FormData(form);
            const name = formData.get('name');
            if (!name) return; // Prevent empty folder names

            const saveButton = form.querySelector('button[type="submit"]');
            saveButton.disabled = true;
            saveButton.innerHTML = `<i data-lucide="loader-2" class="animate-spin h-5 w-5"></i>`;
            lucide.createIcons();

            try {
                const response = await fetch("{{ route('folders-add-data') }}", {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}"},
                    body: JSON.stringify({ name: name, parent_id: currentFolderId, icon: 'folder' })
                });
                if (!response.ok) throw new Error('Failed to create folder');
                // Success! The fetchContents will remove the inline form and show the new folder.
            } catch (error) {
                console.error('Error creating folder:', error);
                alert('Could not create folder.'); // Replace with a better notification
                form.closest('tr').remove(); // Remove the inline form on failure
            } finally {
                isCreatingFolder = false;
                fetchContents(currentFolderId); // Refresh the list
            }
        }

        
        async function uploadAndLinkFile(formData) {
            submitUploadBtn.disabled = true;
            document.getElementById('upload-btn-text').classList.add('hidden');
            document.getElementById('upload-spinner').classList.remove('hidden');
            uploadStatus.textContent = 'Uploading...';

            try {
                const file = formData.get('file');
                const extension = file.name.split('.').pop().toLowerCase();
                let uploadUrl = '';

                if(['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(extension)) uploadUrl = ROUTES.uploadImage;
                else if (extension === 'pdf') uploadUrl = ROUTES.uploadPdf;
                else throw new Error('Unsupported file type for direct upload. Others can be supported with a generic file route.');

                const uploadResponse = await fetch(uploadUrl, { method: 'POST', body: formData, headers: {'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json'} });
                if (!uploadResponse.ok) {
                    const err = await uploadResponse.json();
                    throw new Error(`Upload failed: ${err.message || 'Server error'}`);
                }
                const uploadResult = await uploadResponse.json();
                const fileId = uploadResult.file_id;

                console.log("File Id: ", fileId);

                if (currentFolderId) {
                    uploadStatus.textContent = 'Linking file to folder...';
                    const linkUrl = ROUTES.linkFileToFolder.replace(':folder_guid', currentFolderId);
                    const linkResponse = await fetch(linkUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN},
                        body: JSON.stringify({ file_id: fileId })
                    });
                    if (!linkResponse.ok) throw new Error('Failed to link file.');
                }
                
                toggleModal(uploadFileModal, uploadFileModalContent, false);
                fetchContents(currentFolderId);

            } catch (error) {
                console.error('Upload process failed:', error);
            uploadStatus.textContent = `Error: ${error.message}`;
            } finally {
                submitUploadBtn.disabled = false;
                document.getElementById('upload-btn-text').classList.remove('hidden');
                document.getElementById('upload-spinner').classList.add('hidden');
            }
        }
    

        //#endregion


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
                fetchContents(currentFolderId); 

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
                fetchContents(currentFolderId); 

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
                fetchContents(currentFolderId); // Refresh the list
            } catch (error) {
                console.error('Deletion failed:', error);
                showToast('error', `Error: ${error.message}`);
            }
        }

        //#endregion

        //#region UI Methods

        // Handle Rendering the List of Items in the current Folder ID
        function renderUI(data) {
            listContainer.innerHTML = ''; 

            const table = document.createElement('table');
            table.className = 'w-full text-sm text-left text-gray-500 dark:text-gray-400';
            
            const tbody = document.createElement('tbody');
            const hasContent = data.folders.length > 0 || data.files.length > 0;

            if (hasContent) {
                const thead = document.createElement('thead');
                thead.className = 'text-xs text-gray-700 uppercase bg-gray-50 dark:bg-zink-600 dark:text-gray-300';
                thead.innerHTML = `
                    <tr>
                        <th scope="col" class="px-6 py-3 w-2/5">Name</th>
                        <th scope="col" class="px-6 py-3 w-1/5">Owner</th>
                        <th scope="col" class="px-6 py-3 w-1/5">Date Modified</th>
                        <th scope="col" class="px-6 py-3 w-1/5">File Size</th>
                        <th scope="col" class="px-3 py-3 text-center"></th>
                    </tr>
                `;
                table.appendChild(thead);

                // Render Folders
                data.folders.forEach(folder => {
                    const iconToUse = folder.icon;
                    console.log("Folder Icon: ", iconToUse)
                    const tr = tbody.insertRow();
                    tr.className = 'bg-white dark:bg-zink-700 border-b dark:border-zink-600 hover:bg-gray-50 dark:hover:bg-zink-600/50 cursor-pointer';
                    tr.dataset.type = 'folder';
                    tr.dataset.id = folder.id;
                    tr.dataset.name = folder.name;
                    tr.dataset.icon = iconToUse; 
                    tr.innerHTML = `
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                            <div class="flex items-center gap-2">
                                <span class="flex items-center justify-center h-5 w-5 flex-shrink-0">
                                    <i data-lucide="${escapeHtml(iconToUse)}"class="h-5 w-5 text-blue-500"></i>
                                </span>
                                <span class="truncate min-w-0">${escapeHtml(folder.name)}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">me</td>
                        <td class="px-6 py-4">${formatDate(folder.updated_at)}</td>
                        <td class="px-6 py-4">—</td>
                        <td class="px-3 py-4 text-center">
                            <div class="relative">
                                <button class="action-menu-button p-1 rounded-full hover:bg-gray-200 dark:hover:bg-zink-600">
                                    <i data-lucide="more-vertical" class="h-4 w-4"></i>
                                </button>
                                <div class="action-menu hidden absolute right-0 mt-2 w-48 bg-white dark:bg-zink-800 rounded-md shadow-lg z-20 border dark:border-zink-600">
                                    <a href="#" class="action-item flex items-center px-4 gap-2 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-zink-700" data-action="rename"><i data-lucide="file-pen-line" class="h-4 w-4 mr-3"></i>Rename</a>
                                    <a href="#" class="action-item flex items-center px-4 gap-2 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-zink-700" data-action="change-icon"><i data-lucide="image" class="h-4 w-4 mr-3"></i>Change Icon</a>
                                    <a href="#" class="action-item flex items-center px-4 gap-2 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-zink-700" data-action="move"><i data-lucide="move" class="h-4 w-4 mr-3"></i>Move</a>
                                    <a href="#" class="action-item flex items-center px-4 gap-2 py-2 text-sm text-red-600 dark:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10" data-action="remove"><i data-lucide="trash-2" class="h-4 w-4 mr-3"></i>Remove</a>
                                </div>
                            </div>
                        </td>
                    `;
                });

                // Render Files
                data.files.forEach(file => {
                    const tr = tbody.insertRow();
                    tr.className = 'bg-white dark:bg-zink-700 border-b dark:border-zink-600 hover:bg-gray-50 dark:hover:bg-zink-600/50 cursor-pointer';
                    tr.dataset.type = 'file';
                    tr.dataset.url = file.url;
                    console.log(`File: ${file.source_name} - ID: ${file.id || file.guid}`)
                    tr.dataset.id = file.id || file.guid;
                    tr.dataset.name = file.source_name;
                    tr.dataset.extension = file.extension;
                    
                    tr.innerHTML = `
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                             <div class="flex items-center gap-2">
                                <span class="flex items-center justify-center h-5 w-5 mr-3 flex-shrink-0">
                                    <i data-lucide="${getIconForFile(file.extension)}" class="h-5 w-5 text-gray-500"></i>
                                </span>
                                <span class="truncate min-w-0">${escapeHtml(file.source_name)}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">me</td>
                        <td class="px-6 py-4">${formatDate(file.updated_at)}</td>
                        <td class="px-6 py-4">${formatBytes(file.size)}</td>
                        <td class="px-3 py-4 text-center">
                            <div class="relative">
                                <button class="action-menu-button p-1 rounded-full hover:bg-gray-200 dark:hover:bg-zink-600">
                                    <i data-lucide="more-vertical" class="h-4 w-4"></i>
                                </button>
                                <div class="action-menu hidden absolute right-0 mt-2 w-48 bg-white dark:bg-zink-800 rounded-md shadow-lg z-20 border dark:border-zink-600">
                                    <a href="#" class="action-item gap-2 flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-zink-700" data-action="rename"><i data-lucide="file-pen-line" class="h-4 w-4 mr-3"></i>Rename</a>
                                    <a href="#" class="action-item gap-2 flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-zink-700" data-action="move"><i data-lucide="move" class="h-4 w-4 mr-3"></i>Move</a>
                                    <a href="#" class="action-item gap-2 flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-zink-700" data-action="download"><i data-lucide="download" class="h-4 w-4 mr-3"></i>Download</a>
                                    <div class="border-t my-1 dark:border-zink-600"></div>
                                    <a href="#" class="action-item gap-2 flex items-center px-4 py-2 text-sm text-red-600 dark:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10" data-action="remove"><i data-lucide="trash-2" class="h-4 w-4 mr-3"></i>Remove</a>
                                </div>
                            </div>
                        </td>
                    `;
                });
            } else {
                 // Empty view row (unchanged)
                const emptyRow = tbody.insertRow();
                emptyRow.className = 'empty-view-row';
                const cell = emptyRow.insertCell();
                cell.colSpan = 5;
                cell.innerHTML = `
                    <div class="text-center py-16">
                        <i data-lucide="folder-search" class="h-20 w-20 mx-auto text-gray-300 dark:text-zink-500"></i>
                        <h3 class="mt-4 text-lg font-semibold text-gray-700 dark:text-gray-300">This folder is empty</h3>
                        <p class="mt-1 text-sm text-gray-500">Upload a file or create a new folder.</p>
                    </div>
                `;
            }
            
            table.appendChild(tbody);
            listContainer.appendChild(table);
            lucide.createIcons();
            
        }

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
            url = folderId ? url.replace(':folder_guid', folderId) : url.replace('/:folder_guid', '');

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
                        <div class="flex items-center truncate">
                            <i data-lucide="${folder.icon || 'folder'}" class="h-5 w-5 mr-3 text-blue-500 flex-shrink-0"></i>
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

        
        function showInlineRenamer(row) {
            if (isRenaming) return; 
            isRenaming = true;

            const nameCell = row.querySelector('td:first-child');
            const iconElement = nameCell.querySelector('svg');
            
            const originalContent = nameCell.innerHTML;
            const iconHTML = iconElement ? iconElement.outerHTML : '';
            const originalName = row.dataset.name;
            const itemId = row.dataset.id;
            const itemType = row.dataset.type;

            // Create the rename form
            nameCell.innerHTML = `
                <form class="inline-rename-form flex items-center w-full">
                    ${iconHTML}  <input type="text" name="name" value="${escapeHtml(originalName)}" class="flex-grow bg-white dark:bg-zink-600 border border-blue-400 rounded-md px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" autocomplete="off">
                </form>
            `;
            
            const form = nameCell.querySelector('.inline-rename-form');
            const input = form.querySelector('input');
            input.focus();
            input.select(); // Select the text for easy editing

            // Event Handlers for the new form
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const newName = input.value.trim();
                if (newName && newName !== originalName) {
                    updateItemName(itemId, itemType, newName);
                } else {
                    // If the name is empty or unchanged, just cancel
                    cancelRename(nameCell, originalContent);
                }
            });

            input.addEventListener('blur', () => {
                // A small delay to allow the submit event to fire first
                setTimeout(() => cancelRename(nameCell, originalContent), 150);
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    cancelRename(nameCell, originalContent);
                }
            });
        }

        function showRemoveConfirmation(item) {
            console.log(item);
            itemNameSpan.textContent = item.name;
            confirmRemoveBtn.dataset.id = item.id;
            confirmRemoveBtn.dataset.type = item.type;
            toggleModal(removeModal, removeModalContent, true);
            lucide.createIcons();
        }


        function toggleModal(modal, content, show) {
            if (show) {
                modal.classList.remove('hidden');
                setTimeout(() => { // Allow display change to register before starting transition
                    modal.classList.remove('opacity-0');
                    content.classList.remove('scale-95', 'opacity-0');
                    modal.classList.add('flex');
                }, 10);
            } else {
                modal.classList.add('opacity-0');
                content.classList.add('scale-95', 'opacity-0');
                setTimeout(() => { // Wait for transition to finish before hiding
                    modal.classList.add('hidden');
                }, 200);
            }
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
            // Destroy existing Choices.js instance if it exists
            if (elementChoices.choicesInstance) {
                elementChoices.choicesInstance.destroy();
                delete elementChoices.choicesInstance; 
            }

            // Re-add options for all icons from Lucide
            Object.keys(lucide.icons).forEach(item => {
                const iconName = item.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase();
                const option = new Option(iconName, iconName, false, false);
                option.setAttribute('data-value', iconName); // data-value is often used by Choices.js
                elementChoices.append(option);
            });

            const choices = new Choices(elementChoices, {
                searchEnabled: true,
                itemSelectText: '', // Remove "Press to select" text
                shouldSort: true, // Sort options alphabetically
                callbackOnCreateTemplates: function(template) {
                    return {
                        item: (classNames, data) => {
                            return template(`
                                <div class="${classNames.item} ${data.highlighted ? classNames.highlightedState : classNames.itemSelectable}"
                                    data-item data-id="${data.id}" data-value="${data.value}"
                                    ${data.active ? 'aria-selected="true"' : ''}
                                    ${data.disabled ? 'aria-disabled="true"' : ''}>
                                    <div class="flex items-center">
                                        <i data-lucide="${data.value}" class="stroke-2 text-xs w-4 h-4 text-gray-400 mr-2"></i>
                                        <span>${data.label}</span>
                                    </div>
                                </div>
                            `);
                        },
                        choice: (classNames, data) => {
                            return template(`
                                <div class="${classNames.item} ${classNames.itemChoice} ${data.disabled ? classNames.itemDisabled : classNames.itemSelectable}"  data-choice data-id="${data.id}" data-value="${data.value}">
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
                    lucide.createIcons(iconsInChoices);

                    // Enable/Disable Apply button based on selection
                    if (iconSelect.choicesInstance.getValue(true)) { // Check if a value is selected
                        confirmIconChangeBtn.disabled = false;
                    } else {
                        confirmIconChangeBtn.disabled = true;
                    }

                    console.log(elementChoices.choicesInstance.getValue(true));

                }, 0); 
            });

            // Initial rendering of icons for all items and choices
            setTimeout(() => {
                const initialIcons = elementChoices.closest('.choices').querySelectorAll('[data-lucide]');
                lucide.createIcons(initialIcons);
            }, 0);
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

            toggleModal(changeIconModal, changeIconModalContent, true);
        }


        // Renaming
        function cancelRename(cell, originalContent) {
            if (!isRenaming) return; // Prevent multiple cancellations
            cell.innerHTML = originalContent;
            isRenaming = false;
        }

        function showInlineFolderCreator() {
            if (isCreatingFolder) return;
            isCreatingFolder = true;

            const tbody = listContainer.querySelector('tbody');
            if (!tbody) { // Safety check, though it should not be null anymore
                console.error("Could not find table body to create a new folder.");
                isCreatingFolder = false;
                return;
            }

            // Find and remove the "empty" message row if it exists
            const emptyRow = tbody.querySelector('.empty-view-row');
            if (emptyRow) {
                emptyRow.remove();
            }

            const tr = document.createElement('tr');
            tr.id = 'inline-creator-row';
            tr.className = 'bg-blue-50 dark:bg-zink-700/50';
            tr.innerHTML = `
                <td class="px-6 py-2" colspan="5">
                    <form id="inline-creator-form" class="flex items-center gap-3">
                        <i data-lucide="folder" class="h-5 w-5  text-blue-500"></i>
                        <input type="text" name="name" placeholder="New folder name" class="flex-grow bg-transparent focus:outline-none text-sm text-gray-900 dark:text-white" required autocomplete="off">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-1 px-3 rounded-md">Save</button>
                        <button type="button" id="cancel-inline-create" class="text-gray-500 hover:text-gray-800 dark:hover:text-white p-1 rounded-full text-lg">&times;</button>
                    </form>
                </td>`;
            tbody.prepend(tr); 
            lucide.createIcons();
            
            const input = tr.querySelector('input');
            const form = tr.querySelector('#inline-creator-form');
            const cancelButton = tr.querySelector('#cancel-inline-create');
            input.focus();

            form.addEventListener('submit', e => { e.preventDefault(); createFolder(e.target); });
            
            const cancelAction = () => {
                isCreatingFolder = false;
                tr.remove();
                
                if (tbody.rows.length === 0) {
                    renderUI({ folders: [], files: [], breadcrumbs: window.breadcrumbs || [] });
                }
            };
            
            cancelButton.addEventListener('click', cancelAction);
            input.addEventListener('blur', () => {
                
                setTimeout(() => { if (!form.contains(document.activeElement)) cancelAction(); }, 150);
            });
        }

        function renderBreadcrumbs(path) {
            breadcrumbsEl.innerHTML = '';
            // Create the root link that navigates to the base URL
            const rootLink = document.createElement('a');
            rootLink.className = 'hover:text-blue-600';
            rootLink.textContent = 'My Drive';
            rootLink.href = BASE_DOCUMENT_URL;
            breadcrumbsEl.appendChild(rootLink);

            // Create links for each parent folder
            path.forEach(crumb => {
                breadcrumbsEl.insertAdjacentHTML('beforeend', ' <span class="mx-2 text-gray-400">/</span> ');
                const crumbLink = document.createElement('a');
                crumbLink.className = 'hover:text-blue-600';
                crumbLink.textContent = escapeHtml(crumb.name);
                // This is now a standard link, not a JS trigger
                crumbLink.href = `${BASE_DOCUMENT_URL}/${crumb.id}`;
                breadcrumbsEl.appendChild(crumbLink);
            });
        }


        function initialize() {
            
            try {
                const initialData = @json($initialData);

                console.log("InitialData: " + initialData)
                if (initialData && Object.keys(initialData).length > 0) {
                    renderUI(initialData);
                    renderBreadcrumbs(initialData.breadcrumbs || []);
                    currentFolderId = initialData.current_folder ? initialData.current_folder.id : null;
                    
                } else {
                    listContainer.innerHTML = `<p class="p-8 text-center text-gray-500">Could not load initial data from the server.</p>`;
                }
            } catch (error) {
                console.error("Failed to parse initial data from server:", error);
                listContainer.innerHTML = `<p class="p-8 text-center text-red-500">Error: Could not parse initial data.</p>`;
            }
            lucide.createIcons();
        }
        //#endregion
       
        //#region Event listeners

        // Main content click delegation
        listContainer.addEventListener('click', (e) => {
            // Action Table Clicked
            const actionButton = e.target.closest('.action-menu-button');
            const actionItem = e.target.closest('.action-item');

            if (actionButton) {
                e.preventDefault();
                e.stopPropagation();
                const menu = actionButton.nextElementSibling;
                document.querySelectorAll('.action-menu').forEach(m => {
                    if (m !== menu) m.classList.add('hidden');
                });
                menu.classList.toggle('hidden');
                return;
            }

            if (actionItem) {
                e.preventDefault();
                e.stopPropagation();
                const row = actionItem.closest('tr');
                const action = actionItem.dataset.action;
                actionItem.closest('.action-menu').classList.add('hidden');

                const itemId = row.dataset.id;
                const itemName = row.dataset.name;
                const itemType = row.dataset.type;
                 const itemParentId = currentFolderId;

                if (action === 'remove') {
                    
                    showRemoveConfirmation({ id: itemId, name: itemName, type: itemType });
                } else if (action === 'rename') {
                    showInlineRenamer(row)
                } else if(action === 'change-icon'){
                    openChangeIconModal({ id: itemId, name: itemName, icon: row.dataset.icon });
                }
                else if (action === 'move') {
                    openMoveModal({
                    id: row.dataset.id,
                    name: row.dataset.name,
                    type: row.dataset.type,
                    parent_id: currentFolderId
                    });
                } else if (action === 'download') {
                    const downloadUrl = `/storage/${row.dataset.path}/${row.dataset.filename}`;
                    const link = document.createElement('a');
                    link.href = downloadUrl;
                    link.setAttribute('download', itemName);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
                return;
            }
        


            // Files/Folder items
            const row = e.target.closest('tr');
            if (!row) return;

            
            if (e.target.closest('button')) {
                
                e.stopPropagation();
                return;
            }

            if (row.dataset.type === 'folder') {
                window.location.href = `${BASE_DOCUMENT_URL}/${row.dataset.id}`;
            } else if (row.dataset.type === 'file') {
                openFileViewer(row.dataset);
            }
        });
        window.addEventListener('click', (e) => {
            if (!e.target.closest('.action-menu-button')) {
                document.querySelectorAll('.action-menu').forEach(menu => menu.classList.add('hidden'));
            }
        });

        //Delete Confirmation
        cancelRemoveBtn.addEventListener('click', () => toggleModal(removeModal, removeModalContent, false));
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
        cancelIconChangeBtn.addEventListener('click', () => toggleModal(changeIconModal, changeIconModalContent, false));
        

        breadcrumbsEl.addEventListener('click', (e) => {
            const link = e.target.closest('.breadcrumb-link');
            if (link) {
                e.preventDefault();
                const folderId = link.dataset.id;
                fetchContents(folderId === '' ? null : folderId);
            }
        });

        // File Viewer close button
        closeFileViewerBtn.addEventListener('click', () => toggleModal(fileViewerModal, fileViewerModalContent, false));
        fileViewerModal.addEventListener('click', (e) => {
            if (e.target === fileViewerModal) { // Close if clicking on the backdrop
                toggleModal(fileViewerModal, fileViewerModalContent, false);
            }
        });

        // Drag and drop listeners for upload modal
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, e => {
                e.preventDefault();
                e.stopPropagation();
            });
        });
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.add('border-blue-500', 'bg-gray-50', 'dark:bg-zink-600'));
        });
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.remove('border-blue-500', 'bg-gray-50', 'dark:bg-zink-600'));
        });

        dropZone.addEventListener('drop', (e) => {
            fileInput.files = e.dataTransfer.files;
            const event = new Event('change');
            fileInput.dispatchEvent(event);
        });
        dropZone.addEventListener('click', () => fileInput.click());


        
        // Create Items
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                uploadPrompt.classList.add('hidden');
                filePreview.classList.remove('hidden');
                filePreview.classList.add('flex');
                
                previewFilename.textContent = file.name;
                previewFilesize.textContent = formatBytes(file.size);
                previewIcon.setAttribute('data-lucide', getIconForFile(file.name.split('.').pop()));
                lucide.createIcons();
            }
        });

        
        createFolderBtn.addEventListener('click', () => {
            showInlineFolderCreator();
        });

        
        uploadFileBtn.addEventListener('click', () => {
            uploadFileForm.reset();
            uploadStatus.textContent = '';
            filePreview.classList.add('hidden');
            uploadPrompt.classList.remove('hidden');
            toggleModal(uploadFileModal, uploadFileModalContent, true);
        });
        cancelUploadFileBtn.addEventListener('click', () => toggleModal(uploadFileModal, uploadFileModalContent, false));
        uploadFileForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (fileInput.files.length > 0) uploadAndLinkFile(new FormData(uploadFileForm));
        });

        //Move Button
         cancelMoveBtn.addEventListener('click', () => {
            toggleModal(moveItemModal, moveItemModalContent, false);
            itemToMove = null;
            selectedDestinationFolderId = null;
        });

        confirmMoveBtn.addEventListener('click', performMove);
        moveItemModal.addEventListener('click', (e) => {
            if (e.target === moveItemModal) {
                toggleModal(moveItemModal, moveItemModalContent, false);
                itemToMove = null;
                selectedDestinationFolderId = null;
            }
        });

        //#endregion

    
        initialize();
    }
    load(); 
</script>
@endpush
</x-app-layout>
