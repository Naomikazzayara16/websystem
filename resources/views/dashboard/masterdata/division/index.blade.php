<style>
    .form-input {
        padding-left: 25px;
    }

    #drawer-edit-division {
        width: 100%;
    }

    .leaflet-map {
        height: 400px;
    }

    #drawer-add {
        width: 100%;
    }

    @media (min-width: 768px) {
        #drawer-edit-division {
            width: 30%;
        }

        #drawer-add-division {
            width: 30%;
        }
    }

    @media (min-width: 1024px) {
        #drawer-edit-division {
            width: 30%;
        }

        #drawer-add-division {
            width: 30%;
        }
    }
</style>

<!-- CONTENT START-->
<div class="card lg:w-1/2">
    <div class="card-body">
        <table id="division_tables" class="table-data display stripe group" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center">NO</th>
                    <th class="text-center">NAME</th>
                    <th class="text-center">DEPARTMENT NAME</th>
                    <th class="text-center">HEAD DIVISION</th>
                    <th class="text-center">DESCRIPTION</th>
                    <th class="text-center">ACTION</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="drawer-edit-division" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Edit Division</h4>
        <button id="btn-close-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formEdit3" action="{{ route('masterdata.division.edit.data') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="division_name_edit" class="inline-block mb-2 text-base font-medium">Division Name <span class="text-red-400 ">*</span></label>
                            <input id="guid_division" type="hidden" name="guid_division" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <input value="{{ old('division_name_edit') }}" id="division_name_edit" type="text" name="division_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Division name">
                        </div>
                    </div>
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="department_guid_edit" class="inline-block mb-2 text-base font-medium">Department <span class="text-red-400">*</span></label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid_edit" id="department_guid_edit">
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="head_division_guid_edit" class="inline-block mb-2 text-base font-medium">Head Division<span class="text-red-400">*</span></label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="head_division_guid_edit" id="head_division_guid_edit">
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                            <input type="text" value="{{ old('description_edit') }}" name="description_edit" id="description_edit3" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Description">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <a href="{{ route('masterdata.view.data') }}" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button id="buttonEdit3" type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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

