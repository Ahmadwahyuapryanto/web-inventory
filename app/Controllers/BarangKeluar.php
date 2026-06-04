<?php

namespace App\Controllers;

use App\Models\BarangKeluarModel;
use App\Models\BarangModel;

class BarangKeluar extends BaseController
{
    protected $barangKeluarModel;
    protected $barangModel;

    public function __construct()
    {
        $this->barangKeluarModel = new BarangKeluarModel();
        $this->barangModel       = new BarangModel();
    }

    public function index()
    {
        $tanggal_awal  = $this->request->getGet('tanggal_awal') ?? date('Y-m-01');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');
        $keyword       = $this->request->getGet('keyword');

        $builder = $this->barangKeluarModel->select('barang_keluar.*, barang.kode_barang, barang.nama_barang, barang.satuan, barang.harga, users.nama_user')
            ->join('barang', 'barang.id_barang = barang_keluar.id_barang', 'left')
            ->join('users', 'users.id_user = barang_keluar.id_user', 'left');

        if ($keyword) {
            $builder->groupStart()
                ->like('barang.nama_barang', $keyword)
                ->orLike('barang.kode_barang', $keyword)
                ->orLike('no_transaksi', $keyword)
                ->orLike('tujuan', $keyword)
                ->groupEnd();
        }

        $data['title']         = 'Riwayat Barang Keluar';
        $data['barang_keluar'] = $builder->where('tanggal_keluar >=', $tanggal_awal)
            ->where('tanggal_keluar <=', $tanggal_akhir)
            ->orderBy('barang_keluar.id_keluar', 'DESC')
            ->findAll();
        $data['tanggal_awal']  = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        $data['keyword']       = $keyword;
        return view('barang_keluar/index', $data);
    }

    public function create()
    {
        $data['title']        = 'Input Barang Keluar';
        $data['barang']       = $this->barangModel->findAll();
        $data['no_transaksi'] = $this->barangKeluarModel->generateNoTransaksi();
        return view('barang_keluar/create', $data);
    }

    public function store()
    {
        $rules = [
            'tanggal_keluar' => 'required',
            'id_barang'      => 'required',
            'jumlah'         => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $jumlah   = (int)$this->request->getPost('jumlah');
        $idBarang = $this->request->getPost('id_barang');

        // Cek stok
        $barang = $this->barangModel->find($idBarang);
        if ((int)$barang['stok'] < $jumlah) {
            return redirect()->back()->withInput()->with('error', 'Stok barang tidak cukup! Stok tersedia: ' . $barang['stok']);
        }

        $this->barangKeluarModel->save([
            'no_transaksi'   => $this->request->getPost('no_transaksi'),
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'id_barang'      => $idBarang,
            'jumlah'         => $jumlah,
            'tujuan'         => $this->request->getPost('tujuan'),
            'penerima'       => $this->request->getPost('penerima'),
            'keterangan'     => $this->request->getPost('keterangan'),
            'id_user'        => session()->get('id_user'),
        ]);

        // Update stok barang (kurangi)
        $stokBaru = (int)$barang['stok'] - $jumlah;
        $this->barangModel->update($idBarang, ['stok' => $stokBaru]);

        return redirect()->to('/barang-keluar')->with('success', 'Barang keluar berhasil disimpan dan stok diupdate');
    }

    public function cetak($id)
    {
        $data['title'] = 'Surat Jalan';
        $data['keluar'] = $this->barangKeluarModel->getByIdWithRelations($id);
        return view('barang_keluar/cetak', $data);
    }

    public function delete($id)
    {
        $keluar = $this->barangKeluarModel->find($id);
        if ($keluar) {
            // Kembalikan stok
            $barang = $this->barangModel->find($keluar['id_barang']);
            $stokBaru = (int)$barang['stok'] + (int)$keluar['jumlah'];
            $this->barangModel->update($keluar['id_barang'], ['stok' => $stokBaru]);
        }
        $this->barangKeluarModel->delete($id);
        return redirect()->to('/barang-keluar')->with('success', 'Data barang keluar berhasil dihapus dan stok dikembalikan');
    }
}
