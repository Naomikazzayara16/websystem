<x-app-layout>
    @section('title', 'Leads Edit')
    @section('title-right')
    <a href="/leads-list" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></a>
    @endsection

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nouislider@15.6.0/dist/nouislider.min.css">
    @endpush

    <!-- Content Start -->
    <div>
        <div>
            <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                <li class="group active">
                    <a href="/leads-list/edit/{{ $guid }}" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="edit" class="inline-block mr-1 size-4"></i> <span class="align-middle">Leads</span></a>
                </li>
                <li class="group">
                    <a href="/leads-list/edit/{{ $guid }}/detail-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="tablet-smartphone" class="inline-block mr-1 size-4"></i> <span class="align-middle">Leads Detail</span></a>
                </li>
            </ul>
        </div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <form id="formEdit" action="{{ route('leads-list.edit.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-3">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Number<span class="text-red-400 ">*</span></label>
                                <input value="{{ old('leads_number') }}" id="leads_number" type="text" name="leads_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                @error('leads_number')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Name</label>
                            <input type="text" name="leads_name" value="{{ old('leads_name') }}" id="leads_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                            @error('leads_name')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="leads_type" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_type" id="leads_type">
                                </select>
                                @error('leads_type')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="leads_category" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_category" id="leads_category">
                                </select>
                                @error('leads_category')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="leads_top" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_top') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_top" id="leads_top">
                                </select>
                                @error('leads_top')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="leads_status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('leads_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_status" id="leads_status">
                                </select>
                                @error('leads_status')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                </select>
                                @error('office_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="company_guid" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('company_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid" id="company_guid">
                                </select>
                                @error('company_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="client_guid" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('client_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid" id="client_guid">
                                </select>
                                @error('client_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('pic_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                </select>
                                @error('pic_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="network_guid" class="inline-block mb-2 text-base font-medium">Network<span class="text-red-400 ">*</span></label>
                                <select value="{{ old('network_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="network_guid" id="network_guid">
                                </select>
                                @error('network_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <a href="/leads-list" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
                            Cancel
                        </a>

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
    <!-- Content End -->

    @push('page-js')

    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/nouislider@15.6.0/dist/nouislider.min.js"></script>
    <script>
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
            var leadsType = null;
            var leadsCategory = null;
            var leadsStatus = null;
            var leadsTop = null;
            var officeSelected = null;
            var companySelected = null;
            var clientSelected = null;
            var picSelected = null;
            var networkSelected = null;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;

            failedEdit();

            // RENDER CHOICES DIVISION
            const initialChoicesInstance = new Choices(client[0], {
                placeholderValue: 'Select Client',
                searchEnabled: true,
                removeItemButton: true
            });
            client.data('choices', initialChoicesInstance);

            //UPDATE LIST DIVISION SESUAI DEPARTMENT
            company.on('change', function() {
                listClient(company.val());
            });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            getData();

            //FUNCTION
            function getData() {

                $.ajax({
                    url: '/leads-list/view/{{ $guid }}',
                    method: 'GET',
                    success: function(response) {

                        if (failedDataEdit == null) {
                            $('#leads_name').val(response.data.leads_name);
                            $('#leads_number').val(response.data.leads_number);
                            $('#guid').val(response.data.guid);

                            officeSelected = response.data.office_guid;
                            companySelected = response.data.company_guid;
                            clientSelected = response.data.client_guid;
                            picSelected = response.data.pic_guid;
                            networkSelected = response.data.network_guid;
                            leadsType = response.data.type_leads_id;
                            leadsTop = response.data.top_leads_id;
                            leadsCategory = response.data.category_leads_id;
                            leadsStatus = response.data.status_leads_id;
                            listLeadsType();
                            listLeadsCategory();
                            listLeadsTop();
                            listLeadsStatus();
                            listOffice();
                            listCompany();
                            listClient();
                            listPIC("add");
                            listNetwork();
                            $('#description').val(response.data.description);
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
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

                            if (picSelected) {
                                const choicesInstance = pic.data('choices');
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

                            if (networkSelected) {
                                const choicesInstance = network.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(networkSelected.toString());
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
                        'id': 5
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

                        if (leadsType) {
                            const choicesInstance = leads_type.data('choices');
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

            function listLeadsCategory() {
                leads_category.empty();

                $.ajax({
                    url: '/parameter-list/detail/8',
                    method: 'GET',
                    data: {
                        'id': 8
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

                        if (leadsCategory) {
                            const choicesInstance = leads_category.data('choices');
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

            function listLeadsTop() {
                leads_top.empty();

                $.ajax({
                    url: '/parameter-list/detail/6',
                    method: 'GET',
                    data: {
                        'id': 6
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

                        if (leadsTop) {
                            const choicesInstance = leads_top.data('choices');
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

            function listLeadsStatus() {
                leads_status.empty();

                $.ajax({
                    url: '/parameter-list/detail/15',
                    method: 'GET',
                    data: {
                        'id': 15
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

                        if (leadsStatus) {
                            const choicesInstance = leads_status.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(leadsStatus.toString());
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

            function failedEdit() {
                if (failedDataEdit) {
                    $('#leads_name').val(failedDataEdit['leads_name']);
                    $('#leads_number').val(failedDataEdit['leads_number']);
                    $('#guid').val(failedDataEdit['guid']);

                    officeSelected = failedDataEdit['office_guid'];
                    companySelected = failedDataEdit['company_guid'];
                    clientSelected =  failedDataEdit['client_guid'];
                    picSelected = failedDataEdit['pic_guid'];
                    networkSelected = failedDataEdit['network_guid'];
                    leadsType = failedDataEdit['leads_type'];
                    leadsTop = failedDataEdit['leads_top'];
                    leadsCategory = failedDataEdit['leads_category'];
                    leadsStatus = failedDataEdit['leads_status'];
                    listLeadsType();
                    listLeadsCategory();
                    listLeadsTop();
                    listLeadsStatus();
                    listOffice();
                    listCompany();
                    listClient();
                    listPIC("add");
                    listNetwork();
                    $('#description').val(failedDataEdit['description']);
                }
            }
        });
    </script>
    @endpush
</x-app-layout>