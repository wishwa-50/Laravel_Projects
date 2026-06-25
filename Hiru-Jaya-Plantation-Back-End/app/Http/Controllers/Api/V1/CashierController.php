<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\CashierTransactionRequest;
use App\Http\Resources\Api\V1\UserCollection;
use App\Models\Cashier;
use App\Models\CashierTransaction;
use App\Models\CashRegister;
use App\Models\FinanceChartOfAccount;
use App\Models\PaymentCollectionCheque;
use App\Models\ProposalChargeHistory;
use App\Traits\GetCollectionSummary;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreCashierRequest;
use App\Services\Api\V1\CashierService;
use App\Http\Resources\Api\V1\CashierResource;
use App\Http\Resources\Api\V1\CashierCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class CashierController extends Controller
{
    use GetCollectionSummary;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CashierService $cashierService)
    {
        try {
            $cashiers = $cashierService->filter($request->all());

            return responseSuccess(new CashierCollection($cashiers));
        } catch (Throwable $th) {
            Log::error('Cashiers show failed', ['error' => $th]);

            return responseError(__('Cashiers not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCashierRequest $request, CashierService $cashierService)
    {
        // dd(Auth::user()->id);
        DB::beginTransaction();
        try {
            $cashier = $cashierService->create($request->validated());
            DB::commit();

            return responseSuccess(new CashierResource($cashier));
        } catch (Throwable $th) {
            //    dd($th);
            Log::error('Cashier creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' Cashier Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $cashier = Cashier::findOrFail($id);

            return responseSuccess(new CashierResource($cashier));
        } catch (Throwable $th) {
            Log::error('Cashier show failed', ['error' => $th]);

            return responseError(__('Cashier not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCashierRequest $request, CashierService $cashierService, string $id)
    {
        DB::beginTransaction();
        try {
            $cashier = Cashier::findOrFail($id);
            $cashier = $cashierService->update($cashier, $request->validated());
            DB::commit();

            return responseSuccess(new CashierResource($cashier));
        } catch (Throwable $th) {
            Log::error('Cashier update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete_cashier(CashierService $cashierService, string $id)
    {
        DB::beginTransaction();
        try {
            $cashier = Cashier::findOrFail($id);
            $cashierService->delete($cashier);
            DB::commit();

            return responseSuccess(__('Cashier deleted successfully'));
        } catch (Throwable $th) {
            DB::rollBack();
            Log::error('Cashier delete failed', ['error' => json_encode($th)]);
            return responseError(__('delete failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_gls()
    {
        try {
            $gls = FinanceChartOfAccount::where('is_cash_bank', 1)->get();
            return responseSuccess($gls);
        } catch (Throwable $th) {
            Log::error('Get GLs failed', ['error' => json_encode($th)]);

            return responseError(__('Fetch GLs failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_cashier_topup()
    {
        try {
            $data = CashierTransaction::with('branch', 'user', 'cashier', 'account')->latest()->get();
            return responseSuccess($data);
        } catch (Throwable $th) {
            Log::error('Get Cashier Topups failed', ['error' => json_encode($th)]);

            return responseError(__('Fetch cahier topups failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_cashier_active_users($id)
    {
        try {
            $cashier = Cashier::with([
                'users.user' => function ($query) {
                    $query->where('status', 'active');
                }
            ])
                ->where('id', $id)
                ->first();

            $activeUsers = $cashier->users->filter(function ($pivot) {
                return $pivot->user !== null;
            })->pluck('user');
            // dd($users);
            return responseSuccess(new UserCollection($activeUsers));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Get Cashier Topups failed', ['error' => json_encode($th)]);

            return responseError(__('Fetch cahier topups failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function transaction_store(CashierTransactionRequest $request, CashierService $cashierService)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $cashierService->top_up_cashier($request);

            DB::commit();
            return responseSuccess(__('Trasnsaction Successful'));
        } catch (\Throwable $th) {
            // dd($th);
            DB::rollBack();
            return responseError(__('Transaction Failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function check_status()
    {
        try {
            $is_active = CashRegister::where('user_id', auth()->user()->id)
                ->where('status', '1')
                ->whereDate('date', '!=', now()->toDateString())
                ->latest('id')
                ->first();
            $is_open_today = CashRegister::where('user_id', auth()->user()->id)
                ->where('status', '1')
                ->whereDate('date', now()->toDateString())
                ->latest('id')
                ->first();
            return response()->json(['is_open_today' => $is_open_today ? true : false, 'is_active' => $is_active ? true : false], 200);
        } catch (Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function get_cash_in_hand(Request $request)
    {
        try {
            $startDate = Carbon::parse($request->date)->startOfDay();
            $endDate = Carbon::parse($request->date)->endOfDay();

            $user_id = $request->user_id ?? auth()->user()->id;

            $cash_register = CashRegister::where('user_id', $user_id)
                ->where('status', '1')
                ->latest('id')
                ->first();

            // dd($cash_register);

            if (!$cash_register) {
                return 1;
            }

            // Get collection summary
            $collection_data = $this->get_collection_summary($startDate, $endDate, $cash_register->id, $user_id);
            $total_cash_collection = $collection_data['installment_payments']['cash'] + $collection_data['full_payments']['cash'];
            $total_cashier_top_up = $this->total_cashier_topup($startDate, $endDate, $cash_register->cashier_id, $cash_register->id, $user_id);
            $total_cash_banked = $this->cash_bank($startDate, $endDate, $cash_register->id, $user_id);
            $total_cash_in_hand = $total_cash_collection - $total_cash_banked;
            $opening_cash_balance = $this->opening_balance('cash', $user_id);

            // dd($total_cash_banked);

            $total_cash_in_hand = number_format(($total_cashier_top_up + $total_cash_in_hand + $opening_cash_balance),2);
            // dd($total_cash_in_hand);
             return responseSuccess(['cash_in_hand' => $total_cash_in_hand]);


        } catch (Throwable $th) {
            Log::error('Get Cash In Hand failed', ['error' => json_encode($th)]);

            return responseError(__('Fetch Cash In Hand failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

     public function get_cheque_in_hand(){
        try {
            $cash_register = CashRegister::where('user_id',auth()->user()->id)->where('status', 1)->latest('id')->first();
            $cheque_in_hand = (new PaymentCollectionCheque())->getTodayChequeTotal($cash_register->id);
            return responseSuccess(['cheque_in_hand' => $cheque_in_hand]);
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Get cheque in hand failed', ['error' => $th]);

            return responseError(__('Get cheque in hand failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }




}
