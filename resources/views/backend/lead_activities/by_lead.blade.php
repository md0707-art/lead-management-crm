@extends('backend.layout.main')
@section('title', 'Lead Activities - ' . $lead->lead_name)
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Activities for {{ $lead->lead_name }}</div>
        <div class="ms-auto">
            <a href="{{ route('lead-activities.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="bx bxs-plus-square"></i> Add Activity
            </a>
            <a href="{{ route('lead-activities.index') }}" class="btn btn-secondary btn-sm mt-2 mt-lg-0 ms-2">
                <i class="lni lni-angle-double-left"></i> All Activities
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6>Lead Information</h6>
                    <p class="mb-1"><strong>Name:</strong> {{ $lead->lead_name }}</p>
                    <p class="mb-1"><strong>Company:</strong> {{ $lead->company_name ?? 'N/A' }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $lead->email ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <h6>Activity Summary</h6>
                    <p class="mb-1"><strong>Total Activities:</strong> {{ $activities->count() }}</p>
                    <p class="mb-1"><strong>Last Activity:</strong> 
                        {{ $activities->first() ? $activities->first()->activity_date->format('M d, Y') : 'No activities' }}
                    </p>
                </div>
            </div>

            @if($activities->count() > 0)
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Activity Type</th>
                            <th>Activity Date</th>
                            <th>Next Follow-up</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $activity)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $activity->activity_type }}</span>
                            </td>
                            <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                            <td>
                                @if($activity->next_followup_date)
                                    <span class="badge bg-warning">{{ $activity->next_followup_date->format('M d, Y') }}</span>
                                @else
                                    <span class="text-muted">No follow-up</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($activity->remarks, 50) ?: 'N/A' }}</td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('lead-activities.show', $activity->id) }}" class="btn btn-sm btn-info me-1" title="View">
                                        <i class='bx bx-show'></i>
                                    </a>
                                    <a href="{{ route('lead-activities.edit', $activity->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
                                        <i class='bx bxs-edit'></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class='bx bx-calendar bx-lg text-muted mb-3'></i>
                <h5 class="text-muted">No Activities Found</h5>
                <p class="text-muted">No activities have been recorded for this lead yet.</p>
                <a href="{{ route('lead-activities.create') }}" class="btn btn-primary">
                    <i class="bx bxs-plus-square"></i> Add First Activity
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection