<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjaman Saya - SIPERAK</title>
    <!-- Bootstrap Icons (untuk ikon) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg, #5f72ff, #9b23ea);
    min-height: 100vh;
    padding: 2rem;
}

.container {
    max-width: 1200px;
    margin: auto;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    color: white;
    flex-wrap: wrap;
    gap: 1rem;
}

.page-header h2 {
    font-size: 2rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-header h2 i {
    font-size: 1.8rem;
}

.back-link a {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: 30px;
    text-decoration: none;
    transition: 0.3s;
}

.back-link a:hover {
    background: white;
    color: #5f72ff;
}

/* Flash Message */
.flash-success {
    background: #27ae60;
    color: white;
    padding: 1rem;
    border-radius: 15px;
    margin-bottom: 1.5rem;
}

.flash-error {
    background: #e74c3c;
    color: white;
    padding: 1rem;
    border-radius: 15px;
    margin-bottom: 1.5rem;
}

/* Search */
.search-wrapper {
    margin-bottom: 1.5rem;
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.search-wrapper input {
    flex: 1;
    padding: 0.8rem 1rem;
    border-radius: 30px;
    border: none;
    outline: none;
}

.search-wrapper button {
    padding: 0.8rem 1.5rem;
    border-radius: 30px;
    border: none;
    background: white;
    color: #5f72ff;
    font-weight: 600;
    cursor: pointer;
}

/* Table */
.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

th {
    background: #5f72ff;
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

/* Badge Status */
.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    color: white;
}

.status-diproses { background: #f39c12; }
.status-disetujui { background: #27ae60; }
.status-ditolak { background: #c0392b; }
.status-terlambat { background: #e74c3c; }
.status-kembali { background: #16a085; }

/* Nomor */
.nomor {
    font-weight: 600;
}

/* Empty */
.empty-message {
    background: white;
    padding: 3rem;
    text-align: center;
    border-radius: 20px;
}

.empty-message a {
    display: inline-block;
    margin-top: 1rem;
    background: #5f72ff;
    color: white;
    padding: 0.6rem 2rem;
    border-radius: 30px;
    text-decoration: none;
}
</style>
</head>
<body>
<div class="container">
    <div class="page-header">
        <h2>
            <i class="bi bi-journal-bookmark-fill"></i> 
            Riwayat Pinjaman Saya
        </h2>
        <div class="back-link">
            <a href="<?= base_url('/guru') ?>">
                <i class="bi bi-arrow-left-short"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
    <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-check-circle-fill" style="font-size: 1.5rem;"></i>
        <span><?= session()->getFlashdata('success') ?></span>
    </div>
<?php elseif (session()->getFlashdata('error')) : ?>
    <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem;"></i>
        <span><?= session()->getFlashdata('error') ?></span>
    </div>
<?php endif; ?>


    <?php if (!empty($pinjaman)) : ?>
       <div class="search-wrapper">
            <input 
                type="text" 
                id="tableSearchInput" 
                placeholder="🔍 Cari nama buku..."
                style="flex: 1; min-width: 200px; padding: 0.8rem 1rem; border-radius: 8px; border: 1.5px solid #E9ECF0; outline: none; font-size: 0.95rem; transition: all 0.2s;"
            >
            <button onclick="resetTableSearch()" style="padding: 0.8rem 1.6rem; border-radius: 8px; border: none; background: #FFD700; color: #0A2647; cursor: pointer; font-weight: 600; transition: 0.2s;">🔄 Reset</button>
        </div>
        <div class="table-responsive">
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
                    // Tentukan kelas status
                    $statusClass = 'status-diproses'; // default
                    $icon = 'bi-hourglass-split';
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
                    } elseif ($status_lower == 'diproses') {
                        $statusClass = 'status-diproses';
                        $icon = 'bi-clock-fill';
                    }
                    // Cek jika seharusnya terlambat (disetujui tapi melewati tanggal kembali)
                    if ($p['tanggal_kembali'] && $p['tanggal_kembali'] < date('Y-m-d') && $status_lower == 'disetujui') {
                        $statusClass = 'status-terlambat';
                        $icon = 'bi-exclamation-triangle-fill';
                    }
                ?>
                    <tr data-search="<?= strtolower(esc($p['nama_buku'] ?? 'Buku #'.$p['buku_id'])) ?>">
                        <td><span class="nomor"><?= $i+1 ?></span></td>
                        <td><strong><?= esc($p['nama_buku'] ?? 'Buku #'.$p['buku_id']) ?></strong></td>
                        <td><?= esc($p['tanggal_pinjam']) ?></td>
                        <td>
                            <?php if (!empty($p['tanggal_kembali'])): ?>
                                <?= esc($p['tanggal_kembali']) ?>
                            <?php else: ?>
                                <span class="tanggal-menunggu">
                                    <i class="bi bi-clock-history"></i> Menunggu
                                </span>
                            <?php endif; ?>
                        </td>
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
            <i class="bi bi-emoji-frown"></i>
            <p>Belum ada riwayat pinjaman.</p>
            <a href="<?= base_url('/guru/peminjaman') ?>" style="display:inline-block; margin-top:1rem; background:#0A2647; color:white; padding:0.6rem 2rem; border-radius:40px; text-decoration:none; font-weight:500;">Pinjam Buku Sekarang</a>
        </div>
    <?php endif; ?>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-check-circle-fill" style="font-size: 1.5rem;"></i>
        <span><?= session()->getFlashdata('success') ?></span>
    </div>
<?php elseif (session()->getFlashdata('error')) : ?>
    <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem;"></i>
        <span><?= session()->getFlashdata('error') ?></span>
    </div>
<?php endif; ?>

<script>
// Table search for guru pinjaman/loans
document.getElementById('tableSearchInput').addEventListener('keyup', function() {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll('table tbody tr[data-search]');
    
    rows.forEach(row => {
        const searchText = row.dataset.search;
        if (searchText.includes(keyword)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

function resetTableSearch() {
    document.getElementById('tableSearchInput').value = '';
    const rows = document.querySelectorAll('table tbody tr[data-search]');
    rows.forEach(row => {
        row.style.display = '';
```
        });
    }
}
</script>
</body>
</html>