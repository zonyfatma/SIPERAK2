<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pinjaman - SIPERAK</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
}

/* ================= BACKGROUND SISWA ================= */
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #4e73df, #6f42c1);
    padding: 2rem;
}

/* ================= CONTAINER SISWA ================= */
.container {
    max-width: 1200px;
    margin: auto;
    background: white;
    border-radius: 32px;
    padding: 2.5rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

/* ================= HEADER ================= */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.page-header h2 {
    font-size: 1.9rem;
    font-weight: 600;
    color: #0A2647;
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.page-header h2 i {
    background: #FFD700;
    color: #0A2647;
    padding: 0.7rem;
    border-radius: 18px;
    font-size: 1.6rem;
}

.back-link a {
    background: white;
    padding: 0.6rem 1.6rem;
    border-radius: 40px;
    text-decoration: none;
    font-weight: 500;
    border: 1.5px solid #e6e6e6;
    color: #0A2647;
    transition: 0.2s;
}

.back-link a:hover {
    background: #FFD700;
    border-color: #FFD700;
}

/* ================= SEARCH ================= */
.search-wrapper {
    margin-bottom: 1.5rem;
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.search-wrapper input {
    flex: 1;
    min-width: 200px;
    padding: 0.8rem 1rem;
    border-radius: 30px;
    border: none;
    background: #f1f3f7;
    outline: none;
}

.search-wrapper button {
    padding: 0.8rem 1.6rem;
    border-radius: 30px;
    border: none;
    background: #FFD700;
    color: #0A2647;
    font-weight: 600;
    cursor: pointer;
}

/* ================= TABLE ================= */
.table-wrapper {
    overflow-x: auto;
    border-radius: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

th {
    background: #0A2647;
    color: white;
    padding: 1rem;
    text-align: left;
}

td {
    padding: 1rem;
    border-bottom: 1px solid #eee;
}

tbody tr:hover {
    background: #f4f6ff;
}

/* ================= BADGE ================= */
.badge-status {
    padding: 0.4rem 1rem;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.status-diproses { background: #FFD700; color: #0A2647; }
.status-disetujui { background: #27ae60; color: white; }
.status-ditolak { background: #c0392b; color: white; }
.status-terlambat { background: #e67e22; color: white; }
.status-kembali { background: #16a085; color: white; }

/* ================= EMPTY ================= */
.empty-message {
    text-align: center;
    padding: 3rem;
}

.empty-message a {
    display: inline-block;
    margin-top: 1rem;
    background: #0A2647;
    color: white;
    padding: 0.6rem 2rem;
    border-radius: 40px;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="container">

<div class="page-header">
    <h2><i class="bi bi-journal-bookmark-fill"></i> Riwayat Pinjaman Saya</h2>
    <div class="back-link">
        <a href="<?= base_url('/siswa') ?>">
            <i class="bi bi-arrow-left-short"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<?php if (!empty($pinjaman)) : ?>

<div class="search-wrapper">
    <input type="text" id="tableSearchInput" placeholder="🔍 Cari nama buku...">
    <button onclick="resetTableSearch()">Reset</button>
</div>

<div class="table-wrapper">
<table>
<thead>
<tr>
<th>#</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Jatuh Tempo</th>
<th>Status</th>
</tr>
</thead>
<tbody>

<?php foreach ($pinjaman as $i => $p) : 
$status_lower = strtolower($p['status']);
$statusClass = 'status-diproses';
$icon = 'bi-clock-fill';

if ($status_lower == 'disetujui') {
    $statusClass = 'status-disetujui';
    $icon = 'bi-check-circle-fill';
} elseif ($status_lower == 'ditolak') {
    $statusClass = 'status-ditolak';
    $icon = 'bi-x-circle-fill';
} elseif ($status_lower == 'terlambat') {
    $statusClass = 'status-terlambat';
    $icon = 'bi-exclamation-triangle-fill';
} elseif ($status_lower == 'kembali') {
    $statusClass = 'status-kembali';
    $icon = 'bi-arrow-return-left';
}
?>

<tr data-search="<?= strtolower(esc($p['nama_buku'] ?? 'Buku #'.$p['buku_id'])) ?>">
<td><?= $i+1 ?></td>
<td><strong><?= esc($p['nama_buku'] ?? 'Buku #'.$p['buku_id']) ?></strong></td>
<td><?= esc($p['tanggal_pinjam']) ?></td>
<td><?= !empty($p['tanggal_kembali']) ? esc($p['tanggal_kembali']) : 'Menunggu' ?></td>
<td>
<span class="badge-status <?= $statusClass ?>">
<i class="bi <?= $icon ?>"></i>
<?= esc($p['status']) ?>
</span>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>

<?php else : ?>

<div class="empty-message">
<p>Belum ada riwayat pinjaman.</p>
<a href="<?= base_url('/siswa/peminjaman') ?>">Pinjam Buku Sekarang</a>
</div>

<?php endif; ?>

</div>

<script>
document.getElementById('tableSearchInput').addEventListener('keyup', function() {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll('table tbody tr[data-search]');
    rows.forEach(row => {
        row.style.display = row.dataset.search.includes(keyword) ? '' : 'none';
    });
});

function resetTableSearch() {
    document.getElementById('tableSearchInput').value = '';
    const rows = document.querySelectorAll('table tbody tr[data-search]');
    rows.forEach(row => row.style.display = '');
}
</script>

</body>
</html>