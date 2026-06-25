<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Http\Resources\Api\V1\CustomerCollection;
use App\Http\Resources\Api\V1\CustomerResource;
use App\Http\Requests\Api\V1\StoreCustomerRequest;
use Illuminate\Http\Request;
use App\Services\Api\V1\CustomerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CustomerService $customerService)
    {
        try {
            $customers = $customerService->filter($request->all());

            return responseSuccess(new CustomerCollection($customers));
        } catch (Throwable $th) {
            Log::error('Customers show failed', ['error' => $th]);

            return responseError(__('Customers not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRequest $request, CustomerService $customerService)
    {
        DB::beginTransaction();
        try {
            $customer = $customerService->create( $request->validated());
            DB::commit();

            return responseSuccess(new CustomerResource($customer));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Customer creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('Customer Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $customer = Customer::findOrFail($id);

            return responseSuccess(new CustomerResource($customer));
        } catch (Throwable $th) {
            Log::error('Customer show failed', ['error' => $th]);

            return responseError(__('Customer not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCustomerRequest $request, CustomerService $customerService, string $id)
    {
        // dd($request->all());

        DB::beginTransaction();
        try {
            $customer = Customer::findOrFail($id);
            $customer = $customerService->update($customer, $request->validated());
            DB::commit();

            return responseSuccess(new CustomerResource($customer));
        } catch (Throwable $th) {
            Log::error('Customer update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // public function approve_sales_person($id)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $customer = Customer::findOrFail($id);

    //         if ($customer->status === UserStatus::REJECTED->value) {
    //             return responseError('Cannot approve a rejectd customer');
    //         } elseif ($customer->status === UserStatus::ACTIVE->value) {
    //             return responseError('Customer is already approved');
    //         }

    //         $customer->status = UserStatus::ACTIVE->value;
    //         $customer->save();
    //         DB::commit();

    //         return responseSuccess(new CustomerResource($customer));
    //     } catch (Throwable $th) {
    //         dd($th);
    //         Log::error('Customer approval failed', ['error' => json_encode($th)]);
    //         DB::rollBack();

    //         return responseError(__('Customer approval failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
    //     }
    // }

    // public function reject_sales_person($id)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $customer = Customer::findOrFail($id);

    //         if ($customer->status === UserStatus::REJECTED->value) {
    //             return responseError('Customer is already rejected');

    //         } elseif ($customer->status === UserStatus::ACTIVE->value) {
    //             return responseError('Cannot reject an active customer');
    //         }

    //         $customer->status = UserStatus::REJECTED->value;
    //         $customer->save();
    //         DB::commit();

    //         return responseSuccess(new CustomerResource($customer));
    //     } catch (Throwable $th) {
    //         dd($th);
    //         Log::error('Customer approval failed', ['error' => json_encode($th)]);
    //         DB::rollBack();

    //         return responseError(__('Customer approval failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
    //     }
    // }

    public function get_customers_branchwise($id)
    {
        $customers = Customer::where('branch_id', $id)->get();
        return responseSuccess(CustomerResource::collection($customers));
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
