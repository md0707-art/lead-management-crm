@extends('backend.layout.main')
@section('title', 'Lead Note Details')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Lead Note Details</div>
        <div class="ms-auto">
            <a href="{{ route('lead-notes.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Note Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Lead:</th>
                            <td>
                                @if($note->lead)
                                    <a href="{{ route('leads.show', $note->lead_id) }}">
                                        {{ $note->lead->lead_name }} - {{ $note->lead->company_name }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Added By:</th>
                            <td>
                                @if($note->user)
                                    {{ $note->user->name }}
                                    <br>
                                    <small class="text-muted">{{ $note->user->email ?? '' }}</small>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                @if($note->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h5 class="mb-3">Timeline</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Created At:</th>
                            <td>{{ $note->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $note->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-12">
                    <h6>Note Content:</h6>
                    <div class="border p-3 rounded bg-light">
                        {!! nl2br(e($note->note)) !!}
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('lead-notes.edit', $note->id) }}" class="btn btn-warning me-2">
                            <i class='bx bxs-edit'></i> Edit Note
                        </a>
                        <form action="{{ route('lead-notes.destroy', $note->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2" onclick="return confirm('Are you sure?')">
                                <i class='bx bxs-trash'></i> Delete
                            </button>
                        </form>
                        <a href="{{ route('lead-notes.index') }}" class="btn btn-secondary">
                            <i class='bx bx-arrow-back'></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection