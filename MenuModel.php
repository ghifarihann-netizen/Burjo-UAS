<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table            = 'menu';
    protected $primaryKey       = 'id_menu';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['nama_menu', 'kategori', 'harga', 'stok'];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'nama_menu' => 'required|min_length[3]|max_length[100]',
        'kategori'  => 'required|in_list[Makanan,Minuman]',
        'harga'     => 'required|numeric|greater_than[0]',
        'stok'      => 'required|numeric|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'nama_menu' => [
            'required'   => 'Nama menu wajib diisi.',
            'min_length' => 'Nama menu minimal 3 karakter.',
        ],
        'harga' => [
            'greater_than' => 'Harga harus lebih besar dari 0.',
        ],
    ];
}
