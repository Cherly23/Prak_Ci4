<?php

namespace App\Controllers;

use App\Models\MatkulModel;

class Matkul extends BaseController
{
    protected $MatkulModel;

    public function __construct()
    {
        $this->MatkulModel = new MatkulModel();
    }

    // READ: Menampilkan seluruh data
    public function index()
    {
        $data = [
            'title' => 'Data Mata Kuliah',
            'matkul' => $this->MatkulModel->findAll()
        ];

        return view('matkul/index', $data);
    }

    // Menampilkan formulir tambah
    public function create()
    {
        helper('form');

        return view('matkul/create', [
            'title' => 'Tambah Mata Kuliah'
        ]);
    }

    // CREATE: Menyimpan data baru
    public function store()
    {
        $data = [
            'kode' => trim($this->request->getPost('kode') ?? ''),
            'matkul' => trim($this->request->getPost('matkul') ?? ''),
            'sks' => trim($this->request->getPost('sks') ?? '')
        ];

        if (
            $data['kode'] === '' ||
            $data['matkul'] === '' ||
            $data['sks'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->MatkulModel->insert($data);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        helper('form');

        $mkl = $this->MatkulModel->find($id);

        if (!$mkl) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Mata Kuliah tidak ditemukan.'
            );
        }

        return view('matkul/edit', [
            'title' => 'Edit Mata Kuliah',
            'mkl' => $mkl
        ]);
    }

    // UPDATE: Memperbarui data
    public function update($id)
    {
        $mkl = $this->MatkulModel->find($id);

        if (!$mkl) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Mata Kuliah tidak ditemukan.'
            );
        }

        $data = [
            'kode' => trim($this->request->getPost('kode') ?? ''),
            'matkul' => trim($this->request->getPost('matkul') ?? ''),
            'sks' => trim($this->request->getPost('sks') ?? '')
        ];

        if (
            $data['kode'] === '' ||
            $data['matkul'] === '' ||
            $data['sks'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->MatkulModel->update($id, $data);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    // DELETE: Menghapus data
    public function delete($id)
    {
        $mkl = $this->MatkulModel->find($id);

        if (!$mkl) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Mata Kuliah tidak ditemukan.'
            );
        }

        $this->MatkulModel->delete($id);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}
