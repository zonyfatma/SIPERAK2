<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - Peminjaman</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            color: white;
        }

        .header h2 {
            font-size: 28px;
            font-weight: 600;
        }

        .header a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            background: rgba(255,255,255,0.2);
            transition: all 0.3s;
        }

        .header a:hover {
            background: rgba(255,255,255,0.3);
        }

        /* ALERTS */
        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
            align-items: start;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .intro {
            color: white;
            margin-bottom: 20px;
            font-size: 16px;
            opacity: 0.95;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }

        .card-img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            background: #f0f0f0;
        }

        .card-body {
            padding: 16px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-meta {
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
        }

        .card-meta-item {
            margin-bottom: 4px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: auto;
        }

        .btn {
            flex: 1;
            padding: 10px 12px;
            border-radius: 6px;
            border: none;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-detail {
            background: #f0f0f0;
            color: #333;
        }

        .btn-detail:hover {
            background: #e0e0e0;
        }

        .btn-pinjam {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-pinjam:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .detail-panel {
            margin-top: 12px;
            padding: 12px;
            background: #f9f9f9;
            border-radius: 6px;
            font-size: 12px;
            display: none;
            max-height: 200px;
            overflow-y: auto;
        }

        .detail-panel.show {
            display: block;
        }

        .detail-panel strong {
            color: #667eea;
        }

        .detail-panel p {
            margin: 6px 0;
            line-height: 1.4;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 450px;
            width: 90%;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-content h3 {
            font-size: 22px;
            margin-bottom: 8px;
            color: #333;
        }

        .modal-subtitle {
            font-size: 13px;
            color: #666;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }

        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .modal-btn {
            flex: 1;
            padding: 12px 16px;
            border-radius: 6px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-cancel {
            background: #f0f0f0;
            color: #333;
        }

        .btn-cancel:hover {
            background: #e0e0e0;
        }

        /* Empty state */
        .empty {
            text-align: center;
            padding: 40px 20px;
            color: white;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 12px;
            }

            .header h2 {
                font-size: 22px;
            }

            .grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 16px;
            }

            .card-img {
                height: 220px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h2>📚 Daftar Buku untuk Peminjaman</h2>
            <a href="<?= base_url('/siswa') ?>">◀ Kembali ke Dashboard</a>
        </div>

        <!-- ALERTS -->
        <?php if (session()->has('success')): ?>
            <div class="alert alert-success">
                <span>✅</span>
                <span><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->has('error')): ?>
            <div class="alert alert-error">
                <span>❌</span>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <!-- BOOK TYPE TABS -->
        <div style="margin-bottom: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="<?= base_url('/siswa/peminjaman/bos') ?>" 
               class="type-tab <?= ($tipe_buku ?? 'BOS') === 'BOS' ? 'active' : '' ?>"
               style="<?= ($tipe_buku ?? 'BOS') === 'BOS' 
                   ? 'padding: 12px 20px; border-radius: 10px; border: 2px solid white; background: white; color: #667eea; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none;'
                   : 'padding: 12px 20px; border-radius: 10px; border: 2px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.1); color: white; cursor: pointer; transition: all 0.3s; text-decoration: none;' ?>">
               📕 Buku BOS
            </a>
            <a href="<?= base_url('/siswa/peminjaman/perpustakaan') ?>" 
               class="type-tab <?= ($tipe_buku ?? 'BOS') === 'PERPUSTAKAAN' ? 'active' : '' ?>"
               style="<?= ($tipe_buku ?? 'BOS') === 'PERPUSTAKAAN' 
                   ? 'padding: 12px 20px; border-radius: 10px; border: 2px solid white; background: white; color: #667eea; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none;'
                   : 'padding: 12px 20px; border-radius: 10px; border: 2px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.1); color: white; cursor: pointer; transition: all 0.3s; text-decoration: none;' ?>">
               📚 Buku Perpustakaan
            </a>
        </div>

        <!-- INTRO + SEARCH -->
        <p class="intro">Pilih buku yang ingin Anda pinjam di bawah ini. Klik "Detail" untuk melihat sinopsis lengkap, atau "Pinjam" untuk memproses peminjaman.</p>

        

        <!-- SEARCH BAR -->
        <div style="margin-bottom: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
            <input 
                type="text" 
                id="searchInput" 
                placeholder="🔍 Cari judul buku, penulis, atau penerbit..."
                style="flex: 1; min-width: 250px; padding: 12px 16px; border-radius: 10px; border: 2px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.1); color: white; font-size: 14px; transition: all 0.3s;"
            >
            <select 
                id="filterCategory" 
                style="padding: 12px 16px; border-radius: 10px; border: 2px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.1); color: white; font-size: 14px; cursor: pointer; transition: all 0.3s;"
            >
                <option value="" style="background: #667eea; color: white;">Semua Kategori</option>
                <?php 
                    $categories = array_unique(array_column($buku ?? [], 'kategori'));
                    sort($categories);
                    foreach($categories as $cat): 
                        if(!empty($cat)): 
                ?>
                <option value="<?= strtolower(esc($cat)) ?>" style="background: #667eea; color: white;"><?= esc($cat) ?></option>
                <?php endif; endforeach; ?>
            </select>
            <button onclick="resetSearch()" style="padding: 12px 20px; border-radius: 10px; border: none; background: rgba(255,255,255,0.2); color: white; cursor: pointer; font-weight: 600; transition: all 0.3s;">🔄 Reset</button>
        </div>

        <!-- Slides 20 buku per halaman -->
        <?php $slidesLocal = $slides ?? (isset($buku) ? array_values(array_chunk($buku,20)) : []); ?>
        <?php if (!empty($slidesLocal)): ?>
            <div id="bookSlidesContainer">
                <?php foreach ($slidesLocal as $idx => $slide): ?>
                    <div class="book-slide" data-index="<?= $idx ?>" style="<?= $idx === 0 ? '' : 'display:none' ?>">
                        <div class="grid slide-grid">
                            <?php foreach ($slide as $b): ?>
                                <div class="card book-item" data-title="<?= strtolower(esc($b['nama_buku'])) ?>" data-author="<?= strtolower(esc($b['penulis'] ?? '')) ?>" data-publisher="<?= strtolower(esc($b['penerbit'] ?? '')) ?>" data-category="<?= strtolower(esc($b['kategori'] ?? '')) ?>">
                                    <img src="<?= !empty($b['cover']) ? base_url('uploads/'.$b['cover']) : base_url('assets/img/Logo.jpeg') ?>" alt="Cover <?= esc($b['nama_buku']) ?>" class="card-img">
                                    <div class="card-body">
                                        <h4 class="card-title"><?= esc($b['nama_buku']) ?></h4>
                                        <div class="card-meta">
                                            <?php if(!empty($b['penulis'])): ?>
                                            <div class="card-meta-item"><strong>Penulis:</strong> <?= esc($b['penulis']) ?></div>
                                            <?php endif; ?>
                                            <div class="card-meta-item"><strong>Penerbit:</strong> <?= esc($b['penerbit'] ?? '-') ?></div>
                                        </div>
                                        <div class="detail-panel" id="detail-<?= (int)$b['id'] ?>">
                                            <strong>Sinopsis:</strong>
                                            <p><?= nl2br(esc($b['sinopsis'] ?? 'Tidak ada sinopsis')) ?></p>
                                        </div>
                                        <div class="card-actions">
                                            <button class="btn btn-detail" type="button" onclick="toggleDetail(<?= (int)$b['id'] ?>)">📖 Detail</button>
                                            <button class="btn btn-pinjam" type="button" onclick="openPinjamanModal(<?= (int)$b['id'] ?>, '<?= addslashes($b['nama_buku']) ?>')">📤 Pinjam</button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div style="text-align:center;margin:16px 0;">
                    <button id="prevSlide" class="btn-cancel">&larr; Previous</button>
                    <span id="slideIndicator" style="margin:0 12px; font-weight:600">1 / <?= count($slidesLocal) ?></span>
                    <button id="nextSlide" class="btn-submit">Next &rarr;</button>
                </div>
            </div>
        <?php else: ?>
            <div class="empty">
                <div class="empty-icon">📚</div>
                <h3>Tidak ada buku tersedia</h3>
                <p>Saat ini belum ada buku yang dapat dipinjam.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- MODAL PEMINJAMAN -->
   <!-- MODAL PEMINJAMAN -->
<div id="pinjamanModal" class="modal">
    <div class="modal-content">
        <h3>📤 Ajukan Peminjaman</h3>
        <p class="modal-subtitle" id="modalNamaBuku"></p>  <!-- id diperbaiki -->
        
        <form id="formPinjam" method="post" action="<?= base_url('/siswa/peminjaman/pinjam') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="buku_id" id="inputBukuId" value="">
            <input type="hidden" name="tipe_buku" id="inputTipeBuku" value="<?= ($tipe_buku ?? 'BOS') ?>">

            <div class="form-group">
                <label for="durasi">Pilih Durasi Peminjaman:</label>
                <select name="durasi" id="durasi" required>
                    <option value="">-- Pilih Durasi --</option>
                    <option value="7">📅 7 Hari</option>
                    <option value="14">📅 14 Hari</option>
                    <option value="21">📅 21 Hari</option>
                    <option value="30">📅 30 Hari</option>
                </select>
            </div>

            <div class="modal-buttons">
                <button type="submit" class="modal-btn btn-submit">✓ Ajukan Peminjaman</button>
                <button type="button" class="modal-btn btn-cancel" onclick="closePinjamanModal()">✕ Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
// Toggle detail panel function
function toggleDetail(bukuId) {
    const detailPanel = document.getElementById('detail-' + bukuId);
    if (detailPanel) {
        detailPanel.classList.toggle('show');
    }
}

function openPinjamanModal(bukuId, bukuNama) {
    console.log('openPinjamanModal', bukuId, bukuNama);
    
    if (!bukuId || isNaN(parseInt(bukuId))) {
        alert('❌ Buku tidak valid.');
        return;
    }

    // Set nilai input hidden
    document.getElementById('inputBukuId').value = parseInt(bukuId);
    // Tampilkan nama buku di modal
    document.getElementById('modalNamaBuku').textContent = 'Buku: ' + bukuNama;
    // Reset durasi
    document.getElementById('durasi').value = '';
    // Tampilkan modal
    document.getElementById('pinjamanModal').classList.add('active');
}

function closePinjamanModal() {
    document.getElementById('pinjamanModal').classList.remove('active');
    document.getElementById('inputBukuId').value = '';
    document.getElementById('durasi').value = '';
}

// Hapus event listener yang sebelumnya ada, kita pakai yang lebih sederhana
document.getElementById('formPinjam').addEventListener('submit', function(e) {
    const bukuId = document.getElementById('inputBukuId').value;
    const durasi = document.getElementById('durasi').value;

    if (!bukuId || bukuId === '0') {
        e.preventDefault();
        alert('❌ Buku belum dipilih.');
        return false;
    }
    if (!durasi) {
        e.preventDefault();
        alert('❌ Pilih durasi peminjaman.');
        return false;
    }
    // Jika lolos, form akan submit secara normal
});

// Tutup modal jika klik di luar
document.getElementById('pinjamanModal').addEventListener('click', function(e) {
    if (e.target === this) closePinjamanModal();
});

// Search functionality for siswa book list
document.getElementById('searchInput').addEventListener('keyup', performSearch);
document.getElementById('filterCategory').addEventListener('change', performSearch);

function performSearch() {
    const keyword = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('filterCategory').value.toLowerCase();
    const cards = document.querySelectorAll('.card[data-title]');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const title = card.dataset.title || '';
        const author = card.dataset.author || '';
        const publisher = card.dataset.publisher || '';
        const cardCategory = card.dataset.category || '';
        
        const matchesKeyword = !keyword || title.includes(keyword) || author.includes(keyword) || publisher.includes(keyword);
        const matchesCategory = !category || cardCategory === category;
        
        if (matchesKeyword && matchesCategory) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show "no results" message if needed
    const grid = document.querySelector('.grid');
    if (visibleCount === 0 && grid) {
        if (!document.getElementById('noResults')) {
            const msg = document.createElement('div');
            msg.id = 'noResults';
            msg.style.cssText = 'grid-column: 1/-1; text-align: center; padding: 40px; color: rgba(255,255,255,0.7); font-size: 18px;';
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
</script>
</body>
</html>
<script>
// Slide navigation for siswa view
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
