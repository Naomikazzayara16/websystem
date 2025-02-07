<style>
    .form-input {
        padding-left: 25px;
    }

    #drawer-edit-skill {
        width: 100%;
    }

    .leaflet-map {
        height: 400px;
    }

    #drawer-add {
        width: 100%;
    }

    @media (min-width: 768px) {
        #drawer-edit-skill {
            width: 30%;
        }

        #drawer-add-skill {
            width: 30%;
        }
    }

    @media (min-width: 1024px) {
        #drawer-edit-skill {
            width: 30%;
        }

        #drawer-add-skill {
            width: 30%;
        }
    }
</style>

<!-- CONTENT START-->
<div class="card lg:w-1/2">
    <div class="card-body">
        <table id="skill_tables" class="display stripe group" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center">NO</th>
                    <th class="text-center">SKILL</th>
                    <th class="text-center">LEVEL</th>
                    <th class="text-center">DESCRIPTION</th>
                    <th class="text-center">ACTION</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="drawer-edit-skill" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Edit Skill</h4>
        <button id="btn-close-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formEdit2" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                        <input id="user_guid_edit" type="hidden" name="user_guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <label for="skill_edit" class="inline-block mb-2 text-base font-medium">Skill <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('skill_edit') }}" id="skill_edit" type="text" name="skill_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Skill">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <label for="level_edit" class="inline-block mb-2 text-base font-medium">Level<span class="text-red-400">*</span></label>
                        <div class="flex flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <input id="beginner_edit" name="level_edit" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="beginner" checked>
                                <label for="radioInline1" class="align-middle">
                                    Beginner
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="intermediate_edit" name="level_edit" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="intermediate">
                                <label for="intermediate_edit" class="align-middle">
                                    Intermediate
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="advanced_edit" name="level_edit" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="advanced">
                                <label for="advanced_edit" class="align-middle">
                                    Advanced
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="fluent_edit" name="level_edit" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="advanced">
                                <label for="fluent_edit" class="align-middle">
                                    Fluent
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                        <label for="notes_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                            <textarea name="notes_edit" id="notes_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="textArea" rows="3"></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <a id="cancelEdit2" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingUpdate2" class="hidden">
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

<div id="drawer-add-skill" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Add Skill</h4>
        <button id="btn-close-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formAdd2" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                        <input id="user_guid" type="hidden" name="user_guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <label for="skill" class="inline-block mb-2 text-base font-medium">Skill <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('skill') }}" id="skill" type="text" name="skill" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Skill">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <label for="level" class="inline-block mb-2 text-base font-medium">Level<span class="text-red-400">*</span></label>
                        <div class="flex flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <input id="beginner" name="level" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="beginner" checked>
                                <label for="radioInline1" class="align-middle">
                                    Beginner
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="intermediate" name="level" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="intermediate">
                                <label for="intermediate" class="align-middle">
                                    Intermediate
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="advanced" name="level" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="advanced">
                                <label for="advanced" class="align-middle">
                                    Advanced
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="fluent" name="level" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="advanced">
                                <label for="fluent" class="align-middle">
                                    Fluent
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-3">
                    <div class="xl:col-span-12 mb-3">
                        <div>
                        <label for="level" class="inline-block mb-2 text-base font-medium">Description</label>
                            <textarea name="notes" id="notes" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="textArea" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-5">
                    <a id="cancelAdd2" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingAdd2" class="hidden">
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

        $('#cancelAdd2').attr('href', '/user/edit/' + guid);
        $('#cancelEdit2').attr('href', '/user/edit/' + guid);

        $('#skill_tables').DataTable({
            destroy: true,
            processing: true,
            serverside: true,
            paging: true,
            length: false,
            ajax: {
                "url": "/user/" + guid + "/skill",
                "type": "GET"
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'skill'
                },
                {
                    data: 'level'
                },
                {
                    data: 'description'
                },
                {
                    data: null,
                    render: function(data, type, full, meta) {
                        var actionsHtml = '';

                        actionsHtml += '<div class="flex gap-2">'
                        if (access['user']['is_update'] == true) {
                            actionsHtml += '<button data-drawer-target="drawer-edit-skill" data-guid="' + data['guid'] + '"type="button" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-white hover:bg-green-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="size-4"></i></button>';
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

        // $("#skill_tables").on('click', '.edit-btn', function() {
        //     const drawer = document.getElementById("drawer-edit-skill");
        //     const backDrop = document.getElementById('backDropDrawer');
        //     const guid = $(this).data('guid');
        //     $.ajax({
        //         url: 'masterdata/position/edit/' + guid,
        //         method: 'GET',
        //         success: function(response) {
        //             $('#skill_edit').val(response.data.skill);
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

        // $("#skill_tables").on("click", ".delete-data-position", function() {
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
        $('#formAdd2').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('loadingAdd2').classList.remove('hidden');

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        $('#formEdit2').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('loadingUpdate2').classList.remove('hidden');

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        //LISTENER CLOSE DRAWER
        $('#drawer-add-skill').on('click', '#btn-close-add', function(e) {
            e.preventDefault();

            window.location.href = "/user/edit/" + guid;
        });

        $('#drawer-edit-skill').on('click', '#btn-close-edit', function(e) {
            e.preventDefault();

            window.location.href = "/user/edit/" + guid;
        });

        //FUNCTION
        function openDrawerAdd() {
            const backDrop = document.getElementById('backDropDrawer');
            backDrop.classList.remove('hidden');
            const drawer = document.getElementById('drawer-add-skill');
            drawer.classList.remove('hidden');
        }
    });
</script>