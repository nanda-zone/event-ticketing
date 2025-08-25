<?php

namespace App\Controllers;

use App\Models\Pemesanan_model;
use App\Models\User_model;
use CodeIgniter\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class User extends Controller
{
    public function beranda()
    {
        //cek role user
        if (session()->get('role') !== 'user') {
            return redirect()->to(base_url('login'));
        }

        $eventModel = new \App\Models\Event_model();
        $data['event'] = $eventModel->findAll();

        $kategoriModel = new \App\Models\Kategori_model();
        $data['kategori_event'] = $kategoriModel->findAll();

        return view('user/beranda', $data);
    }

    public function event()
    {
        $eventModel = new \App\Models\Event_model();
        $data['event'] = $eventModel->findAll();

        $data['event'] = $eventModel
            ->select('event.*, kategori_event.nama_kategori')
            ->join('kategori_event', 'kategori_event.id_kategori = event.id_kategori')
            ->findAll();

        return view('user/event', $data);
    }


    public function detail_event($id)
    {
        $eventModel = new \App\Models\Event_model();
        $kategoriModel = new \App\Models\Kategori_model();

        $data['event'] = $eventModel
            ->select('event.*, kategori_event.nama_kategori')
            ->join('kategori_event', 'kategori_event.id_kategori = event.id_kategori')
            ->find($id);

        if (!$data['event']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Event tidak ditemukan");
        }

        return view('user/detail_event', $data);
    }


    public function simpan_pemesanan()
    {
        $pemesananModel = new \App\Models\Pemesanan_model();
        $eventModel = new \App\Models\Event_model();

        $id_user = session()->get('id_user');
        $id_event = $this->request->getPost('id_event');
        $jumlah_tiket = $this->request->getPost('jumlah_tiket');

        $event = $eventModel->find($id_event);
        if (!$event) {
            return redirect()->back()->with('error', 'Event tidak ditemukan.');
        }

        $total_harga = $event['harga'] * $jumlah_tiket;

        $data = [
            'id_user'       => $id_user,
            'id_event'      => $id_event,
            'jumlah_tiket'  => $jumlah_tiket,
            'total_harga'   => $total_harga,
            'status_pembayaran'        => 'pending',
        ];

        $pemesananModel->insert($data);

        // Validasi kapasitas
        $event = $eventModel->find($id_event);
        if ($event['terjual'] + $jumlah_tiket > $event['kapasitas']) {
            return redirect()->back()->with('error', 'Jumlah tiket melebihi kapasitas.');
        }

        // Tambah jumlah terjual
        $eventModel->update($id_event, [
            'terjual' => $event['terjual'] + $jumlah_tiket
        ]);

        return redirect()->back()->with('success', 'Pemesanan berhasil dilakukan.');
    }

    public function riwayat()
    {
        $id_user = session()->get('id_user');
        $pemesananModel = new Pemesanan_model();

        $riwayat = $pemesananModel
            ->select('pemesanan.*, event.nama_event, event.tanggal')
            ->join('event', 'event.id_event = pemesanan.id_event')
            ->where('pemesanan.id_user', $id_user)
            ->orderBy('pemesanan.id_pemesanan', 'DESC')
            ->findAll();

        return view('user/riwayat', ['riwayat' => $riwayat]);
    }

    public function download($id_pemesanan)
    {
        $pemesananModel = new \App\Models\Pemesanan_model();
        $data = $pemesananModel
            ->select('pemesanan.*, users.nama_lengkap as nama_pembeli, event.nama_event, event.tanggal, event.waktu, event.lokasi')
            ->join('users', 'users.id_user = pemesanan.id_user')
            ->join('event', 'event.id_event = pemesanan.id_event')
            ->where('pemesanan.id_pemesanan', $id_pemesanan)
            ->where('pemesanan.status_pembayaran', 'success')
            ->first();

        if (!$data) {
            return redirect()->back()->with('error', 'Tiket tidak ditemukan atau belum dibayar.');
        }

        // Generate QR Code
        $qrCode = new QrCode((string)$id_pemesanan); // Convert ke string
        $writer = new PngWriter();
        $qrResult = $writer->write($qrCode);
        $data['qr_code'] = $qrResult->getDataUri();
        $data['kode_tiket'] = 'TKT-' . str_pad($id_pemesanan, 6, '0', STR_PAD_LEFT); // Format kode tiket

        $html = view('user/tiket_pdf', ['data' => $data]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0, 0, 600, 800], 'portrait'); // Ukuran custom untuk tiket
        $dompdf->render();
        $dompdf->stream("tiket_{$data['id_pemesanan']}.pdf", ['Attachment' => true]);
    }

    public function profil()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
        $id_user = $session->get('id_user'); // Pastikan sudah login

        $model = new User_model();
        $data['users'] = $model->find($id_user);

        return view('user/profil', $data);
    }

    public function updateProfil()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
        $id_user = $session->get('id_user');
        $model = new User_model();

        // Validasi sederhana (bisa ditambahkan validasi CI4 bawaan)
        $nama_lengkap = $this->request->getPost('nama_lengkap');
        $email = $this->request->getPost('email');

        $model->update($id_user, [
            'nama_lengkap' => $nama_lengkap,
            'email' => $email
        ]);

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui!');
    }
} 