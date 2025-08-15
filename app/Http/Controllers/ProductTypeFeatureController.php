<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductTypeFeature\EditProductTypeFeatureRequest;
use App\Http\Requests\ProductTypeFeature\InsertProductTypeFeatureRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\ParameterDetail;
use App\Models\ProductFeature;
use App\Models\ProductType;
use App\Models\ProductTypeFeature;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductTypeFeatureController extends Controller
{
    public function getDataTable(SearchRequest $request)
    {
        $types = ProductType::where('product_guid', $request->input('guid'))->distinct()->with('type')->get();

        $features = ProductFeature::where('product_guid', $request->input('guid'))->whereNull('parent_id')->with('sub_feature')->orderBy('id', 'asc');

        if ($request->input('search')) {
            $features = $features->whereRaw('LOWER(feature_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

        $features = $features->get()->map(function ($feature) use ($types){
                        $data = [
                            'id' => $feature->id,
                            'feature_name' => $feature->feature_name,
                            'level' => $feature->level,
                            'sub_features' => []
                        ];

                        foreach($types as $item){
                            $data['has_get_'. $feature->id . '_' . $item->type->value1] = $feature->type->where('type_product_id', $item->id)->isNotEmpty();
                        }

                        foreach ($feature->sub_feature as $sub) {
                            $subData = [
                                'id' => $sub->id,
                                'feature_name' => $sub->feature_name,
                                'level' => $sub->level,
                            ];

                            foreach ($types as $item) {
                                $subData['has_get_' .  $sub->id . '_' . $item->type->value1] =
                                    $sub->type->where('type_product_id', $item->id)->isNotEmpty();
                            }

                            $data['sub_features'][] = $subData;
                        }

                        return $data;
                   });

        $data = new DataTables;
 
         return $data::of($features)
             ->addIndexColumn()
             ->make(true);
     }

     public function viewData($id){
        $data = ProductType::where('id', $id)->with('feature')->first();

        return response()->json(['data' => $data]);
     }

    public function create(InsertProductTypeFeatureRequest $request)
    {
        $dataType = ProductType::create([
            'product_guid' => $request->input('product_guid_type'),
            'type_product_id' => $request->input('type_product'),
            'created_by' => $request->user()->guid
        ]);

        $features = $request->input('features');

        foreach ($features as $featureID => $value) {
            ProductTypeFeature::create([
                'type_product_id' => $dataType->id,
                'feature_product_id' => $value,
                'created_by' => $request->user()->guid
            ]);
        }
        
        session()->flash('section', 'type');
        return redirect()->route('product-view-page', ['guid' => $request->input('product_guid_type')])->with('success', 'Created data successfully');
    }

    public function update(EditProductTypeFeatureRequest $request)
    {
        $dataType = ProductType::where('id', $request->input('type_id'))->first();
        
        $features = $request->input('features_edit', []);

        $oldFeatures = ProductTypeFeature::where('type_product_id', $dataType->id)
                            ->pluck('feature_product_id')
                            ->toArray();

        $featuresToAdd = array_diff($features, $oldFeatures);
        $featuresToDelete = array_diff($oldFeatures, $features); 

        //DELETE OLD FEATURE
        ProductTypeFeature::where('type_product_id', $dataType->id)->whereIn('feature_product_id', $featuresToDelete)->delete();
        
        // ADD NEW FEATURE
        foreach ($featuresToAdd as $item) {
            ProductTypeFeature::create([
                'type_product_id' => $dataType->id,
                'feature_product_id' => $item,
                'created_by' => $request->user()->guid
            ]);
        }

        $dataType->type_product_id = $request->input('type_product_edit');
        $dataType->save();

        session()->flash('section', 'type');
        return redirect()->route('product-view-page', ['guid' => $request->input('product_guid_type_edit')])->with('success', 'Created data successfully');
    }

    public function destroy($id)
    {
        $data = ProductType::where('id', $id)->first();

        if (!$data) {
            return redirect()->route('product-view-page', ['guid' => $data->product_guid])->with('errors', 'data not found');
        }

        $data->feature()->delete();
        $data->delete();

        session()->flash('section', 'type');
        session()->flash('success', 'Deleted data successfully');

         return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
    }
}
