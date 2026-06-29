@extends('backend.layout.main')
@section('title','Pages')
@section('content')
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Customers</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{route('admin-dashboard')}}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">All Customers</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{route('admin-add-customer')}}" class="btn btn-primary btn-sm mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add New Customer</a>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="card">
            <div class="card-body p-4">
                <form class="row g-3">
                    <div class="col-md-3">
                        <label for="input1" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="input1" placeholder="First Name">
                    </div>
                    <div class="col-md-3">
                        <label for="input2" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="input2" placeholder="Last Name">
                    </div>
                    <div class="col-md-3">
                        <label for="input3" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="input3" placeholder="Phone">
                    </div>
                    <div class="col-md-3">
                        <label for="input4" class="form-label">Email</label>
                        <input type="email" class="form-control" id="input4" placeholder="Email">
                    </div>
                    <div class="col-md-3">
                        <label for="input6" class="form-label">DOB</label>
                        <input type="date" class="form-control" id="input6" placeholder="Date of Birth">
                    </div>
                    <div class="col-md-3">
                        <label for="input7" class="form-label">Country</label>
                        <select id="input7" class="form-select">
                            <option selected>Choose...</option>
                            <option>One</option>
                            <option>Two</option>
                            <option>Three</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="input8" class="form-label">City</label>
                        <input type="text" class="form-control" id="input8" placeholder="City">
                    </div>
                    <div class="col-md-3">
                        <label for="input9" class="form-label">State</label>
                        <select id="input9" class="form-select">
                            <option selected>Choose...</option>
                            <option>One</option>
                            <option>Two</option>
                            <option>Three</option>
                        </select>
                    </div>
                    <div class="col-md-8">&nbsp;</div>
                    <div class="col-md-4 ms-auto">
                            <button type="button" class="btn btn-sm btn-primary px-4">Search</button>&nbsp;
                            <button type="button" class="btn btn-sm btn-secondary px-4">Reset</button>&nbsp;
                            <button type="button" class="btn btn-sm btn-success px-4">Download</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Order#</th>
                            <th>Company Name</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>View Details</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>#OS-000354</td>
                            <td>Gaspur Antunes</td>
                            <td><div class="badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3"><i class='bx bxs-circle me-1'></i>FulFilled</div></td>
                            <td>$485.20</td>
                            <td>June 10, 2020</td>
                            <td><button type="button" class="btn btn-primary btn-sm px-4">View Details</button></td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="javascript:;" class=""><i class='bx bxs-edit'></i></a>
                                    <a href="javascript:;" class="ms-3"><i class='bx bxs-trash'></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#OS-000986</td>
                            <td>Gaspur Antunes</td>
                            <td><div class="badge rounded-pill text-info bg-light-info p-2 text-uppercase px-3"><i class='bx bxs-circle align-middle me-1'></i>Confirmed</div></td>
                            <td>$650.30</td>
                            <td>June 12, 2020</td>
                            <td><button type="button" class="btn btn-primary btn-sm px-4">View Details</button></td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="javascript:;" class=""><i class='bx bxs-edit'></i></a>
                                    <a href="javascript:;" class="ms-3"><i class='bx bxs-trash'></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#OS-000536</td>
                            <td>Gaspur Antunes</td>
                            <td><div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3"><i class='bx bxs-circle align-middle me-1'></i>Partially shipped</div></td>
                            <td>$159.45</td>
                            <td>June 14, 2020</td>
                            <td><button type="button" class="btn btn-primary btn-sm px-4">View Details</button></td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="javascript:;" class=""><i class='bx bxs-edit'></i></a>
                                    <a href="javascript:;" class="ms-3"><i class='bx bxs-trash'></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#OS-000678</td>
                            <td>Gaspur Antunes</td>
                            <td><div class="badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3"><i class='bx bxs-circle align-middle me-1'></i>FulFilled</div></td>
                            <td>$968.40</td>
                            <td>June 16, 2020</td>
                            <td><button type="button" class="btn btn-primary btn-sm px-4">View Details</button></td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="javascript:;" class=""><i class='bx bxs-edit'></i></a>
                                    <a href="javascript:;" class="ms-3"><i class='bx bxs-trash'></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#OS-000457</td>
                            <td>Gaspur Antunes</td>
                            <td><div class="badge rounded-pill text-info bg-light-info p-2 text-uppercase px-3"><i class='bx bxs-circle align-middle me-1'></i>Confirmed</div></td>
                            <td>$689.50</td>
                            <td>June 18, 2020</td>
                            <td><button type="button" class="btn btn-primary btn-sm px-4">View Details</button></td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="javascript:;" class=""><i class='bx bxs-edit'></i></a>
                                    <a href="javascript:;" class="ms-3"><i class='bx bxs-trash'></i></a>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
