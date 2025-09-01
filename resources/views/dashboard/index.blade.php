@extends('layouts.app')

@section('title', 'Dashboard - Management Tools')

@section('page-title', 'Welcome!')

@section('content')
<div class="row">
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-primary">
            <div class="card-body">
                <div class="float-end">
                    <i class="ri-group-2-line widget-icon"></i>
                </div>
                <h6 class="text-uppercase mt-0" title="Total Customers">Total Customers</h6>
                <h2 class="my-2">{{ number_format($totalCustomers) }}</h2>
                <p class="mb-0">
                    <span class="badge bg-white bg-opacity-10 me-1">{{ $activeCustomers }}</span>
                    <span class="text-nowrap">Active customers</span>
                </p>
            </div>
        </div>
    </div> <!-- end col-->

    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-success">
            <div class="card-body">
                <div class="float-end">
                    <i class="ri-briefcase-line widget-icon"></i>
                </div>
                <h6 class="text-uppercase mt-0" title="Total Projects">Total Projects</h6>
                <h2 class="my-2">{{ number_format($totalProjects) }}</h2>
                <p class="mb-0">
                    <span class="badge bg-white bg-opacity-10 me-1">{{ $activeProjects }}</span>
                    <span class="text-nowrap">Active projects</span>
                </p>
            </div>
        </div>
    </div> <!-- end col-->

    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-info">
            <div class="card-body">
                <div class="float-end">
                    <i class="ri-file-text-line widget-icon"></i>
                </div>
                <h6 class="text-uppercase mt-0" title="Total Quotations">Total Quotations</h6>
                <h2 class="my-2">{{ number_format($totalQuotations) }}</h2>
                <p class="mb-0">
                    <span class="badge bg-white bg-opacity-25 me-1">{{ $approvedQuotations }}</span>
                    <span class="text-nowrap">Approved quotations</span>
                </p>
            </div>
        </div>
    </div> <!-- end col-->

    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-warning">
            <div class="card-body">
                <div class="float-end">
                    <i class="ri-task-line widget-icon"></i>
                </div>
                <h6 class="text-uppercase mt-0" title="Total Activities">Total Activities</h6>
                <h2 class="my-2">{{ number_format($totalActivities) }}</h2>
                <p class="mb-0">
                    <span class="badge bg-white bg-opacity-10 me-1">{{ $todayActivities }}</span>
                    <span class="text-nowrap">Today's activities</span>
                </p>
            </div>
        </div>
    </div> <!-- end col-->
</div>

<!-- Second row for additional metrics -->
<div class="row mb-3">
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-purple">
            <div class="card-body">
                <div class="float-end">
                    <i class="ri-sticky-note-line widget-icon"></i>
                </div>
                <h6 class="text-uppercase mt-0" title="Total Notes">Total Notes</h6>
                <h2 class="my-2">{{ number_format($totalNotes) }}</h2>
                <p class="mb-0">
                    <span class="text-nowrap">Documentation & notes</span>
                </p>
            </div>
        </div>
    </div> <!-- end col-->
    
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-pink">
            <div class="card-body">
                <div class="float-end">
                    <i class="ri-checkbox-circle-line widget-icon"></i>
                </div>
                <h6 class="text-uppercase mt-0" title="Completion Rate">Completion Rate</h6>
                <h2 class="my-2">{{ $completionRate }}%</h2>
                <p class="mb-0">
                    <span class="badge bg-white bg-opacity-10 me-1">{{ $completedProjects }}</span>
                    <span class="text-nowrap">Projects completed</span>
                </p>
            </div>
        </div>
    </div> <!-- end col-->
    
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-secondary">
            <div class="card-body">
                <div class="float-end">
                    <i class="ri-calendar-line widget-icon"></i>
                </div>
                <h6 class="text-uppercase mt-0" title="This Month">This Month</h6>
                <h2 class="my-2">{{ $thisMonthProjects }}</h2>
                <p class="mb-0">
                    <span class="text-nowrap">New projects started</span>
                </p>
            </div>
        </div>
    </div> <!-- end col-->
    
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-dark">
            <div class="card-body">
                <div class="float-end">
                    <i class="ri-file-chart-line widget-icon"></i>
                </div>
                <h6 class="text-uppercase mt-0" title="Quotations This Month">Quotations</h6>
                <h2 class="my-2">{{ $thisMonthQuotations }}</h2>
                <p class="mb-0">
                    <span class="text-nowrap">This month's quotations</span>
                </p>
            </div>
        </div>
    </div> <!-- end col-->
