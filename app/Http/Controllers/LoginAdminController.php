<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LpginAdminController extends Controller
{
    public function index()
    {
        return view('layouts.includes.pages.admin.loginadmin');
        
    }
}
