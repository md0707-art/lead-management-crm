<?php
namespace App\Services;

use App\Repositories\Interfaces\CommunicationTemplateRepositoryInterface;

class CommunicationTemplateService
{
    public function __construct(protected CommunicationTemplateRepositoryInterface $templateRepo) {}

    public function list()
    {
        return $this->templateRepo->all();
    }

    public function store(array $data)
    {
        return $this->templateRepo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->templateRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->templateRepo->delete($id);
    }

    public function find($id)
    {
        return $this->templateRepo->find($id);
    }
}
