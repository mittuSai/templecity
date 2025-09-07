<?php

namespace App\Http\Controllers;

use App\Models\Pujari;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PujariLocation;
use App\Models\PujariCommunity;
use App\Models\PujariWorkInfo;
use App\Models\PujariSpiritualQualification;
use App\Models\PujariLanguage;
use App\Models\PujariAward;
use App\Models\PujariAddressProof;
use App\Models\PujariBankDetail;
use App\Models\PujariBio;
use App\Models\PujariGallery;
use App\Models\Doctors;
use Illuminate\Support\Facades\DB;

class PujariController extends Controller
{
    // public function index(Request $request)
    // {
    //     $profile_id = $request->profile_id;
    //     $pujaris = Pujari::orderBy('id', 'DESC')->get();
    //     return view('pujari_profile.index', compact('pujaris', 'profile_id'));
    // }

    // public function create(Request $request)
    // {
    //     $profile_id = $request->profile_id;
    //     return view('pujari_profile.create', compact('profile_id'));
    // }

    public function pujariinfostore(Request $request)
    {
        $data = $request->validate([
            'pujari_id' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'spiritual_title' => 'required|string|max:255',
            'prefix' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'dob' => 'nullable|date',
            'mobile_number' => 'required|string|max:255',
            'identity' => 'required|email|max:255',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'profile_' . $request->pujari_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = 'uploads/' . $filename;
        }

        Doctors::create($data);
        return redirect()->back()->with('success', 'Profile created successfully.');
    }



    public function upujariinfoupdate(Request $request, $id)
    {
        $pujari = Doctors::findOrFail($id);

        $data = $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'spiritual_title' => 'required|string|max:255',
            'prefix' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'dob' => 'nullable|date',
            'mobile_number' => 'required|string|max:255',
            'identity' => 'required|email|max:255',
        ]);

        if ($request->hasFile('image')) {
            if (!empty($pujari->image) && file_exists(public_path($pujari->image))) {
                unlink(public_path($pujari->image));
            }

            $file = $request->file('image');
            $filename = 'profile_' . $pujari->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = 'uploads/' . $filename;
        }

        $pujari->update($data);
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
    // Store (Create New Location)
    public function pujarilocationstore(Request $request)
    {
        $data = $request->validate([
            'pujari_id' => 'required',
            'state' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'mandal' => 'nullable|string|max:100',
            'village' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'full_address' => 'nullable|string|max:255',
        ]);

        PujariLocation::create($data);

        return redirect()->back()->with('success', 'Pujari location saved successfully.');
    }

