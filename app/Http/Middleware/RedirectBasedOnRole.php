<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            if ($user->hasRole('Admin')) {
                if (!$request->is('admin*')) {
                    return redirect('/admin/dashboard');
                }
            } elseif ($user->hasRole('Manager')) {
                if (!$request->is('manager*')) {
                    return redirect('/manager/dashboard');
                }
            } elseif ($user->hasRole('Employee')) {
                if (!$request->is('employee*')) {
                    return redirect('/employee/schedule');
                }
            } elseif ($user->hasRole('User')) {
                if (!$request->is('user*')) {
                    return redirect('/user/dashboard');
                }
            }
        }

        return $next($request);
    }
}
