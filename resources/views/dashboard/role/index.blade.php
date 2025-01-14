<x-app-layout>
    @section('title', 'Role')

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
                    @if(session('permission_access')['role']['is_create'] ?? false)
                    <div class="ltr:md:text-end rtl:md:text-start">
                        <a type="button" href="{{ route('role.add.view') }}" class="text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20 rounded-lg add-btn" id="create-btn" \><i class="align-bottom ri-add-line me-1"></i> Add Data</a>
                    </div>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap rounded-lg" id="navigationTable">
                        <thead class="bg-slate-100 dark:bg-zink-600 rounded-lg">
                            <tr>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="no">No</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="role">Role</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Action</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all rounded-lg">
                            @foreach($role as $index => $item)
                                <tr>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">{{ $index + 1 }}</td>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">{{ $item->name }}</td>
                                    <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">@if(session('permission_access')['navbar']['is_update'] ?? false)<a id="open-modal-edit" href="/role/edit/{{ $item->guid }}">
                                        <div class="flex justify-center"><i data-lucide="pencil" class="pr-2 items-center stroke-2 text-vertical-menu-item-font-size text-custom-600"></i>
                                            </a>@endif @if(session('permission_access')['role']['is_delete'] ?? false)<button data-modal-target="#smallModal" data-modal-toggle="modal" type="button" class="open-delete-dialog" data-guid="{{ $item->guid }}"><i data-lucide="trash-2" class="pl-2 items-center stroke-2 text-vertical-menu-item-font-size text-red-600"></i></button>@endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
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
                                <a href="{{ $role->previousPageUrl() }}" class="rounded-sm flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-e-0 border-gray-300 rounded-s-lg  hover:bg-custom-800 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                    <span class="sr-only">Previous</span>
                                    <svg class="w-2.5 h-2.5 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                                    </svg>
                                </a>
                            </li>

                            <!-- Page Numbers -->
                            @foreach ($role->getUrlRange(1, $role->lastPage()) as $page => $url)
                            <li>
                                <a href="{{ $url }}" class="rounded-sm flex items-center hover:bg-custom-800 justify-center px-3 h-8 leading-tight {{ $role->currentPage() == $page ? 'z-10 bg-custom-800 text-white hover:bg-custom-800' : 'text-gray-500 bg-white border border-gray-300 hover:bg-custom-800 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-custom-800 dark:hover:bg-custom-800 dark:hover:bg-custom-800' }}">
                                    {{ $page }}
                                </a>
                            </li>
                            @endforeach

                            <!-- Next Button -->
                            <li>
                                <a href="{{ $role->nextPageUrl() }}" class="rounded-sm flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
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

        $(document).on("click", ".open-delete-dialog", function() {
            const backdrop = document.getElementById("backDropDiv");
            backdrop.classList.remove("hidden");

            var guid = $(this).data('guid');
            $("#deleteForm").attr('action', '/role/' + guid);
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