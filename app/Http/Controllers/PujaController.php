<?php

namespace App\Http\Controllers;

use App\Models\Puja;
use App\Models\Temple;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PujaController extends Controller
{

    public function index()
    {
        $pujas = Puja::with('temple')->latest()->paginate(10);
        return view('puja', compact('pujas'));
    }

    // Show create form
    public function add()
    {
        $temples = Temple::all();
        //    return $temples;
        return view('addPuja', compact('temples'));
    }

    // Store new Donation
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'temple_id'    => 'required|exists:temples,id',
            'name'         => 'required|string|max:255',
            'type'         => 'required|string|max:255',
            'first_date'   => 'required|date',
            'last_date'    => 'nullable|date|after_or_equal:first_date',
            'duration'     => 'nullable|string|max:255',
            'frequency'    => 'required|in:daily,weekly,monthly',
            'amount'       => 'required|numeric|min:0',
            'about'        => 'nullable|string',
            'procedure'    => 'nullable|string',
            'slokam'       => 'nullable|string',
            'benefits'     => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('pujas', 'public');
        }

        // Create the puja
        Puja::create($validated);

        return redirect()
            ->route('puja') // adjust route name
            ->with('success', 'Puja created successfully!');
    }


    // Show edit form
    public function edit(Puja $puja)
    {
        $temples = Temple::all();
        
        return view('addPuja', compact('puja', 'temples'));
    }

    public function addViaTemple(Temple $temple)
    {
      

        return view('addPujaFromTemple', compact('temple'));
    }

    // Update Donation
    public function update(Request $request, Puja $puja)
    {
        $validated = $request->validate([
            'temple_id'    => 'required|exists:temples,id',
            'name'         => 'required|string|max:255',
            'type'         => 'required|string|max:255',
            'first_date'   => 'required|date',
            'last_date'    => 'nullable|date|after_or_equal:first_date',
            'duration'     => 'nullable|string|max:255',
            'frequency'    => 'required|in:daily,weekly,monthly',
            'amount'       => 'required|numeric|min:0',
            'about'        => 'nullable|string',
            'procedure'    => 'nullable|string',
            'slokam'       => 'nullable|string',
            'benefits'     => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Optional: Delete old image if exists
            if ($puja->image && Storage::disk('public')->exists($puja->image)) {
                Storage::disk('public')->delete($puja->image);
            }

            $validated['image'] = $request->file('image')->store('donations', 'public');
        }
        $puja->update($validated);

        return redirect()->route('puja')->with('success', 'Puja Details updated successfully!');
    }

    // Delete Donation
    public function destroy(Puja $puja)
    {
        $puja->delete();
        return redirect()->route('puja')->with('success', 'Puja deleted successfully!');
    }
}
