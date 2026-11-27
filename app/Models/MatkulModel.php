<?php

namespace App\Models;

use CodeIgniter\Model;

class MatkulModel extends Model
{
    protected $table = 'matkul';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kode',
        'matkul',
        'sks'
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
            ->table('matkul')
            ->orderBy('matkul', 'kode')
            ->get()
            ->getResultArray();
    }
}
