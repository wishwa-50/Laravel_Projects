<?php

namespace App\Providers;

use App\Models\AppSettings;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Manually load helper if composer autoload didn't pick it up
        $helperPath = app_path('Helpers/SessionHelper.php');
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\RouteHasOfficer::observe(\App\Observers\RouteHasOfficerObserver::class);

        // Register Blade Directive for Privileges
        \Illuminate\Support\Facades\Blade::if('hasPrivilege', function ($expression) {
            return has_privilege($expression);
        });

        try {
            if (Schema::hasTable('app_settings')) {
                $settings = AppSettings::all();
                config(['app.settings' => $settings]);
                view()->share('appSettings', $settings);
            }

            // Share branches with navbar for Admin users (branch_access == 1)
            view()->composer('layout.navbar', function ($view) {
                if (session('branch_access') === 1 && !isset($view->branch)) {
                    $branches = DB::table('branch')->get();
                    $view->with('branch', $branches);
                }
            });

            // Activity Log: Snapshot User Name
            \Spatie\Activitylog\Models\Activity::saving(function (\Spatie\Activitylog\Models\Activity $activity) {
                $user = user_data();
                // If there's an authenticated user and no "causer_name" property yet
                if ($user) {
                    $activity->properties = $activity->properties->merge([
                        'causer_name' => $user->full_name ?? 'Unknown User',
                        'ip' => request()->ip()
                    ]);
                }
            });

            if (config('app.env') === 'production') {
                \URL::forceScheme('https');
            }
        } catch (\Exception $e) {
            // Log and skip during deploy if DB is not ready
            logger()->warning("Skipping settings load: " . $e->getMessage());
        }
    }
}
