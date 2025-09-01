<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class islogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            // لو المستخدم مش مسجل دخول، ارجعه للصفحة الرئيسية أو login
            return redirect()-route('login');
        }

        return $next($request); // لو مسجل دخول، يكمل الطلب
    }
}
