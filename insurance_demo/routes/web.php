<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\InsurancePlan;
use App\Http\Controllers\InsurancePlanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;


// Route::get('/', function () {
//     return view('welcome');
// });

// Route::view('ghj','admin_demo.ghj');
Route::view('index', 'index')->name('main');
Route::view('companies', 'companies')->name('companies');
Route::view('life_insurance', 'life_insurance')->name('life_insurance');
Route::view('home_insurance', 'home_insurance')->name('home_insurance');
Route::view('health_insurance', 'health_insurance')->name('health_insurance');
Route::view('car_insurance', 'car_insurance')->name('car_insurance');
Route::view('contact', 'contact')->name('contact');
Route::view('feature', 'feature')->name('feature');
Route::view('about', 'about')->name('about');
Route::view('blog', 'blog')->name('blog');
Route::view('service', 'service')->name('service');
Route::view('team', 'team')->name('team');
Route::view('testimonial', 'testimonial')->name('testimonial');
Route::view('404', '404')->name('404');


Route::post('register', [AuthController::class, 'register'])->name('register');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('logout', [AuthController::class, 'logout'])->name('logout'); // Optional


Route::post('/take-plan', [InsurancePlanController::class, 'store'])->name('take.plan')->middleware('auth');

#admin - dashboard
Route::get('/ghj', [DashboardController::class, 'dashboard']);


// Route::get('insurance_plan', [DashboardController::class, 'index'])->name('insurance.plan');
Route::get('insurance_plans', function () {
    $plans = InsurancePlan::with('user')->latest()->get();
    return view('admin_demo.insurance_plans', compact('plans'));
});

# admin - users
Route::get('/admin/users', [AdminController::class, 'showUsers'])->name('admin.users');
Route::get('/admin/users/edit/{id}', [AdminController::class, 'editUser'])->name('admin.users.edit');
Route::delete('/admin/users/delete/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
