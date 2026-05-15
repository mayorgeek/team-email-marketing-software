<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if ($request->user() && $request->method() !== 'GET') {
            $route = $request->route();
            $action = $route ? $route->getActionMethod() : 'unknown';
            $controller = $route ? class_basename($route->getControllerClass()) : 'unknown';

            ActivityLog::create([
                'user_id' => $request->user()->id,
                'action' => $controller . '@' . $action,
                'model_type' => null,
                'model_id' => null,
                'description' => $request->method() . ' ' . $request->path(),
                'properties' => [
                    'method' => $request->method(),
                    'path' => $request->path(),
                    'route_name' => $route ? $route->getName() : null,
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }
    }
}
