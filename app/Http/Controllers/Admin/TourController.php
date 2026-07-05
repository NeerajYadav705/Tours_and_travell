<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        return view('admin.tours.index');
    }

    public function create()
    {
        return view('admin.tours.create');
    }

    public function store(Request $request)
    {
        // Store logic here
        return redirect()->route('admin.tours.index')->with('success', 'Tour created successfully!');
    }

    public function edit($id)
    {
        return view('admin.tours.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Update logic here
        return redirect()->route('admin.tours.index')->with('success', 'Tour updated successfully!');
    }

    public function destroy($id)
    {
        // Delete logic here
        return redirect()->route('admin.tours.index')->with('success', 'Tour deleted successfully!');
    }
}