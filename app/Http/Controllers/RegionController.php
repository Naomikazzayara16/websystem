<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function dropDownData($type){
        $data = Region::where('type', $type)->get();

        return response()->json(['data' => $data]);
    }
}
