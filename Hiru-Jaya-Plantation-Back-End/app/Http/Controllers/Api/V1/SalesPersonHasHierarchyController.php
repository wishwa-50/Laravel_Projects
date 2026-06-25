<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SalesPersonHasHierarchy;
use App\Models\SalesPerson;
use App\Models\Hierarchy;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreSalesPersonHasHierarchyRequest;
use App\Http\Requests\Api\V1\UpdateSalesPersonHasHierarchyRequest;
use App\Services\Api\V1\SalesPersonHasHierarchyService;
use App\Http\Resources\Api\V1\SalesPersonHasHierarchyResource;
use App\Http\Resources\Api\V1\SalesPersonHasHierarchyCollection;
use App\Http\Resources\Api\V1\SalesPersonResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class SalesPersonHasHierarchyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, SalesPersonHasHierarchyService $salesPersonHasHierarchyService)
    {
        try {
            $salesPersonHasHierarchies = $salesPersonHasHierarchyService->filter($request->all());

            return responseSuccess(new SalesPersonHasHierarchyCollection($salesPersonHasHierarchies));
        } catch (Throwable $th) {
            Log::error('Hierarchies show failed', ['error' => $th]);

            return responseError(__('Hierarchies not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSalesPersonHasHierarchyRequest $request, SalesPersonHasHierarchyService $salesPersonHasHierarchyService)
    {
        DB::beginTransaction();
        try {
            $sales_person = SalesPerson::findOrFail($request->sales_person_id);

            if($request->reporting_sales_person_id){
                $reporting_sales_person = SalesPersonHasHierarchy::where('sales_person_id' ,$request->reporting_sales_person_id)->first();
                // dd($reporting_sales_person->branch_id);

                if($reporting_sales_person->branch_id != $request->branch_id){
                    return responseError('Reporting sales person is in different branch', Response::HTTP_BAD_REQUEST);
                }

                // if($sales_person->hierarchy->position != $reporting_sales_person->position){
                //     return responseError('Reporting sales person position miss match', Response::HTTP_BAD_REQUEST);
                // }
            }

            $heirarchy_id = Hierarchy::findOrFail($request->heirarchy_id);
            $branch = Branch::findOrFail($request->branch_id);

            //check matching branch
            if ($sales_person->branch_id != $sales_person->branch_id) {
                return responseError('Branch miss match', Response::HTTP_BAD_REQUEST);
            }

            //check regarding branch has that position already
            // if ($branch->hierarchy_persons()->where('heirarchy_id', $request->heirarchy_id)->exists()) {
            //     return responseError('Already assigned someone else for this position in this branch', Response::HTTP_BAD_REQUEST);
            // }

            //check person has parent
            if ($sales_person->reporting_sales_person_hierarchy_id !== null) {
                return responseError('Cant assign this position for this person', Response::HTTP_BAD_REQUEST);
            }

            $salesPersonHasHierarchy = $salesPersonHasHierarchyService->create($request->validated());
            DB::commit();

            return responseSuccess(new SalesPersonHasHierarchyResource($salesPersonHasHierarchy));
        } catch (Throwable $th) {
            dd($th);
            Log::error('SalesPersonHasHierarchy creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' SalesPersonHasHierarchy Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $salesPersonHasHierarchy = SalesPersonHasHierarchy::findOrFail($id);

            return responseSuccess(new SalesPersonHasHierarchyResource($salesPersonHasHierarchy));
        } catch (Throwable $th) {
            Log::error('SalesPersonHasHierarchy show failed', ['error' => $th]);

            return responseError(__('SalesPersonHasHierarchy not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSalesPersonHasHierarchyRequest $request, SalesPersonHasHierarchyService $salesPersonHasHierarchyService, string $id)
    {
        DB::beginTransaction();
        try {
            $sales_person = SalesPerson::findOrFail($request->sales_person_id);
            $sales_person_has_hierarchy = SalesPersonHasHierarchy::findOrFail($id);
            //$heirarchy_id = Hierarchy::findOrFail($request->heirarchy_id);
            //$branch = Branch::findOrFail($request->branch_id);

            //check matching branch
            if ($sales_person->branch_id != $request->branch_id) {
                return responseError('Branch miss match', Response::HTTP_BAD_REQUEST);
            }
            //check sales person branch missmatch
             if ($sales_person->branch_id != $sales_person_has_hierarchy->branch_id) {
                return responseError('sales person branch miss match', Response::HTTP_BAD_REQUEST);
            }

            //check person has parent
            if ($sales_person->reporting_sales_person_hierarchy_id !== null) {
                return responseError('Cant assign this position for this person because he has reporting sales person', Response::HTTP_BAD_REQUEST);
            }


            $salesPersonHasHierarchy = SalesPersonHasHierarchy::findOrFail($id);
            $salesPersonHasHierarchy = $salesPersonHasHierarchyService->update($salesPersonHasHierarchy, $request->validated());
            DB::commit();

            return responseSuccess(new SalesPersonHasHierarchyResource($salesPersonHasHierarchy));
        } catch (Throwable $th) {
            Log::error('SalesPersonHasHierarchy update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // public function get_persons_hierarchies_orderwise($id)
    // {
    //     $hierarchy = Hierarchy::with('hierarchy_persons.sales_person')
    //         ->where('order', $id)
    //         ->first();

    //     if (!$hierarchy) {
    //         return responseSuccess([]);
    //     }

    //     $salesPersons = $hierarchy->hierarchy_persons->pluck('sales_person');

    //     return responseSuccess(SalesPersonResource::collection($salesPersons));
    // }

        public function get_persons_hierarchies_orderwise($id)
    {
        $hierarchy_persons = SalesPersonHasHierarchy::with(['sales_person','position'])
        ->whereHas('position', function($q) use ($id) {
            $q->where('order', $id);
        })
        ->get();
        // dd($hierarchy_persons);
        return responseSuccess(SalesPersonHasHierarchyResource::collection($hierarchy_persons));
    }

    public function get_persons_hierarchies_branchwise($id){
        $hierarchy_persons = SalesPersonHasHierarchy::where('branch_id',$id)->get();
        return responseSuccess(SalesPersonHasHierarchyResource::collection($hierarchy_persons));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
