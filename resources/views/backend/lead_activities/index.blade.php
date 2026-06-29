@extends('backend.layout.main')
@section('title', 'Lead Activities')
@section('content')
    <div class="page-content">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">{{ __('Lead Activities') }}</div>
        </div>

        <!--start search here-->
        <div class="card">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('lead-activities.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="lead_name" class="form-label">Lead Name</label>
                        <input type="text" class="form-control" id="lead_name" name="lead_name" 
                               placeholder="Lead Name" value="{{ request('lead_name') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="activity_type" class="form-label">Activity Type</label>
                        <select class="form-select" id="activity_type" name="activity_type">
                            <option value="">All Types</option>
                            <option value="Call" {{ request('activity_type') == 'Call' ? 'selected' : '' }}>Call</option>
                            <option value="Email" {{ request('activity_type') == 'Email' ? 'selected' : '' }}>Email</option>
                            <option value="Meeting" {{ request('activity_type') == 'Meeting' ? 'selected' : '' }}>Meeting</option>
                            <option value="Demo" {{ request('activity_type') == 'Demo' ? 'selected' : '' }}>Demo</option>
                            <option value="Follow-up" {{ request('activity_type') == 'Follow-up' ? 'selected' : '' }}>Follow-up</option>
                            <option value="Proposal" {{ request('activity_type') == 'Proposal' ? 'selected' : '' }}>Proposal</option>
                            <option value="Negotiation" {{ request('activity_type') == 'Negotiation' ? 'selected' : '' }}>Negotiation</option>
                            <option value="Other" {{ request('activity_type') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="activity_date" class="form-label">Activity Date</label>
                        <input type="date" class="form-control" id="activity_date" name="activity_date" 
                               value="{{ request('activity_date') }}">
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
                        <a href="{{ route('lead-activities.index') }}" class="btn btn-secondary px-4">
                            <i class='bx bx-reset'></i> Reset
                        </a>
                        <a href="{{ route('lead-activities.create') }}" class="btn btn-success px-4">
                            <i class="bx bxs-plus-square"></i> Add Activity
                        </a>
                        <a href="{{ route('lead-activities.upcoming-followups') }}" class="btn btn-info px-4">
                            <i class="bx bx-calendar"></i> Upcoming Follow-ups
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <!--end search here-->

        {{-- Show active search filters --}}
        @if(request()->hasAny(['lead_name', 'activity_type', 'activity_date', 'perPage']))
        <div class="alert alert-info alert-dismissible fade show mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>Active Filters:</strong>
                    @if(request('lead_name'))
                        <span class="badge bg-primary me-2">Lead Name: {{ request('lead_name') }}</span>
                    @endif
                    @if(request('activity_type'))
                        <span class="badge bg-primary me-2">Type: {{ request('activity_type') }}</span>
                    @endif
                    @if(request('activity_date'))
                        <span class="badge bg-primary me-2">Date: {{ request('activity_date') }}</span>
                    @endif
                    @if(request('perPage') != 10)
                        <span class="badge bg-secondary me-2">Per Page: {{ request('perPage') }}</span>
                    @endif
                </div>
                <a href="{{ route('lead-activities.index') }}" class="btn btn-sm btn-outline-danger">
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
                                <th>Activity Type</th>
                                <th>Activity Date</th>
                                <th>Next Follow-up</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activities as $activity)
                                <tr>
                                    <td>
                                        @if($activity->lead)
                                            <a href="{{ route('leads.show', $activity->lead_id) }}">
                                                {{ $activity->lead->lead_name }}
                                            </a>
                                            <br>
                                            <small class="text-muted">{{ $activity->lead->company_name }}</small>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $activity->activity_type }}</span>
                                    </td>
                                    <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                                    <td>
                                        @if($activity->next_followup_date)
                                            <span class="badge bg-warning">
                                                {{ $activity->next_followup_date->format('M d, Y') }}
                                            </span>
                                        @else
                                            <span class="text-muted">No follow-up</span>
                                        @endif
                                    </td>
                                    <td>{{ $activity->remarks ? Str::limit($activity->remarks, 50) : 'N/A' }}</td>
                                    <td>
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('lead-activities.show', $activity->id) }}"
                                                class="btn btn-sm btn-info me-1" title="View">
                                                <i class='bx bx-show'></i>
                                            </a>
                                            <a href="{{ route('lead-activities.edit', $activity->id) }}"
                                                class="btn btn-sm btn-warning me-1" title="Edit">
                                                <i class='bx bxs-edit'></i>
                                            </a>
                                            <form action="{{ route('lead-activities.destroy', $activity->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class='bx bxs-trash'></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">No Lead Activities Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $activities->appends(request()->query())->links() }}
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