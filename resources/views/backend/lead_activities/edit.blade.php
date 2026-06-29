@extends('backend.layout.main')
@section('title', 'Edit Lead Activity')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Edit Lead Activity</div>
        <div class="ms-auto">
            <a href="{{ route('lead-activities.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('lead-activities.update', $activity->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="lead_id" class="form-label">Lead <span style="color:red;">*</span></label>
                            <select class="form-select" id="lead_id" name="lead_id" required>
                                <option value="">Select Lead</option>
                                @foreach($leads as $lead)
                                    <option value="{{ $lead->id }}" {{ old('lead_id', $activity->lead_id) == $lead->id ? 'selected' : '' }}>
                                        {{ $lead->lead_name }} - {{ $lead->company_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lead_id')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="activity_type" class="form-label">Activity Type <span style="color:red;">*</span></label>
                            <select class="form-select" id="activity_type" name="activity_type" required>
                                <option value="">Select Type</option>
                                @foreach($activityTypes as $type)
                                    <option value="{{ $type }}" {{ old('activity_type', $activity->activity_type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('activity_type')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="activity_date" class="form-label">Activity Date <span style="color:red;">*</span></label>
                            <input type="date" class="form-control" id="activity_date" name="activity_date" 
                                   value="{{ old('activity_date', $activity->activity_date->format('Y-m-d')) }}" required>
                            @error('activity_date')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="next_followup_date" class="form-label">Next Follow-up Date</label>
                            <input type="date" class="form-control" id="next_followup_date" name="next_followup_date" 
                                   value="{{ old('next_followup_date', $activity->next_followup_date ? $activity->next_followup_date->format('Y-m-d') : '') }}">
                            @error('next_followup_date')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="remarks" class="form-label">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="4" placeholder="Enter activity details...">{{ old('remarks', $activity->remarks) }}</textarea>
                        @error('remarks')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-5">Update</button>
                    <a href="{{ route('lead-activities.index') }}" class="btn btn-secondary px-5">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Set minimum date for next follow-up based on activity date
    document.getElementById('activity_date').addEventListener('change', function() {
        const nextFollowupDate = document.getElementById('next_followup_date');
        nextFollowupDate.min = this.value;
        
        // If current next follow-up date is before activity date, clear it
        if (nextFollowupDate.value && nextFollowupDate.value < this.value) {
            nextFollowupDate.value = '';
        }
    });
</script>
@endsection