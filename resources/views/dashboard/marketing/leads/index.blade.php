<x-app-layout>
    @section('title', 'Leads')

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

        .choices {
            margin-bottom: 0 !important;
        }

        @media (min-width: 768px) {
            #drawer-add {
                width: 30%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 30%;
            }

            #drawer-add {
                width: 30%;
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
                            <th style="width: 25%;">NAME</th>
                            <th style="width:10%">TYPE</th>
                            <th style="width:15%">CLIENT</th>
                            <th style="width:10%">NETWORK</th>
                            <th style="width:10%">PIC</th>
                            <th>STATUS</th>
                            <th style="width: 10%;">ACTION</th>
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
                <a class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item-export hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="{{ route('export.leads.data') }}"><i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span></a>
            </li>
        </ul>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formAdd" class="flex flex-col h-full" action="{{ route('leads-list.add.data') }}" method="POST">
            @csrf
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Add Leads</h5>
                <button type="submit" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Number<span class="text-red-400 ">*</span></label>
                                <input value="{{ old('leads_number') }}" id="leads_number" type="text" name="leads_number" class="form-input mb-1 {{ $errors->has('leads_number') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                @error('leads_number')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Name</label>
                            <input type="text" name="leads_name" value="{{ old('leads_name') }}" id="leads_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                            @error('leads_name')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="leads_type" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_type" id="leads_type">
                                </select>
                                @error('leads_type')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="leads_category" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_category" id="leads_category">
                                </select>
                                @error('leads_category')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="leads_top" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_top') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_top" id="leads_top">
                                </select>
                                @error('leads_top')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="leads_status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_status" id="leads_status">
                                </select>
                                @error('leads_status')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                </select>
                                @error('office_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="company_guid" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('company_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid" id="company_guid">
                                </select>
                                @error('company_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="client_guid" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('client_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid" id="client_guid">
                                </select>
                                @error('client_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('pic_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                </select>
                                @error('pic_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="network_guid" class="inline-block mb-2 text-base font-medium">Network<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('network_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="network_guid" id="network_guid">
                                </select>
                                @error('network_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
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
        <div class="w-screen lg:w-[55rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Detail</h5>
                <button data-modal-close="viewModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <p class="text-slate-400 dark:text-slate-200">Code</p>
                <h6 id="code_view"></h6>

                <p class="text-slate-400 dark:text-slate-200 mt-6">Name</p>
                <h6 id="leads_name_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Category</p>
                <h6 id="category_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Type</p>
                <div id="type_view" class="mt-1"></div>

                <p class="mt-4 text-slate-400 dark:text-slate-200">TOP</p>
                <div id="top_view" class="mt-1"></div>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Status</p>
                <div id="status_view" class="mt-1"></div>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Office</p>
                <h6 id="office_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Company</p>
                <h6 id="company_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Client</p>
                <h6 id="client_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">PIC</p>
                <h6 id="pic_view"></h6>

                <p class="mt-4 text-slate-400 dark:text-slate-200">Network</p>
                <h6 id="network_view"></h6>
            </div>
        </div>
    </div>
    <!-- MODAL VIEW -->
    <!-- MODAL IMPORT -->
    <div id="importModal" modal-center class="fixed flex flex-col transition-all duration-300 ease-in-out left-2/4 z-[1050] -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Import Data Leads</h5>
                <button data-modal-close="importModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <div class="mb-4">
                    <a href="https://drive.google.com/uc?id=1jgG-v1EsDv4HU0V2w9e9niYjN4hIqfbr&export=downloads" class="text-green-500 hover:underline">
                        Download Template
                    </a>
                </div>
                <form id="formImport" action="{{ route('import.leads.data') }}" method="POST" enctype="multipart/form-data">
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
            var elementLeadsType = document.getElementById('leads_type');
            var elementLeadsCategory = document.getElementById('leads_category');
            var elementLeadsTop = document.getElementById('leads_top');
            var elementLeadsStatus = document.getElementById('leads_status');
            var elementPic = document.getElementById('pic_guid');
            var elementCompany = document.getElementById('company_guid');
            var elementClient = document.getElementById('client_guid');
            var elementOffice = document.getElementById('office_guid');
            var elementNetwork = document.getElementById('network_guid');
            const leads_type = $('#leads_type');
            const leads_category = $('#leads_category');
            const leads_status = $('#leads_status');
            const leads_top = $('#leads_top');
            const pic = $('#pic_guid');
            const network = $('#network_guid');
            const company = $('#company_guid');
            const client = $('#client_guid');
            const office = $('#office_guid');
            const urlParams = new URLSearchParams(window.location.search);
            var failedData = <?php echo json_encode(session('data_failed')); ?>;

            failedInsert();

            initialDataTable(false);

            $("#basic_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                viewData(guid);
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
                        fetch("/leads-list/" + guid, {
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
                                window.location.href = '/leads-list';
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
                        fetch("/leads-list/" + guid, {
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
                                window.location.href = '/leads-list';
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
                const guid = urlParams.get("view");

                viewData(guid);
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

            // RENDER CHOICES DIVISION
            const initialChoicesInstance = new Choices(client[0], {
                searchEnabled: true,
                removeItemButton: true,
                placeholderValue: "Select Cllent"
            });
            client.data('choices', initialChoicesInstance);

            //UPDATE LIST DIVISION SESUAI DEPARTMENT
            company.on('change', function() {
                listClient(company.val());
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
                        "url": "{{ route('leads-list.get.data') }}",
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


                                html += '<div class="grow">';
                                html += '<h6>' + data['leads_name'] + '</h6>';
                                html += '<p class="text-slate-400 dark:text-slate-200">' + data['office'] != null ? data['office']['office_name'] : '-' + '</p>';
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
                                html += '<p>' + data['leads_type']['value1'] + '</p>'
                                html += '<p class="text-slate-400 dark:text-slate-200">' + data['leads_category']['value1'] + '</p>';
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
                                html += '<p>' + (data['client'] != null ? data['client']['client_name'] : "-") + '</p>'
                                html += '<p class="text-slate-400 dark:text-slate-200">' + (data['company'] != null ? data['company']['company_name'] : "-") + '</p>'
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['network'] != null ? data['network']['network_name'] : "-";
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {

                                let html = '';

                                html += '<div class="grow">'
                                html += '<p>' + (data['leads_pic'] != null ? data['leads_pic']['name'] : "-") + '</p>'
                                html += '<p class="text-slate-400 dark:text-slate-200">' + (data['leads_pic']['position'] != null ? data['leads_pic']['position']['position_name'] : '-') + '</p>';
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                if (data['leads_status']['value3'] == null && data['leads_status']['icon'] != null) {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['leads_status']['icon'] + '"class="size-3 mr-1.5"></i>' + data['leads_status']['value1'] + '</span>';
                                } else if (data['leads_status']['value3'] == null && data['leads_status']['icon'] == null) {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['leads_status']['value1'] + '</span>';
                                } else if (data['leads_status']['value3'] != null && data['leads_status']['icon'] != null) {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + data['leads_status']['value3'] + '; color:' + data['leads_status']['value2'] + '"><i data-lucide="' + data['leads_status']['icon'] + '"class="size-3 mr-1.5"></i>' + data['leads_status']['value1'] + '</span>';
                                } else if (data['leads_status']['value3'] != null && data['leads_status']['icon'] == null) {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + data['leads_status']['value3'] + '; color:' + data['leads_status']['value2'] + '">' + data['leads_status']['value1'] + '</span>';
                                }
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['marketing-leads']['is_read'] == true) {
                                    html += '<a  href="' + window.location.href + '?view=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }

                                if (access['marketing-leads']['is_update'] == true) {
                                    html += '<a href="/leads-list/edit/' + data['guid'] + '" class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-yellow-100 text-yellow-500 hover:text-yello2-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="inline-block size-3"></i> </a>';
                                }

                                if (access['marketing-leads']['is_delete'] == true) {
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
                    buttons: access['marketing-leads']['is_create'] ? [{
                            text: '<i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>',
                            className: "mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10",
                            action: function(e, dt, node, config) {
                                window.location.href = "{{ route('export.leads.data') }}";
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
                        }
                    ] : [],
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

            function viewData(guid) {
                $.ajax({
                    url: '/leads-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#leads_name_view').text(response.data.leads_name);
                        $('#code_view').text(response.data.leads_number);

                        if (response.data.leads_type) {
                            let typeDetail = response.data.leads_type;
                            let typeViewHTML = '';

                            if (typeDetail.value2 == null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                       ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 == null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                      <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        ${typeDetail.value1}
                                    </span>
                                `;
                            }

                            $('#type_view').html(typeViewHTML);
                        } else {
                            $('#type_view').html('-');
                        }

                        if (response.data.leads_status) {
                            let typeDetail = response.data.leads_status;
                            let typeViewHTML = '';

                            if (typeDetail.value2 == null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                       ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 == null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                      <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        ${typeDetail.value1}
                                    </span>
                                `;
                            }

                            $('#status_view').html(typeViewHTML);
                        } else {
                            $('#status_view').html('-');
                        }

                        
                        $('#category_view').text(response.data.leads_category != null ? response.data.leads_category.value1 : '-');

                        if (response.data.leads_top) {
                            let typeDetail = response.data.leads_top;
                            let typeViewHTML = '';

                            if (typeDetail.value2 == null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                       ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 == null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                      <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        ${typeDetail.value1}
                                    </span>
                                `;
                            }

                            $('#top_view').html(typeViewHTML);
                        } else {
                            $('#top_view').html('-');
                        }

                        if (response.data.leads_type) {
                            let typeDetail = response.data.leads_type;
                            let typeViewHTML = '';

                            if (typeDetail.value2 == null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                       ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 == null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                      <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon != null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        <i data-lucide="${typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else if (typeDetail.value2 != null && typeDetail.icon == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        ${typeDetail.value1}
                                    </span>
                                `;
                            }

                            $('#type_view').html(typeViewHTML);
                        } else {
                            $('#type_view').html('-');
                        }

                        lucide.createIcons();

                        $('#company_view').text(response.data.company.company_name);
                        $('#office_view').text(response.data.office.office_name);
                        $('#client_view').text(response.data.client.client_name);
                        $('#pic_view').text(response.data.leads_pic.name);
                        $('#network_view').text(response.data.network.network_name);

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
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
                listLeadsType();
                listLeadsCategory();
                listLeadsTop();
                listLeadsStatus();
                listOffice();
                listCompany();
                listClient();
                listPIC("add");
                listNetwork();

                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add', true, 0);
            }

            function listPIC(tipe) {
                pic.empty();

                $.ajax({
                    url: '/employee-list/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(user) {
                            const option = new Option(user.name, user.guid, false, false);
                            if (tipe === "add") {
                                pic.append(option);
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

                            if (failedData['pic_guid']) {
                            const choicesInstance = pic.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['pic_guid'].toString());
                            }
                        }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listNetwork() {
                network.empty();

                $.ajax({
                    url: '/network-list/list',
                    method: 'GET',
                    success: function(response) {

                        if (response.data != null) {
                            response.data.forEach(function(item) {
                                const option = new Option(item.network_name, item.guid, false, false);
                                network.append(option);
                            });

                            // Inisialisasi ulang Choices
                            const $element = $(elementNetwork);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(network[0], {
                                placeholderValue: 'Select Network',
                                searchEnabled: true
                            });
                            network.data('choices', newChoicesInstance);

                            if (failedData['network_guid']) {
                            const choicesInstance = network.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['network_guid'].toString());
                            }
                        }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeadsType() {
                leads_type.empty();

                $.ajax({
                    url: '/parameter-list/detail/5',
                    method: 'GET',
                    data: {
                        'id' :5 
                    },
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            leads_type.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementLeadsType);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            leads_type.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(leads_type[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Leads Type',
                            shouldSort: false,
                            shouldSortItems: false
                        });

                        leads_type.data('choices', newChoicesInstance);

                        if (failedData['leads_type']) {
                            const choicesInstance = leads_type.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['leads_type'].toString());
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeadsCategory() {
                leads_category.empty();

                $.ajax({
                    url: '/parameter-list/detail/8',
                    method: 'GET',
                    data: {
                        'id' :8
                    },
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            leads_category.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementLeadsCategory);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            leads_category.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(leads_category[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Leads category',
                            shouldSort: false,
                            shouldSortItems: false
                        });

                        leads_category.data('choices', newChoicesInstance);

                        if (failedData['leads_category']) {
                            const choicesInstance = leads_category.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['leads_category'].toString());
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeadsTop() {
                leads_top.empty();

                $.ajax({
                    url: '/parameter-list/detail/6',
                    method: 'GET',
                    data: {
                        'id' :6
                    },
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            leads_top.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementLeadsTop);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            leads_top.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(leads_top[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Leads TOP',
                            shouldSort: false,
                            shouldSortItems: false
                        });

                        leads_top.data('choices', newChoicesInstance);

                        if (failedData['leads_top']) {
                            const choicesInstance = leads_top.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['leads_top'].toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listLeadsStatus() {
                leads_status.empty();

                $.ajax({
                    url: '/parameter-list/detail/15',
                    method: 'GET',
                    data: {
                        'id' :15 
                    },
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            leads_status.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementLeadsStatus);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            leads_status.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(leads_status[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Leads Status',
                            shouldSort: false,
                            shouldSortItems: false
                        });

                        leads_status.data('choices', newChoicesInstance);

                        if (failedData['leads_status']) {
                            const choicesInstance = leads_status.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['leads_status'].toString());
                            }
                        }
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

                        if (failedData['company_guid']) {
                            const choicesInstance = company.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['company_guid'].toString());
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

                        if (failedData['client_guid']) {
                            const choicesInstance = client.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['client_guid'].toString());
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

                        if (failedData['office_guid']) {
                            const choicesInstance = office.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(failedData['office_guid'].toString());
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
                $element.data('choices', newChoicesInstance);
            }

            function listUser() {
                name_user.empty();

                $.ajax({
                    url: '/employee-list/list',
                    method: 'GET',
                    success: function(response) {
                        name_user.append(new Option('', '', false, false));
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

            function failedInsert() {

                if (failedData) {
                    $('#leads_number').val(failedData['leads_number']);
                    $('#leads_name').val(failedData['leads_name']);
                    $('#description').val(failedData['description']);
                    openDrawerAdd();
                }
            }
        });
    </script>
    @endpush
</x-app-layout>