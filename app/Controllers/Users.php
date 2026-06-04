<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data['title'] = 'Manajemen User';
        $data['users'] = $this->userModel->orderBy('id_user', 'DESC')->findAll();
        return view('users/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah User';
        return view('users/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_user' => 'required',
            'username'  => 'required|is_unique[users.username]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'nama_user' => $this->request->getPost('nama_user'),
            'username'  => $this->request->getPost('username'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'email'     => $this->request->getPost('email'),
            'role'      => $this->request->getPost('role'),
        ]);

        return redirect()->to('/users')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit User';
        $data['user']  = $this->userModel->find($id);
        return view('users/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_user' => 'required',
            'username'  => 'required|is_unique[users.username,id_user,' . $id . ']',
            'role'      => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dataUpdate = [
            'nama_user' => $this->request->getPost('nama_user'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'role'      => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $dataUpdate['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $dataUpdate);

        return redirect()->to('/users')->with('success', 'User berhasil diupdate');
    }

    public function delete($id)
    {
        if ($id == session()->get('id_user')) {
            return redirect()->to('/users')->with('error', 'Tidak bisa menghapus akun sendiri');
        }
        $this->userModel->delete($id);
        return redirect()->to('/users')->with('success', 'User berhasil dihapus');
    }
}
