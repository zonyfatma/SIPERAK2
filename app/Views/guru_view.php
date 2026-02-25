<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard guru SIPERAK</title>
<!-- Bootstrap Icons (untuk ikon) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Footer CSS (jika ada) -->
<link rel="stylesheet" href="<?= base_url('assets/css/Footer.css') ?>">

<style>
/* ===== VARIABEL WARNA TEMA ===== */
:root {
    --biru-tua: #0A2647;      /* Biru tua untuk header, sidebar */
    --biru-muda: #1E3C72;      /* Gradien */
    --biru-aksen: #2A5298;     /* Aksen */
    --emas: #FFD700;           /* Emas untuk aksen */
    --emas-gelap: #CCAC00;     /* Emas gelap untuk hover */
    --putih: #FFFFFF;
    --putih-abu: #F8F9FC;      /* Background halus */
    --abu-muda: #E9ECF0;       /* Border */
    --teks: #333333;
    --teks-secondary: #6c757d;
    --danger: #DC3545;
    --success: #28A745;
    --warning: #FFC107;
}

/* ===== RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: var(--putih-abu);
    color: var(--teks);
}

/* ===== LAYOUT ===== */
.wrapper {
    display: flex;
    min-height: 100vh;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 260px;
    background: linear-gradient(180deg, var(--biru-tua), #081a33);
    color: white;
    padding: 20px 15px;
    transition: 0.3s;
}

.sidebar.hide {
    margin-left: -260px;
}

.sidebar .logo {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 30px;
    padding: 0 5px;
}

.sidebar .logo img {
    width: 45px;
    border-radius: 8px;
    border: 2px solid var(--emas);
}

.sidebar .logo span {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--emas);
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: white;
    text-decoration: none;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 6px;
    font-size: 15px;
    transition: 0.2s;
}

.sidebar a i {
    font-size: 1.2rem;
    width: 24px;
    color: var(--emas);
}

.sidebar a:hover,
.sidebar a.active {
    background: rgba(255, 255, 255, 0.15);
    border-left: 3px solid var(--emas);
}

/* ===== MAIN ===== */
.main {
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* ===== TOPBAR ===== */
.topbar {
    background: linear-gradient(135deg, var(--biru-muda), var(--biru-aksen));
    color: white;
    padding: 14px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.top-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.menu-btn {
    font-size: 1.5rem;
    cursor: pointer;
    background: rgba(255,255,255,0.15);
    padding: 6px 12px;
    border-radius: 8px;
    transition: 0.2s;
}

.menu-btn:hover {
    background: rgba(255,255,255,0.25);
}

.topbar h2 {
    font-size: 1.3rem;
    font-weight: 500;
}

/* ===== CONTENT ===== */
.content {
    padding: 25px;
}

/* ===== HERO ===== */
.hero {
    background: linear-gradient(135deg, var(--biru-muda), var(--biru-aksen));
    color: white;
    padding: 30px;
    border-radius: 16px;
    margin-bottom: 25px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

.hero h1 {
    font-size: 1.8rem;
    margin-bottom: 8px;
}

.hero h1 span {
    color: var(--emas);
    font-weight: 600;
}

.hero p {
    font-size: 1rem;
    opacity: 0.9;
}

/* ===== INFO GRID ===== */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 16px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.1);
}

.card-info h3 {
    font-size: 0.9rem;
    color: var(--teks-secondary);
    margin-bottom: 4px;
    letter-spacing: 0.5px;
}

.card-info p {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--biru-tua);
    line-height: 1.2;
}

.card-info small {
    font-size: 0.8rem;
    color: var(--teks-secondary);
}

.card-icon {
    background: rgba(10, 38, 71, 0.05);
    border-radius: 50%;
    width: 54px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--emas);
    border: 2px solid var(--emas);
    font-size: 1.8rem;
}

/* Card khusus notifikasi dengan link */
.card-notif-link {
    font-size: 0.8rem;
    color: var(--biru-tua);
    text-decoration: none;
    margin-top: 8px;
    display: inline-block;
    font-weight: 500;
}

.card-notif-link:hover {
    color: var(--emas);
}

/* ===== SECTION ===== */
.section {
    background: white;
    padding: 22px;
    border-radius: 16px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}

