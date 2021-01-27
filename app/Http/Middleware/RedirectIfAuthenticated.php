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
        if ($guard == "admin" && Auth::guard($guard)->check()) {
            return redirect()->route('admin.dashboard');
        }

        /*if ($guard == "admin" && Auth::guard($guard)->check()) {
            return redirect()->route('admin.dashboard');
        } else if (Auth::user()->hasRole('seeker')) {
            return redirect()->route('seeker.dashboard');
        } else if (Auth::user()->hasRole('employer')) {
            return redirect()->route('employer.dashboard');
        }*/

        if (Auth::guard($guard)->check()) {

            if (Auth::user()->hasRole('seeker')) {
                return redirect()->route('seeker.dashboard');
            } else if (Auth::user()->hasRole('employer')) {
                return redirect()->route('employer.dashboard');
            }
            //   return redirect()->route('/');
        }
        return $next($request);
    }
}
