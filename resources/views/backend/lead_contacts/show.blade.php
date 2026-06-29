@extends('backend.layout.main')
@section('title', 'Lead Contact Details')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Lead Contact Details</div>
        <div class="ms-auto">
            <a href="{{ route('lead-contacts.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Contact Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Lead:</th>
                            <td>
                                @if($contact->lead)
                                    <a href="{{ route('leads.show', $contact->lead_id) }}">
                                        {{ $contact->lead->lead_name }} - {{ $contact->lead->company_name }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Contact Name:</th>
                            <td>{{ $contact->contact_name }}</td>
                        </tr>
                        <tr>
                            <th>Designation:</th>
                            <td>{{ $contact->designation ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                @if($contact->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h5 class="mb-3">Contact Details</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Email:</th>
                            <td>
                                @if($contact->email)
                                    <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>
                                @if($contact->phone)
                                    <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $contact->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $contact->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            @if($contact->remarks)
            <div class="row mt-3">
                <div class="col-12">
                    <h6>Remarks:</h6>
                    <div class="border p-3 rounded bg-light">
                        {{ $contact->remarks }}
                    </div>
                </div>
            </div>
            @endif
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('lead-contacts.edit', $contact->id) }}" class="btn btn-warning me-2">
                            <i class='bx bxs-edit'></i> Edit Contact
                        </a>
                        <form action="{{ route('lead-contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2" onclick="return confirm('Are you sure?')">
                                <i class='bx bxs-trash'></i> Delete
                            </button>
                        </form>
                        <a href="{{ route('lead-contacts.index') }}" class="btn btn-secondary">
                            <i class='bx bx-arrow-back'></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection