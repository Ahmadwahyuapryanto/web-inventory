<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->getUserByUsername($username);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Username tidak ditemukan');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah');
        }

        $sessionData = [
            'id_user'    => $user['id_user'],
            'nama_user'  => $user['nama_user'],
            'username'   => $user['username'],
            'role'       => $user['role'],
            'logged_in'  => true,
        ];

        session()->set($sessionData);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['nama_user']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda berhasil logout');
    }

    public function gantiPassword()
    {
        $data['title'] = 'Ganti Password';
        return view('auth/ganti_password', $data);
    }

    public function updatePassword()
    {
        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[6]',
            'konfirmasi'    => 'required|matches[password_baru]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $id        = session()->get('id_user');
        $user      = $userModel->find($id);

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');

        if (!password_verify($passwordLama, $user['password'])) {
            return redirect()->back()->with('error', 'Password lama salah');
        }

        $userModel->update($id, ['password' => password_hash($passwordBaru, PASSWORD_DEFAULT)]);

        return redirect()->to('/ganti-password')->with('success', 'Password berhasil diubah');
    }
}
