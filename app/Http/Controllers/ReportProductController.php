<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportProduct\InsertReportProductRequest;
use App\Http\Requests\ReportProduct\EditReportProductRequest;
use App\Models\File;
use App\Models\ParameterDetail;
use App\Models\ReportProduct;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class ReportProductController extends Controller
{
    public function index()
    {
        $allCategories = ParameterDetail::where('parameter_master_id', config('constant.report_product_category_master'))
            ->orderBy('order_number', 'asc')
            ->get();
            
        $allStatuses = ParameterDetail::where('parameter_master_id', config('constant.report_product_status_master'))
            ->orderBy('order_number', 'asc')
            ->get();

        $categoriesWithCounts = ReportProduct::select('category_id', DB::raw('count(*) as total'))
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $categories = $allCategories->map(function ($category) use ($categoriesWithCounts) {
            return [
                'name' => $category->value1,
                'amount' => $categoriesWithCounts->get($category->id) ?? 0,
            ];
        });
        
        $stats = [
            'most_dealing' => ReportProduct::orderBy('deal_count', 'desc')->take(2)->get(),
            'most_viewed' => ReportProduct::orderBy('view_count', 'desc')->take(2)->get(),
            'newest' => ReportProduct::latest()->take(2)->get(),
        ];

        $users = User::all(); 
        
        return view('dashboard.marketing.commercial.product.index', compact('stats', 'users', 'categories', 'allCategories', 'allStatuses'));
    }

    public function getDatatable()
    {
        $products = ReportProduct::with(['pic', 'category', 'creator', 'status'])->select('report_products.*');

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

    public function create(InsertReportProductRequest $request)
    {
        $validated = $request->validated();
        
        $product = new ReportProduct();
        $product->fill($validated);
        $product->created_by = auth()->user()->guid;
        
        if ($request->hasFile('deck_file')) {
            $document = $request->file('deck_file');
            $path = 'files/products/decks/';
            $save_name = 'Deck-' . $product->name . '-' . time() . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            $fileRecord = File::create([
                'type' => 'product-deck', 'source_name' => $document->hashName(), 'save_name' => $save_name,
                'path' => $path, 'size' => $document->getSize(), 'extension' => $document->extension(),
                'references_guid' => $product->guid, 'url' => $url, 'created_by' => auth()->user()->guid
            ]);

            $document->storeAs($path, $save_name, 'public');
            $product->deck_file_guid = $fileRecord->guid;
        }
        
        $product->save();
        
        return redirect()->route('commercial-product-view-data')->with(['success' => 'Successfully Created Product']);
    }

   public function viewData($guid)
    {
        $product = ReportProduct::where('guid', $guid)
            ->with(['pic', 'category', 'status', 'teamMembers', 'deckFile', 'guidelines'])
            ->firstOrFail();

        $product->increment('view_count');

        // Fetch data needed for the dropdowns
        $users = User::all();
        $allCategories = ParameterDetail::where('parameter_master_id', config('constant.report_product_category_master'))->get();
        $allStatuses = ParameterDetail::where('parameter_master_id', config('constant.report_product_status_master'))->get();
        
        return view('dashboard.marketing.commercial.product.detail', compact('product', 'users', 'allCategories', 'allStatuses'));
    }

    public function getProductData($guid){
        $product = ReportProduct::where('guid', $guid)->with(['teamMembers', 'deckFile'])->firstOrFail();

        $product->team_member_guid = $product->teamMembers->pluck('guid');

        return response()->json($product);
    }

    public function update(EditReportProductRequest $request)
    {
        $validator = $request->validated();
        $product = ReportProduct::where('guid', $validator['guid'])->firstOrFail();
        
        $validator['updated_by'] = auth()->user()->guid;

        if ($request->has('team_members')) {
            $product->teamMembers()->sync($validator['team_members']);
        } else {
        // If no team members are sent, detach all of them
            $product->teamMembers()->sync([]);
        }
        
        if ($request->hasFile('deck_file')) {
            if ($product->deckFile) {
                Storage::disk('public')->delete($product->deckFile->path . $product->deckFile->save_name);
                $product->deckFile->delete();
            }

            $document = $request->file('deck_file');
            $path = 'files/products/decks/';
            $save_name = 'Deck-' . $validator['name'] . '-' . time() . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            $fileRecord = File::create([
                'type' => 'product-deck', 'source_name' => $document->hashName(), 'save_name' => $save_name,
                'path' => $path, 'size' => $document->getSize(), 'extension' => $document->extension(),
                'references_guid' => $product->guid, 'url' => $url, 'created_by' => auth()->user()->guid
            ]);

            
            $document->storeAs($path, $save_name, 'public');
            $product->deck_file_guid = $fileRecord->guid;
        }

        $product->update($validator);
        $product->save();

        return redirect()->back()->with(['success' => 'Successfully Updated Data']);
    }

    public function destroy($guid)
    {
        $product = ReportProduct::where('guid', $guid)->firstOrFail();
        if ($product->deckFile) {
            Storage::disk('public')->delete($product->deckFile->path . $product->deckFile->save_name);
            $product->deckFile->delete();
        }
        $product->delete();

        return redirect()->route('commercial-product-view-data')->with(['success' => 'Product deleted successfully!']);
    }
}
