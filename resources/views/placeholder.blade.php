@extends('layouts.app')

@section('title', $title . ' - Management Tools')

@section('page-title', $title)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center p-5">
                <div class="mb-4">
                    @if($entity === 'quotations')
                        <i class="ri-file-text-line display-1 text-primary"></i>
                    @elseif($entity === 'projects')
                        <i class="ri-briefcase-line display-1 text-success"></i>
                    @elseif($entity === 'customers')
                        <i class="ri-user-3-line display-1 text-info"></i>
                    @elseif($entity === 'categories')
                        <i class="ri-price-tag-3-line display-1 text-warning"></i>
                    @elseif($entity === 'notes')
                        <i class="ri-sticky-note-line display-1 text-secondary"></i>
                    @endif
                </div>
                
                <h2 class="mb-3">{{ $title }} Management</h2>
                <p class="text-muted mb-4">
                    This is a placeholder page for {{ strtolower($title) }} management. 
                    The CRUD functionality for this entity will be implemented here.
                </p>
                
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="p-3">
                            <i class="ri-add-circle-line fs-2 text-primary mb-2"></i>
                            <h6 class="fw-semibold">Create</h6>
                            <p class="text-muted small">Add new {{ strtolower($entity) }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <i class="ri-list-check fs-2 text-success mb-2"></i>
                            <h6 class="fw-semibold">Read</h6>
                            <p class="text-muted small">View {{ strtolower($entity) }} list</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <i class="ri-edit-line fs-2 text-warning mb-2"></i>
                            <h6 class="fw-semibold">Update</h6>
                            <p class="text-muted small">Edit {{ strtolower($entity) }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <i class="ri-delete-bin-line fs-2 text-danger mb-2"></i>
                            <h6 class="fw-semibold">Delete</h6>
                            <p class="text-muted small">Remove {{ strtolower($entity) }}</p>
                        </div>
                    </div>
                </div>

                @if($entity === 'quotations')
                    <div class="alert alert-info mt-4" role="alert">
                        <i class="ri-information-line me-1"></i>
                        <strong>Business Logic:</strong> Quotations are linked to customers and can be converted to projects. They include customer details, project requirements, and pricing.
                    </div>
                @elseif($entity === 'projects')
                    <div class="alert alert-success mt-4" role="alert">
                        <i class="ri-information-line me-1"></i>
                        <strong>Business Logic:</strong> Projects are linked to quotations via quotation_id and include timeline management with date ranges and assignment tracking.
                    </div>
                @elseif($entity === 'customers')
                    <div class="alert alert-info mt-4" role="alert">
                        <i class="ri-information-line me-1"></i>
                        <strong>Business Logic:</strong> Customers are the foundation of the business. Quotations link to customers via customer_id for client management.
                    </div>
                @elseif($entity === 'categories')
                    <div class="alert alert-warning mt-4" role="alert">
                        <i class="ri-information-line me-1"></i>
                        <strong>Business Logic:</strong> Categories support project categorization system for better organization and reporting.
                    </div>
                @elseif($entity === 'notes')
                    <div class="alert alert-secondary mt-4" role="alert">
                        <i class="ri-information-line me-1"></i>
                        <strong>Business Logic:</strong> Notes provide general documentation and can be linked to various entities for additional information tracking.
                    </div>
                @endif
                
                <div class="mt-4">
                    <a href="{{ url('/') }}" class="btn btn-primary">
                        <i class="ri-arrow-left-line me-1"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@php
    $breadcrumbs = [
        ['title' => 'Mantool', 'url' => url('/')],
        ['title' => $title, 'url' => '']
    ];
@endphp