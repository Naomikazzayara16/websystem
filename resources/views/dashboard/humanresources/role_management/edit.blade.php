<x-app-layout>
    @section('title', 'Role Management Edit')
    @section('title-right')
    <a href="/role-management-list" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></a>
    @endsection

    @push('page-css')
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        /* .choices__inner {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .choices__item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-right: 24px;
            position: relative;
        }

        .choices__item[data-value] .choices__button {
            justify-content: end;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
        } */
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-2 h-screen">
            <div class="card rounded-lg overflow-visible h-full" id="customerList">
                <div class="card-body rounded-lg h-full" id="card-all-role">
                    <div class="grid grid-cols-12 gap-2 mb-3">
                        <div class="xl:col-span-6">
                            <select value="{{ old('user_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input w-full" name="user_filter" id="user_filter">
                            </select>
                        </div>
                        <div class="xl:col-span-6 w-1/2 flex justify-end">
                            <button id="buttonUpdateRole" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                Update
                                <i data-lucide="chevron-right" class="size-4"></i>
                            </button>
                        </div>
                    </div>
                    @foreach($otherRole as $item)
                    <div class="xl:col-span-12 role-item" data-guid="{{ $item->guid }}">
                        <div class="card rounded-md p-0">
                            <div class="card-body rounded-md bg-sky-100">
                                <div class="flex justify-between items-center w-full p-0">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" class="size-4 bg-white border border-slate-200 checked:bg-none dark:bg-zink-700 dark:border-zink-500 rounded-sm appearance-none arrow-none relative after:absolute after:content-['\eb7b'] after:top-0 after:left-0 after:font-remix after:leading-none after:opacity-0 checked:after:opacity-100 after:text-orange-500 checked:border-orange-500 dark:after:text-orange-500 dark:checked:border-orange-800 cursor-pointer" id="CheckBoxUser" name="user_guid" value="{{ $item->guid }}">
                                        <span>{{ $item->name }}
                                            <span class="ml-1 px-2 py-0.5 text-xs font-medium rounded-full border bg-orange-100 text-orange-500 dark:bg-zink-700 dark:border-orange-700">
                                                {{ $item->role->name }}
                                            </span>
                                        </span>
                                    </div>
                                    <button type="submit" class="button-remove flex items-center justify-center p-0 w-auto h-auto text-orange-400">
                                        <i data-lucide="chevron-right" class="size-5"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="card rounded-lg overflow-y-auto h-full" id="customerList">
                <div class="card-body rounded-lg h-full" id="card-role-edit">
                    <form id="formEdit" action="{{ route('hr.role-management.edit.data', ['guid' => $guid]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="flex items-right justify-end gap-2 mb-3">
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
                        @foreach($data as $item)
                        <div class="xl:col-span-12 role-item" data-guid="{{ $item->guid }}">
                            <div class="card rounded-md p-0">
                                <div class="card-body rounded-md bg-sky-100">
                                    <div class="flex justify-between items-center w-full">
                                        <div class="flex items-center gap-2">
                                            <button type="submit" class="flex items-center justify-center text-orange-400 btn p-0 w-auto btn-this-role">
                                                <i data-lucide="chevron-left" class="size-5"></i>
                                            </button>
                                            <input type="hidden" class="size-4 bg-white border border-slate-200 checked:bg-none dark:bg-zink-700 dark:border-zink-500 rounded-sm appearance-none arrow-none relative after:absolute after:content-['\eb7b'] after:top-0 after:left-0 after:font-remix after:leading-none after:opacity-0 checked:after:opacity-100 after:text-orange-500 checked:border-orange-500 dark:after:text-orange-500 dark:checked:border-orange-800 cursor-pointer" name="employee_guid[]" value="{{ $item->guid }}">
                                            <span>
                                                {{ $item->name }}
                                                <span class="ml-2 px-2.5 py-0.5 text-xs inline-block font-medium rounded-full border bg-orange-100 text-orange-500 dark:bg-zink-700 dark:border-orange-700">
                                                    {{ $item->role->name }}
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')

    <!-- Sweet Alerts js -->
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var elementUserFilter = document.getElementById('user_filter');
            const user_filter = $('#user_filter');
            const btnUpdate = $('#buttonUpdateRole');
            const cardAllRole = document.getElementById("card-all-role");
            const cardRoleEdit = document.getElementById("formEdit");

            listUser();

            user_filter.on('change', function() {
                let roleItems = document.querySelectorAll("#card-all-role .role-item");
                let selectedGuid = this.value;
                roleItems.forEach(item => {
                    const guid = item.getAttribute('data-guid');

                    if (selectedGuid === "" || guid === selectedGuid) {
                        item.style.display = "block";
                    } else {
                        item.style.display = "none";
                    }
                });
            });

            btnUpdate.on('click', function() {
                let roleItems = document.querySelectorAll("#card-all-role .role-item");

                roleItems.forEach(item => {
                    let checkBox = item.querySelector("input[type='checkbox']");

                    if (checkBox && checkBox.checked) {
                        let clonedItem = item.cloneNode(true);

                        let clonedCheckbox = clonedItem.querySelector('input[type="checkbox"]');
                        if (clonedCheckbox) {
                            clonedCheckbox.remove();
                        }

                        let userGuid = item.getAttribute("data-guid");
                        let hiddenInput = document.createElement("input");
                        hiddenInput.type = "hidden";
                        hiddenInput.name = "employee_guid[]";
                        hiddenInput.value = userGuid;
                        clonedItem.appendChild(hiddenInput);

                        let buttonRemove = clonedItem.querySelector(".button-remove");
                        if (buttonRemove) {
                            buttonRemove.innerHTML = '<i data-lucide="chevron-left" class="size-5"></i>';
                            buttonRemove.classList.remove("button-remove");
                            buttonRemove.classList.add("btn-this-role");

                            let button = clonedItem.querySelector("button");
                            button.classList.remove('gap-2');
                            button.classList.add('p-0');

                            let span = clonedItem.querySelector("span");
                            if (span) {
                                span.parentNode.insertBefore(buttonRemove, span);
                            }
                        }

                        clonedItem.classList.add('mb-3');

                        cardRoleEdit.appendChild(clonedItem);
                        lucide.createIcons();
                        item.remove();
                    }
                })
            });

            $('#formEdit').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingUpdate').classList.remove('hidden');
                $('#buttonEdit').prop('disabled', true);

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            function listUser() {
                user_filter.empty();

                $.ajax({
                    url: '/employee-list/list',
                    method: 'GET',
                    success: function(response) {
                        user_filter.append(new Option('', undefined, false, false));
                        response.data.forEach(function(user) {
                            const option = new Option(user.name, user.guid, false, false);
                            user_filter.append(option);
                        });

                        // Inisialisasi ulang Choices
                        const $element = $(elementUserFilter);
                        const choicesInstance = $element.data('choices');
                        if (choicesInstance) {
                            choicesInstance.destroy();
                        }

                        const newChoicesInstance = new Choices(user_filter[0], {
                            placeholderValue: 'Select Employee',
                            searchEnabled: true,
                            removeItemButton: true
                        });
                        user_filter.data('choices', newChoicesInstance);

                    },
                    error: function(xhr) {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            cardAllRole.addEventListener("click", function(event) {
                if (event.target.closest(".button-remove")) {
                    let roleItem = event.target.closest(".role-item");

                    if (roleItem) {
                        let clonedItem = roleItem.cloneNode(true);

                        let clonedCheckbox = clonedItem.querySelector('input[type="checkbox"]');
                        if (clonedCheckbox) {
                            clonedCheckbox.remove();
                        }

                        let userGuid = roleItem.getAttribute("data-guid");
                        let hiddenInput = document.createElement("input");
                        hiddenInput.type = "hidden";
                        hiddenInput.name = "employee_guid[]";
                        hiddenInput.value = userGuid;
                        clonedItem.appendChild(hiddenInput);

                        let buttonRemove = clonedItem.querySelector(".button-remove");
                        if (buttonRemove) {
                            buttonRemove.innerHTML = '<i data-lucide="chevron-left" class="size-5"></i>';
                            buttonRemove.classList.remove("button-remove");
                            buttonRemove.classList.add("btn-this-role");

                            let button = clonedItem.querySelector("button");
                            button.classList.remove('gap-2');
                            button.classList.add('p-0');

                            let span = clonedItem.querySelector("span");
                            if (span) {
                                span.parentNode.insertBefore(buttonRemove, span);
                            }
                        }

                        clonedItem.classList.add('mb-3');

                        cardRoleEdit.appendChild(clonedItem);
                        lucide.createIcons();
                        roleItem.remove();
                    }
                }
            });

            cardRoleEdit.addEventListener("click", function(event) {
                if (event.target.closest(".btn-this-role")) {
                    let roleItem = event.target.closest(".xl\\:col-span-12");

                    if (roleItem) {
                        let guid = roleItem.getAttribute("data-guid");

                        let clonedItem = roleItem.cloneNode(true);

                        let checkbox = document.createElement("input");
                        checkbox.type = "checkbox";
                        checkbox.className = "size-4 bg-white border border-slate-200 checked:bg-none dark:bg-zink-700 dark:border-zink-500 rounded-sm appearance-none arrow-none relative after:absolute after:content-['\\eb7b'] after:top-0 after:left-0 after:font-remix after:leading-none after:opacity-0 checked:after:opacity-100 after:text-orange-500 checked:border-orange-500 dark:after:text-orange-500 dark:checked:border-orange-800 cursor-pointer";
                        checkbox.name = "user_guid";
                        checkbox.value = guid;

                        let span = clonedItem.querySelector("span");
                        if (span) {
                            span.parentNode.insertBefore(checkbox, span);
                        }

                        let buttonReturn = clonedItem.querySelector(".btn-this-role");
                        if (buttonReturn) {
                            buttonReturn.innerHTML = '<i data-lucide="chevron-right" class="size-5"></i>';
                            buttonReturn.classList.remove("btn-this-role");
                            buttonReturn.classList.add("button-remove");

                            let parentDiv = clonedItem.querySelector(".flex.justify-between.items-center.w-full");
                            if (parentDiv) {
                                parentDiv.appendChild(buttonReturn);
                            }
                        }
                        cardAllRole.appendChild(clonedItem);
                        lucide.createIcons();
                        roleItem.remove();
                    }
                }
            });

            function renderChoices(element, placeholder) {
                const $element = $(element);

                const choicesInstance = $element.data('choices');

                if (choicesInstance) {
                    choicesInstance.destroy();
                }

                const newChoicesInstance = new Choices(element, {
                    searchEnabled: false,
                    placeholderValue: placeholder
                });
                $element.data('choices', newChoicesInstance);
            }
        });
    </script>
    @endpush
</x-app-layout>