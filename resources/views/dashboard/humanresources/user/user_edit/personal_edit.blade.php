<!-- Content Start -->
<div class="card rounded-lg overflow-y-auto" id="customerList">
    <div class="card-body rounded-lg">
        <form id="formEdit" action="{{ route('hr.user.edit.data') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">

                <div class="xl:col-span-6">
                    <div>
                        <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                        <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                        <input value="{{ old('name') }}" id="name" type="text" name="name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400">*</span></label>
                        <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="role_guid" class="inline-block mb-2 text-base font-medium">Role<span class="text-red-400">*</span></label>
                        <select value="{{ old('role_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="role_guid" id="role_guid">
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department<span class="text-red-400">*</span></label>
                        <select value="{{ old('department_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid" id="department_guid">
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="division_guid" class="inline-block mb-2 text-base font-medium">Division</label>
                        <select value="{{ old('division_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="division_guid" id="division_guid">
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="position_guid" class="inline-block mb-2 text-base font-medium">Position<span class="text-red-400">*</span></label>
                        <select value="{{ old('position_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="position_guid" id="position_guid">
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <label for="nik" class="inline-block mb-2 text-base font-medium">NIK<span class="text-red-400 ">*</span></label>
                    <input type="text" name="nik" value="{{ old('nik') }}" id="nik" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="NIK">
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="birth_place" class="inline-block mb-2 text-base font-medium">Place Of Birth<span class="text-red-400">*</span></label>
                        <input type="text" name="birth_place" value="{{ old('birth_place') }}" id="birth_place" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Place Of Birt">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="birth_date" class="inline-block mb-2 text-base font-medium">Date Of Birth<span class="text-red-400">*</span></label>
                        <input type="text" name="birth_date" id="birth_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <label for="email" class="inline-block mb-2 text-base font-medium">Email <span class="text-red-400 ">*</span></label>
                    <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                </div>
                <div class="xl:col-span-6 mb-3">
                    <label for="phone" class="inline-block mb-2 text-base font-medium">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" id="phone" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="url_signature" class="inline-block mb-2 text-base font-medium">Signature Url</label>
                        <input type="text" name="url_signature" value="{{ old('url_signature') }}" id="url_signature" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Signature Url">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="bank" class="inline-block mb-2 text-base font-medium">Bank</label>
                        <input type="text" name="bank" value="{{ old('bank') }}" id="bank" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Bank">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="account_number" class="inline-block mb-2 text-base font-medium">Bank Account Number</label>
                        <input type="text" name="account_number" value="{{ old('account_number') }}" id="account_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Bank Account Number">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="marital_status" class="inline-block mb-2 text-base font-medium">Marital Status</label>
                        <select value="{{ old('marital_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="marital_status" id="marital_status">
                            <option value="false">Single</option>
                            <option value="true">Married</option>
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="is_main_address" class="inline-block mb-2 text-base font-medium">Address Type</label>
                        <input type="hidden" name="address_type" value="{{ old('address_type') }}" id="address_type" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                        <select value="{{ old('is_main_address') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_address" id="is_main_address">
                            <option value="true">Main Address</option>
                            <option value="false">Other Address</option>
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="address" class="inline-block mb-2 text-base font-medium">Address</label>
                        <input type="text" name="address" value="{{ old('address') }}" id="address" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Address">
                    </div>
                </div>
                <div class="xl:col-span-6">
                    <label for="city" class="inline-block mb-2 text-base font-medium">City</label>
                    <input type="text" name="city" value="{{ old('city') }}" id="city" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="City">
                </div>
                <div class="xl:col-span-6">
                    <div>
                        <label for="village" class="inline-block mb-2 text-base font-medium">Village</label>
                        <input type="text" value="{{ old('village') }}" name="village" id="village" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Village">
                    </div>
                </div>
                <div class="xl:col-span-6">
                    <div>
                        <label for="postal_code" class="inline-block mb-2 text-base font-medium">Postal Code</label>
                        <input type="text" value="{{ old('postal_code') }}" name="postal_code" id="postal_code" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Postal Code">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="status_user_id" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400">*</span></label>
                        <select value="{{ old('status_user_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_user_id" id="status_user_id">
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400">*</span></label>
                        <select value="{{ old('status_type_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_type_id" id="status_type_id">
                        </select>
                    </div>
                </div>
                <div class="xl:col-span-6">
                    <div>
                        <label for="leave_entitlement" class="inline-block mb-2 text-base font-medium">Leave Entitlement</label>
                        <input type="text" value="{{ old('leave_entitlement') }}" name="leave_entitlement" id="leave_entitlement" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Leave Entitlement">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="start_contract" class="inline-block mb-2 text-base font-medium">Start Contract</label>
                        <input type="text" name="start_contract" id="start_contract" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                    </div>
                </div>
                <div class="xl:col-span-6 mb-3">
                    <div>
                        <label for="end_contract" class="inline-block mb-2 text-base font-medium">End Contract</label>
                        <input type="text" name="end_contract" id="end_contract" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                    </div>
                </div>

                <div class="xl:col-span-6">
                    <div>
                        <label for="gender" class="inline-block mb-2 text-base font-medium">Gender<span class="text-red-400">*</span></label>
                        <div class="flex flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <input id="male" name="gender" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="male">
                                <label for="radioInline1" class="align-middle">
                                    Male
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="female" name="gender" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="female">
                                <label for="female" class="align-middle">
                                    Female
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-6">
                    <div>
                        <label for="religion" class="inline-block mb-2 text-base font-medium">Religion<span class="text-red-400">*</span></label>
                        <div class="flex flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <input id="islam" name="religion" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="islam" checked>
                                <label for="radioInline1" class="align-middle">
                                    Islam
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="protestantism" name="religion" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="protestantism">
                                <label for="protestantism" class="align-middle">
                                    Protestantism
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="catholicism" name="religion" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="catholicism">
                                <label for="catholicism" class="align-middle">
                                    Catholicism
                                </label>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <input id="hinduism" name="religion" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="hinduism">
                                <label for="radioInline1" class="align-middle">
                                    Hinduism
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="uddhism" name="religion" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="Buddhism">
                                <label for="buddhism" class="align-middle">
                                    Buddhism
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input id="confucianism" name="religion" class="border rounded-full cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-800 checked:border-custom-800 dark:checked:bg-custom-800 dark:checked:border-custom-800" type="radio" value="Confucianism">
                                <label for="confucianism" class="align-middle">
                                    Confucianism
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-right justify-end p-4 pb-5 ">
                <a href="{{ route('hr.user.view.data') }}" type="button" class="mr-2 py-2.5 px-5 text-sm font-medium text-gray-900 bg-white rounded-lg border-2 border-gray-800 border-solid hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                    Cancel
                </a>

                <button id="buttonEdit" type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
