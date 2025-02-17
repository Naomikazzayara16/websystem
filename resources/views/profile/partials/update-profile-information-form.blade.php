<div class="@if ($section == 'edit-profile') block @else hidden @endif tab-pane" id="personalTabs">
    <div class="card">
        <div class="card-body">
            <h6 class="mb-1 text-15">Personal Information</h6>
            <p class="mb-4 text-slate-500 dark:text-zink-200">Update your photo and personal
                details here easily.</p>

            <form method="post" action="{{ route('profile.edit.data') }}">
                @csrf

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                    <div class="xl:col-span-6">
                        <label for="inputValue" class="inline-block mb-2 text-base font-medium">Name</label>
                        <input type="text" id="inputValue"
                            class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                            placeholder="Enter your name" name="name" value="{{ old('name', $user->name) }}">
                    </div><!--end col-->
                    <div class="xl:col-span-6">
                        <label for="inputValue" class="inline-block mb-2 text-base font-medium">Email Address</label>
                        <input type="email" id="inputValue"
                            class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                            placeholder="Enter your email address" name="email"
                            value="{{ old('email', $user->email) }}">
                    </div><!--end col-->
                </div><!--end grid-->
                <div class="flex justify-end mt-6 gap-x-4">
                    <button type="submit"
                        class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Updates</button>
                    <a href="{{ route('dashboard') }}"
                        class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 focus:ring focus:ring-red-100 active:text-red-500 active:bg-red-100 active:ring active:ring-red-100 dark:bg-red-500/20 dark:text-red-500 dark:hover:bg-red-500 dark:hover:text-white dark:focus:bg-red-500 dark:focus:text-white dark:active:bg-red-500 dark:active:text-white dark:ring-red-400/20">Cancel</a>
                </div>
            </form><!--end form-->
        </div>
    </div>
</div>
