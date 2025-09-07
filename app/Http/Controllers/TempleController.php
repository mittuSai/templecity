<?php

namespace App\Http\Controllers;

use App\Models\AdminstrationTeam;
use App\Models\Deity;
use App\Models\Temple;
use App\Models\TempleAmenities;
use App\Models\TempleImage;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class TempleController extends Controller
{
    public function temple()
    {
        $allTemples     = Temple::with('images')->get();
        $approvedTemples = Temple::with('images')->where('status', 'approved')->get();
        $pendingTemples  = Temple::with('images')->where('status', 'pending')->get();
        $bannedTemples   = Temple::with('images')->where('status', 'banned')->get();

        return view('temples', compact(
            'allTemples',
            'approvedTemples',
            'pendingTemples',
            'bannedTemples'
        ));
    }

    function fetchAllTemplesList(Request $request)
    {
        $totalData = Temple::count();
        $rows = Temple::orderBy('id', 'DESC')->get();

        $result = $rows;

        $columns = array(
            0 => 'id',
            1 => 'temple_name',
            2 => 'location',
            3 => 'landmark',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')] ?? 'id';
        $dir = $request->input('order.0.dir') ?? 'DESC';

        $totalFiltered = $totalData;
        if (empty($request->input('search.value'))) {
            $result = Temple::offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $result = Temple::where(function ($query) use ($search) {
                $query->Where('temple_name', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%")
                    ->orWhere('landmark', 'LIKE', "%{$search}%");
            })->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            $totalFiltered = Temple::where(function ($query) use ($search) {
                $query->Where('temple_name', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%")
                    ->orWhere('landmark', 'LIKE', "%{$search}%");
            })->count();
        }

        $data = array();
        foreach ($result as $item) {
            // temple image
            if ($item->images->count() > 0) {
                $image = '<img src="' . asset('storage/' . $item->images->first()->image_path) . '" width="50" height="50">';
            } else {
                $image = '<img src="http://placehold.jp/150x150.png" width="50" height="50">';
            }

            // status badge
            $status = "";
            if ($item->status == "pending") {
                $status = '<span class="badge bg-warning text-white">Pending</span>';
            }
            if ($item->status == "approved") {
                $status = '<span class="badge bg-success text-white">Approved</span>';
            }
            if ($item->status == "banned") {
                $status = '<span class="badge bg-danger text-white">Banned</span>';
            }

            // actions
            $action = '
                <a href="' . route('temples.show', $item->id) . '" class="mr-2 btn btn-info text-white">View</a>
                <a href="' . route('temples.edit', $item->id) . '" class="mr-2 btn btn-warning text-white">Edit</a>
                <form action="' . route('temples.destroy', $item->id) . '" method="POST" style="display:inline;">
                    ' . csrf_field() . method_field("DELETE") . '
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            ';

            $data[] = array(
                $image,
                $item->temple_name,
                $item->location,
                $item->landmark,
                $status,
                $item->opening_time . ' - ' . $item->closing_time,
                $action,
            );
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => $totalFiltered,
            "data" => $data
        );

        echo json_encode($json_data);
        exit();
    }

    function fetchPendingTemplesList(Request $request)
    {
        return $this->fetchByStatus($request, 'pending');
    }

    function fetchApprovedTemplesList(Request $request)
    {
        return $this->fetchByStatus($request, 'approved');
    }

    function fetchBannedTemplesList(Request $request)
    {
        return $this->fetchByStatus($request, 'banned');
    }

    private function fetchByStatus(Request $request, $status)
    {
        $totalData = Temple::where('status', $status)->count();
        $rows = Temple::where('status', $status)->orderBy('id', 'DESC')->get();

        $result = $rows;

        $columns = array(
            0 => 'id',
            1 => 'temple_name',
            2 => 'location',
            3 => 'landmark',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')] ?? 'id';
        $dir = $request->input('order.0.dir') ?? 'DESC';

        $totalFiltered = $totalData;
        if (empty($request->input('search.value'))) {
            $result = Temple::where('status', $status)->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $result = Temple::where('status', $status)->where(function ($query) use ($search) {
                $query->Where('temple_name', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%")
                    ->orWhere('landmark', 'LIKE', "%{$search}%");
            })->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            $totalFiltered = Temple::where('status', $status)->where(function ($query) use ($search) {
                $query->Where('temple_name', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%")
                    ->orWhere('landmark', 'LIKE', "%{$search}%");
            })->count();
        }

        $data = array();
        foreach ($result as $item) {
            // image
            if ($item->images->count() > 0) {
                $image = '<img src="' . asset('storage/' . $item->images->first()->image_path) . '" width="50" height="50">';
            } else {
                $image = '<img src="http://placehold.jp/150x150.png" width="50" height="50">';
            }

            // status
            $statusHtml = "";
            if ($item->status == "pending") {
                $statusHtml = '<span class="badge bg-warning text-white">Pending</span>';
            }
            if ($item->status == "approved") {
                $statusHtml = '<span class="badge bg-success text-white">Approved</span>';
            }
            if ($item->status == "banned") {
                $statusHtml = '<span class="badge bg-danger text-white">Banned</span>';
            }

            // action
            $action = '
                <a href="' . route('temples.show', $item->id) . '" class="mr-2 btn btn-info text-white">View</a>
                <a href="' . route('temples.edit', $item->id) . '" class="mr-2 btn btn-warning text-white">Edit</a>
                <form action="' . route('temples.destroy', $item->id) . '" method="POST" style="display:inline;">
                    ' . csrf_field() . method_field("DELETE") . '
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            ';

            $data[] = array(
                $image,
                $item->temple_name,
                $item->location,
                $item->landmark,
                $statusHtml,
                $item->opening_time . ' - ' . $item->closing_time,
                $action,
            );
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => $totalFiltered,
            "data" => $data
        );

        echo json_encode($json_data);
        exit();
    }


    // public function show($id)
    // {
    //     $temple = Temple::with(['images','puja', 'donations', 'services', 'amenities', 'deity'])->findOrFail($id);

    //     return view('viewTemple', compact('temple'));
    // }
    public function show($id, Request $request)
    {
        $temple = Temple::with(['images', 'puja', 'donations', 'services', 'amenities', 'deity','team'])->findOrFail($id);

        $activeTab = $request->get('tab', 'images'); // default to images

        $pujas = $temple->puja()->paginate(5, ['*'], 'pujas_page')->appends(['tab' => 'pujas']);
        $donations = $temple->donations()->paginate(5, ['*'], 'donations_page')->appends(['tab' => 'donations']);
        $services = $temple->services()->paginate(5, ['*'], 'services_page')->appends(['tab' => 'services']);
        $amenities = $temple->amenities()->paginate(5, ['*'], 'amenities_page')->appends(['tab' => 'amenities']);
        $deity = $temple->deity()->paginate(5, ['*'], 'deity_page')->appends(['tab' => 'deity']);
        $team = $temple->team()->paginate(5, ['*'], 'team_page')->appends(['tab' => 'team']);

        return view('viewTemple', compact('temple', 'pujas', 'donations', 'services', 'amenities', 'deity','team', 'activeTab'))
            ->with('image', $temple->images);
    }


    public function edit($id)
    {
        $temple = Temple::with('images')->findOrFail($id);
        return view('editTemple', compact('temple'));
    }

    public function update(Request $request, $id)
    {
       
        $temple = Temple::with('images')->findOrFail($id);

        // ✅ Validation
        $validated = $request->validate([
            'temple_name'            => 'required|string|max:255',
            'tagline'                => 'nullable|string|max:255',
            'location'               => 'required|string|max:255',
            'landmark'               => 'nullable|string|max:255',
            'history_significance'   => 'nullable|string',
            'rituals'                => 'nullable|string',
            'opening_time'           => 'required|date_format:H:i:s',
            'closing_time'           => 'required|date_format:H:i:s|after:opening_time',
            'trust_info'             => 'nullable|string',
            'facilities_guidelines'  => 'nullable|string',
            'how_to_reach'           => 'nullable|string',
            'status'                 => 'in:pending,approved,banned',

            // ✅ Images Validation
            'temple_images'   => 'sometimes|array|max:4',
            'temple_images.*' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:5120',
        ], [
            'temple_images.max'     => 'You can upload up to 4 images only.',
            'temple_images.*.max'   => 'Each image must not exceed 5MB.',
        ]);

        // ✅ Update Temple details
        $temple->update([
            'temple_name'           => $validated['temple_name'],
            'tagline'               => $validated['tagline'] ?? null,
            'location'              => $validated['location'],
            'landmark'              => $validated['landmark'] ?? null,
            'history_significance'  => $validated['history_significance'] ?? null,
            'rituals'               => $validated['rituals'] ?? null,
            'opening_time'          => $validated['opening_time'],
            'closing_time'          => $validated['closing_time'],
            'trust_info'            => $validated['trust_info'] ?? null,
            'facilities_guidelines' => $validated['facilities_guidelines'] ?? null,
            'how_to_reach'          => $validated['how_to_reach'] ?? null,
            'status'                => $validated['status'] ?? 'pending',
        ]);

        // ✅ Handle Images (update only if new files uploaded)
        if ($request->hasFile('temple_images')) {
            foreach ($request->file('temple_images') as $index => $file) {
                if ($file) {
                    // Delete old image if exists at this slot
                    $oldImage = $temple->images[$index] ?? null;
                    if ($oldImage) {
                        Storage::disk('public')->delete($oldImage->image_path);
                        $oldImage->delete();
                    }

                    // Store new image
                    $path = $file->store('temple_images', 'public');
                    $temple->images()->create([
                        'image_path' => $path,
                    ]);
                }
            }
        }

        return redirect()->route('temples')
            ->with('success', 'Temple updated successfully with images.');
    }




    public function add()
    {

        return view('add_temple');
    }
    public function store(Request $request)
    {
        // ✅ Validation
        $validated = $request->validate([
            'temple_name'            => 'required|string|max:255',
            'tagline'                => 'nullable|string|max:255',
            'location'               => 'required|string|max:255',
            'landmark'               => 'nullable|string|max:255',
            'history_significance'   => 'nullable|string',
            'rituals'                => 'nullable|string',
            'opening_time'           => 'required|date_format:H:i',
            'closing_time'           => 'required|date_format:H:i|after:opening_time',
            'trust_info'             => 'nullable|string',
            'facilities_guidelines'  => 'nullable|string',
            'how_to_reach'           => 'nullable|string',
            'status'                 => 'in:pending,approved,banned', // default control

            'temple_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB per file
        ]);


        $temple = Temple::create($validated);

        if ($request->hasFile('temple_images')) {
            foreach ($request->file('temple_images') as $image) {
                $path = $image->store('temples', 'public'); // stores in storage/app/public/temples
                TempleImage::create([
                    'temple_id'   => $temple->id,
                    'image_path'  => $path,
                ]);
            }
        }

        return redirect()->route('temples')
            ->with('success', 'Temple added successfully!');
    }
    public function changeStatus(Request $request, $id)
    {
        // Find temple
        $temple = Temple::findOrFail($id);

        
        $allowedStatuses = ['pending', 'approved', 'banned'];

        // Get requested status
        $status = $request->input('status');

        // If status is valid use it, else default to pending
        $temple->status = in_array($status, $allowedStatuses) ? $status : 'pending';

        // Save update
        $temple->save();

        return response()->json([
            'status' => true,
            'message' => 'Temple status updated successfully',
            'data' => $temple
        ], 200);
    }

    public function destroy($id)
    {
        $temple = Temple::findOrFail($id);
        $temple->delete();

        return redirect()->route('temples')->with('success', 'Temple deleted successfully.');
    }

    // deity functions

    // Show add deity form
    public function addDeityForm($temple_id)
    {
        $temple = Temple::findOrFail($temple_id);
        return view('addEditDeity', compact('temple'));
    }

    // Store deity
    public function storeDeity(Request $request, $temple_id)
    {
        $request->validate([
            'deity_name' => 'required|string|max:255',
            'deity_info' => 'required|string|max:255',
            'about'      => 'nullable|string',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('deities', 'public');
        }

        Deity::create([
            'temple_id'  => $temple_id,
            'deity_name' => $request->deity_name,
            'deity_info' => $request->deity_info,
            'about'      => $request->about,
            'image'      => $imagePath,
        ]);

        return redirect()->route('temples.show', $temple_id)->with('success', 'Deity added successfully.');
    }

    // Edit deity form
    public function editDeity($id)
    {
        $deity = Deity::findOrFail($id);
      
        return view('addEditDeity', compact('deity'));
    }

    // Update deity
    public function updateDeity(Request $request, $id)
    {
        $deity = Deity::findOrFail($id);

        $request->validate([
            'deity_name' => 'required|string|max:255',
            'deity_info' => 'required|string|max:255',
            'about'      => 'nullable|string',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $deity->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('deities', 'public');
        }

        $deity->update([
            'deity_name' => $request->deity_name,
            'deity_info' => $request->deity_info,
            'about'      => $request->about,
            'image'      => $imagePath,
        ]);

        return redirect()->route('temples.show', $deity->temple_id)->with('success', 'Deity updated successfully.');
    }

    // Delete deity
    public function deleteDeity($id)
    {
        $deity = Deity::findOrFail($id);
        $temple_id = $deity->temple_id;
        $deity->delete();

        return redirect()->route('temples.show', $temple_id)->with('success', 'Deity deleted successfully.');
    }

    //amenities 
    public function amenitiesStore(Request $request, Temple $temple)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $amenity = $temple->amenities()->create(['name' => $request->name]);
        return response()->json($amenity);
    }

    public function amenitiesUpdate(Request $request, TempleAmenities $TempleAmenities)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $TempleAmenities->update(['name' => $request->name]);
        return response()->json($TempleAmenities);
    }

    public function amenitiesDestroy(TempleAmenities $TempleAmenities)
    {
        $TempleAmenities->delete();
        return response()->json(['success' => true]);
    }



    //adminstration team


    /**
     * Show Add Team Member Form
     */
    public function addTeam($templeId)
    {
        $temple = Temple::findOrFail($templeId);
        return view('addEditAdminstrationTeam', compact('temple'));
        
    }

    /**
     * Store New Team Member
     */
    public function storeTeam(Request $request, $templeId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'about' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $team = new AdminstrationTeam();
        $team->temple_id = $templeId;
        $team->name = $validated['name'];
        $team->position = $validated['position'];
        $team->about = $validated['about'] ?? null;

        if ($request->hasFile('image')) {
            $team->image = $request->file('image')->store('uploads/teams', 'public');
        }

        $team->save();

        return redirect()->route('temples.show', $templeId)
            ->with('success', 'Team member added successfully.');
    }

    /**
     * Show Edit Team Form
     */
    public function editTeam($id)
    {
        $team = AdminstrationTeam::findOrFail($id);
        return view('addEditAdminstrationTeam', compact('team'));
    }

    /**
     * Update Team Member
     */
    public function updateTeam(Request $request, $id)
    {
        $team = AdminstrationTeam::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'about' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $team->name = $validated['name'];
        $team->position = $validated['position'];
        $team->about = $validated['about'] ?? null;

        if ($request->hasFile('image')) {
            if ($team->image && Storage::disk('public')->exists($team->image)) {
                Storage::disk('public')->delete($team->image);
            }
            $team->image = $request->file('image')->store('uploads/teams', 'public');
        }

        $team->save();

        return redirect()->route('temples.show', $team->temple_id)
            ->with('success', 'Team member updated successfully.');
    }

    /**
     * Delete Team Member
     */
    public function deleteTeam($id)
    {
        $team = AdminstrationTeam::findOrFail($id);

        if ($team->image && Storage::disk('public')->exists($team->image)) {
            Storage::disk('public')->delete($team->image);
        }

        $team->delete();

        return redirect()->route('temples.show', $team->temple_id)
            ->with('success', 'Team member deleted successfully.');
    }
}
