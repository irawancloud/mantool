@extends('layouts.app')

@section('title', 'Stages - Management Tools')

@section('page-title', 'Stages')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Manage Stages</h4>
                    <a href="{{ route('stages.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Add New Stage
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
                    <table id="stages-table" class="table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Stage ID</th>
                                <th>Stage Name</th>
                                <th>Activities Count</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stages as $stage)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $stage->stage_id }}</span>
                                </td>
                                <td>
                                    <h5 class="my-0 fw-normal">{{ $stage->stage_name }}</h5>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info">{{ $stage->activities_count }} Activities</span>
                                </td>
                                <td data-order="{{ $stage->created_at->format('Y-m-d H:i:s') }}">
                                    {{ $stage->created_at->format('M d, Y') }}
                                    <small class="text-muted d-block">{{ $stage->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('stages.show', $stage) }}" class="btn btn-soft-primary btn-sm" title="View Details">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('stages.edit', $stage) }}" class="btn btn-soft-warning btn-sm" title="Edit Stage">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('stages.destroy', $stage) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete stage {{ $stage->stage_id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-sm" title="Delete Stage">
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
    $('#stages-table').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Search stages:",
            searchPlaceholder: "Type to search...",
            lengthMenu: "Show _MENU_ stages per page",
            info: "Showing _START_ to _END_ of _TOTAL_ stages",
            infoEmpty: "No stages found",
            infoFiltered: "(filtered from _MAX_ total stages)",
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
                width: "35%"
            },
            {
                targets: 2,
                width: "20%"
            },
            {
                targets: 3,
                width: "20%"
            },
            {
                targets: 4,
                width: "10%"
            }
        ],
        order: [[3, 'desc']],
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
        ['title' => 'Stages', 'url' => '']
    ];
@endphp