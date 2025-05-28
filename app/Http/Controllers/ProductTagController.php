<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductTag\EditProductTagRequest;
use App\Http\Requests\ProductTag\InsertProductTagRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\ParameterMaster;
use App\Models\ProductTag;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductTagController extends Controller
{
   public function index()
    {
        $data = ParameterMaster::all();
        return view('dashboard.configuration.masterdata.product_tag.index', compact('data'));
    }

     public function getDataTable(SearchRequest $request)
     {
        $search = $request->input('search');
        
         $product_tag = ProductTag::orderBy('created_at', 'desc');
 
         if ($search) {
            $product_tag = $product_tag->whereRaw('LOWER(product_tag_name) LIKE ?', ['%' . strtolower($search) . '%']);
        }

         $data = new DataTables;
 
         return $data::of($product_tag)
             ->addIndexColumn()
             ->make(true);
     }

     public function listData()
     {
         $product_tag = ProductTag::all();
 
         return response()->json(['data' => $product_tag]);
     }
 
     public function create(InsertProductTagRequest $request)
     {
        ProductTag::create([
             'product_tag_name' => $request->input('product_tag_name'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('masterdata.product-tag.view')->with('success', 'created data successfully');
     }
 
     public function viewEdit($guid)
     {
         $data = ProductTag::where('guid', $guid)->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function update(EditProductTagRequest $request)
     {
         $data = ProductTag::where('guid', $request->input('guid'))->first();
 
         if (!$data) {
             return redirect()->route('masterdata.product-tag.view')->with('errors', 'data not found');
         }
 
         $data->product_tag_name = $request->input('product_tag_name_edit');
         $data->save();
 
         return redirect()->route('masterdata.product-tag.view')->with('success', 'updated data successfully');
     }
 
     public function destroy($guid){
         $data = ProductTag::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('masterdata.product-tag.view')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('masterdata.product-tag.view')->with('success', 'deleted data successfully');
     }
}
