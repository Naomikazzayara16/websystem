<?php

namespace App\Http\Controllers;

use App\Http\Requests\Document\EditFolderRequest;
use App\Http\Requests\Document\PinFolderRequest;
use App\Models\Folder;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Document\StoreFolderRequest;
use App\Http\Requests\Document\AttachFileRequest;
use Illuminate\Support\Facades\Auth;


class FolderController extends Controller
{

    /**
     * Store a newly created folder in storage and redirect back.
     *
     * @param StoreFolderRequest $request The validated form request.
     * @return RedirectResponse
     */
    public function create(StoreFolderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = Auth::id();
        // The folder creation logic remains the same
        $folder = Folder::create($validated);

        // Redirect back to the previous page
        return redirect()->back()->with([
            'success' => 'created data successfully',
            'folder'  => $folder
        ]);
    }
    
    /**
     * Update the specified folder's name in storage.
     *
     * @param EditFolderRequest $request
     * @param string $folder_guid
     * @return RedirectResponse
     */
    public function update(EditFolderRequest $request, string $folder_guid): RedirectResponse
    {
        $folder = Folder::findOrFail($folder_guid);

        $validated = $request->validated();

        $folder->update($validated);

        return redirect()->back()->with(key: [
            'success' => 'updated data successfully',
            'folder'  => $folder
        ]);
    }


    /**
     * Remove the specified folder from storage.
     *
     * @param string $folder_guid
    * @return RedirectResponse
     */
    public function destroy(string $folder_guid): RedirectResponse
    {
        $folder = Folder::findOrFail($folder_guid);
        $folder->delete();

        return redirect()->back()->with(['success' => 'deleted data successfully']);
    }


    /**
     * Attach a file to a folder (add a file to a folder).
     *
     * @param AttachFileRequest $request
     * @param string $folder_guid
     * @return JsonResponse
     */
    public function attachFile(AttachFileRequest $request, string $folder_guid): JsonResponse
    {
        $folder = Folder::findOrFail($folder_guid);

        $validated = $request->validated();

        $folder->files()->attach($validated['file_id'], [], false);

        return response()->json(['success' => 'File added to folder.']);
    }

    /**
     * Detach a file from a folder (remove a file from a folder).
     *
     * @param string $folder_guid
     * @param string $file_guid
     * @return JsonResponse
     */
    public function detachFile(string $folder_guid, string $file_guid): JsonResponse
    {
        $folder = Folder::findOrFail($folder_guid);
        $folder->files()->detach($file_guid);

        return response()->json(['success' => 'File removed from folder.']);
    }


      /**
     * Retrieves a folder's direct subfolders and breadcrumbs for the move modal.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFolderTree(?string $folder_guid = null): JsonResponse
    {

        // Fetch the direct subfolders for the given folderId (or root if null)
        $folders = Folder::where('parent_id', $folder_guid)
                        ->select('id', 'name', 'icon')
                        ->withCount('sub_folders')
                         ->orderBy('name', 'asc')
                         ->get();

        // Generate breadcrumbs for the current view
        $breadcrumbs = [];
        if ($folder_guid) {
            $currentFolder = Folder::find($folder_guid);
            if ($currentFolder) {
                $breadcrumbs = $currentFolder->breadcrumbs;
            }
        }

        return response()->json([
            'folders'     => $folders,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }    



    public function pin(string $folder_guid)
    {   
        
        
        $folder = Folder::find($folder_guid);

        if (!$folder) {
            return response()->json(['error' => 'Folder not found.'], 404);
        }

        $folder->is_pinned = !$folder->is_pinned;
        $folder->save();

        return redirect()->back()->with(['success' => 'Folder pinned successfully.']);
    }
}
