@extends('layouts.app')

@section('title', 'Edit Project')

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
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Edit Project</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Update Project Information</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('projects.update', $project->project_id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="project_id" class="form-label">Project ID <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('project_id') is-invalid @enderror" 
                                           id="project_id" 
                                           name="project_id" 
                                           value="{{ old('project_id', $project->project_id) }}" 
                                           required>
                                    @error('project_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="quotation_id" class="form-label">Quotation <span class="text-danger">*</span></label>
                                    <select class="form-select @error('quotation_id') is-invalid @enderror" 
                                            id="quotation_id" 
                                            name="quotation_id" 
                                            required>
                                        <option value="">Select Quotation</option>
                                        @foreach($quotations as $quotation)
                                            <option value="{{ $quotation->quotation_id }}" 
                                                    {{ old('quotation_id', $project->quotation_id) == $quotation->quotation_id ? 'selected' : '' }}>
                                                {{ $quotation->quotation_id }} - {{ $quotation->project_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('quotation_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Project Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="4" 
                                              placeholder="Enter detailed project description..."
                                              required>{{ old('description', $project->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="assign_to" class="form-label">Assign To <span class="text-danger">*</span></label>
                                    <select class="form-select @error('assign_to') is-invalid @enderror" 
                                            id="assign_to" 
                                            name="assign_to" 
                                            required>
                                        <option value="">Select User</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->name }}" 
                                                    {{ old('assign_to', $project->assign_to) == $user->name ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('assign_to')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="timeline" class="form-label">Timeline (Days) <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('timeline') is-invalid @enderror" 
                                           id="timeline" 
                                           name="timeline" 
                                           value="{{ old('timeline', $project->timeline) }}" 
                                           min="1" 
                                           placeholder="Enter timeline in days"
                                           required>
                                    @error('timeline')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_from" class="form-label">Start Date <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('date_from') is-invalid @enderror" 
                                           id="date_from" 
                                           name="date_from" 
                                           value="{{ old('date_from', $project->date_from->format('Y-m-d')) }}" 
                                           required>
                                    @error('date_from')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_end" class="form-label">End Date <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('date_end') is-invalid @enderror" 
                                           id="date_end" 
                                           name="date_end" 
                                           value="{{ old('date_end', $project->date_end->format('Y-m-d')) }}" 
                                           required>
                                    @error('date_end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="ri-information-line me-2"></i>
                                    <strong>Current Status:</strong> 
                                    <span class="badge bg-{{ $project->status_color }}">
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                    <strong class="ms-3">Progress:</strong> {{ $project->progress }}%
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                                        <i class="ri-arrow-left-line me-1"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-save-line me-1"></i> Update Project
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-calculate end date based on start date and timeline
document.getElementById('date_from').addEventListener('change', calculateEndDate);
document.getElementById('timeline').addEventListener('input', calculateEndDate);

function calculateEndDate() {
    const startDate = document.getElementById('date_from').value;
    const timeline = document.getElementById('timeline').value;
    
    if (startDate && timeline) {
        const start = new Date(startDate);
        const end = new Date(start.getTime() + (timeline * 24 * 60 * 60 * 1000));
        document.getElementById('date_end').value = end.toISOString().split('T')[0];
    }
}
</script>
@endsection