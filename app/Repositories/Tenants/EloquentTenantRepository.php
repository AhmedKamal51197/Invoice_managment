<?php

namespace App\Repositories\Tenants;

use App\Models\Tenant;

class EloquentTenantRepository implements TenantRepositoryInterface
{
    public function all()
    {
        return Tenant::all();
    }

    public function find(int $id)
    {
        return Tenant::find($id);
    }

    public function create(array $data)
    {
        return Tenant::create($data);
    }

    public function update(int $id, array $data)
    {
        $tenant = $this->find($id);
        if (!$tenant) {
            return false;
        }
        $tenant->update($data);
        return $tenant;
    }

    public function delete(int $id)
    {
        $tenant = $this->find($id);
        if (!$tenant) {
            return false;
        }
        return $tenant->delete();
    }
}
