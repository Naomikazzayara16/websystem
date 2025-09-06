<x-app-layout>
    @section('title', 'Product Details')

    @push('page-css')
    <style>
        .ck-editor__editable_inline {
            min-height: 200px !important;
            height: auto !important;
            overflow-y: auto;
        }

        .line-clamp-3 {
            overflow: hidden;
            display: -webkit-box !important;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }

        .clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Firefox */
        .no-scrollbar {
            scrollbar-width: none;
        }

        /* IE and Edge */
        .no-scrollbar {
            -ms-overflow-style: none;
        }
    </style>
    @endpush

    <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
        <div class="xl:col-span-6">
            <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                    <div class="card-body rounded-lg flex items-center justify-between h-full">
                        <div class="flex items-center gap-3">
                            <div>
                                <h6 class="truncate max-w-[500px]">{{ $product->name }}</h6>
                                <p class="text-slate-500 dark:text-zink-200">{{ $product->code }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a id="button-cancel-edit" href="{{ route('commercial-product-view-page', ['guid' => $product->guid]) }}" class="hidden flex items-center justify-center text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50"><span class="d-none d-sm-inline-block">Cancel</span></a>
                            <button id="button-edit" type="button" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i data-lucide="file-edit" class="inline-block size-4 mr-1"></i><span class="align-middle">Edit</span></button>
                            <button id="button-save" type="click" class="hidden flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingUpdate1" class="hidden">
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
                        <div class="flex flex-row justify-start mb-6">
                            <ul id="tab-menu" class="flex flex-wrap w-full text-sm font-medium text-center dark:border-zink-500 nav-tabs">
                                <li id="tab-overview" class="group {{  session('section') == 'overview' ? 'active' : ''}}">
                                    <a href="javascript:void(0);" data-tab-toggle data-target="overview_tab"
                                        class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Overview</a>
                                </li>
                                <li id="tab-guidelines" class="group {{  session('section') == 'guideline' ? 'active' : ''}}">
                                    <a href="javascript:void(0);" data-tab-toggle data-target="guideline_tab"
                                        class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Guidelines</a>
                                </li>
                            </ul>
                        </div>

                        <div class="{{ session('section') == 'overview' ? 'block' : 'hidden'}} tab-pane" id="overview_tab">
                            <form id="overviewForm" method="POST" action="{{ route('commercial-product-edit-detail-data')}}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div>
                                    <input id="edit_guid_overview" type="hidden" name="guid_edit" value="{{ $product->guid }}" />
                                    <input type="hidden" name="name_edit" value="{{ $product->name }}" />
                                    <input type="hidden" name="code_edit" value="{{ $product->code }}" />
                                    <input type="hidden" name="top_price_edit" id="top-price-edit" />
                                    <input type="hidden" name="bottom_price_edit" id="bottom-price-edit" />

                                    <div class="">
                                        <h6 class="text-15">Description</h6>
                                        <div class="view-mode-el" id="div_description">
                                            <p id="product-description" class="mt-2 text-slate-500 text-base line-clamp-3 break-words">{!! $product->description ?? '-' !!}</p>

                                            <button type="button" class="read-more-btn text-blue-500 font-medium hover:underline" data-target="#product-description" style="display: none;">
                                                Show More
                                            </button>
                                        </div>

                                        <textarea id="description_edit" name="description_edit" class="hidden form-input mb-1 {{ $errors->has('description_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 edit-mode-el" rows="4" placeholder="Input Description">{{ $product->description }}</textarea>
                                        @error('description_edit')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class=" gap-6 mt-6">
                                        <div>
                                            <div class="bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">File History</div>
                                            <ul class="mt-2 px-3.5 gap-4 text-base flex flex-col">
                                                <li class="grid grid-cols-12 items-center">
                                                    <span class="col-span-8">Created Date</span>
                                                    <div class="col-span-4 text-right">
                                                        <span class="font-normal">{{ \Carbon\Carbon::parse($product->created_at)->format('d M Y') }}</span>
                                                    </div>
                                                </li>
                                                <li class="grid grid-cols-12 items-center">
                                                    <span class="col-span-8">Last Update</span>
                                                    <div class="col-span-4 text-right">
                                                        <span class="font-normal">{{ \Carbon\Carbon::parse($product->updated_at)->format('d M Y') }}</span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-8">Publish Date</span>
                                                        <div class="col-span-4">
                                                            <span id="view_publish_date" class="font-normal block w-full text-right view-mode-el">{{ $product->publish_date ? \Carbon\Carbon::parse($product->publish_date)->format('d M Y') : '-' }}</span>
                                                            <input type="text" name="publish_date_edit" id="publish_date_edit" class="hidden form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" value="{{ $product->publish_date }}" placeholder="Select Date">
                                                        </div>
                                                    </div>
                                                    @error('publish_date_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-8">Version</span>
                                                        <div class="col-span-4">
                                                            <span id="view_version" class="font-normal block w-full text-right view-mode-el">{{ $product->version ?? '-' }}</span>
                                                            <input type="text" id="version_edit" name="version_edit" placeholder="Input Version" class="hidden form-input mb-1 {{ $errors->has('version_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 edit-mode-el text-right" value="{{ $product->version }}" />
                                                        </div>
                                                    </div>
                                                    @error('version_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 gap-6 mt-6">
                                        <div>
                                            <h6 class="bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Product Detail</h6>
                                            <ul class="mt-2 px-3.5 gap-4 text-base flex flex-col">
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">Category</span>
                                                        <div class="col-span-8">
                                                            <div id="view_category" class="flex justify-end">
                                                                <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status view-mode-el">{{ $product->category->value1 ?? '-' }}</span>
                                                            </div>
                                                            <select id="edit_category_overview" name="category_product_id_edit" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input z-50 edit-mode-el">
                                                                @foreach ($allCategories as $category)
                                                                <option value="{{ $category->id }}" {{ $product->category_product_id == $category->id ? 'selected' : '' }}>{{ $category->value1 }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @error('category_product_id_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">Status</span>
                                                        <div class="col-span-8">
                                                            <div id="view_status" class="flex justify-end">
                                                                <span class="px-2.5 py-0.5 text-xs font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status view-mode-el">{{ $product->status->value1 ?? '-' }}</span>
                                                            </div>
                                                            <select id="edit_status_overview" name="status_product_id_edit" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input z-50 edit-mode-el">
                                                                @foreach ($allStatuses as $status)
                                                                <option value="{{ $status->id }}" {{ $product->status_product_id == $status->id ? 'selected' : '' }}>{{ $status->value1 }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @error('status_product_id_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">Product Owner</span>
                                                        <div class="col-span-8">
                                                            <span id="view_owner" class="font-normal block w-full text-right view-mode-el">{{ $product->product_owner->name ?? '-' }}</span>
                                                            <select id="edit_owner_overview" name="product_owner_guid_edit" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input z-50 edit-mode-el">
                                                                <option value="">Select Product Owner</option>
                                                                @foreach ($users as $user)
                                                                <option value="{{ $user->guid }}" {{ optional($product->product_owner)->guid == $user->guid ? 'selected' : '' }}>{{ $user->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @error('product_owner_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">PIC</span>
                                                        <div class="col-span-8">
                                                            <span id="view_pic" class="font-normal block w-full text-right view-mode-el">{{ $product->pic->name ?? '-' }}</span>
                                                            <select id="edit_pic_overview" name="pic_guid_edit" class="hidden form-input border-slate-200 dark:border-zink-500 choices__input z-50 edit-mode-el">
                                                                <option value="">Select PIC</option>
                                                                @foreach ($users as $user)
                                                                <option value="{{ $user->guid }}" {{ $product->pic_guid == $user->guid ? 'selected' : '' }}>{{ $user->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @error('pic_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-start">
                                                        <span class="col-span-4">The Team</span>
                                                        <div class="col-span-8">
                                                            <span id="view_team_overview" class="font-normal block w-full text-right view-mode-el">
                                                                @forelse($product->teamMembers as $member)
                                                                {{ $member->name }}<br>
                                                                @empty
                                                                -
                                                                @endforelse
                                                            </span>
                                                            <select id="edit_team_overview" name="team_members_edit[]" multiple class="hidden form-input border-slate-200 dark:border-zink-500 choices__input z-50 hidden w-full">
                                                                @foreach ($users as $user)
                                                                <option value="{{ $user->guid }}" {{ $product->teamMembers->contains($user) ? 'selected' : '' }}>{{ $user->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @error('team_members_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                            </ul>
                                        </div>
                                        <div>
                                            <h6 class="bg-slate-100 dark:bg-slate-500/20 px-3.5 py-1.5 font-semibold border-b border-slate-200 dark:border-zink-500">Product Demo</h6>
                                            <ul class="mt-2 px-3.5 gap-4 text-base flex flex-col">
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">Video Link</span>
                                                        <div class="col-span-8">
                                                            <div id="view_video">
                                                                @if ($product->url_video)
                                                                <a href="{{ $product->url_video }}" target="_blank" class="truncate font-normal block w-full text-right text-blue-500 hover:underline view-mode-el">{{ $product->url_video ?? '-' }}</a>
                                                                @else
                                                                <span class="font-normal block w-full text-right view-mode-el">-</span>
                                                                @endif
                                                            </div>
                                                            <input type="url" id="url_video_edit" name="url_video_edit" class="hidden form-input mb-1 {{ $errors->has('url_video_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 edit-mode-el " value="{{ $product->url_video }}" placeholder="Input Video URL" />
                                                        </div>
                                                    </div>
                                                    @error('url_video_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">Image Link</span>
                                                        <div class="col-span-8">
                                                            <div id="view_image">
                                                                @if ($product->url_image)
                                                                <a href="{{ $product->url_image }}" target="_blank" class="truncate font-normal block w-full text-right text-blue-500 hover:underline view-mode-el">{{ $product->url_image }}</a>
                                                                @else
                                                                <span class="font-normal block w-full text-right view-mode-el">-</span>
                                                                @endif
                                                            </div>
                                                            <input type="url" name="url_image_edit" id="url_image_edit" class="hidden form-input mb-1 {{ $errors->has('url_image_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 edit-mode-el" value="{{ $product->url_image }}" placeholder="Input Image URL" />
                                                        </div>
                                                    </div>
                                                    @error('url_image_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">Demo URL</span>
                                                        <div class="col-span-8">
                                                            <div id="view_url_demo">
                                                                @if ($product->url_demo)
                                                                <a href="{{ $product->url_demo }}" target="_blank" class="truncate block font-normal w-full text-right text-blue-500 hover:underline view-mode-el">{{ $product->url_demo }}</a>
                                                                @else
                                                                <span class="font-normal block w-full text-right view-mode-el">-</span>
                                                                @endif
                                                            </div>
                                                            <input type="url" name="url_demo_edit" id="url_demo_edit" class="hidden form-input mb-1 {{ $errors->has('url_demo_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 edit-mode-el " value="{{ $product->url_demo }}" placeholder="Input Demo URL" />
                                                        </div>
                                                    </div>
                                                    @error('url_demo_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">Username</span>
                                                        <div class="col-span-8">
                                                            <span id="view_username" class="truncate font-normal block w-full text-right view-mode-el">{{ $product->username_demo ?? '-' }}</span>
                                                            <input type="text" name="username_demo_edit" id="username_demo_edit" class="hidden form-input mb-1 {{ $errors->has('username_demo_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 edit-mode-el " value="{{ $product->username_demo }}" placeholder="Input Username" />
                                                        </div>
                                                    </div>
                                                    @error('username_demo_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 items-center">
                                                        <span class="col-span-4">Password</span>
                                                        <div class="col-span-8">
                                                            <span id="view_password" class="font-normal block w-full text-right view-mode-el truncate">{{ $product->password_demo ?? '-' }}</span>
                                                            <input id="password_demo_edit" type="text" name="password_demo_edit" class="hidden form-input mb-1 {{ $errors->has('password_demo_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 edit-mode-el " value="{{ $product->password_demo }}" placeholder="Input Password" />
                                                        </div>
                                                    </div>
                                                    @error('password_demo_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @enderror
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4" id="div_button_action">
                                    <div class="flex gap-3 flex-row items-center w-full mt-auto">
                                        <button type="button" class="btn bg-orange-500 flex-1 text-white hover:bg-orange-600">Request Access</button>
                                        <a href="{{ $product->url_deck_file }}" download target="_blank" class="btn bg-custom-500 text-white hover:bg-custom-600 flex-1 justify-center">
                                            Download
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="{{ session('section') == 'guideline' ? 'block' : 'hidden'}} tab-pane" id="guideline_tab">
                            <div id="view-guideline-wrapper" class="h-full flex-col gap-4 max-h-full">
                                <div class="flex justify-between items-center mb-4">
                                    <div class="flex justify-start">
                                        <label class="text-lg font-medium relative">Guidelines</label>
                                    </div>
                                    <div class="flex jutify-end">
                                        <button id="btn-add-guideline" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                            <i data-lucide="plus" class="inline-block size-4 mr-1"></i><span>Add Data</span>
                                        </button>
                                    </div>
                                </div>
                                <div id="guideline-list-container">
                                    <div id="guideline-list" class="flex flex-col gap-3">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="div-file-view" class="xl:col-span-6">
            <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] mb-5">
                <div class="card rounded-lg h-20 flex items-center gap-2">
                    <div class="card-body rounded-lg flex justify-between items-center w-full">
                        <div class="flex justify-start">
                            <h6 id="header-preview-deck" class="text-xl font-semibold">Preview Deck</h6>
                        </div>
                        <div class="flex justify-end">
                            <a href="{{ route('commercial-product-view-data') }}" id="button-cancel" type="button" class="flex items-center text-custom-500 hover:text-custom-800 text-[16px]">
                                <span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card rounded-lg w-full">
                    <div class="card-body rounded-lg w-full">
                        <div id="div-dashboard" class="card-body h-full flex flex-col gap-5">
                            <div class="w-full bg-slate-200 dark:bg-zink-600 rounded">
                                @if($product->url_deck_file)
                                <iframe id="view-preview-iframe" src="{{ asset('assets/libs/pdfjs/web/viewer.html') }}?file={{ urlencode(route('commercial-product-view-file', [ 'file_name' => basename($product->deck_file->save_name)])) }}" class="w-full h-full border-0 aspect-video"></iframe>
                                @else
                                <p id="view-preview-none" class="flex items-center justify-center h-full text-slate-500">No preview available.</p>
                                @endif
                            </div>
                            <div class="flex justify-start">
                                <button id="btn-fullscreen" class="btn bg-slate-500 text-white hover:bg-slate-600">FullScreen</button>
                            </div>
                        </div>
                        <div id="div-add-guideline" class="hidden">
                            <form id="formAddGuideline" action="{{ route('guideline-add-data') }}" method="POST" data-action-form-class="add">
                                @csrf
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                    <input type="hidden" name="product_commercial_guid" value="{{ $product->guid }}">
                                    <div class="xl:col-span-12 md:col-span-2">
                                        <label for="guideline-title-add" class="inline-block mb-2 text-base font-medium">Title</label>
                                        <input type="text" id="guideline-title-add" name="title" class="form-input mb-1 {{ $errors->has('title') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                        @error('title')
                                        <span class=" text-sm text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="xl:col-span-12 md:col-span-2">
                                        <label for="guideline-content-add" class="inline-block mb-2 text-base font-medium">Content</label>
                                        <textarea id="guideline-content-add" name="content" rows="5"></textarea>
                                        @error('content')
                                        <span class=" text-sm text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="flex items-right justify-end gap-2 mt-4">
                                    <button type="button" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50 btn-back-card">Cancel</button>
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
                        <div id="div-edit-guideline" class="hidden p-4">
                            <form id="formEditGuideline" action="{{ route('guideline-edit-data') }}" method="post" data-action-form-class="edit">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="guid_edit" id="guideline-guid-edit">
                                <div class="flex flex-col gap-4 py-4">
                                    <div>
                                        <label for="guideline-title-edit" class="inline-block mb-2 text-base font-medium">Title</label>
                                        <input type="text" id="guideline-title-edit" name="title_edit" class="form-input mb-1 {{ $errors->has('title_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Title">
                                        @error('title_edit')
                                        <span class=" text-sm text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="guideline-content-edit" class="inline-block mb-2 text-base font-medium">Content</label>
                                        <textarea id="guideline-content-edit" name="content_edit" rows="5"></textarea>
                                        @error('content_edit')
                                        <span class=" text-sm text-red-400">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                <div class="flex items-center justify-end gap-2 pt-2  border-slate-200 dark:border-zink-500">
                                    <button type="button" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50 btn-back-card">Cancel</button>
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
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('page-js')
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script src="{{ asset('assets/js/contents/index.js') }}"></script>
    <script src="{{ asset('assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Variables
            let currentProductData = @json($product);
            let addGuidelineEditor;
            let editGuidelineEditor;
            let publishDatePicker;

            const currentProduct = <?php echo json_encode($product) ?>;
            const urlParams = new URLSearchParams(window.location.search);
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            var access = <?php echo json_encode(session('permission_access')); ?>;

            const failedDataEditProduct = <?php echo json_encode(session('data_failed_edit_product')); ?>;
            const failedDataEditGuideline = <?php echo json_encode(session('data_failed_edit_guideline')); ?>;
            const failedDataInsertGuideline = <?php echo json_encode(session('data_failed_insert_guideline')); ?>;

            // Setup Editor
            if (!addGuidelineEditor && !failedDataInsertGuideline) {
                ClassicEditor.create(document.querySelector('#guideline-content-add')).then(editor => {
                    addGuidelineEditor = editor;
                });
            }

            if (!editGuidelineEditor && !failedDataEditGuideline) {
                ClassicEditor.create(document.querySelector('#guideline-content-edit')).then(editor => {
                    editGuidelineEditor = editor;
                });
            }

            // Setup Form Failure
            failedEdit();
            failedInsert();
            setupDescriptionTruncation();

            //render guidelines list
            renderGuidelines(currentProductData.guidelines);


            // Edit Product
            $('#button-edit').on('click', function() {
                const data = currentProductData;

                renderChoices("edit_pic_overview", 'Select PIC', false, data.pic_guid);
                renderChoices("edit_owner_overview", 'Select Product Owner', false, data.product_owner_guid);
                renderChoices("edit_team_overview", 'Select Team Members', true, data.team_members.map(e => e.guid));
                renderChoices('edit_category_overview', 'Select Category', false, data.category_product_id);
                renderChoices('edit_status_overview', 'Select Status', false, data.status_product_id);


                showOverviewTab();
                editData();
                hideShowCard('dashboard');
            });

            // Edit Product Submission
            $('#overviewForm').on('submit', function() {
                document.getElementById('loadingEditProduct').classList.remove('hidden');
                $('#buttonEditProduct').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');
            })

            // Too long Description Product handler
            $('#product-description').next('.read-more-btn').on('click', function(e) {
                e.preventDefault();

                const content = $($(this).data('target'));
                content.toggleClass('line-clamp-3');

                if (content.hasClass('line-clamp-3')) {
                    $(this).text('Show More');
                } else {
                    $(this).text('Show Less');
                }
            });

            // Full Screen
            $('#btn-fullscreen').on('click', renderFullScreen);
            
            // Add new Guideline
            $('#btn-add-guideline').on('click', function() {
                hideShowCard('add-guideline');
            });

            // Edit Certain Guideline
            $(document).on('click', '.btn-edit-guideline', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const guideline = currentProductData.guidelines.find(g => g.guid === id);
                if (guideline) {
                    $('#guideline-guid-edit').val(guideline.guid);
                    $('#guideline-title-edit').val(guideline.title);
                    $('#guideline-content-edit').val(guideline.content);
                    editGuidelineEditor.setData(guideline.content);
                    hideShowCard('edit-guideline');
                }
            });

            // Edit Guideline Submission
            $('#formEditGuideline').on('submit', function() {
                if (editGuidelineEditor) {
                    const editorData = editGuidelineEditor.getData();
                    $('#guideline-content-edit').val(editorData);
                }
            });

            // Too long Guideline Content Handler
            $('#guideline-list').on('click', '.read-more-btn', function(e) {
                e.preventDefault();

                const targetSelector = $(this).data('target');
                const content = $(targetSelector);

                content.toggleClass('line-clamp-3');

                if (content.hasClass('line-clamp-3')) {
                    $(this).text('Show More');
                } else {
                    $(this).text('Show Less');
                }
            });

            // Delete Guideline 
            $(document).on('click', '.btn-delete-guideline', function(e) {
                e.preventDefault();
                const guid = $(this).data('id');
                const productGuid = currentProductData.guid;
                const deleteUrl = "{{ route('guideline-delete-data', ['guid' => ':guid']) }}".replace(':guid', guid);
                const redirectUrl = "{{ route('commercial-product-view-page', ['guid' => ':productGuid']) }}".replace(':productGuid', productGuid);
                swalV2(deleteUrl, redirectUrl);
            });

            //ACTION SAVE
            $('#button-save').on('click', function(e) {
                e.preventDefault();

                $('#icon').addClass('hidden');
                document.getElementById('loadingUpdate1').classList.remove('hidden');
                $('#button-save').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    $('#overviewForm')[0].submit();
                }, 500);
            });

            function showOverviewTab() {

                $('#div_button_action').addClass('hidden');
                $('#div_description').addClass('hidden');
                $('#description_edit').removeClass('hidden');
                $('#div_button_action').addClass('hidden');
                $('#view_status').addClass('hidden');
                $('#view_category').addClass('hidden');
                $('#view_pic').addClass('hidden');
                $('#view_owner').addClass('hidden');
                $('#view_team_overview').addClass('hidden');

                $('#view_url_demo').addClass('hidden');
                $('#view_username').addClass('hidden');
                $('#view_image').addClass('hidden');
                $('#view_video').addClass('hidden');
                $('#view_password').addClass('hidden');
                $('#url_demo_edit').removeClass('hidden');
                $('#url_image_edit').removeClass('hidden');
                $('#url_video_edit').removeClass('hidden');
                $('#username_demo_edit').removeClass('hidden');
                $('#password_demo_edit').removeClass('hidden');

                $('#view_publish_date').addClass('hidden');
                $('#view_version').addClass('hidden');
                $('#publish_date_edit').removeClass('hidden');
                $('#version_edit').removeClass('hidden');

                $('#tab-overview').addClass('active');
                $('#tab-guidelines').removeClass('active');
                $('#view-overview-wrapper').show();
                $('#view-guideline-wrapper').hide();
                $('#button-save').removeClass('hidden');
                $('#button-edit').addClass('hidden');
                $('#button-cancel-edit').removeClass('hidden');
            }


            function failedEdit() {
                if (failedDataEditProduct) {
                    const form = $('#overviewForm');
                    form.find('textarea[name="description_edit"]').val(failedDataEditProduct['description']);
                    form.find('input[name="version_edit"]').val(failedDataEditProduct['version_edit']);
                    form.find('input[name="url_video_edit"]').val(failedDataEditProduct['url_video_edit']);
                    form.find('input[name="url_image_edit"]').val(failedDataEditProduct['url_image_edit']);
                    form.find('input[name="url_demo_edit"]').val(failedDataEditProduct['url_demo_edit']);
                    form.find('input[name="username_demo_edit"]').val(failedDataEditProduct['username_demo_edit']);
                    form.find('input[name="password_demo_edit"]').val(failedDataEditProduct['password_demo_edit']);

                    // Switch the UI to edit mode
                    $('#overviewForm').addClass('is-editing');
                    $('#header-view-mode').hide();
                    $('#header-edit-mode').removeClass('hidden');
                    $('#tab-menu').hide();


                    $('#top-price-edit').val(formatDecimal(failedDataEditProduct['top_price_edit']));
                    $('#bottom-price-edit').val(formatDecimal(failedDataEditProduct['bottom_price_edit']));

                    renderChoices("edit_pic_overview", 'Select PIC', false, failedDataEditProduct['pic_guid_edit']);
                    renderChoices("edit_owner_overview", 'Select Product Owner', false, failedDataEditProduct['product_owner_guid_edit']);
                    renderChoices("edit_team_overview", 'Select Team Members', true, failedDataEditProduct['team_members_edit']);
                    renderChoices('edit_category_overview', 'Select Category', false, failedDataEditProduct['category_product_id_edit']);
                    renderChoices('edit_status_overview', 'Select Status', false, failedDataEditProduct['status_product_id_edit']);
                }

                if (failedDataEditGuideline) {
                    $('#guideline-title-edit').val(failedDataEditGuideline.title);
                    $('#guideline-content-edit').val(failedDataEditGuideline.content);
                    if (editGuidelineEditor) {
                        editGuidelineEditor.setData(failedDataEditGuideline.content);
                    } else {
                        ClassicEditor.create(document.querySelector('#guideline-content-edit')).then(editor => {
                            editGuidelineEditor = editor;
                            editGuidelineEditor.setData(failedDataEditGuideline.content);
                        });
                    }
                    showGuidelineTab();
                    hideShowCard('edit-guideline');
                }
            }

            function failedInsert() {
                if (failedDataInsertGuideline) {
                    $('#guideline-title-add').val(failedDataInsertGuideline.title);
                    $('#guideline-content-add').val(failedDataInsertGuideline.content);
                    if (addGuidelineEditor) {
                        addGuidelineEditor.setData(failedDataInsertGuideline.content);
                    } else {
                        ClassicEditor.create(document.querySelector('#guideline-content-add')).then(editor => {
                            addGuidelineEditor = editor;
                            addGuidelineEditor.setData(failedDataInsertGuideline.content);
                        });
                    }
                    showGuidelineTab();
                    hideShowCard('add-guideline');
                }
            }

            // Product Handler function            

            // Edit Product Click
            function editData() {
                const dataForForm = currentProductData
                if (currentProductData) {
                    const form = $('#overviewForm');
                    form.find('textarea[name="description_edit"]').val(dataForForm.description);
                    form.find('input[name="version_edit"]').val(dataForForm.version);
                    form.find('input[name="url_video_edit"]').val(dataForForm.url_video);
                    form.find('input[name="url_image_edit"]').val(dataForForm.url_image);
                    form.find('input[name="url_demo_edit"]').val(dataForForm.url_demo);
                    form.find('input[name="username_demo_edit"]').val(dataForForm.username_demo);
                    form.find('input[name="password_demo_edit"]').val(dataForForm.password_demo);
                }

                // Switch the UI to edit mode
                $('#overviewForm').addClass('is-editing');
                $('#header-view-mode').hide();
                $('#header-edit-mode').removeClass('hidden');
                $('#tab-menu').hide();

                publishDatePicker = flatpickr("#publish_date_edit", {
                    altInput: true,
                    altFormat: "d M Y",
                    dateFormat: "Y-m-d",
                    defaultDate: dataForForm.publish_date
                });

                $('#top-price-edit').val(formatDecimal(dataForForm.top_price));
                $('#bottom-price-edit').val(formatDecimal(dataForForm.bottom_price));

                // Initialize dropdowns with the correct data
                renderChoices("edit_pic_overview", 'Select PIC', false, dataForForm.pic_guid);
                renderChoices("edit_owner_overview", 'Select Product Owner', false, dataForForm.product_owner_guid);

                // The team members data from a failed validation will be a simple array of GUIDs
                const teamMemberGuids = Array.isArray(dataForForm.team_members) && dataForForm.team_members.length > 0 ?
                    dataForForm.team_members.map(e => e.guid) :
                    dataForForm.team_members;
                renderChoices("edit_team_overview", 'Select Team Members', true, teamMemberGuids);

                renderChoices('edit_category_overview', 'Select Category', false, dataForForm.category_product_id);
                renderChoices('edit_status_overview', 'Select Status', false, dataForForm.status_product_id);

                
            }

            // Enable Deck Full Screen
            function renderFullScreen() {
                const iframe = document.getElementById('view-preview-iframe');
                if (!iframe) return;

                if (!document.fullscreenElement) {
                    if (iframe.requestFullscreen) iframe.requestFullscreen();
                    else if (iframe.mozRequestFullScreen) iframe.mozRequestFullScreen();
                    else if (iframe.webkitRequestFullscreen) iframe.webkitRequestFullscreen();
                    else if (iframe.msRequestFullscreen) iframe.msRequestFullscreen();
                } else {
                    if (document.exitFullscreen) document.exitFullscreen();
                }
            }

            // Decide if the description too long and need to truncate
            function setupDescriptionTruncation() {
                const descriptionContent = $('#product-description');
                const readMoreBtn = descriptionContent.next('.read-more-btn');

                if (descriptionContent.length && descriptionContent[0].scrollHeight > descriptionContent[0].clientHeight) {
                    readMoreBtn.show();
                }
            }

            // Guideline Handler

            // Render All the Guidelines then save it into guideline-list
            function renderGuidelines(guidelines) {
                const list = $('#guideline-list');
                list.empty();

                if (guidelines && guidelines.length > 0) {
                    guidelines.sort((a, b) => new Date(a.created_at) - new Date(b.created_at));

                    guidelines.forEach(g => {
                        let guidelineHTML = `
                                    <div class="guideline-item bg-white dark:bg-zink-700 border border-slate-200 dark:border-zink-500 rounded-lg p-4 mb-2 shadow-sm" data-id="${g.guid}">
                                        <h5 class="text-lg font-semibold text-slate-800 dark:text-zink-50 mb-2 text-wrap break-words">${g.title}</h5>
                                        
                                        <div id="guideline-content-${g.guid}" class="prose max-w-none dark:prose-invert text-slate-600 dark:text-zink-200 text-wrap break-words line-clamp-3">
                                            ${g.content}
                                        </div>`;
                                        
                                    if(g.content.length > 200){
                                        guidelineHTML += `   <button class="read-more-btn text-blue-500 items-left font-medium hover:underline" data-target="#guideline-content-${g.guid}">
                                            Show More
                                        </button>`
                                    }

                                   guidelineHTML += ` <div class="flex justify-between items-center mt-4 pt-3 border-t border-slate-200 dark:border-zink-500">
                                        <div class="text-xs text-slate-400 dark:text-zink-400">
                                            Last updated: ${formatDate(g.updated_at)}
                                        </div>
                                        <div class="relative dropdown">
                                            <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-lucide="more-horizontal" class="size-3"></i>
                                            </button>
                                            <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                        if (access["marketing-commercial-product"].is_update) {
                             guidelineHTML += `<li><a href="#" data-id="${g.guid}" class="btn-edit-guideline block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit</a></li>`;
                        }
                        if (access["marketing-commercial-product"].is_delete) {
                            guidelineHTML += `<li><a href="#" data-id="${g.guid}" class="btn-delete-guideline block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500"><i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete</a></li>`;
                        }

                        guidelineHTML += `</ul></div></div></div>`;
                        list.append(guidelineHTML);
                    });

                    list.find('.guideline-item').each(function() {
                        const contentDiv = $(this).find('.prose')[0];
                        const readMoreBtn = $(this).find('.read-more-btn');

                        if (contentDiv.scrollHeight > contentDiv.clientHeight) {
                            readMoreBtn.show();
                        }
                    });

                } else {
                    list.append('<p class="text-slate-500 dark:text-zink-200">No guidelines have been added for this product.</p>');
                }
                lucide.createIcons();
            }

            // Helper function

            // Hide and Show Element based on its type
            function hideShowCard(type) {
                $('.btn-back-card').off('click').on('click', function() {
                    hideShowElement(['div-dashboard'], ['div-add-guideline', 'div-edit-guideline']);
                    $('#header-preview-deck').text("Preview Deck");
                });

                if (type === "add-guideline") {
                    $('#header-preview-deck').text("Add Guideline");
                    hideShowElement(['div-add-guideline'], ['div-dashboard', 'div-edit-guideline']);
                } else if (type === "edit-guideline") {
                    $('#header-preview-deck').text("Edit Guideline");
                    hideShowElement(['div-edit-guideline'], ['div-dashboard', 'div-add-guideline']);
                } else if (type === "dashboard") {
                    $('#header-preview-deck').text("Preview Deck");
                    hideShowElement(['div-dashboard'], ['div-add-guideline', 'div-edit-guideline']);
                }
            }

            // Show any element inside elementToShowIds list and hide any element inside elementToHideIds list
            function hideShowElement(elementToShowIds, elementToHideIds) {
                elementToHideIds.forEach(id => {
                    $(`#${id}`).addClass('hidden');
                });

                elementToShowIds.forEach(id => {
                    $(`#${id}`).removeClass('hidden');
                });
            }

            // Format Date into shape of {DD MMM YYYY}, example : 26 Aug 2025
            function formatDate(dateString) {
                if (!dateString) return '—';
                const date = new Date(dateString);
                const day = String(date.getDate()).padStart(2, '0');
                const month = date.toLocaleString('default', {
                    month: 'short'
                });
                const year = date.getFullYear();
                return `${day} ${month} ${year}`;
            }

            // Format any number into shape of {xxx.xxx.xxx,00}, example : 234.000.000,00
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

        });
    </script>
    @endpush
</x-app-layout>