<style>
    .form-input {
        padding-left: 25px;
    }

    #drawer-edit-project-history {
        width: 100%;
    }

    #drawer-add-project-history {
        width: 100%;
    }

    @media (min-width: 768px) {
        #drawer-edit-project-history {
            width: 30%;
        }

        #drawer-add-project-history {
            width: 30%;
        }
    }

    @media (min-width: 1024px) {
        #drawer-edit-project-history {
            width: 30%;
        }

        #drawer-add-project-history {
            width: 30%;
        }
    }
</style>

<!-- CONTENT START-->
<div class="card lg:w-1/2">
    <div class="card-body">
        <table id="project_tables" class="display stripe group" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center">NO</th>
                    <th class="text-center">PROJECT NAME</th>
                    <th class="text-center">YEAR</th>
                    <th class="text-center">PLATFORM</th>
                    <th class="text-center">ROLE</th>
                    <th class="text-center">DESCRIPTION</th>
                    <th class="text-center">ACTION</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="drawer-edit-project-history" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Edit Project History</h4>
        <button id="btn-close-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formEdit4" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <input id="user_guid_edit" type="hidden" name="user_guid_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <label for="project_name_edit" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('project_name_edit') }}" id="project_name_edit" type="text" name="project_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project name">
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
                            <label for="year_edit" class="inline-block mb-2 text-base font-medium">Year<span class="text-red-400">*</span></label>
                            <select value="{{ old('year_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="year_edit" id="year_edit">
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="platform_edit" class="inline-block mb-2 text-base font-medium">Platform<span class="text-red-400">*</span></label>
                            <select value="{{ old('platform_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="platform_edit" id="platform_edit">
                                <option value="mobile">Mobile</option>
                                <option value="web">Web</option>
                                <option value="desktop">Desktop</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="role_edit" class="inline-block mb-2 text-base font-medium">Role<span class="text-red-400">*</span></label>
                            <select value="{{ old('role_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="role_edit" id="role_edit">
                                <option value="Project Manager">Project Manager</option>
                                <option value="Team Member">Team Member</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                            <textarea name="description_edit" id="description_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="textArea" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-5">
                    <a id="cancelEdit4" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingUpdate4" class="hidden">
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

<div id="drawer-add-project-history" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Add Project History</h4>
        <button id="btn-close-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formAdd4" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <input id="user_guid" type="hidden" name="user_guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <label for="project_name" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('project_name') }}" id="project_name" type="text" name="project_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project name">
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
                            <label for="year" class="inline-block mb-2 text-base font-medium">Year<span class="text-red-400">*</span></label>
                            <select value="{{ old('year') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="year" id="year">
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="platform" class="inline-block mb-2 text-base font-medium">Platform<span class="text-red-400">*</span></label>
                            <select value="{{ old('platform') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="platform" id="platform">
                                <option value="mobile">Mobile</option>
                                <option value="web">Web</option>
                                <option value="desktop">Desktop</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="role" class="inline-block mb-2 text-base font-medium">Role<span class="text-red-400">*</span></label>
                            <select value="{{ old('role') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="role" id="role">
                                <option value="Project Manager">Project Manager</option>
                                <option value="Team Member">Team Member</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                            <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                            <textarea name="description" id="description" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="textArea" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-5">
                    <a id="cancelAdd4" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingAdd4" class="hidden">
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
        var elementYear = document.getElementById('year');
        var elementRole = document.getElementById('role');
        var elementPlatform = document.getElementById('platform');
        const yearList = $('#year');
        const platform = $('#platform');
        var currentYear = new Date().getFullYear();

        $('#cancelAdd4').attr('href', '/user/edit/' + guid);
        $('#cancelEdit4').attr('href', '/user/edit/' + guid);

        // RENDER CHOICES YEAR
        if (elementYear) {
            renderChoices(elementYear);
        }

        if (elementRole) {
            renderChoices(elementRole);
        }

        if (elementPlatform) {
           renderChoices(elementPlatform);
        }

        $('#project_tables').DataTable({
            destroy: true,
            processing: true,
            serverside: true,
            paging: true,
            length: false,
            ajax: {
                "url": "/user/" + guid + "/project-history",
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
                            actionsHtml += '<button data-drawer-target="drawer-edit-project-history" data-guid="' + data['guid'] + '"type="button" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-white hover:bg-green-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="size-4"></i></button>';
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

        // $("#project_tables").on('click', '.edit-btn', function() {
        //     const drawer = document.getElementById("drawer-edit-project-history");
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

        // $("#project_tables").on("click", ".delete-data-position", function() {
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
        $('#formAdd4').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('loadingAdd4').classList.remove('hidden');

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        $('#formEdit4').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('loadingUpdate4').classList.remove('hidden');

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        //LISTENER CLOSE DRAWER
        $('#drawer-add-project-history').on('click', '#btn-close-add', function(e) {
            e.preventDefault();

            window.location.href = "/user/edit/" + guid;
        });

        $('#drawer-edit-project-history').on('click', '#btn-close-edit', function(e) {
            e.preventDefault();

            window.location.href = "/user/edit/" + guid;
        });

        //FUNCTION
        function openDrawerAdd() {
            const backDrop = document.getElementById('backDropDrawer');
            backDrop.classList.remove('hidden');
            const drawer = document.getElementById('drawer-add-project-history');
            drawer.classList.remove('hidden');
            yearData();
        }

        function renderChoices(element) {
            const $element = $(element);

            const choicesInstance = $element.data('choices');

            if (choicesInstance) {
                choicesInstance.destroy();
            }

            const newChoicesInstance = new Choices(element, {
                searchEnabled: true,
                shouldSort: false,
            });
            $element.data('choices', newChoicesInstance);
        }

        function yearData() {
            for (var years = currentYear; years >= currentYear - 10; years--) {
                const option = new Option(years, years, false, false);
                yearList.prepend(option);
            }

            // Inisialisasi ulang Choices
            const $element = $(elementYear);
            const choicesInstance = $element.data('choices');
            if (choicesInstance) {
                choicesInstance.destroy();
            }

            const newChoicesInstance = new Choices(yearList[0], {
                searchEnabled: true,
                shouldSort: false,
            });

            yearList.data('choices', newChoicesInstance);
        }
    });
</script>