<?php

namespace App\Http\Middleware;

use App\Models\AccessLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogUserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        AccessLog::create([
            'user_id' => Auth::id(),
            'method' => $request->method(),
            'path' => $request->path(),
            'route_name' => optional($request->route())->getName(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status_code' => (string) $response->getStatusCode(),
            'payload' => json_encode($request->except(['_token', '_method'])),
            'log_type' => 'access',
        ]);

        return $response;
    }
}
