<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        return view('front.tours');
    }

    public function details($slug)
    {
        return view('front.tour-details', compact('slug'));
    }
}