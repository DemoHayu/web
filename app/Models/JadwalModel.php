<?php namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['tanggal', 'waktu_mulai', 'waktu_selesai', 'status', 'keterangan', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}