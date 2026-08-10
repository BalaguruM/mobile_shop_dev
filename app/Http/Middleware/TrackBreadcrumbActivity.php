<?php

namespace App\Http\Middleware;

use Closure;

class TrackBreadcrumbActivity
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if (!auth()->check()) {
            return $response;
        }

        $routeName = $request->route()?->getName();

        if (!$routeName) {
            return $response;
        }

        $breadcrumbs = config('breadcrumbs');

        if (!isset($breadcrumbs[$routeName])) {
            return $response;
        }

        $config = $breadcrumbs[$routeName];

        $entityId = null;

        if (isset($config['entity_id_param'])) {
            $entityId = $request->route($config['entity_id_param']);
        }

        app('UserActivity')->logFromBreadcrumb([ 
            'module' => $config['module'] ?? null,
            'action' => $config['action'] ?? null,
            'entity_type' => $config['entity_type'] ?? null,
            'entity_id' => $entityId,
            'description' => $config['action'] . ' page accessed',
        ]);

        return $response;
    }
}
