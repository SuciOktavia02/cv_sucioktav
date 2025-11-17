<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\PortofolioModel;
use App\Models\PendidikanDetailModel;
use App\Models\PengalamanDetailModel;   
use App\Models\KeahlianDetailModel;    

class CvController extends BaseController
{
    public function index()
    {
        // Inisialisasi model
        $biodataModel        = new BiodataModel();
        $pendidikanModel     = new PendidikanModel();
        $pengalamanModel     = new PengalamanModel();
        $keahlianModel       = new KeahlianModel();
        $portofolioModel     = new PortofolioModel();

        // Ambil data
        $data['biodata']     = $biodataModel->first();
        $data['pendidikan']  = $pendidikanModel->findAll();
        $data['pengalaman']  = $pengalamanModel->findAll();
        $data['keahlian']    = $keahlianModel->findAll();
        $data['portofolio']  = $portofolioModel->findAll();

        return view('cv_view', $data);
    }

    public function pendidikanDetail()
    {
        $biodataModel = new BiodataModel();
        $pendidikanDetailModel = new PendidikanDetailModel();

        $data['biodata'] = $biodataModel->first();
        $data['pendidikan_detail'] = $pendidikanDetailModel->findAll();

        return view('pendidikan_detail_view', $data);
    }

    public function pengalamanDetail()
    {
    $biodataModel = new BiodataModel();
    $data['biodata'] = $biodataModel->first();  // <-- ini yang wajib

    $model = new PengalamanDetailModel();   
    $data['detail'] = $model->findAll();

    return view('pengalaman_detail', $data);
    }


    public function keahlianDetail()  
    {
    $biodataModel = new BiodataModel(); 
    $model = new KeahlianDetailModel();    

    $data['biodata'] = $biodataModel->first();
    $skills = $model->findAll();

    $kategori = [];
    foreach ($skills as $skill) {
        $kategori[$skill['kategori']][] = $skill;
    }

    $data['kategori'] = $kategori;

    return view('keahlian_detail', $data);
}

}
