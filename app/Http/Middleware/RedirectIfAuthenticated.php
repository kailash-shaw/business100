<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        // if (Auth::guard($guard)->check()) {
        //     return redirect(RouteServiceProvider::HOME);
        // }

        // dd(Auth::check());

        if (!Auth::check()) {
            if ($request->is('admin')) {
                return route('admin.adminLogin');
            } else {
                return redirect()->route('login');
            }
        }

        // dd(Auth::user()->hasRole('seeker'));
        if (Auth::user()->hasRole('seeker')) {
            return redirect()->route('seeker.dashboard');
        }
        if (Auth::user()->hasRole('employer')) {
            return redirect()->route('employer.dashboard');
        }


        if ($guard == "admin" && Auth::guard($guard)->check()) {
            return redirect()->route('admin.dashboard');
        }

        // if (Auth::guard($guard)->check()) {
        //     return redirect()->route('home');
        // }
        return $next($request);
    }
}
