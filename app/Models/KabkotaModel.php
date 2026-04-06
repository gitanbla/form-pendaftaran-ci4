<?php

namespace App\Models;
use CodeIgniter\Model;

class KabkotaModel extends Model
{
    protected $table            = 'kabkota';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['id_provinsi', 'nama_kabkota'];
}