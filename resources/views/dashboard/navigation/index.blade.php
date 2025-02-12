<x-app-layout>
    @section('title', 'Navbar Settings')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 25px;
        }

        .padding-level-1 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .padding-level-2 {
            padding-left: 2rem;
            padding-right: 2rem;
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

        @media (min-width: 768px) {
            #drawerEnd {
                width: 60%;
            }

            #drawer-add {
                width: 60%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 60%;
            }

            #drawer-add {
                width: 60%;
            }
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg" id="customerList">
            <div class="card-body rounded-lg">
                <table id="basic_tables" class="table-data display stripe group" style="width:100%">
                    <thead>
                        <tr>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="navigation_name">NAVBAR NAME</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="icon">ICON</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="url_path">URL_PATH</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="create">READ</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="create">CREATE</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="update">UPDATE</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="delete">DELETE</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom1">CUSTOM 1</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom2">CUSTOM 2</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom3">CUSTOM 3</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom4">CUSTOM 4</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="custom5">CUSTOM 5</th>
                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="action">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="list form-check-all rounded-lg">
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

    <div id="drawerEnd" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h4>Edit Navbar</h4>
            <button id="btn-close-edit"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>

        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formEdit" action="{{ route('navbar.edit.data') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-4">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('id') }}" id="id_edit" type="hidden" name="id" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200">
                                <input value="{{ old('name') }}" id="name_edit" type="text" name="name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Navbar name">
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <label for="navbar_text" class="inline-block mb-2 text-base font-medium">Navbar Text <span class="text-red-400 ">*</span></label>
                            <input type="text" name="navbar_text" value="{{ old('navbar_text') }}" id="navbar_text_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Navbar text">
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="slug" class="inline-block mb-2 text-base font-medium">Slug <span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('slug') }}" name="slug" id="slug_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Slug">
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="icon" class="inline-block mb-2 text-base font-medium">Navbar Icon<span class="text-red-400">*</span></label>
                                <select value="{{ old('icon') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" id="choices-navbar-icon-edit">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="level_sidebar" class="inline-block mb-2 text-base font-medium">Navbar Level<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="navbar_level" id="choices-navbar-level-edit">
                                    <option value="1" {{ old('navbar_level') == 1? 'selected' : '' }}>1</option>
                                    <option value="2" {{ old('navbar_level') == 2 ? 'selected' : '' }}>2</option>
                                    <option value="3" {{ old('navbar_level') == 3 ? 'selected' : '' }}>3</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <label for="parent_id" class="inline-block mb-2 text-base font-medium">Parent ID (Optional)</label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parent_id" id="parent_id_edit" placeholder="Select Parent ID">
                            </select>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="order_number" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input type="number" value="{{ old('order_number') }}" name="order_number" id="order_number_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Order number">
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="is_label" class="inline-block mb-2 text-base font-medium">Is Label<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_label" id="is_label_edit">
                                    <option value="true" {{ old('is_label') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('is_label') ==  "false" || old('is_label') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="has_page" class="inline-block mb-2 text-base font-medium">Has Page<span class="text-red-400">*</span></label>
                                <input type="hidden" name="has_page_edit" id="has_page_hidden_edit">
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="has_page_edit1" id="has_page_edit">
                                    <option value="true" {{ old('has_page') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('has_page') ==  "false" || old('has_page') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3" id="container-url-edit">
                            <label for="url_path" class="inline-block mb-2 text-base font-medium">Url Path</label>
                            <input type="hidden" name="url_path" id="url_path_hidden_edit" value="{{ old('url_path') }}">
                            <input value="{{ old('url_path') }}" name="url_path" type="text" id="url_path_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Url path">
                        </div>

                        <div class="xl:col-span-4 grid grid-cols-2 gap-4 mb-3" id="container-permission-edit">
                            <div class="flex flex-col gap-2">
                                <label for="permission" class="inline-block text-base font-medium">Permission<span class="text-red-400 ">*</span></label>
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_create" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_create') == "true" ? 'checked' : '' }} type="checkbox" id="has_create_edit" name="has_create" class="form-checkbox">
                                        <span>Has Create</span>
                                    </label>
                                    <label for="has_read" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_read') == "true" ? 'checked' : '' }} type="checkbox" id="has_read_edit" name="has_read" class="form-checkbox">
                                        <span>Has Read</span>
                                    </label>
                                    <label for="has_update" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_update') == "true" ? 'checked' : '' }} type="checkbox" id="has_update_edit" name="has_update" class="form-checkbox">
                                        <span>Has Update</span>
                                    </label>
                                    <label for="has_delete" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_delete') == "true" ? 'checked' : '' }} type="checkbox" id="has_delete_edit" name="has_delete" class="form-checkbox">
                                        <span>Has Delete</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2 mt-7">
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_custom1" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom1') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom1_edit" name="has_custom1" class="form-checkbox">
                                        <span>Has Custom 1</span>
                                    </label>
                                    <label for="has_custom2" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom2') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom2_edit" name="has_custom2" class="form-checkbox">
                                        <span>Has Custom 2</span>
                                    </label>
                                    <label for="has_custom3" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom3') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom3_edit" name="has_custom3" class="form-checkbox">
                                        <span>Has Custom 3</span>
                                    </label>
                                    <label for="has_custom4" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom4') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom4_edit" name="has_custom4" class="form-checkbox">
                                        <span>Has Custom 4</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="xl:col-span-4 mt-7 mb-3" id="container-permission2-edit">
                            <div>
                                <label for="has_custom5" class="flex items-center space-x-2">
                                    <input value="true" {{ old('has_custom5') == 'true' ? 'checked' : '' }} type="checkbox" id="has_custom5_edit" name="has_custom5" class="form-checkbox">
                                    <span>Has Custom 5</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-right justify-end p-4 pb-5 ">
                        <a href="{{ route('navbar.view.data') }}" type="button" class="mr-2 py-2.5 px-5 text-sm font-medium text-gray-900 bg-white rounded-lg border-2 border-gray-800 border-solid hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                            Cancel
                        </a>

                        <button id="buttonEdit" type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <div id="loadingUpdate" class="hidden">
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


    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-1/2 lg:w-1/2 xl:w-1/3 2xl:w-1/4 z-[1049] hidden dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b card-body border-slate-200 dark:border-zink-500">
            <h4>Add Navbar</h4>
            <button id="btn-close-add"><i data-lucide="x" class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
        </div>
        <div class="h-full p-4 overflow-y-auto">
            <div class="card-body">
                <form id="formAdd" action="{{ route('navbar.add.data') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mt-5 mb-9">
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input value="{{ old('name') }}" id="name" type="text" name="name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Navbar name">
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <label for="navbar_text" class="inline-block mb-2 text-base font-medium">Navbar Text <span class="text-red-400 ">*</span></label>
                            <input type="text" name="navbar_text" value="{{ old('navbar_text') }}" id="navbar_text" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Navbar text">
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="slug" class="inline-block mb-2 text-base font-medium">Slug <span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('slug') }}" name="slug" id="slug" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Slug">
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="icon" class="inline-block mb-2 text-base font-medium">Navbar Icon<span class="text-red-400">*</span></label>
                                <select value="{{ old('icon') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" id="choices-navbar-icon">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="level_sidebar" class="inline-block mb-2 text-base font-medium">Navbar Level<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="navbar_level" id="choices-navbar-level">
                                    <option value="1" {{ old('navbar_level') == 1 ? 'selected' : '' }}>1</option>
                                    <option value="2" {{ old('navbar_level') == 2 ? 'selected' : '' }}>2</option>
                                    <option value="3" {{ old('navbar_level') == 3 ? 'selected' : '' }}>3</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <label for="parent_id" class="inline-block mb-2 text-base font-medium">Parent ID (Optional)</label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parent_id" id="parent_id" placeholder="Select Parent ID">
                            </select>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="order_number" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input type="number" value="{{ old('order_number') }}" name="order_number" id="order_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Order number">
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="is_label" class="inline-block mb-2 text-base font-medium">Is Label<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_label" id="is_label">
                                    <option value="true" {{ old('is_label') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('is_label') ==  "false" || old('is_label') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3">
                            <div>
                                <label for="has_page" class="inline-block mb-2 text-base font-medium">Has Page<span class="text-red-400">*</span></label>
                                <input type="hidden" name="has_page_add" id="has_page_hidden_add">
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="has_page" id="has_page">
                                    <option value="true" {{ old('has_page') == "true" ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('has_page') ==  "false" || old('has_page') == null? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4 mb-3" id="container-url">
                            <label for="url_path" class="inline-block mb-2 text-base font-medium">Url Path</label>
                            <input type="hidden" name="url_path" id="url_path_hidden" value="{{ old('has_page') }}">
                            <input value="{{ old('url_path') }}" name="url_path" type="text" id="url_path" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Url path">
                        </div>

                        <div class="xl:col-span-4 grid grid-cols-2 gap-4 mb-3" id="container-permission">
                            <div class="flex flex-col gap-2">
                                <label for="permission" class="inline-block text-base font-medium">Permission<span class="text-red-400 ">*</span></label>
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_create" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_create') == "true" ? 'checked' : '' }} type="checkbox" id="has_create" name="has_create" class="form-checkbox">
                                        <span>Has Create</span>
                                    </label>
                                    <label for="has_read" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_read') == "true" ? 'checked' : '' }} type="checkbox" id="has_read" name="has_read" class="form-checkbox">
                                        <span>Has Read</span>
                                    </label>
                                    <label for="has_update" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_update') == "true" ? 'checked' : '' }} type="checkbox" id="has_update" name="has_update" class="form-checkbox">
                                        <span>Has Update</span>
                                    </label>
                                    <label for="has_delete" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_delete') == "true" ? 'checked' : '' }} type="checkbox" id="has_delete" name="has_delete" class="form-checkbox">
                                        <span>Has Delete</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2 mt-7 ">
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_custom1" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom1') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom1" name="has_custom1" class="form-checkbox">
                                        <span>Has Custom 1</span>
                                    </label>
                                    <label for="has_custom2" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom2') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom2" name="has_custom2" class="form-checkbox">
                                        <span>Has Custom 2</span>
                                    </label>
                                    <label for="has_custom3" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom3') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom3" name="has_custom3" class="form-checkbox">
                                        <span>Has Custom 3</span>
                                    </label>
                                    <label for="has_custom4" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom4') == "true" ? 'checked' : '' }} type="checkbox" id="has_custom4" name="has_custom4" class="form-checkbox">
                                        <span>Has Custom 4</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="xl:col-span-4 mt-7 mb-3" id="container-permission2">
                            <div>
                                <label for="has_custom5" class="flex items-center space-x-2">
                                    <input value="true" {{ old('has_custom5') == 'true' ? 'checked' : '' }} type="checkbox" id="has_custom5" name="has_custom5" class="form-checkbox">
                                    <span>Has Custom 5</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-5">
                        <a href="{{ route('navbar.view.data') }}" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                            Cancel
                        </a>

                        <button id="buttonAdd" type="submit" class="flex items-center text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <div id="loadingAdd" class="hidden">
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

            $('#basic_tables').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: true,
                length: false,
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
                                });
                            }
                        });

                        return flatData;
                    },
                    "data": {

                    }
                },
                order: [
                    [0, 'asc']
                ],
                columns: [{
                        data: 'text_sidebar',
                        render: function(data, type, row) {
                            let paddingClass = "";
                            if (row.level_sidebar === 1) {
                                paddingClass = "padding-level-1";
                            } else if (row.level_sidebar === 2) {
                                paddingClass = "padding-level-2";
                            } else if (row.level_sidebar === 3) {
                                paddingClass = "padding-level-3";
                            } else {
                                paddingClass = "padding-default";
                            }

                            return `<span class="${paddingClass}">${row.is_label ? `<strong>${data.toUpperCase()}</strong>` : data}</span>`;
                        }
                    },
                    {
                        data: 'icon',
                        render: function(data, type, row) {
                            return `<td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 icon">${row.icon ? row.is_label ? "" : `<i data-lucide="${row.icon}" class="items-center stroke-2 text-gray-400"> </i>` : ""}</td>`
                        }
                    },
                    {
                        data: 'url_path'
                    },
                    {
                        data: 'has_read',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_create ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: 'has_create',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_create ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: 'has_update',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_update ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: 'has_delete',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_delete ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: 'has_custom1',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_custom1 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: 'has_custom2',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_custom2 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: 'has_custom3',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_custom3 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: 'has_custom4',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_custom4">${row.has_custom4 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: 'has_custom5',
                        render: function(data, type, row) {
                            return ` <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 flex-column items-center justify-center has_create">${row.has_custom5 ? row.is_label ? "" : `<i data-lucide="check" class="items-center stroke-2 text-green-500"></i>` : ""}</td>`;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            let html = '';

                            html += '<div class="flex gap-2">'
                            if (access['navbar']['is_update'] == true) {
                                html += '<a href="' + window.location.href + '?edit=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="edit-btn flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-yellow-500 hover:bg-yellow-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="pencil" class="size-4"></i></a>';
                            }

                            if (access['navbar']['is_update'] == true) {
                                html += '<a href="' + window.location.href + '?delete=' + data['id'] + '" target="_blank" data-id="' + data['id'] + '" class="delete-data flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 remove-item-btn bg-slate-100 text-slate-500 hover:text-red-500 hover:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-custom-500/20 dark:hover:text-custom-500"><i data-lucide="trash-2" class="size-4"></i></a>';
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
                },
                buttons: access['navbar']['is_create'] ? [{
                    text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                    className: "text-white transition-all duration-200 ease-linear btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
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

            $("#basic_tables").on('click', '.edit-btn', function(e) {
                e.preventDefault();

                const drawer = document.getElementById("drawerEnd");
                const id = $(this).data('id');

                $.ajax({
                    url: 'navbar/edit/' + id,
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
                        document.getElementById('backDropDrawerMain').classList.remove('hidden');
                        document.body.classList.add("overflow-hidden");
                        drawer.classList.remove('hidden');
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
                        document.getElementById('backDropDiv').classList.remove('hidden');
                        document.getElementById('spinner').classList.remove('hidden');
                        fetch("navbar/" + id, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                document.getElementById('backDropDiv').classList.add('hidden');
                                document.getElementById('spinner').classList.add('hidden');
                                window.location.href = '/navbar';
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
                    url: 'navbar/edit/' + id,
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
                        document.getElementById('backDropDrawerMain').classList.remove('hidden');
                        document.body.classList.add("overflow-hidden");
                        drawer.classList.remove('hidden');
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
                        document.getElementById('backDropDiv').classList.remove('hidden');
                        document.getElementById('spinner').classList.remove('hidden');
                        fetch("navbar/" + id, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(data => {
                                document.getElementById('backDropDiv').classList.add('hidden');
                                document.getElementById('spinner').classList.add('hidden');
                                window.location.href = '/navbar';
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

            //LISTENER CLOSE DRAWER
            $('#drawer-add').on('click', '#btn-close-add', function(e) {
                e.preventDefault();

                window.location.href = "{{ route('navbar.view.data')}}";
            });

            $('#drawerEnd').on('click', '#btn-close-edit', function(e) {
                e.preventDefault();

                window.location.href = "{{ route('navbar.view.data')}}";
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
            function openDrawerAdd() {
                const drawer = document.getElementById('drawer-add');
                document.getElementById('backDropDrawerMain').classList.remove('hidden');
                document.body.classList.add("overflow-hidden");
                drawer.classList.remove('hidden');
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
                                                            <i data-lucide="${data.value}" class="stroke-2 text-gray-400 mr-2"></i>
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

                setTimeout(() => {
                    const iconsInChoices = elementChoices.closest('.choices').querySelectorAll('[data-lucide]');
                    lucide.createIcons(iconsInChoices);
                }, 0);
            }

            function listParent(level, tipe) {
                parentID.empty();
                parentIDEdit.empty();

                $.ajax({
                    url: '/navbar/list',
                    method: 'GET',
                    success: function(response) {
                        if (level == 2) {
                            response.data.forEach(function(parent) {
                                if (parent.level_sidebar == 1) {
                                    const option = new Option(parent.name, parent.sidebar_menu_id, false, false);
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
                                    const option = new Option(parent.name, parent.sidebar_menu_id, false, false);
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
        });
    </script>
    @endpush
</x-app-layout>