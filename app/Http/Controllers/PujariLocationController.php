<?php

namespace App\Http\Controllers;

use App\Models\Pujari;
use App\Models\PujariLocation;
use Illuminate\Http\Request;

class PujariLocationController extends Controller
{
    public function index(Request $request)
    {
        $profile_id=$request->profile_id;
        $locations = PujariLocation::with('pujari')->orderBy('id', 'DESC')->get();
        return view('pujari_location.index', compact('locations','profile_id'));
    }

    public function create(Request $request)
    {
        $profile_id = $request->$request; 
        return view('pujari_location.create', compact('profile_id'));
    }

    public function pujarilocationupdat(Request $request)
    {
        $data = $request->validate([
            'pujari_id'    => 'required',
            'state'        => 'nullable|string|max:100',
            'district'     => 'nullable|string|max:100',
            'city'         => 'nullable|string|max:100',
            'mandal'       => 'nullable|string|max:100',
            'village'      => 'nullable|string|max:100',
            'pincode'      => 'nullable|string|max:10',
            'full_address' => 'nullable|string|max:255',
        ]);

        PujariLocation::create($data);

        return redirect()->route('pujari_locations.index')->with('success', 'Pujari location created successfully.');
    }



    public function edit($id)
    {
        $location = PujariLocation::findOrFail($id);
        $pujaris = Pujari::all();
        return view('pujari_locations.edit', compact('location', 'pujaris'));
    }

    public function pujarilocationupdate(Request $request, $id)
    {
        $location = PujariLocation::findOrFail($id);

        $data = $request->validate([
            'pujari_id'    => 'required|exists:pujaris,id',
            'state'        => 'nullable|string|max:100',
            'district'     => 'nullable|string|max:100',
            'city'         => 'nullable|string|max:100',
            'mandal'       => 'nullable|string|max:100',
            'village'      => 'nullable|string|max:100',
            'pincode'      => 'nullable|string|max:10',
            'full_address' => 'nullable|string|max:255',
        ]);

        $location->update($data);

        return redirect()->route('pujari_locations.index')->with('primary', 'Pujari location updated successfully.');
    }

    public function destroy($id)
    {
        $location = PujariLocation::findOrFail($id);
        $location->delete();

        return redirect()->route('pujari_locations.index')->with('danger', 'Pujari location deleted successfully.');
    }
}
