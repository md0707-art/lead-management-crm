@extends('backend.layout.main')
@section('title','Blog')
@section('content')
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">{{ isset($data['pageTitle']) ? $data['pageTitle'] : '' }}</div>
            {{--<div class="ms-auto">
                <a href="{{ route('admin-page-add') }}" class="btn btn-primary btn-sm mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Page</a>
            </div>--}}
        </div>
        <!--end breadcrumb-->
        <div class="card">
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success border-0 bg-success alert-dismissible fade show">
                        <div class="text-white">{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Created At</th>
                            <th>Name</th>
                            <th>Mobile No</th>
                            <th>Email</th>
                            <th>Message</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(isset($data['result']))
                            @foreach($data['result'] as $val)
                                <tr>
                                    <td>{{$val->created_at}}</td>
                                    <td>{{$val->name}}</td>
                                    <td>{{$val->mobile}}</td>
                                    <td>{{$val->email}}</td>
                                    <td>{{$val->message}}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="text-center">No Data</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
