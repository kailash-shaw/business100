<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Socialite;
use Auth;
use App\User;

class SocialController extends Controller
{
    public function redirect(Request $request, $provider)
    {


        $user_type = $request->has('user_type') ? $request->input('user_type') : 'employer';
        // dd($request->all(), $provider, $user_type);
        $request->session()->put('user_type', $user_type);
        return Socialite::driver($provider)->redirect();
    }

    public function Callback(Request $request, $provider)
    {
        $userSocial     =   Socialite::driver($provider)->stateless()->user();
        $user_type = $request->session()->get('user_type');

        // dd($userSocial, $user_type, $request->all());
        $users           =   User::where(['email' => $userSocial->getEmail()])->first();

        switch ($provider) {
            case 'facebook':
                $first_name = $userSocial->offsetGet('first_name');
                $last_name = $userSocial->offsetGet('last_name');
                break;

            case 'google':
                $first_name = $userSocial->offsetGet('given_name');
                $last_name = $userSocial->offsetGet('family_name');
                break;

                // You can also add more provider option e.g. linkedin, twitter etc.

            default:
                $first_name = $userSocial->getName();
                $last_name = $userSocial->getName();
        }

        $last_signedin_date = Carbon::now();
        if ($users) {
            $users           =   User::where(['email' => $userSocial->getEmail()])->update(['last_signedin_date' => $last_signedin_date]);
            Auth::login($users);
        } else {
            //create new user
            $user = User::create([
                'first_name'         => $first_name,
                'last_name'          => $last_name,
                'email'              => $userSocial->getEmail(),
                'profile_pic'        => $userSocial->getAvatar(),
                'provider_id'        => $userSocial->getId(),
                'provider'           => $provider,
                'status'             => 1,
                'last_signedin_date' => $last_signedin_date
            ]);
            Auth::login($user);
            // Auth::loginUsingId($user->id);

            //assign role for user
            if ($user_type == 'freelancer') {
                $user->assignRole(1);
            } else {
                $user->assignRole(2);
            }

            //remove user type from session
            $request->session()->forget('user_type');
            // dd($user, $user->id, Auth::user()->hasRole('freelancer'), Auth::user()->hasRole('employer'));
            if (Auth::user()->hasRole('freelancer')) {
                return redirect()->route('freelancer.dashboard');
            } else if (Auth::user()->hasRole('employer')) {
                return redirect()->route('employer.dashboard');
            }
        }
    }
}
