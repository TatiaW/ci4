<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ProdiModel;

class ControllerProdi extends BaseController
{
    public function index()
    {
        // $prodiMdl = new ProdiModel();
        // $prodi = $prodiMdl->findAll();
        // $data=[
        //     'judul' => 'Data Prodi',
        //     'prodi' =>$prodi,
        // ];
        // return view('v_prodi',$data);

        $dataProdi = new ProdiModel();
        $data=[
            'prodi' =>$dataProdi->findAll()
        ];
        return view('v_prodi',$data);

        //
    }
    public function simpandata(){
        $data=[
            'kode_prodi' => 'TRPL',
            'kode_jur' => 'SI',
            'prodi' => 'Teknologi Rekayasa Perangkat Lunak',
        ];

        $prodi = new ProdiModel;
        $prodi->insert($data);
        if ($prodi){
            echo 'sukses simpan data jurusan';
        }
    }
}
