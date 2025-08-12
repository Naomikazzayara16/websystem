<x-app-layout>
    @section('title', 'Product')

    @push('page-css')
    {{-- You can add specific CSS here if needed --}}
    @endpush

    <style>
        .choices__inner {
            padding-left: 4px !important;
        }
    </style>

    <div class="grid grid-cols-12 gap-6">
        <div id="div-stats" class="col-span-12 xl:col-span-3">
            <div class="sticky top-[calc(theme('spacing.header')_*_1.3)] card">
                <div class="card-body p-3 flex flex-col ">
                    <div class="grid grid-cols-2 gap-6 mb-2">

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
                        <ul class="space-y-4 pl-2 text-sm font-semibold gap-2 flex flex-col">
                            @forelse($stats['most_dealing'] as $product)
                            <li class="flex items-center justify-between">
                                <span>{{ $product->name }}</span>
                                <span class="text-sm text-slate-500">{{ $product->deal_count }} Deals</span>
                            </li>
                            @empty
                            <li>No data available.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h6 class=" font-semibold text-lg bg-slate-100 rounded-md py-0.5 pl-2">Most View Product</h6>
                        <ul class="space-y-4 pl-2 text-sm font-semibold gap-2 flex flex-col">
                            @forelse($stats['most_viewed'] as $product)
                            <li class="flex items-center justify-between">
                                <span>{{ $product->name }}</span>
                                <span class="text-sm text-slate-500">{{ $product->view_count }} Views</span>
                            </li>
                            @empty
                            <li>No data available.</li>
                            @endforelse
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div id="div-overview" class="hidden col-span-12 h-full xl:col-span-6">
            <div class="card bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                <div class="card-body flex flex-row justify-between">
                    <h5 id="view-name" class="text-xl font-semibold text-center"></h5>
                    <div id="edit-on-overview"
                        class="justify-end flex flex-row gap-2 items-center text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/10 cursor-pointer">
                        <i data-lucide="file-edit" class="inline-block size-4 mr-1"></i><span>Edit</span>
                    </div>

                </div>
            </div>

            <div class="card" style="height: 95%; max-height: 70vh;">
                <div class="card-body flex flex-col h-full gap-6">
                    <div class="flex flex-row justify-start">
                        <ul id="tab-menu"
                            class="flex flex-wrap w-full text-sm font-medium text-center dark:border-zink-500 nav-tabs">
                            <li id="tab-overview" class="group {{ session('section') == 'overview' ? 'active' : '' }}">
                                <a href="javascript:void(0);" data-tab-toggle data-target="activity_tab"
                                    class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Overview</a>
                            </li>
                            <li id="tab-guidelines"
                                class="group {{ session('section') == 'guidelines' ? 'active' : '' }}">
                                <a href="javascript:void(0);" data-tab-toggle data-target="document_tab"
                                    class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Guidelines</a>
                            </li>
                        </ul>
                    </div>

                    <div id="view-overview-wrapper" class="flex flex-col gap-6 h-full ">
                        <form id="overviewForm">
                            <label id="overview-header-label" class="text-lg font-medium relative">Overview</label>
                            <input id="edit_guid_overview" type="hidden" />
                            <div>
                                <h6 class="font-semibold text-lg bg-slate-100 rounded-md py-0.5 pl-2">Description</h6>
                                <p id="view_description_overview" class="mt-2 text-slate-500"></p>
                                <textarea id="edit_description_overview" name="description"
                                    class="form-input mt-2 hidden" rows="4"></textarea>
                            </div>

                            <div>
                                <h6 class="font-semibold text-lg bg-slate-100 rounded-md py-0.5 pl-2">File History</h6>
                                <ul class="mt-2 pl-2 space-y-2 text-sm flex flex-col gap-2">
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Last Update:</span>
                                        <span class="font-normal w-3/4 text-right" id="view-updated-at"></span>
                                    </li>
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Created Date:</span>
                                        <span class="font-normal w-3/4 text-right" id="view-created-at"></span>
                                    </li>
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Version:</span>
                                        <span class="font-normal w-3/4 text-right" id="view_version_overview"></span>
                                        <input type="text" id="edit_version_overview" name="version"
                                            class="form-input w-3/4 hidden" />
                                    </li>
                                </ul>
                            </div>

                            <div>
                                <h6 class="font-semibold text-lg bg-slate-100 rounded-md py-0.5 pl-2">Product Detail
                                </h6>
                                <ul class="mt-2 pl-2 space-y-2 text-sm flex flex-col gap-2">
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Name:</span>
                                        <span class="font-normal w-3/4 text-right" id="view_name_overview"></span>
                                        <input type="text" id="edit_name_overview" name="name"
                                            class="form-input w-3/4 hidden" />
                                    </li>
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Product Owner:</span>
                                        <span class="font-normal w-3/4 text-right" id="view_owner_overview"></span>
                                        <select id="edit_owner_overview" name="product_owner"
                                            class="form-input w-3/4 hidden">
                                            <option value="">Select a Product Owner</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->name }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </li>
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">PIC:</span>
                                        <span class="font-normal w-3/4 text-right" id="view_pic_overview"></span>
                                        <select id="edit_pic_overview" name="pic_guid"
                                            class="form-input w-3/4 hidden">
                                            <option value="">Select a PIC</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </li>
                                    <li class="flex font-semibold justify-between items-start">
                                        <span class="w-1/4">The Team:</span>
                                        <span class="font-normal w-3/4 text-right" id="view_team_overview"></span>
                                        <select id="edit_team_overview" name="team_members[]" multiple
                                            class="form-input w-3/4 hidden">
                                            @foreach ($users as $user)
                                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </li>
                                </ul>
                            </div>

                            <div>
                                <h6 class="font-semibold text-lg bg-slate-100 rounded-md py-0.5 pl-2">Product Demo</h6>
                                <ul class="mt-2 pl-2 space-y-2 text-sm flex flex-col gap-2">
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Link Demo:</span>
                                        <span class="font-normal w-3/4 text-right"
                                            id="view_demo_url_overview"></span>
                                        <input type="url" id="edit_demo_url_overview" name="demo_url"
                                            class="form-input w-3/4 hidden" />
                                    </li>
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Username:</span>
                                        <span class="font-normal w-3/4 text-right"
                                            id="view_demo_username_overview"></span>
                                        <input type="text" id="edit_demo_username_overview" name="demo_username"
                                            class="form-input w-3/4 hidden" />
                                    </li>
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Password:</span>
                                        <span class="font-normal w-3/4 text-right"
                                            id="view_demo_password_overview"></span>
                                        <input type="text" id="edit_demo_password_overview" name="demo_password"
                                            class="form-input w-3/4 hidden" />
                                    </li>
                                    <li class="flex font-semibold justify-between items-center mt-2">
                                        <span class="w-1/4">Video Link:</span>
                                        <span class="font-normal w-3/4 text-right"
                                            id="view_video_url_overview"></span>
                                        <input type="url" id="edit_video_url_overview" name="video_url"
                                            class="form-input w-3/4 hidden" />
                                    </li>
                                    <li class="flex font-semibold justify-between items-center">
                                        <span class="w-1/4">Image Link:</span>
                                        <span class="font-normal w-3/4 text-right"
                                            id="view_image_url_overview"></span>
                                        <input type="url" id="edit_image_url_overview" name="image_url"
                                            class="form-input w-3/4 hidden" />
                                    </li>
                                </ul>
                            </div>


                            <div id="view-button" class="grid grid-cols-2 gap-3 mt-auto">
                                <button type="button"
                                    class="btn bg-orange-500 text-white hover:bg-orange-600">Request Access</button>
                                <button type="button" id="btn-download"
                                    class="btn bg-custom-500 text-white hover:bg-custom-600">Download</button>
                            </div>

                            <div id="edit-button" class="hidden grid grid-cols-2 gap-3 mt-auto">
                                <button type="button"
                                    class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50 btn-cancel-edit">Cancel</button>
                                <button type="submit"
                                    class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    <div id="loadingUpdate" class="hidden">
                                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                    </div>
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>

                    <div id="view-guideline-wrapper" class="h-full flex-col gap-4 hidden max-h-full "
                        style="overflow-y: hidden;">
                        <div class="flex flex-row justify-between">
                            <label class="text-lg  font-medium relative">Guidelines</label>
                            <div id="btn-add-guideline"
                                class="justify-end flex flex-row gap-2 items-center text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/10 cursor-pointer">
                                <i data-lucide="plus" class="inline-block size-4 mr-1"></i><span>Create</span>
                            </div>
                        </div>
                        <div id="guideline-list-container" class="h-max overflow-y-scroll">
                            <div id="guideline-list" class="flex flex-col gap-3">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <div id="div-file-view" class="col-span-12 xl:col-span-6 hidden h-full">
            <div class="card">
                <div class="card-body  div-deck-header flex items-center justify-between">
                    <h6 class=" text-xl font-semibold">Preview Deck</h6>
                    <div id="div-back" class="">
                        <button id="btn-back" class="flex items-center text-custom-500 hover:text-custom-800 btn"><span><i
                                    data-lucide="arrow-left"
                                    class="mr-2 size-4 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></button>
                    </div>
                </div>
            </div>

            <div class="card" style="height: 95%; max-height: 70vh;">
                <div id="div-dashboard" class="card-body h-full flex flex-col gap-5">
                    <div class="w-full  bg-slate-200 dark:bg-zink-600 rounded" style="height: 100%;">
                        <iframe id="view-preview-iframe" src="" class="w-full h-full border-0 aspect-video"></iframe>
                        <p id="view-preview-none" class="flex items-center justify-center h-full text-slate-500">No
                            preview available.</p>
                    </div>
                    <div class="flex justify-start">
                        <button id="btn-fullscreen"
                            class="btn bg-slate-500 text-white hover:bg-slate-600">FullScreen</button>
                    </div>
                </div>

                <div id="div-add-guideline" class="hidden">
                    <div id="guideline-editor-container" class="flex-shrink-0">
                        <form id="formAddGuideline">
                            <div
                                class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                                <h4 id="header-add-guideline">Add Guideline</h4>
                            </div>
                            <div class="flex flex-col gap-4 p-4">
                                <div>
                                    <label for="guideline-title-add"
                                        class="inline-block mb-2 text-base font-medium">Title</label>
                                    <input type="text" id="guideline-title-add" name="title" class="form-input"
                                        placeholder="Enter Text">
                                </div>
                                <div>
                                    <label for="guideline-title-add"
                                        class="inline-block mb-2 text-base font-medium">Content</label>
                                    <textarea id="guideline-content" name="content" class="min-h-20"></textarea>
                                </div>
                            </div>
                            <div
                                class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                                <button type="button"
                                    class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50 btn-back-card">Cancel</button>
                                <button type="submit"
                                    class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    <div id="loadingUpdate" class="hidden">
                                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                    </div>
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="div-edit-guideline" class="hidden">
                    <form id="formEditGuideline">
                        @csrf
                        @method('PUT')
                        <div class="flex flex-col h-full">
                            <input type="hidden" name="guid" id="edit-item-guid">
                            <div
                                class="flex items-center justify-start p-4 border-b border-slate-200 dark:border-zink-500">
                                <h5 id="header-edit-guideline">Edit Guideline</h5>

                            </div>
                            <div class="p-4 flex flex-col gap-3">
                                <input type="hidden" id="edit-guideline-id">
                                <div>
                                    <label for="edit-guideline-title"
                                        class="inline-block mb-2 text-base font-medium">Title</label>
                                    <input type="text" id="edit-guideline-title" name="title" class="form-input"
                                        placeholder="Enter Text">
                                </div>
                                <div>
                                    <label for="edit-guideline-content"
                                        class="inline-block mb-2 text-base font-medium">Content</label>
                                    <textarea id="edit-guideline-content" name="edit_guideline_content"
                                        style="min-height: 200px;"></textarea>
                                </div>
                            </div>
                            <div
                                class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                                <button type="button"
                                    class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50 btn-back-card">Cancel</button>
                                <button type="submit"
                                    class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    <div id="loadingUpdate" class="hidden">
                                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                    </div>
                                    Save
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>

        <div id="div-list" class="col-span-12 xl:col-span-9">
            <div class="card">
                <div class="card-body">
                    <table id="basic_tables" class="w-full display">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Product</th>
                                <th style="10%">Price</th>
                                <th style="10%">Last updates</th>
                                <th style="width: 10%;">Created at</th>
                                <th style="width: 10%;">Created by</th>
                                <th style="width: 10%;">PIC</th>
                                <th style="width: 10%;">Category</th>
                                <th style="width: 5%;">Ver</th>
                                <th style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="drawer-add" drawer-end
        class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formAdd" class="flex flex-col h-full" method="POST" action="{{ route('commercial-product-add-data') }}"
            enctype="multipart/form-data">
            @csrf
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h4 id="drawer-add-title">Add Product</h4>
                <button type="button" class="text-slate-500 hover:text-slate-700" data-drawer-close="drawer-add"><i
                        data-lucide="x" class="size-4"></i></button>
            </div>

            <div class="p-4 overflow-y-auto">
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <strong class="font-bold">Whoops!</strong>
                        <span class="block sm:inline">Something went wrong.</span>
                        <ul class="mt-3 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="name_add" class="inline-block mb-2 text-base font-medium">Product Name <span
                                class="text-red-400">*</span></label>
                        <input id="name_add" placeholder="Input Product Name" type="text" name="name"
                            class="form-input" value="{{ old('name') }}" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="code_add" class="inline-block mb-2 text-base font-medium">Product Code</label>
                            <input id="code_add" placeholder="e.g., 202501" type="number" name="code"
                                class="form-input" value="{{ old('code') }}">
                        </div>
                        <div>
                            <label for="version_add" class="inline-block mb-2 text-base font-medium">Version</label>
                            <input value="1.0" id="version_add" type="text" name="version" class="form-input"
                                value="{{ old('version', '1.0') }}" placeholder="e.g., 1.0">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="category_add" class="inline-block mb-2 text-base font-medium">Category <span
                                    class="text-red-400">*</span></label>
                            <select name="category_id" id="category_add" required>
                                <option value="">Select a category</option>
                                @foreach ($allCategories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="status_add" class="inline-block mb-2 text-base font-medium">Status <span
                                    class="text-red-400">*</span></label>
                            <select name="status_id" id="status_add" required>
                                <option value="">Select a status</option>
                                @foreach ($allStatuses as $status)
                                    <option value="{{ $status->id }}"
                                        {{ old('status_id') == $status->id ? 'selected' : '' }}>{{ $status->value1 }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="bottom_price_add" class="inline-block mb-2 text-base font-medium">Bottom Price
                                <span class="text-red-400">*</span></label>
                            <input id="bottom_price_add" type="number" name="bottom_price" class="form-input"
                                step="0.01" placeholder="Input Price" value="{{ old('bottom_price') }}" required>
                        </div>
                        <div>
                            <label for="top_price_add" class="inline-block mb-2 text-base font-medium">Top Price <span
                                    class="text-red-400">*</span></label>
                            <input id="top_price_add" type="number" name="top_price" class="form-input"
                                step="0.01" placeholder="Input Price" value="{{ old('top_price') }}" required>
                        </div>
                    </div>

                    <div>
                        <label for="pic_guid_add" class="inline-block mb-2 text-base font-medium">PIC</label>
                        <select name="pic_guid" id="pic_guid_add">
                            <option value="">Select a PIC</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->guid }}"
                                    {{ old('pic_guid') == $user->guid ? 'selected' : '' }}>{{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="product_owner_add" class="inline-block mb-2 text-base font-medium">Product
                            Owner</label>
                        <select name="product_owner" id="product_owner_add">
                            <option value="">Select a Product Owner</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->name }}"
                                    {{ old('product_owner') == $user->name ? 'selected' : '' }}>{{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="team_members_add" class="inline-block mb-2 text-base font-medium">Team
                            Members</label>
                        <select name="team_members[]" id="team_members_add" multiple>
                            @foreach ($users as $user)
                                <option value="{{ $user->guid }}"
                                    {{ is_array(old('team_members')) && in_array($user->guid, old('team_members')) ? 'selected' : '' }}>
                                    {{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="publish_date_add" class="inline-block mb-2 text-base font-medium">Publish
                            Date</label>
                        <input id="publish_date_add" type="date" name="publish_date" class="form-input"
                            value="{{ old('publish_date') }}">
                    </div>
                    <div>
                        <label for="description_add"
                            class="inline-block mb-2 text-base font-medium">Description</label>
                        <textarea id="description_add" name="description" class="form-input"
                            rows="3">{{ old('description') }}</textarea>
                    </div>
                    <hr>
                    <div>
                        <label for="demo_url_add" class="inline-block mb-2 text-base font-medium">Demo URL</label>
                        <input id="demo_url_add" type="url" name="demo_url" class="form-input"
                            placeholder="https://example.com/report" value="{{ old('demo_url') }}">
                    </div>
                    <div>
                        <label for="demo_username_add" class="inline-block mb-2 text-base font-medium">Demo
                            Username</label>
                        <input id="demo_username_add" type="url" name="demo_username" class="form-input"
                            placeholder="https://example.com/report" value="{{ old('demo_username') }}">
                    </div>
                    <div>
                        <label for="demo_password_add" class="inline-block mb-2 text-base font-medium">Demo
                            Password</label>
                        <input id="demo_password_add" type="text" name="demo_password" class="form-input"
                            placeholder="Optional password">
                    </div>
                    <div>
                        <label for="video_url_add" class="inline-block mb-2 text-base font-medium">Video URL</label>
                        <input id="video_url_add" type="url" name="video_url" class="form-input"
                            placeholder="Insert Video URL" value="{{ old('video_url') }}">
                    </div>
                    <div>
                        <label for="image_url_add" class="inline-block mb-2 text-base font-medium">Photo URL</label>
                        <input id="image_url_add" type="url" name="image_url" class="form-input"
                            placeholder="Insert Photo URL" value="{{ old('image_url') }}">
                    </div>
                    <div>
                        <label for="deck_file_add" class="inline-block mb-2 text-base font-medium">Deck (PDF)</label>
                        <input id="deck_file_add" type="file" name="deck_file" class="form-file" accept=".pdf">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 p-4 mt-auto">
                <button type="button" data-drawer-close="drawer-add"
                    class="btn bg-slate-100 text-slate-500 hover:bg-slate-200">Cancel</button>
                <button id="buttonAdd" type="submit"
                    class="btn bg-custom-500 text-white hover:bg-custom-600">Save</button>
            </div>
        </form>
    </div>


    <div id="filter-modal" modal-center
        class="fixed flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h5 class="text-16">Filter Data</h5>
                <button data-modal-close="filter-modal"
                    class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500"><i data-lucide="x"
                        class="size-5"></i></button>
            </div>
            <div class="grid grid-cols-1 gap-5 p-4">
                <div>
                    <label for="pic_filter" class="inline-block mb-2 text-base font-medium">PIC <span
                            class="text-red-400">*</span></label>
                    <select name="pic_guid" id="pic_filter">
                        <option value="">Select a PIC</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->guid }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="category_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                    <select name="category_id" id="category_filter">
                        <option value="">Select a category</option>
                        @foreach ($allCategories as $category)
                            <option value="{{ $category->id }}">{{ $category->category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="product_owner_filter" class="inline-block mb-2 text-base font-medium">Product
                        Owner</label>

                    <select name="product_owner" id="product_owner_filter" multiple>
                        @foreach ($users as $user)
                            <option value="{{ $user->guid }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
            <div class="flex items-center justify-end gap-2 p-4 mt-auto border-t border-slate-200 dark:border-zink-500">
                <button type="button" id="reset-filter"
                    class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                <button type="button" id="apply-filter"
                    class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
            </div>
        </div>
    </div>


    <div id="drawer-edit" drawer-end
        class="fixed inset-y-0 flex flex-col md:w-1/2 lg:w-1/2 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 xl:w-1/3 2xl:w-1/4 z-drawer show dark:bg-zink-600">
        <form id="formEdit" class="flex flex-col h-full" data-action-form-class="edit" method="POST"
            action="{{ route('commercial-product-edit-data') }}">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h4 id="drawer-edit-title-drawer">Edit Product</h4>
                <button type="reset" data-drawer-close="drawer-edit"><i data-lucide="x"
                        class="transition-all duration-200 ease-linear size-4 text-slate-500 hover:text-slate-700 dark:text-zink-200 dark:hover:text-zink-50"></i></button>
            </div>

            <div class="p-4 overflow-y-auto">
                <input type="hidden" id="guid_edit_drawer" name="guid">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="name_edit" class="inline-block mb-2 text-base font-medium">Product Name <span
                                class="text-red-400">*</span></label>
                        <input id="name_edit" type="text" name="name" class="form-input"
                            value="{{ old('name') }}">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="code_edit" class="inline-block mb-2 text-base font-medium">Product
                                Code</label>
                            <input id="code_edit" type="number" name="code" class="form-input"
                                value="{{ old('code') }}">
                        </div>
                        <div>
                            <label for="version_edit" class="inline-block mb-2 text-base font-medium">Version</label>
                            <input id="version_edit" type="text" name="version" class="form-input"
                                value="{{ old('version', '1.0') }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="category_edit" class="inline-block mb-2 text-base font-medium">Category <span
                                    class="text-red-400">*</span></label>
                            <select name="category_id" id="category_edit" required>
                                <option value="">Select a category</option>
                                @foreach ($allCategories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="status_edit" class="inline-block mb-2 text-base font-medium">Status <span
                                    class="text-red-400">*</span></label>
                            <select name="status_id" id="status_edit" required>
                                <option value="">Select a status</option>
                                @foreach ($allStatuses as $status)
                                    <option value="{{ $status->id }}"
                                        {{ old('status_id') == $status->id ? 'selected' : '' }}>{{ $status->value1 }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="bottom_price_edit" class="inline-block mb-2 text-base font-medium">Bottom Price
                                <span class="text-red-400">*</span></label>
                            <input id="bottom_price_edit" type="number" name="bottom_price" class="form-input"
                                step="0.01" value="{{ old('bottom_price') }}">
                        </div>
                        <div>
                            <label for="top_price_edit" class="inline-block mb-2 text-base font-medium">Top Price <span
                                    class="text-red-400">*</span></label>
                            <input id="top_price_edit" type="number" name="top_price"
                                value="{{ old('top_price') }}" class="form-input" step="0.01" required>
                        </div>
                    </div>

                    <div>
                        <label for="pic_guid_edit" class="inline-block mb-2 text-base font-medium">PIC</label>
                        <select name="pic_guid" id="pic_guid_edit">
                            <option value="">Select a PIC</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->guid }}"
                                    {{ old('pic_guid') == $user->guid ? 'selected' : '' }}>{{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="product_owner_edit" class="inline-block mb-2 text-base font-medium">Product
                            Owner</label>
                        <select name="product_owner" id="product_owner_edit">
                            <option value="">Select a Product Owner</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->name }}"
                                    {{ old('product_owner') == $user->name ? 'selected' : '' }}>{{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="team_members_edit" class="inline-block mb-2 text-base font-medium">Team
                            Members</label>
                        <select name="team_members[]" id="team_members_edit" multiple>
                            @foreach ($users as $user)
                                <option value="{{ $user->guid }}"
                                    {{ is_array(old('team_members')) && in_array($user->guid, old('team_members')) ? 'selected' : '' }}>
                                    {{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="publish_date_edit" class="inline-block mb-2 text-base font-medium">Publish
                            Date</label>
                        <input id="publish_date_edit" type="date" name="publish_date"
                            value="{{ old('publish_date') }}" class="form-input">
                    </div>

                    <div>
                        <label for="description_edit"
                            class="inline-block mb-2 text-base font-medium">Description</label>
                        <textarea id="description_edit" name="description" class="form-input"
                            rows="3">{{ old('description') }}</textarea>
                    </div>

                    <hr>
                    <div>
                        <label for="demo_url_edit" class="inline-block mb-2 text-base font-medium">Demo URL</label>
                        <input id="demo_url_edit" value="{{ old('demo_url') }}" type="url" name="demo_url"
                            class="form-input">
                    </div>
                    <div>
                        <label for="demo_username_edit" class="inline-block mb-2 text-base font-medium">Demo
                            Username</label>
                        <input id="demo_username_edit" type="text" name="demo_username"
                            value="{{ old('demo_username') }}" class="form-input">
                    </div>
                    <div>
                        <label for="demo_password_edit" class="inline-block mb-2 text-base font-medium">Demo
                            Password</label>
                        <input id="demo_password_edit" value="{{ old('demo_password') }}" type="text"
                            name="demo_password" class="form-input">
                    </div>
                    <div>
                        <label for="video_url_edit" class="inline-block mb-2 text-base font-medium">Media URL</label>
                        <input id="video_url_edit" type="url" name="video_url" class="form-input"
                            value="{{ old('video_url') }}">
                    </div>
                    <div>
                        <label for="image_url_edit" class="inline-block mb-2 text-base font-medium">Media URL</label>
                        <input id="image_url_edit" type="url" name="image_url" value="{{ old('image_url') }}"
                            class="form-input">
                    </div>
                    <div>
                        <label for="deck_file_edit" class="inline-block mb-2 text-base font-medium">Deck (Current: <a
                                id="current_preview_file" href="#" target="_blank"
                                class="text-blue-500">None</a>)</label>
                        <input id="deck_file_edit" type="file" name="deck_file" class="form-file"
                            accept=".pdf">
                    </div>
                </div>

                <div class="flex items-right justify-end gap-2 mt-4">
                    <button type="reset" id="close-drawer" data-drawer-close="drawer-edit"
                        class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Cancel</button>

                    <button id="buttonEdit" type="submit"
                        class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                        <div id="loadingEdit" class="hidden">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </div>
                        Save
                    </button>
                </div>
            </div>

            @push('page-js')
                <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
                <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

                <script src="{{ asset('assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>

                <script>
                    $(document).ready(function() {
                        const PDFJS_VIEWER_URL = '{{ asset('assets/libs/pdfjs/web/viewer.html') }}';
                        var access = <?php echo json_encode(session('permission_access')); ?>;
                        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const urlParams = new URLSearchParams(window.location.search);

                        let currentProductData = null;
                        let addGuidelineEditor;
                        let editGuidelineEditor;
                        let isEditingGuideline = false;
                        let editingGuidelineId = null;

                        var picSelected = null;
                        var productOwnerSelected = null;
                        var team_membersSelected = null;
                        var categoryIdSelected = null;
                        var statusIdSelected = null;
                        var isEditingProduct = false;

                        initialDataTable(true);

                        actionButtonDatatableClick('basic_tables', 'view-data', 'view', null, null);
                        actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
                        actionButtonDatatableClick('basic_tables', 'delete-data', 'delete',
                            "{{ route('commercial-product-view-data') }}");
                        coloringCategory();

                        if (urlParams.has("delete")) {
                            const guid = urlParams.get("delete");
                            swal("{{ route('commercial-product-view-data') }}", guid);
                        }

                        if (urlParams.has("add")) {
                            openDrawerAdd();
                        }

                        $('#btn-back').on('click', function() {
                            toggleDetailProduct(false);
                        });

                        $('#edit-on-overview').on('click', function() {
                            const guid = currentProductData.guid;
                            editDataOverview(guid);
                        })

                        // Added handler for the cancel button in the overview edit mode
                        $('.btn-cancel-edit').on('click', function(e) {
                            e.preventDefault();
                            toggleEditProduct();
                        });

                        $('#tab-overview a').on('click', function() {
                            $('#tab-overview').addClass('active');
                            $('#tab-guidelines').removeClass('active');
                            $('#view-overview-wrapper').show();
                            $('#view-guideline-wrapper').hide();
                        });

                        $('#tab-guidelines a').on('click', function() {
                            $('#tab-guidelines').addClass('active');
                            $('#tab-overview').removeClass('active');
                            $('#view-overview-wrapper').hide();
                            $('#view-guideline-wrapper').css('display', 'flex');
                            renderGuidelines(currentProductData.guidelines);
                        });

                        $('#formAddGuideline').on('submit', function(e) {
                            e.preventDefault();

                            const titleAdd = $('#guideline-title-add').val();
                            const contentAdd = addGuidelineEditor.getData();

                            $.ajax({
                                url: "{{ route('guideline-add-data') }}", // YOUR ROUTE
                                type: 'POST',
                                data: {
                                    _token: CSRF_TOKEN,
                                    product_guid: currentProductData.guid,
                                    title: titleAdd,
                                    content: contentAdd
                                },
                                success: function(response) {
                                    showToast("success", response['success'])
                                    addGuidelineEditor.setData('');
                                    refreshProductData();
                                },
                                error: function() {
                                    Swal.fire('Error!', 'Something went wrong.', 'error');
                                }
                            });
                        });

                        $('#formEditGuideline').on('submit', function(e) {
                            e.preventDefault();
                            const guid = $('#edit-guideline-id').val();
                            const titleEdit = $("#edit-guideline-title").val();
                            const contentEdit = editGuidelineEditor.getData();

                            $.ajax({
                                url: `{{ route('guideline-edit-data', ['guid' => ':guid']) }}`.replace(
                                    ':guid', guid),
                                type: 'PUT',
                                data: {
                                    _token: CSRF_TOKEN,
                                    title: titleEdit,
                                    content: contentEdit,
                                },
                                success: function(response) {
                                    toggleElementState('edit-guideline-modal', false, 0);
                                    refreshProductData();
                                    showToast("success", response['success']);
                                },
                                error: function() {
                                    Swal.fire('Error!', 'Something went wrong.', 'error');
                                }
                            });
                        });

                        $(document).on('click', '.btn-edit-guideline', function(e) {
                            e.preventDefault();
                            const id = $(this).data('id');
                            const guideline = currentProductData.guidelines.find(g => g.id === id);
                            if (guideline) {
                                $('#edit-guideline-id').val(guideline.id);

                                $('#edit-guideline-title').val(guideline.title);
                                editGuidelineEditor.setData(guideline.content);
                                hideShowCard('Edit Guideline', 'edit-guideline');
                            }
                        });

                        $('#btn-add-guideline').on('click', function() {
                            hideShowCard('Add Guideline', 'add-guideline');
                        })

                        $('#btn-fullscreen').on('click', function() {
                            renderFullScreen();
                        });

                        $('#apply-filter').on('click', function(e) {
                            toggleElementState('filter-modal', false, null);
                            initialDataTable(true);
                        })

                        $('#reset-filter').on('click', function(e) {
                            e.preventDefault();
                            renderChoices('pic_filter', 'Select PIC', true, null);
                            renderChoices('category_filter', 'Select Category', true, null);
                            renderChoices('product_owner_filter', 'Select Project Owner', true, null);
                        })


                        $(document).on('click', '.btn-delete-guideline', function() {
                            const guid = $(this).data('id');
                            Swal.fire({
                                title: 'Are you sure?',
                                text: "You won't be able to revert this!",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Yes, delete it!'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $.ajax({
                                        url: `{{ route('guideline-delete-data', ['guid' => ':guid']) }}`
                                            .replace(':guid', guid),
                                        type: 'DELETE',
                                        data: {
                                            _token: CSRF_TOKEN
                                        },
                                        success: function(response) {
                                            refreshProductData();
                                            Swal.fire('Deleted!', response.success, 'success');
                                        },
                                        error: function() {
                                            Swal.fire('Error!',
                                                'Could not delete the guideline.',
                                                'error');
                                        }
                                    });
                                }
                            });
                        });

                        ClassicEditor
                            .create(document.querySelector('#guideline-content'))
                            .then(editor => {
                                addGuidelineEditor = editor;
                            })
                            .catch(error => {
                                console.error('Error initializing add editor:', error);
                            });

                        ClassicEditor
                            .create(document.querySelector('#edit-guideline-content'))
                            .then(editor => {
                                editGuidelineEditor = editor;
                            })
                            .catch(error => {
                                console.error('Error initializing edit editor:', error);
                            });

                        function showDetailView(data) {
                            currentProductData = data;
                            $('#view-name').text(data.name || '-');
                            $('#view-updated-at').text(formatDate(data.updated_at));
                            $('#view-created-at').text(formatDate(data.created_at));

                            // Populate overview tab data
                            $('#view_description_overview').html(data.description || '-');
                            $('#view_version_overview').text(data.version || '-');
                            $('#view_name_overview').text(data.name || '-');
                            $('#view_owner_overview').text(data.product_owner || '-');
                            $('#view_pic_overview').text(data.pic_name || '-');

                            console.log("Team Members:", data.team_members);
                            $('#view_team_overview').html(data.team_members && data.team_members.length > 0 ? data.team_members.map(member => member.name).join('<br>') : '-');
                            $('#view_demo_url_overview').html(data.demo_url || '-');
                            $('#view_demo_username_overview').html(data.demo_username || '-');
                            $('#view_demo_password_overview').html(data.demo_password || '-');
                            $('#view_video_url_overview').html(data.video_url || '-');
                            $('#view_image_url_overview').html(data.image_url || '-');


                            if (data.deck_file && data.deck_file.url) {
                                const previewUrl = `${PDFJS_VIEWER_URL}?file=${encodeURIComponent(data.deck_file.url)}`;
                                $('#view-preview-iframe').attr('src', previewUrl).show();
                                $('#btn-download').attr('href', data.deck_file.url).attr('download',
                                    `deck-${data.name}.pdf`);
                                $('#view-preview-none').hide();

                            } else {
                                $('#view-preview-iframe').hide();
                                $('#view-preview-none').show();
                                $('#btn-download').removeAttr('href').removeAttr('download');
                            }

                            $('#tab-overview').addClass('active');
                            $('#tab-guidelines').removeClass('active');

                            toggleDetailProduct(true);
                        };

                        function toggleDetailProduct(isActive) {
                            if (isActive) {
                                $('#div-stats').hide();
                                $('#div-overview').show();
                                $('#div-list').hide();
                                $('#div-file-view').show();
                                $('#div-deck-header').show();
                                $('#div-back').addClass('flex');
                                $('#view-guideline-wrapper').hide();
                                $('#view-overview-wrapper').show();

                            } else {
                                $('#div-stats').show();
                                $('#div-overview').hide();
                                $('#div-list').show();
                                $('#div-file-view').hide();
                                $('#div-deck-header').hide();
                                $('#div-back').removeClass('flex');
                            }
                        }

                        function openDrawerAdd() {
                            $('#formAdd')[0].reset();
                            $('#drawer-add-title').text('Add New Product');

                            renderChoices("pic_guid_add", "Select PIC", false, picSelected);
                            renderChoices("category_add", "Select Category", false, categoryIdSelected);
                            renderChoices("status_add", 'Select Status', false, statusIdSelected)
                            renderChoices("product_owner_add", "Select Product Owner", false, productOwnerSelected);
                            renderChoices("team_members_add", 'Select Team Members', true, team_membersSelected);

                            toggleElementState('drawer-add', true);
                        }

                        function refreshProductData() {
                            if (currentProductData) {
                                const url =
                                    `{{ route('commercial-product-detail-data', ['guid' => ':guid']) }}`.replace(':guid',
                                        currentProductData.guid);
                                $.get(url, function(response) {
                                    currentProductData = response.data || response;
                                    renderGuidelines(currentProductData.guidelines);
                                });
                            }
                        }

                        function coloringCategory() {
                            const cards = document.querySelectorAll('.category-card');

                            if (cards.length > 0) {
                                const colors = generateLightColor(cards.length);
                                cards.forEach((card, index) => {
                                    card.style.backgroundColor = colors[index];
                                });
                            }
                        }

                        function renderFullScreen() {
                            const iframe = document.getElementById('view-preview-iframe');

                            if (!document.fullscreenElement) {
                                if (iframe.requestFullscreen) {
                                    iframe.requestFullscreen();
                                } else if (iframe.mozRequestFullScreen) { // Firefox
                                    iframe.mozRequestFullScreen();
                                } else if (iframe.webkitRequestFullscreen) { // Chrome, Safari, and Opera
                                    iframe.webkitRequestFullscreen();
                                } else if (iframe.msRequestFullscreen) { // IE/Edge
                                    iframe.msRequestFullscreen();
                                }
                            } else {
                                if (document.exitFullscreen) {
                                    document.exitFullscreen();
                                } else if (document.mozCancelFullScreen) { // Firefox
                                    document.mozCancelFullScreen();
                                } else if (document.webkitExitFullscreen) { // Chrome, Safari, and Opera
                                    document.webkitExitFullscreen();
                                } else if (document.msExitFullscreen) { // IE/Edge
                                    document.msExitFullscreen();
                                }
                            }
                        }

                        function renderGuidelines(guidelines) {
                            const list = $('#guideline-list');
                            list.empty();

                            if (guidelines && guidelines.length > 0) {

                                guidelines.sort((a, b) => a.order - b.order);

                                guidelines.forEach(g => {
                                    let guidelineHTML = `
                               <div class="guideline-item bg-white dark:bg-zink-700 border border-slate-200 dark:border-zink-500 rounded-lg p-4 mb-4 shadow-sm" data-id="${g.id}">
                                   
                                   <h5 class="text-lg font-semibold text-slate-800 dark:text-zink-50 mb-2">${g.title}</h5>

                                   <div class="prose max-w-none dark:prose-invert text-slate-600 dark:text-zink-200">${g.content}</div>

                                   <div class="flex justify-between items-center mt-4 pt-3 border-t border-slate-200 dark:border-zink-500">
                                       
                                       <div class="text-xs text-slate-400 dark:text-zink-400">
                                           Last updated: ${formatDate(g.updated_at)}
                                       </div>

                                       <div class="flex items-center space-x-2">
                               `;

                                    if (access['marketing-commercial-product'].is_update) {
                                        guidelineHTML += `
                                       <a href="#" class="btn-edit-guideline flex items-center justify-center size-8 p-0 text-slate-500 btn bg-slate-100 hover:text-sky-500 hover:bg-sky-100 focus:bg-sky-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-sky-500/20 dark:hover:text-sky-500 dark:focus:bg-sky-500/20" data-id="${g.id}" title="Edit">
                                           <i data-lucide="edit" class="size-4"></i>
                                       </a>
                                   `;
                                    }

                                    if (access['marketing-commercial-product'].is_delete) {
                                        guidelineHTML += `
                                       <a href="#" class="btn-delete-guideline flex items-center justify-center size-8 p-0 text-slate-500 btn bg-slate-100 hover:text-red-500 hover:bg-red-100 focus:bg-red-100 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-500 dark:focus:bg-red-500/20" data-id="${g.id}" title="Delete">
                                           <i data-lucide="trash-2" class="size-4"></i>
                                       </a>
                                   `;
                                    }

                                    guidelineHTML += `
                                       </div>
                                   </div>
                               </div>
                               `;

                                    list.append(guidelineHTML);
                                });
                            } else {
                                list.append(
                                    '<p class="text-slate-500 dark:text-zink-200">No guidelines have been added for this product.</p>'
                                    );
                            }
                            lucide.createIcons();
                        }

                        function toggleGuidelines(isActive) {
                            if (isActive) {
                                $('#view-guideline-wrapper').show();
                                $('#view-preview-wrapper').hide();
                                renderGuidelines(currentProductData.guidelines);

                                $('#btn-show-guidelines').text('Hide Guidelines')
                            } else {
                                $('#view-guideline-wrapper').hide();
                                $('#view-preview-wrapper').show();

                                $('#btn-show-guidelines').text('Show Guidelines')
                            }
                        }

                        function initialDataTable(isFilter) {

                            const url = "{{ route('commercial-product-datatable-data') }}"
                            const filters = ['pic_filter', 'category_filter'];
                            const columns = [{
                                data: 'name',
                                name: 'name',
                                orderable: false,
                                searchable: false
                            }, {
                                data: 'price',
                                name: 'price',
                                orderable: false,
                                searchable: false
                            }, {
                                data: 'updated_at',
                                name: 'updated_at',
                                orderable: false,
                                searchable: false,
                                render: data => formatDate(data)
                            }, {
                                data: 'created_at',
                                name: 'created_at',
                                orderable: false,
                                searchable: false,
                                render: data => formatDate(data)
                            }, {
                                data: 'created_by_name',
                                name: 'created_by',
                                orderable: false,
                                searchable: false
                            }, {
                                data: 'pic_name',
                                name: 'pic.name',
                                orderable: false,
                                searchable: false
                            }, {
                                data: 'category_name',
                                name: 'category',
                                orderable: false,
                                searchable: false
                            }, {
                                data: 'version',
                                name: 'version',
                                orderable: false,
                                searchable: false
                            }, {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false,
                                render: function(data, type, row) {
                                    let html = "";
                                    html += `
                               <div class="flex justify-center items-center">
                                   <div class="relative dropdown">
                                       <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                           <i data-lucide="more-horizontal" class="size-3"></i>
                                       </button>
                                       <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;
                                    if (access["marketing-commercial-product"].is_read) {
                                        html += `<li>
                                       <a href="{{ route('commercial-product-view-data') }}?view=${row['guid']}" data-guid="${row['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                           <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                       </a>
                                   </li>`;
                                    }

                                    if (access["marketing-commercial-product"].is_update) {
                                        html += `<li>
                                               <a href="{{ route('commercial-product-view-data') }}?edit=${row['guid']}" data-guid="${row['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                   <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                               </a>
                                           </li>`;
                                    }

                                    if (access["marketing-commercial-product"].is_delete) {
                                        html += `<li>
                                               <a href="{{ route('commercial-product-view-data') }}?delete=${row['guid']}" data-guid="${row['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                   <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                               </a>
                                           </li>`;
                                    }

                                    html += `</ul>
                                           </div>
                                       </div>
                                       </div>`;

                                    return html;
                                }

                            }]

                            let button = []

                            if (access["marketing-commercial-product"].is_create) {
                                button.push({
                                    text: `<a href="{{ route('commercial-product-view-data') }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>`,
                                    className: "text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100",
                                    action: function(e, dt, node, config) {
                                        openDrawerAdd();
                                    }
                                })
                            }

                            let toolButtons = []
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
                            })
                        }

                        function openFilterModal() {
                            renderChoices("pic_filter", 'Select PIC', $('#pic_filter').val());
                            renderChoices("category_filter", 'Select Category', $('#category_filter').val());
                            renderChoices('product_owner_filter', 'Select Project Owner', $('#product_owner_filter')
                                .val());
                            toggleElementState('filter-modal', true, 0);
                        }

                        function viewData(guid) {
                            const url = `{{ route('commercial-product-detail-data', ['guid' => ':guid']) }}`.replace(':guid',
                                guid);

                            $.get(url, function(data) {
                                showDetailView(data);
                            }).fail(function() {
                                alert('Could not fetch product details.');
                            });
                        }

                        function editData(guid) {
                            const url = `{{ route('commercial-product-detail-data', ['guid' => ':guid']) }}`.replace(':guid',
                                guid);

                            $.get(url, function(response) {
                                const data = response.data || response;

                                $('#drawer-edit-title-drawer').text('Edit Product');
                                $('#guid_edit_drawer').val(data.guid);
                                $('#name_edit').val(data.name);
                                $('#code_edit').val(data.code);
                                $('#version_edit').val(data.version);
                                $('#bottom_price_edit').val(data.bottom_price);
                                $('#top_price_edit').val(data.top_price);
                                $('#publish_date_edit').val(data.publish_date);
                                $('#description_edit').val(data.description);
                                $('#demo_url_edit').val(data.demo_url)
                                $('#demo_username_edit').val(data.demo_username);
                                $('#demo_password_edit').val(data.demo_password);
                                $('#video_url_edit').val(data.video_url);
                                $('#image_url_edit').val(data.image_url);

                                if (data.deck_file) {
                                    $('#current_preview_file').attr('href', data.deck_file.url).text(
                                        'View Current File');
                                } else {
                                    $('#current_preview_file').removeAttr('href').text('None');
                                }

                                renderChoices("pic_guid_edit", 'Select PIC', false, data.pic_guid);
                                renderChoices("category_edit", 'Select Category', false, data.category_id);
                                renderChoices("status_edit", 'Select Status', false, data.status_id);
                                renderChoices("product_owner_edit", 'Select Product Owner', false, data
                                    .product_owner);
                                // CORRECT
                                renderChoices("team_members_edit", 'Select Team Members', true, data.team_members.map(
                                    member => member.guid));

                                toggleElementState('drawer-edit', true, 0);

                            }).fail(function() {
                                alert('Could not fetch product details for editing.');
                            });
                        }

                        function editDataOverview(guid) {
                            const url = `{{ route('commercial-product-detail-data', ['guid' => ':guid']) }}`.replace(':guid',
                                guid);

                            $.get(url, function(response) {
                                const data = response.data || response;

                                console.log("data : ", data);

                                $('#overview-header-label').text('Edit Product');
                                $('#view-name').text('---');

                                $('#edit_guid_overview').val(data.guid);
                                $('#edit_name_overview').val(data.name);
                                $('#edit_description_overview').val(data.description);
                                $('#edit_version_overview').val(data.version);
                                $('#edit_owner_overview').val(data.product_owner);
                                $('#edit_pic_overview').val(data.pic_guid);
                                $('#edit_team_overview').val(data.team_member_guid);
                                $('#edit_demo_url_overview').val(data.demo_url);
                                $('#edit_demo_username_overview').val(data.demo_username);
                                $('#edit_demo_password_overview').val(data.demo_password);
                                $('#edit_video_url_overview').val(data.video_url);
                                $('#edit_image_url_overview').val(data.image_url);

                                renderChoices("edit_pic_overview", 'Select PIC', false, data.pic_guid);
                                renderChoices("edit_owner_overview", 'Select Product Owner', false, data
                                    .product_owner);
                                renderChoices("edit_team_overview", 'Select Team Members', true, data
                                    .team_member_guid);

                                hideShowCard("Edit Data", 'edit-product');

                            }).fail(function() {
                                alert('Could not fetch product details for editing.');
                            });
                        }

                        function formatDate(dateString) {
                            if (!dateString) return '—';
                            const options = {
                                year: 'numeric',
                                month: 'short',
                                day: 'numeric'
                            };
                            return new Date(dateString).toLocaleDateString(undefined, options);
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
                                paging: true,
                                autoHeight: true,
                                info: false,
                                ajax: {
                                    url: ajaxUrl,
                                    type: 'GET',
                                    data: function(d) {
                                        const filterData = {};

                                        filters.forEach(id => {
                                            filterData[id] = isFilter ? $(`#${id}_filter`).val() :
                                                null;
                                        });
                                        return Object.assign({}, d, filterData, {
                                            search: d.search.value,
                                            id: guid,
                                            draw: d.draw,
                                            start: d.start,
                                            length: d.length,
                                        });
                                    },
                                    dataSrc: function(json) {
                                        return json.data;
                                    }
                                },
                                columns: columns,
                                drawCallback: function() {
                                    lucide.createIcons();
                                },
                                dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f><"flex justify-end" <"#excelWrapper"> B>> t<"flex justify-between items-center"ip>>',
                                buttons: button,
                                initComplete: function() {
                                    $('#division_tables thead th').removeClass(
                                        'p-3 px-3 py-4 text-slate-900').addClass(
                                        'px-3 py-2.5 text-slate-500');


                                    const tableWrapper = $(this.api().table().container());
                                    const searchContainer = tableWrapper.find('.dataTables_filter');

                                    searchContainer.find('.dt-tool-btn').remove();

                                    toolButtons.forEach(btnDef => {
                                        const btn = $(
                                            `<button class="${btnDef.className} mb-4 dt-tool-btn">${btnDef.text}</button>`
                                            );
                                        btn.on('click', (e) => {
                                            e.preventDefault();
                                            btnDef.action(e, this, btn, btnDef);
                                        });
                                        searchContainer.addClass('flex items-center gap-2').append(
                                            btn);
                                    });

                                    const filterWrapper = $(`<div id="listFilterBtnWrapper"></div>`);
                                    searchContainer.append(filterWrapper);

                                    $('.dataTables_filter label').contents().filter(function() {
                                        return this.nodeType === 3;
                                    }).remove();


                                    $('.dataTables_filter input')
                                        .wrap('<div class="relative xl:w-3/6"></div>')
                                        .attr('placeholder', 'Search')
                                        .addClass(
                                            'pl-12 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500'
                                            )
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
                                            $('#warpper-scrollbar').removeClass('overflow-x-auto').addClass(
                                                'overflow-x-hidden');
                                        } else if (window.innerWidth >= 640) {
                                            $('#warpper-scrollbar').removeClass('overflow-x-hidden').addClass(
                                                'overflow-x-auto');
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

                            function handleFilter() {
                                if (isFilter) {
                                    if (filters.length > 0) {
                                        let listFilter = [];

                                        filters.forEach(id => {
                                            if ($(`#${id}_filter`).length) {}
                                            if ($(`#${id}_filter`).val()) {
                                                listFilter.push($(`#${id}_filter option:selected`)
                                                    .text());
                                            }
                                        })


                                        if (listFilter.length > 0) {

                                            $("#listFilterBtnWrapper").html(`
                                                   <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center p-2 border border-purple-200 bg-white rounded-md">
                                                   </div>
                                               `);

                                            listFilter.forEach(function(item) {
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

                        function hideShowCard(headerText, type) {
                            $(`#header-${type}`).removeClass('hidden');
                            $(`#header-${type}`).text(headerText);
                            $('#div-back').removeClass('hidden');

                            $('.btn-back-card').on('click', function() {
                                hideShowElement(['div-dashboard'], ['div-add-guideline', 'div-edit-product',
                                    'div-edit-guideline'
                                ])
                            })

                            if (type == "add-guideline") {
                                hideShowElement(['div-add-guideline'], ['div-dashboard', 'div-edit-product',
                                    'div-edit-guideline'
                                ])
                            } else if (type == "edit-guideline") {
                                hideShowElement(['div-edit-guideline'], ['div-dashboard', 'div-edit-product',
                                    'div-add-guideline'
                                ])
                            } else if (type === "edit-product") {
                                if (!$('#tab-overview').hasClass('active')) {
                                    $('#tab-overview').addClass('active');
                                    $('#tab-guidelines').removeClass('active');
                                    $('#view-overview-wrapper').show();
                                    $('#view-guideline-wrapper').hide();
                                    toggleEditProduct();
                                } else {
                                    toggleEditProduct();
                                }
                            }
                            $('.dropdown-menu-action').addClass('hidden');
                        }

                        function toggleEditProduct() {
                            if (isEditingProduct) { // This means we are CANCELLING the edit
                                $('#overview-header-label').text('Overview');
                                if (currentProductData) {
                                    $('#view-name').text(currentProductData.name);
                                }
                            }

                            const viewList = [
                                'view-button', 'view_description_overview', 'view_version_overview', 'view_name_overview',
                                'view_owner_overview', 'view_pic_overview', 'view_team_overview',
                                'view_demo_url_overview', 'view_demo_username_overview', 'view_demo_password_overview',
                                'view_image_url_overview', 'view_video_url_overview'
                            ];

                            const editList = [
                                'edit-button', 'edit_description_overview', 'edit_version_overview', 'edit_name_overview',
                                'edit_owner_overview', 'edit_pic_overview', 'edit_team_overview',
                                'edit_demo_url_overview', 'edit_demo_username_overview',
                                'edit_demo_password_overview', 'edit_image_url_overview', 'edit_video_url_overview'
                            ];

                            if (isEditingProduct) {
                                hideShowElement(viewList, editList);
                            } else {
                                hideShowElement(editList, viewList);
                            }
                            isEditingProduct = !isEditingProduct;
                        }

                        function hideShowElement(elementToShowIds, elementToHideIds) {
                            elementToHideIds.forEach(elementToHide => {
                                if (!$(`#${elementToHide}`).hasClass('hidden')) {
                                    $(`#${elementToHide}`).addClass('hidden');
                                }
                            });

                            elementToShowIds.forEach(element => {
                                if ($(`#${element}`).hasClass('hidden')) {
                                    $(`#${element}`).removeClass('hidden');
                                }
                            });
                        }
                        window.initialDataTable = initialDataTable;
                        window.viewData = viewData;
                        window.editData = editData;
                    });
                </script>
            @endpush
</x-app-layout>
