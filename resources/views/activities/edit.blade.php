@extends('layouts.app')

@section('title', 'Edit Activity - Management Tools')

@section('page-title', 'Edit Activity')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Edit Activity</h4>
                    <a href="{{ route('activities.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Back to Activities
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

                <form action="{{ route('activities.update', $activity) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="activity_id" class="form-label">Activity ID</label>
                                <input type="text" class="form-control" id="activity_id" 
                                        value="{{ $activity->activity_id }}" readonly disabled>
                                <small class="text-muted">Activity ID cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="activity_name" class="form-label">Activity Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('activity_name') is-invalid @enderror" 
                                        id="activity_name" name="activity_name" 
                                        value="{{ old('activity_name', $activity->activity_name) }}" 
                                        placeholder="Enter activity name" required>
                                @error('activity_name')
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
                                <label for="stage_id" class="form-label">Stage <span class="text-danger">*</span></label>
                                <select class="form-select @error('stage_id') is-invalid @enderror" 
                                        id="stage_id" name="stage_id" required>
                                    <option value="">Select Stage</option>
                                    @foreach($stages as $stage)
                                        <option value="{{ $stage->stage_id }}" 
                                                {{ old('stage_id', $activity->stage_id) == $stage->stage_id ? 'selected' : '' }}>
                                            {{ $stage->stage_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('stage_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-select @error('is_active') is-invalid @enderror" 
                                        id="is_active" name="is_active">
                                    <option value="Active" {{ old('is_active', $activity->is_active) == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ old('is_active', $activity->is_active) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('is_active')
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
                                <a href="{{ route('activities.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>Update Activity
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
    // Initialize Select2 for Stage
    $('#stage_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select Stage',
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => 'Activities', 'url' => route('activities.index')],
        ['title' => 'Edit', 'url' => '']
    ];
@endphp