<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::latest()->paginate(10);
        return view('plans', compact('plans'));
    }

    // Show create form
    public function add()
    {
        return view('addPlan');
    }

    // Store new plan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'monthly_price'       => 'required|numeric|min:0',
            'yearly_price'       => 'required|numeric|min:0',
        ]);

        Plan::create($validated);

        return redirect()->route('add-plan')->with('success', 'Plan created successfully!');
    }

    // Show edit form
    public function edit(Plan $plan)
    {
        return view('addPlan', compact('plan'));
    }

    // Update plan
    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'monthly_price'       => 'required|numeric|min:0',
            'yearly_price'       => 'required|numeric|min:0',
        ]);

        $plan->update($validated);

        return redirect()->route('add-plan')->with('success', 'Plan updated successfully!');
    }

    // Delete plan
    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->route('plans')->with('success', 'Plan deleted successfully!');
    }
}
