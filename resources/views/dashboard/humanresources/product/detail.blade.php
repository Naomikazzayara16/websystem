<x-app-layout>
    @section('title', 'Product Details')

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

    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                        <div class="card-body rounded-lg flex items-center justify-between h-full">
                            <div class="flex items-center gap-3">
                                @if($data->url_image)
                                <div class="shrink-0">
                                    <img src="{{ $data->url_image }}" alt="" class="w-full max-w-[8rem] h-[60px] object-cover rounded-md">
                                </div>
                                @else
                                @php
                                $words = explode(' ', trim($data->product_name));
                                $initials = '';
                                if (count($words) >= 2) {
                                $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                } elseif (count($words) === 1) {
                                $initials = strtoupper(substr($words[0], 0, 1));
                                }
                                @endphp
                                <div class="flex items-center justify-center rounded-md size-12 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950">
                                    {{ $initials }}
                                </div>
                                @endif

                                <div>
                                    <h6>{{ $data->product_name }}</h6>
                                    <p class="text-slate-500 dark:text-zink-200">{{ $data->code }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <button id="button-edit" type="button" class="text-white btn bg-custom-500 ...">
                                    <i data-lucide="file-edit" class="inline-block size-4 mr-1"></i><span>Edit</span>
                                </button>

                                <a id="button-cancel-edit" href="{{ route('product-view-page', ['guid' => $data->guid]) }}" class="hidden flex items-center justify-center text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50"><span class="d-none d-sm-inline-block">Cancel</span></a>
                                <button id="button-save" type="click" class="hidden flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    <div id="loadingUpdate" class="hidden">
                                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </div>
                                    <div id="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="save" class="lucide lucide-save inline-block mr-1 size-4">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                            <polyline points="7 3 7 8 15 8"></polyline>
                                        </svg>
                                    </div>
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg w-full">
                            <form id="formEdit" action="{{ route('product-edit-detail-data') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 gap-5 xl:grid-cols-12 md:grid-cols-12">
                                    <div class="xl:col-span-12 md:col-span-12">
                                        <input value="{{ $data->guid }}" id="guid" type="hidden" name="guid" class="form-input mt-1 mb-1 {{ $errors->has('guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                        <h6 id="label-description" class="hidden text-15 grow">Description</h6>
                                        @if($data->description)
                                        <div id="div-description">
                                            <h6 class="text-15 grow mb-2">Description</h6>
                                            <div>
                                                <div class="max-h-[100px] overflow-hidden mb-2" id="description">
                                                    <p>{{ $data->description }}</p>
                                                </div>

                                                @if(Str::length($data->description) > 400)
                                                <button id="toggle-description" class="text-blue-500 items-left font-medium hover:underline">Show More</button>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                        <textarea class="hidden form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_edit" name="description_edit" rows="5">{{ $data->description }}</textarea>
                                    </div>
                                    <div class="xl:col-span-6 md:col-span-6">
                                        <div class="grid grid-cols-1">
                                            <div class="grid grid-cols-2">
                                                <div class="xl:col-span-2 md:col-span-2 bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                    Basic Price
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div class="xl:col-span-2 md:col-span-2 relative">
                                                    <div id="div-basic-price" class="p-1">
                                                        {{ $data->basic_price != null ? 'Rp ' . number_format($data->basic_price, 2, ',', '.') : '-'  }}
                                                    </div>
                                                    <div class="flex items-center hidden" id="div-input-basic-price">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                        <input type="text" id="basic_price" name="basic_price" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $data->basic_price != null ?  number_format($data->basic_price, 2, ',', '.') : null  }}" placeholder="00.00">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1">
                                            <div class="grid grid-cols-2">
                                                <div class="xl:col-span-2 md:col-span-2 bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                    Advance Price
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div class="xl:col-span-2 md:col-span-2 relative">
                                                    <div id="div-advance-price" class="p-1">
                                                        {{ $data->advance_price != null ? 'Rp ' . number_format($data->advance_price, 2, ',', '.') : '-'  }}
                                                    </div>
                                                    <div class="flex items-center hidden" id="div-input-advance-price">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                        <input type="text" id="advance_price" name="advance_price" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $data->advance_price != null ?  number_format($data->advance_price, 2, ',', '.') : null  }}" placeholder="00.00">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6 md:col-span-6">
                                        <div class="grid grid-cols-1">
                                            <div class="grid grid-cols-2">
                                                <div class="xl:col-span-2 md:col-span-2 bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                    Enterprise Price
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div class="xl:col-span-2 md:col-span-2 relative">
                                                    <div id="div-enterprise-price" class="p-1">
                                                        {{ $data->enterprise_price != null ? 'Rp ' . number_format($data->enterprise_price, 2, ',', '.') : '-'  }}
                                                    </div>
                                                    <div class="flex items-center hidden" id="div-input-enterprise-price">
                                                        <span class="inline-block px-3 py-2 border ltr:border-r-0 rtl:border-l-0 border-slate-200 dark:border-zink-500 ltr:rounded-l-md rtl:rounded-r-md">Rp</span>
                                                        <input type="text" id="enterprise_price" name="enterprise_price" class="ltr:rounded-l-none rtl:rounded-r-none form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $data->enterprise_price != null ?  number_format($data->enterprise_price, 2, ',', '.') : null  }}" placeholder="00.00">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1">
                                            <div class="grid grid-cols-2">
                                                <div class="xl:col-span-2 md:col-span-2 bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">
                                                    Category
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 px-3.5 py-1.5 border-b border-slate-200 dark:border-zink-500">
                                                <div class="xl:col-span-2 md:col-span-2">
                                                    <div id="div-dropdown-category" class="relative dropdown p-0.5">
                                                        <button type="button" class="w-full flex justify-between items-center text-start py-1 text-xs px-1.5 text-white dropdown-toggle btn bg-orange-500 border-orange-500 hover:text-white hover:bg-orange-600 hover:border-orange-600 focus:text-white focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 active:text-white active:bg-orange-600 active:border-orange-600 active:ring active:ring-orange-100 dark:ring-orange-400/20" id="type" data-bs-toggle="type">{{ $data->category->value1 }} <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i></button>
                                                        <ul class="absolute z-50 hidden p-2 mt-1 w-full list-none bg-white rounded-md shadow-md ltr:text-left rtl:text-right dropdown-menu min-w-max dark:bg-zink-600" aria-labelledby="category">
                                                            @foreach($categories as $item)
                                                            <li class="px-2 py-1 text-sm truncate text-slate-500 dark:text-zink-200 hover:bg-slate-100">
                                                                <button type="button" name="category" value="{{ $item->id }}" class="product_category w-full text-left text-sm truncate text-slate-500 dark:text-zink-200  cursor-pointer">
                                                                    {{ $item->value1 }}
                                                                </button>
                                                            </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                    <select value="{{ old('product_category') }}" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input" name="product_category" id="product_category">
                                                        @foreach($categories as $item)
                                                        <option value="{{ $item->id }}" {{ $data->category_product_id == $item->id ? 'selected' : ''}}>{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="xl:col-span-6">
                <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                    <div class="card rounded-lg h-20">
                        <div class="card-body rounded-lg">
                            <div class="flex justify-center items-center gap-3">
                                <ul id="tab-menu" class="flex flex-wrap w-full text-sm font-medium text-center dark:border-zink-500 nav-tabs">
                                    <li id="tab-features" class="group {{  session('section') == 'feature' ? 'active' : ''}}">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="feature_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Feature</a>
                                    </li>
                                    <li id="tab-type" class="group {{  session('section') == 'type' ? 'active' : ''}}">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="type_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Type</a>
                                    </li>
                                </ul>
                                <a href="{{ route('product-view-data') }}" id="button-cancel" type="button" class="flex items-center text-custom-500 hover:text-custom-800 text-[16px]">
                                    <span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-lg w-full">
                        <div class="card-body rounded-lg w-full">

                            <!-- TAB FEATURE -->
                            <div id="feature_tab" class="{{ session('section') == 'feature' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-feature">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12">
                                        <div class="xl:col-span-12 md:col-span-12">
                                            <table id="feature_tables" class="table-data w-full display hover group">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th style="width: 50px;">NO</th>
                                                        <th>Name</th>
                                                        <th>Description</th>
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
                                <div id="add-feature" class="hidden">
                                    <form id="formAddFeature" class="flex flex-col h-full" action="{{ route('feature-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12">
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Name<span class="text-red-400 ">*</span></label>
                                                    <input value="{{ old('feature_name') }}" id="feature_name" type="text" name="feature_name" class="form-input mt-1 mb-1 {{ $errors->has('feature_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    <input value="{{ $data->guid }}" id="product_guid_feature" type="hidden" name="product_guid_feature" class="form-input mt-1 mb-1 {{ $errors->has('product_guid_feature') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    @error('feature_name')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6 md:col-span-6">
                                                <div>
                                                    <label for="level" class="inline-block mb-2 text-base font-medium">Level<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('level') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="level" id="level">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                    </select>
                                                    @error('level')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6 md:col-span-6">
                                                <div>
                                                    <label for="parent_id" class="inline-block mb-2 text-base font-medium">Parent</label>
                                                    <select value="{{ old('parent_id') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parent_id" id="parent_id" disabled>
                                                        @foreach($parents as $item)
                                                        <option value="{{ $item->id }}">{{ $item->feature_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('parent_id')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <label for="order_number" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                                    <input type="number" value="{{ old('order_number') }}" name="order_number" id="order_number" class="form-input mt-1 mb-1 {{ $errors->has('order_number') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Order Number">
                                                    @error('order_number')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                                                    <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_feature" name="description_feature" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="feature">Cancel</button>

                                            <button id="button-save-feature" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-save-feature" class="hidden">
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
                                <div id="edit-feature" class="hidden">
                                    <form id="formEditFeature" class="flex flex-col h-full" action="{{ route('feature-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                            <input id="id_feature" type="hidden" name="id_feature" class="form-input mt-1 mb-1 {{ $errors->has('id_feature') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Name<span class="text-red-400 ">*</span></label>
                                                    <input value="{{ old('feature_name_edit') }}" id="feature_name_edit" type="text" name="feature_name_edit" class="form-input mt-1 mb-1 {{ $errors->has('feature_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                    @error('feature_name_edit')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="level" class="inline-block mb-2 text-base font-medium">Level<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('level_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="level_edit" id="level_edit">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                    </select>
                                                    @error('level_edit')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="parent_id_edit" class="inline-block mb-2 text-base font-medium">Parent</label>
                                                    <select value="{{ old('parent_id_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parent_id_edit" id="parent_id_edit" disabled>
                                                        @foreach($parents as $item)
                                                        <option value="{{ $item->id }}">{{ $item->feature_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('parent_id_edit')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="order_number_edit" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                                    <input type="number" value="{{ old('order_number_edit') }}" name="order_number_edit" id="order_number_edit" class="form-input mt-1 mb-1 {{ $errors->has('order_number_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Order Number">
                                                    @error('order_number_edit')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <div>
                                                    <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                                                    <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_feature_edit" name="description_feature_edit" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" id="btn-cancel-feature-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="feature">Cancel</button>

                                            <button id="button-edit-feature" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-edit-feature" class="hidden">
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
                                <div id="view-feature" class="hidden">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12 mb-9">
                                        <div class="col-span-12 flex flex-col bg-slate-50 dark:bg-slate-500/20 p-2 rounded-md font-medium">
                                            General Information
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Name</div>
                                            <label id="feature_name_view">-</label>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Level</div>
                                            <label id="level_view">-</label>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Parent</div>
                                            <label id="parent_view">-</label>
                                        </div>
                                        <div class="xl:col-span-4 md:col-span-4 flex flex-col">
                                            <div class="text-slate-400 text-xs">Order Number</div>
                                            <label id="order_number_view">-</label>
                                        </div>
                                        <div class="xl:col-span-8 md:col-span-8 flex flex-col">
                                            <div class="text-slate-400 text-xs">Description</div>
                                            <label id="description_view">-</label>
                                        </div>
                                    </div>
                                    <div class="flex items-right justify-end gap-2 mt-4">
                                        <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="feature">Cancel</button>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB TYPE -->
                            <div id="type_tab" class="{{ session('section') == 'type' ? 'block' : 'hidden'}} tab-pane">
                                <div id="main-type">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12">
                                        <div class="xl:col-span-12 md:col-span-12">
                                            @php
                                            $access = session('permission_access');
                                            @endphp
                                            <table id="type_tables" class="table-data w-full display hover group">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 50px !important;">NO</th>
                                                        <th>Feature</th> 
                                                            @foreach($types as $item) 
                                                            <th data-id="{{ $item->id }}">
                                                                <div class="flex items-center gap-2 group/item cursor-pointer"> <span>{{ $item->value1 }}</span>
                                                                    <div class="relative dropdown"> 
                                                                        <button class="dropdown-toggle-action flex items-center justify-center size-[30px] p-0 text-slate-500 opacity-0 group-hover/item:opacity-100 transition-opacity dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                                                            <i data-lucide="chevron-down" class="size-4"></i> </button>
                                                                        <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md min-w-[10rem] right-0 dark:bg-zink-600 dropdown-menu-action"> 
                                                                            @if ($access['human-resource-product']['is_update'] == true) 
                                                                            <li> 
                                                                                <a href="{{ route('type-view-data') }}?edit={{ $item->id }}" data-guid="{{ $item->id }}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"> 
                                                                                <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit </a> 
                                                                            </li> 
                                                                            @endif @if ($access['human-resource-product']['is_delete'] == true) 
                                                                            <li> 
                                                                                <a href="{{ route('type-view-data') }}?delete={{ $item->id }}" data-guid="{{ $item->id }}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"> 
                                                                                <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete </a> 
                                                                            </li> 
                                                                            @endif 
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </th>
                                                         @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-200 dark:divide-zink-500"> </tbody>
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
                                <div id="add-type" class="hidden">
                                    <form id="formAddType" class="flex flex-col h-full" action="{{ route('type-add-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12">
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <label class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                                    <input value="{{ $data->guid }}" id="product_guid_type" type="hidden" name="product_guid_type" class="form-input mt-1 mb-1 {{ $errors->has('product_guid_feature') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    <select value="{{ old('type_product') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_product" id="type_product">
                                                        @foreach($typeList as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('type_product')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <table class="w-full whitespace-nowrap rounded-lg" id="navigationTable">
                                                        <thead class="bg-slate-100 dark:bg-zink-600 rounded-lg">
                                                            <tr>
                                                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right">No</th>
                                                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right">Feature</th>
                                                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="list form-check-all rounded-lg">
                                                            @foreach($features as $item)
                                                            <tr class="transition-all duration-300 ease-linear hover:bg-slate-50 dark:hover:bg-zink-600">
                                                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ $loop->iteration}}</td>
                                                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ $item->feature_name }}</td>
                                                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                                    <div class="flex items-center">
                                                                        <input type="checkbox" class="border rounded-sm appearance-none cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="features[]" value="{{ $item->id }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @foreach($item->sub_feature as $item2)
                                                            <tr class="transition-all duration-300 ease-linear hover:bg-slate-50 dark:hover:bg-zink-600">
                                                                <td></td>
                                                                <td class="px-3.5 py-2.5 pl-8 border-y border-slate-200 dark:border-zink-500">{{ $item2->feature_name }}</td>
                                                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                                    <div class="flex items-center">
                                                                        <input type="checkbox" class="border rounded-sm appearance-none cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="features[]" value="{{ $item2->id }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    @error('features')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="type">Cancel</button>

                                            <button id="button-save-type" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-save-type" class="hidden">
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
                                <div id="edit-type" class="hidden">
                                    <form id="formEditType" class="flex flex-col h-full" action="{{ route('type-edit-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-12 xl:grid-cols-12">
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <label class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                                    <input value="{{ $data->guid }}" id="product_guid_type_edit" type="hidden" name="product_guid_type_edit" class="form-input mt-1 mb-1 {{ $errors->has('product_guid_type_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    <input id="type_id" type="hidden" name="type_id" class="form-input mt-1 mb-1 {{ $errors->has('type_id') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    <select value="{{ old('type_product_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="type_product_edit" id="type_product_edit">
                                                        @foreach($typeList as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('type_product_edit')
                                                    <span class="text-sm text-red-400 error">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12 md:col-span-12">
                                                <div>
                                                    <table class="w-full whitespace-nowrap rounded-lg">
                                                        <thead class="bg-slate-100 dark:bg-zink-600 rounded-lg">
                                                            <tr>
                                                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right">No</th>
                                                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right">Feature</th>
                                                                <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="list form-check-all rounded-lg">
                                                            @foreach($features as $item)
                                                            <tr class="transition-all duration-300 ease-linear hover:bg-slate-50 dark:hover:bg-zink-600">
                                                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ $loop->iteration}}</td>
                                                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ $item->feature_name }}</td>
                                                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                                    <div class="flex items-center">
                                                                        <input type="checkbox" class="border rounded-sm appearance-none cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="features_edit[]" value="{{ $item->id }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @foreach($item->sub_feature as $item2)
                                                            <tr class="transition-all duration-300 ease-linear hover:bg-slate-50 dark:hover:bg-zink-600">
                                                                <td></td>
                                                                <td class="px-3.5 py-2.5 pl-8 border-y border-slate-200 dark:border-zink-500">{{ $item2->feature_name }}</td>
                                                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                                                    <div class="flex items-center">
                                                                        <input type="checkbox" class="border rounded-sm appearance-none cursor-pointer size-4 bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400" name="features_edit[]" value="{{ $item2->id }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    @error('features_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="type">Cancel</button>

                                            <button id="button-edit-type" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                <div id="loading-edit-type" class="hidden">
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('page-js')
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('./assets/libs/fullcalendar/index.global.min.js') }}"></script>
    <script src="{{ asset('./assets/js/pages/apps-calendar.init.js') }}"></script>
    <script src="{{ asset('./assets/js/contents/index.js') }}"></script>
    <script src="{{ asset('./assets/libs/%40ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
    <script src="{{ asset('./assets/js/pages/form-editor-classic.init.js') }}"></script>

    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
            var failedDataFeature = <?php echo json_encode(session('data_failed_feature')); ?>;
            var failedDataEditFeature = <?php echo json_encode(session('data_failed_edit_feature')); ?>;
            var failedDataType = <?php echo json_encode(session('data_failed_type')); ?>;
            var failedDataEditType = <?php echo json_encode(session('data_failed_edit_type')); ?>;
            let editorInstance;
            var levelSelected = null;
            var parentSelected = null;
            var typeSelected = null;
            let types = @json($types);

            failedInsert();
            failedEdit();
            initialDataTableFeature();
            initialDataTableType();

            //HIDE SHOW DESCRIPTION
            $('#toggle-description').on('click', function(e) {
                e.preventDefault();
                if ($('#description').hasClass('max-h-[100px]')) {
                    $('#description').removeClass('max-h-[100px] overflow-hidden');
                    $('#toggle-description').text('Less More')
                } else {
                    $('#description').addClass('max-h-[100px] overflow-hidden');
                    $('#toggle-description').text('Show More')
                }
            });

            //UPDATE CATEGORY
            $('.product_category').on('click', function(e) {
                e.preventDefault();

                $('#product_category').val($(this).val());
                setTimeout(function() {
                    $('#formEdit')[0].submit();
                }, 500);
            });

            //UPDATE MENJADI INPUT SAAT EDIT
            $('#button-edit').on('click', function(e) {
                e.preventDefault();

                //DESCRIPTION
                $('#label-description').removeClass('hidden');
                $('#div-description').addClass('hidden');
                $('#description_edit').removeClass('hidden');

                //CATEGORY
                renderChoices('product_category', 'Select Category', false, $('#product_category').val());
                $('#div-dropdown-category').addClass('hidden');
                $('#leads_category').removeClass('hidden');

                //BASIC PRICE
                $('#div-basic-price').addClass('hidden');
                $('#div-input-basic-price').removeClass('hidden');

                //ADVANCE PRICE
                $('#div-advance-price').addClass('hidden');
                $('#div-input-advance-price').removeClass('hidden');

                //ENTERPRISE PRICE
                $('#div-enterprise-price').addClass('hidden');
                $('#div-input-enterprise-price').removeClass('hidden');

                $('#button-save').removeClass('hidden');
                $('#button-edit').addClass('hidden');
                $('#button-cancel-edit').removeClass('hidden');
            });

            //FORMAT PRICE
            inputDecimal('basic_price');
            inputDecimal('advance_price');
            inputDecimal('enterprise_price');
            //END

            //ACTION SAVE
            $('#button-save').on('click', function(e) {
                e.preventDefault();

                $('#icon').addClass('hidden');
                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#button-save').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    $('#formEdit')[0].submit();
                }, 500);
            });

            //PRODUCT FEATURE
            /** SHOW DATATABLE */
            function initialDataTableFeature() {

                $('#feature_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    paging: true,
                    length: false,
                    order: [],
                    autoWidth:false,
                    ajax: {
                        "url": "{{ route('feature-datatable-data') }}",
                        "type": "GET",
                        "data": function (d){
                            return Object.assign({}, d, {
                                search: d.search.value,
                                guid: "{{ $data->guid }}",
                                draw: d.draw,
                                start: d.start,
                                length: d.length
                            });
                        },
                        "dataSrc": function(json) {
                            let flatData = [];
                            json.data.forEach(item => {
                                flatData.push(item);
                                if (item.sub_feature && item.sub_feature.length > 0) {
                                    item.sub_feature.forEach(subItem => {
                                        flatData.push(subItem);
                                    });
                                }
                            });

                            return flatData;
                        },
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            className: "text-center",
                            render: function(data, type, row) {
                                if (row.level === 1) {
                                    return data;
                                } else {
                                    return '';
                                }
                            }
                        }, {
                            data: 'feature_name',
                            orderable: false,
                            render: function(data, type, row) {
                                let paddingClass = "";
                                if (row.level === 2) {
                                    paddingClass = "pl-4";
                                }

                                return `<span class="${paddingClass} whitespace-normal break-words">${data}</span>`;
                            }
                        },
                        {
                            data: 'description',
                            orderable: false,
                            render: function(data, type, row) {

                                return data ?? '-';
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

                                if (access['human-resource-product']['is_read'] == true) {
                                    html += `<li>
                                                <a href="{{ route('feature-view-data') }}?view=${data['id']}" data-guid="${data['id']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                        <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                    </a>
                                            </li>`;
                                }

                                if (access['human-resource-product']['is_update'] == true) {
                                    html += `<li>
                                                <a href="{{ route('feature-view-data') }}?edit=${data['id']}" data-guid="${data['id']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                </a>
                                            </li>`;
                                }

                                if (access['human-resource-product']['is_delete'] == true) {
                                    html += `<li>
                                                <a href="{{ route('feature-view-data') }}?delete=${data['id']}" data-guid="${data['id']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                    <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                                </a>
                                            </li>`;
                                }

                                html += '</div>'

                                return html;
                            },
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end"B>>t<"flex justify-between items-center"ip>>',
                    initComplete: function() {
                        $('#feature_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                        $('.dataTables_filter label').contents().filter(function() {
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
                    },
                    buttons: access['human-resource-product']['is_create'] ? [{
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openAddFeature();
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

            /** SHOW DIV ADD */
            function openAddFeature(isError = false) {
                if(!isError){
                    $('#add-feature span.text-red-400.error').text('');
                    $('#add-feature').find('input, select, textarea').each(function () {
                        let $el = $(this);

                         if ($el.attr('name') === '_token' || $el.attr('name') === 'product_guid_feature') {
                            return;
                        }

                        $el.val('');
                        $el.removeClass('border-red-400 focus:border-red-400 dark:border-red-400');
                        $el.addClass('border-slate-200 dark:border-zink-500 focus:border-custom-500');
                    });
                    levelSelected = null;
                    parentSelected = null;
                }

                $('#product_name_member').val("{{ $data->product_name }}");
                renderChoices('level', 'Select Level', false, levelSelected);
                renderChoices('parent_id', 'Select Parent', true, parentSelected);

                $('#main-feature').addClass('hidden');
                $('#add-feature').removeClass('hidden');
            }

            $('#button-add-feature').on('click', function(e) {
                e.preventDefault();
                openAddMember();
            });

            /** DISABLED ENAMBLED DROPDOWN PARENT */
            $('#level').on('change', function() {
                if ($(this).val() == 2) {
                    $('#parent_id').prop('disabled', false);
                    renderChoices('parent_id', 'Select Parent', true, null);
                } else {
                    $('#parent_id').prop('disabled', true);
                    renderChoices('parent_id', 'Select Parent', true, null);
                }
            });

            $('#level_edit').on('change', function() {
                if ($(this).val() == 2) {
                    $('#parent_id_edit').prop('disabled', false);
                    renderChoices('parent_id_edit', 'Select Parent', true, null);
                } else {
                    $('#parent_id_edit').prop('disabled', true);
                    renderChoices('parent_id_edit', 'Select Parent', true, null);
                }
            });

            /** LOAD EDIT DATA */
            $("#feature_tables").on('click', '.edit-data', function(e) {
                e.preventDefault();
                const id = $(this).data('guid');
                var route = "{{ route('feature-detail-data', ['id' => 'ID']) }}".replace('ID', id);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#edit-feature span.text-red-400.error').text('');
                        $('#edit-feature').find('input, select, textarea').each(function () {
                            let $el = $(this);

                            if ($el.attr('name') === '_token' || $el.attr('name') === 'id_feature' || $el.attr('name') === '_method') {
                                return;
                            }

                            $el.val('');
                            $el.removeClass('border-red-400 focus:border-red-400 dark:border-red-400');
                            $el.addClass('border-slate-200 dark:border-zink-500 focus:border-custom-500');
                        });
                        
                        $('#id_feature').val(response.data.id);
                        $('#feature_name_edit').val(response.data.feature_name);
                        $('#description_edit').val(response.data.description);
                        $('#order_number_edit').val(response.data.order_number);

                        if (response.data.level == 2) {
                            $('#parent_id_edit').prop('disabled', false);
                        }

                        renderChoices('level_edit', 'Select Level', false, response.data.level);
                        renderChoices('parent_id_edit', 'Select Parent', true, response.data.parent_id);

                        $('#main-feature').addClass('hidden');
                        $('#edit-feature').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOAD DELETE DATA */
            $("#feature_tables").on('click', '.delete-data', function(e) {
                e.preventDefault();
                const id = $(this).data('guid');

                var routeDelete = "{{ route('feature-delete-data', ['id' => 'ID']) }}".replace('ID', id);
                var redirectRoute = "{{  route('product-view-page', ['guid' => $data->guid]) }}";

                swalV2(routeDelete, redirectRoute);
            });

            /** LOAD VIEW DATA */
            $("#feature_tables").on('click', '.view-data', function(e) {
                e.preventDefault();
                const id = $(this).data('guid');
                var route = "{{ route('feature-detail-data', ['id' => 'ID']) }}".replace('ID', id);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#feature_name_view').text(response.data.feature_name);
                        $('#order_number_view').text(response.data.order_number);
                        $('#level_view').text(response.data.level);
                        $('#parent_view').text(response.data.parent != null ? response.data.parent.feature_name : '-');
                        $('#description_view').text(response.data.description ?? '-');

                        $('#main-feature').addClass('hidden');
                        $('#view-feature').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

            /** LOADING DISABLED BUTTON */
            $('#formAddFeature').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loading-save-feature').classList.remove('hidden');
                $('#button-save-feature').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEditFeature').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-edit-feature').classList.remove('hidden');
                $('#button-edit-feature').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });
            //END

            //PRODUCT TYPE
            /** SHOW DATATABLE */
            function initialDataTableType() {

                $('#type_tables').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    paging: true,
                    length: false,
                    order: [],
                    autoWidth: false,
                    paging: false,
                    info: false,
                    lengthChange: false,
                    ajax: {
                        "url": "{{ route('type-datatable-data') }}",
                        "type": "GET",
                        "data": function(d) {
                            return Object.assign({}, d, {
                                search: d.search.value,
                                guid: "{{ $data->guid }}",
                                draw: d.draw,
                                start: d.start,
                                length: d.length
                            });
                        },
                        "dataSrc": function(json) {
                            let flatData = [];
                            json.data.forEach(item => {
                                flatData.push(item);
                                if (item.sub_features && item.sub_features.length > 0) {
                                    item.sub_features.forEach(subItem => {
                                        flatData.push(subItem);
                                    });
                                }
                            });

                            return flatData;
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            width: "50px",
                            className: "text-center",
                            render: function(data, type, row) {
                                if (row.level === 1) {
                                    return data;
                                } else {
                                    return '';
                                }
                            }
                        }, {
                            data: 'feature_name',
                            orderable: false,
                            render: function(data, type, row) {
                                let paddingClass = "";
                                if (row.level === 2) {
                                    paddingClass = "pl-4";
                                }

                                return `<span class="${paddingClass}  ${types.length > 2 ? 'whitespace-normal break-words' : ''}">${data}</span>`;
                            }
                        },
                        ...types.map(t => ({
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data) {
                                let key = `has_get_${data.id}_${t.value1}`;
                                let isFeature = data[key];
                                return isFeature ? `<i data-lucide="check" class="items-center stroke-2 text-green-500 size-4"></i>` : "-";
                            }
                        })),
                    ],
                    drawCallback: function() {
                        lucide.createIcons();
                    },
                    dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end"B>>t<"flex justify-between items-center"ip>>',
                    initComplete: function() {
                        $('#type_tables thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
                        $('.dataTables_filter label').contents().filter(function() {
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
                    },
                    buttons: access['human-resource-product']['is_create'] ? [{
                        text: '<a href="' + window.location.href + '?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>',
                        className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                        action: function(e, dt, node, config) {
                            openAddType();
                        }
                    }] : [],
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

            /** SHOW DIV ADD */
            function openAddType(isError = false) {

                if (!isError) {
                    $('#add-type span.text-red-400.error').text('');
                    typeSelected = null;
                }

                renderChoices('type_product', 'Select Type', false, typeSelected);

                $('#main-type').addClass('hidden');
                $('#add-type').removeClass('hidden');
            }

            /** LOAD EDIT DATA */
            $("#type_tables").on('click', '.edit-data', function(e) {
                e.preventDefault();
                const id = $(this).data('guid');
                var route = "{{ route('type-detail-data', ['id' => 'ID']) }}".replace('ID', id);

                $.ajax({
                    url: route,
                    method: 'GET',
                    success: function(response) {
                        $('#edit-type span.text-red-400.error').text('');

                        $('#type_id').val(response.data.id);
                        renderChoices('type_product_edit', 'Select Type', false, response.data.type_product_id);

                        //RESET ALL CHECKBOX
                        $('#edit-type tbody input[type="checkbox"]').prop('checked', false);

                        let selectedFeatures = (response.data.feature || []).map(f => f.feature_product_id);

                        $('#edit-type tbody input[type="checkbox"]').each(function() {
                            const checkboxValue = parseInt($(this).val());
                            if (selectedFeatures.includes(checkboxValue)) {
                                $(this).prop('checked', true);
                            }
                        });

                        $('#main-type').addClass('hidden');
                        $('#edit-type').removeClass('hidden');

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            });

             /** LOAD DELETE DATA */
            $("#type_tables").on('click', '.delete-data', function(e) {
                e.preventDefault();
                const id = $(this).data('guid');

                var routeDelete = "{{ route('type-delete-data', ['id' => 'ID']) }}".replace('ID', id);
                var redirectRoute = "{{  route('product-view-page', ['guid' => $data->guid]) }}";

                swalV2(routeDelete, redirectRoute);
            });

            /** LOADING DISABLED BUTTON */
            $('#formAddType').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loading-save-type').classList.remove('hidden');
                $('#button-save-type').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formEditType').on('submit', function(e) {
                e.preventDefault();
                document.getElementById('loading-edit-type').classList.remove('hidden');
                $('#button-edit-type').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            //FUNCTION GENERAL
            function failedInsert() {
                if (failedDataFeature) {
                    $('#feature_name').val(failedDataFeature['feature_name']);
                    $('#description_feature').val(failedDataFeature['description_feature']);
                    $('#order_number').val(failedDataFeature['order_number']);

                    if (failedDataFeature['level'] == 2) {
                        $('#parent_id').prop('disabled', false);
                    }

                    levelSelected = failedDataFeature['level'];
                    parentSelected = failedDataFeature['parent_id'];

                    openAddFeature(true);
                } else if (failedDataType) {
                    typeSelected = failedDataType['type_product'];

                    if (failedDataType['features']) {
                        //RESET ALL CHECKBOX
                        $('#add-type tbody input[type="checkbox"]').prop('checked', false);

                        $('#add-type tbody input[type="checkbox"]').each(function() {
                            const checkboxValue = $(this).val();
                            if (failedDataType['features'].includes(checkboxValue)) {
                                $(this).prop('checked', true);
                            }
                        });
                    }

                    openAddType(true);
                }
            }

            function failedEdit() {
                if (failedDataEditFeature) {
                    $('#feature_name_edit').val(failedDataEditFeature['feature_name_edit']);
                    $('#description_feature_edit').val(failedDataEditFeature['description_feature_edit']);
                    $('#order_number_edit').val(failedDataEditFeature['order_number_edit']);

                    if (failedDataEditFeature['level_edit'] == 2) {
                        $('#parent_id_edit').prop('disabled', false);
                    }

                    renderChoices("level_edit", 'Select Level', false, failedDataEditFeature['level_edit']);
                    renderChoices("parent_id_edit", 'Select Parent', true, failedDataEditFeature['parent_id_edit']);

                    $('#main-feature').addClass('hidden');
                    $('#edit-feature').removeClass('hidden');
                } else if (failedDataEditType) {
                    renderChoices('type_product_edit', 'Select Type', false, failedDataEditType['type_product_edit']);

                    //RESET ALL CHECKBOX
                    $('#edit-type tbody input[type="checkbox"]').prop('checked', false);

                    $('#edit-type tbody input[type="checkbox"]').each(function() {
                        const checkboxValue = $(this).val();
                        if (failedDataEditType['features_edit'].includes(checkboxValue)) {
                            $(this).prop('checked', true);
                        }
                    });

                    $('#main-type').addClass('hidden');
                    $('#edit-type').removeClass('hidden');
                }
            }
        });
    </script>
    @endpush
</x-app-layout>