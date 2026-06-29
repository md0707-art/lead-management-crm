<?php
// app/Repositories/EmployeeRepositoryInterface.php
namespace App\Repositories\Interfaces;
interface PartyRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
