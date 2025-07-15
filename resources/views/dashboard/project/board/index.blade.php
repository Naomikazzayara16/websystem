<x-app-layout>
    @section('title', 'Board')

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
    </style>
    @endpush

    <div class="container-fluid">
        <div class="grid grid-cols-1 mb-5">
            <div class="flex flex-wrap items-center bg-transparent justify-between gap-5 mb-5">
                <div class="relative grow">
                    <input id="customSearch" type="text" class="w-1/2 py-2 pr-8 text-sm text-slate-600 bg-white border border-slate-200 rounded pl-8 placeholder:text-slate-400 focus-visible:outline-0 focus:border-blue-400 dark:bg-zink-700 dark:border-zink-500 dark:text-zink-100 dark:placeholder:text-zink-400"
                        placeholder="Search" autocomplete="off">
                    <i data-lucide="search"
                    class="inline-block size-4 absolute left-3 translate-y-1/2 text-slate-500 dark:text-zink-200"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5" id="board-list">
            @foreach($projects as $project)
            <div class="card">
                <div class="card-body">
                    <div class="flex justify-between items-center mb-3">
                        <h5 class="text-15 mb-0 truncate max-w-[200px]">{{ $project->board->name ?? $project->project_name . ' Board' }}</h5>
                    </div>
                    <p class="text-slate-500 dark:text-zink-200 truncate mb-2">
                        Project: {{ $project->project_name }}
                    </p>
                    <p class="text-slate-400 dark:text-zink-300 text-sm mb-3">
                        Created: {{ $project->created_at->format('d M Y') }}
                    </p>
                    <div class="flex justify-end pt-2">
                        <a href="{{ route('task-view-data', ['guid' => $project->board->guid ?? '']) }}"
                        class="flex items-center justify-center gap-2 text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                            <i data-lucide="list-todo" class="size-4"></i> Detail Task
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @push('page-js')
    <script src="{{ asset('assets/js/contents/index.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Search functionality
            document.querySelector('#customSearch').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const boards = document.querySelectorAll('#board-list .card');

                boards.forEach(board => {
                    const title = board.querySelector('h5').textContent.toLowerCase();
                    const project = board.querySelector('p').textContent.toLowerCase();

                    if (title.includes(searchTerm) || project.includes(searchTerm)) {
                        board.style.display = '';
                    } else {
                        board.style.display = 'none';
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>