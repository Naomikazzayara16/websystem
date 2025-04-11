<x-guest-layout>
    @section('title', 'Login | ')

    <div
        class="min-h-[calc(100vh_-_theme('spacing.4')_*_2)] mx-3 lg:w-[40rem] shrink-0 px-10 py-14 flex items-center justify-center m-4 bg-white rounded z-10 relative dark:bg-zink-700 dark:text-zink-100 md:mx-auto xl:mx-4">
        <div class="flex flex-col w-full h-full">
            <div class="my-auto">
                <div class="lg:w-[25rem] mx-auto">
                    <div class="mb-8">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">Welcome Back!</h2>
                        <p class="mt-2 text-md text-gray-500 dark:text-zink-300">Sign in to unlock your potential and
                            seize new opportunities.</p>
                    </div>
                    <div class="mt-5 tab-content">
                        <div class="block tab-pane" id="emailLogin">
                            <form action="{{ route('login') }}" method="POST" class="mt-10" id="signInForm">
                                @csrf

                                <div class="mb-3">
                                    <label for="email" class="inline-block mb-2 text-base font-medium">Email</label>
                                    <input type="text" id="email" name="email"
                                        class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                        placeholder="Enter email" value="{{ old('email') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="password"
                                        class="inline-block mb-2 text-base font-medium">Password</label>
                                    <div class="relative">
                                        <input type="password" id="password" name="password"
                                            class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                            placeholder="Enter password">
                                        <button class="absolute top-2 ltr:right-4 rtl:left-4 " type="button"
                                            id="togglePassword"><i
                                                class="align-middle ri-eye-fill text-slate-500 dark:text-zink-200"></i></button>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <input id="emailCheckRememberMe"
                                            class="border rounded-sm appearance-none size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"
                                            type="checkbox" name="remember">
                                        <label for="emailCheckRememberMe"
                                            class="inline-block text-base font-medium align-middle cursor-pointer">Remember
                                            me</label>
                                    </div>
                                </div>
                                <div class="mt-10">
                                    <button type="submit"
                                        class="w-full text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Log
                                        In</button>
                                </div>

                                @if ($errors->any())
                                    <div
                                        class=" mt-3 p-3 mb-3 text-base text-red-500 border border-red-200 rounded-md bg-red-50">
                                        @foreach ($errors->all() as $message)
                                            <p>{{ $message }}</p>
                                        @endforeach
                                    </div>
                                @endif

                            </form>
                            <div class="mt-10 text-center">
                                <p class="mb-0 text-slate-500 dark:text-zink-200">Forgot your passoword ? <a href="{{ route('password.request') }}" class="font-semibold underline transition-all duration-150 ease-linear text-slate-500 dark:text-zink-200 hover:text-custom-500"> Reset Password</a> </p>
                            </div>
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
            <a href="#!"><img src="assets/images/logo-light.png" alt=""
                    class="block mx-auto mb-14 h-7"></a>
            <img src="assets/images/auth-modern.png" alt=""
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
            $('#togglePassword').click(function() {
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
        </script>
    @endpush
</x-guest-layout>
