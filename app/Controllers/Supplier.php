<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class Supplier extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        if ($keyword) {
            $data['supplier'] = $this->supplierModel->searchSupplier($keyword);
        } else {
            $data['supplier'] = $this->supplierModel->orderBy('id_supplier', 'DESC')->findAll();
        }
        $data['title']   = 'Manajemen Supplier';
        $data['keyword'] = $keyword;
        return view('supplier/index', $data);
    }

    public function create()
    {
        $data['title']         = 'Tambah Supplier';
        $data['kode_supplier'] = $this->supplierModel->generateKode();
        return view('supplier/create', $data);
    }

    public function store()
    {
        $rules = [
            'kode_supplier' => 'required|is_unique[supplier.kode_supplier]',
            'nama_supplier' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->supplierModel->save([
            'kode_supplier' => $this->request->getPost('kode_supplier'),
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'alamat'        => $this->request->getPost('alamat'),
            'no_telp'       => $this->request->getPost('no_telp'),
            'email'         => $this->request->getPost('email'),
            'keterangan'    => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Data supplier berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['title']    = 'Edit Supplier';
        $data['supplier'] = $this->supplierModel->find($id);
        return view('supplier/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'kode_supplier' => 'required|is_unique[supplier.kode_supplier,id_supplier,' . $id . ']',
            'nama_supplier' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->supplierModel->update($id, [
            'kode_supplier' => $this->request->getPost('kode_supplier'),
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'alamat'        => $this->request->getPost('alamat'),
            'no_telp'       => $this->request->getPost('no_telp'),
            'email'         => $this->request->getPost('email'),
            'keterangan'    => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Data supplier berhasil diupdate');
    }

    public function delete($id)
    {
        $this->supplierModel->delete($id);
        return redirect()->to('/supplier')->with('success', 'Data supplier berhasil dihapus');
    }
}
