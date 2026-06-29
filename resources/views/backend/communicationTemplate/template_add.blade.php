@extends('backend.layout.main')
@section('title','CommunicationTemplate')
@section('content')
<div class="page-content">
       <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">CommunicationTemplate</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{route('admin-dashboard')}}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">All CommunicationTemplates Details</li>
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
                <h2 class="text-center mb-4">{{ isset($template) ? 'Edit' : 'Create' }}Add Communication Template</h2>
             <form action="{{ isset($template) ? route('templates.update', $template->id) : route('templates.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Template Code</label>
            <input type="text" name="code" class="form-control" placeholder="Enter unique template code" value="{{ old('code', $template->code ?? '') }}">
            @error('code') <div>{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Template Type</label>
            <select name="template_type" class="form-control" required>
                <option value="">-- Select Type --</option>
                <option value="1"{{ old('template_type', $template->template_type ?? 'Email') == 'Email' ? 'selected' : '' }}>Email</option>
                <option value="2"{{ old('template_type', $template->template_type ?? 'SMS') == 'SMS' ? 'selected' : '' }}>SMS</option>
            </select>
             @error('template_type') <div>{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Template Name</label>
            <input type="text" name="name" class="form-control" placeholder="Template Name" value="{{ old('name', $template->name ?? '') }}">
             @error('name') <div>{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Subject (For Email)</label>
            <input type="text" name="subject" class="form-control" placeholder="Subject (optional)" value="{{ old('subject', $template->subject ?? '') }}">
             @error('subject') <div>{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Body</label>
            <textarea name="body" class="form-control" rows="5" placeholder="Template content here..." value="{{ old('body', $template->body ?? '') }}"></textarea>
             @error('body') <div>{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" {{ old('status', $template->status ?? 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('status', $template->status ?? 'Inactive') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
             @error('status') <div>{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-2" onclick="return message('Submitted')">Save Template</button>
    </form>
        </div>
     </div>
</div>
@endsection