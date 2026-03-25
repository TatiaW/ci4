<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $nama = 'tatia';
        $alamat = 'Medan';
        $nohp = '081263769826';

        //cara 1
        /** return view('welcome_message', $data=['judul'=> 'Tentang Ci4']); **/
      
        //cara 2
        $data['judul']='Tentang Ci4 cara ke 2';
        $data['subjudul']='inilah hasil data yang dikirm dari controller cara ke 2';
        
        
        //cara 3
        /*$data=[
            'judul' => 'kami sedang belajar Ci4',
            'subjudul' => 'inilah hasil data yang dikirim dari controller cara ke 3'
        ];*/

        //cara 4
        /*$data =array(
            'judul' => 'CodeIgniter 4 Tatia',
            'subjudul' => 'Inilah hasil data yang dikirim dari Controller cara ke 4'
        );*/
          return view('welcome_message', $data);
    }

    public function halamandepan(){
        $data =[
            'judul' => 'Jakarta',
            'data1'=> 'IbuKota negara Indonesia',
            'data2'=> 'Ibu Kota Paling Padat Penduduknya'
        ];
        return view('template/header',$x=['negara' => 'Indonesia'])
        .view('template/menu')
        .view('template/content', $data)
        .view('template/footer');
    }

      public function propinsi(){
        $data =[
            'judul' => 'Jakarta',
            'data1'=> 'salah satu 5 kota besar Indonesia',
            'data2'=> 'penduduknya dari berbagai Etnis'
        ];
        return view('template/header',$x=['negara' => 'Indonesia'])
        .view('template/menu')
        .view('template/propinsi', $data)
        .view('template/footer');
    }
}

