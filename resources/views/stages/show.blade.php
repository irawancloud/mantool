@extends('layouts.app')

@section('title', 'Stage Details - Management Tools')

@section('page-title', 'Stage Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Stage Information</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('stages.edit', $stage) }}" class="btn btn-warning">
                            <i class="ri-edit-line me-1"></i>Edit Stage
                        </a>
                        <a href="{{ route('stages.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Back to Stages
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Basic Information</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Stage ID:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-primary">{{ $stage->stage_id }}</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Stage Name:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $stage->stage_name }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Created Date:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $stage->created_at->format('M d, Y H:i') }}
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <div class="col-sm-4">
                                        <strong>Last Updated:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $stage->updated_at->format('M d, Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Activities Statistics</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-6">
                                        <strong>Total Activities:</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="badge bg-info-subtle text-info">{{ $stage->activities_count }} Activities</span>
                                    </div>
                                </div>

                                @if($stage->activities_count > 0)
                                    <div class="mt-4">
                                        <h6 class="mb-3">Associated Activities:</h6>
                                        <div class="list-group">
                                            @foreach($stage->activities as $activity)
                                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $activity->activity_id }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $activity->activity_name }}</small>
                                                    </div>
                                                    <span class="badge bg-{{ $activity->is_active == 'Active' ? 'success' : 'secondary' }}">
                                                        {{ $activity->is_active }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="ri-task-line display-4 text-muted"></i>
                                        <p class="text-muted mt-2">No activities associated with this stage yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex gap-2 justify-content-end">
                            <form action="{{ route('stages.destroy', $stage) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete stage {{ $stage->stage_id }}? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="ri-delete-bin-line me-1"></i>Delete Stage
                                </button>
                            </form>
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
        ['title' => 'Stages', 'url' => route('stages.index')],
        ['title' => 'Details', 'url' => '']
    ];
@endphp