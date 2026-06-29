<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Services\BlogService;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class BlogController extends BaseController
{
    protected $blogService;
    protected $imageService;

    public function __construct(BlogService $service, ImageService $imageService) {
        parent::__construct();
        $this->blogService = $service;
        $this->imageService = $imageService;
    }

    function index(){
        $blogs = $this->blogService->getAll();
        return view('backend.blog.blog_list',array("result"=>$blogs));
    }

    function add(){
        $data['status'] = $this->getMasterDataKeyValue(array('code'=>100));
        $data['blogCategory'] = $this->blogService->getBlogCategory();
        return view('backend.blog.blog_add',array("data"=>$data));
    }

    public function store(StoreBlogRequest $request)
    {
        $postVal = $request->all();
        $postVal['created_by'] = $this->userCode;
        if ($request->hasFile('featured_image')) {
            $imgArr = $this->imageService->upload($request->file('featured_image'), 'blogs');
            $postVal['featured_image'] = $imgArr['public_id']; // store only public_id
        }
        $this->blogService->store($postVal);
        return redirect()->route('admin-blogs')->with('success', 'Blog added successfully!');
    }

    function edit($encryptedId){
        try {
            // Decrypt the ID
            $id = Crypt::decryptString($encryptedId);
            $data['blog'] = $this->blogService->getById($id);
            // OR: $blog = Blog::findOrFail($id);
            $data['pageTitle'] = "Edit Blog";
            $data['status'] = $this->getMasterDataKeyValue(array('code'=>100));
            $data['blogCategory'] = $this->blogService->getBlogCategory();
            return view('backend.blog.blog_edit', array("data"=>$data));
        } catch (\Exception $e) {
            // Handle invalid or tampered ID
            return redirect()->route('admin-blogs')->with('error', 'Invalid blog ID.');
        }
    }

    function update(UpdateBlogRequest $request)
    {
        $postVal = $request->all();
        $postVal['updated_by'] = $this->userCode;
        if ($request->hasFile('featured_image')) {
            $imgArr = $this->imageService->upload($request->file('featured_image'), 'blogs');
            $postVal['featured_image'] = $imgArr['public_id']; // store only public_id
        }
        unset($postVal['slag']);
        $this->blogService->update($postVal,$postVal['id']);
        return redirect()->route('admin-blogs')->with('success', 'Blog updated successfully!');
    }
    //End
}
