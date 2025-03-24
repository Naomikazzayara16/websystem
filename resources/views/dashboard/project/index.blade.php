<x-app-layout>
    @section('title', 'Project')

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

        @media (min-width: 768px) {
            #drawer-add {
                width: 35%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 35%;
            }

            #drawer-add {
                width: 35%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <table id="basic_tables" class="table-data w-full display hover group">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 50px;">NO</th>
                            <th style="width: 20%;">NAME</th>
                            <th style="width:10%">TYPE</th>
                            <th style="width:10%">CLIENT</th>
                            <th style="width:10%">COMMERCIAL</th>
                            <th style="width:10%">PIC</th>
                            <th style="width:10%">PM</th>
                            <th>PERIODE</th>
                            <th style="width:10%">PROGRESS</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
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
        <ul id="element-excel" class="absolute z-50 w-full hidden py-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="excelData">
            <li>
                <a id="import-data" class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item-import hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200"><i data-lucide="upload" class="inline-block size-3 mr-1"></i><span>Import</span></a>
            </li>
            <li>
                <a class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item-export hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="{{ route('export.project.data') }}"><i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span></a>
            </li>
        </ul>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5>Add Project</h5>
            <button data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formAdd" action="{{ route('project-list.add.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image">
                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                    <input id="profile-img-file-input" name="url_image" type="file" class="hidden profile-img-file-input">
                                    <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Project Number <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('project_number') }}" id="project_number" type="text" name="project_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Number">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="leads_guid" class="inline-block mb-2 text-base font-medium">Leads</label>
                                <select value="{{ old('leads_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_guid" id="leads_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                            <input type="text" name="project_name" value="{{ old('project_name') }}" id="project_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="project_type" class="inline-block mb-2 text-base font-medium">Project Type<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('project_type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_type" id="project_type">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="project_category" class="inline-block mb-2 text-base font-medium">Project Category<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('project_category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_category" id="project_category">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="project_top" class="inline-block mb-2 text-base font-medium">Project TOP<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('project_top') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_top" id="project_top">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="project_status" class="inline-block mb-2 text-base font-medium">Project Status<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('project_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_status" id="project_status">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="company_guid" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('company_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid" id="company_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="client_guid" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('client_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid" id="client_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="commercial_guid" class="inline-block mb-2 text-base font-medium">Commercial<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('commercial_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="commercial_guid" id="commercial_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('pic_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="pm_guid" class="inline-block mb-2 text-base font-medium">Project Manager<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('pm_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pm_guid" id="pm_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                                <input type="text" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date<span class="text-red-400">*</span></label>
                                <input type="text" name="due_date" id="due_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            </div>
                        </div>
                        <div class="xl:col-span-6" hidden>
                            <div>
                                <label for="end_date" class="inline-block mb-2 text-base font-medium">End Date</label>
                                <input type="text" name="end_date" id="end_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                                <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-add" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                        <button id="buttonAdd" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
    <div id="filterModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Filtering Data</h5>
                <button data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="department_guid" class="inline-block mb-2 text-base font-medium">Name</label>
                            <select value="{{ old('name_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="name_filter" id="name_filter">
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department</label>
                            <select value="{{ old('department_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_filter" id="department_filter">
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="office_filter" class="inline-block mb-2 text-base font-medium">Office</label>
                            <select value="{{ old('office_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_filter" id="office_filter">
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                            <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_filter" id="status_filter">
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                <button type="reset" id="reset-filter" class="text-slate-500 bg-white btn hover:text-slate-500 hover:bg-slate-100 focus:text-slate-500 focus:bg-slate-100 active:text-slate-500 active:bg-slate-100 dark:bg-zink-600 dark:hover:bg-slate-500/10 dark:focus:bg-slate-500/10 dark:active:bg-slate-500/10">Reset</button>
                <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
            </div>
        </div>
    </div>
    <!-- Modal Filter End -->
     <!-- MODAL IMPORT -->
    <div id="importModal" modal-center class="fixed flex flex-col transition-all duration-300 ease-in-out left-2/4 z-[1050] -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Import Data Project</h5>
                <button data-modal-close="importModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <div class="mb-4">
                    <a href="https://drive.google.com/uc?id=1CMmDRm5UARgGrS2M-i_BisMMLUbLVhiI&export=downloads" class="text-green-500 hover:underline">
                        Download Template
                    </a>
                </div>
                <form id="formImport" action="{{ route('import.project.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-5">
                        <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="reset" id="close-modal" data-modal-close="importModal" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>
                        <button id="btn-import" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <div id="loadingImport" class="hidden">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- MODAL IMPORT -->
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        let isOpen = false;

        $(document).ready(function() {
            var elementProjectType = document.getElementById('project_type');
            var elementProjectCategory = document.getElementById('project_category');
            var elementProjectTop = document.getElementById('project_top');
            var elementProjectStatus = document.getElementById('project_status');
            var elementPic = document.getElementById('pic_guid');
            var elementPm = document.getElementById('pm_guid');
            var elementCompany = document.getElementById('company_guid');
            var elementClient = document.getElementById('client_guid');
            var elementOffice = document.getElementById('office_guid');
            var elementCommercial = document.getElementById('commercial_guid');
            var elementLeads = document.getElementById('leads_guid');
            const leads = $('#leads_guid');
            const project_type = $('#project_type');
            const project_category = $('#project_category');
            const project_status = $('#project_status');
            const project_top = $('#project_top');
            const pic = $('#pic_guid');
            const pm = $('#pm_guid');
            const commercial = $('#commercial_guid');
            const company = $('#company_guid');
            const client = $('#client_guid');
            const office = $('#office_guid');
            const urlParams = new URLSearchParams(window.location.search);
            var leadsType = null;
            var leadsCategory = null;
            var leadsTop = null;
            var officeSelected = null;
            var companySelected = null;
            var clientSelected = null;
            var picSelected = null;

            initialDataTable(false);

            $("#filterBtnWrapper").on("click", ".btn-filter", function() {
                setTimeout(() => {
                    document.getElementById('filterModal').classList.remove('hidden');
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

                        fetch("/project-list/" + guid, {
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
                                window.location.href = '/project-list';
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
                        fetch("/project-list/" + guid, {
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
                                window.location.href = '/project-list';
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

            //LISTENER SUBMIT FORM ADD AND EDIT
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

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

            //UPDATE LIST DIVISION SESUAI DEPARTMENT
            // company.on('change', function() {
            //     listClient(company.val());
            // });

            //UPLOADING IMAGE
            document.getElementById('profile-img-file-input').addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.querySelector('.user-profile-image').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });

            $('#formImport').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport').classList.remove('hidden');
                $('#btn-import').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $(document).on('click', '.dropdown-item-import', function(e) {
                e.preventDefault();
                toggleElementState('importModal', true, 0);
            });

            leads.on('change', function() {
                const guid = leads.val();

               if(guid){
                    $.ajax({
                        url: '/leads-list/view/' + guid,
                        method: 'GET',
                        success: function(response) {

                            $('#project_name').val(response.data.leads_name);
                            $('#leads_number').val(response.data.leads_number);
                            $('#guid').val(response.data.guid);

                            officeSelected = response.data.office_guid;
                            companySelected = response.data.company_guid;
                            clientSelected = response.data.client_guid;
                            picSelected = response.data.pic_guid;
                            leadsType = response.data.type_leads_id;
                            leadsTop = response.data.top_leads_id;
                            leadsCategory = response.data.category_leads_id;

                            listProjectType();
                            listProjectCategory();
                            listProjectTop();
                            listProjectStatus();
                            listOffice();
                            listCompany();
                            listClient(companySelected);
                            listPICPM("add");

                            $('#description').val(response.data.description);
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
               }
            });

            //FUNCTION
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
                        "url": "{{ route('project-list.get.data') }}",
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
                                let html = '';

                                html += '<div class="flex items-center gap-4">'

                                if (data['url_image'] != null) {
                                    html += '<div class="w-10 h-10 rounded-full ring-1 ring-offset-2 ring-slate-200 dark:ring-offset-zink-700 dark:ring-zink-500 overflow-hidden">'
                                    html += '<img src="' + data['url_image'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>'
                                } else {
                                    let inisial = data['project_name'].substring(0, 2).toUpperCase();
                                    html += '<div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-custom-900 dark:bg-custom-950">' + inisial + '</div>'
                                }


                                html += '<div class="grow">';
                                html += '<h6>' + data['project_name'] + '</h6>';
                                html += '<p class="text-slate-500 dark:text-zink-200">' + data['office'] != null ? data['office']['office_name'] : '-' + '</p>';
                                html += '</div>';
                                html += '</div>';

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                let html = '';

                                html += '<div class="grow">'
                                html += '<h6>' + data['project_type']['value1'] + '</h6>'
                                html += '<p class="text-slate-500 dark:text-zink-200">' + data['project_category']['value1'] + '</p>';
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                let html = '';
                                html += '<div class="grow">'
                                html += '<h6>' + (data['client'] != null ? data['client']['client_name'] : "-") + '</h6>'
                                html += '<p class="text-slate-500 dark:text-zink-200">' + (data['company'] != null ? data['company']['company_name'] : "-") + '</p>'
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_commercial'] != null ? data['project_commercial']['name'] : "-";
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_pic'] != null ? data['project_pic']['name'] : "-";
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_pm'] != null ? data['project_pm']['name'] : "-";
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return moment(data['start_date']).format('D MMMM YYYY') + '  -  ' + moment(data['due_date']).format('D MMMM YYYY');
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            className: "text-center align-middle",
                            render: function(data, type, row) {
                                let html = '';

                                if (data['progress'] != '0') {
                                    html += '<div class="flex justify-center items-center w-full h-full">';
                                    html += '<div class="w-24 h-3 rounded-full bg-slate-200 dark:bg-zink-600 relative">';
                                    html += '<div class="absolute inset-0 flex justify-center items-center text-[8px] text-white">' + data['progress'] + '%</div>'; // Angka selalu di tengah
                                    html += '<div class="bg-orange-500 h-3 rounded-full" style="width:' + data['progress'] + '%"></div>';
                                    html += '</div>';
                                    html += '</div>';
                                } else {
                                    html += '<div class="flex justify-center items-center w-full h-full">';
                                    html += '<div class="w-24 h-3 rounded-full bg-slate-200 dark:bg-zink-600 text-[8px] text-white flex justify-center items-center">';
                                    html += data['progress'] + '%';
                                    html += '</div>';
                                    html += '</div>';
                                }

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                if (data['project_status']['value2'] == null) {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="check-circle" class="size-3 mr-1.5"></i>' + data['project_status']['value1'] + '</span>';
                                } else {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + data['project_status']['value2'] + '; color:' + (data['project_status']['value3'] == null ? '#FFFFFF' : data['project_status']['value3']) + '"><i data-lucide="' + (data['project_status']['icon'] == null ? 'check-circle' : data['project_status']['icon']) + '"class="size-3 mr-1.5"></i>' + data['project_status']['value1'] + '</span>';
                                }
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['project-project-list']['is_read'] == true) {
                                    html += '<a href="/project-list/detail/' + data['guid'] + '" class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }

                                if (access['project-project-list']['is_update'] == true) {
                                    html += '<a href="/project-list/edit/' + data['guid'] + '" class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="inline-block size-3"></i> </a>';
                                }

                                if (access['project-project-list']['is_delete'] == true) {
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
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f <"#filterBtnWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper"> B>>t<"flex justify-between items-center"ip>>',
                    buttons: access['project-project-list']['is_create'] ? [
                        {
                            text: '<span class="align-middle">Action</span><i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i>',
                            className: "mr-2 btn-excel text-slate-500 dropdown-toggle btn bg-slate-200 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-200 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-custom-100 dark:ring-custom-400/20",
                            action: function(e, dt, node, config) {
                                listExcel();
                            }
                        },
                        {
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

                        $('#excelWrapper').addClass('relative dropdown')
                        $(".btn-excel").appendTo("#excelWrapper");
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

            function listExcel() {
                setTimeout(() => {
                    let dropdown = $('#element-excel');
                    dropdown.appendTo('#excelWrapper');

                    if (isOpen) {
                        dropdown.removeClass('block').addClass('hidden')
                        isOpen = false;
                    } else {
                        dropdown.removeClass('hidden').addClass('block');
                        isOpen = true;
                    }

                }, 100);
            }

            function openDrawerAdd() {
                listLeads();
                listProjectType();
                listProjectCategory();
                listProjectTop();
                listProjectStatus();
                listOffice();
                listCompany();
                listClient();
                listPICPM("add");

                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add', true, 0);
            }

            function listPICPM(tipe) {
                pic.empty();
                pm.empty();
                commercial.empty();

                $.ajax({
                    url: '/employee-list/list',
                    method: 'GET',
                    success: function(response) {
                        commercial.append(new Option('', undefined, false, false));
                        response.data.forEach(function(user) {
                            const option = new Option(user.name, user.guid, false, false);
                            const option2 = new Option(user.name, user.guid, false, false);
                            const option3 = new Option(user.name, user.guid, false, false);
                            if (tipe === "add") {
                                pic.append(option);
                                pm.append(option2);
                                commercial.append(option3);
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
                                placeholderValue: 'Select Pic',
                                searchEnabled: true
                            });
                            pic.data('choices', newChoicesInstance);

                            if (picSelected) {
                                const choicesInstance = pic.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(picSelected.toString());
                                }
                            }

                            const $element2 = $(elementPm);
                            const choicesInstance2 = $element2.data('choices');
                            if (choicesInstance2) {
                                choicesInstance2.destroy();
                            }

                            const newChoicesInstance2 = new Choices(pm[0], {
                                placeholderValue: 'Select PM',
                                searchEnabled: true,
                            });
                            pm.data('choices', newChoicesInstance2);

                            const $element3 = $(elementCommercial);
                            const choicesInstance3 = $element3.data('choices');
                            if (choicesInstance3) {
                                choicesInstance3.destroy();
                            }

                            const newChoicesInstance3 = new Choices(commercial[0], {
                                placeholderValue: 'Select Commercial',
                                searchEnabled: true
                            });
                            commercial.data('choices', newChoicesInstance3);
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProjectType() {
                project_type.empty();

                $.ajax({
                    url: '/parameter-list/detail/5',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            project_type.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementProjectType);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            project_type.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(project_type[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Project Type'
                        });

                        project_type.data('choices', newChoicesInstance);

                        if (leadsType) {
                            const choicesInstance = project_type.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(leadsType.toString());
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProjectCategory() {
                project_category.empty();

                $.ajax({
                    url: '/parameter-list/detail/8',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            project_category.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementProjectCategory);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            project_category.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(project_category[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Project category'
                        });

                        project_category.data('choices', newChoicesInstance);

                        if (leadsCategory) {
                            const choicesInstance = project_category.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(leadsCategory.toString());
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProjectTop() {
                project_top.empty();

                $.ajax({
                    url: '/parameter-list/detail/6',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            project_top.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementProjectTop);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            project_top.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(project_top[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Project TOP'
                        });

                        project_top.data('choices', newChoicesInstance);

                        if (leadsTop) {
                            const choicesInstance = project_top.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(leadsTop.toString());
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeads() {
                leads.empty();

                $.ajax({
                    url: '/leads-list/list',
                    method: 'GET',
                    success: function(response) {

                        if (response.data.length >= 0) {
                            leads.append(new Option('- No Selected -', '', false, false));
                            response.data.forEach(function(item) {
                                const option = new Option(item.leads_name, item.guid, false, false);
                                leads.append(option);
                            });
                        }

                        // Inisialisasi ulang Choices
                        const $element = $(elementLeads);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            leads.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(leads[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Leads',
                            shouldSort: false,
                            shouldSortItems: false
                        });
                        leads.data('choices', newChoicesInstance);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProjectStatus() {
                project_status.empty();

                $.ajax({
                    url: '/parameter-list/detail/4',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            project_status.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementProjectStatus);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            project_status.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(project_status[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Project Status'
                        });
                        project_status.data('choices', newChoicesInstance);

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listCompany() {
                company.empty();

                $.ajax({
                    url: '/company-list/list',
                    method: 'GET',
                    success: function(response) {
                        if (response.data) {
                            response.data.forEach(function(item) {
                                const option = new Option(item.company_name, item.guid, false, false);
                                company.append(option);
                            });
                        }

                        // Inisialisasi ulang Choices
                        const $element = $(elementCompany);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            company.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(company[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Company'
                        });

                        company.data('choices', newChoicesInstance);

                        if (companySelected) {
                            const choicesInstance = company.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(companySelected.toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listClient() {
                client.empty();
                $.ajax({
                    url: '/client-list/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.client_name + ' (' + item.company.company_name + ')', item.guid, false, false);
                            client.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementClient);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(client[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Client'
                        });

                        client.data('choices', newChoicesInstance);

                        if (clientSelected) {
                            const choicesInstance = client.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(clientSelected.toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listOffice() {
                office.empty();

                $.ajax({
                    url: '/masterdata/office-list/list',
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

                        if (officeSelected) {
                            const choicesInstance = office.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(officeSelected.toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function renderChoices(element, placeholder) {
                const $element = $(element);

                const choicesInstance = $element.data('choices');

                if (choicesInstance) {
                    choicesInstance.destroy();
                }

                const newChoicesInstance = new Choices(element, {
                    searchEnabled: false,
                    placeholderValue: placeholder
                });
                $element.data('choices', newChoicesInstance);
            }

            function listUser() {
                name_user.empty();

                $.ajax({
                    url: '/employee-list/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(user) {
                            const option = new Option(user.name, user.guid, false, false);
                            name_user.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementUserFilter);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(name_user[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select User Name'
                        });

                        name_user.data('choices', newChoicesInstance);
                        name_user.data('choices').setChoiceByValue('');
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function openModal() {
                listUser();
                listDepartment();
                listOffice();
                listStatusUser();
                toggleElementState('filterModal', true, 0);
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