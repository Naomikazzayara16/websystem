<style>
    .form-input {
        padding-left: 25px;
    }

    #drawer-edit-work-history {
        width: 100%;
    }

    #drawer-add-work-history {
        width: 100%;
    }

    @media (min-width: 768px) {
        #drawer-edit-work-history {
            width: 30%;
        }

        #drawer-add-work-history {
            width: 30%;
        }
    }

    @media (min-width: 1024px) {
        #drawer-edit-work-history {
            width: 30%;
        }

        #drawer-add-work-history {
            width: 30%;
        }
    }
</style>

<!-- CONTENT START-->
<div class="card lg:w-1/2">
    <div class="card-body">
        <table id="work_tables" class="display stripe group" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center">NO</th>
                    <th class="text-center">POSITION</th>
                    <th class="text-center">COMPANY</th>
                    <th class="text-center">START DATE</th>
                    <th class="text-center">END DATE</th>
                    <th class="text-center">SK NUMBER</th>
                    <th class="text-center">ACTION</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="drawer-edit-work-history" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Edit Work History</h4>
        <button id="btn-close-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formEdit3" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <input id="user_guid_edit" type="hidden" name="user_guid_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <label for="position_name_edit" class="inline-block mb-2 text-base font-medium">Position <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('position_name_edit') }}" id="position_name_edit" type="text" name="position_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Position">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="company_name_edit" class="inline-block mb-2 text-base font-medium">Company <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('company_name_edit') }}" id="company_name_edit" type="text" name="company_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Company name">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                        <label for="start_date_edit" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                        <input type="text" name="start_date_edit" id="start_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                        <label for="end_date_edit" class="inline-block mb-2 text-base font-medium">End Date<span class="text-red-400">*</span></label>
                        <input type="text" name="end_date_edit" id="end_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="sk_number_edit" class="inline-block mb-2 text-base font-medium">SK Number</label>
                            <input value="{{ old('sk_number_edit') }}" id="sk_number_edit" type="text" name="sk_number_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="SK number">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="url_file_edit" class="inline-block mb-2 text-base font-medium">File</label>
                            <input id="url_file_edit" name="url_file_edit" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="No file choosen">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-5">
                    <a id="cancelEdit3" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingUpdate3" class="hidden">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="drawer-add-work-history" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Add Work History</h4>
        <button id="btn-close-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formAdd3" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <input id="user_guid" type="hidden" name="user_guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <label for="position_name" class="inline-block mb-2 text-base font-medium">Position <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('position_name') }}" id="position_name" type="text" name="position_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Position">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="company_name" class="inline-block mb-2 text-base font-medium">Company <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('company_name') }}" id="company_name" type="text" name="company_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Company name">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                        <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                        <input type="text" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                        <label for="end_date" class="inline-block mb-2 text-base font-medium">End Date<span class="text-red-400">*</span></label>
                        <input type="text" name="end_date" id="end_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="sk_number" class="inline-block mb-2 text-base font-medium">SK Number</label>
                            <input value="{{ old('sk_number') }}" id="sk_number" type="text" name="sk_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="SK number">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="url_file" class="inline-block mb-2 text-base font-medium">File</label>
                            <input id="url_file" name="url_file" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="No file choosen">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-5">
                    <a id="cancelAdd3" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingAdd3" class="hidden">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- CONTENT END -->

