<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data['title']    = 'Kategori Barang';
        $data['kategori'] = $this->kategoriModel->orderBy('id_kategori', 'DESC')->findAll();
        return view('kategori/index', $data);
    }

    public function store()
    {
        $rules = ['nama_kategori' => 'required'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kategoriModel->save(['nama_kategori' => $this->request->getPost('nama_kategori')]);
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update($id)
    {
        $rules = ['nama_kategori' => 'required'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kategoriModel->update($id, ['nama_kategori' => $this->request->getPost('nama_kategori')]);
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil diupdate');
    }

    public function delete($id)
    {
        $this->kategoriModel->delete($id);
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil dihapus');
    }
}
