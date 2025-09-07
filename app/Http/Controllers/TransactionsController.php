<?php

namespace App\Http\Controllers;

use App\Models\Transactions;
use Illuminate\Http\Request;

class TransactionsController extends Controller
{
    public function index()
    {
        return Transactions::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => ['required'],
            'transaction_summary' => ['required'],
            'amount' => ['required', 'integer'],
            'user_id' => ['required', 'integer'],
        ]);

        return Transactions::create($data);
    }

    public function show(Transactions $transactions)
    {
        return $transactions;
    }

    public function update(Request $request, Transactions $transactions)
    {
        $data = $request->validate([
            'transaction_id' => ['required'],
            'transaction_summary' => ['required'],
            'amount' => ['required', 'integer'],
            'user_id' => ['required', 'integer'],
        ]);

        $transactions->update($data);

        return $transactions;
    }

    public function destroy(Transactions $transactions)
    {
        $transactions->delete();

        return response()->json();
    }
}
