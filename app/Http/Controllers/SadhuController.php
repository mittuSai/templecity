<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sadhu;
use Illuminate\Support\Facades\File;

class SadhuController extends Controller
{

    public function index()
    {
        $sadhus = Sadhu::latest()->get();
        return view('sadhus.index', compact('sadhus'));
    }
public function sadhusinfo()
{
    $sadhus = Sadhu::all()->map(function ($sadhu) {
        return [
            'id' => $sadhu->id,
            'name' => $sadhu->name,
            'phone' => $sadhu->phone,
            'location' => $sadhu->location,
            'latitude' => $sadhu->latitude,
            'longitude' => $sadhu->longitude,
            'image' => $sadhu->image ? asset($sadhu->image) : null,
        ];
    });

    return response()->json([
        'status' => true,
        'message' => 'Sadhu list fetched successfully.',
        'data' => $sadhus
    ]);
}



    


    // public function apiIndex()
    // {
    //     $sadhus = Sadhu::all();

    //     $sadhus->map(function ($sadhu) {
    //         if ($sadhu->image) {
    //             $sadhu->image = asset($sadhu->image);
    //         }
    //         return $sadhu;
    //     });

    //     return response()->json($sadhus);
    // }

   
    public function create()
    {
        return view('sadhus.create');
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required',
            'phone'     => 'nullable',
            'location'  => 'nullable',
            'latitude'  => 'required',
            'longitude' => 'required',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png', 
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/sadhu'), $filename);
            $validated['image'] = '/uploads/sadhu/' . $filename;
        }

        Sadhu::create($validated);

        return redirect()->route('sadhus.index')->with('success', 'Sadhu added successfully!');
    }

     
    public function edit($id)
    {
        $sadhu = Sadhu::findOrFail($id);
        return view('sadhus.edit', compact('sadhu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $sadhu = Sadhu::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'required',
            'phone'     => 'nullable',
            'location'  => 'nullable',
            'latitude'  => 'required',
            'longitude' => 'required',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png', // Max 2MB
        ]);

        if ($request->hasFile('image')) {
            if ($sadhu->image && File::exists(public_path($sadhu->image))) {
                File::delete(public_path($sadhu->image));
            }

            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/sadhu'), $filename);
            $validated['image'] = '/uploads/sadhu/' . $filename;
        } else {
            $validated['image'] = $sadhu->image;
        }

        $sadhu->update($validated);

        return redirect()->route('sadhus.index')->with('success', 'Sadhu updated successfully!');
    }


    public function destroy($id)
    {

        $sadhu = Sadhu::findOrFail($id);

        if ($sadhu->image && File::exists(public_path($sadhu->image))) {
            File::delete(public_path($sadhu->image));
        }

        $sadhu->delete();

        return redirect()->route('sadhus.index')->with('success', 'Sadhu deleted successfully!');
    }
}