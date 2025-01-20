<style>
    .form-input {
        padding-left: 25px;
    }

    #drawerEnd-office {
        width: 100%;
    }

    .leaflet-map {
        height: 400px;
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

<!-- CONTENT START-->
<div class="overflow-x-auto">
    <table id="basic_tables" class="display stripe group">
        <thead>
            <tr>
                <th>NO</th>
                <th>NAME</th>
                <th>ADDRESS</th>
                <th>PHONE</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div id="drawerEnd-office" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Edit Office</h4>
        <button id="btn-close-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
    </div>
    <div class="h-full p-4 overflow-y-auto">
        <div class="card-body">
            <form id="formEdit2" action="{{ route('masterdata.office.edit.data') }}" method="POST" enctype="multipart/form-data">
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
                    <div class="xl:col-span-12">
                        <input type="hidden" id="latitude_edit" name="latitude_edit" />
                        <input type="hidden" id="longitude_edit" name="longitude_edit" />
                        <div id="leaflet-map-marker-edit" class="leaflet-map"></div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <a href="{{ route('masterdata.view.data') }}" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button type="submit" class="py-2.5 px-5 text-sm font-medium text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="drawer-add-office" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
    <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
        <h4>Add Office</h4>
        <button id="btn-close-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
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
                                                <img data-dz-thumbnail class="block w-full h-full rounded-md" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAIAAAACACAYAAADDPmHLAAAABHNCSVQICAgIfAhkiAAAAAlwSFlzAAADsQAAA7EB9YPtSQAAABl0RVh0U29mdHdhcmUAd3d3Lmlua3NjYXBlLm9yZ5vuPBoAAAfdSURBVHic7Z1PbBVFHMe/80or/UPUiNg2NaFo0gCJQeBogMSLF6Xg3RgTTRM0aALGhKsXwAMHE40nOXgxMVj05AkPykFIvDSEaKGmoa0NkYDl9bXP3fHQPmh3Z3d2Z34zu+/t73th57fznZ3ufNi3019/eQIONDUlex4MLI8LIcYhsV8KjAig/1EHsbl/pKmOW3rU/YWBR32dX1bq+PT+XTRqIhzt7vl7Z1fP99v75amvhofrKcMUrrSf0UhXZ+vHpRTnBbAr9WIdBsFr89NYkBKo1YCuGlDrwmB3T/PVJ3rf/WZ0x8WUYQpVjWogKWXt178a56QU30Gx+AAgExuxphOPur808MTPLTRXgTAAwhAIQiAMsNBc7f62vvT1m9OLF1KGKVRkAFydXTkLyNOtto8FNfE4gyAI1xY/AkEzDHCp8e/JY9PzX6QMU5hIALg6Uz8OGZ4CkOnGdSQEYZAIQRiGmGzUJ96Ynv88ZZhCZA3A1JTsCQXOrbXkpn8ih5vUaRA8WvgUCH5s1E+U7UlgDcC9geVxAC88vjkVhSAMM0FQtieBNQBC4ljruNIQBEFmCMr0JLB/BxA4sLFZWQjCMBcEk436RBkgoHgJHIoGKglBa+HbDAJrACQwkBDffNTpEIRBW0JAsg3U3+gKQBCEbQkB3W8CtfHOhuDxIrcXBPYA5FrQDoZg0yK3DwQ0TwCGQLHI7QEB2UdA5SEIVYtcfgjoAACqDUF0wdsEAoptYGKgUhBsWMB2gsDNNrCCEEQXsF0gcLcNrBoEigVsBwhI3wGqDEGfqLUlBLQvgaguBM929yQuYJkhIAcAqCYEu7c9lbqAVBBcXlmeoPwbQ/pdQFK8wyE48tywdgEpIAiCAJcbSyffnll8J2GqueQpGRQPdBoERwZHMLK1zwsEzTDAT8v1L9+bm+tLmGpmeUwGxQOdBMEWUcOHu/dlWkAKCOb+a3bffSg+S5hmZnlOBpl42geCI0PP463RMW8QzATNowlTzKwttgMAWLsJInaY1MXAs36U9zqRTj487+95GUIAF2/dVLhodbu5Mmg7Bg0AAEOw3qgJgQ/27MdLT+/AhRu/Y7bxUOGkUW8oa/csx7AGIOnGVRkCADg8NIJXBodxZeEOrizewY0H97HYXEE9DBWj5Ndg1xaceXI7TliOY10c+vPtuowNlKG4MhbP5RFm1+mwglQIYN/QVqs1dLML4BdDTX9p4NHPzUTucgEMgaY/EQSWcpsLYAg0/YuHwH0ugCHQ9C8WAicAAAyBLwhs5SwZFDvHEGj6FwOB02RQ7BxDoOnvHwLnyaDYOYZA098vBF6SQbFzDIGmvz8IvFUGxc4xBJr+fiDwWhkUO8cQaPq7h4B2F8AQWHlMILAV/S6AIbDy+IagsGSQiYchoIeg0GSQiYchIP0EKD4ZZOJhCOggKEUyyMTDENBAUJpkkImHIbBXqZJBJh6GwE4ETwDJEHjyUL78tUT0EcAQ+PJQQ0CYDGIIfHkoISBOBjEEvjxUEDhIBjEEvjwUEDhKBjEEPj02cpgMYgh8ekzlOBnEEPj0mMhDMoghcOqxlKdkEEPg1GMhj8kghsCpx1Cek0EMAbXHVgUkgxgCao+NCqoMYgioPaYqsDKIIaD2mKjgyiCGgNqTVyWoDGIIqD15VJLKIIbA1GOrElUGMQSmHhuVrDKIITD1mKqElUEMganHRCWtDGIIcs3NQiWuDGIIcs3NUCWvDGIIcs3NQH6+MoYhcAaBrfx9ZQxDUEoI/H5lDENQOgjcfnGkKs4QlAoC0mSQoqmOMwSlgYA8GaRoquMMQSkgcJIMUjTVcYbAGgJbOUsGKZpaD0PgHwKnySBFU+thCPxC4DwZpGhqPQyBPwi8JIMUTa2HIchxHQt5SwYpmloPQ+AeAq/JIEVT62EI3ELgPRlk4mEIaB/7G1VIMsjEwxC4gaCwZJCJhyGgh8BLYQhDkBwoGgJvhSEMQXKgSAi8FoYwBMmBoiCg3QYyBFoPNQS2ot8GMgRaT5kgcLMNZAi0nrJA4G4byBBoPSQQWMrt3wQyBFpP0RC4TQZFAgxBhv6mHkORfGGENsIQaD1FQUC0C2AIKDwm98xWhLsAhoDC4xsC4l0AQ0Dh8QmBg2QQQ0Dh8QWBo2QQQ0Dh8QGBw2QQQ0DhcQ2B42QQQ0DhSbtntvKQDGIIKDyuIPCUDGIIKDwuIPCYDGIIKDyET38A3pNBDAGFhxKCApJBDAGFhwoC95VBkQBDQOehgMBPZVAkwBDQemzkrzIoEmAIaD2m8lsZFAkwBLQeE/mvDFJ6GAIqT14VUxmk9DAEVJ48IgBALAFgCAqBQD5IsWUSwS5Azm1oqA4j/ZMDDEE+j4CYU/XNI4qPgGt5fyCGgOY6EvgtpXsmUTwBJtfnszGoOkRClwQPQ6D1hLic0jWTrAEYXhq4BCH+BBgCzxDcema5t3gADh4UTUB83GozBKoGOQRSSvnR3r1iNWXYTCLZBr4+1ncJwPlWmyFQNUghOHt4V7/1/36A8DeB18f6PwFwrtVmCFQNawgkgLOHdvaeSRkmlwTVQC39cPPhOIDzkPLF2AWE8jB9QjFP3Kn3aK4jUs5l8KTdRLVHGHjwRw3y9KHR/skUa26RAwAA167J7vmBpaOAGAdwQECMAHIgekWGINWzBMhZQFyXwOS2f3on1963aPU/SCR3QJ8FDxUAAAAASUVORK5CYII=" alt="Dropzone-Image">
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
                    <div class="xl:col-span-12">
                        <input type="hidden" id="latitude" name="latitude" />
                        <input type="hidden" id="longitude" name="longitude" />
                        <div id="leaflet-map-marker" class="leaflet-map"></div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <a href="{{ route('masterdata.view.data') }}" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Cancel
                    </a>

                    <button type="submit" class="py-2.5 px-5 text-sm font-medium text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CONTENT END -->

<script src="{{ asset('./assets/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('./assets/libs/dropzone/dropzone-min.js') }}"></script>
<script src="{{ asset('./assets/libs/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('./assets/js/pages/leaflet-us-states.js') }}"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<!-- Sweet Alerts js -->
<script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>

<script>
    $(document).ready(function() {
        var access = <?php echo json_encode(session('permission_access')); ?>;
        var markermap2 = L.map('leaflet-map-marker-edit').setView([-6.200000, 106.816666], 10);

        $('#basic_tables').DataTable({
            destroy: true,
            processing: true,
            serverside: true,
            paging: true,
            length: false,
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
                    data: 'office_name'
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return data['address'] + '<br><b>' + data['city'] + ', ' + data['district'] + '</b>'
                    }
                },
                {
                    data: 'phone',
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
                    data: 'status',
                    render: function(data, type, row) {
                        if (data == "active") {
                            return '<span class="px-2.5 py-0.5 inline-block text-xs font-medium rounded border bg-green-100 border-transparent text-green-500 dark:bg-green-500/20 dark:border-transparent">Active</span>'
                        } else {
                            return '<span class="px-2.5 py-0.5 inline-block text-xs font-medium rounded border bg-red-100 border-transparent text-red-500 dark:bg-red-500/20 dark:border-transparent">Deleted</span>';
                        }
                    }
                },
                {
                    data: null,
                    render: function(data, type, full, meta) {
                        var actionsHtml = '';

                        actionsHtml += '<div class="flex gap-2">'
                        if (access['masterdata']['is_update'] == true) {
                            actionsHtml += '<button data-drawer-target="drawerEnd-office" data-guid="' + data['guid'] + '"type="button" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 text-slate-500 hover:text-white hover:bg-green-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-300"><i data-lucide="pencil" class="size-4"></i></button>';
                        }

                        if (access['masterdata']['is_delete'] == true)
                            actionsHtml += '<a href="#!" data-guid="' + data['guid'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-white hover:bg-red-500 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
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
                    .before(`
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-600">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            `);
            },
            buttons: access['masterdata']['is_create'] 
                        ? [
                            {
                                text: '<i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span>',
                                className: "text-white transition-all duration-200 ease-linear btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                                action: function() {
                                    openDrawerAdd();
                                }
                            }
                        ]
                        : [],
            displayLength: 10,
            lengthChange: false
        });

        $("#basic_tables").on('click', '.edit-btn', function() {
            const drawer = document.getElementById("drawerEnd-office");
            const guid = $(this).data('guid');

            $.ajax({
                url: 'masterdata/office/edit/' + guid,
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
                    $('#socmed3_edit').val(response.data.socmed);
                    $('#hiddenImageEdit').val(response.data.url_image);
                    $('#latitude_edit').val(response.data.latitude);
                    $('#longitude_edit').val(response.data.longitude);

                    //MAPS
                    markermap2.setView([response.data.latitude, response.data.longitude], 10);

                    drawer.classList.remove('hidden');
                },
                error: function(xhr) {
                    console.error("Error fetching data", xhr);
                    alert('Failed to fetch data. Please try again.');
                }
            });
        });

        //LISTENER SUBMIT FORM ADD AND EDIT
        $('#formAdd1').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('backDropDiv2').classList.remove('hidden');
            document.getElementById('spinner2').classList.remove('hidden');

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        $('#formEdit2').on('submit', function(e) {
            e.preventDefault();

            document.getElementById('backDropDiv2').classList.remove('hidden');
            document.getElementById('spinner2').classList.remove('hidden');

            setTimeout(function() {
                e.target.submit();
            }, 500);
        });

        //LISTENER CLOSE DRAWER
        $('#drawer-add-office').on('click', '#btn-close-add', function(e) {
            e.preventDefault();

            window.location.href = "{{ route('masterdata.view.data')}}";
        });

        $('#drawerEnd-office').on('click', '#btn-close-edit', function(e) {
            e.preventDefault();

            window.location.href = "{{ route('masterdata.view.data')}}";
        });

        //LISTENER DELETE OFFICE
        $("#basic_tables").on("click", ".delete-data", function() {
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
                showCloseButton: true
            }).then(function(result) {
                if (result.value) {
                    document.getElementById('backDropDiv').classList.remove('hidden');
                    document.getElementById('spinner').classList.remove('hidden');
                    fetch("masterdata/office/" + guid, {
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
                            document.getElementById('backDropDiv').classList.add('hidden');
                            document.getElementById('spinner').classList.add('hidden');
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
                } else {
                    Swal.fire({
                        title: 'Cancelled',
                        text: 'Your imaginary file is safe :)',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                        },
                        buttonsStyling: true
                    })
                }
            });
        });

        //MAPS
        var markermap = L.map('leaflet-map-marker').setView([-6.200000, 106.816666], 10);

        L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoidGhlbWVzYnJhbmQiLCJhIjoiY2xmbmc3bTV4MGw1ejNzbnJqOWpubzhnciJ9.DNkdZVKLnQ6I9NOz7EED-w', {
            maxZoom: 19,
            attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
                '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
                'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
            id: 'mapbox/streets-v11',
            tileSize: 512,
            zoomOffset: -1
        }).addTo(markermap);

        var mapPinIcon = L.icon({
            iconUrl: 'assets/images/map-pin.png',
        });

        var marker = L.marker([-6.200000, 106.816666], {
            icon: mapPinIcon
        }).addTo(markermap);

        L.circle([-6.200000, 106.816666], {
            color: '#0ab39c',
            fillColor: '#0ab39c',
            fillOpacity: 0.5,
            radius: 500
        }).addTo(markermap);

        L.polygon([
            [51.509, -0.08],
            [51.503, -0.06],
            [51.51, -0.047]
        ], {
            color: '#405189',
            fillColor: '#405189',
        }).addTo(markermap);

        markermap.on('click', function(e) {
            var clickedLatLng = e.latlng;
            marker.setLatLng(clickedLatLng);

            updateAddress(clickedLatLng.lat, clickedLatLng.lng, "add");
        });

        L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoidGhlbWVzYnJhbmQiLCJhIjoiY2xmbmc3bTV4MGw1ejNzbnJqOWpubzhnciJ9.DNkdZVKLnQ6I9NOz7EED-w', {
            maxZoom: 19,
            attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
                '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
                'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
            id: 'mapbox/streets-v11',
            tileSize: 512,
            zoomOffset: -1
        }).addTo(markermap2);

        var mapPinIcon2 = L.icon({
            iconUrl: 'assets/images/map-pin.png',
        });

        var marker2 = L.marker([-6.200000, 106.816666], {
            icon: mapPinIcon2
        }).addTo(markermap2);

        L.circle([-6.200000, 106.816666], {
            color: '#0ab39c',
            fillColor: '#0ab39c',
            fillOpacity: 0.5,
            radius: 500
        }).addTo(markermap2);

        L.polygon([
            [51.509, -0.08],
            [51.503, -0.06],
            [51.51, -0.047]
        ], {
            color: '#405189',
            fillColor: '#405189',
        }).addTo(markermap2);

        markermap2.on('click', function(e) {
            var clickedLatLng = e.latlng;
            marker2.setLatLng(clickedLatLng);

            updateAddress(clickedLatLng.lat, clickedLatLng.lng, "edit");
        });

        //FUNCTION
        function openDrawerAdd() {
            const drawer = document.getElementById('drawer-add-office');
            drawer.classList.remove('hidden');
        }

        function updateAddress(lat, lng, tipe) {
            $('#latitude').val(lat);
            $('#longitude').val(lng);

            var url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (tipe == "add") {
                        $('#city').val(data.address.city || data.address.city_district || "");
                        $('#village').val(data.address.village || "");
                        $('#country').val(data.address.country || "");
                        $('#province').val(data.address.state || "");
                        $('#address').val(data.display_name || "");
                        $('#district').val(data.address.neighbourhood || "");
                    } else if (tipe == "edit") {
                        $('#city_edit').val(data.address.city || data.address.city_district || "");
                        $('#village_edit').val(data.address.village || "");
                        $('#country_edit').val(data.address.country || "");
                        $('#province_edit').val(data.address.state || "");
                        $('#address_edit').val(data.display_name || "");
                        $('#district_edit').val(data.address.neighbourhood || "");
                    }
                })
                .catch(error => console.error('Error fetching address:', error));

        }

        Dropzone.autoDiscover = false; // Disable auto discovery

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