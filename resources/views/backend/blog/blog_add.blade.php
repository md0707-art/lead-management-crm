@extends('backend.layout.main')
@section('title','Add Blog')
@section('content')
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Blog</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{route('admin-customer')}}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add Blog</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{route('admin-blogs')}}" class="btn btn-primary btn-sm mt-2 mt-lg-0"><i class="lni lni-angle-double-left"></i>Back</a>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title">Add Blog</h5>
                <hr/>
                <form action="{{ route('admin-blog-store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="inputProductType" class="form-label">Category <span style="color:red;">*</span></label>
                                <select class="form-select" id="inputProductType" name="category_id">
                                    @foreach($data['blogCategory'] as $id => $value)
                                        <option value="{{ $id }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="inputProductTitle" class="form-label">Title <span style="color:red;">*</span></label>
                                <input type="text" class="form-control" id="inputProductTitle" name="title" placeholder="Enter blog title">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="inputProductTitle" class="form-label">Slug</label>
                                <input type="text" class="form-control" id="inputProductTitle" placeholder="Enter slug" name="slug">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputMetaTitle" class="form-label">Meta Title</label>
                                <input type="text" class="form-control" id="inputMetaTitle" name="meta_title" placeholder="Enter Meta title">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputMetaDescription" class="form-label">Meta Description</label>
                                <input type="text" class="form-control" id="inputMetaDescription" placeholder="Meta Description" name="meta_description">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="inputMetaKeyWords" class="form-label">Meta Key Words</label>
                                <input type="text" class="form-control" id="inputMetaKeyWords" placeholder="Meta Keywords" name="meta_keywords">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="mb-3">
                                <label for="featured_image" class="form-label">Featured Image</label>
                                <input type="file" id="featured_image" name="featured_image" >
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="inputProductType" class="form-label">Status</label>
                                <select class="form-select" id="inputProductType" name="status">
                                    @foreach($data['status'] as $id => $value)
                                        <option value="{{ $id }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="inputProductDescription" class="form-label">Blog Content <span style="color:red;">*</span></label>
                                <textarea class="form-control" id="inputProductDescription" rows="10" name="content"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="inputProductDescription" class="form-label">Excerpt Content</label>
                                <textarea class="form-control" id="inputProductDescription" rows="10" name="excerpt"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end Form here-->
                <button type="submit" name="submit" class="btn btn-primary px-5">Submit</button>
                <a href="{{route('parties.index')}}" class="btn btn-secondary px-5">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
