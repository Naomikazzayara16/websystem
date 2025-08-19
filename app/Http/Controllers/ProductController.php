<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\EditDetailProductRequest;
use App\Http\Requests\Product\EditProductRequest;
use App\Http\Requests\Product\InsertProductRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\File;
use App\Models\ParameterDetail;
use App\Models\Product;
use App\Models\ProductFeature;
use App\Models\ProductType;
use App\Models\ProductTypeFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index()
    {
        $categories = ParameterDetail::where('parameter_master_id', config('constant.product_category_master'))->orderBy('order_number', 'asc')->get();

        //DATA CHART STATUS
        $product_category = ParameterDetail::where('parameter_master_id', config('constant.product_category_master'))->withCount('product_category')->get();

        $categoryLabels = $product_category->pluck('value1');
        $categoryData = $product_category->pluck('product_category_count');
        $categoryColors = $product_category->map(function ($item) {
                            return $item->value3 ?: sprintf('#%06X', mt_rand(0, 0xFFFFFF));
                        });
        //END

        return view('dashboard.humanresources.product.index', compact('categories', 'categoryLabels', 'categoryData', 'categoryColors'));
    }

    public function getDataTable(SearchRequest $request)
    {
        $product = Product::with('category')->orderBy('created_at', 'desc');


        if ($request->input('search')) {
            $product = $product->whereRaw('LOWER(product_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

        if ($request->input('category')) {
            $product = $product->where('category_product_id', $request->input('category'));
        }

        $data = new DataTables;

        return $data::of($product)
            ->addIndexColumn()
            ->make(true);
    }

    public function dropDownData()
    {
        $data = Product::all();

        return response()->json(['data' => $data]);
    }

    public function viewData($guid)
    {
        $data = Product::where('guid', $guid)->with('category')->first();
        return response()->json(['data' => $data]);
    }

    public function viewPage($guid)
    {
        $data = Product::where('guid', $guid)->with('category')->first();
        $categories = ParameterDetail::where('parameter_master_id', config('constant.product_category_master'))->orderBy('order_number', 'asc')->get();
        $parents = ProductFeature::whereNull('parent_id')->orderBy('order_number', 'asc')->get();
        $features = ProductFeature::where('product_guid', $guid)->whereNull('parent_id')->with('sub_feature')->orderBy('order_number', 'asc')->get();
        $typeList = ParameterDetail::where('parameter_master_id', config('constant.product_type_master'))->orderBy('order_number', 'asc')->get();
        $types = ProductType::where('product_guid', $guid)
                ->join('parameter_details', 'product_types.type_product_id', '=', 'parameter_details.id')
                ->orderBy('parameter_details.order_number', 'asc')
                ->select('product_types.id', 'parameter_details.order_number', 'parameter_details.value1')->get();

        if (session('section') == null || session('section') == 'feature') {
            session()->flash('section', 'feature');
        }
        return view('dashboard.humanresources.product.detail', compact('data', 'categories', 'parents', 'types', 'typeList', 'features'));
    }

    public function create(InsertProductRequest $request)
    {
        $basic_price = $request->input('basic_price');
        if($basic_price){
            $basic_price = str_replace('.', '', $request->input('basic_price'));
            $basic_price = str_replace(',', '.', $basic_price);
        }

        $advance_price = $request->input('advance_price');
        if($advance_price){
            $advance_price = str_replace('.', '', $request->input('advance_price'));
            $advance_price = str_replace(',', '.', $advance_price);
        }

        $enterprise_price = $request->input('enterprise_price');
        if($enterprise_price){
            $enterprise_price = str_replace('.', '', $request->input('enterprise_price'));
            $enterprise_price = str_replace(',', '.', $enterprise_price);
        }

        $data = Product::create([
            'code' => $request->input('code'),
            'product_name' => $request->input('product_name'),
            'category_product_id' => $request->input('product_category'),
            'basic_price' => $basic_price,
            'advance_price' => $advance_price,
            'enterprise_price' => $enterprise_price,
            'description' => $request->input('description'),
            'created_by' => $request->user()->guid
        ]);

        $fileData = $request->file('url_image');
        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/product/';
            $source_name = $fileData->hashName();
            $save_name = 'product' . '-' . $request->input('product_name') . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            File::create([
                'type' => 'product',
                'source_name' => $source_name,
                'save_name' => $save_name,
                'path' => $path,
                'size' => $fileSize,
                'extension' => $fileData->extension(),
                'references_guid' => $data->guid,
                'url' => $url,
                'created_by' => $request->user()->guid
            ]);

            $fileData->storeAs($path, $save_name, 'public');

            $data->url_image = $url;
            $data->save();
        }

        return redirect()->route('product-view-data')->with('success', 'Created data successfully');
    }

    public function update(EditProductRequest $request)
    {   
        $basic_price = $request->input('basic_price_edit');
        if($basic_price){
            $basic_price = str_replace('.', '', $request->input('basic_price_edit'));
            $basic_price = str_replace(',', '.', $basic_price);
        }

        $advance_price = $request->input('advance_price_edit');
        if($advance_price){
            $advance_price = str_replace('.', '', $request->input('advance_price_edit'));
            $advance_price = str_replace(',', '.', $advance_price);
        }

        $enterprise_price = $request->input('enterprise_price_edit');
        if($enterprise_price){
            $enterprise_price = str_replace('.', '', $request->input('enterprise_price_edit'));
            $enterprise_price = str_replace(',', '.', $enterprise_price);
        }

        $data = Product::where('guid', $request->input('guid'))->first();

        $data->code = $request->input('code_edit');
        $data->product_name = $request->input('product_name_edit');
        $data->category_product_id = $request->input('product_category_edit');
        $data->basic_price = $basic_price;
        $data->advance_price = $advance_price;
        $data->enterprise_price = $enterprise_price;
        $data->description = $request->input('description_edit');

        $fileData = $request->file('url_image_edit');
        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/product/';
            $source_name = $fileData->hashName();
            $save_name = 'product' . '-' . $request->input('product_name') . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid'))->first();
            if (isset($file)) {
                $file->source_name = $source_name;
                $file->save_name = $save_name;
                $file->size = $fileSize;
                $file->path = $path;
                $file->url = $url;
                $file->updated_by = $request->user()->guid;

                if (Storage::disk('public')->exists($path . $save_name)) {
                    Storage::disk('public')->delete($path . $save_name);
                }

                $fileData->storeAs($path, $save_name, 'public');
                $file->save();
            } else {

                File::create([
                    'type' => 'project',
                    'source_name' => $source_name,
                    'save_name' => $save_name,
                    'path' => $path,
                    'size' => $fileSize,
                    'extension' => $fileData->extension(),
                    'references_guid' => $data->guid,
                    'url' => $url,
                    'created_by' => $request->user()->guid
                ]);

                $fileData->storeAs($path, $save_name, 'public');
            }

            $data->url_image = $url;
        }

        $data->updated_by = $request->user()->guid;
        $data->save();

        return redirect()->route('product-view-data')->with('success', 'Updated data successfully');
    }

    public function updateDetail(EditDetailProductRequest $request)
    {
        $data = Product::where('guid', $request->input('guid'))->first();

        $basic_price = $request->input('basic_price');
        if($basic_price){
            $basic_price = str_replace('.', '', $request->input('basic_price'));
            $basic_price = str_replace(',', '.', $basic_price);
        }

        $advance_price = $request->input('advance_price');
        if($advance_price){
            $advance_price = str_replace('.', '', $request->input('advance_price'));
            $advance_price = str_replace(',', '.', $advance_price);
        }

        $enterprise_price = $request->input('enterprise_price');
        if($enterprise_price){
            $enterprise_price = str_replace('.', '', $request->input('enterprise_price'));
            $enterprise_price = str_replace(',', '.', $enterprise_price);
        }

        $data->category_product_id = $request->input('product_category') ?? $data->category_product_id;
        $data->description = $request->input('description_edit') ?? $data->description;
        $data->basic_price = $basic_price;
        $data->advance_price = $advance_price;
        $data->enterprise_price = $enterprise_price;


        $data->updated_by = $request->user()->guid;
        $data->save();

        return redirect()->route('product-view-page', ['guid' => $data->guid])->with('success', 'Updated data successfully');
    }

    public function destroy($guid)
    {
        $data = Product::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('product-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('product-view-data')->with('success', 'Deleted data successfully');
    }
}
