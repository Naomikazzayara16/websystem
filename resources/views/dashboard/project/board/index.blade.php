<x-app-layout>
    @section('title', 'Board')

    @push('page-css')
    <style>
        .min-h-custom {
            min-height: calc(100vh - 320px);
        }

        .choices {
            margin-bottom: 0 !important;
        }

        /* Hide scrollbar */
        ::-webkit-scrollbar {
            width: 0px;
            height: 0px;
        }


        #taskProgress {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 100% !important;
            height: 16px !important;
            background: linear-gradient(to right, rgb(59 130 246) 0%, rgb(59 130 246) var(--value, 0%), #e2e8f0 var(--value, 0%), #e2e8f0 100%) !important;
            border-radius: 8px !important;
            outline: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        #taskProgress::-webkit-slider-thumb {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 16px !important;
            height: 16px !important;
            background: white !important;
            border: 2px solid rgb(59 130 246) !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 0px !important;
        }

        #taskProgress::-moz-range-thumb {
            width: 16px !important;
            height: 16px !important;
            background: white !important;
            border: 2px solid rgb(59 130 246) !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 0px !important;
        }

        #taskProgress::-webkit-slider-track {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 100% !important;
            height: 16px !important;
            background: transparent !important;
            border-radius: 8px !important;
            border: none !important;
        }

        #taskProgress::-moz-range-track {
            width: 100% !important;
            height: 16px !important;
            background: transparent !important;
            border-radius: 8px !important;
            border: none !important;
        }

        #editTaskProgress {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 100% !important;
            height: 16px !important;
            background: linear-gradient(to right, rgb(59 130 246) 0%, rgb(59 130 246) var(--value, 0%), #e2e8f0 var(--value, 0%), #e2e8f0 100%) !important;
            border-radius: 8px !important;
            outline: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        #editTaskProgress::-webkit-slider-thumb {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 16px !important;
            height: 16px !important;
            background: white !important;
            border: 2px solid rgb(59 130 246) !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 0px !important;
        }

        #editTaskProgress::-moz-range-thumb {
            width: 16px !important;
            height: 16px !important;
            background: white !important;
            border: 2px solid rgb(59 130 246) !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 0px !important;
        }

        #editTaskProgress::-webkit-slider-track {
            -webkit-appearance: none !important;
            appearance: none !important;
            width: 100% !important;
            height: 16px !important;
            background: transparent !important;
            border-radius: 8px !important;
            border: none !important;
        }

        #editTaskProgress::-moz-range-track {
            width: 100% !important;
            height: 16px !important;
            background: transparent !important;
            border-radius: 8px !important;
            border: none !important;
        }
    </style>
    @endpush

    <div class="w-full">
        <div class="flex justify-between mb-6">
            <div class="flex justify-start">
                <div class="flex flex-wrap items-center bg-transparent justify-between gap-5 mb-5">
                    <div class="relative grow">
                        <input id="customSearch" type="text" class="w-1/2 py-2 pr-8 text-sm text-slate-600 bg-white border border-slate-200 rounded pl-8 placeholder:text-slate-400 focus-visible:outline-0 focus:border-blue-400 dark:bg-zink-700 dark:border-zink-500 dark:text-zink-100 dark:placeholder:text-zink-400"
                            placeholder="Search" autocomplete="off">
                        <i data-lucide="search"
                            class="inline-block size-4 absolute left-3 translate-y-1/2 text-slate-500 dark:text-zink-200"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-1 overflow-x-auto overflow-y-hidden">
            <div class="grid grid-cols-1 md:grid-cols-6 xl:grid-cols-12 gap-5">
                @foreach($boards as $board)
                <div class="xl:col-span-3 md:col-span-2">
                    <div class="card">
                        <div class="card-body">
                            <div class="flex justify-between items-center mb-3">
                                <h5 class="text-15 mb-0 truncate max-w-[200px]">{{ $board->name ?? $board->project->project_name . ' Board' }}</h5>
                            </div>
                            <p class="text-slate-500 dark:text-zink-200 truncate mb-2">
                                Project: {{ $board->project->project_name }}
                            </p>
                            <p class="text-slate-400 dark:text-zink-300 text-sm mb-3">
                                Created: {{ $board->created_at->format('d M Y') }}
                            </p>
                            <div class="flex justify-end pt-2">
                                <a href="{{ route('task-view-data', ['board_guid' => $board->guid ]) }}?view=list" class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    <i data-lucide="list-todo" class="size-4"></i> Detail Task
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>

    @push('page-js')
    <script src="{{ asset('./assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/js/contents/index.js') }}"></script>
    <script>
        $(document).ready(function() {
            var access = <?php echo json_encode(session('permission_access')); ?>;
        });
    </script>
    @endpush
</x-app-layout>