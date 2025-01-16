<x-app-layout>
    @section('title', 'Edit Navbar')

    @push('page-css')
    <style></style>

    @endpush

    <!-- Content Start -->
    <div>
        <div class="card rounded-lg">
            <div class="card-body">
                <form action="{{ route('navbar.edit.data')}}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                        <div class="xl:col-span-4">
                            <div>
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                <input type="hidden" value="{{$navbar->guid}}" id="guid" name="guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Navbar name">
                                <input value="{{ old('name', $navbar->name) }}" id="name" type="text" name="name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Navbar name">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <label for="navbar_text" class="inline-block mb-2 text-base font-medium">Navbar Text <span class="text-red-400 ">*</span></label>
                            <input type="text" name="navbar_text" value="{{ old('navbar_text', $navbar->text_sidebar) }}" id="navbar_text" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Navbar text">
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="slug" class="inline-block mb-2 text-base font-medium">Slug <span class="text-red-400 ">*</span></label>
                                <input type="text" value="{{ old('slug', $navbar->slug) }}" name="slug" id="slug" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Slug">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="icon" class="inline-block mb-2 text-base font-medium">Navbar Icon<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="icon" id="choices-navbar-icon">
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="level_sidebar" class="inline-block mb-2 text-base font-medium">Navbar Level<span class="text-red-400">*</span></label>
                                <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="navbar_level" id="choices-navbar-level">
                                    <option value="1" {{ old('navbar_level', $navbar->level_sidebar) == 1 ? 'selected' : '' }} >1</option>
                                    <option value="2" {{ old('navbar_level', $navbar->level_sidebar) == 2 ? 'selected' : '' }}>2</option>
                                    <option value="3" {{ old('navbar_level', $navbar->level_sidebar) == 3 ? 'selected' : '' }}>3</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <label for="parent_id" class="inline-block mb-2 text-base font-medium">Parent ID (Optional)</label>
                            <select class="form-input border-slate-200 dark:border-zink-500 choices__input" name="parent_id" id="parent_id" placeholder="Select Parent ID">
                            </select>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="order_number" class="inline-block mb-2 text-base font-medium">Order Number <span class="text-red-400 ">*</span></label>
                                <input type="number" value="{{ old('order_number', $navbar->order_number) }}" name="order_number" id="order_number" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Order number">
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="is_label" class="inline-block mb-2 text-base font-medium">Is Label<span class="text-red-400">*</span></label>
                                <select  class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_label" id="is_label">
                                    <option value="true" {{ old('is_label') == "true" || $navbar->is_label == 1 ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('is_label') ==  "false" || $navbar->is_label == 0 ? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <div>
                                <label for="has_page" class="inline-block mb-2 text-base font-medium">Has Page<span class="text-red-400">*</span></label>
                                <input type="hidden" name="has_page" id="has_page_hidden">
                                <select  class="form-input border-slate-200 dark:border-zink-500 choices__input" name="has_page" id="has_page">
                                    <option value="true" {{ old('has_page') == "true" || $navbar->has_page == 1 ? 'selected' : '' }}>True</option>
                                    <option value="false" {{ old('has_page') ==  "false" || $navbar->has_page == 0? 'selected' : '' }}>False</option>
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-4">
                            <label for="url_path" class="inline-block mb-2 text-base font-medium">Url Path</label>
                            <input type="hidden" name="url_path" id="url_path_hidden" value="{{ old('has_page') }}">
                            <input value="{{ old('url_path', $navbar->url_path) }}" name="url_path" type="text" id="url_path" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Url path">
                        </div>

                        <div class="xl:col-span-4 grid grid-cols-2 gap-4" id="container-permission">
                            <div class="flex flex-col gap-2">
                                <label for="permission" class="inline-block text-base font-medium">Permission<span class="text-red-400 ">*</span></label>
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_create" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_create') == "true" || $navbar->has_create == 1 ? 'checked' : '' }} type="checkbox" id="has_create" name="has_create" class="form-checkbox">
                                        <span>Has Create</span>
                                    </label>
                                    <label for="has_read" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_read') == "true" || $navbar->has_read == 1? 'checked' : '' }} type="checkbox" id="has_read" name="has_read" class="form-checkbox">
                                        <span>Has Read</span>
                                    </label>
                                    <label for="has_update" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_update') == "true" || $navbar->has_update == 1? 'checked' : '' }} type="checkbox" id="has_update" name="has_update" class="form-checkbox">
                                        <span>Has Update</span>
                                    </label>
                                    <label for="has_delete" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_delete') == "true" || $navbar->has_delete == 1? 'checked' : '' }} type="checkbox" id="has_delete" name="has_delete" class="form-checkbox">
                                        <span>Has Delete</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2 mt-7">
                                <div class="grid grid-cols-1 gap-2">
                                    <label for="has_custom1" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom1') == "true" || $navbar->has_custom1 == 1 ? 'checked' : '' }} type="checkbox" id="has_custom1" name="has_custom1" class="form-checkbox">
                                        <span>Has Custom 1</span>
                                    </label>
                                    <label for="has_custom2" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom2') == "true" || $navbar->has_custom2 == 1 ? 'checked' : '' }} type="checkbox" id="has_custom2" name="has_custom2" class="form-checkbox">
                                        <span>Has Custom 2</span>
                                    </label>
                                    <label for="has_custom3" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom3') == "true" || $navbar->has_custom3 == 1 ? 'checked' : '' }} type="checkbox" id="has_custom3" name="has_custom3" class="form-checkbox">
                                        <span>Has Custom 3</span>
                                    </label>
                                    <label for="has_custom4" class="flex items-center space-x-2">
                                        <input value="true" {{ old('has_custom4') == "true" || $navbar->has_custom4 == 1 ? 'checked' : '' }} type="checkbox" id="has_custom4" name="has_custom4" class="form-checkbox">
                                        <span>Has Custom 4</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="xl:col-span-4 mt-7" id="container-permission2">
                            <div>
                                <label for="has_custom5" class="flex items-center space-x-2">
                                    <input value="true" {{ old('has_custom5') == 'true' || $navbar->has_custom5 == 1 ? 'checked' : '' }} type="checkbox" id="has_custom5" name="has_custom5" class="form-checkbox">
                                    <span>Has Custom 5</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <a href="{{ route('navbar.get.data') }}" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-5 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Cencel</a>
                        <button type="submit" class="text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var elementLevelNavbar = document.getElementById('choices-navbar-level');
            var elementIsLabel = document.getElementById('is_label');
            var elementHasPage = document.getElementById('has_page');
            const parentID = $('#parent_id');
            const hasPage = $('#has_page');
            const navbarLevel = $('#choices-navbar-level');
            const isLabelDropDown = $('#is_label');

            //RENDER CHOICES LEVEL NAVBAR
            if (elementLevelNavbar) {
                renderChoices(elementLevelNavbar);
            }

            //RENDER CHOICES IS LABEL
            if (elementIsLabel) {
                renderChoices(elementIsLabel);
            }

            //RENDER CHOICES HAS PAGE
            if (elementHasPage) {
                renderChoices(elementHasPage);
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

                Object.keys(lucide.icons).forEach(item => {
                    if (!elementIconNavbar.querySelector(`option[value="${item.toLowerCase()}"]`)) {
                        const iconName = item.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase();
                        const option = new Option(iconName, iconName, false, false);
                        option.setAttribute('data-value', iconName);
                        elementIconNavbar.append(option);
                    }
                });

                if (elementIconNavbar.choicesInstance) {
                    elementIconNavbar.choicesInstance.destroy(); // Hapus instance Choices.js sebelumnya
                }

                const choices = new Choices(elementIconNavbar, {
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
                    const iconsInChoices = elementIconNavbar.closest('.choices').querySelectorAll('[data-lucide]');
                    lucide.createIcons(iconsInChoices);
                }, 0);
            }

            //UPDATE LIST PARENT SESUAI LEVEL
            navbarLevel.on('change', function() {
                const choicesInstance = parentID.data('choices');
                if (choicesInstance) {
                    choicesInstance.destroy();
                }

                listParent(navbarLevel.val());
            });

            //LISTENER ISLABEL
            isLabelDropDown.on('change', function() {
                const choicesInstance = hasPage.data('choices');
                if (choicesInstance) {
                    console.log("a");
                    choicesInstance.destroy();
                }

                isLabel(isLabelDropDown.val());
            });

            //FUNCTION
            function listParent(level) {
                parentID.empty();

                const listParentID = <?php echo json_encode($parent); ?>;

                if (level == 2) {
                    listParentID.forEach(function(parent) {
                        if (parent.level_sidebar == 1) {
                            const option = new Option(parent.name, parent.sidebar_menu_id, false, false);
                            parentID.append(option);
                        }
                    });
                } else if (level == 3) {
                    listParentID.forEach(function(parent) {
                        if (parent.level_sidebar == 2) {
                            const option = new Option(parent.name, parent.sidebar_menu_id, false, false);
                            parentID.append(option);
                        }
                    });
                }

                // Inisialisasi ulang Choices
                const newChoicesInstance = new Choices(parentID[0], {
                    placeholderValue: 'Select Parent ID',
                    searchEnabled: true,
                    removeItemButton: true
                });
                parentID.data('choices', newChoicesInstance);
            }

            function isLabel(status) {
                if (status === "true") {
                    $('#has_page').val("false")
                    $('#has_page').prop('disabled', true);
                    $('#has_read').prop('checked', true);
                    $('#has_page_hidden').val("false");
                    renderChoices(elementHasPage);

                    $('#url_path').prop('disabled', true);
                } else {
                    $('#has_page').val("true"); 
                    $('#has_page').prop('disabled', false);
                    $('#url_path').prop('disabled', false);
                    $('#has_page_hidden').val("true");
                    $('#url_path_hidden').val($('#url_path').val());
                    $('#has_read').prop('checked', false);

                    renderChoices(elementHasPage);
                }

                
                if ($('#has_page').val() === "true") {
                    $('#container-permission').show();
                    $('#container-permission2').show();
                } else {
                    $('#container-permission').hide();
                    $('#container-permission2').hide();
                }
            }

            function renderChoices(element) {
                const $element = $(element); // Konversi ke objek jQuery
                const newChoicesInstance = new Choices(element, { searchEnabled: false });
                $element.data('choices', newChoicesInstance); // Simpan data instance
            }

            //ALERT
            const sessionMessages = {
                success: "{{ session('success', '') }}",
                error: "{{ session('errors', '') }}"
            };

            // Periksa apakah ada pesan sukses
            if (sessionMessages.success) {
                toastr.success(sessionMessages.success, 'Success', {
                    closeButton: true,
                    progressBar: true,
                    timeOut: 5000
                });
            }

            // Periksa apakah ada pesan error
            if (sessionMessages.error) {
                toastr.error(sessionMessages.error, 'Error', {
                    closeButton: true,
                    progressBar: true,
                    timeOut: 5000
                });
            }
        });
    </script>
    @endpush
</x-app-layout>