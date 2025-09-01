@extends('layouts.app')

@section('title', 'My Activity - Kanban Board')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Activity</li>
                    </ol>
                </div>
                <h4 class="page-title">My Activity - Daily Project Updates</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    @if(session('success'))
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ri-check-line me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="row">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="ri-error-warning-line me-2"></i>
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    @if($userProjects->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="ri-information-line me-2"></i>
                    <strong>Info:</strong> You don't have any assigned projects yet. Please contact the administrator to assign projects to you, or create a new project and assign it to yourself.
                    <div class="mt-2">
                        <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary">
                            <i class="ri-add-line me-1"></i> Create New Project
                        </a>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ri-check-line me-2"></i>
                    <strong>Ready:</strong> You have {{ $userProjects->count() }} assigned project(s). You can now add daily activity updates.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">
                            <i class="ri-task-line me-2"></i>Project Activity Board
                        </h4>
                        @if($userProjects->count() > 0)
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                                <i class="ri-add-line me-1"></i> Add Daily Update
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary" disabled>
                                <i class="ri-add-line me-1"></i> No Projects Assigned
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row kanban-board" style="min-height: 600px;">
                        @forelse($stages as $stage)
                            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                                <div class="kanban-column h-100">
                                    <div class="kanban-header bg-{{ $loop->index % 4 == 0 ? 'primary' : ($loop->index % 4 == 1 ? 'success' : ($loop->index % 4 == 2 ? 'warning' : 'info')) }} text-white p-3 rounded-top">
                                        <h5 class="mb-0">
                                            <i class="ri-bookmark-line me-2"></i>{{ $stage->stage_name }}
                                        </h5>
                                        <small>
                                            {{ $stage->activities->sum(function($activity) { return $activity->myActivities->count(); }) }} updates
                                        </small>
                                    </div>
                                    <div class="kanban-body bg-light p-2 rounded-bottom drop-zone" 
                                         data-stage-id="{{ $stage->stage_id }}"
                                         style="min-height: 500px; max-height: 500px; overflow-y: auto;">
                                        @foreach($stage->activities as $activity)
                                            @foreach($activity->myActivities as $myActivity)
                                                <div class="activity-card mb-3" 
                                                     data-activity-id="{{ $myActivity->id }}"
                                                     data-current-stage="{{ $stage->stage_id }}"
                                                     draggable="true">
                                                    <div class="card border-0 shadow-sm drag-handle">
                                                        <div class="card-body p-3">
                                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                                <span class="badge bg-secondary">{{ $myActivity->my_activity_id }}</span>
                                                                <div class="dropdown">
                                                                    <a href="#" class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                                        <i class="ri-more-2-line"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a class="dropdown-item" href="#" 
                                                                               onclick="editActivity({{ $myActivity->id }}, '{{ addslashes($myActivity->description) }}')">
                                                                                <i class="ri-edit-line me-2"></i>Edit
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <form method="POST" action="{{ route('my-activities.destroy', $myActivity->id) }}" 
                                                                                  onsubmit="return confirm('Are you sure?')" style="display: inline;">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="dropdown-item text-danger">
                                                                                    <i class="ri-delete-bin-line me-2"></i>Delete
                                                                                </button>
                                                                            </form>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            <h6 class="card-title">
                                                                <i class="ri-folder-line text-primary me-1"></i>
                                                                {{ $myActivity->project->project_id }}
                                                            </h6>

                                                            <p class="card-text small text-muted mb-2">
                                                                {{ Str::limit($myActivity->description, 100) }}
                                                            </p>

                                                            @if($myActivity->activity_image)
                                                                <div class="mb-2">
                                                                    <img src="{{ $myActivity->image_path }}" 
                                                                         class="img-fluid rounded" 
                                                                         style="max-height: 120px; width: 100%; object-fit: cover;"
                                                                         alt="Activity Image">
                                                                </div>
                                                            @endif

                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small class="text-muted">
                                                                    <i class="ri-calendar-line me-1"></i>
                                                                    {{ $myActivity->formatted_date }}
                                                                </small>
                                                                <small class="text-muted">
                                                                    {{ $activity->activity_name }}
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endforeach

                                        @if($stage->activities->sum(function($activity) { return $activity->myActivities->count(); }) == 0)
                                            <div class="text-center py-4">
                                                <i class="ri-inbox-line text-muted" style="font-size: 48px;"></i>
                                                <p class="text-muted mt-2">No updates yet</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="ri-layout-column-line text-muted" style="font-size: 64px;"></i>
                                    <h5 class="text-muted mt-3">No Stages Available</h5>
                                    <p class="text-muted">Please create stages first to use the activity board.</p>
                                    <a href="{{ route('stages.index') }}" class="btn btn-primary">
                                        <i class="ri-add-line me-1"></i> Manage Stages
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Activity Modal -->
<div class="modal fade" id="addActivityModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('my-activities.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Daily Activity Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_id" class="form-label">Project <span class="text-danger">*</span></label>
                                <select class="form-select" id="project_id" name="project_id" required>
                                    <option value="">Select Project</option>
                                    @forelse($userProjects as $project)
                                        <option value="{{ $project->project_id }}">
                                            {{ $project->project_id }} - {{ Str::limit($project->description, 40) }}
                                        </option>
                                    @empty
                                        <option value="" disabled>No projects assigned to you</option>
                                    @endforelse
                                </select>
                                @if($userProjects->isEmpty())
                                    <small class="text-muted">You don't have any assigned projects. Please contact administrator.</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stage_select" class="form-label">Stage <span class="text-danger">*</span></label>
                                <select class="form-select" id="stage_select" name="stage_id" required>
                                    <option value="">Select Stage</option>
                                    @foreach($stages as $stage)
                                        <option value="{{ $stage->stage_id }}">{{ $stage->stage_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="activity_id" class="form-label">Activity <span class="text-danger">*</span></label>
                        <select class="form-select" id="activity_id" name="activity_id" required disabled>
                            <option value="">Select activity first by choosing a stage</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="4" 
                                  placeholder="Describe what you worked on today..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="activity_image" class="form-label">Activity Image</label>
                        <input type="file" class="form-control" id="activity_image" name="activity_image" 
                               accept="image/jpeg,image/png,image/jpg,image/gif">
                        <small class="form-text text-muted">Upload an image to show your progress (optional)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i> Save Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Activity Modal -->
<div class="modal fade" id="editActivityModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="editActivityForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Activity Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_description" name="description" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_activity_image" class="form-label">Activity Image</label>
                        <input type="file" class="form-control" id="edit_activity_image" name="activity_image" 
                               accept="image/jpeg,image/png,image/jpg,image/gif">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.kanban-board {
    overflow-x: auto;
}

.kanban-column {
    min-width: 280px;
}

.activity-card {
    transition: transform 0.2s ease, opacity 0.2s ease;
    cursor: move;
}

.activity-card:hover {
    transform: translateY(-2px);
}

.activity-card.dragging {
    opacity: 0.5;
    transform: rotate(5deg);
}

.drop-zone {
    transition: background-color 0.3s ease, border 0.3s ease;
}

.drop-zone.drag-over {
    background-color: rgba(13, 110, 253, 0.1) !important;
    border: 2px dashed #0d6efd !important;
}

.drag-handle {
    cursor: move;
}

.drag-placeholder {
    border: 2px dashed #6c757d;
    background: rgba(108, 117, 125, 0.1);
    height: 100px;
    margin: 10px 0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-style: italic;
}

.kanban-body::-webkit-scrollbar {
    width: 6px;
}

.kanban-body::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.kanban-body::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.kanban-body::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<script>
// Load activities when stage is selected
document.getElementById('stage_select').addEventListener('change', function() {
    const stageId = this.value;
    const activitySelect = document.getElementById('activity_id');
    
    if (stageId) {
        // Clear existing options
        activitySelect.innerHTML = '<option value="">Loading...</option>';
        activitySelect.disabled = true;
        
        // Fetch activities for this stage
        fetch(`/my-activities/stage/${stageId}/activities`)
            .then(response => response.json())
            .then(activities => {
                activitySelect.innerHTML = '<option value="">Select Activity</option>';
                activities.forEach(activity => {
                    activitySelect.innerHTML += `<option value="${activity.activity_id}">${activity.activity_name}</option>`;
                });
                activitySelect.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                activitySelect.innerHTML = '<option value="">Error loading activities</option>';
            });
    } else {
        activitySelect.innerHTML = '<option value="">Select stage first</option>';
        activitySelect.disabled = true;
    }
});

// Edit activity function
function editActivity(id, description) {
    document.getElementById('edit_description').value = description;
    document.getElementById('editActivityForm').action = `/my-activities/${id}`;
    
    const editModal = new bootstrap.Modal(document.getElementById('editActivityModal'));
    editModal.show();
}

// Drag and Drop Functionality
document.addEventListener('DOMContentLoaded', function() {
    let draggedElement = null;
    let draggedActivityId = null;

    // Add drag event listeners to all activity cards
    document.querySelectorAll('.activity-card').forEach(card => {
        card.addEventListener('dragstart', handleDragStart);
        card.addEventListener('dragend', handleDragEnd);
    });

    // Add drop event listeners to all drop zones
    document.querySelectorAll('.drop-zone').forEach(zone => {
        zone.addEventListener('dragover', handleDragOver);
        zone.addEventListener('dragenter', handleDragEnter);
        zone.addEventListener('dragleave', handleDragLeave);
        zone.addEventListener('drop', handleDrop);
    });

    function handleDragStart(e) {
        draggedElement = this;
        draggedActivityId = this.dataset.activityId;
        this.classList.add('dragging');
        
        // Set drag data
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/html', this.outerHTML);
    }

    function handleDragEnd(e) {
        this.classList.remove('dragging');
        draggedElement = null;
        draggedActivityId = null;
        
        // Remove all drag-over classes
        document.querySelectorAll('.drop-zone').forEach(zone => {
            zone.classList.remove('drag-over');
        });
    }

    function handleDragOver(e) {
        if (e.preventDefault) {
            e.preventDefault(); // Allows us to drop
        }
        
        e.dataTransfer.dropEffect = 'move';
        return false;
    }

    function handleDragEnter(e) {
        this.classList.add('drag-over');
    }

    function handleDragLeave(e) {
        // Only remove drag-over if we're actually leaving the drop zone
        if (!this.contains(e.relatedTarget)) {
            this.classList.remove('drag-over');
        }
    }

    function handleDrop(e) {
        if (e.stopPropagation) {
            e.stopPropagation(); // Stops some browsers from redirecting
        }

        const targetStageId = this.dataset.stageId;
        const currentStageId = draggedElement.dataset.currentStage;

        this.classList.remove('drag-over');

        // Don't do anything if dropping in the same stage
        if (targetStageId === currentStageId) {
            return false;
        }

        // Show loading state
        showLoadingToast('Moving activity to new stage...');

        // Make AJAX request to move the activity
        moveActivityToStage(draggedActivityId, targetStageId);

        return false;
    }

    function moveActivityToStage(activityId, targetStageId) {
        fetch(`/my-activities/${activityId}/move`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                stage_id: targetStageId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessToast(data.message || 'Activity moved successfully!');
                // Reload the page to reflect changes
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showErrorToast(data.error || 'Failed to move activity');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorToast('An error occurred while moving the activity');
        });
    }

    // Toast notification functions
    function showLoadingToast(message) {
        removeExistingToasts();
        const toast = createToast('info', message, false);
        document.body.appendChild(toast);
    }

    function showSuccessToast(message) {
        removeExistingToasts();
        const toast = createToast('success', message);
        document.body.appendChild(toast);
    }

    function showErrorToast(message) {
        removeExistingToasts();
        const toast = createToast('danger', message);
        document.body.appendChild(toast);
    }

    function createToast(type, message, autoHide = true) {
        const toastHtml = `
            <div class="toast align-items-center text-white bg-${type} border-0 position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999;" 
                 role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="ri-${type === 'success' ? 'check' : type === 'danger' ? 'error-warning' : 'information'}-line me-2"></i>
                        ${message}
                    </div>
                    ${autoHide ? '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' : ''}
                </div>
            </div>
        `;
        
        const toastElement = document.createElement('div');
        toastElement.innerHTML = toastHtml;
        const toast = toastElement.firstElementChild;
        
        // Initialize Bootstrap toast
        const bsToast = new bootstrap.Toast(toast, { 
            delay: autoHide ? 3000 : 0,
            autohide: autoHide
        });
        bsToast.show();
        
        return toast;
    }

    function removeExistingToasts() {
        document.querySelectorAll('.toast').forEach(toast => {
            toast.remove();
        });
    }
});
</script>
@endsection