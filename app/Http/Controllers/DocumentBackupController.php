<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\JsonResponse;

use Yajra\DataTables\Facades\DataTables;

class DocumentBackupController extends Controller
{
    /**
     * View the document page.
     */
    public function index()
    {
        $folders = Folder::whereNull('parent_id')->get();
        $files = File::whereDoesntHave('folders')->get();

        $data = [
            'folders' => $this->mapFolders($folders),
            'files' => $this->mapFiles($files),
            'breadcrumbs' => [],
            'current_folder' => null,
        ];

        return view('dashboard.document.index', ['initialData' => $data]);
    }

    /**
     * View a specific folder.
     */
    public function viewFolder(?string $folder_guid = null)
    {
        $current_folder = $folder_guid ? Folder::find($folder_guid) : null;
        $folders = $current_folder ? $current_folder->sub_folders : Folder::whereNull('parent_id')->get();
        $files = $current_folder ? $current_folder->files : File::whereDoesntHave('folders')->get();

        $data = [
            'folders' => $this->mapFolders($folders),
            'files' => $this->mapFiles($files),
            'breadcrumbs' => $current_folder ? $current_folder->breadcrumbs : [],
            'current_folder' => $current_folder ? [
                'id' => $current_folder->id,
                'name' => $current_folder->name,
            ] : null,
        ];

        return view('dashboard.document.index', ['initialData' => $data]);
    }

    /**
     * Get the contents of a folder as JSON for the frontend.
     */
    public function getDataTable(?string $folder_guid = null): JsonResponse
    {
        $currentFolder = null;
        if ($folder_guid) {
            $currentFolder = Folder::findOrFail($folder_guid);
            $folders = $currentFolder->sub_folders()->orderBy('name')->get();
            $files = $currentFolder->files()->orderBy('source_name')->get();
        } else {
            $folders = Folder::whereNull('parent_id')->orderBy('name')->get();
            $files = File::whereDoesntHave('folders')->orderBy('source_name')->get();
        }

        return response()->json([
            'current_folder' => $currentFolder,
            'folders' => $this->mapFolders($folders),
            'files' => $this->mapFiles($files),
        ]);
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
}
