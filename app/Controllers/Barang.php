<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;

class Barang extends BaseController
{
    protected $barangModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->barangModel  = new BarangModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        if ($keyword) {
            $data['barang'] = $this->barangModel->searchBarang($keyword);
        } else {
            $data['barang'] = $this->barangModel->getBarangWithKategori();
        }
        $data['title']   = 'Manajemen Data Barang';
        $data['keyword'] = $keyword;
        return view('barang/index', $data);
    }

    public function create()
    {
        $data['title']       = 'Tambah Data Barang';
        $data['kategori']    = $this->kategoriModel->findAll();
        $data['kode_barang'] = $this->barangModel->generateKode();
        return view('barang/create', $data);
    }

    public function store()
    {
        $rules = [
            'kode_barang'  => 'required|is_unique[barang.kode_barang]',
            'nama_barang'  => 'required',
            'satuan'       => 'required',
            'harga'        => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->save([
            'kode_barang'  => $this->request->getPost('kode_barang'),
            'nama_barang'  => $this->request->getPost('nama_barang'),
            'id_kategori'  => $this->request->getPost('id_kategori') ?: null,
            'jenis_barang' => $this->request->getPost('jenis_barang'),
            'harga'        => $this->request->getPost('harga'),
            'satuan'       => $this->request->getPost('satuan'),
            'stok'         => $this->request->getPost('stok') ?: 0,
            'stok_minimum' => $this->request->getPost('stok_minimum') ?: 0,
            'deskripsi'    => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/barang')->with('success', 'Data barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['title']    = 'Edit Data Barang';
        $data['barang']   = $this->barangModel->find($id);
        $data['kategori'] = $this->kategoriModel->findAll();
        return view('barang/edit', $data);
    }

    public function update($id)
    {
        $barang = $this->barangModel->find($id);
        $rules = [
            'kode_barang'  => 'required|is_unique[barang.kode_barang,id_barang,' . $id . ']',
            'nama_barang'  => 'required',
            'satuan'       => 'required',
            'harga'        => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->update($id, [
            'kode_barang'  => $this->request->getPost('kode_barang'),
            'nama_barang'  => $this->request->getPost('nama_barang'),
            'id_kategori'  => $this->request->getPost('id_kategori') ?: null,
            'jenis_barang' => $this->request->getPost('jenis_barang'),
            'harga'        => $this->request->getPost('harga'),
            'satuan'       => $this->request->getPost('satuan'),
            'stok'         => $this->request->getPost('stok') ?: 0,
            'stok_minimum' => $this->request->getPost('stok_minimum') ?: 0,
            'deskripsi'    => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/barang')->with('success', 'Data barang berhasil diupdate');
    }

    public function delete($id)
    {
        $this->barangModel->delete($id);
        return redirect()->to('/barang')->with('success', 'Data barang berhasil dihapus');
    }

    public function detail($id)
    {
        $barang = $this->barangModel->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
            ->where('barang.id_barang', $id)
            ->first();

        $data['title']  = 'Detail Barang';
        $data['barang'] = $barang;
        return view('barang/detail', $data);
    }
}
