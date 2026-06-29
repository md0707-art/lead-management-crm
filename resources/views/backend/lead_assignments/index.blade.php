@extends('backend.layout.main')
@section('title', 'Lead Assignments')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">{{ __('Lead Assignments') }}</div>
        <div class="ms-auto">
            <a href="{{ route('lead-assignments.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="bx bxs-plus-square"></i> Assign Lead
            </a>
        </div>
    </div>
    
    <!--start search here-->
    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('lead-assignments.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="lead_name" class="form-label">Lead Name</label>
                    <input type="text" class="form-control" id="lead_name" name="lead_name" 
                           placeholder="Lead Name" value="{{ request('lead_name') }}">
                </div>
                
                <div class="col-md-3">
                    <label for="assigned_to" class="form-label">Assigned To</label>
                    <input type="text" class="form-control" id="assigned_to" name="assigned_to" 
                           placeholder="Assigned To" value="{{ request('assigned_to') }}">
                </div>
                
                <div class="col-md-3">
                    <label for="assigned_by" class="form-label">Assigned By</label>
                    <input type="text" class="form-control" id="assigned_by" name="assigned_by" 
                           placeholder="Assigned By" value="{{ request('assigned_by') }}">
                </div>

                <div class="col-md-3">
                    <label for="assigned_date" class="form-label">Assignment Date</label>
                    <input type="date" class="form-control" id="assigned_date" name="assigned_date" 
                           value="{{ request('assigned_date') }}">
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
                    <a href="{{ route('lead-assignments.index') }}" class="btn btn-secondary px-4">
                        <i class='bx bx-reset'></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    <!--end search here-->

    @if(request()->hasAny(['lead_name', 'assigned_to', 'assigned_by', 'assigned_date', 'perPage']))
    <div class="alert alert-info alert-dismissible fade show mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <strong>Active Filters:</strong>
                @if(request('lead_name'))
                    <span class="badge bg-primary me-2">Lead: {{ request('lead_name') }}</span>
                @endif
                @if(request('assigned_to'))
                    <span class="badge bg-primary me-2">Assigned To: {{ request('assigned_to') }}</span>
                @endif
                @if(request('assigned_by'))
                    <span class="badge bg-primary me-2">Assigned By: {{ request('assigned_by') }}</span>
                @endif
                @if(request('assigned_date'))
                    <span class="badge bg-primary me-2">Date: {{ request('assigned_date') }}</span>
                @endif
                @if(request('perPage') != 10)
                    <span class="badge bg-secondary me-2">Per Page: {{ request('perPage') }}</span>
                @endif
            </div>
            <a href="{{ route('lead-assignments.index') }}" class="btn btn-sm btn-outline-danger">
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

            @if(session('error'))
            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
                <div class="text-white">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Lead</th>
                            <th>Assigned To</th>
                            <th>Assigned By</th>
                            <th>Assignment Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assignments as $assignment)
                        <tr>
                            <td>
                                @if($assignment->lead)
                                    <a href="{{ route('leads.show', $assignment->lead_id) }}">
                                        {{ $assignment->lead->lead_name }}
                                    </a>
                                    <br>
                                    <small class="text-muted">{{ $assignment->lead->company_name }}</small>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($assignment->user)
                                    {{ $assignment->user->name }}
                                    <br>
                                    <small class="text-muted">{{ $assignment->user->email }}</small>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($assignment->assignedBy)
                                    {{ $assignment->assignedBy->name }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $assignment->assigned_date->format('M d, Y') }}</td>
                            <td>
                                @if($assignment->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('lead-assignments.show', $assignment->id) }}" class="btn btn-sm btn-info me-1" title="View">
                                        <i class='bx bx-show'></i>
                                    </a>
                                    <a href="{{ route('lead-assignments.edit', $assignment->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
                                        <i class='bx bxs-edit'></i>
                                    </a>
                                    <form action="{{ route('lead-assignments.destroy', $assignment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                            <i class='bx bxs-trash'></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No Lead Assignments Found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <div class="mt-3">
                    {{ $assignments->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('perPage')?.addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endsection