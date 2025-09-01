@extends('layouts.app')

@section('title', 'Project Details')

@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
                <h4 class="page-title">Project Details</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">{{ $project->project_id }}</h4>
                        <div>
                            <span class="badge bg-{{ $project->status_color }} fs-6">
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Project ID</label>
                                <div class="form-control-plaintext">
                                    <span class="badge bg-primary">{{ $project->project_id }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Quotation</label>
                                <div class="form-control-plaintext">
                                    @if($project->quotation)
                                        <a href="{{ route('quotations.show', $project->quotation->quotation_id) }}" class="text-decoration-none">
                                            {{ $project->quotation_id }} - {{ $project->quotation->project_name }}
                                        </a>
                                    @else
                                        {{ $project->quotation_id }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <div class="form-control-plaintext">
                                    {{ $project->description }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Assigned To</label>
                                <div class="form-control-plaintext">
                                    <i class="ri-user-line me-1"></i> {{ $project->assign_to }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Timeline</label>
                                <div class="form-control-plaintext">
                                    <span class="badge bg-info">{{ $project->timeline }} days</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Start Date</label>
                                <div class="form-control-plaintext">
                                    <i class="ri-calendar-line me-1"></i> {{ $project->date_from->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">End Date</label>
                                <div class="form-control-plaintext">
                                    <i class="ri-calendar-line me-1"></i> {{ $project->date_end->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Current Stage</label>
                                <div class="form-control-plaintext">
                                    @php
                                        $latestActivity = $project->myActivities()
                                            ->with(['activity.stage'])
                                            ->orderBy('created_at', 'desc')
                                            ->first();
                                    @endphp
                                    @if($latestActivity && $latestActivity->activity && $latestActivity->activity->stage)
                                        <span class="badge bg-info fs-6">
                                            <i class="ri-bookmark-line me-1"></i>
                                            {{ $latestActivity->activity->stage->stage_name }}
                                        </span>
                                        <br><small class="text-muted">Last updated: {{ $latestActivity->created_at->format('M d, Y \a\t H:i') }}</small>
                                    @else
                                        <span class="text-muted">No activities recorded yet</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Project Status</label>
                                <div class="form-control-plaintext">
                                    <span class="badge bg-{{ $project->status_color }} fs-6">
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                    <br><small class="text-muted">
                                        @if($project->status == 'pending')
                                            Project has not started yet
                                        @elseif($project->status == 'completed')
                                            Project has been completed
                                        @elseif($project->status == 'overdue')
                                            Project is overdue
                                        @else
                                            Project is currently in progress
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Progress</label>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                        role="progressbar" 
                                        style="width: {{ $project->progress }}%;" 
                                        aria-valuenow="{{ $project->progress }}" 
                                        aria-valuemin="0" 
                                        aria-valuemax="100">
                                        {{ $project->progress }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Project Timeline</h4>
                </div>
                <div class="card-body">
                    <div class="timeline-alt pb-0">
                        <div class="timeline-item">
                            <i class="ri-calendar-check-line timeline-icon text-primary"></i>
                            <div class="timeline-item-info">
                                <h6 class="mt-0 mb-1">Project Created</h6>
                                <p class="font-13 text-muted">{{ $project->created_at->format('M d, Y \a\t H:i') }}</p>
                            </div>
                        </div>

                        <div class="timeline-item">
                            <i class="ri-play-circle-line timeline-icon text-success"></i>
                            <div class="timeline-item-info">
                                <h6 class="mt-0 mb-1">Project Start</h6>
                                <p class="font-13 text-muted">{{ $project->date_from->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <div class="timeline-item">
                            <i class="ri-flag-line timeline-icon text-{{ $project->status_color }}"></i>
                            <div class="timeline-item-info">
                                <h6 class="mt-0 mb-1">Target End Date</h6>
                                <p class="font-13 text-muted">{{ $project->date_end->format('M d, Y') }}</p>
                            </div>
                        </div>

                        @if($project->updated_at != $project->created_at)
                        <div class="timeline-item">
                            <i class="ri-edit-line timeline-icon text-warning"></i>
                            <div class="timeline-item-info">
                                <h6 class="mt-0 mb-1">Last Updated</h6>
                                <p class="font-13 text-muted">{{ $project->updated_at->format('M d, Y \a\t H:i') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($project->quotation)
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Related Quotation</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <i class="ri-file-text-line text-primary me-2"></i>
                        <strong>{{ $project->quotation->quotation_id }}</strong>
                    </div>
                    <p class="mb-2">{{ $project->quotation->project_name }}</p>
                    <p class="mb-2"><strong>Customer:</strong> {{ $project->quotation->customer->customer_name ?? 'N/A' }}</p>
                    <p class="mb-3"><strong>Amount:</strong> {{ $project->quotation->formatted_amount }}</p>
                    <div class="d-grid">
                        <a href="{{ route('quotations.show', $project->quotation->quotation_id) }}" class="btn btn-outline-primary btn-sm">
                            <i class="ri-eye-line me-1"></i> View Quotation
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between mb-2">
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    <i class="ri-arrow-left-line me-1"></i> Back to Projects
                </a>
                <div class="btn-group gap-1">
                    <a href="{{ route('projects.edit', $project->project_id) }}" class="btn btn-warning">
                        <i class="ri-edit-line me-1"></i> Edit Project
                    </a>
                    <form method="POST" action="{{ route('projects.destroy', $project->project_id) }}" 
                        style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this project?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="ri-delete-bin-line me-1"></i> Delete Project
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection