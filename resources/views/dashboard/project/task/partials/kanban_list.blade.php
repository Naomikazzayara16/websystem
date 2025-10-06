   @if($tasks->count() > 0)
    @foreach ($tasks as $item)
    <div data-id="board-{{ $board->guid }}-{{ $loop->iteration }}" data-guid="{{ $item->guid }}" class="kanban-card cursor-pointer card border border-slate-200 w-full overflow-y-auto rounded rounded-lg shadow shadow-sm p-4 w-full">
        <div class="flex justify-between">
            <div class="flex justify-start w-full">
                <p class="text-md">{{ $item->task }}</p>
            </div>
            <div class="flex justify-end">
                <div class="relative dropdown">
                    <button class="flex items-center justify-center size-[30px] dropdown-toggle-action p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20" data-bs-toggle="dropdown" aria-expanded="false">
                        <i data-lucide="more-horizontal" class="size-3"></i>
                    </button>
                    <ul class="absolute z-50 hidden py-2 mt-1 list-none bg-white rounded-md shadow-md dropdown-menu-action min-w-[10rem] dark:bg-zink-600 right-0">
                        <li>
                            <a href="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=kanban&edit={{ $item->guid }}" data-guid="{{ $item->guid }}" class="edit-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                <i data-lucide="edit" class="inline-block size-3 mr-1"></i> Edit
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('task-view-data', ['board_guid' => $board->guid]) }}?view=kanban&delete={{ $item->guid }}" data-guid="{{ $item->guid }}" class="delete-data block px-4 py-1.5 text-base text-slate-600 hover:bg-slate-100 dark:text-zink-100 dark:hover:bg-zink-500">
                                <i data-lucide="trash2" class="inline-block size-3 mr-1"></i> Delete
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="text-xs mt-2">
            <p class="text-slate-400 text-sm">Request By<span class="ml-3 mr-1">:</span> {{ $item->requester }}</p>
            @php
            $dueDate = \Carbon\Carbon::parse($item->due_date);
            $startDate = \Carbon\Carbon::parse($item->start_date);
            $diffInDays = now()->startOfDay()->diffInDays($dueDate, false); // false = biar minus kalau sudah lewat
            @endphp
            <p class="text-slate-400 text-sm">
                Due Date <span class="ml-6 mr-1">:</span> {{ $dueDate->format('d M Y') }}
            </p>
        </div>
        <div class="flex space-x-2 mt-2">
            <!-- LEVEL -->
            <div class="badge" data-icon="{{ $item->priority->icon }}" data-value1="{{ $item->priority->value1 }}" data-value2="{{ $item->priority->value2 }}" data-value3="{{ $item->priority->value3 }}"></div>

            <!-- STATUS -->
            <div class="badge" data-icon="{{ $item->status->icon }}" data-value1="{{ $item->status->value1 }}" data-value2="{{ $item->status->value2 }}" data-value3="{{ $item->status->value3 }}"></div>

            <!-- REMINDER DEADLINE -->
            @if($diffInDays <= 7 && $item->percentage_progress < 100)
                <div class="badge" data-icon="clock" data-value1="{{ $diffInDays > 0 ? $diffInDays . ' days left' : ($diffInDays == 0 ? 'today' : abs($diffInDays) . ' days ago') }}" data-value2="{{ $diffInDays >= 3 ? 'rgb(36 151 130 / 1)' : 'rgb(239 68 68 / 1)' }}" data-value3="{{ $diffInDays >= 3 ? 'rgb(210 244 238 / 1)' : 'rgb(254 226 226 / var(--tw-bg-opacity))'}}">
                </div>
            @endif
        </div>
        <div class="mt-2">
            <!-- PROGRESS BAR -->
            <p class="text-slate-400 text-right">{{ $item->percentage_progress }}%</p>
            <div class="w-full bg-slate-200 rounded-full h-2.5 mb-4 dark:bg-zink-600">
                <div class="{{ $item->percentage_progress <= 25 ? 'bg-red-500' :  ($item->percentage_progress <= 50 ? 'bg-orange-500' : ($item->percentage_progress <= 75 ? 'bg-yellow-500' : ($item->percentage_progress < 100 ? 'bg-custom-500' : 'bg-green-500'))) }} h-2.5 rounded-full animate-progress" style="width: {{ $item->percentage_progress }}%"></div>
            </div>
        </div>
    </div>
@endforeach
<div class="hidden kanban-empty flex items-center justify-center text-slate-500 dark:text-slate-400">
    <div class="flex flex-col justify-center items-center p-4">
        <i data-lucide="clipboard-check" class="size-12 text-slate-300 mb-2"></i>
        <p class="text-md text-slate-400 font-medium">No Task Available</p>
    </div>
</div>
@else
<div class="kanban-empty-default flex items-center justify-center text-slate-500 dark:text-slate-400">
    <div class="flex flex-col justify-center items-center p-4">
        <i data-lucide="clipboard-check" class="size-12 text-slate-300 mb-2"></i>
        <p class="text-md text-slate-400 font-medium">No Task Available</p>
    </div>
</div>
@endif