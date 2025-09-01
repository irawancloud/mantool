<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Helpers\NumberToWords;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PDF;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer')->latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::active()->get();
        return view('invoices.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_content' => 'required|string|max:255',
            'invoice_date' => 'required|date',
            'invoice_due_date' => 'required|date|after_or_equal:invoice_date',
            'invoice_amount' => 'required|integer|min:1',
            'ppn' => 'boolean',
            'pph23' => 'boolean',
            'invoice_status' => 'required|in:Draft,Sent,Paid,Overdue,Cancelled',
            'customer_id' => 'required|string|exists:customers,customer_id',
        ]);

        $invoice = Invoice::create([
            'invoice_content' => $request->invoice_content,
            'invoice_date' => $request->invoice_date,
            'invoice_due_date' => $request->invoice_due_date,
            'invoice_amount' => $request->invoice_amount,
            'ppn' => $request->boolean('ppn'),
            'pph23' => $request->boolean('pph23'),
            'invoice_status' => $request->invoice_status,
            'customer_id' => $request->customer_id,
        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully with ID: ' . $invoice->invoice_id);
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('customer');
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $customers = Customer::active()->get();
        return view('invoices.edit', compact('invoice', 'customers'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'invoice_content' => 'required|string|max:255',
            'invoice_date' => 'required|date',
            'invoice_due_date' => 'required|date|after_or_equal:invoice_date',
            'invoice_amount' => 'required|integer|min:1',
            'ppn' => 'boolean',
            'pph23' => 'boolean',
            'invoice_status' => 'required|in:Draft,Sent,Paid,Overdue,Cancelled',
            'customer_id' => 'required|string|exists:customers,customer_id',
        ]);

        $invoice->update([
            'invoice_content' => $request->invoice_content,
            'invoice_date' => $request->invoice_date,
            'invoice_due_date' => $request->invoice_due_date,
            'invoice_amount' => $request->invoice_amount,
            'ppn' => $request->boolean('ppn'),
            'pph23' => $request->boolean('pph23'),
            'invoice_status' => $request->invoice_status,
            'customer_id' => $request->customer_id,
        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }

    public function print(Invoice $invoice)
    {
        $invoice->load('customer');
        
        // Convert total amount to words
        $totalAmountInWords = NumberToWords::convertCurrencyCapitalized($invoice->total_amount);
        
        return view('invoices.print', compact('invoice', 'totalAmountInWords'));
    }

    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load('customer');
        
        // Convert total amount to words
        $totalAmountInWords = NumberToWords::convertCurrencyCapitalized($invoice->total_amount);
        
        // Load the HTML view for PDF
        $pdf = PDF::loadView('invoices.pdf', compact('invoice', 'totalAmountInWords'));
        
        // Configure PDF options for proper A4 size
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'dpi' => 96,
            'defaultFont' => 'Arial',
            'isHtml5ParserEnabled' => true,
            'isPhpEnabled' => true,
            'chroot' => public_path(),
            'enable_remote' => false
        ]);
        
        // Generate filename
        $filename = 'Invoice-' . $invoice->invoice_id . '-' . $invoice->customer->customer_name . '.pdf';
        
        return $pdf->stream($filename);
    }
}
