@extends('backend.layout.main')
@section('title', 'Lead Contacts - ' . $lead->lead_name)
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Contacts for {{ $lead->lead_name }}</div>
        <div class="ms-auto">
            <a href="{{ route('lead-contacts.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="bx bxs-plus-square"></i> Add Contact
            </a>
            <a href="{{ route('lead-contacts.index') }}" class="btn btn-secondary btn-sm mt-2 mt-lg-0 ms-2">
                <i class="lni lni-angle-double-left"></i> All Contacts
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
                    <h6>Contact Summary</h6>
                    <p class="mb-1"><strong>Total Contacts:</strong> {{ $contacts->count() }}</p>
                    <p class="mb-1"><strong>Primary Contact:</strong> 
                        {{ $contacts->first() ? $contacts->first()->contact_name : 'No contacts' }}
                    </p>
                </div>
            </div>

            @if($contacts->count() > 0)
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Contact Name</th>
                            <th>Designation</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                        <tr>
                            <td>{{ $contact->contact_name }}</td>
                            <td>{{ $contact->designation ?? 'N/A' }}</td>
                            <td>
                                @if($contact->email)
                                    <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($contact->phone)
                                    <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('lead-contacts.show', $contact->id) }}" class="btn btn-sm btn-info me-1" title="View">
                                        <i class='bx bx-show'></i>
                                    </a>
                                    <a href="{{ route('lead-contacts.edit', $contact->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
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
                <i class='bx bx-user bx-lg text-muted mb-3'></i>
                <h5 class="text-muted">No Contacts Found</h5>
                <p class="text-muted">No contacts have been added for this lead yet.</p>
                <a href="{{ route('lead-contacts.create') }}" class="btn btn-primary">
                    <i class="bx bxs-plus-square"></i> Add First Contact
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection