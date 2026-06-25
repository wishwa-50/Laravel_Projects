<?php

namespace App\Observers;

use App\Models\RouteHasOfficer;
use App\Models\Route;

class RouteHasOfficerObserver
{
    /**
     * Handle the RouteHasOfficer "created" event.
     */
    public function created(RouteHasOfficer $routeHasOfficer): void
    {
        $this->updateOfficerCount($routeHasOfficer->route_id);
    }

    /**
     * Handle the RouteHasOfficer "updated" event.
     */
    public function updated(RouteHasOfficer $routeHasOfficer): void
    {
        // Typically pivot updates might not change count, but if relationship changes (rare for pivot), safe to check
    }

    /**
     * Handle the RouteHasOfficer "deleted" event.
     */
    public function deleted(RouteHasOfficer $routeHasOfficer): void
    {
        $this->updateOfficerCount($routeHasOfficer->route_id);
    }

    /**
     * Handle the RouteHasOfficer "restored" event.
     */
    public function restored(RouteHasOfficer $routeHasOfficer): void
    {
        $this->updateOfficerCount($routeHasOfficer->route_id);
    }

    /**
     * Handle the RouteHasOfficer "force deleted" event.
     */
    public function forceDeleted(RouteHasOfficer $routeHasOfficer): void
    {
        $this->updateOfficerCount($routeHasOfficer->route_id);
    }

    private function updateOfficerCount($routeId)
    {
        $count = RouteHasOfficer::where('route_id', $routeId)->count();
        Route::where('id', $routeId)->update(['no_of_officers' => $count]);
    }
}
