<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Puja;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PujaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $plans = Puja::all();

            return response()->json([
                'status' => true,
                'message' => 'Puja fetched successfully',
                'data' => $plans
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Puja not found'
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   

    public function store(Request $request)
    {
        try {
            // Custom validation
            $validator = Validator::make($request->all(), [
                'temple_id'   => 'required|exists:temples,id',
                'name'        => 'required|string|max:255',
                'type'        => 'required|string|max:100',
                'first_date'  => 'required|date',
                'last_date'   => 'nullable|date|after_or_equal:first_date',
                'duration'    => 'nullable|integer|min:1',
                'frequency'   => 'nullable|string|max:100',
                'amount'      => 'required|numeric|min:0',
                'about'       => 'nullable|string',
                'procedure'   => 'nullable|string',
                'slokam'      => 'nullable|string',
                'benefits'    => 'nullable|string',
                'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'is_active'   => 'boolean'
            ]);

            // If validation fails, return JSON response
            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation errors',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            // Handle image upload
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('pujas', 'public');
            }

            // Default status
            if (!isset($validated['is_active'])) {
                $validated['is_active'] = 1;
            }

            // Store puja
            $puja = Puja::create($validated);

            return response()->json([
                'status'  => true,
                'message' => 'Puja created successfully',
                'data'    => $puja
            ], 201);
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
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $puja = Puja::findOrFail($id);
        try {
           

            return response()->json([
                'status'  => true,
                'message' => 'Puja Fetched  successfully',
                'data'    => $puja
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
            $puja = Puja::findOrFail($id);
            // Custom validation
            $validator = Validator::make($request->all(), [
                'temple_id'   => 'required|exists:temples,id',
                'name'        => 'required|string|max:255',
                'type'        => 'required|string|max:100',
                'first_date'  => 'required|date',
                'last_date'   => 'nullable|date|after_or_equal:first_date',
                'duration'    => 'nullable|integer|min:1',
                'frequency'   => 'nullable|string|max:100',
                'amount'      => 'required|numeric|min:0',
                'about'       => 'nullable|string',
                'procedure'   => 'nullable|string',
                'slokam'      => 'nullable|string',
                'benefits'    => 'nullable|string',
                'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'is_active'   => 'boolean'
            ]);

            // If validation fails, return JSON response
            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation errors',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            // Handle image upload
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('pujas', 'public');
            }

            // Default status
            if (!isset($validated['is_active'])) {
                $validated['is_active'] = 1;
            }


            $puja->update($validated);
            return response()->json([
                'status'  => true,
                'message' => 'Puja Updated  successfully',
                'data'    => $puja
            ], 201);
        
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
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
  
        try
        {
            $puja = Puja::findOrFail($id);
            $puja->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Puja Deleted  successfully',
                'data'    => $puja
            ], 200);
            
        }catch(Exception $e){
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
