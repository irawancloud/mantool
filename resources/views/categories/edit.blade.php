@extends('layouts.app')

@section('title', 'Edit Category - Management Tools')

@section('page-title', 'Edit Category')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Edit Category: {{ $category->category_name }}</h4>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Back to Categories
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category ID</label>
                                <input type="text" class="form-control" id="category_id" 
                                       value="{{ $category->category_id }}" readonly disabled>
                                <small class="text-muted">Category ID cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('category_name') is-invalid @enderror" 
                                       id="category_name" name="category_name" 
                                       value="{{ old('category_name', $category->category_name) }}" 
                                       placeholder="Enter category name" required>
                                @error('category_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="subcategory_id" class="form-label">Subcategory ID</label>
                                <input type="text" class="form-control" id="subcategory_id" 
                                       value="{{ $category->subcategory_id }}" readonly disabled>
                                <small class="text-muted">Subcategory ID cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="subcategory_name" class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('subcategory_name') is-invalid @enderror" 
                                       id="subcategory_name" name="subcategory_name" 
                                       value="{{ old('subcategory_name', $category->subcategory_name) }}" 
                                       placeholder="Enter subcategory name" required>
                                @error('subcategory_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('categories.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>Update Category
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Categories', 'url' => route('categories.index')],
        ['title' => 'Edit', 'url' => '']
    ];
@endphp