<!-- CONTENT END -->

<!-- JS -->
<script src="{{ asset('./assets/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>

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
        var officeSelected = null;
        var positionSelected = null;
        var divisionSelected = null;
        var departmentSelected = null;
        var roleSelected = null;
        var statusUserSelected = null;
        var statusTypeSelected = null;

        if (elementMaritalStatus) {
            renderChoices(elementMaritalStatus);
        }

        if (elementAddresType) {
            renderChoices(elementAddresType);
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

        //FUNCTION
        function getData() {
            let pathArray = window.location.pathname.split('/');
            let guid = pathArray[pathArray.length - 1];

            $.ajax({
                url: '/user/' + guid,
                method: 'GET',
                success: function(response) {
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

                    if (response.data.gender === 'female') {
                        $('#female').prop('checked', true);
                    } else if (response.data.gender === 'male') {
                        $('#male').prop('checked', true);
                    }

                    if (response.data.religion === 'islam') {
                        $('#islam').prop('checked', true);
                    } else if (response.data.religion === 'protestantism') {
                        $('#protestantism').prop('checked', true);
                    } else if (response.data.religion === 'catholicism') {
                        $('#catholicism').prop('checked', true);
                    } else if (response.data.religion === 'hinduism') {
                        $('#hinduism').prop('checked', true);
                    } else if (response.data.religion === 'buddhism') {
                        $('#buddhism').prop('checked', true);
                    } else if (response.data.religion === 'confucianism') {
                        $('#confucianism').prop('checked', true);
                    }

                    //MARITAL
                    const $element = $('#marital_status');
                    const choicesInstance = $element.data('choices');

                    if (choicesInstance) {
                        choicesInstance.destroy();
                    }

                    // Inisialisasi ulang Choices
                    const newChoicesInstance = new Choices($element[0], {
                        searchEnabled: true
                    });
                    $element.data('choices', newChoicesInstance);

                    if (response.data.marital_status) {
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
    });
</script>