<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $routes = collect(Route::getRoutes());
    $apiRoutes = [];

    foreach ($routes as $route) {
        // Only include API routes
        if (str_starts_with($route->uri, 'api')) {
            $methods = implode(', ', $route->methods);
            $action = $route->getActionName();
            
            // Skip if it's a closure
            if ($action === 'Closure') {
                $action = 'Anonymous';
            }
            
            $apiRoutes[] = [
                'method' => $methods,
                'uri' => '/' . $route->uri,
                'action' => $action,
                'middleware' => $route->middleware() ?? []
            ];
        }
    }

    // Get database schema automatically
    $databaseSchema = [];
    $tables = ['users', 'emails', 'email_recipients', 'attachments', 'companies'];
    
    foreach ($tables as $table) {
        if (Schema::hasTable($table)) {
            $columns = Schema::getColumnListing($table);
            
            $databaseSchema[$table] = [
                'fields' => $columns
            ];
        }
    }

    return response()->json([
        'message' => 'Gmail Clone API',
        'version' => '1.0.0',
        'total_routes' => count($apiRoutes),
        'endpoints' => $apiRoutes,
        'database_schema' => $databaseSchema
    ]);
});