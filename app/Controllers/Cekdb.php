<?php

namespace App\Controllers;

class Cekdb extends BaseController
{
    public function index()
    {
        try {
            $db = \Config\Database::connect();
            echo "Koneksi database berhasil!";
        } catch (\Throwable $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
