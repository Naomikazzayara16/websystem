<x-guest-layout>
    @section('title', 'Reset Password | ')
    <div
        class="min-h-[calc(100vh_-_theme('spacing.4')_*_2)] mx-3 lg:w-[40rem] shrink-0 px-10 py-14 flex items-center justify-center m-4 bg-white rounded z-10 relative dark:bg-zink-700 dark:text-zink-100 md:mx-auto xl:mx-4">
        <div class="flex flex-col w-full h-full">
            <div class="my-auto">
                <div class="lg:w-[25rem] mx-auto">
                    <div class="mb-8 text-center">
                        <h4 class="text-custom-500 dark:text-custom-500">Set a New Password</h4>
                        <p class="mb-8 text-slate-500 dark:text-zink-200">Your new password should be distinct from any of your prior passwords</p>
                    </div>
                    @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                    @endif

                    <div class="mt-5 tab-content">
                        <div class="block tab-pane" id="emailReset">
                            <form action="{{ route('password-store') }}" method="POST" class="mt-10" id="resetForm">
                                @csrf

                                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                <div class="hidden">
                                    <x-input-label for="email" :value="__('Email')" />
                                    <x-text-input id="email" class="block mt-1 w-full" type="hidden" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <div class="mb-3">
                                    <label for="passwordInput" class="inline-block mb-2 text-base font-medium">Password</label>
                                    <div class="relative">
                                        <input type="password" id="password" name="password"
                                            class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                            placeholder="Enter password">
                                        <button class="absolute top-2 ltr:right-4 rtl:left-4 " type="button"
                                            id="togglePassword1"><i
                                                class="align-middle ri-eye-fill text-slate-500 dark:text-zink-200"></i></button>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="passwordConfirmInput" class="inline-block mb-2 text-base font-medium">Confirm Password</label>
                                    <div class="relative">
                                        <input type="password" id="passwordConfirmInput" name="password_confirmation"
                                            class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                            placeholder="Confirm password">
                                        <button class="absolute top-2 ltr:right-4 rtl:left-4 " type="button"
                                            id="togglePassword2"><i
                                                class="align-middle ri-eye-fill text-slate-500 dark:text-zink-200"></i></button>
                                    </div>
                                </div>
                                <div class="mt-8">
                                    <button type="submit" class="w-full text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Reset Password</button>
                                </div>
                                <div class="mt-4 text-center">
                                    <p class="mb-0">Hold on, I've got my password... <a href="/login" class="underline fw-medium text-custom-500"> Click here </a> </p>
                                </div>
                            </form>
                            @if ($errors->any())
                                <div
                                    class=" mt-3 p-3 mb-3 text-base text-red-500 border border-red-200 rounded-md bg-red-50">
                                    @foreach ($errors->all() as $message)
                                    <p>{{ $message }}</p>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
            <div class="mt-5">
                <p class="mb-0 text-center text-15 text-slate-500 dark:text-zink-200">©
                    <script>
                        document.write(new Date().getFullYear())
                    </script> WIT. All rights reserved.
                </p>
            </div>
        </div>
    </div>
    <div class="relative z-10 flex items-center justify-center min-h-screen px-10 text-center grow py-14">
        <div>
            <a href="#!"><img src="{{ asset('assets/images/logo-light.png') }}" alt=""
                    class="block mx-auto mb-14 h-7"></a>
            <img src="{{ asset('assets/images/auth-modern.png') }}" alt=""
                class="block object-cover mx-auto shadow-lg md:max-w-md rounded-xl shadow-custom-800">
            <div class="mt-10 text-center">
                <h3 class="mt-4 mb-3 capitalize text-custom-50">Tools for crafting your business's brand identity
                </h3>
                <p class="max-w-2xl text-custom-300 text-16">Unlock the potential of our versatile branding tools,
                    designed to empower your business in shaping a distinctive and impactful brand. Elevate your
                    business's image and leave a lasting impression with our comprehensive branding solutions.</p>
            </div>
        </div>
    </div>

    @push('page-js')
        <script>
            // Toggle visibility for password
            $('#togglePassword1').click(function() {
                var passwordInput = $('#password');
                var icon = $(this).find('i');
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('ri-eye-fill').addClass('ri-eye-off-fill');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('ri-eye-off-fill').addClass('ri-eye-fill');
                }
            });

            $('#togglePassword2').click(function() {
                var passwordInput = $('#passwordConfirmInput');
                var icon = $(this).find('i');
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('ri-eye-fill').addClass('ri-eye-off-fill');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('ri-eye-off-fill').addClass('ri-eye-fill');
                }
            });
        </script>
    @endpush
</x-guest-layout>