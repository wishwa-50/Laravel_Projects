<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Pawning\app\Http\Requests\TempLoanRequestRequest;
use Modules\Pawning\app\Models\ProductHasPeriod;
use Modules\Pawning\app\Models\TempLoanRequest;
use Modules\Pawning\app\Models\TempLoanRequestHasConditions;

class TempLoanRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
       
        $tempRequestLoan = TempLoanRequest::with(
            'customers',
            'products.periods',
            'categoryies',
            'types',
            'actual_ct',
            'densimeter_ct',
            'conditions.condition',
            'product_period'
        )->where('customer_id',$id)->get();
        // dd( $tempRequestLoan);
        $tempRequestLoanDtl = $tempRequestLoan ? $tempRequestLoan : null;
        return response()->json(['temp_loan' => $tempRequestLoanDtl]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pawning::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TempLoanRequestRequest $request)
    {
        try {
            $requestData = $request->all();
            DB::beginTransaction();
            $requestData['created_user_id'] =auth()->user()->id;
            $tempRequestLoan = TempLoanRequest::create($requestData);
            if ($tempRequestLoan) {
                if (!empty(array_filter($requestData['condition_id'], function ($value) {
                    return $value !== null;
                }))) {
                    for ($i = 0; $i < count($requestData['condition_id']); $i++) {
                        $saveCondition = TempLoanRequestHasConditions::create([
                            'customer_id'=>$tempRequestLoan->customer_id,
                            'temp_loan_request_id' => $tempRequestLoan->id,
                            'condition_id' =>$requestData['condition_id'][$i],
                        ]);
                    }
                }
                DB::commit();
                return response()->json(['message' => 'success', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }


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
        $tempRequestLoan = TempLoanRequest::with(
            'customers',
            'products.periods',
            'categoryies',
            'types',
            'actual_ct',
            'densimeter_ct',
            'conditions.condition',
            'product_period'
        )->where('customer_id',$id)->get();
        $tempRequestLoanDtl = $tempRequestLoan ? $tempRequestLoan : null;
        return response()->json(['temp_loan' => $tempRequestLoanDtl]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('pawning::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $requestData=$request->all();
            // dd($request->all());
            DB::beginTransaction();
            $tempRequestLoan = TempLoanRequest::find($id);
            // dd($request->category_id);
            $tempRequestLoan->category_id = $request->category_id;
            // dd($tempRequestLoan->category_id);
            $tempRequestLoan->sub_category_id= $request->sub_category_id;
            $tempRequestLoan->gross_Weight=$request->gross_Weight;
            $tempRequestLoan->net_Weight=$request->net_Weight;
            $tempRequestLoan->actual_ct_of_gold=$request->actual_ct_of_gold;
            $tempRequestLoan->densimeter_ct_of_gold=$request->densimeter_ct_of_gold;
            $tempRequestLoan->max_value=$request->max_value;
            $tempRequestLoan->qty=$request->qty;
            $tempRequestLoan->remarks=$request->remarks;

            $tempRequestLoan->qty=$request->qty;
            $tempRequestLoan->update();
            $tempRequestLoan->conditions()->delete();

            if ($tempRequestLoan) {
                if (!empty(array_filter($requestData['condition_id'], function ($value) {
                    return $value !== null;
                }))) {
                    for ($i = 0; $i < count($requestData['condition_id']); $i++) {
                        $saveCondition = TempLoanRequestHasConditions::create([
                            'customer_id'=>$tempRequestLoan->customer_id,
                            'temp_loan_request_id' => $tempRequestLoan->id,
                            'condition_id' =>$requestData['condition_id'][$i],
                        ]);
                    }
                }
                DB::commit();
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            }
            else{
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $tempRequestLoan = TempLoanRequest::find($id);
            $tempRequestLoan->conditions()->delete();
            $tempRequestLoan->delete();
            if( $tempRequestLoan){
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            }else{
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

   public function change_period(Request $request){
    try {
        $actual_ct_of_gold_val=0;
        $max_loan_value=0;
        $product_advance_amount=0;
        $product=ProductHasPeriod::where('product_id',$request->product_id)
        ->where('period_id',$request->change_period_id)
        ->first();
        if($product){
            $product_advance_amount=$product->advance_amount;
        }
         $loan_articles=TempLoanRequest::with('actual_ct','densimeter_ct')->where('customer_id',$request->customer_id)->get();
            foreach($loan_articles as $article){
            $actual_ct_of_gold_val =$article->actual_ct->name;
            $max_loan_value = ($product_advance_amount / 22) * $actual_ct_of_gold_val / 8 * $article->net_Weight;
            $tempLoanRequest=TempLoanRequest::find($article->id);
            $tempLoanRequest->period=$request->change_period_id;
            $tempLoanRequest->max_value=$max_loan_value;
            $tempLoanRequest->interest=$product->interest_rate;
            $tempLoanRequest->update();
            }
            return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
    } catch (\Throwable $th) {
        //throw $th;
    }
   }
}
