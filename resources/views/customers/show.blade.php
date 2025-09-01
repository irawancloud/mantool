@extends('layouts.app')

@section('title', 'Customer Details - Management Tools')

@section('page-title', 'Customer Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Customer: {{ $customer->customer_name }}</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
                            <i class="ri-edit-line me-1"></i>Edit Customer
                        </a>
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Back to Customers
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Customer Information</h5>
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="fw-semibold" width="40%">Customer ID:</td>
                                                <td>
                                                    <span class="badge bg-primary fs-6">{{ $customer->customer_id }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Customer Name:</td>
                                                <td>{{ $customer->customer_name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Email Address:</td>
                                                <td>
                                                    <a href="mailto:{{ $customer->customer_email }}" class="text-decoration-none">
                                                        {{ $customer->customer_email }}
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Phone Number:</td>
                                                <td>
                                                    @if($customer->customer_phone)
                                                        <a href="tel:{{ $customer->customer_phone }}" class="text-decoration-none">
                                                            {{ $customer->customer_phone }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Not provided</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Contact Person:</td>
                                                <td>
                                                    @if($customer->customer_contact)
                                                        {{ $customer->customer_contact }}
                                                    @else
                                                        <span class="text-muted">Not provided</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Status:</td>
                                                <td>
                                                    @if($customer->is_active === 'Active')
                                                        <span class="badge bg-success-subtle text-success fs-6">{{ $customer->is_active }}</span>
                                                    @else
                                                        <span class="badge bg-danger-subtle text-danger fs-6">{{ $customer->is_active }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-success">Timestamps</h5>
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="fw-semibold" width="40%">Created At:</td>
                                                <td>
                                                    {{ $customer->created_at->format('F d, Y') }}
                                                    <small class="text-muted d-block">{{ $customer->created_at->format('g:i A') }}</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Updated At:</td>
                                                <td>
                                                    {{ $customer->updated_at->format('F d, Y') }}
                                                    <small class="text-muted d-block">{{ $customer->updated_at->format('g:i A') }}</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Time Since Created:</td>
                                                <td>
                                                    <span class="badge bg-light text-dark">{{ $customer->created_at->diffForHumans() }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Last Modified:</td>
                                                <td>
                                                    <span class="badge bg-light text-dark">{{ $customer->updated_at->diffForHumans() }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($customer->customer_address)
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-info">Address Information</h5>
                                <div class="p-3 bg-light rounded">
                                    <div class="d-flex align-items-start">
                                        <i class="ri-map-pin-line text-muted me-2"></i>
                                        <div>
                                            <p class="mb-0">{{ $customer->customer_address }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-warning">Actions</h5>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
                                        <i class="ri-edit-line me-1"></i>Edit Customer
                                    </a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="ri-delete-bin-line me-1"></i>Delete Customer
                                        </button>
                                    </form>
                                    <a href="{{ route('customers.create') }}" class="btn btn-success">
                                        <i class="ri-add-line me-1"></i>Create New Customer
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Customers', 'url' => route('customers.index')],
        ['title' => 'Details', 'url' => '']
    ];
@endphp