<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    // Nama tabel di database
    protected $table      = 'mahasiswa';
    
    // Primary key tabel
    protected $primaryKey = 'id';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $allowedFields = ['nim', 'nama', 'jurusan'];

    /** * REKOMENDASI: 
     * Karena Anda tidak memiliki kolom updated_at, sebaiknya useTimestamps di-set false.
     * CodeIgniter akan otomatis mengisi created_at via database DEFAULT current_timestamp() 
     * yang sudah ada di struktur SQL Anda.
     */
    protected $useTimestamps = false; 
}