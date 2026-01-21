<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JasaModel;

class Jasa extends BaseController
{
    protected $jasaModel;

    public function __construct()
    {
        $this->jasaModel = new JasaModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Data Jasa',
            'jasa' => $this->jasaModel->findAll()
        ];

        return view('admin/v_jasa', $data);
    }
    public function store()
    {
        $foto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($foto && $foto->isValid()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/jasa', $namaFoto);
        }

        $this->jasaModel->insert([
            'nama_jasa' => $this->request->getPost('nama_jasa'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'harga'       => $this->request->getPost('harga'),
            'estimasi_waktu'        => $this->request->getPost('estimasi_waktu'),
            'status'      => $this->request->getPost('status'),
            'foto'        => $namaFoto,
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/admin/jasa')->with('success', 'Data berhasil ditambahkan');
    }
    public function update()
    {
        $id = $this->request->getPost('id_jasa');
        $foto = $this->request->getFile('foto');

        $data = [
            'nama_jasa' => $this->request->getPost('nama_jasa'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'harga'       => $this->request->getPost('harga'),
            'estimasi_waktu'        => $this->request->getPost('estimasi_waktu'),
            'status'      => $this->request->getPost('status'),
        ];

        if ($foto && $foto->isValid()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/jasa', $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $this->jasaModel->update($id, $data);

        return redirect()->to('/admin/jasa')->with('success', 'Data berhasil diupdate');
    }
    public function delete()
    {
        $id = $this->request->getPost('id_jasa');
        $this->jasaModel->delete($id);

        return redirect()->to('/admin/jasa')->with('success', 'Data berhasil dihapus');
    }
}
