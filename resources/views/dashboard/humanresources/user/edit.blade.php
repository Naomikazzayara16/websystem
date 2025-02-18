<x-app-layout>
    @section('title', 'User Edit')
    @section('title-right')
        <a href="/user" class="flex items-center text-red-400 hover:text-red-600 dark:text-zink-200 text-[16px]"><span>Back</span><span><i data-lucide="arrow-right" class="ml-2 fill-red-100 dark:fill-zink-500"></i></span></a>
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
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg overflow-y-auto" id="customerList">
            <div class="card-body rounded-lg">
                <form id="formEdit" action="{{ route('hr.user.edit.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-12 mb-2">
                            <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover object-center w-full h-full border-0 rounded-full user-profile-image">
                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                    <input id="profile-img-file-input" name="photo_url" type="file" class="hidden profile-img-file-input">
                                    <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ old('name') }}" id="name" type="text" name="name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="nik" class="inline-block mb-2 text-base font-medium">NIK<span class="text-red-400 ">*</span></label>
                            <input type="text" name="nik" value="{{ old('nik') }}" id="nik" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="NIK">
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="birth_place" class="inline-block mb-2 text-base font-medium">Place Of Birth<span class="text-red-400">*</span></label>
                                <input type="text" name="birth_place" value="{{ old('birth_place') }}" id="birth_place" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Place Of Birt">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="birth_date" class="inline-block mb-2 text-base font-medium">Date Of Birth<span class="text-red-400">*</span></label>
                                <input type="text" name="birth_date" id="birth_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="gender" class="inline-block mb-2 text-base font-medium">Gender<span class="text-red-400">*</span></label>
                                <select value="{{ old('gender') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="gender" id="gender">
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="religion" class="inline-block mb-2 text-base font-medium">Religion<span class="text-red-400">*</span></label>
                                <select value="{{ old('religion') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="religion" id="religion">
                                    <option value="islam">Islam</option>
                                    <option value="catholicism">Catholicism</option>
                                    <option value="protestantism">Protestantism</option>
                                    <option value="hinduism">Hinduism</option>
                                    <option value="buddhism">Buddhism</option>
                                    <option value="confucianism">Confucianism</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="url_signature" class="inline-block mb-2 text-base font-medium">Signature Url</label>
                                <input type="text" name="url_signature" value="{{ old('url_signature') }}" id="url_signature" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Signature Url">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="bank" class="inline-block mb-2 text-base font-medium">Bank</label>
                                <input type="text" name="bank" value="{{ old('bank') }}" id="bank" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Bank">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="account_number" class="inline-block mb-2 text-base font-medium">Bank Account Number</label>
                                <input type="text" name="account_number" value="{{ old('account_number') }}" id="account_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Bank Account Number">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="marital_status" class="inline-block mb-2 text-base font-medium">Marital Status</label>
                                <select value="{{ old('marital_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="marital_status" id="marital_status">
                                    <option value="false">Single</option>
                                    <option value="true">Married</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="is_main_address" class="inline-block mb-2 text-base font-medium">Address Type</label>
                                <input type="hidden" name="address_type" value="{{ old('address_type') }}" id="address_type" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <select value="{{ old('is_main_address') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_address" id="is_main_address">
                                    <option value="true">Main Address</option>
                                    <option value="false">Other Address</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="address" class="inline-block mb-2 text-base font-medium">Address</label>
                                <input type="text" name="address" value="{{ old('address') }}" id="address" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Address">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="city" class="inline-block mb-2 text-base font-medium">City</label>
                            <input type="text" name="city" value="{{ old('city') }}" id="city" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="City">
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="village" class="inline-block mb-2 text-base font-medium">Village</label>
                                <input type="text" value="{{ old('village') }}" name="village" id="village" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Village">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="postal_code" class="inline-block mb-2 text-base font-medium">Postal Code</label>
                                <input type="text" value="{{ old('postal_code') }}" name="postal_code" id="postal_code" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Postal Code">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="phone" class="inline-block mb-2 text-base font-medium">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" id="phone" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                        </div>
                        <div class="xl:col-span-3">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Email <span class="text-red-400 ">*</span></label>
                            <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="role_guid" class="inline-block mb-2 text-base font-medium">Role<span class="text-red-400">*</span></label>
                                <select value="{{ old('role_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="role_guid" id="role_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400">*</span></label>
                                <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department<span class="text-red-400">*</span></label>
                                <select value="{{ old('department_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid" id="department_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="division_guid" class="inline-block mb-2 text-base font-medium">Division</label>
                                <select value="{{ old('division_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="division_guid" id="division_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="position_guid" class="inline-block mb-2 text-base font-medium">Position<span class="text-red-400">*</span></label>
                                <select value="{{ old('position_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="position_guid" id="position_guid">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="status_user_id" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400">*</span></label>
                                <select value="{{ old('status_user_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_user_id" id="status_user_id">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400">*</span></label>
                                <select value="{{ old('status_type_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_type_id" id="status_type_id">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="leave_entitlement" class="inline-block mb-2 text-base font-medium">Leave Entitlement</label>
                                <input type="text" value="{{ old('leave_entitlement') }}" name="leave_entitlement" id="leave_entitlement" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Leave Entitlement">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="start_contract" class="inline-block mb-2 text-base font-medium">Start Contract</label>
                                <input type="text" name="start_contract" id="start_contract" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="end_contract" class="inline-block mb-2 text-base font-medium">End Contract</label>
                                <input type="text" name="end_contract" id="end_contract" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                            </div>
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="reset-filter"  class="text-slate-500 bg-white btn hover:text-slate-500 hover:bg-slate-100 focus:text-slate-500 focus:bg-slate-100 active:text-slate-500 active:bg-slate-100 dark:bg-zink-600 dark:hover:bg-slate-500/10 dark:focus:bg-slate-500/10 dark:active:bg-slate-500/10">Reset</button>

                        <button id="buttonEdit" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <div id="loadingUpdate" class="hidden">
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
    <!-- Content End -->

    @push('page-js')

    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var elementDepartment = document.getElementById('department_guid');
            var elementDivision = document.getElementById('division_guid');
            var elementPosition = document.getElementById('position_guid');
            var elementRole = document.getElementById('role_guid');
            var elementOffice = document.getElementById('office_guid');
            var elementType = document.getElementById('type');
            var elementMaritalStatus = document.getElementById('marital_status');
            var elementAddresType = document.getElementById('is_main_address');
            var elementStatusType = document.getElementById('status_type_id');
            var elementStatusUser = document.getElementById('status_user_id');
            var elementGender = document.getElementById('gender');
            var elementReligion = document.getElementById('religion');
            const department = $('#department_guid');
            const status_user = $('#status_user_id');
            const status_type = $('#status_type_id');
            const division = $('#division_guid');
            const position = $('#position_guid');
            const role = $('#role_guid');
            const office = $('#office_guid');
            const type = $('#type');
            const address = $('#is_main_address');
            const marital = $('#marital_status');
            const gender = $('#gender');
            const religion = $('#religion');
            var officeSelected = null;
            var positionSelected = null;
            var divisionSelected = null;
            var departmentSelected = null;
            var roleSelected = null;
            var statusUserSelected = null;
            var statusTypeSelected = null;

            if (elementMaritalStatus) {
                renderChoices(elementMaritalStatus, "Select Marital Status");
            }

            if (elementAddresType) {
                renderChoices(elementAddresType, "Select Address Type");
            }

            if (elementGender) {
                renderChoices(elementGender, "Select Gender");
            }

            if (elementReligion) {
                renderChoices(elementReligion, "Select Religion");
            }

            // RENDER CHOICES DIVISION
            const initialChoicesInstance = new Choices(division[0], {
                searchEnabled: true,
                removeItemButton: true
            });
            division.data('choices', initialChoicesInstance);

            //UPDATE LIST DIVISION SESUAI DEPARTMENT
            department.on('change', function() {
                listDivision(department.val());
            });

            address.on('change', function() {
                if ($('#is_main_address').val() == "true") {
                    $('#address_type').val("Main Address");
                } else {
                    $('#address_type').val("Other Address");
                }
            });

            $('#address_type').val("Main Address");

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            getData();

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

            //FUNCTION
            function getData() {
                let pathArray = window.location.pathname.split('/');
                let guid = pathArray[pathArray.length - 1];

                $.ajax({
                    url: '/user/' + guid,
                    method: 'GET',
                    success: function(response) {
                        if(response.data.url_photo != null){
                            $('.user-profile-image').attr('src', response.data.url_photo);
                        }
                        $('#name').val(response.data.name);
                        $('#guid').val(response.data.guid);
                        $('#place_birth').val(response.data.place_birth);

                        officeSelected = response.data.office_guid;
                        departmentSelected = response.data.department_guid;
                        divisionSelected = response.data.division_guid;
                        positionSelected = response.data.position_guid;
                        roleSelected = response.data.role_guid;
                        statusUserSelected = response.data.status_user_id;
                        statusTypeSelected = response.data.status_type_id;
                        listOffice();
                        listRole();
                        listDepartment();
                        listDivision(response.data.department_guid);
                        listPosition();
                        listStatusUser();
                        listStatusType();

                        if (response.data.birth_date) {
                            let dateOfBirth = response.data.birth_date;

                            // Tentukan elemen input date
                            const datePicker = document.getElementById("birth_date");
                            datePicker.value = dateOfBirth;

                            flatpickr(datePicker, {
                                dateFormat: "Y-m-d",
                                defaultDate: dateOfBirth,
                            });
                        }

                        if (response.data.start_contract) {
                            let dateOfBirth = response.data.start_contract;

                            // Tentukan elemen input date
                            const datePicker = document.getElementById("start_contract");
                            datePicker.value = dateOfBirth;

                            flatpickr(datePicker, {
                                dateFormat: "Y-m-d",
                                defaultDate: dateOfBirth,
                            });
                        }

                        if (response.data.end_contract) {
                            let dateOfBirth = response.data.end_contract;

                            // Tentukan elemen input date
                            const datePicker = document.getElementById("end_contract");
                            datePicker.value = dateOfBirth;

                            flatpickr(datePicker, {
                                dateFormat: "Y-m-d",
                                defaultDate: dateOfBirth,
                            });
                        }

                        $('#birth_place').val(response.data.birth_place);
                        $('#nik').val(response.data.nik);
                        $('#email').val(response.data.email);
                        $('#phone').val(response.data.phone_number);
                        $('#url_signature').val(response.data.url_signature);
                        $('#bank').val(response.data.bank_account);
                        $('#account_number').val(response.data.account_number);

                        $('#address').val(response.data.address);
                        $('#address_type').val(response.data.address_type);
                        $('#postal_code').val(response.data.postal_code);
                        $('#city').val(response.data.city);
                        $('#village').val(response.data.village);
                        $('#leave_entitlement').val(response.data.leave_entitlement);

                        //MARITAL
                        const $element1 = $('#marital_status');
                        const choicesInstance1 = $element1.data('choices');

                        if (choicesInstance1) {
                            choicesInstance1.destroy();
                        }

                        // Inisialisasi ulang Choices
                        const newChoicesInstance1 = new Choices($element1[0], {
                            searchEnabled: true
                        });
                        $element1.data('choices', newChoicesInstance1);

                        if (response.data.marital_status) {
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue("true");
                            }
                        } else {
                            const choicesInstance = $element1.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue("false");
                            }
                        }

                        const $element2 = $('#is_main_address');
                        const choicesInstance2 = $element2.data('choices');

                        if (choicesInstance2) {
                            choicesInstance2.destroy();
                        }

                        // Inisialisasi ulang Choices
                        const newChoicesInstance2 = new Choices($element2[0], {
                            searchEnabled: true
                        });
                        $element2.data('choices', newChoicesInstance2);

                        if (response.data.is_main_address) {
                            const choicesInstance3 = $element2.data('choices');
                            if (choicesInstance3) {
                                choicesInstance3.setChoiceByValue("true");
                            }
                        } else {
                            const choicesInstance3 = $element2.data('choices');
                            if (choicesInstance3) {
                                choicesInstance3.setChoiceByValue("false");
                            }
                        }

                        //GENDER
                        const $element3 = $('#gender');
                        const choicesInstance3 = $element3.data('choices');

                        if (choicesInstance3) {
                            choicesInstance3.destroy();
                        }

                        // Inisialisasi ulang Choices
                        const newChoicesInstance3 = new Choices($element3[0], {
                            searchEnabled: true,
                            placeholderValue: "Select Gender"
                        });
                        $element3.data('choices', newChoicesInstance3);

                        if (response.data.gender != null) {
                            const choicesInstance = $element3.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(response.data.gender);
                            }
                        }

                        //RELIGION
                        const $element4 = $('#religion');
                        const choicesInstance4 = $element4.data('choices');

                        if (choicesInstance4) {
                            choicesInstance4.destroy();
                        }

                        // Inisialisasi ulang Choices
                        const newChoicesInstance4 = new Choices($element4[0], {
                            searchEnabled: true,
                            placeholderValue: "Select Religion"
                        });
                        $element4.data('choices', newChoicesInstance4);

                        if (response.data.religion != null) {
                            const choicesInstance = $element4.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(response.data.religion);
                            }
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listStatusType() {
                status_type.empty();

                $.ajax({
                    url: '/masterdata/status-type/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            status_type.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementStatusType);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            status_type.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(status_type[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select User Type'
                        });

                        status_type.data('choices', newChoicesInstance);

                        if (statusTypeSelected) {
                            const choicesInstance = status_type.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(statusTypeSelected.toString());
                            }
                        }

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listDepartment() {
                department.empty();

                $.ajax({
                    url: '/masterdata/department/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(depart) {
                            const option = new Option(depart.department_name, depart.guid, false, false);
                            department.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementDepartment);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(department[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Department'
                        });

                        department.data('choices', newChoicesInstance);

                        if (departmentSelected) {
                            const choicesInstance = department.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(departmentSelected.toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listStatusUser() {
                status_user.empty();

                $.ajax({
                    url: '/masterdata/status-user/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(item) {
                            const option = new Option(item.value1, item.id, false, false);
                            status_user.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementStatusUser);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();

                            status_user.removeData('choices');
                        }

                        const newChoicesInstance = new Choices(status_user[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select User Status'
                        });

                        status_user.data('choices', newChoicesInstance);

                        if (statusUserSelected) {
                            const choicesInstance = status_user.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(statusUserSelected.toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listDivision(department_guid) {
                division.empty();

                $.ajax({
                    url: '/masterdata/division/list/' + department_guid,
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(divisions) {
                            const option = new Option(divisions.division_name, divisions.guid, false, false);
                            division.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementDivision);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(division[0], {
                            searchEnabled: true,
                            removeItemButton: true,
                            placeholderValue: 'Select Division'
                        });

                        division.data('choices', newChoicesInstance);

                        if (divisionSelected) {
                            const choicesInstance = division.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(divisionSelected.toString());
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
                    url: '/masterdata/office/list',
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

            function listPosition() {
                position.empty();

                $.ajax({
                    url: '/masterdata/position/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(positions) {
                            const option = new Option(positions.position_name, positions.guid, false, false);
                            position.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementPosition);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(position[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Position'
                        });

                        position.data('choices', newChoicesInstance);

                        if (positionSelected) {
                            const choicesInstance = position.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(positionSelected.toString());
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listRole() {
                role.empty();

                $.ajax({
                    url: '/role/list',
                    method: 'GET',
                    success: function(response) {
                        response.data.forEach(function(roles) {
                            const option = new Option(roles.name, roles.guid, false, false);
                            role.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementRole);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(role[0], {
                            searchEnabled: true,
                            placeholderValue: 'Select Role'
                        });

                        role.data('choices', newChoicesInstance);

                        if (roleSelected) {
                            const choicesInstance = role.data('choices');
                            if (choicesInstance) {
                                choicesInstance.setChoiceByValue(roleSelected.toString());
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
        });
    </script>
    @endpush
</x-app-layout>