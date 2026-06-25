<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CollectionTMP;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreCollectionRequest;
use App\Services\Api\V1\CollectionService;
use App\Http\Resources\Api\V1\CollectionResource;
use App\Http\Resources\Api\V1\CollectionCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CollectionService $collectionService)
    {
        try {
            $collections = $collectionService->filter($request->all());

            return responseSuccess(new CollectionCollection($collections));
        } catch (Throwable $th) {
            Log::error('Collections show failed', ['error' => $th]);

            return responseError(__('Collections not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCollectionRequest $request, CollectionService $collectionService)
    {
        DB::beginTransaction();
        try {
            $collection = $collectionService->create($request->validated());
            DB::commit();

            return responseSuccess(new CollectionResource($collection));
        } catch (Throwable $th) {
            //    dd($th);
            Log::error('CollectionTMP creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' CollectionTMP Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $collection = CollectionTMP::findOrFail($id);

            return responseSuccess(new CollectionResource($collection));
        } catch (Throwable $th) {
            Log::error('CollectionTMP show failed', ['error' => $th]);

            return responseError(__('CollectionTMP not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCollectionRequest $request, CollectionService $collectionService, string $id)
    {
        DB::beginTransaction();
        try {
            $collection = CollectionTMP::findOrFail($id);
            $collection = $collectionService->update($collection, $request->validated());
            DB::commit();

            return responseSuccess(new CollectionResource($collection));
        } catch (Throwable $th) {
            Log::error('CollectionTMP update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function delete_collection(CollectionService $collectionService, $id)
    {
        DB::beginTransaction();
        try {
            $collection = CollectionTMP::findOrFail($id);
            $collectionService->delete($collection);
            DB::commit();

            return responseSuccess(__('CollectionTMP deleted successfully'));
        } catch (Throwable $th) {
            // dd($th);
            DB::rollBack();
            Log::error('CollectionTMP delete failed', ['error' => $th->getMessage()]);
            return responseError(__('Delete failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getCollectionsSummary(Request $request)
    {

        $from = $request->input('from_date');
        $to = $request->input('to_date');

        $query = CollectionTMP::query();

        // If a date range is given
        if ($from && $to) {
            $query->whereBetween('collection_date', [$from, $to]);
        } else {
            // Default: today's records
            $query->whereDate('collection_date', Carbon::today());
        }

        if(Auth::user()->hasRole('Super Admin')){
            $collections = $query->with('enteredBy')->get();
        }else{
            $collections = $query->with('enteredBy')->where('entered_by',Auth::user()->id)->get();
        }
        $total = $collections->sum('amount');

        return response()->json([
            'status' => true,
            'message' => 'Collection summary retrieved successfully',
            'total_amount' => $total,
            'total_records' => $collections->count(),
            'data' => $collections
        ]);
    }

    public function getCollections_by_user($userId){
        $collections = CollectionTMP::with('enteredBy')->where('entered_by',$userId)->get();
        $total = $collections->sum('amount');
        return response()->json([
            'status' => true,
            'message' => 'Collection summary retrieved successfully',
            'total_amount' => $total,
            'total_records' => $collections->count(),
            'data' => $collections
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
