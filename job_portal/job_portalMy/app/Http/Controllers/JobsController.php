<?php

namespace App\Http\Controllers;

use App\Mail\JobNotificationEmail;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobType;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class JobsController extends Controller
{
    //This function show jobs page
    public function index(Request $request){
        $categories = Category::where('status', 1)->get();
        $jobTypes = JobType::where('status', 1)->get();
        $jobs=Job::where('status', 1);

        //Search by keyword
        if (!empty($request->keyword)) {
            $jobs = $jobs->where(function ($query) use($request) {
                $query->orWhere('title','like','%'.$request->keyword.'%');
                $query->orWhere('keywords','like','%'.$request->keyword.'%');
            });
        }
        
        //Search by location
        if (!empty($request->location)) {
            $jobs = $jobs->where('location',$request->location);
        }
        
        
        //Search by category
        if (!empty($request->category)) {
            $jobs = $jobs->where('category_id',$request->category);
        }
        
        //Search by jobType
        $jobTypeArray = [];
        if (!empty($request->jobType)) {
            //1,2,3
            $jobTypeArray=explode(',',$request->jobType);
            $jobs = $jobs->whereIn('job_type_id',$jobTypeArray);
        }
        
        //Search by experience
        if (!empty($request->experience)) {
            $jobs = $jobs->where('experience',$request->experience);
        }

        $jobs=$jobs->with(['jobType','category']);

        if($request->sort=='0'){
            $jobs = $jobs->orderBy('created_at', 'ASC');
        }
        else{
            $jobs = $jobs->orderBy('created_at', 'DESC');
        }
        $jobs=$jobs->paginate(9);

        return view('front.jobs',[
            'categories'=>$categories,
            'jobTypes'=>$jobTypes,
            'jobs'=>$jobs,
            'jobTypeArray'=>$jobTypeArray
        ]);
    }

    //Show job details
    public function detail($id) {
        $job = Job::where([
            'id'=>$id,
            'status'=>1
        ])->with(['jobType','category'])->first();
        // dd($job);
        if($job==null){
            abort(404);
        }

        $count = 0;
        if (Auth::user()) {
            $count=SavedJob::where([
                'user_id'=>Auth::user()->id,
                'job_id'=>$id
            ])->count();
        }

        //Fetch applicant whose applied
        $applications = JobApplication::where(('job_id'), $id)->with('user')->get();
        // dd($applications);

        return view('front.jobDetail',[
            'job'=>$job,
            'count'=>$count,
            'applications'=>$applications
        ]);
    }

    public function applyJob(Request $request) {
        $id = $request->id;

        $job = Job::where('id', $id)->first();

        $message = 'Job does not exist';

        //If Job is not found
        if($job==null){
            session()->flash('error', $message);
            return response()->json([
                'status'=>false,
                'message'=>$message
            ]);
        }
        
        //you can not apply on user  own job
        $employer_id=$job->user_id;

        $message = 'You can not apply on your own job';
        
        if($employer_id==Auth::user()->id){
            session()->flash('error', $message);
            return response()->json([
                'status'=>false,
                'message'=>$message
            ]);
        }
        
        //You cannot apply  on a job twise
        $jobApplicationCount = JobApplication::where([
            'user_id'=>Auth::user()->id,
            'job_id'=>$id
            ])->count();
            
            if($jobApplicationCount>0){
                $message = 'You already applied on this job';
                session()->flash('error', $message);
                return response()->json([
                    'status'=>false,
                    'message'=>$message
                ]);
        }

        $application = new JobApplication();
        $application->job_id = $id;
        $application->user_id = Auth::user()->id;
        $application->employer_id = $employer_id;
        $application->applied_date = now();
        $application->save();

        //Send Notification Email to Employer
        $employer = User::where('id',$employer_id)->first();
        $mailData=[
            'employer'=>$employer,
            'user'=>Auth::user(),
            'job'=>$job
        ];
        Mail::to($employer->email)->send(new JobNotificationEmail($mailData));
        
        $message='You have successfully applied.';
        session()->flash('sucess', $message);
        return response()->json([
            'status'=>true,
            'message'=>$message
        ]);
    }
    
    public function saveJob(Request $request) {
        $id = $request->id;
        $job = Job::find($id);
        
        if ($job==null) {
            session()->flash('error','Job is not found');

            return response()->json([
                'status'=>false
            ]);
        }
        
        //check user already saved the  job
        $count=SavedJob::where([
            'user_id'=>Auth::user()->id,
            'job_id'=>$id
        ])->count();
            
        if ($count>0) {
            session()->flash('error','You already saved on this job.');
    
            return response()->json([
                'status'=>false
            ]);
        }
        
        $savedJob = new SavedJob();
        $savedJob->job_id = $id;
        $savedJob->user_id = Auth::user()->id;
        $savedJob->save();

        session()->flash('sucess','You have successfully saved the job.');

        return response()->json([
            'status'=>true
        ]);
    }
}
