<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\JurusanModel;

class ControllerJurusan extends BaseController
{
    public function index()
    {
        // $jurusanMdl = new JurusanModel();
        // $jurusan = $jurusanMdl->findAll();
        // $data=[
        //     'judul' => 'Data Jurusan',
        //     'jurusan' =>$jurusan,
        // ];
        // return view('v_jurusan',$data);
        // //

        $dataJurusan = new JurusanModel();
        $data=[
            'jurusan' =>$dataJurusan->findAll()
        ];
        return view('v_jurusan',$data);
        
    }

    public function simpandata(){
        $data=[
            'kode_jur' => $this->request->getVar('kode_jur'),
            'jurusan' => $this->request->getVar('jurusan')
        ];
        $rules=[
            'kode_jur' =>'required|is_unique[tbl_jurusan.kode_jur]|max_length[2]',
            'jurusan'=> 'required'
        ];
        $cekdata =$this->request->getPost(array_keys($rules));
        if (!$this->validateData($cekdata,$rules)) {
            return redirect()->to(base_url('/jurusan'))->withInput()->with('errors',$this->validator->getErrors());
        }
        $jurusan = new JurusanModel;
        $jurusan->insert($data);
        if ($jurusan){
            $this->session->setFlashdata('pesan','<div class="alert alert-success text-center"> <h3>Simpan Data Jurusan Sukses!</h3></div>');
        }
        return redirect()->to(base_url('/jurusan'));
    }

    public function updatedata(){
    $kodeJurusan = $this->request->getVar('kode_jur');
    $data = [
        'jurusan' => $this->request->getVar('jurusan')
    ];
    $rules = [
        'jurusan' => 'required'
    ];
    $data1 = $this->request->getPost(array_keys($rules));
    if (!$this->validateData($data1, $rules)) {
        return redirect()->to(base_url('/jurusan'))->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $modelJurusan = new JurusanModel();
    $update = $modelJurusan->update($kodeJurusan, $data);

    if ($update) {
        $this->session->setFlashdata('pesan', '<div class="alert alert-success text-center"><h3>Update Data Jurusan Sukses!</h3></div>');
    } else {
        $this->session->setFlashdata('pesan', '<div class="alert alert-danger text-center"><h3>Update Data Jurusan Gagal!</h3></div>');
    }

    return redirect()->to(base_url('/jurusan'));
}

    public function hapusdata(){
    $kodejur = $this->request->getVar('kode_jur');

    if(empty($kodejur)){
        $this->session->setFlashdata('pesan', '<div class="alert alert-danger text-center">
            <h3>Kode Jurusan tidak ditemukan!</h3></div>');
        return redirect()->to(base_url('jurusan'));
    }

    $modelJurusan = new JurusanModel();
    $hapus = $modelJurusan->delete($kodejur);
    
    if($hapus){
        $this->session->setFlashdata('pesan', '<div class="alert alert-success text-center">
            <h3>Hapus Data Jurusan Sukses!</h3></div>');
    } else {
        $this->session->setFlashdata('pesan', '<div class="alert alert-danger text-center">
            <h3>Hapus Data Jurusan Gagal!</h3></div>');
    }
    
    return redirect()->to(base_url('jurusan'));
}

}
