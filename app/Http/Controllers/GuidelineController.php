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

        $redirectUrl = route('commercial-product-detail-data', ['guid' => $product->guid]);

        return redirect($redirectUrl)->with('success', 'Successfully Create Data')->with('section', 'guidelines');
    }

    /**
     * Update the specified guideline in storage.
     */
    public function update(EditGuidelineRequest $request)
    {
        $validator = $request->validated();
        
        $guideline = Guideline::where('guid', $validator['guideline_guid'])->firstOrFail();
        
        $guideline->update([
            'title' => $validator['title'],
            'content' => $validator['content'],
        ]);

        $redirectUrl = route('commercial-product-detail-data', ['guid' => $guideline->report_product_guid]);

        return redirect($redirectUrl)->with('success', 'Successfully Update Data')->with('section', 'guidelines');
    }

    /**
     * Remove the specified guideline from storage.
     */
    public function destroy($id)
    {
        $guideline = Guideline::findOrFail($id);
        
        $productGuid = $guideline->report_product_guid;
        
        $guideline->delete();

        $redirectUrl = route('commercial-product-detail-data', ['guid' => $productGuid]);

        return redirect($redirectUrl)->with('success', 'Successfully Delete Data')->with('section', 'guidelines');
    }
}