<x-app-layout>
    @section('title', 'Personal Detail')
    @section('title-right')
        <a href="/user"><i data-lucide="arrow-right" class="font-bold ri-5x text-red-400 hover:text-red-600 dark:text-zink-200 fill-red-100 dark:fill-zink-500"></i></a>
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
                        <div class="relative inline-block rounded-full shadow-md size-20 bg-slate-100 profile-user xl:size-28">
                            <img src="{{ asset('./assets/images/avatar-6.png') }}" alt="" class="w-full h-full object-cover border-0 rounded-full img-thumbnail user-profile-image">
                            <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                <input id="profile-img-file-input" type="file" class="hidden profile-img-file-input">
                                <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                    <i data-lucide="image-plus" class="size-4 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i>
                                </label>
                            </div>
                        </div>
                    </div><!--end col-->
                    <div class="lg:col-span-10 2xl:col-span-9">
                        <h5 id="name" class="mb-1"> <i data-lucide="badge-check" class="inline-block size-4 text-sky-500 fill-sky-100 dark:fill-custom-500/20"></i></h5>
                        <div class="flex gap-3 mb-4">
                            <p class="text-slate-500 dark:text-zink-200"><i data-lucide="user-circle" class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i> <label id="labelDepartment"></label></p>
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
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="mb-3 text-15">Personal Information</h6>
                                        <div class="overflow-x-auto">
                                            <table class="w-full ltr:text-left rtl:ext-right">
                                                <tbody>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">NIK</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="nik"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Division</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="division"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Start Contract</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="start">-</label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">End Contract</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="end">-</label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Bank Account Number</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="bank"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Gender</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="gender"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="py-2 font-semibold ps-0" scope="row">Marital Status</th>
                                                        <td class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="marital"></label></td>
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
                url: '/user/{{ $guid }}',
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
                        $('#labelDepartment').text(response.data.department.department_name);
                    }

                    $('#department').text(response.data.department.department_name);

                    if (response.data.division_guid) {
                        $('#division').text(response.data.division.division_name);
                    } else {
                        $('#division').text("-");
                    }

                    $('#labelPhone').text(response.data.phone_number != null ? response.data.phone_number : "-");
                    $('#labelEmail').text(response.data.email);
                    $('#address').text(response.data.address);

                    var birthDate = new Date(response.data.birth_date);
                    var formattedDate = birthDate.toLocaleDateString('id-ID');
                    $('#birth').text(response.data.birth_place != null ? (response.data.birth_place + ", " + formattedDate) : formattedDate);

                    if(response.data.url_photo != null){
                        $('.user-profile-image').attr('src', response.data.url_photo);
                    }

                    $('#iconStatus').attr('data-lucide', response.data.icon != null ? response.data.icon : 'check-circle');
                    lucide.createIcons();

                    $('#nik').text(response.data.nik != null ? response.data.nik : "-");

                    $('#labelStatus').text(response.data.status_user.value1);
                    $('#gender').text(response.data.gender != null ? response.data.gender.charAt(0).toUpperCase() + response.data.gender.slice(1) : "-");

                    $('#bank').text(response.data.bank_account != null ? response.data.account_number != null ? (response.data.bank_account + " / " + response.data.account_number) : response.data.bank_account : response.data.account_number != null ? response.data.account_number : "-");
                    
                   if(response.data.start_contract){
                        var startDate = new Date(response.data.start_contract);
                        var formattedDate = startDate.toLocaleDateString('id-ID');
                        $('#start').text(formattedDate);
                   }

                   if(response.data.end_contract){
                        var endDate = new Date(response.data.end_contract);
                        var formattedDate2 = endDate.toLocaleDateString('id-ID');
                        $('#end').text(formattedDate2);
                   }

                    $('#marital').text(response.data.marital_status == 1 ? "Merried" : "Single");
                },
                error: function(xhr) {
                    alert('Failed to fetch data. Please try again.');
                }
            });

            document.getElementById('profile-img-file-input').addEventListener('change', function(e) {
                e.preventDefault();
                var file = e.target.files[0];

                var formData = new FormData();
                formData.append('file', file);

                $.ajax({
                    url: '/user/upload-profile-image/{{ $guid }}',
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        window.location.href = '/user/detail/{{ $guid }}'
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Error uploading image');
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>