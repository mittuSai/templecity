<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\DoctorSubscription;
use App\Models\Doctors;
use App\Models\SubscriptionUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

use Razorpay\Api\Api;


class SubscriptionController extends Controller
{

	public function activateSubscription(Request $request)
	{
		// $rules = [
		//     'doctor_id' => 'required',
		//     'subscription_id' => 'required',
		//     'transaction_id' => 'nullable',
		//     'transaction_summary' => 'nullable',
		//     'amount' => 'nullable',
		// ];

		// $validator = Validator::make($request->all(), $rules);
		// if ($validator->fails()) {
		//     $messages = $validator->errors()->all();
		//     return response()->json(['status' => false, 'message' => $messages[0]]);
		// }

		$transactionData = [
			'transaction_id' => $request->transaction_id ?? 'ADMIN-' . uniqid(),
			'transaction_summary' => $request->transaction_summary ?? 'Added by Admin',
			'amount' => $request->amount ?? 0,
			'user_id' => $request->doctor_id,
		];

		// Deactivate any active subscriptions for the doctor
		DoctorSubscription::where('doctor_id', $request->doctor_id)
			->where('status', '1')
			->update(['status' => 0]);

		// Insert into transactions table
		$transaction = DB::table('transactions')->insertGetId($transactionData);

		// Get subscription details
		$subscription = Subscription::findOrFail($request->subscription_id);

		$startDate = Carbon::today();
		$endDate = $startDate->copy()->addDays($subscription->days);

		$doctorSubscriptionData = [
			'doctor_id' => $request->doctor_id,
			'subscription_id' => $request->subscription_id,
			'start_date' => $startDate,
			'end_date' => $endDate,
			'status' => 1,
			'price' => $subscription->price,
			'transaction_id' => $transaction,
		];
		//dd('sasds');

		// Insert into doctor_subscriptions table
		DoctorSubscription::insert($doctorSubscriptionData);

		return response()->json(['status' => true, 'message' => 'Subscribed successfully!']);
	}



	public function generateToken(Request $request)
	{
		$orderId = 'Order' . time();
		$orderAmount = $request->order_amount ?? 1.00;
		$customerId = $request->customer_id ?? '12345';
		$customerEmail = $request->customer_email ?? 'test@example.com';
		$customerPhone = $request->customer_phone ?? '9999999999';

		$url = 'https://api.cashfree.com/pg/orders';

		$headers = [
			'x-client-id' => env('CASHFREE_APP_ID'),
			'x-client-secret' => env('CASHFREE_SECRET_KEY'),
			'x-api-version' => '2022-09-01',
			'Content-Type' => 'application/json'
		];

		$payload = [
			'order_id' => $orderId,
			'order_amount' => $orderAmount,
			'order_currency' => 'INR',
			'customer_details' => [
				'customer_id' => $customerId,
				'customer_email' => $customerEmail,
				'customer_phone' => $customerPhone
			]
		];

		$response = Http::withHeaders($headers)->post($url, $payload);
		$responseData = $response->json();


		if (isset($responseData['payment_session_id'])) {
			return response()->json([
				'status' => true,
				'payment_session_id' => $responseData['payment_session_id'],
				'order_id' => $orderId
			]);
		} else {
			return response()->json([
				'status' => false,
				'message' => 'Failed to generate token',
				'error' => $responseData
			], 500);
		}
	}


    public function generateTokenForTest(Request $request)
	{
		$orderId = 'Order' . time();
		$orderAmount = $request->order_amount ?? 1.00;
		$customerId = $request->customer_id ?? '12345';
		$customerEmail = $request->customer_email ?? 'test@example.com';
		$customerPhone = $request->customer_phone ?? '9999999999';

		$url = 'https://sandbox.cashfree.com/pg/orders';

		$headers = [
		
		];

		$payload = [
			'order_id' => $orderId,
			'order_amount' => $orderAmount,
			'order_currency' => 'INR',
			'customer_details' => [
				'customer_id' => $customerId,
				'customer_email' => $customerEmail,
				'customer_phone' => $customerPhone
			]
		];

		$response = Http::withHeaders($headers)->post($url, $payload);
		$responseData = $response->json();


		if (isset($responseData['payment_session_id'])) {
			return response()->json([
				'status' => true,
				'payment_session_id' => $responseData['payment_session_id'],
				'order_id' => $orderId
			]);
		} else {
			return response()->json([
				'status' => false,
				'message' => 'Failed to generate token',
				'error' => $responseData
			], 500);
		}
	}




