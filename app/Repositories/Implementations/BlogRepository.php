<?php

namespace App\Repositories\Implementations;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Repositories\Interfaces\BlogRepositoryInterface;

class BlogRepository implements BlogRepositoryInterface
{

    public function all()
    {
        return Blog::all();
    }

    public function find($id)
    {
        return Blog::findOrFail($id);
    }

    public function create(array $data)
    {
        return Blog::create($data);
    }

    public function update($id, array $data)
    {
        $blog = Blog::findOrFail($id);
        $blog->update($data);
        return $blog;
    }

    public function delete($id)
    {
        return Blog::destroy($id);

    }

    public function getBlogCategory()
    {
        $values = BlogCategory::where('status', 1)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);
        // Convert to key => value array
        return $values->pluck('name', 'id')->toArray();
    }
//End
}
