<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Cart extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    // Menampilkan halaman keranjang belanja
    public function index()
    {
        $data['cart'] = $this->session->get('cart') ?? [];
        $data['total'] = $this->total();
        
        // Ganti 'v_cart' dengan nama file view keranjang lu jika berbeda
        return view('v_cart', $data); 
    }

    // 1. insert() : menambah item ke keranjang belanja
    public function insert()
    {
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama');
        $harga = $this->request->getPost('harga');
        $qty = $this->request->getPost('qty') ?? 1;

        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'id'    => $id,
                'nama'  => $nama,
                'harga' => $harga,
                'qty'   => $qty
            ];
        }

        $this->session->set('cart', $cart);
        return redirect()->back();
    }

    // 2. update() : mengubah quantity barang/layanan yang dipesan
    public function update()
    {
        $id = $this->request->getPost('id');
        $qty = $this->request->getPost('qty');

        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
            if ($cart[$id]['qty'] <= 0) {
                unset($cart[$id]);
            }
        }

        $this->session->set('cart', $cart);
        return redirect()->back();
    }

    // 3. total() : menghitung total belanjaan
    public function total()
    {
        $cart = $this->session->get('cart') ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }
        return $total;
    }

    // 4. remove() : menghapus item dari cart berdasarkan ID
    public function remove($id)
    {
        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        $this->session->set('cart', $cart);
        return redirect()->back();
    }

    // 5. destroy() : mengkosongkan keranjang belanja
    public function destroy()
    {
        $this->session->remove('cart');
        return redirect()->back();
    }
}