<div id="drawer-add-division" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Add Division</h4>
        <button id="btn-close-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formAdd3" action="{{ route('masterdata.division.add.data') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="division_name" class="inline-block mb-2 text-base font-medium">Division Name <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('division_name') }}" id="division_name" type="text" name="division_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Division name">
                        </div>
                    </div>
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department <span class="text-red-400">*</span></label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid" id="department_guid">
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="head_division_guid" class="inline-block mb-2 text-base font-medium">Head Division</label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="head_division_guid" id="head_division_guid">
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                            <input type="text" value="{{ old('description') }}" name="description" id="description" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Description">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <a href="{{ route('masterdata.view.data') }}" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button id="buttonAdd3" type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
        var elementHeadDivision = document.getElementById('head_division_guid');
        var elementDepartment = document.getElementById('department_guid');
        var elementDepartmentEdit = document.getElementById('department_guid_edit');
        var elementHeadDivisionEdit = document.getElementById('head_division_guid_edit');
        const headDivision = $('#head_division_guid');
        const department = $('#department_guid');
        const departmentEdit = $('#department_guid_edit');
        const headDivisionEdit = $('#head_division_guid_edit');
        var headDivisionSelected = null;
        var departmentSelected = null;
        const urlParams = new URLSearchParams(window.location.search);

        $('#division_tables').DataTable({
            destroy: true,
            processing: true,
            serverside: true,
            paging: true,
            length: false,
            ajax: {
                "url": "{{ route('masterdata.division.get.data') }}",
                "type": "GET"
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'division_name'
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return data['department']['department_name'];

                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {

                        if (data['user'] != null) {
                            return data['user']['name'];
                        } else {
                            return "";
                        }

                    }
                },
                {
                    data: 'description'
                },
                {
                    data: null,
                    render: function(data, type, full, meta) {
                        var actionsHtml = '';

                        actionsHtml += '<div class="flex gap-2">'
                        if (access['masterdata']['is_update'] == true) {
                            actionsHtml += '<a href="' + window.location.href + '?edit=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-yellow-500 hover:bg-yellow-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="pencil" class="size-4"></i></a>';
                        }
                        if (access['masterdata']['is_delete'] == true) {
                            actionsHtml += '<a href="' + window.location.href + '?delete-division=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="delete-data-division flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-red-500 hover:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
                        }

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
                    .addClass('pl-12 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500')
                    .before(`
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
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
            },
            buttons: access['masterdata']['is_create'] ? [{
                text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                className: "text-white transition-all duration-200 ease-linear btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                action: function(e, dt, node, config) {
                    openDrawerAdd();
                }
            }] : [],
            displayLength: 10,
            lengthChange: false
        });

        $('.dataTables_filter input').css({
            'padding-left': '2.5rem',
            'padding-right': '2.5rem',
            'height': '2.5rem',
            'line-height': '2.5rem'
        });

        $("#division_tables").on('click', '.edit-btn', function(e) {
            e.preventDefault();
            const drawer = document.getElementById("drawer-edit-division");
            const backDrop = document.getElementById('backDropDrawer');
            const guid = $(this).data('guid');
            $.ajax({
                url: 'masterdata/division/edit/' + guid,
                method: 'GET',
                success: function(response) {
                    $('#division_name_edit').val(response.data.division_name);
                    $('#guid_division').val(guid);
                    $('#description_edit3').val(response.data.description);

                    headDivisionSelected = response.data.user != null ? response.data.user.guid : "";
                    departmentSelected = response.data.department_guid;
                    listDepartment("edit");
                    listUser("edit");

                    backDrop.classList.remove('hidden');
                    document.body.classList.add("overflow-hidden");
                    drawer.classList.remove('hidden');
                },
                error: function(xhr) {
                    console.error("Error fetching data", xhr);
                    alert('Failed to fetch data. Please try again.');
                }
            });
        });

        $("#division_tables").on("click", ".delete-data-division-division", function(e) {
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
                showCloseButton: true
            }).then(function(result) {
                if (result.value) {
                    document.getElementById('backDropDiv').classList.remove('hidden');
                    document.getElementById('spinner').classList.remove('hidden');
                    fetch("masterdata/division/" + guid, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => {
                            console.log(response.json());
                        })
                        .then(data => {
                            document.getElementById('backDropDiv').classList.add('hidden');
                            document.getElementById('spinner').classList.add('hidden');
                            window.location.href = '/masterdata';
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
                } else {
                    Swal.fire({
                        title: 'Cancelled',
                        text: 'Your imaginary file is safe :)',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                        },
                        buttonsStyling: true
                    })
                }
            });
        });

        if (urlParams.has("add")) {
            openDrawerAdd();
        }

        if (urlParams.has("edit")) {
            const drawer = document.getElementById("drawer-edit-division");
            const guid = urlParams.get("edit");
            $.ajax({
                url: 'masterdata/division/edit/' + guid,
                method: 'GET',
                success: function(response) {
                    $('#division_name_edit').val(response.data.division_name);
                    $('#guid_division').val(guid);
                    $('#description_edit3').val(response.data.description);

                    headDivisionSelected = response.data.user != null ? response.data.user.guid : "";
                    departmentSelected = response.data.department_guid;
                    listDepartment("edit");
                    listUser("edit");

                    document.getElementById('backDropDrawer').classList.remove('hidden');
                    document.body.classList.add("overflow-hidden");
                    drawer.classList.remove('hidden');
                },
                error: function(xhr) {
                    console.error("Error fetching data", xhr);
                    alert('Failed to fetch data. Please try again.');
                }
            });
        }

        if (urlParams.has("delete-division")) {
            const guid = urlParams.get("delete-division");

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
                showCloseButton: true
            }).then(function(result) {
                if (result.value) {
                    document.getElementById('backDropDiv').classList.remove('hidden');
                    document.getElementById('spinner').classList.remove('hidden');
                    fetch("masterdata/division/" + guid, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => {
                            console.log(response.json());
                        })
                        .then(data => {
                            document.getElementById('backDropDiv').classList.add('hidden');
                            document.getElementById('spinner').classList.add('hidden');
                            window.location.href = '/masterdata';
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
                } else {
                    Swal.fire({
                        title: 'Cancelled',
                        text: 'Your imaginary file is safe :)',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                        },
                        buttonsStyling: true
                    })
                }
            });
        }

        //LISTENER SUBMIT FORM ADD AND EDIT
        $('#formAdd3').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('loadingAdd3').classList.remove('hidden');
            $('#buttonAdd3').prop('disabled', true);

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        $('#formEdit3').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('loadingUpdate3').classList.remove('hidden');
            $('#buttonEdit3').prop('disabled', true);

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        //LISTENER CLOSE DRAWER
        $('#drawer-add-division').on('click', '#btn-close-add', function(e) {
            e.preventDefault();

            window.location.href = "{{ route('masterdata.view.data')}}";
        });

        $('#drawer-edit-division').on('click', '#btn-close-edit', function(e) {
            e.preventDefault();

            window.location.href = "{{ route('masterdata.view.data')}}";
        });

        // RENDER CHOICES HEAD DEPARTMENT
        const initialChoicesInstance = new Choices(headDivision[0], {
            placeholderValue: 'Select Head Division',
            searchEnabled: true,
        });
        headDivision.data('choices', initialChoicesInstance);

        const initialChoicesInstance2 = new Choices(headDivisionEdit[0], {
            placeholderValue: 'Select Head Division',
            searchEnabled: true,
        });
        headDivisionEdit.data('choices', initialChoicesInstance2);

        //FUNCTION
        function openDrawerAdd() {
            const backDrop = document.getElementById('backDropDrawer');
            backDrop.classList.remove('hidden');
            document.body.classList.add("overflow-hidden");
            const drawer = document.getElementById('drawer-add-division');
            listDepartment("add");
            listUser("add");
            drawer.classList.remove('hidden');
        }

        function listUser(tipe) {
            headDivision.empty();
            headDivisionEdit.empty();

            $.ajax({
                url: '/user/list',
                method: 'GET',
                success: function(response) {
                    response.data.forEach(function(user) {
                        const option = new Option(user.name, user.guid, false, false);
                        if (tipe === "add") {
                            headDivision.append(option);
                        } else if (tipe === "edit") {
                            headDivisionEdit.append(option);
                        }
                    });

                    if (tipe == "add") {
                        // Inisialisasi ulang Choices
                        const $element = $(elementHeadDivision);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(headDivision[0], {
                            placeholderValue: 'Select Head Division',
                            searchEnabled: true,
                            removeItemButton: true
                        });
                        headDivision.data('choices', newChoicesInstance);
                    } else if (tipe == "edit") {
                        // Inisialisasi ulang Choices

                        const $element = $(elementHeadDivisionEdit);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(headDivisionEdit[0], {
                            placeholderValue: 'Select Head Division',
                            searchEnabled: true,
                            removeItemButton: true
                        });
                        headDivisionEdit.data('choices', newChoicesInstance);

                        if (headDivisionSelected) {
                            const choicesInstance = headDivisionEdit.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(headDivisionSelected.toString());
                            }
                        }
                    }
                },
                error: function(xhr) {
                    alert('Failed to fetch data. Please try again.');
                }
            });
        }

        function listDepartment(tipe) {
            department.empty();
            departmentEdit.empty();

            $.ajax({
                url: '/masterdata/department/list',
                method: 'GET',
                success: function(response) {
                    response.data.forEach(function(item) {
                        const option = new Option(item.department_name, item.guid, false, false);
                        if (tipe === "add") {
                            department.append(option);
                        } else if (tipe === "edit") {
                            departmentEdit.append(option);
                        }
                    });

                    if (tipe == "add") {
                        // Inisialisasi ulang Choices
                        const $element = $(elementDepartment);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(department[0], {
                            placeholderValue: 'Select Department',
                            searchEnabled: true,
                            removeItemButton: true
                        });
                        department.data('choices', newChoicesInstance);
                    } else if (tipe == "edit") {
                        const $element = $(elementDepartmentEdit);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(departmentEdit[0], {
                            placeholderValue: 'Select Department',
                            searchEnabled: true,
                            removeItemButton: true
                        });
                        departmentEdit.data('choices', newChoicesInstance);

                        if (departmentSelected) {
                            const choicesInstance = departmentEdit.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(departmentSelected.toString());
                            }
                        }
                    }
                },
                error: function(xhr) {
                    alert('Failed to fetch data. Please try again.');
                }
            });
        }

    });
</script>