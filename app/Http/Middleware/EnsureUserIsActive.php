<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
	private const IDLE_TIMEOUT_SECONDS = 600;

	public function handle(Request $request, Closure $next): Response
	{
		$lastActivity = $request->session()->get('last_activity_at');

		if (
			Auth::check()
			&& $lastActivity !== null
			&& now()->timestamp - $lastActivity >= self::IDLE_TIMEOUT_SECONDS
		) {
			Auth::logout();
			$request->session()->invalidate();
			$request->session()->regenerateToken();

			return redirect()->route('login')->with('status', 'You were logged out due to inactivity.');
		}

		if (Auth::check()) {
			$request->session()->put('last_activity_at', now()->timestamp);
		}

		return $next($request);
	}
}
