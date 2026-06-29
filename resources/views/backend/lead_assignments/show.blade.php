@extends('backend.layout.main')
@section('title', 'Lead Assignment Details')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Lead Assignment Details</div>
        <div class="ms-auto">
            <a href="{{ route('lead-assignments.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Assignment Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Lead:</th>
                            <td>
                                @if($assignment->lead)
                                    <a href="{{ route('leads.show', $assignment->lead_id) }}">
                                        {{ $assignment->lead->lead_name }} - {{ $assignment->lead->company_name }}
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                        Email: {{ $assignment->lead->email ?? 'N/A' }} | 
                                        Phone: {{ $assignment->lead->phone ?? 'N/A' }}
                                    </small>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Assigned To:</th>
                            <td>
                                @if($assignment->user)
                                    {{ $assignment->user->name }} 
                                    <br>
                                    <small class="text-muted">{{ $assignment->user->email }}</small>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                @if($assignment->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h5 class="mb-3">Assignment Details</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Assigned By:</th>
                            <td>
                                @if($assignment->assignedBy)
                                    {{ $assignment->assignedBy->name }}
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Assignment Date:</th>
                            <td>{{ $assignment->assigned_date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $assignment->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $assignment->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            @if($assignment->remarks)
            <div class="row mt-3">
                <div class="col-12">
                    <h6>Remarks:</h6>
                    <div class="border p-3 rounded bg-light">
                        {{ $assignment->remarks }}
                    </div>
                </div>
            </div>
            @endif
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('lead-assignments.edit', $assignment->id) }}" class="btn btn-warning me-2">
                            <i class='bx bxs-edit'></i> Edit Assignment
                        </a>
                        <form action="{{ route('lead-assignments.destroy', $assignment->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2" onclick="return confirm('Are you sure?')">
                                <i class='bx bxs-trash'></i> Delete
                            </button>
                        </form>
                        <a href="{{ route('lead-assignments.index') }}" class="btn btn-secondary">
                            <i class='bx bx-arrow-back'></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection