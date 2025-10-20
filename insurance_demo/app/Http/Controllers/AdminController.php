<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    //
    public function showUsers()
    {
        $users = User::all();
        return view('admin_demo.users', compact('users'));
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        // return edit view or modal
    }

    public function deleteUser($id)
    {
        User::destroy($id);
        return response()->json(['success' => true]);
    }
}
