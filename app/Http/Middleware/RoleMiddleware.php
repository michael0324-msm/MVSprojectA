<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Check if user is logged in
        if (!Session::has('logged_id')) {
            return redirect('/');
        }

        // Check role
        if (Session::get('logged_role') != $role) {
            abort(403);
        }


        return $next($request);
    }
}
