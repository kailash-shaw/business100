<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployerController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('employer.dashboard');
    }

    public function dashboard(Request $request)
    {
        dd('EmployeeController', Auth::user());
    }
    public function setting(Request $request)
    {
        dd('setting', $request->all(), Auth::user());
    }
}