</div>

{{-- <div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="card-widgets">
                    <a href="javascript:;" data-bs-toggle="reload"><i class="ri-refresh-line"></i></a>
                    <a data-bs-toggle="collapse" href="#weeklysales-collapse" role="button" aria-expanded="false" aria-controls="weeklysales-collapse"><i class="ri-subtract-line"></i></a>
                    <a href="#" data-bs-toggle="remove"><i class="ri-close-line"></i></a>
                </div>
                <h5 class="header-title mb-0">Weekly Sales Report</h5>

                <div id="weeklysales-collapse" class="collapse pt-3 show">
                    <div dir="ltr">
                        <div id="revenue-chart" class="apex-charts" data-colors="#3bc0c3,#1a2942,#d1d7d973"></div>
                    </div>

                    <div class="row text-center">
                        <div class="col">
                            <p class="text-muted mt-3">Current Week</p>
                            <h3 class=" mb-0">
                                <span>$506.54</span>
                            </h3>
                        </div>
                        <div class="col">
                            <p class="text-muted mt-3">Previous Week</p>
                            <h3 class=" mb-0">
                                <span>$305.25 </span>
                            </h3>
                        </div>
                        <div class="col">
                            <p class="text-muted mt-3">Conversation</p>
                            <h3 class=" mb-0">
                                <span>3.27%</span>
                            </h3>
                        </div>
                        <div class="col">
                            <p class="text-muted mt-3">Customers</p>
                            <h3 class=" mb-0">
                                <span>3k</span>
                            </h3>
                        </div>
                    </div>
                </div>

            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col-->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="card-widgets">
                    <a href="javascript:;" data-bs-toggle="reload"><i class="ri-refresh-line"></i></a>
                    <a data-bs-toggle="collapse" href="#yearly-sales-collapse" role="button" aria-expanded="false" aria-controls="yearly-sales-collapse"><i class="ri-subtract-line"></i></a>
                    <a href="#" data-bs-toggle="remove"><i class="ri-close-line"></i></a>
                </div>
                <h5 class="header-title mb-0">Yearly Sales Report</h5>

                <div id="yearly-sales-collapse" class="collapse pt-3 show">
                    <div dir="ltr">
                        <div id="yearly-sales-chart" class="apex-charts" data-colors="#3bc0c3,#1a2942,#d1d7d973"></div>
                    </div>
                    <div class="row text-center">
                        <div class="col">
                            <p class="text-muted mt-3 mb-2">Quarter 1</p>
                            <h4 class="mb-0">$56.2k</h4>
                        </div>
                        <div class="col">
                            <p class="text-muted mt-3 mb-2">Quarter 2</p>
                            <h4 class="mb-0">$42.5k</h4>
                        </div>
                        <div class="col">
                            <p class="text-muted mt-3 mb-2">All Time</p>
                            <h4 class="mb-0">$102.03k</h4>
                        </div>
                    </div>
                </div>

            </div> <!-- end card-body-->
        </div> <!-- end card-->

        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <h4 class="fs-22 fw-semibold">69.25%</h4>
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> US Dollar Share</p>
                    </div>
                    <div class="flex-shrink-0">
                        <div id="us-share-chart" class="apex-charts" dir="ltr"></div>
                    </div>
                </div>
            </div><!-- end card body -->
        </div> <!-- end card-->
    </div> <!-- end col-->

</div> --}}
<!-- end row -->

