<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function proses()
    {
        $model = new AdminModel();

        $username = $this->request->getPost('username');
        $password = md5($this->request->getPost('password'));

        $admin = $model->where('username', $username)
                       ->where('password', $password)
                       ->first();

        if ($admin) {
            session()->set([
                'login' => true,
                'username' => $admin['username']
            ]);

            return redirect()->to('/pasien');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}