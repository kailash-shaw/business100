<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Socialite;
use Auth;
use App\User;

class SocialController extends Controller
{
    public function redirect(Request $request, $provider)
    {
        $user_type = 'freelancer';

        $request->session()->put('user_type', $user_type);
        return Socialite::driver($provider)->redirect();

        // return Socialite::driver($provider)
        //     ->with(['state' => 'freelancer'])
        //     ->redirect();
    }

    public function Callback(Request $request, $provider)
    {
        // $userSocial     =   Socialite::driver($provider)->stateless()->user();
        $userSocial     =   Socialite::driver($provider)->user();

        $user_type = $request->session()->get('user_type');
        dd($userSocial, $user_type, $request->all());
        $users           =   User::where(['email' => $userSocial->getEmail()])->first();

        if ($users) {
            Auth::login($users);
            return redirect('/home');
        } else {

            $user = User::create([
                'name'          => $userSocial->getName(),
                'email'         => $userSocial->getEmail(),
                'image'         => $userSocial->getAvatar(),
                'provider_id'   => $userSocial->getId(),
                'provider'      => $provider,
            ]);


            return redirect('/home');
        }
    }


    public function twitterRedirect()
    {
        return Socialite::driver('twitter')->redirect();
    }


    public function TwitterCallback()
    {
        $twitterSocial =   Socialite::driver('twitter')->user();
        $users       =   User::where(['email' => $twitterSocial->getEmail()])->first();

        if ($users) {
            Auth::login($users);
            return redirect('/home');
        } else {

            $user = User::firstOrCreate([
                'name'          => $twitterSocial->getName(),
                'email'         => $twitterSocial->getEmail(),
                'image'         => $twitterSocial->getAvatar(),
                'provider_id'   => $twitterSocial->getId(),
                'provider'      => 'twitter',
            ]);

            return redirect()->route('home');
        }
    }
}
