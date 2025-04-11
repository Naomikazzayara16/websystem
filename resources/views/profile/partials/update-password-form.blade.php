<x-app-layout>
    @section('title', 'Change Password')

    @push('page-css')
    <style>

    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card">
            <div class="card-body">
                <h6 class="mb-4 text-15">Changes Password</h6>

                <form method="post" action="{{ route('profile.change-password.data') }}">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                        <div class="xl:col-span-4">
                            <label for="inputValue" class="inline-block mb-2 text-base font-medium">Old Password*</label>
                            <div class="relative">
                                <input type="password"
                                    class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                    id="oldpasswordInput" placeholder="Enter current password" name="current_password">
                                <button class="absolute top-2 ltr:right-4 rtl:left-4 " type="button"
                                    id="toggleOldPassword"><i
                                        class="align-middle ri-eye-fill text-slate-500 dark:text-zink-200"></i></button>
                            </div>
                        </div><!--end col-->
                        <div class="xl:col-span-4">
                            <label for="inputValue" class="inline-block mb-2 text-base font-medium">New Password*</label>
                            <div class="relative">
                                <input type="password"
                                    class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                    id="newpasswordInput" placeholder="Enter new password" name="password">
                                <button class="absolute top-2 ltr:right-4 rtl:left-4 " type="button"
                                    id="toggleNewPassword"><i
                                        class="align-middle ri-eye-fill text-slate-500 dark:text-zink-200"></i></button>
                            </div>
                        </div><!--end col-->
                        <div class="xl:col-span-4">
                            <label for="inputValue" class="inline-block mb-2 text-base font-medium">Confirm
                                Password*</label>
                            <div class="relative">
                                <input type="password"
                                    class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                    id="confirmPasswordInput" placeholder="Confirm password" name="password_confirmation">
                                <button class="absolute top-2 ltr:right-4 rtl:left-4 " type="button"
                                    id="toggleConfirmPassword"><i
                                        class="align-middle ri-eye-fill text-slate-500 dark:text-zink-200"></i></button>
                            </div>
                        </div><!--end col-->
                        <div class="flex justify-end xl:col-span-12">
                            <button type="submit"
                                class="text-white bg-custom-500 border-custom-500 btn hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/10">Change
                                Password</button>
                        </div>
                    </div><!--end grid-->
                </form>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
        <script>
            // Toggle visibility for old password
            lucide.createIcon();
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