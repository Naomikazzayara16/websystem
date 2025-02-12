<x-app-layout>
    @section('title', 'User Data')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 25px;
        }

        #drawerEnd {
            width: 100%;
        }

        #drawer-add {
            width: 100%;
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
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                    <table id="basic_tables" class="table-data w-full display stripe group">
                        <thead>
                            <tr class="text-center">
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="name">NO</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="name">NAME</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="department">DEPARTMENT</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="email">EMAIL</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="office">OFFICE</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="status">STATUS</th>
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
        </div>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h4>Add User</h4>
            <button id="btn-close-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formAdd" action="{{ route('hr.user.add.data') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-6">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('name') }}" id="name" type="text" name="name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                            </div>
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400">*</span></label>
                                <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="role_guid" class="inline-block mb-2 text-base font-medium">Role<span class="text-red-400">*</span></label>
                                <select value="{{ old('role_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="role_guid" id="role_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department<span class="text-red-400">*</span></label>
                                <select value="{{ old('department_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid" id="department_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="division_guid" class="inline-block mb-2 text-base font-medium">Division</label>
                                <select value="{{ old('division_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="division_guid" id="division_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="position_guid" class="inline-block mb-2 text-base font-medium">Position<span class="text-red-400">*</span></label>
                                <select value="{{ old('position_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="position_guid" id="position_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Email <span class="text-red-400 ">*</span></label>
                            <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <label for="phone" class="inline-block mb-2 text-base font-medium">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" id="phone" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="status_user_id" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400">*</span></label>
                                <select value="{{ old('status_user_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_user_id" id="status_user_id">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400">*</span></label>
                                <select value="{{ old('status_type_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_type_id" id="status_type_id">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12 mb-3">
                            <label for="generate_password" class="inline-block mb-2 text-base font-medium">Generated Password</label>
                            <div class="flex items-center">
                                <div class="relative inline-block w-10 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                    <input type="checkbox" name="is_generate_password" id="is_generate_password" class="absolute block size-5 transition duration-300 ease-linear border-2 border-slate-200 dark:border-zink-500 rounded-full appearance-none cursor-pointer bg-white/80 dark:bg-zink-600 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-custom-500 dark:checked:border-custom-500 arrow-none after:absolute after:text-slate-500 dark:after:text-zink-200 after:content-['\eb99'] after:text-xs after:inset-0 after:flex after:items-center after:justify-center after:font-remix after:leading-none checked:after:text-custom-500 dark:checked:after:text-custom-500 checked:after:content-['\eb7b']" checked>
                                    <label for="customIconSwitch" class="block h-5 overflow-hidden duration-300 ease-linear border rounded-full cursor-pointer cursor-pointertransition border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-custom-500 peer-checked/published:border-custom-500"></label>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-12 mb-3" id="password_manual">
                            <label for="password" class="inline-block mb-2 text-base font-medium">Password</label>
                            <input type="password" name="password" value="{{ old('password') }}" id="password" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Password">
                        </div>
                        <div class="xl:col-span-12 mb-3">
                            <label for="is_notify_to_email" class="inline-block mb-2 text-base font-medium">Send Registration Data To Email</label>
                            <div class="flex items-center">
                                <div class="relative inline-block w-10 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                    <input type="checkbox" name="is_notify_to_email" id="is_notify_to_email" class="absolute block size-5 transition duration-300 ease-linear border-2 border-slate-200 dark:border-zink-500 rounded-full appearance-none cursor-pointer bg-white/80 dark:bg-zink-600 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-custom-500 dark:checked:border-custom-500 arrow-none after:absolute after:text-slate-500 dark:after:text-zink-200 after:content-['\eb99'] after:text-xs after:inset-0 after:flex after:items-center after:justify-center after:font-remix after:leading-none checked:after:text-custom-500 dark:checked:after:text-custom-500 checked:after:content-['\eb7b']" checked>
                                    <label for="customIconSwitch" class="block h-5 overflow-hidden duration-300 ease-linear border rounded-full cursor-pointer cursor-pointertransition border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-custom-500 peer-checked/published:border-custom-500"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-right justify-end p-4 pb-5 ">
                        <a href="{{ route('hr.user.view.data') }}" type="button" class="mr-2 py-2.5 px-5 text-sm font-medium text-gray-900 bg-white rounded-lg border-2 border-gray-800 border-solid hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                            Cancel
                        </a>

                        <button id="buttonAdd" type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <div id="loadingAdd" class="hidden">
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

    <!-- MODAL FILTER -->
    <div id="defaultModal" modal-center class="hidden fixed flex flex-col transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Modal Heading</h5>
                <button data-modal-close="defaultModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <h5 class="mb-3 text-16">Modal Content</h5>
                <p class="text-slate-500 dark:text-zink-200">They all have something to say beyond the words on the page. They can come across as casual or neutral, exotic or graphic.</p>
            </div>
            <div class="flex items-center justify-between p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Modal Footer</h5>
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

        $(document).ready(function() {
            var elementDepartment = document.getElementById('department_guid');
            var elementDivision = document.getElementById('division_guid');
            var elementPosition = document.getElementById('position_guid');
            var elementRole = document.getElementById('role_guid');
            var elementOffice = document.getElementById('office_guid');
            var elementMaritalStatus = document.getElementById('marital_status');
            var elementAddresType = document.getElementById('is_main_address');
            var elementStatusType = document.getElementById('status_type_id');
            var elementStatusUser = document.getElementById('status_user_id');
            const status_user = $('#status_user_id');
            const department = $('#department_guid');
            const status_type = $('#status_type_id');
            const division = $('#division_guid');
            const position = $('#position_guid');
            const role = $('#role_guid');
            const office = $('#office_guid');
            const address = $('#is_main_address');
            const marital = $('#marital_status');
            const urlParams = new URLSearchParams(window.location.search);

            $('#basic_tables').DataTable({
                destroy: true,
                processing: true,
                serverSide: false,
                paging: true,
                length: false,
                ajax: {
                    "url": "{{ route('hr.user.get.data') }}",
                    "type": "GET",
                    "data": {}
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            let html = '';

                            html += '<div class="flex items-center gap-2">'

                            if (data['url_photo'] != null) {
                                html += '<div class="h-10 rounded-full ring-1 ring-offset-2 ring-slate-200 dark:ring-offset-zink-700 dark:ring-zink-500">'
                                html += '<img src="' + data['url_photo'] + '" alt="" class="h-10 rounded-full"></div>'
                            } else {
                                let inisial = data['name'].substring(0, 2);
                                html += '<div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-custom-900 dark:bg-custom-950">' + inisial + '</div>'
                            }

                            html += '<div class="grow">'
                            html += '<h6 class="mb-1">' + data['name'] + '</h6>'
                            html += '<p class="text-slate-500 dark:text-zink-200">' + (data['nik'] != null ? data['nik'] : "") + '</p>'
                            html += '</div>'

                            return html;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            let html = '';

                            html += '<div class="grow">'
                            html += '<h6 class="mb-1">' + (data['department'] != null ? data['department']['department_name'] : "") + '</h6>'
                            html += '<p class="text-slate-500 dark:text-zink-200">' + (data['position'] != null ? data['position']['position_name'] : "") + '</p>'
                            html += '</div>'

                            return html;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            let html = '';

                            html += '<div class="grow">'
                            html += '<h6 class="mb-1">' + data['email'] + '</h6>'
                            html += '<p class="text-slate-500 dark:text-zink-200">' + (data['role'] != null ? data['role']['name'] : "") + '</p>'
                            html += '</div>'

                            return html;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return data['office'] != null ? data['office']['office_name'] : "";
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            if (data['status_user']['value2'] == null) {
                                return '<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="check-circle" class="size-3 mr-1.5"></i>' + data['status_user']['value1'] + '</span>';
                            } else {
                                return '<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + data['status_user']['value2'] + '; color:' + data['status_user']['value3'] + '"><i data-lucide="' + data['status_user']['icon'] + '"class="size-3 mr-1.5"></i>' + data['status_user']['value1'] + '</span>';
                            }
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            let html = '';

                            html += '<div class="flex gap-2">'
                            if (access['user']['is_read'] == true) {
                                html += '<a href="/user/detail/' + data['guid'] + '" class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-purple-500 hover:bg-purple-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                            }

                            if (access['user']['is_update'] == true) {
                                html += '<a href="/user/edit/' + data['guid'] + '" class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-yellow-500 hover:bg-yellow-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="inline-block size-3"></i> </a>';
                            }

                            if (access['role']['is_delete'] == true) {
                                html += '<a href="' + window.location.href + '?delete=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-red-500 hover:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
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
                dom: '<<"flex flex-col md:flex-row justify-between p-2"l<"flex justify-start"f  <"#filterBtnWrapper">><"flex justify-end p-2"B>>t<"flex justify-between items-center p-2"ip>>',
                buttons: access['user']['is_create'] ? [{
                        text: '<i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span>',
                        className: "btn-filter transition-all duration-200 ease-linear btn bg-slate-100 border-slate-100 text-slate-800 hover:text-white hover:bg-custom-800 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        init: function(api, node, config) {
                            $(node).attr('data-modal-target', 'defaultModal');
                        }
                    },
                    {
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        }
                    }
                ] : [],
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            </div>
                        `);
                    //PENAMBAHAN TOOLTIP    
                    let dt = this.api();

                    let btnFilter = dt.buttons().container().find(".btn-filter");

                    if (btnFilter.length > 0) {
                        tippy(btnFilter[0], {
                            content:"Filter",
                            theme: "light",
                            placement: "top",
                            arrow: true,
                        });

                    }
                    
                    let wrapper = $('<div id="warpper-scrollbar" class="overflow-x-auto"></div>');
                    $('.table-data').wrap(wrapper);

                    function updateOverflow() {
                        if (window.innerWidth >= 1024) {
                            $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                        } else if (window.innerWidth >= 640) {
                            $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                        }
                    }

                    updateOverflow();
                    $("#filterBtnWrapper").addClass('ml-2');
                    $(".btn-filter").appendTo("#filterBtnWrapper");
                    $(".btn-filter").attr('data-modal-target', 'defaultModal');
                },
                displayLength: 6,
                lengthChange: false
            });

            $('.dataTables_filter input').css({
                'padding-left': '2.5rem',
                'padding-right': '2.5rem',
                'height': '2.5rem',
                'line-height': '2.5rem'
            });

            $("#filterBtnWrapper").on("click", ".btn-filter", function () {
                setTimeout(() => {
                    document.getElementById('defaultModal').classList.remove('hidden');
                }, 500);
            });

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
                    showCloseButton: true
                }).then(function(result) {
                    if (result.value) {
                        document.getElementById('backDropDiv').classList.remove('hidden');
                        document.getElementById('spinner').classList.remove('hidden');
                        fetch("user/" + guid, {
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
                                window.location.href = '/user';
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

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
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
                    showCloseButton: true
                }).then(function(result) {
                    if (result.value) {
                        document.getElementById('backDropDiv').classList.remove('hidden');
                        document.getElementById('spinner').classList.remove('hidden');
                        fetch("user/" + guid, {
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
                                window.location.href = '/user';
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
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

                if (!$('#is_generate_password').prop('checked')) {
                    $('#is_generate_password').val("false");
                }

                if (!$('#is_notify_to_email').prop('checked')) {
                    $('#is_notify_to_email').val("false");
                }

                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            //LISTENER CLOSE DRAWER
            $('#drawer-add').on('click', '#btn-close-add', function(e) {
                e.preventDefault();

                window.location.href = "{{ route('hr.user.view.data')}}";
            });

            $('#drawerEnd').on('click', '#btn-close-edit', function(e) {
                e.preventDefault();

                window.location.href = "{{ route('hr.user.view.data')}}";
            });

            //RENDER CHOICES TYPE
            if (elementMaritalStatus) {
                renderChoices(elementMaritalStatus);
            }

            if (elementAddresType) {
                renderChoices(elementAddresType);
            }

            // RENDER CHOICES DIVISION
            const initialChoicesInstance = new Choices(division[0], {
                searchEnabled: true,
                removeItemButton: true
            });
            division.data('choices', initialChoicesInstance);

            //UPDATE LIST DIVISION SESUAI DEPARTMENT
            department.on('change', function() {
                listDivision(department.val());
            });

            address.on('change', function() {
                if ($('#is_main_address').val() == "true") {
                    $('#address_type').val("Main Address");
                } else {
                    $('#address_type').val("Other Address");
                }
            })

            //LISTENER PASSWORD GENERATE
            $('#is_generate_password').on('change', function() {
                console.log($('#is_generate_password').prop('checked'));
                if ($('#is_generate_password').prop('checked') == true) {
                    $('#password_manual').hide();
                } else {
                    $('#password_manual').show();
                }
            });


            //FUNCTION
            function openDrawerAdd() {
                const drawer = document.getElementById('drawer-add');
                document.getElementById('backDropDrawerMain').classList.remove('hidden');
                $('#password_manual').hide();
                $('#address_type').val("Main Address");
                listOffice();
                listRole();
                listDepartment();
                listDivision(department.val());
                listPosition();
                listStatusUser();
                listStatusType();
                document.body.classList.add("overflow-hidden");
                drawer.classList.remove('hidden');
            }

            function listStatusType() {
                status_type.empty();

                $.ajax({
                    url: '/masterdata/status-type/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            status_type.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementStatusType);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            status_type.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(status_type[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select User Type'
                        });

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listStatusUser() {
                status_user.empty();

                $.ajax({
                    url: '/masterdata/status-user/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            status_user.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementStatusUser);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            status_user.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(status_user[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Status User'
                        });

                        status_user.data('choices', newChoicesInstance);

                        if (statusUserSelected) {
                            const choicesInstance = status_user.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(statusUserSelected.toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listDepartment() {
                department.empty();

                $.ajax({
                    url: '/masterdata/department/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(depart) {
                            const option = new Option(depart.department_name, depart.guid, false, false);
                            department.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementDepartment);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(department[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Department'
                        });

                        department.data('choices', newChoicesInstance);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listDivision(department_guid) {
                division.empty();

                $.ajax({
                    url: '/masterdata/division/list/' + department_guid,
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(divisions) {
                            const option = new Option(divisions.division_name, divisions.guid, false, false);
                            division.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementDivision);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(division[0], {
                            searchEnabled: true,
                            removeItemButton: true,
                            placeholderValue: 'Select Division'
                        });

                        division.data('choices', newChoicesInstance);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listOffice() {
                office.empty();

                $.ajax({
                    url: '/masterdata/office/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(office1) {
                            const option = new Option(office1.office_name, office1.guid, false, false);
                            office.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementOffice);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(office[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Office'
                        });

                        office.data('choices', newChoicesInstance);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listPosition() {
                position.empty();

                $.ajax({
                    url: '/masterdata/position/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(positions) {
                            const option = new Option(positions.position_name, positions.guid, false, false);
                            position.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementPosition);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(position[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Position'
                        });

                        position.data('choices', newChoicesInstance);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listRole() {
                role.empty();

                $.ajax({
                    url: '/role/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(roles) {
                            const option = new Option(roles.name, roles.guid, false, false);
                            role.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementRole);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(role[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Role'
                        });

                        role.data('choices', newChoicesInstance);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function renderChoices(element) {
                const $element = $(element);

                const choicesInstance = $element.data('choices');

                if (choicesInstance) {
                    choicesInstance.destroy();
                }

                const newChoicesInstance = new Choices(element, {
                    searchEnabled: false
                });
                $element.data('choices', newChoicesInstance);
            }

            function openModal(){
                document.getElementById("defaultModal").classList.remove("hidden");
            }
        });
    </script>
    @endpush
</x-app-layout>