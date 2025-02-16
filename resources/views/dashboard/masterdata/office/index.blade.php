<x-app-layout>
    @section('title', 'Master Data')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }
        .choices__list {
            padding-left: 0px;
        }

        #drawerEnd-office {
            width: 100%;
        }

        #drawer-add-office {
            width: 100%;
        }

        @media (min-width: 768px) {
            #drawerEnd-office {
                width: 60%;
            }

            #drawer-add-office {
                width: 60%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd-office {
                width: 60%;
            }

            #drawer-add-office {
                width: 60%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div>
            <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                <li class="group active" id="office-tab">
                    <a href="/masterdata/office" data-tab-toggle data-target="office" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="building" class="inline-block mr-1 size-4"></i> <span class="align-middle">Office</span></a>
                </li>
                <li class="group" id="department-tab">
                    <a href="/masterdata/department" data-tab-toggle data-target="department" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="bar-chart4" class="inline-block mr-1 size-4"></i> <span class="align-middle">Department</span></a>
                </li>
                <li class="group" id="division-tab">
                    <a href="/masterdata/division" data-tab-toggle data-target="division" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="bar-chart-horizontal" class="inline-block mr-1 size-4"></i> <span class="align-middle">Division</span></a>
                </li>
                <li class="group" id="position-tab">
                    <a href="/masterdata/position" data-tab-toggle data-target="position" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="bar-chart4" class="inline-block mr-1 size-4"></i> <span class="align-middle">Position</span></a>
                </li>
            </ul>

            <div class="mt-5 tab-content">
                <div class="block tab-pane" id="office">
                    <div class="card lg:w-1/2">
                        <div class="card-body">
                            <table id="basic_tables" class="display hover group">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">NO</th>
                                        <th style="width: 32%;">NAME</th>
                                        <th style="width: 32%;">ADDRESS</th>
                                        <th style="width: 21%;">PHONE</th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-zink-500"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="drawerEnd-office" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
                        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                            <h4>Edit Office</h4>
                            <button data-drawer-close="drawerEnd-office"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                        </div>
                        <div class="h-full p-4 overflow-y-auto">
                            <div class="card-body">
                                <form id="formEdit1" action="{{ route('masterdata.office.edit.data') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="office_name_edit" class="inline-block mb-2 text-base font-medium">Office Name <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('office_name_edit') }}" id="office_name_edit" type="text" name="office_name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Office name">
                                                <input id="hiddenImageEdit" type="hidden" name="url_image_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                                <input id="guid_edit" type="hidden" name="guid_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="address_edit" class="inline-block mb-2 text-base font-medium">Address <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('address_edit') }}" name="address_edit" id="address_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Address">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <label for="city_edit" class="inline-block mb-2 text-base font-medium">City <span class="text-red-400 ">*</span></label>
                                            <input type="text" name="city_edit" value="{{ old('city_edit') }}" id="city_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="City">
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="district_edit" class="inline-block mb-2 text-base font-medium">District <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('district_edit') }}" name="district_edit" id="district_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="District">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="village_edit" class="inline-block mb-2 text-base font-medium">Village <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('village_edit') }}" name="village_edit" id="village_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Village">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="province_edit" class="inline-block mb-2 text-base font-medium">Province <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('province_edit') }}" name="province_edit" id="province_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Province">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="country_edit" class="inline-block mb-2 text-base font-medium">Country <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('country_edit') }}" name="country_edit" id="country_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Country">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="latitude_edit" class="inline-block mb-2 text-base font-medium">Latitude<span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('latitude_edit') }}" name="latitude_edit" id="latitude_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Latitude">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="longitude_edit" class="inline-block mb-2 text-base font-medium">Longitude<span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('longitude_edit') }}" name="longitude_edit" id="longitude_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Longitude">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="phone_edit" class="inline-block mb-2 text-base font-medium">Phone <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('phone_edit') }}" name="phone_edit" id="phone_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="website_edit" class="inline-block mb-2 text-base font-medium">Website</label>
                                                <input type="text" value="{{ old('website_edit') }}" name="website_edit" id="website_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Website">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="socmed1_edit" class="inline-block mb-2 text-base font-medium">Socmed 1</label>
                                                <input type="text" value="{{ old('socmed1_edit') }}" name="socmed1_edit" id="socmed1_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Socmed 1">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 ">
                                            <div>
                                                <label for="socmed2_edit" class="inline-block mb-2 text-base font-medium">Socmed 2</label>
                                                <input type="text" value="{{ old('socmed2_edit') }}" name="socmed2_edit" id="socmed2_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Socmed 2">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="socmed3_edit" class="inline-block mb-2 text-base font-medium">Socmed 3</label>
                                                <input type="text" value="{{ old('socmed3_edit') }}" name="socmed3_edit" id="socmed3_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Socmed 3">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <label for="image" class="inline-block mb-2 text-base font-medium">Image</label>
                                            <div class="flex items-center justify-center border rounded-md cursor-pointer bg-slate-100 dropzone2 border-slate-200 dark:bg-zink-600 dark:border-zink-500">
                                                <div class="fallback">
                                                    <input id="image_dropzone_edit" name="image_dropzon_edit" type="file" multiple="multiple" accept="image/*">
                                                </div>
                                                <div class="w-full py-5 text-lg text-center dz-message needsclick">
                                                    <div class="mb-3">
                                                        <i data-lucide="upload-cloud" class="block mx-auto size-12 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                    </div>

                                                    <h5 class="mb-0 font-normal text-slate-500 text-15">Drag and drop your files or <a href="#!">browse</a> your files</h5>
                                                </div>
                                            </div>
                                            <ul class="mb-0" id="dropzone-preview2">
                                                <li class="mt-2" id="dropzone-preview-list2">
                                                    <div class="border rounded border-slate-200 dark:border-zink-500">
                                                        <div class="p-2 text-center">
                                                            <div>
                                                                <div class="p-2 mx-auto rounded-md size-14 bg-slate-100 dark:bg-zink-600">
                                                                    <img data-dz-thumbnail class="block w-full h-full rounded-md" src="data:image/png;base64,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" alt="Dropzone-Image">
                                                                </div>
                                                            </div>
                                                            <div class="pt-3">
                                                                <h5 class="mb-1 text-15" data-dz-name>&nbsp;</h5>
                                                                <p class="mb-0 text-slate-500 dark:text-zink-200" data-dz-size></p>
                                                                <strong class="error text-danger" data-dz-errormessage></strong>
                                                            </div>
                                                            <div class="mt-2">
                                                                <button data-dz-remove class="px-2 py-1.5 text-xs text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20">Delete</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="close-drawer" data-drawer-close="drawerEnd-office" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                                        <button id="buttonEdit1" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                            <div id="loadingUpdate1" class="hidden">
                                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                            Submit
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div id="drawer-add-office" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
                        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                            <h4>Add Office</h4>
                            <button data-drawer-close="drawer-add-office"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
                        </div>
                        <div class="h-full p-4 overflow-y-auto">
                            <div class="card-body">
                                <form id="formAdd1" action="{{ route('masterdata.office.add.data') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-2 mb-9">
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="office_name" class="inline-block mb-2 text-base font-medium">Office Name <span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('office_name') }}" id="office_name" type="text" name="office_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Office name">
                                                <input id="hiddenImage" type="hidden" name="url_image" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="address" class="inline-block mb-2 text-base font-medium">Address <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('address') }}" name="address" id="address" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Address">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <label for="city" class="inline-block mb-2 text-base font-medium">City <span class="text-red-400 ">*</span></label>
                                            <input type="text" name="city" value="{{ old('city') }}" id="city" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="City">
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="district" class="inline-block mb-2 text-base font-medium">District <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('district') }}" name="district" id="district" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="District">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="village" class="inline-block mb-2 text-base font-medium">Village <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('village') }}" name="village" id="village" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Village">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="province" class="inline-block mb-2 text-base font-medium">Province <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('province') }}" name="province" id="province" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Province">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="country" class="inline-block mb-2 text-base font-medium">Country <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('country') }}" name="country" id="country" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Country">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="latitude" class="inline-block mb-2 text-base font-medium">Latitude<span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('latitude') }}" name="latitude" id="latitude" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Latitude">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="longitude" class="inline-block mb-2 text-base font-medium">Longitude<span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('longitude') }}" name="longitude" id="longitude" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Longitude">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="phone" class="inline-block mb-2 text-base font-medium">Phone <span class="text-red-400 ">*</span></label>
                                                <input type="text" value="{{ old('phone') }}" name="phone" id="phone" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Phone">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="website" class="inline-block mb-2 text-base font-medium">Website</label>
                                                <input type="text" value="{{ old('website') }}" name="website" id="website" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Website">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="socmed1" class="inline-block mb-2 text-base font-medium">Socmed 1</label>
                                                <input type="text" value="{{ old('socmed1') }}" name="socmed1" id="socmed1" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Socmed 1">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 ">
                                            <div>
                                                <label for="socmed2" class="inline-block mb-2 text-base font-medium">Socmed 2</label>
                                                <input type="text" value="{{ old('socmed2') }}" name="socmed2" id="socmed2" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Socmed 2">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4">
                                            <div>
                                                <label for="socmed3" class="inline-block mb-2 text-base font-medium">Socmed 3</label>
                                                <input type="text" value="{{ old('socmed3') }}" name="socmed3" id="socmed3" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Socmed 3">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12">
                                            <label for="image" class="inline-block mb-2 text-base font-medium">Image</label>
                                            <div class="flex items-center justify-center border rounded-md cursor-pointer bg-slate-100 dropzone border-slate-200 dark:bg-zink-600 dark:border-zink-500">
                                                <div class="fallback">
                                                    <input id="image_dropzone" name="image_dropzon" type="file" multiple="multiple" accept="image/*">
                                                </div>
                                                <div class="w-full py-5 text-lg text-center dz-message needsclick">
                                                    <div class="mb-3">
                                                        <i data-lucide="upload-cloud" class="block mx-auto size-12 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                    </div>

                                                    <h5 class="mb-0 font-normal text-slate-500 text-15">Drag and drop your files or <a href="#!">browse</a> your files</h5>
                                                </div>
                                            </div>
                                            <ul class="mb-0" id="dropzone-preview">
                                                <li class="mt-2" id="dropzone-preview-list">
                                                    <div class="border rounded border-slate-200 dark:border-zink-500">
                                                        <div class="flex p-2">
                                                            <div class="shrink-0 me-3">
                                                                <div class="p-2 rounded-md size-14 bg-slate-100 dark:bg-zink-600">
                                                                    <img data-dz-thumbnail class="block w-full h-full rounded-md" src="data:image/png;base64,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" alt="Dropzone-Image">
                                                                </div>
                                                            </div>
                                                            <div class="grow">
                                                                <div class="pt-1">
                                                                    <h5 class="mb-1 text-15" data-dz-name>&nbsp;</h5>
                                                                    <p class="mb-0 text-slate-500 dark:text-zink-200" data-dz-size></p>
                                                                    <strong class="error text-danger" data-dz-errormessage></strong>
                                                                </div>
                                                            </div>
                                                            <div class="shrink-0 ms-3">
                                                                <button data-dz-remove class="px-2 py-1.5 text-xs text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20">Delete</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="close-drawer" data-drawer-close="drawer-add-office" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>

                                        <button id="buttonAdd1" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                            <div id="loadingAdd1" class="hidden">
                                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                            Submit
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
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
                                    <th class="py-2 font-semibold ps-0" scope="row">Office Name</th>
                                    <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="office_name_view"></label></td>
                                </tr>
                                <tr>
                                    <th class="py-2 font-semibold ps-0" scope="row">Address</th>
                                    <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="address_view"></label></td>
                                </tr>
                                <tr>
                                    <th class="py-2 font-semibold ps-0" scope="row">Phone</th>
                                    <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="phone_view"></label></td>
                                </tr>
                                <tr>
                                    <th class="py-2 font-semibold ps-0" scope="row">Website</th>
                                    <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="website_view"></label></td>
                                </tr>
                                <tr>
                                    <th class="py-2 font-semibold ps-0" scope="row">Socmed 1</th>
                                    <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="socmed1_view"></label></td>
                                </tr>
                                <tr>
                                    <th class="py-2 font-semibold ps-0" scope="row">Socmed 2</th>
                                    <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="socmed2_view"></label></td>
                                </tr>
                                <tr>
                                    <th class="py-2 font-semibold ps-0" scope="row">Socmed 3</th>
                                    <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="socmed3_view"></label></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- MODAL VIEW -->
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <script src="{{ asset('./assets/libs/dropzone/dropzone-min.js') }}"></script>
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);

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
                    url: 'masterdata/office/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#office_name_edit').val(response.data.office_name);
                        $('#guid_edit').val(response.data.guid);
                        $('#address_edit').val(response.data.address);
                        $('#city_edit').val(response.data.city);
                        $('#district_edit').val(response.data.district);
                        $('#village_edit').val(response.data.village);
                        $('#province_edit').val(response.data.province)
                        $('#country_edit').val(response.data.country);
                        $('#phone_edit').val(response.data.phone);
                        $('#website_edit').val(response.data.website);
                        $('#socmed1_edit').val(response.data.socmed1);
                        $('#socmed2_edit').val(response.data.socmed2);
                        $('#socmed3_edit').val(response.data.socmed3);
                        $('#hiddenImageEdit').val(response.data.url_image);
                        $('#latitude_edit').val(response.data.latitude);
                        $('#longitude_edit').val(response.data.longitude);

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawerEnd-office', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");

                $.ajax({
                    url: 'masterdata/office/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#office_name_edit').val(response.data.office_name);
                        $('#guid_edit').val(response.data.guid);
                        $('#address_edit').val(response.data.address);
                        $('#city_edit').val(response.data.city);
                        $('#district_edit').val(response.data.district);
                        $('#village_edit').val(response.data.village);
                        $('#province_edit').val(response.data.province)
                        $('#country_edit').val(response.data.country);
                        $('#phone_edit').val(response.data.phone);
                        $('#website_edit').val(response.data.website);
                        $('#socmed1_edit').val(response.data.socmed1);
                        $('#socmed2_edit').val(response.data.socmed2);
                        $('#socmed3_edit').val(response.data.socmed3);
                        $('#hiddenImageEdit').val(response.data.url_image);
                        $('#latitude_edit').val(response.data.latitude);
                        $('#longitude_edit').val(response.data.longitude);

                        document.body.classList.add("overflow-hidden");
                        toggleElementState('drawerEnd-office', true, 0);
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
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
                        fetch("/masterdata/office/" + guid, {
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
                                window.location.href = '/masterdata';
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

            //LISTENER SUBMIT FORM ADD AND EDIT
            $('#formAdd1').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingAdd1').classList.remove('hidden');
                $('#buttonAdd1').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEdit1').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate1').classList.remove('hidden');
                $('#buttonEdit1').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            //LISTENER DELETE OFFICE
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
                        fetch("/masterdata/office/" + guid, {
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
                                window.location.href = '/masterdata';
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


            //FUNCTION
            function openDrawerAdd() {
                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add-office', true, 0);
            }

            function initialDataTable(isFilter) {
                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverside: true,
                    paging: true,
                    length: false,
                    order: [],
                    ajax: {
                        "url": "{{ route('masterdata.office.get.data') }}",
                        "type": "GET",
                        "data": {

                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'office_name',
                            orderable: false,
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['address'] + '<br><b>' + data['city'] + ', ' + data['district'] + '</b>'
                            }
                        },
                        {
                            data: 'phone',
                            orderable: false,
                            render: function(data, type, row) {
                                if (data.startsWith('0')) {
                                    return '+62 ' + data.substr(1, 4) + '-' + data.substr(5, 4) + '-' +
                                        data.substr(9);
                                } else if (data.startsWith('8')) {
                                    return '+62 ' + data.substr(0, 4) + '-' + data.substr(5, 4) + '-' +
                                        data.substr(9);
                                } else if (data.startsWith('62')) {
                                    return '+62 ' + data.substr(2, 4) + '-' + data.substr(5, 4) + '-' +
                                        data.substr(9);
                                } else {
                                    return data;
                                }
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, full, meta) {
                                var actionsHtml = '';

                                actionsHtml += '<div class="flex gap-2">'
                                if (access['masterdata']['is_read'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?view=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-purple-500 hover:bg-purple-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i> </a>';
                                }
                                if (access['masterdata']['is_update'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?edit=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-yellow-500 hover:bg-yellow-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="pencil" class="size-4"></i></a>';
                                }

                                if (access['masterdata']['is_delete'] == true) {
                                    actionsHtml += '<a href="' + window.location.href + '?delete=' + data['guid'] + '" target="_blank" data-guid="' + data['guid'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-red-500 hover:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
                                }
                                actionsHtml += '</div>'
                                return actionsHtml;
                            },
                            orderable: false,
                            searchable: false
                        },

                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between p-2"l<"flex justify-start"f><"flex justify-end p-2"B>>t<"flex justify-between items-center p-2"ip>>',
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
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.3-4.3"></path>
                                    </svg>
                                </div>
                            `);
                    },
                    buttons: access['masterdata']['is_create'] ? [{
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        }
                    }] : [],
                    displayLength: 10,
                    lengthChange: false
                });

                $('.dataTables_filter input').css({
                    'padding-left': '2.5rem',
                    'padding-right': '2.5rem',
                    'height': '2.5rem',
                    'line-height': '2.5rem'
                });
            }

            function viewData(guid){
                $.ajax({
                    url: '/masterdata/office/view/' + guid,
                    method: 'GET',
                    success: function(response) {
                        $('#office_name_view').text(response.data.office_name);
                        $('#address_view').text(response.data.address + ', ' + response.data.city + ', ' + response.data.district);
                        $('#phone_view').text(response.data.phone);
                        $('#website_view').text(response.data.website != null ? response.data.website : '-');
                        $('#socmed1_view').text(response.data.socmed1 != null ? response.data.socmed1 : '-');
                        $('#socmed2_view').text(response.data.socmed2 != null ? response.data.socmed2 : '-');
                        $('#socmed3_view').text(response.data.socmed3 != null ? response.data.socmed3 : '-');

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

            Dropzone.autoDiscover = false;

            var dropzonePreviewNode = document.querySelector("#dropzone-preview-list");
            dropzonePreviewNode.id = "";

            if (dropzonePreviewNode) {
                var previewTemplate = dropzonePreviewNode.parentNode.innerHTML;
                dropzonePreviewNode.parentNode.removeChild(dropzonePreviewNode);

                var dropzone = new Dropzone(".dropzone", {
                    url: '/masterdata/office/upload',
                    method: "post",
                    previewTemplate: previewTemplate,
                    previewsContainer: "#dropzone-preview",
                    sending: function(file, xhr, formData) {
                        formData.append('_token', '{{ csrf_token() }}');
                    },
                    success: function(file, response) {
                        $('#hiddenImage').val(response);
                    },
                    removedfile: function(file) {
                        var filePath = file.name;
                        console.log(filePath);

                        fetch("/masterdata/office/imagedelete", {
                                method: "DELETE",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                body: JSON.stringify({
                                    file: "files/office/" + filePath
                                })
                            })
                            .then(response => {
                                if (response.ok) {
                                    file.previewElement.remove();
                                    $('#hiddenImage').val("");
                                }
                            })
                            .catch(error => {
                                console.error("Error deleting file:", error);
                            });
                    }
                });
            }

            var dropzonePreviewNode2 = document.querySelector("#dropzone-preview-list2");
            dropzonePreviewNode2.id = "";

            if (dropzonePreviewNode2) {
                var previewTemplate = dropzonePreviewNode2.parentNode.innerHTML;
                dropzonePreviewNode2.parentNode.removeChild(dropzonePreviewNode2);

                var dropzone = new Dropzone(".dropzone2", {
                    url: '/masterdata/office/upload',
                    method: "post",
                    previewTemplate: previewTemplate,
                    previewsContainer: "#dropzone-preview2",
                    sending: function(file, xhr, formData) {
                        formData.append('_token', '{{ csrf_token() }}');
                    },
                    success: function(file, response) {
                        $('#hiddenImageEdit').val(response);
                    },
                    removedfile: function(file) {
                        var filePath = file.name;
                        console.log(filePath);

                        fetch("/masterdata/office/imagedelete", {
                                method: "DELETE",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                body: JSON.stringify({
                                    file: "files/office/" + filePath
                                })
                            })
                            .then(response => {
                                if (response.ok) {
                                    file.previewElement.remove();
                                    $('#hiddenImageEdit').val("");
                                }
                            })
                            .catch(error => {
                                console.error("Error deleting file:", error);
                            });
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>