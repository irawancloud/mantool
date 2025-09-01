@extends('layouts.app')

@section('title', 'Edit Invoice - Management Tools')

@section('page-title', 'Edit Invoice')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Edit Invoice - {{ $invoice->invoice_id }}</h4>
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Back to Invoices
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('invoices.update', $invoice) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_id" class="form-label">Invoice ID</label>
                                <input type="text" class="form-control" id="invoice_id" 
                                       value="{{ $invoice->invoice_id }}" readonly disabled>
                                <small class="text-muted">Invoice ID cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                                <select class="form-select @error('customer_id') is-invalid @enderror" 
                                        id="customer_id" name="customer_id" required>
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->customer_id }}" 
                                                {{ old('customer_id', $invoice->customer_id) == $customer->customer_id ? 'selected' : '' }}>
                                            {{ $customer->customer_name }} ({{ $customer->customer_id }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="invoice_content" class="form-label">Invoice Content <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('invoice_content') is-invalid @enderror" 
                                          id="invoice_content" name="invoice_content" rows="3"
                                          placeholder="Enter invoice description or content" required>{{ old('invoice_content', $invoice->invoice_content) }}</textarea>
                                @error('invoice_content')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_date" class="form-label">Invoice Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" 
                                       id="invoice_date" name="invoice_date" 
                                       value="{{ old('invoice_date', $invoice->invoice_date->format('Y-m-d')) }}" required>
                                @error('invoice_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('invoice_due_date') is-invalid @enderror" 
                                       id="invoice_due_date" name="invoice_due_date" 
                                       value="{{ old('invoice_due_date', $invoice->invoice_due_date->format('Y-m-d')) }}" required>
                                @error('invoice_due_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_amount" class="form-label">Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('invoice_amount') is-invalid @enderror" 
                                           id="invoice_amount" name="invoice_amount" 
                                           value="{{ old('invoice_amount', $invoice->invoice_amount) }}" 
                                           placeholder="0" min="1" required>
                                </div>
                                @error('invoice_amount')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('invoice_status') is-invalid @enderror" 
                                        id="invoice_status" name="invoice_status" required>
                                    <option value="">Select Status</option>
                                    <option value="Draft" {{ old('invoice_status', $invoice->invoice_status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="Sent" {{ old('invoice_status', $invoice->invoice_status) == 'Sent' ? 'selected' : '' }}>Sent</option>
                                    <option value="Paid" {{ old('invoice_status', $invoice->invoice_status) == 'Paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="Overdue" {{ old('invoice_status', $invoice->invoice_status) == 'Overdue' ? 'selected' : '' }}>Overdue</option>
                                    <option value="Cancelled" {{ old('invoice_status', $invoice->invoice_status) == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @error('invoice_status')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('ppn') is-invalid @enderror" 
                                           type="checkbox" value="1" id="ppn" name="ppn"
                                           {{ old('ppn', $invoice->ppn) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="ppn">
                                        Include PPN (11%)
                                    </label>
                                    @error('ppn')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('pph23') is-invalid @enderror" 
                                           type="checkbox" value="1" id="pph23" name="pph23"
                                           {{ old('pph23', $invoice->pph23) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pph23">
                                        Apply PPH23 (2%)
                                    </label>
                                    @error('pph23')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h5><i class="ri-information-line me-1"></i>Invoice Calculation</h5>
                                <p class="mb-0">
                                    <strong>Final Amount = Base Amount</strong>
                                    <span id="ppn-calc" style="display: none;"> + PPN 11%</span>
                                    <span id="pph23-calc" style="display: none;"> - PPH23 2%</span>
                                </p>
                                <div id="amount-preview" class="mt-2 fw-bold text-primary"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('invoices.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>Update Invoice
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    function updateAmountPreview() {
        const baseAmount = parseInt($('#invoice_amount').val()) || 0;
        const ppnChecked = $('#ppn').is(':checked');
        const pph23Checked = $('#pph23').is(':checked');
        
        let totalAmount = baseAmount;
        
        if (ppnChecked) {
            totalAmount += (baseAmount * 0.11);
            $('#ppn-calc').show();
        } else {
            $('#ppn-calc').hide();
        }
        
        if (pph23Checked) {
            totalAmount -= (baseAmount * 0.02);
            $('#pph23-calc').show();
        } else {
            $('#pph23-calc').hide();
        }
        
        if (baseAmount > 0) {
            $('#amount-preview').text('Total Amount: Rp ' + totalAmount.toLocaleString('id-ID'));
        } else {
            $('#amount-preview').text('');
        }
    }
    
    $('#invoice_amount, #ppn, #pph23').on('input change', updateAmountPreview);
    
    // Set minimum due date to invoice date
    $('#invoice_date').on('change', function() {
        $('#invoice_due_date').attr('min', $(this).val());
    });
    
    // Initialize
    updateAmountPreview();
});
</script>
@endpush

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Invoices', 'url' => route('invoices.index')],
        ['title' => 'Edit', 'url' => '']
    ];
@endphp