<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MahasiswaController extends BaseController
{
    public function index()
    {
        return view('frm_bio');//
    }

    public function savebiodata(){
        $nim =$_GET['fnim'];
        $nama=$_GET['fnama'];
        echo 'Biodata Mahasiswa';
        echo '<br>Nim Mahasiswa :'.$nim;
        echo '<br>Nama_Mahasiwa :'.$nama;
    }

    public function biodata(){
        helper('form');
       return view('frm_biodata');// 
    }

    // public function simpanbiodata(){
    //     $nim =$_POST['fnim'];
    //     $nama=$_POST['fnama'];
    //     $nowa=$_POST['fnowa'];
    //     $alamat=$_POST['falamat'];
    //     echo 'Biodata Mahasiswa';
    //     echo '<br>Nim Mahasiswa :'.$nim;
    //     echo '<br>Nama_Mahasiwa :'.$nama; 
    //     echo '<br>No Wa :'.$nowa;
    //     echo '<br>Alamat:'.$alamat;   
    // }

    public function simpanbiodata(){
      helper('form');
        $rules = [
            'fnim'    => 'required|numeric', 
            'fnama'   => 'required',
            'fnowa'   => 'required|regex_match[/^[0-9\+\-]+$/]',
            'falamat' => 'required'
        ];
        $data = $this->request->getPost(array_keys($rules));
        if (! $this->validateData($data, $rules)) {
            return view('frm_biodata'); // Kembali ke form kalo error
        }
        $nim    = $_POST['fnim'];
        $nama   = $_POST['fnama'];
        $nowa   = $_POST['fnowa'];
        $alamat = $_POST['falamat'];
        echo 'Biodata Mahasiswa';
        echo '<br>Nim : ' . $nim;
        echo '<br>Nama : ' . $nama;
        echo '<br>No Wa : ' . $nowa;
        echo '<br>Alamat : ' . $alamat;

        echo '<p>' . anchor('biodatamahasiswa', 'Isi Biodata Lagi') . '</p>';
        
    }
}
