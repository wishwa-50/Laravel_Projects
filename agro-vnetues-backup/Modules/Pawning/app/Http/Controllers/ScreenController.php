<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ScreenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pawning::index');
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
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('pawning::show');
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
    public function update(Request $request, $id): RedirectResponse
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

    public function follow_ups(){
        return view('pawning::screen.follow_ups');
    }
    public function enhancement(){
        return view('pawning::screen.enhancement');
    }

    public function ticket_print(){
        return view('pawning::screen.ticket_print');
    }
    public function receipt_print(){
        return view('pawning::screen.receipt_print');
    }
    public function reminder_letters(){
        return view('pawning::screen.reminder_letters');
    }
    public function customers(){
        return view('pawning::screen.customers');
    }
    public function loans(){
        return view('pawning::screen.loans');
    }
    public function loan_charges(){
        return view('pawning::screen.loan_charges');
    }
    public function receipt_summary(){
        return view('pawning::screen.receipt_summary');
    }
    public function daily_summary(){
        return view('pawning::screen.daily_summary');
    }
    public function customer_fulldetails(){
        return view('pawning::screen.customer_fulldetails');
    }
    public function article_registers(){
        return view('pawning::screen.article_registers');
    }
    public function redemption(){
        return view('pawning::screen.redemption');
    }
    public function daily_receipt(){
        return view('pawning::screen.daily_receipt');
    }
    public function receipt_cancel(){
        return view('pawning::screen.receipt_cancel');
    }
    public function ticket_cancel(){
        return view('pawning::screen.ticket_cancel');
    }
    public function portfolio(){
        return view('pawning::screen.portfolio');
    }

}
