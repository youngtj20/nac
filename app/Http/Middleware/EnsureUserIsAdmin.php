<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('admin.login');
        }

        if (! $user->is_active || ! in_array($user->role, ['admin', 'editor'], true)) {
            auth()->logout();

            return redirect()->route('admin.login')->withErrors([
                'email' => 'This account is not permitted to access the administration area.',
            ]);
        }

        return $next($request);
    }
}
