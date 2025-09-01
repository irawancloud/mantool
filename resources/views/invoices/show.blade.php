@extends('layouts.app')

@section('title', 'Invoice Details - Management Tools')

@section('page-title', 'Invoice Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Invoice - {{ $invoice->invoice_id }}</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('invoices.print', $invoice) }}" class="btn btn-success" target="_blank">
                            <i class="ri-printer-line me-1"></i>Print Invoice
                        </a>
                        <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-danger" target="_blank">
                            <i class="ri-file-pdf-line me-1"></i>Download PDF
                        </a>
                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning">
                            <i class="ri-edit-line me-1"></i>Edit Invoice
                        </a>
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Back to Invoices
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card border">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5 class="mb-3 text-uppercase">Invoice Details</h5>
                                        <div class="mb-2">
                                            <strong>Invoice ID:</strong>
                                            <span class="badge bg-primary ms-2">{{ $invoice->invoice_id }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Status:</strong>
                                            @switch($invoice->invoice_status)
                                                @case('Draft')
                                                    <span class="badge bg-secondary-subtle text-secondary ms-2">{{ $invoice->invoice_status }}</span>
                                                    @break
                                                @case('Sent')
                                                    <span class="badge bg-info-subtle text-info ms-2">{{ $invoice->invoice_status }}</span>
                                                    @break
                                                @case('Paid')
                                                    <span class="badge bg-success-subtle text-success ms-2">{{ $invoice->invoice_status }}</span>
                                                    @break
                                                @case('Overdue')
                                                    <span class="badge bg-danger-subtle text-danger ms-2">{{ $invoice->invoice_status }}</span>
                                                    @break
                                                @case('Cancelled')
                                                    <span class="badge bg-dark-subtle text-dark ms-2">{{ $invoice->invoice_status }}</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-light-subtle text-dark ms-2">{{ $invoice->invoice_status }}</span>
                                            @endswitch
                                        </div>
                                        <div class="mb-2">
                                            <strong>Invoice Date:</strong>
                                            <span class="text-muted ms-2">{{ $invoice->invoice_date->format('M d, Y') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Due Date:</strong>
                                            <span class="text-muted ms-2">{{ $invoice->invoice_due_date->format('M d, Y') }}</span>
                                            @if($invoice->invoice_status !== 'Paid' && $invoice->invoice_due_date->isPast())
                                                <span class="badge bg-danger-subtle text-danger ms-1">
                                                    <i class="ri-error-warning-line"></i> {{ $invoice->invoice_due_date->diffForHumans() }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="mb-3 text-uppercase">Customer Information</h5>
                                        <div class="mb-2">
                                            <strong>Customer:</strong>
                                            <span class="text-muted ms-2">{{ $invoice->customer->customer_name }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Customer ID:</strong>
                                            <span class="badge bg-info-subtle text-info ms-2">{{ $invoice->customer->customer_id }}</span>
                                        </div>
                                        @if($invoice->customer->customer_email)
                                            <div class="mb-2">
                                                <strong>Email:</strong>
                                                <span class="text-muted ms-2">{{ $invoice->customer->customer_email }}</span>
                                            </div>
                                        @endif
                                        @if($invoice->customer->customer_phone)
                                            <div class="mb-2">
                                                <strong>Phone:</strong>
                                                <span class="text-muted ms-2">{{ $invoice->customer->customer_phone }}</span>
                                            </div>
                                        @endif
                                        @if($invoice->customer->customer_address)
                                            <div class="mb-2">
                                                <strong>Address:</strong>
                                                <span class="text-muted ms-2">{{ $invoice->customer->customer_address }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="row">
                                    <div class="col-12">
                                        <h5 class="mb-3 text-uppercase">Invoice Content</h5>
                                        <div class="p-3 bg-light rounded">
                                            <p class="mb-0">{{ $invoice->invoice_content }}</p>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-3 text-uppercase">Tax Information</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           {{ $invoice->ppn ? 'checked' : '' }} disabled>
                                                    <label class="form-check-label">
                                                        PPN (11%) 
                                                        @if($invoice->ppn)
                                                            <span class="badge bg-info-subtle text-info ms-1">Applied</span>
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           {{ $invoice->pph23 ? 'checked' : '' }} disabled>
                                                    <label class="form-check-label">
                                                        PPH23 (2%)
                                                        @if($invoice->pph23)
                                                            <span class="badge bg-warning-subtle text-warning ms-1">Applied</span>
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <h5 class="mb-3 text-uppercase">Amount Summary</h5>
                                        <table class="table table-sm">
                                            <tr>
                                                <td><strong>Base Amount:</strong></td>
                                                <td class="text-end">{{ $invoice->formatted_amount }}</td>
                                            </tr>
                                            @if($invoice->ppn)
                                                <tr>
                                                    <td>PPN (11%):</td>
                                                    <td class="text-end">Rp {{ number_format($invoice->invoice_amount * 0.11, 0, ',', '.') }}</td>
                                                </tr>
                                            @endif
                                            @if($invoice->pph23)
                                                <tr>
                                                    <td>PPH23 (2%):</td>
                                                    <td class="text-end text-danger">-Rp {{ number_format($invoice->invoice_amount * 0.02, 0, ',', '.') }}</td>
                                                </tr>
                                            @endif
                                            <tr class="border-top">
                                                <td><strong>Total Amount:</strong></td>
                                                <td class="text-end"><strong class="text-primary fs-5">{{ $invoice->formatted_total_amount }}</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border">
                            <div class="card-body">
                                <h5 class="header-title mb-3">Actions</h5>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('invoices.print', $invoice) }}" class="btn btn-success" target="_blank">
                                        <i class="ri-printer-line me-1"></i>Print Invoice
                                    </a>
                                    <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-danger">
                                        <i class="ri-file-pdf-line me-1"></i>Download PDF
                                    </a>
                                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning">
                                        <i class="ri-edit-line me-1"></i>Edit Invoice
                                    </a>
                                    <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this invoice?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="ri-delete-bin-line me-1"></i>Delete Invoice
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="card border">
                            <div class="card-body">
                                <h5 class="header-title mb-3">Timeline</h5>
                                <div class="timeline">
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-primary"> </div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Invoice Created</h6>
                                            <p class="text-muted mb-0">{{ $invoice->created_at->setTimezone('Asia/Jakarta')->format('d F Y H:i') }}</p>
                                        </div>
                                    </div>
                                    @if($invoice->updated_at != $invoice->created_at)
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-info"> </div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1"> Last Updated</h6>
                                                <p class="text-muted mb-0">{{ $invoice->updated_at->setTimezone('Asia/Jakarta')->format('d F Y H:i') }}</p>
                                            </div>
                                        </div>
                                    @endif
                                    @if($invoice->invoice_status === 'Paid')
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-success"></div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1">Payment Received</h6>
                                                <p class="text-muted mb-0">Status: Paid</p>
                                            </div>
                                        </div>
                                    @endif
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

@push('styles')
<style>
.timeline {
    position: relative;
    padding: 0;
    margin: 0;
}

.timeline-item {
    position: relative;
    padding-left: 28px;
    padding-bottom: 15px;
    margin-bottom: 8px;
    min-height: 40px;
}

.timeline-item:last-child {
    padding-bottom: 0;
    margin-bottom: 0;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 8px;
    top: 22px;
    bottom: -5px;
    width: 2px;
    background-color: #e3e6f0;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 3px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 3px solid #fff;
    box-shadow: 0 0 0 2px #e3e6f0;
    z-index: 1;
}

.timeline-content {
    margin-left: 25px;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-weight: 600;
    font-size: 0.9rem;
    color: #495057;
}

.timeline-content p {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0;
    line-height: 1.4;
}

/* Color variations for different timeline markers */
.timeline-marker.bg-primary {
    background-color: #0d6efd !important;
}

.timeline-marker.bg-info {
    background-color: #0dcaf0 !important;
}

.timeline-marker.bg-success {
    background-color: #198754 !important;
}

.timeline-marker.bg-warning {
    background-color: #ffc107 !important;
}

.timeline-marker.bg-danger {
    background-color: #dc3545 !important;
}
</style>
@endpush

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Invoices', 'url' => route('invoices.index')],
        ['title' => $invoice->invoice_id, 'url' => '']
    ];
@endphp