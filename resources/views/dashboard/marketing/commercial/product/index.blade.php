<x-app-layout>
    @section('title', 'Product')

       @push('page-css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">    
    @endpush

    <style>
        /* .choices__inner {
            padding-left: 4px !important;
        } */
        .form-input {
            padding-left: 15px;
        }

        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .choices__list {
            padding-left: 0px;
        }

        .choices {
            margin-bottom: 0 !important;
        }

        .clamp-1{            
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
        }

        .category-card{
            margin-bottom: 0;
        }


    </style>

    <div class="grid grid-cols-12 gap-6">
        <div id="div-stats" class="col-span-12 xl:col-span-3">
            <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] card">
                <div class="card-body p-3 flex flex-col ">
                    <div class="grid grid-cols-2 gap-6 mb-6">

                        @foreach ($categories as $stat)
                        <div class="card rounded-lg category-card">
                            <div class="card-body">
                                <h2 class="text-3xl font-bold text-slate-800">{{ $stat['amount'] }}</h2>
                                <p class="font-bold text-slate-600">{{ $stat['name'] }}</p>
                            </div>
                        </div>
                        @endforeach

                    </div>


                    <div class="flex flex-col gap-2 mb-8">
                        <h6 class="font-semibold text-lg bg-slate-100 rounded-md py-0.5 pl-2">Most Dealing Product</h6>
                        <ul class="space-y-4 pl-2 text-sm font-semibold gap-4 flex flex-col overflow-hidden">
                            @forelse($stats['most_dealing'] as $product)
                                  <li class="flex justify-between items-center gap-4">
        
                                    <span class="truncate min-w-0">{{ $product->name }}</span>

                                    <p class="texts-sm text-slate-500 whitespace-nowrap">{{ $product->deal_count }} Deals</p>

                                </li>
                            @empty
                            <li class="text-center text-slate-400">No data available.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h6 class=" font-semibold text-lg bg-slate-100 rounded-md py-0.5 pl-2">Most View Product</h6>
                        <ul class="space-y-4 pl-2 text-sm font-semibold gap-2 flex flex-col overflow-hidden">
                            @forelse($stats['most_viewed'] as $product)
                            <li class="flex justify-between items-center gap-4">
                                <span class="truncate min-w-0">{{ $product->name }}</span>
                                <span class="text-sm text-slate-500 whitespace-nowrap">{{ $product->view_count }} Views</span>
                            </li>
                            @empty
                            <li class="text-center text-slate-400">No data available.</li>
                            @endforelse
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div id="div-list" class="col-span-12 xl:col-span-9">
            <div class="card">
                <div class="card-body">
                    <table id="basic_tables" class="w-full display table-fixed">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 12%;">Product</th>
                                <th style="width: 10%;" class="text-center">Category</th>
                                <th style="width: 10%;" class="text-center">Status</th>                
                                <th style="width: 8%;" class="text-center">Version</th>
                                <th style="width: 12%;" class="text-center">Price</th>
                                <th style="width: 10%;">PIC</th>
                                <th style="width: 10%;">Created by</th>                           
                                <th style="width: 10%;">Updated by</th>
                                <th style="width: 8%;">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="drawer-add" drawer-end class="fixed inset-y-0 flex flex-col w-full md:w-2/3 lg:w-1/2 xl:w-2/5 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer dark:bg-zink-600 hidden">
        <form id="formAdd" class="flex flex-col h-full" method="POST" action="{{ route('commercial-product-add-data') }}" data-action-form-class="add" enctype="multipart/form-data">
            @csrf
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h4 id="drawer-add-title">Add Product</h4>
                <button type="button" class="text-slate-500 hover:text-slate-700" data-drawer-close="drawer-add"><i data-lucide="x" class="size-4"></i></button>
            </div>

            <div class="p-4 overflow-y-auto">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-1">
                        <label for="code_add" class="inline-block mb-2 text-base font-medium">Code <span class="text-red-400">*</span></label>
                        <input id="code_add" placeholder="Input Code" type="text" name="code" class="form-input mb-1 {{ $errors->has('code') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ old('code') }}">
                        @error('code')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="name_add" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400">*</span></label>
                        <input id="name_add" placeholder="Input Name" type="text" name="name" class="form-input mb-1 {{ $errors->has('name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ old('name') }}">
                        @error('name')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="version_add" class="inline-block mb-2 text-base font-medium">Version</label>
                        <input value="1.0" id="version_add" type="text" name="version" class="form-input mb-1 {{ $errors->has('version') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ old('version', '1.0') }}" placeholder="Input Version">
                        @error('version')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label for="category_add" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400">*</span></label>
                        <select name="category_product_id" id="category_add" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                            <option value="">Select category</option>
                            @foreach ($allCategories as $category)
                            <option value="{{ $category->id }}" {{ old('category_product_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->value1 }}</option>
                            @endforeach
                        </select>
                        @error('category_product_id')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="status_add" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400">*</span></label>
                        <select name="status_product_id" id="status_add" class="form-input border-slate-200 dark:border-zink-500">
                            <option value="">Select status</option>
                            @foreach ($allStatuses as $status)
                            <option value="{{ $status->id }}" {{ old('status_product_id') == $status->id ? 'selected' : '' }}>{{ $status->value1 }}
                            </option>
                            @endforeach
                        </select>
                        @error('status_product_id')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label for="bottom_price_add" class="inline-block mb-2 text-base font-medium">Bottom Price <span class="text-red-400">*</span></label>
                        <div class="flex items-center">
                            <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                            <input type="text" id="bottom_price_add" name="bottom_price" class="ltr:rounded-l-none rtl:rounded-r-none form-input mb-1 {{ $errors->has('bottom_price') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00" value="{{ old('bottom_price') }}">
                        </div>
                        @error('bottom_price')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="top_price_add" class="inline-block mb-2 text-base font-medium">Top Price <span class="text-red-400">*</span></label>
                        <div class="flex items-center">
                            <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                            <input type="text" id="top_price_add" name="top_price" class="ltr:rounded-l-none rtl:rounded-r-none form-input mb-1 {{ $errors->has('top_price') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00" value="{{ old('top_price') }}">
                        </div>
                        @error('top_price')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label for="pic_guid_add" class="inline-block mb-2 text-base font-medium">PIC <span class="text-red-400">*</span></label>
                        <select name="pic_guid" id="pic_guid_add" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                            <option value="">Select PIC</option>
                            @foreach ($users as $user)
                            <option value="{{ $user->guid }}" {{ old('pic_guid') == $user->guid ? 'selected' : '' }}>{{ $user->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('pic_guid')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="product_owner_add" class="inline-block mb-2 text-base font-medium">Product Owner <span class="text-red-400">*</span></label>
                        <select name="product_owner_guid" id="product_owner_add" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                            <option value="">Select Product Owner</option>
                            @foreach ($users as $user)
                            <option value="{{ $user->guid }}" {{ old('product_owner_guid') == $user->guid ? 'selected' : '' }}>{{ $user->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('product_owner_guid')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="team_members_add" class="inline-block mb-2 text-base font-medium">Team Members</label>
                        <select name="team_members[]" id="team_members_add" multiple class="form-input border-slate-200 dark:border-zink-500">
                            @foreach ($users as $user)
                            <option value="{{ $user->guid }}" {{ is_array(old('team_members')) && in_array($user->guid, old('team_members')) ? 'selected' : '' }}>
                                {{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('team_members')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="publish_date_add" class="inline-block mb-2 text-base font-medium">Publish Date</label>
                        <input id="publish_date_add" type="date" name="publish_date" placeholder="Select Date" class="form-input flatpickr-date border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" value="{{ old('publish_date') }}">
                        @error('publish_date')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="description_add" class="inline-block mb-2 text-base font-medium">Description</label>
                        <textarea id="description_add" name="description" class="form-input mb-1 {{ $errors->has('description') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" rows="3" placeholder="Input Description">{{ old('description') }}</textarea>
                        @error('description')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="url_demo_add" class="inline-block mb-2 text-base font-medium">Demo URL</label>
                        <input id="url_demo_add" type="url" name="url_demo" class="form-input mb-1 {{ $errors->has('url_demo') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Demo URL" value="{{ old('url_demo') }}">
                        @error('url_demo')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label for="username_demo_add" class="inline-block mb-2 text-base font-medium">Demo Username</label>
                        <input id="username_demo_add" type="text" name="username_demo" class="form-input mb-1 {{ $errors->has('username_demo') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Demo Username" value="{{ old('username_demo') }}">
                        @error('username_demo')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="password_demo_add" class="inline-block mb-2 text-base font-medium">Demo Password</label>
                        <input id="password_demo_add" type="text" name="password_demo" class="form-input mb-1 {{ $errors->has('password_demo') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Demo Password">
                        @error('password_demo')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label for="url_video_add" class="inline-block mb-2 text-base font-medium">Video URL</label>
                        <input id="url_video_add" type="url" name="url_video" class="form-input mb-1 {{ $errors->has('url_video') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Video URL" value="{{ old('url_video') }}">
                        @error('url_video')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="url_image_add" class="inline-block mb-2 text-base font-medium">Photo URL</label>
                        <input id="url_image_add" type="url" name="url_image" class="form-input mb-1 {{ $errors->has('url_image') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Photo URL" value="{{ old('url_image') }}">
                        @error('url_image')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="deck_file_add" class="inline-block mb-2 text-base font-medium">Deck (PDF) <span class="text-red-400">*</span></label>
                        <input id="deck_file_add" type="file" name="deck_file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" accept=".pdf">
                        @error('deck_file')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 p-4 mt-auto">
                <button type="button" data-drawer-close="drawer-add" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50 btn-back-card">Cancel</button>
                <button type="submit" id="buttonAdd" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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
    
    <div id="drawer-edit" drawer-end class="fixed inset-y-0 flex flex-col w-full md:w-2/3 lg:w-1/2 xl:w-2/5 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer dark:bg-zink-600 hidden">
        <form id="formEdit" class="flex flex-col h-full" method="POST" action="{{ route('commercial-product-edit-data') }}" enctype="multipart/form-data" data-action-form-class="edit">
            @csrf
            @method('PUT')
            
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h4 id="drawer-edit-title-drawer">Edit Product</h4>
                <button type="button" class="text-slate-500 hover:text-slate-700" data-drawer-close="drawer-edit"><i data-lucide="x" class="size-4"></i></button>
            </div>
            <div class="p-4 overflow-y-auto">
                <input type="hidden" id="guid_edit" name="guid_edit">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-1">
                        <label for="code_edit" class="inline-block mb-2 text-base font-medium">Product Code<span class="text-red-400">*</span></label>
                        <input id="code_edit" type="text" name="code_edit" class="form-input mb-1 {{ $errors->has('code_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ old('code_edit') }}">
                        @error('code_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="name_edit" class="inline-block mb-2 text-base font-medium">Product Name <span class="text-red-400">*</span></label>
                        <input id="name_edit" type="text" name="name_edit" class="form-input mb-1 {{ $errors->has('name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name" value="{{ old('name_edit') }}">
                        @error('name_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="version_edit" class="inline-block mb-2 text-base font-medium">Version</label>
                        <input id="version_edit" type="text" name="version_edit" class="form-input mb-1 {{ $errors->has('version_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Version" value="{{ old('version_edit') }}">
                        @error('version_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="category_edit" class="inline-block text-base font-medium">Category <span class="text-red-400">*</span></label>
                        <select name="category_product_id_edit" id="category_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                            <option value="">Select a category</option>
                            @foreach($allCategories as $category)
                            <option value="{{ $category->id }}" {{ old('category_product_id_edit') == $category->id ? 'selected' : '' }}>{{ $category->value1 }}</option>
                            @endforeach
                        </select>
                        @error('category_product_id_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="status_edit" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400">*</span></label>
                        <select name="status_product_id_edit" id="status_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                            <option value="">Select a status</option>
                            @foreach($allStatuses as $status)
                            <option value="{{ $status->id }}" {{ old('status_product_id_edit') == $status->id ? 'selected' : '' }}>{{ $status->value1 }}</option>
                            @endforeach
                        </select>
                        @error('status_product_id_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="bottom_price_edit" class="inline-block mb-2 text-base font-medium">Bottom Price <span class="text-red-400">*</span></label>
                        <div class="flex items-center">
                            <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                            <input type="text" id="bottom_price_edit" name="bottom_price_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input mb-1 {{ $errors->has('bottom_price_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00" value="{{ old('bottom_price_edit') }}">
                        </div>
                        @error('bottom_price_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="top_price_edit" class="inline-block mb-2 text-base font-medium">Top Price <span class="text-red-400">*</span></label>
                        <div class="flex items-center">
                            <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                            <input type="text" id="top_price_edit" name="top_price_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input mb-1 {{ $errors->has('top_price_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00" value="{{ old('top_price_edit') }}">
                        </div>
                        @error('top_price_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="pic_guid_edit" class="inline-block mb-2 text-base font-medium">PIC</label>
                        <select name="pic_guid_edit" id="pic_guid_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                            <option value="">Select a PIC</option>
                            @foreach($users as $user)
                            <option value="{{ $user->guid }}" {{ old('pic_guid_edit') == $user->guid ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('pic_guid_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="product_owner_edit" class="inline-block mb-2 text-base font-medium">Product Owner</label>
                        <select name="product_owner_guid_edit" id="product_owner_edit" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                            <option value="">Select Product Owner</option>
                            @foreach($users as $user)
                            <option value="{{ $user->guid }}" {{ old('product_owner_guid_edit') == $user->guid ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('product_owner_guid_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="team_members_edit" class="inline-block mb-2 text-base font-medium">Team Members</label>
                        <select name="team_members_edit[]" id="team_members_edit" multiple class="form-input border-slate-200 dark:border-zink-500 choices__input z-50">
                            @foreach($users as $user)
                            <option value="{{ $user->guid }}" {{ is_array(old('team_members_edit')) && in_array($user->guid, old('team_members_edit')) ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('team_members_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="publish_date_edit" class="inline-block mb-2 text-base font-medium">Publish Date</label>
                        <input id="publish_date_edit" type="date" name="publish_date_edit" class="form-input flatpickr-date border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Select Date" value="{{ old('publish_date_edit') }}">
                        @error('publish_date_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                        <textarea id="description_edit" name="description_edit" class="form-input mb-1 {{ $errors->has('description_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" rows="3" placeholder="Input Description"></textarea>
                        @error('description_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="url_demo_edit" class="inline-block mb-2 text-base font-medium">Demo URL</label>
                        <input id="url_demo_edit" type="url" name="url_demo_edit" class="form-input mb-1 {{ $errors->has('url_demo_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Demo URL" value="{{ old('url_demo_edit') }}">
                        @error('url_demo_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="username_demo_edit" class="inline-block mb-2 text-base font-medium">Demo Username</label>
                        <input id="username_demo_edit" type="text" name="username_demo_edit" class="form-input mb-1 {{ $errors->has('username_demo_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Demo Username" value="{{ old('username_demo_edit') }}">
                        @error('username_demo_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="password_demo_edit" class="inline-block mb-2 text-base font-medium">Demo Password</label>
                        <input id="password_demo_edit" type="text" name="password_demo_edit" class="form-input mb-1 {{ $errors->has('password_demo edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Demo Password" value="{{ old('password_demo_edit') }}">
                        @error('password_demo_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="url_video_edit" class="inline-block mb-2 text-base font-medium">Video URL</label>
                        <input id="url_video_edit" type="url" name="url_video_edit" class="form-input mb-1 {{ $errors->has('url_video_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Video URL" value="{{ old('url_video_edit') }}">
                        @error('url_video_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1">
                        <label for="url_image_edit" class="inline-block mb-2 text-base font-medium">Image URL</label>
                        <input id="url_image_edit" type="url" name="url_image_edit" class="form-input mb-1 {{ $errors->has('url_image_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Image URL" value="{{ old('url_image_edit') }}">
                        @error('url_image_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="deck_file_edit" class="inline-block mb-2 text-base font-medium">Deck<span class="text-red-400">*</span></label>
                        <input id="deck_file_edit" type="file" name="deck_file_edit" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" accept=".pdf" placeholder="Input Deck" value="{{ old('deck_file_edit') }}">
                        <div class="flex items-center gap-3" id="deck-preview-wrapper-edit" style="display: none;">
                            <a href="#" id="deck-preview-link-edit" target="_blank" class="flex flex-col items-center text-blue-600 text-sm leading-none">
                                <i id="file-icon" class="mt-2 block text-2xl leading-none mb-0"></i>
                                <p id="file-name" class="mt-1 block text-center text-sm leading-none break-all mt-0"></p>
                            </a>
                        </div>
                        @error('deck_file_edit')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2 p-4 mt-auto">
                <button type="button" data-drawer-close="drawer-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50 btn-back-card">Cancel</button>
                <button type="submit" id="buttonEdit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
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

    <div id="filter-modal" modal-center
        class="fixed flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Filtering Data</h5>
                <button data-modal-close="filter-modal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500 dark:text-zink-200 dark:hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                    <div class="xl:col-span-12">
                        <div>
                            <label for="product_owner_filter" class="inline-block mb-2 text-base font-medium">Product Owner</label>
                            <select value="{{ old('product_owner_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="product_owner_filter" id="product_owner_filter">
                                <option value="">- No selected -</option>
                                @foreach($users as $item)
                                <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="pic_filter" class="inline-block mb-2 text-base font-medium">PIC</label>
                            <select value="{{ old('pic_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="pic_filter" id="pic_filter">
                                <option value="">- No selected -</option>
                                @foreach($users as $item)
                                <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="category_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                            <select value="{{ old('category_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_filter" id="category_filter">
                                <option value="">- No selected -</option>
                                @foreach($allCategories as $category)
                                <option value="{{ $category->id }}">{{ $category->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="xl:col-span-12">
                        <div>
                            <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                            <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                <option value="">- No selected -</option>
                                @foreach($allStatuses as $item)
                                <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>                    
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                <button type="reset" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-500 dark:hover:bg-zink-500 dark:border-zink-500 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
            </div>
        </div>
    </div>

    @push('page-js')
        <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
        <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

        <script>
            $(document).ready(function() {

                // Variables
                var access = <?php echo json_encode(session('permission_access')); ?>;
                const urlParams = new URLSearchParams(window.location.search);                
                const addDatePicker = flatpickr("#publish_date_add", {   altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d", });
                const editDatePicker = flatpickr("#publish_date_edit", {       altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d", });
                
                const failedDataInsert = <?php echo json_encode(session('data_failed_insert_product')); ?>;
                const failedDataEdit = <?php echo json_encode(session('data_failed_edit_product')); ?>;

                // Initiate Table
                initialDataTable(true);                
                actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
                actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('commercial-product-view-data') }}");
                
                
                // Formatting and Decoration            
                inputDecimal('bottom_price_add')
                inputDecimal('bottom_price_edit')
                inputDecimal('top_price_add')
                inputDecimal('top_price_edit')

                coloringCategory();

                // Url action based
                if (urlParams.has("delete")) {
                    const guid = urlParams.get("delete");
                    swal("{{ route('commercial-product-view-data') }}", guid);
                }

                if (urlParams.has("add")) {
                    openDrawerAdd();
                }

                if(urlParams.has("edit")){
                    const guid = urlParams.get("edit");
                    editData(guid);
                }
                    
                // Populate Form input with the old value
                failedEdit();
                failedInsert();

                // Submit button on Filter modal
                $('#apply-filter').on('click', function(e) {
                    toggleElementState('filter-modal', false, null);
                    initialDataTable(true);
                });

                // Reset all the filter choices but not closing the modal
                $('#reset-filter').on('click', function(e) {
                    e.preventDefault();
                    renderChoices('pic_filter', 'Select PIC', true, null);
                    renderChoices('category_filter', 'Select Category', true, null);
                    renderChoices('product_owner_filter', 'Select Project Owner', true, null);
                    renderChoices('status_filter', 'Select Status', true, null)
                });


                //Initilize function                
                function initialDataTable(isFilter) {
                    const url = "{{ route('commercial-product-datatable-data') }}";
                    const filters = ['pic', 'category', 'status', 'product_owner'];
                    const columns = [
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: false,
                        className: "text-center"
                    }, 	
                    {
                        data: 'name',
                        name: 'name',
                        orderable: false,
                        searchable: false,                    
                        render: function(data, type,row) {
                            let html = '<div class="grow">';
                            html += '<h6 class="truncate">' + row.name + '</h6>';
                            html += '<p class="text-slate-400 dark:text-slate-200">' + row.code + '</p>'; 
                            html += '</div>';
                            return html;
                        }
                    }, 
                    {
                        data: null,                        
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const categoryData =  data['category'];
                            const iconData = categoryData['icon'];
                            const nameData = categoryData['value1'];
                            const textColorData = categoryData['value2'];
                            const backgroundColorData = categoryData['value3'];
                            let html = `<div class="flex w-full items-center justify-center">`

                            html +=  (!backgroundColorData && iconData) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex flex-shrink items-center status"><i data-lucide="' + iconData + '" class="size-3 mr-1.5"></i>' + nameData + '</span>' : (!backgroundColorData && !iconData) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + nameData + '</span>' : (backgroundColorData && iconData) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + backgroundColorData + '; color:' + textColorData + '"><i data-lucide="' + iconData + '" class="size-3 mr-1.5"></i>' + nameData + '</span>' : (backgroundColorData && !iconData) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + backgroundColorData + '; color:' + textColorData + '">' + nameData + '</span>' : '-';

                            html += "</div>"

                            return html
                        }
                    }, 
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                             const statusData =  data['status'];
                            const iconData = statusData['icon'];
                            const nameData = statusData['value1'];
                            const textColorData = statusData['value2'];
                            const backgroundColorData = statusData['value3'];

                            let html = `<div class="flex w-full items-center justify-center">`

                            html += (!backgroundColorData && iconData) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + iconData + '" class="size-3 mr-1.5"></i>' + nameData + '</span>' : (!backgroundColorData && !iconData) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + nameData + '</span>' : (backgroundColorData && iconData) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + backgroundColorData + '; color:' + textColorData + '"><i data-lucide="' + iconData + '" class="size-3 mr-1.5"></i>' + nameData + '</span>' : (backgroundColorData && !iconData) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + backgroundColorData + '; color:' + textColorData + '">' + nameData + '</span>' : '-';

                            html += "</div>"
                            return html;
                        }
                    }, 
                    {
                        data: 'version',
                        name: 'version',
                        orderable: false,
                        searchable: false
                    }, 
                    {
                        data: 'price',
                        name: 'price',
                        orderable: false,
                        searchable: false,
                          render: function(data, type, row) {
                            const formatPrice = (value) => {
                                const number = parseFloat(value);

                                if (isNaN(number)) {
                                    return '0,00'; 
                                }

                                return number.toLocaleString('id-ID', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            };                                              
                            return `
                                <div class="flex flex-col gap-2 items-center">
                                    <span>Rp. ${row.bottom_price ? formatPrice(row.bottom_price) : 0}</span>
                                    to
                                    <span>Rp. ${row.top_price ? formatPrice(row.top_price) : 0}</span>
                                </div>
                            `;
                        }
                    }, 
                    {
                        data: 'pic_name',
                        name: 'pic.name',
                        orderable: false,
                        searchable: false
                    }, 
                    {
                        data: 'created_by_name',
                        name: 'created_by',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            let html = '<div class="grow">';
                            html += '<p class="truncate">' + data + '</h6>';
                            html += '<p class="text-slate-400 dark:text-slate-200 whitespace-normal break-words">' + formatDate(row.created_at) + '</p>'; 
                            html += '</div>';

                            return html;
                        }
                    }, 
                    {
                        data: 'updated_by_name',
                        name: 'updated_at',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            let html = '<div class="grow">';
                            html += '<p class="truncate">' + row.updated_by_name + '</h6>';
                            html += '<p class="text-slate-400 dark:text-slate-200 whitespace-normal break-words">' + formatDate(row.updated_at) + '</p>'; 
                            html += '</div>';

                            return html;
                        }
                    }, 

                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            let detailUrl = `{{ route('commercial-product-detail-data', ['guid' => ':guid']) }}`.replace(':guid', row['guid']);
                            let html = `<div class="relative dropdown">
                                <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-lucide="more-horizontal" class="size-3"></i>
                                </button>
                                <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;
                            
                            if (access["marketing-commercial-product"].is_read) {
                                html += `<li><a href="${detailUrl}" class="block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview</a></li>`;
                            }
                            if (access["marketing-commercial-product"].is_update) {
                                html += `<li><a href="#" data-guid="${row['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit</a></li>`;
                            }
                            if (access["marketing-commercial-product"].is_delete) {
                                html += `<li><a href="#" data-guid="${row['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete</a></li>`;
                            }
                            html += `</ul></div>`;
                            return html;
                        }
                    }];

                    let button = [];
                    if (access["marketing-commercial-product"].is_create) {
                        button.push({
                            text: `<a href="#" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>`,
                            className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                            action: function(e, dt, node, config) {
                                openDrawerAdd();
                            }
                        });
                    }

                    let toolButtons = [];
                    toolButtons.push({
                        text: '<i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span>',
                        className: "btn-dt-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300",
                        action: function() {
                            openFilterModal();
                        }
                    });

                    loadDataTableWithFilter({
                        tableId: '#basic_tables',
                        ajaxUrl: url,
                        columns: columns,
                        filters: filters,
                        button: button,
                        toolButtons: toolButtons,
                        isFilter: isFilter,
                    });
                }
                
                function loadDataTableWithFilter({
                    tableId = '#basic_tables',
                    ajaxUrl,
                    filters = [],
                    columns = [],
                    toolButtons = [],
                    button = [],
                    guid,
                    isFilter
                }) {
                    if ($.fn.DataTable.isDataTable(tableId)) {
                        $(tableId).DataTable().destroy();
                    }

                    const controlsContainer = $('#datatable-controls-container');
                    controlsContainer.empty().html(`
                        <div class="dt-controls-wrapper flex flex-col md:flex-row justify-between items-center mb-4">
                            <div class="dt-left-actions flex items-center gap-2"></div>
                            <div class="dt-right-actions flex items-center gap-2"></div>
                        </div>
                    `);

                    $(tableId).DataTable({
                    destroy: true,
                        processing: true,
                        serverSide: true,
                        paging: true,
                        order: [],
                        autoWidth: true,
                        scrollCollapse: true,
                        paging : true,
                        autoHeight : true,
                        info : false,
                        ajax: {
                            url: ajaxUrl,
                            type: 'GET',
                            data: function (d) {
                                const filterData = {};
                                
                                filters.forEach(id => {
                                    filterData[id] = isFilter ? $(`#${id}_filter`).val() : null;
                                });
                                return Object.assign({}, d, filterData, {
                                    search: d.search.value,
                                    id: guid,
                                    draw: d.draw,
                                    start: d.start,
                                    length: d.length,
                                });
                            },
                            dataSrc: function (json) {
                                return json.data;
                            }
                        },
                        columns: columns,
                        drawCallback: function () {
                            lucide.createIcons();
                        },
                        dom:'<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end" <"#excelWrapper"> B>> t<"flex justify-between items-center"ip>>',
                        buttons:button,
                        initComplete: function () {
                            $('#division_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                            
                            const tableWrapper = $(this.api().table().container());
                            const searchContainer = tableWrapper.find('.dataTables_filter');

                            searchContainer.find('.dt-tool-btn').remove();
                            
                            toolButtons.forEach(btnDef => {
                                const btn = $(`<button class="${btnDef.className} mb-4 dt-tool-btn">${btnDef.text}</button>`);
                                btn.on('click', (e) => {
                                    e.preventDefault();
                                    btnDef.action(e, this, btn, btnDef);
                                });
                                searchContainer.addClass('flex items-center gap-2').append(btn);
                            });

                            const filterWrapper = $(`<div id="listFilterBtnWrapper"></div>`);
                            searchContainer.append(filterWrapper);

                            $('.dataTables_filter label').contents().filter(function () {
                                return this.nodeType === 3;
                            }).remove();


                            $('.dataTables_filter input')
                                .wrap('<div class="relative xl:w-3/6"></div>')
                                .attr('placeholder', 'Search')
                                .addClass('pl-12 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500')
                                .before(`
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <path d="m21 21-4.3-4.3"></path>
                                        </svg>
                                    </div>
                                `);
                            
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

                            handleFilter();
                        
                        },
                        displayLength: 10,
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

                    function handleFilter(){
                        if (isFilter) {
                            if (filters.length > 0) {
                                let listFilter = [];

                                filters.forEach(id => {
                                    if ($(`#${id}_filter`).length) {
                                    }
                                    if ($(`#${id}_filter`).val()) {
                                        listFilter.push($(`#${id}_filter option:selected`).text());
                                    }
                                })

                                if (listFilter.length > 0) {
                                    
                                    $("#listFilterBtnWrapper").html(`
                                        <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center p-2 border border-purple-200 bg-white rounded-md">
                                        </div>
                                    `);

                                    listFilter.forEach(function (item) {
                                        $("#listFilterContainer").append(`
                                            <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">
                                                ${item}
                                            </span>
                                        `);
                                    });
                                    $('#listFilterBtnWrapper').addClass('mb-4 inline-block');
                                } else {
                                    $("#listFilterBtnWrapper").html('');
                                    $('#listFilterBtnWrapper').removeClass('mb-4');
                                }
                            }
                        }
                    }
                }

                // Error function
                function failedInsert(){
                    if(failedDataInsert){
                        $('#code_add').val(failedDataInsert['code']);
                        $('#name_add').val(failedDataInsert['name']);
                        $('#version_add').val(failedDataInsert['version']);
                        $('#bottom_price_add').val(failedDataInsert['bottom_price']);
                        $('#top_price_add').val(failedDataInsert['top_price']);
                        $('#description_add').val(failedDataInsert['description']);
                        $('#url_demo_add').val(failedDataInsert['url_demo']);
                        $('#username_demo_add').val(failedDataInsert['username_demo']);
                        $('#password_demo_add').val(failedDataInsert['password_demo']);
                        $('#url_image_add').val(failedDataInsert['url_image']);
                        $('#url_video_add').val(failedDataInsert['url_video']);
                        
                        $('#deck_file_add').val(failedDataInsert['deck_file']);

                        renderChoices('category_add', 'Select Category', false, failedDataInsert['category_product_id']);
                        renderChoices('status_add', 'Select Status', false, failedDataInsert['status_product_id']);
                        renderChoices('pic_guid_add', 'Select PIC', false, failedDataInsert['pic_guid']);
                        renderChoices('product_owner_add', 'Select Product Owner', false, failedDataInsert['product_owner_guid']);
                        renderChoices('team_members_add', 'Select Team Members', true, failedDataInsert['team_members']);

                        if (failedDataInsert['publish_date']) {
                            const addDatePicker = flatpickr("#publish_date_add", {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d"
                            });
                            addDatePicker.setDate(failedDataInsert['publish_date']);
                        }

                        // Open the drawer
                        toggleElementState('drawer-add', true, 0);
                    }
                }

                function failedEdit(){
                    if(failedDataEdit){
                        $('#guid_edit').val(failedDataEdit['guid_edit']);
                        $('#code_edit').val(failedDataEdit['code_edit']);
                        $('#name_edit').val(failedDataEdit['name_edit']);
                        $('#version_edit').val(failedDataEdit['version_edit']);
                        $('#bottom_price_edit').val(failedDataEdit['bottom_price_edit']);
                        $('#top_price_edit').val(failedDataEdit['top_price_edit']);
                        $('#description_edit').val(failedDataEdit['description_edit']);
                        $('#url_demo_edit').val(failedDataEdit['url_demo_edit']);
                        $('#username_demo_edit').val(failedDataEdit['username_demo_edit']);
                        $('#password_demo_edit').val(failedDataEdit['password_demo_edit']);
                        $('#url_image_edit').val(failedDataEdit['url_image_edit']);
                        $('#url_video_edit').val(failedDataEdit['url_video_edit']);                        
                        $('#deck_file_edit').val(failedDataEdit['deck_file_edit']);

                        renderChoices("category_edit", 'Select Category', false, failedDataEdit['category_product_id_edit']);
                        renderChoices("status_edit", 'Select Status', false, failedDataEdit['status_product_id_edit']);
                        renderChoices("pic_guid_edit", 'Select PIC', false, failedDataEdit['pic_guid_edit']);
                        renderChoices("product_owner_edit", 'Select Product Owner', false, failedDataEdit['product_owner_guid_edit']);
                        renderChoices("team_members_edit", 'Select Team Members', true, failedDataEdit['team_members_edit']);
                        
                        if (failedDataEdit['publish_date_edit']) {
                            const editDatePicker = flatpickr("#publish_date_edit", {
                                altInput: true,
                                altFormat: "d M Y",
                                dateFormat: "Y-m-d"
                            });
                            editDatePicker.setDate(failedDataEdit['publish_date_edit']);
                        }
                
                        // Open the drawer
                        toggleElementState('drawer-edit', true, 0);
                    }
                }

                // Open Drawer function
                // Create Drawer
                function openDrawerAdd() {
                    $('#formAdd')[0].reset();
                    $('#drawer-add-title').text('Add New Product');
                    renderChoices("pic_guid_add", "Select PIC", false, null);
                    renderChoices("category_add", "Select Category", false, null);
                    renderChoices("status_add", 'Select Status', false, null)
                    renderChoices("product_owner_add", "Select Product Owner", false, null);
                    renderChoices("team_members_add", 'Select Team Members', true, null);
                    addDatePicker.clear();      
                    toggleElementState('drawer-add', true);
                }

                // Edit Drawer                
                function editData(guid) {
                    const url = `{{ route('commercial-product-data', ['guid' => ':guid']) }}`.replace(':guid', guid);
                    $.get(url, function(response) {
                        const data = response.data || response;

                        console.log("Data:" , data);
                        
                        $('#guid_edit').val(data.guid);
                        $('#name_edit').val(data.name);
                        $('#code_edit').val(data.code);
                        $('#version_edit').val(data.version);

                        $('#bottom_price_edit').val(formatDecimal(data.bottom_price));
                        $('#top_price_edit').val(formatDecimal(data.top_price));

                        if (data.publish_date) { 
                            editDatePicker.setDate(data.publish_date); } 
                        else {
                             editDatePicker.clear(); 
                        }

                        $('#description_edit').val(data.description);
                        $('#url_demo_edit').val(data.url_demo);
                        $('#username_demo_edit').val(data.username_demo);
                        $('#password_demo_edit').val(data.password_demo);
                        $('#url_video_edit').val(data.url_video);
                        $('#url_image_edit').val(data.url_image);

                        if(data.deck_file_url) {                            
                            const fileName = data.deck_file_url.split('/').pop();
                            const extension = data.deck_file_url.split('.').pop().toLowerCase();

                            $('#deck-preview-wrapper-edit').show();
                            $('#deck-preview-link-edit').attr('href', data.deck_file_url)
                            $('#file-name').text(fileName);                        
                            if (extension == 'pdf') {
                                $('#file-icon').addClass('ri-file-pdf-2-line text-2xl leading-none align-middle');
                            } else if (extension == 'xlsx') {
                                $('#file-icon').addClass('ri-file-excel-2-line leading-none align-middle');
                            } else if (extension == 'doc' || extension == 'docx') {
                                $('#file-icon').addClass('ri-file-word-2-line leading-none align-middle');
                            }

                        } else {                        
                            $('#deck-preview-wrapper-edit').hide()                            
                        }

                        renderChoices("pic_guid_edit", 'Select PIC', false, data.pic_guid);
                        renderChoices("category_edit", 'Select Category', false, data.category_product_id);
                        renderChoices("status_edit", 'Select Status', false, data.status_product_id);
                        renderChoices("product_owner_edit", 'Select Product Owner', false, data.product_owner_guid);
                        renderChoices("team_members_edit", 'Select Team Members', true, data.team_member_guid);

                        toggleElementState('drawer-edit', true, 0);
                    });
                }

                // Filter Drawer                        
                function openFilterModal() {
                    renderChoices("pic_filter", 'Select PIC', true, $('#pic_filter').val());
                    renderChoices("category_filter", 'Select Category', true, $('#category_filter').val());
                    renderChoices('product_owner_filter', 'Select Project Owner', true, $('#product_owner_filter').val());
                    renderChoices('status_filter', 'Select Status', true, $('#status_filter').val());
                    toggleElementState('filter-modal', true, 0);
                }

                // Helper function

                // Format decimal into shape of {x.xxx.xxx,00}, example : 23.600.000,00
                function formatDecimal(numberValue) {
                    if (numberValue === null || numberValue === undefined || numberValue === '') {
                        return '';
                    }

                    let valueStr = String(numberValue).replace('.', ',');

                    let parts = valueStr.split(',');
                    let integerPart = parts[0];
                    let decimalPart = parts[1] || '';

                    integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                    if (decimalPart.length === 0) {
                        decimalPart = '00';
                    } else if (decimalPart.length === 1) {
                        decimalPart += '0';
                    }

                    return `${integerPart},${decimalPart}`;
                }

                // Generate a light color for Category on the left section                
                function coloringCategory() {
                    const cards = document.querySelectorAll('.category-card');
                    if (cards.length > 0) {
                        const colors = generateLightColor(cards.length);
                        cards.forEach((card, index) => {
                            card.style.backgroundColor = colors[index];
                        });
                    }
                }
                
                // Format Date into {DD MMM YYYY}, example: 26 Aug 2025
                function formatDate(dateString) {
                    if (!dateString) return '—';
                    const date = new Date(dateString);
                    const day = String(date.getDate()).padStart(2, '0');
                    const month = date.toLocaleString('default', { month: 'short' });
                    const year = date.getFullYear();
                    return `${day} ${month} ${year}`;
                }



                window.editData = editData;
            });
        </script>
    @endpush
</x-app-layout>
