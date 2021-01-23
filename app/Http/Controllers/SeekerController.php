<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;



class SeekerController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('seeker.dashboard');
    }

    public function dashboard(Request $request)
    {
        return view('seekerAdmin.seeker_dashboard');
    }
    public function profileSetting(Request $request)
    {
        $userData = Auth::user();


        if ($request->isMethod('post')) {
            $this->profileSettingValidation($request, $userData->id);
            $user_update = User::findOrFail($userData->id);
            $update_data = $request->except('_token', 'file');
            if ($request->hasFile('file')) {
                $files = $request->file('file');

                $img_name = uploadMultiImages($files, 'profile', $user_update->profile_pic, ['thumbnail' => [100, null], 'preview' => [200, null]]);

                $user_update->profile_pic = $img_name;

                //}
            }
            $user_update->update($update_data);
            $request->session()->flash('alert-success', 'You have update profile successfully.');
            return back();
        }
        return view('seekerAdmin.seeker_profile', compact('userData'));
    }
    public function profileSettingValidation($request, $id = '')
    {

        $rules = [
            'first_name' => ['required', 'string', 'min:1', 'max:10'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            // 'password' => 'required|min:6',
            // 'cpassword' => 'required|same:password'
        ];
        $message = [
            'cpassword.same' => 'The confirm passowrd not match with the password',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function accountSetting(Request $request)
    {
        if ($request->isMethod('post')) {
            dd($request->all());
        }
        dd('setting', $request->all(), Auth::user());
        return view('seekerAdmin.seeker_profile');
    }
}
