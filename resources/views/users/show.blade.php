@extends('layouts.app')

@section('title', 'View User')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-person-circle"></i> User Details</h4>
                <div>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-12 text-center mb-3">
                        @if($user->profile)
                            <img src="{{ Storage::url($user->profile) }}" 
                                 alt="{{ $user->name }}" 
                                 class="rounded-circle border border-3 border-primary" 
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center border border-3 border-primary" 
                                 style="width: 150px; height: 150px;">
                                <i class="bi bi-person text-white" style="font-size: 4rem;"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h5 class="border-bottom pb-2 mb-3">Basic Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Employee ID:</th>
                                <td><strong>{{ $user->employee_id }}</strong></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone Number:</th>
                                <td>{{ $user->phone_number }}</td>
                            </tr>
                            <tr>
                                <th>Gender:</th>
                                <td>
                                    @if($user->gender)
                                        <span class="badge bg-primary">{{ ucfirst($user->gender) }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6 mb-4">
                        <h5 class="border-bottom pb-2 mb-3">Company Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Company Name:</th>
                                <td>{{ $user->company_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Joining Date:</th>
                                <td>
                                    @if($user->joining_date)
                                        {{ $user->joining_date->format('F d, Y') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Rating:</th>
                                <td>
                                    @if($user->rating)
                                        <span class="badge bg-info fs-6">{{ $user->rating }}/10</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At:</th>
                                <td>{{ $user->created_at->format('F d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At:</th>
                                <td>{{ $user->updated_at->format('F d, Y h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($user->address)
                <div class="row">
                    <div class="col-12">
                        <h5 class="border-bottom pb-2 mb-3">Address</h5>
                        <p class="mb-0">{{ $user->address }}</p>
                    </div>
                </div>
                @endif

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit User
                            </a>
                            <button type="button" 
                                    class="btn btn-danger delete-btn" 
                                    data-user-id="{{ $user->id }}"
                                    data-user-name="{{ $user->name }}">
                                <i class="bi bi-trash"></i> Delete User
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete user <strong id="deleteUserName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButton = document.querySelector('.delete-btn');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        const deleteForm = document.getElementById('deleteForm');
        const deleteUserName = document.getElementById('deleteUserName');

        if (deleteButton) {
            deleteButton.addEventListener('click', function() {
                const userId = this.getAttribute('data-user-id');
                const userName = this.getAttribute('data-user-name');
                
                deleteUserName.textContent = userName;
                deleteForm.action = `/users/${userId}`;
                deleteModal.show();
            });
        }
    });
</script>
@endsection
