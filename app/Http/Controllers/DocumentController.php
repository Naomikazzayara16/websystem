<?php

namespace App\Http\Controllers;

use App\Http\Requests\Document\MoveItemRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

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

        $data = [
            'folders' => $this->mapFolders($folders),
            'files' => $this->mapFiles($files),
            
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

        $data = [
            'folders' => $this->mapFolders($folders),
            'files' => $this->mapFiles($files),
            'current_folder' => $current_folder ? [
                'id' => $current_folder->id,
                'name' => $current_folder->name,
            ] : null,
        ];

        return view('dashboard.document.index', ['initialData' => $data, 'breadcrumbs' => $current_folder ? $current_folder->breadcrumbs : [], 'users' => $users]);
    }



    public function getDataTable(SearchRequest $request, ?string $folder_guid = null): JsonResponse
    {
    
        $parentFolderId = null;
        if ($folder_guid) {
            $parentFolder = Folder::where('id', $folder_guid)->first();
            $parentFolderId = $parentFolder ? $parentFolder->id : null;
        }

        $searchTerm = $request->input('search');
        $typeFilter = $request->input('type');
        $ownerFilter = $request->input('created_by');

        $foldersQuery = Folder::with('creator:guid,name')
            ->where('parent_id', $parentFolderId)
            ->orderBy('name', 'asc');

        // Get the base query for files
        $filesQuery = File::with('creator:guid,name');
        

        //Handling Owner Filter
        if ($ownerFilter) {
            $foldersQuery->whereHas('creator', function ($query) use ($ownerFilter) {
                $query->where('guid', $ownerFilter);
            });

            $filesQuery->whereHas('creator', function ($query) use ($ownerFilter) {
                $query->where('guid', $ownerFilter);
            });
        }
        
         if ($folder_guid) {
            // $filesQuery->where('references_guid', $folder_guid);
            $foldersQuery->where('parent_id', $folder_guid);
            $filesQuery->whereHas('folders', function($query) use ($folder_guid){
                $query->where('folders.id', $folder_guid);
            });

        } else {
            // $filesQuery->whereNull('references_guid');
            $foldersQuery->whereNull('parent_id');
            $filesQuery->whereDoesntHave('folders');
        }

        if ($searchTerm) {
            $foldersQuery->where('name', 'like', '%' . $searchTerm . '%');
            $filesQuery->where('source_name', 'like', '%' . $searchTerm . '%'); 
        }

        //Handling Type Filtering
        if ($typeFilter === 'file') {
            $foldersQuery->whereRaw('1 = 0');
        }

        // If the type is 'folder', force the files query to return nothing.
        if ($typeFilter === 'folder') {
            $filesQuery->whereRaw('1 = 0');
        }
        
        $folders = $foldersQuery->get();
        $files = $filesQuery->get();
        
        $items = $folders->toBase()->merge($files);

        $items->map(function ($item) {
            $isFolder = $item instanceof Folder;
            $item->type = $item instanceof Folder ? 'folder' : 'file';
            $item->guid = $isFolder ? $item->id : $item->guid;
            $item->owner = $item->creator ? $item->creator->name : 'Unknown';
            
            $item->display_name = $item->type === 'file' ? $item->source_name : $item->name;
            return $item;
        });

        return DataTables::of($items)->make(true);
    }

    /**
     * Get the appropriate Lucide icon name for a file extension.
     */
    private function getIconForFile(string $extension): string
    {
        $ext = strtolower($extension);
        $iconMap = [
            'png' => 'image', 'jpg' => 'image', 'jpeg' => 'image', 'gif' => 'image', 'svg' => 'image',
            'pdf' => 'file-text', 'doc' => 'file-text', 'docx' => 'file-text',
            'xls' => 'sheet', 'xlsx' => 'sheet', 'csv' => 'sheet',
            'zip' => 'file-archive', 'rar' => 'file-archive',
            'default' => 'file'
        ];
        return $iconMap[$ext] ?? $iconMap['default'];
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
            ];
        });
    }

    /**
     * Moves a file or a folder to a new destination.
     *
     * @param \App\Http\Requests\Document\MoveItemRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function move(MoveItemRequest $request): RedirectResponse
    {
        // Use a standard request and validate inside the method
        $validated = $request->validated();

        $destinationId = $validated['destination_folder_id'];

        // --- Logic for moving a FOLDER ---
        if ($validated['item_type'] === 'folder') {
            $folderToMove = Folder::findOrFail($validated['item_id']);

            // Validation: Prevent moving a folder into itself
            if ($folderToMove->id === $destinationId) {
                return redirect()->back()->with(['error', 'Cannot Move Folder inside itself']);
            }

            // Validation: Prevent moving a folder into its own descendant
            if ($destinationId) {
                $destination = Folder::find($destinationId);
                if ($destination && $destination->isDescendantOf($folderToMove)) {
                    return response()->json(['message' => 'Cannot move a folder into one of its own subfolders.'], 422);
                }
            }

            // Perform the move
            $folderToMove->parent_id = $destinationId;
            $folderToMove->save();

        // --- Logic for moving a FILE ---
        } else if ($validated['item_type'] === 'file') {
            $fileToMove = File::findOrFail($validated['item_id']);

            // Detach from all previous parent folders
            $fileToMove->folders()->detach();

            // Attach to the new destination folder, if one is provided
            if ($destinationId) {
                Folder::findOrFail($destinationId)->files()->attach($fileToMove->guid);
            }
        }

        return redirect()->back()->with(['success', 'Successfully Move The Items']);
    }
}
