<?php

namespace App\Models;

use CodeIgniter\Model;

class Kategori_model extends Model
{
    protected $table = 'kategori_event';
    protected $primaryKey = 'id_kategori';
    protected $allowedFields = ['nama_kategori'];
}
