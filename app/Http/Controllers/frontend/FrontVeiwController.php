<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontVeiwController extends Controller
{
    public function index()
    {
        return view('front-end/layouts/master');
    }
}
