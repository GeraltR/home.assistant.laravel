<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DashboardPassword
{
    /**
     * HTTP Basic Auth for the dashboard, with one user configured in .env.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = (string) config('services.dashboard.user');
        $hash = (string) config('services.dashboard.password_hash');

        if ($user === '' || $hash === '') {
            // Fail closed: a production server without credentials shows nothing.
            abort_if(app()->environment('production'), 503);

            return $next($request);
        }

        $userMatches = hash_equals($user, (string) $request->getUser());
        $passwordMatches = password_verify((string) $request->getPassword(), $hash);

        if (! $userMatches || ! $passwordMatches) {
            return response('Unauthorized', 401, ['WWW-Authenticate' => 'Basic realm="HA"']);
        }

        return $next($request);
    }
}
