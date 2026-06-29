@extends('backend.layout.main')
@section('title','MenuItem')
@section('content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">MenuItem</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{route('admin-dashboard')}}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">All MenuItems Details</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <button type="button" class="btn btn-primary">Settings</button>
                <button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown"> <span class="visually-hidden">Toggle Dropdown</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end"> <a class="dropdown-item" href="javascript:;">Action</a>
                    <a class="dropdown-item" href="javascript:;">Another action</a>
                    <a class="dropdown-item" href="javascript:;">Something else here</a>
                    <div class="dropdown-divider"></div> <a class="dropdown-item" href="javascript:;">Separated link</a>
                </div>
            </div>
        </div>
    </div>
    <!--end breadcrumb-->

    <div class="card">

        <div class="card-body">
            <h2 class="text-center">Menu List</h2>
            <div class="d-lg-flex align-items-center mb-4 gap-3">
                <div class="position-relative">
                    <input type="text" class="form-control ps-5 radius-30" placeholder="Search Reservation List"> <span class="position-absolute top-50 product-show translate-middle-y"><i class="bx bx-search"></i></span>
                </div>
                <div class="ms-auto"><a href="{{ route('menulists.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i> Add New</a></div>
            </div>
            <div class="table-responsive">
                 <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Label</th>
                <th>Parent</th>
                <th>Route</th>
                <th>Icon</th>
                <th>Order</th>
                <th>Roles</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as  $item)
            <tr>
                <td>{{$item->id }}</td>
                <td>{{ $item->label }}</td>
                <td>{{ optional($item->parent)->label ?? '-' }}</td>
                <td>{{ $item->route ?? '-' }}</td>
                <td><i class="{{ $item->icon }}"></i> {{ $item->icon }}</td>
                <td>{{ $item->order }}</td>
                <td>{{ implode(', ', json_decode($item->roles, true) ?? []) }}</td>
                <td>
                    <span class="badge text-bg-{{ $item->status ? 'success' : 'secondary' }}">
                        {{ $item->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('menulists.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('menulists.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="text-center">No menu items found.</td></tr>
            @endforelse
        </tbody>
    </table>
            </div>
        </div>
    </div>
</div>
@endsection
