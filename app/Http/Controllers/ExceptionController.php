<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExceptionController extends Controller
{
    public function notFound(){
        return response()->view('pages.404');
    }
}
