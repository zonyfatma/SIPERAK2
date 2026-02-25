<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Guru - SIPERAK</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fc; padding: 2rem; }
        .container { max-width: 800px; margin: auto; background: white; border-radius: 16px; padding: 2rem; box-shadow: 0 6px 16px rgba(0,0,0,0.05); }
        h2 { margin-bottom: 1.5rem; color: #0A2647; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.8rem 1rem; border: 1px solid #e9ecf0; }
        th { background: #0A2647; color: white; text-align: left; }
        tr:nth-child(even) { background: #f1f4f9; }
        .back-link a { text-decoration: none; color: #0A2647; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-link" style="margin-bottom:1rem;">
            <a href="<?= base_url('/siswa') ?>"><i class="bi bi-arrow-left-short"></i> Kembali</a>
        </div>
        <h2>Struktur Guru / Pengurus Perpustakaan</h2>
        <?php if (!empty($guru)): ?>
        <table>
            <thead>
                <tr><th>No</th><th>Nama</th><th>NIP</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach($guru as $i => $g): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= esc($g['nama']) ?></td>
                    <td><?= esc($g['nip']) ?></td>
                    <td><?= esc($g['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>Tidak ada guru aktif terdaftar.</p>
        <?php endif; ?>
    </div>
</body>
</html>