<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ResponseController;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function getData(){

        $data = Project::orderBy('created_at', 'desc')->get();

        return ResponseController::makeResponse($data, 200, 'success');
    }
}
