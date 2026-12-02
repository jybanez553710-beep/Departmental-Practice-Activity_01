<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlantController extends Controller
{
    public function index()
    {
        $plants = Plant::where('user_id', Auth::id())->latest()->paginate(10);
        return view('plants.index', compact('plants'));
    }

    public function create()
    {
        return view('plants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'stock_status' => 'required|in:in stock,out of stock',
        ]);

        $validated['user_id'] = Auth::id();

        Plant::create($validated);

        return redirect()->route('plants.index')->with('success', 'Plant added successfully.');
    }

    public function show(Plant $plant)
    {
        if ($plant->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        return view('plants.show', compact('plant'));
    }

    public function edit(Plant $plant)
    {
        if ($plant->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        return view('plants.edit', compact('plant'));
    }

    public function update(Request $request, Plant $plant)
    {
        if ($plant->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'stock_status' => 'required|in:in stock,out of stock',
        ]);

        $plant->update($validated);

        return redirect()->route('plants.index')->with('success', 'Plant updated successfully.');
    }

    public function destroy(Plant $plant)
    {
        if ($plant->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $plant->delete();
        return redirect()->route('plants.index')->with('success', 'Plant deleted successfully.');
    }
}