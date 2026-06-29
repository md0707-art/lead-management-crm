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
                    <li class="breadcrumb-item"><a href="{{route('admin-customer')}}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $page_title }}</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{route('parties.index')}}" class="btn btn-primary btn-sm mt-2 mt-lg-0"><i class="lni lni-angle-double-left"></i>Back</a>
        </div>
    </div>
    <!--end breadcrumb-->
    <div class="card">
        <div class="card-body p-4">
            <h5 class="card-title">Edit Party</h5>
            <hr />
            <form action="{{ route('parties.update', $row->id) }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $row->id }}">
                <!--start Form here-->
                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputFirstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="inputFirstName" placeholder="First Name" name="first_name" value="{{ $row->first_name }}" required>
                                @error('first_name') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputMiddleName" class="form-label">Middle Name</label>
                                <input type="text" class="form-control" id="inputMiddleName" placeholder="Middle Name" value="{{ $row->middle_name }}" name="middle_name">
                                @error('middle_name') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputLastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="inputLastName" placeholder="Last Name" name="last_name" value="{{ $row->last_name }}" required>
                                @error('last_name') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputEmail" class="form-label">Email</label>
                                <input type="text" class="form-control" id="inputEmail" placeholder="Email" name="email" value="{{ $row->email }}" required>
                                @error('email') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputPhone" class="form-label">Mobile No</label>
                                <input type="text" class="form-control" id="inputPhone" placeholder="Mobile No" name="phone" value="{{ $row->phone }}" required>
                                @error('phone') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputSource" class="form-label">Source</label>
                                <input type="text" class="form-control" id="inputSource" placeholder="Source" name="source" value="{{ $row->source }}" required>
                                @error('source') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputCountry" class="form-label">Country</label>
                                <input type="text" class="form-control" id="inputCountry" placeholder="Country" name="country" value="{{ $row->country }}" required>
                                @error('country') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputCity" class="form-label">City</label>
                                <input type="text" class="form-control" id="inputCity" placeholder="City" name="city" value="{{ $row->city }}" required>
                                @error('city') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputStatus" class="form-label">Status</label>
                                <select name="status" id="inputStatus" class="form-select mb-3" aria-label="Default select example">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                @error('status') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputSubscribed" class="form-label">Subscribed</label>
                                <select name="subscribed" id="inputSubscribed" class="form-select mb-3" aria-label="Default select example">
                                    <option value="1" selected>Yes</option>
                                    <option value="0" >No</option>
                                </select>
                                @error('subscribed') <div>{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <!--end Form here-->
                <button type="submit" class="btn btn-primary px-5">Update</button>
                <a href="{{route('parties.index')}}" class="btn btn-secondary px-5">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
