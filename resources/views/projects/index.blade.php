@extends('layouts.app')

@section('title', 'Projects Management')

@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Projects</li>
                    </ol>
                </div>
                <h4 class="page-title">Projects Management</h4>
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Projects List</h4>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                                <i class="ri-add-line me-1"></i> Add New Project
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="projects-table" class="table table-striped dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Project ID</th>
                                    <th>Quotation ID</th>
                                    <th>Description</th>
                                    <th>Assigned To</th>
                                    <th>Timeline</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Progress</th>
                                    <th>Current Stage</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $project)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">{{ $project->project_id }}</span>
                                        </td>
                                        <td>
                                            @if($project->quotation)
                                                <a href="{{ route('quotations.show', $project->quotation->quotation_id) }}" class="text-decoration-none">
                                                    {{ $project->quotation_id }}
                                                </a>
                                            @else
                                                {{ $project->quotation_id }}
                                            @endif
                                        </td>
                                        <td>
                                            <div class="text-truncate" title="{{ $project->description }}">
                                                {{ Str::limit($project->description, 80) }}
                                            </div>
                                        </td>
                                        <td>
                                            <i class="ri-user-line text-muted me-1"></i>
                                            {{ $project->assign_to }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $project->timeline }} days</span>
                                        </td>
                                        <td>{{ $project->date_from->format('d M Y') }}</td>
                                        <td>{{ $project->date_end->format('d M Y') }}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" role="progressbar" 
                                                    style="width: {{ $project->progress }}%;" 
                                                    aria-valuenow="{{ $project->progress }}" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="100">
                                                    {{ $project->progress }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $latestActivity = $project->myActivities()
                                                    ->with(['activity.stage'])
                                                    ->orderBy('created_at', 'desc')
                                                    ->first();
                                            @endphp
                                            @if($latestActivity && $latestActivity->activity && $latestActivity->activity->stage)
                                                <span class="badge bg-info">
                                                    {{ $latestActivity->activity->stage->stage_name }}
                                                </span>
                                                <br><small class="text-muted">{{ $latestActivity->created_at->diffForHumans() }}</small>
                                            @else
                                                <span class="text-muted">No activities</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $project->status_color }}">
                                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('projects.show', $project->project_id) }}" 
                                                   class="btn btn-sm btn-outline-info"
                                                   title="View Details">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                <a href="{{ route('projects.edit', $project->project_id) }}" 
                                                   class="btn btn-sm btn-outline-warning"
                                                   title="Edit Project">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                                <form method="POST" action="{{ route('projects.destroy', $project->project_id) }}" 
                                                      style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger delete-project"
                                                            title="Delete Project">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ri-folder-open-line text-muted" style="font-size: 48px;"></i>
                                                <h5 class="text-muted mt-2">No projects found</h5>
                                                <p class="text-muted">Get started by creating your first project.</p>
                                                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                                                    <i class="ri-add-line me-1"></i> Create Project
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
#projects-table {
    width: 100% !important;
}

#projects-table td {
    vertical-align: middle;
    padding: 12px 8px;
    white-space: nowrap;
}

#projects-table th {
    vertical-align: middle;
    font-weight: 600;
    padding: 12px 8px;
    white-space: nowrap;
}

/* Description column - allow wrapping */
#projects-table td:nth-child(3) {
    white-space: normal;
    max-width: 300px;
    word-wrap: break-word;
}

/* Assigned To column */
#projects-table td:nth-child(4) {
    max-width: 120px;
}

/* Timeline column - center align */
#projects-table td:nth-child(5) {
    text-align: center;
}

/* Progress column */
#projects-table td:nth-child(8) {
    min-width: 120px;
}

/* Current Stage column */
#projects-table td:nth-child(9) {
    max-width: 150px;
}

/* Actions column */
#projects-table td:nth-child(11) {
    min-width: 120px;
    text-align: center;
}

.dataTables_wrapper .dataTables_filter {
    margin-bottom: 10px;
}

.dataTables_wrapper .dataTables_length select {
    min-width: 60px;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Function to count actual table columns
    function getTableColumnCount() {
        var headerColumns = $('#projects-table thead tr:first th').length;
        console.log('Header columns detected:', headerColumns);
        return headerColumns;
    }
    
    // Function to validate table structure
    function validateTableStructure() {
        var headerCount = $('#projects-table thead tr:first th').length;
        var bodyRows = $('#projects-table tbody tr');
        
        console.log('Table validation:');
        console.log('- Header columns:', headerCount);
        console.log('- Body rows:', bodyRows.length);
        
        // Check each body row
        bodyRows.each(function(index, row) {
            var cellCount = $(row).find('td').length;
            if (cellCount > 0 && cellCount !== headerCount) {
                var colspan = $(row).find('td[colspan]').attr('colspan');
                if (!colspan || parseInt(colspan) !== headerCount) {
                    console.warn('Row', index, 'has', cellCount, 'cells, expected', headerCount);
                }
            }
        });
        
        return headerCount;
    }
    
    // Initialize DataTable with better error handling
    function initializeDataTable() {
        try {
            // Validate table structure first
            var columnCount = validateTableStructure();
            
            // Destroy existing instance if it exists
            if ($.fn.DataTable.isDataTable('#projects-table')) {
                $('#projects-table').DataTable().destroy();
            }
            
            // Check if table has data
            var hasData = $('#projects-table tbody tr').length > 0;
            var isEmpty = $('#projects-table tbody tr td[colspan]').length > 0;
            
            console.log('Table state - Has data:', hasData, 'Is empty:', isEmpty);
            
            if (!hasData || isEmpty) {
                console.log('Table is empty, skipping DataTable initialization');
                return;
            }
            
            // Initialize DataTable
            var table = $('#projects-table').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                order: [[0, 'desc']],
                autoWidth: false,
                scrollX: true,
                destroy: true,
                columnDefs: [
                    { 
                        targets: 7, // Progress column (0-indexed)
                        orderable: false
                    },
                    { 
                        targets: 10, // Actions column (0-indexed) 
                        orderable: false,
                        searchable: false
                    }
                ],
                language: {
                    search: "Search projects:",
                    searchPlaceholder: "Type to search...",
                    lengthMenu: "Show _MENU_ projects per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ projects",
                    infoEmpty: "No projects found",
                    infoFiltered: "(filtered from _MAX_ total projects)",
                    paginate: {
                        first: "First",
                        last: "Last", 
                        next: "Next",
                        previous: "Previous"
                    }
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                initComplete: function() {
                    $('.dataTables_filter input').addClass('form-control form-control-sm').attr('placeholder', 'Search projects...');
                    $('.dataTables_length select').addClass('form-select form-select-sm');
                },
                drawCallback: function() {
                    $('.delete-project').off('click').on('click', function(e) {
                        e.preventDefault();
                        var form = $(this).closest('form');
                        if (confirm('Are you sure you want to delete this project?')) {
                            form.submit();
                        }
                    });
                }
            });
            
            console.log('DataTable initialized successfully');
            
        } catch (error) {
            console.error('DataTable initialization failed:', error);
            console.log('Table will display as regular HTML table');
        }
    }
    
    // Wait for DOM and then initialize
    setTimeout(function() {
        initializeDataTable();
    }, 200);
});
</script>
@endpush