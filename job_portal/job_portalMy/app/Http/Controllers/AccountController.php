<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordEmail;
use App\Models\Category;
use App\Models\Job;
use Illuminate\Support\Facades\Mail;
use App\Models\JobApplication;
use App\Models\JobType;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;
// use Laravel\Pail\File;

class AccountController extends Controller
{
    // This method shows the user registration page
    public function registration()
    {
        return view('front.account.registration');
    }

    // This method validates and processes user registration
    public function processRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email', // Ensure email is unique
            'password' => 'required|min:5|confirmed', // Use Laravel's 'confirmed' rule
            'password_confirmation' => 'required'
        ]);

        // If validation passes
        if ($validator->passes()) {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();

            // Flash session success message
            session()->flash('success', 'You have registered successfully.');

            return response()->json([
                'status' => true,
                'errors' => [],
            ]);
        }

        // Return validation errors as JSON
        return response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ]);
    }

    public function login()
    {
        return view('front.account.login');
    }
    // user authetication 
    public function authenticate(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if ($validator->passes()) {
            //below 'email' is db column name while request->email is user input
            if (Auth::attempt(['email'=>$request->email,'password'=>$request->password])) {
                return redirect()->route('account.profile');
            }else {
                return redirect()->route('account.login')->with('error','Either Email/Password is incorrect');
            }
            
        }else{
            return redirect()->route('account.login')
            ->withErrors($validator)
            ->withInput($request->only('email'));   //it filled up the  only email
        }
    }


    public function profile(){
        $id=Auth::user()->id;
        // dd($id);
        $user = User::where('id', $id)->first();
        // second way to fetch user details 
        // $user = User::find($id);
        // dd($user);
        return view('front.account.profile',[
            'user'=>$user
        ]);
    }

    public function updateProfile(Request $request){
        $id=Auth::user()->id;
        $vaildator=Validator::make($request->all(),[
            'name'=>'required|min:5|max:20',
            'email'=>'required|email|unique:users,email,'.$id.',id'
        ]);
        if ($vaildator->passes()) {
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->designation= $request->designation;
            $user->save();

            session()->flash('sucess', 'Profile Updated Sucessfully.');
            return response()->json([
                'sucess' => true,
                'errors'=>[]
            ]);
        }else {
            return response()->json([
                'sucess' => false,
                'errors' => $vaildator->errors()
            ]);
        }
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('account.login');
    }

    public function updateProfilePic(Request $request) {
        $id=Auth::user()->id;
        // dd($request->all());
        $validator=Validator::make($request->all(),[
            'image'=>'required|image',
        ]);
        if ($validator->passes()) {
            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = $id . '-' . time() . '.' . $ext;
            $image->move(public_path('profile_pic/'),$imageName);

            // // Create a small thumbnail 
            $sourcePath = public_path('profile_pic/'. $imageName);
            $manager = new ImageManager(Driver::class);
            $image = $manager->read($sourcePath);

            // // crop the best fitting 5:3 (600x360) ratio and resize to 600x360 pixel
            $image->cover(150, 150);
            $image->toPng()->save(public_path('/profile_pic/thumb/'. $imageName));

            // delete profile_pic folder images that was duplicaye
            File::delete(public_path('/profile_pic/thumb/'. Auth::user()->image));
            File::delete(public_path('/profile_pic/'. Auth::user()->image));
            

            User::where('id', $id)->update(['image' => $imageName]);

            session()->flash('sucess', 'Profile picture Uploades Successfully.');

            return response()->json([
                'success'=>true,
                'errors'=>[]
            ]);
        }else {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function createJob() {
        $categories=Category::orderBy('name', 'ASC')->where('status', 1)->get();
        $jobTypes=JobType::orderBy('name', 'ASC')->where('status', 1)->get();
        return view('front.account.job.create',[
            'categories'=>$categories,
            'jobTypes'=>$jobTypes
        ]);
    }

    public function saveJob(Request $request){
        $rules = [
            'title' => 'required|min:5|max:200',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'required|integer',
            'location' => 'required|max:50',
            'description' => 'required',
            'company_name' => 'required|min:3|max:75',
        ];
        $vaildator = Validator::make($request->all(), $rules);
        if ($vaildator->passes()) {
            //create new data
            $job = new Job();

            $job->title = $request->title;
            $job->category_id  = $request->category;
            $job->job_type_id = $request->jobType;
            $job->user_id = Auth::user()->id;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->location = $request->location;
            $job->description = $request->description;
            $job->benefits = $request->benefits;
            $job->responsibility = $request->responsibility;
            $job->qualifications = $request->company_name;
            $job->keywords = $request->keywords;
            $job->experience = $request->experience;
            $job->company_name = $request->company_name;
            $job->company_location = $request->company_location;
            $job->company_website = $request->website;
            $job->save();

            session()->flash('sucess', 'Job added auccessfully. ');
            // session()->flash('success', 'Job is ');
            return response()->json([
                'status'=>True,
                'errors'=>[]
            ]);
        }else {
            return response()->json([
                'status'=>false,
                'errors'=>$vaildator->errors()
            ]);
        }
    }

    public function myJobs(){
        $jobs = Job::where("user_id",Auth::user()->id)->with('jobType')->orderBy('created_at','DESC')->paginate(10);
        // dd($jobs);
        // return view('front.account.job.my-jobs',[
        //     'jobs'=>$jobs
        // ]);
        return view('front.account.job.my-jobs',compact('jobs'));
    }

    public function editJob(Request $request,$id){
        // dd($id);
        $categories=Category::orderBy('name', 'ASC')->where('status', 1)->get();
        $jobTypes=JobType::orderBy('name', 'ASC')->where('status', 1)->get();

        $job = Job::where([
            'user_id'=>Auth::user()->id,
            'id'=>$id
        ])->first();

        if ($job == null) {
            abort(404);
        }
        
        return view('front.account.job.edit',[
            'categories'=>$categories,
            'jobTypes'=>$jobTypes,
            'job'=>$job
        ]);
    }

    public function updateJob(Request $request,$id){
        $rules = [
            'title' => 'required|min:5|max:200',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'required|integer',
            'location' => 'required|max:50',
            'description' => 'required',
            'company_name' => 'required|min:3|max:75',
        ];
        $vaildator = Validator::make($request->all(), $rules);
        if ($vaildator->passes()) {
            $job = Job::find($id);

            $job->title = $request->title;
            $job->category_id  = $request->category;
            $job->job_type_id = $request->jobType;
            $job->user_id = Auth::user()->id;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->location = $request->location;
            $job->description = $request->description;
            $job->benefits = $request->benefits;
            $job->responsibility = $request->responsibility;
            $job->qualifications = $request->qualifications;
            $job->keywords = $request->keywords;
            $job->experience = $request->experience;
            $job->company_name = $request->company_name;
            $job->company_location = $request->company_location;
            $job->company_website = $request->website;
            $job->save();

            session()->flash('sucess', 'Job updated auccessfully. ');
            // session()->flash('success', 'Job is ');
            return response()->json([
                'status'=>True,
                'errors'=>[]
            ]);
        }else {
            return response()->json([
                'status'=>false,
                'errors'=>$vaildator->errors()
            ]);
        }
    }

    // public function deleteJob(Request $request){
    //     $job=Job::where([
    //         'user_id'=>Auth::user()->id,
    //         'id'=>$request->jobId
    //     ])->first();

    //     if ($job == null) {
    //         session()->flash('error',"Either job deleted or not found");
    //         return response()->json([
    //             'status'=>true
    //         ]);
    //     }

    //     Job::where('id',$request->jobId )->delete();
    //     session()->flash('sucess',"Job deleted succefully");
    //     return response()->json([
    //         'status'=>true
    //     ]);
    
    // } 
    
//     public function deleteJob(Request $request)
// {
//     $jobId = $request->input('jobId');
//     $job = Job::find($jobId);

//     if ($job && $job->user_id === Auth::user()->id) {
//         $job->delete();
//         return response()->json(['sucess' => true, 'message' => 'Job deleted successfully']);
//     }

//     return response()->json(['sucess' => false, 'message' => 'Job not found or unauthorized action'], 404);
// }
    public function deleteJob(Request $request)
    {
        $job = Job::where([
            'user_id' => Auth::id(),
            'id' => $request->jobId
        ])->first();

        // Check if the job exists
        if (!$job) {
            return response()->json([
                'status' => false,
                'message' => 'Job not found or already deleted.',
            ]);
        }

        // Delete the job
        $job->delete();

        return response()->json([
            'status' => true,
            'message' => 'Job deleted successfully.',
        ]);
    }

    public function myJobApplication(){
        $jobApplications = JobApplication::where('user_id', Auth::user()->id)
                    ->with('job', 'job.jobType','job.applications')
                    ->orderBy('created_at','DESC')
                    ->paginate(10);
        // dd($jobApplications);
        return view('front.account.job.my-job-applications',[
            'jobApplications'=>$jobApplications
        ]);
    }

    public function removeJobs(Request $request){
        // JobApplication::where(['id'=>$request->id,'user_id'=>Auth::id()]);
        // or
        $JobApplication=JobApplication::where([
                                        'id'=>$request->id,
                                        'user_id'=>Auth::user()->id]
                                        )->first();
        if ($JobApplication==null) {
            session()->flash('error','Job application not found');
            return response()->json([
                'status'=>false,
            ]);
            
        }
        JobApplication::find($request->id)->delete();
        session()->flash('sucess','Job application removed successfully.');
        return response()->json([
            'status'=>true,
        ]);
    }

    //show saved jobs
    public function savedJobs(){
        // $jobApplications = JobApplication::where('user_id', Auth::user()->id)
        //             ->with('job', 'job.jobType','job.applications')
        //             ->paginate(10);
        // dd($jobApplications);

        $savedJobs = SavedJob::where([
            'user_id'=>Auth::user()->id
        ])->with('job', 'job.jobType','job.applications')->orderBy('created_at','DESC')->paginate(10);
        return view('front.account.job.saved-jobs',[
            'savedJobs'=>$savedJobs
        ]);
    }

    public function removeSavedJob(Request $request){
        // JobApplication::where(['id'=>$request->id,'user_id'=>Auth::id()]);
        // or
        $savedJob=SavedJob::where([
                                        'id'=>$request->id,
                                        'user_id'=>Auth::user()->id]
                                        )->first();
        if ($savedJob==null) {
            session()->flash('error','Job not found');
            return response()->json([
                'status'=>false,
            ]);
            
        }
        SavedJob::find($request->id)->delete();
        session()->flash('sucess','Job removed successfully.');
        return response()->json([
            'status'=>true,
        ]);
    }

    //change password directly by user
    public function updatePassword(Request $request){
        $validator=Validator::make($request->all(),[
            'old_password'=>'required',
            'new_password'=>'required|min:5',
            'confirm_password'=>'required|same:new_password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=>false,
                'errors'=>$validator->errors()
            ]);
        }
        
        if (!Hash::check($request->old_password, Auth::user()->password)) {
            session()->flash('error', 'Your old password is incorrect.');
            return response()->json([
                'status' => true,
                // 'message' => session('error')
            ]);
        }
        
        

        $user=User::find(Auth::user()->id);
        $user->password = Hash::make($request->new_password);
        $user->save();

        session()->flash('sucess','Password updated successfully.');
        return response()->json([
            'status'=>true
        ]);
    }

    public function forgotPassword(){
        return view('front.account.forgot-password');
    }

    public function processForgotPassword(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=> 'required|email|exists:users,email'
        ]);
        if ($validator->fails()){
            return redirect()->route('account.forgotPassword')->withInput()->withErrors($validator);
        }

        $token = Str::random(60);

        \DB::table('password_reset_tokens')->where('email',$request->email)->delete();

        \DB::table('password_reset_tokens')->insert([
            'email'=>$request->email,
            'token'=>$token,
            'created_at'=>now()
        ]);

        //Send Email here
        $user = User::where('email',$request->email)->first();
        $mailData = [
            'token' => $token,
            'user'=>$user,
            'subject'=>'You have requested to change your password'
        ];
        Mail::to($request->email)->send(new ResetPasswordEmail($mailData));

        return redirect()->route('account.forgotPassword')->with('success','Reset password email has been sent to your inbox.');
    }
    
    public function resetPassword($tokenString){
        // echo $token;
        $token=\DB::table('password_reset_tokens')->where('token',$tokenString)->first();
        if ($token==null) {
            return redirect()->route('account.forgotPassword')->with('error','Invaild token.');
        }
        return view('front.account.reset-password',[
            'tokenString'=>$tokenString
        ]);
    }

    public function processResetPassword(Request $request){

        $token=\DB::table('password_reset_tokens')->where('token',$request->token)->first();
        if ($token==null) {
            return redirect()->route('account.forgotPassword')->with('error','Invaild token.');
        }

        $validator = Validator::make($request->all(),[
            'new_password'=> 'required|min:5',
            'confirm_password'=> 'required|same:new_password'
        ]);
        if ($validator->fails()){
            return redirect()->route('account.resetPassword',$request->token)->withErrors($validator);
        }

        User::where('email',$token->email)->update([
            'password'=>Hash::make($request->new_password)
        ]);
        return redirect()->route('account.login')->with('success','You have successfully changed your password.');
    }
}
