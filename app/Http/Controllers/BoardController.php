<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Project;

class BoardController extends Controller
{
    public function index()
    {
        $projects = Project::with('board')->orderBy('created_at', 'desc')->get();
        
        foreach ($projects as $project) {
            if (!$project->board) {
                Board::create([
                    'name' => $project->project_name . ' Board',
                    'project_guid' => $project->guid
                ]);
            }
        }

        $projects = Project::with('board')->orderBy('created_at', 'desc')->get();
        
        return view('dashboard.project.board.index', compact('projects'));
    }
} 