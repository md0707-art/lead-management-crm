@extends('backend.layout.main')
@section('title', 'Leads')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">{{ __('Leads List') }}</div>
        <div class="ms-auto">
            <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="bx bxs-plus-square"></i> Add Lead
            </a>
        </div>
    </div>
    
    <!--start search here-->
    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('leads.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="lead_name" class="form-label">Lead Name</label>
                    <input type="text" class="form-control" id="lead_name" name="lead_name" 
                           placeholder="Lead Name" value="{{ request('lead_name') }}">
                </div>
                
                <div class="col-md-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" 
                           placeholder="Phone" value="{{ request('phone') }}">
                </div>
                
                <div class="col-md-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="Email" value="{{ request('email') }}">
                </div>
                
                <div class="col-md-3">
                    <label for="assigned_to" class="form-label">Assign To</label>
                    <input type="text" class="form-control" id="assigned_to" name="assigned_to" 
                           placeholder="Assign To" value="{{ request('assigned_to') }}">
                </div>
                
                <div class="col-md-3">
                    <label for="perPage" class="form-label">Items Per Page</label>
                    <select class="form-select" id="perPage" name="perPage">
                        <option value="10" {{ request('perPage', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                
                <div class="col-md-12 text-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class='bx bx-search'></i> Search
                    </button>
                    <a href="{{ route('leads.index') }}" class="btn btn-secondary px-4">
                        <i class='bx bx-reset'></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    <!--end search here-->

    {{-- Show active search filters --}}
    @if(request()->hasAny(['lead_name', 'phone', 'email', 'assigned_to', 'perPage']))
    <div class="alert alert-info alert-dismissible fade show mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <strong>Active Filters:</strong>
                @if(request('lead_name'))
                    <span class="badge bg-primary me-2">Lead Name: {{ request('lead_name') }}</span>
                @endif
                @if(request('phone'))
                    <span class="badge bg-primary me-2">Phone: {{ request('phone') }}</span>
                @endif
                @if(request('email'))
                    <span class="badge bg-primary me-2">Email: {{ request('email') }}</span>
                @endif
                @if(request('assigned_to'))
                    <span class="badge bg-primary me-2">Assigned To: {{ request('assigned_to') }}</span>
                @endif
                @if(request('perPage') != 10)
                    <span class="badge bg-secondary me-2">Per Page: {{ request('perPage') }}</span>
                @endif
            </div>
            <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-danger">
                <i class='bx bx-x'></i> Clear All
            </a>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show">
                <div class="text-white">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Lead Name</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Assigned To</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leads as $lead)
                        <tr>
                            <td>{{ $lead->lead_name }}</td>
                            <td>{{ $lead->party->company_name ?? 'N/A' }}</td>
                            <td>{{ $lead->party->email ?? 'N/A' }}</td>
                            <td>{{ $lead->party->phone ?? 'N/A' }}</td>
                            <td>
                                @if($lead->status)
                                    <span class="badge" style="background-color: {{ $lead->status->color ?? '#007bff' }}; color: white;">
                                        {{ $lead->status->status_name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($lead->assignedUser)
                                    {{ $lead->assignedUser->name }}
                                @else
                                    <span class="text-muted">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-info me-1" title="View">
                                        <i class='bx bx-show'></i>
                                    </a>
                                    <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
                                        <i class='bx bxs-edit'></i>
                                    </a>
                                    @if($lead->party)
                                    <a href="{{ route('parties.edit', $lead->party->id) }}" class="btn btn-sm btn-secondary me-1" title="View Party">
                                        <i class='bx bx-user'></i>
                                    </a>
                                    @endif
                                    <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this lead?')">
                                            <i class='bx bxs-trash'></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                @if(request()->hasAny(['lead_name', 'phone', 'email', 'assigned_to']))
                                    No leads found matching your search criteria.
                                @else
                                    No Leads Found
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <div class="mt-3">
                    {{ $leads->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit on Enter key in search fields
    const searchInputs = document.querySelectorAll('input[name="lead_name"], input[name="phone"], input[name="email"], input[name="assigned_to"]');
    searchInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.form.submit();
            }
        });
    });
    
    // Auto-submit when perPage changes
    const perPageSelect = document.getElementById('perPage');
    if (perPageSelect) {
        perPageSelect.addEventListener('change', function() {
            this.form.submit();
        });
    }
});
</script>
@endsection