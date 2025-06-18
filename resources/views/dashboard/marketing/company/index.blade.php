<x-app-layout>
    @section('title', 'Company')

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

        table.dataTable thead th {
            height: auto !important;
            padding-top: 0.60rem;
            padding-bottom: 0.60rem;
            white-space: normal;
        }

        .wrap-address {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            max-width: 100%;
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                    <div class="card-body rounded-lg">
                        <div class="flex justify-between text-center items-center w-full">
                            <div class="w-full max-w-[300px] xl:max-w-[30rem]">
                                <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                    <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                        placeholder="Search" autocomplete="off">
                                    <i data-lucide="search"
                                        class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                </div>
                            </div>
                            <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                            <a href="{{ route('export.company.data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                            </a>
                            @php
                                $access = session('permission_access');
                            @endphp
                            @if ($access['marketing-company']['is_create'])
                                <a id="btnAddData" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="xl:col-span-6">
                <div class="card rounded-lg h-20">
                    <div class="card-body rounded-lg">
                        <div class="flex justify-between">
                            <div class="flex justify-start">
                                <h5 id="header">Analytics</h5>
                            </div>
                            <div id="div-back" class="hidden flex justify-end">
                                <button id="btnBack" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="card rounded-lg max-w-4xl overflow-auto">
                    <div class="card-body rounded-lg max-w-4xl">
                        <div class="flex space-x-2">
                            <div id="listFilterBtnWrapper"></div>
                        </div>
                        <table id="basic_tables" class="table-data w-full display hover group">
                            <thead>
                                <tr class="text-center">
                                    <th style="width: 50px;">NO</th>
                                    <th>NAME</th>
                                    <th style="width:10%">CONTACT</th>
                                    <th style="width:25%">ADDRESS</th>
                                    <th style="width: 5%;">ACTION</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-zink-500">
                            </tbody>
                        </table>
                        <div class="noresult" style="display: none">
                            <div class="text-center p-7">
                                <h5 class="mb-2">Sorry! No Result Found</h5>
                                <p class="mb-0 text-slate-500 dark:text-zink-200">We've searched more than 150+ Orders We did not find any orders for you search.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="xl:col-span-6">
                <div class="card rounded-lg max-w-full">
                    <div class="card-body rounded-lg">
                        <div id="div-dashboard" class="flex flex-col h-full">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                <div class="xl:col-span-4 flex flex-col bg-purple-100 rounded-md p-6">
                                    <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
                                        <i data-lucide="building"></i>
                                    </div>
                                    <div class="mt-4">
                                        <p class="text-slate-400 text-xs">Total</p>
                                        <h5>{{ $total }}</h5>
                                    </div>
                                </div>

                                <div class="xl:col-span-4 flex flex-col bg-green-100 rounded-md p-6">
                                    <div class="flex justify-center items-center bg-green-500 text-white rounded-md size-10">
                                        <i data-lucide="building"></i>
                                    </div>
                                    <div class="mt-4">
                                        <p class="text-slate-400 text-xs">This Month</p>
                                        <h5>{{ $newThisMonth }}</h5>
                                    </div>
                                </div>

                                <div class="xl:col-span-4 flex flex-col bg-orange-100 rounded-md p-6">
                                    <div class="flex justify-center items-center bg-orange-500 text-white rounded-md size-10">
                                        <i data-lucide="building"></i>
                                    </div>
                                    <div class="mt-4">
                                        <p class="text-slate-400 text-xs">Last Month</p>
                                        <h5>{{ $lastMonth }}</h5>
                                    </div>
                                </div>

                                 <div class="xl:col-span-6 flex flex-col font-medium">
                                    Country
                                </div>

                                <div class="xl:col-span-6 flex flex-col font-medium">
                                    Province
                                </div>

                                <div class="xl:col-span-6 flex flex-col">
                                    <div id="countryChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                </div>

                                <div class="xl:col-span-6 flex flex-col mr-2">
                                    <div id="provinceChart" class="apex-charts w-full h-full"></div>
                                </div>

                                <div class="xl:col-span-12 flex flex-col font-medium">
                                    City
                                </div>

                                <div class="xl:col-span-6 flex flex-col">
                                    <div id="cityChart" class="apex-charts w-full h-full" dir="ltr"></div>
                                </div>
                            </div>
                        </div>
                        <div id="div-add" class="hidden">
                            <form id="formAdd" class="flex flex-col h-full" action="{{ route('company-add-data') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                    <div class="xl:col-span-12">
                                        <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                            <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAoHBwkHBgoJCAkLCwoMDxkQDw4ODx4WFxIZJCAmJSMgIyIoLTkwKCo2KyIjMkQyNjs9QEBAJjBGS0U+Sjk/QD3/2wBDAQsLCw8NDx0QEB09KSMpPT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT3/wgARCAH0AfQDAREAAhEBAxEB/8QAGwABAAIDAQEAAAAAAAAAAAAAAAQFAgMGAQf/xAAXAQEBAQEAAAAAAAAAAAAAAAAAAgED/9oADAMBAAIQAxAAAAD7MAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAaNR9ajwzNuJWMwAAAAAAAAAAAAAAAAAAAAAAAAAAQtU9o2gAB6WEriG0AAAAAAAAAAAAAAAAAAAAAAAAAqaU9gAAABsOi5pGAAAAAAAAAAAAAAAAAAAAAAAAIeud6AAAAABvx0vNkAAAAAAAAAAAAAAAAAAAAAAADnOiJoAAAAAC8hZSAAAAAAAAAAAAAAAAAAAAAAA1HLdQAAAAAAmY6LmAAAAAAAAAAAAAAAAAAAAAAAgUoLAAAAAADI6zkAAAAAAAAAAAAAAAAAAAAAAAqaU9gAAAAAAOp5NoAAAAAAAAAAAAAAAAAAAAAAKW1XQAAAAAADpeaTgAAAAAAAAAAAAAAAAAAAAAAUdq2gAAAAAAHSc0rAAAAAAAAAAAAAAAAAAAAAAAo7VtAAAAAAAOj5peAAAAAAAAAAAAAAAAAAAAAABTWqqAAAAAAAdPzb8AAAAAAAAAAAAAAAAAAAAAACtpR2AAAAAAHp1fJkAAAAAAAAAAAAAAAAAAAAAADScv1AAAAAACZjouYAAAAAAAAAAAAAAAAAAAAAAAc50RNAAAAAAXkLKQAAAAAAAAAAAAAAAAAAAAAAAha57oAAAAAG3HT82QAAAAAAAAAAAAAAAAAAAAAAABQWgUAAAAA6DmnYAAAAAAAAAAAAAAAAAAAAAAAAGBz3RF0AAABcwtZAAAAAAAAAAAAAAAAAAAAAAAAADApbV1AABmXULGQAAAAAAAAAAAAAAAAAAAAAAAAAAEXVfSLrA3EyVjLYAAAAAAAAAAAAAAAAAAAAAAAAAAYEbUrGQAABH14SMegAAAAAAAAAAAAAAAAAAAAAA8IuoFIeo+hIxdQl49AMCtpUWxMiVibKfLcAAAAAAAAAAAAAAAAAAAAeEClRTRoAADYSMZGsja8AAAJ0riUjAAAAAAAAAAAAAAAAAAAxKG0GgAAAAAAAAAA9LyFjIAAAAAAAAAAAAAAAAACgtAoAAAAAAAAAAAB0EJ0gAAAAAAAAAAAAAAAAIFKCwAAAAAAAAAAAA2nT8mQAAAAAAAAAAAAAAAAOc6ImgAAAAAAAAAAAAL2FjIAAAAAAAAAAAAAAADA5Xq8AAAAAAAAAAAAAJ8r+AAAAAAAAAAAAAAAAEPXO9AAAAAAAAAAAAAA246nmAAAAAAAAAAAAAAAArKUlgAAAAAAAAAAAAAOs5MgAAAAAAAAAAAAAAAU9qmgAAAAAAAAAAAAAHUc27AAAAAAAAAAAAAAAApLVlAAAAAAAAAAAAAAOk5pWAAAAAAAAAAAAAAABRWrqAAAAAAAAAAAAAAdFzTMAAAAAAAAAAAAAAACgtAoAAAAAAAAAAAAAB0PNNwAAAAAAAAAAAAAAAOftBoAAAAAAAAAAAAAB0EJ0gAAAAAAAAAAAAAABQ2r6AAAAAAAAAAAAAAdDzTcAAAAAAAAAAAAAAADSc90aNAAAAAAAAAAAAAWcrqHoAAAAAAAAAAAAAAABgU9q2ngAAAAAAAAAABtxcysJAAAAAAAAAAAAAAAAAAaSttX606AAAAAAAAHpLxYynyyAAAAAAAAAAAAAAAAAAAANGouo2tGtJq1iAAD0zNuN2JBJlLxmAAAAAAAAAAAAAAAAAAAAAAAADwxPDw9MjIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAH//xAA8EAACAQICBQgGCQUBAAAAAAABAgMEBQAREjFBUFETISIwQFJhcRQjMjM0ciBCQ2KBkZKhsRA1U4KQwf/aAAgBAQABPwD/AJoy1kEPtyoMNeaVdRdvIYN8j2RPgX1NsLfnhb3BtSQYS7Uj/aFfMYjljlGcbq3kd71dzipc0HTk4DZiouE9RmGche6vMPpo7I2aMVPEYprxLEQJvWL++IKmOpj04mz4jaN6XO5FCYID0vrN1cE8lPIHjbI4o6tKyHSXmYe0OG8rlV+i03RPTfmXGvrKOpalnDjVqYcRhWDqGU5gjMHeNzn5esbup0R11mn06cxHWn8bwqZeRppJO6vX2mXkq5Rsfo7wvDlKEjvMB18TmKVHGtSDvC+t0YV8z2CmbTpYm4oN33w+uiH3T2C3/AQ/Lu++fEx/J2C2nO3w+W7758TH8nYLZ/b4vI/zu++r04W8COwUS6FFCPuDd96j0qRX7jdeil3CjWTlhVCIFGoDIbvqouXpZI+I6+1Q8rXJwTpHeNyp/R6xshkrdJeussGhTmU631eW8bpS+kU2ajN05x1tLTtUzrGu3WeAwihECqMgBkN5XSi5CXlU92/7HrLZReiw6b+8fX4DeckayxsjjNWGRGK6hejk4xnU3VWy2lMp5x0vqrvWSNZUKSKGU6xistLw5vBm6cNo+nFC8z6MaljihtawZSTZNJsGwb4qLfBU5l0ybvLzHEtjkHupA3nzYa2Vaa4SfIg4FBVH7B8R2iqfWgT5jiCyIuRmkLeC4ihjgXRiQKPDezzRx+26r5nLD3WlT7TS8hhHWRA6EFTqPUVNZDS5cq3OdgxHX00nszL+PNgEMMwQRvCe5U0HMX0jwXnxNe3PNDGF8WxJX1MvtTN5DmwSTzk/0pK6WkbonNdqnFNc4J9baDcG+i8iRDORwo8TiqvKqCtOMz3jiSR5XLuxZj/RJXjOaOynwOIrrVR63DjgwxDe0PNNGV8VxDUw1AzikDeG3ddXdooM1i9Y/wCwxPWz1JOm5y7o1dRHUzQ+7ldfI4F2qx9oD5qMG8VXeX9OHudU+uUjyGWGdnObsWPifpgkHMHI4pbtNDzSesTx14pqyKrXOM8+1Tr3O7rGhdzko1nFdc3qSUjJWL+ezo7RsGQkMNoxb7mJ8opiBJsPHc1zrjUSmND6pT+faQcsWyu9KjKP7xP3G5LtU8hS6Cnpyc34drpp2p51kXYcI4kRXXUwzG47pPy1a/dTojtllm06UxnWh/bcUr8lE7n6oJwSWJPHtlmk0K3R2OpG4rq+hb5PHIdtpH5Krifgw3Fe3ypkXi3bQcjhG041biAdw31vcr5nt1G2lRwn7g3DfD6+Ifd7dbjnQQ+W4b2c6xPBP/T261nO3Rfj/O4b18cPkHbrR/b08z/O4bx8eflHbrP8APmO4bzGy1mmR0WAyPbrTG0dCNMZZkkbhqKdKqIxyDyPDFVRyUkmTjm2NsPbLdbDIRLOMk1heO45IklQpIoZTsOKuzOmb050h3duCpUkMCCO0QU0tS+UaE+OwYo7THB05cpH/YbmnpYagZSoD47cT2Q64H/1bE1HPB7yJgOOsdjVSxyUEnwxDaqmX6mgOL4gs0MfPKTIfyGFVUXJQFHAbqko6eX24kOJLLA3sM6YexyfUlU+Yyw1pq1+oD5NhqGpTXA+DFINaMPwwQR9IIx1KThaaZzksTn/AFOEt1U+qFh582Es1S3taC+Zwli7835DEdppY9al/mOI4o4vdoq+Q3mQDrGOSj7i/lgwRHXEn6Rj0aH/AAx/pGBBENUSfpGBGg1Kv/NP/8QAHxEAAQQDAQEBAQAAAAAAAAAAAQACEVASMEAxIJAQ/9oACAECAQE/APzRhYlYrFYrE3AEoDQW2rRsIiyAnaRNkNzrAb3eWDfb9t+3gPte3gPte3gPte3gNe2/G8+WIO51i07SbNp2E2gM6ibYO0E3AKyUhSFkFlcQdIEqDYgFYqB/SJRH0G/GIWKirDUBohYhYhQNJaiIqAOgimA6iIpGjrNI3zsdfuom+9pom37e40Le4+0Le4+0LfO53tC3zud7Qt7j7QgoGewmkDuoupgUHIHkyCyq5WSyWQUjVIWQWSyP6Gf/xAAUEQEAAAAAAAAAAAAAAAAAAACw/9oACAEDAQE/AHgf/9k=" alt="" class="object-cover w-full h-full rounded-full user-profile-image-new">
                                            <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                <input id="profile-img-file-input-new" name="url_image" type="file" class="hidden profile-img-file-input-new">
                                                <label for="profile-img-file-input-new" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                                    <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                </label>
                                            </div>
                                        </div>
                                        <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                                        @error('url_image')
                                        <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="code" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('code') }}" id="code" type="text" name="code" class="form-input mb-1 {{ $errors->has('code') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                            @error('code')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('company_name') }}" id="company_name" type="text" name="company_name" class="form-input mb-1 {{ $errors->has('company_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                            @error('company_name')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="institute" class="inline-block mb-2 text-base font-medium">Institute <span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('institute') }}" id="institute" type="text" name="institute" class="form-input mb-1 {{ $errors->has('institute') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Institute">
                                            @error('institute')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="city_edit" class="inline-block mb-2 text-base font-medium">City <span class="text-red-400 ">*</span></label>
                                        <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="city" id="city">
                                        </select>
                                        @error('city')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="city_edit" class="inline-block mb-2 text-base font-medium">Province <span class="text-red-400 ">*</span></label>
                                        <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="province" id="province">
                                        </select>
                                        @error('province')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="city_edit" class="inline-block mb-2 text-base font-medium">Country <span class="text-red-400 ">*</span></label>
                                        <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="country" id="country">
                                        </select>
                                        @error('country')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="address" class="inline-block mb-2 text-base font-medium">Address<span class="text-red-400 ">*</span></label>
                                            <textarea class="mt-1 mb-1 form-input {{ $errors->has('address') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address" name="address" rows="3"></textarea>
                                            @error('address')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="npwp" class="inline-block mb-2 text-base font-medium">NPWP</label>
                                        <input type="text" name="npwp" value="{{ old('npwp') }}" id="npwp" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Npwp">
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="email" class="inline-block mb-2 text-base font-medium">Email</label>
                                        <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                        @error('email')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="phone_number" class="inline-block mb-2 text-base font-medium">Phone</label>
                                        <input type="text" name="phone_number" value="{{ old('phone_number') }}" id="phone_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone Number">
                                        @error('phone_number')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="url_website" class="inline-block mb-2 text-base font-medium">Website</label>
                                        <input type="text" name="url_website" value="{{ old('url_website') }}" id="url_website" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Website">
                                    </div>
                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="url_legal" class="inline-block mb-2 text-base font-medium">Url Legal</label>
                                            <input id="url_legal" name="url_legal" type="file" class="cursor-pointer form-file {{ $errors->has('url_legal') ? ' border-red-400 dark:border-red-400 focus:outline-none focus:border-red-500 ' : ' border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 ' }}" placeholder="Enter your name">
                                        </div>
                                        @error('url_legal')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                </div>
                                <div class="flex items-right justify-end gap-2 mt-4">
                                    <button type="reset" id="cancelAdd" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

                                    <button id="buttonAdd" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                        <div id="loadingAdd" class="hidden">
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
                        <div id="div-edit" class="hidden">
                            <form id="formEdit" class="flex flex-col h-full" action="{{ route('company-edit-data') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="xl:col-span-12">
                                        <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                            <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image">
                                            <div class="div-inisial hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="labelInisial"></label></div>
                                            <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                <input id="profile-img-file-input" name="url_image_edit" type="file" class="hidden profile-img-file-input">
                                                <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                                    <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                </label>
                                            </div>
                                        </div>
                                        <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                                        @error('url_image_edit')
                                        <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <input id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                            <label for="code_edit" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('code_edit') }}" id="code_edit" type="text" name="code_edit" class="form-input mb-1 {{ $errors->has('code_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                            @error('code_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="name_edit" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('company_name_edit') }}" id="company_name_edit" type="text" name="company_name_edit" class="form-input mb-1 {{ $errors->has('company_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                            @error('company_name_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="institute_edit" class="inline-block mb-2 text-base font-medium">Institute <span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('institute_edit') }}" id="institute_edit" type="text" name="institute_edit" class="form-input mb-1 {{ $errors->has('institute_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Institute">
                                            @error('institute_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="city_edit" class="inline-block mb-2 text-base font-medium">City <span class="text-red-400 ">*</span></label>
                                        <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="city_edit" id="city_edit">
                                        </select>
                                        @error('city_edit')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="city_edit" class="inline-block mb-2 text-base font-medium">Province <span class="text-red-400 ">*</span></label>
                                        <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="province_edit" id="province_edit">
                                        </select>
                                        @error('province_edit')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="city_edit" class="inline-block mb-2 text-base font-medium">Country <span class="text-red-400 ">*</span></label>
                                        <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="country_edit" id="country_edit">
                                        </select>
                                        @error('country_edit')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="address_edit" class="inline-block mb-2 text-base font-medium">Address<span class="text-red-400 ">*</span></label>
                                            <textarea class="mt-1 mb-1 form-input {{ $errors->has('address_edit') ? 'border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address_edit" name="address_edit" rows="3"></textarea>
                                            @error('address_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="npwp_edit" class="inline-block mb-2 text-base font-medium">NPWP</label>
                                        <input type="text" name="npwp_edit" value="{{ old('npwp_edit') }}" id="npwp_edit" class="form-input mb-1 {{ $errors->has('npwp_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Npwp">
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="email_edit" class="inline-block mb-2 text-base font-medium">Email</label>
                                        <input type="email" name="email_edit" value="{{ old('email') }}" id="email_edit" class="form-input mb-1 {{ $errors->has('email_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Email">
                                        @error('email_edit')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="phone_number_edit" class="inline-block mb-2 text-base font-medium">Phone</label>
                                        <input type="text" name="phone_number_edit" value="{{ old('phone_number_edit') }}" id="phone_number_edit" class="form-input mb-1 {{ $errors->has('phone_number_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Phone Number">
                                        @error('phone_number_edit')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <label for="url_website_edit" class="inline-block mb-2 text-base font-medium">Website</label>
                                        <input type="text" name="url_website_edit" value="{{ old('url_website_edit') }}" id="url_website_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Website">
                                    </div>
                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="url_legal_edit" class="inline-block mb-2 text-base font-medium">Url Legal</label>
                                            <input id="url_legal_edit" name="url_legal_edit" type="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                            <input id="url_legal_edit_prev" name="url_legal_edit_prev" type="hidden" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                                            <div class="flex items-center gap-3" id="document-preview-wrapper" style="display: none;">
                                                <a href="#" id="document-preview-link" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                                    <i id="file-icon" class="mt-2 block text-2xl leading-none mb-0"></i>
                                                    <p id="file-name" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                                                </a>
                                            </div>
                                            @error('url_legal_edit')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-right justify-end gap-2 mt-4">
                                    <button type="reset" id="cancelEdit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
                                        Cancel
                                    </button>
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
                        <div id="div-view" class="hidden flex flex-col h-full">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                <div class="xl:col-span-7 flex items-center">
                                    <div id="div-image" class="size-24 overflow-hidden hidden">
                                        <img id="image" alt="" class="object-cover w-full h-full rounded-md">
                                    </div>
                                    <div id="div-inisial" class="flex items-center justify-center rounded-md size-24 bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="inisial_view" class="text-lg"></label></div>

                                    <div class="ml-2 flex flex-col justify-center items-start">
                                        <h5 id="name_view" class="mb-1"></h5>
                                        <div class="flex space-x-2">
                                            <label id="npwp_view" class="text-slate-400"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 flex flex-col justify-center items-center border-l border-gray-300 pl-5">
                                    <div class="flex w-full">
                                        <div class="text-slate-400 mr-2 w-14">Code:</div>
                                        <label id="code_view">-</label>
                                    </div>
                                    <div class="flex w-full mt-2">
                                        <div class="text-slate-400 mr-2 w-16">Institute:</div>
                                        <div id="institute_view">-</div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium mt-4">
                                    General Information
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">Phone Number</div>
                                    <label id="phone_view">-</label>
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">Email</div>
                                    <label id="email_view">-</label>
                                </div>
                                <div class="xl:col-span-4 flex flex-col">
                                    <div class="text-slate-400 text-xs">Website</div>
                                    <label id="website_view">-</label>
                                </div>
                                <div class="xl:col-span-12 flex flex-col">
                                    <div class="text-slate-400 text-xs">Address</div>
                                    <label id="address_view">-</label>
                                </div>
                                <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                    Document Information
                                </div>
                                 <div class="xl:col-span-6 flex flex-col">
                                    <div class="text-slate-400 text-xs">URL Legal</div>
                                    <label id="document_view">-</label>
                                    <div class="flex items-center gap-3" id="document-preview-wrapper-view" style="display: none;">
                                        <a href="#" id="document-preview-link-view" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                            <i id="file-icon-view" class="mt-2 block text-2xl leading-none mb-0"></i>
                                            <p id="file-name-view" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL FILTER -->
        <div id="filterModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                    <h5 class="text-16">Filtering Data</h5>
                    <button data-modal-close="filterModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <div>
                                <label for="office_filter" class="inline-block mb-2 text-base font-medium">Country</label>
                                <select value="{{ old('country_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="country_filter" id="country_filter">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Province</label>
                                <select value="{{ old('province_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="province_filter" id="province_filter">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">City</label>
                                <select value="{{ old('city_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="city_filter" id="city_filter">
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                    <button type="reset" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                    <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
                </div>
            </div>
        </div>
        <!-- Modal Filter End -->
    </div>
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <!-- apexcharts js -->
    <script src="{{ asset( './assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        $(document).ready(function() {

            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            let isOpen = false;
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var elementCountryEdit = document.getElementById('country_edit');
            const countryEdit = $('#country_edit');
            var elementProvinceEdit = document.getElementById('province_edit');
            const provinceEdit = $('#province_edit');
            var elementCityEdit = document.getElementById('city_edit');
            const cityEdit = $('#city_edit');
            var elementCountry = document.getElementById('country');
            const country = $('#country');
            var elementProvince = document.getElementById('province');
            const province = $('#province');
            var elementCity = document.getElementById('city');
            const city = $('#city');
            var elementCountryFilter = document.getElementById('country_filter');
            const countryFilter = $('#country_filter');
            var elementProvinceFilter = document.getElementById('province_filter');
            const provinceFilter= $('#province_filter');
            var elementCityFilter = document.getElementById('city_filter');
            const cityFilter = $('#city_filter');
            var provinceSelected = null;
            var countrySelected = null;
            var citySelected = null;
            var provinceSelectedFilter = null;
            var countrySelectedFilter = null;
            var citySelectedFilter = null;
            var countryLabels = @json($countryLabels);
            var countryData = @json($countryData);
            var provinceLabels = @json($provinceLabels);
            var provinceData = @json($provinceData);
            var cityLabels = @json($cityLabels);
            var cityData = @json($cityData);

            failedInsert();
            failedEdit();
            initialDataTable(false);

            //ACTION BY BUTTON DATATABLE
            $("#basic_tables").on('click', '.view-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                viewData(guid);
            });

            $("#basic_tables").on('click', '.edit-data', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                editData(guid);
            });

            $("#basic_tables").on("click", ".delete-data", function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                var route = "{{ route('company-delete-data', ['guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', guid);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
                        cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20',
                    },
                    buttonsStyling: false,
                    showCloseButton: true,
                    willClose: () => {}
                }).then(function(result) {
                    if (result.value) {
                        Swal.fire({
                            title: "Deleting...",
                            text: "Please wait while we delete the data.",
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        });

                        fetch(route, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                window.location.href = "{{ route('company-view-data') }}";
                            })
                            .catch(error => {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'There was a problem deleting your file.',
                                    icon: 'error',
                                    customClass: {
                                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                                    },
                                });
                            });
                    }
                });
            });
            //END

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("view")) {
                const guid = urlParams.get("view");

                viewData(guid);
            }

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");
                editData(guid);
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                var route = "{{ route('company-delete-data', ['guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', guid);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
                        cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20',
                    },
                    buttonsStyling: false,
                    showCloseButton: true,
                    willClose: () => {}
                }).then(function(result) {
                    if (result.value) {
                        Swal.fire({
                            title: "Deleting...",
                            text: "Please wait while we delete the data.",
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        });
                        fetch(route, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => {
                                console.log(response.json());
                            })
                            .then(data => {
                                window.location.href = "{{ route('company-view-data') }}";
                            })
                            .catch(error => {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'There was a problem deleting your file.',
                                    icon: 'error',
                                    customClass: {
                                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                                    },
                                });
                            });
                    }
                });
            }
            //END

             //CHART DASHBOARD
            var options = {
                series: countryData,
                labels: countryLabels,
                chart: {
                    height: 350,
                    type: 'pie',
                    offsetY: -10,
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        const value = opts.w.config.series[opts.seriesIndex];
                        return `${value}`;
                    },
                    style: {
                        fontSize: '10px',
                        fontWeight: 'bold',
                    }
                },
                colors: getColor(countryLabels.length),
                fill: {
                    opacity: 1
                },
                states: {
                    hover: {
                        filter: {
                            type: 'none'
                        }
                    }
                },
                tooltip: {
                    theme: "custom",
                    fillSeriesColor: false,
                    custom: function({
                        seriesIndex,
                        w
                    }) {
                        return `
                            <div style="
                                background: #f1f5f9; 
                                color: #64748b; 
                                padding: 5px 10px; 
                                border-radius: 5px; 
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                            ">
                                ${w.globals.labels[seriesIndex]}: ${w.globals.series[seriesIndex]}
                            </div>
                        `;
                    }
                },
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    markers: {
                        width: 10,
                        height: 10
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 2
                    }
                },
            };

            var chart = new ApexCharts(document.querySelector("#countryChart"), options);
            chart.render();

            var options2 = {
                series: provinceData,
                labels: provinceLabels,
                chart: {
                    height: 350,
                    type: 'pie',
                    offsetY: -10
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        const value = opts.w.config.series[opts.seriesIndex];
                        return `${value}`;
                    },
                    style: {
                        fontSize: '10px',
                        fontWeight: 'bold',
                    }
                },
                colors: getColor(provinceLabels.length),
                fill: {
                    opacity: 1
                },
                states: {
                    hover: {
                        filter: {
                            type: 'none'
                        }
                    }
                },
                tooltip: {
                    theme: "custom",
                    fillSeriesColor: false,
                    custom: function({
                        seriesIndex,
                        w
                    }) {
                        return `
                            <div style="
                                background: #f1f5f9; 
                                color: #64748b; 
                                padding: 5px 10px; 
                                border-radius: 5px; 
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                            ">
                                ${w.globals.labels[seriesIndex]}: ${w.globals.series[seriesIndex]}
                            </div>
                        `;
                    }
                },
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    markers: {
                        width: 10,
                        height: 10
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 2
                    }
                },
            };

            var chart2 = new ApexCharts(document.querySelector("#provinceChart"), options2);
            chart2.render();

            var options3 = {
                series: cityData,
                labels: cityLabels,
                chart: {
                    height: 350,
                    type: 'pie',
                    offsetY: -10
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        const value = opts.w.config.series[opts.seriesIndex];
                        return `${value}`;
                    },
                    style: {
                        fontSize: '10px',
                        fontWeight: 'bold',
                    }
                },
                colors: getColor(cityLabels.length),
                fill: {
                    opacity: 1
                },
                states: {
                    hover: {
                        filter: {
                            type: 'none'
                        }
                    }
                },
                tooltip: {
                    theme: "custom",
                    fillSeriesColor: false,
                    custom: function({
                        seriesIndex,
                        w
                    }) {
                        return `
                            <div style="
                                background: #f1f5f9; 
                                color: #64748b; 
                                padding: 5px 10px; 
                                border-radius: 5px; 
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                            ">
                                ${w.globals.labels[seriesIndex]}: ${w.globals.series[seriesIndex]}
                            </div>
                        `;
                    }
                },
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    markers: {
                        width: 10,
                        height: 10
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 2
                    }
                },
            };

            var chart3 = new ApexCharts(document.querySelector("#cityChart"), options3);
            chart3.render();
            //END

            //START ACTION BUTTON
            $('#btnAddData').on('click', function(e) {
                e.preventDefault();

                openDrawerAdd();
            });

            $('#btnBack').on('click', function(e) {
                e.preventDefault();

                $('#header').text('Analytics');

                $('#div-back').addClass('hidden');

                if (!$('#div-add').hasClass('hidden')) {
                    $('#div-add').addClass('hidden');
                }

                if (!$('#div-edit').hasClass('hidden')) {
                    $('#div-edit').addClass('hidden');
                }

                if (!$('#div-view').hasClass('hidden')) {
                    $('#div-view').addClass('hidden');
                }

                $('#div-dashboard').removeClass('hidden');

            });

            $('#cancelAdd').on('click', function(e) {
                e.preventDefault();

                $('#header').text('Analytics');

                $('#div-back').addClass('hidden');

                if (!$('#div-add').hasClass('hidden')) {
                    $('#div-add').addClass('hidden');
                }

                if (!$('#div-edit').hasClass('hidden')) {
                    $('#div-edit').addClass('hidden');
                }

                if (!$('#div-view').hasClass('hidden')) {
                    $('#div-view').addClass('hidden');
                }

                $('#div-dashboard').removeClass('hidden');

            });

            $('#cancelEdit').on('click', function(e) {
                e.preventDefault();

                $('#header').text('Analytics');

                $('#div-back').addClass('hidden');

                if (!$('#div-add').hasClass('hidden')) {
                    $('#div-add').addClass('hidden');
                }

                if (!$('#div-edit').hasClass('hidden')) {
                    $('#div-edit').addClass('hidden');
                }

                if (!$('#div-view').hasClass('hidden')) {
                    $('#div-view').addClass('hidden');
                }

                $('#div-dashboard').removeClass('hidden');

            });
            //END

            //ACTION FOR DISABLED BUTTON
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });
            //END

            //FOR DROPDOWN ACTION BUTTON DATATABLE
            $(document).on('click', '.dropdown-toggle-action', function(e) {
                e.preventDefault();
                const menu = $(this).siblings('.dropdown-menu-action');

                $('.dropdown-menu-action').not(menu).addClass('hidden');

                menu.toggleClass('hidden');
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu-action').addClass('hidden');
                }
            });
            //END

            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                countrySelectedFilter = null;
                provinceSelectedFilter = null;
                citySelectedFilter = null;
                listCountry("filter");
                listProvince("filter");
                listCity("filter");
            });

            $(document).on('click', '#apply-filter', function(e) {
                if (($('#country_filter').val() != '') || ($('#province_filter').val() != '') || ($('#city_filter').val() != '')) {

                    countrySelectedFilter = countryFilter.val();
                    provinceSelectedFilter = provinceFilter.val();
                    citySelectedFilter = cityFilter.val();

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                } else {

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                }
            });

            $("#filterBtnWrapper").on("click", function() {
                openModal();
            });
            //END

            //FOR ACTION INPUT SEARCH
            $('#customSearch').on('change', function() {
                initialDataTable(true);
            });
            //END

            //RENDER IMAGE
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

            document.getElementById('profile-img-file-input-new').addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.querySelector('.user-profile-image-new').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
            //END

            //FUNCTION
            function initialDataTable(isFilter) {

                let listFilter = [];

                if ($('#country_filter').val()) listFilter.push($('#country_filter option:selected').text());
                if ($('#province_filter').val()) listFilter.push($('#province_filter option:selected').text());
                if ($('#city_filter').val()) listFilter.push($('#city_filter option:selected').text());

                if (listFilter.length > 0) {
                    $("#listFilterBtnWrapper").html(`
                        <div id="listFilterContainer" class="h-10 flex flex-wrap gap-2 items-center ml-2 p-2 border border-purple-200 bg-white rounded-md">
                        </div>
                    `);

                    listFilter.forEach(function(item) {
                        $("#listFilterContainer").append(`
                            <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">
                                ${item}
                            </span>
                        `);
                    });
                    $('#listFilterBtnWrapper').addClass('mb-2');
                } else {
                    $("#listFilterBtnWrapper").html('');
                    $('#listFilterBtnWrapper').removeClass('mb-2');
                }

                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: false,
                    paging: true,
                    length: false,
                    order: [],
                    ajax: {
                        "url": "{{ route('company-datatable-data') }}",
                        "type": "GET",
                        "data": function(d) {
                            return $.extend({}, d, {
                                search: $('#customSearch').val(),
                                draw: d.draw,
                                start: d.start,
                                length: d.length,
                                country: $('#country_filter').val(),
                                province: $('#province_filter').val(),
                                city: $('#city_filter').val(),
                            });
                        },
                        "dataSrc": function(json) {
                            return json.data;
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {

                                let html = '';
                                html += '<div class="flex items-center gap-4">'
                                if (data['url_image'] != null) {
                                    html += '<div class="w-10 h-10 overflow-hidden">'
                                    html += '<img src="' + data['url_image'] + '" alt="" class="object-cover w-full h-full rounded-md"></div>'
                                } else {
                                    let inisialNama = inisial(data['company_name']);
                                    html += '<div class="flex items-center justify-center rounded-md size-10 bg-custom-100 text-custom-500 dark:bg-custom-950">' + inisialNama + '</div>'
                                }

                                html += '<div class="grow">'
                                html += '<h6>' + data['company_name'] + '</h6>'
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                let phone = data['phone_number'] != null ? data['phone_number'].startsWith('0') ? '+62 ' + data['phone_number'].substr(1, 4) + '-' + data['phone_number'].substr(5, 4) + '-' + data['phone_number'].substr(9) : data['phone_number'].startsWith('8') ? '+62 ' + data['phone_number'].substr(0, 4) + '-' + data['phone_number'].substr(5, 4) + '-' + data['phone_number'].substr(9) : data['phone_number'].startsWith('62') ? '+62 ' + data['phone_number'].substr(2, 4) + '-' + data['phone_number'].substr(5, 4) + '-' + data['phone_number'].substr(9) : data['phone_number'] : '-';

                                let html = '';
                                    if(phone != '-' || data['email'] != null){
                                        html += '<div class="grow">'
                                        html += '<p>' + (data['email'] != null ? data['email'] : "-") + '</p>'
                                        html += '<p class="text-slate-400 dark:text-slate-200">' + phone + '</p>'
                                        html += '</div>';
                                    }
                                    else{
                                        html += '-';
                                    }
                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            className: "wrap-address",
                            render: function(data, type, row) {
                                return data['address'] + ', ' + data['city']['region_name'] + ', ' + data['province']['region_name'] + ', ' + data['country']['region_name']
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += `
                                    <div class="flex justify-center items-center">
                                        <div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                if(access['marketing-company']['is_read']){
                                    html += `<li>
                                               <a href="{{ route('company-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                </a>
                                         </li>`;
                                }


                                if(access['marketing-company']['is_update']){
                                    html += `<li>
                                            <a href="{{ route('company-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                                }

                                if(access['marketing-company']['is_delete']){
                                    html += `<li>
                                            <a href="{{ route('company-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                            </a>
                                        </li>`;
                                }
                                            
                                html += `</ul>
                                        </div>
                                    </div>`;

                                return html;
                            },
                            orderable: false,
                            searchable: false
                        },
                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"<"#filterBtnWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper">>>t<"flex justify-between items-center"ip>>',
                    initComplete: function() {
                        $('#basic_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                    },
                    displayLength: 10,
                    lengthChange: false
                });
            }

            function openDrawerAdd() {
                listCity('add');
                listProvince('add');
                listCountry('add');

                $('#header').text('Add Data');
                $('#div-back').removeClass('hidden');

                if (!$('#div-dashboard').hasClass('hidden')) {
                    $('#div-dashboard').addClass('hidden');
                }

                if (!$('#div-edit').hasClass('hidden')) {
                    $('#div-edit').addClass('hidden');
                }

                if (!$('#div-view').hasClass('hidden')) {
                    $('#div-view').addClass('hidden');
                }

                $('#div-add').removeClass('hidden');
            }

            function viewData(guid) {
                var route = "{{ route('company-detail-data', ['guid' => '__GUID__']) }}";
                route = route.replace('__GUID__', guid);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {

                        if (response.data.url_image) {
                            $('#div-image').removeClass('hidden');
                            $('#div-inisial').addClass('hidden');
                            $('#image').attr('src', response.data.url_image);
                        } else {
                            $('#div-image').addClass('hidden');
                            $('#div-inisial').removeClass('hidden');

                            var name = inisial(response.data.company_name);
                            $('#inisial_view').text(name);
                        }

                        $('#code_view').text(response.data.code);
                        $('#name_view').text(response.data.company_name);
                        $('#institute_view').text(response.data.institute);
                        $('#email_view').text(response.data.email != null ? response.data.email : '-');
                        $('#phone_view').text(response.data.phone_number ? response.data.phone_number.startsWith('0') ? '+62 ' + response.data.phone_number.substr(1, 4) + '-' + response.data.phone_number.substr(5, 4) + '-' + response.data.phone_number.substr(9) : response.data.phone_number.startsWith('8') ? '+62 ' + response.data.phone_number.substr(0, 4) + '-' + response.data.phone_number.substr(5, 4) + '-' + response.data.phone_number.substr(9) : response.data.phone_number.startsWith('62') ? '+62 ' + response.data.phone_number.substr(2, 4) + '-' + response.data.phone_number.substr(5, 4) + '-' + response.data.phone_number.substr(9) : response.data.phone_number : '-');
                        $('#address_view').text(response.data.address + ', ' + response.data.city.region_name + ', ' + response.data.province.region_name + ', ' + response.data.country.region_name);
                        $('#npwp_view').text(response.data.npwp != null ? response.data.npwp : '-');

                        if (response.data.url_website) {
                            $('#website_view').html(
                                `<a href="${response.data.url_website}" target="_blank" class="text-blue-500 underline">${response.data.url_website}</a>`
                            );
                        } else {
                            $('#website_view').text('-');
                        }

                        if (response.data.url_legal != null) {
                            $('#document_view').addClass('hidden');
                            const url = response.data.url_legal;
                            const extension = url.split('.').pop().toLowerCase();
                            const fileName = url.split('/').pop();

                            if (extension == 'pdf') {
                                $('#file-icon-view').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                            } else if (extension == 'xlsx') {
                                $('#file-icon-view').addClass('ri-file-excel-2-line leading-none align-middle');
                            } else if (extension == 'doc' || extension == 'docx') {
                                $('#file-icon-view').addClass('ri-file-word-2-line leading-none align-middle');
                            }

                            $('#url_document_edit_prev_view').val(response.data.url_legal);
                            $('#file-name-view').text(fileName);
                            $('#document-preview-wrapper-view').show();
                            $('#document-preview-link-view').attr('href', response.data.url_legal);
                        } else {
                            $('#document-preview-wrapper-view').hide();
                            $('#document_view').removeClass('hidden');
                        }

                        //PENGATURAN CONTENT CARD
                        $('#header').text('Company Detail');
                        $('#div-back').removeClass('hidden');

                        if (!$('#div-add').hasClass('hidden')) {
                            $('#div-add').addClass('hidden');
                        }

                        if (!$('#div-dahsboard').hasClass('hidden')) {
                            $('#div-dashboard').addClass('hidden');
                        }

                        if (!$('#div-edit').hasClass('hidden')) {
                            $('#div-edit').addClass('hidden');
                        }

                        if (!$('#div-view').hasClass('hidden')) {
                            $('#div-view').addClass('hidden');
                        }

                        $('#div-view').removeClass('hidden');

                        $('.dropdown-menu-action').addClass('hidden');
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function editData(guid) {
                if (failedDataEdit == null) {
                    var route = "{{ route('company-detail-data', ['guid' => '__GUID__']) }}";
                    route = route.replace('__GUID__', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            if (response.data.url_image != null) {
                                $('.user-profile-image').attr('src', response.data.url_image);
                                $('.user-profile-image').removeClass('hidden');
                                $('.div-inisial').addClass('hidden');
                            } else {
                                let inisial = response.data.company_name.substring(0, 2).toUpperCase();
                                $('.user-profile-image').addClass('hidden');
                                $('.div-inisial').removeClass('hidden');
                                $('#labelInisial').text(inisial);
                            }

                            $('#code_edit').val(response.data.code);
                            $('#company_name_edit').val(response.data.company_name);
                            $('#institute_edit').val(response.data.institute);
                            $('#email_edit').val(response.data.email);
                            $('#guid').val(response.data.guid);
                            $('#phone_number_edit').val(response.data.phone_number);
                            $('#address_edit').val(response.data.address);
                            $('#npwp_edit').val(response.data.npwp);
                            $('#url_website_edit').val(response.data.url_website);

                            if (response.data.url_legal != null) {
                                const url = response.data.url_legal;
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
                                $('#url_legal_edit_prev').val(response.data.url_legal);
                                $('#document-preview-wrapper').show();
                                $('#document-preview-link').attr('href', response.data.url_legal);
                            } else {
                                $('#document-preview-wrapper').hide();
                            }

                            provinceSelected = response.data.province_id;
                            citySelected = response.data.city_id;
                            countrySelected = response.data.country_id;

                            listCity('edit');
                            listProvince('edit');
                            listCountry('edit');
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });

                    //PENGATURAN CONTENT CARD
                    $('#header').text('Edit Data');
                    $('#div-back').removeClass('hidden');

                    if (!$('#div-add').hasClass('hidden')) {
                        $('#div-add').addClass('hidden');
                    }

                    if (!$('#div-dashboard').hasClass('hidden')) {
                        $('#div-dashboard').addClass('hidden');
                    }

                    if (!$('#div-view').hasClass('hidden')) {
                        $('#div-view').addClass('hidden');
                    }

                    $('#div-edit').removeClass('hidden');

                    $('.dropdown-menu-action').addClass('hidden');
                }
            }

            function inisial(name) {
                let namaPanjang = name.trim().split(/\s+/);
                var inisial = "";

                for (i = 0; i < Math.min(2, namaPanjang.length); i++) {
                    inisial += namaPanjang[i][0].toUpperCase();
                }

                return inisial;
            }


            function listCountry(tipe) {
                country.empty();
                countryEdit.empty();
                countryFilter.empty();

                var route = "{{ route('region-dropdown-data', ['type' => '__TYPE__']) }}";
                route = route.replace('__TYPE__', 'country');

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        countryFilter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.region_name, item.id, false, false);
                            if (tipe === "add") {
                                country.append(option);
                            } else if (tipe === "edit") {
                                countryEdit.append(option);
                            }
                            else{
                                countryFilter.append(option);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementCountry);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(country[0], {
                                placeholderValue: 'Select Country',
                                searchEnabled: true,
                            });
                            country.data('choices', newChoicesInstance);
                            if (failedData['country']) {
                                const choicesInstance = country.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['country'].toString());
                                }
                            }

                        } else if (tipe == "edit") {
                            const $element = $(elementCountryEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(countryEdit[0], {
                                placeholderValue: 'Select Country',
                                searchEnabled: true,
                            });
                            countryEdit.data('choices', newChoicesInstance);

                            if (countrySelected) {
                                const choicesInstance = countryEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(countrySelected.toString());
                                }
                            }
                        }
                        else {
                            const $element = $(elementCountryFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(countryFilter[0], {
                                placeholderValue: 'Select Country',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            countryFilter.data('choices', newChoicesInstance);

                            if (countrySelectedFilter) {
                                const choicesInstance = countryFilter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(countrySelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listProvince(tipe) {
                province.empty();
                provinceEdit.empty();
                provinceFilter.empty();

                var route = "{{ route('region-dropdown-data', ['type' => '__TYPE__']) }}";
                route = route.replace('__TYPE__', 'province');

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        provinceFilter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.region_name, item.id, false, false);
                            if (tipe === "add") {
                                province.append(option);
                            } else if (tipe === "edit") {
                                provinceEdit.append(option);
                            }
                            else {
                                provinceFilter.append(option);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementProvince);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(province[0], {
                                placeholderValue: 'Select Province',
                                searchEnabled: true,
                            });
                            province.data('choices', newChoicesInstance);

                            if (failedData['province']) {
                                const choicesInstance = province.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['province'].toString());
                                }
                            }
                        } else if (tipe == "edit") {
                            const $element = $(elementProvinceEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(provinceEdit[0], {
                                placeholderValue: 'Select Province',
                                searchEnabled: true,
                            });
                            provinceEdit.data('choices', newChoicesInstance);

                            if (provinceSelected) {
                                const choicesInstance = provinceEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(provinceSelected.toString());
                                }
                            }
                        }
                        else {
                            const $element = $(elementProvinceFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(provinceFilter[0], {
                                placeholderValue: 'Select Province',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            provinceFilter.data('choices', newChoicesInstance);

                            if (provinceSelectedFilter) {
                                const choicesInstance = provinceFilter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(provinceSelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function listCity(tipe) {
                city.empty();
                cityEdit.empty();
                cityFilter.empty();
                
                var route = "{{ route('region-dropdown-data', ['type' => '__TYPE__']) }}";
                route = route.replace('__TYPE__', 'city');

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        cityFilter.append(new Option('- No Selected -', '', false, false));
                        response.data.forEach(function(item) {
                            const option = new Option(item.region_name, item.id, false, false);
                            if (tipe === "add") {
                                city.append(option);
                            } else if (tipe === "edit") {
                                cityEdit.append(option);
                            }
                            else {
                                cityFilter.append(option);
                            }
                        });

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementCity);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(city[0], {
                                placeholderValue: 'Select City',
                                searchEnabled: true,
                            });
                            city.data('choices', newChoicesInstance);
                            if (failedData['city']) {
                                const choicesInstance = city.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(failedData['city'].toString());
                                }
                            }
                        } else if (tipe == "edit") {
                            const $element = $(elementCityEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(cityEdit[0], {
                                placeholderValue: 'Select Province',
                                searchEnabled: true,
                            });
                            cityEdit.data('choices', newChoicesInstance);

                            if (citySelected) {
                                const choicesInstance = cityEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(citySelected.toString());
                                }
                            }
                        }
                         else {
                            const $element = $(elementCityFilter);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(cityFilter[0], {
                                placeholderValue: 'Select Province',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            cityFilter.data('choices', newChoicesInstance);

                            if (citySelectedFilter) {
                                const choicesInstance = cityFilter.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(citySelectedFilter.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            //FOR DRAWER AND MODAL
            function toggleElementState(elementId, show, delay) {
                const bodyElement = document.body;

                if (document.getElementById("backDropDiv")) {
                    var backDropOverlay = document.getElementById("backDropDiv");
                } else {
                    var backDropOverlay = document.createElement('div');
                    backDropOverlay.className = 'fixed inset-0 bg-slate-900/40 dark:bg-zink-800/70 z-[1003] backdrop-overlay hidden';
                    backDropOverlay.id = 'backDropDiv';
                }
                const element = document.getElementById(elementId);
                if (element) {
                    if (!show) {
                        element.classList.add('show');
                        backDropOverlay.classList.add('hidden');
                        setTimeout(() => {
                            element.classList.add("hidden");
                        }, 350);
                    } else {
                        element.classList.remove("hidden");
                        setTimeout(() => {
                            element.classList.remove('show');
                            backDropOverlay.classList.remove('hidden');
                        }, delay);
                    }
                    bodyElement.classList.toggle('overflow-hidden', show);
                    if (show) {
                        openDrawerId = elementId;
                        openModalId = elementId;
                    } else {
                        openDrawerId = null;
                        openModalId = null;
                    }
                }

                backDropOverlay?.addEventListener('click', function() {
                    if (openDrawerId) {
                        toggleElementState(openDrawerId, false, 0);
                    }
                    if (openModalId) {
                        toggleElementState(openModalId, false, 200);
                    }
                });
            }

            function failedInsert() {

                if (failedData) {
                    $('#code').val(failedData['code']);
                    $('#company_name').val(failedData['company_name']);
                    $('#address').val(failedData['address']);
                    $('#phone_number').val(failedData['phone_number']);
                    $('#npwp').val(failedData['npwp']);
                    $('#email').val(failedData['email']);
                    $('#website').val(failedData['website']);

                    openDrawerAdd();
                }
            }

            function failedEdit() {

                if (failedDataEdit) {
                    $('#code_edit').val(failedDataEdit['code_edit']);
                    $('#company_name_edit').val(failedDataEdit['company_name_edit']);
                    $('#address_edit').val(failedDataEdit['address_edit']);
                    $('#phone_number_edit').val(failedDataEdit['phone_number_edit']);
                    $('#npwp_edit').val(failedDataEdit['npwp_edit']);
                    $('#email_edit').val(failedDataEdit['email_edit']);
                    $('#website_edit').val(failedDataEdit['website_edit']);

                    citySelected = failedDataEdit['city_edit'];
                    listCity('edit');

                    provinceSelected = failedDataEdit['province_edit'];
                    listProvince('edit');

                    countrySelected = failedDataEdit['country_edit'];
                    listCountry('edit');

                    if (failedDataEdit['url_legal_edit_prev'] != null) {
                        const url = failedDataEdit['url_legal_edit_prev'];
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
                        $('#url_legal_edit_prev').val(failedDataEdit['url_legal_edit_prev']);
                        $('#document-preview-wrapper').show();
                        $('#document-preview-link').attr('href', failedDataEdit['url_legal_edit_prev']);
                    } else {
                        $('#document-preview-wrapper').hide();
                    }

                    //PENGATURAN CONTENT CARD
                    $('#header').text('Edit Data');
                    $('#div-back').removeClass('hidden');

                    if (!$('#div-add').hasClass('hidden')) {
                        $('#div-add').addClass('hidden');
                    }

                    if (!$('#div-dashboard').hasClass('hidden')) {
                        $('#div-dashboard').addClass('hidden');
                    }

                    if (!$('#div-view').hasClass('hidden')) {
                        $('#div-view').addClass('hidden');
                    }

                    $('#div-edit').removeClass('hidden');
                }
            }

            //FOR DRAWER AND MODAL
            function toggleElementState(elementId, show, delay) {
                const bodyElement = document.body;

                if (document.getElementById("backDropDiv")) {
                    var backDropOverlay = document.getElementById("backDropDiv");
                } else {
                    var backDropOverlay = document.createElement('div');
                    backDropOverlay.className = 'fixed inset-0 bg-slate-900/40 dark:bg-zink-800/70 z-[1003] backdrop-overlay hidden';
                    backDropOverlay.id = 'backDropDiv';
                }
                const element = document.getElementById(elementId);
                if (element) {
                    if (!show) {
                        element.classList.add('show');
                        backDropOverlay.classList.add('hidden');
                        setTimeout(() => {
                            element.classList.add("hidden");
                        }, 350);
                    } else {
                        element.classList.remove("hidden");
                        setTimeout(() => {
                            element.classList.remove('show');
                            backDropOverlay.classList.remove('hidden');
                        }, delay);
                    }
                    bodyElement.classList.toggle('overflow-hidden', show);
                    if (show) {
                        openDrawerId = elementId;
                        openModalId = elementId;
                    } else {
                        openDrawerId = null;
                        openModalId = null;
                    }
                }

                backDropOverlay?.addEventListener('click', function() {
                    if (openDrawerId) {
                        toggleElementState(openDrawerId, false, 0);
                    }
                    if (openModalId) {
                        toggleElementState(openModalId, false, 200);
                    }
                });
            }

            function openModal() {
                listCountry("filter");
                listProvince("filter");
                listCity("filter");
                toggleElementState('filterModal', true, 0);
            }

            function getColor(count) {
                const colors = [];
                const hueStep = 360 / count;

                for (let i = 0; i < count; i++) {
                    const hue = Math.round(i * hueStep);
                    colors.push(`hsl(${hue}, 65%, 60%)`);
                }

                return colors;
            }
        });
    </script>
    @endpush
</x-app-layout>