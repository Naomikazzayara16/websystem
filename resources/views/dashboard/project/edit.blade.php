<x-app-layout>
    @section('title', 'Project Edit')
    @section('title-right')
    <a href="/project-list" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></a>
    @endsection

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        #projectProgress {
            padding-left: 0px;
            appearance: none;
            width: 100%;
            height: 6px;
            background: linear-gradient(to right, rgb(59 130 246) 0%, rgb(59 130 246) var(--value), #fff var(--value), #fff 100%);
            border-radius: 10px;
            outline: none;
        }

        #projectProgress::-webkit-slider-thumb {
            appearance: none;
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246);
            border-radius: 50%;
            cursor: pointer;
        }

        #projectProgress::-moz-range-thumb {
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246)e;
            border-radius: 50%;
            cursor: pointer;
        }

        #projectProgress::-ms-thumb {
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246);
            border-radius: 50%;
            cursor: pointer;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nouislider@15.6.0/dist/nouislider.min.css">
    @endpush

    <!-- Content Start -->
    <div>
        <div>
            <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                <li class="group active">
                    <a href="/project-list/edit/{{ $guid }}" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="edit" class="inline-block mr-1 size-4"></i> <span class="align-middle">Project</span></a>
                </li>
                <li class="group">
                    <a href="/project-list/edit/{{ $guid }}/platform-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="tablet-smartphone" class="inline-block mr-1 size-4"></i> <span class="align-middle">Platform</span></a>
                </li>
                <li class="group">
                    <a href="/project-list/edit/{{ $guid }}/integration-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="arrow-left-right" class="inline-block mr-1 size-4"></i> <span class="align-middle">Integration</span></a>
                </li>
                <li class="group">
                    <a href="/project-list/edit/{{ $guid }}/member-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="user-2" class="inline-block mr-1 size-4"></i> <span class="align-middle">Member</span></a>
                </li>
                <li class="group">
                    <a href="/project-list/edit/{{ $guid }}/progress-list" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 group-[.active]:border-t-custom-500 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="signal" class="inline-block mr-1 size-4"></i> <span class="align-middle">Progress</span></a>
                </li>
            </ul>
        </div>
        <div class="card rounded-lg overflow-y-auto" id="customerList">
            <div class="card-body rounded-lg">
                <form id="formEdit" action="{{ route('project-list.edit.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-12 mb-2">
                            <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover object-center w-full h-full border-0 rounded-full user-profile-image">
                                <div class="div-inisial hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="labelInisial"></label></div>
                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                    <input id="profile-img-file-input" name="url_image" type="file" class="hidden profile-img-file-input">
                                    <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                    </label>
                                </div>
                            </div>
                            <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                            @error('url_image')
                            <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Number <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Number">
                                <input value="{{ old('project_number') }}" id="project_number" type="text" name="project_number" class="form-input mt-1 mb-1 {{ $errors->has('project_number') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                @error('project_number')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="leads_guid" class="inline-block mb-2 text-base font-medium">Leads</label>
                                <select value="{{ old('leads_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_guid" id="leads_guid">
                                </select>
                                @error('leads_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                            <input type="text" name="project_name" value="{{ old('project_name') }}" id="project_name" class="form-input mt-1 mb-1 {{ $errors->has('project_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                            @error('project_name')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="project_type" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('project_type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_type" id="project_type">
                            </select>
                            @error('project_type')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <div>
                                    <label for="project_category" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                    <select value="{{ old('project_category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_category" id="project_category">
                                    </select>
                                    @error('project_category')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="project_top" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('project_top') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_top" id="project_top">
                            </select>
                            @error('project_top')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="project_status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('project_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_status" id="project_status">
                            </select>
                            @error('project_status')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                            </select>
                            @error('office_guid')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="company_guid" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('company_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid" id="company_guid">
                            </select>
                            @error('company_guid')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="client_guid" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('client_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid" id="client_guid">
                            </select>
                            @error('client_guid')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="commercial_guid" class="inline-block mb-2 text-base font-medium">Commercial<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('commercial_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="commercial_guid" id="commercial_guid">
                            </select>
                            @error('commercial_guid')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('pic_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                            </select>
                            @error('pic_guid')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="pm_guid" class="inline-block mb-2 text-base font-medium">Manager<span class="text-red-400 ">*</span></label>
                            <select value="{{ old('pm_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pm_guid" id="pm_guid">
                            </select>
                            @error('pm_guid')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                            <input type="text" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            @error('start_date')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date<span class="text-red-400">*</span></label>
                            <input type="text" name="due_date" id="due_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            @error('due_date')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3" hidden>
                            <div>
                                <label for="end_date" class="inline-block mb-2 text-base font-medium">End Date<span class="text-red-400">*</span></label>
                                <input type="text" name="end_date" id="end_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="progress" class="inline-block mb-2 text-base font-medium">Progress</label>
                                <div class="text-sm font-medium text-custom-500 dark:text-custom-300">
                                    <input type="range" id="projectProgress" value="{{ $progress->progress}}" min="0" max="100" class="form-input border-slate-100 dark:border-zink-500 focus:outline-none focus:border-orange-300 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200 w-full">
                                    <small id="progressValue" class="text-muted">{{ $progress->progress }}</small><span class="text-muted">%</span>
                                    <input value="{{ $progress->progress}}" id="progress" type="hidden" name="progress" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Number">
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <a href="/project-list" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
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
            var projectType = null;
            var projectCategory = null;
            var projectStatus = null;
            var projectTop = null;
            var officeSelected = null;
            var companySelected = null;
            var clientSelected = null;
            var pmSelected = null;
            var picSelected = null;
            var commercialSelected = null;
            var leadsSelected = null;
            var projectNumber = null;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;

            failedEdit();

            const slider = document.getElementById('projectProgress');

            function updateSliderBackground(valueData = null) {
                const value = (slider.value - slider.min) / (slider.max - slider.min) * 100;
                slider.style.setProperty('--value', `${value}%`);
            }

            slider.addEventListener('input', updateSliderBackground);

            updateSliderBackground();

            function updateProgressValue(progressValue = null) {
                progressValue = parseFloat($('#projectProgress').val()).toFixed(2);
                $('#progress').val(progressValue);
                $('#progressValue').text(progressValue).css('color', 'rgb(59, 130, 246)');
            }


            $('#projectProgress').on('input', function() {
                updateProgressValue();
            });

            //UPDATE LIST DIVISION SESUAI DEPARTMENT
            // company.on('change', function() {
            //     listClient(company.val());
            // });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            getData();

            //UPLOADING IMAGE
            document.getElementById('profile-img-file-input').addEventListener('change', function(event) {
                $('.div-inisial').addClass('hidden');
                $('.user-profile-image').removeClass('hidden');
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.querySelector('.user-profile-image').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });

            leads.on('change', function() {
                if (leads.val()) {
                    $.ajax({
                        url: '/leads-list/view/' + leads.val(),
                        method: 'GET',
                        success: function(response) {
                            $('#project_number').val(projectNumber);
                            $('#project_name').val(response.data.leads_name);
                            $('#leads_number').val(response.data.leads_number);

                            officeSelected = response.data.office_guid;
                            companySelected = response.data.company_guid;
                            clientSelected = response.data.client_guid;
                            picSelected = response.data.pic_guid;
                            projectType = response.data.type_leads_id;
                            projectTop = response.data.top_leads_id;
                            projectCategory = response.data.category_leads_id;

                            listProjectType();
                            listProjectCategory();
                            listProjectTop();
                            listOffice();
                            listCompany();
                            listClient();
                            listPICPM("add");
                            $('#description').val(response.data.description);
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                } else {
                    $.ajax({
                        url: '/project-list/view/{{ $guid }}',
                        method: 'GET',
                        success: function(response) {
                            if (response.data.url_image != null) {
                                $('.user-profile-image').attr('src', response.data.url_image);
                                $('.user-profile-image').removeClass('hidden');
                                $('.div-inisial').addClass('hidden');
                            } else {
                                let inisial = response.data.project_name.substring(0, 2).toUpperCase();
                                $('.user-profile-image').addClass('hidden');
                                $('.div-inisial').removeClass('hidden');
                                $('#labelInisial').text(inisial);
                            }

                            $('#project_name').val(response.data.project_name);
                            $('#project_number').val(response.data.project_number);
                            projectNumber = response.data.project_number;
                            $('#guid').val(response.data.guid);

                            officeSelected = response.data.office_guid;
                            companySelected = response.data.company_guid;
                            clientSelected = response.data.client_guid;
                            picSelected = response.data.pic_guid;
                            pmSelected = response.data.pm_guid;
                            commercialSelected = response.data.commercial_guid;
                            projectType = response.data.type_project_id;
                            projectTop = response.data.top_project_id;
                            projectCategory = response.data.category_project_id;
                            projectStatus = response.data.status_project_id;
                            leadsSelected = response.data.leads_guid;
                            listLeads();
                            listProjectType();
                            listProjectCategory();
                            listProjectTop();
                            listProjectStatus();
                            listOffice();
                            listCompany();
                            listClient();
                            listPICPM("add");


                            if (response.data.start_date) {
                                let date = response.data.start_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("start_date");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

                            if (response.data.due_date) {
                                let date = response.data.due_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("due_date");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

                            if (response.data.end_date) {
                                let date = response.data.end_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("end_date");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

                            updateSliderBackground();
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
            function getData() {

                $.ajax({
                    url: '/project-list/view/{{ $guid }}',
                    method: 'GET',
                    success: function(response) {
                        if (failedDataEdit == null) {
                            if (response.data.url_image != null) {
                                $('.user-profile-image').attr('src', response.data.url_image);
                                $('.user-profile-image').removeClass('hidden');
                                $('.div-inisial').addClass('hidden');
                            } else {
                                let inisial = response.data.project_name.substring(0, 2).toUpperCase();
                                $('.user-profile-image').addClass('hidden');
                                $('.div-inisial').removeClass('hidden');
                                $('#labelInisial').text(inisial);
                            }

                            $('#project_name').val(response.data.project_name);
                            $('#project_number').val(response.data.project_number);
                            projectNumber = response.data.project_number;
                            $('#guid').val(response.data.guid);

                            officeSelected = response.data.office_guid;
                            companySelected = response.data.company_guid;
                            clientSelected = response.data.client_guid;
                            picSelected = response.data.pic_guid;
                            pmSelected = response.data.pm_guid;
                            commercialSelected = response.data.commercial_guid;
                            projectType = response.data.type_project_id;
                            projectTop = response.data.top_project_id;
                            projectCategory = response.data.category_project_id;
                            projectStatus = response.data.status_project_id;
                            leadsSelected = response.data.leads_guid;
                            listLeads();
                            listProjectType();
                            listProjectCategory();
                            listProjectTop();
                            listProjectStatus();
                            listOffice();
                            listCompany();
                            listClient();
                            listPICPM("add");


                            if (response.data.start_date) {
                                let date = response.data.start_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("start_date");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

                            if (response.data.due_date) {
                                let date = response.data.due_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("due_date");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

                            if (response.data.end_date) {
                                let date = response.data.end_date;

                                // Tentukan elemen input date
                                const datePicker = document.getElementById("end_date");
                                datePicker.value = date;

                                flatpickr(datePicker, {
                                    dateFormat: "Y-m-d",
                                    defaultDate: date,
                                });
                            }

                            updateSliderBackground();
                            $('#description').val(response.data.description);
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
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
                            leads.append(new Option(' - No Selected - ', '', false, false));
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

                        if (leadsSelected) {
                            const choicesInstance = leads.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(leadsSelected.toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listPICPM(tipe) {
                pic.empty();
                pm.empty();
                commercial.empty();

                $.ajax({
                    url: '/employee-list/list',
                    method: 'GET',
                    success: function(response) {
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

                            const $element2 = $(elementPm);
                            const choicesInstance2 = $element2.data('choices');
                            if (choicesInstance2) {
                                choicesInstance2.destroy();
                            }

                            const newChoicesInstance2 = new Choices(pm[0], {
                                placeholderValue: 'Select PM',
                                searchEnabled: true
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

                            if (commercialSelected) {
                                const choicesInstance = commercial.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(commercialSelected.toString());
                                }

                                if (picSelected) {
                                    const choicesInstance = pic.data('choices');
                                    if (choicesInstance) {
                                        choicesInstance.setChoiceByValue(picSelected.toString());
                                    }
                                }

                                if (pmSelected) {
                                    const choicesInstance = pm.data('choices');
                                    if (choicesInstance) {
                                        choicesInstance.setChoiceByValue(pmSelected.toString());
                                    }
                                }
                            }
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
                    data: {
                        'id': 5
                    },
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

                        if (projectType) {
                            const choicesInstance = project_type.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(projectType.toString());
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
                    data: {
                        'id': 8
                    },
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

                        if (projectCategory) {
                            const choicesInstance = project_category.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(projectCategory.toString());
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
                    data: {
                        'id': 6
                    },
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

                        if (projectTop) {
                            const choicesInstance = project_top.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(projectTop.toString());
                            }
                        }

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
                    data: {
                        'id': 4
                    },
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

                        if (projectStatus) {
                            const choicesInstance = project_status.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(projectStatus.toString());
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
                    $('#project_number').val(failedDataEdit['project_number']);
                    $('#project_name').val(failedDataEdit['project_name']);
                    $('#description').val(failedDataEdit['description']);
                    leadsCategory = failedDataEdit['project_category'];
                    leadsTop = failedDataEdit['project_top'];
                    leadsType = failedDataEdit['project_type'];
                    projectStatus = failedDataEdit['project_status'];
                    picSelected = failedDataEdit['pic_guid'];
                    clientSelected = failedDataEdit['client_guid'];
                    companySelected = failedDataEdit['company_guid'];
                    officeSelected = failedDataEdit['office_guid'];
                    pmSelected = failedDataEdit['pm_guid'];
                    commercialSelected = failedDataEdit['commercial_guid'];

                    listLeads();
                    listProjectType();
                    listProjectCategory();
                    listProjectTop();
                    listProjectStatus();
                    listOffice();
                    listCompany();
                    listClient();
                    listPICPM("add");

                    if (failedDataEdit['start_date']) {
                        let date = failedDataEdit['start_date'];

                        // Tentukan elemen input date
                        const datePicker = document.getElementById("start_date");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

                    if (failedDataEdit['due_date']) {
                        let date = failedDataEdit['due_date'];

                        // Tentukan elemen input date
                        const datePicker = document.getElementById("due_date");
                        datePicker.value = date;

                        flatpickr(datePicker, {
                            dateFormat: "Y-m-d",
                            defaultDate: date,
                        });
                    }

                    updateSliderBackground(failedDataEdit['progress']);
                }
            }
        });
    </script>
    @endpush
</x-app-layout>