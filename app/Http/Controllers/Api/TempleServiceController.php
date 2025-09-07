<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TempleService;
use Exception;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class TempleServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   
    

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'      => 'required|string|max:255',
                'temple_id' => 'required|exists:temples,id',
                'date'      => 'required|date',
                'price'     => 'required|numeric|min:0',
                'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation errors',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $data = $validator->validated();

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('temple_services', 'public');
            }

            $service = TempleService::create($data);

            return response()->json([
                'status'  => true,
                'message' => 'Temple Service created successfully',
                'data'    => $service
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong while creating Temple Service',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $service = TempleService::findOrFail($id);
        try {


            return response()->json([
                'status'  => true,
                'message' => 'Puja Fetched  successfully',
                'data'    => $service
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $service = TempleService::findOrFail($id);

            $validated = $request->validate([
                'name'      => 'required|string|max:255',
                'temple_id' => 'required|exists:temples,id',
                'date'      => 'required|date',
                'price'     => 'required|numeric|min:0',
                'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {

                $validated['image'] = $request->file('image')->store('temple_services', 'public');
            }

            $service->update($validated);

            return response()->json([
                'status'  => true,
                'message' => 'Temple Service updated successfully',
                'data'    => $service
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong while updating',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $service = TempleService::findOrFail($id);
            $service->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Temple Service deleted successfully',
                'data'    => $service
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong while deleting',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
