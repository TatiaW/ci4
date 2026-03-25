<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class LoginController extends BaseController
{
    public function index()
    {
        helper('form');
        return view('login/register');//
    }

    public function cekdata(){
        helper('form');
        $rules = [
            'username' => 'required|max_length[30]|min_length[10]',
            'password' => 'required|max_length[255]|min_length[10]',
            'passlagi' => 'required|max_length[255]|matches[password]',
            
        ];
        $data = $this->request->getPost(array_keys($rules));
        if (! $this->validateData($data,$rules)) {
            return view('login/register');
        }
        return view('login/success');
    }
}
