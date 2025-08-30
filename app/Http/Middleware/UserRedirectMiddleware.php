<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserRedirectMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // dd("catch at UserRedirectMiddleware");
        // return (Auth::check() && Auth::user()->role_id == 2) || !Auth::check() ? $next($request) : redirect('/');
        if(Auth::check() && Auth::user()->module_id !=  2  ){
            // dd("admin panel");
            return redirect('/admin/dashboard');
        }else if((Auth::check() && Auth::user()->module_id ==  2 ) || !Auth::check()){
            // dd("user panel");
            return $next($request);
        }
    }
}
