<?php

namespace App\Http\Controllers;

use App\Models\DoctorServices;
use App\Models\GlobalFunction;
use App\Models\Services;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpParser\Comment\Doc;

class ServicesController extends Controller
{
    //     public function fetchServices(Request $request)
//     {
//         $rules = [
//             'category_id' => 'required',
//             'doctor_id' => 'required',
//         ];
//         $validator = Validator::make($request->all(), $rules);
//         if ($validator->fails()) {
//             $messages = $validator->errors()->all();
//             $msg = $messages[0];
//             return response()->json(['status' => false, 'message' => $msg]);
//         }
//         $services = Services::where('category_id', $request->category_id)
//             ->where('is_active',1)
//             ->get();
//         $selected_services = DoctorServices::where('doctor_id', $request->doctor_id)
//             ->pluck('service_id')
//             ->toArray(); // Iterate over services to mark selected/unselected
//         $service_list = $services->map(function($service) use ($selected_services,$request) {
//             return [
//                 'id' => $service->id,
// //                'name' => $service->name,
//                 'name'=> TranslationService::translate($service->name, $request->translation_key ?? 'en' ),
//                 'is_selected' => in_array($service->id, $selected_services),
//                 'category_id' => $service->category_id,
//                 'created_at' => $service->created_at,
//                 'updated_at' => $service->updated_at,
//             ];
//         });

    //         return response()->json([
//             'status' => true,
//             'message' => 'Data fetched successfully !',
//             'data' => $service_list
//         ]);
//     }


    public function fetchServices(Request $request)
    {
        $rules = [
            'category_id' => 'required',
            'doctor_id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        // Get pagination values
        $perPage = 10;
        $page = $request->input('page', 1);

        // Fetch paginated services
        $servicesQuery = Services::where('category_id', $request->category_id)
            ->where('is_active', 1);

        $services = $servicesQuery->paginate($perPage, ['*'], 'page', $page);

        $selected_services = DoctorServices::where('doctor_id', $request->doctor_id)
            ->pluck('service_id')
            ->toArray();

        // $service_list = $services->getCollection()->map(function ($service) use ($selected_services, $request) {
        //     return [
        //         'id' => $service->id,
        //         'name' => TranslationService::translate($service->name, $request->translation_key ?? 'en'),
        //         'is_selected' => in_array($service->id, $selected_services),
        //         'category_id' => $service->category_id,
        //         'created_at' => $service->created_at,
        //         'updated_at' => $service->updated_at,
        //     ];
        // });
        $service_list = $services->getCollection()->map(function ($service) use ($selected_services, $request) {
    $lang = $request->translation_key ?? 'en';

    $translated_name = match ($lang) {
    'te' => !empty($service->telugu_name) 
                ? $service->telugu_name 
                : TranslationService::translate($service->name, 'te'),
    'en' => $service->name,
    default => TranslationService::translate($service->name, $lang),
};


    return [
        'id' => $service->id,
        'name' => $translated_name,
        'is_selected' => in_array($service->id, $selected_services),
        'category_id' => $service->category_id,
        'created_at' => $service->created_at,
        'updated_at' => $service->updated_at,
    ];
});


        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully!',
            'data' => $service_list,
            'current_page' => $services->currentPage(),
            'last_page' => $services->lastPage(),
            'per_page' => $services->perPage(),
            'total' => $services->total(),
        ]);
    }



    public function addEditServiceToPujari(Request $request)
    {
        // Validation
        $rules = [
            'service_ids' => 'required', // expects service_ids to be an array or JSON array
            'doctor_id' => 'required|exists:doctors,id',
            'category_id' => 'required', // Ensure category_id is sent
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $doctorId = $request->doctor_id;
        $categoryId = $request->category_id;

        // Convert service_ids to an array (if it's not already one)
        $newServiceIds = is_array($request->service_ids) ? $request->service_ids : json_decode($request->service_ids, true);

        // Start a database transaction to ensure consistency
        DB::beginTransaction();

        try {
            // Fetch all services for the given category
            $categoryServiceIds = Services::where('category_id', $categoryId)
                ->pluck('id')
                ->toArray();

            // Fetch current services of the doctor that belong to this category
            $currentServices = DoctorServices::where('doctor_id', $doctorId)
                ->whereIn('service_id', $categoryServiceIds) // Only consider services in the given category
                ->pluck('service_id')
                ->toArray();

            // Find services to add (those in newServiceIds but not in current services for this category)
            $servicesToAdd = array_diff($newServiceIds, $currentServices);

            // Find services to remove (those in current services but not in newServiceIds for this category)
            $servicesToRemove = array_diff($currentServices, $newServiceIds);

            // Add new services for the given category
            foreach ($servicesToAdd as $serviceId) {
                $serviceAdd = Services::where('id', $serviceId)
                    ->where('category_id', $categoryId) // Ensure the service belongs to the correct category
                    ->first();

                if ($serviceAdd) {
                    $service = new DoctorServices();
                    $service->title = GlobalFunction::cleanString($serviceAdd->name);
                    $service->doctor_id = $doctorId;
                    $service->service_id = $serviceId;
                    $service->save();
                }
            }

            // Remove services that are no longer selected within the same category
            if (!empty($servicesToRemove)) {
                DoctorServices::where('doctor_id', $doctorId)
                    ->whereIn('service_id', $servicesToRemove)
                    ->delete();
            }

            // Commit the transaction if everything goes well
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Services updated successfully!',
            ]);
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'An error occurred while updating services.',
                'error' => $e->getMessage(),
            ]);
        }
    }


    public function suggestServices(Request $request)
    {

        $rules = [
            'file' => 'sometimes',
            'puja_name' => 'required',
            'puja_description' => 'required',
            'god_name' => 'required',
            'category_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $path = GlobalFunction::saveFileAndGivePath($request->file);

        DB::beginTransaction();
        $service = new Services();

        $service->name = $request->puja_name;
        $service->image = $path;
        $service->god_name = $request->god_name;
        $service->description = $request->puja_description;
        $service->category_id = $request->category_id;
        $service->is_active = false;


        $service->save();
        DB::commit();


        return response()->json([
            'status' => true,
            'message' => 'file uploaded successfully',
            'path' => $path
        ]);

    }
}
