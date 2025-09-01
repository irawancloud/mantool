@extends('layouts.app')

@section('title', 'User Details - Management Tools')

@section('page-title', 'User Details')

@section('content')
<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-4">
                            <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="user" class="rounded-circle" height="100" width="100">
                            <h4 class="mt-3 mb-1">{{ $user->name }}</h4>
                            <p class="text-muted">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="fw-bold" width="200">User ID</th>
                                <td>
                                    <span class="badge bg-primary fs-6">{{ $user->user_id }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th class="fw-bold">System ID</th>
                                <td>{{ $user->id }}</td>
                            </tr>
                            <tr>
                                <th class="fw-bold">Full Name</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th class="fw-bold">Username</th>
                                <td>{{ $user->username ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="fw-bold">Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th class="fw-bold">Status</th>
                                <td>
                                    @if($user->is_active === 'Active')
                                        <span class="badge bg-success">{{ $user->is_active }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ $user->is_active }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="fw-bold">Email Verified</th>
                                <td>
                                    @if($user->email_verified_at)
                                        <span class="badge bg-success">Verified</span>
                                        <small class="text-muted d-block">{{ $user->email_verified_at->format('M d, Y H:i') }}</small>
                                    @else
                                        <span class="badge bg-warning">Not Verified</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="fw-bold">Created By</th>
                                <td>{{ $user->user_input ?? 'system' }}</td>
                            </tr>
                            <tr>
                                <th class="fw-bold">Created At</th>
                                <td>{{ $user->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="fw-bold">Last Updated</th>
                                <td>{{ $user->updated_at->format('M d, Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Back to List
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
                            <i class="ri-edit-line me-1"></i>Edit
                        </a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="ri-delete-bin-line me-1"></i>Delete
                            </button>
                        </form>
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
        ['title' => 'Users', 'url' => route('users.index')],
        ['title' => $user->name, 'url' => '']
    ];
@endphp