<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjectModel;

class Project extends BaseController
{
    protected $projectModel;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Data Project',
            'project' => $this->projectModel->findAll()
        ];

        return view('admin/v_project', $data);
    }
    public function store()
    {
        $foto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($foto && $foto->isValid()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/project', $namaFoto);
        }

        $this->projectModel->insert([
            'judul_project' => $this->request->getPost('judul_project'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'foto'        => $namaFoto,
            'tanggal'        => $this->request->getPost('tanggal'),
            'status'      => $this->request->getPost('status'),

            'created_at'  => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/admin/project')->with('success', 'Data berhasil ditambahkan');
    }
    public function update()
    {
        $id = $this->request->getPost('id_project');
        $foto = $this->request->getFile('foto');

        $data = [
            'judul_project' => $this->request->getPost('judul_project'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'status'      => $this->request->getPost('status'),
        ];

        if ($foto && $foto->isValid()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/project', $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $this->projectModel->update($id, $data);

        return redirect()->to('/admin/project')->with('success', 'Data berhasil diupdate');
    }
    public function delete()
    {
        $id = $this->request->getPost('id_project');
        $this->projectModel->delete($id);

        return redirect()->to('/admin/project')->with('success', 'Data berhasil dihapus');
    }
}
