<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(){
        $users=User::orderBy('created_at','DESC')->paginate(4);
        return view('admin.users.list',[
            'users'=>$users
        ]);
    }

    public function edit($id){
        $user = User::findOrFail($id);
        // dd($user);
        return view('admin.users.edit',[
            'user'=>$user
        ]);
    }

    public function update($id,Request $request){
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

            session()->flash('sucess', 'User information updated Sucessfully.');
            return response()->json([
                'status' => true,
                'errors'=>[]
            ]);
        }else {
            return response()->json([
                'status' => false,
                'errors' => $vaildator->errors()
            ]);
        }
    }

    public function destroy(Request $request){
        $id=$request->id;
        $user=User::find($id);
        if ($user==null){
            session()->flash('error','User not found');
            return response()->json([
                'status'=>false,
            ]);
        }
        $user->delete();
        session()->flash('sucess','User deleted successfully');
        return response()->json([
            // 'message' => 'User deleted successfully',
            'status'=>true,
        ]);
    }
}
