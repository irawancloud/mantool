@extends('layouts.app')

@section('title', 'Note Details - Management Tools')

@section('page-title', 'Note Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="header-title mb-0">Note: {{ $note->note_id }}</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning">
                            <i class="ri-edit-line me-1"></i>Edit Note
                        </a>
                        <a href="{{ route('notes.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Back to Notes
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Note Information</h5>
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="fw-semibold" width="35%">Note ID:</td>
                                                <td>
                                                    <span class="badge bg-primary fs-6">{{ $note->note_id }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Category:</td>
                                                <td>
                                                    @if($note->category)
                                                        <span class="badge bg-info fs-6">{{ $note->category->category_id }}</span>
                                                        <div class="text-muted small mt-1">{{ $note->category->category_name }}</div>
                                                    @else
                                                        <span class="text-muted">Category not found</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">User:</td>
                                                <td>
                                                    @if($note->user)
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 me-2">
                                                                <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="user" class="rounded-circle" height="40" width="40">
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="my-0 fw-normal">{{ $note->user->name }}</h6>
                                                                <small class="text-muted">{{ $note->user->user_id }} | {{ $note->user->email }}</small>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">User not found</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-success">Timestamps</h5>
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="fw-semibold" width="35%">Created At:</td>
                                                <td>
                                                    {{ $note->created_at->format('F d, Y') }}
                                                    <small class="text-muted d-block">{{ $note->created_at->format('g:i A') }}</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Updated At:</td>
                                                <td>
                                                    {{ $note->updated_at->format('F d, Y') }}
                                                    <small class="text-muted d-block">{{ $note->updated_at->format('g:i A') }}</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Time Since Created:</td>
                                                <td>
                                                    <span class="badge bg-light text-dark">{{ $note->created_at->diffForHumans() }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">Last Modified:</td>
                                                <td>
                                                    <span class="badge bg-light text-dark">{{ $note->updated_at->diffForHumans() }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-info">Note Content</h5>
                                <div class="p-3 bg-light rounded">
                                    <pre class="mb-0" style="white-space: pre-wrap; font-family: inherit;">{{ $note->note_content }}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-warning">Actions</h5>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning">
                                        <i class="ri-edit-line me-1"></i>Edit Note
                                    </a>
                                    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this note?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="ri-delete-bin-line me-1"></i>Delete Note
                                        </button>
                                    </form>
                                    <a href="{{ route('notes.create') }}" class="btn btn-success">
                                        <i class="ri-add-line me-1"></i>Create New Note
                                    </a>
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
        ['title' => 'Notes', 'url' => route('notes.index')],
        ['title' => 'Details', 'url' => '']
    ];
@endphp