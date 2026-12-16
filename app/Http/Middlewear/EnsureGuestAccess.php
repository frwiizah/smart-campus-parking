<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuestAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('guest_user.token')) {
            return redirect()
                ->route('guest.access')
                ->with('error', 'Please complete Guest Access first.');
        }

        return $next($request);
    }
}
