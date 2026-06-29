@extends('backend.layout.main')
@section('title', 'Edit Lead Contact')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Edit Lead Contact</div>
        <div class="ms-auto">
            <a href="{{ route('lead-contacts.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('lead-contacts.update', $contact->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="lead_id" class="form-label">Lead <span style="color:red;">*</span></label>
                            <select class="form-select" id="lead_id" name="lead_id" required>
                                <option value="">Select Lead</option>
                                @foreach($leads as $lead)
                                    <option value="{{ $lead->id }}" {{ old('lead_id', $contact->lead_id) == $lead->id ? 'selected' : '' }}>
                                        {{ $lead->lead_name }} - {{ $lead->company_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lead_id')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="contact_name" class="form-label">Contact Name <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="contact_name" name="contact_name" value="{{ old('contact_name', $contact->contact_name) }}" required>
                            @error('contact_name')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="designation" class="form-label">Designation</label>
                            <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation', $contact->designation) }}" placeholder="e.g., CEO, Manager, etc.">
                            @error('designation')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $contact->email) }}">
                            @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $contact->phone) }}">
                            @error('phone')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="remarks" class="form-label">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter any additional notes...">{{ old('remarks', $contact->remarks) }}</textarea>
                        @error('remarks')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-5">Update</button>
                    <a href="{{ route('lead-contacts.index') }}" class="btn btn-secondary px-5">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection