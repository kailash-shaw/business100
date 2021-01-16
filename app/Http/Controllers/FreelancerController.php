<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FreelancerController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('freelancer.dashboard');
    }

    public function dashboard(Request $request)
    {
        dd($request->all(), Auth::user());
    }
    public function setting(Request $request)
    {
        dd($request->all(), Auth::user());
    }
}
