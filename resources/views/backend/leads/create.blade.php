@extends('backend.layout.main')
@section('title', 'Add Lead')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Add Lead</div>
        <div class="ms-auto">
            <a href="{{ route('leads.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i>Back
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('leads.store') }}" method="POST" id="leadForm">
                @csrf
                <div class="form-body mt-4">
                    <!-- Contact Check Result -->
                    <div id="contactCheckResult"></div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="lead_name" class="form-label">Lead Name <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="lead_name" name="lead_name" value="{{ old('lead_name') }}" required>
                            @error('lead_name')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name') }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
                            @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="lead_source_id" class="form-label">Lead Source</label>
                            <select class="form-select" id="lead_source_id" name="lead_source_id">
                                <option value="">Select Source</option>
                                @foreach($sources as $source)
                                    <option value="{{ $source->id }}" {{ old('lead_source_id') == $source->id ? 'selected' : '' }}>
                                        {{ $source->source_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="lead_status_id" class="form-label">Lead Status</label>
                            <select class="form-select" id="lead_status_id" name="lead_status_id">
                                <option value="">Select Status</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status->id }}" {{ old('lead_status_id') == $status->id ? 'selected' : '' }}>
                                        {{ $status->status_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="assigned_to" class="form-label">Assign To</label>
                            <select class="form-select" id="assigned_to" name="assigned_to">
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="expected_value" class="form-label">Expected Value</label>
                            <input type="number" step="0.01" class="form-control" id="expected_value" name="expected_value" value="{{ old('expected_value') }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="{{ old('city') }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="country" class="form-label">Country</label>
                            <input type="text" class="form-control" id="country" name="country" value="{{ old('country') }}">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2">{{ old('address') }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-5">Submit</button>
                    <a href="{{ route('leads.index') }}" class="btn btn-secondary px-5">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const leadNameInput = document.getElementById('lead_name');
    const companyInput = document.getElementById('company_name');
    const resultDiv = document.getElementById('contactCheckResult');
    
    // Debounce function to prevent too many API calls
    let debounceTimer;
    function debounce(func, delay) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(func, delay);
    }
    
    function checkExistingContact() {
        const email = emailInput.value.trim();
        const phone = phoneInput.value.trim();
        
        if (!email && !phone) {
            resultDiv.innerHTML = '';
            return;
        }
        
        // Show loading
        resultDiv.innerHTML = '<div class="alert alert-info">Checking contact...</div>';
        
        fetch(`{{ route('leads.check-contact') }}?email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    resultDiv.innerHTML = `
                        <div class="alert alert-info">
                            <i class='bx bx-info-circle'></i> 
                            <strong>Existing contact found!</strong>
                            <br>
                            Name: ${data.name}
                            ${data.company ? `<br>Company: ${data.company}` : ''}
                            <br>
                            <small class="text-muted">This contact will be updated with new information.</small>
                        </div>
                    `;
                    
                    // Auto-fill if fields are empty
                    if (!leadNameInput.value.trim() && data.name) {
                        leadNameInput.value = data.name;
                    }
                    
                    if (!companyInput.value.trim() && data.company) {
                        companyInput.value = data.company;
                    }
                } else {
                    resultDiv.innerHTML = `
                        <div class="alert alert-success">
                            <i class='bx bx-check-circle'></i> 
                            New contact will be created.
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.innerHTML = '<div class="alert alert-danger">Error checking contact</div>';
            });
    }
    
    // Add event listeners with debounce
    emailInput.addEventListener('input', () => debounce(checkExistingContact, 500));
    phoneInput.addEventListener('input', () => debounce(checkExistingContact, 500));
});
</script>
@endsection