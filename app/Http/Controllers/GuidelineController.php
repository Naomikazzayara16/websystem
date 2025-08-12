<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportProduct\EditGuidelineRequest;
use App\Http\Requests\ReportProduct\InsertGuidelineRequest;
use App\Models\Guideline;
use App\Models\ReportProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class GuidelineController extends Controller
{
    /**
     * Store a newly created guideline in storage.
     */
    public function create(InsertGuidelineRequest $request)
    {
        $validate = $request->validated();

        $product = ReportProduct::where('guid', $validate['product_guid'])->firstOrFail();

        Guideline::create([
            'report_product_guid' => $product->guid,
            'title' => $validate['title'],
            'content' => $validate['content'],             
        ]);

        return response()->json(['success' => 'Guideline created successfully.']);
    }

    /**
     * Update the specified guideline in storage.
     */
    public function update(EditGuidelineRequest $request, $guid)
    {
        $validator = $request->validated();
        
        $guideline = Guideline::findOrFail($guid);
        if (!$guideline) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $guideline->update([
            'title' => $validator['title'],
            'content' => $validator['content'],
        ]);

        return response()->json(['success' => 'Guideline updated successfully.']);
    }

    /**
     * Remove the specified guideline from storage.
     */
    public function destroy($id)
    {
        $guideline = Guideline::findOrFail($id);
        $guideline->delete();

        return response()->json(['success' => 'Guideline deleted successfully.']);
    }
}