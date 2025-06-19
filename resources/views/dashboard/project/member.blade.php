<x-app-layout>
    @section('title', 'Member')
    @section('title-right')
    <a href="/project-list/edit/{{ $project_guid }}/integration-list" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></a>
    @endsection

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

        .choices {
            margin-bottom: 0 !important;
        }

        table.dataTable thead th {
            height: auto !important;
            padding-top: 0.60rem;
            padding-bottom: 0.60rem;
            white-space: normal;
        }

        @media (min-width: 768px) {
            #drawer-add {
                width: 25%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 25%;
            }

            #drawer-add {
                width: 25%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nouislider@15.6.0/dist/nouislider.min.css">
    @endpush

    <!-- Content Start -->
    <div>
        <div>
            <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                <li class="group">
                    <a href="/project-list/edit/{{ $project_guid }}" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="edit" class="inline-block mr-1 size-4"></i> <span class="align-middle">Project</span></a>
                </li>
                <li class="group">
                    <a href="/project-list/edit/{{ $project_guid }}/platform-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="tablet-smartphone" class="inline-block mr-1 size-4"></i> <span class="align-middle">Platform</span></a>
                </li>
                <li class="group">
                    <a href="/project-list/edit/{{ $project_guid }}/integration-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="arrow-left-right" class="inline-block mr-1 size-4"></i> <span class="align-middle">Integration</span></a>
                </li>
                <li class="group active">
                    <a href="/project-list/edit/{{ $project_guid }}/member-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="user-2" class="inline-block mr-1 size-4"></i> <span class="align-middle">Member</span></a>
                </li>
                <li class="group">
                    <a href="/project-list/edit/{{ $project_guid }}/progress-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="signal" class="inline-block mr-1 size-4"></i> <span class="align-middle">Progress</span></a>
                </li>
            </ul>
        </div>
        <div class="card rounded-lg overflow-y-auto" id="customerList">
            <div class="card-body rounded-lg">
                <table id="basic_tables" class="table-data w-full display hover group">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 50px;">NO</th>
                            <th>PROJECT</th>
                            <th>PROJECT JOB</th>
                            <th>PIC</th>
                            <th>MAIN MEMBER</th>
                            <th style="width:10%">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500">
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
    <div id="drawerEnd" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formEdit" class="flex flex-col h-full" action="{{ route('project-list.member.edit.data', ['project_guid' => $project_guid]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Edit Member</h5>
                <button type="reset" data-drawer-close="drawerEnd"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                            <input type="text" name="project_name_edit" value="{{ $data->project_name }}" id="project_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                            <input type="hidden" name="project_job_id_past" id="project_job_id_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                            <input type="hidden" name="pic_guid_past" id="pic_guid_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="project_job_id_edit" class="inline-block mb-2 text-base font-medium">Job<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('project_job_id_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_job_id_edit" id="project_job_id_edit">
                                </select>
                                @error('project_job_id_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="pic_guid_edit" class="inline-block mb-2 text-base font-medium">Pic<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('pic_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid_edit" id="pic_guid_edit">
                                </select>
                                @error('pic_guid_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="is_main_member_edit" class="inline-block mb-2 text-base font-medium">Main Member</label>
                                <select value="{{ old('is_main_member_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_member_edit" id="is_main_member_edit">
                                    <option value="true" {{ old('is_main_member_edit') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('is_main_member_edit') ==  "false" || old('is_main_member_edit') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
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
        <form id="formAdd" class="flex flex-col h-full" action="{{ route('project-list.member.add.data', ['project_guid' => $project_guid]) }}" method="POST">
            @csrf
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Add Member</h5>
                <button type="reset" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                            <input type="text" name="project_name" value="{{ $data->project_name }}" id="project_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Job<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('project_job_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_job_id" id="project_job_id">
                                </select>
                                @error('project_job_id')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="pic_guid" class="inline-block mb-2 text-base font-medium">Pic<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('pic_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                </select>
                                @error('pic_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="is_main_member" class="inline-block mb-2 text-base font-medium">Main Member</label>
                                <select value="{{ old('is_main_member') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_member" id="is_main_member">
                                    <option value="true" {{ old('is_main_member') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('is_main_member') ==  "false" || old('is_main_member') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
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
    <!-- MODAL VIEW -->
    <div id="viewModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Detail</h5>
                <button data-modal-close="viewModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <table id="tabledetail" class="w-full ltr:text-left rtl:ext-right">
                    <tbody>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Project Name</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="project_name_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Job</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="job_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">PIC</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="pic_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Main Member</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="is_main_member_view"></label></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- MODAL VIEW -->
    <!-- Content End -->

    @push('page-js')

    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/nouislider@15.6.0/dist/nouislider.min.js"></script>
    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var elementJob = document.getElementById('project_job_id');
            var elementJobEdit = document.getElementById('project_job_id_edit');
            var elementPicEdit = document.getElementById('pic_guid_edit');
            var elementPic = document.getElementById('pic_guid');
            var elementMainMember = document.getElementById('is_main_member');
            var elementMainMemberEdit = document.getElementById('is_main_member_edit');
            const job = $('#project_job_id');
            const jobEdit = $('#project_job_id_edit');
            const pic = $('#pic_guid');
            const picEdit = $('#pic_guid_edit');
            const mainMember = $('#is_main_member');
            const mainMemberEdit = $('#is_main_member_edit');
            var jobSelected = null;
            var picSelected = null;
            var mainSelected = null;
            const project_guid = "{{ $project_guid }}";
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;

            failedInsert();
            failedEdit();

            //RENDER CHOICES
            if (elementMainMember) {
                renderChoices(elementMainMember);
            }

            if (elementMainMemberEdit) {
                renderChoices(elementMainMemberEdit);
            }

            initialDataTable(false);

            //EDIT DATA
            $("#basic_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();

                const id = $(this).data('id');
                const guid = $(this).data('guid');

                $.ajax({
                    url: '/project-list/edit/' + project_guid + '/member-list/view/' + id + '/' + guid,
                    method: 'GET',
                    success: function(response) {
                        console.log(response.data);
                        jobSelected = response.data.project_job_id;
                        picSelected = response.data.pic_guid;
                        $('#project_job_id_past').val(response.data.project_job_id);
                        $('#pic_guid_past').val(response.data.pic_guid);
                        listJob("edit");
                        listUser("edit");

                        const $element = $('#is_main_member_edit');
                        const choicesInstance = $element.data('choices');

                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        // Inisialisasi ulang Choices
                        const newChoicesInstance = new Choices($element[0], {
                            searchEnabled: true
                        });
                        $element.data('choices', newChoicesInstance);

                        if (response.data.is_main_member) {
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue("true");
                            }
                        } else {
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue("false");
                            }
                        }

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawerEnd', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });


            $("#basic_tables").on("click", ".delete-data", function(e) {
                e.preventDefault();
                const id = $(this).data('id');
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

                        fetch("/project-list/edit/" + project_guid + "/member-list/" + id + "/" + guid, {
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
                                window.location.href = "/project-list/edit/" + project_guid + "/member-list";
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

            $("#basic_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const guid = $(this).data('guid');

                viewData(id, guid);
            });

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("view")) {
                const id = urlParams.get("view");
                const guid = urlParams.get("guid");

                viewData(id, guid);
            }

            if (urlParams.has("edit")) {
                const id = urlParams.get("edit");
                const guid = urlParams.get("guid");

                $.ajax({
                    url: '/project-list/edit/' + project_guid + '/member-list/view/' + id + '/' + guid,
                    method: 'GET',
                    success: function(response) {
                        jobSelected = response.data.project_job_id;
                        picSelected = response.data.pic_guid;
                        $('#project_job_id_past').val(response.data.project_job_id);
                        $('#pic_guid_past').val(response.data.pic_guid);
                        listJob("edit");
                        listUser("edit");

                        const $element = $('#is_main_member_edit');
                        const choicesInstance = $element.data('choices');

                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        // Inisialisasi ulang Choices
                        const newChoicesInstance = new Choices($element[0], {
                            searchEnabled: true
                        });
                        $element.data('choices', newChoicesInstance);

                        if (response.data.is_main_member) {
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue("true");
                            }
                        } else {
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue("false");
                            }
                        }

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
                const id = urlParams.get("delete");
                const guid = urlParams.get("guid");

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
                        fetch("/project-list/edit/" + project_guid + "/member-list/" + id + "/" + guid, {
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
                                window.location.href = "/project-list/edit/" + project_guid + "/member-list";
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


            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            //FUNCTION
            function viewData(id, guid) {
                $.ajax({
                    url: '/project-list/edit/' + project_guid + '/member-list/view/' + id + '/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#project_name_view').text(response.data.project.project_name);
                        $('#job_view').text(response.data.project_job.value1);
                        $('#pic_view').text(response.data.project_member.name);
                        $('#is_main_member_view').text(response.data.is_main_member ? 'TRUE' : 'FALSE');

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function initialDataTable(isFilter) {

                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: false,
                    paging: true,
                    length: false,
                    order: [],
                    autoWidth: false,
                    ajax: {
                        "url": "{{ route('project-list.member.get.data', ['project_guid' => $project_guid]) }}",
                        "type": "GET"
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false,
                            className: "text-center"
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project']['project_name'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_job']['value1'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_member'] != null ? data['project_member']['name'] : '-';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['is_main_member'] ? 'TRUE' : 'FALSE';
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['project-project-list']['is_read'] == true) {
                                    html += '<a href="' + window.location.href + '?view=' + data['project_job_id'] + '&guid=' + data['pic_guid'] + '" target="_blank" data-id="' + data['project_job_id'] + '"data-guid="' + data['pic_guid'] + '"class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }

                                if (access['project-project-list']['is_update'] == true) {
                                    html += '<a href="' + window.location.href + '?edit=' + data['project_job_id'] + '&guid=' + data['pic_guid'] + '" target="_blank" data-id="' + data['project_job_id'] + '"data-guid="' + data['pic_guid'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="inline-block size-3"></i> </a>';
                                }

                                if (access['project-project-list']['is_delete'] == true) {
                                    html += '<a href="' + window.location.href + '?delete=' + data['project_job_id'] + '&guid=' + data['pic_guid'] + '" target="_blank" data-id="' + data['project_job_id'] + '"data-guid="' + data['pic_guid'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-red-100 text-red-500 hover:text-red-200 hover:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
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
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f <"#filterBtnWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper"> B>>t<"flex justify-between items-center"ip>>',
                    buttons: access['project-project-list']['is_create'] ? [{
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
                    },
                    displayLength: 7,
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
                listJob("add");
                listUser("add");
                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add', true, 0);
            }

            function listJob(tipe) {
                job.empty();
                jobEdit.empty();

                $.ajax({
                    url: "{{ route('parameter-dropdown-data', ['id' => '7']) }}",
                    method: 'GET',
                    data: {
                        'id' : 7
                    },
                    success: function(response) {
                        job.append(new Option('', undefined, false, false));
                        jobEdit.append(new Option('', undefined, false, false));
                        response.data.forEach(function(platforms) {
                            const option = new Option(platforms.value1, platforms.id, false, false);
                            const option1 = new Option(platforms.value1, platforms.id, false, false);

                            if (tipe == "add") {
                                job.append(option);
                            } else {
                                jobEdit.append(option1);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementJob);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(job[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Job Member'
                            });

                            job.data('choices', newChoicesInstance);

                            if (failedData['project_job_id']) {
                                const choicesInstance = job.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['project_job_id'].toString());
                                }
                            }
                        } else {
                            // Inisialisasi ulang Choices
                            const $element2 = $(elementJobEdit);
                            const choicesInstance2 = $element2.data('choices');
                            if (choicesInstance2) {
                                choicesInstance2.destroy();
                            }

                            const newChoicesInstance2 = new Choices(jobEdit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Job Member'
                            });

                            jobEdit.data('choices', newChoicesInstance2);

                            if (jobSelected) {
                                const choicesInstance = jobEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(jobSelected.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listUser(tipe) {
                pic.empty();
                picEdit.empty();

                $.ajax({
                    url: '/employee-list/list',
                    method: 'GET',
                    success: function(response) {
                        pic.append(new Option('', undefined, false, false));
                        picEdit.append(new Option('', undefined, false, false));
                        response.data.forEach(function(user) {
                            const option = new Option(user.name, user.guid, false, false);
                            if (tipe === "add") {
                                pic.append(option);
                            } else if (tipe === "edit") {
                                picEdit.append(option);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementPic);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(pic[0], {
                                placeholderValue: 'Select PIC',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            pic.data('choices', newChoicesInstance);

                            if (failedData['pic_guid']) {
                                const choicesInstance = pic.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['pic_guid'].toString());
                                }
                            }
                        } else if (tipe == "edit") {
                            // Inisialisasi ulang Choices

                            const $element = $(elementPicEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(picEdit[0], {
                                placeholderValue: 'Select PIC',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            picEdit.data('choices', newChoicesInstance);

                            if (picSelected) {
                                const choicesInstance = picEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(picSelected.toString());
                                }
                            }
                        }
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

                const choicesInstance2 = mainMember.data('choices');
                if (choicesInstance2) {
                    choicesInstance2.setChoiceByValue("true");
                }

                $element.data('choices', newChoicesInstance);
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

            function failedInsert(){
                if(failedData){
                    openDrawerAdd();
                }
            }

            function failedEdit(){
                if(failedDataEdit){
                    $('#project_job_id_past').val(failedDataEdit['project_job_id_past']);
                    $('#pic_guid_past').val(failedDataEdit['pic_guid_past']);
                    platformSelected = failedDataEdit['project_development_id_edit'];
                    picSelected = failedDataEdit['pic_guid_edit'];
                    listJob("edit");
                    listUser("edit");

                    document.body.classList.add("overflow-hidden");
                    toggleElementState('drawerEnd', true, 0);
                }
            }
        });
    </script>
    @endpush
</x-app-layout>