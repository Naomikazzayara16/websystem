<?php

namespace App\Http\Controllers;


use App\Http\Requests\Document\UploadFileRequest;
use App\Http\Requests\UploadFile\UploadImageRequest;
use App\Http\Requests\UploadFile\UploadPdfRequest;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;      
use Illuminate\Support\Facades\Storage;

use App\Http\Requests\Document\UpdateFileRequest;
class FileController extends Controller
{
    

    /**
     * Generates a unique filename using a UUID.
     *
     * @param UploadedFile $file
     * @return string
     */
    private function generateRandomFilename(UploadedFile $file): string
    {
        $uuid = Str::uuid();
        $extension = $file->getClientOriginalExtension();
        return $uuid . '.' . $extension;
    }

    /**
     * Update a file's details (e.g., rename it).
     *
     * @param \App\Http\Requests\Document\UpdateFileRequest $request The validated request.
     * @param \App\Models\File $file The file model instance from route model binding.
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateFileRequest $request, string $guid): RedirectResponse
    {
        
        $validated = $request->validated();

        $file = File::findOrFail($guid);

        
        $file->update([
            'source_name' => $validated['name']
        ]);


        return redirect()->back()->with(['success' => 'File renamed successfully.']);
    }

    /**
     * Remove a file from storage and the database.
     */
    public function destroy(string $guid): JsonResponse
    {   
        $file = File::findOrFail($guid);
        
        $fullPath = $file->path . $file->save_name;
        
        if (Storage::disk('public')->exists($fullPath)) {
            Storage::disk('public')->delete($fullPath);
    }
        $file->folders()->detach();

        $file->delete();

        return response()->json(['success' => 'File removed successfully.']);
    }

    /**
     * Force a download prompt for a file.
     */
    public function download(string $guid)
    {
        $file = $file = File::findOrFail($guid);
        $fullPath = $file->path . $file->save_name;
        
        if (!Storage::disk('public')->exists($fullPath)) {
            abort(404, 'File not found on disk.');
        }

        return Storage::disk('public')->download($fullPath, $file->source_name);
    }

    /**
     * Handles the upload of any allowed file type by determining its type.
     *
     * @param \App\Http\Requests\Document\UploadFileRequest  $request The incoming request with the file.
     * @return RedirectResponse
     */
    public function uploadFile(UploadFileRequest $request): RedirectResponse
    {
        
        $request->validated();

        $file = $request->file('file');
        $guid = $request->input('guid');
        $mimeType = $file->getMimeType();

        $request->merge([
            'created_by' => $request->input('created_by', auth()->id()),
            'created_at' => now(),
        ]);
        

        // Excel Handling
        $excelMimes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
        $excelExtensions = ['xls', 'xlsx'];
        $extension = strtolower($file->getClientOriginalExtension());

        $response = null;
        
        if (Str::startsWith($mimeType, 'image/')) {
        
            $response = $this->saveFile($file, 'drive-image', 'files/drive/media/', $guid);

        } elseif ($mimeType === 'application/pdf') {
            $response = $this->saveFile($file, 'drive-pdf', 'files/drive/document', $guid);
        
        } 
        elseif (Str::startsWith($mimeType, 'video/')){
            $response = $this->saveFile($file, 'drive-video', 'files/drive/media/', $guid);
        }

        elseif(in_array($mimeType, $excelMimes) || in_array($extension, $excelExtensions)) {
            $response = $this->saveFile($file, 'drive-excel', 'files/drive/document/', $guid);
        }
        
        return redirect()->back()->with([
            'success' => $response ? 'File uploaded successfully.' : 'Unsupported file type.',
            'url' => $response ? $response->getData()->url : null,
        ]);
    }


    /**
     * Reusable private method to store a file and create its database record.
     *
     * @param UploadedFile $file
     * @param string $type
     * @param string $path
     * @param string|null $parentFolderGuid
     * @return JsonResponse
     */
    private function saveFile(UploadedFile $file, string $type, string $path, ?string $parentFolderGuid): JsonResponse
    {
        $savedName = $this->generateRandomFilename($file);
        $file->storeAs($path, $savedName, 'public');
        $url = asset('storage/' . $path . $savedName);

        $createdFile = File::create([
            'type'        => $type,
            'source_name' => $file->getClientOriginalName(),
            'save_name'   => $savedName,
            'path'        => $path,
            'size'        => $file->getSize(),
            'extension'   => $file->getClientOriginalExtension(),
            'url'         => $url,
            'created_by'  => Auth::id(),
        ]);

        if ($parentFolderGuid) {
            $parentFolder = Folder::find($parentFolderGuid);
            if ($parentFolder) {
                
                $parentFolder->files()->attach($createdFile->guid);
            }
        }

        return response()->json(['success' => 'File uploaded successfully.', 'url' => $url]);
    }
}
