<x-app-layout>
    @section('title', 'Parameter Detail')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        #drawer-edit-parameter {
            width: 100%;
        }

        #drawer-add {
            width: 100%;
        }

        @media (min-width: 768px) {
            #drawer-edit-parameter {
                width: 30%;
            }

            #drawer-add-parameter {
                width: 30%;
            }
        }

        @media (min-width: 1024px) {
            #drawer-edit-parameter {
                width: 30%;
            }

            #drawer-add-parameter {
                width: 30%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card lg:w-1/2">
            <div class="card-body">
                <table id="paremeter_tables" class="table-data display hover group" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width: 50px;">NO</th>
                            <th>NAME</th>
                            <th>PARAMETER MASTER</th>
                            <th>ICON</th>
                            <th>BACKGROUND COLOR</th>
                            <th>TEXT COLOR</th>
                            <th style="width: 15px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                </table>
            </div>
        </div>

        <div id="drawer-edit-parameter" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Edit Parameter Detil</h5>
                <button data-drawer-close="drawer-edit-parameter"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <form id="formEdit4" action="{{ route('parameter-detail.edit.data') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                        <div class="xl:col-span-12">
                                <div>
                                <input id="id" type="hidden" name="id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                    <label for="value1_edit" class="inline-block mb-2 text-base font-medium">Parameter Master Name <span class="text-red-400 ">*</span></label>
                                    <input value="{{ old('value1_edit') }}" id="value1_edit" type="text" name="value1_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Parameter name">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="parameter_master_id_edit" class="inline-block mb-2 text-base font-medium">Parameter Master<span class="text-red-400 ">*</span></label>
                                    <select value="{{ old('parameter_master_id_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parameter_master_id_edit" id="parameter_master_id_edit">
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="icon_edit" class="inline-block mb-2 text-base font-medium">Icon</label>
                                    <select value="{{ old('icon_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon_edit" id="icon_edit">
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="value2_edit" class="inline-block mb-2 text-base font-medium">Background Color</label>
                                    <input value="{{ old('value2_edit') }}" id="value2_edit" type="text" name="value2_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Background color code">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="value3_edit" class="inline-block mb-2 text-base font-medium">Text Color</label>
                                    <input value="{{ old('value3_edit') }}" id="value3_edit" type="text" name="value3_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Text color code">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                            <div>
                                <label for="order_number_edit" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input type="number" value="{{ old('order_number_edit') }}" name="order_number_edit" id="order_number_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Order number">
                            </div>
                        </div>
                        </div>

                        <div class="flex items-right justify-end gap-2 mt-4">
                            <button type="reset" id="close-drawer" data-drawer-close="drawer-edit-parameter" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                            <button id="buttonEdit4" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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

        <div id="drawer-add-parameter" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Add Parameter Detail</h5>
                <button data-drawer-close="drawer-add-parameter"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <form id="formAdd4" action="{{ route('parameter-detail.add.data') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="value1" class="inline-block mb-2 text-base font-medium">Parameter Master Name <span class="text-red-400 ">*</span></label>
                                    <input value="{{ old('value1') }}" id="value1" type="text" name="value1" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Parameter name">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="parameter_master_id" class="inline-block mb-2 text-base font-medium">Parameter Master<span class="text-red-400 ">*</span></label>
                                    <select value="{{ old('parameter_master_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parameter_master_id" id="parameter_master_id">
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="icon" class="inline-block mb-2 text-base font-medium">Icon</label>
                                    <select value="{{ old('icon') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" id="icon">
                                    </select>
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="value2" class="inline-block mb-2 text-base font-medium">Background Color</label>
                                    <input value="{{ old('value2') }}" id="value2" type="text" name="value2" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Background color code">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                                <div>
                                    <label for="value3" class="inline-block mb-2 text-base font-medium">Text Color</label>
                                    <input value="{{ old('value3') }}" id="value3" type="text" name="value3" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Text color code">
                                </div>
                            </div>
                            <div class="xl:col-span-12">
                            <div>
                                <label for="order_number" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input type="number" value="{{ old('order_number') }}" name="order_number" id="order_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Order number">
                            </div>
                        </div>
                        </div>

                        <div class="flex items-right justify-end gap-2 mt-4">
                            <button type="reset" id="close-drawer" data-drawer-close="drawer-add-parameter" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                            <button id="buttonAdd4" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
                                <th class="py-2 font-semibold ps-0" scope="row">Parameter Name</th>
                                <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="parameter_detail_name_view"></label></td>
                            </tr>
                            <tr>
                                <th class="py-2 font-semibold ps-0" scope="row">Parameter Master</th>
                                <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="parameter_master_view"></label></td>
                            </tr>
                            <tr>
                                <th class="py-2 font-semibold ps-0" scope="row">Icon</th>
                                <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="icon_view"></label></td>
                            </tr>
                            <tr>
                                <th class="py-2 font-semibold ps-0" scope="row">Background Color</th>
                                <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><div class="flex justify-end"><div class="hidden" id="bg_color_view" style="width: 30px; height: 30px; border: 1px solid #ccc;"></div></div></td>
                            </tr>
                            <tr>
                                <th class="py-2 font-semibold ps-0" scope="row">Text Color</th>
                                <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><div class="flex justify-end"><div class="hidden" id="text_color_view" style="width: 30px; height: 30px; border: 1px solid #ccc;"></div></div></td>
                            </tr>
                            <tr>
                                <th class="py-2 font-semibold ps-0" scope="row">Order Number</th>
                                <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="order_number_view"></label></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- MODAL FILTER -->

    </div>
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var elementParam = document.getElementById('parameter_master_id');
            const param = $('#parameter_master_id');
            var elementParamEdit = document.getElementById('parameter_master_id_edit');
            const paramEdit = $('#parameter_master_id_edit');
            var paramSelected = null

            if (elementParam) {
                renderChoices(elementParam);
            }

            if (elementParamEdit) {
                renderChoices(elementParamEdit);
            }

            initialDataTable(false);

            $("#paremeter_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                viewData(id);
            });

            $("#paremeter_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                $.ajax({
                    url: '/parameter-detail/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        $('#value1_edit').val(response.data.value1);
                        $('#value2_edit').val(response.data.value2);
                        $('#value3_edit').val(response.data.value3);
                        $('#icon-edit').val(response.data.icon);
                        $('#order_number_edit').val(response.data.order_number);
                        $('#id').val(response.data.id);
                        paramSelected = response.data.parameter_master_id;
                        listParameterMaster("edit");
                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawer-edit-parameter', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            $("#paremeter_tables").on("click", ".delete-data-parameter", function(e) {
                e.preventDefault();
                const id = $(this).data('id');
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
                        fetch("/parameter-detail/" + id, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                window.location.href = '/parameter-detail';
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

            if (urlParams.has("view")) {
                const id = urlParams.get("view");

                viewData(id);
            }

            if (urlParams.has("edit")) {
                const id = urlParams.get("edit");

                $.ajax({
                    url: '/parameter-detail/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        $('#value1_edit').val(response.data.value1);
                        $('#value2_edit').val(response.data.value2);
                        $('#value3_edit').val(response.data.value3);
                        $('#icon-edit').val(response.data.icon);
                        $('#order_number_edit').val(response.data.order_number);
                        $('#id').val(id);
                        paramSelected = response.data.parameter_master_id;
                        listParameterMaster("edit");
                        
                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawer-edit-parameter', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            if (urlParams.has("delete-parameter-detail")) {
                const id = urlParams.get("delete-parameter-detail");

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
                        fetch("/parameter-detail/" + id, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                window.location.href = '/parameter-detail';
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
            $('#formAdd4').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingAdd4').classList.remove('hidden');
                $('#buttonAdd4').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 100);
            });

            $('#formEdit4').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate4').classList.remove('hidden');
                $('#buttonEdit4').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 100);
            });

             //RENDER CHOICES ICON
             var elementIcon = document.getElementById('icon');
                if (elementIcon) {
                    renderChoicesDefault(elementIcon);
                }

                var elementIconEdit = document.getElementById('icon_edit');
                if (elementIconEdit) {
                    renderChoicesDefault(elementIconEdit);
                }

            //FUNCTION
            function openDrawerAdd() {
                document.body.classList.add("overflow-hidden");
                listParameterMaster("add");
                toggleElementState('drawer-add-parameter', true, 0);
            }

            function viewData(id) {
                $.ajax({
                    url: '/parameter-detail/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        $('#parameter_detail_name_view').text(response.data.value1);
                        $('#parameter_master_view').text(response.data.parameter_master.parameter_master_name);
                        $('#icon_view').html(`<div class="flex justify-end"><i data-lucide="${response.data.icon}" class="text-xs w-4 h-4 stroke-2 text-gray-400"></i></div>`);
                        lucide.createIcons();
                        $('#order_number_view').text(response.data.order_number);

                        if(response.data.value2 != null){
                            $('#bg_color_view').removeClass('hidden');
                            $('#bg_color_view').css('background-color', response.data.value2);
                        }
                        else{
                            $('#bg_color_view').addClass('hidden');
                        }

                        if(response.data.value3 != null){
                            $('#text_color_view').removeClass('hidden');
                            $('#text_color_view').css('background-color', response.data.value3);
                        }
                        else{
                            $('#text_color_view').addClass('hidden');
                        }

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
                $('#paremeter_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverside: true,
                    paging: true,
                    length: false,
                    order: false,
                    ajax: {
                        "url": "{{ route('parameter-detail.get.data') }}",
                        "type": "GET"
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'value1',
                            orderable: false,
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['parameter_master'] != null ? data['parameter_master']['parameter_master_name'] : "";
                            },
                        },
                        {
                            data: 'icon',
                            orderable: false,
                            render: function(data, type, row) {
                                return `<td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 icon">${row.icon != null ? `<i data-lucide="${row.icon}" class="items-center stroke-2 text-gray-400"> </i>` : ""}</td>`
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['value2'] != null ? '<div style="width: 30px; height: 30px; border: 1px solid #ccc; background-color:' + data['value2'] + ';"></div>' : "";
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['value3'] != null ? '<div style="width: 30px; height: 30px; border: 1px solid #ccc; background-color:' + data['value3'] + ';"></div>' : "";
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                var actionsHtml = '';

                                actionsHtml += '<div class="flex gap-2">'
                                if (access['parameter-detail']['is_read'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?view=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-purple-500 hover:bg-purple-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }
                                if (access['parameter-detail']['is_update'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?edit=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-yellow-500 hover:bg-yellow-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="pencil" class="size-4"></i></a>';
                                }

                                if (access['parameter-detail']['is_delete'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?delete-parameter-detail=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="delete-data-parameter flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-red-500 hover:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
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
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end"B>>t<"flex justify-between items-center"ip>>',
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
                            console.log(window.innerWidth);
                            if (window.innerWidth >= 1024) {
                                $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                            } else if (window.innerWidth >= 640) {
                                $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                            }
                        }

                        updateOverflow();
                    },
                    buttons: access['parameter-detail']['is_create'] ? [{
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        }
                    }] : [],
                    displayLength: 10,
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

            function renderChoicesDefault(elementChoices) {
                Object.keys(lucide.icons).forEach(item => {
                    if (!elementChoices.querySelector(`option[value="${item.toLowerCase()}"]`)) {
                        const iconName = item.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase();
                        const option = new Option(iconName, iconName, false, false);
                        option.setAttribute('data-value', iconName);
                        elementChoices.append(option);
                    }
                });

                if (elementChoices.choicesInstance) {
                    elementChoices.choicesInstance.destroy();
                }

                const choices = new Choices(elementChoices, {
                    searchEnabled: true,
                    callbackOnCreateTemplates: function(template) {
                        return {
                            item: (classNames, data) => {
                                return template(`
                                                    <div class="${classNames.item} ${data.highlighted ? classNames.highlightedState : classNames.itemSelectable}" 
                                                        data-item data-id="${data.id}" data-value="${data.value}" 
                                                        ${data.active ? 'aria-selected="true"' : ''} 
                                                        ${data.disabled ? 'aria-disabled="true"' : ''}>
                                                        <div class="flex items-center">
                                                            <i data-lucide="${data.value}" class="stroke-2 text-xs w-4 h-4 text-gray-400 mr-2"></i>
                                                            <span>${data.label}</span>
                                                        </div>
                                                    </div>
                                                `);
                            },
                            choice: (classNames, data) => {
                                return template(`
                                                    <div class="${classNames.item} ${classNames.itemChoice} ${data.disabled ? classNames.itemDisabled : classNames.itemSelectable}"  data-choice data-id="${data.id}" data-value="${data.value}">
                                                        <div class="flex items-center">
                                                            <i data-lucide="${data.value}" class="pl-2 stroke-2 text-gray-400 mr-2"></i>
                                                            <span>${data.label}</span>
                                                        </div>
                                                    </div>
                                                `);
                            },
                        };
                    },
                });

                elementChoices.addEventListener('change', function() {
                    setTimeout(() => {
                        const iconsInChoices = elementChoices.closest('.choices').querySelectorAll('[data-lucide]');
                        lucide.createIcons(iconsInChoices);
                    }, 0);
                });
            }

            function renderChoices(element) {
                const $element = $(element);

                const choicesInstance = $element.data('choices');

                if (choicesInstance) {
                    choicesInstance.destroy();
                }

                const newChoicesInstance = new Choices(element, {
                    searchEnabled: false,
                    placeholderValue: "Select Parameter Master"
                });
                $element.data('choices', newChoicesInstance);
            }

            function listParameterMaster(tipe) {
                paramEdit.empty();
                param.empty();

                $.ajax({
                    url: '/parameter-master/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.parameter_master_name, item.id, false, false);
                            if (tipe === "add") {
                                param.append(option);
                            } else if (tipe === "edit") {
                                paramEdit.append(option);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementParam);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(param[0], {
                                placeholderValue: 'Select Patrameter Master',
                                searchEnabled: true
                            });
                            param.data('choices', newChoicesInstance);
                        } else if (tipe == "edit") {
                            const $element = $(elementParamEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(paramEdit[0], {
                                placeholderValue: 'Select Parameter Master',
                                searchEnabled: true
                            });
                            paramEdit.data('choices', newChoicesInstance);

                            if (paramSelected) {
                                const choicesInstance = paramEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(paramSelected.toString());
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
    @endpush
</x-app-layout>