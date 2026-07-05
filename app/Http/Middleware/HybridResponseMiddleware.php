<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HybridResponseMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // If the request expects JSON or is explicitly an API route, return as is
        if ($request->expectsJson() || $request->is('api/*')) {
            return $response;
        }

        // If it's a JSON response but being accessed via the web (browser)
        if ($response instanceof \Illuminate\Http\JsonResponse) {
            $data = $response->getData(true);

            // Attempt to derive a view name from the route name or action
            $action = $request->route() ? $request->route()->getActionName() : '';
            // Example action: App\Http\Controllers\Api\VendorApiController@getInfluencers
            $viewName = 'fallback'; // Default generic fallback view

            if (str_contains($action, '@')) {
                [$controller, $method] = explode('@', $action);
                $controllerName = class_basename($controller);
                
                // e.g. VendorApiController -> vendor_api
                $viewPrefix = strtolower(str_replace('Controller', '', $controllerName));
                
                // e.g. vendor_api.get_influencers
                $viewName = $viewPrefix . '.' . strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $method));
            }

            // Check if the specific view exists
            if (view()->exists($viewName)) {
                return response()->view($viewName, ['data' => $data]);
            }

            // Fallback view to gracefully show data if specific view is missing
            return response()->view('fallback', ['data' => $data, 'intendedView' => $viewName]);
        }

        return $response;
    }
}
