<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        // Pastikan nama file di folder app/Views adalah Mahasiswa_view.php
        return view('Mahasiswa_view');
    }

    public function ambilData()
    {
        $model = new MahasiswaModel();
        // Mengambil semua data dari tabel mahasiswa
        return $this->response->setJSON($model->findAll());
    }

    public function simpan()
    {
        $model = new MahasiswaModel();
        
        // Mengambil data dari form input
        $data = [
            'nim'     => $this->request->getPost('nim'),
            'nama'    => $this->request->getPost('nama'),
            'jurusan' => $this->request->getPost('jurusan'),
        ];
        
        // Validasi sederhana: pastikan data tidak kosong sebelum simpan
        if (empty($data['nim']) || empty($data['nama'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'NIM dan Nama tidak boleh kosong!',
                'token'   => csrf_hash()
            ]);
        }

        // Proses simpan ke database db_uts_pwl_anjani
        if ($model->save($data)) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Data berhasil disimpan',
                'token'   => csrf_hash()
            ]);
        } else {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan ke database',
                'token'   => csrf_hash()
            ]);
        }
    }
}