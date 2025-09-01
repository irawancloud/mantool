@extends('layouts.app')

@section('title', 'Users - Management Tools')

@section('page-title', 'Users')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Manage Users</h4>
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Add New User
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="users-table" class="table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $user->user_id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="user" class="rounded-circle me-2" height="32" width="32">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="my-0 fw-normal">{{ $user->name }}</h5>
                                            <small class="text-muted">{{ '@' . ($user->username ?? 'N/A') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->is_active === 'Active')
                                        <span class="badge bg-success-subtle text-success">{{ $user->is_active }}</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">{{ $user->is_active }}</span>
                                    @endif
                                </td>
                                <td data-order="{{ $user->created_at->format('Y-m-d H:i:s') }}">
                                    {{ $user->created_at->format('M d, Y') }}
                                    <small class="text-muted d-block">{{ $user->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('users.show', $user) }}" class="btn btn-soft-primary btn-sm" title="View Details">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-soft-warning btn-sm" title="Edit User">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete user {{ $user->user_id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-sm" title="Delete User">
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
    $('#users-table').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Search users:",
            searchPlaceholder: "Type to search...",
            lengthMenu: "Show _MENU_ users per page",
            info: "Showing _START_ to _END_ of _TOTAL_ users",
            infoEmpty: "No users found",
            infoFiltered: "(filtered from _MAX_ total users)",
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
                width: "10%"
            },
            {
                targets: 1,
                width: "25%"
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
                width: "15%"
            },
            {
                targets: 5,
                width: "15%"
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
        ['title' => 'Users', 'url' => '']
    ];
@endphp