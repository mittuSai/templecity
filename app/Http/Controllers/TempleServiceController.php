<?php

namespace App\Http\Controllers;

use App\Models\Temple;
use App\Models\TempleService;
use Illuminate\Http\Request;

class TempleServiceController extends Controller
{
    public function index()
    {
        $templeServices = TempleService::with('temple')->latest()->paginate(10);
        return view('templeServices', compact('templeServices'));
    }

    // Show create form
    public function add()
    {
        $temples=Temple::all();
        return view('addTempleService',compact('temples'));
    }

    // Store new plan
    public function store(Request $request)
    {
       
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'temple_id'    => 'required|exists:temples,id',
            'date'        => 'required|date',
            'price'       => 'required|numeric|min:0',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        TempleService::create($validated);

        return redirect()->route('temple-services')->with('success', 'Service created successfully!');
    }

    // Show edit form
    public function edit(TempleService $templeService)
    {
        $temples = Temple::all();
        return view('addTempleService', compact('templeService','temples'));
    }

    // Update plan
    public function update(Request $request, TempleService $templeService)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'date'        => 'required|date',
            'price'       => 'required|numeric|min:0',
            'image'       => 'required|string',
        ]);


        $templeService->update($validated);

        return redirect()->route('add-plan')->with('success', 'Plan updated successfully!');
    }

    // Delete plan
    public function destroy(TempleService $templeService)
    {
     $templeService->delete();
        return redirect()->route('plans')->with('success', 'Plan deleted successfully!');
    }
}
