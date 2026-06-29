@extends('backend.layout.main')
@section('title', 'Lead Statuses')
@section('content')
    <div class="page-content">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">{{ __('Lead Statuses') }}</div>
            <div class="ms-auto">
                <a href="{{ route('lead-statuses.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                    <i class="bx bxs-plus-square"></i> Add Status
                </a>
            </div>
        </div>

        <!--start search here-->
        <div class="card">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('lead-statuses.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="status_name" class="form-label">Status Name</label>
                        <input type="text" class="form-control" id="status_name" name="status_name" 
                               placeholder="Status Name" value="{{ request('status_name') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label">Active Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Status</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="perPage" class="form-label">Items Per Page</label>
                            <select class="form-select" id="perPage" name="perPage">
                                <option value="10" {{ request('perPage', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12 text-end mt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class='bx bx-search'></i> Search
                        </button>
                        <a href="{{ route('lead-statuses.index') }}" class="btn btn-secondary px-4">
                            <i class='bx bx-reset'></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <!--end search here-->

        {{-- Show active search filters --}}
        @if(request()->hasAny(['status_name', 'status', 'perPage']))
        <div class="alert alert-info alert-dismissible fade show mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>Active Filters:</strong>
                    @if(request('status_name'))
                        <span class="badge bg-primary me-2">Status Name: {{ request('status_name') }}</span>
                    @endif
                    @if(request('status') !== null)
                        <span class="badge bg-primary me-2">Status: {{ request('status') == '1' ? 'Active' : 'Inactive' }}</span>
                    @endif
                    @if(request('perPage') != 10)
                        <span class="badge bg-secondary me-2">Per Page: {{ request('perPage') }}</span>
                    @endif
                </div>
                <a href="{{ route('lead-statuses.index') }}" class="btn btn-sm btn-outline-danger">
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
                                <th>Status Name</th>
                                <th>Color</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($statuses as $status)
                                <tr>
                                    <td>{{ $status->status_name }}</td>
                                    <td>
                                        @if($status->color)
                                            <span class="badge" style="background-color: {{ $status->color }}; color: white;">
                                                {{ $status->color }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">No Color</span>
                                        @endif
                                    </td>
                                    <td>{{ $status->description ? Str::limit($status->description, 50) : 'N/A' }}</td>
                                    <td>
                                        @if($status->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('lead-statuses.show', $status->id) }}"
                                                class="btn btn-sm btn-info me-1" title="View">
                                                <i class='bx bx-show'></i>
                                            </a>
                                            <a href="{{ route('lead-statuses.edit', $status->id) }}"
                                                class="btn btn-sm btn-warning me-1" title="Edit">
                                                <i class='bx bxs-edit'></i>
                                            </a>
                                            <form action="{{ route('lead-statuses.destroy', $status->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                    onclick="return confirm('Are you sure? This will affect leads using this status.')">
                                                    <i class='bx bxs-trash'></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">No Lead Statuses Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $statuses->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('perPage')?.addEventListener('change', function() {
            this.form.submit();
        });
    </script>
@endsection