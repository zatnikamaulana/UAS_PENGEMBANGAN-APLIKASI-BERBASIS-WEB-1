<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BarangModel;

class Barang extends BaseController
{
    protected $barangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Data Barang',
            'barang' => $this->barangModel->findAll()
        ];

        return view('admin/v_barang', $data);
    }
    public function store()
    {
        $foto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($foto && $foto->isValid()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/barang', $namaFoto);
        }

        $this->barangModel->insert([
            'nama_barang' => $this->request->getPost('nama_barang'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'status'      => $this->request->getPost('status'),
            'foto'        => $namaFoto,
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/admin/barang')->with('success', 'Data berhasil ditambahkan');
    }
    public function update()
    {
        $id = $this->request->getPost('id_barang');
        $foto = $this->request->getFile('foto');

        $data = [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'status'      => $this->request->getPost('status'),
        ];

        if ($foto && $foto->isValid()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/barang', $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $this->barangModel->update($id, $data);

        return redirect()->to('/admin/barang')->with('success', 'Data berhasil diupdate');
    }
    public function delete()
    {
        $id = $this->request->getPost('id_barang');
        $this->barangModel->delete($id);

        return redirect()->to('/admin/barang')->with('success', 'Data berhasil dihapus');
    }
}
