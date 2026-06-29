<?php

namespace App\Repositories\Implementations;


use App\Models\Enquiry;
use App\Repositories\Interfaces\EnquiryRepositoryInterface;

class EnquiryRepository implements EnquiryRepositoryInterface
{

    public function all()
    {
        return Enquiry::all();
    }

    public function find($id)
    {
        return Enquiry::findOrFail($id);
    }

    public function create(array $data)
    {
        return Enquiry::create($data);
    }

    public function update($id, array $data)
    {
        $page = Enquiry::findOrFail($id);
        $page->update($data);
        return $page;
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.
    }
}
