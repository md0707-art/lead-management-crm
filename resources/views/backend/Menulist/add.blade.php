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

    <h2>Add Menu Item</h2>
    <form action="{{ isset($menu) ? route('menulists.update', $menu->id) : route('menulists.store') }}" method="POST">
        @csrf
        @if(isset($menu))
        @method('PUT')
        @endif
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Label</label>
                <input type="text" name="label" class="form-control" placeholder="label Name" value="{{ old('label', $menu->label ?? '') }}">
                @error('label') <div>{{ $message }}</div> @enderror
            </div>

            <div class="form-group col-md-4">
                <label>Route Name</label>
                <input type="text" name="route" class="form-control" placeholder="Route Name" value="{{ old('route', $menu->route ?? '') }}">
                @error('route') <div>{{ $message }}</div> @enderror
            </div>

            <div class="form-group col-md-4">
                <label>Icon Name</label>
                <input type="text" name="icon" class="form-control" placeholder="icon Name" value="{{ old('icon', $menu->icon ?? '') }}">
                @error('icon') <div>{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label>Order</label>
                <input type="number" name="order" class="form-control" placeholder="Email" value="{{ old('order', $menu->order ?? '') }}">
                @error('order') <div>{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Roles (comma-separated)</label>
                <input type="text" name="roles" class="form-control" placeholder="e.g., ADMIN,WAITER" value="{{ old('roles', $menu->roles ?? '') }}">
                @error('roles') <div>{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Status</label>
                <select name="status" class="form-control">

                    <option value="1" {{ old('status', $menu->status ?? 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $menu->status ?? 'Inactive') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <div>{{ $message }}</div> @enderror
            </div>


        </div>

        <button type="submit" class="btn btn-primary mt-2">Submit</button>
    </form>
    @endsection