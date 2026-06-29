@extends('backend.layout.main')
@section('title', 'Lead Details')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Lead Details</div>
        <div class="ms-auto">
            <a href="{{ route('leads.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back to List
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Lead Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Lead Name:</th>
                            <td>{{ $lead->lead_name }}</td>
                        </tr>
                        <tr>
                            <th>Contact Person:</th>
                            <td>
                                @if($lead->party)
                                    {{ $lead->party->first_name }} 
                                    {{ $lead->party->middle_name ? $lead->party->middle_name . ' ' : '' }}
                                    {{ $lead->party->last_name }}
                                @else
                                    {{ $lead->lead_name }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Company Name:</th>
                            <td>{{ $lead->party->company_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>
                                @if($lead->party && $lead->party->email)
                                    <a href="mailto:{{ $lead->party->email }}">{{ $lead->party->email }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>
                                @if($lead->party && $lead->party->phone)
                                    <a href="tel:{{ $lead->party->phone }}">{{ $lead->party->phone }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        @if($lead->party && $lead->party->code)
                        <tr>
                            <th>Party Code:</th>
                            <td>
                                <span class="badge bg-info">{{ $lead->party->code }}</span>
                                <a href="{{ route('parties.edit', $lead->party->id) }}" class="btn btn-sm btn-outline-info ms-2">
                                    <i class='bx bx-user'></i> View Party
                                </a>
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h5 class="mb-3">Lead Details</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Lead Source:</th>
                            <td>{{ $lead->source->source_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Lead Status:</th>
                            <td>
                                @if($lead->status)
                                    <span class="badge" style="background-color: {{ $lead->status->color ?? '#007bff' }}; color: white;">
                                        {{ $lead->status->status_name }}
                                    </span>
                                @else
                                    N/A
                                @endif
                        </td>
                        </tr>
                        <tr>
                            <th>Assigned To:</th>
                            <td>{{ $lead->assignedUser->name ?? 'Unassigned' }}</td>
                        </tr>
                        <tr>
                            <th>Created By:</th>
                            <td>{{ $lead->creator->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Expected Value:</th>
                            <td>
                                @if($lead->expected_value)
                                    ${{ number_format($lead->expected_value, 2) }}
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Location:</th>
                            <td>
                                @if($lead->city || $lead->country)
                                    {{ $lead->city }}{{ $lead->city && $lead->country ? ', ' : '' }}{{ $lead->country }}
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created Date:</th>
                            <td>{{ $lead->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            @if($lead->address)
            <div class="row mt-3">
                <div class="col-12">
                    <h6>Address:</h6>
                    <p class="border p-3 rounded bg-light">{{ $lead->address }}</p>
                </div>
            </div>
            @endif
            
            @if($lead->description)
            <div class="row mt-3">
                <div class="col-12">
                    <h6>Description:</h6>
                    <p class="border p-3 rounded bg-light">{{ $lead->description }}</p>
                </div>
            </div>
            @endif
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-warning me-2">
                            <i class='bx bxs-edit'></i> Edit Lead
                        </a>
                        @if($lead->party)
                        <a href="{{ route('parties.edit', $lead->party->id) }}" class="btn btn-info me-2">
                            <i class='bx bx-user'></i> Edit Party
                        </a>
                        @endif
                        <a href="{{ route('leads.index') }}" class="btn btn-secondary">
                            <i class='bx bx-arrow-back'></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes and Activities Section -->
    <div class="row mt-4">
        <!-- Lead Notes - Left Side -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Lead Notes</h5>
                </div>
                <div class="card-body">
                    <!-- Add Note Form -->
                    <div class="mb-4">
                        <form action="{{ route('lead-notes.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                            <input type="hidden" name="user_id" value="{{ $lead->assignedUser->id ?? auth()->id() }}">
                            <div class="mb-3">
                                <label for="note" class="form-label">Add Note</label>
                                <textarea class="form-control" id="note" name="note" rows="3" placeholder="Enter your note..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class='bx bx-plus'></i> Add Note
                            </button>
                        </form>
                    </div>

                    <hr>

                    <!-- Notes List -->
                    <div class="notes-section">
                        @php
                            $notesCount = $lead->notes ? $lead->notes->count() : 0;
                        @endphp
                        
                        <h6 class="mb-3">Notes ({{ $notesCount }})</h6>

                        @if ($lead->notes && $lead->notes->count() > 0)
                            @foreach ($lead->notes->sortByDesc('created_at')->take(5) as $note)
                                <div class="note-item mb-3 p-3 border rounded bg-light">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <strong class="me-2">
                                                    {{ $note->user->name ?? 'Unknown User' }}
                                                </strong>
                                                <small class="text-muted">{{ $note->created_at->format('d M Y, h:i A') }}</small>
                                            </div>
                                            <div class="note-content">
                                                {!! nl2br(e($note->note)) !!}
                                            </div>
                                        </div>
                                        <div class="dropdown ms-2">
                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown">
                                                <i class='bx bx-dots-vertical-rounded'></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('lead-notes.show', $note->id) }}">
                                                        <i class='bx bx-show'></i> View Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('lead-notes.edit', $note->id) }}">
                                                        <i class='bx bx-edit'></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('lead-notes.destroy', $note->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm('Are you sure you want to delete this note?')">
                                                            <i class='bx bx-trash'></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class='bx bx-note display-4 text-muted'></i>
                                <p class="text-muted mt-2">No notes yet. Be the first to add a note!</p>
                            </div>
                        @endif

                        @if ($lead->notes && $lead->notes->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('lead-notes.by-lead', $lead->id) }}" class="btn btn-primary btn-sm">
                                    <i class='bx bx-list-ul'></i> View All Notes ({{ $lead->notes->count() }})
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Lead Activities - Right Side -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Lead Activities</h5>
                </div>
                <div class="card-body">
                    <!-- Add Activity Form -->
                    <div class="mb-4">
                        <form action="{{ route('lead-activities.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="activity_type" class="form-label">Activity Type <span class="text-danger">*</span></label>
                                    <select class="form-select" id="activity_type" name="activity_type" required>
                                        <option value="">Select Type</option>
                                        <option value="Call">Call</option>
                                        <option value="Email">Email</option>
                                        <option value="Meeting">Meeting</option>
                                        <option value="Demo">Demo</option>
                                        <option value="Follow-up">Follow-up</option>
                                        <option value="Proposal">Proposal</option>
                                        <option value="Negotiation">Negotiation</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="activity_date" class="form-label">Activity Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="activity_date" name="activity_date" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="next_followup_date" class="form-label">Next Follow-up Date</label>
                                    <input type="date" class="form-control" id="next_followup_date" name="next_followup_date">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter activity details..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class='bx bx-plus'></i> Add Activity
                            </button>
                        </form>
                    </div>

                    <hr>

                    <!-- Activities List -->
                    <div class="activities-section">
                        @php
                            $activitiesCount = $lead->activities ? $lead->activities->count() : 0;
                        @endphp
                        
                        <h6 class="mb-3">Recent Activities ({{ $activitiesCount }})</h6>

                        @if ($lead->activities && $lead->activities->count() > 0)
                            @foreach ($lead->activities->sortByDesc('activity_date')->take(5) as $activity)
                                <div class="activity-item mb-3 p-3 border rounded bg-light">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="badge bg-primary me-2">{{ $activity->activity_type }}</span>
                                                <small class="text-muted">{{ $activity->activity_date->format('d M Y') }}</small>
                                            </div>
                                            @if($activity->remarks)
                                                <div class="activity-content">
                                                    {!! nl2br(e($activity->remarks)) !!}
                                                </div>
                                            @endif
                                            @if($activity->next_followup_date)
                                                <div class="mt-2">
                                                    <small class="text-warning">
                                                        <i class='bx bx-calendar'></i> Next follow-up: {{ $activity->next_followup_date->format('d M Y') }}
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="dropdown ms-2">
                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown">
                                                <i class='bx bx-dots-vertical-rounded'></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('lead-activities.show', $activity->id) }}">
                                                        <i class='bx bx-show'></i> View Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('lead-activities.edit', $activity->id) }}">
                                                        <i class='bx bx-edit'></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('lead-activities.destroy', $activity->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm('Are you sure you want to delete this activity?')">
                                                            <i class='bx bx-trash'></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class='bx bx-calendar display-4 text-muted'></i>
                                <p class="text-muted mt-2">No activities yet. Add the first activity!</p>
                            </div>
                        @endif

                        @if ($lead->activities && $lead->activities->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('lead-activities.by-lead', $lead->id) }}" class="btn btn-primary btn-sm">
                                    <i class='bx bx-list-ul'></i> View All Activities ({{ $lead->activities->count() }})
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add JavaScript for date validation -->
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