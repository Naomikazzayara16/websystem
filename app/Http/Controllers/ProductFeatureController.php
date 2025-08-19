<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductFeature\EditProductFeatureRequest;
use App\Http\Requests\ProductFeature\InsertProductFeatureRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\ProductFeature;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductFeatureController extends Controller
{
     public function getDataTable(SearchRequest $request)
     {
        $feature = ProductFeature::where('product_guid', $request->input('guid'))->whereNull('parent_id')->with('sub_feature')->orderBy('order_number', 'asc');

        if ($request->input('search')) {
            $feature = $feature->whereRaw('LOWER(feature_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

         $data = new DataTables;
 
         return $data::of($feature)
             ->addIndexColumn()
             ->make(true);
     }

    public function viewData($id)
    {
        $data = ProductFeature::with('parent')->where('id', $id)->first();

        return response()->json(["data" => $data]);
    }
 
     public function create(InsertProductFeatureRequest $request)
     {
        ProductFeature::create([
             'product_guid' => $request->input('product_guid_feature'),
             'parent_id' => $request->input('parent_id'),
             'level' => $request->input('level'),
             'order_number' => $request->input('order_number'),
             'feature_name' => $request->input('feature_name'),
             'description' => $request->input('description_feature'),
             'created_by' => $request->user()->guid
         ]);
 
        session()->flash('section', 'feature');
        return redirect()->route('product-view-page', ['guid' => $request->input('product_guid_feature')])->with('success', 'Created data successfully');
     }
 
     public function update(EditProductFeatureRequest $request)
     {
        $data = ProductFeature::where('id', $request->input('id_feature'))->first();

        $data->feature_name = $request->input('feature_name_edit');
        $data->level = $request->input('level_edit');
        $data->order_number = $request->input('order_number_edit');
        $data->parent_id = $request->input('parent_id_edit');
        $data->description = $request->input('description_feature_edit');

        $data->save();

        session()->flash('section', 'feature');
        return redirect()->route('product-view-page', ['guid' => $data->product_guid])->with('success', 'Updated data successfully');
     }
 
     public function destroy($id){
        $data = ProductFeature::where('id', $id)->first();

        $data->delete();
 
        session()->flash('section', 'feature');
        session()->flash('success', 'Deleted data successfully');

         return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
     }
}
