<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Daftar Peminjaman</title>
<style>
    body{font-family:Arial, Helvetica, sans-serif;font-size:12px;color:#111}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #ccc;padding:6px;text-align:left}
    th{background:#f0f0f0}
</style>
</head>
<body>
    <h2>Daftar Peminjaman</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>NIS / NIP</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($peminjaman)) : ?>
                <?php foreach ($peminjaman as $i => $p): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= esc($p['nama'] ?? '-') ?></td>
                    <td><?= esc($p['nis']) ?></td>
                    <td><?= esc($p['nama_buku']) ?></td>
                    <td><?= esc($p['tanggal_pinjam']) ?></td>
                    <td><?= esc($p['tanggal_kembali'] ?? '-') ?></td>
                    <td><?= esc($p['status']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7">Tidak ada data peminjaman.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>