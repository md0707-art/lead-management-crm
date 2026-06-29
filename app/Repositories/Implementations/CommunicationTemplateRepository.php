<?php
// app/Repositories/EmployeeRepository.php

namespace App\Repositories\Implementations;

use App\Models\CommunicationTemplate;
use App\Repositories\Interfaces\CommunicationTemplateRepositoryInterface;

class CommunicationTemplateRepository implements CommunicationTemplateRepositoryInterface
{
    public function all()
    {
        return CommunicationTemplate::all();
    }

    public function find($id)
    {
        return CommunicationTemplate::findOrFail($id);
    }

    public function create(array $data)
    {
        return CommunicationTemplate::create($data);
    }

    public function update($id, array $data)
    {
        $template = $this->find($id);
        $template->update($data);
        return $template;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}
