<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SwitchTenantDatabase
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //Skip switching if running tests
        if (app()->environment('testing')) {
            return $next($request);
        }
        // $tenantName = $request->header('tenant');
        $tenantName = 'laravel';

        

        // dd($tenantName);
        if (! $tenantName) {
            return response()->json(['error' => 'Tenant name is missings.'], 400);
        }

        $defaultConnection = config('database.default');

        if ($defaultConnection === 'sqlite') {

            $databasePath = database_path("{$tenantName}.sqlite");

            if (! file_exists($databasePath)) {
                return response()->json(['error' => "Tenant '{$tenantName}' not found."], 404);
            }

            Config::set('database.connections.sqlite.database', $databasePath);

            DB::purge('sqlite');
            DB::reconnect('sqlite');
            DB::setDefaultConnection('sqlite');
        } elseif ($defaultConnection === 'mysql') {
            $dbName = $tenantName;

            try {
                DB::purge('mysql');

                // Clone and modify config at runtime
                $mysqlConfig = config('database.connections.mysql');
                $mysqlConfig['database'] = $dbName;

                Config::set('database.connections.tenant_mysql', $mysqlConfig);

                DB::reconnect('tenant_mysql');
                DB::setDefaultConnection('tenant_mysql');
            } catch (\Exception $e) {
                return response()->json(['error' => "Could not connect to MySQL tenant DB: {$e->getMessage()}"], 500);
            }
        }

        return $next($request);
    }
}
