<x-app-layout>
    @section('title', 'Product')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        table.dataTable thead th {
            height: auto !important;
            padding-top: 0.60rem;
            padding-bottom: 0.60rem;
            white-space: normal;
        }

        .choices {
            margin-bottom: 0 !important;
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                        <div class="card-body rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="grow">
                                    <div class="relative">
                                        <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data-[topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                            placeholder="Search" autocomplete="off">
                                        <i data-lucide="search"
                                            class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                    </div>
                                </div>
                                <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                                @php
                                $access = session('permission_access');
                                @endphp
                                @if ($access['human-resource-product']['is_create'])
                                <a id="btnAddData" data-action-class="add" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg w-full">
                            <div class="flex space-x-2">
                                <div id="listFilterBtnWrapper"></div>
                            </div>
                            <table id="basic_tables" class="table-data w-full display hover group">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 50px;">NO</th>
                                        <th>NAME</th>
                                        <th style="width: 30%">CATEGORY</th>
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
            </div>
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20 flex items-center gap-2">
                        <div class="card-body rounded-lg flex items-center justify-between w-full">
                            <div class="flex justify-start">
                                <h5 id="header">Analytics</h5>
                            </div>
                            <div id="div-back" class="hidden flex justify-end">
                                <button id="btnBack" data-action-class="cancel" class="flex items-center text-custom-500 hover:text-custom-800 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></button>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg w-full">
                            <div id="div-dashboard" class="flex flex-col h-full">
                                <div class="grid grid-cols-12 md:col-span-12 mb-9">
                                    <div class="col-span-12 md:col-span-12 flex flex-col">
                                        Category
                                        <div id="categoryChart" class="apex-charts w-full h-full" data-chart-colors='["bg-orange-500"]' dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                            <div id="div-add" class="hidden">
                                <form id="formAdd" class="flex flex-col h-full" action="{{ route('product-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12">
                                        <div class="xl:col-span-12 md:col-span-2">
                                            <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image">
                                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                    <input id="profile-img-file-input" name="url_image" type="file" class="hidden profile-img-file-input" data-change-image="add">
                                                    <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                    </label>
                                                </div>
                                            </div>
                                            <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                                            @error('url_image')
                                            <span class="flex items-center justify-center text-sm text-red-400 error">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Code<span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('code') }}" id="code" type="text" name="code" class="form-input mb-1 {{ $errors->has('code') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                                @error('code')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <label for="email" class="inline-block mb-2 text-base font-medium">Name<span class="text-red-400 ">*</span></label>
                                            <input type="text" name="product_name" value="{{ old('product_name') }}" id="product_name" class="form-input {{ $errors->has('product_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                            @error('product_name')
                                            <span class="text-sm text-red-400 error">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <div>
                                                <label for="product_category" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('product_category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="product_category" id="product_category">
                                                    @foreach($categories as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('product_category')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Basic Price</label>
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                    <input type="text" id="basic_price" name="basic_price" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                </div>
                                                @error('basic_price')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Advance Price</label>
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                    <input type="text" id="advance_price" name="advance_price" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                </div>
                                                @error('advance_price')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Enterprise Price</label>
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                    <input type="text" id="enterprise_price" name="enterprise_price" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                </div>
                                                @error('enterprise_price')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <div>
                                                <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                                                <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="5"></textarea>
                                                @error('description')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelAdd" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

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
                                <form id="formEdit" class="flex flex-col h-full" action="{{ route('product-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-9">
                                        <div class="xl:col-span-12 md:col-span-2">
                                            <div class="mb-1 relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                                <img src="data:image/jpeg;base64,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" alt="" class="object-cover w-full h-full rounded-full user-profile-image-edit">
                                                <div class="div-inisial-edit hidden flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950"><label id="labelInisialEdit"></label></div>
                                                <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                    <input id="profile-img-file-input-edit" name="url_image_edit" type="file" class="hidden profile-img-file-input-edit" data-change-image="edit">
                                                    <label for="profile-img-file-input-edit" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                                        <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                    </label>
                                                </div>
                                            </div>
                                            <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                                            @error('url_image_edit')
                                            <span class="flex items-center justify-center text-sm text-red-400 error">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Code<span class="text-red-400 ">*</span></label>
                                                <input value="{{ old('code_edit') }}" id="code_edit" type="text" name="code_edit" class="form-input mb-1 {{ $errors->has('code_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                                <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Code">
                                                @error('code_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <label for="email" class="inline-block mb-2 text-base font-medium">Name<span class="text-red-400 ">*</span></label></label>
                                            <input type="text" name="product_name_edit" value="{{ old('product_name_edit') }}" id="product_name_edit" class="form-input mb-1 {{ $errors->has('product_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                            @error('product_name_edit')
                                            <span class="text-sm text-red-400 error">{{ $message }}</span>
                                            @endError
                                        </div>
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <div>
                                                <label for="product_category_edit" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                                <select value="{{ old('product_category_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="product_category_edit" id="product_category_edit">
                                                    @foreach($categories as $item)
                                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                    @endforeach
                                                </select>
                                                @error('product_category_edit')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Basic Price</label>
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                    <input type="text" id="basic_price_edit" name="basic_price_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                </div>
                                                @error('basic_price_edit')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Advance Price</label>
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                    <input type="text" id="advance_price_edit" name="advance_price_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                </div>
                                                @error('advance_price_edit')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4">
                                            <div>
                                                <label for="name" class="inline-block mb-2 text-base font-medium">Enterprise Price</label>
                                                <div class="flex items-center">
                                                    <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                    <input type="text" id="enterprise_price_edit" name="enterprise_price_edit" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="00.00">
                                                </div>
                                                @error('enterprise_price_edit')
                                                <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                @endError
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_edit" name="description_edit" rows="5"></textarea>
                                            @error('description_edit')
                                            <span class="text-sm text-red-400 error">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" id="cancelEdit" data-action-class="cancel" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">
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
                                    <div class="xl:col-span-6 flex items-center">
                                        <div class="ml-2 flex flex-col justify-center items-start">
                                            <h5 id="name_view" class="mb-1"></h5>
                                            <div class="flex space-x-2">
                                                <label id="office_view" class="text-slate-400"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6 flex flex-col justify-center items-center border-l border-gray-300 pl-5">
                                        <div class="flex w-full">
                                            <div class="text-slate-400 mr-2 w-14">Code:</div>
                                            <label id="code_view">-</label>
                                        </div>
                                        <div class="flex w-full mt-2">
                                            <div class="text-slate-400 mr-2 w-16">Status:</div>
                                            <div id="status_view">-</div>
                                        </div>
                                        <div class="flex w-full mt-2">
                                            <div class="text-slate-400 mr-2 w-16">Pic:</div>
                                            <div id="pic_view">-</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                    <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium mt-4">
                                        General Information
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Company</div>
                                        <label id="company_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Client</div>
                                        <label id="client_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Network</div>
                                        <label id="network_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Category</div>
                                        <label id="category_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Type</div>
                                        <label id="type_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">TOP</div>
                                        <label id="top_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Email</div>
                                        <label id="email_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Price</div>
                                        <label id="price_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Quotation Number</div>
                                        <label id="quotation_number_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Sender</div>
                                        <label id="sender_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Quotation Publish</div>
                                        <label id="quotation_publish_view">-</label>
                                    </div>
                                    <div class="xl:col-span-4 md:col-span-3 flex flex-col">
                                        <div class="text-slate-400 text-xs">Portofolio Publish</div>
                                        <label id="portofolio_publsih_view">-</label>
                                    </div>
                                    <div class="col-span-12 flex flex-col">
                                        <div class="text-slate-400 text-xs">Description</div>
                                        <label id="description_view">-</label>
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
                        <div class="xl:col-span-12 md:col-span-12">
                        <div>
                            <label for="category_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                            <select value="{{ old('category_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_filter" id="category_filter">
                                <option value="">- No selected -</option>
                                @foreach($categories as $item)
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
        <!-- Modal Filter End -->
    </div>
    <!-- Content End -->

    @push('page-js')
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <!-- apexcharts js -->
    <script src="{{ asset( './assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            const urlParams = new URLSearchParams(window.location.search);
            var failedData = <?php echo json_encode(session('data_failed')); ?>;
            var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
            var officeSelected = null;
            var companySelected = null;
            var clientSelected = null;
            var picSelected = null;
            var networkSelected = null;
            var statusSelected = null;
            var categorySelected = null;
            var categoryLabels = @json($categoryLabels);
            var categoryData = @json($categoryData);
            var categoryColors = @json($categoryColors);

            failedInsert();
            failedEdit();

            initialDataTable(false);

            //ACTION BUTTON IN DATATABLE
            actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
            actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('product-view-data') }}");
            //END

            rotatedLabelBarChart('categoryChart', '', categoryData, categoryLabels, 250);

            //FORMAT PRICE
            inputDecimal('basic_price');
            inputDecimal('basic_price_edit');
            inputDecimal('advance_price');
            inputDecimal('advance_price_edit');
            inputDecimal('enterprise_price');
            inputDecimal('enterprise_price_edit');
            //END

            //PENGATURAN HREF OTHER TAB
            if (urlParams.has("add")) {
                openDrawerAdd();
            }

            if (urlParams.has("edit")) {
                const guid = urlParams.get("edit");

                editData(guid);
            }

            if (urlParams.has("view")) {
                const guid = urlParams.get("view");

                viewData(guid);
            }

            if (urlParams.has("delete")) {
                const guid = urlParams.get("delete");

                var route = "{{ route('product-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                swal("{{ route('product-view-data') }}", guid);
            }

            //FILTERING
            $(document).on('click', '#reset-filter', function(e) {
                e.preventDefault();
                renderChoices("category_filter", 'Select City', true, null);
            });

            $(document).on('click', '#apply-filter', function(e) {
                if (($('#category_filter').val() != '')) {
                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                } else {

                    initialDataTable(true);
                    toggleElementState('filterModal', false, 0);
                }
            });
            //END

            //FUNCTION
            function initialDataTable(isFilter) {

                let url = "{{ route('product-datatable-data') }}";
                 let listFilter = ['category'];
                let columns = [{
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

                            html += '<div class="flex items-center gap-4">'

                            if (data['url_image'] != null) {
                                html += '<div class="w-10 h-10 min-w-[2.5rem] min-h-[2.5rem] overflow-hidden"> <img src="' + data['url_image'] + '" alt="" class="object-cover w-full h-full rounded-md"></div>';
                            } else {
                                let inisialNama = inisial(data['product_name']);

                                html += '<div class="flex items-center justify-center rounded-md size-10 min-w-[2.5rem] min-h-[2.5rem] bg-custom-100 text-custom-500 dark:bg-custom-950">' + inisialNama + '</div>';
                            }

                            html += '<div class="grow">';
                            html += '<h6>' + data['product_name'] + '</h6>';
                            html += '<p class="text-slate-400 dark:text-slate-200">' + data['code'] + '</p>';
                            html += '</div></div>';

                            return html;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            return (!data['category']['value3'] && data['category']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['category']['icon'] + '" class="size-3 mr-1.5"></i>' + data['category']['value1'] + '</span>' : (!data['category']['value3'] && !data['category']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['category']['value1'] + '</span>' : (data['category']['value3'] && data['category']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['category']['value3'] + '; color:' + data['category']['value2'] + '"><i data-lucide="' + data['category']['icon'] + '" class="size-3 mr-1.5"></i>' + data['category']['value1'] + '</span>' : (data['category']['value3'] && !data['category']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded-full border border-transparent inline-flex items-center status" style="background-color:' + data['category']['value3'] + '; color:' + data['category']['value2'] + '">' + data['category']['value1'] + '</span>' : '-';
                        }
                    },
                    // {
                    //     data: null,
                    //     orderable: false,
                    //     render: function(data, type, row) {

                    //         let html = `<div class="grow">`
                            
                    //         if(data['basic_price']){
                    //             const formattedPrice = new Intl.NumberFormat('id-ID', {
                    //                 style: 'currency',
                    //                 currency: 'IDR'
                    //             }).format(data['basic_price']);

                    //             html += `<h6>Basic Price</h6>
                    //                         <p class="text-slate-500 dark:text-zink-200 mb-2">${formattedPrice}</p>`
                    //         }

                    //         if(data['advance_price']){
                    //             const formattedPrice = new Intl.NumberFormat('id-ID', {
                    //                 style: 'currency',
                    //                 currency: 'IDR'
                    //             }).format(data['advance_price']);

                    //             html += `<h6>Advance Price</h6>
                    //                         <p class="text-slate-500 dark:text-zink-200 mb-2">${formattedPrice}</p>`
                    //         }

                    //         if(data['enterprise_price']){
                    //             const formattedPrice = new Intl.NumberFormat('id-ID', {
                    //                 style: 'currency',
                    //                 currency: 'IDR'
                    //             }).format(data['enterprise_price']);

                    //             html += `<h6>Enterprise Price</h6>
                    //                         <p class="text-slate-500 dark:text-zink-200">${formattedPrice}</p>`
                    //         }

                    //         html +=`</div>`;

                    //         return data['basic_price'] != null && data['advance_price'] != null && data['enterprise_price'] != null ? html : '-';
                    //     }
                    // },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            let html = '';

                            let route = "{{ route('product-view-page', ['guid' => 'GUID']) }}".replace('GUID', data['guid']);
                            html += `
                                    <div class="flex justify-center items-center">
                                        <div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                            if (access['human-resource-product']['is_read'] == true) {
                                html += `<li>
                                                        <a href="${route}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                            }

                            if (access['human-resource-product']['is_update'] == true) {
                                html += `<li>
                                            <a href="{{ route('product-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                            </a>
                                         </li>`;
                            }

                            if (access['human-resource-product']['is_delete'] == true) {
                                html += `<li>
                                            <a href="{{ route('product-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                            </a>
                                        </li>`;
                            }

                            html += '</div>'

                            return html;
                        },
                        orderable: false,
                        searchable: false
                    },
                ];

                loadDataTable({
                    tableId: '#basic_tables',
                    ajaxUrl: url,
                    filters: listFilter,
                    columns: columns,
                    guid: null,
                    isFilter: isFilter
                });
            }

            function openDrawerAdd(isError = false) {
                if(!isError){
                    $('#div-add span.text-red-400.error').text('');
                    $('#div-add').find('input, select, textarea').each(function () {
                        let $el = $(this);

                         if ($el.attr('name') === '_token') {
                            return;
                        }

                        $el.val('');
                        $el.removeClass('border-red-400 focus:border-red-400 dark:border-red-400');
                        $el.addClass('border-slate-200 dark:border-zink-500 focus:border-custom-500');
                    });
                    categorySelected = null;
                }
                renderChoices("product_category", 'Select Category', false, categorySelected);

                hideShowCard('Add Data', 'add');
            }

            function editData(guid) {
                if (failedDataEdit == null) {

                    $('#div-edit span.text-red-400.error').text('');
                    $('#div-edit').find('input, select, textarea').each(function () {
                        let $el = $(this);

                         if ($el.attr('name') === '_token' || $el.attr('name') === 'guid' || $el.attr('name') === '_method') {
                            return;
                        }

                        $el.val('');
                        $el.removeClass('border-red-400 focus:border-red-400 dark:border-red-400');
                        $el.addClass('border-slate-200 dark:border-zink-500 focus:border-custom-500');
                    });

                    var route = "{{ route('product-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            if (response.data.url_image != null) {
                                $('.profile-user').removeClass('hidden');
                                $('.user-profile-image-edit').attr('src', response.data.url_image);
                                $('#image-prev-edit').val(response.data.url_image);
                                $('.user-profile-image-edit').removeClass('hidden');
                                $('.div-inisial-edit').addClass('hidden');
                            } else {
                                let inisialName = inisial(response.data.product_name);
                                $('.profile-user').removeClass('hidden');
                                $('.user-profile-image-edit').addClass('hidden');
                                $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                                $('#labelInisialEdit').text(inisialName);
                            }

                            $('#product_name_edit').val(response.data.product_name);
                            $('#code_edit').val(response.data.code);
                            $('#guid').val(response.data.guid);

                            renderChoices("product_category_edit", 'Select Category', false, response.data.category_product_id);
                            $('#description_edit').val(response.data.description);

                            if(response.data.basic_price){
                                $('#basic_price_edit').val(response.data.basic_price.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            }

                            if(response.data.advance_price){
                                $('#advance_price_edit').val(response.data.advance_price.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            }
                            
                            if(response.data.enterprise_price){
                                $('#enterprise_price_edit').val(response.data.enterprise_price.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                            }

                            hideShowCard('Edit Data', 'edit');
                        },
                        error: function(xhr) {
                            console.error("Error fetching data", xhr);
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                }
            }

            function failedInsert() {

                if (failedData) {
                    $('#code').val(failedData['code']);
                    $('#product_name').val(failedData['product_name']);
                    $('#description').val(failedData['description']);

                    categorySelected = failedData['product_category'];

                    $('#basic_price').val(failedData['basic_price']);
                    $('#advance_price').val(failedData['advance_price']);
                    $('#enterprise_price').val(failedData['enterprise_price']);

                    openDrawerAdd(true);
                }
            }

            function failedEdit() {
                if (failedDataEdit) {
                    
                    $('#product_name_edit').val(failedDataEdit['product_name_edit']);
                    $('#code_edit').val(failedDataEdit['code_edit']);
                    $('#guid').val(failedDataEdit['guid']);

                    renderChoices("product_category_edit", 'Select Category', false, failedDataEdit['product_category_edit']);

                    $('#description_edit').val(failedDataEdit['description_edit']);

                    $('#basic_price_edit').val(failedDataEdit['basic_price_edit']);
                    $('#advance_price_edit').val(failedDataEdit['advance_price_edit']);
                    $('#enterprise_price_edit').val(failedDataEdit['enterprise_price_edit']);

                    hideShowCard('Edit Data', 'edit');
                }
            }

            function openModalFilter() {
                renderChoices("category_filter", 'Select Category', true, $('#category_filter').val());
                toggleElementState('filterModal', true, 0);
            }

            //AGAR BISA DIAKSES DARI EXTERNAL FILE
            window.openDrawerAdd = openDrawerAdd;
            window.openModalFilter = openModalFilter;
            window.initialDataTable = initialDataTable;
            window.editData = editData;
        });
    </script>
    @endpush
</x-app-layout>