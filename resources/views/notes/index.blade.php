@extends('layouts.app')

@section('title', 'Notes - Management Tools')

@section('page-title', 'Notes')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Manage Notes</h4>
                    <a href="{{ route('notes.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Add New Note
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="notes-table" class="table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Note ID</th>
                                <th>Category</th>
                                <th>Note Content</th>
                                <th>User</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notes as $note)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $note->note_id }}</span>
                                </td>
                                <td>
                                    @if($note->category)
                                        <span class="badge bg-info">{{ $note->category->category_id }}</span>
                                        <div class="text-muted small">{{ $note->category->category_name }}</div>
                                    @else
                                        <span class="text-muted">Category not found</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;" title="{{ $note->note_content }}">
                                        {{ Str::limit($note->note_content, 100) }}
                                    </div>
                                </td>
                                <td>
                                    @if($note->user)
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="user" class="rounded-circle me-2" height="32" width="32">
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="my-0 fw-normal">{{ $note->user->name }}</h6>
                                                <small class="text-muted">{{ $note->user->user_id }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">User not found</span>
                                    @endif
                                </td>
                                <td data-order="{{ $note->created_at->format('Y-m-d H:i:s') }}">
                                    {{ $note->created_at->format('M d, Y') }}
                                    <small class="text-muted d-block">{{ $note->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('notes.show', $note) }}" class="btn btn-soft-primary btn-sm" title="View Details">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-soft-warning btn-sm" title="Edit Note">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete note {{ $note->note_id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-sm" title="Delete Note">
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
    $('#notes-table').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Search notes:",
            searchPlaceholder: "Type to search...",
            lengthMenu: "Show _MENU_ notes per page",
            info: "Showing _START_ to _END_ of _TOTAL_ notes",
            infoEmpty: "No notes found",
            infoFiltered: "(filtered from _MAX_ total notes)",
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
                width: "15%"
            },
            {
                targets: 2,
                width: "35%"
            },
            {
                targets: 3,
                width: "18%"
            },
            {
                targets: 4,
                width: "12%"
            },
            {
                targets: 5,
                width: "8%"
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
        ['title' => 'Notes', 'url' => '']
    ];
@endphp