<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::with('customer')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('quotations.index', compact('quotations'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('quotations.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'quotation_date' => 'required|date',
            'project_category' => 'required|string|max:50',
            'project_name' => 'required|string|max:50',
            'customer_id' => 'required|string|exists:customers,customer_id',
            'down_payment' => 'required|integer|min:0',
            'amount' => 'required|integer|min:0',
        ]);

        Quotation::create($request->all());

        return redirect()->route('quotations.index')
                        ->with('success', 'Quotation created successfully!');
    }

    public function show(Quotation $quotation)
    {
        $quotation->load('customer');
        return view('quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation)
    {
        $customers = Customer::all();
        return view('quotations.edit', compact('quotation', 'customers'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $request->validate([
            'quotation_date' => 'required|date',
            'project_category' => 'required|string|max:50',
            'project_name' => 'required|string|max:50',
            'customer_id' => [
                'required',
                'string',
                Rule::exists('customers', 'customer_id')
            ],
            'down_payment' => 'required|integer|min:0',
            'amount' => 'required|integer|min:0',
        ]);

        $quotation->update($request->all());

        return redirect()->route('quotations.index')
                        ->with('success', 'Quotation updated successfully!');
    }

    public function destroy(Quotation $quotation)
    {
        $quotation->delete();

        return redirect()->route('quotations.index')
                        ->with('success', 'Quotation deleted successfully!');
    }

    public function print(Quotation $quotation)
    {
        $quotation->load('customer');

        $pdf = Pdf::loadView('quotations.print', compact('quotation'))       
                ->setPaper('a4', 'portrait');

        return $pdf->stream('quotation-' . $quotation->quotation_id . '.pdf');
    }
}