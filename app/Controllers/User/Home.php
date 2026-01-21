<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\JasaModel;
use App\Models\ProjectModel;
use App\Models\BarangModel;


class Home extends BaseController
{
    public function index()
    {
        $jasaModel = new JasaModel();

        $data['jasa'] = $jasaModel
            ->where('status', 'aktif')
            ->orderBy('id_jasa', 'ASC')
            ->findAll();

        return view('User/v_home', $data);
    }

    public function about()
    {
        return view('User/v_about');
    }

    public function layanan()
    {
        $jasaModel = new JasaModel();

        $data['jasa'] = $jasaModel
            ->where('status', 'aktif')
            ->orderBy('id_jasa', 'ASC')
            ->findAll();

        return view('User/v_layanan', $data);
    }

    public function mekanik()
    {
        return view('User/v_mekanik');
    }

    public function kontak()
    {
        return view('User/v_kontak');
    }


    public function produk()
    {
        $barangModel = new BarangModel();

        $data['produk'] = $barangModel
            ->where('status', 'aktif')
            ->orderBy('created_at', 'DESC')
            ->findAll();


        return view('User/v_produk', $data);
    }

    public function project()
    {
        $projectModel = new ProjectModel();

        $data['project'] = $projectModel
            ->where('status', 'publish')
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        return view('User/v_project', $data);
    }
}
