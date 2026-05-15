<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin = $adminModel->verifyPassword($username, $password);

        if ($admin) {
            session()->set([
                'admin_id'        => $admin['id'],
                'admin_name'      => $admin['name'],
                'admin_username'  => $admin['username'],
                'admin_logged_in' => true,
            ]);
            return redirect()->to('/admin')->with('success', 'Selamat datang, ' . $admin['name'] . '!');
        }

        return redirect()->back()->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Berhasil logout.');
    }
}
