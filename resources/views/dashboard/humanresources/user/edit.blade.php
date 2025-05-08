<x-app-layout>
    @section('title', 'Edit Employee')
    @section('title-right')
    <a href="/employee-list" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></a>
    @endsection

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        .choices {
            margin-bottom: 0 !important;
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <div>
                    <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                        <li class="group active">
                            <a href="/employee-list/edit/{{ $guid }}" data-tab-toggle data-target="home" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Profile</a>
                        </li>
                        <li class="group">
                            <a href="javascript:void(0);" data-tab-toggle data-target="Profile" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Family</a>
                        </li>
                        <li class="group">
                            <a href="javascript:void(0);" data-tab-toggle data-target="setting" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Skills</a>
                        </li>
                        <li class="group">
                            <a href="javascript:void(0);" data-tab-toggle data-target="contact" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Work</a>
                        </li>
                        <li class="group">
                            <a href="javascript:void(0);" data-tab-toggle data-target="contact" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Project</a>
                        </li>
                        <li class="group">
                            <a href="javascript:void(0);" data-tab-toggle data-target="contact" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Education</a>
                        </li>
                        <li class="group">
                            <a href="javascript:void(0);" data-tab-toggle data-target="contact" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Organitation</a>
                        </li>
                        <li class="group">
                            <a href="javascript:void(0);" data-tab-toggle data-target="contact" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Courses</a>
                        </li>
                    </ul>
                </div>
                <form id="formEdit" action="{{ route('hr.user.edit.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="flex flex-col justify-center items-center xl:col-span-3 mb-2">
                            <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover object-center w-full h-full border-0 rounded-full user-profile-image">
                                <div class="div-inisial hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="labelInisial"></label></div>
                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                    <input id="profile-img-file-input" name="photo_url" type="file" class="hidden profile-img-file-input">
                                    <input id="image-prev" name="image-prev" type="hidden" class="hidden profile-img-file-input">
                                    <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                    </label>
                                </div>
                            </div>
                            <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                            @error('photo_url')
                            <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-9">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                <div class="xl:col-span-9">
                                    <div>
                                        <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                        <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                        <input value="{{ old('name') }}" id="name" type="text" name="name" class="form-input mb-1 {{ $errors->has('name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                        @error('name')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                </div>
                                <div class="xl:col-span-3">
                                    <label for="phone" class="inline-block mb-2 text-base font-medium">Phone</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}" id="phone" class="form-input mb-1 {{ $errors->has('phone') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone">
                                    @error('phone')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                                <div class="xl:col-span-4">
                                    <div>
                                        <label for="birth_date" class="inline-block mb-2 text-base font-medium">Date Of Birth<span class="text-red-400">*</span></label>
                                        <input type="text" name="birth_date" id="birth_date" class="form-input mb-1 {{ $errors->has('birth_date') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                        @error('birth_date')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                </div>
                                <div class="xl:col-span-4">
                                    <div>
                                        <label for="gender" class="inline-block mb-2 text-base font-medium">Gender<span class="text-red-400">*</span></label>
                                        <select value="{{ old('gender') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="gender" id="gender">
                                            <option value="Laki-Laki">Laki-Laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="xl:col-span-4">
                                    <div>
                                        <label for="religion" class="inline-block mb-2 text-base font-medium">Religion<span class="text-red-400">*</span></label>
                                        <select value="{{ old('religion') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="religion" id="religion">
                                            <option value="Islam">Islam</option>
                                            <option value="Catholicism">Catholicism</option>
                                            <option value="Protestantism">Protestantism</option>
                                            <option value="Hinduism">Hinduism</option>
                                            <option value="Buddhism">Buddhism</option>
                                            <option value="Confucianism">Confucianism</option>
                                        </select>
                                        @error('religion')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                </div>
                                <div class="xl:col-span-4">
                                    <div>
                                        <label for="is_main_address" class="inline-block mb-2 text-base font-medium">Main Address</label>
                                        <input type="hidden" name="address_type" value="{{ old('address_type') }}" id="address_type" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                        <select value="{{ old('is_main_address') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_address" id="is_main_address">
                                            <option value="true">True</option>
                                            <option value="false">False</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="xl:col-span-8">
                                    <div>
                                        <label for="address" class="inline-block mb-2 text-base font-medium">Address</label>
                                        <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address" name="address" rows="1"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="nik" class="inline-block mb-2 text-base font-medium">NIP<span class="text-red-400 ">*</span></label>
                            <input value="{{ old('nik') }}" id="nik" type="text" name="nik" class="form-input mb-1 {{ $errors->has('nik') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input NIP">
                            @error('nik')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400">*</span></label>
                                <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                </select>
                                @error('office_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="role_guid" class="inline-block mb-2 text-base font-medium">Role<span class="text-red-400">*</span></label>
                                <select value="{{ old('role_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="role_guid" id="role_guid">
                                </select>
                                @error('role_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400">*</span></label>
                                <select value="{{ old('status_type_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="status_type_id" id="status_type_id">
                                </select>
                                @error('status_type_id')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Email <span class="text-red-400 ">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" id="email" class="form-input mb-1 {{ $errors->has('email') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                            @error('email')
                            <span class="text-sm text-red-400">{{ $message }}</span>
                            @endError
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Department<span class="text-red-400">*</span></label>
                                <select value="{{ old('department_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="department_guid" id="department_guid">
                                </select>
                                @error('department_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="position_guid" class="inline-block mb-2 text-base font-medium">Position<span class="text-red-400">*</span></label>
                                <select value="{{ old('position_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="position_guid" id="position_guid">
                                </select>
                                @error('position_guid')
                                <span class=" text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="division_guid" class="inline-block mb-2 text-base font-medium">Division</label>
                                <select value="{{ old('division_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="division_guid" id="division_guid">
                                </select>
                                @error('division_guid')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="bank" class="inline-block mb-2 text-base font-medium">Bank</label>
                                <input type="text" name="bank" value="{{ old('bank') }}" id="bank" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Bank">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="account_number" class="inline-block mb-2 text-base font-medium">Bank Account Number</label>
                                <input type="text" name="account_number" value="{{ old('account_number') }}" id="account_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Bank Account Number">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <div>
                                <label for="npwp" class="inline-block mb-2 text-base font-medium">NPWP</label>
                                <input type="text" name="npwp" value="{{ old('npwp') }}" id="npwp" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input NPWP">
                            </div>
                        </div>
                        <div class="xl:col-span-3">
                            <label for="status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400">*</span></label>
                            <div class="flex items-center">
                                <div class="relative inline-block w-12 align-middle transition duration-200 ease-in ltr:mr-2 rtl:ml-2">
                                    <input type="checkbox" name="status" id="status" class="absolute block w-6 h-6 transition duration-300 ease-linear border-2 rounded-full appearance-none cursor-pointer border-slate-200 dark:border-zink-500 bg-white/80 dark:bg-zink-400 peer/published checked:bg-white dark:checked:bg-white ltr:checked:right-0 rtl:checked:left-0 checked:bg-none checked:border-green-500 dark:checked:border-green-500 arrow-none" checked>
                                    <label for="customIconSwitch" class="block h-6 overflow-hidden transition duration-300 ease-linear border rounded-full cursor-pointer border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-green-500 peer-checked/published:border-green-500"></label>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="url_signature" class="inline-block mb-2 text-base font-medium">Signature Url</label>
                                <input id="url_signature" name="url_signature" type="file" class="cursor-pointer form-file {{ $errors->has('url_signature') ? ' border-red-400 dark:border-red-400 focus:outline-none focus:border-red-500 ' : ' border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 ' }}" placeholder="Enter your name">
                                <input id="image-signature-prev" name="image-signature-prev" type="hidden" class="cursor-pointer form-file {{ $errors->has('url_signature') ? ' border-red-400 dark:border-red-400 focus:outline-none focus:border-red-500 ' : ' border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 ' }}" placeholder="Enter your name">
                                <img id="image-preview" class="mt-2 h-24">
                                @error('url_signature')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="url_document" class="inline-block mb-2 text-base font-medium">Document</label>
                                <input id="url_document" name="url_document" type="file" class="cursor-pointer form-file {{ $errors->has('url_document') ? ' border-red-400 dark:border-red-400 focus:outline-none focus:border-red-500 ' : ' border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 ' }}" placeholder="Enter your name">
                                <input id="url_document_edit_prev" name="url_document_edit_prev" type="hidden" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                <div class="flex items-center gap-3" id="document-preview-wrapper" style="display: none;">
                                    <a href="#" id="document-preview-link" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                        <i id="file-icon" class="mt-2 block text-2xl leading-none mb-0"></i>
                                        <p id="file-name" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                                    </a>
                                </div>
                                @error('url_document')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                @endError
                            </div>
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <a href="/employee-list" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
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
    <script>
        $(document).ready(function() {
            var elementDepartment = document.getElementById('department_guid');
            var elementDivision = document.getElementById('division_guid');
            var elementPosition = document.getElementById('position_guid');
            var elementRole = document.getElementById('role_guid');
            var elementOffice = document.getElementById('office_guid');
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
            const address = $('#is_main_address');
            const gender = $('#gender');
            const religion = $('#religion');
            var officeSelected = null;
            var positionSelected = null;
            var divisionSelected = null;
            var departmentSelected = null;
            var roleSelected = null;
            var statusUserSelected = null;
            var statusTypeSelected = null;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;

            failedEdit();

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

            document.getElementById('url_signature').addEventListener('change', function(event) {
                const file = event.target.files[0];

                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        document.getElementById('image-preview').src = e.target.result;
                    };

                    reader.readAsDataURL(file);
                } else {
                    document.getElementById('image-preview').src = '';
                }
            });

            //FUNCTION
            function getData() {
                let pathArray = window.location.pathname.split('/');
                let guid = pathArray[pathArray.length - 1];

                if (failedDataEdit == null) {
                    $.ajax({
                        url: '/employee-list/' + guid,
                        method: 'GET',
                        success: function(response) {
                            if (response.data.url_photo != null) {
                                $('.user-profile-image').attr('src', response.data.url_photo);
                                $('#image-prev').val(response.data.url_photo);
                                $('.user-profile-image').removeClass('hidden');
                                $('.div-inisial').addClass('hidden');
                            } else {
                                let inisialName = inisial(response.data.name);
                                if (response.data.gender == "Laki-Laki") {
                                    $('.user-profile-image').addClass('hidden');
                                    $('.div-inisial').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                                    $('#labelInisial').text(inisialName);
                                } else {
                                    $('.user-profile-image').addClass('hidden');
                                    $('.div-inisial').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-pink-100 text-pink-500 dark:bg-pink-950');
                                    $('#labelInisial').text(inisialName);
                                }
                            }

                            if (response.data.url_signature != null) {
                                document.getElementById('image-preview').src = response.data.url_signature;
                                $('#image-signature-prev').val(response.data.url_signature);
                            }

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

                            officeSelected = response.data.office_guid;
                            listOffice();

                            $('#nik').val(response.data.nik);
                            $('#name').val(response.data.name);
                            $('#guid').val(response.data.guid);
                            $('#email').val(response.data.email);
                            $('#phone').val(response.data.phone_number);
                            $('#npwp').val(response.data.npwp);

                            departmentSelected = response.data.department_guid;
                            listDepartment();

                            positionSelected = response.data.position_guid;
                            listPosition();

                            divisionSelected = response.data.division_guid;
                            listDivision(response.data.department_guid);

                            roleSelected = response.data.role_guid;
                            listRole();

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
                                console.log(response.data.religion);
                                const choicesInstance = $element4.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(response.data.religion);
                                }
                            }

                            $('#bank').val(response.data.bank_account);
                            $('#account_number').val(response.data.account_number);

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


                            $('#address').val(response.data.address);

                            statusTypeSelected = response.data.status_type_id;

                            listStatusType();

                            if (response.data.status_user.value1 == 'Active') {
                                $('#status').prop('checked', true);
                            } else {
                                $('#status').prop('checked', false);
                            }

                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                }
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
                    url: '/masterdata/department-list/list',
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
                            placeholderValue: 'Select Department',
                            shouldSort: false,
                            shouldSortItem: false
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
                            placeholderValue: 'Select User Status',
                            shouldSort: false,
                            shouldSortItem: false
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
                    url: '/masterdata/division-list/list/' + department_guid,
                    method: 'GET',
                    success: function(response) {
                        division.append(new Option('- Not Selected -', '', false, false))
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

            function listPosition() {
                position.empty();

                $.ajax({
                    url: '/masterdata/position-list/list',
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
                    url: '/role-list/list',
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

            function inisial(name) {
                let namaPanjang = name.trim().split(/\s+/);
                var inisial = "";

                for (i = 0; i < Math.min(2, namaPanjang.length); i++) {
                    inisial += namaPanjang[i][0].toUpperCase();
                }

                return inisial;
            }

            function failedEdit() {
                if (failedDataEdit) {

                    if (failedDataEdit['image-prev'] != null) {
                        $('.user-profile-image').attr('src', failedDataEdit['image-prev']);
                        $('.user-profile-image').removeClass('hidden');
                        $('.div-inisial').addClass('hidden');
                    } else {
                        let inisialName = inisial(failedDataEdit['name']);
                        if (failedDataEdit['gender'] == "Laki-Laki") {
                            $('.user-profile-image').addClass('hidden');
                            $('.div-inisial').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                            $('#labelInisial').text(inisialName);
                        } else {
                            $('.user-profile-image').addClass('hidden');
                            $('.div-inisial').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-pink-100 text-pink-500 dark:bg-pink-950');
                            $('#labelInisial').text(inisialName);
                        }
                    }

                    $('#name').val(failedDataEdit['name']);
                    $('#nik').val(failedDataEdit['nik']);
                    $('#address').val(failedDataEdit['address']);
                    $('#phone').val(failedDataEdit['phone']);
                    $('#email').val(failedDataEdit['email']);
                    $('#guid').val(failedDataEdit['guid']);

                    officeSelected = failedDataEdit['office_guid'];
                    listOffice();

                    departmentSelected = failedDataEdit['department_guid'];
                    listDepartment();

                    positionSelected = failedDataEdit['position_guid'];
                    listPosition();

                    divisionSelected = failedDataEdit['division_guid'];
                    listDivision(departmentSelected);

                    roleSelected = failedDataEdit['role_guid'];
                    listRole();

                    if (failedDataEdit['birth_date']) {
                        let dateOfBirth = failedDataEdit['birth_date'];

                        // Tentukan elemen input date
                        const datePicker = document.getElementById("birth_date");
                        datePicker.value = dateOfBirth;

                        flatpickr(datePicker, {
                            dateFormat: "Y-m-d",
                            defaultDate: dateOfBirth,
                        });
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

                    if (failedDataEdit['gender'] != null) {
                        const choicesInstance = $element3.data('choices');
                        if (choicesInstance) {
                            choicesInstance.setChoiceByValue(failedDataEdit['gender']);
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

                    if (failedDataEdit['religion'] != null) {
                        const choicesInstance = $element4.data('choices');
                        if (choicesInstance) {
                            choicesInstance.setChoiceByValue(failedDataEdit['religion']);
                        }
                    }

                    $('#url_signature').val(failedDataEdit['url_signature']);
                    $('#bank').val(failedDataEdit['bank_account']);
                    $('#account_number').val(failedDataEdit['account_number']);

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

                    if (failedDataEdit['is_main_address']) {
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


                    $('#address').val(failedDataEdit['address']);

                    statusTypeSelected = failedDataEdit['status_type_id'];

                    listStatusType();

                    if (failedDataEdit['status']) {
                        $('#status').prop('checked', true);
                    } else {
                        $('#status').prop('checked', false);
                    }

                    if(failedDataEdit['image-signature-prev']){
                        $('#image-preview').attr('src', failedDataEdit['image-signature-prev']);
                    }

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

                        $('#file-name').text(fileName);
                        $('#url_document_edit_prev').val(failedDataEdit['url_document_edit_prev']);
                        $('#document-preview-wrapper').show();
                        $('#document-preview-link').attr('href', failedDataEdit['url_document_edit_prev']);
                    } else {
                        $('#document-preview-wrapper').hide();
                    }
                }

            }
        });
    </script>
    @endpush
</x-app-layout>