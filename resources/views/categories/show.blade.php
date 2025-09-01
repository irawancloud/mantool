@extends('layouts.app')

@section('title', 'Category Details - Management Tools')

@section('page-title', 'Category Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Category: {{ $category->category_name }}</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                            <i class="ri-edit-line me-1"></i>Edit Category
                        </a>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Back to Categories
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Category Information</h5>
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="fw-semibold" width="40%">Category ID:</td>
                                                <td>
                                                    <span class="badge bg-primary fs-6">{{ $category->category_id }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Category Name:</td>
                                                <td>{{ $category->category_name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Subcategory ID:</td>
                                                <td>
                                                    @if($category->subcategory_id)
                                                        <span class="badge bg-info fs-6">{{ $category->subcategory_id }}</span>
                                                    @else
                                                        <span class="text-muted">Not Set</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Subcategory Name:</td>
                                                <td>{{ $category->subcategory_name }}</td>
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
                                                    {{ $category->created_at->format('F d, Y') }}
                                                    <small class="text-muted d-block">{{ $category->created_at->format('g:i A') }}</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Updated At:</td>
                                                <td>
                                                    {{ $category->updated_at->format('F d, Y') }}
                                                    <small class="text-muted d-block">{{ $category->updated_at->format('g:i A') }}</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Time Since Created:</td>
                                                <td>
                                                    <span class="badge bg-light text-dark">{{ $category->created_at->diffForHumans() }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Last Modified:</td>
                                                <td>
                                                    <span class="badge bg-light text-dark">{{ $category->updated_at->diffForHumans() }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-info">Actions</h5>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                                        <i class="ri-edit-line me-1"></i>Edit Category
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="ri-delete-bin-line me-1"></i>Delete Category
                                        </button>
                                    </form>
                                    <a href="{{ route('categories.create') }}" class="btn btn-success">
                                        <i class="ri-add-line me-1"></i>Create New Category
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
        ['title' => 'Categories', 'url' => route('categories.index')],
        ['title' => 'Details', 'url' => '']
    ];
@endphp