<x-app-layout>
    @section('title', 'Profile | ')
    @push('page-css')
        <style>

        </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div
            class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
            <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

                <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                    <div class="grow">
                        <h5 class="text-16">Profile</h5>
                    </div>
                    <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                        <li
                            class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                            <a href="#" class="text-slate-400 dark:text-zink-200">Profile</a>
                        </li>
                        <li class="text-slate-700 dark:text-zink-100">
                            Edit Profile
                        </li>
                    </ul>
                </div>

                @if ($errors->any())
                    <div class="p-3 mb-5 text-base text-red-500 border border-red-200 rounded-md bg-red-50">
                        @foreach ($errors->all() as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <div class="p-3 mb-5 text-base text-green-500 border border-green-200 rounded-md bg-green-50">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 2xl:grid-cols-12">
                            <div class="lg:col-span-2 2xl:col-span-1">
                                <div
                                    class="relative inline-block rounded-full shadow-md size-20 bg-slate-100 profile-user xl:size-28">
                                    <img src="@if (!empty($user->photo_url)) {{ $user->photo_url }}
                                @else assets/images/avatar-6.png @endif"
                                        alt=""
                                        class="object-cover object-center w-full h-full border-0 rounded-full img-thumbnail user-profile-image">
                                    <div
                                        class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                        <form method="post" action="{{ route('profile.profile-picture.data') }}"
                                            enctype="multipart/form-data" id="formUpdateProfilePicture">
                                            @csrf
                                            <input id="profile-img-file-input" type="file"
                                                class="hidden profile-img-file-input" name="file">
                                        </form>
                                        <label for="profile-img-file-input"
                                            class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                            <i data-lucide="image-plus"
                                                class="size-4 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i>
                                        </label>
                                    </div>
                                </div>
                            </div><!--end col-->
                            <div class="lg:col-span-10 2xl:col-span-9">
                                <h5 class="mb-1">{{ $user->name }} <i data-lucide="badge-check"
                                        class="inline-block size-4 text-sky-500 fill-sky-100 dark:fill-custom-500/20"></i>
                                </h5>
                                <div class="flex gap-3 mb-4">
                                    <p class="text-slate-500 dark:text-zink-200"><i data-lucide="user-circle"
                                            class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i>
                                        CEO & Founder</p>
                                    <p class="text-slate-500 dark:text-zink-200"><i data-lucide="map-pin"
                                            class="inline-block size-4 ltr:mr-1 rtl:ml-1 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-500"></i>
                                        Los Angeles, California</p>
                                </div>
                                <ul
                                    class="flex flex-wrap gap-3 mt-4 text-center divide-x divide-slate-200 dark:divide-zink-500 rtl:divide-x-reverse">
                                    <li class="px-5">
                                        <h5>1542</h5>
                                        <p class="text-slate-500 dark:text-zink-200">Following</p>
                                    </li>
                                    <li class="px-5">
                                        <h5>10.65k</h5>
                                        <p class="text-slate-500 dark:text-zink-200">Followers</p>
                                    </li>
                                    <li class="px-5">
                                        <h5>115+</h5>
                                        <p class="text-slate-500 dark:text-zink-200">Products</p>
                                    </li>
                                </ul>
                                <p class="mt-4 text-slate-500 dark:text-zink-200">Strong leader and negotiator adept at
                                    driving collaboration and innovation. Highly accomplished CEO & Founder with 10+
                                    years of experience creating, launching and leading successful business ventures.
                                    Proven ability to build relationships, drive customer loyalty and increase
                                    profitability.</p>
                                <div class="flex gap-2 mt-4">
                                    <a href="#!"
                                        class="flex items-center justify-center transition-all duration-200 ease-linear rounded size-9 text-sky-500 bg-sky-100 hover:bg-sky-200 dark:bg-sky-500/20 dark:hover:bg-sky-500/30">
                                        <i data-lucide="facebook" class="size-4"></i>
                                    </a>
                                    <a href="#!"
                                        class="flex items-center justify-center text-pink-500 transition-all duration-200 ease-linear bg-pink-100 rounded size-9 hover:bg-pink-200 dark:bg-pink-500/20 dark:hover:bg-pink-500/30">
                                        <i data-lucide="instagram" class="size-4"></i>
                                    </a>
                                    <a href="#!"
                                        class="flex items-center justify-center text-red-500 transition-all duration-200 ease-linear bg-red-100 rounded size-9 hover:bg-red-200 dark:bg-red-500/20 dark:hover:bg-red-500/30">
                                        <i data-lucide="globe" class="size-4"></i>
                                    </a>
                                    <a href="#!"
                                        class="flex items-center justify-center transition-all duration-200 ease-linear rounded text-custom-500 bg-custom-100 size-9 hover:bg-custom-200 dark:bg-custom-500/20 dark:hover:bg-custom-500/30">
                                        <i data-lucide="linkedin" class="size-4"></i>
                                    </a>
                                    <a href="#!"
                                        class="flex items-center justify-center text-pink-500 transition-all duration-200 ease-linear bg-pink-100 rounded size-9 hover:bg-pink-200 dark:bg-pink-500/20 dark:hover:bg-pink-500/30">
                                        <i data-lucide="dribbble" class="size-4"></i>
                                    </a>
                                    <a href="#!"
                                        class="flex items-center justify-center transition-all duration-200 ease-linear rounded size-9 text-slate-500 bg-slate-100 hover:bg-slate-200 dark:bg-zink-600 dark:hover:bg-zink-500">
                                        <i data-lucide="github" class="size-4"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="hidden lg:col-span-12 2xl:col-span-2">
                                <div class="flex gap-2 2xl:justify-end">
                                    <a href="mailto:themesdesign@gmail.com"
                                        class="flex items-center justify-center size-[37.5px] p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20"><i
                                            data-lucide="mail" class="size-4"></i></a>
                                    <button type="button"
                                        class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Hire
                                        Us</button>

                                    <div class="relative dropdown">
                                        <button
                                            class="flex items-center justify-center size-[37.5px] dropdown-toggle p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20"
                                            id="accountSettings" data-bs-toggle="dropdown"><i
                                                data-lucide="more-horizontal" class="size-4"></i></button>
                                        <ul class="absolute z-50 hidden py-2 mt-1 ltr:text-left rtl:text-right list-none bg-white dark:bg-zink-600 rounded-md shadow-md dropdown-menu min-w-[10rem]"
                                            aria-labelledby="accountSettings">
                                            <li class="px-3 mb-2 text-sm text-slate-500">
                                                Payments
                                            </li>
                                            <li>
                                                <a class="block px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200"
                                                    href="#!">Create Invoice</a>
                                            </li>
                                            <li>
                                                <a class="block px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200"
                                                    href="#!">Pending Billing</a>
                                            </li>
                                            <li>
                                                <a class="block px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200"
                                                    href="#!">Generate Bill</a>
                                            </li>
                                            <li>
                                                <a class="block px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200"
                                                    href="#!">Subscription</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div><!--end grid-->
                    </div>
                    <div class="card-body !py-0">
                        <ul class="flex flex-wrap w-full text-sm font-medium text-center nav-tabs">
                            <li class="group @if ($section == 'edit-profile') active @endif">
                                <a href="javascript:void(0);" data-tab-toggle data-target="personalTabs"
                                    class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border-b border-transparent group-[.active]:text-custom-500 dark:group-[.active]:text-custom-500 group-[.active]:border-b-custom-500 hover:text-custom-500 dark:hover:text-custom-500 active:text-custom-500 dark:active:text-custom-500 -mb-[1px]">Personal
                                    Info</a>
                            </li>
                            <li class="group @if ($section == 'change-password') active @endif">
                                <a href="javascript:void(0);" data-tab-toggle data-target="changePasswordTabs"
                                    class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border-b border-transparent group-[.active]:text-custom-500 dark:group-[.active]:text-custom-500 group-[.active]:border-b-custom-500 hover:text-custom-500 dark:hover:text-custom-500 active:text-custom-500 dark:active:text-custom-500 -mb-[1px]">Change
                                    Password</a>
                            </li>
                        </ul>
                    </div>
                </div><!--end card-->

                <div class="tab-content">

                    @include('profile.partials.update-profile-information-form')

                    @include('profile.partials.update-password-form')

                </div>
            </div>
            <!-- container-fluid -->
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
        <script>
            // Toggle visibility for old password
            $('#toggleOldPassword').click(function() {
                var passwordInput = $('#oldpasswordInput');
                var icon = $(this).find('i');
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('ri-eye-fill').addClass('ri-eye-off-fill');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('ri-eye-off-fill').addClass('ri-eye-fill');
                }
            });

            // Toggle visibility for new password
            $('#toggleNewPassword').click(function() {
                var passwordInput = $('#newpasswordInput');
                var icon = $(this).find('i');
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('ri-eye-fill').addClass('ri-eye-off-fill');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('ri-eye-off-fill').addClass('ri-eye-fill');
                }
            });

            // Toggle visibility for confirm password
            $('#toggleConfirmPassword').click(function() {
                var passwordInput = $('#confirmPasswordInput');
                var icon = $(this).find('i');
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('ri-eye-fill').addClass('ri-eye-off-fill');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('ri-eye-off-fill').addClass('ri-eye-fill');
                }
            });

            // When the file is selected for update profile picture, submit the form
            $('#profile-img-file-input').change(function() {
                if (this.files && this.files[0]) {
                    // If a file is selected, submit the form
                    $('#formUpdateProfilePicture').submit();
                }
            });
        </script>
    @endpush
</x-app-layout>
