<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Session::has('user_role')) {
            return redirect()->route('auth.showLogin');
        }

        $userRole = Session::get('user_role');

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        return response()->json(['error' => 'Unauthorized access'], 403);
    }
}
