<x-guest-layout>
    @section('title', 'OTP Reset Password | ')

    <div
        class="min-h-[calc(100vh_-_theme('spacing.4')_*_2)] mx-3 lg:w-[40rem] shrink-0 px-10 py-14 flex items-center justify-center m-4 bg-white rounded z-10 relative dark:bg-zink-700 dark:text-zink-100 md:mx-auto xl:mx-4">
        <div class="flex flex-col w-full h-full">
            <div class="my-auto">
                <div class="lg:w-[25rem] mx-auto">
                    <div class="mb-8 text-center">
                        <h4 class="text-2xl">Enter OTP</h4>
                        <p class="text-slate-500 dark:text-zink-200 text-[14px]">We have sent an otp code to {{ $email }}. Please enter the OTP code within <span id="countdown"></p>
                    </div>
                    @if (session('status'))
                    <div class="px-4 py-3 mb-6 text-sm text-yellow-500 border border-transparent rounded-md bg-yellow-50 dark:bg-yellow-400/20">
                        {{ session('status') }}
                    </div>
                    @endif

                    <form action="{{ route('otp-verify-data') }}" method="POST" class="mt-10" id="resetForm">
                        @csrf
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                            <input type="hidden" name="email_otp" value="{{ $email }}">
                            <div class="xl:col-span-2">
                                <input type="text" name="otp[]" class="otp form-input text-center border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" oninput="this.value = this.value.replace(/[^0-9]/g, '')" data-index="1" placeholder="0" value="{{ old('otp') }}" maxlength="1">
                            </div>
                            <div class="xl:col-span-2">
                                <input type="text" name="otp[]" class="otp form-input text-center border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" oninput="this.value = this.value.replace(/[^0-9]/g, '')" data-index="2" placeholder="0" value="{{ old('otp') }}" maxlength="1">
                            </div>
                            <div class="xl:col-span-2">
                                <input type="text" name="otp[]" class="otp form-input text-center border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" oninput="this.value = this.value.replace(/[^0-9]/g, '')" data-index="3" placeholder="0" value="{{ old('otp') }}" maxlength="1">
                            </div>
                            <div class="xl:col-span-2">
                                <input type="text" name="otp[]" class="otp form-input text-center border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" oninput="this.value = this.value.replace(/[^0-9]/g, '')" data-index="4" placeholder="0" value="{{ old('otp') }}" maxlength="1">
                            </div>
                            <div class="xl:col-span-2">
                                <input type="text" name="otp[]" class="otp form-input text-center border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" oninput="this.value = this.value.replace(/[^0-9]/g, '')" data-index="5" placeholder="0" value="{{ old('otp') }}" maxlength="1">
                            </div>
                            <div class="xl:col-span-2">
                                <input type="text" name="otp[]" class="otp form-input text-center border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" oninput="this.value = this.value.replace(/[^0-9]/g, '')" data-index="6" placeholder="0" value="{{ old('otp') }}" maxlength="1">
                            </div>
                        </div>
                        <div class="mt-10">
                            <button type="submit"
                                class="w-full text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Verify OTP</button>
                        </div>
                    </form>
                    <div class="mt-10 text-center text-[14px] text-slate-500 dark:text-zink-200">
                        Didn't receive the code?
                        <button type="submit" form="resendForm"
                            class="font-semibold underline transition-all duration-150 ease-linear text-slate-500 dark:text-zink-200 hover:text-custom-500 bg-transparent border-0 p-0">
                            Resend OTP
                        </button>
                    </div>

                    <form id="resendForm" action="{{ route('otp-add-data') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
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
            <img src="{{ asset('./assets/images/icon-login.png') }}" alt="" class="block object-cover mx-auto lg:w-[40rem] rounded-xl">
            <div class="text-center">
                <h3 class="mt-4 mb-3 capitalize text-custom-50 text-3xl">W SYSTEM - Integrated Internal Data Application</h3>
                <p class="max-w-2xl text-custom-300 text-16">This application serves as a stratagic platform that integrates task management,
                    client management, human resource, marketing, operations, reporting, and analytics dashboard into a single system.
                </p>
            </div>
        </div>
    </div>

    @push('page-js')
    <script>
        $(document).ready(function() {
            let seconds = 60;

            //FOR DURATION OTP
            function updateCountdown() {
                let minutes = Math.floor(seconds / 60);
                let secs = seconds % 60;

                document.getElementById("countdown").innerText =
                    `${minutes}:${secs.toString().padStart(2, "0")}`;

                if (seconds > 0) {
                    seconds--;
                    setTimeout(updateCountdown, 1000);
                } else {
                    document.getElementById("countdown").innerText = "expired";
                }
            }

            updateCountdown();

            document.querySelectorAll('.otp').forEach(input => {
                input.addEventListener('input', function(e) {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    let index = parseInt(this.dataset.index);
                    let next = document.querySelector(`.otp[data-index="${index + 1}"]`);

                    if (this.value.length === 1 && next) {
                        next.focus();
                    }
                });

                input.addEventListener('keydown', function(e) {
                    let index = parseInt(this.dataset.index);
                    let prev = document.querySelector(`.otp[data-index="${index - 1}"]`);

                    if (e.key === "Backspace" && this.value === "" && prev) {
                        prev.focus();
                    }
                });
            });
        });
    </script>
    @endpush
</x-guest-layout>