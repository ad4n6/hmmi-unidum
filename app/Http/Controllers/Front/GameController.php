<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GameController extends Controller
{
    //
    public function index($slug){
		return view("components.game.$slug");
    }
}
