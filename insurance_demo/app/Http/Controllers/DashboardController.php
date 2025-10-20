<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InsurancePlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // //
    // public function index()
    // {
    //     $plans = InsurancePlan::with('user')->latest()->get();
    //     return view('admin_demo.ghj', compact('plans'));
    // }
    // public function dashboard()
    // {
    //     $userCount = User::count();
    //     $planCount = InsurancePlan::count();
    //     return view('admin_demo.ghj', compact('userCount', 'planCount'));
    // }
    // public function dailySales()
    // {
    //     $dailySales = DB::table('insurance_plans')
    //         ->select(DB::raw('DATE(created_at) as sale_date'), DB::raw('SUM(monthly_cost) as total_sales'))
    //         ->groupBy(DB::raw('DATE(created_at)'))
    //         ->orderByDesc('sale_date')
    //         ->get();

    //     return view('admin_demo.ghj', compact('dailySales'));
    // }

    // call to one method from another method
    public function dashboard()
    {
        $userCount = User::count();
        $planCount = InsurancePlan::count();
        $dailySales = $this->getDailySales();  // call helper method inside same controller
        $plans = $this->getPlans();

        return view('admin_demo.ghj', compact('userCount', 'planCount', 'dailySales', 'plans'));
    }

    private function getDailySales()
    {
        return DB::table('insurance_plans')
            ->select(DB::raw('DATE(created_at) as sale_date'), DB::raw('SUM(monthly_cost) as total_sales'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderByDesc('sale_date')
            ->get();
    }

    private function getPlans()
    {
        return InsurancePlan::with('user')->latest()->get();
    }

    // combining all methods in one method
    // public function dashboard()
    // {
    //     $userCount = User::count();
    //     $planCount = InsurancePlan::count();

    //     // Fetch all plans with user relation, latest first
    //     $plans = InsurancePlan::with('user')->latest()->get();

    //     $dailySales = DB::table('insurance_plans')
    //         ->select(DB::raw('DATE(created_at) as sale_date'), DB::raw('SUM(monthly_cost) as total_sales'))
    //         ->groupBy(DB::raw('DATE(created_at)'))
    //         ->orderByDesc('sale_date')
    //         ->get();

    //     return view('admin_demo.ghj', compact('userCount', 'planCount', 'plans', 'dailySales'));
    // }
}
