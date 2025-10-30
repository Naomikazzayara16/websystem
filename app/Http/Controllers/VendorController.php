<?php

namespace App\Http\Controllers;

use App\Models\ParameterMaster;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class VendorController extends Controller
{
    public function index()
    {
        $data = ParameterMaster::all();
        return view('dashboard.configuration.masterdata.vendor.index', compact('data'));
    }

    public function getDataTable(Request $request)
    {
        $search = $request->input('search');

        $query = Vendor::query()->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(vendor_name) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(contact) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(address) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(status) LIKE ?', ['%' . strtolower($search) . '%']);
            });
        }

        $data = new DataTables;

        return $data::of($query)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'vendor_name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'in:active,deleted'],
        ]);

        Vendor::create([
            'vendor_name' => $validated['vendor_name'],
            'contact' => $validated['contact'],
            'address' => $validated['address'],
            'status' => $validated['status'] ?? 'active',
            'created_by' => $request->user()->guid ?? null,
        ]);

        return redirect()->route('vendor-view-data')->with('success', 'created data successfully');
    }

    public function viewData(string $guid)
    {
        $data = Vendor::where('guid', $guid)->first();

        if (!$data) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        return response()->json(['data' => $data]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'guid_vendor' => ['required', 'string'],
            'vendor_name_edit' => ['required', 'string', 'max:255'],
            'contact_edit' => ['required', 'string', 'max:255'],
            'address_edit' => ['required', 'string', 'max:255'],
            'status_edit' => ['nullable', 'in:active,deleted'],
        ]);

        $data = Vendor::where('guid', $validated['guid_vendor'])->first();

        if (!$data) {
            return redirect()->route('vendor-view-data')->with('errors', 'data not found');
        }

        $data->vendor_name = $validated['vendor_name_edit'];
        $data->contact = $validated['contact_edit'];
        $data->address = $validated['address_edit'];
        $data->status = $validated['status_edit'] ?? $data->status;
        $data->updated_by = $request->user()->guid ?? null;
        $data->save();

        return redirect()->route('vendor-view-data')->with('success', 'updated data successfully');
    }

    public function destroy(string $guid)
    {
        $data = Vendor::where('guid', $guid)->first();

        if (!$data) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'Data not found'], 404);
            }
            return redirect()->route('vendor-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'deleted data successfully']);
        }
        return redirect()->route('vendor-view-data')->with('success', 'deleted data successfully');
    }
}






