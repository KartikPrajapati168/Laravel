<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\JobApplicationController;
use App\Http\Controllers\admin\JobController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//advance


// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jobs', [JobsController::class, 'index'])->name('jobs');
Route::get('/jobs/detail/{id}', [JobsController::class, 'detail'])->name('jobDetail');
Route::post('/apply-job', [JobsController::class, 'applyJob'])->name('applyJob');
Route::post('/save-job', [JobsController::class, 'saveJob'])->name('saveJob');

Route::get('/forgot-password', [AccountController::class, 'forgotPassword'])->name('account.forgotPassword');
Route::post('/process-forgot-password', [AccountController::class, 'processForgotPassword'])->name('account.processForgotPassword');
Route::get('/reset-password/{token}', [AccountController::class, 'resetPassword'])->name('account.resetPassword');
Route::post('/process-reset-password', [AccountController::class, 'processResetPassword'])->name('account.processResetPassword');

Route::prefix('admin')->group(function () {
    Route::group(['middleware' => function ($request, $next) {
        // if (!Auth::check() || Auth::user()->role !== 'admin') {
        //     return redirect('/account/profile')->with('error', 'Unauthorized Access');
        // }
        if (!Auth::check()) {
            return redirect('/account/login')->with('error', 'Please login first');
        }
        if (Auth::user()->role !== 'admin') {
            return redirect('/account/profile')->with('error', 'Unauthorized Access');
        }
        return $next($request);
    }], function () {
        Route::get('/welcome', [DashboardController::class, 'index'])->name('admin.welcome');
        Route::get('/users',[UserController::class,'index'])->name('admin.users');
        Route::get('/users/{id}',[UserController::class,'edit'])->name('admin.users.edit');
        Route::put('/users/{id}',[UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users',[UserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/jobs',[JobController::class, 'index'])->name('admin.jobs');
        Route::get('/jobs/edit/{id}',[JobController::class, 'edit'])->name('admin.jobs.edit');
        Route::put('/jobs/{id}',[JobController::class, 'update'])->name('admin.jobs.update');
        Route::delete('/jobs',[JobController::class, 'destroy'])->name('admin.jobs.destroy');
        Route::get('/job-applications',[JobApplicationController::class, 'index'])->name('admin.jobApplications');
        Route::delete('/job-applications',[JobApplicationController::class, 'destroy'])->name('admin.jobApplications.destroy');
        Route::get('/dashboard', [DashboardController::class, 'dashboardData'])->name('admin.dashboard');
    });
});


Route::prefix('account')->group(function () {
    // Guest routes (Only for unauthenticated users)
    Route::group(['middleware' => function ($request, $next) {
        if (Auth::check()) {
            return redirect('/account/profile')->with('error', 'You are already logged in!');
        }
        return $next($request);
    }], function () {
        Route::get('/register', [AccountController::class, 'registration'])->name('account.registration');
        Route::post('/process-register', [AccountController::class, 'processRegistration'])->name('account.processRegistration');
        Route::get('/login', [AccountController::class, 'login'])->name('account.login');
        Route::post('/authenticate', [AccountController::class, 'authenticate'])->name('account.authenticate');
    });

    // Authenticated routes (Only for logged-in users)
    Route::group(['middleware' => function ($request, $next) {
        if (!Auth::check()) {
            return redirect('/account/login')->with('error', 'Please log in first.');
        }
        return $next($request);
    }], function () {
        Route::get('/profile', [AccountController::class, 'profile'])->name('account.profile');
        Route::put('/update-profile', [AccountController::class, 'updateProfile'])->name('account.updateProfile');
        Route::get('/logout', [AccountController::class, 'logout'])->name('account.logout');
        Route::post('/update-profile-pic', [AccountController::class, 'updateProfilePic'])->name('account.updateProfilePic');
        Route::get('/create-job', [AccountController::class, 'createJob'])->name('account.createJob');
        Route::post('/save-job', [AccountController::class, 'saveJob'])->name('account.saveJob');
        Route::get('/my-jobs', [AccountController::class, 'myJobs'])->name('account.myJobs');
        Route::get('/my-jobs/edit/{jobId}', [AccountController::class, 'editJob'])->name('account.editJob');
        Route::post('/update-job/{jobId}', [AccountController::class, 'updateJob'])->name('account.updateJob');
        Route::post('/account/delete-job', [AccountController::class, 'deleteJob'])->name('account.deleteJob');
        Route::get('/my-job-applications', [AccountController::class, 'myJobApplication'])->name('account.myJobApplication');
        Route::post('/remove-job-application', [AccountController::class, 'removeJobs'])->name('account.removeJobs');
        Route::get('/saved-jobs', [AccountController::class, 'savedJobs'])->name('account.savedJobs');
        Route::post('/remove-save-job', [AccountController::class, 'removeSavedJob'])->name('account.removeSavedJob');
        Route::post('/update-password', [AccountController::class, 'updatePassword'])->name('account.updatePassword');
    });
});
