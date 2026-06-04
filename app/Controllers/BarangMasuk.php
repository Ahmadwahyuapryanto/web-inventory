<?php

namespace App\Controllers;

use App\Models\BarangMasukModel;
use App\Models\BarangModel;
use App\Models\SupplierModel;

class BarangMasuk extends BaseController
{
    protected $barangMasukModel;
    protected $barangModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->barangMasukModel = new BarangMasukModel();
        $this->barangModel      = new BarangModel();
        $this->supplierModel    = new SupplierModel();
    }

    public function index()
    {
        $tanggal_awal  = $this->request->getGet('tanggal_awal') ?? date('Y-m-01');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');

        $data['title']         = 'Riwayat Barang Masuk';
        $data['barang_masuk']  = $this->barangMasukModel->getByDateRange($tanggal_awal, $tanggal_akhir);
        $data['tanggal_awal']  = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        return view('barang_masuk/index', $data);
    }

    public function create()
    {
        $data['title']         = 'Input Barang Masuk';
        $data['barang']        = $this->barangModel->findAll();
        $data['supplier']      = $this->supplierModel->findAll();
        $data['no_transaksi']  = $this->barangMasukModel->generateNoTransaksi();
        return view('barang_masuk/create', $data);
    }

    public function store()
    {
        $rules = [
            'tanggal_masuk' => 'required',
            'id_barang'     => 'required',
            'jumlah'        => 'required|numeric',
            'harga'         => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $jumlah   = (int)$this->request->getPost('jumlah');
        $harga    = (float)$this->request->getPost('harga');
        $idBarang = $this->request->getPost('id_barang');

        // Simpan barang masuk
        $this->barangMasukModel->save([
            'no_transaksi'  => $this->request->getPost('no_transaksi'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'id_supplier'   => $this->request->getPost('id_supplier') ?: null,
            'id_barang'     => $idBarang,
            'jumlah'        => $jumlah,
            'harga'         => $harga,
            'total_harga'   => $jumlah * $harga,
            'keterangan'    => $this->request->getPost('keterangan'),
            'id_user'       => session()->get('id_user'),
        ]);

        // Update stok barang
        $barang = $this->barangModel->find($idBarang);
        $stokBaru = (int)$barang['stok'] + $jumlah;
        $this->barangModel->update($idBarang, ['stok' => $stokBaru]);

        return redirect()->to('/barang-masuk')->with('success', 'Barang masuk berhasil disimpan dan stok diupdate');
    }

    public function cetak($id)
    {
        $data['title'] = 'Faktur Barang Masuk';
        $data['masuk'] = $this->barangMasukModel->getByIdWithRelations($id);
        return view('barang_masuk/cetak', $data);
    }

    public function delete($id)
    {
        $masuk = $this->barangMasukModel->find($id);
        if ($masuk) {
            // Kembalikan stok
            $barang = $this->barangModel->find($masuk['id_barang']);
            $stokBaru = (int)$barang['stok'] - (int)$masuk['jumlah'];
            $this->barangModel->update($masuk['id_barang'], ['stok' => max(0, $stokBaru)]);
        }
        $this->barangMasukModel->delete($id);
        return redirect()->to('/barang-masuk')->with('success', 'Data barang masuk berhasil dihapus dan stok dikembalikan');
    }
}
