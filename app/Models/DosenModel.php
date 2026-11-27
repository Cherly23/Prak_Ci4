<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table = 'dosen';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nidn',
        'nama',
        'prodi'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    public function getAll()
    {
        return $this->findAll();
    }

    public function getDataUrut()
    {
        return $this->db
            ->table('mahasiswa')
            ->orderBy('nama', 'nim')
            ->get()
            ->getResultArray();
    }
}
