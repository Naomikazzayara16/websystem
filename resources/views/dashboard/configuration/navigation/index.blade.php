<x-app-layout>
    @section('title', 'Menu Access')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        .padding-level-1 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .padding-level-2 {
            padding-left: 2rem;
            padding-right: 2%;
        }

        .padding-level-3 {
            padding-left: 3rem;
            padding-right: 3rem;
        }

        .padding-default {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }

        #drawerEnd {
            width: 100%;
        }

        #drawer-add {
            width: 100%;
        }

        table.dataTable thead th {
            height: auto !important;
            padding-top: 0.60rem;
            padding-bottom: 0.60rem;
            white-space: normal;
        }

        @media (min-width: 768px) {
            #drawerEnd {
                width: 45%;
            }

            #drawer-add {
                width: 45%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 45%;
            }

            #drawer-add {
                width: 45%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <table id="basic_tables" class="table-data display display hover group">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAVBAR NAME</th>
                            <th>ICON</th>
                            <th>URL_PATH</th>
                            <th>READ</th>
                            <th>CREATE</th>
                            <th>UPDATE</th>
                            <th>DELETE</th>
                            <th>CUSTOM 1</th>
                            <th>CUSTOM 2</th>
                            <th>CUSTOM 3</th>
                            <th>CUSTOM 4</th>
                            <th>CUSTOM 5</th>
                            <th>ACTION</th>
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

    <div id="drawerEnd" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formEdit" action="{{ route('navbar.edit.data') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Edit Navbar</h5>
                <button type="reset" data-drawer-close="drawerEnd"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>

            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-6">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('id') }}" id="id_edit" type="hidden" name="id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ old('name_edit') }}" id="name_edit" type="text" name="name_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="navbar_text" class="inline-block mb-2 text-base font-medium">Navbar Text <span class="text-red-400 ">*</span></label>
                            <input type="text" name="navbar_text_edit" value="{{ old('navbar_text_edit') }}" id="navbar_text_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Navbar Text">
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="slug" class="inline-block mb-2 text-base font-medium">Slug <span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('slug_edit') }}" name="slug_edit" id="slug_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Slug">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="icon" class="inline-block mb-2 text-base font-medium">Icon<span class="text-red-400">*</span></label>
                                <select value="{{ old('icon_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon_edit" id="choices-navbar-icon-edit">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="level_sidebar" class="inline-block mb-2 text-base font-medium">Level<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="navbar_level_edit" id="choices-navbar-level-edit">
                                    <option value="1" {{ old('navbar_level') == 1? 'selected' : '' }}>1</option>
                                    <option value="2" {{ old('navbar_level') == 2 ? 'selected' : '' }}>2</option>
                                    <option value="3" {{ old('navbar_level') == 3 ? 'selected' : '' }}>3</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="parent_id" class="inline-block mb-2 text-base font-medium">Parent ID (Optional)</label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parent_id_edit" id="parent_id_edit" placeholder="Select Parent ID">
                            </select>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="order_number" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input type="number" value="{{ old('order_number') }}" name="order_number_edit" id="order_number_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Order Number">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="is_label" class="inline-block mb-2 text-base font-medium">Is Label<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_label_edit" id="is_label_edit">
                                    <option value="true" {{ old('is_label') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('is_label') ==  "false" || old('is_label') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="has_page" class="inline-block mb-2 text-base font-medium">Has Page<span class="text-red-400">*</span></label>
                                <input type="hidden" name="has_page_edit" id="has_page_hidden_edit">
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="has_page_edit" id="has_page_edit">
                                    <option value="true" {{ old('has_page') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('has_page') ==  "false" || old('has_page') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6" id="container-url-edit">
                            <label for="url_path" class="inline-block mb-2 text-base font-medium">Url Path</label>
                            <input type="hidden" name="url_path" id="url_path_hidden_edit" value="{{ old('url_path_edit') }}">
                            <input value="{{ old('url_path') }}" name="url_path_edit" type="text" id="url_path_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Url path">
                        </div>

                        <div class="xl:col-span-6 grid grid-cols-2 gap-4" id="container-permission-edit">
                            <div class="flex flex-col gap-2">
                                <label for="permission" class="inline-block text-base font-medium">Permission<span class="text-red-400 ">*</span></label>
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_create" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_create_edit') == "true" ? 'checked' : '' }} type="checkbox" id="has_create_edit" name="has_create_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Create</span>
                                    </label>
                                    <label for="has_read" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_read_edit') == "true" ? 'checked' : '' }} type="checkbox" id="has_read_edit" name="has_read_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Read</span>
                                    </label>
                                    <label for="has_update" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_update_edit') == "true" ? 'checked' : '' }} type="checkbox" id="has_update_edit" name="has_update_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Update</span>
                                    </label>
                                    <label for="has_delete" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_delete_edit') == "true" ? 'checked' : '' }} type="checkbox" id="has_delete_edit" name="has_delete_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Delete</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2 mt-7">
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_custom1" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom1_edit') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom1_edit" name="has_custom1_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Custom 1</span>
                                    </label>
                                    <label for="has_custom2" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom2_edit') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom2_edit" name="has_custom2_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Custom 2</span>
                                    </label>
                                    <label for="has_custom3" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom3_edit') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom3_edit" name="has_custom3_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Custom 3</span>
                                    </label>
                                    <label for="has_custom4" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom4_edit') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom4_edit" name="has_custom4_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Custom 4</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="xl:col-span-6 mt-7 mb-3" id="container-permission2-edit">
                            <div>
                                <label for="has_custom5" class="flex items-center space-x-2">
                                    <input value="true" {{ old('has_custom5_edit') == 'true' ? 'checked' : '' }} type="checkbox" id="has_custom5_edit" name="has_custom5_edit" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                    <span>Has Custom 5</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
                </div>
            </div>
        </form>
    </div>


    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formAdd" class="flex flex-col h-full" action="{{ route('navbar.add.data') }}" method="POST">
            @csrf
            <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
                <h5>Add Navbar</h5>
                <button type="reset" data-drawer-close="drawer-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>
            <div class="h-full p-4 overflow-y-auto">
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-6">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('name') }}" id="name" type="text" name="name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="navbar_text" class="inline-block mb-2 text-base font-medium">Navbar Text <span class="text-red-400 ">*</span></label>
                            <input type="text" name="navbar_text" value="{{ old('navbar_text') }}" id="navbar_text" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Navbar Text">
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="slug" class="inline-block mb-2 text-base font-medium">Slug <span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('slug') }}" name="slug" id="slug" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Slug">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="icon" class="inline-block mb-2 text-base font-medium">Icon<span class="text-red-400">*</span></label>
                                <select value="{{ old('icon') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" id="choices-navbar-icon">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="level_sidebar" class="inline-block mb-2 text-base font-medium">Level<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="navbar_level" id="choices-navbar-level">
                                    <option value="1" {{ old('navbar_level') == 1 ? 'selected' : '' }}>1</option>
                                    <option value="2" {{ old('navbar_level') == 2 ? 'selected' : '' }}>2</option>
                                    <option value="3" {{ old('navbar_level') == 3 ? 'selected' : '' }}>3</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <label for="parent_id" class="inline-block mb-2 text-base font-medium">Parent ID (Optional)</label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parent_id" id="parent_id" placeholder="Select Parent ID">
                            </select>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="order_number" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input type="number" value="{{ old('order_number') }}" name="order_number" id="order_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Order Number">
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="is_label" class="inline-block mb-2 text-base font-medium">Is Label<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_label" id="is_label">
                                    <option value="true" {{ old('is_label') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('is_label') ==  "false" || old('is_label') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6">
                            <div>
                                <label for="has_page" class="inline-block mb-2 text-base font-medium">Has Page<span class="text-red-400">*</span></label>
                                <input type="hidden" name="has_page_add" id="has_page_hidden_add">
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="has_page" id="has_page">
                                    <option value="true" {{ old('has_page') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('has_page') ==  "false" || old('has_page') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-6" id="container-url">
                            <label for="url_path" class="inline-block mb-2 text-base font-medium">Url Path</label>
                            <input type="hidden" name="url_path" id="url_path_hidden" value="{{ old('has_page') }}">
                            <input value="{{ old('url_path') }}" name="url_path" type="text" id="url_path" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Url path">
                        </div>

                        <div class="xl:col-span-6 grid grid-cols-2 gap-4 mb-3" id="container-permission">
                            <div class="flex flex-col gap-2">
                                <label for="permission" class="inline-block text-base font-medium">Permission<span class="text-red-400 ">*</span></label>
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_create" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_create') == "true" ? 'checked' : '' }} type="checkbox" id="has_create" name="has_create" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Create</span>
                                    </label>
                                    <label for="has_read" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_read') == "true" ? 'checked' : '' }} type="checkbox" id="has_read" name="has_read" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Read</span>
                                    </label>
                                    <label for="has_update" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_update') == "true" ? 'checked' : '' }} type="checkbox" id="has_update" name="has_update" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Update</span>
                                    </label>
                                    <label for="has_delete" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_delete') == "true" ? 'checked' : '' }} type="checkbox" id="has_delete" name="has_delete" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Delete</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2 mt-7 ">
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_custom1" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom1') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom1" name="has_custom1" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Custom 1</span>
                                    </label>
                                    <label for="has_custom2" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom2') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom2" name="has_custom2" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Custom 2</span>
                                    </label>
                                    <label for="has_custom3" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom3') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom3" name="has_custom3" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Custom 3</span>
                                    </label>
                                    <label for="has_custom4" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom4') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom4" name="has_custom4" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                        <span>Has Custom 4</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="xl:col-span-6 mt-7 mb-3" id="container-permission2">
                            <div>
                                <label for="has_custom5" class="flex items-center space-x-2">
                                    <input value="true" {{ old('has_custom5') == 'true' ? 'checked' : '' }} type="checkbox" id="has_custom5" name="has_custom5" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400">
                                    <span>Has Custom 5</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-right justify-end gap-2 mt-4">
                        <button type="reset" id="close-drawer" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
                </div>
            </div>
        </form>
    </div>

    <!-- MODAL FILTER -->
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
                            <th class="py-2 font-semibold ps-0" scope="row">Name</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="name_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Navbar Text</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="navbar_text_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Slug</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="slug_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Navbar Icon</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="navbar_icon_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Navbar Level</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="navbar_level_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Parent ID</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="parent_id_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Order Number</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="order_number_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Is Label</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="is_label_view"></label></td>
                        </tr>
                        <tr>
                            <th class="py-2 font-semibold ps-0" scope="row">Has Page</th>
                            <td colspan="2" class="py-2 text-right text-slate-500 dark:text-zink-200"><label id="has_page_view"></label></td>
                        </tr>
                        <tr id="Main" class="hidden">
                            <th class="py-2 font-semibold ps-0" scope="row">Permission</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal Filter End -->

    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script>
        var access = <?php echo json_encode(session('permission_access')); ?>;
        $(document).ready(function() {
            var elementLevelNavbar = document.getElementById('choices-navbar-level');
            var elementIsLabel = document.getElementById('is_label');
            var elementHasPage = document.getElementById('has_page');
            var elementParentID = document.getElementById('parent_id');
            var elementParentIDEdit = document.getElementById('parent_id_edit');
            const parentID = $('#parent_id');
            const hasPage = $('#has_page');
            const navbarLevel = $('#choices-navbar-level');
            const isLabelDropDown = $('#is_label');
            var elementLevelNavbarEdit = document.getElementById('choices-navbar-level-edit');
            var elementIsLabelEdit = document.getElementById('is_label_edit');
            var elementHasPageEdit = document.getElementById('has_page_edit');
            const parentIDEdit = $('#parent_id_edit');
            const hasPageEdit = $('#has_page_edit');
            const navbarLevelEdit = $('#choices-navbar-level-edit');
            const isLabelDropDownEdit = $('#is_label_edit');
            var parentIDSelected = null;
            const urlParams = new URLSearchParams(window.location.search);

            initialDataTable(false);

            $("#basic_tables").on('click', '.view-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                viewData(id);
            });
            $("#basic_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                $.ajax({
                    url: '/menu-access-list/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        console.log(response.data);
                        $('#name_edit').val(response.data.name);
                        $('#id_edit').val(response.data.id);
                        $('#navbar_text_edit').val(response.data.text_sidebar);
                        $('#slug_edit').val(response.data.slug);
                        $('#choices-navbar-icon-edit').val(response.data.icon);
                        $('#order_number_edit').val(response.data.order_number);
                        $('#is_label_edit').val(response.data.is_label === 1 ? "true" : "false").prop('selected', true);
                        $('#has_page_edit').val(response.data.has_page === 1 ? "true" : "false").prop('selected', true);
                        $('#url_path_edit').val(response.data.url_path);
                        $('#choices-navbar-level-edit').val(response.data.level_sidebar).prop('selected', true);
                        $('#has_create_edit').prop('checked', response.data.has_create);
                        $('#has_update_edit').prop('checked', response.data.has_update);
                        $('#has_delete_edit').prop('checked', response.data.has_delete);
                        $('#has_custom1_edit').prop('checked', response.data.has_custom1);
                        $('#has_custom2_edit').prop('checked', response.data.has_custom2);
                        $('#has_custom3_edit').prop('checked', response.data.has_custom3);
                        $('#has_custom4_edit').prop('checked', response.data.has_custom4);
                        $('#has_custom5_edit').prop('checked', response.data.has_custom5);

                        if (elementLevelNavbarEdit) {
                            renderChoices(elementLevelNavbarEdit);
                        }

                        if (elementIsLabelEdit) {
                            renderChoices(elementIsLabelEdit);
                            isLabel(isLabelDropDownEdit.val(), "edit");
                            $('#has_read_edit').prop('checked', response.data.has_read);

                            const $element = $('#has_page_edit');
                            const choicesInstance = $element.data('choices');

                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            // Inisialisasi ulang Choices
                            const newChoicesInstance = new Choices($element[0], {
                                searchEnabled: true
                            });
                            $element.data('choices', newChoicesInstance);

                            if (response.data.has_page) {
                                const choicesInstance = $element.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue("true");
                                }
                            } else {
                                const choicesInstance = $element.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue("false");
                                }
                            }

                            hasPageAction("edit");
                        }

                        parentIDSelected = response.data.parent_id;

                        listParent(navbarLevelEdit.val(), "edit");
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
                const id = $(this).data('id');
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
                        Swal.fire({
                            title: "Deleting...",
                            text: "Please wait while we delete the data.",
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        });
                        fetch("/menu-access-list/" + id, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                document.getElementById('backDropDiv').classList.add('hidden');
                                document.getElementById('spinner').classList.add('hidden');
                                window.location.href = '/menu-access-list';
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

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("edit")) {
                const drawer = document.getElementById("drawerEnd");
                const id = urlParams.get("edit");

                $.ajax({
                    url: '/menu-access-list/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        console.log(response.data);
                        $('#name_edit').val(response.data.name);
                        $('#id_edit').val(response.data.id);
                        $('#navbar_text_edit').val(response.data.text_sidebar);
                        $('#slug_edit').val(response.data.slug);
                        $('#choices-navbar-icon-edit').val(response.data.icon);
                        $('#order_number_edit').val(response.data.order_number);
                        $('#is_label_edit').val(response.data.is_label === 1 ? "true" : "false").prop('selected', true);
                        $('#has_page_edit').val(response.data.has_page === 1 ? "true" : "false").prop('selected', true);
                        $('#url_path_edit').val(response.data.url_path);
                        $('#choices-navbar-level-edit').val(response.data.level_sidebar).prop('selected', true);
                        $('#has_create_edit').prop('checked', response.data.has_create);
                        $('#has_update_edit').prop('checked', response.data.has_update);
                        $('#has_delete_edit').prop('checked', response.data.has_delete);
                        $('#has_custom1_edit').prop('checked', response.data.has_custom1);
                        $('#has_custom2_edit').prop('checked', response.data.has_custom2);
                        $('#has_custom3_edit').prop('checked', response.data.has_custom3);
                        $('#has_custom4_edit').prop('checked', response.data.has_custom4);
                        $('#has_custom5_edit').prop('checked', response.data.has_custom5);

                        if (elementLevelNavbarEdit) {
                            renderChoices(elementLevelNavbarEdit);
                        }

                        if (elementIsLabelEdit) {
                            renderChoices(elementIsLabelEdit);
                            isLabel(isLabelDropDownEdit.val(), "edit");
                            $('#has_read_edit').prop('checked', response.data.has_read);

                            const $element = $('#has_page_edit');
                            const choicesInstance = $element.data('choices');

                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            // Inisialisasi ulang Choices
                            const newChoicesInstance = new Choices($element[0], {
                                searchEnabled: true
                            });
                            $element.data('choices', newChoicesInstance);

                            if (response.data.has_page) {
                                const choicesInstance = $element.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue("true");
                                }
                            } else {
                                const choicesInstance = $element.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue("false");
                                }
                            }

                            hasPageAction("edit");
                        }

                        parentIDSelected = response.data.parent_id;

                        listParent(navbarLevelEdit.val(), "edit");
                        toggleElementState('drawerEnd', true, 0);
                        document.body.classList.add("overflow-hidden");
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            if (urlParams.has("delete")) {
                const id = urlParams.get("delete");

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
                        Swal.fire({
                            title: "Deleting...",
                            text: "Please wait while we delete the data.",
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        });
                        fetch("/menu-access-list/" + id, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                window.location.href = '/menu-access-list';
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
            }

            if (urlParams.has("view")) {
                const id = urlParams.get("view");

                viewData(id)
            }

            //LISTENER SUBMIT FORM ADD AND EDIT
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

            //RENDER CHOICES LEVEL NAVBAR
            if (elementLevelNavbar) {
                renderChoices(elementLevelNavbar);
            }

            //RENDER CHOICES IS LABEL
            if (elementIsLabel) {
                renderChoices(elementIsLabel);
                isLabel(isLabelDropDown.val(), "add");
            }

            //RENDER CHOICES HAS PAGE
            if (elementHasPage) {
                renderChoices(elementHasPage);
            }

            if (elementHasPageEdit) {
                renderChoices(elementHasPageEdit);
            }

            // RENDER CHOICES PARENT ID
            const initialChoicesInstance = new Choices(parentID[0], {
                placeholderValue: 'Select Parent ID',
                searchEnabled: true,
            });
            parentID.data('choices', initialChoicesInstance);

            //RENDER CHOICES ICON
            var elementIconNavbar = document.getElementById('choices-navbar-icon');
            if (elementIconNavbar) {
                renderChoicesDefault(elementIconNavbar);
            }

            var elementIconNavbarEdit = document.getElementById('choices-navbar-icon-edit');
            if (elementIconNavbarEdit) {
                renderChoicesDefault(elementIconNavbarEdit);
            }

            //UPDATE LIST PARENT SESUAI LEVEL
            navbarLevel.on('change', function() {
                listParent(navbarLevel.val(), "add");
            });

            navbarLevelEdit.on('change', function() {
                listParent(navbarLevelEdit.val(), "edit");
            });

            //LISTENER ISLABEL
            isLabelDropDown.on('change', function() {

                isLabel(isLabelDropDown.val(), "add");
            });

            isLabelDropDownEdit.on('change', function() {
                isLabel(isLabelDropDownEdit.val(), "edit");
            });

            //LISTENER HAS PAGE
            hasPage.on('change', function() {
                hasPageAction("add");
            });

            hasPageEdit.on('change', function() {
                hasPageAction("edit");
            });

            //FUNCTION
            function viewData(id) {
                $('#Main').addClass('hidden');
                $("#tabledetail tbody tr[id^='Permission']").remove();
                $.ajax({
                    url: '/menu-access-list/view/' + id,
                    method: 'GET',
                    success: function(response) {
                        console.log(response.data);
                        $('#name_view').text(response.data.name);
                        $('#navbar_text_view').text(response.data.text_sidebar);
                        $('#slug_view').text(response.data.slug);
                        $('#navbar_icon_view').html(`<div class="flex justify-end"><i data-lucide="${response.data.icon}" class="text-xs w-4 h-4 stroke-2 text-gray-400"></i></div>`);
                        $('#navbar_level_view').text(response.data.level_sidebar);
                        $('#parent_id_view').text(response.data.parent_id != null ? response.data.parent_id : '-');
                        $('#order_number_view').text(response.data.order_number);
                        $('#is_label_view').text(response.data.is_label == 1 ? "True" : "False");
                        $('#has_page_view').text(response.data.has_page == 1 ? "True" : "False");
                        lucide.createIcons();

                        if (!response.data.is_label) {
                            $("#tabledetail tbody").append(`
                               <tr id="Permission2">
                                    <td class="py-2 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_create" class="flex items-center space-x-2">
                                            <input  type="checkbox" id="has_create" name="has_create" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"` + (response.data.has_create ? ' checked' : '') + ` disabled>
                                            <span>Has Create</span>
                                        </label>
                                    </td>
                                    <td class="py-2 px-4 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_read" class="flex items-center space-x-2">
                                            <input  type="checkbox" id="has_custom1" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" ` + (response.data.has_custom1 ? ' checked' : '') + ` disabled>
                                            <span>Has Custom1</span>
                                        </label>
                                    </td>
                                    <td class="py-2 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_read" class="flex items-center space-x-2">
                                            <input  type="checkbox" id="has-custom5" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"` + (response.data.has_custom5 ? ' checked' : '') + ` disabled>
                                            <span>Has Custom5</span>
                                        </label>
                                    </td>
                                </tr>
                                <tr id="Permission3">
                                    <td class="py-2 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_update" class="flex items-center space-x-2">
                                            <input  type="checkbox" id="has_read" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"` + (response.data.has_read ? ' checked' : '') + ` disabled>
                                            <span>Has Read</span>
                                        </label>
                                    </td>
                                    <td class="py-2 px-4 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_delete" class="flex items-center space-x-2">
                                            <input type="checkbox" id="has_custom2" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"` + (response.data.has_custom2 ? ' checked' : '') + ` disabled>
                                            <span>Has Custom2</span>
                                        </label>
                                    </td>
                                </tr>
                                <tr id="Permission4">
                                    <td class="py-2 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_update" class="flex items-center space-x-2">
                                            <input type="checkbox" id="has_update" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"` + (response.data.has_update ? ' checked' : '') + ` disabled>
                                            <span>Has Update</span>
                                        </label>
                                    </td>
                                    <td class="py-2 px-4 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_custom3" class="flex items-center space-x-2">
                                            <input  type="checkbox" id="has_custom3" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"` + (response.data.has_custom3 ? ' checked' : '') + ` disabled>
                                            <span>Has Custom3</span>
                                        </label>
                                    </td>
                                </tr>
                                <tr id="Permission5">
                                    <td class="py-2 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_delete" class="flex items-center space-x-2">
                                            <input type="checkbox" id="has_delete" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" ` + (response.data.has_delete ? ' checked' : '') + ` disabled>
                                            <span>Has Delete</span>
                                        </label>
                                    </td>
                                    <td class="py-2 px-4 text-right text-slate-500 dark:text-zink-200">
                                        <label for="has_custom4" class="flex items-center space-x-2">
                                            <input type="checkbox" id="has_custom4" class="border rounded-sm cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"` + (response.data.has_custom4 ? ' checked' : '') + ` disabled>
                                            <span>Has Custom4</span>
                                        </label>
                                    </td>
                                </tr>
                                
                            `);
                            $('#Main').removeClass('hidden');
                        }

                        document.body.classList.add("overflow-hidden");
                    },
                    error: function(xhr) {
                        console.error("Error fetching data", xhr);
                        alert('Failed to fetch data. Please try again.');
                    }
                });

                toggleElementState('viewModal', true, 0);
            }

            function initialDataTable(isFilter) {
                $('#basic_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    paging: true,
                    length: false,
                    order: [],
                    ajax: {
                        "url": "{{ route('navbar.get.data') }}",
                        "type": "GET",
                        "dataSrc": function(json) {
                            let flatData = [];
                            json.data.forEach(item => {
                                flatData.push(item);
                                if (item.sub_menu && item.sub_menu.length > 0) {
                                    item.sub_menu.forEach(subItem => {
                                        flatData.push(subItem);
                                        if (subItem.sub_menu && subItem.sub_menu.length > 0) {
                                            subItem.sub_menu.forEach(subItem2 => {
                                                flatData.push(subItem2);
                                            })
                                        }
                                    });
                                }
                            });

                            return flatData;
                        },
                        "data": {

                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            className: "text-center",
                            render: function(data, type, row) {
                                if (row.level_sidebar === 1) {
                                    return data;
                                } else {
                                    return '';
                                }
                            }
                        }, {
                            data: 'text_sidebar',
                            orderable: false,
                            render: function(data, type, row) {
                                let paddingClass = "";
                                if (row.level_sidebar === 1 && !row.is_label) {
                                    paddingClass = "padding-level-1";
                                } else if (row.level_sidebar === 2) {
                                    paddingClass = "padding-level-2";
                                } else if (row.level_sidebar === 3) {
                                    paddingClass = "padding-level-3";
                                }

                                return `<span class="${paddingClass}">${row.is_label ? `<strong>${data.toUpperCase()}</strong>` : data}</span>`;
                            }
                        },
                        {
                            data: 'icon',
                            orderable: false,
                            render: function(data, type, row) {
                                return `<td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 icon">${row.icon ? row.is_label ? "" : `<i data-lucide="${row.icon}" class="items-center stroke-2 text-gray-400 size-4"> </i>` : ""}</td>`
                            }
                        },
                        {
                            data: 'url_path',
                            orderable: false
                        },
                        {
                            data: 'has_read',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_read ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: 'has_create',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_create ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: 'has_update',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_update ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: 'has_delete',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_delete ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: 'has_custom1',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_custom1 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: 'has_custom2',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_custom2 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: 'has_custom3',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_custom3 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: 'has_custom4',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_custom4">${row.has_custom4 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: 'has_custom5',
                            orderable: false,
                            render: function(data, type, row) {
                                return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_custom5 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : row.is_label ? "" : "-"}</td>`;
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                let html = '';

                                html += '<div class="flex gap-2">'
                                if (access['menu-access']['is_read'] == true) {
                                    html += '<a href="' + window.location.href + '?view=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" data-modal-target="viewModal" class="view-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-purple-100 text-purple-500 hover:text-purple-500 hover:bg-purple-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500"><i data-lucide="eye" class="inline-block size-3"></i></a>';
                                }
                                if (access['menu-access']['is_update'] == true) {
                                    html += '<a href="' + window.location.href + '?edit=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="pencil" class="size-4"></i></a>';
                                }

                                if (access['menu-access']['is_update'] == true) {
                                    html += '<a href="' + window.location.href + '?delete=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-red-100 text-red-500 hover:text-red-500 hover:bg-red-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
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
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end"B>>t<"flex justify-between items-center"ip>>',
                    initComplete: function() {
                        $('#basic_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                        $('.dataTables_filter label').contents().filter(function() {
                            return this.nodeType === 3;
                        }).remove();
                        $('.dataTables_filter input')
                            .wrap('<div class="relative xl:w-3/6"></div>')
                            .attr('placeholder', 'Search')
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
                            console.log(window.innerWidth);
                            if (window.innerWidth >= 1024) {
                                $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass('overflow-x-hidden');
                            } else if (window.innerWidth >= 640) {
                                $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass('overflow-x-auto');
                            }
                        }

                        updateOverflow();
                    },
                    buttons: access['menu-access']['is_create'] ? [{
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openDrawerAdd();
                        }
                    }] : [],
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

            function openDrawerAdd() {
                document.body.classList.add("overflow-hidden");
                toggleElementState('drawer-add', true, 0);
            }

            function renderChoicesDefault(elementChoices) {
                Object.keys(lucide.icons).forEach(item => {
                    if (!elementChoices.querySelector(`option[value="${item.toLowerCase()}"]`)) {
                        const iconName = item.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase();
                        const option = new Option(iconName, iconName, false, false);
                        option.setAttribute('data-value', iconName);
                        elementChoices.append(option);
                    }
                });

                if (elementChoices.choicesInstance) {
                    elementChoices.choicesInstance.destroy();
                }

                const choices = new Choices(elementChoices, {
                    searchEnabled: true,
                    callbackOnCreateTemplates: function(template) {
                        return {
                            item: (classNames, data) => {
                                return template(`
                                                    <div class="${classNames.item} ${data.highlighted ? classNames.highlightedState : classNames.itemSelectable}" 
                                                        data-item data-id="${data.id}" data-value="${data.value}" 
                                                        ${data.active ? 'aria-selected="true"' : ''} 
                                                        ${data.disabled ? 'aria-disabled="true"' : ''}>
                                                        <div class="flex items-center">
                                                            <i data-lucide="${data.value}" class="stroke-2 text-xs w-4 h-4 text-gray-400 mr-2"></i>
                                                            <span>${data.label}</span>
                                                        </div>
                                                    </div>
                                                `);
                            },
                            choice: (classNames, data) => {
                                return template(`
                                                    <div class="${classNames.item} ${classNames.itemChoice} ${data.disabled ? classNames.itemDisabled : classNames.itemSelectable}"  data-choice data-id="${data.id}" data-value="${data.value}">
                                                        <div class="flex items-center">
                                                            <i data-lucide="${data.value}" class="pl-2 stroke-2 text-gray-400 mr-2"></i>
                                                            <span>${data.label}</span>
                                                        </div>
                                                    </div>
                                                `);
                            },
                        };
                    },
                });

                elementChoices.addEventListener('change', function() {
                    setTimeout(() => {
                        const iconsInChoices = elementChoices.closest('.choices').querySelectorAll('[data-lucide]');
                        lucide.createIcons(iconsInChoices);
                    }, 0);
                });
            }

            function listParent(level, tipe) {
                parentID.empty();
                parentIDEdit.empty();

                $.ajax({
                    url: '/menu-access-list/list',
                    method: 'GET',
                    success: function(response) {
                        if (level == 2) {
                            response.data.forEach(function(parent) {
                                if (parent.level_sidebar == 1) {
                                    const option = new Option(parent.name, parent.id, false, false);
                                    if (tipe === "add") {
                                        parentID.append(option);
                                    } else if (tipe === "edit") {
                                        parentIDEdit.append(option);
                                    }
                                }
                            });
                        } else if (level == 3) {
                            response.data.forEach(function(parent) {
                                if (parent.level_sidebar == 2) {
                                    const option = new Option(parent.name, parent.id, false, false);
                                    if (tipe == "add") {
                                        parentID.append(option);
                                    } else if (tipe == "edit") {
                                        parentIDEdit.append(option);
                                    }
                                }
                            });
                        }

                        if (tipe == "add") {
                            // Inisialisasi ulang Choices
                            const $element = $(elementParentID);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(parentID[0], {
                                placeholderValue: 'Select Parent ID',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            parentID.data('choices', newChoicesInstance);
                        } else if (tipe == "edit") {
                            // Inisialisasi ulang Choices

                            const $element = $(elementParentIDEdit);
                            const choicesInstance = $element.data('choices');
                            if (choicesInstance) {
                                choicesInstance.destroy();
                            }

                            const newChoicesInstance = new Choices(parentIDEdit[0], {
                                placeholderValue: 'Select Parent ID',
                                searchEnabled: true,
                                removeItemButton: true
                            });
                            parentIDEdit.data('choices', newChoicesInstance);

                            if (parentIDSelected) {
                                const choicesInstance = parentIDEdit.data('choices');
                                if (choicesInstance) {
                                    choicesInstance.setChoiceByValue(parentIDSelected.toString());
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            function hasPageAction(tipe) {
                if (tipe === "edit") {
                    if ($('#has_page_edit').val() === "true") {
                        $('#container-permission-edit').show();
                        $('#container-permission2-edit').show();
                        $('#container-url-edit').show();
                    } else {
                        uncheckAllCheckBox();
                        $('#container-permission-edit').hide();
                        $('#container-permission2-edit').hide();
                        $('#container-url-edit').hide();
                        $('#url_path_edit').val("");
                        $('#url_path_hidden_edit').val($('#url_path_edit').val());
                        $('#has_read_edit').prop('checked', true);

                    }
                    $('#has_page_hidden_edit').val($('#has_page_edit').val());
                } else if (tipe == "add") {
                    if ($('#has_page').val() === "true") {
                        $('#container-permission').show();
                        $('#container-permission2').show();
                        $('#container-url').show();
                    } else {
                        uncheckAllCheckBox();
                        $('#container-permission').hide();
                        $('#container-permission2').hide();
                        $('#container-url').hide();
                        $('#has_read').prop('checked', true);
                    }

                    $('#has_page_hidden_add').val($('#has_page').val());
                }
            }

            function isLabel(status, tipe) {

                if (tipe === "add") {
                    if (status === "true") {
                        uncheckAllCheckBox();
                        $('#has_page').val("false")
                        $('#has_page').prop('disabled', true);
                        $('#has_read').prop('checked', true);
                        $('#has_page_hidden_add').val("false");
                        renderChoices(elementHasPage);
                    } else {
                        $('#has_page').val("true");
                        $('#has_page').prop('disabled', false);
                        $('#has_page_hidden_add').text("true");
                        $('#url_path_hidden').val($('#url_path').val());
                        $('#has_read').prop('checked', false);

                        renderChoices(elementHasPage);
                    }

                    $('#has_page_hidden_add').val($('#has_page').val());

                    if ($('#has_page').val() === "true") {
                        $('#container-permission').show();
                        $('#container-permission2').show();
                        $('#container-url').show();
                    } else {
                        uncheckAllCheckBox();
                        $('#container-permission').hide();
                        $('#container-permission2').hide();
                        $('#container-url').hide();
                    }
                } else if (tipe === "edit") {
                    if (status === "true") {
                        uncheckAllCheckBox();
                        $('#has_page_edit').val("false")
                        $('#has_page_edit').prop('disabled', true);
                        $('#has_read_edit').prop('checked', true);
                        $('#has_page_hidden_edit').val("false");
                        renderChoices(elementHasPageEdit);
                    } else {
                        $('#has_page_edit').val("true");
                        $('#has_page_edit').prop('disabled', false);
                        $('#has_page_hidden_edit').val("true");
                        $('#url_path_hidden_edit').val($('#url_path_edit').val());
                        $('#has_read_edit').prop('checked', false);

                        renderChoices(elementHasPageEdit);
                    }

                    $('#has_page_hidden_edit').val($('#has_page_edit').val());

                    if ($('#has_page_edit').val() === "true") {
                        $('#container-permission-edit').show();
                        $('#container-permission2-edit').show();
                        $('#container-url-edit').show();
                    } else {
                        uncheckAllCheckBox();
                        $('#container-permission-edit').hide();
                        $('#container-permission2-edit').hide();
                        $('#container-url-edit').hide();
                        $('#url_path_edit').val("");
                        $('#url_path_hidden_edit').val($('#url_path_edit').val());
                    }
                }
            }

            function renderChoices(element) {
                const $element = $(element);

                const choicesInstance = $element.data('choices');

                if (choicesInstance) {
                    choicesInstance.destroy();
                }

                const newChoicesInstance = new Choices(element, {
                    searchEnabled: false
                });
                $element.data('choices', newChoicesInstance);
            }

            function uncheckAllCheckBox() {
                $('#has_create_edit').prop('checked', false);
                $('#has_update_edit').prop('checked', false);
                $('#has_delete_edit').prop('checked', false);
                $('#has_custom1_edit').prop('checked', false);
                $('#has_custom2_edit').prop('checked', false);
                $('#has_custom3_edit').prop('checked', false);
                $('#has_custom4_edit').prop('checked', false);
                $('#has_custom5_edit').prop('checked', false);

                $('#has_create').prop('checked', false);
                $('#has_update').prop('checked', false);
                $('#has_delete').prop('checked', false);
                $('#has_custom1').prop('checked', false);
                $('#has_custom2').prop('checked', false);
                $('#has_custom3').prop('checked', false);
                $('#has_custom4').prop('checked', false);
                $('#has_custom5').prop('checked', false);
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