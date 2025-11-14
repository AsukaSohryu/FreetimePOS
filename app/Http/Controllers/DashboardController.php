<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {

        return view('content.dashboard', [
            'title' => 'Dashboard',
            'pageTitle' => 'Dashboard',
            'pageSubTitle' => 'Dashboard',
        ]);
    }
}
