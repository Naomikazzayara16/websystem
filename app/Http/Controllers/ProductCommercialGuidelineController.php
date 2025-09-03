<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductCommercial\EditProductCommercialGuidelineRequest;
use App\Http\Requests\ProductCommercial\InsertProductCommercialGuidelineRequest;
use App\Models\ProductCommercial;
use App\Models\ProductCommercialGuideline;

class ProductCommercialGuidelineController extends Controller
{
    /**
     * Store a newly created guideline in storage.
     */
    public function create(InsertProductCommercialGuidelineRequest $request)
    {
        $validate = $request->validated();

        $product = ProductCommercial::where('guid', $validate['product_commercial_guid'])->firstOrFail();

        ProductCommercialGuideline::create([
            'product_commercial_guid' => $product->guid,
            'title' => $validate['title'],
            'content' => $validate['content'],             
        ]);

        $redirectUrl = route('commercial-product-detail-data', ['guid' => $product->guid]);

        return redirect($redirectUrl)->with('success', 'Successfully Create Data')->with('section', 'guidelines');
    }

    /**
     * Update the specified guideline in storage.
     */
    public function update(EditProductCommercialGuidelineRequest $request)
    {

        // The validated data already contains clean floats for prices
        $suffixedData = $request->validated();

        // Remove _edit from the rules
        $validated = [];
        foreach ($suffixedData as $key => $value) {
            $cleanKey = str_replace('_edit', '', $key);
            $validated[$cleanKey] = $value;
        }                

        $guideline = ProductCommercialGuideline::where('guid', $validated['guid'])->firstOrFail();
        
        $guideline->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        $redirectUrl = route('commercial-product-detail-data', ['guid' => $guideline->product_commercial_guid]);

        return redirect($redirectUrl)->with('success', 'Successfully Update Data')->with('section', 'guidelines');
    }

    /**
     * Remove the specified guideline from storage.
     */
    public function destroy($id)
    {
        $guideline = ProductCommercialGuideline::findOrFail($id);

        $productGuid = $guideline->product_commercial_guid;

        $guideline->delete();

        $redirectUrl = route('commercial-product-detail-data', ['guid' => $productGuid]);

        return redirect($redirectUrl)->with('success', 'Successfully Delete Data')->with('section', 'guidelines');
    }
}