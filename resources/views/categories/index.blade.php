@extends('layouts.app')

@section('title', 'Categories - Management Tools')

@section('page-title', 'Categories')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Manage Categories</h4>
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Add New Category
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="categories-table" class="table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Category ID</th>
                                <th>Category Name</th>
                                <th>Subcategory ID</th>
                                <th>Subcategory Name</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $category->category_id }}</span>
                                </td>
                                <td>
                                    <h5 class="my-0 fw-normal">{{ $category->category_name }}</h5>
                                </td>
                                <td>
                                    @if($category->subcategory_id)
                                        <span class="badge bg-info">{{ $category->subcategory_id }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $category->subcategory_name }}</td>
                                <td data-order="{{ $category->created_at->format('Y-m-d H:i:s') }}">
                                    {{ $category->created_at->format('M d, Y') }}
                                    <small class="text-muted d-block">{{ $category->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('categories.show', $category) }}" class="btn btn-soft-primary btn-sm" title="View Details">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-soft-warning btn-sm" title="Edit Category">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete category {{ $category->category_id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-sm" title="Delete Category">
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
    $('#categories-table').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Search categories:",
            searchPlaceholder: "Type to search...",
            lengthMenu: "Show _MENU_ categories per page",
            info: "Showing _START_ to _END_ of _TOTAL_ categories",
            infoEmpty: "No categories found",
            infoFiltered: "(filtered from _MAX_ total categories)",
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
                width: "15%"
            },
            {
                targets: 3,
                width: "25%"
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
        ['title' => 'Categories', 'url' => '']
    ];
@endphp