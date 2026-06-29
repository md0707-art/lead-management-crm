@extends('backend.layout.main')
@section('title', 'Lead Activity Details')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Lead Activity Details</div>
        <div class="ms-auto">
            <a href="{{ route('lead-activities.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Activity Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Lead:</th>
                            <td>
                                @if($activity->lead)
                                    <a href="{{ route('leads.show', $activity->lead_id) }}">
                                        {{ $activity->lead->lead_name }} - {{ $activity->lead->company_name }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Activity Type:</th>
                            <td>
                                <span class="badge bg-primary">{{ $activity->activity_type }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Activity Date:</th>
                            <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $activity->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h5 class="mb-3">Follow-up Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Next Follow-up:</th>
                            <td>
                                @if($activity->next_followup_date)
                                    <span class="badge bg-warning">{{ $activity->next_followup_date->format('M d, Y') }}</span>
                                @else
                                    <span class="text-muted">No follow-up scheduled</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $activity->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            @if($activity->remarks)
            <div class="row mt-3">
                <div class="col-12">
                    <h6>Remarks:</h6>
                    <div class="border p-3 rounded bg-light">
                        {{ $activity->remarks }}
                    </div>
                </div>
            </div>
            @endif
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('lead-activities.edit', $activity->id) }}" class="btn btn-warning me-2">
                            <i class='bx bxs-edit'></i> Edit Activity
                        </a>
                        <form action="{{ route('lead-activities.destroy', $activity->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2" onclick="return confirm('Are you sure?')">
                                <i class='bx bxs-trash'></i> Delete
                            </button>
                        </form>
                        <a href="{{ route('lead-activities.index') }}" class="btn btn-secondary">
                            <i class='bx bx-arrow-back'></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection