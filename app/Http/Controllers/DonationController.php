<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Temple;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{

    public function index()
    {
        $donations = Donation::with('temple')->latest()->paginate(10);
        return view('donations', compact('donations'));
    }

    // Show create form
    public function add()
    {
       $temples= Temple::all();
    //    return $temples;
        return view('addDonation', compact('temples'));
    }

    // Store new Donation
    public function store(Request $request)
    {
     
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category' => 'required',
            'price'  => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // 2MB
            'temple_id'   => 'required|exists:temples,id',
        ]);

       
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('donations', 'public');
        }


        Donation::create($validated);

        return redirect()
            ->route('donations')
            ->with('success', 'Donation created successfully!');
    }


    // Show edit form
    public function edit(Donation $donation)
    { $temples=Temple::all();
        return view('addDonation', compact('donation','temples'));
    }

    // Update Donation
    public function update(Request $request, Donation $donation)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // 2MB
            'temple_id'   => 'required|exists:temples,id',
        ]);

        // Handle image upload if a new image is provided
        if ($request->hasFile('image')) {
            // Optional: Delete old image if exists
            if ($donation->image && Storage::disk('public')->exists($donation->image)) {
                Storage::disk('public')->delete($donation->image);
            }

            $validated['image'] = $request->file('image')->store('donations', 'public');
        }

        $donation->update($validated);

        return redirect()->route('donations')->with('success', 'Donation updated successfully!');
    }


    // Delete Donation
    public function destroy(Donation $donation)
    {
        $donation->delete();
        return redirect()->route('donations')->with('success', 'Donation deleted successfully!');
    }

}
