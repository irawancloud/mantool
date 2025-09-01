@extends('layouts.app')

@section('title', 'Edit Quotation - Management Tools')

@section('page-title', 'Edit Quotation')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Edit Quotation</h4>
                    <a href="{{ route('quotations.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Back to Quotations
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

                <form action="{{ route('quotations.update', $quotation) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quotation_id" class="form-label">Quotation ID</label>
                                <input type="text" class="form-control" id="quotation_id" 
                                       value="{{ $quotation->quotation_id }}" readonly disabled>
                                <small class="text-muted">Quotation ID cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quotation_date" class="form-label">Quotation Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('quotation_date') is-invalid @enderror" 
                                       id="quotation_date" name="quotation_date" 
                                       value="{{ old('quotation_date', $quotation->quotation_date->format('Y-m-d')) }}" required>
                                @error('quotation_date')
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
                                <label for="project_name" class="form-label">Project Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('project_name') is-invalid @enderror" 
                                       id="project_name" name="project_name" 
                                       value="{{ old('project_name', $quotation->project_name) }}" 
                                       placeholder="Enter project name" maxlength="50" required>
                                @error('project_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_category" class="form-label">Project Category <span class="text-danger">*</span></label>
                                <select class="form-select @error('project_category') is-invalid @enderror" 
                                        id="project_category" name="project_category" required>
                                    <option value="">Select Project Category</option>
                                    <option value="Website Personal" {{ old('project_category', $quotation->project_category) == 'Website Personal' ? 'selected' : '' }}>Website Personal</option>
                                    <option value="Website Corporate" {{ old('project_category', $quotation->project_category) == 'Website Corporate' ? 'selected' : '' }}>Website Corporate</option>
                                    <option value="TMS" {{ old('project_category', $quotation->project_category) == 'TMS' ? 'selected' : '' }}>TMS (Transport Management System)</option>
                                    <option value="WMS" {{ old('project_category', $quotation->project_category) == 'WMS' ? 'selected' : '' }}>WMS (Warehouse Management System)</option>
                                    <option value="CRM" {{ old('project_category', $quotation->project_category) == 'CRM' ? 'selected' : '' }}>CRM (Customer Relationship Management)</option>
                                    <option value="HRIS" {{ old('project_category', $quotation->project_category) == 'HRIS' ? 'selected' : '' }}>HRIS (Human Resource Information System)</option>
                                    <option value="Etc" {{ old('project_category', $quotation->project_category) == 'Etc' ? 'selected' : '' }}>Etc</option>
                                </select>
                                @error('project_category')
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
                                <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                                <select class="form-select @error('customer_id') is-invalid @enderror" 
                                        id="customer_id" name="customer_id" required>
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->customer_id }}" 
                                                {{ old('customer_id', $quotation->customer_id) == $customer->customer_id ? 'selected' : '' }}>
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Total Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                           id="amount" name="amount" 
                                           value="{{ old('amount', $quotation->amount) }}" 
                                           placeholder="Enter total amount" min="0" required>
                                </div>
                                @error('amount')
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
                                <label for="down_payment" class="form-label">Down Payment <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('down_payment') is-invalid @enderror" 
                                           id="down_payment" name="down_payment" 
                                           value="{{ old('down_payment', $quotation->down_payment) }}" 
                                           placeholder="Enter down payment" min="0" required>
                                </div>
                                @error('down_payment')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('quotations.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>Update Quotation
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
    // Initialize Select2 for Customer
    $('#customer_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select Customer',
        allowClear: true,
        width: '100%'
    });

    // Format number inputs
    $('#amount, #down_payment').on('input', function() {
        let value = $(this).val().replace(/[^0-9]/g, '');
        if (value) {
            $(this).val(value);
        }
    });

    // Calculate remaining balance on input change
    function updateRemainingBalance() {
        const amount = parseInt($('#amount').val()) || 0;
        const downPayment = parseInt($('#down_payment').val()) || 0;
        const remaining = amount - downPayment;
        
        if (amount > 0 && downPayment > 0) {
            const remainingFormatted = new Intl.NumberFormat('id-ID').format(remaining);
            if (!$('#remaining-info').length) {
                $('#down_payment').closest('.mb-3').after(
                    '<div id="remaining-info" class="mb-3">' +
                    '<small class="text-info">Remaining Balance: Rp ' + remainingFormatted + '</small>' +
                    '</div>'
                );
            } else {
                $('#remaining-info small').text('Remaining Balance: Rp ' + remainingFormatted);
            }
        } else {
            $('#remaining-info').remove();
        }
    }

    // Initial calculation
    updateRemainingBalance();

    // Update on input change
    $('#amount, #down_payment').on('input', updateRemainingBalance);
});
</script>
@endpush

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Quotations', 'url' => route('quotations.index')],
        ['title' => 'Edit', 'url' => '']
    ];
@endphp