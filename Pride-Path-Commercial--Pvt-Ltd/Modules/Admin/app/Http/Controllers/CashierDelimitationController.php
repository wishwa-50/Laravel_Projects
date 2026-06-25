<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\CashierDelimitationRequest;
use Modules\Admin\app\Models\CashCollection;
use Modules\Admin\app\Models\CashierDelimitation;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\Admin\app\Traits\GetCollectionSummary;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityCharge;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\GroupLoan\app\Models\GroupLoanCharges;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\Leasings\app\Models\LeasingFacilityCharge;
use Modules\Leasings\app\Models\LeasingPayment;
use Modules\Pawning\app\Models\PawningPayment;
use Modules\Pawning\app\Models\ProductHasCharge;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityCharge;
use Modules\PersonalLoan\app\Models\PersonalLoanPayment;

class CashierDelimitationController extends Controller
{
    use CommonCRUDTrait, GetCollectionSummary;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $date = now()->format('Y-m-d');
            if ($request->date) {
                $date = $request->date;
            }
            return view('admin::Cashier.delimitation', ['date' => $date]);
        } catch (\Throwable $th) {
            //throw $th;
        }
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
    public function store(CashierDelimitationRequest $request)
    {
        DB::beginTransaction();
        try {
            if ($request->excess_cash > 1) {
                return response()->json([
                    'message' => 'Excess cash cannot be greater than 1.',
                    'status' => false
                ], 500);
            }

            if ($request->excess_cash < 0) {
                return response()->json([
                    'message' => 'Excess cash cannot be negative.',
                    'status' => false
                ], 500);
            }

            if ($request->total_payments > 0 && $request->total_cash_in_hand <= 0) {
                return response()->json([
                    'message' => 'Please check cashier delimitation.',
                    'status' => false
                ], 500);
            }

            //  else {
            //     return response()->json(['message' => 'Please Check Cashier Delimitation..!!', 'status' => false], 500);
            // }
            $cash_register = CashRegister::where('user_id', auth()->user()->id)->latest('id')->first();

            if ($cash_register->status == 1) {
                $input = [
                    'cash_register_id' => $cash_register->id,
                    'micro_collections' => $request->micro_collections,
                    'bl_collections' => $request->bl_collections,
                    'pl_collections' => $request->pl_collections,
                    'hp_collections' => $request->hp_collections,
                    'pawning_collections' => $request->pawning_collections,
                    'total_cash_in_hand' => $request->total_cash_in_hand,
                    'excess_cash' => $request->excess_cash,
                ];
                $collection_data = CashCollection::create($input);
                foreach ($request->value as $index => $value) {
                    $input2 = [
                        'cash_collection_id' => $collection_data->id,
                        'count' => $request->count[$index],
                        'type' => $request->type[$index],
                        'value' => $request->value[$index],
                        'cash_blance' => $request->count[$index] * $request->value[$index]
                    ];
                    CashierDelimitation::create($input2);
                }
            } else {
                return response()->json(['message' => 'Not opened cashier ', 'status' => false], 500);
            }
            $cash_register->update(['status' => '0',
             'closing_blance' => $request->total_cash_in_hand,
             'cheque_closing_balance' => floatval(str_replace(',', '', $request->total_cheque_in_hand))
             ]);
            $cashier_user = CashierHasUser::where('user_id', auth()->user()->id)
                ->where('cashier_id', $cash_register->cashier_id)
                ->first();
            if ($cashier_user) {
                $cashier_user->update(['status' => 'inactive']);
            }
            DB::commit();
            return response()->json(['message' => 'Cashier Closed Successfully ',
            'cashier_closed'=>true,
            'next_path' => route('cashier.cash_registers.index'),
            'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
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
        return view('admin::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function get_all_collection_data(Request $request)
    {
        try {
            if( $request->user_id){
                $user_id = $request->user_id;
            }else{
                $user_id = auth()->user()->id;
            }
            $cash_register = CashRegister::where('user_id',$user_id)
                ->where('status', '1')
                ->latest('id')
                ->first();
                if (!$cash_register) {
                    return response()->json([
                        'message' => 'Please register cash before proceeding.',
                        'status' => false
                    ], 500);
                }

            $startDate = Carbon::parse($request->date)->startOfDay();
            $endDate = Carbon::parse($request->date)->endOfDay();
            $canceled_payments = $this->cancelled_payments($startDate, $endDate, $cash_register->id,$user_id);
            $pawning_payments = $this->pawning_payments($startDate, $endDate, $cash_register->id,$user_id);
            $collection_data = $this->get_collection_summary($startDate, $endDate, $cash_register->id,$user_id);
            $pawning_cash_Issued = $this->pawning_cash_Issued($startDate, $endDate, $cash_register->id,$user_id);
            $micro_payments = $collection_data['micro_payments']['cash'] + $collection_data['micro_payments']['cheque'] + $collection_data['micro_payments']['transfer'];
            $bl_payments = $collection_data['bl_payments']['cash'] + $collection_data['bl_payments']['cheque'] + $collection_data['bl_payments']['transfer'];
            $pl_payments = $collection_data['pl_payments']['cash'] + $collection_data['pl_payments']['cheque'] + $collection_data['pl_payments']['transfer'];
            $hp_payments = $collection_data['hp_payments']['cash'] + $collection_data['hp_payments']['cheque'] + $collection_data['hp_payments']['transfer'];

            $toatl_cash_collection = $collection_data['micro_payments']['cash'] + $collection_data['bl_payments']['cash'] + $collection_data['pl_payments']['cash'] + $collection_data['hp_payments']['cash'];
            $toatl_cheque_collection = $collection_data['micro_payments']['cheque'] + $collection_data['bl_payments']['cheque'] + $collection_data['pl_payments']['cheque'] + $collection_data['hp_payments']['cheque'];
            $toatl_transfer_collection = $collection_data['micro_payments']['transfer'] + $collection_data['bl_payments']['transfer'] + $collection_data['pl_payments']['transfer'] + $collection_data['hp_payments']['transfer'];

            $charges_collection = $this->get_charges_collection($startDate, $endDate, $cash_register->id,$user_id);

            $pawning_cash = 0;
                foreach ($charges_collection['pawning_charges'] as $ch) {
                    $pawning_cash += $ch; 
                }
            $total_cash_charges_collection = $charges_collection['micro_charges']['cash'] + $charges_collection['bl_cahrges']['cash'] + $charges_collection['pl_cahrges']['cash'] + $charges_collection['hp_cahrges']['cash'] + $pawning_cash;
            $total_cheque_charges_collection = $charges_collection['micro_charges']['cheque'] + $charges_collection['bl_cahrges']['cheque'] + $charges_collection['pl_cahrges']['cheque'] + $charges_collection['hp_cahrges']['cheque'];
            $total_transfer_charges_collection = $charges_collection['micro_charges']['transfer'] + $charges_collection['bl_cahrges']['transfer'] + $charges_collection['pl_cahrges']['transfer'] + $charges_collection['hp_cahrges']['transfer'];

            $micro_charges_collection = $charges_collection['micro_charges']['cash'] + $charges_collection['micro_charges']['cheque'] + $charges_collection['micro_charges']['transfer'];
            $bl_cahrges_collection = $charges_collection['bl_cahrges']['cash'] + $charges_collection['bl_cahrges']['cheque'] + $charges_collection['bl_cahrges']['transfer'];
            $pl_charges_collection = $charges_collection['pl_cahrges']['cash'] + $charges_collection['pl_cahrges']['cheque'] + $charges_collection['pl_cahrges']['transfer'];
            $hp_charges_collection = $charges_collection['hp_cahrges']['cash'] + $charges_collection['hp_cahrges']['cheque'] + $charges_collection['hp_cahrges']['transfer'];


            $member_fees = $this->get_meber_fees($startDate, $endDate,$user_id);
            //get total charges
            $charges = $this->get_charges($startDate, $endDate, $cash_register->id,$user_id);
            $all_charges = collect([]);
            
            $queries = [
                $micro_charges = $charges['micro_charges'],
                $bl_cahrges = $charges['bl_cahrges'],
                $pl_cahrges = $charges['pl_cahrges'],
                $hp_cahrges = $charges['hp_cahrges'],
                $pawning_charges = $charges['pawning_charges']
            ];
            foreach ($queries as $query) {
                $queryCollection = collect($query);
                $all_charges = $all_charges->merge($queryCollection)->groupBy('charges_type')->map(function ($grouped) {
                    return [
                        'charges_type' => $grouped->first()['charges_type'] ?? $grouped->first()->charges_type,
                        'total_amount' => $grouped->sum('total_amount'),
                    ];
                });
            }
            $merged_result = $all_charges->values()->toArray();
            $total_cahrges_amount = 0;
            foreach ($merged_result as $res) {
                $total_cahrges_amount += $res['total_amount'];
            }
            // $total_collection = ($micro_payments + $bl_payments + $pl_payments + $hp_payments + $pawning_payments + $member_fees + $total_cahrges_amount);
            $toatl_cash_collection_amount = $member_fees +  $toatl_cash_collection + $total_cash_charges_collection +  $pawning_payments;
            $toatl_cheque_collection_amount = $toatl_cheque_collection + $total_cheque_charges_collection;
            $toatl_tranfer_collection_amount = $total_transfer_charges_collection + $toatl_transfer_collection;

            $total_micro_payments = $micro_payments +  $micro_charges_collection;
            $total_bl_payments = $bl_payments + $bl_cahrges_collection;
            $total_hp_payments = $hp_payments + $hp_charges_collection;
            $total_pl_payments = $pl_payments + $pl_charges_collection;
            $totalpawning_payments = $pawning_payments + $pawning_cash;
            $opening_balance = $this->opening_balance('cash',$user_id);
            $total_cash_banked = $this->cash_bank($startDate, $endDate, $cash_register->id,$user_id);
            $cancelled_charges = $this->cancelled_charges($startDate, $endDate,$cash_register->id);
            $total_cash_in_hand = ($toatl_cash_collection_amount - ($total_cash_banked + $canceled_payments));
            $total_cheques_banked = $this->total_cheques_banked($startDate, $endDate, $cash_register->id,$user_id);

            $total_cashier_top_up = $this->total_cashier_topup($startDate, $endDate, $cash_register->cashier_id, $cash_register->id,$user_id);
            $saving_deposit = $this->total_cashier_saving_deposit($startDate, $endDate, $cash_register->id,$user_id);
            $saving_withdraw = $this->total_cashier_saving_withdraw($startDate, $endDate, $cash_register->id,$user_id);
            $facility_cash_out = $this->facility_cash_out($startDate, $endDate, $cash_register->id,$user_id);
            $totaltotal_collection_payments = ($total_micro_payments + $total_bl_payments + $total_hp_payments + $total_pl_payments + $totalpawning_payments) + $member_fees;

            if ($request->cash_in_hand == 'get_cash_in_hand') {
                return ( $total_cashier_top_up + $total_cash_in_hand + $opening_balance + $saving_deposit) - ($pawning_cash_Issued + $saving_withdraw + $facility_cash_out + $cancelled_charges);
            }
           
            $total_cheque_in_hand =($this->opening_balance('cheque',$user_id) +($toatl_cheque_collection_amount - $total_cheques_banked));
            $opening_cheque_balance =($this->opening_balance('cheque',$user_id));
            $data = [
                'micro_payments' => number_format($total_micro_payments, 2, '.', ','),
                'bl_payments' => number_format($total_bl_payments, 2, '.', ','),
                'hp_payments' =>  number_format($total_hp_payments, 2, '.', ','),
                'pl_payments' =>  number_format($total_pl_payments, 2, '.', ','),
                'pawning_payments' => number_format($totalpawning_payments, 2, '.', ','),
                'totaltotal_collection_payments' => number_format($totaltotal_collection_payments, 2, '.', ','),
                'total_payment_collection_amount' => $totaltotal_collection_payments,
                'micro_charges' => $micro_charges,
                'bl_cahrges' => $bl_cahrges,
                'pl_cahrges' => $pl_cahrges,
                'hp_cahrges' => $hp_cahrges,
                'pawning_charges' => $pawning_charges,
                'total_cahrges' => number_format($total_cahrges_amount, 2, '.', ','),
                'toatl_cheque_collection' => number_format($toatl_cheque_collection_amount, 2, '.', ','),
                'toatl_transfer_collection' => number_format($toatl_tranfer_collection_amount, 2,),
                'member_fees' => number_format($member_fees, 2, '.', ','),
                'pawning_cash_Issued' => number_format($pawning_cash_Issued, 2, '.', ','),
                'other_income' => number_format(0, 2, '.', ','),
                'total_cash_banked' => number_format($total_cash_banked, 2, '.', ','),
                'total_cheques_banked' => number_format($total_cheques_banked, 2, '.', ','),
                'total_cash_in_hand' => number_format($total_cash_in_hand, 2, '.', ','),
                'total_cash_collections' => number_format($toatl_cash_collection_amount, 2, '.', ','),
                'opening_balance' => number_format($opening_balance, 2, '.', ','),
                'total_cash_in_hand_with_open_balance' => number_format(($total_cashier_top_up + $total_cash_in_hand + $opening_balance + $saving_deposit) - ($pawning_cash_Issued + $saving_withdraw +  $facility_cash_out + $cancelled_charges), 2, '.', ','),
                'total_cash_in_hand_with_open_balance_amount' => (($total_cashier_top_up + $total_cash_in_hand + $opening_balance + $saving_deposit) - ($pawning_cash_Issued + $saving_withdraw +  $facility_cash_out + $cancelled_charges)),
                'total_cashier_top_up' => number_format($total_cashier_top_up, 2),
                'saving_deposit' => number_format($saving_deposit, 2),
                'saving_withdraw' => number_format($saving_withdraw, 2),
                'facility_cash_out' => number_format($facility_cash_out, 2),
                'total_cheque_in_hand' => number_format($total_cheque_in_hand,2),
                'opening_cheque_balance' =>number_format($opening_cheque_balance,2),
                'canceled_payment' => number_format($canceled_payments, 2, '.', ','),
                'cancelled_charges' => number_format($cancelled_charges, 2, '.', ','),
            ];
            return $data;
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
