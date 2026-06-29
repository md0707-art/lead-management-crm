<?php

namespace App\Repositories\Implementations;

use App\Models\Party;
use App\Repositories\Interfaces\PartyRepositoryInterface;

class PartyRepository implements PartyRepositoryInterface
{
    public function all()
    {
        return Party::all();
    }

    public function find($id)
    {
        return Party::findOrFail($id);
    }

    public function create(array $data)
    {
        return Party::create($data);
    }

    public function update($id, array $data)
    {
        $party = $this->find($id);
        $party->update($data);
        return $party;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}
