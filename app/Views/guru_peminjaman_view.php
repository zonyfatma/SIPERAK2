<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku - SIPERAK Guru</title>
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
    background: linear-gradient(135deg, #5f72ff, #9b23ea);
    min-height: 100vh;
    padding: 2rem;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0;
    background: transparent;
    border: none;
    box-shadow: none;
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

        /* Search Box */
        .search-box {
            width: 100%;
            max-width: 400px;
            padding: 0.8rem 1.2rem;
            border-radius: 30px;
            border: 1.5px solid #E9ECF0;
            outline: none;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .search-box:focus {
            border-color: #FFD700;
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.1);
        }

        /* Books Grid */
        .books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1.5rem;
    align-items: stretch; /* INI PENTING */
}

        .book-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            border: 1px solid #E9ECF0;
        }

        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(10, 38, 71, 0.15);
            border-color: #FFD700;
        }

        .book-cover {
            width: 100%;
            height: 240px;
            object-fit: cover;
            background: linear-gradient(135deg, #0A2647, #1e3c72);
            border-bottom: 2px solid #FFD700;
        }

        .book-info {
            padding: 1.2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .book-title {
            font-weight: 600;
            font-size: 1rem;
            color: #0A2647;
            margin-bottom: 0.5rem;
            line-height: 1.3;
            min-height: 2.6em;
        }

        .book-meta {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0.8rem;
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .btn-pinjam {
            background: linear-gradient(135deg, #0A2647, #1e3c72);
            color: white;
            border: none;
            padding: 0.8rem 1.2rem;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: auto;
            text-decoration: none;
        }

        .btn-pinjam:hover {
            background: linear-gradient(135deg, #FFD700, #CCAC00);
            color: #0A2647;
            transform: scale(1.05);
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
            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 1rem;
            }
        }
        /* ================= FIX RAPI TOMBOL ================= */

/* Grid stretch stabil */
.books-grid {
    align-items: stretch;
}

/* Card full tinggi */
.book-card {
    display: flex;
    flex-direction: column;
    height: 100%;
}

/* Info pakai flex column */
.book-info {
    display: flex;
    flex-direction: column;
    flex: 1;
}

/* HILANGKAN efek margin auto di meta */
.book-info .book-meta[style*="margin-top: auto"] {
    margin-top: 0 !important;
}

/* Bungkus tombol selalu di bawah */
.book-info > div:last-child {
    margin-top: auto;
    display: flex;
    gap: 8px;
}

/* Tombol sejajar rata */
.btn-detail,
.btn-pinjam {
    flex: 1;
}

/* Judul tinggi konsisten */
.book-title {
    min-height: 2.6em;
}
        
    </style>
</head>
<body>
<div class="container">
    <div class="page-header">
        <h2>
            <i class="bi bi-book-fill"></i>
            Peminjaman Buku
        </h2>
        <div class="back-link">
            <a href="<?= base_url('/guru') ?>">
                <i class="bi bi-arrow-left-short"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <input 
            type="text" 
            id="searchInput" 
            class="search-box"
            placeholder="🔍 Cari judul buku, penulis, atau penerbit..."
        >
        <select id="filterCategory" class="search-box" style="flex: 0 1 200px; max-width: 200px;">
            <option value="">Semua Kategori</option>
            <?php 
                $categories = array_unique(array_column($buku ?? [], 'kategori'));
                sort($categories);
                foreach($categories as $cat): 
                    if(!empty($cat)): 
            ?>
            <option value="<?= strtolower(esc($cat)) ?>"><?= esc($cat) ?></option>
            <?php endif; endforeach; ?>
        </select>
        <button onclick="resetSearch()" class="search-box" style="padding: 0.8rem 1.2rem; background: #FFD700; color: #0A2647; font-weight: 600; cursor: pointer; border: none; flex: 0 1 auto;">🔄 Reset</button>
        <a href="<?= base_url('/guru/pinjaman') ?>" style="display: inline-flex; align-items: center; gap: 0.5rem; background: #FFD700; color: #0A2647; text-decoration: none; font-weight: 600; padding: 0.8rem 1.6rem; border-radius: 25px; transition: 0.2s;">
            <i class="bi bi-bookmark-check"></i> Pinjaman Saya
        </a>
    </div>

    

    <!-- BOOK TYPE TABS -->
    <div style="margin-bottom: 1.5rem; display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="<?= base_url('/guru/peminjaman/bos') ?>" 
           style="<?= ($tipe_buku ?? 'BOS') === 'BOS' 
               ? 'padding: 0.8rem 1.6rem; border-radius: 25px; border: 2px solid #0A2647; background: #0A2647; color: white; font-weight: 600; text-decoration: none; transition: all 0.3s;'
               : 'padding: 0.8rem 1.6rem; border-radius: 25px; border: 2px solid #FFD700; background: transparent; color: #0A2647; font-weight: 600; text-decoration: none; transition: all 0.3s;' ?>">
           📕 Buku BOS
        </a>
        <a href="<?= base_url('/guru/peminjaman/perpustakaan') ?>" 
           style="<?= ($tipe_buku ?? 'BOS') === 'PERPUSTAKAAN' 
               ? 'padding: 0.8rem 1.6rem; border-radius: 25px; border: 2px solid #0A2647; background: #0A2647; color: white; font-weight: 600; text-decoration: none; transition: all 0.3s;'
               : 'padding: 0.8rem 1.6rem; border-radius: 25px; border: 2px solid #FFD700; background: transparent; color: #0A2647; font-weight: 600; text-decoration: none; transition: all 0.3s;' ?>">
           📚 Buku Perpustakaan
        </a>
    </div>

    <?php // Render sebagai slides (20 buku per slide)
        $slidesLocal = $slides ?? (isset($buku) ? array_values(array_chunk($buku,20)) : []);
    ?>

    <?php if (!empty($slidesLocal)) : ?>
        <div id="bookSlidesContainer">
            <?php foreach ($slidesLocal as $idx => $slide): ?>
                <div class="book-slide" data-index="<?= $idx ?>" style="<?= $idx === 0 ? '' : 'display:none' ?>">
                    <div class="books-grid slide-grid">
                        <?php foreach ($slide as $b) : ?>
                        <div class="book-card book-item" data-title="<?= strtolower(esc($b['nama_buku'])) ?>" data-author="<?= strtolower(esc($b['penulis'] ?? '')) ?>" data-publisher="<?= strtolower(esc($b['penerbit'] ?? '')) ?>" data-category="<?= strtolower(esc($b['kategori'] ?? '')) ?>">
                            <img
                                src="<?= !empty($b['cover']) ? base_url('uploads/' . $b['cover']) : base_url('assets/img/Logo.jpeg') ?>"
                                class="book-cover"
                                alt="<?= esc($b['nama_buku']) ?>"
                            >
                            <div class="book-info">
                                <div class="book-title"><?= esc($b['nama_buku']) ?></div>
                                <div class="book-meta">
                                    <div class="meta-item"><i class="bi bi-tag"></i> <?= esc($b['kategori'] ?? 'Umum') ?></div>
                                </div>
                                <div class="book-meta" style="font-size: 0.8rem; color: #999; margin-top: auto;"><div class="meta-item"><i class="bi bi-person"></i> <?= esc($b['penulis'] ?? '-') ?></div></div>

                                <div class="detail-panel" id="detail-<?= (int)$b['id'] ?>" style="background: #f0f0f0; border-radius: 8px; padding: 12px; margin: 12px 0 0 0; display: none; font-size: 0.9rem; color: #333;">
                                    <div style="margin-bottom: 8px;"><strong>Sinopsis:</strong></div>
                                    <p style="margin: 0 0 8px 0; font-size: 0.85rem; line-height: 1.4;"><?= nl2br(esc($b['sinopsis'] ?? 'Tidak ada sinopsis')) ?></p>
                                </div>

                                <div style="display: flex; gap: 8px; margin-top: 12px;">
                                    <button class="btn-detail" type="button" onclick="toggleDetail(<?= (int)$b['id'] ?>)" style="flex: 1; padding: 8px 12px; background: #E3F2FD; color: #1976D2; border: none; border-radius: 6px; cursor: pointer; font-size: 0.9rem; font-weight: 600;">📖 Detail</button>
                                    <button class="btn-pinjam" onclick="pinjamBuku(<?= $b['id'] ?>, '<?= esc($b['nama_buku']) ?>')" style="flex: 1; padding: 8px 12px;"><i class="bi bi-bookmark-plus"></i> Pinjam</button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div style="text-align:center;margin:16px 0;">
                <button id="prevSlide" class="search-box">&larr; Previous</button>
                <span id="slideIndicator" style="margin:0 12px; font-weight:600">1 / <?= count($slidesLocal) ?></span>
                <button id="nextSlide" class="search-box">Next &rarr;</button>
            </div>
        </div>
    <?php else : ?>
        <div class="empty-message">
            <i class="bi bi-inbox"></i>
            <p>Tidak ada buku yang tersedia untuk dipinjam.</p>
        </div>
    <?php endif; ?>
</div>

<script>
// Toggle detail panel function
function toggleDetail(bukuId) {
    const detailPanel = document.getElementById('detail-' + bukuId);
    if (detailPanel) {
        if (detailPanel.style.display === 'none' || detailPanel.style.display === '') {
            detailPanel.style.display = 'block';
        } else {
            detailPanel.style.display = 'none';
        }
    }
}

// Live search functionality for guru
document.getElementById('searchInput').addEventListener('keyup', performSearch);
document.getElementById('filterCategory').addEventListener('change', performSearch);

function performSearch() {
    const keyword = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('filterCategory').value.toLowerCase();
    const items = document.querySelectorAll('.book-item');
    let visibleCount = 0;
    
    items.forEach(item => {
        const title = item.dataset.title || '';
        const author = item.dataset.author || '';
        const publisher = item.dataset.publisher || '';
        const itemCategory = item.dataset.category || '';
        
        const matchesKeyword = !keyword || title.includes(keyword) || author.includes(keyword) || publisher.includes(keyword);
        const matchesCategory = !category || itemCategory === category;
        
        if (matchesKeyword && matchesCategory) {
            item.style.display = '';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show "no results" message if needed
    const grid = document.querySelector('.books-grid');
    if (visibleCount === 0 && grid) {
        if (!document.getElementById('noResults')) {
            const msg = document.createElement('div');
            msg.id = 'noResults';
            msg.style.cssText = 'grid-column: 1/-1; text-align: center; padding: 40px; color: #999; font-size: 16px;';
            msg.textContent = '😕 Tidak ada buku yang sesuai dengan pencarian Anda';
            grid.appendChild(msg);
        }
    } else {
        const noResults = document.getElementById('noResults');
        if (noResults) noResults.remove();
    }
}

function resetSearch() {
    document.getElementById('searchInput').value = '';
    document.getElementById('filterCategory').value = '';
    performSearch();
}

function pinjamBuku(bukuId, judulBuku) {
    openPinjamanModal(bukuId, judulBuku);
}

// ===== MODAL PEMINJAMAN KHUSUS GURU (tanpa durasi) =====
// insert modal HTML into page
const modalHtml = `
<div id="pinjamanModal" class="modal" style="position:fixed;left:0;top:0;width:100%;height:100%;display:none;align-items:center;justify-content:center;z-index:9999;background:rgba(0,0,0,0.4);">
    <div class="modal-content" style="background:#fff;border-radius:12px;padding:20px;max-width:480px;width:90%;box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin-bottom:8px;">📤 Ajukan Peminjaman</h3>
        <p class="modal-subtitle" id="modalNamaBuku" style="margin-bottom:12px;font-size:0.9rem;color:#666;"></p>
        
        <form id="formPinjam" method="post" action="<?= base_url('/siswa/peminjaman/pinjam') ?>">
            <?= csrf_field() ?>
            
            <input type="hidden" name="buku_id" id="inputBukuId" value="">
            <input type="hidden" name="tipe_buku" id="inputTipeBuku" value="<?= ($tipe_buku ?? 'BOS') ?>">

            <!-- PILIH DURASI -->
            <div style="margin-bottom:14px;">
                <label style="font-weight:600;font-size:0.9rem;">Durasi Peminjaman</label>
                <select name="durasi" id="inputDurasi" 
                    style="width:100%;margin-top:6px;padding:10px;border-radius:8px;border:1px solid #ddd;">
                    <option value="">-- Pilih Durasi --</option>
                    <option value="3">3 Hari</option>
                    <option value="7">7 Hari</option>
                    <option value="14">14 Hari</option>
                    <option value="30">30 Hari</option>
                </select>
            </div>

            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px;">
                <button type="submit" class="modal-btn btn-submit" 
                    style="background:#0A2647;color:#fff;padding:10px 14px;border-radius:8px;border:none;">
                    ✓ Ajukan Peminjaman
                </button>
                <button type="button" class="modal-btn btn-cancel" id="modalCancel" 
                    style="background:#f1f1f1;padding:10px 14px;border-radius:8px;border:none;">
                    ✕ Batal
                </button>
            </div>
        </form>
    </div>
</div>`;

document.body.insertAdjacentHTML('beforeend', modalHtml);

const _modalCancelBtn = document.getElementById('modalCancel');
if (_modalCancelBtn) _modalCancelBtn.addEventListener('click', closePinjamanModal);

function openPinjamanModal(bukuId, bukuNama) {
    if (!bukuId || isNaN(parseInt(bukuId))) {
        alert('❌ Buku tidak valid.');
        return;
    }

    document.getElementById('inputBukuId').value = parseInt(bukuId);
    document.getElementById('modalNamaBuku').textContent = 'Buku: ' + bukuNama;
    document.getElementById('inputDurasi').value = '';

    const modal = document.getElementById('pinjamanModal');
    modal.style.display = 'flex';
}

function closePinjamanModal() {
    const modal = document.getElementById('pinjamanModal');
    if (modal) modal.style.display = 'none';

    document.getElementById('inputBukuId').value = '';
    document.getElementById('inputDurasi').value = '';
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('pinjamanModal');
    if (e.target === modal) closePinjamanModal();
});

// VALIDASI SEBELUM SUBMIT
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form && form.id === 'formPinjam') {
        const bukuId = document.getElementById('inputBukuId').value;
        const durasi = document.getElementById('inputDurasi').value;

        if (!bukuId || bukuId === '0') {
            e.preventDefault();
            alert('❌ Buku belum dipilih.');
            return false;
        }

        if (!durasi) {
            e.preventDefault();
            alert('❌ Silakan pilih durasi peminjaman.');
            return false;
        }
    }
});

</script>

</body>
</html>
<script>
// Slide navigation for guru view
;(function(){
    const slides = Array.from(document.querySelectorAll('.book-slide'));
    if (!slides.length) return;
    let idx = 0;
    const indicator = document.getElementById('slideIndicator');
    const prev = document.getElementById('prevSlide');
    const next = document.getElementById('nextSlide');

    function show(i){
        slides.forEach((s, j)=> s.style.display = j===i ? '' : 'none');
        if (indicator) indicator.textContent = (i+1) + ' / ' + slides.length;
        idx = i;
    }

    if (prev) prev.addEventListener('click', ()=> show(Math.max(0, idx-1)));
    if (next) next.addEventListener('click', ()=> show(Math.min(slides.length-1, idx+1)));
})();
</script>
