<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use DB;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class LoginController extends Controller
{

    public function register(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->registerValidation($request);
            $user_data = $request->except('_token', 'rpassword', 'user_type');
            $user_type = $request->input('user_type');

            $user_data['password'] = bcrypt($user_data['password']);

            $user = User::create($user_data);
            if ($user_type == 'freelancer') {
                $user->assignRole(1);
            } else {
                $user->assignRole(2);
            }
            $request->session()->flash('alert-success', 'Your registration is successfully. You can login now.');
            return redirect()->route('login');
        }
        return view('frontend.register');
    }

    public function registerValidation($request, $id = '')
    {
        $rules = [
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'password' => 'required|min:6',
            'cpassword' => 'required|same:password'
        ];
        $message = [
            'cpassword.same' => 'The confirm passowrd not match with the password',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->loginValidation($request);
            $credentials = $request->only('email', 'password');
            $credentials['status'] = 1;
            // $remember_me = $request->has('remember') ? true : false;
            // if (Auth::guard('moderator')->attempt($credentials, $remember_me)) {

            if (Auth::attempt($credentials)) {
                $id = Auth::user()->id;
                $adminDaster = User::find($id);
                $adminDaster->last_signedin_date =  Carbon::now();
                $adminDaster->update();
                if (Auth::user()->hasRole('freelancer')) {
                    return redirect()->route('freelancer.dashboard');
                } else if (Auth::user()->hasRole('employer')) {
                    return redirect()->route('employer.dashboard');
                }
            } else {
                $request->session()->flash('alert-danger', 'You have entered invalid email or password.');
                return redirect('login')->withInput();
            }
        }
        return view('frontend.login');
    }

    public function loginValidation($request)
    {
        $rules = [
            'email' => ['required', 'email', 'exists:users'],
            'password' => 'required|min:6',
        ];
        $message = [];
        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flash('alert-success', 'You have successfully logged out.');
        return  redirect('login');
    }
}
