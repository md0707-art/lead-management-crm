@extends('backend.layout.main')
@section('title', 'Lead Source Details')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Lead Source Details</div>
        <div class="ms-auto">
            <a href="{{ route('lead-sources.index') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="lni lni-angle-double-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Source Information</h5>
                    <table class="table table-bordered">
                        <!-- REMOVED: Document No row -->
                        <tr>
                            <th width="40%">Source Name:</th>
                            <td>{{ $source->source_name }}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                @if($source->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $source->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $source->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h5 class="mb-3">Description</h5>
                    @if($source->description)
                        <div class="border p-3 rounded bg-light">
                            {{ $source->description }}
                        </div>
                    @else
                        <p class="text-muted">No description provided</p>
                    @endif
                    
                    <div class="mt-4">
                        <h6>Quick Stats</h6>
                        <p class="mb-1">Total Leads: <strong>{{ $source->leads_count ?? 0 }}</strong></p>
                        <p class="mb-0">Active Status: 
                            @if($source->is_active)
                                <span class="badge bg-success">Enabled</span>
                            @else
                                <span class="badge bg-danger">Disabled</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('lead-sources.edit', $source->id) }}" class="btn btn-warning me-2">
                            <i class='bx bxs-edit'></i> Edit Source
                        </a>
                        <form action="{{ route('lead-sources.destroy', $source->id) }}" method="POST" class="d-inline me-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure? This will affect leads using this source.')">
                                <i class='bx bxs-trash'></i> Delete
                            </button>
                        </form>
                        <a href="{{ route('lead-sources.index') }}" class="btn btn-secondary">
                            <i class='bx bx-arrow-back'></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection