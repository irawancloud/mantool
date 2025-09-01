@extends('layouts.app')

@section('title', 'Invoices - Management Tools')

@section('page-title', 'Invoices')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Manage Invoices</h4>
                    <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Add New Invoice
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="invoices-table" class="table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice ID</th>
                                <th>Customer</th>
                                <th>Content</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $invoice)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $invoice->invoice_id }}</span>
                                </td>
                                <td>
                                    <div>
                                        <h5 class="my-0 fw-normal">{{ $invoice->customer->customer_name }}</h5>
                                        <small class="text-muted">{{ $invoice->customer->customer_id }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span title="{{ $invoice->invoice_content }}">
                                        {{ Str::limit($invoice->invoice_content, 40) }}
                                    </span>
                                </td>
                                <td>
                                    <div>
                                        <div class="fw-semibold">{{ $invoice->formatted_total_amount }}</div>
                                        <small class="text-muted">
                                            Base: {{ $invoice->formatted_amount }}
                                            @if($invoice->ppn)
                                                <span class="badge bg-info-subtle text-info ms-1">+PPN</span>
                                            @endif
                                            @if($invoice->pph23)
                                                <span class="badge bg-warning-subtle text-warning ms-1">-PPH23</span>
                                            @endif
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    @switch($invoice->invoice_status)
                                        @case('Draft')
                                            <span class="badge bg-secondary-subtle text-secondary">{{ $invoice->invoice_status }}</span>
                                            @break
                                        @case('Sent')
                                            <span class="badge bg-info-subtle text-info">{{ $invoice->invoice_status }}</span>
                                            @break
                                        @case('Paid')
                                            <span class="badge bg-success-subtle text-success">{{ $invoice->invoice_status }}</span>
                                            @break
                                        @case('Overdue')
                                            <span class="badge bg-danger-subtle text-danger">{{ $invoice->invoice_status }}</span>
                                            @break
                                        @case('Cancelled')
                                            <span class="badge bg-dark-subtle text-dark">{{ $invoice->invoice_status }}</span>
                                            @break
                                        @default
                                            <span class="badge bg-light-subtle text-dark">{{ $invoice->invoice_status }}</span>
                                    @endswitch
                                </td>
                                <td data-order="{{ $invoice->invoice_due_date->format('Y-m-d') }}">
                                    {{ $invoice->invoice_due_date->format('M d, Y') }}
                                    @if($invoice->invoice_status !== 'Paid' && $invoice->invoice_due_date->isPast())
                                        <small class="text-danger d-block">
                                            <i class="ri-error-warning-line"></i> {{ $invoice->invoice_due_date->diffForHumans() }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-soft-primary btn-sm" title="View Details">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('invoices.print', $invoice) }}" class="btn btn-soft-success btn-sm" title="Print Invoice" target="_blank">
                                            <i class="ri-printer-line"></i>
                                        </a>
                                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-soft-warning btn-sm" title="Edit Invoice">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete invoice {{ $invoice->invoice_id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-sm" title="Delete Invoice">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#invoices-table').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Search invoices:",
            searchPlaceholder: "Type to search...",
            lengthMenu: "Show _MENU_ invoices per page",
            info: "Showing _START_ to _END_ of _TOTAL_ invoices",
            infoEmpty: "No invoices found",
            infoFiltered: "(filtered from _MAX_ total invoices)",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        columnDefs: [
            {
                targets: -1,
                orderable: false
            },
            {
                targets: 0,
                width: "12%"
            },
            {
                targets: 1,
                width: "18%"
            },
            {
                targets: 2,
                width: "20%"
            },
            {
                targets: 3,
                width: "15%"
            },
            {
                targets: 4,
                width: "10%"
            },
            {
                targets: 5,
                width: "12%"
            },
            {
                targets: 6,
                width: "13%"
            }
        ],
        order: [[5, 'desc']],
        dom: '<"row"<"col-sm-6"l><"col-sm-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-5"i><"col-sm-7"p>>',
        drawCallback: function() {
            $('.dataTables_paginate .pagination').addClass('pagination-rounded');
        }
    });
    
    $('.dataTables_filter input').addClass('form-control form-control-sm');
    $('.dataTables_length select').addClass('form-select form-select-sm');
});
</script>
@endpush

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Invoices', 'url' => '']
    ];
@endphp