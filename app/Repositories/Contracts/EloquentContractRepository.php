<?php

namespace App\Repositories\Contracts;

use App\Models\Contract;
use App\Repositories\Contracts\ContractRepositoryInterface;

class EloquentContractRepository implements ContractRepositoryInterface
{
    public function all()
    {
        return Contract::all();
    }
    public function findById(int $id)
    {
        return Contract::find($id);
    }

    public function create(array $data)
    {
        return Contract::create($data);
    }

    public function update(int $id, array $data)
    {
        $contract = $this->findById($id);
        if (!$contract) {
            return false;
        }
        return $contract->update($data);
    }
    public function delete(int $id)
    {
        $contract = $this->findById($id);
        if (!$contract) {
            return false;
        }
        return $contract->delete();
    }
}
