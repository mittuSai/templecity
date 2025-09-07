<?php

namespace App\Http\Controllers;

use App\Models\DoctorSubscription;
use App\Models\GlobalFunction;
use App\Models\GlobalSettings;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DoctorSubscriptionController extends Controller
{
    public function fetchDoctorSubscriptions(Request $request)
    {
        // dd($request->all());
        $rules = [
            'doctor_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $subscriptions = DoctorSubscription::where('doctor_id', $request->doctor_id)
            ->latest()
            ->first();
        if ($subscriptions->status == '1') {
            return GlobalFunction::sendDataResponse(true, "Subscription Fetched Sucessfully", $subscriptions);
        } else {
            return response()->json(['status' => false, 'message' => "No Active Subscriptions"]);
        }
    }

    public function fetchSubscriptions(Request $request)
    {
        // Validate the request
        $rules = [
            'doctor_id' => 'required|exists:doctors,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $doctorId = $request->input('doctor_id');

        // Fetch all subscriptions
        $subscriptions = Subscription::with('subscriptionBenifits')->get();
        $qr_image = DB::table('global_settings')->value('qr_image');

        foreach ($subscriptions as $subscription) {
            $subscription->qr_image = $qr_image; 
        }


        // Fetch the active subscription for the specific doctor
        $activeSubscription = DoctorSubscription::where('doctor_id', $doctorId)
            ->where('status', '1') // Only fetch the active one
            ->first();

        // Add 'is_active_for_doctor' flag to each subscription
        $subscriptions = $subscriptions->map(function ($subscription) use ($activeSubscription) {
            $subscription->is_active_for_doctor = ($activeSubscription && $subscription->id == $activeSubscription->subscription_id) ? true : false;
            if ($activeSubscription && $subscription->id == $activeSubscription->subscription_id) {
                $subscription->active_subscription = $activeSubscription;
            } else {
                $subscription->active_subscription = null;
            }

            return $subscription;
        });

        // Check if subscriptions exist
        if ($subscriptions->count() > 0) {
            return response()->json([
                'status' => true,
                'message' => "Subscriptions Fetched Successfully",
                'data' => $subscriptions
            ]);
        } else {
            return response()->json(['status' => false, 'message' => "No Subscriptions Found"]);
        }
    }

    public function sendTransactionDetails(Request $request)
    {

        $request->validate([
            "user_id" => "required|exists:doctors,id",
            "transaction_id" => "required",
            "subscriptions_id" => "required|exists:subscriptions,id",
        ]);

        DB::table('transaction_details')->insert([
            'user_id' => $request->user_id,
            'transaction_id' => $request->transaction_id,
            'subscriptions_id' => $request->subscriptions_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data Successfully Save',
        ]);

    }


    public function updateSubscriptionData(Request $request)
    {
        $rules = [
            'doctor_id' => 'required',
            'subscription_id' => 'required',
            'transaction_id' => 'required',
            'transaction_summary' => 'required',
            'amount' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            return response()->json(['status' => false, 'message' => $msg]);
        }

        // Assuming you have received these values from a request or form
        $transactionData = [
            'transaction_id' => $request->transaction_id,
            'transaction_summary' => $request->transaction_summary,
            'amount' => $request->amount,
            'user_id' => $request->doctor_id,
        ];

        // Step 1: Capture Payment
        $paymentId = $request->transaction_id;
        $amount = $request->amount * 100; // Convert amount to smallest unit (e.g., paise for INR)

        GlobalFunction::captureRazorpayPayment($paymentId, $amount);

        DoctorSubscription::where('doctor_id', $request->doctor_id)
            ->where('status', '1') // assuming the status is set to 'active'
            ->update(['status' => 0]);

        // Insert into transactions table
        $transaction = DB::table('transactions')
            ->insertGetId($transactionData); // returns the transaction ID
        $subscription = Subscription::where('id', $request->subscription_id)
            ->first();


        $startDate = Carbon::today(); // Today's date
        $endDate = $startDate->copy()->addDays($subscription->days); // Add subscription duration to current date
        $doctorSubscriptionData = [
            'doctor_id' => $request->doctor_id,
            'subscription_id' => $request->subscription_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 1, // Or any status you want to set
            'price' => $subscription->price,
            'transaction_id' => $transaction, // Transaction ID from the previous insert
        ];

        DoctorSubscription::insert($doctorSubscriptionData);

        return GlobalFunction::sendSimpleResponse(true, 'Subscribed successfully!');

    }
}
