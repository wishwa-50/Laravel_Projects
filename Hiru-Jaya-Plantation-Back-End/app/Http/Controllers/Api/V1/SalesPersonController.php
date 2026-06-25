<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SalesPerson;
use App\Http\Resources\Api\V1\SalesPersonCollection;
use App\Http\Resources\Api\V1\SalesPersonResource;
use App\Http\Requests\Api\V1\StoreSalesPersonRequest;
use App\Models\SalesPersonHasHierarchy;
use Illuminate\Http\Request;
use App\Services\Api\V1\SalesPersonService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use App\Enums\UserStatus;
use Throwable;

class SalesPersonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, SalesPersonService $salesPersonService)
    {
        try {
            $salesPersons = $salesPersonService->filter($request->all());

            return responseSuccess(new SalesPersonCollection($salesPersons));
        } catch (Throwable $th) {
            Log::error('Sales Persons show failed', ['error' => $th]);

            return responseError(__('Sales Persons not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSalesPersonRequest $request, SalesPersonService $salesPersonService)
    {
        // dd($request->all());

        DB::beginTransaction();
        try {

            if ($request->reporting_sales_person_hierarchy_id) {
                $reporting_sales_person_hierarchy = SalesPersonHasHierarchy::findOrFail($request->reporting_sales_person_hierarchy_id);
                if ($reporting_sales_person_hierarchy->branch_id != $request->branch_id) {
                    return responseError('Reporting sales person is in different branch', Response::HTTP_BAD_REQUEST);
                }
            }

            // $salesPerson = $salesPersonService->create(
            //     $request->validated(),
            //     $request->file('sales_person_photo'),
            //     $request->file('nic_front_photo'),
            //     $request->file('nic_back_photo'),
            // );
            $salesPerson = $salesPersonService->create($request->validated());
            DB::commit();

            return responseSuccess(new SalesPersonResource($salesPerson), 'SalesPerson created successfully');
        } catch (Throwable $th) {
            // dd($th);
            Log::error('SalesPerson creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('SalesPerson Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $salesPerson = SalesPerson::findOrFail($id);

            return responseSuccess(new SalesPersonResource($salesPerson));
        } catch (Throwable $th) {
            Log::error('SalesPerson show failed', ['error' => $th]);

            return responseError(__('SalesPerson not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSalesPersonRequest $request, SalesPersonService $salesPersonService, string $id)
    {
        // dd($request->all());

        DB::beginTransaction();
        try {
            $salesPerson = SalesPerson::findOrFail($id);
            $salesPerson = $salesPersonService->update($salesPerson, $request->validated());
            DB::commit();

            return responseSuccess(new SalesPersonResource($salesPerson), 'SalesPerson updated successfully');
        } catch (Throwable $th) {
            dd($th);
            Log::error('SalesPerson update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function approve_sales_person($id)
    {
        DB::beginTransaction();
        try {
            $salesPerson = SalesPerson::findOrFail($id);

            if ($salesPerson->status === UserStatus::REJECTED->value) {
                return responseError('Cannot approve a rejectd salesPerson');
            } elseif ($salesPerson->status === UserStatus::ACTIVE->value) {
                return responseError('SalesPerson is already approved');
            }

            $salesPerson->status = UserStatus::ACTIVE->value;
            $salesPerson->save();
            DB::commit();

            return responseSuccess(new SalesPersonResource($salesPerson), 'SalesPerson approved successfully');
        } catch (Throwable $th) {
            // dd($th);
            Log::error('SalesPerson approval failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('SalesPerson approval failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function reject_sales_person($id)
    {
        DB::beginTransaction();
        try {
            $salesPerson = SalesPerson::findOrFail($id);

            if ($salesPerson->status === UserStatus::REJECTED->value) {
                return responseError('SalesPerson is already rejected');

            } elseif ($salesPerson->status === UserStatus::ACTIVE->value) {
                return responseError('Cannot reject an active salesPerson');
            }

            $salesPerson->status = UserStatus::REJECTED->value;
            $salesPerson->save();
            DB::commit();

            return responseSuccess(new SalesPersonResource($salesPerson), 'SalesPerson rejected successfully');
        } catch (Throwable $th) {
            // dd($th);
            Log::error('SalesPerson reject failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('SalesPerson approval failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_sales_person_branchwise($id)
    {
        $salesPersons = SalesPerson::where('branch_id', $id)->get();
        return responseSuccess(SalesPersonResource::collection($salesPersons));
    }

    public function get_sales_person_codewise($id)
    {
        try {
            $salesPerson = SalesPerson::where('sales_code', $id)->get();
            return responseSuccess(SalesPersonResource::collection($salesPerson));
        } catch (Throwable $th) {
            // dd($th);
            return responseError(__('SalesPerson not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

    }

    public function delete_sales_person($id)
    {
        DB::beginTransaction();
        try {
            $sales_person = SalesPerson::findOrFail($id);
            $sales_person_has_hierarchy = SalesPersonHasHierarchy::where('sales_person_id', $id)->first();

            // dd($sales_person_has_hierarchy->child_sales_persons);

            // if ($user->status !== UserStatus::REJECTED->value) {
            //     return responseError('Only rejected users can be deleted');
            // }

            if ($sales_person_has_hierarchy) {
                if ($sales_person_has_hierarchy->child_sales_persons()->doesntExist()) {
                    $sales_person->delete();
                } else {
                    return responseError('Cannot delete sales person with subordinates', Response::HTTP_BAD_REQUEST);
                }
            } else {
                $sales_person->delete();
            }

            DB::commit();

            return responseSuccess(__('Sales Person deleted successfully'));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Sales Person deletion failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Sales Person deletion failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
