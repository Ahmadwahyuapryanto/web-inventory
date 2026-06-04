<?php

namespace App\Controllers;

use App\Models\ReturModel;
use App\Models\BarangModel;

class Retur extends BaseController
{
    protected $returModel;
    protected $barangModel;

    public function __construct()
    {
        $this->returModel  = new ReturModel();
        $this->barangModel = new BarangModel();
    }

    public function index()
    {
        $tanggal_awal  = $this->request->getGet('tanggal_awal') ?? date('Y-m-01');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');

        $data['title']         = 'Data Retur Barang';
        $data['retur']         = $this->returModel->getByDateRange($tanggal_awal, $tanggal_akhir);
        $data['tanggal_awal']  = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        return view('retur/index', $data);
    }

    public function create()
    {
        $data['title']    = 'Input Retur Barang';
        $data['barang']   = $this->barangModel->findAll();
        $data['no_retur'] = $this->returModel->generateNoRetur();
        return view('retur/create', $data);
    }

    public function store()
    {
        $rules = [
            'tanggal_retur' => 'required',
            'id_barang'     => 'required',
            'jumlah_retur'  => 'required|numeric',
            'jenis_retur'   => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $jumlahRetur = (int)$this->request->getPost('jumlah_retur');
        $idBarang    = $this->request->getPost('id_barang');
        $jenisRetur  = $this->request->getPost('jenis_retur');

        $this->returModel->save([
            'no_retur'      => $this->request->getPost('no_retur'),
            'tanggal_retur' => $this->request->getPost('tanggal_retur'),
            'id_barang'     => $idBarang,
            'jumlah_retur'  => $jumlahRetur,
            'jenis_retur'   => $jenisRetur,
            'keterangan'    => $this->request->getPost('keterangan'),
            'id_user'       => session()->get('id_user'),
        ]);

        $barang = $this->barangModel->find($idBarang);
        if ($jenisRetur == 'masuk') {
            $stokBaru = (int)$barang['stok'] + $jumlahRetur;
        } else {
            $stokBaru = (int)$barang['stok'] - $jumlahRetur;
        }
        $this->barangModel->update($idBarang, ['stok' => max(0, $stokBaru)]);

        return redirect()->to('/retur')->with('success', 'Data retur berhasil disimpan dan stok diupdate');
    }

    public function edit($id)
    {
        $data['title']  = 'Edit Retur';
        $data['retur']  = $this->returModel->find($id);
        $data['barang'] = $this->barangModel->findAll();
        return view('retur/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'tanggal_retur' => 'required',
            'id_barang'     => 'required',
            'jumlah_retur'  => 'required|numeric',
            'jenis_retur'   => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $returLama  = $this->returModel->find($id);
        $barangLama = $this->barangModel->find($returLama['id_barang']);

        if ($returLama['jenis_retur'] == 'masuk') {
            $stokKoreksi = (int)$barangLama['stok'] - (int)$returLama['jumlah_retur'];
        } else {
            $stokKoreksi = (int)$barangLama['stok'] + (int)$returLama['jumlah_retur'];
        }
        $this->barangModel->update($returLama['id_barang'], ['stok' => max(0, $stokKoreksi)]);

        $jumlahRetur = (int)$this->request->getPost('jumlah_retur');
        $idBarang    = $this->request->getPost('id_barang');
        $jenisRetur  = $this->request->getPost('jenis_retur');
        $barangBaru  = $this->barangModel->find($idBarang);

        if ($jenisRetur == 'masuk') {
            $stokAkhir = (int)$barangBaru['stok'] + $jumlahRetur;
        } else {
            $stokAkhir = (int)$barangBaru['stok'] - $jumlahRetur;
        }
        $this->barangModel->update($idBarang, ['stok' => max(0, $stokAkhir)]);

        $this->returModel->update($id, [
            'tanggal_retur' => $this->request->getPost('tanggal_retur'),
            'id_barang'     => $idBarang,
            'jumlah_retur'  => $jumlahRetur,
            'jenis_retur'   => $jenisRetur,
            'keterangan'    => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/retur')->with('success', 'Data retur berhasil diupdate');
    }

    public function delete($id)
    {
        $retur = $this->returModel->find($id);
        if ($retur) {
            $barang = $this->barangModel->find($retur['id_barang']);
            if ($retur['jenis_retur'] == 'masuk') {
                $stokBaru = (int)$barang['stok'] - (int)$retur['jumlah_retur'];
            } else {
                $stokBaru = (int)$barang['stok'] + (int)$retur['jumlah_retur'];
            }
            $this->barangModel->update($retur['id_barang'], ['stok' => max(0, $stokBaru)]);
        }
        $this->returModel->delete($id);
        return redirect()->to('/retur')->with('success', 'Data retur berhasil dihapus dan stok dikoreksi');
    }

    public function cetak($id)
    {
        $data['title'] = 'Bukti Retur Barang';
        $data['retur'] = $this->returModel->getByIdWithRelations($id);
        return view('retur/cetak', $data);
    }
}
