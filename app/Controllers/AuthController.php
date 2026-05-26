<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    function __construct()
{
    helper('form');
}
public function login()
{
    if ($this->request->getPost()) {
        $username = $this->request->getVar('username');
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $dataUser = ['username' => 'fif', 'password' => '827ccb0eea8a706c4c34a16891f84e7b', 'role' => 'admin', 'email' => 'admin@gmail.com']; // passw 123

        if ($email == $dataUser['email']) {
          if ($username == $dataUser['username']) {
            if (md5($password) == $dataUser['password']) {
                session()->set([
                    'email' => $dataUser['email'],
                    'username' => $dataUser['username'],
                    'role' => $dataUser['role'],
                    'login_time' => date('Y-m-d H:i:s'),
                    'isLoggedIn' => TRUE
                ]);

                return redirect()->to(base_url('/'));
            } else {
                session()->setFlashdata('failed', 'Password Salah');
                return redirect()->back();
            }
          } else {
                session()->setFlashdata('failed', 'Username Tidak Ditemukan');
            return redirect()->back();
          }
        } else {
            session()->setFlashdata('failed', 'Email Tidak Ditemukan');
            return redirect()->back();
        }
    } else {
        return view('v_login');
    }
}
public function logout()
{
    session()->destroy();
    return redirect()->to('login');
}
}
