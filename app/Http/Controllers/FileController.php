<?php

namespace App\Http\Controllers;


use App\Http\Requests\UploadFile\UploadImageRequest;
use App\Http\Requests\UploadFile\UploadPdfRequest;
use App\Models\File;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile; 
use Illuminate\Support\Str;      
use Illuminate\Support\Facades\Storage;

use App\Http\Requests\Document\UpdateFileRequest;
class FileController extends Controller
{
    /**
     * Handles the upload and local storage of an image file.
     *
     * @param \App\Http\Requests\UploadFile\UploadImageRequest $request The validated request for an image upload.
     * @return JsonResponse
     */
    public function uploadImage(UploadImageRequest $request): JsonResponse
    {
        $file = $request->file('file');
        $type = 'image';
        $guid = $request->input('guid');
        $path = 'files/' . $type;

        // Use the private method to generate a unique filename
        $savedName = $this->generateRandomFilename($file);

        $file->storeAs($path, $savedName, 'public');
        $url = asset('storage/' . $path . '/' . $savedName);

        $createdFile = File::create([
            'type'            => $type,
            'source_name'     => $file->getClientOriginalName(),
            'save_name'       => $savedName,
            'path'            => $path,
            'size'            => $file->getSize(),
            'extension'       => $file->getClientOriginalExtension(),
            'references_guid' => $guid,
            'url'             => $url
        ]);

        return response()->json(['success' => 'File uploaded successfully.', 'url' => $url, 'file_id' => $createdFile->getKey()]);
    }

    /**
     * Handles the upload and storage of a PDF file.
     *
     * @param \App\Http\Requests\UploadFile\UploadPdfRequest $request
     * @return JsonResponse
     */
    public function uploadPdf(UploadPdfRequest $request): JsonResponse
    {
        $file = $request->file('file');
        $type = 'pdf';
        $guid = $request->input('guid');
        $path = 'files/' . $type;

        // Use the private method here as well
        $savedName = $this->generateRandomFilename($file);

        $file->storeAs($path, $savedName, 'public');
        $url = asset('storage/' . $path . '/' . $savedName);

        File::create([
            'type'            => $type,
            'source_name'     => $file->getClientOriginalName(),
            'save_name'       => $savedName,
            'path'            => $path,
            'size'            => $file->getSize(),
            'extension'       => $file->getClientOriginalExtension(),
            'references_guid' => $guid,
            'url'             => $url
        ]);

        return response()->json(['success' => 'File uploaded successfully.', 'url' => $url]);
    }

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
    public function update(UpdateFileRequest $request, File $file): JsonResponse
    {
        // 2. The validation has already passed automatically.
        //    We can get the validated data directly.
        $validated = $request->validated();

        // 3. Update the file's source_name with the validated name.
        $file->update([
            'source_name' => $validated['name']
        ]);

        return response()->json(['success' => 'File renamed successfully.']);
    }

    /**
     * Remove a file from storage and the database.
     */
    public function destroy(File $file): JsonResponse
    {
        $fullPath = $file->path . '/' . $file->encrypted_name;
        if (Storage::disk('local')->exists($fullPath)) {
            Storage::disk('local')->delete($fullPath);
        }
        $file->folders()->detach();

        $file->delete();

        return response()->json(['success' => 'File removed successfully.']);
    }

    /**
     * Force a download prompt for a file.
     */
    public function download(File $file)
    {
        $fullPath = $file->path . '/' . $file->encrypted_name;

        if (!Storage::disk('local')->exists($fullPath)) {
            abort(404, 'File not found on disk.');
        }

        // Use Storage::download() to force a download prompt.
        // The third argument is the filename the user will see.
        return Storage::disk('local')->download($fullPath, $file->source_name);
    }
}
