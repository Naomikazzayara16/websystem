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

        $users = User::all(); 
        
        return view('dashboard.marketing.commercial.product.index', compact('stats', 'users', 'categories', 'allCategories', 'allStatuses'));
    }

    public function getDatatable(SearchRequest $request)
    {
        $products = ProductCommercial::with(['pic', 'category', 'creator', 'status'])->select('product_commercials.*');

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

        return DataTables::of($products)
            ->addIndexColumn()
            ->addColumn('category_name', function ($product) {
                return $product->category?->value1 ?? 'N/A';
            })
            ->addColumn('status_name', function ($product) {
                return $product->status?->value1 ?? 'N/A';
            })
            ->addColumn('price', function ($product) {
                return 'Rp ' . number_format($product->bottom_price) . ' - ' . 'Rp ' . number_format($product->top_price);
            })
            ->addColumn('pic_name', function ($product) {
                return $product->pic->name ?? 'N/A';
            })
            ->addColumn('created_by_name', function ($product) {
                return $product->creator->name ?? 'N/A';
            })
            ->make(true);
    }

    public function create(InsertProductCommercialRequest $request)
    {
        $validated = $request->validated();

        $this->validatePrice($request);

        $bottom_price = str_replace('.', '', $request->input('bottom_price'));
        $bottom_price = preg_replace('/,00$/', '', $bottom_price);
        $bottom_price = str_replace(',', '.', $bottom_price);

        $top_price = str_replace('.', '', $request->input('top_price'));
        $top_price = preg_replace('/,00$/', '', $top_price);
        $top_price = str_replace(',', '.', $top_price);

        $validated['bottom_price'] = (float)$bottom_price;
        $validated['top_price'] = (float)$top_price;

        $product = new ProductCommercial();
        
        $product->fill($validated);
        $product->created_by = auth()->user()->guid;

        if($request->has('team_members')) {
            $product->teamMembers()->sync($validated['team_members']);
        } else {
            $product->teamMembers()->sync([]);
        }
        
        if ($request->hasFile('deck_file')) {
            $document = $request->file('deck_file');
            $source_name = $document->hashName();
            $path = 'files/products/decks/';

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
                'created_by' => auth()->user()->guid
            ]);

            $document->storeAs($path, $save_name, 'public');
            $product->deck_file_url = $url;
        }
        
        $product->save();
        
        return redirect()->route('commercial-product-view-data')->with(['success' => 'Successfully Created Product']);
    }

   public function viewData($guid)
    {
        $product = ProductCommercial::where('guid', $guid)
            ->with(['pic', 'category', 'status', 'teamMembers', 'guidelines', 'product_owner'])
            ->firstOrFail();

        $product->increment('view_count');

        // Fetch data needed for the dropdowns
        $users = User::all();
        $allCategories = ParameterDetail::where('parameter_master_id', config('constant.product_commercial_category_master'))->get();
        $allStatuses = ParameterDetail::where('parameter_master_id', config('constant.product_commercial_status_master'))->get();

        return view('dashboard.marketing.commercial.product.detail', compact('product', 'users', 'allCategories', 'allStatuses'));
    }

    public function getProductData($guid){
        $product = ProductCommercial::where('guid', $guid)->with(['teamMembers'])->firstOrFail();

        $product->team_member_guid = $product->teamMembers->pluck('guid');

        return response()->json($product);
    }

    private function validatePrice(Request $request){
        $bottom_price = (float) str_replace(['.', ','], ['', '.'], $request->input('bottom_price'));
        $top_price = (float) str_replace(['.', ','], ['', '.'], $request->input('top_price'));

        $errors = [];

        if ($bottom_price < 0) {
            $errors['bottom_price'] = 'The bottom price cannot be negative.';
        }
        if ($top_price < 0) {
            $errors['top_price'] = 'The top price cannot be negative.';
        }
        if ($top_price < $bottom_price) {
            $errors['top_price'] = 'The top price must be greater than or equal to the bottom price.';
        }

        if (!empty($errors)) {
            session()->flash('data_failed_edit_product', $request->input());

            throw ValidationException::withMessages($errors);
        }
    }

    public function update(EditProductCommercialRequest $request)
    {
        $validator = $request->validated();
        $product = ProductCommercial::where('guid', $validator['guid'])->firstOrFail();
        
        
        $validator['updated_by'] = auth()->user()->guid;

        $this->validatePrice($request);

        $bottom_price = str_replace('.', '', $request->input('bottom_price'));
        $bottom_price = preg_replace('/,00$/', '', $bottom_price);
        $bottom_price = str_replace(',', '.', $bottom_price);

        $top_price = str_replace('.', '', $request->input('top_price'));
        $top_price = preg_replace('/,00$/', '', $top_price);        
        $top_price = str_replace(',', '.', $top_price);


        $validator['bottom_price'] = (float)$bottom_price;
        $validator['top_price'] = (float)$top_price;

        if ($request->has('team_members')) {
            $product->teamMembers()->sync($validator['team_members']);
        } else {        
            $product->teamMembers()->sync([]);
        }
        
        if ($request->hasFile('deck_file')) {
            if ($product->deckFile) {
                Storage::disk('public')->delete($product->deckFile->path . $product->deckFile->save_name);
                $product->deckFile->delete();
            }

            $document = $request->file('deck_file');

            $source_name = $document->hashName();
            $path = 'files/products/decks/';
            $save_name = 'Deck-' . $validator['name'] . '-' . time() . '.' . $document->extension();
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
                'created_by' => auth()->user()->guid
            ]);
            
            $document->storeAs($path, $save_name, 'public');
            $product->deck_file_url = $url;
        }

        $product->update($validator);
        $product->save();

        return redirect()->back()->with(['success' => 'Successfully Updated Data']);
    }

    public function destroy($guid)
    {
        $product = ProductCommercial::where('guid', $guid)->firstOrFail();
        if ($product->deckFile) {
            Storage::disk('public')->delete($product->deckFile->path . $product->deckFile->save_name);
            $product->deckFile->delete();
        }
        $product->delete();

        return redirect()->back()->with(['success' => 'Product deleted successfully!']);
    }
}
