<?php

namespace App\Http\Controllers;

use App\Http\Requests\Document\MoveDocumentRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class DocumentController extends Controller
{
    /**
     * View the document page.
     */
    public function index()
    {
        $folders = Folder::whereNull('parent_id')->get();
        $files = File::whereDoesntHave('folders')->get();
        $users = User::select('guid', 'name')->orderBy('name')->get();

        $pinnedFolders = Folder::where('is_pinned', true)->get();

        $data = [
            'folders' => $this->mapFolders($folders),
            'files' => $this->mapFiles($files),
            'pinned_folders' => $this->mapFolders($pinnedFolders),
            'current_folder' => null,
        ];

        return view('dashboard.document.index', ['initialData' => $data, 'breadcrumbs' => [], 'users' => $users]);
    }

    /**
     * View a specific folder.
     */
    public function viewFolder(?string $folder_guid = null)
    {
        $current_folder = $folder_guid ? Folder::find($folder_guid) : null;
        $folders = $current_folder ? $current_folder->sub_folders : Folder::whereNull('parent_id')->get();
        $files = $current_folder ? $current_folder->files : File::whereDoesntHave('folders')->get();
        $users = User::select('guid', 'name')->orderBy('name')->get();

        $pinnedFolders = Folder::where('is_pinned', true)->get();
        
        $data = [
            'folders' => $this->mapFolders($folders),
            'files' => $this->mapFiles($files),
            'pinned_folders' => $this->mapFolders($pinnedFolders),
            'current_folder' => $current_folder ? [
                'id' => $current_folder->id,
                'name' => $current_folder->name,
            ] : null,
        ];

        return view('dashboard.document.index', ['initialData' => $data, 'breadcrumbs' => $current_folder ? $current_folder->breadcrumbs : [], 'users' => $users]);
    }


    public function getDataTable(SearchRequest $request, ?string $folder_guid = null): JsonResponse
    {
        $searchTerm = $request->input('search');
        $typeFilter = $request->input('type');
        $ownerFilter = $request->input('created_by');

        // Handle get all the owner (created_by) of each items
        $foldersQuery = Folder::query()->with('creator:guid,name');
        $filesQuery = File::query()->with('creator:guid,name');

        // Remove any files that is not a document
        $filesQuery->where('type', 'document');
        
        // Apply Filter
        if ($ownerFilter) {
            $foldersQuery->whereHas('creator', function ($query) use ($ownerFilter) {
                $query->where('guid', $ownerFilter);
            });

            $filesQuery->whereHas('creator', function ($query) use ($ownerFilter) {
                $query->where('guid', $ownerFilter);
            });
        }
        
        // Apply Global Search OR Folder Scope Logic
        if ($searchTerm) {
            // If a search term exists, apply it globally
            $searchTermLower = strtolower($searchTerm);
           if ($folder_guid) {
                // Get the current folder and all its descendants for the search scope
                $folder = Folder::findOrFail($folder_guid);
                // Use the new model function to get all descendants
                $descendantFolders = $folder->getAllDescendantFolders();
                $folderScopeIds = $descendantFolders->pluck('id')->toArray();
                $folderScopeIds[] = $folder_guid;

                // Apply search within the nested scope
                $foldersQuery->whereIn('id', $folderScopeIds)
                            ->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTermLower . '%']);
                
                $filesQuery->whereHas('folders', function ($q) use ($folderScopeIds) {
                                $q->whereIn('folders.id', $folderScopeIds);
                            })
                        ->whereRaw('LOWER(source_name) LIKE ?', ['%' . $searchTermLower . '%'])->where('type','document');
            } else {
                // Search only top-level items when at the root
                $foldersQuery->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTermLower . '%']);
                $filesQuery->whereRaw('LOWER(source_name) LIKE ?', ['%' . $searchTermLower . '%']);
            }
        } else {
            // If NO search term exists, apply folder scoping here
            $parentFolderId = $folder_guid ? Folder::where('id', $folder_guid)->value('id') : null;

            $foldersQuery->where('parent_id', $parentFolderId);

            if ($parentFolderId) {
                $filesQuery->whereHas('folders', fn($q) => $q->where('folders.id', $parentFolderId));
            } else {
                $filesQuery->whereDoesntHave('folders');
            }
        }

        // Apply Type Filter at the end
        if ($typeFilter === 'file') {
            $foldersQuery->whereRaw('1 = 0');
        }
        if ($typeFilter === 'folder') {
            $filesQuery->whereRaw('1 = 0');
        }

        
        $folders = $foldersQuery->orderBy('name', 'asc')->get();
        $files = $filesQuery->get();
        
        $items = $folders->toBase()->merge($files);

        $items->map(function ($item) {
            $isFolder = $item instanceof Folder;
            $item->type = $isFolder ? 'folder' : 'file';
            $item->guid = $isFolder ? $item->id : $item->guid;
            $item->owner = $item->creator ? $item->creator->name : 'Unknown';
            $item->display_name = $item->type === 'file' ? $item->source_name : $item->name;
            return $item;
        });

        return DataTables::of($items)->make(true);
    }

      /**
     * Moves a file or a folder to a new destination.
     *
     * @param \App\Http\Requests\Document\MoveDocumentRequest $request
     * @return \Illuminate\Http\RedirectResponse
    */
    public function move(MoveDocumentRequest $request): RedirectResponse
    {
        // Use a standard request and validate inside the method
        $validated = $request->validated();

        $destinationId = $validated['destination_folder_id'];

        // Move Folder
        if ($validated['item_type'] === 'folder') {
            $folderToMove = Folder::findOrFail($validated['item_id']);

            if(!$folderToMove){
                return redirect()->back()->with(['error', 'Foldeer not found']);
            }

            // Validation: Prevent moving a folder into itself
            if ($folderToMove->id === $destinationId) {
                return redirect()->back()->with(['error', 'Cannot Move Folder inside itself']);
            }

            if ($destinationId) {
                $destination = Folder::find($destinationId);
                if ($destination && $destination->isDescendantOf($folderToMove)) {
                    return redirect()->back()->with(['error' => 'Cannot move a folder into one of its own subfolders.'], 422);
                }
            }

            // Perform the move
            $folderToMove->parent_id = $destinationId;
            $folderToMove->save();

        
        } else if ($validated['item_type'] === 'file') {
            $fileToMove = File::findOrFail($validated['item_id']);

            if(!$fileToMove){
                return redirect()->back()->with(['error' => 'File Cannot be found']);
            }

            // Detach from all previous parent folders
            $fileToMove->folders()->detach();

            // Attach to the new destination folder, if one is provided
            if ($destinationId) {
                Folder::findOrFail($destinationId)->files()->attach($fileToMove->guid);
            }
        }

        return redirect()->back()->with(['success', 'Successfully Move The Items']);
    }

    /**
     * Format bytes into a human-readable string.
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        if ($bytes === 0) {
            return '0 Bytes';
        }
        $base = log($bytes, 1024);
        $suffixes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }

    /**
     * Map folder models to array.
     */
    private function mapFolders($folders)
    {
        return $folders->map(function ($folder) {
            return [
                'id' => $folder->id,
                'name' => $folder->name,
                'icon' => $folder->icon,
                'updated_at' => $folder->updated_at,
                'created_at' => $folder->created_at,
                'is_pinned' => $folder->is_pinned
            ];
        });
    }

    /**
     * Map file models to array.
     */
    private function mapFiles($files)
    {
        return $files->map(function ($file) {
            return [
                'id' => $file->id,
                'source_name' => $file->source_name,
                'extension' => $file->extension,
                'size' => $file->size,
                'url' => $file->url,
                'updated_at' => $file->updated_at,
                'created_at' => $file->created_at,
            ];
        });
    }

}
