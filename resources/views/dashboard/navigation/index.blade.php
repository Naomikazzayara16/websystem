<x-app-layout>
    @section('title', 'Navbar Settings')

    @push('page-css')
    <style></style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <div class="grid grid-cols-1 gap-5 mb-5 xl:grid-cols-2">
                    <div>
                        <div class="relative xl:w-3/6">
                            <input type="text" class="rounded-lg ltr:pl-8 rtl:pr-8 search form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Search for ..." autocomplete="off">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-600">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        </div>
                    </div>
                    @if(session('permission_access')['navbar']['is_create'] ?? false)
                    <div class="ltr:md:text-end rtl:md:text-start">
                        <a type="button" href="{{ route('navbar.add.view') }}" class="text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20 rounded-lg add-btn" id="create-btn" \><i class="align-bottom ri-add-line me-1"></i> Add Data</a>
                    </div>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap rounded-lg" id="navigationTable">
                        <thead class="bg-slate-100 dark:bg-zink-600 rounded-lg">
                            <tr>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="navigation_name">NAVBAR NAME</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="icon">ICON</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="url_path">URL_PATH</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="create">READ</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="create">CREATE</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="update">UPDATE</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="delete">DELETE</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom1">CUSTOM 1</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom2">CUSTOM 2</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom3">CUSTOM 3</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom4">CUSTOM 4</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom5">CUSTOM 5</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="action">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all rounded-lg">
                        </tbody>
                    </table>
                    <div class="noresult" style="display: none">
                        <div class="text-center p-7">
                            <h5 class="mb-2">Sorry! No Result Found</h5>
                            <p class="mb-0 text-slate-500 dark:text-zink-200">We've searched more than 150+ Orders We did not find any orders for you search.</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-4">
                    <div class="flex gap-2 pagination-wrap">
                        <nav aria-label="Page navigation example">
                            <ul class="flex items-center -space-x-px h-8 text-sm">
                                <!-- Previous Button -->
                                <li>
                                    <a href="{{ $data->previousPageUrl() }}" class="rounded-sm flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-e-0 border-gray-300 rounded-s-lg  hover:bg-custom-800 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                        <span class="sr-only">Previous</span>
                                        <svg class="w-2.5 h-2.5 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                                        </svg>
                                    </a>
                                </li>

                                <!-- Page Numbers -->
                                @foreach ($data->getUrlRange(1, $data->lastPage()) as $page => $url)
                                <li>
                                    <a href="{{ $url }}" class="rounded-sm flex items-center hover:bg-custom-800 justify-center px-3 h-8 leading-tight {{ $data->currentPage() == $page ? 'z-10 bg-custom-800 text-white hover:bg-custom-800' : 'text-gray-500 bg-white border border-gray-300 hover:bg-custom-800 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-custom-800 dark:hover:bg-custom-800 dark:hover:bg-custom-800' }}">
                                        {{ $page }}
                                    </a>
                                </li>
                                @endforeach

                                <!-- Next Button -->
                                <li>
                                    <a href="{{ $data->nextPageUrl() }}" class="rounded-sm flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                        <span class="sr-only">Next</span>
                                        <svg class="w-2.5 h-2.5 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </nav>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hidden fixed inset-0 bg-slate-900/40 dark:bg-zink-800/70 z-[1049] backdrop-overlay" id="backDropDiv"></div>
    <div id="smallModal" modal-center="" class="fixed flex flex-col transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 hidden">
        <div class="w-screen md:w-[25rem] bg-white shadow rounded-lg dark:bg-zink-600 flex flex-col h-full">
            <div class="flex justify-end p-4  dark:border-zink-500">
                <button data-modal-close="smallModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="x" class="lucide lucide-x size-5">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="flex flex-col justify-center items-center max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <img src="{{ asset('./assets/images/trash.png') }}" class="w-20 h-20 mb-3" alt="Trash Icon">
                <h4>Sure you want to delete this data?</h5>
            </div>
            <div class="flex items-center justify-center p-4 mt-auto dark:border-zink-500">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="flex items-center justify-center rounded-lg text-custom-400 btn bg-white border-custom-800 text-xl w-60 h-12 px-8 py-4">
                        Yes
                    </button>
                </form>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
         const searchInput = document.querySelector('.search');
        const tableRows = document.querySelectorAll('#navigationTable tbody tr'); // Grab all rows in the table body

        // Event listener for search input
        searchInput.addEventListener('input', function() {
            const searchValue = searchInput.value.toLowerCase();

            tableRows.forEach(row => {
                const rowText = row.innerText.toLowerCase();

                if (rowText.includes(searchValue)) {
                    row.style.display = ''; // Show row if it matches search term
                } else {
                    row.style.display = 'none'; // Hide row if it doesn't match search term
                }
            });
        });
        
        //ADD ROW TABLES
        const data = <?php echo json_encode($data); ?>;

        data.data.sort(function(x, y) {
            return x.order_number - y.order_number;
        });

        function addRow(menu) {
            var rowName = "";
            if (menu.level_sidebar === 1) {
                rowName = `<td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 navigation_name">${menu.is_label ? `<strong>${menu.name.toUpperCase()}</strong>` : menu.name}</td>`;
            } else if (menu.level_sidebar === 2) {
                rowName = `<td class="pl-8 px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 navigation_name">${menu.is_label ? `<strong>${menu.name.toUpperCase()}</strong>` : menu.name}</td>`;
            } else if (menu.level_sidebar === 3) {
                rowName = `<td class="pl-9 px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 navigation_name">${menu.is_label ? `<strong>${menu.name.toUpperCase()}</strong>` : menu.name}</td>`;
            }

            var row = `<tr>
                    ${rowName}
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 icon">${menu.icon ? menu.is_label ? "" : `<i data-lucide="${menu.icon}" class="items-center stroke-2 text-gray-400"> </i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 icon">${menu.url_path ? menu.is_label ? "" : menu.url_path : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_read">${menu.has_read ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${menu.has_create ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_update">${menu.has_update ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_update">${menu.has_delete ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_custom1">${menu.has_custom1 ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_cumstom2">${menu.has_cumstom2 ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_custom3">${menu.has_custom3 ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_custom4">${menu.has_custom4 ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_custom5">${menu.has_custom5 ? menu.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>
                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center action text-sm">@if(session('permission_access')['navbar']['is_update'] ?? false)<a id="open-modal-edit" href="/navbar/edit/${menu.guid}"><div class="flex justify-center"><i data-lucide="pencil" class="pr-2 items-center stroke-2 text-vertical-menu-item-font-size text-custom-600"></i></a>@endif @if(session('permission_access')['navbar']['is_delete'] ?? false)<button data-modal-target="#smallModal" data-modal-toggle="modal" type="button" class="open-delete-dialog" data-guid="${menu.guid}"><i data-lucide="trash-2" class="pl-2 items-center stroke-2 text-vertical-menu-item-font-size text-red-600"></i></button>@endif</div></td>
            </tr>`;

            $('#navigationTable').append(row)
        }

        function addMenu(item) {
            addRow(item);

            if (item.sub_menu && item.sub_menu.length > 0) {
                item.sub_menu.sort(function(x, y) {
                    return x.order_number - y.order_number;
                });
                item.sub_menu.forEach(function(item2) {
                    addMenu(item2);
                });
            }
        }

        data.data.forEach(function(item) {
            addMenu(item);
        });

        $(document).on("click", ".open-delete-dialog", function() {
            const backdrop = document.getElementById("backDropDiv");
            backdrop.classList.remove("hidden");

            var guid = $(this).data('guid');
            $("#deleteForm").attr('action', '/navbar/' + guid);
            $("#smallModal").modal("show");
        });


        //ALERT
        const sessionMessages = {
            success: "{{ session('success', '') }}",
            error: "{{ session('errors', '') }}"
        };

        // Periksa apakah ada pesan sukses
        if (sessionMessages.success) {
            toastr.success(sessionMessages.success, 'Success', {
                closeButton: true,
                progressBar: true,
                timeOut: 5000
            });
        }

        // Periksa apakah ada pesan error
        if (sessionMessages.error) {
            toastr.error(sessionMessages.error, 'Error', {
                closeButton: true,
                progressBar: true,
                timeOut: 5000
            });
        }
    </script>
    @endpush
</x-app-layout>