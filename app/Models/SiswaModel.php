<?php

namespace App\Models;
use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'kuliah';
    protected $primaryKey       = 'id';
    
    protected $allowedFields    = [
        'nama', 'tempatlahir', 'tanggallahir', 'agama', 
        'alamat', 'provinsi', 'kabkota', 'telepon', 'jk', 'hobi'
    ];

    public function getSiswaLengkap($id = false)
    {
        if ($id === false) {
            return $this->select('kuliah.*, provinsi.nama_provinsi, kabkota.nama_kabkota')
                        ->join('provinsi', 'CAST(kuliah.provinsi AS VARCHAR) = CAST(provinsi.id AS VARCHAR)', 'left', false)
                        ->join('kabkota', 'CAST(kuliah.kabkota AS VARCHAR) = CAST(kabkota.id AS VARCHAR)', 'left', false)
                        ->orderBy('kuliah.id', 'ASC')
                        ->findAll();
        }

        return $this->where('kuliah.id', $id)->first();
    }

} 