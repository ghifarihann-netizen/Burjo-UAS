<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama_menu' => 'Nasi Sarden', 'kategori' => 'Makanan', 'harga' => 8000,  'stok' => 50],
            ['nama_menu' => 'Nasi Telur',  'kategori' => 'Makanan', 'harga' => 7000,  'stok' => 50],
            ['nama_menu' => 'Mie Rebus',   'kategori' => 'Makanan', 'harga' => 9000,  'stok' => 40],
            ['nama_menu' => 'Es Teh',      'kategori' => 'Minuman', 'harga' => 3000,  'stok' => 100],
            ['nama_menu' => 'Es Jeruk',    'kategori' => 'Minuman', 'harga' => 4000,  'stok' => 80],
            ['nama_menu' => 'Kopi Hitam',  'kategori' => 'Minuman', 'harga' => 5000,  'stok' => 60],
        ];

        foreach ($data as &$row) {
            $row['created_at'] = date('Y-m-d H:i:s');
            $row['updated_at'] = date('Y-m-d H:i:s');
        }

        $this->db->table('menu')->insertBatch($data);
    }
}
