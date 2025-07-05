<?php

namespace App\Http\Controllers;

use App\Http\Requests\Document\FolderUpdateIconRequest;
use App\Http\Requests\Document\FolderUpdateRequest;
use App\Models\Folder;
use App\Models\File;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Document\StoreFolderRequest;
use App\Http\Requests\Document\MoveItemRequest;
use App\Http\Requests\Document\AttachFileRequest;
use Illuminate\Support\Facades\Log;


class FolderController extends Controller
{
     /**
     * Store a newly created folder in storage.
     *
     * @param StoreFolderRequest $request The validated form request.
     * @return JsonResponse
     */
    public function create(StoreFolderRequest $request): JsonResponse
    {
        try {
            $folder = Folder::create($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Folder created successfully.',
                'folder' => $folder,
            ], 201); // 201 Created

        } catch (\Exception $e) {
            // Log the actual error for debugging purposes.
            Log::error('Folder creation failed: ' . $e->getMessage());

            // RESPONSE FOR SERVER ERROR
            return response()->json([
                'success' => false,
                'message' => 'An error occurred on the server.'
            ], 500); // 500 Internal Server Error
        }
    }
    /**
     * Update the specified folder's name in storage.
     *
     * @param FolderUpdateRequest $request
     * @param string $folder_guid
     * @return JsonResponse
     */
    public function update(FolderUpdateRequest $request, string $folder_guid): JsonResponse
    {
        $folder = Folder::findOrFail($folder_guid);

        $validated = $request->validated();

        $folder->update($validated);

        return response()->json([
            'success' => 'Folder renamed successfully.',
            'folder' => $folder,
        ]);
    }

    public function updateIcon(FolderUpdateIconRequest $request, string $folder_guid){
        $folder = Folder::findOrFail($folder_guid);

        $validated = $request->validated();

        $folder->update($validated);

        return response()->json([
            'success' => 'Folder renamed successfully.',
            'folder' => $folder,
        ]);
    }

    /**
     * Remove the specified folder from storage.
     *
     * @param string $folder_guid
     * @return JsonResponse
     */
    public function destroy(string $folder_guid): JsonResponse
    {
        $folder = Folder::findOrFail($folder_guid);
        $folder->delete();

        return response()->json(['success' => 'Folder deleted successfully.']);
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


    public function move(MoveItemRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $destinationId = $validated['destination_folder_id'];

        if ($validated['item_type'] === 'folder') {
            $folderToMove = Folder::findOrFail($validated['item_id']);

            // Prevent moving a folder into itself
            if ($folderToMove->getKey() === $destinationId) {
                return response()->json(['message' => 'Cannot move a folder into itself.'], 422);
            }

            $folderToMove->parent_id = $destinationId;
            $folderToMove->save();

        } else if ($validated['item_type'] === 'file') {
            $fileToMove = File::findOrFail($validated['item_id']);
            
            // To move a file, we detach it from all folders and then attach it to the new one.
            $fileToMove->folders()->detach();

            // If the destination is not the root, attach it to the new folder.
            if ($destinationId) {
                $destinationFolder = Folder::findOrFail($destinationId);
                $destinationFolder->files()->attach($fileToMove->getKey());
            }
        }

        return response()->json(['success' => 'Item moved successfully.']);
    }
}
