<x-app-layout>
    @section('title', 'Import Data')

    @push('page-css')
    <style>
        .form-input {
            padding-left: 15px;
        }

        .choices__list {
            padding-left: 0px;
        }

        select option[selected] {
            color: #a0aec0;
        }

        #drawerEnd {
            width: 100%;
        }

        .leaflet-map {
            height: 400px;
        }

        #drawer-add {
            width: 100%;
        }

        @media (min-width: 768px) {
            #drawerEnd {
                width: 30%;
            }

            #drawer-add-department {
                width: 30%;
            }
        }

        @media (min-width: 1024px) {
            #drawerEnd {
                width: 30%;
            }

            #drawer-add-department {
                width: 30%;
            }
        }
    </style>
    @endpush

    <!-- CONTENT START-->
    <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-12 gap-5">
        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Employee Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1d6HBfARqJ_E-ewpGWtOfQSP2QHcwanGX&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport1" action="{{ route('import-user-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Attendance Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1OeWddk6t-H98FSdZtsG3G8lxLkFloHoF&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport2" action="{{ route('import-attendance-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import2" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport2" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Product Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1PLKvuBqXBdML15fnmNkunn6au-cbDsSk&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport12" action="{{ route('import-product-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import12" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport12" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Company Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1ilH7_ksp5idZb0IyJyezzV9VwfiLFNNx&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport3" action="{{ route('import-company-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import3" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport3" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Client Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1UKGcjOlqXXVR6cQH6V8MqFd2mwRlwWaW&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport4" action="{{ route('import-client-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import4" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport4" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Network Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1AMduuNeMuKldAx2CXPKwjeUyhtP5V0pV&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport5" action="{{ route('import-network-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import5" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport5" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Leads Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1jgG-v1EsDv4HU0V2w9e9niYjN4hIqfbr&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport6" action="{{ route('import-leads-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import6" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport6" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Project Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1CMmDRm5UARgGrS2M-i_BisMMLUbLVhiI&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport7" action="{{ route('import-project-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import7" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport7" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Office Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1RfIX8UFWX0hxgYvSVJdY3AFZlk7YRjep&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport8" action="{{ route('import-office-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import8" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport8" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Department Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=18rkT-7UomhcZ8KZZfJQPArhP2Alr3004&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport9" action="{{ route('import-department-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import9" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport9" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Division Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=19VrDfVlPBpVc2pI9LlPqjoV0joe7eaoh&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport10" action="{{ route('import-division-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import10" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport10" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4 text-15">
                        Position Data
                    </h6>
                    <p class="mb-4">
                        <a href="https://drive.google.com/uc?id=1SeVrtuqZMcgvAQN1NOHIFtVpgGpoJMQg&export=downloads" class="text-green-500 hover:underline">
                            Download Template
                        </a>
                    </p>
                    <form id="formImport11" action="{{ route('import-position-data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="file" name="file" id="file" class="form-file border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <button id="btn-import11" type="submit" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <div id="loadingImport11" class="hidden">
                                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- CONTENT END -->

    @push('page-js')
    <script src="{{ asset('./assets/libs/dropzone/dropzone-min.js') }}"></script>
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            
            //LISTENER SUBMIT FORM ADD AND EDIT
            $('#formImport1').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport').classList.remove('hidden');
                $('#btn-import').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport2').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport2').classList.remove('hidden');
                $('#btn-import2').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport3').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport3').classList.remove('hidden');
                $('#btn-import3').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImpor4').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport4').classList.remove('hidden');
                $('#btn-import4').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport4').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport4').classList.remove('hidden');
                $('#btn-import4').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport5').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport5').classList.remove('hidden');
                $('#btn-import5').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport6').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport6').classList.remove('hidden');
                $('#btn-import6').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport7').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport7').classList.remove('hidden');
                $('#btn-import7').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport8').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport8').classList.remove('hidden');
                $('#btn-import8').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport9').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport9').classList.remove('hidden');
                $('#btn-import9').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport10').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport10').classList.remove('hidden');
                $('#btn-import10').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport11').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport11').classList.remove('hidden');
                $('#btn-import11').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });

            $('#formImport12').on('submit', function(e) {
                e.preventDefault();

                document.getElementById('loadingImport12').classList.remove('hidden');
                $('#btn-import12').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');

                setTimeout(function() {
                    e.target.submit();
                }, 500);
            });
        });
    </script>
    @endpush
</x-app-layout>