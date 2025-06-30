<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentController extends Controller
{

    /**
     * View the doucment page
     * @return \Illuminate\Contracts\View\View
     */
     public function index(Request $request, ?string $folder_guid = null)
    {
        $data = [];
        $current_folder = $folder_guid ? Folder::find($folder_guid) : null;

        // Shape the folder data to only include what the frontend needs
        $folderModels = $current_folder ? $current_folder->sub_folders : Folder::whereNull('parent_id')->get();
        $data['folders'] = $folderModels->map(function ($folder) {
            return [
                'id' => $folder->id,
                'name' => $folder->name,
                'icon' => $folder->icon,
                'updated_at' => $folder->updated_at,
            ];
        });

        // Shape the file data
        $fileModels = $current_folder ? $current_folder->files : File::whereDoesntHave('folders')->get();
        $data['files'] = $fileModels->map(function ($file) {
            return [
                'id' => $file->id,
                'source_name' => $file->source_name,
                'extension' => $file->extension,
                'size' => $file->size,
                'url' => $file->url,
                'updated_at' => $file->updated_at,
            ];
        });

        
        $data['breadcrumbs'] = $current_folder ? $current_folder->breadcrumbs : [];

        $data['current_folder'] = $current_folder ? [
            'id' => $current_folder->id,
            'name' => $current_folder->name,
        ] : null;


        // For debugging: print the $data array in a readable format
        // echo '<pre>' . print_r($data, true) . '</pre>';
        return view('document.index', ['initialData' => $data]);
    }

    /**
     * Get the contents of a folder as JSON for the frontend.
     * If no folder GUID is provided, it returns the root-level content.
     *
     * @param string|null $folder_guid The ID of the folder to view.
     * @return JsonResponse
     */
    public function getDataTable(string $folder_guid = null): JsonResponse
    {
        // echo "TEST";
        $currentFolder = null;
        $folders = collect();
        $files = collect();

        if ($folder_guid) {
            // A specific folder is requested
            $currentFolder = Folder::findOrFail($folder_guid);
            $folders = $currentFolder->sub_folders()->orderBy('name')->get();
            $files = $currentFolder->files()->orderBy('source_name')->get();

        } else {
            // Root directory
            $folders = Folder::whereNull('parent_id')->orderBy('name')->get();
            $files = File::whereDoesntHave('folders')->orderBy('source_name')->get();
        }

        // Return all the data as a single JSON object for the frontend to render.
        $res =  response()->json([
            'current_folder' => $currentFolder,
            'folders' => $folders,
            'files' => $files,
        ]);

        // echo $res;
        // echo "TEST";

        return $res;
    }

    private function getDataFolder(){

    }
}
