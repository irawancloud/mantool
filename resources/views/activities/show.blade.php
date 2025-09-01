@extends('layouts.app')

@section('title', 'Activity Details - Management Tools')

@section('page-title', 'Activity Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Activity Information</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('activities.edit', $activity) }}" class="btn btn-warning">
                            <i class="ri-edit-line me-1"></i>Edit Activity
                        </a>
                        <a href="{{ route('activities.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Back to Activities
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Basic Information</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Activity ID:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-primary">{{ $activity->activity_id }}</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Activity Name:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $activity->activity_name }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Stage:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        @if($activity->stage)
                                            <span class="badge bg-info">{{ $activity->stage->stage_name }}</span>
                                            <small class="text-muted d-block">Stage ID: {{ $activity->stage->stage_id }}</small>
                                        @else
                                            <span class="text-muted">No stage assigned</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Status:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-{{ $activity->is_active == 'Active' ? 'success' : 'secondary' }}">
                                            {{ $activity->is_active }}
                                        </span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Created Date:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $activity->created_at->format('M d, Y H:i') }}
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <div class="col-sm-4">
                                        <strong>Last Updated:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $activity->updated_at->format('M d, Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Quick Actions</h5>
                                
                                <div class="d-grid gap-2">
                                    <a href="{{ route('activities.edit', $activity) }}" class="btn btn-warning">
                                        <i class="ri-edit-line me-2"></i>Edit Activity
                                    </a>
                                    
                                    @if($activity->stage)
                                        <a href="{{ route('stages.show', $activity->stage) }}" class="btn btn-info">
                                            <i class="ri-eye-line me-2"></i>View Stage Details
                                        </a>
                                    @endif
                                    
                                    <form action="{{ route('activities.destroy', $activity) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete activity {{ $activity->activity_id }}? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="ri-delete-bin-line me-2"></i>Delete Activity
                                        </button>
                                    </form>
                                </div>
                                
                                <hr>
                                
                                <div class="text-center">
                                    <h6 class="mb-2">Activity Status</h6>
                                    @if($activity->is_active == 'Active')
                                        <div class="text-success">
                                            <i class="ri-checkbox-circle-line display-4"></i>
                                            <p class="mb-0 small">This activity is currently active</p>
                                        </div>
                                    @else
                                        <div class="text-secondary">
                                            <i class="ri-pause-circle-line display-4"></i>
                                            <p class="mb-0 small">This activity is inactive</p>
                                        </div>
                                    @endif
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
        ['title' => 'Activities', 'url' => route('activities.index')],
        ['title' => 'Details', 'url' => '']
    ];
@endphp