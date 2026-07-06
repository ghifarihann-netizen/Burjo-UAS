<?php

namespace App\Controllers;

use App\Libraries\Cart;
use App\Models\MenuModel;
use CodeIgniter\Controller;

class CartController extends Controller
{
    protected $cart;

    public function __construct()
    {
        $this->cart = new Cart();
    }

    public function index()
    {
        $data['items'] = $this->cart->contents();
        $data['total'] = $this->cart->total();

        return view('cart/index', $data);
    }

    /**
     * Tambah menu ke keranjang. Dipanggil dari halaman daftar menu.
     * Route: POST /cart/add/{id_menu}
     */
    public function add($idMenu)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($idMenu);

        if (! $menu) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan.');
        }

        $qty = (int) ($this->request->getPost('qty') ?? 1);

        $this->cart->insert([
            'id'    => $menu['id_menu'],
            'name'  => $menu['nama_menu'],
            'price' => $menu['harga'],
            'qty'   => $qty > 0 ? $qty : 1,
        ]);

        return redirect()->to('/cart')->with('success', $menu['nama_menu'] . ' ditambahkan ke keranjang.');
    }

    /**
     * Ubah qty item di keranjang.
     * Route: POST /cart/update/{rowid}
     */
    public function update($rowid)
    {
        $qty = (int) $this->request->getPost('qty');

        $this->cart->update($rowid, $qty);

        return redirect()->to('/cart')->with('success', 'Keranjang berhasil diperbarui.');
    }

    /**
     * Hapus satu item dari keranjang.
     * Route: GET /cart/remove/{rowid}
     */
    public function remove($rowid)
    {
        $this->cart->remove($rowid);

        return redirect()->to('/cart')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh keranjang.
     * Route: GET /cart/destroy
     */
    public function destroy()
    {
        $this->cart->destroy();

        return redirect()->to('/cart')->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
