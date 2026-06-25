<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Route;

class RouteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cities = Cities::all();
        $routes = Route::with('start_city','end_city')->get();
        return view('admin::routes', compact('cities','routes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            $route = new Route();
            $route->starting_city = $request->starting_city;
            $route->ending_city = $request->ending_city;
            $route->created_by = auth()->user()->id;
            $route->save();
            return response()->json(['message' => 'success', 'status' => true], 200);

        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return Route::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        try {
            $route = Route::findOrFail($id);
            $route->starting_city = $request->starting_city;
            $route->ending_city = $request->ending_city;
            $route->updated_by = auth()->user()->id;
            $route->update();
            return response()->json(['message' => 'success', 'status' => true], 200);

        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $route = Route::findOrFail($id);
        $route->deleted_by = auth()->user()->id;
        $route->update();
        $route->delete();

        return response()->json(['message' => 'success', 'status' => true]);
    }
}
