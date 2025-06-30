<x-app-layout>
    @section('title', 'Project')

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

        .wrap-div {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            max-width: 100%;
        }

        #projectProgress {
            padding-left: 0px;
            appearance: none;
            width: 100%;
            height: 6px;
            background: linear-gradient(to right, rgb(59 130 246) 0%, rgb(59 130 246) var(--value), #fff var(--value), #fff 100%);
            border-radius: 10px;
            outline: none;
        }

        #projectProgress::-webkit-slider-thumb {
            appearance: none;
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246);
            border-radius: 50%;
            cursor: pointer;
        }

        #projectProgress::-moz-range-thumb {
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246)e;
            border-radius: 50%;
            cursor: pointer;
        }

        #projectProgress::-ms-thumb {
            height: 15px;
            width: 15px;
            background: white;
            border: 2px solid rgb(59 130 246);
            border-radius: 50%;
            cursor: pointer;
        }
    </style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="card rounded-lg h-20 bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                    <div class="card-body rounded-lg">
                        <div class="flex justify-between text-center items-center w-full">
                            <div class="w-full max-w-[300px] xl:max-w-[30rem]">
                                <div class="relative group-data-[layout=horizontal]:hidden group-data-[layout=horizontal]:lg:block">
                                    <input id="customSearch" type="text" class="w-full py-2 pr-4 text-sm text-topbar-item bg-topbar border border-topbar-border rounded pl-8 placeholder:text-slate-400 form-control focus-visible:outline-0 focus:border-blue-400 group-data-[topbar=dark]:bg-topbar-dark group-data- [topbar=dark]:border-topbar-border-dark group-data-[topbar=dark]:placeholder:text-slate-500 group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:bg-topbar-brand group-data-[topbar=brand]:border-topbar-border-brand group-data-[topbar=brand]:placeholder:text-blue-300 group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:bg-zink-700 group-data-[topbar=dark]:dark:border-zink-500 group-data-[topbar=dark]:dark:text-zink-100"
                                        placeholder="Search" autocomplete="off">
                                    <i data-lucide="search"
                                        class="inline-block size-4 absolute left-2.5 top-2.5 text-topbar-item fill-slate-100 group-data-[topbar=dark]:fill-topbar-item-bg-hover-dark group-data-[topbar=dark]:text-topbar-item-dark group-data-[topbar=brand]:fill-topbar-item-bg-hover-brand group-data-[topbar=brand]:text-topbar-item-brand group-data-[topbar=dark]:dark:text-zink-200 group-data-[topbar=dark]:dark:fill-zink-600"></i>
                                </div>
                            </div>
                            <button id="filterBtnWrapper" class="btn-filter transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>
                            <a href="{{ route('export.project.data') }}" target="_blank" class="hidden mr-2 btn-excel text-white btn bg-slate-500 border-slate-500 hover:text-white hover:bg-slate-600 hover:border-slate-600 focus:text-white focus:bg-slate-600 focus:border-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:border-slate-600 active:ring active:ring-slate-100 dark:ring-slate-400/10">
                                <i data-lucide="download" class="inline-block size-3 mr-1"></i><span>Export</span>
                            </a>
                            @php
                            $access = session('permission_access');
                            @endphp
                            @if ($access['project-project-list']['is_create'])
                            <a id="btnAddData" data-action-class="add" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500    hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100" href="{{ url()->current() }}?add" target="_blank" id="btnAddData"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="xl:col-span-6">
                <div class="card rounded-lg h-20">
                    <div class="card-body rounded-lg">
                        <div class="flex justify-between">
                            <div class="flex justify-start">
                                <h5 id="header">Analytics</h5>
                                <ul id="tab-menu" class="hidden flex flex-wrap w-full text-sm font-medium text-center dark:border-zink-500 nav-tabs">
                                    <li id="tab-project" class="group active">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="project" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Project</span></a>
                                    </li>
                                    <li id="tab-member" class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="member" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Member</a>
                                    </li>
                                    <li id="tab-platform" class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="platform" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Platform</a>
                                    </li>
                                    <li id="tab-integration" class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="integration" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Integration</a>
                                    </li>
                                    <li id="tab-progress" class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="progress_tab" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:bg-custom-100 group-[.active]:text-custom-500 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 dark:group-[.active]:hover:text-white -mb-[1px]">Progress</a>
                                    </li>
                                </ul>
                            </div>
                            <div id="div-back" class="hidden flex justify-end">
                                <button id="btnBack" data-action-class="cancel" class="flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-6">
                <div class="card rounded-lg max-w-4xl overflow-auto">
                    <div class="card-body rounded-lg max-w-4xl">
                        <div class="flex space-x-2">
                            <div id="listFilterBtnWrapper"></div>
                        </div>
                        <table id="basic_tables" class="table-data w-full display hover group">
                            <thead>
                                <tr class="text-center">
                                    <th style="width: 50px;">NO</th>
                                    <th>NAME</th>
                                    <th style="width:10%">CLIENT</th>
                                    <th style="width:25%">PROJECT MANAGER</th>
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
            <div class="xl:col-span-6">
                <div class="card rounded-lg max-w-full">
                    <div class="card-body rounded-lg">
                        <div id="div-dashboard" class="flex flex-col h-full">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                <div class="xl:col-span-12">
                                    <div cursor-pointerid='calendar-container'>
                                        <button type="hidden" id="calendarBtn" data-modal-target="event-modal"></button>
                                        <div id='calendar'></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="div-add" class="hidden">
                            <form id="formAdd" class="flex flex-col h-full" action="{{ route('project-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="add">
                                @csrf
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                    <div class="xl:col-span-12">
                                        <div class="relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                            <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAoHBwkHBgoJCAkLCwoMDxkQDw4ODx4WFxIZJCAmJSMgIyIoLTkwKCo2KyIjMkQyNjs9QEBAJjBGS0U+Sjk/QD3/2wBDAQsLCw8NDx0QEB09KSMpPT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT3/wgARCAH0AfQDAREAAhEBAxEB/8QAGwABAAIDAQEAAAAAAAAAAAAAAAQFAgMGAQf/xAAXAQEBAQEAAAAAAAAAAAAAAAAAAgED/9oADAMBAAIQAxAAAAD7MAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAaNR9ajwzNuJWMwAAAAAAAAAAAAAAAAAAAAAAAAAAQtU9o2gAB6WEriG0AAAAAAAAAAAAAAAAAAAAAAAAAqaU9gAAABsOi5pGAAAAAAAAAAAAAAAAAAAAAAAAIeud6AAAAABvx0vNkAAAAAAAAAAAAAAAAAAAAAAADnOiJoAAAAAC8hZSAAAAAAAAAAAAAAAAAAAAAAA1HLdQAAAAAAmY6LmAAAAAAAAAAAAAAAAAAAAAAAgUoLAAAAAADI6zkAAAAAAAAAAAAAAAAAAAAAAAqaU9gAAAAAAOp5NoAAAAAAAAAAAAAAAAAAAAAAKW1XQAAAAAADpeaTgAAAAAAAAAAAAAAAAAAAAAAUdq2gAAAAAAHSc0rAAAAAAAAAAAAAAAAAAAAAAAo7VtAAAAAAAOj5peAAAAAAAAAAAAAAAAAAAAAABTWqqAAAAAAAdPzb8AAAAAAAAAAAAAAAAAAAAAACtpR2AAAAAAHp1fJkAAAAAAAAAAAAAAAAAAAAAADScv1AAAAAACZjouYAAAAAAAAAAAAAAAAAAAAAAAc50RNAAAAAAXkLKQAAAAAAAAAAAAAAAAAAAAAAAha57oAAAAAG3HT82QAAAAAAAAAAAAAAAAAAAAAAABQWgUAAAAA6DmnYAAAAAAAAAAAAAAAAAAAAAAAAGBz3RF0AAABcwtZAAAAAAAAAAAAAAAAAAAAAAAAADApbV1AABmXULGQAAAAAAAAAAAAAAAAAAAAAAAAAAEXVfSLrA3EyVjLYAAAAAAAAAAAAAAAAAAAAAAAAAAYEbUrGQAABH14SMegAAAAAAAAAAAAAAAAAAAAAA8IuoFIeo+hIxdQl49AMCtpUWxMiVibKfLcAAAAAAAAAAAAAAAAAAAAeEClRTRoAADYSMZGsja8AAAJ0riUjAAAAAAAAAAAAAAAAAAAxKG0GgAAAAAAAAAA9LyFjIAAAAAAAAAAAAAAAAACgtAoAAAAAAAAAAAB0EJ0gAAAAAAAAAAAAAAAAIFKCwAAAAAAAAAAAA2nT8mQAAAAAAAAAAAAAAAAOc6ImgAAAAAAAAAAAAL2FjIAAAAAAAAAAAAAAADA5Xq8AAAAAAAAAAAAAJ8r+AAAAAAAAAAAAAAAAEPXO9AAAAAAAAAAAAAA246nmAAAAAAAAAAAAAAAArKUlgAAAAAAAAAAAAAOs5MgAAAAAAAAAAAAAAAU9qmgAAAAAAAAAAAAAHUc27AAAAAAAAAAAAAAAApLVlAAAAAAAAAAAAAAOk5pWAAAAAAAAAAAAAAABRWrqAAAAAAAAAAAAAAdFzTMAAAAAAAAAAAAAAACgtAoAAAAAAAAAAAAAB0PNNwAAAAAAAAAAAAAAAOftBoAAAAAAAAAAAAAB0EJ0gAAAAAAAAAAAAAABQ2r6AAAAAAAAAAAAAAdDzTcAAAAAAAAAAAAAAADSc90aNAAAAAAAAAAAAAWcrqHoAAAAAAAAAAAAAAABgU9q2ngAAAAAAAAAABtxcysJAAAAAAAAAAAAAAAAAAaSttX606AAAAAAAAHpLxYynyyAAAAAAAAAAAAAAAAAAAANGouo2tGtJq1iAAD0zNuN2JBJlLxmAAAAAAAAAAAAAAAAAAAAAAAADwxPDw9MjIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAH//xAA8EAACAQICBQgGCQUBAAAAAAABAgMEBQAREjFBUFETISIwQFJhcRQjMjM0ciBCQ2KBkZKhsRA1U4KQwf/aAAgBAQABPwD/AJoy1kEPtyoMNeaVdRdvIYN8j2RPgX1NsLfnhb3BtSQYS7Uj/aFfMYjljlGcbq3kd71dzipc0HTk4DZiouE9RmGche6vMPpo7I2aMVPEYprxLEQJvWL++IKmOpj04mz4jaN6XO5FCYID0vrN1cE8lPIHjbI4o6tKyHSXmYe0OG8rlV+i03RPTfmXGvrKOpalnDjVqYcRhWDqGU5gjMHeNzn5esbup0R11mn06cxHWn8bwqZeRppJO6vX2mXkq5Rsfo7wvDlKEjvMB18TmKVHGtSDvC+t0YV8z2CmbTpYm4oN33w+uiH3T2C3/AQ/Lu++fEx/J2C2nO3w+W7758TH8nYLZ/b4vI/zu++r04W8COwUS6FFCPuDd96j0qRX7jdeil3CjWTlhVCIFGoDIbvqouXpZI+I6+1Q8rXJwTpHeNyp/R6xshkrdJeussGhTmU631eW8bpS+kU2ajN05x1tLTtUzrGu3WeAwihECqMgBkN5XSi5CXlU92/7HrLZReiw6b+8fX4DeckayxsjjNWGRGK6hejk4xnU3VWy2lMp5x0vqrvWSNZUKSKGU6xistLw5vBm6cNo+nFC8z6MaljihtawZSTZNJsGwb4qLfBU5l0ybvLzHEtjkHupA3nzYa2Vaa4SfIg4FBVH7B8R2iqfWgT5jiCyIuRmkLeC4ihjgXRiQKPDezzRx+26r5nLD3WlT7TS8hhHWRA6EFTqPUVNZDS5cq3OdgxHX00nszL+PNgEMMwQRvCe5U0HMX0jwXnxNe3PNDGF8WxJX1MvtTN5DmwSTzk/0pK6WkbonNdqnFNc4J9baDcG+i8iRDORwo8TiqvKqCtOMz3jiSR5XLuxZj/RJXjOaOynwOIrrVR63DjgwxDe0PNNGV8VxDUw1AzikDeG3ddXdooM1i9Y/wCwxPWz1JOm5y7o1dRHUzQ+7ldfI4F2qx9oD5qMG8VXeX9OHudU+uUjyGWGdnObsWPifpgkHMHI4pbtNDzSesTx14pqyKrXOM8+1Tr3O7rGhdzko1nFdc3qSUjJWL+ezo7RsGQkMNoxb7mJ8opiBJsPHc1zrjUSmND6pT+faQcsWyu9KjKP7xP3G5LtU8hS6Cnpyc34drpp2p51kXYcI4kRXXUwzG47pPy1a/dTojtllm06UxnWh/bcUr8lE7n6oJwSWJPHtlmk0K3R2OpG4rq+hb5PHIdtpH5Krifgw3Fe3ypkXi3bQcjhG041biAdw31vcr5nt1G2lRwn7g3DfD6+Ifd7dbjnQQ+W4b2c6xPBP/T261nO3Rfj/O4b18cPkHbrR/b08z/O4bx8eflHbrP8APmO4bzGy1mmR0WAyPbrTG0dCNMZZkkbhqKdKqIxyDyPDFVRyUkmTjm2NsPbLdbDIRLOMk1heO45IklQpIoZTsOKuzOmb050h3duCpUkMCCO0QU0tS+UaE+OwYo7THB05cpH/YbmnpYagZSoD47cT2Q64H/1bE1HPB7yJgOOsdjVSxyUEnwxDaqmX6mgOL4gs0MfPKTIfyGFVUXJQFHAbqko6eX24kOJLLA3sM6YexyfUlU+Yyw1pq1+oD5NhqGpTXA+DFINaMPwwQR9IIx1KThaaZzksTn/AFOEt1U+qFh582Es1S3taC+Zwli7835DEdppY9al/mOI4o4vdoq+Q3mQDrGOSj7i/lgwRHXEn6Rj0aH/AAx/pGBBENUSfpGBGg1Kv/NP/8QAHxEAAQQDAQEBAQAAAAAAAAAAAQACEVASMEAxIJAQ/9oACAECAQE/APzRhYlYrFYrE3AEoDQW2rRsIiyAnaRNkNzrAb3eWDfb9t+3gPte3gPte3gPte3gNe2/G8+WIO51i07SbNp2E2gM6ibYO0E3AKyUhSFkFlcQdIEqDYgFYqB/SJRH0G/GIWKirDUBohYhYhQNJaiIqAOgimA6iIpGjrNI3zsdfuom+9pom37e40Le4+0Le4+0LfO53tC3zud7Qt7j7QgoGewmkDuoupgUHIHkyCyq5WSyWQUjVIWQWSyP6Gf/xAAUEQEAAAAAAAAAAAAAAAAAAACw/9oACAEDAQE/AHgf/9k=" alt="" class="object-cover w-full h-full rounded-full user-profile-image">
                                            <div class="absolute bottom-0 flex items-center justify-center rounded-full size-8 ltr:right-0 rtl:left-0 profile-photo-edit">
                                                <input id="profile-img-file-input" name="url_image" type="file" class="hidden profile-img-file-input" data-change-image="add">
                                                <label for="profile-img-file-input" class="flex items-center justify-center bg-white rounded-full shadow-lg cursor-pointer size-8 dark:bg-zink-600 profile-photo-edit">
                                                    <i data-lucide="image-plus" class="size-4 text-slate-500 fill-slate-200 dark:text-zink-200 dark:fill-zink-500"></i>
                                                </label>
                                            </div>
                                        </div>
                                        <span class="flex mt-2 mb-1 items-center justify-center text-sm text-slate-400 dark:text-slate-200">*PNG, JPG, JPEG, SVG (Max 2MB)</span>
                                        @error('url_image')
                                        <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="name" class="inline-block mb-2 text-base font-medium">Number <span class="text-red-400 ">*</span></label>
                                            <input value="{{ old('project_number') }}" id="project_number" type="text" name="project_number" class="form-input mt-1 mb-1 {{ $errors->has('project_number') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                            @error('project_number')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="leads_guid" class="inline-block mb-2 text-base font-medium">Leads</label>
                                            <select value="{{ old('leads_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_guid" id="leads_guid">
                                                <option value="">- No selected -</option>
                                                @foreach($leads as $item)
                                                <option value="{{ $item->guid }}">{{ $item->leads_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('leads_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12">
                                        <label for="email" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                        <input type="text" name="project_name" value="{{ old('project_name') }}" id="project_name" class="form-input mt-1 mb-1 {{ $errors->has('project_name') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                        @error('project_name')
                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                        @endError
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="project_type" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('project_type') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_type" id="project_type">
                                                @foreach($types as $item)
                                                <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                @endforeach
                                            </select>
                                            @error('project_type')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="project_category" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('project_category') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_category" id="project_category">
                                                @foreach($categories as $item)
                                                <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                @endforeach
                                            </select>
                                            @error('project_category')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="project_top" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('project_top') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_top" id="project_top">
                                                @foreach($tops as $item)
                                                <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                @endforeach
                                            </select>
                                            @error('project_top')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="project_status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('project_status') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_status" id="project_status">
                                                @foreach($status as $item)
                                                <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                @endforeach
                                            </select>
                                            @error('project_status')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('office_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid" id="office_guid">
                                                @foreach($offices as $item)
                                                <option value="{{ $item->guid }}">{{ $item->office_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('office_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="company_guid" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('company_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid" id="company_guid">
                                                @foreach($companies as $item)
                                                <option value="{{ $item->guid }}">{{ $item->company_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('company_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="client_guid" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('client_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid" id="client_guid">
                                                @foreach($clients as $item)
                                                <option value="{{ $item->guid }}">{{ $item->client_name }} ({{ $item->company->company_name }})</option>
                                                @endforeach
                                            </select>
                                            @error('client_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="commercial_guid" class="inline-block mb-2 text-base font-medium">Commercial<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('commercial_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="commercial_guid" id="commercial_guid">
                                                @foreach($users as $item)
                                                <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('commercial_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('pic_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid" id="pic_guid">
                                                @foreach($users as $item)
                                                <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('pic_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="pm_guid" class="inline-block mb-2 text-base font-medium">Project Manager<span class="text-red-400 ">*</span></label>
                                            <select value="{{ old('pm_guid') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pm_guid" id="pm_guid">
                                                @foreach($users as $item)
                                                <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('pm_guid')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                                            <input type="text" name="start_date" id="start_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                            @error('start_date')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date<span class="text-red-400">*</span></label>
                                            <input type="text" name="due_date" id="due_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                            @error('due_date')
                                            <span class="text-sm text-red-400">{{ $message }}</span>
                                            @endError
                                        </div>
                                    </div>
                                    <div class="xl:col-span-6" hidden>
                                        <div>
                                            <label for="end_date" class="inline-block mb-2 text-base font-medium">End Date</label>
                                            <input type="text" name="end_date" id="end_date" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="description" class="inline-block mb-2 text-base font-medium">Description</label>
                                            <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description" name="description" rows="3"></textarea>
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
                            <div class="tab-content">
                                <div class="block tab-pane" id="project">
                                    <form id="formEdit" class="flex flex-col h-full" action="{{ route('project-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-class="edit">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12">
                                                <div class="mb-1 relative mx-auto rounded-full shadow-md size-24 bg-slate-100 profile-user dark:bg-zink-500">
                                                    <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAoHBwkHBgoJCAkLCwoMDxkQDw4ODx4WFxIZJCAmJSMgIyIoLTkwKCo2KyIjMkQyNjs9QEBAJjBGS0U+Sjk/QD3/2wBDAQsLCw8NDx0QEB09KSMpPT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT3/wgARCAH0AfQDAREAAhEBAxEB/8QAGwABAAIDAQEAAAAAAAAAAAAAAAQFAgMGAQf/xAAXAQEBAQEAAAAAAAAAAAAAAAAAAgED/9oADAMBAAIQAxAAAAD7MAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAaNR9ajwzNuJWMwAAAAAAAAAAAAAAAAAAAAAAAAAAQtU9o2gAB6WEriG0AAAAAAAAAAAAAAAAAAAAAAAAAqaU9gAAABsOi5pGAAAAAAAAAAAAAAAAAAAAAAAAIeud6AAAAABvx0vNkAAAAAAAAAAAAAAAAAAAAAAADnOiJoAAAAAC8hZSAAAAAAAAAAAAAAAAAAAAAAA1HLdQAAAAAAmY6LmAAAAAAAAAAAAAAAAAAAAAAAgUoLAAAAAADI6zkAAAAAAAAAAAAAAAAAAAAAAAqaU9gAAAAAAOp5NoAAAAAAAAAAAAAAAAAAAAAAKW1XQAAAAAADpeaTgAAAAAAAAAAAAAAAAAAAAAAUdq2gAAAAAAHSc0rAAAAAAAAAAAAAAAAAAAAAAAo7VtAAAAAAAOj5peAAAAAAAAAAAAAAAAAAAAAABTWqqAAAAAAAdPzb8AAAAAAAAAAAAAAAAAAAAAACtpR2AAAAAAHp1fJkAAAAAAAAAAAAAAAAAAAAAADScv1AAAAAACZjouYAAAAAAAAAAAAAAAAAAAAAAAc50RNAAAAAAXkLKQAAAAAAAAAAAAAAAAAAAAAAAha57oAAAAAG3HT82QAAAAAAAAAAAAAAAAAAAAAAABQWgUAAAAA6DmnYAAAAAAAAAAAAAAAAAAAAAAAAGBz3RF0AAABcwtZAAAAAAAAAAAAAAAAAAAAAAAAADApbV1AABmXULGQAAAAAAAAAAAAAAAAAAAAAAAAAAEXVfSLrA3EyVjLYAAAAAAAAAAAAAAAAAAAAAAAAAAYEbUrGQAABH14SMegAAAAAAAAAAAAAAAAAAAAAA8IuoFIeo+hIxdQl49AMCtpUWxMiVibKfLcAAAAAAAAAAAAAAAAAAAAeEClRTRoAADYSMZGsja8AAAJ0riUjAAAAAAAAAAAAAAAAAAAxKG0GgAAAAAAAAAA9LyFjIAAAAAAAAAAAAAAAAACgtAoAAAAAAAAAAAB0EJ0gAAAAAAAAAAAAAAAAIFKCwAAAAAAAAAAAA2nT8mQAAAAAAAAAAAAAAAAOc6ImgAAAAAAAAAAAAL2FjIAAAAAAAAAAAAAAADA5Xq8AAAAAAAAAAAAAJ8r+AAAAAAAAAAAAAAAAEPXO9AAAAAAAAAAAAAA246nmAAAAAAAAAAAAAAAArKUlgAAAAAAAAAAAAAOs5MgAAAAAAAAAAAAAAAU9qmgAAAAAAAAAAAAAHUc27AAAAAAAAAAAAAAAApLVlAAAAAAAAAAAAAAOk5pWAAAAAAAAAAAAAAABRWrqAAAAAAAAAAAAAAdFzTMAAAAAAAAAAAAAAACgtAoAAAAAAAAAAAAAB0PNNwAAAAAAAAAAAAAAAOftBoAAAAAAAAAAAAAB0EJ0gAAAAAAAAAAAAAABQ2r6AAAAAAAAAAAAAAdDzTcAAAAAAAAAAAAAAADSc90aNAAAAAAAAAAAAAWcrqHoAAAAAAAAAAAAAAABgU9q2ngAAAAAAAAAABtxcysJAAAAAAAAAAAAAAAAAAaSttX606AAAAAAAAHpLxYynyyAAAAAAAAAAAAAAAAAAAANGouo2tGtJq1iAAD0zNuN2JBJlLxmAAAAAAAAAAAAAAAAAAAAAAAADwxPDw9MjIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAH//xAA8EAACAQICBQgGCQUBAAAAAAABAgMEBQAREjFBUFETISIwQFJhcRQjMjM0ciBCQ2KBkZKhsRA1U4KQwf/aAAgBAQABPwD/AJoy1kEPtyoMNeaVdRdvIYN8j2RPgX1NsLfnhb3BtSQYS7Uj/aFfMYjljlGcbq3kd71dzipc0HTk4DZiouE9RmGche6vMPpo7I2aMVPEYprxLEQJvWL++IKmOpj04mz4jaN6XO5FCYID0vrN1cE8lPIHjbI4o6tKyHSXmYe0OG8rlV+i03RPTfmXGvrKOpalnDjVqYcRhWDqGU5gjMHeNzn5esbup0R11mn06cxHWn8bwqZeRppJO6vX2mXkq5Rsfo7wvDlKEjvMB18TmKVHGtSDvC+t0YV8z2CmbTpYm4oN33w+uiH3T2C3/AQ/Lu++fEx/J2C2nO3w+W7758TH8nYLZ/b4vI/zu++r04W8COwUS6FFCPuDd96j0qRX7jdeil3CjWTlhVCIFGoDIbvqouXpZI+I6+1Q8rXJwTpHeNyp/R6xshkrdJeussGhTmU631eW8bpS+kU2ajN05x1tLTtUzrGu3WeAwihECqMgBkN5XSi5CXlU92/7HrLZReiw6b+8fX4DeckayxsjjNWGRGK6hejk4xnU3VWy2lMp5x0vqrvWSNZUKSKGU6xistLw5vBm6cNo+nFC8z6MaljihtawZSTZNJsGwb4qLfBU5l0ybvLzHEtjkHupA3nzYa2Vaa4SfIg4FBVH7B8R2iqfWgT5jiCyIuRmkLeC4ihjgXRiQKPDezzRx+26r5nLD3WlT7TS8hhHWRA6EFTqPUVNZDS5cq3OdgxHX00nszL+PNgEMMwQRvCe5U0HMX0jwXnxNe3PNDGF8WxJX1MvtTN5DmwSTzk/0pK6WkbonNdqnFNc4J9baDcG+i8iRDORwo8TiqvKqCtOMz3jiSR5XLuxZj/RJXjOaOynwOIrrVR63DjgwxDe0PNNGV8VxDUw1AzikDeG3ddXdooM1i9Y/wCwxPWz1JOm5y7o1dRHUzQ+7ldfI4F2qx9oD5qMG8VXeX9OHudU+uUjyGWGdnObsWPifpgkHMHI4pbtNDzSesTx14pqyKrXOM8+1Tr3O7rGhdzko1nFdc3qSUjJWL+ezo7RsGQkMNoxb7mJ8opiBJsPHc1zrjUSmND6pT+faQcsWyu9KjKP7xP3G5LtU8hS6Cnpyc34drpp2p51kXYcI4kRXXUwzG47pPy1a/dTojtllm06UxnWh/bcUr8lE7n6oJwSWJPHtlmk0K3R2OpG4rq+hb5PHIdtpH5Krifgw3Fe3ypkXi3bQcjhG041biAdw31vcr5nt1G2lRwn7g3DfD6+Ifd7dbjnQQ+W4b2c6xPBP/T261nO3Rfj/O4b18cPkHbrR/b08z/O4bx8eflHbrP8APmO4bzGy1mmR0WAyPbrTG0dCNMZZkkbhqKdKqIxyDyPDFVRyUkmTjm2NsPbLdbDIRLOMk1heO45IklQpIoZTsOKuzOmb050h3duCpUkMCCO0QU0tS+UaE+OwYo7THB05cpH/YbmnpYagZSoD47cT2Q64H/1bE1HPB7yJgOOsdjVSxyUEnwxDaqmX6mgOL4gs0MfPKTIfyGFVUXJQFHAbqko6eX24kOJLLA3sM6YexyfUlU+Yyw1pq1+oD5NhqGpTXA+DFINaMPwwQR9IIx1KThaaZzksTn/AFOEt1U+qFh582Es1S3taC+Zwli7835DEdppY9al/mOI4o4vdoq+Q3mQDrGOSj7i/lgwRHXEn6Rj0aH/AAx/pGBBENUSfpGBGg1Kv/NP/8QAHxEAAQQDAQEBAQAAAAAAAAAAAQACEVASMEAxIJAQ/9oACAECAQE/APzRhYlYrFYrE3AEoDQW2rRsIiyAnaRNkNzrAb3eWDfb9t+3gPte3gPte3gPte3gNe2/G8+WIO51i07SbNp2E2gM6ibYO0E3AKyUhSFkFlcQdIEqDYgFYqB/SJRH0G/GIWKirDUBohYhYhQNJaiIqAOgimA6iIpGjrNI3zsdfuom+9pom37e40Le4+0Le4+0LfO53tC3zud7Qt7j7QgoGewmkDuoupgUHIHkyCyq5WSyWQUjVIWQWSyP6Gf/xAAUEQEAAAAAAAAAAAAAAAAAAACw/9oACAEDAQE/AHgf/9k=" alt="" class="object-cover w-full h-full rounded-full user-profile-image-edit">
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
                                                <span class="flex items-center justify-center text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="name" class="inline-block mb-2 text-base font-medium">Number <span class="text-red-400 ">*</span></label>
                                                    <input value="{{ old('project_number_edit') }}" id="project_number_edit" type="text" name="project_number_edit" class="form-input mt-1 mb-1 {{ $errors->has('project_number_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    <input value="{{ old('guid') }}" id="guid" type="hidden" name="guid" class="form-input mt-1 mb-1 {{ $errors->has('guid') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Number">
                                                    @error('project_number_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="leads_guid_edit" class="inline-block mb-2 text-base font-medium">Leads</label>
                                                    <select value="{{ old('leads_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="leads_guid_edit" id="leads_guid_edit">
                                                        @foreach($leads as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->leads_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('leads_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-12">
                                                <label for="email" class="inline-block mb-2 text-base font-medium">Name <span class="text-red-400 ">*</span></label>
                                                <input type="text" name="project_name_edit" value="{{ old('project_name_edit') }}" id="project_name_edit" class="form-input mt-1 mb-1 {{ $errors->has('project_name_edit') ? 'form-input border-red-400 focus:outline-none focus:border-red-400 dark:border-red-400 ' : 'form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 dark:border-zink-500 ' }} disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Input Name">
                                                @error('project_name_edit')
                                                <span class="text-sm text-red-400">{{ $message }}</span>
                                                @endError
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_type_edit" class="inline-block mb-2 text-base font-medium">Type<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_type_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_type_edit" id="project_type_edit">
                                                        @foreach($types as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('project_type_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_category_edit" class="inline-block mb-2 text-base font-medium">Category<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_category_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_category_edit" id="project_category_edit">
                                                        @foreach($categories as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('project_category_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_top" class="inline-block mb-2 text-base font-medium">TOP<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_top_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_top_edit" id="project_top_edit">
                                                        @foreach($tops as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('project_top_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="project_status" class="inline-block mb-2 text-base font-medium">Status<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('project_status_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_status_edit" id="project_status_edit">
                                                        @foreach($status as $item)
                                                        <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('project_status_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="office_guid" class="inline-block mb-2 text-base font-medium">Office<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('office_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="office_guid_edit" id="office_guid_edit">
                                                        @foreach($offices as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->office_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('office_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="company_guid" class="inline-block mb-2 text-base font-medium">Company<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('company_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="company_guid_edit" id="company_guid_edit">
                                                        @foreach($companies as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->company_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('company_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="client_guid" class="inline-block mb-2 text-base font-medium">Client<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('client_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="client_guid_edit" id="client_guid_edit">
                                                        @foreach($clients as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->client_name }} ({{ $item->company->company_name }})</option>
                                                        @endforeach
                                                    </select>
                                                    @error('client_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="commercial_guid" class="inline-block mb-2 text-base font-medium">Commercial<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('commercial_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="commercial_guid_edit" id="commercial_guid_edit">
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('commercial_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('pic_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid_edit" id="pic_guid_edit">
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('pic_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="pm_guid" class="inline-block mb-2 text-base font-medium">Project Manager<span class="text-red-400 ">*</span></label>
                                                    <select value="{{ old('pm_guid_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pm_guid_edit" id="pm_guid_edit">
                                                        @foreach($users as $item)
                                                        <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('pm_guid_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="start_date" class="inline-block mb-2 text-base font-medium">Start Date<span class="text-red-400">*</span></label>
                                                    <input type="text" name="start_date_edit" id="start_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                    @error('start_date_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="due_date" class="inline-block mb-2 text-base font-medium">Due Date<span class="text-red-400">*</span></label>
                                                    <input type="text" name="due_date_edit" id="due_date_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Select Date">
                                                    @error('due_date_edit')
                                                    <span class="text-sm text-red-400">{{ $message }}</span>
                                                    @endError
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="progress" class="inline-block mb-2 text-base font-medium">Progress</label>
                                                    <div class="text-sm font-medium text-custom-500 dark:text-custom-300">
                                                        <input type="range" id="projectProgress" min="0" max="100" class="form-input border-slate-100 dark:border-zink-500 focus:outline-none focus:border-orange-300 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200 w-full">
                                                        <small id="progressValue" class="text-muted"></small><span class="text-muted">%</span>
                                                        <input id="progress" type="hidden" name="progress" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Number">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6">
                                                <div>
                                                    <label for="description_edit" class="inline-block mb-2 text-base font-medium">Description</label>
                                                    <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="description_edit" name="description_edit" rows="3"></textarea>
                                                </div>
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

                                <!-- TAB MEMBER -->
                                <div class="hidden tab-pane" id="member">
                                    <div class="flex justify-end mb-2">
                                        <button id="btn-add-member" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                        <button id="btnBackMember" class="hidden flex items-center text-custom-500 hover:text-custom-800 dark:text-zink-200 text-[16px]"><span><i data-lucide="arrow-left" class="mr-2 fill-custom-500 dark:fill-zink-500"></i></span><span>Back</span></button>
                                    </div>
                                    <div id="tabel-member">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12">
                                                <table id="member_tables" class="table-data w-full display hover group">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th style="width: 50px;">NO</th>
                                                            <th>PROJECT</th>
                                                            <th>PROJECT JOB</th>
                                                            <th>PIC</th>
                                                            <th>MAIN MEMBER</th>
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
                                    <div id="add-member" class="hidden">
                                        <form id="form-add-member" class="flex flex-col h-full" action="{{ route('member-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-type-class="add">
                                            @csrf
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                                                    <input type="text" name="project_name_member" id="project_name_member" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Job<span class="text-red-400 ">*</span></label>
                                                        <select value="{{ old('project_job') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_job" id="project_job">
                                                            @foreach($jobs as $item)
                                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('project_job')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                                        <select value="{{ old('pic_guid_member') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid_member" id="pic_guid_member">
                                                            @foreach($users as $item)
                                                            <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('pic_guid_member')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="is_main_member" class="inline-block mb-2 text-base font-medium">Main Member</label>
                                                        <select value="{{ old('is_main_member') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_member" id="is_main_member">
                                                            <option value="true">True</option>
                                                            <option value="false">False</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                <button type="reset" id="btn-cancel-member" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="member">Cancel</button>

                                                <button id="button-add-member" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-add-member" class="hidden">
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
                                    <div id="edit-member" class="hidden">
                                        <form id="form-edit-member" class="flex flex-col h-full" action="{{ route('member-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-type-class="add">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                                                    <input type="text" name="project_name_member_edit" id="project_name_member_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Job<span class="text-red-400 ">*</span></label>
                                                        <select value="{{ old('project_job_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_job_edit" id="project_job_edit">
                                                            @foreach($jobs as $item)
                                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('project_job_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="pic_guid" class="inline-block mb-2 text-base font-medium">PIC<span class="text-red-400 ">*</span></label>
                                                        <select value="{{ old('pic_guid_member_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="pic_guid_member_edit" id="pic_guid_member_edit">
                                                            @foreach($users as $item)
                                                            <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" name="pic_guid_member_past" id="pic_guid_member_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                                                        @error('pic_guid_member_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="is_main_member" class="inline-block mb-2 text-base font-medium">Main Member</label>
                                                        <select value="{{ old('is_main_member_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="is_main_member_edit" id="is_main_member_edit">
                                                            <option value="true">True</option>
                                                            <option value="false">False</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                <button type="reset" id="btn-cancel-member-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="member">Cancel</button>

                                                <button id="button-edit-member" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-edit-member" class="hidden">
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
                                    <div id="view-member" class="hidden">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                                General Information
                                            </div>
                                            <div class="xl:col-span-4 flex flex-col">
                                                <div class="text-slate-400 text-xs">Project Name</div>
                                                <label id="project_name_member_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 flex flex-col">
                                                <div class="text-slate-400 text-xs">PIC</div>
                                                <label id="pic_member_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 flex flex-col">
                                                <div class="text-slate-400 text-xs">Job</div>
                                                <label id="job_member_view">-</label>
                                            </div>
                                            <div class="xl:col-span-4 flex flex-col">
                                                <div class="text-slate-400 text-xs">Main Member</div>
                                                <label id="is_main_member_view">-</label>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="member">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- END -->

                                <!-- TAB PLATFORM -->
                                <div class="hidden tab-pane" id="platform">
                                    <div class="flex justify-end mb-2">
                                        <button id="btn-add-platform" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                    </div>
                                    <div id="tabel-platform">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12">
                                                <table id="platform_tables" class="table-data w-full display hover group">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th style="width: 50px;">NO</th>
                                                            <th>PROJECT</th>
                                                            <th>PLATFORM</th>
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
                                    <div id="add-platform" class="hidden">
                                        <form id="form-add-platform" class="flex flex-col h-full" action="{{ route('platform-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-type-class="add">
                                            @csrf
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                                                    <input type="text" name="project_name_platform" id="project_name_platform" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="project_platform_id" class="inline-block mb-2 text-base font-medium">Platform<span class="text-red-400 ">*</span></label>
                                                        <select value="{{ old('project_platform') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_platform" id="project_platform">
                                                            @foreach($platforms as $item)
                                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('project_platform')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                <button type="reset" id="btn-cancel-platform" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="platform">Cancel</button>

                                                <button id="button-add-platform" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-add-platform" class="hidden">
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
                                    <div id="edit-platform" class="hidden">
                                        <form id="form-edit-platform" class="flex flex-col h-full" action="{{ route('platform-edit-data') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                                                    <input type="text" name="project_name_platform_edit" id="project_name_platform_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Platform<span class="text-red-400 ">*</span></label>
                                                        <select value="{{ old('project_platform_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_platform_edit" id="project_platform_edit">
                                                            @foreach($platforms as $item)
                                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" name="project_platform_past" id="project_platform_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                                                        @error('project_platform_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                <button type="reset" id="btn-cancel-platform-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="platform">Cancel</button>

                                                <button id="button-edit-platform" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-edit-platform" class="hidden">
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
                                    <div id="view-platform" class="hidden">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                                General Information
                                            </div>
                                            <div class="xl:col-span-6 flex flex-col">
                                                <div class="text-slate-400 text-xs">Project Name</div>
                                                <label id="project_name_platform_view">-</label>
                                            </div>
                                            <div class="xl:col-span-6 flex flex-col">
                                                <div class="text-slate-400 text-xs">Platform</div>
                                                <label id="platform_view">-</label>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="platform">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- END -->

                                <!-- TAB INTEGRATION -->
                                <div class="hidden tab-pane" id="integration">
                                    <div class="flex justify-end mb-2">
                                        <button id="btn-add-integration" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                    </div>
                                    <div id="tabel-integration">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12">
                                                <table id="integration_tables" class="table-data w-full display hover group">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th style="width: 50px;">NO</th>
                                                            <th>PROJECT</th>
                                                            <th>INTEGRATION</th>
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
                                    <div id="add-integration" class="hidden">
                                        <form id="form-add-integration" class="flex flex-col h-full" action="{{ route('integration-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-type-class="add">
                                            @csrf
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                                                    <input type="text" name="project_name_integration" id="project_name_integration" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="project_platform_id" class="inline-block mb-2 text-base font-medium">Integration<span class="text-red-400 ">*</span></label>
                                                        <select value="{{ old('project_integration') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_integration" id="project_integration">
                                                            @foreach($integrations as $item)
                                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('project_integration')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                <button type="reset" id="btn-cancel-integration" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="integration">Cancel</button>

                                                <button id="button-add-integration" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-add-integration" class="hidden">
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
                                    <div id="edit-integration" class="hidden">
                                        <form id="form-edit-integration" class="flex flex-col h-full" action="{{ route('integration-edit-data') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                                                    <input type="text" name="project_name_integration_edit" id="project_name_integration_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <div>
                                                        <label for="project_job_id" class="inline-block mb-2 text-base font-medium">Integration<span class="text-red-400 ">*</span></label>
                                                        <select value="{{ old('project_integration_edit') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input" name="project_integration_edit" id="project_integration_edit">
                                                            @foreach($integrations as $item)
                                                            <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" name="project_integration_past" id="project_integration_past" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name">
                                                        @error('project_integration_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                <button type="reset" id="btn-cancel-integration-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="integration">Cancel</button>

                                                <button id="button-edit-integration" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-edit-integration" class="hidden">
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
                                    <div id="view-integration" class="hidden">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-8">
                                            <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                                General Information
                                            </div>
                                            <div class="xl:col-span-6 flex flex-col">
                                                <div class="text-slate-400 text-xs">Project Name</div>
                                                <label id="project_name_integration_view">-</label>
                                            </div>
                                            <div class="xl:col-span-6 flex flex-col">
                                                <div class="text-slate-400 text-xs">Integration</div>
                                                <label id="integration_view">-</label>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="integration">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- END -->

                                <!-- TAB PROGRESS -->
                                <div class="hidden tab-pane" id="progress_tab">
                                    <div class="flex justify-end mb-2">
                                        <button id="btn-add-progress" class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100"><i class="align-bottom ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Add Data</span></button>
                                    </div>
                                    <div id="tabel-progress">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-9">
                                            <div class="xl:col-span-12">
                                                <table id="progress_tables" class="table-data w-full display hover group">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th style="width: 50px;">NO</th>
                                                            <th style="width: 30%;">PROGRESS</th>
                                                            <th style="width: 20%;">ISSUE</th>
                                                            <th style="width: 20%;">CHANGE REQUEST</th>
                                                            <th style="width: 20%;">NOTES</th>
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
                                    <div id="add-progress" class="hidden">
                                        <form id="form-add-progress" class="flex flex-col h-full" action="{{ route('progress-add-data') }}" method="POST" enctype="multipart/form-data" data-action-form-type-class="add">
                                            @csrf
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-12">
                                                    <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                                                    <input type="text" name="project_name_progress" id="project_name_progress" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                </div>
                                                <div class="xl:col-span-12">
                                                    <div>
                                                        <label for="progress" class="inline-block mb-2"><span class="text-base font-medium">Progress<span class="text-red-400 ">*</span></span></label>
                                                        <textarea class="form-input {{ $errors->has('progress_data') ? 'border-red-400 dark:border-red-500 focus:outline-none focus:border-red-500 disabled:bg-red-100 dark:disabled:bg-red-600 disabled:border-red-300 dark:disabled:border-red-500 dark:disabled:text-red-200 disabled:text-red-500 dark:text-red-100 dark:bg-red-700 dark:focus:border-red-800 placeholder:text-red-400 dark:placeholder:text-red-200' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200'  }}" id="progress_data" name="progress_data" rows="4"></textarea>
                                                        @error('progress_data')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-12">
                                                    <div>
                                                        <label for="progress" class="inline-block mb-2"><span class="text-base font-medium">Issue</span></label>
                                                        <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="issue" name="issue" rows="4"></textarea>
                                                        @error('issue')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-12">
                                                    <div>
                                                        <label for="progress" class="inline-block mb-2">Change Request</span></label>
                                                        <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="change_request" name="change_request" rows="4"></textarea>
                                                        @error('change_request')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-12">
                                                    <div>
                                                        <label for="progress" class="inline-block mb-2"><span class="text-base font-medium">Notes</span></label>
                                                        <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="notes" name="notes" rows="4"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                <button type="reset" id="btn-cancel-progress" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="progress">Cancel</button>

                                                <button id="button-add-progress" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-add-progress" class="hidden">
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
                                    <div id="edit-progress" class="hidden">
                                        <form id="form-edit-progress" class="flex flex-col h-full" action="{{ route('progress-edit-data') }}" method="POST" enctype="multipart/form-data" data-action-form-type-class="add">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-12">
                                                    <label for="email" class="inline-block mb-2 text-base font-medium">Project Name <span class="text-red-400 ">*</span></label>
                                                    <input type="text" name="project_name_member_edit" id="project_name_member_edit" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                    <input type="hidden" name="progress_guid" id="progress_guid" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-500 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Project Name" disabled>
                                                </div>
                                                <div class="xl:col-span-12">
                                                    <div>
                                                        <label for="progress_data_edit" class="inline-block mb-2 text-base font-medium">Progress<span class="text-red-400 ">*</span></label>
                                                        <textarea class="form-input {{ $errors->has('progress_data_edit') ? 'border-red-400 dark:border-red-500 focus:outline-none focus:border-red-500 disabled:bg-red-100 dark:disabled:bg-red-600 disabled:border-red-300 dark:disabled:border-red-500 dark:disabled:text-red-200 disabled:text-red-500 dark:text-red-100 dark:bg-red-700 dark:focus:border-red-800 placeholder:text-red-400 dark:placeholder:text-red-200' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200'  }}" id="progress_data_edit" name="progress_data_edit" rows="4"></textarea>
                                                        @error('progress_data_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-12">
                                                    <div>
                                                        <label for="pic_guid_edit" class="inline-block mb-2 text-base font-medium">Issue</label>
                                                        <textarea class="form-input {{ $errors->has('issue_edit') ? 'border-red-400 dark:border-red-500 focus:outline-none focus:border-red-500 disabled:bg-red-100 dark:disabled:bg-red-600 disabled:border-red-300 dark:disabled:border-red-500 dark:disabled:text-red-200 disabled:text-red-500 dark:text-red-100 dark:bg-red-700 dark:focus:border-red-800 placeholder:text-red-400 dark:placeholder:text-red-200' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200'  }}" id="issue_edit" name="issue_edit" rows="4"></textarea>
                                                        @error('issue_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-12">
                                                    <div>
                                                        <label for="is_main_member_edit" class="inline-block mb-2 text-base font-medium">Change Request</label>
                                                        <textarea class="form-input {{ $errors->has('change_request_edit') ? 'border-red-400 dark:border-red-500 focus:outline-none focus:border-red-500 disabled:bg-red-100 dark:disabled:bg-red-600 disabled:border-red-300 dark:disabled:border-red-500 dark:disabled:text-red-200 disabled:text-red-500 dark:text-red-100 dark:bg-red-700 dark:focus:border-red-800 placeholder:text-red-400 dark:placeholder:text-red-200' : 'border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200'  }}" id="change_request_edit" name="change_request_edit" rows="4"></textarea>
                                                        @error('change_request_edit')
                                                        <span class="text-sm text-red-400">{{ $message }}</span>
                                                        @endError
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-12">
                                                    <div>
                                                        <label for="is_main_member_edit" class="inline-block mb-2 text-base font-medium">Notes</label>
                                                        <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" id="notes_edit" name="notes_edit" rows="4"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-right justify-end gap-2 mt-4">
                                                <button type="reset" id="btn-cancel-progress-edit" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="progress">Cancel</button>

                                                <button id="button-edit-progress" type="submit" class="flex items-center justify-center gap-2 text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                    <div id="loading-edit-progress" class="hidden">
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
                                    <div id="view-progress" class="hidden">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12 mb-8">
                                            <div class="xl:col-span-12 flex flex-col bg-slate-50 p-2 rounded-md font-medium">
                                                General Information
                                            </div>
                                            <div class="xl:col-span-6 flex flex-col">
                                                <div class="text-slate-400 text-xs">Progress</div>
                                                <label class="wrap-div" id="progress_view">-</label>
                                            </div>
                                            <div class="xl:col-span-6 flex flex-col">
                                                <div class="text-slate-400 text-xs">Issue</div>
                                                <label class="wrap-div" id="issue_view">-</label>
                                            </div>
                                            <div class="xl:col-span-6 flex flex-col">
                                                <div class="text-slate-400 text-xs">Change Request</div>
                                                <label class="wrap-div" id="change_request_view">-</label>
                                            </div>
                                            <div class="xl:col-span-6 flex flex-col">
                                                <div class="text-slate-400 text-xs">Notes</div>
                                                <label class="wrap-div" id="notes_view">-</label>
                                            </div>
                                        </div>
                                        <div class="flex items-right justify-end gap-2 mt-4">
                                            <button type="reset" class="w-auto text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50" data-cancel-tab-class="progress">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- END -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="event-modal" modal-center class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 ">
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600">
                <div class="flex items-center justify-between p-4 border-b dark:border-zink-500">
                    <h5 class="text-16" id="modal-title">Add Event</h5>
                    <button data-modal-close="event-modal" id="eventModal-close" class="transition-all duration-200 ease-linear text-slate-400 hover:text-red-500"><i data-lucide="x" class="w-5 h-5"></i></button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                    <form class="needs-validation" name="event-form" id="form-event" autocomplete="off">
                        <div class="grid grid-cols-1 gap-4 xl:grid-cols-12">
                            <div class="xl:col-span-12">
                                <label for="event-title" class="inline-block mb-2 text-base font-medium">Event Name</label>
                                <input type="text" id="event-title" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Event name" required>
                            </div>
                            <div class="xl:col-span-12">
                                <label for="event-category" class="inline-block mb-2 text-base font-medium">Category</label>
                                <select required class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" name="event-category" id="event-category">
                                    <option>Select Category</option>
                                    <option selected value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event transition-all w-[100%] text-custom-500 !bg-custom-100 dark:!bg-custom-500/20 border-none rounded-md py-1.5 px-3">Primary</option>
                                    <option value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event text-green-500 w-[100%] !bg-green-100 dark:!bg-green-500/20 border-none rounded-md py-1.5 px-3">Success</option>
                                    <option value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event text-sky-500 w-[100%] !bg-sky-100 dark:!bg-sky-500/20 border-none rounded-md py-1.5 px-3">Info</option>
                                    <option value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event text-yellow-500 w-[100%] !bg-yellow-100 dark:!bg-yellow-500/20 border-none rounded-md py-1.5 px-3">Warning</option>
                                    <option value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event w-[100%] text-purple-500 !bg-purple-100 dark:!bg-purple-500/20 border-none rounded-md py-1.5 px-3">Purple</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 mt-4">
                            <button type="reset" data-modal-close="event-modal" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-600 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button>
                            <button type="reset" id="btn-delete-event" data-modal-close="event-modal" class="hidden text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20">Delete</button>
                            <button type="submit" id="btn-save-event" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Add Order</button>
                        </div>
                    </form>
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
                        <div class="xl:col-span-12">
                            <div>
                                <label for="office_filter" class="inline-block mb-2 text-base font-medium">Office</label>
                                <select value="{{ old('office_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="office_filter" id="office_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($offices as $item)
                                    <option value="{{ $item->guid }}">{{ $item->office_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">Client</label>
                                <select value="{{ old('client_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="client_filter" id="client_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($clients as $item)
                                    <option value="{{ $item->guid }}">{{ $item->client_name }} ({{ $item->company->company_name }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="department_guid" class="inline-block mb-2 text-base font-medium">PM</label>
                                <select value="{{ old('pm_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="pm_filter" id="pm_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($users as $item)
                                    <option value="{{ $item->guid }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Type</label>
                                <select value="{{ old('type_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="type_filter" id="type_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($types as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Category</label>
                                <select value="{{ old('category_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="category_filter" id="category_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($categories as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="xl:col-span-12">
                            <div>
                                <label for="status_filter" class="inline-block mb-2 text-base font-medium">Status</label>
                                <select value="{{ old('status_filter') }}" class="form-input border-slate-200 dark:border-zink-500 choices__input z-50" name="status_filter" id="status_filter">
                                    <option value="">- No selected -</option>
                                    @foreach($status as $item)
                                    <option value="{{ $item->id }}">{{ $item->value1 }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-4 mt-auto dark:border-zink-500">
                    <button type="reset" id="reset-filter" class="text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100 active:text-slate-600 active:bg-slate-300 active:border-slate-300 active:ring active:ring-slate-100 dark:bg-zink-600 dark:hover:bg-zink-500 dark:border-zink-600 dark:hover:border-zink-500 dark:text-zink-200 dark:ring-zink-400/50">Reset</button>
                    <button type="submit" id="apply-filter" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ">Apply</button>
                </div>
            </div>
        </div>
        <!-- Content End -->

        @push('page-js')
        <!-- Sweet Alerts js -->
        <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>
        <script src="{{ asset('./assets/js/contents/index.js') }}"></script>
        <script src="{{ asset('./assets/libs/fullcalendar/index.global.min.js') }}"></script>
        <script src="{{ asset('./assets/js/pages/apps-calendar.init.js') }}"></script>

        <script>
            $(document).ready(function() {
                var access = <?php echo json_encode(session('permission_access')); ?>;
                var failedData = <?php echo json_encode(session('data_failed')); ?>;
                var failedDataEdit = <?php echo json_encode(session('data_failed_edit')); ?>;
                const urlParams = new URLSearchParams(window.location.search);
                var leadsSelected = null;
                var categorySelected = null;
                var topSelected = null;
                var typeSelected = null;
                var statusSelected = null;
                var picSelected = null;
                var clientSelected = null;
                var companySelected = null;
                var officeSelected = null;
                var pmSelected = null;
                var commercialSelected = null;

                failedInsert();
                failedEdit();
                initialDataTable(false);

                //ACTION BUTTON IN DATATABLE
                actionButtonDatatableClick('basic_tables', 'edit-data', 'edit', null, null);
                actionButtonDatatableClick('basic_tables', 'delete-data', 'delete', "{{ route('project-view-data') }}");
                //END


                //PENGATURAN HREF OTHER TAB
                if (urlParams.has("add")) {
                    openDrawerAdd();
                }

                if (urlParams.has("delete")) {
                    const guid = urlParams.get("delete");

                    swal("{{ route('project-view-data') }}", guid);
                }
                //END

                //FILTERING
                $(document).on('click', '#reset-filter', function(e) {
                    e.preventDefault();
                    renderChoices("office_filter", 'Select office', true, null);
                    renderChoices("client_filter", 'Select client', true, null);
                    renderChoices("pm_filter", 'Select project manager', true, null);
                    renderChoices("type_filter", 'Select project type', true, null);
                    renderChoices("category_filter", 'Select project category', true, null);
                    renderChoices("status_filter", 'Select project status', true, null);
                });

                $(document).on('click', '#apply-filter', function(e) {
                    if (($('#office_filter').val() != '') || ($('#client_filter').val() != '') || ($('#pm_filter').val() != '') || ($('#status_filter').val() != '') || ($('#type_filter').val() != '') || ($('#category_filter').val() != '')) {
                        initialDataTable(true);
                        toggleElementState('filterModal', false, 0);
                    } else {

                        initialDataTable(true);
                        toggleElementState('filterModal', false, 0);
                    }
                });
                //END

                //CHANGE LEADS
                $('#leads_guid').on('change', function() {
                    const guid = $('#leads_guid').val();

                    var route = "{{ route('leads-detail-data', ['guid' => '__GUID__']) }}".replace('__GUID__', guid);

                    if (guid) {
                        $.ajax({
                            url: route,
                            method: 'GET',
                            success: function(response) {

                                $('#project_name').val(response.data.leads_name);
                                $('#leads_number').val(response.data.leads_number);

                                initialChoices("project_type", false, "{{ route('parameter-dropdown-data', ['id' => '5']) }}", "Select Project Type", response.data.type_leads_id, ['value1', 'id']);
                                initialChoices("project_category", false, "{{ route('parameter-dropdown-data', ['id' => '8']) }}", "Select Project Category", response.data.category_leads_id, ['value1', 'id']);
                                initialChoices("project_top", false, "{{ route('parameter-dropdown-data', ['id' => '6']) }}", "Select Project TOP", response.data.top_leads_id, ['value1', 'id']);
                                initialChoices("office_guid", false, "{{ route('masterdata.office.list.data') }}", "Select Office", response.data.office_guid, ['office_name', 'guid']);
                                initialChoices("company_guid", false, "{{ route('company-dropdown-data') }}", "Select Company", response.data.company_guid, ['company_name', 'guid']);
                                initialChoices("client_guid", false, "{{ route('client-dropdown-data') }}", "Select Client", response.data.client_guid, ['client_name', 'guid']);
                                initialChoices("pic_guid", false, "{{ route('employee-dropdown-data') }}", "Select PIC", response.data.pic_guid, ['name', 'guid']);

                                $('#description').val(response.data.description);
                            },
                            error: function(xhr) {
                                console.error("Error fetching data", xhr);
                                alert('Failed to fetch data. Please try again.');
                            }
                        });
                    } else {
                        $('#project_name').val('');
                        $('#leads_number').val('');
                        $('#guid').val('');

                        initialChoices("project_type", false, "{{ route('parameter-dropdown-data', ['id' => '5']) }}", "Select Project Type", null, ['value1', 'id']);
                        initialChoices("project_category", false, "{{ route('parameter-dropdown-data', ['id' => '8']) }}", "Select Project Category", null, ['value1', 'id']);
                        initialChoices("project_top", false, "{{ route('parameter-dropdown-data', ['id' => '6']) }}", "Select Project TOP", null, ['value1', 'id']);
                        initialChoices("office_guid", false, "{{ route('masterdata.office.list.data') }}", "Select Office", null, ['office_name', 'guid']);
                        initialChoices("company_guid", false, "{{ route('company-dropdown-data') }}", "Select Company", null, ['company_name', 'guid']);
                        initialChoices("client_guid", false, "{{ route('client-dropdown-data') }}", "Select Client", null, ['client_name', 'guid']);
                        initialChoices("pic_guid", false, "{{ route('employee-dropdown-data') }}", "Select PIC", null, ['name', 'guid']);

                        $('#description').val('');
                    }
                });

                $('#leads_guid_edit').on('change', function() {
                    const guid = $('#leads_guid_edit').val();

                    var route = "{{ route('leads-detail-data', ['guid' => '__GUID__']) }}".replace('__GUID__', guid);

                    if (guid) {
                        $.ajax({
                            url: route,
                            method: 'GET',
                            success: function(response) {

                                $('#project_name_edit').val(response.data.leads_name);
                                $('#leads_number_edit').val(response.data.leads_number);

                                initialChoices("project_type_edit", false, "{{ route('parameter-dropdown-data', ['id' => '5']) }}", "Select Project Type", response.data.type_leads_id, ['value1', 'id']);
                                initialChoices("project_category_edit", false, "{{ route('parameter-dropdown-data', ['id' => '8']) }}", "Select Project Category", response.data.category_leads_id, ['value1', 'id']);
                                initialChoices("project_top_edit", false, "{{ route('parameter-dropdown-data', ['id' => '6']) }}", "Select Project TOP", response.data.top_leads_id, ['value1', 'id']);
                                initialChoices("office_guid_edit", false, "{{ route('masterdata.office.list.data') }}", "Select Office", response.data.office_guid, ['office_name', 'guid']);
                                initialChoices("company_guid_edit", false, "{{ route('company-dropdown-data') }}", "Select Company", response.data.company_guid, ['company_name', 'guid']);
                                initialChoices("client_guid_edit", false, "{{ route('client-dropdown-data') }}", "Select Client", response.data.client_guid, ['client_name', 'guid']);
                                initialChoices("pic_guid_edit", false, "{{ route('employee-dropdown-data') }}", "Select PIC", response.data.pic_guid, ['name', 'guid']);

                                $('#description_edit').val(response.data.description);
                            },
                            error: function(xhr) {
                                console.error("Error fetching data", xhr);
                                alert('Failed to fetch data. Please try again.');
                            }
                        });
                    } else {
                        $('#project_name_edit').val('');
                        $('#leads_number_edit').val('');

                        initialChoices("project_type_edit", false, "{{ route('parameter-dropdown-data', ['id' => '5']) }}", "Select Project Type", null, ['value1', 'id']);
                        initialChoices("project_category_edit", false, "{{ route('parameter-dropdown-data', ['id' => '8']) }}", "Select Project Category", null, ['value1', 'id']);
                        initialChoices("project_top_edit", false, "{{ route('parameter-dropdown-data', ['id' => '6']) }}", "Select Project TOP", null, ['value1', 'id']);
                        initialChoices("office_guid_edit", false, "{{ route('masterdata.office.list.data') }}", "Select Office", null, ['office_name', 'guid']);
                        initialChoices("company_guid_edit", false, "{{ route('company-dropdown-data') }}", "Select Company", null, ['company_name', 'guid']);
                        initialChoices("client_guid_edit", false, "{{ route('client-dropdown-data') }}", "Select Client", null, ['client_name', 'guid']);
                        initialChoices("pic_guid_edit", false, "{{ route('employee-dropdown-data') }}", "Select PIC", null, ['name', 'guid']);

                        $('#description_edit').val('');
                    }
                });
                //END


                //FUNCTION
                function initialDataTable(isFilter) {

                    let url = "{{ route('project-datatable-data') }}";
                    let listFilter = ['office', 'client', 'pm', 'type', 'category', 'status'];
                    let access_list = access['project-project-list'];
                    let columns = [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false,
                            className: "text-center"
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data) {
                                let progress = Math.round(parseFloat(data['progress']) * 100);
                                let label = progress + '%';

                                let html = `<div class="grow">
                                                        <h6>${data['project_name']}</h6>
                                                        <p class="text-slate-500 dark:text-zink-200">${data['project_number']}</p>
                                                        <div class="flex space-x-2 mt-2">`;

                                html += (!data['project_status']['value3'] && data['project_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + data['project_status']['icon'] + '" class="size-3 mr-1.5"></i>' + data['project_status']['value1'] + '</span>' : (!data['project_status']['value3'] && !data['project_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + data['project_status']['value1'] + '</span>' : (data['project_status']['value3'] && data['project_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent inline-flex items-center status" style="background-color:' + data['project_status']['value3'] + '; color:' + data['project_status']['value2'] + '"><i data-lucide="' + data['project_status']['icon'] + '" class="size-3 mr-1.5"></i>' + data['project_status']['value1'] + '</span>' : (data['project_status']['value3'] && !data['project_status']['icon']) ? '<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent inline-flex items-center status" style="background-color:' + data['project_status']['value3'] + '; color:' + data['project_status']['value2'] + '">' + data['project_status']['value1'] + '</span>' : '-';

                                html += `<span class="px-2.5 py-0.5 inline-block text-xs font-medium rounded border border-transparent ${ progress <= 25 ? 'bg-red-100 text-red-500 dark:bg-red-500/20' : progress <= 50 ? 'bg-orange-100 text-orange-500 dark:bg-orange-500/20' : progress <= 75 ? 'bg-yellow-100 text-yellow-500 dark:bg-yellow-500/20' : progress < 100  ? 'bg-blue-100 text-blue-500 dark:bg-blue-500/20' : 'bg-green-100 text-green-500 dark:bg-green-500/20' }">${label}</span>`;
                                html += '</div></div>';
                                return html;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data) {
                                return `<div class="grow">
                                                    <p>${data['client']['client_name']}</p>
                                                    <p class="text-slate-400 dark:text-slate-200">${data['company']['company_name']}</p>
                                                </div>`;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data) {
                                return `<div class="grow">
                                                    <p>${data['project_pm']['name']}</p>
                                                    <p class="text-slate-400 dark:text-slate-200">${data['project_pm']['position']['position_name']}</p>
                                                </div>`;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data) {
                                let html = `<div class="relative dropdown">
                                                        <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i data-lucide="more-horizontal" class="size-3"></i>
                                                        </button>
                                                        <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                if (access['project-project-list']['is_read']) {
                                    html += `<li>
                                                        <a href="{{ route('project-view-data') }}?view=${data['guid']}" data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                                }


                                if (access['project-project-list']['is_update']) {
                                    html += `<li>
                                                        <a href="{{ route('project-view-data') }}?edit=${data['guid']}" data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                                }

                                if (access['project-project-list']['is_delete']) {
                                    html += `<li>
                                                        <a href="{{ route('project-view-data') }}?delete=${data['guid']}" data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                                            <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                                        </a>
                                                    </li>`;
                                }

                                html += `</ul></div>`;
                                return html;
                            }
                        }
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

                function openDrawerAdd() {
                    renderChoices("leads_guid", 'Select leads', true, null);
                    renderChoices("project_type", 'Select project type', false, typeSelected);
                    renderChoices("project_category", 'Select project category', false, categorySelected);
                    renderChoices("project_top", 'Select project top', false, topSelected);
                    renderChoices("project_status", 'Select project status', false, statusSelected);
                    renderChoices("office_guid", 'Select office', false, officeSelected);
                    renderChoices("company_guid", 'Select company', false, companySelected);
                    renderChoices("client_guid", 'Select client', false, clientSelected);
                    renderChoices("commercial_guid", 'Select commercial', false, commercialSelected);
                    renderChoices("pic_guid", 'Select pic', false, picSelected);
                    renderChoices("pm_guid", 'Select project manager', false, pmSelected);

                    $('#tab-menu').addClass('hidden');
                    $('#header').removeClass('hidden');
                    $('#header').text('Add Data');
                    $('#div-back').removeClass('hidden');

                    if (!$('#div-dashboard').hasClass('hidden')) {
                        $('#div-dashboard').addClass('hidden');
                    }

                    if (!$('#div-edit').hasClass('hidden')) {
                        $('#div-edit').addClass('hidden');
                    }

                    if (!$('#div-view').hasClass('hidden')) {
                        $('#div-view').addClass('hidden');
                    }

                    $('#div-add').removeClass('hidden');
                }

                function openModalFilter() {
                    renderChoices("office_filter", 'Select office', true, $('#office_filter').val());
                    renderChoices("client_filter", 'Select client', true, $('#client_filter').val());
                    renderChoices("pm_filter", 'Select project manager', true, $('#pm_filter').val());
                    renderChoices("type_filter", 'Select project type', true, $('#type_filter').val());
                    renderChoices("category_filter", 'Select project category', true, $('#category_filter').val());
                    renderChoices("status_filter", 'Select project status', true, $('#status_filter').val());

                    toggleElementState('filterModal', true, 0);
                }

                function editData(guid) {
                    if (failedDataEdit == null) {
                        var route = "{{ route('project-detail-data', ['guid' => '___GUID___']) }}".replace('___GUID___', guid);
                        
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
                                    let inisialName = inisial(response.data.project_name);
                                    $('.profile-user').removeClass('hidden');
                                    $('.user-profile-image-edit').addClass('hidden');
                                    $('.div-inisial-edit').removeClass('hidden').addClass('flex items-center justify-center rounded-full size-24 text-lg bg-custom-100 text-custom-500 dark:bg-custom-950');
                                    $('#labelInisialEdit').text(inisialName);
                                }

                                $('#project_name_edit').val(response.data.project_name);
                                $('#projectProgress').val(response.data.progress * 100);
                                $('#project').val(response.data.progress * 100);
                                $('#progressValue').text(response.data.progress * 100);
                                $('#project_number_edit').val(response.data.project_number);
                                projectNumber = response.data.project_number;
                                $('#guid').val(response.data.guid);

                                renderChoices("leads_guid_edit", 'Select leads', true, response.data.leads_guid);
                                renderChoices("project_type_edit", 'Select project type', false, response.data.type_project_id);
                                renderChoices("project_category_edit", 'Select project category', false, response.data.category_project_id);
                                renderChoices("project_top_edit", 'Select project top', false, response.data.top_project_id);
                                renderChoices("project_status_edit", 'Select project status', false, response.data.status_project_id);
                                renderChoices("office_guid_edit", 'Select office', false, response.data.office_guid);
                                renderChoices("company_guid_edit", 'Select company', false, response.data.company_guid);
                                renderChoices("client_guid_edit", 'Select client', false, response.data.client_guid);
                                renderChoices("commercial_guid_edit", 'Select commercial', false, response.data.commercial_guid);
                                renderChoices("pic_guid_edit", 'Select pic', false, response.data.pic_guid);
                                renderChoices("pm_guid_edit", 'Select project manager', false, response.data.pm_guid);

                                progressBar();
                                if (response.data.start_date) {
                                    let date = response.data.start_date;

                                    // Tentukan elemen input date
                                    const datePicker = document.getElementById("start_date_edit");
                                    datePicker.value = date;

                                    flatpickr(datePicker, {
                                        dateFormat: "Y-m-d",
                                        defaultDate: date,
                                    });
                                }

                                if (response.data.due_date) {
                                    let date = response.data.due_date;

                                    // Tentukan elemen input date
                                    const datePicker = document.getElementById("due_date_edit");
                                    datePicker.value = date;

                                    flatpickr(datePicker, {
                                        dateFormat: "Y-m-d",
                                        defaultDate: date,
                                    });
                                }

                                initialDataTableMember();
                                initialDataTablePlatform();
                                initialDataTableIntegration();
                                initialDataTableProgress();

                                //PENGATURAN CONTENT CARD
                                $('#header').addClass('hidden');
                                $('#tab-menu').removeClass('hidden');
                                $('#div-back').removeClass('hidden');

                                if (!$('#div-add').hasClass('hidden')) {
                                    $('#div-add').addClass('hidden');
                                }

                                if (!$('#div-dashboard').hasClass('hidden')) {
                                    $('#div-dashboard').addClass('hidden');
                                }

                                if (!$('#div-view').hasClass('hidden')) {
                                    $('#div-view').addClass('hidden');
                                }

                                document.querySelectorAll('#tab-menu li.active').forEach((el) => {
                                    el.classList.remove('active');
                                });

                                $('#tab-project').addClass('active');

                                $('#div-edit').removeClass('hidden');
                                $('#project').removeClass('hidden');
                                $('#member').addClass('hidden');
                                $('#platform').addClass('hidden');
                                $('#integration').addClass('hidden');
                                $('#progress').addClass('hidden');

                                $('.dropdown-menu-action').addClass('hidden');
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
                        $('#project_number').val(failedData['project_number']);
                        $('#project_name').val(failedData['project_name']);
                        $('#description').val(failedData['description']);
                        categorySelected = failedData['project_category'];
                        topSelected = failedData['project_top'];
                        typeSelected = failedData['project_type'];
                        statusSelected = failedData['project_status'];
                        picSelected = failedData['pic_guid'];
                        clientSelected = failedData['client_guid'];
                        companySelected = failedData['company_guid'];
                        officeSelected = failedData['office_guid'];
                        pmSelected = failedData['pm_guid'];
                        commercialSelected = failedData['commercial_guid'];

                        if (failedData['start_date']) {
                            let date = failedData['start_date'];

                            // Tentukan elemen input date
                            const datePicker = document.getElementById("start_date");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        if (failedData['due_date']) {
                            let date = failedData['due_date'];

                            // Tentukan elemen input date
                            const datePicker = document.getElementById("due_date");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        openDrawerAdd();
                    }
                }

                function failedEdit() {

                    if (failedDataEdit) {
                        $('#project_number_edit').val(failedDataEdit['project_number_edit']);
                        $('#project_name_edit').val(failedDataEdit['project_name_edit']);
                        $('#description_edit').val(failedDataEdit['description_edit']);

                        renderChoices("leads_guid_edit", 'Select leads', true, failedDataEdit['leads_guid_edit']);
                        renderChoices("project_type_edit", 'Select project type', false, failedDataEdit['project_type_edit']);
                        renderChoices("project_category_edit", 'Select project category', false, failedDataEdit['project_category_edit']);
                        renderChoices("project_top_edit", 'Select project top', false, failedDataEdit['project_top_edit']);
                        renderChoices("project_status_edit", 'Select project status', false, failedDataEdit['project_status_edit']);
                        renderChoices("office_guid_edit", 'Select office', false, failedDataEdit['office_guid_edit']);
                        renderChoices("company_guid_edit", 'Select company', false, failedDataEdit['company_guid_edit']);
                        renderChoices("client_guid_edit", 'Select client', false, failedDataEdit['client_guid_edit']);
                        renderChoices("commercial_guid_edit", 'Select commercial', false, failedDataEdit['commercial_guid_edit']);
                        renderChoices("pic_guid_edit", 'Select pic', false, failedDataEdit['pic_guid_edit']);
                        renderChoices("pm_guid_edit", 'Select project manager', false, failedDataEdit['pm_guid_edit']);

                        if (failedDataEdit['start_date_edit']) {
                            let date = failedDataEdit['start_date_edit'];

                            // Tentukan elemen input date
                            const datePicker = document.getElementById("start_date_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        if (failedDataEdit['due_date_edit']) {
                            let date = failedDataEdit['due_date_edit'];

                            // Tentukan elemen input date
                            const datePicker = document.getElementById("due_date_edit");
                            datePicker.value = date;

                            flatpickr(datePicker, {
                                dateFormat: "Y-m-d",
                                defaultDate: date,
                            });
                        }

                        $('#projectProgress').val(failedDataEdit['progress']);
                        $('#project').val(failedDataEdit['progress']);
                        $('#progressValue').text(failedDataEdit['progress']);
                        progressBar();

                        //PENGATURAN CONTENT CARD
                        $('#header').addClass('hidden');
                        $('#tab-menu').removeClass('hidden');
                        $('#div-back').removeClass('hidden');

                        if (!$('#div-add').hasClass('hidden')) {
                            $('#div-add').addClass('hidden');
                        }

                        if (!$('#div-dashboard').hasClass('hidden')) {
                            $('#div-dashboard').addClass('hidden');
                        }

                        if (!$('#div-view').hasClass('hidden')) {
                            $('#div-view').addClass('hidden');
                        }

                        $('#div-edit').removeClass('hidden');

                        $('.dropdown-menu-action').addClass('hidden');
                    }
                }

                function progressBar() {
                    const slider = document.getElementById('projectProgress');

                    function updateSliderBackground(valueData = null) {
                        const value = (slider.value - slider.min) / (slider.max - slider.min) * 100;
                        slider.style.setProperty('--value', `${value}%`);
                    }

                    slider.addEventListener('input', updateSliderBackground);

                    updateSliderBackground();

                    function updateProgressValue(progressValue = null) {
                        progressValue = parseFloat($('#projectProgress').val()).toFixed(2);
                        $('#progress').val(progressValue);
                        $('#progressValue').text(progressValue).css('color', 'rgb(59, 130, 246)');
                    }


                    $('#projectProgress').on('input', function() {
                        updateProgressValue();
                    });
                }
                //END

                //MEMBER
                function initialDataTableMember() {

                    let url = "{{ route('member-datatable-data') }}";
                    let access_list = access['project-project-list'];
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
                                return data['project']['project_name'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_job']['value1'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_member'] != null ? data['project_member']['name'] : '-';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['is_main_member'] ? 'TRUE' : 'FALSE';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data) {
                                let html = `<div class="relative dropdown">
                                                        <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i data-lucide="more-horizontal" class="size-3"></i>
                                                        </button>
                                                        <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                if (access['project-project-list']['is_read']) {
                                    html += `<li>
                                                        <a data-guid="${data['pic_guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                                }


                                if (access['project-project-list']['is_update']) {
                                    html += `<li>
                                                        <a data-guid="${data['pic_guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                                }

                                if (access['project-project-list']['is_delete']) {
                                    html += `<li>
                                                        <a data-guid="${data['pic_guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                                        </a>
                                                    </li>`;
                                }

                                html += `</ul></div>`;
                                return html;
                            }
                        }
                    ];

                    loadDataTable({
                        tableId: '#member_tables',
                        ajaxUrl: url,
                        filters: [],
                        columns: columns,
                        guid: $('#guid').val()
                    });
                }

                function openAddMember() {
                    $('#project_name_member').val($('#project_name_edit').val());
                    renderChoices('project_job', 'Select project job', false, null);
                    renderChoices('pic_guid_member', 'Select PIC', false, null);
                    renderChoices('is_main_member', 'Select main member', false, null);

                    $('#tabel-member').addClass('hidden');
                    $('#add-member').removeClass('hidden');
                    $('#btn-add-member').addClass('hidden');
                }

                $('#btn-add-member').on('click', function(e) {
                    e.preventDefault();
                    openAddMember();
                });

                $('#form-add-member').on('submit', function(e) {
                    e.preventDefault();
                    document.getElementById('loading-add-member').classList.remove('hidden');
                    $('#button-add-member').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');


                    $.ajax({
                        url: "{{ route('member-add-data') }}",
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        data: {
                            project_guid: $('#guid').val(),
                            pic_guid: $('#pic_guid_member').val(),
                            project_job: $('#project_job').val(),
                            is_main_member: $('#is_main_member').val()
                        },
                        success: function(response) {
                            initialDataTableMember();
                            $('#tabel-member').removeClass('hidden');
                            $('#add-member').addClass('hidden');
                            $('#btn-add-member').removeClass('hidden');
                            document.getElementById('loading-add-member').classList.add('hidden');
                            $('#button-add-member').prop('disabled', false).removeClass('bg-custom-400 border-custom-400').addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');

                            showToast('success', response.message);
                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $("#member_tables").on('click', '.edit-data', function(e) {
                    e.preventDefault();
                    const guid = $(this).data('guid');
                    var route = "{{ route('member-detail-data', ['project_guid' => 'PROJECT', 'pic_guid' => 'PIC']) }}".replace('PROJECT', $('#guid').val()).replace('PIC', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#project_name_member_edit').val($('#project_name_edit').val());
                            $('#pic_guid_member_past').val(response.data.pic_guid);
                            renderChoices('project_job_edit', 'Select project job', false, response.data.project_job_id);
                            renderChoices('pic_guid_member_edit', 'Select PIC', false, response.data.pic_guid);
                            renderChoices('is_main_member_edit', 'Select main member', false, (response.data.is_main_member == 1 ? 'true' : 'false'));

                            $('#tabel-member').addClass('hidden');
                            $('#edit-member').removeClass('hidden');
                            $('#btn-add-member').addClass('hidden');

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $('#form-edit-member').on('submit', function(e) {
                    e.preventDefault();
                    document.getElementById('loading-edit-member').classList.remove('hidden');
                    $('#button-edit-member').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');


                    $.ajax({
                        url: "{{ route('member-edit-data') }}",
                        method: 'POST',
                        headers: {
                            'contentType': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        data: {
                            _method: 'PUT',
                            project_guid: $('#guid').val(),
                            pic_guid: $('#pic_guid_member_edit').val(),
                            pic_guid_past: $('#pic_guid_member_past').val(),
                            project_job: $('#project_job_edit').val(),
                            is_main_member: $('#is_main_member_edit').val()
                        },
                        success: function(response) {
                            initialDataTableMember();
                            $('#tabel-member').removeClass('hidden');
                            $('#edit-member').addClass('hidden');
                            $('#btn-add-member').removeClass('hidden');
                            document.getElementById('loading-edit-member').classList.add('hidden');
                            $('#button-edit-member').prop('disabled', false).removeClass('bg-custom-400 border-custom-400').addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');

                            showToast('success', response.message);

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $("#member_tables").on('click', '.delete-data', function(e) {
                    e.preventDefault();
                    const guid = $(this).data('guid');
                    var route = "{{ route('member-delete-data', ['project_guid' => 'PROJECT', 'pic_guid' => 'PIC']) }}".replace('PROJECT', $('#guid').val()).replace('PIC', guid);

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
                        showCloseButton: true,
                        willClose: () => {}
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

                            fetch(route, {
                                    method: 'DELETE',
                                    headers: {
                                        'contentType': 'application/x-www-form-urlencoded',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    }
                                })
                                .then(response => {
                                    console.log(response.json());
                                })
                                .then(data => {
                                    Swal.close();
                                    initialDataTableMember();
                                    showToast('success', 'Deleted data successfully');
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
                        }
                    });
                });

                $("#member_tables").on('click', '.view-data', function(e) {
                    e.preventDefault();
                    const guid = $(this).data('guid');
                    var route = "{{ route('member-detail-data', ['project_guid' => 'PROJECT', 'pic_guid' => 'PIC']) }}".replace('PROJECT', $('#guid').val()).replace('PIC', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#project_name_member_view').text($('#project_name_edit').val());
                            $('#pic_member_view').text(response.data.project_member.name);
                            $('#job_member_view').text(response.data.project_job.value1);
                            $('#is_main_member_view').text(response.data.is_main_member == 1 ? 'TRUE' : 'FALSE');

                            $('#tabel-member').addClass('hidden');
                            $('#view-member').removeClass('hidden');
                            $('#btn-add-member').addClass('hidden');

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });
                //END

                //PLATFORM
                function initialDataTablePlatform() {

                    let url = "{{ route('platform-datatable-data') }}";
                    let access_list = access['project-project-list'];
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
                                return data['project']['project_name'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_platform']['value1'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data) {
                                let html = `<div class="relative dropdown">
                                                        <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i data-lucide="more-horizontal" class="size-3"></i>
                                                        </button>
                                                        <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                if (access['project-project-list']['is_read']) {
                                    html += `<li>
                                                        <a data-id="${data['project_platform_id']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                                }


                                if (access['project-project-list']['is_update']) {
                                    html += `<li>
                                                        <a data-id="${data['project_platform_id']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                                }

                                if (access['project-project-list']['is_delete']) {
                                    html += `<li>
                                                        <a data-id="${data['project_platform_id']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                                        </a>
                                                    </li>`;
                                }

                                html += `</ul></div>`;
                                return html;
                            }
                        }
                    ];

                    loadDataTable({
                        tableId: '#platform_tables',
                        ajaxUrl: url,
                        filters: [],
                        columns: columns,
                        guid: $('#guid').val()
                    });
                }

                function openAddPlatform() {
                    $('#project_name_platform').val($('#project_name_edit').val());
                    renderChoices('project_platform', 'Select platform', false, null);

                    $('#tabel-platform').addClass('hidden');
                    $('#add-platform').removeClass('hidden');
                    $('#btn-add-platform').addClass('hidden');
                }

                $('#btn-add-platform').on('click', function(e) {
                    e.preventDefault();
                    openAddPlatform();
                });

                $('#form-add-platform').on('submit', function(e) {
                    e.preventDefault();
                    document.getElementById('loading-add-platform').classList.remove('hidden');
                    $('#button-add-platform').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');


                    $.ajax({
                        url: "{{ route('platform-add-data') }}",
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        data: {
                            project_guid: $('#guid').val(),
                            project_platform: $('#project_platform').val()
                        },
                        success: function(response) {
                            initialDataTablePlatform();
                            $('#tabel-platform').removeClass('hidden');
                            $('#add-platform').addClass('hidden');
                            $('#btn-add-platform').removeClass('hidden');
                            document.getElementById('loading-add-platform').classList.add('hidden');
                            $('#button-add-platform').prop('disabled', false).removeClass('bg-custom-400 border-custom-400').addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');

                            showToast('success', response.message);
                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $("#platform_tables").on('click', '.edit-data', function(e) {
                    e.preventDefault();
                    const id = $(this).data('id');
                    var route = "{{ route('platform-detail-data', ['project_guid' => 'PROJECT', 'project_platform_id' => 'ID']) }}".replace('PROJECT', $('#guid').val()).replace('ID', id);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#project_name_platform_edit').val($('#project_name_edit').val());
                            $('#project_platform_past').val(response.data.project_platform_id);
                            renderChoices('project_platform_edit', 'Select platform', false, response.data.project_platform_id);

                            $('#tabel-platform').addClass('hidden');
                            $('#edit-platform').removeClass('hidden');
                            $('#btn-add-platform').addClass('hidden');

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $('#form-edit-platform').on('submit', function(e) {
                    e.preventDefault();
                    document.getElementById('loading-edit-platform').classList.remove('hidden');
                    $('#button-edit-platform').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                    $.ajax({
                        url: "{{ route('platform-edit-data') }}",
                        method: 'POST',
                        headers: {
                            'contentType': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        data: {
                            _method: 'PUT',
                            project_guid: $('#guid').val(),
                            project_platform_past: $('#project_platform_past').val(),
                            project_platform: $('#project_platform_edit').val(),
                        },
                        success: function(response) {
                            initialDataTablePlatform();
                            $('#tabel-platform').removeClass('hidden');
                            $('#edit-platform').addClass('hidden');
                            $('#btn-add-platform').removeClass('hidden');
                            document.getElementById('loading-edit-platform').classList.add('hidden');
                            $('#button-edit-platform').prop('disabled', false).removeClass('bg-custom-400 border-custom-400').addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');

                            showToast('success', response.message);

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $("#platform_tables").on('click', '.delete-data', function(e) {
                    e.preventDefault();
                    const id = $(this).data('id');
                    var route = "{{ route('platform-delete-data', ['project_guid' => 'PROJECT', 'project_platform_id' => 'ID']) }}".replace('PROJECT', $('#guid').val()).replace('ID', id);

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
                        showCloseButton: true,
                        willClose: () => {}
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

                            fetch(route, {
                                    method: 'DELETE',
                                    headers: {
                                        'contentType': 'application/x-www-form-urlencoded',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    }
                                })
                                .then(response => {
                                    console.log(response.json());
                                })
                                .then(data => {
                                    Swal.close();
                                    initialDataTablePlatform();
                                    showToast('success', 'Deleted data successfully');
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
                        }
                    });
                });

                $("#platform_tables").on('click', '.view-data', function(e) {
                    e.preventDefault();
                    const id = $(this).data('id');
                    var route = "{{ route('platform-detail-data', ['project_guid' => 'PROJECT', 'project_platform_id' => 'ID']) }}".replace('PROJECT', $('#guid').val()).replace('ID', id);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#project_name_platform_view').text($('#project_name_edit').val());
                            $('#platform_view').text(response.data.project_platform.value1);

                            $('#tabel-platform').addClass('hidden');
                            $('#view-platform').removeClass('hidden');
                            $('#btn-add-platform').addClass('hidden');

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });
                //END

                //PLATFORM
                function initialDataTableIntegration() {

                    let url = "{{ route('integration-datatable-data') }}";
                    let access_list = access['project-project-list'];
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
                                return data['project']['project_name'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return data['project_integration']['value1'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data) {
                                let html = `<div class="relative dropdown">
                                                        <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i data-lucide="more-horizontal" class="size-3"></i>
                                                        </button>
                                                        <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                if (access['project-project-list']['is_read']) {
                                    html += `<li>
                                                        <a data-id="${data['project_development_id']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                                }


                                if (access['project-project-list']['is_update']) {
                                    html += `<li>
                                                        <a data-id="${data['project_development_id']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                                }

                                if (access['project-project-list']['is_delete']) {
                                    html += `<li>
                                                        <a data-id="${data['project_development_id']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                                        </a>
                                                    </li>`;
                                }

                                html += `</ul></div>`;
                                return html;
                            }
                        }
                    ];

                    loadDataTable({
                        tableId: '#integration_tables',
                        ajaxUrl: url,
                        filters: [],
                        columns: columns,
                        guid: $('#guid').val()
                    });
                }

                function openAddIntegration() {
                    $('#project_name_integration').val($('#project_name_edit').val());
                    renderChoices('project_integration', 'Select integration', false, null);

                    $('#tabel-integration').addClass('hidden');
                    $('#add-integration').removeClass('hidden');
                    $('#btn-add-integration').addClass('hidden');
                }

                $('#btn-add-integration').on('click', function(e) {
                    e.preventDefault();
                    openAddIntegration();
                });

                $('#form-add-integration').on('submit', function(e) {
                    e.preventDefault();
                    document.getElementById('loading-add-integration').classList.remove('hidden');
                    $('#button-add-integration').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');


                    $.ajax({
                        url: "{{ route('integration-add-data') }}",
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        data: {
                            project_guid: $('#guid').val(),
                            project_development: $('#project_integration').val()
                        },
                        success: function(response) {
                            initialDataTableIntegration();
                            $('#tabel-integration').removeClass('hidden');
                            $('#add-integration').addClass('hidden');
                            $('#btn-add-integration').removeClass('hidden');
                            document.getElementById('loading-add-integration').classList.add('hidden');
                            $('#button-add-integration').prop('disabled', false).removeClass('bg-custom-400 border-custom-400').addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');

                            showToast('success', response.message);
                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $("#integration_tables").on('click', '.edit-data', function(e) {
                    e.preventDefault();
                    const id = $(this).data('id');
                    var route = "{{ route('integration-detail-data', ['project_guid' => 'PROJECT', 'project_development_id' => 'ID']) }}".replace('PROJECT', $('#guid').val()).replace('ID', id);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#project_name_integration_edit').val($('#project_name_edit').val());
                            $('#project_integration_past').val(response.data.project_development_id);
                            renderChoices('project_integration_edit', 'Select platform', false, response.data.project_development_id);

                            $('#tabel-integration').addClass('hidden');
                            $('#edit-integration').removeClass('hidden');
                            $('#btn-add-integration').addClass('hidden');

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $('#form-edit-integration').on('submit', function(e) {
                    e.preventDefault();
                    document.getElementById('loading-edit-integration').classList.remove('hidden');
                    $('#button-edit-integration').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                    $.ajax({
                        url: "{{ route('integration-edit-data') }}",
                        method: 'POST',
                        headers: {
                            'contentType': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        data: {
                            _method: 'PUT',
                            project_guid: $('#guid').val(),
                            project_development_past: $('#project_integration_past').val(),
                            project_development: $('#project_integration_edit').val(),
                        },
                        success: function(response) {
                            initialDataTableIntegration();
                            $('#tabel-integration').removeClass('hidden');
                            $('#edit-integration').addClass('hidden');
                            $('#btn-add-integration').removeClass('hidden');
                            document.getElementById('loading-edit-integration').classList.add('hidden');
                            $('#button-edit-integration').prop('disabled', false).removeClass('bg-custom-400 border-custom-400').addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');

                            showToast('success', response.message);

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $("#integration_tables").on('click', '.delete-data', function(e) {
                    e.preventDefault();
                    const id = $(this).data('id');
                    var route = "{{ route('integration-delete-data', ['project_guid' => 'PROJECT', 'project_development_id' => 'ID']) }}".replace('PROJECT', $('#guid').val()).replace('ID', id);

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
                        showCloseButton: true,
                        willClose: () => {}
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

                            fetch(route, {
                                    method: 'DELETE',
                                    headers: {
                                        'contentType': 'application/x-www-form-urlencoded',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    }
                                })
                                .then(response => {
                                    console.log(response.json());
                                })
                                .then(data => {
                                    Swal.close();
                                    initialDataTableIntegration();
                                    showToast('success', 'Deleted data successfully');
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
                        }
                    });
                });

                $("#integration_tables").on('click', '.view-data', function(e) {
                    e.preventDefault();
                    const id = $(this).data('id');
                    var route = "{{ route('integration-detail-data', ['project_guid' => 'PROJECT', 'project_development_id' => 'ID']) }}".replace('PROJECT', $('#guid').val()).replace('ID', id);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#project_name_integration_view').text($('#project_name_edit').val());
                            $('#integration_view').text(response.data.project_integration.value1);

                            $('#tabel-integration').addClass('hidden');
                            $('#view-integration').removeClass('hidden');
                            $('#btn-add-integration').addClass('hidden');

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });
                //END

                //PROGRESS
                function initialDataTableProgress() {

                    let url = "{{ route('progress-datatable-data') }}";
                    let access_list = access['project-project-list'];
                    let columns = [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false,
                            className: "text-center"
                        },
                        {
                            data: null,
                            orderable: false,
                            className: "wrap-div",
                            render: function(data, type, row) {
                                return data['progress'];
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            className: "wrap-div",
                            render: function(data, type, row) {
                                return data['issue'] != null ? data['issue'] : '-';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            className: "wrap-div",
                            render: function(data, type, row) {
                                return data['change_request'] != null ? data['change_request'] : '-';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            className: "wrap-div",
                            render: function(data, type, row) {
                                return data['notes'] != null ? data['notes'] : '-';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data) {
                                let html = `<div class="relative dropdown">
                                                        <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i data-lucide="more-horizontal" class="size-3"></i>
                                                        </button>
                                                        <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">`;

                                if (access['project-project-list']['is_read']) {
                                    html += `<li>
                                                        <a data-guid="${data['guid']}" class="view-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                                <i data-lucide="eye" class="inline-block size-3 mr-1"></i> Overview
                                                            </a>
                                                    </li>`;
                                }


                                if (access['project-project-list']['is_update']) {
                                    html += `<li>
                                                        <a data-guid="${data['guid']}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="file-edit" class="inline-block size-3 mr-1"></i> Edit
                                                        </a>
                                                    </li>`;
                                }

                                if (access['project-project-list']['is_delete']) {
                                    html += `<li>
                                                        <a data-guid="${data['guid']}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500 cursor-pointer">
                                                            <i data-lucide="trash-2" class="inline-block size-3 mr-1"></i> Delete
                                                        </a>
                                                    </li>`;
                                }

                                html += `</ul></div>`;
                                return html;
                            }
                        }
                    ];

                    loadDataTable({
                        tableId: '#progress_tables',
                        ajaxUrl: url,
                        filters: [],
                        columns: columns,
                        guid: $('#guid').val()
                    });
                }

                function openAddProgress() {
                    $('#project_name_progress').val($('#project_name_edit').val());

                    $('#tabel-progress').addClass('hidden');
                    $('#add-progress').removeClass('hidden');
                    $('#btn-add-progress').addClass('hidden');
                }

                $('#btn-add-progress').on('click', function(e) {
                    e.preventDefault();
                    openAddProgress();
                });

                $('#form-add-progress').on('submit', function(e) {
                    e.preventDefault();
                    document.getElementById('loading-add-progress').classList.remove('hidden');
                    $('#button-add-progress').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');


                    $.ajax({
                        url: "{{ route('progress-add-data') }}",
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        data: {
                            project_guid: $('#guid').val(),
                            progress: $('#progress_data').val(),
                            notes: $('#notes').val(),
                            issue: $('#issue').val(),
                            change_request: $('#change_request').val()
                        },
                        success: function(response) {
                            initialDataTableProgress();
                            $('#tabel-progress').removeClass('hidden');
                            $('#add-progress').addClass('hidden');
                            $('#btn-add-progress').removeClass('hidden');
                            document.getElementById('loading-add-progress').classList.add('hidden');
                            $('#button-add-progress').prop('disabled', false).removeClass('bg-custom-400 border-custom-400').addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');

                            showToast('success', response.message);
                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $("#progress_tables").on('click', '.edit-data', function(e) {
                    e.preventDefault();
                    const guid = $(this).data('guid');
                    var route = "{{ route('progress-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            console.log(response.data);
                            $('#project_name_progress_edit').val($('#project_name_edit').val());
                            $('#progress_guid').val(response.data.guid);
                            $('#progress_data_edit').val(response.data.progress);
                            $('#notes_edit').val(response.data.notes);
                            $('#change_request_edit').val(response.data.change_request);
                            $('#issue_edit').val(response.data.issue);

                            $('#tabel-progress').addClass('hidden');
                            $('#edit-progress').removeClass('hidden');
                            $('#btn-add-progress').addClass('hidden');

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $('#form-edit-progress').on('submit', function(e) {
                    e.preventDefault();
                    document.getElementById('loading-edit-progress').classList.remove('hidden');
                    $('#button-edit-progress').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');


                    $.ajax({
                        url: "{{ route('progress-edit-data') }}",
                        method: 'POST',
                        headers: {
                            'contentType': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        data: {
                            _method: 'PUT',
                            project_guid: $('#guid').val(),
                            progress_guid: $('#progress_guid').val(),
                            progress: $('#progress_data_edit').val(),
                            notes: $('#notes_edit').val(),
                            issue: $('#issue_edit').val(),
                            change_request: $('#change_request_edit').val()
                        },
                        success: function(response) {
                            initialDataTableProgress();
                            $('#tabel-progress').removeClass('hidden');
                            $('#edit-progress').addClass('hidden');
                            $('#btn-add-progress').removeClass('hidden');
                            document.getElementById('loading-edit-progress').classList.add('hidden');
                            $('#button-edit-progress').prop('disabled', false).removeClass('bg-custom-400 border-custom-400').addClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600');

                            showToast('success', response.message);

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });

                $("#progress_tables").on('click', '.delete-data', function(e) {
                    e.preventDefault();
                    const guid = $(this).data('guid');
                    var route = "{{ route('progress-delete-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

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
                        showCloseButton: true,
                        willClose: () => {}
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

                            fetch(route, {
                                    method: 'DELETE',
                                    headers: {
                                        'contentType': 'application/x-www-form-urlencoded',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    }
                                })
                                .then(response => {
                                    console.log(response.json());
                                })
                                .then(data => {
                                    Swal.close();
                                    initialDataTableProgress();
                                    showToast('success', 'Deleted data successfully');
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
                        }
                    });
                });

                $("#progress_tables").on('click', '.view-data', function(e) {
                    e.preventDefault();
                    const guid = $(this).data('guid');
                    var route = "{{ route('progress-detail-data', ['guid' => 'GUID']) }}".replace('GUID', guid);

                    $.ajax({
                        url: route,
                        method: 'GET',
                        success: function(response) {
                            $('#progress_view').text(response.data.progress);
                            $('#issue_view').text(response.data.issue);
                            $('#change_request_view').text(response.data.change_request);
                            $('#notes_view').text(response.data.notes);

                            $('#tabel-progress').addClass('hidden');
                            $('#view-progress').removeClass('hidden');
                            $('#btn-add-progress').addClass('hidden');

                        },
                        error: function(xhr) {
                            alert('Failed to fetch data. Please try again.');
                        }
                    });
                });
                //END

                //AGAR BISA DIAKSES DARI EXTERNAL FILE
                window.openDrawerAdd = openDrawerAdd;
                window.openModalFilter = openModalFilter;
                window.initialDataTable = initialDataTable;
                window.editData = editData;
            });
        </script>
        @endpush
</x-app-layout>