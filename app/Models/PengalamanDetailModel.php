<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanDetailModel extends Model
{
    protected $table = 'pengalaman_detail';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kategori',
        'nama_kegiatan',
        'peran',
        'tahun_mulai',
        'tahun_selesai',
        'deskripsi'
    ];
}
