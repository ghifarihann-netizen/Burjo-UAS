<?php

namespace App\Controllers;

use App\Models\MenuModel;
use CodeIgniter\Controller;

class Menu extends Controller
{
    protected $menuModel;

    public function __construct()
    {
        $this->menuModel = new MenuModel();
    }

    public function index()
    {
        $data['menu'] = $this->menuModel->orderBy('id_menu', 'DESC')->findAll();
        return view('menu/index', $data);
    }

    public function create()
    {
        return view('menu/create');
    }

    public function store()
    {
        $data = [
            'nama_menu' => $this->request->getPost('nama_menu'),
            'kategori'  => $this->request->getPost('kategori'),
            'harga'     => $this->request->getPost('harga'),
            'stok'      => $this->request->getPost('stok'),
        ];

        if (! $this->menuModel->save($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->menuModel->errors());
        }

        return redirect()->to('/menu')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['d'] = $this->menuModel->find($id);

        if (! $data['d']) {
            return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
        }

        return view('menu/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'nama_menu' => $this->request->getPost('nama_menu'),
            'kategori'  => $this->request->getPost('kategori'),
            'harga'     => $this->request->getPost('harga'),
            'stok'      => $this->request->getPost('stok'),
        ];

        if (! $this->menuModel->update($id, $data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->menuModel->errors());
        }

        return redirect()->to('/menu')->with('success', 'Menu berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->menuModel->delete($id);
        return redirect()->to('/menu')->with('success', 'Menu berhasil dihapus.');
    }
}
