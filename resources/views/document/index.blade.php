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
        <div id="list-view-container" class="bg-white dark:bg-zink-700 rounded-lg shadow-md overflow-hidden">
            <!-- Table will be inserted here -->
        </div>
    </div>


    <!-- MODALS SECTION (Kept your existing modals, with minor style adjustments) -->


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
@push('page-js')
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    function load() {
        // CONFIGURATION 
        const BASE_DOCUMENT_URL = "{{ url('document/view') }}";
        const ROUTES = {
            getContents: "{{ route('document-datatable-data', ['folder_guid' => ':folder_guid']) }}",
            createFolder: "{{ route('folders-add-data') }}",
            linkFileToFolder: "{{ route('folders-attach-file', ['folder_guid' => ':folder_guid']) }}",
            uploadImage: "{{ route('files-add-image-data') }}",
            uploadPdf: "{{ route('files-add-pdf-data') }}",
            
        };
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const PDFJS_VIEWER_URL = '{{ asset('assets/libs/pdfjs/web/viewer.html') }}'; // Make sure this path is correct

        // STATE
        let currentFolderId = null;
        let breadcrumbs = [];
        let isCreatingFolder = false;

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


        // --- MODAL HANDLING ---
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


        // --- CORE API & RENDER FUNCTIONS ---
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
                // renderBreadcrumbs(data.breadcrumbs || []);
            } catch (error) {
                console.error('Error fetching contents:', error);
                listContainer.innerHTML = `<p class="text-red-500 p-8 text-center col-span-full">Error loading content. Please try again.</p>`;
            } finally {
                loadingSpinner.style.display = 'none';
            }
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
                    const tr = tbody.insertRow();
                    tr.className = 'bg-white dark:bg-zink-700 border-b dark:border-zink-600 hover:bg-gray-50 dark:hover:bg-zink-600/50 cursor-pointer';
                    tr.dataset.type = 'folder';
                    tr.dataset.id = folder.id;
                    tr.innerHTML = `
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                            <div class="flex items-center gap-2">
                                <span class="flex items-center justify-center h-5 w-5 flex-shrink-0">
                                    <i data-lucide="${escapeHtml(folder.icon)}"class="h-5 w-5 text-blue-500"></i>
                                </span>
                                <span class="truncate min-w-0">${escapeHtml(folder.name)}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">me</td>
                        <td class="px-6 py-4">${formatDate(folder.updated_at)}</td>
                        <td class="px-6 py-4">—</td>
                        <td class="px-3 py-4 text-center"><button class="p-1 rounded-full hover:bg-gray-200 dark:hover:bg-zink-500"><i data-lucide="more-vertical" class="h-4 w-4"></i></button></td>
                    `;
                });

                // Render Files
                data.files.forEach(file => {
                    const tr = tbody.insertRow();
                    tr.className = 'bg-white dark:bg-zink-700 border-b dark:border-zink-600 hover:bg-gray-50 dark:hover:bg-zink-600/50 cursor-pointer';
                    tr.dataset.type = 'file';
                    tr.dataset.url = file.url;
                    
                    tr.dataset.id = file.id;
                    tr.dataset.name = file.source_name;
                    tr.dataset.extension = file.extension;
                    // --- FIXED ROW TEMPLATE ---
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
                        <td class="px-3 py-4 text-center"><button class="p-1 rounded-full hover:bg-gray-200 dark:hover:bg-zink-500"><i data-lucide="more-vertical" class="h-4 w-4"></i></button></td>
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
                    <form id="inline-creator-form" class="flex items-center space-x-3">
                        <i data-lucide="folder" class="h-5 w-5 mr-3 text-blue-500"></i>
                        <input type="text" name="name" placeholder="New folder name" class="flex-grow bg-transparent focus:outline-none text-sm text-gray-900 dark:text-white" required autocomplete="off">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-1 px-3 rounded-md">Save</button>
                        <button type="button" id="cancel-inline-create" class="text-gray-500 hover:text-gray-800 dark:hover:text-white p-1 rounded-full text-lg">&times;</button>
                    </form>
                </td>`;
            tbody.prepend(tr); // This should now work correctly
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

        // --- EVENT LISTENERS ---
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

        // Main content click delegation
        listContainer.addEventListener('click', (e) => {
            const row = e.target.closest('tr');
            if (!row) return;

            // Don't trigger navigation if clicking on the action button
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

        listContainer.addEventListener('click', (e) => {
            const row = e.target.closest('tr');
            if (!row || row.id === 'inline-creator-row') return;
            if (e.target.closest('button')) { 
                e.stopPropagation(); 
                return; 
            }
            
            if (row.dataset.type === 'folder') {
                // This is now a standard navigation
                window.location.href = `${BASE_DOCUMENT_URL}/${row.dataset.id}`;
                
            } else if (row.dataset.type === 'file') {
                // openFileViewer(row.dataset); // This remains dynamic
            }
        });

        //  INITIALIZATION 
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

        initialize();
    
        console.log("test");
    }
    console.log("test2");
    load(); 
</script>
@endpush
</x-app-layout>
