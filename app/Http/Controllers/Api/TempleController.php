<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminstrationTeam;
use App\Models\Deity;
use Illuminate\Http\Request;
use App\Models\Temple;
use App\Models\TempleAmenities;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Nette\Utils\Json;

class TempleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $temples = Temple::all();
            return response()->json([
                'status' => true,
                'message' => 'Temples fetched successfully',
                'data' => $temples
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'tagline'              => 'nullable|string|max:255',
                'temple_name'          => 'required|string|max:255',
                'location'             => 'nullable|string|max:255',
                'landmark'             => 'nullable|string|max:255',
                'history_significance' => 'nullable|string',
                'rituals'              => 'nullable|string',
                'opening_time'         => 'nullable|string|max:50',
                'closing_time'         => 'nullable|string|max:50',
                'trust_info'           => 'nullable|string',
                'facilities_guidelines' => 'nullable|string',
                'how_to_reach'         => 'nullable|string',
                
            ]);

            $temple = Temple::create($validated);

            return response()->json([
                'status'  => true,
                'message' => 'Temple created successfully',
                'data'    => $temple
            ], 201);
        } catch (QueryException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Database error',
                'error'   => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $temple = Temple::with(['images', 'puja', 'donations', 'services', 'amenities', 'deity', 'team'])->findOrFail($id);

            return response()->json([
                'status' => true,
                'message' => 'Temple fetched successfully',
                'data' => $temple
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Temple not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $temple = Temple::findOrFail($id);

            $validated = $request->validate([
                'temple_name' => 'sometimes|required|string|max:255',
                'location'    => 'nullable|string|max:255',
                'about'       => 'nullable|string',
            ]);

            $temple->update($validated);

            return response()->json([
                'status' => true,
                'message' => 'Temple updated successfully',
                'data' => $temple
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Temple not found'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Database error',
                'error' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $temple = Temple::findOrFail($id);
            $temple->delete();

            return response()->json([
                'status' => true,
                'message' => 'Temple deleted successfully'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Temple not found'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Database error',
                'error' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    // deity 

   

    // -----------------------------
    // Store Deity (API)
    // -----------------------------
    public function storeDeityApi(Request $request, $templeId)
    {
        $validator = Validator::make($request->all(), [
            'deity_name' => 'required|string|max:255',
            'deity_info' => 'required|string|max:255',
            'about'      => 'nullable|string',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/deities', 'public');
        }

        $deity = Deity::create([
            'temple_id'  => $templeId,
            'deity_name' => $request->deity_name,
            'deity_info' => $request->deity_info,
            'about'      => $request->about,
            'image'      => $imagePath,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Deity added successfully',
            'data'    => $deity,
        ], 201);
    }

    // -----------------------------
    // Update Deity (API)
    // -----------------------------
    public function updateDeityApi(Request $request, $id)
    {
        $deity = Deity::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'deity_name' => 'required|string|max:255',
            'deity_info' => 'required|string|max:255',
            'about'      => 'nullable|string',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $imagePath = $deity->image;
        if ($request->hasFile('image')) {
        
            $imagePath = $request->file('image')->store('uploads/deities', 'public');
        }

        $deity->update([
            'deity_name' => $request->deity_name,
            'deity_info' => $request->deity_info,
            'about'      => $request->about,
            'image'      => $imagePath,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Deity updated successfully',
            'data'    => $deity,
        ], 200);
    }

    // -----------------------------
    // Delete Deity (API)
    // -----------------------------
    public function deleteDeityApi($id)
    {
        $deity = Deity::findOrFail($id);

        try {
           
            $deity->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Deity deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete deity',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    // -----------------------------
    // Fetch All Deities by Temple ID (API)
    // -----------------------------
    public function listDeitiesApi($templeId)
    {
        $deities = Deity::where('temple_id', $templeId)->get();

        return response()->json([
            'status'  => true,
            'message' => 'Deities fetched successfully',
            'data'    => $deities,
        ], 200);
    }




    //amenities
    public function amenities()
    {
        try {

            $amenities = TempleAmenities::all();

            return response()->json([
                'status'  => true,
                'message' => 'Amenity Fetched successfully',
                'data'    => $amenities
            ], 200);
        } catch (Exception $e) {
        }
    }
    // Store Amenity
    public function amenitiesStore(Request $request, Temple $temple)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $amenity = $temple->amenities()->create([
            'name' => $request->name
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Amenity created successfully',
            'data'    => $amenity
        ], 201);
    }

    // Update Amenity
    public function amenitiesUpdate(Request $request, TempleAmenities $templeAmenities)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $templeAmenities->update([
            'name' => $request->name
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Amenity updated successfully',
            'data'    => $templeAmenities
        ], 200);
    }

    // Delete Amenity
    public function amenitiesDestroy(TempleAmenities $templeAmenities)
    {
        try {
            $templeAmenities->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Amenity deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete amenity',
                'error'   => $e->getMessage()
            ], 500);
        }
    }





    // -----------------------------
    // Add New Team Member (API)
    // -----------------------------

    public function team()
    {
        try {
            $team = AdminstrationTeam::all();
            return response()->json([
                'status' => 'true',
                'message' => 'Team Details Fetched Successfully',
                'data' => $team
            ],200);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete amenity',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function storeTeamApi(Request $request, $templeId)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'about'    => 'nullable|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $team = new AdminstrationTeam();
        $team->temple_id = $templeId;
        $team->name      = $request->name;
        $team->position  = $request->position;
        $team->about     = $request->about ?? null;

        if ($request->hasFile('image')) {
            $team->image = $request->file('image')->store('uploads/teams', 'public');
        }

        $team->save();

        return response()->json([
            'status'  => true,
            'message' => 'Team member added successfully',
            'data'    => $team,
        ], 201);
    }

    // -----------------------------
    // Update Team Member (API)
    // -----------------------------
    public function updateTeamApi(Request $request, $id)
    {
        $team = AdminstrationTeam::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'about'    => 'nullable|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $team->name     = $request->name;
        $team->position = $request->position;
        $team->about    = $request->about ?? null;

        if ($request->hasFile('image')) {

            $team->image = $request->file('image')->store('uploads/teams', 'public');
        }

        $team->save();

        return response()->json([
            'status'  => true,
            'message' => 'Team member updated successfully',
            'data'    => $team,
        ], 200);
    }

    // -----------------------------
    // Delete Team Member (API)
    // -----------------------------
    public function deleteTeamApi($id)
    {
        $team = AdminstrationTeam::findOrFail($id);

        try {


            $team->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Team member deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete team member',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    // -----------------------------
    // Show All Team Members for a Temple (API)
    // -----------------------------
    public function listTeamsApi($templeId)
    {
        $temple = Temple::with('team')->findOrFail($templeId);

        return response()->json([
            'status'  => true,
            'message' => 'Team members fetched successfully',
            'data'    => $temple->team,
        ], 200);
    }
}
