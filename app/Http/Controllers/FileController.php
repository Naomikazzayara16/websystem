<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadFile\UploadImageRequest;
use App\Models\File;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function uploadImage(UploadImageRequest $request)
    {
        dd($request);
        $path = 'files/' .$request->input('type');
        $file = $request->file('file');
        $source_name = $file->getClientOriginalName();
        $save_name = $request->input('type') . '-' . $request->input('guid') . $file->getClientOriginalExtension();
        $url = asset('storage/' . $path . '/' . $save_name);

        File::create([
            'type' => $request->input('type'),
            'source_name' => $source_name,
            'save_name' => $save_name,
            'path' => $path,
            'size' => $file->getSize(),
            'extension' => $file->getClientOriginalExtension(),
            'references_guid' => $request->input('guid'),
            'url' => $url
            
        ]);

        $file->storeAs($path, $save_name, 'public');

        return response()->json([
            'success' => 'File uploaded successfully',
            'url' => $url,
        ]);
    }
}
