<x-app-layout>
    @section('title', 'User Data')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 25px;
        }

        #drawerEnd {
            width: 100%;
        }

        #drawer-add {
            width: 100%;
        }

        @media (min-width: 768px) {
            #drawerEnd {
                width: 60%;
            }

            #drawer-add {
                width: 60%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 60%;
            }

            #drawer-add {
                width: 60%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <div class="overflow-x-auto">
                    <table id="basic_tables" class="display stripe group" style="width:100%">
                        <thead>
                            <tr>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="employee_id">EMPLOYEE ID</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="name">NAME</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="department">DEPARTMENT</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="division">DIVISION</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="position">POSITION</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="status">STATUS</th>
                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="action">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all rounded-lg">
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
    </div>

    <div id="drawerEnd" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h4>Edit User</h4>
            <button id="btn-close-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>

        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formEdit" action="{{ route('hr.user.edit.data') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-6 mb-3">
                            <label for="nik" class="inline-block mb-2 text-base font-medium">NIK<span class="text-red-400 ">*</span></label>
                            <input type="text" name="nik" value="{{ old('nik') }}" id="nik" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="NIK">
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="name_edit" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('guid_edit') }}" id="guid_edit" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ old('name_edit') }}" id="name_edit" type="text" name="name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Navbar name">
                            </div>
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
                                <input type="text" name="birth_date" id="birth_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="YYYY-MM-DD" data-provider="flatpickr" data-date-format="Y-m-d">
                            </div>
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <label for="email_edit" class="inline-block mb-2 text-base font-medium">Email <span class="text-red-400 ">*</span></label>
                            <input type="text" name="email_edit" value="{{ old('email_edit') }}" id="email_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <label for="phone_edit" class="inline-block mb-2 text-base font-medium">Phone <span class="text-red-400 ">*</span></label>
                            <input type="text" name="phone_edit" value="{{ old('phone_edit') }}" id="phone_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="signature_url" class="inline-block mb-2 text-base font-medium">Signature Url</label>
                                <input type="text" name="signature_url" value="{{ old('signature_url') }}" id="signature_url" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Signature Url">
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
                        <div class="xl:col-span-6">
                            <div>
                                <label for="leave_entitlement" class="inline-block mb-2 text-base font-medium">Leave Entitlement</label>
                                <input type="text" value="{{ old('leave_entitlement') }}" name="leave_entitlement" id="leave_entitlement" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Leave Entitlement">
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
                                <label for="religion" class="inline-block mb-2 text-base font-medium">Gender<span class="text-red-400">*</span></label>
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

                        <button type="submit" class="py-2.5 px-5 text-sm font-medium text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h4>Add User</h4>
            <button id="btn-close-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formAdd" action="{{ route('hr.user.add.data') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-6 mb-3">
                            <label for="id_employee" class="inline-block mb-2 text-base font-medium">Employee ID <span class="text-red-400 ">*</span></label>
                            <input type="text" name="id_employee" value="{{ old('id_employee') }}" id="id_employee" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Employee ID">
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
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
                            <label for="email" class="inline-block mb-2 text-base font-medium">Email <span class="text-red-400 ">*</span></label>
                            <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <label for="phone" class="inline-block mb-2 text-base font-medium">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" id="phone" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                        </div>
                        <div class="xl:col-span-6 mb-3">
                            <div>
                                <label for="type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400">*</span></label>
                                <select value="{{ old('type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type" id="type">
                                    <option value="-">-</option>
                                    <option value="First Line Management">First Line Management</option>
                                    <option value="Middle Management">Middle Management</option>
                                    <option value="Top Management">Top Management</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12 mb-3">
                            <label for="generate_password" class="inline-block mb-2 text-base font-medium">Generated Password</label>
                            <div class="flex items-center">
                                <div class="relative inline-block w-10 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                    <input type="checkbox" name="is_generate_password" id="is_generate_password" class="absolute block size-5 transition duration-300 ease-linear border-2 border-slate-200 dark:border-zink-500 rounded-full appearance-none cursor-pointer bg-white/80 dark:bg-zink-600 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-custom-500 dark:checked:border-custom-500 arrow-none after:absolute after:text-slate-500 dark:after:text-zink-200 after:content-['\eb99'] after:text-xs after:inset-0 after:flex after:items-center after:justify-center after:font-remix after:leading-none checked:after:text-custom-500 dark:checked:after:text-custom-500 checked:after:content-['\eb7b']" checked>
                                    <label for="customIconSwitch" class="block h-5 overflow-hidden duration-300 ease-linear border rounded-full cursor-pointer cursor-pointertransition border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-custom-500 peer-checked/published:border-custom-500"></label>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-12 mb-3" id="password_manual">
                            <label for="password" class="inline-block mb-2 text-base font-medium">Password</label>
                            <input type="password" name="password" value="{{ old('password') }}" id="password" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Password">
                        </div>
                        <div class="xl:col-span-12 mb-3">
                            <label for="is_notify_to_email" class="inline-block mb-2 text-base font-medium">Send Registration Data To Email</label>
                            <div class="flex items-center">
                                <div class="relative inline-block w-10 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                    <input type="checkbox" name="is_notify_to_email" id="is_notify_to_email" class="absolute block size-5 transition duration-300 ease-linear border-2 border-slate-200 dark:border-zink-500 rounded-full appearance-none cursor-pointer bg-white/80 dark:bg-zink-600 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-custom-500 dark:checked:border-custom-500 arrow-none after:absolute after:text-slate-500 dark:after:text-zink-200 after:content-['\eb99'] after:text-xs after:inset-0 after:flex after:items-center after:justify-center after:font-remix after:leading-none checked:after:text-custom-500 dark:checked:after:text-custom-500 checked:after:content-['\eb7b']" checked>
                                    <label for="customIconSwitch" class="block h-5 overflow-hidden duration-300 ease-linear border rounded-full cursor-pointer cursor-pointertransition border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-custom-500 peer-checked/published:border-custom-500"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-right justify-end p-4 pb-5 ">
                        <a href="{{ route('hr.user.view.data') }}" type="button" class="mr-2 py-2.5 px-5 text-sm font-medium text-gray-900 bg-white rounded-lg border-2 border-gray-800 border-solid hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                            Cancel
                        </a>

                        <button type="submit" class="py-2.5 px-5 text-sm font-medium text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;

        $(document).ready(function() {
            var elementDepartment = document.getElementById('department_guid');
            var elementDivision = document.getElementById('division_guid');
            var elementPosition = document.getElementById('position_guid');
            var elementRole = document.getElementById('role_guid');
            var elementOffice = document.getElementById('office_guid');
            var elementType = document.getElementById('type');
            var elementMaritalStatus = document.getElementById('marital_status');
            var elementAddresType = document.getElementById('is_main_address');
            const department = $('#department_guid');
            const division = $('#division_guid');
            const position = $('#position_guid');
            const role = $('#role_guid');
            const office = $('#office_guid');
            const type = $('#type');
            const address = $('#is_main_address');
            const marital = $('#marital_status');

            $('#basic_tables').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: true,
                length: false,
                ajax: {
                    "url": "{{ route('hr.user.get.data') }}",
                    "type": "GET",
                    "data": {

                    }
                },
                columns: [{
                        data: 'id_employee'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return data['department'] != null ? data['department']['department_name'] : "";
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return data['division'] != null ? data['division']['division_name'] : "";
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return data['position'] != null ? data['position']['position_name'] : "";
                        }
                    },
                    {
                        data: 'status',
                        render: function(data, type, row) {
                            if (data == "active") {
                                return '<span class="px-2.5 py-0.5 inline-block text-xs font-medium rounded border bg-green-100 border-transparent text-green-500 dark:bg-green-500/20 dark:border-transparent">Active</span>';
                            } else {
                                return '<span class="px-2.5 py-0.5 inline-block text-xs font-medium rounded border bg-red-100 border-transparent text-red-500 dark:bg-red-500/20 dark:border-transparent">Deleted</span>';
                            }
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            let html = '';

                            html += '<div class="flex gap-2">'
                            if (access['user']['is_read'] == true) {
                                html += '<a href="/user/detail/' + data['guid'] +  '" class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-yellow-500 hover:bg-yellow-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500" href="pages-account.html"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                            }

                            if (access['user']['is_update'] == true) {
                                html += '<button data-drawer-target="drawerEnd" data-guid="' + data['guid'] + '"type="button" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-white hover:bg-green-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="size-4"></i></button>';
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
                dom: '<<"flex flex-col md:flex-row justify-between p-2"l<"flex justify-start"f><"flex justify-end p-2"B>>t<"flex justify-between items-center p-2"ip>>',
                initComplete: function() {
                    $('.dataTables_filter label').contents().filter(function() {
                        return this.nodeType === 3;
                    }).remove();
                    $('.dataTables_filter input')
                        .wrap('<div class="relative xl:w-3/6"></div>')
                        .attr('placeholder', 'Search for ...')
                        .before(`
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-600">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        `);
                },
                buttons: access['user']['is_create'] ? [{
                    text: '<i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span>',
                    className: "text-white transition-all duration-200 ease-linear btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                    action: function() {
                        openDrawerAdd();
                    }
                }] : [],
                displayLength: 6,
                lengthChange: false
            });

            $("#basic_tables").on('click', '.edit-btn', function() {
                const drawer = document.getElementById("drawerEnd");
                const guid = $(this).data('guid');

                $.ajax({
                    url: 'user/edit/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#name_edit').val(response.data.name);
                        $('#guid_edit').val(response.data.guid);
                        $('#place_birth').val(response.data.place_birth);

                        if (response.data.birth_date) {
                            let dateOfBirth = response.data.birth_date;
                            let formattedDate;

                            // Periksa apakah tanggal dalam format 'Y-m-d' atau 'd M, Y'
                            const birthDateFormat = /^\d{4}-\d{2}-\d{2}$/; // Format 'Y-m-d'

                            if (birthDateFormat.test(dateOfBirth)) {
                                // Format 'Y-m-d' -> 'd M, Y'
                                formattedDate = new Date(dateOfBirth).toLocaleDateString('en-GB', {
                                    day: '2-digit',
                                    month: 'short',
                                    year: 'numeric',
                                });
                                console.log("Formatted Date (Y-m-d to d M, Y):", formattedDate);
                            } else {
                                formattedDate = dateOfBirth;
                            }

                            // Tentukan elemen input date
                            const datePicker = document.getElementById("birth_date");
                            datePicker.value = formattedDate;

                            flatpickr(datePicker, {
                                dateFormat: "d M, Y",
                                defaultDate: formattedDate,
                            });
                        }

                        $('#birth_place').val(response.data.birth_place);
                        $('#nik').val(response.data.nik);
                        $('#email_edit').val(response.data.email);
                        $('#phone_edit').val(response.data.phone_number);
                        $('#signature_url').val(response.data.signature_url);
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


                        drawer.classList.remove('hidden');
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });


            //LISTENER SUBMIT FORM ADD AND EDIT
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

                if (!$('#is_generate_password').prop('checked')) {
                    $('#is_generate_password').val("false");
                }

                if (!$('#is_notify_to_email').prop('checked')) {
                    $('#is_notify_to_email').val("false");
                }

                document.getElementById('backDropDiv').classList.remove('hidden');
                document.getElementById('spinner').classList.remove('hidden');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('backDropDiv').classList.remove('hidden');
                document.getElementById('spinner').classList.remove('hidden');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            //LISTENER CLOSE DRAWER
            $('#drawer-add').on('click', '#btn-close-add', function(e) {
                e.preventDefault();

                window.location.href = "{{ route('hr.user.view.data')}}";
            });

            $('#drawerEnd').on('click', '#btn-close-edit', function(e) {
                e.preventDefault();

                window.location.href = "{{ route('hr.user.view.data')}}";
            });

            //RENDER CHOICES TYPE
            if (elementType) {
                renderChoices(elementType);
            }

            if (elementMaritalStatus) {
                renderChoices(elementMaritalStatus);
            }

            if (elementAddresType) {
                renderChoices(elementAddresType);
            }

            // RENDER CHOICES DIVISION
            const initialChoicesInstance = new Choices(division[0], {
                searchEnabled: true,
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
            })

            //LISTENER PASSWORD GENERATE
            $('#is_generate_password').on('change', function() {
                console.log($('#is_generate_password').prop('checked'));
                if ($('#is_generate_password').prop('checked') == true) {
                    $('#password_manual').hide();
                } else {
                    $('#password_manual').show();
                }
            });


            //FUNCTION
            function openDrawerAdd() {
                const drawer = document.getElementById('drawer-add');
                $('#password_manual').hide();
                $('#address_type').val("Main Address");
                listOffice();
                listRole();
                listDepartment();
                listDivision(department.val());
                listPosition();
                drawer.classList.remove('hidden');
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
                        });

                        department.data('choices', newChoicesInstance);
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
                        });

                        division.data('choices', newChoicesInstance);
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
                        });

                        office.data('choices', newChoicesInstance);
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
                        });

                        position.data('choices', newChoicesInstance);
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
                        });

                        role.data('choices', newChoicesInstance);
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
    @endpush
</x-app-layout>