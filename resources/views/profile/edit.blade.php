<x-app-layout>
    @section('title', 'Profile')
    @push('page-css')
    <style>

    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card">
            <div class="card-body">
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 2xl:grid-cols-12">
                    <div class="lg:col-span-2 2xl:col-span-1">
                        <form id="formUpdateProfilePicture" class="flex flex-col h-full" action="{{ route('profile-profile-picture-data') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-1 relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                @if(!empty(auth()->user()->url_photo))
                                <img src="{{ auth()->user()->url_photo }}" alt=""
                                    class="object-cover object-center w-full h-full border-0 rounded-full img-thumbnail user-profile-image">
                                @else
                                @php
                                $words = explode(' ', trim($user->name));
                                $initials = '';
                                if (count($words) >= 2) {
                                $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                } elseif (count($words) === 1) {
                                $initials = strtoupper(substr($words[0], 0, 1));
                                }
                                @endphp
                                @if($user->gender == 'Laki-Laki')
                                <div class="div-inisial flex items-center justify-center text-xl rounded-full size-24  bg-custom-100 text-custom-500 dark:bg-custom-950">{{ $initials }}</div>
                                @else
                                <div class="div-inisial flex items-center justify-center text-xl rounded-full size-24 bg-pink-100 text-pink-500 dark:bg-pink-950">{{ $initials }}</div>
                                @endif
                                @endif
                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                    <input id="profile-img-file-input" name="file" type="file" class="hidden profile-img-file-input" data-change-image="edit">
                                    <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div><!--end col-->
                    <div class="lg:col-span-10 2xl:col-span-9">
                        <h5 class="mb-1">{{ $user->name }} <i data-lucide="badge-check"
                                class="inline-block size-4 text-sky-500 fill-sky-100 dark:fill-custom-500/20"></i>
                        </h5>
                        <div class="flex gap-3 mb-4">
                            <p class="text-slate-500 dark:text-zink-200"><i data-lucide="user-circle"
                                    class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i>
                                @if (!empty($user->position)) {{ $user->position->position_name }} @else - @endif</p>
                            <p class="text-slate-500 dark:text-zink-200"><i data-lucide="map-pin"
                                    class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i>
                                @if (!empty($user->office)) {{ $user->office->office_name }} @else - @endif</p>
                        </div>
                        <ul
                            class="flex flex-wrap gap-3 mt-4 text-center divide-x divide-slate-200 dark:divide-zink-500 rtl:divide-x-reverse">
                            <li>
                                <h5><i data-lucide="mail" class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i></h5>
                                <p class="text-slate-500 dark:text-zink-200">{{ $user->email }}</p>
                            </li>
                            <li class="px-5">
                                <h5><i data-lucide="phone-call" class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i></h5>
                                <p class="text-slate-500 dark:text-zink-200">
                                    @if (!empty($user->phone_number))
                                    @php
                                    $phone = $user->phone_number;

                                    $phone = preg_replace('/[^0-9]/', '', $phone);

                                    if (str_starts_with($phone, '0')) {
                                    $formatted = '+62 ' . substr($phone, 1, 3) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8);
                                    } elseif (str_starts_with($phone, '8')) {
                                    $formatted = '+62 ' . substr($phone, 0, 3) . '-' . substr($phone, 3, 4) . '-' . substr($phone, 7);
                                    } elseif (str_starts_with($phone, '62')) {
                                    $formatted = '+62 ' . substr($phone, 2, 3) . '-' . substr($phone, 5, 4) . '-' . substr($phone, 9);
                                    } else {
                                    $formatted = $phone; // fallback tanpa format
                                    }
                                    @endphp
                                    {{ $formatted }}
                                    @else - @endif
                                </p>
                            </li>
                            <li class="px-5">
                                <h5>
                                    <i id="iconStatus"
                                        data-lucide="{{ !empty($user->status_user->icon) ? $user->status_user->icon : 'check-circle' }}"
                                        class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500">
                                    </i>
                                </h5>
                                <p class="text-slate-500 dark:text-zink-200">{{ $user->status_user->value1 }}</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <!--end grid-->
            </div>
        </div><!--end card-->

        <!--Content-->
        <div class="grid grid-cols-12 gap-x-5">
            <div class="col-span-12 xl:col-span-2 2xl:col-span-2 md:col-span-12 card hidden">
                <!-- <div class="card"> -->
                <div class="card-body">
                    <ul class="flex flex-col xl:flex-col md:flex-row md:space-x-4 space-y-2 md:space-y-0">
                        <li class="active md:w-auto" id="personal-tab">
                            <a href="{{ route('profile-view-data') }}" class="active flex space-x-2 transition-all duration-300 ease-linear text-slate-500 dark:text-zink-200 dark:hover:text-custom-500 rounded-md block py-2.5 pl-3 pr-3 hover:scale-105 my-1 hover:text-vertical-menu-item-hover hover:bg-vertical-menu-item-bg-hover [&.active]:text-vertical-menu-item-active [&.active]:bg-vertical-menu-item-bg-active dark:[&.active]:text-custom-500 hover:px-2"><i class="size-4" data-lucide="user-2"></i><span class="align-middle">Personal Information</span></a>
                        </li>
                    </ul>
                </div>
                <!-- </div> -->
            </div>
            <div class="col-span-12 md:col-span-12 xl:col-span-12">
                <div class="card">
                    <div class="card-body">
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                            <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                Personal Information
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">NIP</div>
                                <label id="phone_view">{{ $user->nik ?? '-'  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Email</div>
                                <label id="email_view">{{ $user->email ?? '-'  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Birth Date</div>
                                <label id="birth_date_view">{{ $user->birth_date != null ? \Carbon\Carbon::parse($user->birth_date)->format('d M Y') : '-'  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Gender</div>
                                <label id="gender_view">{{ $user->gender ?? '-'  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Religion</div>
                                <label id="religion_view">{{ $user->religion ?? '-'  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">NPWP</div>
                                <label id="npwp_view">{{ $user->npwp ?? '-'  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Main Address</div>
                                <label id="is_address_view">{{ $user->address != null ? $user->is_main_address ? 'True' : 'false' : '-'  }}</label>
                            </div>
                            <div class="xl:col-span-8 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Address</div>
                                <label id="address_view">{{ $user->address ?? '-'  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Type</div>
                                <label id="type_view">{{ $user->status_type->value1  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Department</div>
                                <label id="division_view">{{ $user->department != null ? $user->department->department_name : '-'  }}</label>
                            </div>
                            <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                <div class="text-slate-400 text-xs">Division</div>
                                <label id="division_view">{{ $user->division != null ? $user->division->division_name : '-'  }}</label>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-8">
                            <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium">
                                Account Information
                            </div>
                            <div class="xl:col-span-6 flex flex-col">
                                <div class="text-slate-400 text-xs">Bank</div>
                                <label id="bank_view">{{ $user->bank_account ?? '-'  }}</label>
                            </div>
                            <div class="xl:col-span-6 flex flex-col">
                                <div class="text-slate-400 text-xs">Account Number</div>
                                <label id="account_view">{{ $user->account_number ?? '-'  }}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-span-12 md:col-span-12 xl:col-span-12 hidden">
                <div class="card">
                    <div class="card-body">
                        <form id="formEdit" class="flex flex-col h-full" action="{{ route('profile-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                            @csrf
                            <div class="grid grid-cols-12 gap-5">
                                <div class="col-span-12 xl:col-span-8 md:col-span-8">
                                    <div>
                                        <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                        <input value="{{ $user->guid }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                        <input value="{{ $user->name }}" id="name" type="text" name="name" class="form-input mb-1 {{ $errors->has('name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                        @error('name')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                </div>
                                <div class="col-span-12 xl:col-span-4 md:col-span-4">
                                    <label for="phone" class="inline-block mb-2 text-base font-medium">Phone</label>
                                    <input type="text" name="phone_number" value="{{ $user->phone_number }}" id="phone" class="form-input mb-1 {{ $errors->has('phone') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone">
                                    @error('phone')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                                <div class="col-span-12 xl:col-span-4 md:col-span-4">
                                    <div>
                                        <label for="birth_date" class="inline-block mb-2 text-base font-medium">Date Of Birth</label>
                                        <input type="text" name="birth_date" id="birth_date" class="form-input mb-1 {{ $errors->has('birth_date') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                        @error('birth_date')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                </div>
                                <div class="col-span-12 xl:col-span-4 md:col-span-4">
                                    <div>
                                        <label for="gender" class="inline-block mb-2 text-base font-medium">Gender</label>
                                        <select value="{{ old('gender') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="gender" id="gender">
                                            <option value="Laki-Laki">Laki-Laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-span-12 xl:col-span-4 md:col-span-4">
                                    <div>
                                        <label for="religion" class="inline-block mb-2 text-base font-medium">Religion</label>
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
                                <div class="col-span-12 xl:col-span-4 md:col-span-4">
                                    <div>
                                        <label for="is_main_address" class="inline-block mb-2 text-base font-medium">Main Address</label>
                                        <select value="{{ old('is_main_address') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_address" id="is_main_address">
                                            <option value="1">True</option>
                                            <option value="0">False</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-span-12 xl:col-span-8 md:col-span-8">
                                    <div>
                                        <label for="address" class="inline-block mb-2 text-base font-medium">Address</label>
                                        <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address" name="address" rows="1">{{ $user->address }}</textarea>
                                    </div>
                                </div>
                                <div class="col-span-12 xl:col-span-3 md:col-span-3">
                                    <label for="email" class="inline-block mb-2 text-base font-medium">Email</label>
                                    <input type="email" name="email" value="{{ $user->email }}" id="email" class="form-input mb-1 {{ $errors->has('email') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                    @error('email')
                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                    @endError
                                </div>
                                <div class="col-span-12 xl:col-span-3 md:col-span-3">
                                    <div>
                                        <label for="bank" class="inline-block mb-2 text-base font-medium">Bank</label>
                                        <input type="text" name="bank_account" value="{{ $user->bank_account }}" id="bank" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Bank">
                                    </div>
                                </div>
                                <div class="col-span-12 xl:col-span-3 md:col-span-3">
                                    <div>
                                        <label for="account_number" class="inline-block mb-2 text-base font-medium">Bank Account Number</label>
                                        <input type="text" name="account_number" value="{{ $user->account_number }}" id="account_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Bank Account Number">
                                    </div>
                                </div>
                                <div class="col-span-12 xl:col-span-3 md:col-span-3">
                                    <div>
                                        <label for="npwp" class="inline-block mb-2 text-base font-medium">NPWP</label>
                                        <input type="text" name="npwp" value="{{ $user->npwp }}" id="npwp" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input NPWP">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-right justify-end gap-2 mt-4">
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
        </div>
        <!--End Content-->
    </div>
    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>
    <script>
        $(document).ready(function() {
            const birthDate = "{{ $user->birth_date }}";

            //GENDER
            renderChoices('gender', 'Select Gender', false, "{{ $user->gender }}");

            //RELIGION
            renderChoices('religion', 'Select Religion', false, "{{ $user->religion }}");

            //MAIN ADDRESS
            renderChoices('is_main_address', 'Select Main Address', false, "{{ $user->is_main_address }}");

            //BIRTH DATE
            if (birthDate) {
                const datePicker = document.getElementById("birth_date");
                datePicker.value = birthDate;

                flatpickr(datePicker, {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d",
                    defaultDate: birthDate,
                });
            }

            // When the file is selected for update profile picture, submit the form
            $('#profile-img-file-input').change(function() {
                if (this.files && this.files[0]) {
                    // If a file is selected, submit the form
                    $('#formUpdateProfilePicture').submit();
                }
            });
        });
    </script>
    @endpush
</x-app-layout>