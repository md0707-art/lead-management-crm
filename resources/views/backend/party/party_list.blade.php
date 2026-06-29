@extends('backend.layout.main')
@section('title','Parties')
@section('content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Party</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{route('admin-dashboard')}}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">All Party</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('parties.create') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Party</a>
        </div>
    </div>
    <!--end breadcrumb-->
    <!--start search here-->
    <div class="card">
        <div class="card-body p-4">
            <form class="row g-3">
                <div class="col-md-2">
                    <label for="input1" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="input1" placeholder="First Name">
                </div>
                <div class="col-md-2">
                    <label for="input2" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="input2" placeholder="Last Name">
                </div>
                <div class="col-md-2">
                    <label for="input3" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="input3" placeholder="Phone">
                </div>
                <div class="col-md-2">
                    <label for="input4" class="form-label">Email</label>
                    <input type="email" class="form-control" id="input4" placeholder="Email">
                </div>
                <div class="col-md-2">
                    <label for="input8" class="form-label">City</label>
                    <input type="text" class="form-control" id="input8" placeholder="City">
                </div>
                <div class="col-md-2">
                    <label for="input9" class="form-label">State</label>
                    <select id="input9" class="form-select">
                        <option selected>Choose...</option>
                        <option>One</option>
                        <option>Two</option>
                        <option>Three</option>
                    </select>
                </div>
                <div class="col-md-9">&nbsp;</div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-sm btn-primary px-4">Search</button>&nbsp;
                    <button type="button" class="btn btn-sm btn-secondary px-4">Reset</button>
                </div>
            </form>
        </div>
    </div>
    <!--end search here-->
    <div class="card">
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show">
                <div class="text-white">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>First Name</th>
                            <th>Middle Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Source</th>
                            <th>City</th>
                            <th>Country</th>
                            <th>Status</th>
                            <th>Subscribed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($result as $party)
                        <tr>
                            <td>{{ $party->code }}</td>
                            <td>{{ $party->first_name }}</td>
                            <td>{{ $party->middle_name }}</td>
                            <td>{{ $party->last_name }}</td>
                            <td>{{ $party->email }}</td>
                            <td>{{ $party->phone }}</td>
                            <td>{{ $party->source }}</td>
                            <td>{{ $party->city }}</td>
                            <td>{{ $party->country }}</td>
                            <td>
                                {{ $party->status ? 'Active' : 'Inactive' }}
                            </td>
                            <td>{{ $party->subscribed ? 'Yes' : 'No' }}</td>
                            <td>
                                <div class="d-flex order-actions">
                                <a href="{{ route('parties.edit', $party->id) }}" class="" title="Edit"><i class='bx bxs-edit'></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
