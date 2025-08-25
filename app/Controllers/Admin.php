<?php

namespace App\Controllers;

use App\Models\Event_model;
use App\Models\Pemesanan_model;
use App\Models\User_model;
use App\Models\Kategori_model;
use CodeIgniter\Controller;

class Admin extends Controller
{
    public function dashboard()
    {
        // cek role admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        // load models (statistic summary)
        $eventModel = new Event_model();
        $pemesananModel = new Pemesanan_model();
        $userModel = new User_model();
        $kategoriModel = new Kategori_model();

        // ambil data statistik
        $data['jumlah_event'] = $eventModel->countAllResults();
        $data['total_pemesanan'] = $pemesananModel->countAll();
        $data['jumlah_user'] = $userModel->where('role', 'user')->countAllResults();
        $data['jumlah_kategori'] = $kategoriModel->countAll();

        // ambil pemesanan terbaru 
        $data['pemesanan_terbaru'] = $pemesananModel
            ->select('pemesanan.*, users.nama_lengkap as nama_pembeli, event.nama_event')
            ->join('users', 'users.id_user = pemesanan.id_user')
            ->join('event', 'event.id_event = pemesanan.id_event')
            ->orderBy('pemesanan.id_pemesanan', 'DESC')
            ->limit(10)
            ->findAll();

        return view('admin/dashboard', $data);
    }

    public function kelola_user()
    {
        // load model user
        $userModel = new User_model();

        //Ambil semua data user kecuali admin
        $data['users'] = $userModel->where('role', 'user')->findAll();
        
        return view('admin/kelola_user', $data);
    }

    public function hapus_user($id)
    {
        $userModel = new User_model();
        $userModel->delete($id);

        return redirect()->to('/kelola_user')->with('success', 'User berhasil dihapus');

    }

    public function kelola_kategori()
    {
        // load model kategori event
        $kategoriModel = new Kategori_model();

        //ambil data kategori
        $data['kategori_event'] = $kategoriModel->findAll();

        return view('admin/kelola_kategori', $data);
    }

    public function hapus_kategori($id)
    {
        $kategoriModel = new Kategori_model();
        $kategoriModel->delete($id);

        return redirect()->to('/kelola_kategori')->with('success', 'Kategori berhasil dihapus');
    }

    public function update_kategori($id)
    {
        $kategoriModel = new Kategori_model();
        $kategoriModel->update($id, ['nama_kategori' => $this->request->getPost('nama_kategori')]);

        return redirect()->to('/kelola_kategori')->with('success', 'Kategori berhasil diperbarui');
    }

    public function simpan_kategori()
    {
        $kategoriModel = new Kategori_model();

        $nama = $this->request->getPost('nama_kategori');

        if (!$nama) {
            return redirect()->back()->with('error', 'Nama Kategori wajib diisi.');
        }

        $kategoriModel->insert(['nama_kategori' => $nama]);

        return redirect()->to('/kelola_kategori')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function kelola_event()
    {
        // load models (statistic summary)
        $eventModel = new Event_model();
        $kategoriModel = new Kategori_model();

        // ambil data statistik
        $data['kategori_event'] = $kategoriModel->findAll();
        $data['event'] = $eventModel
            ->select('event.*, kategori_event.nama_kategori')
            ->join('kategori_event', 'kategori_event.id_kategori = event.id_kategori')
            ->findAll();

        return view('admin/kelola_event', $data);
    }

    public function hapus_event($id)
    {
        $eventModel = new Event_model();
        $eventModel->delete($id);

        return redirect()->to('/kelola_event')->with('success', 'Event berhasil dihapus');
    }

    public function update_event($id)
    {
        $eventModel = new Event_model();
        $fileGambar = $this->request->getFile('gambar');

        // Cek apakah upload baru ada
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads/event/', $namaGambar);
        } else {
            // Pakai gambar lama jika tidak upload baru
            $namaGambar = $this->request->getPost('gambar_lama');
        }

        $data = [
            'nama_event' => $this->request->getPost('nama_event'),
            'gambar' => $namaGambar,
            'tanggal' => $this->request->getPost('tanggal'),
            'waktu' => $this->request->getPost('waktu'),
            'lokasi' => $this->request->getPost('lokasi'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'harga' => $this->request->getPost('harga'),
            'id_kategori' => $this->request->getPost('id_kategori'),
        ];

        $eventModel->update($id, $data);

        return redirect()->to('/kelola_event')->with('success', 'Event berhasil diperbarui');
    }

    public function simpan_event()
    {
        $eventModel = new Event_model();

        $fileGambar = $this->request->getFile('gambar');

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName(); // generate nama unik
            $fileGambar->move('uploads/event/', $namaGambar); // simpan ke folder public/uploads/event
        } else {
            $namaGambar = null; // jika tidak upload
        }

        $data = [
            'nama_event' => $this->request->getPost('nama_event'),
            'gambar' => $namaGambar,
            'tanggal' => $this->request->getPost('tanggal'),
            'waktu' => $this->request->getPost('waktu'),
            'lokasi' => $this->request->getPost('lokasi'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'harga' => $this->request->getPost('harga'),
            'id_kategori' => $this->request->getPost('id_kategori'),
        ];

        $eventModel->insert($data);

        return redirect()->to('/kelola_event')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function kelola_pemesanan()
    {
        $pemesananModel = new Pemesanan_model();

        $data['pemesanan'] = $pemesananModel
            ->select('pemesanan.*, users.nama_lengkap as nama_pembeli, event.nama_event')
            ->join('users', 'users.id_user = pemesanan.id_user')
            ->join('event', 'event.id_event = pemesanan.id_event')
            ->orderBy('pemesanan.id_pemesanan', 'DESC')
            ->findAll();

        return view('admin/kelola_pemesanan', $data);
    }

    public function ubah_status_pembayaran($id)
    {
        $status = $this->request->getPost('status_pembayaran');

        $model = new Pemesanan_model();
        $model->update($id, ['status_pembayaran' => $status]);

        return redirect()->to('/kelola_pemesanan')->with('success', 'Status pembayaran diperbarui');
    }

    public function hapus_pemesanan($id)
    {
        $pemesananModel = new Pemesanan_model();
        $pemesananModel->delete($id);

        return redirect()->to('/kelola_pemesanan')->with('success', 'Pemesanan berhasil dihapus');
    }
}
