<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::with('project')->get();
        $projects = Project::all();
        
        return view('dashboard.project.board.index', compact('boards', 'projects'));
    }

    public function insert(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_guid' => 'required|exists:projects,guid',
        ]);

        Board::create($request->all());

        return redirect()->back()->with('success', 'Board created successfully');
    }

    public function update(Request $request, Board $board)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_guid' => 'required|exists:projects,guid',
        ]);

        $board->update($request->all());

        return redirect()->back()->with('success', 'Board updated successfully');
    }

    public function destroy(Board $board)
    {
        $board->delete();

        return response()->json([
            'message' => 'Board deleted successfully.'
        ]);
    }
} 