<div class="row">
    <div class="col-xl-4">
        <!-- Recent Activities-->
        <div class="card">
            <div class="card-body p-0">
                <div class="p-3">
                    <div class="card-widgets">
                        <a href="{{ route('my-activities.index') }}" title="View All Activities"><i class="ri-external-link-line"></i></a>
                        <a data-bs-toggle="collapse" href="#recent-activities-collapse" role="button" aria-expanded="false" aria-controls="recent-activities-collapse"><i class="ri-subtract-line"></i></a>
                    </div>
                    <h5 class="header-title mb-0">Recent Activities</h5>
                </div>

                <div id="recent-activities-collapse" class="collapse show">
                    <div class="card-body py-0 mb-3" data-simplebar style="height: 400px;">
                        @forelse($recentActivities as $activity)
                        <div class="d-flex mb-3 pb-3 border-bottom border-light">
                            <div class="flex-shrink-0">
                                <div class="avatar-sm">
                                    <span class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                        <i class="ri-task-line"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 fs-14">
                                            {{ $activity->activity->activity_name ?? 'Activity' }}
                                        </h6>
                                        <p class="text-muted mb-1 fs-13">
                                            Project: <span class="badge bg-primary-subtle text-primary">{{ $activity->project_id }}</span>
                                        </p>
                                        @if($activity->activity && $activity->activity->stage)
                                        <p class="text-muted mb-0 fs-12">
                                            Stage: <span class="badge bg-info-subtle text-info">{{ $activity->activity->stage->stage_name }}</span>
                                        </p>
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <div class="d-flex flex-column align-items-center">
                                <i class="ri-task-line text-muted" style="font-size: 32px;"></i>
                                <h6 class="text-muted mt-2 mb-1">No recent activities</h6>
                                <p class="text-muted fs-13 mb-3">Start tracking your project activities</p>
                                <a href="{{ route('my-activities.index') }}" class="btn btn-primary btn-sm">
                                    <i class="ri-add-line me-1"></i> Add Activity
                                </a>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            
        </div> <!-- end card-->
    </div> <!-- end col-->

    <div class="col-xl-8">
        <!-- Todo-->
        <div class="card">
            <div class="card-body p-0">
                <div class="p-3">
                    <div class="card-widgets">
                        <a href="javascript:;" data-bs-toggle="reload"><i class="ri-refresh-line"></i></a>
                        <a data-bs-toggle="collapse" href="#yearly-sales-collapse" role="button" aria-expanded="false" aria-controls="yearly-sales-collapse"><i class="ri-subtract-line"></i></a>
                        <a href="#" data-bs-toggle="remove"><i class="ri-close-line"></i></a>
                    </div>
                    <h5 class="header-title mb-0">Projects</h5>
                </div>

                <div id="yearly-sales-collapse" class="collapse show">

                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Project ID</th>
                                    <th>Description</th>
                                    <th>Start Date</th>
                                    <th>Due Date</th>
                                    <th>Progress</th>
                                    <th>Status</th>
                                    <th>Assigned To</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProjects as $index => $project)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">{{ $project->project_id }}</span>
                                    </td>
                                    <td>
                                        <div style="max-width: 200px;" title="{{ $project->description }}">
                                            {{ Str::limit($project->description, 40) }}
                                        </div>
                                    </td>
                                    <td>{{ $project->date_from->format('d/m/Y') }}</td>
                                    <td>{{ $project->date_end->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar" 
                                                 role="progressbar" 
                                                 style="width: {{ $project->progress }}%;" 
                                                 aria-valuenow="{{ $project->progress }}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $project->progress }}%</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $project->status_color }}-subtle text-{{ $project->status_color }}">
                                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                        </span>
                                    </td>
                                    <td>{{ $project->assign_to }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="ri-folder-open-line text-muted" style="font-size: 32px;"></i>
                                            <p class="text-muted mt-2 mb-0">No recent projects found</p>
                                            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm mt-2">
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
        </div> <!-- end card-->
    </div> <!-- end col-->
</div>
<!-- end row -->
@endsection

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => 'javascript: void(0);'],
        ['title' => 'Dashboards', 'url' => 'javascript: void(0);'],
        ['title' => 'Welcome!', 'url' => '']
    ];
@endphp