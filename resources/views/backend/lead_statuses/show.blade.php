@extends('backend.layout.main')
@section('title', 'Lead Status Details')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Lead Status Details</div>
        <div class="ms-auto">
            <a href="{{ route('lead-statuses.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Status Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Status Name:</th>
                            <td>{{ $status->status_name }}</td>
                        </tr>
                        <tr>
                            <th>Color:</th>
                            <td>
                                @if($status->color)
                                <span class="badge" style="background-color: {{ $status->color }}; color: white; padding: 5px 10px;">
                                    {{ $status->color }}
                                </span>
                                @else
                                <span class="text-muted">No color set</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                @if($status->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $status->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $status->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h5 class="mb-3">Description</h5>
                    @if($status->description)
                        <div class="border p-3 rounded bg-light">
                            {{ $status->description }}
                        </div>
                    @else
                        <p class="text-muted">No description provided</p>
                    @endif
                    
                    <div class="mt-4">
                        <h6>Quick Stats</h6>
                        <div class="border p-3 rounded">
                            <p class="mb-2">Total Leads: <strong class="text-primary">{{ $status->leads_count ?? 0 }}</strong></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('lead-statuses.edit', $status->id) }}" class="btn btn-warning me-2">
                            <i class='bx bxs-edit'></i> Edit Status
                        </a>
                        <form action="{{ route('lead-statuses.destroy', $status->id) }}" method="POST" class="d-inline me-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Are you sure? This will affect leads using this status.')">
                                <i class='bx bxs-trash'></i> Delete Status
                            </button>
                        </form>
                        <a href="{{ route('lead-statuses.index') }}" class="btn btn-secondary">
                            <i class='bx bx-arrow-back'></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection