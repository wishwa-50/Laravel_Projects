<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanDocumentRequest;
use App\Http\Requests\UpdateLoanDocumentRequest;
use App\Models\LoanDocument;

class LoanDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoanDocumentRequest $request)
    {
        LoanDocument::create($request->validated());

        return redirect()->back()->with('success', 'Document added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(LoanDocument $loanDocument)
    {
        return view('pages.loan_documents.show', compact('loanDocument'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LoanDocument $loanDocument)
    {
        return view('pages.loan_documents.edit', compact('loanDocument'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLoanDocumentRequest $request, LoanDocument $loanDocument)
    {
        $loanDocument->update($request->validated());

        return redirect()->back()->with('success', 'Document updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LoanDocument $loanDocument)
    {
        $loanDocument->delete();

        return redirect()->back()->with('success', 'Document deleted successfully.');
    }
}
