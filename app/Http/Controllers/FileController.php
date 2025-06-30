<?php

namespace App\Http\Controllers;


use App\Http\Requests\UploadFile\UploadImageRequest;
use App\Http\Requests\UploadFile\UploadPdfRequest;
use App\Models\File;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile; 
use Illuminate\Support\Str;      
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; 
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
}
