@extends('backend.layout.main')
@section('title','roles')
@section('content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Role</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{route('admin-customer')}}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($role) ? 'Edit' : 'Add' }} Role</li>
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
        <div class="card-body p-4">
            <h5 class="card-title">{{ isset($role) ? 'Edit' : 'Add' }} Role</h5>
            <hr />
            <form method="POST" action="{{ isset($role) ? route('roles.update', $role->id) : route('roles.store') }}">
                @csrf
                @if(isset($role))
                @method('PUT')
                @endif
                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="border border-3 p-4 rounded">
                                <div class="mb-3">
                                    <label for="inputProductTitle" class="form-label">Role Name</label>
                                    <input type="text" class="form-control" id="inputProductTitle" placeholder="Enter Role Name" name="name" value="{{ old('name', $role->name ?? '') }}">
                                    @error('name') <div>{{ $message }}</div> @enderror
                                </div>
                            <div class="mb-3">
                                    <label for="inputProductTitle" class="form-label">Code</label>
                                    <input type="text" class="form-control" id="inputProductTitle" placeholder="Enter Role Name" name="code" value="{{ old('code', $role->code ?? '') }}">
                                    @error('code') <div>{{ $message }}</div> @enderror
                                </div>
                                 <div class="mb-3">
                                    <label for="inputProductDescription" class="form-label">Status:</label>
                                 <select name="status">
                                    <option value="1" {{ old('status', $role->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $role->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status') <div>{{ $message }}</div> @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary">{{ isset($role) ? 'Update' : 'Add' }} Role</button>
                                </div>
                                 
                            </div>
                        </div>

                    </div><!--end row-->
                </div>
            </form>

        </div>
    </div>
</div>
@endsection