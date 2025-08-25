<?php

namespace App\Models;

use CodeIgniter\Model;

class Event_model extends Model
{
    protected $table = 'event';
    protected $primaryKey = 'id_event';
    protected $allowedFields = ['nama_event', 'gambar', 'tanggal', 'waktu', 'lokasi', 'kapasitas', 'harga', 'id_kategori', 'terjual'];
}
