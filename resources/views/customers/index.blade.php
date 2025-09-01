@extends('layouts.app')

@section('title', 'Customers - Management Tools')

@section('page-title', 'Customers')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Manage Customers</h4>
                    <a href="{{ route('customers.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Add New Customer
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="customers-table" class="table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Customer ID</th>
                                <th>Customer Info</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $customer)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $customer->customer_id }}</span>
                                </td>
                                <td>
                                    <div>
                                        <h5 class="my-0 fw-normal">{{ $customer->customer_name }}</h5>
                                        @if($customer->customer_address)
                                            <small class="text-muted">{{ Str::limit($customer->customer_address, 50) }}</small>
                                        @else
                                            <small class="text-muted">No address provided</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <div class="mb-1">
                                            <i class="ri-mail-line text-muted me-1"></i>
                                            <span class="text-dark">{{ $customer->customer_email }}</span>
                                        </div>
                                        @if($customer->customer_phone)
                                            <div class="mb-1">
                                                <i class="ri-phone-line text-muted me-1"></i>
                                                <span class="text-dark">{{ $customer->customer_phone }}</span>
                                            </div>
                                        @else
                                            <div class="mb-1">
                                                <i class="ri-phone-line text-muted me-1"></i>
                                                <span class="text-muted">No phone</span>
                                            </div>
                                        @endif
                                        @if($customer->customer_contact)
                                            <div>
                                                <i class="ri-user-line text-muted me-1"></i>
                                                <span class="text-dark">{{ $customer->customer_contact }}</span>
                                            </div>
                                        @else
                                            <div>
                                                <i class="ri-user-line text-muted me-1"></i>
                                                <span class="text-muted">No contact person</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($customer->is_active === 'Active')
                                        <span class="badge bg-success-subtle text-success">{{ $customer->is_active }}</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">{{ $customer->is_active }}</span>
                                    @endif
                                </td>
                                <td data-order="{{ $customer->created_at->format('Y-m-d H:i:s') }}">
                                    {{ $customer->created_at->format('M d, Y') }}
                                    <small class="text-muted d-block">{{ $customer->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-soft-primary btn-sm" title="View Details">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-soft-warning btn-sm" title="Edit Customer">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete customer {{ $customer->customer_id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-sm" title="Delete Customer">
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
    $('#customers-table').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Search customers:",
            searchPlaceholder: "Type to search...",
            lengthMenu: "Show _MENU_ customers per page",
            info: "Showing _START_ to _END_ of _TOTAL_ customers",
            infoEmpty: "No customers found",
            infoFiltered: "(filtered from _MAX_ total customers)",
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
                width: "25%"
            },
            {
                targets: 2,
                width: "25%"
            },
            {
                targets: 3,
                width: "10%"
            },
            {
                targets: 4,
                width: "15%"
            },
            {
                targets: 5,
                width: "13%"
            }
        ],
        order: [[4, 'desc']],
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
        ['title' => 'Customers', 'url' => '']
    ];
@endphp