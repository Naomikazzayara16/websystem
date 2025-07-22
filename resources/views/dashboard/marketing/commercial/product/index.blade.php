<x-app-layout>
    @section('title', 'Product')

       @push('page-css')
    {{-- Choices.js CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    {{-- Flatpickr CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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

        <div id="div-list" class="col-span-12 xl:col-span-9">
            <div class="card">
                <div class="card-body">
                    <table id="basic_tables" class="w-full display">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 25%;">Product</th>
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
        class="fixed inset-y-0 flex flex-col w-full md:w-2/3 lg:w-1/2 xl:w-2/5 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer dark:bg-zink-600 hidden">
        <form id="formAdd" class="flex flex-col h-full" method="POST" action="{{ route('commercial-product-add-data') }}"
            enctype="multipart/form-data">
            @csrf
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h4 id="drawer-add-title">Add Product</h4>
                <button type="button" class="text-slate-500 hover:text-slate-700" data-drawer-close="drawer-add"><i
                        data-lucide="x" class="size-4"></i></button>
            </div>

            <div class="p-4 overflow-y-auto">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="name_add" class="inline-block mb-2 text-base font-medium">Name <span
                                class="text-red-400">*</span></label>
                        <input id="name_add" placeholder="Input Name" type="text" name="name"
                            class="form-input" value="{{ old('name') }}" required>
                    </div>
                    <div>
                        <div>
                            <label for="code_add" class="inline-block mb-2 text-base font-medium">Code</label>
                            <input id="code_add" placeholder="Input Code" type="number" name="code" class="form-input" value="{{ old('code') }}">
                        </div>
                    </div>

                    <div>
                        <label for="version_add" class="inline-block mb-2 text-base font-medium">Version</label>
                        <input value="1.0" id="version_add" type="text" name="version" class="form-input" value="{{ old('version', '1.0') }}" placeholder="Input Version">
                    </div>                    

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="category_add" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400">*</span></label>
                            <select name="category_id" id="category_add" required>
                                <option value="">Select category</option>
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
                                <option value="">Select status</option>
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

                    <div class="grid grid-cols-2 gap-4">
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
                        <input id="publish_date_add" type="date" name="publish_date" placeholder="Select Date" class="form-input flatpickr-date"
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
                    <div class="grid grid-cols-2 gap-4">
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
                    </div>
                    <div class="grid grid-cols-2 gap-4">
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

    <div id="drawer-edit" drawer-end
        class="fixed inset-y-0 flex flex-col w-full md:w-2/3 lg:w-1/2 xl:w-2/5 transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 z-drawer dark:bg-zink-600 hidden">
        <form id="formEdit" class="flex flex-col h-full" method="POST" action="{{ route('commercial-product-edit-data') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <h4 id="drawer-edit-title-drawer">Edit Product</h4>
                <button type="button" class="text-slate-500 hover:text-slate-700" data-drawer-close="drawer-edit"><i data-lucide="x" class="size-4"></i></button>
            </div>
            <div class="p-4 overflow-y-auto">
                <input type="hidden" id="guid_edit" name="guid">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="name_edit" class="inline-block mb-2 text-base font-medium">Product Name <span class="text-red-400">*</span></label>
                        <input id="name_edit" type="text" name="name" class="form-input">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="code_edit" class="inline-block mb-2 text-base font-medium">Product Code</label>
                            <input id="code_edit" type="number" name="code" class="form-input">
                        </div>
                        <div>
                            <label for="version_edit" class="inline-block mb-2 text-base font-medium">Version</label>
                            <input id="version_edit" type="text" name="version" class="form-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="category_edit" class="inline-block mb-2 text-base font-medium">Category <span class="text-red-400">*</span></label>
                            <select name="category_id" id="category_edit" required>
                                <option value="">Select a category</option>
                                @foreach($allCategories as $category)
                                <option value="{{ $category->id }}">{{ $category->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                           <label for="status_edit" class="inline-block mb-2 text-base font-medium">Status <span class="text-red-400">*</span></label>
                            <select name="status_id" id="status_edit" required>
                                <option value="">Select a status</option>
                                @foreach($allStatuses as $status)
                                <option value="{{ $status->id }}">{{ $status->value1 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                         <div>
                            <label for="bottom_price_edit" class="inline-block mb-2 text-base font-medium">Bottom Price <span class="text-red-400">*</span></label>
                            <input id="bottom_price_edit" type="number" name="bottom_price" class="form-input" step="0.01">
                        </div>
                        <div>
                            <label for="top_price_edit" class="inline-block mb-2 text-base font-medium">Top Price <span class="text-red-400">*</span></label>
                            <input id="top_price_edit" type="number" name="top_price" class="form-input" step="0.01" required>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="pic_guid_edit" class="inline-block mb-2 text-base font-medium">PIC</label>
                            <select name="pic_guid" id="pic_guid_edit">
                                <option value="">Select a PIC</option>
                                @foreach($users as $user)
                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="product_owner_edit" class="inline-block mb-2 text-base font-medium">Product Owner</label>
                            <select name="product_owner" id="product_owner_edit">
                                <option value="">Select a Product Owner</option>
                                @foreach($users as $user)
                                <option value="{{ $user->name }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="team_members_edit" class="inline-block mb-2 text-base font-medium">Team Members</label>
                        <select name="team_members[]" id="team_members_edit" multiple>
                            @foreach($users as $user)
                                <option value="{{ $user->guid }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                     <div>
                        <label for="publish_date_edit" class="inline-block mb-2 text-base font-medium">Publish Date</label>
                        <input id="publish_date_edit" type="date" name="publish_date" class="form-input flatpickr-date" placeholder="Select Date">
                    </div>
                    <div>
                        <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                        <textarea id="description_edit" name="description" class="form-input" rows="3"></textarea>
                    </div>
                    <hr>
                    <div>
                        <label for="demo_url_edit" class="inline-block mb-2 text-base font-medium">Demo URL</label>
                        <input id="demo_url_edit" type="url" name="demo_url" class="form-input">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                         <div>
                            <label for="demo_username_edit" class="inline-block mb-2 text-base font-medium">Demo Username</label>
                            <input id="demo_username_edit" type="text" name="demo_username" class="form-input">
                        </div>
                         <div>
                            <label for="demo_password_edit" class="inline-block mb-2 text-base font-medium">Demo Password</label>
                            <input id="demo_password_edit" type="text" name="demo_password" class="form-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="video_url_edit" class="inline-block mb-2 text-base font-medium">Video URL</label>
                            <input id="video_url_edit" type="url" name="video_url" class="form-input">
                        </div>
                         <div>
                            <label for="image_url_edit" class="inline-block mb-2 text-base font-medium">Image URL</label>
                            <input id="image_url_edit" type="url" name="image_url" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label for="deck_file_edit" class="inline-block mb-2 text-base font-medium">Deck (Current: <a id="current_deck_file" href="#" target="_blank" class="text-blue-500">None</a>)</label>
                        <input id="deck_file_edit" type="file" name="deck_file" class="form-file" accept=".pdf">
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2 p-4 mt-auto">
                <button type="button" data-drawer-close="drawer-edit" class="btn bg-slate-100 text-slate-500 hover:bg-slate-200">Cancel</button>
                <button id="buttonEdit" type="submit" class="btn bg-custom-500 text-white hover:bg-custom-600">Save</button>
            </div>
        </form>
    </div>


    <div id="filter-modal" modal-center
        class="fixed flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
        {{-- FILTER MODAL CONTENT --}}
    </div>

    @push('page-js')
        <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
        <script src="{{ asset('./assets/js/contents/index.js') }}"></script>

        <script>
            $(document).ready(function() {
                var access = <?php echo json_encode(session('permission_access')); ?>;
                const urlParams = new URLSearchParams(window.location.search);

                const addDatePicker = flatpickr("#publish_date_add", {  dateFormat: "d M Y" });
                const editDatePicker = flatpickr("#publish_date_edit", { dateFormat: "d M Y" });

                initialDataTable(true);
                
                actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
                actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('commercial-product-view-data') }}");
                coloringCategory();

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

                $('#apply-filter').on('click', function(e) {
                    toggleElementState('filter-modal', false, null);
                    initialDataTable(true);
                });

                $('#reset-filter').on('click', function(e) {
                    e.preventDefault();
                    renderChoices('pic_filter', 'Select PIC', true, null);
                    renderChoices('category_filter', 'Select Category', true, null);
                    renderChoices('product_owner_filter', 'Select Project Owner', true, null);
                });

                function coloringCategory() {
                    const cards = document.querySelectorAll('.category-card');
                    if (cards.length > 0) {
                        const colors = generateLightColor(cards.length);
                        cards.forEach((card, index) => {
                            card.style.backgroundColor = colors[index];
                        });
                    }
                }
                
                function formatDate(dateString) {
                    if (!dateString) return '—';
                    const date = new Date(dateString);
                    const day = String(date.getDate()).padStart(2, '0');
                    const month = date.toLocaleString('default', { month: 'short' });
                    const year = date.getFullYear();
                    return `${day} ${month} ${year}`;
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

                function initialDataTable(isFilter) {
                    const url = "{{ route('commercial-product-datatable-data') }}";
                    const filters = ['pic_filter', 'category_filter'];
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
                            html += '<h6>' + row.name + '</h6>';
                            html += '<p class="text-slate-400 dark:text-slate-200">' + row.code + '</p>'; 
                            html += '</div>';
                            return html;
                        }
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
                        searchable: false,
                        render: function(data, type, row) {
                            let html = "";

                            html += `<span class="px-2.5 py-0.5 text-s font-medium rounded-full border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status justify-center text-center">${row.category_name}</span>`;
                            return html;
                        }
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
                
                function editData(guid) {
                    const url = `{{ route('commercial-product-data', ['guid' => ':guid']) }}`.replace(':guid', guid);
                    $.get(url, function(response) {
                        const data = response.data || response;

                        console.log("Data:" , data);
                        
                        $('#guid_edit').val(data.guid);
                        $('#name_edit').val(data.name);
                        $('#code_edit').val(data.code);
                        $('#version_edit').val(data.version);
                        $('#bottom_price_edit').val(data.bottom_price);
                        $('#top_price_edit').val(data.top_price);
                        
                        
                        if (data.publish_date) { 
                            editDatePicker.setDate(data.publish_date); } 
                        else {
                             editDatePicker.clear(); 
                        }

                        $('#description_edit').val(data.description);
                        $('#demo_url_edit').val(data.demo_url);
                        $('#demo_username_edit').val(data.demo_username);
                        $('#demo_password_edit').val(data.demo_password);
                        $('#video_url_edit').val(data.video_url);
                        $('#image_url_edit').val(data.image_url);

                        if(data.deck_file) {
                            console.log("TEST");
                            $('#current_deck_file').attr('href', data.deck_file.url).text('View Current File');
                        } else {
                            $('#current_deck_file').removeAttr('href').text('None');
                        }

                        renderChoices("pic_guid_edit", 'Select PIC', false, data.pic_guid);
                        renderChoices("category_edit", 'Select Category', false, data.category_id);
                        renderChoices("status_edit", 'Select Status', false, data.status_id);
                        renderChoices("product_owner_edit", 'Select Product Owner', false, data.product_owner);
                        renderChoices("team_members_edit", 'Select Team Members', true, data.team_member_guid);

                        toggleElementState('drawer-edit', true, 0);
                    });
                }
                
                function openFilterModal() {
                    renderChoices("pic_filter", 'Select PIC', $('#pic_filter').val());
                    renderChoices("category_filter", 'Select Category', $('#category_filter').val());
                    renderChoices('product_owner_filter', 'Select Project Owner', $('#product_owner_filter').val());
                    toggleElementState('filter-modal', true, 0);
                }
                window.editData = editData;
            });
        </script>
    @endpush
</x-app-layout>