.section h3 {
    font-size: 1.2rem;
    color: var(--biru-tua);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section h3 i {
    color: var(--emas);
}

/* ===== NOTIFIKASI SECTION ===== */
.notifikasi-section {
    background: #fffaf0; /* warna lembut emas */
    border-left: 4px solid var(--emas);
}

.notifikasi-list {
    max-height: 250px;
    overflow-y: auto;
}

.notif-item {
    display: flex;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid var(--abu-muda);
    align-items: center;
}

.notif-item:last-child {
    border-bottom: none;
}

.notif-icon {
    font-size: 1.6rem;
    width: 40px;
    text-align: center;
}

.notif-content {
    flex: 1;
}

.notif-title {
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--biru-tua);
}

.notif-date {
    font-size: 0.8rem;
    color: var(--teks-secondary);
    margin-top: 2px;
}

.notif-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: #eee;
    color: var(--teks);
}

.notif-badge.bg-emas {
    background: var(--emas);
    color: var(--biru-tua);
}

.notif-badge.bg-success {
    background: var(--success);
    color: white;
}

.notif-badge.bg-danger {
    background: var(--danger);
    color: white;
}

.notif-badge.bg-warning {
    background: var(--warning);
    color: var(--biru-tua);
}

.notif-footer {
    text-align: center;
    padding-top: 15px;
    border-top: 1px solid var(--abu-muda);
}

.notif-footer a {
    color: var(--biru-tua);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.9rem;
}

.notif-footer a:hover {
    color: var(--emas);
}

/* ===== BOOK GRID ===== */
.books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 22px;
    margin-top: 14px;
}

.book-card {
    background: var(--putih);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(10,38,71,0.06);
    transition: transform 0.18s ease, box-shadow 0.18s ease;
    display: flex;
    flex-direction: column;
    border: 1px solid var(--abu-muda);
}

.book-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 36px rgba(10,38,71,0.08);
}

.book-cover {
    width: 100%;
    height: 160px;
    object-fit: cover;
    display: block;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}

.book-info {
    padding: 14px;
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 110px;
}

.book-title {
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--biru-tua);
    margin-bottom: 6px;
    line-height: 1.3;
}

.book-meta {
    font-size: 0.75rem;
    color: var(--teks-secondary);
    margin-bottom: 8px;
}

.book-status {
    align-self: flex-start;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: auto;
}

