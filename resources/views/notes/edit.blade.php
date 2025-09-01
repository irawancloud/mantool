@extends('layouts.app')

@section('title', 'Edit Note - Management Tools')

@section('page-title', 'Edit Note')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Edit Note: {{ $note->note_id }}</h4>
                    <a href="{{ route('notes.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Back to Notes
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

                <form action="{{ route('notes.update', $note) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="note_id" class="form-label">Note ID</label>
                                <input type="text" class="form-control" id="note_id" 
                                       value="{{ $note->note_id }}" readonly disabled>
                                <small class="text-muted">Note ID cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->category_id }}" 
                                                {{ old('category_id', $note->category_id) == $category->category_id ? 'selected' : '' }}>
                                            {{ $category->category_name }} - {{ $category->subcategory_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="note_content" class="form-label">Note Content <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('note_content') is-invalid @enderror" 
                                          id="note_content" name="note_content" rows="6"
                                          placeholder="Enter note content" required>{{ old('note_content', $note->note_content) }}</textarea>
                                @error('note_content')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Created By</label>
                                <div class="d-flex align-items-center p-2 bg-light rounded">
                                    <div class="flex-shrink-0 me-2">
                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="user" class="rounded-circle" height="32" width="32">
                                    </div>
                                    <div class="flex-grow-1">
                                        @if($note->user)
                                            <h6 class="my-0 fw-normal">{{ $note->user->name }}</h6>
                                            <small class="text-muted">{{ $note->user->user_id }} | {{ $note->user->email }}</small>
                                        @else
                                            <h6 class="my-0 fw-normal text-muted">User not found</h6>
                                        @endif
                                    </div>
                                </div>
                                <small class="text-muted">Original creator of this note cannot be changed</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('notes.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>Update Note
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

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize Select2 for Category
    $('#category_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select Category',
        allowClear: true,
        width: '100%'
    });

    // User is now read-only, no need for Select2
});
</script>
@endpush

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Notes', 'url' => route('notes.index')],
        ['title' => 'Edit', 'url' => '']
    ];
@endphp