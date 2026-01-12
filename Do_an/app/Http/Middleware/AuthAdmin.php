<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Admin role = 1
        // User role = 0

        if(Auth::check()){

            if(Auth::user()->role == '1'){
                return $next($request);
            } else{
                return redirect(route('home'))->with('error','Bạn không được truy cập trang vừa rồi');
            }
            
        }

            return redirect(route('login'))->with('error','Đăng nhập để được truy cập');

        return $next($request);
    }
}
