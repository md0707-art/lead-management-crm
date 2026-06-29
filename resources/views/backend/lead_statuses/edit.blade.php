@extends('backend.layout.main')
@section('title', 'Edit Lead Status')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Edit Lead Status</div>
        <div class="ms-auto">
            <a href="{{ route('lead-statuses.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('lead-statuses.update', $status->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="status_name" class="form-label">Status Name <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="status_name" name="status_name" value="{{ old('status_name', $status->status_name) }}" required>
                            @error('status_name')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="color" class="form-label">Color</label>
                            <input type="color" class="form-control" id="color" name="color" value="{{ old('color', $status->color ?? '#3B82F6') }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="is_active" class="form-label">Status</label>
                            <select class="form-select" id="is_active" name="is_active">
                                <option value="1" {{ old('is_active', $status->is_active) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', $status->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $status->description) }}</textarea>
                        @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-5">Update</button>
                    <a href="{{ route('lead-statuses.index') }}" class="btn btn-secondary px-5">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection