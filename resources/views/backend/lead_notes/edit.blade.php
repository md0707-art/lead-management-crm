@extends('backend.layout.main')
@section('title', 'Edit Lead Note')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Edit Lead Note</div>
        <div class="ms-auto">
            <a href="{{ route('lead-notes.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('lead-notes.update', $note->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="lead_id" class="form-label">Lead <span style="color:red;">*</span></label>
                            <select class="form-select" id="lead_id" name="lead_id" required>
                                <option value="">Select Lead</option>
                                @foreach($leads as $lead)
                                    <option value="{{ $lead->id }}" {{ old('lead_id', $note->lead_id) == $lead->id ? 'selected' : '' }}>
                                        {{ $lead->lead_name }} - {{ $lead->company_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lead_id')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="user_id" class="form-label">Added By <span style="color:red;">*</span></label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id', $note->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="note" class="form-label">Note <span style="color:red;">*</span></label>
                        <textarea class="form-control" id="note" name="note" rows="6" placeholder="Enter your note here..." required>{{ old('note', $note->note) }}</textarea>
                        <div class="form-text">Minimum 5 characters required.</div>
                        @error('note')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-5">Update Note</button>
                    <a href="{{ route('lead-notes.index') }}" class="btn btn-secondary px-5">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection