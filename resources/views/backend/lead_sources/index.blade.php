@extends('backend.layout.main')
@section('title', 'Lead Sources')
@section('content')
<div class="page-content">
    
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">{{ __('Lead Sources') }}</div>
        <div class="ms-auto">
            <a href="{{ route('lead-sources.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                <i class="bx bxs-plus-square"></i> Add Source
            </a>
        </div>
    </div>
    
    <!--start search here-->
    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('lead-sources.index') }}" class="row g-3">
                <!-- REMOVED: Document No search field -->
                
                <div class="col-md-4">
                    <label for="source_name" class="form-label">Source Name</label>
                    <input type="text" class="form-control" id="source_name" name="source_name" 
                           placeholder="Source Name" value="{{ request('source_name') }}">
                </div>
                
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label for="perPage" class="form-label">Items Per Page</label>
                    <select class="form-select" id="perPage" name="perPage">
                        <option value="10" {{ request('perPage', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                
                <div class="col-md-12 text-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class='bx bx-search'></i> Search
                    </button>
                    <a href="{{ route('lead-sources.index') }}" class="btn btn-secondary px-4">
                        <i class='bx bx-reset'></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    <!--end search here-->

    {{-- Show active search filters --}}
    @if(request()->hasAny(['source_name', 'status', 'perPage']))
    <div class="alert alert-info alert-dismissible fade show mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <strong>Active Filters:</strong>
                @if(request('source_name'))
                    <span class="badge bg-primary me-2">Source Name: {{ request('source_name') }}</span>
                @endif
                @if(request('status') !== null)
                    <span class="badge bg-primary me-2">Status: {{ request('status') == '1' ? 'Active' : 'Inactive' }}</span>
                @endif
                @if(request('perPage') != 10)
                    <span class="badge bg-secondary me-2">Per Page: {{ request('perPage') }}</span>
                @endif
            </div>
            <a href="{{ route('lead-sources.index') }}" class="btn btn-sm btn-outline-danger">
                <i class='bx bx-x'></i> Clear All
            </a>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show">
                <div class="text-white">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            
            @if(session('error'))
            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
                <div class="text-white">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Source Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sources as $source)
                        <tr>

                            <td>{{ $source->source_name }}</td>
                            <td>{{ $source->description ? Str::limit($source->description, 50) : 'N/A' }}</td>
                            <td>
                                @if($source->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('lead-sources.show', $source->id) }}" class="btn btn-sm btn-info me-1" title="View">
                                        <i class='bx bx-show'></i>
                                    </a>
                                    <a href="{{ route('lead-sources.edit', $source->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
                                        <i class='bx bxs-edit'></i>
                                    </a>
                                    <form action="{{ route('lead-sources.destroy', $source->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure? This will affect leads using this source.')">
                                            <i class='bx bxs-trash'></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">No Lead Sources Found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <div class="mt-3">
                    {{ $sources->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-submit form when perPage changes
    document.getElementById('perPage')?.addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endsection