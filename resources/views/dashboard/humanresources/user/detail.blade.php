<x-app-layout>
    @section('title', 'Employee Detail')
    @section('title-right')
    <a href="/employee-list" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></a>
    @endsection
    @push('page-css')
    <style>

    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="mt-1 -ml-3 -mr-3 rounded-none card">
            <div class="card-body !px-2.5">
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 2xl:grid-cols-12">
                    <div class="lg:col-span-2 2xl:col-span-1">
                        <div class="hidden relative inline-block rounded-full shadow-md size-20 bg-slate-100 profile-user xl:size-28">
                            <img src="data:image/jpeg;base64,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" alt="" class="w-full h-full object-cover border-0 rounded-full img-thumbnail user-profile-image">
                        </div>
                        <div class="div-inisial hidden flex items-center justify-center rounded-full size-20 xl:size-28 bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="labelInisial"></label></div>
                    </div><!--end col-->
                    <div class="lg:col-span-10 2xl:col-span-9">
                        <h5 id="name" class="mb-1"> <i data-lucide="badge-check" class="inline-block size-4 text-sky-500 fill-sky-100 dark:fill-custom-500/20"></i></h5>
                        <div class="flex gap-3 mb-4">
                            <p class="text-slate-500 dark:text-zink-200"><i data-lucide="user-circle" class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i> <label id="labelPosition"></label></p>
                            <p class="text-slate-500 dark:text-zink-200"><i data-lucide="map-pin" class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i> <label id="labelOffice"></label></p>
                        </div>
                        <ul
                            class="flex flex-wrap gap-3 mt-4 text-center divide-x divide-slate-200 dark:divide-zink-500 rtl:divide-x-reverse">
                            <li class="px-5">
                                <h5><i data-lucide="mail" class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i></h5>
                                <p class="text-slate-500 dark:text-zink-200"><label id="labelEmail"></label></p>
                            </li>
                            <li class="px-5">
                                <h5><i data-lucide="phone-call" class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i></h5>
                                <p class="text-slate-500 dark:text-zink-200"><label id="labelPhone"></label></p>
                            </li>
                            <li class="px-5">
                                <h5><i id="iconStatus" data-lucide="check-circle" class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i></h5>
                                <p class="text-slate-500 dark:text-zink-200"><label id="labelStatus"></label></p>
                            </li>
                        </ul>
                    </div>
                </div><!--end grid-->
            </div>
            <div class="card-body !px-2.5 !py-0">
                <ul class="flex flex-wrap w-full text-sm font-medium text-center nav-tabs">
                    <li class="group active">
                        <a href="javascript:void(0);" data-tab-toggle data-target="overviewTabs" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border-b border-transparent group-[.active]:text-custom-500 dark:group-[.active]:text-custom-500 group-[.active]:border-b-custom-500 dark:group-[.active]:border-b-custom-500 hover:text-custom-500 dark:hover:text-custom-500 active:text-custom-500 dark:active:text-custom-500 -mb-[1px]">Personal Info</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="tab-content">
            <div class="block tab-pane" id="overviewTabs">
                <div class="grid grid-cols-1 gap-x-5 2xl:grid-cols-12">
                    <div class="2xl:col-span-9">
                        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
                            <div class="xl:col-span-9">
                                <div class="relative card">
                                    <div class="card-body">
                                        <p class="absolute inline-block px-5 py-1 text-xs ltr:left-0 rtl:right-0 text-yellow-600 bg-yellow-100 dark:bg-ywllow-500/20 top-5 ltr:rounded-e rtl:rounded-l">Personal Detail</p>
                                        <div class="overflow-x-auto mt-6 mb-5">
                                            <table class="w-full ltr:text-left rtl:ext-right">
                                                <tbody>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">NIK</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="nik"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Type</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="type"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Department</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="department"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Division</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="division"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Gender</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="gender"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Birth of Date</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="birth"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Address</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="address"></label></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <p class="absolute inline-block px-5 py-1 text-xs ltr:left-0 rtl:right-0 top-[400px] text-yellow-600 bg-yellow-100 dark:bg-yellow-500/20 ltr:rounded-e rtl:rounded-l">
                                            Bank Account
                                        </p>
                                        <div class="overflow-x-auto mt-12">
                                            <table class="w-full ltr:text-left rtl:ext-right">
                                                <tbody>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Bank Account</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="bank"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Account Number</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="account_number"></label></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!--end grid-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <script>
        $(document).ready(function() {
            $.ajax({
                url: '/employee-list/{{ $guid }}',
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                contentType: false,
                processData: false,
                success: function(response) {
                    $('#name').html(response.data.name + ' <i data-lucide="badge-check" class="inline-block size-4 text-sky-500 fill-sky-100 dark:fill-custom-500/20"></i>');
                    $('#labelOffice').text(response.data.office.office_name);

                    if (response.data.position_guid) {
                        $('#labelPosition').text(response.data.position.position_name);
                    }

                    $('#department').text(response.data.department.department_name);

                    if (response.data.division_guid) {
                        $('#division').text(response.data.division.division_name);
                    } else {
                        $('#division').text("-");
                    }

                    $('#type').text(response.data.status_type.value1);

                    $('#labelPhone').text(response.data.phone_number != null ? response.data.phone_number : "-");
                    $('#labelEmail').text(response.data.email);
                    $('#address').text(response.data.address != null ? response.data.address : "-");

                    var birthDate = new Date(response.data.birth_date);
                    var formattedDate = birthDate.toLocaleDateString('id-ID');
                    $('#birth').text(response.data.birth_date != null ? formattedDate : "-");

                    if (response.data.url_photo != null) {
                        $('.profile-user').removeClass('hidden');
                        $('.user-profile-image').attr('src', response.data.url_photo);
                    } else {
                        let inisialName = inisial(response.data.name);
                        if (response.data.gender == "Laki-Laki") {
                            $('.user-profile-image').addClass('hidden');
                            $('.div-inisial').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-20 xl:size-28 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                            $('#labelInisial').text(inisialName);
                        } else {
                            $('.user-profile-image').addClass('hidden');
                            $('.div-inisial').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-20 xl:size-28 text-lg bg-pink-100 text-pink-500 dark:bg-pink-950');
                            $('#labelInisial').text(inisialName);
                        }
                    }

                    $('#iconStatus').attr('data-lucide', response.data.icon != null ? response.data.icon : 'check-circle');
                    lucide.createIcons();

                    $('#nik').text(response.data.nik != null ? response.data.nik : "-");

                    $('#labelStatus').text(response.data.status_user.value1);
                    $('#gender').text(response.data.gender != null ? response.data.gender.charAt(0).toUpperCase() + response.data.gender.slice(1) : "-");

                    $('#bank').text(response.data.bank_account != null ?response.data.bank_account : '-');
                    $('#account_number').text(response.data.account_number != null ?response.data.account_number : '-');
                },
                error: function(xhr) {
                    alert('Failed to fetch data. Please try again.');
                }
            });

            function inisial(name) {
                let namaPanjang = name.trim().split(/\s+/);
                var inisial = "";

                for (i = 0; i < Math.min(2, namaPanjang.length); i++) {
                    inisial += namaPanjang[i][0].toUpperCase();
                }

                return inisial;
            }

            // document.getElementById('profile-img-file-input').addEventListener('change', function(e) {
            //     e.preventDefault();
            //     var file = e.target.files[0];

            //     var formData = new FormData();
            //     formData.append('file', file);

            //     $.ajax({
            //         url: '/employee-list/upload-profile-image/{{ $guid }}',
            //         method: 'POST',
            //         data: formData,
            //         headers: {
            //             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            //         },
            //         contentType: false,
            //         processData: false,
            //         success: function(response) {
            //             window.location.href = '/employee-list/detail/{{ $guid }}'
            //         },
            //         error: function(xhr, status, error) {
            //             console.error(error);
            //             alert('Error uploading image');
            //         }
            //     });
            // });
        });
    </script>
    @endpush
</x-app-layout>