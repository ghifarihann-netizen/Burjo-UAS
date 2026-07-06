<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['username', 'password', 'nama_lengkap', 'role'];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Ambil satu user berdasarkan username (dipakai di proses login).
     */
    public function findByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }
}
