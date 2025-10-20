<?php

namespace App\Http\Controllers;

use App\Models\InsurancePlan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class InsurancePlanController extends Controller
{
    //
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login to take a plan.');
        }

        InsurancePlan::create([
            'user_id' => Auth::id(),
            'company_name' => $request->company_name,
            'plan_name' => $request->plan_name,
            'coverage' => $request->coverage,
            'monthly_cost' => $request->monthly_cost
        ]);

        return redirect()->back()->with('success', 'Plan taken successfully!');
    }
}
