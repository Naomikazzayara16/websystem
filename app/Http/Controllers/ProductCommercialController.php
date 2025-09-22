<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductCommercial\EditProductCommercialRequest;
use App\Http\Requests\ProductCommercial\InsertProductCommercialRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\File;
use App\Models\ParameterDetail;
use App\Models\ProductCommercial;
use App\Models\ReportProduct;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class ProductCommercialController extends Controller
{
    public function index()
    {
        $allCategories = ParameterDetail::where('parameter_master_id', config('constant.product_commercial_category_master'))
            ->orderBy('order_number', 'asc')
            ->get();
            
        $allStatuses = ParameterDetail::where('parameter_master_id', config('constant.product_commercial_status_master'))
            ->orderBy('order_number', 'asc')
            ->get();

        $categoriesWithCounts = ProductCommercial::select('category_product_id', DB::raw('count(*) as total'))
            ->groupBy('category_product_id')
            ->pluck('total', 'category_product_id');

        $categories = $allCategories->map(function ($category) use ($categoriesWithCounts) {
            return [
                'name' => $category->value1,
                'amount' => $categoriesWithCounts->get($category->id) ?? 0,
            ];
        });
        
        $stats = [
            'most_dealing' => ProductCommercial::orderBy('deal_count', 'desc')->take(2)->get(),
            'most_viewed' => ProductCommercial::orderBy('view_count', 'desc')->take(2)->get(),
            'newest' => ProductCommercial::latest()->take(2)->get(),
        ];

        $users = User::where('status_user_id', config('constant.employee_status_active') )->get(); 
        
        return view('dashboard.marketing.commercial.product.index', compact('stats', 'users', 'categories', 'allCategories', 'allStatuses'));
    }

    public function getDatatable(SearchRequest $request)
    {
        $products = ProductCommercial::with(['pic', 'category', 'creator', 'status', 'updater', 'pic.position']);

        if($request->input('search')){
            $products = $products->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

        if($request->input('pic')){
            $products = $products->where('pic_guid', $request->input('pic'));
        }

        if($request->input('category')){
            $products = $products->where('category_product_id', $request->input('category'));
        }

        if($request->input('status')){
            $products = $products->where('status_product_id', $request->input('status'));
        }

        if($request->input('product_owner')){
            $products = $products->where('product_owner_guid', $request->input('product_owner'));
        }

        $products = $products->orderBy('created_at', 'desc');

        return DataTables::of($products)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(InsertProductCommercialRequest $request)
    {
        $bottom_price = str_replace('.', '', $request->input('bottom_price'));
        $bottom_price = str_replace(',', '.', $bottom_price);

        $top_price = str_replace('.', '', $request->input('top_price'));
        $top_price = str_replace(',', '.', $top_price);

        $product = ProductCommercial::create([
            'code' => $request->input('code'),
            'name' => $request->input('name'),
            'category_product_id' => $request->input('category_product_id'),
            'status_product_id' => $request->input('status_product_id'),
            'pic_guid' => $request->input('pic_guid'),
            'product_owner_guid' => $request->input('product_owner_guid'),
            'publish_date' => $request->input('publish_date'),
            'url_demo' => $request->input('url_demo'),
            'url_image' => $request->input('url_image'),
            'url_video' => $request->input('url_video'),
            'username_demo' => $request->input('username_demo'),
            'password_demo' => $request->input('password_demo'),
            'bottom_price' => $bottom_price,
            'top_price' => $top_price,
            'version' => $request->input('version'),
            'description' => $request->input('description'),
            'created_by' => $request->user()->guid
        ]);

        if($request->has('team_members')) {
            $product->teamMembers()->sync($request->input('team_members'));
        } else {
            $product->teamMembers()->sync([]);
        }
        
        if ($request->hasFile('deck_file')) {
            $document = $request->file('deck_file');
            $source_name = $document->hashName();
            $path = 'files/product_commercials/decks/';

            $name = substr($product->name, 0, 20);
            $save_name = 'Deck-' . $name . '-' . time() . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            File::create([
                'type' => 'commercial-product',
                'source_name' => $source_name,                
                'save_name' => $save_name,
                'path' => $path, 
                'size' => $document->getSize(), 
                'extension' => $document->extension(),
                'references_guid' => $product->guid,
                'url' => $url, 
                'created_by' => $request->user()->guid
            ]);

            $document->storeAs($path, $save_name, 'public');
            $product->url_deck_file = $url;
            $product->save();
        }
        
        return redirect()->route('commercial-product-view-data')->with(['success' => 'Created data successfully']);
    }

   public function viewPage($guid)
    {
        $product = ProductCommercial::where('guid', $guid)
            ->with(['pic', 'category', 'status', 'teamMembers', 'guidelines', 'product_owner'])
            ->firstOrFail();

        $product->increment('view_count');

        // Fetch data needed for the dropdowns
        $users = User::where('status_user_id', config('constant.employee_status_active') )->get();
        $allCategories = ParameterDetail::where('parameter_master_id', config('constant.product_commercial_category_master'))->get();
        $allStatuses = ParameterDetail::where('parameter_master_id', config('constant.product_commercial_status_master'))->get();

        if(session('section') == null || session('section') == 'overview'){
            session()->flash('section', 'overview');
        }

        return view('dashboard.marketing.commercial.product.detail', compact('product', 'users', 'allCategories', 'allStatuses'));
    }

    public function viewData($guid){
        $product = ProductCommercial::where('guid', $guid)->with(['teamMembers'])->firstOrFail();

        $product->team_member_guid = $product->teamMembers->pluck('guid');

        return response()->json($product);
    }

    public function update(EditProductCommercialRequest $request)
    {
        $bottom_price = str_replace('.', '', $request->input('bottom_price_edit'));
        $bottom_price = str_replace(',', '.', $bottom_price);

        $top_price = str_replace('.', '', $request->input('top_price_edit'));
        $top_price = str_replace(',', '.', $top_price);
        
        $data = ProductCommercial::where('guid', $request->input('guid_edit'))->firstOrFail();

        $data->code = $request->input('code_edit');
        $data->name = $request->input('name_edit');
        $data->category_product_id = $request->input('category_product_id_edit');
        $data->status_product_id = $request->input('status_product_id_edit');
        $data->pic_guid = $request->input('pic_guid_edit');
        $data->product_owner_guid = $request->input('product_owner_guid_edit');
        $data->top_price = $top_price;
        $data->bottom_price = $bottom_price;
        $data->publish_date = $request->input('publish_date_edit');
        $data->url_demo = $request->input('url_demo_edit');
        $data->url_image = $request->input('url_image_edit');
        $data->url_video = $request->input('url_video_edit');
        $data->username_demo = $request->input('username_demo_edit');
        $data->password_demo = $request->input('password_demo_edit');
        $data->description = $request->input('description_edit');
        $data->updated_by = $request->user()->guid;

        $data->teamMembers()->sync($request->input('team_members_edit') ?? []);

        if ($request->file('deck_file_edit')) {
            $data->handleDeckFileUpload($request->file('deck_file_edit'));
        }

        $data->save();

        return redirect()->route('commercial-product-view-data')->with(['success' => 'Updated data successfully']);
    }

    public function updateDetail(EditProductCommercialRequest $request)
    {
        $data = ProductCommercial::where('guid', $request->input('guid_edit'))->firstOrFail();

        $data->category_product_id = $request->input('category_product_id_edit');
        $data->status_product_id = $request->input('status_product_id_edit');
        $data->pic_guid = $request->input('pic_guid_edit');
        $data->product_owner_guid = $request->input('product_owner_guid_edit');
        $data->publish_date = $request->input('publish_date_edit');
        $data->url_demo = $request->input('url_demo_edit');
        $data->url_image = $request->input('url_image_edit');
        $data->url_video = $request->input('url_video_edit');
        $data->username_demo = $request->input('username_demo_edit');
        $data->password_demo = $request->input('password_demo_edit');
        $data->description = $request->input('description_edit');
        $data->updated_by = $request->user()->guid;

        $data->teamMembers()->sync($request->input('team_members_edit') ?? []);

        $data->save();

        return redirect()->route('commercial-product-view-page', ['guid' => $data->guid])->with('success', 'Updated data successfully');
    }

    public function previewFile($file_name)
    {
        $path = storage_path("app/public/files/product_commercials/decks/{$file_name}");

        if (!file_exists($path)) {
            abort(404, "File not found: {$file_name}");
        }

        return response()->stream(function () use ($path) {
            readfile($path);
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($file_name).'"'
        ]);
    }

    public function destroy($guid)
    {
        $product = ProductCommercial::where('guid', $guid)->firstOrFail();
        if ($product->deckFile) {
            Storage::disk('public')->delete($product->deckFile->path . $product->deckFile->save_name);
            $product->deckFile->delete();
        }
        $product->delete();

        return redirect()->back()->with(['success' => 'Deleted data successfully!']);
    }
}
