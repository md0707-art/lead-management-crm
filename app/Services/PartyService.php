<?php
namespace App\Services;

use App\Models\Party;
use App\Repositories\Interfaces\PartyRepositoryInterface;

class PartyService
{
    public function __construct(protected PartyRepositoryInterface $partyRepo) {}

    public function list()
    {
        return $this->partyRepo->all();
    }

    public function store(array $data)
    {
        return $this->partyRepo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->partyRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->partyRepo->delete($id);
    }

    public function find($id)
    {
        return $this->partyRepo->find($id);
    }
}
