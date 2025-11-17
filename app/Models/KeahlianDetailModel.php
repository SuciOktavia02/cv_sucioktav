<?php

namespace App\Models;
use CodeIgniter\Model;

class KeahlianDetailModel extends Model
{
    protected $table = 'keahlian_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kategori', 'nama_skill', 'level', 'persen', 'deskripsi'];
}
