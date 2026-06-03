<?php

namespace App\Controllers;

use App\Models\PraktikanModel;

class Home extends BaseController
{
    protected $praktikanModel;

    public function __construct()
    {
        $this->praktikanModel = new PraktikanModel();
    }

    public function index()
    {
        $detail = $this->praktikanModel->getDataPraktikan();
        
        $data['nama']  = $detail['nama'];
        $data['nim']   = $detail['nim'];
        $data['prodi'] = $detail['prodi'];
        $data['title'] = 'Beranda - Modul 6';

        return view('beranda', $data);
    }

    public function profil()
    {
        $data = $this->praktikanModel->getDataPraktikan();
        $data['title'] = 'Profil - Modul 6';

        return view('profil', $data);
    }
}