<script src="{{ asset('./assets/libs/jquery/jquery.js') }}"></script>
<!-- Sweet Alerts js -->
<script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
    $(document).ready(function() {
        var access = <?php echo json_encode(session('permission_access')); ?>;
        let pathArray = window.location.pathname.split('/');
        let guid = pathArray[pathArray.length - 1];

        $('#cancelAdd3').attr('href', '/user/edit/' + guid);
        $('#cancelEdit3').attr('href', '/user/edit/' + guid);

        $('#work_tables').DataTable({
            destroy: true,
            processing: true,
            serverside: true,
            paging: true,
            length: false,
            ajax: {
                "url": "/user/" + guid + "/work-history",
                "type": "GET"
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'position_name'
                },
                {
                    data: 'comany_name'
                },
                {
                    data: 'start_date'
                },
                {
                    data: 'end_date'
                },
                {
                    data: 'sk_number'
                },
                {
                    data: null,
                    render: function(data, type, full, meta) {
                        var actionsHtml = '';

                        actionsHtml += '<div class="flex gap-2">'
                        if (access['user']['is_update'] == true) {
                            actionsHtml += '<button data-drawer-target="drawer-edit-work-history" data-guid="' + data['guid'] + '"type="button" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-white hover:bg-green-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="size-4"></i></button>';
                        }

                        if (access['user']['is_delete'] == true)
                            actionsHtml += '<a href="#!" data-guid="' + data['guid'] + '" class="delete-data-position flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-white hover:bg-red-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
                        actionsHtml += '</div>'
                        return actionsHtml;
                    },
                    orderable: false,
                    searchable: false
                },

            ],
            drawCallback: function() {
                lucide.createIcons();
            },
            dom: '<<"flex flex-col md:flex-row justify-between p-2"l<"flex justify-start"f><"flex justify-end p-2"B>>t<"flex justify-between items-center p-2"ip>>',
            initComplete: function() {
                $('.dataTables_filter label').contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $('.dataTables_filter input')
                    .wrap('<div class="relative xl:w-3/6"></div>')
                    .attr('placeholder', 'Search for ...')
                    .before(`
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-600">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            `);
            },
            buttons: access['masterdata']['is_create'] ? [{
                text: '<i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span>',
                className: "text-white transition-all duration-200 ease-linear btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                action: function() {
                    openDrawerAdd();
                }
            }] : [],
            displayLength: 10,
            lengthChange: false
        });

        // $("#work_tables").on('click', '.edit-btn', function() {
        //     const drawer = document.getElementById("drawer-edit-work-history");
        //     const backDrop = document.getElementById('backDropDrawer');
        //     const guid = $(this).data('guid');
        //     $.ajax({
        //         url: 'masterdata/position/edit/' + guid,
        //         method: 'GET',
        //         success: function(response) {
        //             $('#position_name_edit').val(response.data.position_name);
        //             $('#guid_position').val(guid);

        //             backDrop.classList.remove('hidden');
        //             drawer.classList.remove('hidden');
        //         },
        //         error: function(xhr) {
        //             console.error("Error fetching data", xhr);
        //             alert('Failed to fetch data. Please try again.');
        //         }
        //     });
        // });

        // $("#work_tables").on("click", ".delete-data-position", function() {
        //     const guid = $(this).data('guid');
        //     Swal.fire({
        //         title: 'Are you sure?',
        //         text: "You won't be able to revert this!",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonText: 'Yes, delete it!',
        //         cancelButtonText: 'No, cancel!',
        //         customClass: {
        //             confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
        //             cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20',
        //         },
        //         buttonsStyling: false,
        //         showCloseButton: true
        //     }).then(function(result) {
        //         if (result.value) {
        //             document.getElementById('backDropDiv').classList.remove('hidden');
        //             document.getElementById('spinner').classList.remove('hidden');
        //             fetch("masterdata/position/" + guid, {
        //                     method: 'DELETE',
        //                     headers: {
        //                         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        //                     }
        //                 })
        //                 .then(response => {
        //                     console.log(response.json());
        //                 })
        //                 .then(data => {
        //                     document.getElementById('backDropDiv').classList.add('hidden');
        //                     document.getElementById('spinner').classList.add('hidden');
        //                     window.location.href = '/masterdata';
        //                 })
        //                 .catch(error => {
        //                     Swal.fire({
        //                         title: 'Error!',
        //                         text: 'There was a problem deleting your file.',
        //                         icon: 'error',
        //                         customClass: {
        //                             confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
        //                         },
        //                     });
        //                 });
        //         } else {
        //             Swal.fire({
        //                 title: 'Cancelled',
        //                 text: 'Your imaginary file is safe :)',
        //                 icon: 'error',
        //                 customClass: {
        //                     confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
        //                 },
        //                 buttonsStyling: true
        //             })
        //         }
        //     });
        // });

        //LISTENER SUBMIT FORM ADD AND EDIT
        $('#formAdd3').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('loadingAdd3').classList.remove('hidden');

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        $('#formEdit3').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('loadingUpdate3').classList.remove('hidden');

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        //LISTENER CLOSE DRAWER
        $('#drawer-add-work-history').on('click', '#btn-close-add', function(e) {
            e.preventDefault();

            window.location.href = "/user/edit/" + guid;
        });

        $('#drawer-edit-work-history').on('click', '#btn-close-edit', function(e) {
            e.preventDefault();

            window.location.href = "/user/edit/" + guid;
        });

        //FUNCTION
        function openDrawerAdd() {
            const backDrop = document.getElementById('backDropDrawer');
            backDrop.classList.remove('hidden');
            const drawer = document.getElementById('drawer-add-work-history');
            drawer.classList.remove('hidden');
        }
    });
</script>