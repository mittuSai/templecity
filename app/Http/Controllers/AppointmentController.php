<?php

namespace App\Http\Controllers;

use App\Models\AddedPatients;
use App\Models\AppointmentDocs;
use App\Models\Appointments;
use App\Models\Constants;
use App\Models\Coupons;
use App\Models\DoctorEarningHistory;
use App\Models\DoctorNotifications;
use App\Models\DoctorPayoutHistory;
use App\Models\DoctorReviews;
use App\Models\Doctors;
use App\Models\DoctorWalletStatements;
use App\Models\GlobalFunction;
use App\Models\GlobalSettings;
use App\Models\PlatformData;
use App\Models\PlatformEarningHistory;
use App\Models\Prescriptions;
use App\Models\UserNotification;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use PhpParser\Comment\Doc;
use function PHPUnit\Framework\isEmpty;

class AppointmentController extends Controller
{
    //
    function fetchAcceptedPendingAppointmentsOfDoctorByDate(Request $request)
    {
        $rules = [
            'doctor_id' => 'required',
            'date' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $doctor = Doctors::where('id', $request->doctor_id)->first();
        if ($doctor == null) {
            return response()->json(['status' => false, 'message' => "Doctor doesn't exists!"]);
        }
        $appointments = Appointments::where('doctor_id', $request->doctor_id)
            ->where('date', $request->date)
            ->whereIn('status', [Constants::orderPlacedPending, Constants::orderAccepted])
            ->with(['user'])
            ->get();

        return GlobalFunction::sendDataResponse(true, 'Bookings fetched successfully', $appointments);
    }

    function viewAppointment($id)
    {
        $item = Appointments::where('id', $id)
            ->with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating'])
            ->first();

        $settings = GlobalSettings::first();

        // Generating Rating Bar
        $starDisabled = '<i class="fas fa-star starDisabled"></i>';
        $starActive = '<i class="fas fa-star starActive"></i>';

        $ratingBar = '';
        if ($item->rating != null) {
            for ($i = 0; $i < 5; $i++) {
                if ($item->rating->rating > $i) {
                    $ratingBar = $ratingBar . $starActive;
                } else {
                    $ratingBar = $ratingBar . $starDisabled;
                }
            }
        }
        // Having json object of appointment summary
        $orderSummary = json_decode($item->order_summary, true);
        $prescription = null;
        if ($item->prescription != null) {
            $prescription = json_decode($item->prescription->medicine, true);
        }

        return view('viewAppointment', [
            'appointment' => $item,
            'ratingBar' => $ratingBar,
            'settings' => $settings,
            'orderSummary' => $orderSummary,
            'prescription' => $prescription,
        ]);
    }
    function fetchDeclinedAppointmentsList(Request $request)
    {
        $totalData =  Appointments::where('status', Constants::orderDeclined)->count();
        $rows = Appointments::where('status', Constants::orderDeclined)->orderBy('id', 'DESC')->get();
        $settings = GlobalSettings::first();

        $result = $rows;

        $columns = array(
            0 => 'id',
            1 => 'fullname',
            2 => 'identity',
            3 => 'username',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $totalFiltered = $totalData;
        if (empty($request->input('search.value'))) {
            $result = Appointments::where('status', Constants::orderDeclined)->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $result =  Appointments::where('status', Constants::orderDeclined)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            $totalFiltered = Appointments::where('status', Constants::orderDeclined)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->count();
        }
        $data = array();
        foreach ($result as $item) {


            $doctor = "";
            if ($item->doctor != null) {
                $doctor = '<a href="' . route('viewDoctorProfile', $item->doctor->id) . '"><span class="badge bg-primary text-white">' . $item->doctor->name . '</span></a>';
            }
            $user = "";
            if ($item->user != null) {
                $user = '<a href="' . route('viewUserProfile', $item->user->id) . '"><span class="badge bg-primary text-white">' . $item->user->fullname . '</span></a>';
            }

            $view = '<a href="' . route('viewAppointment', $item->id) . '" class="mr-2 btn btn-info text-white " rel=' . $item->id . ' >' . __("View") . '</a>';

            $status = GlobalFunction::returnAppointmentStatus($item->status);

            $action = $view;

            $dateTime =  $item->date . '<br>' . GlobalFunction::formateTimeString($item->time);
            $payableAmount = $settings->currency . $item->payable_amount;

            $data[] = array(
                $item->appointment_number,
                $user,
                $doctor,
                $status,
                $dateTime,
                $settings->currency . $item->service_amount,
                $settings->currency . $item->discount_amount,
                $settings->currency . $item->subtotal,
                $settings->currency . $item->total_tax_amount,
                $payableAmount,
                $item->created_at->format('d M, Y'),
                $action,
            );
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => $totalFiltered,
            "data"            => $data
        );
        echo json_encode($json_data);
        exit();
    }
    function fetchCancelledAppointmentsList(Request $request)
    {
        $totalData =  Appointments::where('status', Constants::orderCancelled)->count();
        $rows = Appointments::where('status', Constants::orderCancelled)->orderBy('id', 'DESC')->get();
        $settings = GlobalSettings::first();

        $result = $rows;

        $columns = array(
            0 => 'id',
            1 => 'fullname',
            2 => 'identity',
            3 => 'username',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $totalFiltered = $totalData;
        if (empty($request->input('search.value'))) {
            $result = Appointments::where('status', Constants::orderCancelled)->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $result =  Appointments::where('status', Constants::orderCancelled)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            $totalFiltered = Appointments::where('status', Constants::orderCancelled)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->count();
        }
        $data = array();
        foreach ($result as $item) {


            $doctor = "";
            if ($item->doctor != null) {
                $doctor = '<a href="' . route('viewDoctorProfile', $item->doctor->id) . '"><span class="badge bg-primary text-white">' . $item->doctor->name . '</span></a>';
            }
            $user = "";
            if ($item->user != null) {
                $user = '<a href="' . route('viewUserProfile', $item->user->id) . '"><span class="badge bg-primary text-white">' . $item->user->fullname . '</span></a>';
            }

            $view = '<a href="' . route('viewAppointment', $item->id) . '" class="mr-2 btn btn-info text-white " rel=' . $item->id . ' >' . __("View") . '</a>';

            $status = GlobalFunction::returnAppointmentStatus($item->status);

            $action = $view;

            $dateTime =  $item->date . '<br>' . GlobalFunction::formateTimeString($item->time);
            $payableAmount = $settings->currency . $item->payable_amount;

            $data[] = array(
                $item->appointment_number,
                $user,
                $doctor,
                $status,
                $dateTime,
                $settings->currency . $item->service_amount,
                $settings->currency . $item->discount_amount,
                $settings->currency . $item->subtotal,
                $settings->currency . $item->total_tax_amount,
                $payableAmount,
                $item->created_at->format('d M, Y'),
                $action,
            );
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => $totalFiltered,
            "data"            => $data
        );
        echo json_encode($json_data);
        exit();
    }
    function fetchCompletedAppointmentsList(Request $request)
    {
        $totalData =  Appointments::where('status', Constants::orderCompleted)->count();
        $rows = Appointments::where('status', Constants::orderCompleted)->orderBy('id', 'DESC')->get();
        $settings = GlobalSettings::first();

        $result = $rows;

        $columns = array(
            0 => 'id',
            1 => 'fullname',
            2 => 'identity',
            3 => 'username',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $totalFiltered = $totalData;
        if (empty($request->input('search.value'))) {
            $result = Appointments::where('status', Constants::orderCompleted)->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $result =  Appointments::where('status', Constants::orderCompleted)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            $totalFiltered = Appointments::where('status', Constants::orderCompleted)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->count();
        }
        $data = array();
        foreach ($result as $item) {


            $doctor = "";
            if ($item->doctor != null) {
                $doctor = '<a href="' . route('viewDoctorProfile', $item->doctor->id) . '"><span class="badge bg-primary text-white">' . $item->doctor->name . '</span></a>';
            }
            $user = "";
            if ($item->user != null) {
                $user = '<a href="' . route('viewUserProfile', $item->user->id) . '"><span class="badge bg-primary text-white">' . $item->user->fullname . '</span></a>';
            }

            $view = '<a href="' . route('viewAppointment', $item->id) . '" class="mr-2 btn btn-info text-white " rel=' . $item->id . ' >' . __("View") . '</a>';

            $status = GlobalFunction::returnAppointmentStatus($item->status);

            $action = $view;

            $dateTime =  $item->date . '<br>' . GlobalFunction::formateTimeString($item->time);
            $payableAmount = $settings->currency . $item->payable_amount;

            $data[] = array(
                $item->appointment_number,
                $user,
                $doctor,
                $status,
                $dateTime,
                $settings->currency . $item->service_amount,
                $settings->currency . $item->discount_amount,
                $settings->currency . $item->subtotal,
                $settings->currency . $item->total_tax_amount,
                $payableAmount,
                $item->created_at->format('d M, Y'),
                $action,
            );
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => $totalFiltered,
            "data"            => $data
        );
        echo json_encode($json_data);
        exit();
    }
    function fetchAcceptedAppointmentsList(Request $request)
    {
        $totalData =  Appointments::where('status', Constants::orderAccepted)->count();
        $rows = Appointments::where('status', Constants::orderAccepted)->orderBy('id', 'DESC')->get();
        $settings = GlobalSettings::first();

        $result = $rows;

        $columns = array(
            0 => 'id',
            1 => 'fullname',
            2 => 'identity',
            3 => 'username',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $totalFiltered = $totalData;
        if (empty($request->input('search.value'))) {
            $result = Appointments::where('status', Constants::orderAccepted)->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $result =  Appointments::where('status', Constants::orderAccepted)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            $totalFiltered = Appointments::where('status', Constants::orderAccepted)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->count();
        }
        $data = array();
        foreach ($result as $item) {


            $doctor = "";
            if ($item->doctor != null) {
                $doctor = '<a href="' . route('viewDoctorProfile', $item->doctor->id) . '"><span class="badge bg-primary text-white">' . $item->doctor->name . '</span></a>';
            }
            $user = "";
            if ($item->user != null) {
                $user = '<a href="' . route('viewUserProfile', $item->user->id) . '"><span class="badge bg-primary text-white">' . $item->user->fullname . '</span></a>';
            }

            $view = '<a href="' . route('viewAppointment', $item->id) . '" class="mr-2 btn btn-info text-white " rel=' . $item->id . ' >' . __("View") . '</a>';

            $status = GlobalFunction::returnAppointmentStatus($item->status);

            $action = $view;

            $dateTime =  $item->date . '<br>' . GlobalFunction::formateTimeString($item->time);
            $payableAmount = $settings->currency . $item->payable_amount;

            $data[] = array(
                $item->appointment_number,
                $user,
                $doctor,
                $status,
                $dateTime,
                $settings->currency . $item->service_amount,
                $settings->currency . $item->discount_amount,
                $settings->currency . $item->subtotal,
                $settings->currency . $item->total_tax_amount,
                $payableAmount,
                $item->created_at->format('d M, Y'),
                $action,
            );
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => $totalFiltered,
            "data"            => $data
        );
        echo json_encode($json_data);
        exit();
    }
    function fetchPendingAppointmentsList(Request $request)
    {
        $totalData =  Appointments::where('status', Constants::orderPlacedPending)->count();
        $rows = Appointments::where('status', Constants::orderPlacedPending)->orderBy('id', 'DESC')->get();
        $settings = GlobalSettings::first();

        $result = $rows;

        $columns = array(
            0 => 'id',
            1 => 'fullname',
            2 => 'identity',
            3 => 'username',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $totalFiltered = $totalData;
        if (empty($request->input('search.value'))) {
            $result = Appointments::where('status', Constants::orderPlacedPending)->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $result =  Appointments::where('status', Constants::orderPlacedPending)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            $totalFiltered = Appointments::where('status', Constants::orderPlacedPending)->where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->count();
        }
        $data = array();
        foreach ($result as $item) {


            $doctor = "";
            if ($item->doctor != null) {
                $doctor = '<a href="' . route('viewDoctorProfile', $item->doctor->id) . '"><span class="badge bg-primary text-white">' . $item->doctor->name . '</span></a>';
            }
            $user = "";
            if ($item->user != null) {
                $user = '<a href="' . route('viewUserProfile', $item->user->id) . '"><span class="badge bg-primary text-white">' . $item->user->fullname . '</span></a>';
            }

            $view = '<a href="' . route('viewAppointment', $item->id) . '" class="mr-2 btn btn-info text-white " rel=' . $item->id . ' >' . __("View") . '</a>';

            $status = GlobalFunction::returnAppointmentStatus($item->status);

            $action = $view;

            $dateTime =  $item->date . '<br>' . GlobalFunction::formateTimeString($item->time);
            $payableAmount = $settings->currency . $item->payable_amount;

            $data[] = array(
                $item->appointment_number,
                $user,
                $doctor,
                $status,
                $dateTime,
                $settings->currency . $item->service_amount,
                $settings->currency . $item->discount_amount,
                $settings->currency . $item->subtotal,
                $settings->currency . $item->total_tax_amount,
                $payableAmount,
                $item->created_at->format('d M, Y'),
                $action,
            );
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => $totalFiltered,
            "data"            => $data
        );
        echo json_encode($json_data);
        exit();
    }
    function fetchAllAppointmentsList(Request $request)
    {
        $totalData =  Appointments::count();
        $rows = Appointments::orderBy('id', 'DESC')->get();
        $settings = GlobalSettings::first();

        $result = $rows;

        $columns = array(
            0 => 'id',
            1 => 'fullname',
            2 => 'identity',
            3 => 'username',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $totalFiltered = $totalData;
        if (empty($request->input('search.value'))) {
            $result = Appointments::offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $result =  Appointments::where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            $totalFiltered = Appointments::where(function ($query) use ($search) {
                $query->Where('appointment_number', 'LIKE', "%{$search}%")
                    ->orWhere('payable_amount', 'LIKE', "%{$search}%");
            })->count();
        }
        $data = array();
        foreach ($result as $item) {

            $doctor = "";
            if ($item->doctor != null) {
                $doctor = '<a href="' . route('viewDoctorProfile', $item->doctor->id) . '"><span class="badge bg-primary text-white">' . $item->doctor->name . '</span></a>';
            }
            $user = "";
            if ($item->user != null) {
                $user = '<a href="' . route('viewUserProfile', $item->user->id) . '"><span class="badge bg-primary text-white">' . $item->user->fullname . '</span></a>';
            }

            $view = '<a href="' . route('viewAppointment', $item->id) . '" class="mr-2 btn btn-info text-white " rel=' . $item->id . ' >' . __("View") . '</a>';

            $status = GlobalFunction::returnAppointmentStatus($item->status);

            $action = $view;

            $dateTime =  $item->date . '<br>' . GlobalFunction::formateTimeString($item->time);
            $payableAmount = $settings->currency . $item->payable_amount;

            $data[] = array(
                $item->appointment_number,
                $user,
                $doctor,
                $status,
                $dateTime,
                $settings->currency . $item->service_amount,
                $settings->currency . $item->discount_amount,
                $settings->currency . $item->subtotal,
                $settings->currency . $item->total_tax_amount,
                $payableAmount,
                $item->created_at->format('d M, Y'),
                $action,
            );
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => $totalFiltered,
            "data"            => $data
        );
        echo json_encode($json_data);
        exit();
    }

    function appointments(Request $request)
    {
        return view('appointments');
    }


    function fetchMyAppointments(Request $request)
    {
        $rules = [
            'user_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $user = Users::find($request->user_id);
        if ($user == null) {
            return response()->json(['status' => false, 'message' => "User doesn't exists!"]);
        }


        $result = Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating'])
            ->Where('user_id', $request->user_id)
            ->orderBy('id', 'DESC')
            ->get();

        foreach ($result as $appointment) {
            $appointment->previous_appointments =
                Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating'])
                ->Where('user_id', $request->user_id)
                ->Where('doctor_id', $appointment->doctor_id)
                ->WhereNotIn('id', [$appointment->id])
                ->WhereIn('status', [Constants::orderCompleted, Constants::orderCancelled, Constants::orderDeclined])
                ->get();
        }

        return GlobalFunction::sendDataResponse(true, 'data fetched successfully', $result);
    }
    function fetchMyPrescriptions(Request $request)
    {
        $rules = [
            'user_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $user = Users::find($request->user_id);
        if ($user == null) {
            return response()->json(['status' => false, 'message' => "User doesn't exists!"]);
        }

        $items = Prescriptions::with(['user', 'appointment', 'appointment.doctor'])
            ->where('user_id', $user->id)
            ->orderBy('id', 'DESC')
            ->get();

        return GlobalFunction::sendDataResponse(true, 'data fetched successfully', $items);
    }

    function addRating(Request $request)
    {
        $rules = [
            'appointment_id' => 'required',
            'user_id' => 'required',
            'comment' => 'required',
            'rating' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $appointment = Appointments::where('id', $request->appointment_id)
            ->with(['user', 'patient', 'doctor', 'documents', 'rating', 'prescription'])
            ->first();
        if ($appointment == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment does not exists!');
        }
        if ($appointment->user_id != $request->user_id) {
            return response()->json(['status' => false, 'message' => "This appointment doesn't belong to this user"]);
        }
        if ($appointment->status != Constants::orderCompleted) {
            return response()->json(['status' => false, 'message' => "This appointment is not yet completed to rate!"]);
        }
        if ($appointment->is_rated == 1) {
            return response()->json(['status' => false, 'message' => "This appointment has been rated already!"]);
        }

        // Add rating
        $review = new DoctorReviews();
        $review->user_id = $appointment->user_id;
        $review->doctor_id = $appointment->doctor_id;
        $review->appointment_id = $appointment->id;
        $review->rating = $request->rating;
        $review->comment = GlobalFunction::cleanString($request->comment);
        $review->save();

        $appointment->is_rated = 1;
        $appointment->save();

        $doctor = $review->doctor;
        $doctor->rating = $doctor->avgRating();
        $doctor->save();

        $appointment = Appointments::where('id', $request->appointment_id)
            ->with(['user', 'patient', 'doctor', 'documents', 'rating', 'prescription'])
            ->first();

        return GlobalFunction::sendDataResponse(true, 'appointment rated successfully!', $appointment);
    }

    function submitDoctorWithdrawRequest(Request $request)
    {
        $rules = [
            'doctor_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $doctor = Doctors::find($request->doctor_id);
        if ($doctor == null) {
            return response()->json(['status' => false, 'message' => "Pujari doesn't exists!"]);
        }
        $settings = GlobalSettings::first();
        if ($doctor->wallet < $settings->min_amount_payout_doctor || $request->amount > $doctor->wallet) {
            return response()->json(['status' => false, 'message' => "Insufficient amount to withdraw!"]);
        }

        $item = new DoctorPayoutHistory();
        $item->request_number = GlobalFunction::generateDoctorWithdrawRequestNumber();
        $item->amount = $request->amount;
//        $item->amount = $doctor->wallet;
        $item->doctor_id = $doctor->id;
        $item->save();

        $summary = 'Withdraw request :' . $item->request_number;
        // Adding wallet statement
        GlobalFunction::addDoctorStatementEntry(
            $doctor->id,
            null,
            $request->amount,
            Constants::debit,
            Constants::doctorWalletWithdraw,
            $summary
        );

        //resetting users wallet
        $doctor->wallet -= $request->amount;
        $doctor->save();

        return GlobalFunction::sendSimpleResponse(true, 'Pujari withdraw request submitted successfully!');
    }

    function rescheduleAppointment(Request $request)
    {
        $rules = [
            'appointment_id' => 'required',
            'user_id' => 'required',
            'date' => 'required',
            'time' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $user = Users::find($request->user_id);
        if ($user == null) {
            return response()->json(['status' => false, 'message' => "User doesn't exists!"]);
        }

        $appointment = Appointments::where('id', $request->appointment_id)
            ->with(['user', 'patient', 'doctor', 'documents', 'rating', 'prescription'])
            ->first();
        if ($appointment == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment does not exists!');
        }
        if ($appointment->user_id != $request->user_id) {
            return response()->json(['status' => false, 'message' => "This appointment doesn't belong to this user"]);
        }

        $appointment->date = $request->date;
        $appointment->time = $request->time;
        $appointment->status = Constants::orderPlacedPending;
        $appointment->save();

        // Send Push to user
        $title = "Appointment :" . $appointment->appointment_number;
        $message = "Appointment has been rescheduled successfully!";
        GlobalFunction::sendPushToUser($title, $message, $user);

        return GlobalFunction::sendDataResponse(true, 'Appointment rescheduled successfully!', $appointment);
    }

    function cancelAppointment(Request $request)
    {
        $rules = [
            'appointment_id' => 'required',
            'user_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $appointment = Appointments::where('id', $request->appointment_id)
            ->with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating'])
            ->first();
        if ($appointment == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment does not exists!');
        }
        $user = Users::find($request->user_id);
        if ($user == null) {
            return response()->json(['status' => false, 'message' => "User doesn't exists!"]);
        }
        if ($appointment->user_id != $request->user_id) {
            return response()->json(['status' => false, 'message' => "This appointment doesn't belong to this user"]);
        }
        if ($appointment->status == Constants::orderCancelled || $appointment->status == Constants::orderDeclined || $appointment->status == Constants::orderCompleted) {
            return response()->json(['status' => false, 'message' => "This appointment is not eligible to be cancelled!"]);
        }
        $appointment->status = Constants::orderCancelled;
        $appointment->save();

        // Refunding to user
        $user->wallet = $user->wallet + $appointment->total_amount;
        $user->save();
        // Adding statement entry
        $summary = 'Booking Cancelled By User: ' . $appointment->appointment_number . ' Refund';
        GlobalFunction::addUserStatementEntry($user->id, $appointment->appointment_number, $appointment->total_amount, Constants::credit, Constants::refund, $summary);

        // Send Push to user
        $title = "Appointment :" . $appointment->appointment_number;
        $message = "Appointment has been cancelled successfully!";
        GlobalFunction::sendPushToUser($title, $message, $user);

        return GlobalFunction::sendDataResponse(true, 'appointment cancelled successfully!', $appointment);
    }

    function fetchDoctorPayoutHistory(Request $request)
    {
        $rules = [
            'doctor_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $doctor = Doctors::find($request->doctor_id);
        if ($doctor == null) {
            return response()->json(['status' => false, 'message' => "doctor doesn't exists!"]);
        }

        $history = DoctorPayoutHistory::where('doctor_id', $doctor->id)
            ->orderBy('id', 'DESC')
            ->get();

        return GlobalFunction::sendDataResponse(true, 'Payout history Data fetched successfully!', $history);
    }

    function completeAppointment(Request $request)
    {
        $rules = [
            'doctor_id' => 'required',
            'appointment_id' => 'required',
            'completion_otp' => 'required',
            'diagnosed_with' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $doctor = Doctors::where('id', $request->doctor_id)->first();
        if ($doctor == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Doctor does not exists!');
        }
        $appointment = Appointments::where('id', $request->appointment_id)->first();
        if ($appointment == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment does not exists!');
        }
        if ($appointment->doctor_id != $request->doctor_id) {
            return response()->json(['status' => false, 'message' => "Appointment is not owned by this doctor!"]);
        }
        if ($appointment->completion_otp != $request->completion_otp) {
            return response()->json(['status' => false, 'message' => "Completion OTP is incorrect!"]);
        }
        if ($appointment->status == Constants::orderAccepted) {
            $appointment->status = Constants::orderCompleted;
            $appointment->diagnosed_with = $request->diagnosed_with;
            $appointment->save();

            // Commission calculation
            $earning = $appointment->total_amount;
            $settings = GlobalSettings::first();
            $commissionAmount = ($settings->comission / 100) * $earning;

            // Adding Earning statement
            $earningSummary = "Earning from appointment: " . $appointment->appointment_number;
            GlobalFunction::addDoctorStatementEntry($doctor->id, $appointment->appointment_number, $earning, Constants::credit, Constants::doctorWalletEarning, $earningSummary);

            // Adding Commission deduct statement
            $commissionSummary = "Commission of appointment: " . $appointment->appointment_number . " : (" . $settings->comission . "%)";
            GlobalFunction::addDoctorStatementEntry($doctor->id, $appointment->appointment_number, $commissionAmount, Constants::debit, Constants::doctorWalletCommission, $commissionSummary);

            // Adding earning to doctor wallet + count increase + lifetime earning increase
            $earningAfterCommission = $earning - $commissionAmount;
            $doctor->wallet = $doctor->wallet + $earningAfterCommission;
            $doctor->total_patients_cured = $doctor->total_patients_cured + 1;
            $doctor->lifetime_earnings = $doctor->lifetime_earnings + $earningAfterCommission;
            $doctor->save();

            // Adding Earning Logs Of Doctor
            $doctorEarningHistory = new DoctorEarningHistory();
            $doctorEarningHistory->doctor_id = $doctor->id;
            $doctorEarningHistory->appointment_id = $appointment->id;
            $doctorEarningHistory->earning_number = GlobalFunction::generateDoctorEarningHistoryNumber();
            $doctorEarningHistory->amount = $earningAfterCommission;
            $doctorEarningHistory->save();

            // Adding Earning Logs of Platform
            $platformEarningHistory = new PlatformEarningHistory();
            $platformEarningHistory->earning_number = GlobalFunction::generatePlatformEarningHistoryNumber();
            $platformEarningHistory->amount = $commissionAmount;
            $platformEarningHistory->commission_percentage = $settings->comission;
            $platformEarningHistory->appointment_id = $appointment->id;
            $platformEarningHistory->doctor_id = $doctor->id;
            $platformEarningHistory->save();

            // Increasing total platform earning data
            $platformData = PlatformData::first();
            $platformData->lifetime_earnings = $platformData->lifetime_earnings + $commissionAmount;
            $platformData->save();

            // Send Push to user
            $title = "Appointment :" . $appointment->appointment_number;
            $message = "Appointment has been completed by Pujari!";
            GlobalFunction::sendPushToUser($title, $message, $appointment->user);

            return GlobalFunction::sendSimpleResponse(true, 'Appointment completed successfully');
        } else {
            return response()->json(['status' => false, 'message' => "This booking can't be completed!"]);
        }
    }
    function declineAppointment(Request $request)
    {
        $rules = [
            'appointment_id' => 'required',
            'doctor_id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $appointment = Appointments::where('id', $request->appointment_id)
            ->with(['user', 'patient', 'doctor', 'documents'])
            ->first();
        if ($appointment == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment does not exists!');
        }
        $doctor = Doctors::where('id', $request->doctor_id)->first();
        if ($doctor == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Doctor does not exists!');
        }
        if ($appointment->doctor_id != $doctor->id) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment not owned by this doctor!');
        }
        if ($appointment->status == Constants::orderPlacedPending) {
            $appointment->status = Constants::orderDeclined;
            $appointment->save();

            // Refunding to user
            $user = $appointment->user;
            $user->wallet = $user->wallet + $appointment->total_amount;
            $user->save();
            // Adding statement entry
            $summary = 'Appointment Declined By Pujari : ' . $appointment->appointment_number . ' Refund';
            GlobalFunction::addUserStatementEntry($user->id, $appointment->appointment_number, $appointment->total_amount, Constants::credit, Constants::refund, $summary);

            // Send Push to user
            $title = "Appointment :" . $appointment->appointment_number;
            $message = "Appointment has been declined!";
            GlobalFunction::sendPushToUser($title, $message, $appointment->user);

            return GlobalFunction::sendSimpleResponse(true, 'Appointment declined successfully');
        } else {
            return response()->json(['status' => false, 'message' => "This appointment can't be declined!"]);
        }
    }
    function acceptAppointment(Request $request)
    {
        $rules = [
            'appointment_id' => 'required',
            'doctor_id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        // Retrieve appointment
        $appointment = Appointments::where('id', $request->appointment_id)
            ->with(['user', 'patient', 'doctor', 'documents'])
            ->first();

        if ($appointment == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment does not exist!');
        }

        // Validate doctor
        $doctor = Doctors::where('id', $request->doctor_id)->first();
        if ($doctor == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Doctor does not exist!');
        }

        if ($appointment->doctor_id != $doctor->id) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment not owned by this doctor!');
        }

        // Check appointment status
        if ($appointment->status == Constants::orderPlacedPending) {
            $appointment->status = Constants::orderAccepted;

            // Decode the JSON data from order_summary
            $appointmentDetails = json_decode($appointment->order_summary, true);

            // Ensure that $appointmentDetails is an array before proceeding
            if (is_array($appointmentDetails)) {
                // Update the payable amount if provided in the request
                if ($request->has('amount') && !empty($request->amount)) {
                    $appointmentDetails["puja_service_fee"] =(int) $request->amount;
                    $appointmentDetails['payable_amount'] =(int) $request->amount + $appointment->payable_amount;
                    $appointment->payable_amount =(int) $request->amount + $appointment->payable_amount;
                    $appointment->subtotal =(int) $request->amount + $appointment->subtotal;
                    $appointmentDetails['subtotal'] =(int) $appointment->subtotal;
                }

                // Re-encode the updated JSON back to order_summary
                $appointment->order_summary = json_encode($appointmentDetails);

                // Save the updated appointment details
                $appointment->save();

                // Send push notification to user
                $title = "Appointment: " . $appointment->appointment_number;
                $message = "Appointment has been accepted!";
                GlobalFunction::sendPushToUser($title, $message, $appointment->user);

                $item = new UserNotification();
                $item->title = "You have a new update from ".$doctor->name;
                $item->description = "Amount: Rs. ".$appointment->payable_amount . " for appointment ".$appointment->appointment_number;
                $item->user_id = $appointment->user->id;
                $item->appointment_id = $appointment->id;
                $item->save();

                GlobalFunction::sendPushToUser($item->title, $item->description, $appointment->user);

                return GlobalFunction::sendSimpleResponse(true, 'Appointment accepted successfully');
            } else {
                return response()->json(['status' => false, 'message' => "Invalid order summary data!"]);
            }
        } else {
            return response()->json(['status' => false, 'message' => "This appointment can't be accepted!"]);
        }
    }


    function fetchAppointmentDetails(Request $request)
    {
        $rules = [
            'appointment_id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $result = Appointments::where('id', $request->appointment_id)
            ->with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating','services'])
            ->first();
        if ($result == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment does not exists!');
        }

        $result->previous_appointments =
            Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating','services'])
            ->Where('doctor_id', $result->doctor_id)
            ->Where('user_id', $result->user_id)
            ->WhereNotIn('id', [$result->id])
            ->WhereIn('status', [Constants::orderCompleted, Constants::orderCancelled, Constants::orderDeclined])
            ->get();

        return GlobalFunction::sendDataResponse(true, 'Data fetched successfully', $result);
    }

    function fetchDoctorWalletStatement(Request $request)
    {
        $rules = [
            'doctor_id' => 'required',
            'start' => 'required',
            'count' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $doctor = Doctors::find($request->doctor_id);
        if ($doctor == null) {
            return response()->json(['status' => false, 'message' => "Doctor doesn't exists!"]);
        }
        $statement = DoctorWalletStatements::where('doctor_id', $doctor->id)
            ->offset($request->start)
            ->limit($request->count)
            ->orderBy('id', 'DESC')
            ->get();

        return GlobalFunction::sendDataResponse(true, 'Statement Data fetched successfully!', $statement);
    }

    function fetchDoctorEarningHistory(Request $request)
    {
        $rules = [
            'doctor_id' => 'required',
            'month' => 'required',
            'year' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $doctor = Doctors::find($request->doctor_id);
        if ($doctor == null) {
            return response()->json(['status' => false, 'message' => "doctor doesn't exists!"]);
        }

        $statement = DoctorEarningHistory::where('doctor_id', $doctor->id)
            ->whereMonth('created_at', $request->month)
            ->whereYear('created_at', $request->year)
            ->orderBy('id', 'DESC')
            ->get();


        return GlobalFunction::sendDataResponse(true, 'Earning history Data fetched successfully!', $statement);
    }
    function fetchAcceptedAppointsByDate(Request $request)
    {
        $rules = [
            'date' => 'required',
            'doctor_id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $doctor = Doctors::where('id', $request->doctor_id)->first();
        if ($doctor == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Doctor does not exists!');
        }

        $result = Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating'])
            ->Where('doctor_id', $request->doctor_id)
            ->Where('date', $request->date)
            ->where('status', Constants::orderAccepted)
            ->get();

        foreach ($result as $appointment) {
            $appointment->previous_appointments =
                Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating'])
                ->Where('doctor_id', $request->doctor_id)
                ->WhereNotIn('id', [$appointment->id])
                ->WhereIn('status', [Constants::orderCompleted, Constants::orderCancelled, Constants::orderDeclined])
                ->where('status', Constants::orderPlacedPending)
                ->get();
        }

        return GlobalFunction::sendDataResponse(true, 'data fetched successfully', $result);
    }

    function fetchAppointmentHistory(Request $request)
    {
        $rules = [
            'start' => 'required',
            'count' => 'required',
            'doctor_id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $doctor = Doctors::where('id', $request->doctor_id)->first();
        if ($doctor == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Doctor does not exists!');
        }
        $status = null;
        $currentDate = now()->format('Y-m-d');
        $currentTime = now()->format('Hi'); // 'Hi' gives time in the format 'HHmm' (e.g., 1300 for 1 PM)

        if ($request->has('listIndex') && $request->listIndex !== null) {
            switch ($request->listIndex) {
                case '0':
                    $status = Constants::orderPlacedPending;
                    break;
                case '1':
                    $status = Constants::orderAccepted;
                    break;
                case '2':
                    $status = Constants::orderCompleted;
                    break;
                default:
                    $status = null;
            }
        }

        $result = Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating','services'])
            ->where('doctor_id', $request->doctor_id)
            ->when($status !== null, function ($query) use ($status,$currentDate, $currentTime) {
                if($status == 0 || $status == 1){
                    return $query
                        ->where('status', $status)
                        ->where(function ($query) use ($currentDate, $currentTime) {
                                $query->where('date', '>', $currentDate)
                                    ->orWhere(function ($query) use ($currentDate, $currentTime) {
                                        $query->where('date', '=', $currentDate)
                                            ->where('time', '>', $currentTime);
                                    });
                    });
                }
                return $query->where('status', $status);
            })
            ->when($status == null, function ($query) use ($request) {
                return $query->offset($request->start)
                        ->limit($request->count);
            })
            ->orderBy('id', 'DESC')
            ->get();

        foreach ($result as $appointment) {
            $appointment->previous_appointments =
                Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating','services'])
                ->Where('doctor_id', $request->doctor_id)
                ->Where('user_id', $appointment->user_id)
                ->WhereNotIn('id', [$appointment->id])
                ->WhereIn('status', [Constants::orderCompleted, Constants::orderCancelled, Constants::orderDeclined])
                ->get();
        }

        return GlobalFunction::sendDataResponse(true, 'data fetched successfully', $result);
    }
    function fetchAppointmentRequests(Request $request)
    {
        $rules = [
            'start' => 'required',
            'count' => 'required',
            'doctor_id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $doctor = Doctors::where('id', $request->doctor_id)->first();
        if ($doctor == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Doctor does not exists!');
        }
        $result = Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating','services'])
            ->Where('doctor_id', $request->doctor_id)
            ->where('status', Constants::orderPlacedPending)
            ->offset($request->start)
            ->limit($request->count)
            ->orderBy('id', 'DESC')
            ->get();

        foreach ($result as $appointment) {
            $appointment->previous_appointments =
                Appointments::with(['user', 'patient', 'doctor', 'documents', 'prescription', 'rating','services'])
                ->Where('doctor_id', $request->doctor_id)
                ->Where('user_id', $appointment->user_id)
                ->WhereNotIn('id', [$appointment->id])
                ->WhereIn('status', [Constants::orderCompleted, Constants::orderCancelled, Constants::orderDeclined])
                ->where('status', Constants::orderPlacedPending)
                ->get();
        }

        return GlobalFunction::sendDataResponse(true, 'data fetched successfully', $result);
    }

    function editPrescription(Request $request)
    {
        $rules = [
            'prescription_id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $prescription = Prescriptions::where('id', $request->prescription_id)
            ->first();
        if ($prescription == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Prescription does not exists!');
        }
        $prescription->medicine = $request->medicine;
        $prescription->save();

        return GlobalFunction::sendSimpleResponse(true, 'Prescription edited successfully');
    }
    //
    function addPrescription(Request $request)
    {
        $rules = [
            'appointment_id' => 'required',
            'user_id' => 'required',
            'medicine' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        $appointment = Appointments::where('id', $request->appointment_id)
            ->with(['user', 'patient', 'doctor', 'documents'])
            ->first();
        if ($appointment == null) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment does not exists!');
        }
        $user = Users::where('id', $request->user_id)->first();
        if ($user == null) {
            return GlobalFunction::sendSimpleResponse(false, 'User does not exists!');
        }
        if ($appointment->user_id != $user->id) {
            return GlobalFunction::sendSimpleResponse(false, 'Appointment not owned by this user!');
        }
        $prescription = Prescriptions::where('user_id', $user->id)->where('appointment_id', $appointment->id)->first();
        if ($prescription != null) {
            return GlobalFunction::sendSimpleResponse(false, 'This appointment has prescription already!');
        }

        $prescription = new Prescriptions();
        $prescription->user_id = $user->id;
        $prescription->appointment_id = $appointment->id;
        $prescription->medicine = $request->medicine;
        $prescription->save();

        return GlobalFunction::sendSimpleResponse(true, 'Prescription added successfully');
    }

    function addAppointment(Request $request)
    {
        $rules = [
            'user_id' => 'required',
            'doctor_id' => 'required',
            'problem' => 'sometimes',
            'date' => 'required',
            'time' => 'required',
            'type' => 'required',
            'order_summary' => 'required',
            'is_coupon_applied' => [Rule::in(1, 0)],
            'service_amount' => 'required',
            'discount_amount' => 'required',
            'subtotal' => 'required',
            'total_tax_amount' => 'required',
            'payable_amount' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $settings = GlobalSettings::first();

        $user = Users::find($request->user_id);
        if ($user == null) {
            return response()->json(['status' => false, 'message' => "User doesn't exists!"]);
        }

        $appointmentCount = Appointments::where('user_id', $user->id)
            ->where('status', Constants::orderPlacedPending)
            ->orWhere('status', Constants::orderAccepted)
            ->count();
        if ($appointmentCount >= $settings->max_order_at_once) {
            return response()->json(['status' => false, 'message' => "Maximum, at a time order limit, reached!"]);
        }

        $doctor = Doctors::find($request->doctor_id);
        if ($doctor == null) {
            return response()->json(['status' => false, 'message' => "Doctor doesn't exists!"]);
        }
        if ($doctor->on_vacation == 1) {
            return response()->json(['status' => false, 'message' => "this doctor is on vacation!"]);
        }
        if ($doctor->status != Constants::statusDoctorApproved) {
            return response()->json(['status' => false, 'message' => "this doctor is not active!"]);
        }

        if ($user->wallet < $request->payable_amount) {
            return GlobalFunction::sendSimpleResponse(false, 'Insufficient balance in wallet');
        }

        $appointment = new Appointments();
        if ($request->has('patient_id')) {
            $patient = AddedPatients::find($request->patient_id);
            if ($patient == null) {
                return response()->json(['status' => false, 'message' => "Patient doesn't exists!"]);
            }
            $appointment->patient_id = $request->patient_id;
        }

        if($request->has('problem')){
            $appointment->problem = GlobalFunction::cleanString($request->problem ?? "");
        }

        $appointment->appointment_number = GlobalFunction::generateAppointmentNumber();
        $appointment->completion_otp = rand(1000, 9999);
        $appointment->user_id = $request->user_id;
        $appointment->doctor_id = $request->doctor_id;
        $appointment->date = $request->date;
        $appointment->time = $request->time;
        $appointment->type = $request->type;


        $appointment->order_summary = $request->order_summary;
        $appointment->is_coupon_applied = $request->is_coupon_applied;

        $appointment->service_amount = $request->service_amount;
        $appointment->discount_amount = $request->discount_amount;
        $appointment->subtotal = $request->subtotal;
        $appointment->total_tax_amount = $request->total_tax_amount;
        $appointment->payable_amount = $request->payable_amount;
        $appointment->total_amount = $request->total_paid;
        $appointment->latitude = $request->latitude;
        $appointment->longitude = $request->longitude;
        $appointment->address = $request->address;
        $appointment->service_id = $request->service_id ?? null;

        if ($request->is_coupon_applied == 1) {
            $appointment->coupon_title = $request->coupon_title;
            // add coupon to used coupon
            $discounts = explode(',', $user->coupons_used);
            array_push($discounts, $request->coupon_id);
            $user->coupons_used = implode(',', $discounts);
        }

        $appointment->save();
        if ($request->has('documents')) {
            foreach ($request->documents as $document) {
                $docs = new AppointmentDocs();
                $docs->appointment_id = $appointment->id;
                $docs->image = GlobalFunction::saveFileAndGivePath($document);
                $docs->save();
            }
        }
        // Deducting Money From Wallet
        $user->wallet -= $request->total_paid;
        $user->save();

        // Send Push to user
        $title = "Appointment :" . $appointment->appointment_number;
        $message = "Appointment has been placed successfully!";
        GlobalFunction::sendPushToUser($title, $message, $user);


        $item = new UserNotification();
        $item->title = $title;
        $item->description = $message;
        $item->user_id = $user->id;
        $item->appointment_id = $appointment->appointment_id;
        $item->save();

        // Send push to doctor
        $title = "New Appointment Request Received";
        $message = "Review the details and accept.";
        GlobalFunction::sendPushToDoctor($title, $message, $doctor);

        // Add statement entry
        GlobalFunction::addUserStatementEntry(
            $user->id,
            $appointment->appointment_number,
            $appointment->total_amount,
            Constants::debit,
            Constants::purchase,
            null,
        );

        $appointment = Appointments::where('id', $appointment->id)->with(['user', 'doctor', 'patient', 'documents'])->first();

        return GlobalFunction::sendDataResponse(true, 'Appointment placed successfully', $appointment);
    }


    function fetchCoupons(Request $request)
    {
        $rules = [
            'user_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $user = Users::find($request->user_id);
        if ($user == null) {
            return response()->json(['status' => false, 'message' => "User doesn't exists!"]);
        }
        $data = Coupons::whereNotIn('id', explode(',', $user->coupons_used))->orderBy('id', 'DESC')->get();
        return GlobalFunction::sendDataResponse(true, 'coupons fetched successfully', $data);
    }

    public function processPayment(Request $request)
    {
        // Find the appointment
        $appointment = Appointments::find($request->appointment_id);
        if (!$appointment) {
            return response()->json(['status' => false, 'message' => "Appointment doesn't exist!"]);
        }

        // Fetch the user
        $user = Users::find($appointment->user_id);
        if (!$user) {
            return response()->json(['status' => false, 'message' => "User doesn't exist!"]);
        }

        // Check if the user has enough balance in their wallet
        if ($user->wallet < $appointment->payable_amount) {
            return response()->json(['status' => false, 'message' => 'Insufficient balance in wallet']);
        }

        // Deducting the payable amount from the user's wallet
        $user->wallet -= $appointment->payable_amount;
        $user->save();

        // Update appointment details
        $appointment->total_amount += $appointment->payable_amount; // Add payable amount to total
        // Send notification to the user
        $title = "Payment Successful";
        $message = "An amount of {$appointment->payable_amount} has been deducted for your appointment. ".$appointment->appointment_number;
        // Add statement entry
        GlobalFunction::addUserStatementEntry(
            $user->id,
            $appointment->appointment_number,
            $appointment->payable_amount,
            Constants::debit,
            Constants::purchase,
            null,
        );
        $appointment->payable_amount = 0; // Set payable amount to 0

        // Update the order_summary if provided
        $appointmentDetails = json_decode($appointment->order_summary, true);

        // Ensure that $appointmentDetails is an array before proceeding
        if (is_array($appointmentDetails)) {
            // Update the payable amount if provided in the request
            $appointmentDetails['payable_amount'] = (int) 0;

            // Re-encode the updated JSON back to order_summary
            $appointment->order_summary = json_encode($appointmentDetails);
        }

        // Save the updated appointment details
        $appointment->save();

        GlobalFunction::sendPushToUser($title, $message, $user);

        $item = new UserNotification();
        $item->title = $title;
        $item->description = $message;
        $item->user_id = $user->id;
        $item->appointment_id = $request->appointment_id;
        $item->save();

        // Return success response
        return response()->json(['status' => true, 'message' => 'Payment processed successfully.']);
    }



    public function addPayment(Request $request)
    {
        $rules = [
            'user_id' => 'required',
            'appointment_id'=>'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }
        // Find the appointment
        $appointment = Appointments::find($request->appointment_id);
        if (!$appointment) {
            return response()->json(['status' => false, 'message' => "Appointment doesn't exist!"]);
        }

        // Fetch the user
        $user = Users::find($appointment->user_id);
        $doctor = Doctors::find($appointment->doctor_id);
        if (!$user) {
            return response()->json(['status' => false, 'message' => "User doesn't exist!"]);
        }

        // Check if the request has an input amount
        if (!$request->has('amount') || empty($request->amount)) {
            return response()->json(['status' => false, 'message' => 'Amount is required.']);
        }

        $inputAmount = (int) $request->amount;

        // Check if user has enough balance to add payment
        if ($user->wallet < $inputAmount) {
            return response()->json(['status' => false, 'message' => 'Insufficient balance in wallet']);
        }

        // Deduct the input amount from the user's wallet
        $user->wallet -= $inputAmount;
        $user->save();

        // Update appointment details
        $appointment->total_amount += $inputAmount; // Add input amount to total_paid
//        $appointment->puja_service_fee = $inputAmount; // Assign input amount to puja_service_fee

        // Send notification to the user
        $title = "Payment Successful";
        $message = "An amount of {$inputAmount} has been deducted from your wallet for the puja service for {$appointment->appointment_number}.";

        $message2 = "An amount of {$inputAmount} has been credited to your wallet for the puja service for {$appointment->appointment_number}.";

        // Add statement entry for the user
        GlobalFunction::addUserStatementEntry(
            $user->id,
            $appointment->appointment_number,
            $inputAmount,
            Constants::debit,
            Constants::purchase,
            null,
        );

        // Update the order_summary if provided
        $appointmentDetails = json_decode($appointment->order_summary, true);
        if (is_array($appointmentDetails)) {
            // Update the payable amount and puja_service_fee in the order_summary
            $appointmentDetails['payable_amount'] = (int) 0; // Set payable amount to 0 as it's now paid
            // Check if 'puja_service_fee' is null or not set, if so initialize it to 0, then add $inputAmount
            $appointmentDetails['puja_service_fee'] = isset($appointmentDetails['puja_service_fee']) ? $appointmentDetails['puja_service_fee'] : 0;
            $appointmentDetails['puja_service_fee'] += $inputAmount;


            // Re-encode the updated JSON back to order_summary
            $appointment->order_summary = json_encode($appointmentDetails);
        }

        // Save the updated appointment details
        $appointment->save();

        // Send a push notification to the user
        GlobalFunction::sendPushToUser($title, $message, $user);

        // Send a push notification to the user
        GlobalFunction::sendPushToDoctor($title, $message2, $doctor);

        // Store the notification for the user
        $notification = new UserNotification();
        $notification->title = $title;
        $notification->description = $message;
        $notification->user_id = $user->id;
        $notification->appointment_id = $request->appointment_id;
        $notification->save();

        $notification1 = new DoctorNotifications();
        $notification1->title = $title;
        $notification1->description = $message2;
        $notification1->doctor_id = $doctor->id;
        $notification1->appointment_id = $request->appointment_id;
        $notification1->save();

        // Return success response
        return response()->json(['status' => true, 'message' => 'Payment added successfully.']);
    }


}