	public function subscriptiontransactions(Request $request)
{
    $data = $request->validate([
        'subscription_id' => 'required|integer',
        'user_id'         => 'required|integer',
        'transaction_id'  => 'required|string|max:100',
        'payment_status'  => 'required|string|in:success,failed',
    ]);

    if ($data['payment_status'] === 'success') {
        try {
            $subscription = Subscription::findOrFail($data['subscription_id']);
            $user         = Doctors::findOrFail($data['user_id']);

            $startDate = Carbon::now();
            $durationInDays = (int) $subscription->days;
            $endDate = $startDate->copy()->addDays($durationInDays);

            $record = SubscriptionUser::create([
                'subscription_id' => $data['subscription_id'],
                'user_id'         => $data['user_id'],
                'transaction_id'  => $data['transaction_id'],
                'start_date'      => $startDate->format('Y-m-d'),
                'end_date'        => $endDate->format('Y-m-d'),
                'payment_status'  => 'success',
                'total_amount'    => $subscription->price,
                'created_at'      => now(),
                'updated_at'      => now()
            ]);

            $user->update(['is_subscribe' => 1]);

            return response()->json([
                'status' => true,
                'message' => 'Subscription successful',
                // 'data'    => $record
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Subscription error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error processing subscription: ' . $e->getMessage()
            ], 500);
        }
    }

    return response()->json([
        'success' => false,
        'message' => 'Payment status was not successful.'
    ], 400);
}

// public function checksubscription($user_id)
// {
//     $doctor = Doctors::find($user_id);

//     if (!$doctor) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Doctor not found.'
//         ], 404);
//     }

//     $latestSubscription = SubscriptionUser::where('user_id', $user_id)
//         ->where('payment_status', 'success')
//         ->orderByDesc('end_date')
//         ->first();

//     if (!$latestSubscription) {
      
//         $doctor->update(['is_subscribe' => 0]);

//         return response()->json([
//             'success' => true,
//             'is_subscribe' => false,
//             'message' => 'No active subscription found.'
//         ]);
//     }

//     $today = Carbon::today();
//     $endDate = Carbon::parse($latestSubscription->end_date);
//     $daysLeft = $today->diffInDays($endDate, false); 

//     if ($daysLeft < 0) {
//         // Expired
//         $doctor->update(['is_subscribe' => 0]);

//         return response()->json([
//             'success' => true,
//             'is_subscribe' => false,
//             'days_left' => 0,
//             'message' => 'Your subscription has expired.'
//         ]);
//     }

//     $doctor->update(['is_subscribe' => 1]);

//     $message = ($daysLeft <= 10)
//         ? "Your subscription will expire in {$daysLeft} days."
//         : 'Your subscription is active.';

//     return response()->json([
//         'success' => true,
//         'is_subscribe' => true,
//         'days_left' => $daysLeft,
//         'end_date' => $endDate->toDateString(),
//         'message' => $message
//     ]);
// }





public function checksubscription($user_id)
{
    $doctor = Doctors::find($user_id);

    if (!$doctor) {
        return response()->json([
            'success' => false,
            'message' => 'Doctor not found.'
        ], 404);
    }

    $latestSubscription = SubscriptionUser::where('user_id', $user_id)
        ->where('payment_status', 'success')
        ->orderByDesc('end_date')
        ->first();

    if (!$latestSubscription) {
        $doctor->update(['is_subscribe' => 0]);

        return response()->json([
            'success' => true,
            'is_subscribe' => false,
            'message' => 'No active subscription found.'
        ]);
    }

    $today = Carbon::today();
    $endDate = Carbon::parse($latestSubscription->end_date);
    $daysLeft = $today->diffInDays($endDate, false); 

    // Get subscription plan
    $plan = Subscription::find($latestSubscription->subscription_id);

    $data = [
        'days_left' => max(0, $daysLeft),
        'end_date' => $endDate->toDateString(),
        'plan_name' => $plan?->name,
        'plan_amount' => $plan?->price,
        'plan_duration' => $plan?->days,
    ];

    if ($daysLeft < 0) {
        $doctor->update(['is_subscribe' => 0]);

        return response()->json([
            'success' => true,
            'is_subscribe' => false,
            'message' => 'Your subscription has expired.',
            'data' => $data,
        ]);
    }

    $doctor->update(['is_subscribe' => 1]);

    $message = ($daysLeft <= 10)
        ? "Your subscription will expire in {$daysLeft} days."
        : 'Your subscription is active.';

    return response()->json([
        'success' => true,
        'is_subscribe' => true,
        'message' => $message,
        'data' => $data,
    ]);
}




}
