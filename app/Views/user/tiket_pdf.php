<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        @page {
            margin: 0;
            size: A4;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .ticket-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }

        .ticket {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border-left: 6px solid #A2d5c6;
            position: relative;
        }

        .ticket-header {
            background-color: linear-gradient(135deg, #4a6bff, #6a11cb);
            color: #333;
            padding: 25px;
            text-align: center;
        }

        .ticket-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .ticket-body {
            display: flex;
            padding: 30px;
            position: relative;
        }

        .event-detail-ticket {
            flex: 2;
            padding-right: 30px;
        }

        .ticket-info {
            flex: 1;
            border-left: 2px dashed #e0e0e0;
            padding-left: 30px;
        }

        .qr-code {
            width: 120px;
            height: 120px;
            background: #f5f5f5;
            margin: 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #ddd;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
        }

        .detail-row {
            margin-bottom: 15px;
        }

        .label {
            font-weight: 600;
            color: #666;
            font-size: 14px;
            display: block;
            margin-bottom: 5px;
        }

        .value {
            font-size: 16px;
            color: #333;
        }

        .ticket-footer {
            background: #f9f9f9;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #eee;
        }

        .watermark {
            position: absolute;
            opacity: 0.05;
            font-size: 120px;
            font-weight: bold;
            color: #4a6bff;
            transform: rotate(-30deg);
            top: 30%;
            left: 10%;
            z-index: 0;
            pointer-events: none;
        }

        .barcode {
            font-family: 'Libre Barcode 39 Extended Text', cursive;
            font-size: 24px;
            text-align: center;
            margin-top: 10px;
            letter-spacing: 2px;
        }
    </style>
</head>

<body>
    <div class="ticket-container">
        <div class="ticket">
            <div class="watermark">
                TICKET
            </div>

            <div class="ticket-header">
                <h2><?= $data['nama_event']; ?></h2>
            </div>

            <div class="ticket-body">
                <div class="event-detail-ticket">
                    <div class="detail-row">
                        <span class="label">Tanggal</span>
                        <span class="value"><?= date('d F Y', strtotime($data['tanggal'])); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Waktu</span>
                        <span class="value"><?= substr($data['waktu'], 0, 5) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Lokasi</span>
                        <span class="value"><?= $data['lokasi'] ?></span>
                    </div>
                </div>

                <div class="ticket-info">
                    <div class="detail-row">
                        <span class="label">No. Tiket</span>
                        <span class="value">TKT-<?= str_pad($data['id_pemesanan'], 6, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Nama Pembeli</span>
                        <span class="value"><?= $data['nama_pembeli']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Jumlah Tiket</span>
                        <span class="value"><?= $data['jumlah_tiket']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Total Harga</span>
                        <span class="value">Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Status Pembayaran</span>
                        <span class="value" style="color: <?= $data['status_pembayaran'] == 'success' ? '#28a745' : '#dc3545' ?>;">
                            <?= $data['status_pembayaran']; ?>
                        </span>
                    </div>

                    <div class="qr-code">
                        <?php if (isset($data['qr_code'])): ?>
                            <img src="<?= $data['qr_code'] ?>" alt="QR Code">
                        <?php else: ?>
                            [QR CODE]
                        <?php endif; ?>
                    </div>

                </div>
            </div>

            <div class="ticket-footer">
                <p>• Tiket ini wajib dibawa saat masuk venue •</p>
                <p>Presentasikan QR code untuk scan masuk • Tidak bisa dipindahtangankan</p>
            </div>
        </div>
    </div>
</body>

</html>