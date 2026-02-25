<?php
// filepath: app/Views/notifikasi_guru.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - SIPERAK Guru</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
        }

        body {
            background: linear-gradient(145deg, #f8fafc 0%, #eef2f6 100%);
            min-height: 100vh;
            padding: 2rem 1.5rem;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 32px;
            box-shadow: 0 20px 40px -12px rgba(0, 20, 50, 0.25);
            padding: 2rem;
            border: 1px solid rgba(255, 215, 0, 0.15);
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h2 {
            font-size: 2rem;
            font-weight: 600;
            background: linear-gradient(135deg, #0A2647, #1e3c72);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-header h2 i {
            background: #FFD700;
            color: #0A2647;
            padding: 0.6rem;
            border-radius: 18px;
            font-size: 1.6rem;
            -webkit-text-fill-color: #0A2647;
            box-shadow: 0 6px 12px rgba(255, 215, 0, 0.3);
        }

        .back-link a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: white;
            color: #0A2647;
            text-decoration: none;
            font-weight: 500;
            padding: 0.6rem 1.4rem;
            border-radius: 40px;
            border: 1.5px solid rgba(10, 38, 71, 0.1);
            transition: all 0.2s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.02);
        }

        .back-link a:hover {
            border-color: #FFD700;
            background: #FFD700;
            color: #0A2647;
            transform: translateX(-4px);
            box-shadow: 0 12px 20px -10px #FFD700;
        }

        .notif-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .notif-card:hover {
            transform: translateX(4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .notif-card.status-disetujui {
            border-left-color: #27ae60;
            background: rgba(39, 174, 96, 0.05);
        }

        .notif-card.status-ditolak {
            border-left-color: #c0392b;
            background: rgba(192, 57, 43, 0.05);
        }

        .notif-card.status-terlambat {
            border-left-color: #e67e22;
            background: rgba(230, 126, 34, 0.05);
        }

        .notif-card.status-kembali {
            border-left-color: #16a085;
            background: rgba(22, 160, 133, 0.05);
        }

        .notif-icon {
            font-size: 2rem;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 215, 0, 0.15);
            color: #FFD700;
        }

        .notif-content {
            flex: 1;
        }

        .notif-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #0A2647;
            margin-bottom: 0.3rem;
        }

        .notif-meta {
            font-size: 0.9rem;
            color: #6c757d;
            display: flex;
            gap: 1rem;
        }

        .notif-meta span {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .notif-badge {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }

        .badge-disetujui {
            background: #27ae60;
            color: white;
        }

        .badge-ditolak {
            background: #c0392b;
            color: white;
        }

        .badge-terlambat {
            background: #e67e22;
            color: white;
        }

        .badge-kembali {
            background: #16a085;
            color: white;
        }

        .empty-message {
            text-align: center;
            padding: 3rem 2rem;
            color: #5a6a7e;
            font-size: 1.1rem;
            background: #f9fcff;
            border-radius: 30px;
            margin-top: 2rem;
        }

        .empty-message i {
            font-size: 3rem;
            color: #FFD700;
            opacity: 0.5;
            margin-bottom: 1rem;
        }

        @media (max-width: 600px) {
            body { padding: 1rem; }
            .container { padding: 1.5rem; }
            .page-header h2 { font-size: 1.6rem; }
            .notif-card {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="page-header">
        <h2>
            <i class="bi bi-bell-fill"></i>
            Notifikasi Peminjaman
        </h2>
        <div class="back-link">
            <a href="<?= base_url('/guru') ?>">
                <i class="bi bi-arrow-left-short"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <?php if (!empty($notifikasi)) : ?>
        <?php foreach ($notifikasi as $notif) :
            $status_lower = strtolower($notif['status']);
            $cardClass = 'status-disetujui';
            $icon = 'bi-check-circle-fill';
            $badgeClass = 'badge-disetujui';

            if ($status_lower == 'ditolak') {
                $cardClass = 'status-ditolak';
                $icon = 'bi-x-circle-fill';
                $badgeClass = 'badge-ditolak';
            } elseif ($status_lower == 'terlambat') {
                $cardClass = 'status-terlambat';
                $icon = 'bi-exclamation-triangle-fill';
                $badgeClass = 'badge-terlambat';
            } elseif ($status_lower == 'kembali') {
                $cardClass = 'status-kembali';
                $icon = 'bi-arrow-return-left';
                $badgeClass = 'badge-kembali';
            }
        ?>
        <div class="notif-card <?= $cardClass ?>">
            <div class="notif-icon">
                <i class="bi <?= $icon ?>"></i>
            </div>
            <div class="notif-content">
                <div class="notif-title">
                    <?= esc($notif['nama_buku'] ?? 'Buku tidak ditemukan') ?>
                </div>
                <div class="notif-meta">
                    <span>
                        <i class="bi bi-calendar"></i>
                        <?= esc($notif['tanggal_pinjam']) ?>
                    </span>
                    <?php if (!empty($notif['tanggal_kembali'])) : ?>
                    <span>
                        <i class="bi bi-hourglass-end"></i>
                        <?= esc($notif['tanggal_kembali']) ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
            <span class="notif-badge <?= $badgeClass ?>">
                <?= esc($notif['status']) ?>
            </span>
        </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="empty-message">
            <i class="bi bi-emoji-sunglasses"></i>
            <p>Tidak ada notifikasi.</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
