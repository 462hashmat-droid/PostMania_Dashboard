<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function Userindex()
    {
        $users = User::all();
        return view('Admin.user.index', compact('users'));
    }
}
