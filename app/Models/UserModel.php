<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id_user';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama_user', 'username', 'password', 'email', 'role', 'foto'];

    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    public function getUserById($id)
    {
        return $this->find($id);
    }
}
