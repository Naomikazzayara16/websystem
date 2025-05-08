<x-app-layout>
    @section('title', 'Leads Detail')
    @section('title-right')
    <a href="/leads-list/edit/{{ $leads_guid }}" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></a>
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

        th,
        td {
            max-width: 150px;
            white-space: normal !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
            text-align: left;
        }

        th:nth-child(1),
        td:nth-child(1) {
            max-width: unset !important;
            width: 30px !important;
            white-space: nowrap !important;
        }

        th:nth-child(5),
        td:nth-child(5) {
            max-width: unset !important;
            width: 10% !important;
            white-space: nowrap !important;
            text-align: center;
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
        <div>
            <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                <li class="group">
                    <a href="/leads-list/edit/{{ $leads_guid }}" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="edit" class="inline-block mr-1 size-4"></i> <span class="align-middle">Leads</span></a>
                </li>
                <li class="group  active">
                    <a href="/leads-list/edit/{{ $leads_guid }}/leads-detail-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="tablet-smartphone" class="inline-block mr-1 size-4"></i> <span class="align-middle">Leads Detail</span></a>
                </li>
            </ul>
        </div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <table id="basic_tables" class="table-data display hover group">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 50px;">NO</th>
                            <th style="width:30%">LEADS NAME</th>
                            <th style="width:20%">TYPE</th>
                            <th style="width:20%">NOTES</th>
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
    </div>

    <div id="drawerEnd" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5>Edit Leads Detail</h5>
            <button data-drawer-close="drawerEnd"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formEdit" action="{{ route('leads-detail-list.edit.data', ['leads_guid' => $leads_guid]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <div>
                                <input id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <label for="leads_name_edit" class="inline-block mb-2 text-base font-medium">Leads Name <span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_guid_edit" id="leads_guid_edit">
                                </select>
                                @error('leads_guid_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="type_leads_detail_id_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('type_leads_detail_id_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_leads_detail_id_edit" id="type_leads_detail_id_edit">
                                </select>
                                @error('type_leads_detail_id_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="notes" class="inline-block mb-2 text-base font-medium">Notes<span class="text-red-400 ">*</span></label>
                                <textarea class="form-input {{ $errors->has('notes_edit') ? 'border-red-400 dark:border-red-500 focus:outline-none focus:border-red-500 disabled:bg-red-100 dark:disabled:bg-red-600 disabled:border-red-300 dark:disabled:border-red-500 dark:disabled:text-red-200 disabled:text-red-500 dark:text-red-100 dark:bg-red-700 dark:focus:border-red-800 placeholder:text-red-400 dark:placeholder:text-red-200' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200'  }}" id="notes_edit" name="notes_edit" rows="3"></textarea>
                                @error('notes_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="url_document_edit" class="inline-block mb-2 text-base font-medium">Document</label>
                                <input id="url_document_edit" name="url_document_edit" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                <input id="url_document_edit_prev" name="url_document_edit_prev" type="hidden" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                <div class="flex items-center gap-3" id="document-preview-wrapper" style="display: none;">
                                    <a href="#" id="document-preview-link" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                        <i id="file-icon" class="mt-2 block text-2xl leading-none mb-0"></i>
                                        <p id="file-name" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                                    </a>
                                </div>
                                @error('url_document_edit')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawerEnd" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
                </form>
            </div>
        </div>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5>Add Leads Detail</h5>
            <button data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formAdd" action="{{ route('leads-detail-list.add.data', ['leads_guid' => $leads_guid]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <div>
                                <input id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <label for="leads_name" class="inline-block mb-2 text-base font-medium">Leads Name <span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_guid" id="leads_guid">
                                </select>
                                @error('leads_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="type_leads_detail_id_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('type_leads_detail_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_leads_detail_id" id="type_leads_detail_id">
                                </select>
                                @error('type_leads_detail_id')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="notes" class="inline-block mb-2 text-base font-medium">Notes<span class="text-red-400 ">*</span></label>
                                <textarea class="form-input {{ $errors->has('notes') ? 'border-red-400 dark:border-red-500 focus:outline-none focus:border-red-500 disabled:bg-red-100 dark:disabled:bg-red-600 disabled:border-red-300 dark:disabled:border-red-500 dark:disabled:text-red-200 disabled:text-red-500 dark:text-red-100 dark:bg-red-700 dark:focus:border-red-800 placeholder:text-red-400 dark:placeholder:text-red-200' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200'  }}" id="notes" name="notes" rows="3"></textarea>
                                @error('notes')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="url_document_edit" class="inline-block mb-2 text-base font-medium">Document</label>
                                <input id="url_document" name="url_document" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                @error('url_document')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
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
                            <th class="py-2 font-semibold ps-0" scope="row">Leads Name</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="leads_name_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Type</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="type_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Notes</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="notes_view"></label></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- MODAL VIEW -->
    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        const urlParams = new URLSearchParams(window.location.search);
        let isOpen = false;

        $(document).ready(function() {
            var elementLeads = document.getElementById('leads_guid');
            var elementLeadsEdit = document.getElementById('leads_guid_edit');
            var elementType = document.getElementById('type_leads_detail_id');
            var elementTypeEdit = document.getElementById('type_leads_detail_id_edit');
            const type = $('#type_leads_detail_id');
            const type_edit = $('#type_leads_detail_id_edit');
            const leads = $('#leads_guid');
            const leads_edit = $('#leads_guid_edit');
            var leadsSelected = null;
            var typeSelected = null;
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;

            failedInsert();
            failedEdit();

            initialDataTable(false);

            $("#basic_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                viewData(guid);
            });

            $("#basic_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                $.ajax({
                    url: '/leads-list/edit/{{$leads_guid}}/detail-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#guid').val(response.data.guid);
                        $('#notes_edit').val(response.data.notes);

                        leadsSelected = response.data.leads_guid;
                        typeSelected = response.data.type_leads_detail_id;

                        listLeads('edit');
                        listType('edit');

                        if (response.data.url_document != null) {
                            const url = response.data.url_document;
                            const extension = url.split('.').pop().toLowerCase();
                            const fileName = url.split('/').pop();

                            if (extension == 'pdf') {
                                $('#file-icon').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                            } else if (extension == 'xlsx') {
                                $('#file-icon').addClass('ri-file-excel-2-line leading-none align-middle');
                            } else if (extension == 'doc' || extension == 'docx') {
                                $('#file-icon').addClass('ri-file-word-2-line leading-none align-middle');
                            }

                            $('#url_document_edit_prev').val(response.data.url_document);
                            $('#file-name').text(fileName);
                            $('#document-preview-wrapper').show();
                            $('#document-preview-link').attr('href', response.data.url_document);
                        } else {
                            $('#document-preview-wrapper').hide();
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
                        fetch("/leads-list/edit/{{$leads_guid}}/detail-list/" + guid, {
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
                                window.location.href = '/leads-list/edit/{{$leads_guid}}/detail-list';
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
                        fetch("/leads-list/edit/{{$leads_guid}}/detail-list/" + guid, {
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
                                window.location.href = '/leads-list/edit/{{$leads_guid}}/detail-list';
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

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");

                $.ajax({
                    url: '/leads-list/edit/{{$leads_guid}}/detail-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#guid').val(response.data.guid);
                        $('#notes_edit').val(response.data.notes);

                        leadsSelected = response.data.leads_guid;
                        typeSelected = response.data.type_leads_detail_id;

                        listLeads('edit');
                        listType('edit');

                        if (response.data.url_document != null) {
                            const url = response.data.url_document;
                            const extension = url.split('.').pop().toLowerCase();
                            const fileName = url.split('/').pop();

                            if (extension == 'pdf') {
                                $('#file-icon').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                            } else if (extension == 'xlsx') {
                                $('#file-icon').addClass('ri-file-excel-2-line leading-none align-middle');
                            } else if (extension == 'doc' || extension == 'docx') {
                                $('#file-icon').addClass('ri-file-word-2-line leading-none align-middle');
                            }

                            $('#url_document_edit_prev').val(response.data.url_document);
                            $('#file-name').text(fileName);
                            $('#document-preview-wrapper').show();
                            $('#document-preview-link').attr('href', response.data.url_document);
                        } else {
                            $('#document-preview-wrapper').hide();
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

            function listLeads(tipe) {
                leads.empty();
                leads_edit.empty();

                $.ajax({
                    url: '/leads-list/list',
                    method: 'GET',
                    success: function(response) {
                        leads.append(new Option('', undefined, false, false));
                        leads_edit.append(new Option('', undefined, false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.leads_name, item.guid, false, false);
                            const option2 = new Option(item.leads_name, item.guid, false, false);

                            if (tipe == "add") {
                                leads.append(option);
                            } else {
                                leads_edit.append(option2);
                            }
                        });

                        if (tipe == "add") {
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

                            if (failedData['leads_guid']) {
                                const choicesInstance = leads.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['leads_guid'].toString());
                                }
                            }
                        } else {
                            // Inisialisasi ulang Choices
                            const $element = $(elementLeadsEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                leads_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(leads_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads',
                                shouldSort: false,
                                shouldSortItems: false
                            });
                            leads_edit.data('choices', newChoicesInstance);

                            if (leadsSelected) {
                                const choicesInstance = leads_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(leadsSelected.toString());
                                }
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listType(tipe) {
                type.empty();
                type_edit.empty();

                $.ajax({
                    url: '/parameter-list/detail/16',
                    method: 'GET',
                    data: {
                        'id': 16
                    },
                    success: function(response) {
                        type.append(new Option('', undefined, false, false));
                        type_edit.append(new Option('', undefined, false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            const option2 = new Option(item.value1, item.id, false, false);

                            if (tipe == "add") {
                                type.append(option);
                            } else {
                                type_edit.append(option2);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementType);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                type.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(type[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads',
                                shouldSort: false,
                                shouldSortItems: false
                            });
                            type.data('choices', newChoicesInstance);
                        } else {
                            // Inisialisasi ulang Choices
                            const $element = $(elementTypeEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();

                                type_edit.removeData('choices');
                            }

                            const newChoicesInstance = new Choices(type_edit[0], {
                                searchEnabled: true,
                                placeholderValue: 'Select Leads',
                                shouldSort: false,
                                shouldSortItems: false
                            });
                            type_edit.data('choices', newChoicesInstance);

                            if (typeSelected) {
                                const choicesInstance = type_edit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(typeSelected.toString());
                                }
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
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
                        "url": "{{ route('leads-detail-list.get.data', ['leads_guid' => $leads_guid]) }}",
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
                            orderable: false,
                            render: function(data, type, row) {
                                return data['leads']['leads_name'] != null ? data['leads']['leads_name'] : '-';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                if (data['type_detail']['value2'] == null) {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="check-circle" class="size-3 mr-1.5"></i>' + data['type_detail']['value1'] + '</span>';
                                } else {
                                    return '<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status" style="background-color:' + data['type_detail']['value2'] + '; color:' + (data['type_detail']['value3'] == null ? '#FFFFFF' : data['type_detail']['value3']) + '"><i data-lucide="' + (data['type_detail']['icon'] == null ? 'check-circle' : data['type_detail']['icon']) + '"class="size-3 mr-1.5"></i>' + data['type_detail']['value1'] + '</span>';
                                }
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['notes'] != null ? data['notes'] : '-';
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['marketing-leads']['is_read'] == true) {
                                    html += '<a href="' + window.location.href + '?view=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }

                                if (access['marketing-leads']['is_update'] == true) {
                                    html += '<a href="' + window.location.href + '?edit=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="inline-block size-3"></i> </a>';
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
                    buttons: access['marketing-network']['is_create'] ? [{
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
                listLeads('add');
                listType('add');
                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add', true, 0);
            }

            function viewData(guid) {
                $.ajax({
                    url: '/leads-list/edit/{{$leads_guid}}/detail-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#leads_name_view').text(response.data.leads.leads_name);
                        $('#notes_view').text(response.data.notes);

                        if (response.data.type_detail) {
                            let typeDetail = response.data.type_detail;
                            let typeViewHTML = '';

                            if (typeDetail.value2 == null) {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">
                                        <i data-lucide="check-circle" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            } else {
                                typeViewHTML = `
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"
                                        style="background-color: ${typeDetail.value2}; color: ${typeDetail.value3 == null ? '#FFFFFF' : typeDetail.value3}">
                                        <i data-lucide="${typeDetail.icon == null ? 'check-circle' : typeDetail.icon}" class="size-3 mr-1.5"></i> ${typeDetail.value1}
                                    </span>
                                `;
                            }

                            $('#type_view').html(typeViewHTML);
                        } else {
                            $('#type_view').html('-');
                        }

                        lucide.createIcons();

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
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

            function failedInsert() {

                if (failedData) {
                    $('#notes').val(failedData['notes']);
                    openDrawerAdd();
                }
            }

            function failedEdit() {

                if (failedDataEdit) {
                    $('#notes_edit').val(failedDataEdit['notes_edit']);
                    leadsSelected = failedDataEdit['leads_guid_edit'];
                    listLeads('edit');

                    typeSelected = failedDataEdit['type_leads_detail_id_edit'];
                    listType('edit');

                    if (failedDataEdit['url_document_edit_prev'] != null) {
                        const url = failedDataEdit['url_document_edit_prev'];
                        const extension = url.split('.').pop().toLowerCase();
                        const fileName = url.split('/').pop();

                        if (extension == 'pdf') {
                            $('#file-icon').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                        } else if (extension == 'xlsx') {
                            $('#file-icon').addClass('ri-file-excel-2-line leading-none align-middle');
                        } else if (extension == 'doc' || extension == 'docx') {
                            $('#file-icon').addClass('ri-file-word-2-line leading-none align-middle');
                        }

                        $('#url_document_edit_prev').val(failedDataEdit['url_document_edit_prev']);
                        $('#file-name').text(fileName);
                        $('#document-preview-wrapper').show();
                        $('#document-preview-link').attr('href', failedDataEdit['url_document_edit_prev']);
                    } else {
                        $('#document-preview-wrapper').hide();
                    }

                    document.body.classList.add("overflow-hidden");
                    toggleElementState('drawerEnd', true, 0);
                }
            }
        });
    </script>
    @endpush
</x-app-layout>