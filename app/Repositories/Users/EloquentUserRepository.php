<?php
namespace App\Repositories\Users;

use App\Models\User;
use App\Repositories\Users\UserRepositoryInterface;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function all()
    {
        return User::all();
    }
    public function find(int $id)
    {
        return User::find($id);
    }
    public function findByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }
    public function create(array $data)
    {
        return User::create($data);
    }
    public function update(int $id, array $data)
    {
        return User::find($id)->update($data);
    }
    public function delete(int $id)
    {
        return User::find($id)->delete();
    }       
}