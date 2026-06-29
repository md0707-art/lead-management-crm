@extends('backend.layout.main')
@section('title','Add Blog')
@section('content')
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">{{ isset($data['pageTitle']) ? $data['pageTitle'] : '' }}</div>
            <div class="ms-auto">
                <a href="{{route('admin-pages')}}" class="btn btn-primary btn-sm mt-2 mt-lg-0"><i class="lni lni-angle-double-left"></i>Back</a>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('admin-page-update', Crypt::encryptString($data['row']->id)) }}" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="{{ $data['row']->id }}">
                    @csrf
                    <div class="form-body mt-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="inputProductTitle" class="form-label">Title <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="inputProductTitle" name="title" placeholder="Enter Page title" value="{{ old('title', $data['row']->title) }}">
                                    @error('title')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label for="inputProductTitle" class="form-label">Slug</label>
                                    <input type="text" class="form-control" id="inputProductTitle" placeholder="Enter slug" name="slug" value="{{ old('slug', $data['row']->title) }}">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label for="inputProductType" class="form-label">Status</label>
                                    <select class="form-select" id="inputProductType" name="status">
                                        @foreach($data['status'] as $val)
                                            <option value="{{ $val['id'] }}">{{ $val['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label for="inputMetaTitle" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" id="inputMetaTitle" name="meta_title" placeholder="Enter Meta title" value="{{ old('meta_title', $data['row']->meta_title) }}">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label for="inputMetaDescription" class="form-label">Meta Description</label>
                                    <input type="text" class="form-control" id="inputMetaDescription" placeholder="Meta Description" name="meta_description" value="{{ old('meta_description', $data['row']->meta_description) }}">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label for="inputMetaKeyWords" class="form-label">Meta Key Words</label>
                                    <input type="text" class="form-control" id="inputMetaKeyWords" placeholder="Meta Keywords" name="meta_keywords" value="{{ old('meta_keywords', $data['row']->meta_keywords) }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label for="inputProductDescription" class="form-label">Page Body <span style="color:red;">*</span></label>
                                    <textarea class="form-control" id="inputProductDescription" rows="10" name="content">{{ old('content', $data['row']->content) }}</textarea>
                                    @error('content')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end Form here-->
                    <button type="submit" name="submit" class="btn btn-primary px-5">Update</button>
                    <a href="{{route('admin-pages')}}" class="btn btn-secondary px-5">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
