<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        // return view('admin.dashboard');
        return view('admin.dashboard', ['adminName' => Auth::user()->name ?? 'Admin']);
    }

    public function dashboardData(){

        // Total Users, Jobs, and Applications
        $totalUsers = User::count();
        $totalJobs = Job::count();
        $totalApplications = JobApplication::count();

        // Top 5 Jobs with Most Applications (Pie Chart)
        $topJobs = JobApplication::select('jobs.title', DB::raw('COUNT(job_applications.id) as application_count'))
            ->join('jobs', 'job_applications.job_id', '=', 'jobs.id')
            ->groupBy('jobs.title')
            ->orderByDesc('application_count')
            ->limit(5)
            ->get();

        $jobTitles = $topJobs->pluck('title');
        $jobApplications = $topJobs->pluck('application_count');

        // Top 5 Users Who Posted Most Jobs (Bar Chart)
        $topUsers = Job::select('users.name', DB::raw('COUNT(jobs.id) as job_count'))
            ->join('users', 'jobs.user_id', '=', 'users.id')
            ->groupBy('users.name')
            ->orderByDesc('job_count')
            ->limit(5)
            ->get();

        $userNames = $topUsers->pluck('name');
        $userJobCounts = $topUsers->pluck('job_count');

        // Job Applications Over Time (Line Chart)
        $monthlyApplications = JobApplication::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(id) as count'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        // Convert numeric month keys to names
        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun',
            7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
        ];

        $monthlyLabels = [];
        $monthlyData = [];

        foreach ($monthlyApplications as $month => $count) {
            $monthlyLabels[] = $monthNames[$month];
            $monthlyData[] = $count;
        }

        // Job Categories Distribution (Doughnut Chart)
        $jobCategories = JobType::select('name', DB::raw('COUNT(jobs.id) as count'))
            ->join('jobs', 'job_types.id', '=', 'jobs.job_type_id')
            ->groupBy('job_types.name')
            ->get();

        $jobCategoryNames = $jobCategories->pluck('name');
        $jobCategoryCounts = $jobCategories->pluck('count');

        return view('admin.advance.data', compact(
            'totalUsers', 'totalJobs', 'totalApplications',
            'jobTitles', 'jobApplications',
            'userNames', 'userJobCounts',
            'monthlyLabels', 'monthlyData',
            'jobCategoryNames', 'jobCategoryCounts'
        ));
    }

    public  function requestToPostJob() {
        
    }
}
