@extends('layouts.app')

@section('title', 'Quotations - Management Tools')

@section('page-title', 'Quotations')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Manage Quotations</h4>
                    <a href="{{ route('quotations.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Add New Quotation
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="quotations-table" class="table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Quotation ID</th>
                                <th>Project Name</th>
                                <th>Customer</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Down Payment</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quotations as $quotation)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $quotation->quotation_id }}</span>
                                </td>
                                <td>
                                    <h5 class="my-0 fw-normal">{{ $quotation->project_name }}</h5>
                                </td>
                                <td>
                                    @if($quotation->customer)
                                        <span class="badge bg-info-subtle text-info">{{ $quotation->customer->customer_name }}</span>
                                        <small class="text-muted d-block">{{ $quotation->customer->customer_id }}</small>
                                    @else
                                        <span class="text-muted">Customer not found</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success">{{ $quotation->project_category }}</span>
                                </td>
                                <td>
                                    <strong class="text-success">{{ $quotation->formatted_amount }}</strong>
                                </td>
                                <td>
                                    <span class="text-warning">{{ $quotation->formatted_down_payment }}</span>
                                </td>
                                <td data-order="{{ $quotation->quotation_date->format('Y-m-d') }}">
                                    {{ $quotation->quotation_date->format('M d, Y') }}
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-soft-primary btn-sm" title="View Details">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('quotations.print', $quotation) }}" class="btn btn-soft-success btn-sm" title="Print PDF" target="_blank">
                                            <i class="ri-file-pdf-line"></i>
                                        </a>
                                        <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-soft-warning btn-sm" title="Edit Quotation">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete quotation {{ $quotation->quotation_id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-sm" title="Delete Quotation">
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
    $('#quotations-table').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Search quotations:",
            searchPlaceholder: "Type to search...",
            lengthMenu: "Show _MENU_ quotations per page",
            info: "Showing _START_ to _END_ of _TOTAL_ quotations",
            infoEmpty: "No quotations found",
            infoFiltered: "(filtered from _MAX_ total quotations)",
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
                width: "15%"
            },
            {
                targets: 3,
                width: "12%"
            },
            {
                targets: 4,
                width: "15%"
            },
            {
                targets: 5,
                width: "15%"
            },
            {
                targets: 6,
                width: "10%"
            },
            {
                targets: 7,
                width: "13%"
            }
        ],
        order: [[6, 'desc']],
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
        ['title' => 'Quotations', 'url' => '']
    ];
@endphp