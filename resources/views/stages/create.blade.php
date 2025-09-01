@extends('layouts.app')

@section('title', 'Create Stage - Management Tools')

@section('page-title', 'Create Stage')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Add New Stage</h4>
                    <a href="{{ route('stages.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Back to Stages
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

                <form action="{{ route('stages.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stage_id" class="form-label">Stage ID</label>
                                <input type="text" class="form-control" id="stage_id" 
                                       value="Auto-generated" readonly disabled>
                                <small class="text-muted">Stage ID will be automatically generated (STG0001ABC)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stage_name" class="form-label">Stage Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('stage_name') is-invalid @enderror" 
                                       id="stage_name" name="stage_name" 
                                       value="{{ old('stage_name') }}" 
                                       placeholder="Enter stage name" required>
                                @error('stage_name')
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
                                <a href="{{ route('stages.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>Create Stage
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
        ['title' => 'Stages', 'url' => route('stages.index')],
        ['title' => 'Create', 'url' => '']
    ];
@endphp