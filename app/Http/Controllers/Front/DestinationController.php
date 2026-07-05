<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        return view('front.destination');
    }

    public function details($slug)
    {
        // You can fetch data from database based on slug
        // For now, we'll just pass the slug to the view
        return view('front.destination-details', compact('slug'));
    }
}