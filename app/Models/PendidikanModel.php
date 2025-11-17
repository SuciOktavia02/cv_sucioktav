<?php
namespace App\Models;
use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table = 'pendidikan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'jenjang',
        'nama_instansi',
        'tahun_mulai',
        'tahun_selesai',
        'ipk',
        'deskripsi'
    ];
}
