@extends('backend.layout.main')
@section('title', 'Edit Lead Assignment')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Edit Lead Assignment</div>
        <div class="ms-auto">
            <a href="{{ route('lead-assignments.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('lead-assignments.update', $assignment->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="lead_id" class="form-label">Lead <span style="color:red;">*</span></label>
                            <select class="form-select" id="lead_id" name="lead_id" required>
                                <option value="">Select Lead</option>
                                @foreach($leads as $lead)
                                    <option value="{{ $lead->id }}" {{ old('lead_id', $assignment->lead_id) == $lead->id ? 'selected' : '' }}>
                                        {{ $lead->lead_name }} - {{ $lead->company_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lead_id')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="user_id" class="form-label">Assign To <span style="color:red;">*</span></label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id', $assignment->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="assigned_by" class="form-label">Assigned By <span style="color:red;">*</span></label>
                            <select class="form-select" id="assigned_by" name="assigned_by" required>
                                <option value="">Select Assigner</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_by', $assignment->assigned_by) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_by')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="assigned_date" class="form-label">Assignment Date <span style="color:red;">*</span></label>
                            <input type="date" class="form-control" id="assigned_date" name="assigned_date" 
                                   value="{{ old('assigned_date', $assignment->assigned_date->format('Y-m-d')) }}" required>
                            @error('assigned_date')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="remarks" class="form-label">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter assignment remarks...">{{ old('remarks', $assignment->remarks) }}</textarea>
                        @error('remarks')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-5">Update Assignment</button>
                    <a href="{{ route('lead-assignments.index') }}" class="btn btn-secondary px-5">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection