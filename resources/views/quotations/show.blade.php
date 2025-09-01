@extends('layouts.app')

@section('title', 'Quotation Details - Management Tools')

@section('page-title', 'Quotation Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Quotation Information</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-warning">
                            <i class="ri-edit-line me-1"></i>Edit Quotation
                        </a>
                        <a href="{{ route('quotations.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Back to Quotations
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Basic Information</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Quotation ID:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-primary fs-6">{{ $quotation->quotation_id }}</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Project Name:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <h5 class="mb-0">{{ $quotation->project_name }}</h5>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Project Category:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-success-subtle text-success">{{ $quotation->project_category }}</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Customer:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        @if($quotation->customer)
                                            <span class="badge bg-info">{{ $quotation->customer->customer_name }}</span>
                                            <small class="text-muted d-block">Customer ID: {{ $quotation->customer->customer_id }}</small>
                                            @if($quotation->customer->email)
                                                <small class="text-muted d-block">Email: {{ $quotation->customer->email }}</small>
                                            @endif
                                        @else
                                            <span class="text-danger">Customer not found</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Quotation Date:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $quotation->quotation_date->format('M d, Y') }}
                                        <small class="text-muted d-block">{{ $quotation->quotation_date->diffForHumans() }}</small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Created:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $quotation->created_at->format('M d, Y H:i') }}
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <div class="col-sm-4">
                                        <strong>Last Updated:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $quotation->updated_at->format('M d, Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Financial Summary</h5>
                                
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Total Amount:</span>
                                        <h4 class="text-success mb-0">{{ $quotation->formatted_amount }}</h4>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Down Payment:</span>
                                        <h5 class="text-warning mb-0">{{ $quotation->formatted_down_payment }}</h5>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Remaining Balance:</span>
                                        <h5 class="text-info mb-0">
                                            Rp {{ number_format($quotation->amount - $quotation->down_payment, 0, ',', '.') }}
                                        </h5>
                                    </div>
                                </div>

                                <div class="progress mb-3" style="height: 10px;">
                                    @php
                                        $percentage = $quotation->amount > 0 ? ($quotation->down_payment / $quotation->amount) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar bg-warning" role="progressbar" 
                                         style="width: {{ $percentage }}%" 
                                         aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <small class="text-muted">
                                    {{ number_format($percentage, 1) }}% paid as down payment
                                </small>

                                <hr>

                                <div class="d-grid gap-2">
                                    <a href="{{ route('quotations.print', $quotation) }}" class="btn btn-success" target="_blank">
                                        <i class="ri-file-pdf-line me-2"></i>Print PDF
                                    </a>
                                    
                                    <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-warning">
                                        <i class="ri-edit-line me-2"></i>Edit Quotation
                                    </a>
                                    
                                    @if($quotation->customer)
                                        <a href="{{ route('customers.show', $quotation->customer) }}" class="btn btn-info">
                                            <i class="ri-user-line me-2"></i>View Customer
                                        </a>
                                    @endif
                                    
                                    <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete quotation {{ $quotation->quotation_id }}? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="ri-delete-bin-line me-2"></i>Delete Quotation
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($quotation->customer)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Customer Details</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <strong>Customer Name:</strong> {{ $quotation->customer->customer_name }}
                                        </div>
                                        @if($quotation->customer->email)
                                        <div class="mb-2">
                                            <strong>Email:</strong> 
                                            <a href="mailto:{{ $quotation->customer->email }}">{{ $quotation->customer->email }}</a>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        @if($quotation->customer->phone_number)
                                        <div class="mb-2">
                                            <strong>Phone:</strong> 
                                            <a href="tel:{{ $quotation->customer->phone_number }}">{{ $quotation->customer->phone_number }}</a>
                                        </div>
                                        @endif
                                        @if($quotation->customer->address)
                                        <div class="mb-2">
                                            <strong>Address:</strong> {{ $quotation->customer->address }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Quotations', 'url' => route('quotations.index')],
        ['title' => 'Details', 'url' => '']
    ];
@endphp