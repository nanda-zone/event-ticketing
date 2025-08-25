<?php

namespace App\Models;

use CodeIgniter\Model;

class Pemesanan_model extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    protected $allowedFields = ['id_event', 'id_user', 'jumlah_tiket', 'total_harga', 'status_pembayaran'];

}
