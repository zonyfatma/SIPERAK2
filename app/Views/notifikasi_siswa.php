<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifikasi - SIPERAK</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6fb;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 900px;
    margin: 0 auto;
}

.back-link {
    margin-bottom: 20px;
}

.back-link a {
    color: #1e3c72;
    text-decoration: none;
    font-weight: 500;
}

.back-link a:hover {
    text-decoration: underline;
}

h2 {
    color: #1e3c72;
    margin-bottom: 25px;
}

.notification-item {
    background: white;
    border-left: 5px solid;
    padding: 16px;
    margin-bottom: 12px;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    display: flex;
    gap: 16px;
    transition: all 0.3s;
}

.notification-item:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.notification-item.disetujui {
    border-left-color: #27ae60;
    background: #f0fdf4;
}

.notification-item.ditolak {
    border-left-color: #c0392b;
    background: #fef2f2;
}

.notification-item.terlambat {
    border-left-color: #e67e22;
    background: #fffbf0;
}

.notification-item.kembali {
    border-left-color: #16a085;
    background: #f0fdf9;
}

.notification-item.diproses {
    border-left-color: #f39c12;
    background: #fffef0;
}

.notif-icon {
    font-size: 32px;
    min-width: 40px;
    display: flex;
    align-items: center;
}

.notif-content {
    flex: 1;
}

.notif-title {
    font-weight: 600;
    color: #333;
    margin-bottom: 6px;
    font-size: 15px;
}

.notif-meta {
    font-size: 13px;
    color: #666;
    margin-bottom: 8px;
}

.notif-status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

.status-disetujui {
    background: #27ae60;
}

.status-ditolak {
    background: #c0392b;
}

.status-terlambat {
    background: #e67e22;
}

.status-kembali {
    background: #16a085;
}

.status-diproses {
    background: #f39c12;
}

.empty {
    text-align: center;
    padding: 40px;
    color: #999;
}

.empty-icon {
    font-size: 48px;
    margin-bottom: 12px;
}
</style>
</head>
<body>

<div class="container">
    <div class="back-link">
        <a href="<?= base_url('/siswa') ?>">◀ Kembali ke Dashboard</a>
    </div>

    <h2>📬 Notifikasi Peminjaman</h2>

    <?php if (empty($notifikasi)) : ?>
        <div class="empty">
            <div class="empty-icon">📭</div>
            <p>Tidak ada notifikasi peminjaman.</p>
        </div>
    <?php else : ?>
        <?php foreach ($notifikasi as $notif) : ?>
            <?php
                $status_lower = strtolower($notif['status']);
                $icon = '📚';
                $class = $status_lower;
                
                if ($status_lower == 'disetujui') {
                    $icon = '✅';
                } elseif ($status_lower == 'ditolak') {
                    $icon = '❌';
                } elseif ($status_lower == 'terlambat') {
                    $icon = '⚠️';
                } elseif ($status_lower == 'kembali') {
                    $icon = '🔄';
                } elseif ($status_lower == 'diproses') {
                    $icon = '⏳';
                }
            ?>
            <div class="notification-item <?= $class ?>">
                <div class="notif-icon"><?= $icon ?></div>
                <div class="notif-content">
                    <div class="notif-title"><?= esc($notif['nama_buku']) ?></div>
                    <div class="notif-meta">
                        Tanggal Pinjam: <?= esc($notif['tanggal_pinjam']) ?><br>
                        <?php if ($notif['tanggal_kembali']) : ?>
                            Jatuh Tempo: <?= esc($notif['tanggal_kembali']) ?>
                        <?php endif; ?>
                    </div>
                    <span class="notif-status status-<?= $status_lower ?>">
                        <?= esc($notif['status']) ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
