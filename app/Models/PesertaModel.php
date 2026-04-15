<?php
namespace App\Models;
use CodeIgniter\Model;

class PesertaModel extends Model {
    protected $table      = 'peserta';
    protected $primaryKey = 'id';
    // Daftarkan semua kolom yang boleh diisi (mass assignment)
    protected $allowedFields = ['nama', 'tempat', 'tanggal', 'agama', 'alamat', 'provinsi', 'kabupaten', 'telp', 'jk', 'hobi'];
}