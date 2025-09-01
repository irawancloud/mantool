@extends('layouts.app')

@section('title', 'Activities - Management Tools')

@section('page-title', 'Activities')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Manage Activities</h4>
                    <a href="{{ route('activities.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Add New Activity
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="activities-table" class="table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Activity ID</th>
                                <th>Activity Name</th>
                                <th>Stage</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $activity->activity_id }}</span>
                                </td>
                                <td>
                                    <h5 class="my-0 fw-normal">{{ $activity->activity_name }}</h5>
                                </td>
                                <td>
                                    @if($activity->stage)
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-info me-2">{{ $activity->stage->stage_id }}</span>
                                            <span>{{ $activity->stage->stage_name }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted">Stage not found</span>
                                    @endif
                                </td>
                                <td>
                                    @if($activity->is_active === 'Active')
                                        <span class="badge bg-success-subtle text-success">{{ $activity->is_active }}</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">{{ $activity->is_active }}</span>
                                    @endif
                                </td>
                                <td data-order="{{ $activity->created_at->format('Y-m-d H:i:s') }}">
                                    {{ $activity->created_at->format('M d, Y') }}
                                    <small class="text-muted d-block">{{ $activity->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('activities.show', $activity) }}" class="btn btn-soft-primary btn-sm" title="View Details">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('activities.edit', $activity) }}" class="btn btn-soft-warning btn-sm" title="Edit Activity">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('activities.destroy', $activity) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete activity {{ $activity->activity_id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-sm" title="Delete Activity">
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
    $('#activities-table').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Search activities:",
            searchPlaceholder: "Type to search...",
            lengthMenu: "Show _MENU_ activities per page",
            info: "Showing _START_ to _END_ of _TOTAL_ activities",
            infoEmpty: "No activities found",
            infoFiltered: "(filtered from _MAX_ total activities)",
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
                width: "15%"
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
                width: "10%"
            }
        ],
        order: [[4, 'desc']],
        dom:'<"row"<"col-sm-6"l><"col-sm-6"f>>' +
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
        ['title' => 'Activities', 'url' => '']
    ];
@endphp