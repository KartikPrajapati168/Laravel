<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    //
    public function index(){
        $applications = JobApplication::orderBy('created_at','DESC')
                            ->with('job','user','employer') //relations
                            ->paginate(10);
        // dd($applications);
        return view('admin.job-applications.list',[
            'applications'=> $applications
        ]);
    }
    public function destroy(Request $request){
        $id=$request->id;
        $jobApplications = JobApplication::find($id);

        if ($jobApplications==null){
            session()->flash('error','Either job application deleted or not found');
            return response()->json([
                'status'=>false
            ]);
        }
        $jobApplications->delete();
        session()->flash('sucess','Job application deleted successfully');
        return response()->json([
            'status'=>true
        ]);
    }
}
