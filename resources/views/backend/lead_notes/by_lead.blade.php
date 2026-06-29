@extends('backend.layout.main')
@section('title', 'Lead Notes - ' . $lead->lead_name)
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Notes for {{ $lead->lead_name }}</div>
        <div class="ms-auto">
            <a href="{{ route('lead-notes.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="bx bxs-plus-square"></i> Add Note
            </a>
            <a href="{{ route('lead-notes.index') }}" class="btn btn-secondary btn-sm mt-2 mt-lg-0 ms-2">
                <i class="lni lni-angle-double-left"></i> All Notes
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
                    <h6>Notes Summary</h6>
                    <p class="mb-1"><strong>Total Notes:</strong> {{ $notes->count() }}</p>
                    <p class="mb-1"><strong>Latest Note:</strong> 
                        {{ $notes->first() ? $notes->first()->created_at->format('M d, Y') : 'No notes' }}
                    </p>
                </div>
            </div>

            @if($notes->count() > 0)
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Added By</th>
                            <th>Note Preview</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notes as $note)
                        <tr>
                            <td>
                                @if($note->user)
                                    {{ $note->user->name }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ Str::limit($note->note, 80) }}</td>
                            <td>{{ $note->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('lead-notes.show', $note->id) }}" class="btn btn-sm btn-info me-1" title="View">
                                        <i class='bx bx-show'></i>
                                    </a>
                                    <a href="{{ route('lead-notes.edit', $note->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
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
                <i class='bx bx-note bx-lg text-muted mb-3'></i>
                <h5 class="text-muted">No Notes Found</h5>
                <p class="text-muted">No notes have been added for this lead yet.</p>
                <a href="{{ route('lead-notes.create') }}" class="btn btn-primary">
                    <i class="bx bxs-plus-square"></i> Add First Note
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection