<x-app-layout>
    @section('title', 'Role')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        #drawerEnd {
            width: 100%;
        }

        #drawer-add {
            width: 100%;
        }

        table.dataTable thead th {
            height: auto !important;
            padding-top: 0.60rem;
            padding-bottom: 0.60rem;
            white-space: normal;
        }

        @media (min-width: 768px) {
            #drawerEnd {
                width: 60%;
            }

            #drawer-add {
                width: 60%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 60%;
            }

            #drawer-add {
                width: 60%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card">
            <div class="card-body">
                <table id="basic_tables" class="table-data display hover group">
                    <thead>
                        <tr>
                            <th style="width: 50px;">NO</th>
                            <th>NAME</th>
                            <th style="width: 10%;">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="drawerEnd" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formEdit" class="flex flex-col h-full" action="{{ route('role.edit.data') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Edit Role Permission</h5>
                <button type="reset" data-drawer-close="drawerEnd"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="xl:col-span-6 mb-6">
                        <label for="role" class="inline-block mb-2 text-base font-medium">Role</label>
                        <input type="text" id="role" name="role" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="" placeholder="Input Role">
                        <input type="hidden" id="guid" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="">
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <h6 class="text-15 font-medium">Permission</h6>
                        <label class="inline-flex items-center">
                            <input type="checkbox" id="checkAll" class="form-checkbox custom-checkbox border border-2 border-red-400 text-red-500">
                            <span class="ml-2 text-custom-500"><strong>Check All</strong></span>
                        </label>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full whitespace-nowrap rounded-lg" id="navigationTable">
                            <thead class="bg-slate-100 dark:bg-zink-600 rounded-lg">
                                <tr>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="no">Permisson</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="create">Create</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Read</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Update</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Delete</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom1</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom2</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom3</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom4</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom5</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all rounded-lg"></tbody>
                        </table>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

                        <button id="buttonEdit" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
            </div>
        </form>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formAdd" class="flex flex-col h-full" action="{{ route('role.add.data') }}" method="POST">
            @csrf
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Add Role Permission</h5>
                <button type="reset" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="xl:col-span-3 mb-3">
                        <label for="role" class="inline-block mb-2 text-base font-medium">Role</label>
                        <input type="text" id="role" name="role" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="" placeholder="Input Role">
                        <input type="hidden" id="guid" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="">
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <h6 class="text-15 font-medium">Permission</h6>
                        <label class="inline-flex items-center">
                            <input type="checkbox" id="checkAll-add" class="form-checkbox custom-checkbox border border-2 border-red-400 text-red-500">
                            <span class="ml-2 text-custom-500"><strong>Check All</strong></span>
                        </label>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full whitespace-nowrap rounded-lg" id="navigationTable">
                            <thead class="bg-slate-100 dark:bg-zink-600 rounded-lg">
                                <tr>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="no">Permisson</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="create">Create</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Read</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Update</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Delete</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom1</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom2</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom3</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom4</th>
                                    <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom5</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all rounded-lg"></tbody>
                        </table>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

                        <button id="buttonAdd" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
            </div>
        </form>
    </div>

    <!-- MODAL FILTER -->
    <div id="viewModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-4/5 md:w-3/5 bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Detail</h5>
                <button data-modal-close="viewModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-2 mb-3">
                        <label for="role" class="inline-block ml-2 text-base font-medium">Role</label>
                    </div>
                    <div class="xl:col-span-2 mb-3">
                        <label for="role" id="label-role" class="inline-block text-base font-medium text-slate-500"></label>
                    </div>
                    <div class="xl:col-span-12 mb-12">
                        <div class="overflow-x-auto">
                            <table class="w-full whitespace-nowrap rounded-lg" id="detailTable">
                                <thead class="bg-slate-100 dark:bg-zink-600 rounded-lg">
                                    <tr>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="no">Permisson</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="create">Create</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Read</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Update</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Delete</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom1</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom2</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom3</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom4</th>
                                        <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom5</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all rounded-lg"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Filter End -->
    <!-- Content End -->


    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        const urlParams = new URLSearchParams(window.location.search);

        $(document).ready(function() {

            initialDataTable(false);

            //EDIT DATA
            $("#basic_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();

                const guid = $(this).data('guid');

                $.ajax({
                    url: '/role-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#role').val(response.data.name);
                        $('#guid').val(response.data.guid);

                        $('#navigationTable tbody').empty();

                        $.each(response.access, function(permission, details) {
                            const row = `
                                <tr>
                                    <td class="px-3.5 py-2.5">${permission}</td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_create ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_create]" ' + (details.is_create ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_read ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_read]" ' + (details.is_read ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_update ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_update]" ' + (details.is_update ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_delete ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_delete]" ' + (details.is_delete ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom1 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom1]" ' + (details.is_custom1 ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom2 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom2]" ' + (details.is_custom2 ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom3 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom3]" ' + (details.is_custom3 ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom4 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom4]" ' + (details.is_custom4 ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom5 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom5]" ' + (details.is_custom5 ? 'checked' : '') + '>' : ''}
                                    </td>
                                </tr>
                            `;
                            $('#navigationTable tbody').append(row);
                        });

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawerEnd', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            //VIEW DATA
            $("#basic_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                viewData(guid);
            });

            //DELETE DATA
            $("#basic_tables").on("click", ".delete-data", function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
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
                        fetch("role-list/" + guid, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                document.getElementById('backDropDiv').classList.add('hidden');
                                document.getElementById('spinner').classList.add('hidden');
                                window.location.href = '/role-list';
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
            });

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");

                $.ajax({
                    url: 'role-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#role').val(response.data.name);
                        $('#guid').val(response.data.guid);

                        $('#navigationTable tbody').empty();

                        $.each(response.access, function(permission, details) {
                            const row = `
                                <tr>
                                    <td class="px-3.5 py-2.5">${permission}</td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_create ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_create]" ' + (details.is_create ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_read ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_read]" ' + (details.is_read ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_update ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_update]" ' + (details.is_update ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_delete ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_delete]" ' + (details.is_delete ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom1 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom1]" ' + (details.is_custom1 ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom2 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom2]" ' + (details.is_custom2 ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom3 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom3]" ' + (details.is_custom3 ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom4 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom4]" ' + (details.is_custom4 ? 'checked' : '') + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom5 ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom5]" ' + (details.is_custom5 ? 'checked' : '') + '>' : ''}
                                    </td>
                                </tr>
                            `;
                            $('#navigationTable tbody').append(row);
                        });

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawerEnd', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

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
                        fetch("role-list/" + guid, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                document.getElementById('backDropDiv').classList.add('hidden');
                                document.getElementById('spinner').classList.add('hidden');
                                window.location.href = '/role-list';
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

            if (urlParams.has("view")) {
                const id = urlParams.get("view");

                viewData(id)
            }

            //LISTENER SUBMIT FORM ADD AND EDIT
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            document.getElementById('checkAll').addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            document.getElementById('checkAll-add').addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            //FUNCTION
            function viewData(guid) {
                $.ajax({
                    url: 'role-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#label-role').text(response.data.name);
                        $('#guid').val(response.data.guid);

                        $('#detailTable tbody').empty();

                        $.each(response.access, function(permission, details) {
                            const row = `
                                <tr>
                                    <td class="px-3.5 py-2.5">${permission}</td>
                                    <td class="px-3.5 py-2.5 flex justify-center items-center">
                                        ${details.has_create ? '<input type="checkbox" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_create]" ' + (details.is_create ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        ${details.has_read ? '<input type="checkbox" class="border rounded-sm size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_read]" ' + (details.is_read ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        ${details.has_update ? '<input type="checkbox" class="border rounded-sm size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_update]" ' + (details.is_update ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        ${details.has_delete ? '<input type="checkbox" class="border rounded-sm size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_delete]" ' + (details.is_delete ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        ${details.has_custom1 ? '<input type="checkbox" class="border rounded-sm size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom1]" ' + (details.is_custom1 ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        ${details.has_custom2 ? '<input type="checkbox" class="border rounded-sm size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom2]" ' + (details.is_custom2 ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        ${details.has_custom3 ? '<input type="checkbox" class="border rounded-sm size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom3]" ' + (details.is_custom3 ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        ${details.has_custom4 ? '<input type="checkbox" class="border rounded-sm size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom4]" ' + (details.is_custom4 ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        ${details.has_custom5 ? '<input type="checkbox" class="border rounded-sm size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="permissions[' + permission + '][is_custom5]" ' + (details.is_custom5 ? 'checked' : '') + ' disabled>' : ''}
                                    </td>
                                </tr>
                            `;
                            $('#detailTable tbody').append(row);
                        });

                        document.body.classList.add("overflow-hidden");
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });

                toggleElementState('viewModal', true, 0);
            }

            function initialDataTable(isFilter) {
                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverside: true,
                    paging: true,
                    length: false,
                    order: [],
                    ajax: {
                        "url": "{{ route('role.get.data') }}",
                        "type": "GET",
                        "data": {

                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            orderable: false,
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['role']['is_read'] == true) {
                                    html += '<a href="' + window.location.href + '?view=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" data-modal-target="viewModal" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i></a>';
                                }
                                if (access['role']['is_update'] == true) {
                                    html += '<a href="' + window.location.href + '?edit=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" data-drawer-target="drawerEnd" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="pencil" class="size-4"></i></a>';
                                }

                                if (access['role']['is_delete'] == true) {
                                    html += '<a href="' + window.location.href + '?delete=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-red-100 text-red-500 hover:text-red-500 hover:bg-red-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
                                }
                                html += '</div>'

                                return html;
                            },
                            orderable: false,
                            searchable: false
                        },

                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end"B>>t<"flex justify-between items-center"ip>>',
                    buttons: access['role']['is_create'] ? [{
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        },
                        init: function(dt, node, config) {
                            $(node).attr('data-drawer-target', 'drawer-add');
                        }
                    }] : [],
                    initComplete: function() {
                        $('#basic_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                        $('.dataTables_filter label').contents().filter(function() {
                            return this.nodeType === 3;
                        }).remove();
                        $('.dataTables_filter input')
                            .wrap('<div class="relative xl:w-3/6"></div>')
                            .attr('placeholder', 'Search')
                            .addClass('pl-12 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500')
                            .before(`
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.3-4.3"></path>
                                    </svg>
                                </div>
                            `);

                        let wrapper = $('<div id="warpper-scrollbar" class="overflow-x-auto"></div>');
                        $('.table-data').wrap(wrapper);

                        function updateOverflow() {
                            console.log(window.innerWidth);
                            if (window.innerWidth >= 1024) {
                                $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                            } else if (window.innerWidth >= 640) {
                                $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                            }
                        }

                        updateOverflow();
                    },
                    displayLength: 20,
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
            }

            function openDrawerAdd() {

                $.ajax({
                    url: 'role-list/insert',
                    method: 'GET',
                    success: function(response) {
                        $('#navigationTable tbody').empty();

                        $.each(response.data, function(permission, details) {
                            const row = `
                                <tr>
                                    <td class="px-3.5 py-2.5">${details.name}</td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_create ? '<input type="checkbox" name="permissions[' + details.name + '][is_create]" ' + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_read ? '<input type="checkbox" name="permissions[' + details.name + '][is_read]" ' + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_update ? '<input type="checkbox" name="permissions[' + details.name + '][is_update]" ' + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_delete ? '<input type="checkbox" name="permissions[' + details.name + '][is_delete]" '+ '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom1 ? '<input type="checkbox" name="permissions[' + details.name + '][is_custom1]" ' + '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom2 ? '<input type="checkbox" name="permissions[' + details.name + '][is_custom2]" '+ '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom3 ? '<input type="checkbox" name="permissions[' + details.name + '][is_custom3]" '+ '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom4 ? '<input type="checkbox" name="permissions[' + details.name + '][is_custom4]" '+ '>' : ''}
                                    </td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        ${details.has_custom5 ? '<input type="checkbox" name="permissions[' + details.name + '][is_custom5]" ' + '>' : ''}
                                    </td>
                                </tr>
                            `;
                            $('#navigationTable tbody').append(row);
                        });

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawer-add', true, 0);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            //FOR DRAWER AND MODAL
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
        });
    </script>
    @endpush
</x-app-layout>