<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index() {

        $user = User::all();

        return view('content.user.userHome', [
            'title' => 'Users',
            'pageTitle' => 'Users',
            'pageSubTitle' => 'Users',
            'user'=> $user
        ]);
    }
}
