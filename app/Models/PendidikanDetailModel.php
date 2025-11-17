<?php

namespace App\Models;

use CodeIgniter\Model;

class PendidikanDetailModel extends Model
{
    protected $table = 'pendidikan_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'jenjang',
        'instansi',
        'tahun_mulai',
        'tahun_selesai',
        'keterangan',
        'ipk'
    ];
}