.status-diproses { background: #f39c12; color: white; }
.status-disetujui { background: #28a745; color: white; }
.status-ditolak { background: #dc3545; color: white; }
.status-terlambat { background: #e74c3c; color: white; }
.status-kembali { background: #16a085; color: white; }

/* ===== PINJAMAN (LOAN) CARD ===== */
.loan-card {
    display: flex;
    gap: 12px;
    align-items: center;
    background: var(--putih);
    border: 1px solid var(--abu-muda);
    padding: 12px;
    border-radius: 12px;
    box-shadow: 0 8px 18px rgba(10,38,71,0.04);
}
.loan-cover {
    width: 92px;
    height: 120px;
    flex: 0 0 92px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid var(--abu-muda);
}
.loan-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.loan-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--biru-tua);
}
.loan-meta {
    color: var(--teks-secondary);
    font-size: 0.9rem;
}
.loan-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.loan-actions a {
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 8px;
    background: var(--emas);
    color: var(--biru-tua);
    font-weight: 600;
}

/* ===== TOMBOL ===== */
.btn-outline-emas {
    border: 1px solid var(--emas);
    background: transparent;
    color: var(--biru-tua);
    padding: 8px 20px;
    border-radius: 30px;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
    transition: 0.2s;
}

.btn-outline-emas:hover {
    background: var(--emas);
    color: var(--biru-tua);
    border-color: var(--emas);
}

/* ===== UTILITY ===== */
.text-emas { color: var(--emas); }
.bg-emas { background: var(--emas); }
.border-emas { border-color: var(--emas); }

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .sidebar {
        width: 220px;
    }
    .sidebar.hide {
        margin-left: -220px;
    }
    .info-grid {
        grid-template-columns: 1fr 1fr;
    }
    .books-grid {
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    }
}

@media (max-width: 480px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
    .hero h1 {
        font-size: 1.4rem;
    }
    .topbar h2 {
        font-size: 1rem;
    }
}
</style>
</head>
<body>
    

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="logo">
        <img src="<?= base_url('assets/img/Logo.jpeg') ?>" alt="SIPERAK Logo">
        <span>SIPERAK</span>
    </div>

    <a href="<?= base_url('/guru') ?>" class="active">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="<?= base_url('/guru/peminjaman') ?>">
        <i class="bi bi-journal-plus"></i> Peminjaman
    </a>

    <a href="<?= base_url('/guru/pinjaman') ?>">
        <i class="bi bi-book"></i> Pinjaman Saya
    </a>

    <a href="<?= base_url('/guru/notifikasi') ?>">
        <i class="bi bi-bell"></i> Notifikasi
    </a>

    <a href="<?= base_url('/guru/profil') ?>">
        <i class="bi bi-person"></i> Profile
    </a>

    <a href="<?= base_url('/logout') ?>">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">
    <div class="top-left">
        <div class="menu-btn" onclick="toggleSidebar()">☰</div>
        <h2>Dashboard Guru</h2>
    </div>
    <div style="display:flex; align-items:center; gap:0.5rem;">
        <?php if(session()->get('foto')): ?>
            <img src="<?= base_url('uploads/foto_guru/'.session()->get('foto')) ?>" alt="Foto" style="width:32px; height:32px; border-radius:50%; object-fit:cover;">
        <?php else: ?>
            <i class="bi bi-person-circle me-1"></i>
        <?php endif; ?>
        <?= role_get('guru', 'nama', session()->get('nama')) ?>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

<!-- HERO -->
<div class="hero">
    <h1>Selamat Datang, <span><?= role_get('guru', 'nama', session()->get('nama')) ?></span></h1>
    <p>
        <i class="bi bi-card-text"></i> NIP: <?= role_get('guru', 'nip', session()->get('nip')) ?? '-' ?> 
        &nbsp; | &nbsp; 

    </p>
</div>



<!-- INFO CARDS -->
<div class="info-grid">
    <div class="card">
        <div class="card-info">
            <h3>📚 Buku Dipinjam</h3>
            <p><?= $butuhDipinjam ?? 0 ?></p>
            <small>Buku</small>
        </div>
        <div class="card-icon">
            <i class="bi bi-book"></i>
        </div>
    </div>
    <div class="card">
        <div class="card-info">
            <h3>⏳ Jatuh Tempo</h3>
            <p><?= $jatuhTempo ?? 0 ?></p>
            <small>Buku</small>
        </div>
        <div class="card-icon">
            <i class="bi bi-hourglass-split"></i>
        </div>
    </div>
    <div class="card">
        <div class="card-info">
            <h3>Status</h3>
            <p>Aktif</p>
            <small>Anggota</small>
        </div>
        <div class="card-icon">
            <i class="bi bi-person-check"></i>
        </div>
    </div>
    <div class="card">
        <div class="card-info">
            <h3>📬 Notifikasi</h3>
            <p><?= count($notifikasi ?? []) ?></p>
            <small>Pesan</small>
            <a href="<?= base_url('/guru/notifikasi') ?>" class="card-notif-link">Lihat Semua →</a>
        </div>
        <div class="card-icon">
            <i class="bi bi-bell"></i>
        </div>
    </div>
</div>

<!-- NOTIFIKASI TERBARU (jika ada) -->
<?php if (!empty($notifikasi)) : ?>
<div class="section notifikasi-section">
    <h3><i class="bi bi-bell-fill"></i> Notifikasi Terbaru</h3>
    <div class="notifikasi-list">
        <?php foreach (array_slice($notifikasi, 0, 3) as $notif) : 
            $status_lower = strtolower($notif['status']);
            $icon = '📚';
            $badgeClass = 'bg-emas';
            $badgeText = $notif['status'];
            if ($status_lower == 'disetujui') {
                $icon = '✅';
                $badgeClass = 'bg-success';
            } elseif ($status_lower == 'ditolak') {
                $icon = '❌';
                $badgeClass = 'bg-danger';
            } elseif ($status_lower == 'terlambat') {
                $icon = '⚠️';
                $badgeClass = 'bg-warning';
            } elseif ($status_lower == 'kembali') {
                $icon = '🔄';
                $badgeClass = 'bg-success';
            }
        ?>
        <div class="notif-item">
            <div class="notif-icon"><?= $icon ?></div>
            <div class="notif-content">
                <div class="notif-title"><?= esc($notif['nama_buku'] ?? 'Buku tidak ditemukan') ?></div>
                <div class="notif-date">Tgl Pinjam: <?= esc($notif['tanggal_pinjam']) ?></div>
            </div>
            <span class="notif-badge <?= $badgeClass ?>"><?= esc($notif['status']) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="notif-footer">
        <a href="<?= base_url('/guru/notifikasi') ?>">Lihat Semua Notifikasi <i class="bi bi-arrow-right"></i></a>
    </div>
</div>
<?php endif; ?>

<!-- PINJAMAN guru -->
<div class="section">
    <h3><i class="bi bi-bookmark-star"></i> Pinjaman Saya</h3>
    <?php if(empty($pinjaman)): ?>
        <p class="text-muted">Tidak ada pinjaman saat ini.</p>
    <?php else: ?>
    <div class="books-grid">
        <?php foreach($pinjaman as $p): 
            $status_lower = strtolower($p['status']);
            $statusClass = 'status-diproses';
            $statusDisplay = $p['status'];
            if ($status_lower == 'disetujui') $statusClass = 'status-disetujui';
            elseif ($status_lower == 'kembali') $statusClass = 'status-kembali';
            elseif ($status_lower == 'ditolak') $statusClass = 'status-ditolak';
            elseif ($status_lower == 'diproses') $statusClass = 'status-diproses';
            // Jika status Disetujui dan melewati tanggal kembali, ubah jadi terlambat (tampilan saja)
            if ($p['tanggal_kembali'] && $p['tanggal_kembali'] < date('Y-m-d') && $status_lower == 'disetujui') {
                $statusClass = 'status-terlambat';
                $statusDisplay = 'Terlambat';
            }
        ?>
        <div class="loan-card">
            <img src="<?= !empty($p['cover']) ? base_url('uploads/' . $p['cover']) : base_url('assets/img/placeholder.png') ?>" alt="<?= esc($p['nama_buku'] ?? 'Buku') ?>" class="loan-cover">
            <div class="loan-info">
                <div class="loan-title"><?= esc($p['nama_buku'] ?? 'Judul tidak tersedia') ?></div>
                <div class="loan-meta">Tanggal Pinjam: <?= esc($p['tanggal_pinjam']) ?></div>
                <div class="loan-meta">Tanggal Kembali: <?= !empty($p['tanggal_kembali']) ? esc($p['tanggal_kembali']) : '-' ?></div>
                <div class="loan-footer">
                    <div>
                        <span class="book-status <?= esc($statusClass ?? '') ?>" style="padding:6px 10px;border-radius:999px;font-size:0.8rem;"><?= esc($statusDisplay ?? '') ?></span>
                    </div>
                    <div class="loan-actions">
                        <?php if (!empty($p['id']) && ($status_lower == 'disetujui' || strtolower($p['status']) == 'dipinjam')) : ?>
                            <a href="<?= base_url('/peminjaman/kembali/'.$p['id']) ?>" onclick="return confirm('Tandai buku ini telah dikembalikan?')">🔄 Kembalikan</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- BUKU REKOMENDASI -->
<div class="section">
    <h3><i class="bi bi-star"></i> Buku Rekomendasi</h3>
    <?php if (!empty($bukuRekomendasi)): ?>
    <div class="books-grid">
        <?php foreach ($bukuRekomendasi as $buku): ?>
        <div class="book-card">
            <img src="<?= $buku['cover'] ? base_url('uploads/'.$buku['cover']) : base_url('assets/img/placeholder.png') ?>" class="book-cover" alt="<?= esc($buku['nama_buku']) ?>">
            <div class="book-info">
                <div class="book-title"><?= esc($buku['nama_buku']) ?></div>
                <div class="book-meta">Tersedia</div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <p class="text-muted">Tidak ada rekomendasi buku.</p>
    <?php endif; ?>
</div>

</div> <!-- .content -->
</div> <!-- .main -->
</div> <!-- .wrapper -->

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("hide");
}
</script>

<?= $this->include('layout/footer') ?>

</body>
</html>