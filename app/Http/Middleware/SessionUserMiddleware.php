<?php

namespace App\Http\Middleware;

use App\Models\UserAccounts;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class SessionUserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('logged_id') || !Session::has('logged_user')) {
            return redirect()->route('login');
        }

        $user = UserAccounts::find(Session::get('logged_id'));

        if (!$user) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }
        if ($user->role === 'student' && $user->must_change_password) {
            Session::put('pending_password_change_user_id', $user->id);
            return redirect()
                ->route('password.change.form')
                ->with('message', 'You must change your password before accessing the dashboard.');
        }

        return $next($request);
    }
}
