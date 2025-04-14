<x-app-layout>
    @section('title', 'Attendance')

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
                <table id="basic_tables" class="table-data display hover group">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 50px;">NO</th>
                            <th style="width: 25%;">NAME</th>
                            <th style="width:20%">LOCATION</th>
                            <th style="width:15%">CHECK IN</th>
                            <th style="width:15%">CHECK OUT</th>
                            <th style="width:25%">REASON</th>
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
            <ul id="element-excel" class="absolute z-50 w-full hidden py-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="excelData">
                <li>
                    <a id="import-data" class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item-import hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200"><i data-lucide="upload" class="inline-block size-3 mr-1"></i><span>Import</span></a>
                </li>
                <li>
                    <a class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="{{ route('export.client.data') }}"><i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span></a>
                </li>
            </ul>
        </div>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5>Add Attendance</h5>
            <button data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formAdd" action="{{ route('hr.attendance.add.data') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-6">
                            <label for="user_guid" class="inline-block mb-2 text-base font-medium">Employee <span class="text-red-400 ">*</span></label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="user_guid" id="user_guid">
                            </select>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office</label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                            </select>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="latitude" class="inline-block mb-2 text-base font-medium">Latitude<span class="text-red-400 ">*</span></label>
                            <input type="text" name="latitude" value="{{ old('latitude') }}" id="latitude" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Latitude">
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Longitude <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('longitude') }}" id="longitude" type="text" name="longitude" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Longitude">
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Url Selfie</label>
                                <input value="{{ old('url_selfie') }}" id="url_selfie" type="text" name="url_selfie" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Url Selfie">
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="reason" class="inline-block mb-2 text-base font-medium">Reason</label>
                                <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="reason" name="reason" rows="3"></textarea>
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
                            <th class="py-2 font-semibold ps-0" scope="row">Date</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="date_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Name</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="name_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Office</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="office_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Check In</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="check_in_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Check Out</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="check_out_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Url Selfie</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="url_selfie_view"></label></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- MODAL VIEW -->
     <!-- MODAL FILTER -->
    <div id="filterModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Filtering Data</h5>
                <button data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="department_guid" class="inline-block mb-2 text-base font-medium">Employee</label>
                            <select value="{{ old('name_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="name_filter" id="name_filter">
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="office_filter" class="inline-block mb-2 text-base font-medium">Office</label>
                            <select value="{{ old('office_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="office_filter" id="office_filter">
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                <button type="reset" id="reset-filter"  class="text-slate-500 bg-white btn hover:text-slate-500 hover:bg-slate-100 focus:text-slate-500 focus:bg-slate-100 active:text-slate-500 active:bg-slate-100 dark:bg-zink-600 dark:hover:bg-slate-500/10 dark:focus:bg-slate-500/10 dark:active:bg-slate-500/10">Reset</button>
                <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
            </div>
        </div>
    </div>
    <!-- Modal Filter End -->
    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('./assets/libs/dropzone/dropzone-min.js') }}"></script>
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        const urlParams = new URLSearchParams(window.location.search);
        let isOpen = false;

        $(document).ready(function() {
            var elementOffice = document.getElementById('office_guid');
            const office = $('#office_guid');
            var elementUser = document.getElementById('user_guid');
            const user = $('#user_guid');
            var elementUserFilter = document.getElementById('name_filter');
            const name_user = $('#name_filter');
            var elementOfficeFilter = document.getElementById('office_filter');
            const office_filter = $('#office_filter');
            var countFilter = 0;
            var nameSelected = null;
            var officeSelected = null;

            initialDataTable(false);

            $("#filterBtnWrapper").on("click", ".btn-filter", function() {
                setTimeout(() => {
                    document.getElementById('filterModal').classList.remove('hidden');
                }, 500);
            });

            $("#basic_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                viewData(guid);
            });

            $("#basic_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
                const user_guid = $(this).data('user');

                $.ajax({
                    url: '/attendance-list/' + guid,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    method: 'PUT',
                    data: {
                        guid: guid,
                        user_guid: user_guid
                    },
                    success: function(response) {
                        window.location.href = '/attendance-list'
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("view")) {
                const guid = urlParams.get("view");

                viewData(guid);
            }

            //LISTENER SUBMIT FORM ADD AND EDIT
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true).removeClass('bg-custom-500 border-custom-500').addClass('bg-custom-400 border-custom-400');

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

            //FILTERING
            $(document).on('click', '#reset-filter', function(e){
                e.preventDefault();
                officeSelected = null;
                nameSelected = null;
                listUser();
                listOffice();
            });

            $(document).on('click', '#apply-filter', function(e){
                if(($('#name_filter').val() != '') || ($('#office_filter').val() != '')){

                    officeSelected = office_filter.val();
                    nameSelected = name_user.val();

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                }
                else{

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                }
            });

            function initialDataTable(isFilter) {

                let listFilter = [];

                if($('#name_filter').val()) listFilter.push($('#name_filter option:selected').text());
                if($('#office_filter').val()) listFilter.push($('#office_filter option:selected').text());

                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: false,
                    paging: true,
                    length: false,
                    order: [],
                    ajax: {
                        "url": "{{ route('hr.attendance.get.data') }}",
                        "type": "GET",
                        "data": {
                            'user': $('#name_filter').val(),
                            'office': $('#office_filter').val(),
                            'isFilter': isFilter
                        },
                        "dataSrc": function(json){
                            countFilter = json.countFilter;
                            
                            if(countFilter > 0){
                                $(".btn-filter span").find('span').text('Filter' + (isFilter ? " (" + countFilter + ")" : ""));
                            }

                            return json.data.data;
                        }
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

                                let html = '';

                                html += '<div class="flex items-center gap-4">'

                                if (data['user']['url_photo'] != null) {
                                     if(data['user']['gender'] == "Laki-Laki"){
                                        html += '<div class="w-10 h-10 rounded-full ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-zink-500 overflow-hidden">'
                                        html += '<img src="' + data['user']['url_photo'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>'
                                     }
                                     else{
                                        html += '<div class="w-10 h-10 rounded-full ring-1 ring-offset-2 ring-pink-200 dark:ring-offset-zink-700 dark:ring-zink-500 overflow-hidden">'
                                        html += '<img src="' + data['user']['url_photo'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>'
                                     }
                                } else {
                                    let inisial = data['user']['name'].substring(0, 2).toUpperCase();
                                    
                                    if(data['user']['gender'] == "Laki-Laki"){
                                        html += '<div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-custom-900 dark:bg-custom-950">' + inisial + '</div>'
                                    }
                                    else{
                                        html += '<div class="flex items-center justify-center rounded-full size-10 bg-pink-100 text-pink-500 ring-1 ring-offset-2 ring-pink-200 dark:ring-offset-zink-700 dark:ring-pink-900 dark:bg-pink-950">' + inisial + '</div>'
                                    }
                                }

                                html += '<div class="grow">'
                                html += '<h6>' + data['user']['name'] + '</h6>'
                                html += '<p class="text-slate-500 dark:text-zink-200">' + (data['user']['position'] != null ? data['user']['position']['position_name'] : '-') + '</p>'
                                html += '</div>'
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['office'] != null ? data['office']['office_name'] : 'Other Location';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                if (data['check_in'] != null) {

                                    let date = new Date(data['check_in']);

                                    let tanggal = date.toLocaleDateString('en-GB', {
                                        weekday: 'short',
                                        day: '2-digit',
                                        month: 'long',
                                        year: 'numeric'
                                    }).replace(/^(\w+)/, '$1,');

                                    let formattedTime = date.toLocaleTimeString('en-US', {
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        hour12: false,
                                        hourCycle: 'h23'
                                    });

                                    let html = '';

                                        html += '<div class="grow text-green-500">'
                                        html += '<b>' + tanggal + '</b>';
                                        html += '<p>' + formattedTime + '</p>'
                                        html += '</div>'

                                    return html;
                                } else {
                                    return '<span class="text-green-500">-</span>';
                                }
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                if (data['check_out'] != null) {

                                    let date = new Date(data['check_out']);

                                    let tanggal = date.toLocaleDateString('en-GB', {
                                        weekday: 'short',
                                        day: '2-digit',
                                        month: 'long',
                                        year: 'numeric'
                                    }).replace(/^(\w+)/, '$1,');

                                    let formattedTime = date.toLocaleTimeString('en-US', {
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        hour12: false,
                                        hourCycle: 'h23'
                                    });

                                    let html = '';

                                        html += '<div class="grow text-red-500">'
                                        html += '<b>' + tanggal + '</b>';
                                        html += '<p>' + formattedTime + '</p>'
                                        html += '</div>'

                                    return html;
                                    } else {
                                    return '<span class="text-red-500">-</span>';
                                    }
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['reason'] != null ? data['reason'] : '-';
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['attendance']['is_read'] == true) {
                                    html += '<a href="' + window.location.href + '?view=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }

                                if (access['attendance']['is_update'] == true && data['check_out'] == null) {
                                    html += '<a href="' + window.location.href + '?edit=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '"data-user="' + data['user_guid'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-red-100 text-red-500 hover:text-red-500 hover:bg-red-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="external-link" class="inline-block size-3"></i> </a>';
                                }

                                html += '</div>'

                                return html;
                            },
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f <"#filterDateWrapper"> <"#filterBtnWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper"> B>>t<"flex justify-between items-center"ip>>',
                    buttons: access['attendance']['is_create'] ?  access['attendance']['is_read'] ?  [{
                            text: '<i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span>',
                            className: "btn-filter transition-all duration-200 ease-linear btn bg-slate-200 text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300",
                            action: function(e, dt, node, config) {
                                openModal();
                            },
                            init: function(dt, node, config) {
                                $(node).attr('data-modal-target', 'filterModal');
                            }

                        },
                        {
                            text: '<i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>',
                            className: "mr-2 btn-excel text-slate-500 dropdown-toggle btn bg-slate-200 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-200 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-custom-100 dark:ring-custom-400/20",
                            action: function(e, dt, node, config) {
                                window.location.href = "{{ route('export.attendance.data') }}";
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
                    ] : [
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
                        }
                    ] : access['attendance']['is_read'] ? [
                        {
                            text: '<i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span>',
                            className: "btn-filter transition-all duration-200 ease-linear btn bg-slate-200 text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300",
                            action: function(e, dt, node, config) {
                                openModal();
                            },
                            init: function(dt, node, config) {
                                $(node).attr('data-modal-target', 'filterModal');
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

                        //FILTER DATE
                        let today = new Date();
                        let firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
                        let lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

                        let formatDate = (date) => {
                            return date.toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'long',
                                year: 'numeric'
                            }).replace(/ /g, ' ');
                        };

                        let dateFilter = `
                                    <input type="text" class="form-input w-full border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="dateFilter" data-provider="flatpickr" data-date-format="d M, Y" data-range-date="true" readonly="readonly" placeholder="Select Date">
                            `;

                            $("#filterDateWrapper").css('width', '300px').addClass('ml-2');
                            $('#filterDateWrapper').html(dateFilter);

                            flatpickr("#dateFilter", {
                                mode: "range",
                                dateFormat: "d F Y",
                                defaultDate: [formatDate(firstDay), formatDate(lastDay)],
                                onChange: function(selectedDates, dateStr, instance) {
                                    $('#basic_tables').DataTable().draw();
                                    $("#dateFilter").val(dateStr);
                                    if (selectedDates.length === 2) {
                                        instance.close();
                                    }
                                }
                            });

                            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                                let dateInput = $('#dateFilter').val();
                                if (!dateInput) return true;

                                let range = dateInput.split(" to ");
                                let startDate = new Date(range[0]);
                                let endDate = range[1] ? new Date(range[1]) : startDate;

                                let cleanDateStr = data[3].replace(/^\w+, (\d{1,2} \w+ \d{4}).*$/, "$1").trim();

                                let checkInDate = new Date(cleanDateStr);

                                return checkInDate >= startDate && checkInDate <= endDate;
                            });

                            //MODAL FILTER
                            $("#filterBtnWrapper").addClass('ml-2');
                            $(".btn-filter").appendTo("#filterBtnWrapper");
                            
                            if(listFilter.length > 0){
                                $("#listFilterBtnWrapper").html(`
                                    <div id="listFilterContainer" class="h-10 flex flex-wrap gap-2 ml-2 p-2 border border-yellow-200 bg-white rounded-md">
                                    </div>
                                `);

                                listFilter.forEach(function(item) {
                                    $("#listFilterContainer").append(`
                                        <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-yellow-100 border-yellow-200 text-yellow-500 dark:bg-yellow-500/20 dark:border-yellow-500/20">
                                            ${item}
                                        </span>
                                    `);
                                });
                            }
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

            function listUser() {
                user.empty();
                name_user.empty();

                $.ajax({
                    url: '/employee-list/list',
                    method: 'GET',
                    success: function(response) {
                        user.append(new Option('- No Selected -', '', false, false));
                        name_user.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(users) {
                            const option = new Option(users.name, users.guid, false, false);
                            const option2 = new Option(users.name, users.guid, false, false);
                            user.append(option);
                            name_user.append(option2);
                        });

                        const $element2 = $(elementUser);
                        const choicesInstance2 = $element2.data('choices');
                        if (choicesInstance2) {
                            choicesInstance2.destroy();
                        }

                        const newChoicesInstance2 = new Choices(user[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Employee',
                            removeItemButton:true
                        });

                        user.data('choices', newChoicesInstance2);

                        // Inisialisasi ulang Choices
                        const $element = $(elementUserFilter);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(name_user[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Employee',
                            removeItemButton:true
                        });

                        name_user.data('choices', newChoicesInstance);

                        if(nameSelected){
                            const choicesInstance = name_user.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(nameSelected.toString());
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
                office_filter.empty();

                $.ajax({
                    url: '/masterdata/office-list/list',
                    method: 'GET',
                    success: function(response) {
                        office_filter.append(new Option('- No Selected - ', '', false, false));
                        response.data.forEach(function(office1) {
                            const option = new Option(office1.office_name, office1.guid, false, false);
                            const option2 = new Option(office1.office_name, office1.guid, false, false);
                            office.append(option);
                            office_filter.append(option2);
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

                        const $element2 = $(elementOfficeFilter);
                        const choicesInstance2 = $element2.data('choices');
                        if (choicesInstance2) {
                            choicesInstance2.destroy();
                        }

                        const newChoicesInstance2 = new Choices(office_filter[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Office',
                            removeItemButton:true
                        });

                        office_filter.data('choices', newChoicesInstance2);
                        
                        if(officeSelected){
                            const choicesInstance = office_filter.data('choices');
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
            
            function openDrawerAdd() {
                listUser();
                listOffice();
                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add', true, 0);
            }

            function openModal() {
                listUser();
                listOffice();
                toggleElementState('filterModal', true, 0);
            }

            function viewData(guid) {
                $.ajax({
                    url: '/attendance-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        if (response.data.check_in != null) {
                            let date = new Date(response.data.check_in);
                            let formattedDate = date.toLocaleDateString('en-US', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            });

                            let day = date.toLocaleDateString('en-US', {
                                weekday: 'short'
                            });

                            $('#date_view').html(formattedDate + '<span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-white border-slate-400 text-slate-500 dark:bg-zink-700 dark:border-zink-400 dark:text-zink-200 ltr:ml-1 rtl:mr-1 align-middle">' + day + '</span>');
                        }

                        $('#name_view').text(response.data.user.name);

                        $('#office_view').text(response.data.office.office_name);

                        if (response.data.check_in != null) {
                            let date = new Date(response.data.check_in);

                            let formattedTime = date.toLocaleTimeString('en-US', {
                                hour: '2-digit',
                                minute: '2-digit',
                                hour12: true
                            });

                            $('#check_in_view').text(formattedTime);
                        } else {
                            $('#check_in_view').text('-');
                        }

                        if (response.data.check_out != null) {
                            let date = new Date(response.data.check_out);

                            let formattedTime = date.toLocaleTimeString('en-US', {
                                hour: '2-digit',
                                minute: '2-digit',
                                hour12: true
                            });

                            $('#check_out_view').text(formattedTime);
                        } else {
                            $('#check_out_view').text('-');
                        }

                        if (response.data.url_selfie) {
                            $('#url_selfie_view').html(`<a href="${response.data.url_selfie}" target="_blank" class="text-blue-500 underline">View Photo</a>`);
                        } else {
                            $('#url_selfie_view').text('-');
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