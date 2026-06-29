@extends('backend.layout.main')
@section('title', 'Lead Contacts')
@section('content')
    <div class="page-content">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">{{ __('Lead Contacts') }}</div>
            <div class="ms-auto">
                <a href="{{ route('lead-contacts.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0">
                    <i class="bx bxs-plus-square"></i> Add Contact
                </a>
            </div>
        </div>

        <!--start search here-->
        <div class="card">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('lead-contacts.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="lead_name" class="form-label">Lead Name</label>
                        <input type="text" class="form-control" id="lead_name" name="lead_name" 
                               placeholder="Lead Name" value="{{ request('lead_name') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="contact_name" class="form-label">Contact Name</label>
                        <input type="text" class="form-control" id="contact_name" name="contact_name" 
                               placeholder="Contact Name" value="{{ request('contact_name') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="designation" class="form-label">Designation</label>
                        <input type="text" class="form-control" id="designation" name="designation" 
                               placeholder="Designation" value="{{ request('designation') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="Email" value="{{ request('email') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" 
                               placeholder="Phone" value="{{ request('phone') }}">
                    </div>

                    <div class="col-md-3">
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
                        <a href="{{ route('lead-contacts.index') }}" class="btn btn-secondary px-4">
                            <i class='bx bx-reset'></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <!--end search here-->
        @if(request()->hasAny(['lead_name', 'contact_name', 'designation', 'email', 'phone', 'perPage']))
        <div class="alert alert-info alert-dismissible fade show mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>Active Filters:</strong>
                    @if(request('lead_name'))
                        <span class="badge bg-primary me-2">Lead: {{ request('lead_name') }}</span>
                    @endif
                    @if(request('contact_name'))
                        <span class="badge bg-primary me-2">Contact: {{ request('contact_name') }}</span>
                    @endif
                    @if(request('designation'))
                        <span class="badge bg-primary me-2">Designation: {{ request('designation') }}</span>
                    @endif
                    @if(request('email'))
                        <span class="badge bg-primary me-2">Email: {{ request('email') }}</span>
                    @endif
                    @if(request('phone'))
                        <span class="badge bg-primary me-2">Phone: {{ request('phone') }}</span>
                    @endif
                    @if(request('perPage') != 10)
                        <span class="badge bg-secondary me-2">Per Page: {{ request('perPage') }}</span>
                    @endif
                </div>
                <a href="{{ route('lead-contacts.index') }}" class="btn btn-sm btn-outline-danger">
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
                                <th>Lead</th>
                                <th>Contact Name</th>
                                <th>Designation</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contacts as $contact)
                                <tr>
                                    <td>
                                        @if($contact->lead)
                                            <a href="{{ route('leads.show', $contact->lead_id) }}">
                                                {{ $contact->lead->lead_name }}
                                            </a>
                                            <br>
                                            <small class="text-muted">{{ $contact->lead->company_name }}</small>
                                        @else
                                            N/A
                                        @endif
                                    </td>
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
                                        @if($contact->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('lead-contacts.show', $contact->id) }}"
                                                class="btn btn-sm btn-info me-1" title="View">
                                                <i class='bx bx-show'></i>
                                            </a>
                                            <a href="{{ route('lead-contacts.edit', $contact->id) }}"
                                                class="btn btn-sm btn-warning me-1" title="Edit">
                                                <i class='bx bxs-edit'></i>
                                            </a>
                                            <form action="{{ route('lead-contacts.destroy', $contact->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class='bx bxs-trash'></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">No Lead Contacts Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $contacts->appends(request()->query())->links() }}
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