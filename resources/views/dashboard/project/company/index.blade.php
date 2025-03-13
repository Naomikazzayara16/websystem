<x-app-layout>
    @section('title', 'Client')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        #drawerEnd {
            width: 100%;
        }

        #drawer-add {
            width: 100%;
        }

        #image_view {
            width: 20%;
            height: auto;
        }

        @media (min-width: 768px) {
            #drawer-add {
                width: 50%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 50%;
            }

            #drawer-add {
                width: 50%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <table id="basic_tables" class="table-data w-full display hover group">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 50px;">NO</th>
                            <th style="width: 35%;">COMPANY NAME</th>
                            <th>
                                <table class="display hover group" style="width:100%">
                                    <thead>
                                        <td style="width:45%" class="group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500">PIC</td>
                                        <td style="width:25%;" class="p-3 group-[.bordered]:border group-[.bordered]:border-slate-200 group-[.bordered]:dark:border-zink-500">PHONE</td>
                                    </thead>
                                </table>
                            </th>
                            <th style="width: 10%;">ACTION</th>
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
            <ul id="element-excel" class="absolute z-50 w-full hidden py-2 mt-1 list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="excelData">
                <li>
                    <a id="import-data" class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item-import hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200"><i data-lucide="upload" class="inline-block size-3 mr-1"></i><span>Import</span></a>
                </li>
                <li>
                    <a class="block cursor-pointer px-4 py-1.5 text-base font-medium transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="{{ route('export.company.data') }}"><i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span></a>
                </li>
            </ul>
        </div>
    </div>

    <div id="drawerEnd" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5>Edit Company</h5>
            <button data-drawer-close="drawerEnd"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                @csrf
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                            <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image">
                            <div class="div-inisial hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-custom-900 dark:bg-custom-950"><label id="labelInisial"></label></div>
                            <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                <input id="profile-img-file-input" name="url_image_edit" type="file" class="hidden profile-img-file-input">
                                <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                    <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <input id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                            <label for="code_edit" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('code_edit') }}" id="code_edit" type="text" name="code_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Code">
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="name_edit" class="inline-block mb-2 text-base font-medium">Company Name <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('company_name_edit') }}" id="company_name_edit" type="text" name="company_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="institute_edit" class="inline-block mb-2 text-base font-medium">Institute <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('institute_edit') }}" id="institute_edit" type="text" name="institute_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Institute">
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <label for="email_edit" class="inline-block mb-2 text-base font-medium">Email</label>
                        <input type="text" name="email_edit" value="{{ old('email') }}" id="email_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="address_edit" class="inline-block mb-2 text-base font-medium">Address<span class="text-red-400 ">*</span></label>
                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address_edit" name="address_edit" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <label for="phone_number_edit" class="inline-block mb-2 text-base font-medium">Phone</label>
                        <input type="text" name="phone_number_edit" value="{{ old('phone_number_edit') }}" id="phone_number_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone Number">
                    </div>
                    <div class="xl:col-span-12">
                        <div class="relative flex flex-col h-full border border-slate-100 rounded-md">
                            <div class="card-body bg-slate-100 dark:bg-zink-600/50 p-4">
                                <div class="flex items-center justify-between">
                                    <h6>PIC</h6>
                                </div>
                            </div>
                            <div class="relative bg-white grow">
                                <div>
                                    <div class="card-body flex flex-col gap-3">
                                        <div id="container-client-edit">
                                            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mt-4" style="margin-left: 1rem;">
                                                <div class="xl:col-span-2">
                                                    <label for="client_code" class="inline-block mb-2 text-base font-medium">Code<span class="text-red-400 ">*</span></label>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <label for="value1" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <label for="value1" class="inline-block mb-2 text-base font-medium">Email </label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <label for="value3" class="inline-block mb-2 text-base font-medium">Phone </label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-1 flex items-center justify-center">
                                                    <div>
                                                        <label for="value3" class="inline-block mb-3 text-white font-medium">Action</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-start">
                                <button id="btn-add-row-edit" class="ease-in-out w-auto inline-block mb-4 flex items-center" style="margin-left: 1rem;"><span><i data-lucide="plus" class="ml-1 transition-all size-5 duration-200 ease-linear text-green-500 hover:text-green-700 dark:text-zink-200 dark:hover:text-zink-50"></i></span><span class="transition-all duration-200 ease-linear text-green-500 hover:text-green-700">Add New</span></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-right justify-end gap-2 mt-4">
                    <button type="reset" id="close-drawer" data-drawer-close="drawerEnd" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                    <button id="buttonEdit" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingUpdate" class="hidden">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        Submit
                    </button>
                </div>
                <!-- </form> -->
            </div>
        </div>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h5>Add Company</h5>
            <button data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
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
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="code" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('code') }}" id="code" type="text" name="code" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Code">
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="name" class="inline-block mb-2 text-base font-medium">Company Name <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('company_name') }}" id="company_name" type="text" name="company_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="institute" class="inline-block mb-2 text-base font-medium">Institute <span class="text-red-400 ">*</span></label>
                            <input value="{{ old('institute') }}" id="institute" type="text" name="institute" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Institute">
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <label for="email" class="inline-block mb-2 text-base font-medium">Email</label>
                        <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                    </div>
                    <div class="xl:col-span-6">
                        <div>
                            <label for="address" class="inline-block mb-2 text-base font-medium">Address<span class="text-red-400 ">*</span></label>
                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="address" name="address" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="xl:col-span-6">
                        <label for="phone_number" class="inline-block mb-2 text-base font-medium">Phone</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number') }}" id="phone_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone Number">
                    </div>
                    <div class="xl:col-span-12">
                        <div class="relative flex flex-col h-full border border-slate-100 rounded-md">
                            <div class="card-body bg-slate-100 dark:bg-zink-600/50 p-4">
                                <div class="flex items-center justify-between">
                                    <h6>PIC</h6>
                                </div>
                            </div>
                            <div class="relative bg-white grow">
                                <div>
                                    <div class="card-body flex flex-col gap-3">
                                        <div id="container-client-new">
                                            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mt-4" style="margin-left: 1rem;">
                                                <div class="xl:col-span-2">
                                                    <label for="client_code" class="inline-block mb-2 text-base font-medium">Code<span class="text-red-400 ">*</span></label>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <label for="value1" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <label for="value1" class="inline-block mb-2 text-base font-medium">Email </label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <label for="value3" class="inline-block mb-2 text-base font-medium">Phone </label>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-1 flex items-center justify-center">
                                                    <div>
                                                        <label for="value3" class="inline-block mb-3 text-white font-medium">Action</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="entry-client-new1" class="entry-client-new grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mb-4" style="margin-left: 1rem;">
                                                <div class="xl:col-span-2">
                                                    <div>
                                                        <input value="{{   old('client_code') }}" id="client_code1" type="text" name="client_code" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Code">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <input value="{{   old('client_name') }}" id="client_name1" type="text" name="client_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <input value="{{ old('client_email') }}" id="client_email1')" type="text" name="client_email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3">
                                                    <div>
                                                        <input value="{{ old('client_phone') }}" id="client_phone1" type="text" name="client_phone" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-1 flex items-center justify-start">
                                                    <div>
                                                        <button class="btn-delete-row-new" data-index="1"><i data-lucide="trash2" class="ml-2 transition-all duration-200 size-5 ease-linear text-orange-500 hover:text-orange-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-start">
                                <button id="btn-add-row-new" class="ease-in-out w-auto inline-block mb-4 flex items-center" style="margin-left: 1rem;"><span><i data-lucide="plus" class="ml-1 transition-all size-5 duration-200 ease-linear text-green-500 hover:text-green-700 dark:text-zink-200 dark:hover:text-zink-50"></i></span><span class="transition-all duration-200 ease-linear text-green-500 hover:text-green-700">Add New</span></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-right justify-end gap-2 mt-4">
                    <button type="reset" id="close-drawer" data-drawer-close="drawer-add" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                    <button id="buttonAdd" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingAdd" class="hidden">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        Submit
                    </button>
                </div>
                <!-- </form> -->
            </div>
        </div>
    </div>

    <!-- MODAL VIEW -->
    <div id="viewModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Detail</h5>
                <button data-modal-close="viewModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <table id="tabledetail" class="w-full ltr:text-left rtl:ext-right">
                    <tbody>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Code</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="code_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Name</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="company_name_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Institute</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="institute_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Phone</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="phone_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Email</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="email_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Address</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="address_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Image</th>
                            <td colspan="2" class="py-2 flex justify-end text-slate-500 dark:text-zink-200">
                                <img alt="" id="image_view" class="hidden">
                                <label id="label_image"></label>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- MODAL VIEW -->
     <!-- MODAL IMPORT -->
    <div id="importModal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Import Data Company</h5>
                <button data-modal-close="importModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <div class="mb-4">
                    <a href="{{ asset('./assets/templates/Company.xlsx') }}" download="Company.xlsx" class="text-green-500 hover:underline">
                        Download Template
                    </a>
                </div>
                <form id="formImport" action="{{ route('import.company.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-5">
                        <input type="file" name="file" id="file" class="cursor-pointer form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Enter your name">
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="reset" id="close-modal" data-modal-close="importModal" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>
                        <button id="btn-import" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <div id="loadingImport" class="hidden">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- MODAL IMPORT -->
    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('./assets/libs/dropzone/dropzone-min.js') }}"></script>
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        const urlParams = new URLSearchParams(window.location.search);
        let isOpen = false;

        $(document).ready(function() {

            initialDataTable(false);

            $("#basic_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                viewData(guid);
            });

            $("#basic_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');

                $.ajax({
                    url: '/company-list/view/' + guid,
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

                        if (response.data.client.length === 0) {
                            $('#container-client-edit .entry-client-edit').remove();
                            loadRowEdit();
                        } else {
                            $('#container-client-edit .entry-client-edit').remove();
                            let index = 1;
                            response.data.client.forEach(function(item) {
                                loadRowEdit();
                                $('#client_guid' + index).val(item.guid);
                                $('#client_code_edit' + index).val(item.code);
                                $('#client_name_edit' + index).val(item.client_name);
                                $('#client_phone_edit' + index).val(item.phone_number);
                                $('#client_email_edit' + index).val(item.email);

                                index++;
                            });
                        }

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawerEnd', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            $("#basic_tables").on("click", ".delete-data", function(e) {
                e.preventDefault();
                const guid = $(this).data('guid');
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

                        fetch("/company-list/" + guid, {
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
                                window.location.href = '/company-list';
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

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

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
                        fetch("/company-list/" + guid, {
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
                                window.location.href = '/company-list';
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

            if (urlParams.has("view")) {
                const guid = urlParams.get("view");

                viewData(guid);
            }

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");

                $.ajax({
                    url: '/company-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#code_edit').val(response.data.code);
                        $('#company_name_edit').val(response.data.company_name);
                        $('#institute_edit').val(response.data.institute);
                        $('#email_edit').val(response.data.email);
                        $('#guid').val(response.data.guid);
                        $('#phone_number_edit').val(response.data.phone_number);
                        $('#address_edit').val(response.data.address);
                        $('#url_image_edit').val(response.data.url_image);

                        image(response.data.url_image);

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawerEnd', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            $('#buttonAdd').click(function(e) {
                e.preventDefault();
                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true);

                const clients = [];
                $('#container-client-new .entry-client-new').each(function() {
                    const client = {
                        code: $(this).find('[name="client_code"]').val(),
                        client_name: $(this).find('[name="client_name"]').val(),
                        email: $(this).find('[name="client_email"]').val(),
                        phone_number: $(this).find('[name="client_phone"]').val()
                    };

                    if (client.guid || client.code || client.client_name || client.email || client.phone_number) {
                        clients.push(client);
                    }
                });

                const formData = new FormData();
                formData.append('code', $('#code').val());
                formData.append('company_name', $('#company_name').val());
                formData.append('institute', $('#institute').val());
                formData.append('address', $('#address').val());
                formData.append('phone_number', $('#phone_number').val());
                formData.append('email', $('#email').val());
                if (clients.length > 0) {
                    formData.append('clients', JSON.stringify(clients));
                }

                // Ambil file gambar dari input
                const imageFile = $('#profile-img-file-input-new')[0].files[0];
                if (imageFile) {
                    formData.append('url_image', imageFile);
                }

                $.ajax({
                    url: "{{ route('company.add.data') }}",
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        window.location.href = "{{ route('company.view.data') }}";
                    },
                    error: function(xhr) {
                        document.getElementById('loadingAdd').classList.add('hidden');
                        $('#buttonAdd').prop('disabled', false);

                        let errorMessage = xhr.responseJSON.message;

                        if (xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        }
                        Toastify({
                            text: errorMessage,
                            duration: 4000,
                            gravity: "bottom",
                            position: "right",
                            close: true,
                            escapeMarkup: false,
                            style: {
                                background: "red",
                                width: "300px",
                                maxWidth: "90%",
                                borderRadius: "8px",
                                padding: "10px",
                                fontSize: "14px",
                                display: "flex",
                                alignItems: "center",
                                justifyContent: "space-between",
                            }
                        }).showToast();
                    }
                });
            });

            $('#buttonEdit').click(function(e) {
                e.preventDefault();
                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true);

                const clients = [];
                $('#container-client-edit .entry-client-edit').each(function() {
                    const client = {
                        guid: $(this).find('[name="client_guid"]').val(),
                        code: $(this).find('[name="client_code_edit"]').val(),
                        client_name: $(this).find('[name="client_name_edit"]').val(),
                        email: $(this).find('[name="client_email_edit"]').val(),
                        phone_number: $(this).find('[name="client_phone_edit"]').val()
                    };

                    if (client.guid || client.code || client.client_name || client.email || client.phone_number) {
                        clients.push(client);
                    }
                });

                const formData = new FormData();
                formData.append('_method', 'PUT');
                formData.append('guid', $('#guid').val());
                formData.append('code', $('#code_edit').val());
                formData.append('company_name', $('#company_name_edit').val());
                formData.append('institute', $('#institute_edit').val());
                formData.append('address', $('#address_edit').val());
                formData.append('phone_number', $('#phone_number_edit').val());
                formData.append('email', $('#email_edit').val());
                if (clients.length > 0) {
                    formData.append('clients', JSON.stringify(clients));
                }

                const imageFile = $('#profile-img-file-input')[0].files[0];
                if (imageFile) {
                    formData.append('url_image', imageFile);
                }

                $.ajax({
                    url: "{{ route('company.edit.data') }}",
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        window.location.href = "{{ route('company.view.data') }}";
                    },
                    error: function(xhr) {
                        document.getElementById('loadingUpdate').classList.add('hidden');
                        $('#buttonEdit').prop('disabled', false);

                        let errorMessage = xhr.responseJSON.message;

                        if (xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        }
                        Toastify({
                            text: errorMessage,
                            duration: 4000,
                            gravity: "bottom",
                            position: "right",
                            close: true,
                            escapeMarkup: false,
                            style: {
                                background: "red",
                                width: "300px",
                                maxWidth: "90%",
                                borderRadius: "8px",
                                padding: "10px",
                                fontSize: "14px",
                                display: "flex",
                                alignItems: "center",
                                justifyContent: "space-between",
                            }
                        }).showToast();
                    }
                });
            });

            //UPLOADING IMAGE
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

            //LISTENER SUBMIT FORM ADD AND EDIT
            $('#formAdd').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loadingAdd').classList.remove('hidden');
                $('#buttonAdd').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $("#btn-add-row-new").click(function(e) {
                loadRowNew();
            });

            $("#btn-add-row-edit").click(function(e) {
                loadRowEdit();
            });

            $(document).on("click", ".btn-delete-row-new", function(e) {
                e.preventDefault();

                const index = $(this).data('index');
                $('#entry-client-new' + index).remove();
            });

            $(document).on("click", ".btn-delete-row-edit", function(e) {
                e.preventDefault();

                const index = $(this).data('index');
                $('#entry-client-edit' + index).remove();
            });

            $('#formImport').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport').classList.remove('hidden');
                $('#btn-import').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $(document).on('click', '.dropdown-item-import', function(e) {
                e.preventDefault();
                toggleElementState('importModal', true, 0);
            });

            //FUNCTION
            function loadRowNew() {
                let lastEntry = $('#container-client-new .entry-client-new:last');
                let index = lastEntry.length ? (parseInt(lastEntry.attr("id").replace(/\D/g, "")) + 1) : 1;

                let newRow = `
                            <div id="entry-client-new${index}" class="entry-client-new grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mb-4" style="margin-left: 1rem;">
                                <div class="xl:col-span-2">
                                    <div>
                                        <input value="{{   old('client_code') }}" id="client_code" type="text" name="client_code" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Code">
                                    </div>
                                </div>
                                <div class="xl:col-span-3">
                                    <div>
                                        <input value="{{   old('client_name') }}" id="client_name" type="text" name="client_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                    </div>
                                </div>
                                <div class="xl:col-span-3">
                                    <div>
                                        <input value="{{ old('client_email') }}" id="client_email" type="text" name="client_email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                                    </div>
                                </div>
                                <div class="xl:col-span-3">
                                    <div>
                                        <input value="{{ old('client_phone') }}" id="client_phone" type="text" name="client_phone" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                                    </div>
                                </div>
                                <div class="xl:col-span-1 flex items-center justify-start">
                                    <div>
                                        <button class="btn-delete-row-new" data-index="${index}"><i data-lucide="trash2" class="ml-2 transition-all duration-200 size-5 ease-linear text-orange-500 hover:text-orange-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                                    </div>
                                </div>
                            </div>`;

                $('#container-client-new').append(newRow);
                lucide.createIcons();
            }

            function loadRowEdit() {
                let lastEntry = $('#container-client-edit .entry-client-edit:last');
                let lastId = lastEntry.attr("id") ? lastEntry.attr("id").match(/\d+/) : null;
                let index = lastId ? parseInt(lastId[0]) + 1 : 1;

                let newRow = `
                            <div id="entry-client-edit${index}" class="entry-client-edit grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12 mb-4" style="margin-left: 1rem;">
                                <div class="xl:col-span-2">
                                    <div>
                                        <input value="{{   old('client_guid') }}" id="client_guid${index}" type="hidden" name="client_guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Code">
                                        <input value="{{   old('client_code_edit') }}" id="client_code_edit${index}" type="text" name="client_code_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Code">
                                    </div>
                                </div>
                                <div class="xl:col-span-3">
                                    <div>
                                        <input value="{{   old('client_name_edit') }}" id="client_name_edit${index}" type="text" name="client_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Name">
                                    </div>
                                </div>
                                <div class="xl:col-span-3">
                                    <div>
                                        <input value="{{ old('client_email_edit') }}" id="client_email_edit${index}" type="text" name="client_email_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Email">
                                    </div>
                                </div>
                                <div class="xl:col-span-3">
                                    <div>
                                        <input value="{{ old('client_phone_edit') }}" id="client_phone_edit${index}" type="text" name="client_phone_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                                    </div>
                                </div>
                                <div class="xl:col-span-1 flex items-center justify-start">
                                    <div>
                                        <button class="btn-delete-row-edit" data-index="${index}"><i data-lucide="trash2" class="ml-2 transition-all duration-200 size-5 ease-linear text-orange-500 hover:text-orange-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                                    </div>
                                </div>
                            </div>`;

                $('#container-client-edit').append(newRow);
                lucide.createIcons();
            }

            function initialDataTable(isFilter) {

                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: false,
                    paging: true,
                    length: false,
                    order: [],
                    autoWidth: false,
                    ajax: {
                        "url": "{{ route('company.get.data') }}",
                        "type": "GET",
                        "data": {}
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false,
                            className: "text-center"
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {

                                let html = '';
                                html += '<div class="flex items-center gap-2">'
                                if (data['url_image'] != null) {
                                     html += '<div class="w-10 h-10 rounded-full ring-1 ring-offset-2 ring-slate-200 dark:ring-offset-zink-700 dark:ring-zink-500 overflow-hidden">'
                                     html += '<img src="' + data['url_image'] + '" alt="" class="object-cover w-full h-full rounded-full "></div>'
                                } else {
                                    let inisial = data['company_name'].substring(0, 2).toUpperCase();
                                    html += '<div class="flex items-center justify-center rounded-full size-10 bg-custom-100 text-custom-500 ring-1 ring-offset-2 ring-custom-200 dark:ring-offset-zink-700 dark:ring-custom-900 dark:bg-custom-950">' + inisial + '</div>'
                                }

                                html += '<div class="grow">'
                                html += '<h6 class="mb-1">' + data['company_name'] + '</h6>'
                                html += '<p class="text-slate-500 dark:text-zink-200">' + data['address'] + '</p>'
                                html += '</div>'

                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                let html = `<table class="w-full display  hover group" style="border-spacing: 0 10px; border-collapse: separate;">
                                                <tbody>`;

                                if (row.client && row.client.length > 0) {
                                    row.client.forEach(detail => {
                                        let phone = null;

                                        if (detail.phone_number != null) {
                                            if (detail.phone_number.startsWith('0')) {
                                                phone = '+62 ' + detail.phone_number.substr(1, 4) + '-' + detail.phone_number.substr(5, 4) + '-' + detail.phone_number.substr(9);
                                            } else if (detail.phone_number.startsWith('8')) {
                                                phone = '+62 ' + detail.phone_number.substr(0, 4) + '-' + detail.phone_number.substr(5, 4) + '-' + detail.phone_number.substr(9);
                                            } else if (detail.phone_number.startsWith('62')) {
                                                phone = '+62 ' + detail.phone_number.substr(2, 4) + '-' + detail.phone_number.substr(5, 4) + '-' + detail.phone_number.substr(9);
                                            } else {
                                                phone = detail.phone_number;
                                            }
                                        }

                                        html += `<tr style="padding-bottom:3rem;">
                                                    <td style="width:45%"><span><i data-lucide="dot" class="inline-block size-3"></i></span>${detail.client_name} ${detail.email != null ? ' - ' : ''} <b>${detail.email ?? ''}</b></td>
                                                    <td style="width:25%">${phone != null ? phone :  '-'}</td></tr>`;
                                    });
                                } else {
                                    html += `<tr>
                                                <td style="width:45%">
                                                    -
                                                </td>
                                                <td style="width:25%">
                                                    -
                                                </td>
                                            </tr>`;
                                }

                                html += `   </tbody>
                                        </table>`;
                                return html;
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['marketing-client']['is_read'] == true) {
                                    html += '<a href="' + window.location.href + '?view=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-500 text-white hover:text-white hover:bg-purple-600 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }

                                if (access['marketing-client']['is_update'] == true) {
                                    html += '<a href="' + window.location.href + '?edit=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-yellow-500 text-white hover:text-white hover:bg-yellow-600 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="inline-block size-3"></i> </a>';
                                }

                                if (access['marketing-client']['is_delete'] == true) {
                                    html += '<a href="' + window.location.href + '?delete=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-red-500 text-white hover:text-white hover:bg-red-600 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
                                }

                                html += '</div>'

                                return html;
                            },
                            orderable: false,
                            searchable: false
                        },
                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f <"#filterBtnWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper"> B>>t<"flex justify-between items-center"ip>>',
                    buttons: access['marketing-client']['is_create'] ? [
                    {
                        text: '<span class="align-middle">Excel</span><i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i>',
                        className: "mr-2 btn-excel text-slate-500 dropdown-toggle btn bg-slate-200 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-200 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-custom-100 dark:ring-custom-400/20",
                        action: function(e, dt, node, config) {
                            listExcel();
                        }
                    },
                    {
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        },
                        init: function(dt, node, config) {
                            $(node).attr('data-drawer-target', 'drawer-add');
                        }
                    }] : [],
                    initComplete: function() {
                        $('.dataTables_filter label').contents().filter(function() {
                            return this.nodeType === 3;
                        }).remove();
                        $('.dataTables_filter input')
                            .wrap('<div class="relative xl:w-3/6"></div>')
                            .attr('placeholder', 'Search for ...')
                            .addClass('pl-12 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500')
                            .before(`
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.3-4.3"></path>
                                    </svg>
                                </div>
                            `);

                        let wrapper = $('<div id="warpper-scrollbar" class="overflow-x-auto"></div>');
                        $('.table-data').wrap(wrapper);

                        function updateOverflow() {
                            if (window.innerWidth >= 1024) {
                                $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                            } else if (window.innerWidth >= 640) {
                                $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                            }
                        }

                        updateOverflow();

                        $('#excelWrapper').addClass('relative dropdown')
                        $(".btn-excel").appendTo("#excelWrapper");
                    },
                    displayLength: 20,
                    lengthChange: false
                });

                $('.dataTables_filter input').css({
                    'display': 'flex',
                    'align-items': 'center',
                    'margin-left': '0rem',
                    'margin-right': '0rem',
                    'margin-bottom': '1rem',
                    'padding-left': '2.5rem',
                    'padding-right': '2.5rem',
                });
            }

            function listExcel() {
                setTimeout(() => {
                    let dropdown = $('#element-excel');
                    dropdown.appendTo('#excelWrapper');

                    if(isOpen){
                        dropdown.removeClass('block').addClass('hidden')
                        isOpen = false;
                    }
                    else{
                        dropdown.removeClass('hidden').addClass('block');
                        isOpen = true;
                    }

                }, 100);
            }

            function openDrawerAdd() {
                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add', true, 0);
            }

            function viewData(guid) {
                $.ajax({
                    url: '/company-list/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        console.log(response.data);
                        $('#code_view').text(response.data.code);
                        $('#company_name_view').text(response.data.company_name);
                        $('#institute_view').text(response.data.institute);
                        $('#email_view').text(response.data.email != null ? response.data.email : '-');
                        $('#phone_view').text(response.data.phone_number != null ? response.data.phone_number : '-');
                        $('#address_view').text(response.data.address);

                        if (response.data.url_image) {
                            $('#image_view').removeClass('hidden');
                            $('#image_view').attr('src', response.data.url_image);
                        } else {
                            $('#image_view').addClass('hidden');
                            $('#label_image').text('-');
                        }

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('viewModal', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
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
        });
    </script>
    @endpush
</x-app-layout>