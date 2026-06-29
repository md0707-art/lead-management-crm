@extends('backend.layout.main')
@section('title', 'Upcoming Follow-ups')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">{{ __('Upcoming Follow-ups') }}</div>
        <div class="ms-auto">
            <a href="{{ route('lead-activities.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back to Activities
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show">
                <div class="text-white">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            
            @if($followups->count() > 0)
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Lead</th>
                            <th>Activity Type</th>
                            <th>Activity Date</th>
                            <th>Follow-up Date</th>
                            <th>Days Remaining</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($followups as $activity)
                        @php
                            $daysRemaining = \Carbon\Carbon::now()->diffInDays($activity->next_followup_date, false);
                        @endphp
                        <tr>
                            <td>
                                @if($activity->lead)
                                    <a href="{{ route('leads.show', $activity->lead_id) }}">
                                        {{ $activity->lead->lead_name }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $activity->activity_type }}</span>
                            </td>
                            <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-warning">{{ $activity->next_followup_date->format('M d, Y') }}</span>
                            </td>
                            <td>
                                @if($daysRemaining < 0)
                                    <span class="badge bg-danger">Overdue by {{ abs($daysRemaining) }} days</span>
                                @elseif($daysRemaining == 0)
                                    <span class="badge bg-warning">Today</span>
                                @else
                                    <span class="badge bg-success">{{ $daysRemaining }} days</span>
                                @endif
                            </td>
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
                <i class='bx bx-calendar-x bx-lg text-muted mb-3'></i>
                <h5 class="text-muted">No Upcoming Follow-ups</h5>
                <p class="text-muted">There are no scheduled follow-ups at the moment.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection