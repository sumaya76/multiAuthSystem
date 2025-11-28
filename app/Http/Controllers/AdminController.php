<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Returns the Blade view located at resources/views/admin/dashboard.blade.php
        return view('admin.dashboard');
    }
}
