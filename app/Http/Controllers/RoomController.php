<?php

namespace App\Http\Controllers;

use App\Models\ParameterMaster;
use App\Models\Room;
use App\Models\Office;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RoomController extends Controller
{
    public function index()
    {
        $data = ParameterMaster::all();
        $offices = Office::select('guid', 'office_name')->orderBy('office_name', 'asc')->get();
        return view('dashboard.configuration.masterdata.rooms.index', compact('data', 'offices'));
    }

    public function getDataTable(Request $request)
    {
        $search = $request->input('search');

        $query = Room::with('office')
            ->select('rooms.*')
            ->orderBy('rooms.created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(rooms.room_name) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(rooms.floor) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereHas('office', function ($officeQuery) use ($search) {
                      $officeQuery->whereRaw('LOWER(office_name) LIKE ?', ['%' . strtolower($search) . '%'])
                                  ->orWhereRaw('LOWER(address) LIKE ?', ['%' . strtolower($search) . '%']);
                  });
            });
        }

        $data = new DataTables;

        return $data::of($query)
            ->addIndexColumn()
            ->addColumn('office_name', function ($room) {
                return $room->office ? $room->office->office_name : '-';
            })
            ->addColumn('address', function ($room) {
                return $room->office ? $room->office->address : '-';
            })
            ->make(true);
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'room_name' => ['required', 'string', 'max:255'],
            'floor' => ['required', 'string', 'max:20'],
            'office_guid' => ['required', 'string', 'exists:offices,guid'],
        ]);

        Room::create([
            'room_name' => $validated['room_name'],
            'floor' => $validated['floor'],
            'office_guid' => $validated['office_guid'],
            'created_by' => $request->user()->guid ?? null,
        ]);

        return redirect()->route('room-view-data')->with('success', 'created data successfully');
    }

    public function viewData(string $guid)
    {
        $data = Room::with('office')->where('guid', $guid)->first();

        if (!$data) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        // Add office information for backward compatibility
        $data->office_name = $data->office ? $data->office->office_name : null;
        $data->address = $data->office ? $data->office->address : null;

        return response()->json(['data' => $data]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'guid_room' => ['required', 'string'],
            'room_name_edit' => ['required', 'string', 'max:255'],
            'floor_edit' => ['required', 'string', 'max:20'],
            'office_guid_edit' => ['required', 'string', 'exists:offices,guid'],
        ]);

        $data = Room::where('guid', $validated['guid_room'])->first();

        if (!$data) {
            return redirect()->route('room-view-data')->with('errors', 'data not found');
        }

        $data->room_name = $validated['room_name_edit'];
        $data->floor = $validated['floor_edit'];
        $data->office_guid = $validated['office_guid_edit'];
        $data->updated_by = $request->user()->guid ?? null;
        $data->save();

        return redirect()->route('room-view-data')->with('success', 'updated data successfully');
    }

    public function destroy(string $guid)
    {
        $data = Room::where('guid', $guid)->first();

        if (!$data) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'Data not found'], 404);
            }
            return redirect()->route('room-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'deleted data successfully']);
        }
        return redirect()->route('room-view-data')->with('success', 'deleted data successfully');
    }
}