    public function pujarilocationupdate(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer|exists:pujari_locations,id',
            'pujari_id' => 'required|exists:doctors,id',
            'state' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'mandal' => 'nullable|string|max:100',
            'village' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'full_address' => 'nullable|string|max:255',
        ]);

        $location = PujariLocation::findOrFail($data['id']);
        unset($data['id']);

        $location->update($data);

        return redirect()->back()->with('success', 'Pujari location updated successfully.');
    }



    // In PujariLocationController.php
    public function pujaristore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'pujari_id' => 'required|integer',
            'community_type' => 'nullable|string',
            'sub_caste' => 'nullable|string',
            'gotram' => 'nullable|string',
            'sampradayam' => 'nullable|string',
        ]);

        PujariCommunity::create([
            'pujari_id' => $request->pujari_id,
            'community_type' => $request->community_type,
            'sub_caste' => $request->sub_caste,
            'gotram' => $request->gotram,
            'sampradayam' => $request->sampradayam,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Community information saved successfully.');
    }

    public function pujariupdate(Request $request, $id) 
    {
        // dd($request->all());
        $request->validate([
            'community_type' => 'nullable|string',
            'sub_caste' => 'nullable|string',
            'gotram' => 'nullable|string',
            'sampradayam' => 'nullable|string',
        ]);

        $community = PujariCommunity::findOrFail($id);

        $community->update([
            'community_type' => $request->community_type,
            'sub_caste' => $request->sub_caste,
            'gotram' => $request->gotram,
            'sampradayam' => $request->sampradayam,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Community information updated successfully.');
    }

    public function savPujariLocation(Request $request)
    {
        $data = $request->validate([
            'pujari_id' => 'required|exists:doctors,id',
            'state' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'mandal' => 'nullable|string|max:100',
            'village' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'full_address' => 'nullable|string|max:255',
        ]);

        $now = now();
        $data['updated_at'] = $now;

        $existing = DB::table('pujari_locations')->where('pujari_id', $data['pujari_id'])->first();

        if ($existing) {
            DB::table('pujari_locations')->where('pujari_id', $data['pujari_id'])->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Pujari location updated successfully.',
                'data' => $data + ['id' => $existing->id],
            ], 200);
        } else {
            $data['created_at'] = $now;
            $newId = DB::table('pujari_locations')->insertGetId($data);

            return response()->json([
                'status' => true,
                'message' => 'Pujari location created successfully.',
                'data' => $data + ['id' => $newId],
            ], 201);
        }
    }


    public function getPujariLocation($pujari_id)
    {
        $location = PujariLocation::where('pujari_id', $pujari_id)->latest()->first();

        if (!$location) {
            return response()->json([
                'status' => false,
                'message' => 'Pujari location not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Pujari location fetched successfully.',
            'data' => $location,
        ], 200);
    }


    public function savePujariCommunity(Request $request)
    {
        $data = $request->validate([
            'pujari_id' => 'required|exists:doctors,id',
            'community_type' => 'nullable|string|max:100',
            'sub_caste' => 'nullable|string|max:100',
            'gotram' => 'nullable|string|max:100',
            'sampradayam' => 'nullable|string|max:100',
        ]);

        $now = now();
        $data['updated_at'] = $now;

        $existing = DB::table('pujari_communities')->where('pujari_id', $data['pujari_id'])->first();

        if ($existing) {
            DB::table('pujari_communities')->where('pujari_id', $data['pujari_id'])->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Pujari community updated successfully.',
                'data' => $data + ['id' => $existing->id],
            ], 200);
        } else {
            $data['created_at'] = $now;
            $newId = DB::table('pujari_communities')->insertGetId($data);

            return response()->json([
                'status' => true,
                'message' => 'Pujari community saved successfully.',
                'data' => $data + ['id' => $newId],
            ], 201);
        }
    }


    public function getPujariCommunity($pujari_id)
    {
        $community = DB::table('pujari_communities')
            ->where('pujari_id', $pujari_id)
            ->orderByDesc('id')
            ->first();

        if (!$community) {
            return response()->json([
                'status' => false,
                'message' => 'Community details not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Community details fetched successfully.',
            'data' => $community,
        ], 200);
    }

    public function savePujariWorkExperience(Request $request)
    {
        // dd($request);
        $data = $request->validate([
            'pujari_id' => 'nullable',
            'status' => 'nullable',
            'service_locations' => 'nullable',
            'happy_customers' => 'nullable',
            'work_type' => 'nullable',
            'can_do_online_puja' => 'nullable',
            'is_active' => 'nullable',
            'years_of_experience' => 'nullable',
            'working_as' => 'nullable',
            'temple_name' => 'nullable',
            'base_location' => 'nullable',
            'experience_year' => 'nullable',
            'willingness_to_travel' => 'nullable',
            'willing_to_travel' => 'nullable',
            'travel_preference' => 'nullable',
            'mode_of_consultation' => 'nullable',
            'total_years_of_experience' => 'nullable',

            'exp_temple_service' => 'nullable',
            'exp_yagna_homam' => 'nullable',
            'exp_daily_pujas' => 'nullable',
            'exp_festival_rituals' => 'nullable',
            'exp_spiritual_teaching' => 'nullable',
            'exp_home_pujas' => 'nullable',
            'exp_online_services' => 'nullable',
            'exp_agama_rituals' => 'nullable',
            'exp_mentoring' => 'nullable',
            'service_types' => 'nullable',
        ]);

        $now = now();
        $data['updated_at'] = $now;

        $existing = DB::table('pujari_work_experiences')->where('pujari_id', $data['pujari_id'])->first();

        if ($existing) {
            DB::table('pujari_work_experiences')->where('pujari_id', $data['pujari_id'])->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Pujari work experience updated successfully.',
                'data' => $data + ['id' => $existing->id],
            ], 200);
        } else {
            $data['created_at'] = $now;
            $newId = DB::table('pujari_work_experiences')->insertGetId($data);

            return response()->json([
                'status' => true,
                'message' => 'Pujari work experience saved successfully.',
                'data' => $data + ['id' => $newId],
            ], 201);
        }
    }



    // public function savePujariWorkExperience(Request $request)
    // {
    //     $data = $request->validate([
    //         'pujari_id' => 'required|exists:doctors,id',
    //         'status' => 'nullable|string|max:50',
    //         'service_locations' => 'nullable|string|max:255',
    //         'happy_customers' => 'nullable|integer',
    //         'work_type' => 'nullable|string|max:100',
    //         'can_do_online_puja' => 'nullable|boolean',
    //         'is_active' => 'nullable|boolean',
    //         'years_of_experience' => 'nullable|string|max:100',
    //         'working_as' => 'nullable|string|max:100',
    //         'temple_name' => 'nullable|string|max:255',
    //         'base_location' => 'nullable|string|max:255',
    //         'experience_year' => 'nullable|string|max:100',
    //         'willingness_to_travel' => 'nullable|string|max:100',
    //         'willing_to_travel' => 'nullable|boolean',
    //         'travel_preference' => 'nullable|string|max:100',
    //         'mode_of_consultation' => 'nullable|string|max:100',
    //         'total_years_of_experience' => 'nullable|string|max:100',

    //         // Experience breakdown fields
    //         'exp_temple_service' => 'nullable|string|max:100',
    //         'exp_yagna_homam' => 'nullable|string|max:100',
    //         'exp_daily_pujas' => 'nullable|string|max:100',
    //         'exp_festival_rituals' => 'nullable|string|max:100',
    //         'exp_spiritual_teaching' => 'nullable|string|max:100',
    //         'exp_home_pujas' => 'nullable|string|max:100',
    //         'exp_online_services' => 'nullable|string|max:100',
    //         'exp_agama_rituals' => 'nullable|string|max:100',
    //         'exp_mentoring' => 'nullable|string|max:100',

    //         'service_types' => 'nullable|string|max:255',
    //     ]);

    //     $data['created_at'] = now();
    //     $data['updated_at'] = now();

    //     DB::table('pujari_work_experiences')->insert($data);

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Pujari work experience saved successfully.',
    //         'data' => $data,
    //     ], 201);
    // }
    public function getPujariWorkExperience($pujari_id)
    {
        $workExperience = DB::table('pujari_work_experiences')
            ->where('pujari_id', $pujari_id)
            ->latest()
            ->first();

        if (!$workExperience) {
            return response()->json([
                'status' => false,
                'message' => 'Pujari work experience not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Pujari work experience fetched successfully.',
            'data' => $workExperience,
        ]);
    }
    // public function savePujariLanguages(Request $request)
    // {
    //     $data = $request->validate([
    //         'pujari_id' => 'required|exists:doctors,id',
    //         'languages_spoken' => 'nullable|string|max:255',
    //         'languages_fluent_in' => 'nullable|string|max:255',
    //         'can_perform_puja_in' => 'nullable|string|max:255',
    //     ]);

    //     $data['created_at'] = now();
    //     $data['updated_at'] = now();

    //     DB::table('pujari_languages')->insert($data);

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Pujari language details saved successfully.',
    //         'data' => $data,
    //     ], 201);
    // }

    public function savePujariLanguages(Request $request)
    {
        $data = $request->validate([
            'pujari_id' => 'required|exists:doctors,id',
            'languages_spoken' => 'nullable|string|max:255',
            'languages_fluent_in' => 'nullable|string|max:255',
            'can_perform_puja_in' => 'nullable|string|max:255',
        ]);

        $now = now();
        $data['updated_at'] = $now;

        $existing = DB::table('pujari_languages')->where('pujari_id', $data['pujari_id'])->first();

        if ($existing) {
            DB::table('pujari_languages')->where('pujari_id', $data['pujari_id'])->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Pujari language details updated successfully.',
                'data' => $data + ['id' => $existing->id],
            ], 200);
        } else {
            $data['created_at'] = $now;
            $newId = DB::table('pujari_languages')->insertGetId($data);

            return response()->json([
                'status' => true,
                'message' => 'Pujari language details saved successfully.',
                'data' => $data + ['id' => $newId],
            ], 201);
        }
    }

    public function getPujariLanguages($pujari_id)
    {
        $languages = DB::table('pujari_languages')
            ->where('pujari_id', $pujari_id)
            ->latest()
            ->first();

        if (!$languages) {
            return response()->json([
                'status' => false,
                'message' => 'Pujari language details not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Pujari language details fetched successfully.',
            'data' => $languages,
        ]);
    }
    public function savePujariSpiritualQualification(Request $request)
    {
        $data = $request->validate([
            'pujari_id' => 'required|exists:doctors,id',
            'mode_of_study' => 'nullable|string|max:255',
            'training_place' => 'nullable|string|max:255',
            'shakha' => 'nullable|string|max:255',
            'institute' => 'nullable|string|max:255',
            'guru_name' => 'nullable|string|max:255',
            'years_of_study' => 'nullable|string|max:100',
            'sampradaya' => 'nullable|string|max:255',
            'regional_traditions' => 'nullable|string|max:255',
            'veda_adhyayan' => 'nullable|string|max:255',
            'shastras_studied' => 'nullable|string|max:255',
            'expertise' => 'nullable|string|max:255',
            'specializations' => 'nullable|string|max:255',
            'remedies_for' => 'nullable|string|max:255',
            'additional_skills' => 'nullable|string|max:255',
            'modern_education' => 'nullable|string|max:255',
        ]);

        $data['updated_at'] = now();

        $existing = DB::table('pujari_spiritual_qualifications')
            ->where('pujari_id', $data['pujari_id'])
            ->first();

        if ($existing) {
            DB::table('pujari_spiritual_qualifications')
                ->where('pujari_id', $data['pujari_id'])
                ->update($data);

            $message = 'Spiritual qualification updated successfully.';
        } else {
            $data['created_at'] = now();
            DB::table('pujari_spiritual_qualifications')->insert($data);

            $message = 'Spiritual qualification saved successfully.';
        }

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
        ]);
    }




    public function getPujariSpiritualQualification($id)
    {
        $qualification = DB::table('pujari_spiritual_qualifications')
            ->where('pujari_id', $id)
            ->first();

        if ($qualification) {
            return response()->json([
                'status' => true,
                'message' => 'Spiritual qualification fetched successfully.',
                'data' => $qualification,
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'No spiritual qualification found for this pujari.',
                'data' => null,
            ], 404);
        }
    }

    public function destroy($id)
    {
        $Pujari = Pujari::findOrFail($id);

        // Delete profile photo if exists
        if ($Pujari->profile_photo && Storage::disk('public')->exists($Pujari->profile_photo)) {
            Storage::disk('public')->delete($Pujari->profile_photo);
        }

        $Pujari->delete();

        return redirect()->route('profileupdate.index')->with('danger', 'Spiritual profile deleted successfully.');
    }
    public function storeWorkExperience(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|exists:pujaris,id',
            'status' => 'nullable|string',
            'service_locations' => 'nullable|string',
            'happy_customers' => 'nullable|string',
            'work_type' => 'nullable|string',
            'can_do_online_puja' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'years_of_experience' => 'nullable|integer',
            'working_as' => 'nullable|string',
            'temple_name' => 'nullable|string',
            'base_location' => 'nullable|string',
            'experience_year' => 'nullable|date_format:Y',
            'willingness_to_travel' => 'nullable|boolean',
            'willing_to_travel' => 'nullable|string',
            'travel_preference' => 'nullable|string',
            'mode_of_consultation' => 'nullable|string',
            'total_years_of_experience' => 'nullable|integer',
            'exp_temple_service' => 'nullable|integer',
            'exp_yagna_homam' => 'nullable|integer',
            'exp_daily_pujas' => 'nullable|integer',
            'exp_festival_rituals' => 'nullable|integer',
            'exp_spiritual_teaching' => 'nullable|integer',
            'exp_home_pujas' => 'nullable|integer',
            'exp_online_services' => 'nullable|integer',
            'exp_agama_rituals' => 'nullable|integer',
            'exp_mentoring' => 'nullable|integer',
            'service_types' => 'nullable|string',
        ]);

        PujariWorkInfo::create($request->all());

        return redirect()->back()->with('success', 'Work experience added successfully.');
    }
    public function updateWorkExperience(Request $request, $id)
    {
        $experience = PujariWorkInfo::findOrFail($id);

        $request->validate([
            'status' => 'nullable|string',
            'service_locations' => 'nullable|string',
            'happy_customers' => 'nullable|string',
            'work_type' => 'nullable|string',
            'can_do_online_puja' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'years_of_experience' => 'nullable|integer',
            'working_as' => 'nullable|string',
            'temple_name' => 'nullable|string',
            'base_location' => 'nullable|string',
            'experience_year' => 'nullable|date_format:Y',
            'willingness_to_travel' => 'nullable|boolean',
            'willing_to_travel' => 'nullable|string',
            'travel_preference' => 'nullable|string',
            'mode_of_consultation' => 'nullable|string',
            'total_years_of_experience' => 'nullable|integer',
            'exp_temple_service' => 'nullable|integer',
            'exp_yagna_homam' => 'nullable|integer',
            'exp_daily_pujas' => 'nullable|integer',
            'exp_festival_rituals' => 'nullable|integer',
            'exp_spiritual_teaching' => 'nullable|integer',
            'exp_home_pujas' => 'nullable|integer',
            'exp_online_services' => 'nullable|integer',
            'exp_agama_rituals' => 'nullable|integer',
            'exp_mentoring' => 'nullable|integer',
            'service_types' => 'nullable|string',
        ]);

        $experience->update($request->all());

        return redirect()->back()->with('success', 'Work experience updated successfully.');
    }
    public function pujaritrainingstore(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|exists:pujaris,id',
            'mode_of_study' => 'nullable|string|max:255',
            'training_place' => 'nullable|string|max:255',
            'shakha' => 'nullable|string|max:255',
            'institute' => 'nullable|string|max:255',
            'guru_name' => 'nullable|string|max:255',
            'years_of_study' => 'nullable|string|max:100',
            'sampradaya' => 'nullable|string|max:100',
            'regional_traditions' => 'nullable|string|max:255',
            'veda_adhyayan' => 'nullable|string|max:100',
            'shastras_studied' => 'nullable|array',
            'expertise' => 'nullable|string',
            'specializations' => 'nullable|string',
            'remedies_for' => 'nullable|string',
            'additional_skills' => 'nullable|string',
            'modern_education' => 'nullable|string|max:100',
        ]);

        $training = new PujariSpiritualQualification();
        $training->pujari_id = $request->pujari_id;
        $training->mode_of_study = $request->mode_of_study;
        $training->training_place = $request->training_place;
        $training->shakha = $request->shakha;
        $training->institute = $request->institute;
        $training->guru_name = $request->guru_name;
        $training->years_of_study = $request->years_of_study;
        $training->sampradaya = $request->sampradaya;
        $training->regional_traditions = $request->regional_traditions;
        $training->veda_adhyayan = $request->veda_adhyayan;
        $training->shastras_studied = json_encode($request->shastras_studied);
        $training->expertise = $request->expertise;
        $training->specializations = $request->specializations;
        $training->remedies_for = $request->remedies_for;
        $training->additional_skills = $request->additional_skills;
        $training->modern_education = $request->modern_education;
        $training->save();

        return redirect()->back()->with('success', 'Spiritual training details saved successfully.');
    }

    public function pujaritrainingupdate(Request $request, $id)
    {
        $request->validate([
            'mode_of_study' => 'nullable|string|max:255',
            'training_place' => 'nullable|string|max:255',
            'shakha' => 'nullable|string|max:255',
            'institute' => 'nullable|string|max:255',
            'guru_name' => 'nullable|string|max:255',
            'years_of_study' => 'nullable|string|max:100',
            'sampradaya' => 'nullable|string|max:100',
            'regional_traditions' => 'nullable|string|max:255',
            'veda_adhyayan' => 'nullable|string|max:100',
            'shastras_studied' => 'nullable|array',
            'expertise' => 'nullable|string',
            'specializations' => 'nullable|string',
            'remedies_for' => 'nullable|string',
            'additional_skills' => 'nullable|string',
            'modern_education' => 'nullable|string|max:100',
        ]);

        $training = PujariSpiritualQualification::findOrFail($id);
        $training->mode_of_study = $request->mode_of_study;
        $training->training_place = $request->training_place;
        $training->shakha = $request->shakha;
        $training->institute = $request->institute;
        $training->guru_name = $request->guru_name;
        $training->years_of_study = $request->years_of_study;
        $training->sampradaya = $request->sampradaya;
        $training->regional_traditions = $request->regional_traditions;
        $training->veda_adhyayan = $request->veda_adhyayan;
        $training->shastras_studied = json_encode($request->shastras_studied);
        $training->expertise = $request->expertise;
        $training->specializations = $request->specializations;
        $training->remedies_for = $request->remedies_for;
        $training->additional_skills = $request->additional_skills;
        $training->modern_education = $request->modern_education;
        $training->save();

        return redirect()->back()->with('success', 'Spiritual training updated successfully.');
    }

    public function languagestore(Request $request)
    {
        $request->validate([
            'languages_spoken' => 'required|array',
            'languages_fluent_in' => 'nullable|string',
            'can_perform_puja_in' => 'nullable|string',
        ]);

        PujariLanguage::create([
            'pujari_id' => auth()->id(), // or pass from route/session
            'languages_spoken' => implode(',', $request->languages_spoken),
            'languages_fluent_in' => $request->languages_fluent_in,
            'can_perform_puja_in' => $request->can_perform_puja_in,
            'created_at' => now()->toDateTimeString(),
            'updated_at' => now()->toDateTimeString(),
        ]);

        return back()->with('success', 'Languages saved successfully.');
    }

    public function languageupdate(Request $request, $id)
    {
        $request->validate([
            'languages_spoken' => 'required|array',
            'languages_fluent_in' => 'nullable|string',
            'can_perform_puja_in' => 'nullable|string',
        ]);

        $language = PujariLanguage::findOrFail($id);
        $language->update([
            'languages_spoken' => implode(',', $request->languages_spoken),
            'languages_fluent_in' => $request->languages_fluent_in,
            'can_perform_puja_in' => $request->can_perform_puja_in,
            'updated_at' => now()->toDateTimeString(),
        ]);

        return back()->with('success', 'Languages updated successfully.');
    }
    public function pujariawardstore(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|integer',
            'certifications_awards.*' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $files = [];
        $counter = 1;

        if ($request->hasFile('certifications_awards')) {
            foreach ($request->file('certifications_awards') as $file) {
                $extension = $file->getClientOriginalExtension();
                $filename = 'awards' . $counter . '.' . $extension;

                // Ensure unique name if file exists
                while (file_exists(public_path('uploads/pujariawards/' . $filename))) {
                    $counter++;
                    $filename = 'awards' . $counter . '.' . $extension;
                }

                $file->move(public_path('uploads/pujariawards'), $filename);
                $files[] = $filename;
                $counter++;
            }
        }

        PujariAward::create([
            'pujari_id' => $request->pujari_id,
            'certifications_awards' => json_encode($files),
        ]);

        return back()->with('success', 'Awards uploaded successfully.');
    }


    public function pujariawardupdate(Request $request, $id)
    {
        $award = PujariAward::findOrFail($id);

        $request->validate([
            'certifications_awards.*' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $existing = json_decode($award->certifications_awards ?? '[]', true);
        $new = [];

        $counter = count($existing) + 1;

        if ($request->hasFile('certifications_awards')) {
            foreach ($request->file('certifications_awards') as $file) {
                $extension = $file->getClientOriginalExtension();
                $filename = 'awards' . $counter . '.' . $extension;

                // Avoid filename clash
                while (file_exists(public_path('uploads/pujariawards/' . $filename))) {
                    $counter++;
                    $filename = 'awards' . $counter . '.' . $extension;
                }

                $file->move(public_path('uploads/pujariawards'), $filename);
                $new[] = $filename;
                $counter++;
            }
        }

        $award->update([
            'certifications_awards' => json_encode(array_merge($existing, $new)),
        ]);

        return back()->with('success', 'Awards updated.');
    }

    public function pujariawardstoreApi(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|integer',
            'certifications_awards.*' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $files = [];
        $counter = 1;

        if ($request->hasFile('certifications_awards')) {
            foreach ($request->file('certifications_awards') as $file) {
                $extension = $file->getClientOriginalExtension();
                $filename = 'awards' . $counter . '.' . $extension;

                while (file_exists(public_path('uploads/pujariawards/' . $filename))) {
                    $counter++;
                    $filename = 'awards' . $counter . '.' . $extension;
                }

                $file->move(public_path('uploads/pujariawards'), $filename);
                $files[] = $filename;
                $counter++;
            }
        }

        $award = PujariAward::create([
            'pujari_id' => $request->pujari_id,
            'certifications_awards' => json_encode($files),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Awards uploaded successfully.',
            'data' => $award
        ]);
    }
    public function pujariawardupdateApi(Request $request, $id)
    {
        $award = PujariAward::find($id);

        if (!$award) {
            return response()->json([
                'success' => false,
                'message' => 'Award record not found.'
            ], 404);
        }

        $request->validate([
            'certifications_awards.*' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $existing = json_decode($award->certifications_awards ?? '[]', true);
        $new = [];

        $counter = count($existing) + 1;

        if ($request->hasFile('certifications_awards')) {
            foreach ($request->file('certifications_awards') as $file) {
                $extension = $file->getClientOriginalExtension();
                $filename = 'awards' . $counter . '.' . $extension;

                while (file_exists(public_path('uploads/pujariawards/' . $filename))) {
                    $counter++;
                    $filename = 'awards' . $counter . '.' . $extension;
                }

                $file->move(public_path('uploads/pujariawards'), $filename);
                $new[] = $filename;
                $counter++;
            }
        }

        $award->update([
            'certifications_awards' => json_encode(array_merge($existing, $new)),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Awards updated successfully.',
            'data' => $award
        ]);
    }

    public function deleteAwardFile(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'filename' => 'required|string',
        ]);

        $award = PujariAward::findOrFail($request->id);

        // Decode JSON into array
        $files = json_decode($award->certifications_awards ?? '[]', true);

        if (($index = array_search($request->filename, $files)) !== false) {
            // Delete the file from disk
            $path = public_path('uploads/pujariawards/' . $request->filename);
            if (file_exists($path)) {
                unlink($path);
            }

            // Remove filename from array and re-save
            unset($files[$index]);
            $award->certifications_awards = json_encode(array_values($files));
            $award->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'File not found']);
    }
    public function awardfiledelete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'filename' => 'required|string',
        ]);

        $award = PujariAward::where('pujari_id', $request->id)->first();

        if (!$award) {
            return response()->json([
                'status' => false,
                'message' => 'Award record not found.',
            ], 404);
        }

        $files = json_decode($award->certifications_awards ?? '[]', true);

        if (($index = array_search($request->filename, $files)) !== false) {
            $filePath = public_path('uploads/pujariawards/' . $request->filename);

            if (file_exists($filePath)) {
                unlink($filePath);
            }

            unset($files[$index]);
            $award->certifications_awards = json_encode(array_values($files));
            $award->save();

            return response()->json([
                'status' => true,
                'message' => 'Image deleted successfully',
                'remaining_files' => $files
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Image not found in this record.',
        ], 404);
    }



    public function storeAddressProof(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'pujari_id' => 'required|integer',
            'pan_card' => 'nullable|mimes:jpg,jpeg,png,pdf',
            'aadhar_card' => 'nullable|mimes:jpg,jpeg,png,pdf',
        ]);

        $data = ['pujari_id' => $request->pujari_id];

        if ($request->hasFile('pan_card')) {
            $filename = 'pan_' . time() . '.' . $request->file('pan_card')->getClientOriginalExtension();
            $request->file('pan_card')->move(public_path('uploads/addressproofs'), $filename);
            $data['pan_card'] = $filename;
        }

        if ($request->hasFile('aadhar_card')) {
            $filename = 'aadhar_' . time() . '.' . $request->file('aadhar_card')->getClientOriginalExtension();
            $request->file('aadhar_card')->move(public_path('uploads/addressproofs'), $filename);
            $data['aadhar_card'] = $filename;
        }

        PujariAddressProof::create($data);
        return back()->with('success', 'Address proof uploaded successfully.');
    }

    public function updateAddressProof(Request $request, $id)
    {
        $proof = PujariAddressProof::findOrFail($id);

        $request->validate([
            'pan_card' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
            'aadhar_card' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = [];

        if ($request->hasFile('pan_card')) {
            if ($proof->pan_card && file_exists(public_path('uploads/addressproofs/' . $proof->pan_card))) {
                unlink(public_path('uploads/addressproofs/' . $proof->pan_card));
            }
            $filename = 'pan_' . time() . '.' . $request->file('pan_card')->getClientOriginalExtension();
            $request->file('pan_card')->move(public_path('uploads/addressproofs'), $filename);
            $data['pan_card'] = $filename;
        }

        if ($request->hasFile('aadhar_card')) {
            if ($proof->aadhar_card && file_exists(public_path('uploads/addressproofs/' . $proof->aadhar_card))) {
                unlink(public_path('uploads/addressproofs/' . $proof->aadhar_card));
            }
            $filename = 'aadhar_' . time() . '.' . $request->file('aadhar_card')->getClientOriginalExtension();
            $request->file('aadhar_card')->move(public_path('uploads/addressproofs'), $filename);
            $data['aadhar_card'] = $filename;
        }

        $proof->update($data);
        return back()->with('success', 'Address proof updated.');
    }


    public function storeBankDetails(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required',
            'account_name' => 'required',
            'account_number' => 'required',
            'confirm_account_number' => 'required|same:account_number', // validation only
            'account_type' => 'required|in:Savings,Current',
            'ifsc_code' => 'required',
            'upi_number' => 'nullable',
            'upi_qr_code' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = $request->except(['upi_qr_code', 'confirm_account_number']);

        if ($request->hasFile('upi_qr_code')) {
            $file = $request->file('upi_qr_code');
            $filename = 'qr_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/pujaribank'), $filename);
            $data['upi_qr_code'] = $filename;
        }

        PujariBankDetail::create($data);

        return back()->with('success', 'Bank details saved successfully.');
    }



    public function updateBankDetails(Request $request, $id)
    {
        $bank = PujariBankDetail::findOrFail($id);

        $request->validate([
            'account_name' => 'required|string',
            'account_number' => 'required',
            'confirm_account_number' => 'required|string|same:account_number',
            'account_type' => 'required|in:Savings,Current',
            'ifsc_code' => 'required',
            'upi_number' => 'nullable',
            'upi_qr_code' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = $request->except(['upi_qr_code', 'confirm_account_number']);

        // Upload new QR if provided
        if ($request->hasFile('upi_qr_code')) {
            // Delete old QR if exists
            if ($bank->upi_qr_code && file_exists(public_path('uploads/pujaribank/' . $bank->upi_qr_code))) {
                unlink(public_path('uploads/pujaribank/' . $bank->upi_qr_code));
            }

            $file = $request->file('upi_qr_code');
            $filename = 'qr_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/pujaribank'), $filename);
            $data['upi_qr_code'] = $filename;
        }

        $bank->update($data);

        return back()->with('success', 'Bank details updated successfully.');
    }
    public function storeBio(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|integer',
            'short_biography' => 'nullable|string',
            'spiritual_message' => 'nullable|string',
            'reason_become_pandit' => 'nullable|string',
            'remarks_notes' => 'nullable|string',
        ]);

        PujariBio::create($request->only([
            'pujari_id',
            'short_biography',
            'spiritual_message',
            'reason_become_pandit',
            'remarks_notes'
        ]));

        return back()->with('success', 'Bio created successfully.');
    }
    public function updateBio(Request $request, $id)
    {
        $request->validate([
            'short_biography' => 'nullable|string',
            'spiritual_message' => 'nullable|string',
            'reason_become_pandit' => 'nullable|string',
            'remarks_notes' => 'nullable|string',
        ]);

        $bio = PujariBio::findOrFail($id);

        $bio->update($request->only([
            'short_biography',
            'spiritual_message',
            'reason_become_pandit',
            'remarks_notes'
        ]));

        return back()->with('success', 'Bio updated successfully.');
    }

    public function storeGallery(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|integer',
            'gallery_images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $files = [];

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $file) {
                $filename = 'gallery_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/pujarigallery'), $filename);
                $files[] = $filename;
            }
        }

        \App\Models\PujariGallery::create([
            'pujari_id' => $request->pujari_id,
            'gallery_images' => json_encode($files),
        ]);

        return back()->with('success', 'Gallery uploaded successfully.');
    }
    public function updateGallery(Request $request, $id)
    {
        $gallery = \App\Models\PujariGallery::findOrFail($id);

        $request->validate([
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $existing = json_decode($gallery->gallery_images ?? '[]', true);
        $new = [];

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $file) {
                $filename = 'gallery_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/pujarigallery'), $filename);
                $new[] = $filename;
            }
        }

        $gallery->update([
            'gallery_images' => json_encode(array_merge($existing, $new)),
        ]);

        return back()->with('success', 'Gallery updated.');
    }



    public function bankdetails(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required',
            'account_name' => 'required|string',
            'account_number' => 'required',
            'confirm_account_number' => 'required|same:account_number',
            'account_type' => 'required|in:Savings,Current',
            'ifsc_code' => 'required',
            'upi_number' => 'nullable',
            'upi_qr_code' => 'nullable|image|mimes:jpg,jpeg,png',
            'cancle_check' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = $request->except(['confirm_account_number', 'upi_qr_code']);

        if ($request->hasFile('upi_qr_code')) {
            $file = $request->file('upi_qr_code');
            $filename = 'qr_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/pujari'), $filename);
            $data['upi_qr_code'] = $filename;
        }

        if ($request->hasFile('cancle_check')) {
            $file = $request->file('cancle_check');
            $filename = 'qr_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/pujari'), $filename);
            $data['cancle_check'] = $filename;
        }

        $record = PujariBankDetail::updateOrCreate(
            ['pujari_id' => $data['pujari_id']],
            $data
        );

        return response()->json([
            'status' => true,
            'message' => 'Bank details saved/updated successfully.',
            'data' => $record,
        ]);
    }
    public function bio(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|exists:doctors,id',
            'short_biography' => 'nullable|string',
            'spiritual_message' => 'nullable|string',
            'reason_become_pandit' => 'nullable|string',
            'remarks_notes' => 'nullable|string',
        ]);

        $data = $request->only([
            'pujari_id',
            'short_biography',
            'spiritual_message',
            'reason_become_pandit',
            'remarks_notes'
        ]);

        $bio = PujariBio::updateOrCreate(
            ['pujari_id' => $data['pujari_id']],
            $data
        );

        return response()->json([
            'status' => true,
            'message' => 'Bio saved/updated successfully.',
            'data' => $bio
        ]);
    }
    public function gallery(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|exists:doctors,id',
            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gallery = PujariGallery::firstOrNew(['pujari_id' => $request->pujari_id]);

        $existing = json_decode($gallery->gallery_images ?? '[]', true);
        $new = [];

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $file) {
                $filename = 'gallery_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/pujari'), $filename);
                $new[] = $filename;
            }
        }

        $gallery->gallery_images = json_encode(array_merge($existing, $new));
        $gallery->pujari_id = $request->pujari_id;
        $gallery->save();

        return response()->json([
            'status' => true,
            'message' => 'Gallery saved/updated successfully.',
            'data' => $gallery
        ]);
    }

    public function awards(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|exists:doctors,id',
            'certifications_awards.*' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $award = PujariAward::firstOrNew(['pujari_id' => $request->pujari_id]);

        $existing = json_decode($award->certifications_awards ?? '[]', true);
        $new = [];

        $counter = count($existing) + 1;

        if ($request->hasFile('certifications_awards')) {
            foreach ($request->file('certifications_awards') as $file) {
                $ext = $file->getClientOriginalExtension();
                $filename = 'awards' . $counter . '.' . $ext;

                while (file_exists(public_path('uploads/pujari' . $filename))) {
                    $counter++;
                    $filename = 'awards' . $counter . '.' . $ext;
                }

                $file->move(public_path('uploads/pujari'), $filename);
                $new[] = $filename;
                $counter++;
            }
        }

        $award->certifications_awards = json_encode(array_merge($existing, $new));
        $award->pujari_id = $request->pujari_id;
        $award->save();

        return response()->json([
            'status' => true,
            'message' => 'Awards save successfully.',
            'data' => $award
        ]);
    }


    public function getBankDetailsApi($pujari_id)
    {
        $bank = PujariBankDetail::where('pujari_id', $pujari_id)->first();

        return response()->json([
            'status' => true,
            'message' => 'fetch success',
            'data' => $bank
        ]);
    }
    public function getBioApi($pujari_id)
    {
        $bio = PujariBio::where('pujari_id', $pujari_id)->first();

        return response()->json([
            'status' => true,
            'message' => 'fetch success',
            'data' => $bio
        ]);
    }

    public function getGalleryApi($pujari_id)
    {
        $gallery = PujariGallery::where('pujari_id', $pujari_id)->first();

        if ($gallery && $gallery->gallery_images) {
            $gallery->gallery_images = array_map(function ($img) {
                return asset('uploads/pujari/' . $img);
            }, json_decode($gallery->gallery_images, true));
        }

        return response()->json([
            'status' => true,
            'message' => 'fetch success',
            'data' => $gallery
        ]);
    }

    public function getAwardsApi($pujari_id)
    {
        $awards = PujariAward::where('pujari_id', $pujari_id)->first();

        if ($awards && $awards->certifications_awards) {
            $awards->certifications_awards = array_map(function ($img) {
                return asset('uploads/pujari/' . $img);
            }, json_decode($awards->certifications_awards, true));
        }

        return response()->json([
            'status' => true,
            'message' => 'fetch success',
            'status' => $awards
        ]);
    }
    public function deleteGalleryImage(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'filename' => 'required|string',
        ]);

        $gallery = \App\Models\PujariGallery::find($request->id);
        if (!$gallery) {
            return response()->json(['success' => false, 'message' => 'Gallery not found']);
        }

        $images = json_decode($gallery->gallery_images ?? '[]', true);

        if (($index = array_search($request->filename, $images)) !== false) {
            $path = public_path('uploads/pujarigallery/' . $request->filename);
            if (file_exists($path)) {
                unlink($path);
            }

            unset($images[$index]);
            $gallery->gallery_images = json_encode(array_values($images));
            $gallery->save();

            return response()->json(['status' => true, 'message' => 'Image deleted successfully']);
        }

        return response()->json(['status' => false, 'message' => 'Image not found']);
    }



    public function galleryimagedelete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'filename' => 'required|string',
        ]);

        $gallery = \App\Models\PujariGallery::where('pujari_id', $request->id)->first();

        if (!$gallery) {
            return response()->json([
                'status' => false,
                'message' => 'Gallery not found.',
            ], 404);
        }

        $images = json_decode($gallery->gallery_images ?? '[]', true);

        if (!in_array($request->filename, $images)) {
            return response()->json([
                'status' => false,
                'message' => 'Image not found in record.',
            ], 404);
        }

        $path = public_path('uploads/pujarigallery/' . $request->filename);
        if (file_exists($path)) {
            unlink($path);
        }

        $images = array_values(array_filter($images, function ($img) use ($request) {
            return $img !== $request->filename;
        }));

        $gallery->gallery_images = json_encode($images);
        $gallery->save();

        return response()->json([
            'status' => true,
            'message' => 'Image deleted successfully.',
        ]);
    }


    public function likePujari(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required',
            'user_id' => 'required|exists:users,id',
        ]);

        $exists = DB::table('pujari_likes')
            ->where('pujari_id', $request->pujari_id)
            ->where('user_id', $request->user_id)
            ->exists();

        if (!$exists) {
            DB::table('pujari_likes')->insert([
                'pujari_id' => $request->pujari_id,
                'user_id' => $request->user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Like saved successfully',
            ], 200);
        } else {
            DB::table('pujari_likes')
                ->where('pujari_id', $request->pujari_id)
                ->where('user_id', $request->user_id)
                ->delete();
            return response()->json([
                'status' => true,
                'message' => 'successfully Deleted '
            ]);
        }

    }

    public function unlikePujari(Request $request)
    {
        $request->validate([
            'pujari_id' => 'required|integer',
            'user_id' => 'required|integer',
        ]);

        $deleted = DB::table('likes')
            ->where('pujari_id', $request->pujari_id)
            ->where('user_id', $request->user_id)
            ->delete();

        return response()->json([
            'status' => $deleted ? true : false,
            'message' => $deleted ? 'Unliked successfully.' : 'No like found.',
        ]);
    }

    public function getLikedUsers($id)
    {
        $likedUserIds = DB::table('pujari_likes')
            ->where('pujari_id', $id)
            ->pluck('user_id');

        $users = DB::table('users')
            ->whereIn('id', $likedUserIds)
            ->select('id', 'fullname', 'phone_number', 'profile_image')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $users
        ]);
    }


}
