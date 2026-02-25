<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($nama) ?></title>
    
    <!-- Ionicons untuk ikon modern -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        /* ===== RESET & VARIABEL ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
        }

        :root {
            --biru-tua: #0a2f44;
            --biru: #1976D2;
            --biru-muda: #e3f2fd;
            --emas: #FFC107;
            --emas-gelap: #e0a800;
            --putih: #ffffff;
            --abu-putih: #f5f7fa;
            --abu-teks: #2c3e50;
            --border: #e0e0e0;
        }

        body {
            background: var(--abu-putih);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(135deg, var(--biru-tua), var(--biru));
            color: white;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .navbar h1 {
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar h1 ion-icon {
            font-size: 28px;
            color: var(--emas);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.15);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .navbar a:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-1px);
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 24px;
            flex: 1;
        }

        /* ===== BREADCRUMB ===== */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 20px;
            background: var(--putih);
            padding: 12px 20px;
            border-radius: 40px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }

        .breadcrumb a {
            color: var(--biru);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .breadcrumb .separator {
            color: #adb5bd;
        }

        .breadcrumb ion-icon {
            font-size: 18px;
        }

        /* ===== HEADER AREA ===== */
        .header-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 16px;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--abu-teks);
        }

        .page-title ion-icon {
            color: var(--emas);
            font-size: 36px;
        }

        .btn-tambah {
            background: var(--emas);
            color: var(--abu-teks);
            padding: 12px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(255,193,7,0.3);
            transition: 0.2s;
            border: none;
            font-size: 1rem;
        }

        .btn-tambah:hover {
            background: var(--emas-gelap);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255,193,7,0.4);
        }

        .btn-tambah ion-icon {
            font-size: 20px;
        }

        /* ===== SEARCH ===== */
        .search-wrapper {
            margin-bottom: 20px;
        }

        .search-box {
            width: 100%;
            max-width: 350px;
            padding: 12px 20px;
            border: 2px solid var(--border);
            border-radius: 40px;
            font-size: 0.95rem;
            transition: 0.2s;
            background: var(--putih);
        }

        .search-box:focus {
            outline: none;
            border-color: var(--biru);
            box-shadow: 0 0 0 3px rgba(25,118,210,0.1);
        }

        /* ===== CARD TABEL ===== */
        .table-card {
            background: var(--putih);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: var(--biru-muda);
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 12px;
        }

        .table-header strong {
            font-size: 1.1rem;
            color: var(--biru-tua);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-kembali {
            background: var(--biru);
            color: white;
            padding: 8px 18px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
            border: none;
        }

        .btn-kembali:hover {
            background: #0d47a1;
            transform: scale(1.02);
        }

        /* ===== TABLE WRAPPER (RESPONSIVE) ===== */
        .table-wrapper {
            overflow-x: auto;
            padding: 0 0 0 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            background: var(--biru);
            color: white;
            padding: 16px 18px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            color: var(--abu-teks);
            font-size: 0.95rem;
        }

        /* Batasi teks panjang */
        .nama-buku {
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Zebra striping */
        tbody tr:nth-child(even) {
            background-color: #fafbfe;
        }

        tbody tr:hover {
            background-color: var(--biru-muda);
            transition: 0.1s;
        }

        /* ===== KOLOM AKSI ===== */
        .aksi {
            display: flex;
            gap: 8px;
        }

        .btn-edit, .btn-hapus {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-edit {
            background: rgba(25,118,210,0.1);
            color: var(--biru);
        }

        .btn-edit:hover {
            background: var(--biru);
            color: white;
            transform: scale(1.1);
        }

        .btn-hapus {
            background: rgba(244,67,54,0.1);
            color: #f44336;
        }

        .btn-hapus:hover {
            background: #f44336;
            color: white;
            transform: scale(1.1);
        }

        .btn-edit ion-icon, .btn-hapus ion-icon {
            font-size: 18px;
        }

        /* ===== DATA KOSONG ===== */
        .empty-data {
            text-align: center;
            padding: 40px;
            color: #9e9e9e;
            font-size: 1rem;
        }

        .empty-data ion-icon {
            font-size: 48px;
            color: var(--emas);
            margin-bottom: 12px;
        }

        /* ===== FOOTER LINK (opsional) ===== */
        .footer-link {
            margin-top: 24px;
            text-align: right;
        }

        .footer-link a {
            color: var(--biru);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }

        .footer-link a:hover {
            color: var(--emas);
            gap: 10px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 600px) {
            .navbar h1 {
                font-size: 1.2rem;
            }
            .page-title {
                font-size: 1.5rem;
            }
            .btn-tambah {
                width: 100%;
                justify-content: center;
            }
            .table-header {
                flex-direction: column;
                align-items: start;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>
        <ion-icon name="book-outline"></ion-icon>
        <?= esc($nama) ?>
    </h1>
    <a href="<?= base_url('/dashboard') ?>">
        <ion-icon name="grid-outline"></ion-icon>
        Dashboard
    </a>
</div>

<div class="container">
    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="<?= base_url('/dashboard') ?>">
            <ion-icon name="home-outline"></ion-icon> Dashboard
        </a>
        <span class="separator">/</span>
        <span>Data Buku BOS</span>
    </div>

    <!-- HEADER + TOMBOL TAMBAH -->
    <div class="header-actions">
        <h2 class="page-title">
            <ion-icon name="bookmarks-outline"></ion-icon>
            <?= esc($judul ?? 'Daftar Buku BOS') ?>
        </h2>
        <a href="<?= base_url('/buku-bos/tambah') ?>" class="btn-tambah">
            <ion-icon name="add-circle-outline"></ion-icon>
            Tambah Buku BOS
        </a>
    </div>

    <!-- SEARCH -->
    <div class="search-wrapper">
        <input type="text" id="searchInput" class="search-box" placeholder="Cari buku...">
    </div>

    <!-- CARD TABEL -->
    <div class="table-card">
        <div class="table-header">
            <strong>
                <ion-icon name="list-outline"></ion-icon>
                <?= esc($judul ?? 'Daftar Buku BOS') ?>
            </strong>
            <a href="javascript:history.back()" class="btn-kembali">
                <ion-icon name="arrow-back-outline"></ion-icon>
                Kembali
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Buku</th>
                        <th>Nama Buku</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if (!empty($buku)) : ?>
                        <?php $no = 1; foreach ($buku as $row) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= esc($row['kode_buku']) ?></strong></td>
                            <td class="nama-buku" title="<?= esc($row['nama_buku']) ?>">
                                <?= esc($row['nama_buku']) ?>
                            </td>
                            <td><?= esc($row['kategori'] ?? '-') ?></td>
                            <td class="aksi">
                                <a href="<?= base_url('/buku-bos/edit/'.$row['id']) ?>" class="btn-edit" title="Edit">
                                    <ion-icon name="create-outline"></ion-icon>
                                </a>
                                <a href="<?= base_url('/buku-bos/hapus/'.$row['id']) ?>" class="btn-hapus" title="Hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="empty-data">
                                <ion-icon name="alert-circle-outline"></ion-icon>
                                <br> Belum ada data buku BOS
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FOOTER LINK (opsional) -->
    <div class="footer-link">
        <a href="<?= base_url('/dashboard') ?>">
            <ion-icon name="arrow-forward-outline"></ion-icon>
            Ke Dashboard
        </a>
    </div>
</div>

<!-- LIVE SEARCH SEDERHANA -->
<script>
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('tableBody');
    const rows = tableBody ? tableBody.getElementsByTagName('tr') : [];

    searchInput.addEventListener('keyup', function() {
        const value = this.value.toLowerCase();
        for (let row of rows) {
            // Lewati baris kosong (jika ada)
            if (row.classList.contains('empty-data')) continue;
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(value) ? '' : 'none';
        }
    });
</script>

</body>
</html>