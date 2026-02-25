<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Buku Perpustakaan</title>

<link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">

<style>

/* ===== BACKGROUND ===== */
body{
    margin:0;
    background:#eef2f7;
    font-family:"Segoe UI", sans-serif;
}

/* ===== HEADER ===== */
.page-header{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    padding:20px 30px;
    border-radius:0 0 14px 14px;
    box-shadow:0 6px 16px rgba(0,0,0,0.15);
}

/* ===== CONTAINER ===== */
.container{
    max-width:900px;
    margin:40px auto;
    padding:20px;
}

/* ===== CARD ===== */
.card{
    background:white;
    border-radius:16px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* ===== TITLE ===== */
.card h3{
    margin-top:0;
    margin-bottom:25px;
    color:#1e3c72;
}

/* ===== FORM ===== */
.form-group{
    margin-bottom:18px;
}

label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
    color:#444;
}

input, textarea{
    width:100%;
    padding:0 12px;
    border-radius:8px;
    border:1px solid #d0d7e2;
    font-size:14px;
}

input{
    height:45px;
}

textarea{
    min-height:100px;
    padding:12px;
    font-family: inherit;
}

input:focus, textarea:focus{
    outline:none;
    border-color:#2a5298;
}

/* ===== BUTTON AREA ===== */
.btn-area{
    margin-top:25px;
}

.btn{
    padding:11px 22px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    font-size:14px;
    font-weight:bold;
}

/* UPDATE */
.btn-update{
    background:linear-gradient(135deg,#43a047,#2e7d32);
    color:white;
}

/* KEMBALI */
.btn-back{
    background:#c62828;
    color:white;
    text-decoration:none;
    margin-left:8px;
}

.btn:hover{
    opacity:0.9;
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="page-header">
    <h2>✏️ Edit Buku Perpustakaan</h2>
</div>

<div class="container">

<div class="card">

<h3>Form Edit Buku</h3>

<form action="<?= base_url('/buku-perpus/update/' . $buku['id']) ?>" method="post" enctype="multipart/form-data">
<?= csrf_field() ?>

<div class="form-group">
<label>Kode Buku</label>
<input type="text" name="kode_buku" value="<?= esc($buku['kode_buku'] ?? '') ?>" required>
</div>

<div class="form-group">
<label>Nama Buku</label>
<input type="text" name="nama_buku" value="<?= esc($buku['nama_buku'] ?? '') ?>" required>
</div>

<div class="form-group">
<label>Penulis</label>
<input type="text" name="penulis" value="<?= esc($buku['penulis'] ?? '') ?>">
</div>

<div class="form-group">
<label>Kategori</label>
<input type="text" name="kategori" value="<?= esc($buku['kategori'] ?? '') ?>" required>
</div>

<div class="form-group">
<label>Penerbit</label>
<input type="text" name="penerbit" value="<?= esc($buku['penerbit'] ?? '') ?>">
</div>

<div class="form-group">
<label>Tahun Terbit</label>
<input type="text" name="tahun" value="<?= esc($buku['tahun_terbit'] ?? '') ?>">
</div>

<div class="form-group">
<label>Tempat Terbit</label>
<input type="text" name="tempat_terbit" value="<?= esc($buku['tempat_terbit'] ?? '') ?>">
</div>

<div class="form-group">
<label>Salinan</label>
<input type="text" name="salinan" placeholder="Jumlah salinan (opsional)" value="<?= esc($buku['salinan'] ?? '') ?>">
</div>

<div class="form-group">
<label>ISBN/ISSN</label>
<input type="text" name="isbn_issn" value="<?= esc($buku['isbn_issn'] ?? '') ?>">
</div>

<div class="form-group">
<label>Sinopsis</label>
<textarea name="sinopsis" style="width:100%;min-height:100px;padding:12px;border:1px solid #d0d7e2;border-radius:8px;font-size:14px;"><?= esc($buku['sinopsis'] ?? '') ?></textarea>
</div>

<div class="form-group">
<label>Cover Buku</label>
<?php if (!empty($buku['cover'])): ?>
<div style="margin-bottom:10px;">
<img src="<?= base_url('uploads/' . $buku['cover']) ?>" alt="Cover" style="max-width:150px;border-radius:8px;">
<p style="font-size:12px;color:#666;margin:5px 0 0 0;">Cover saat ini</p>
</div>
<?php endif; ?>
<input type="file" name="cover">
</div>

<div class="btn-area">
<button type="submit" class="btn btn-update">💾 Perbarui</button>
<a href="<?= base_url('/buku-perpus') ?>" class="btn btn-back">⬅ Kembali</a>
</div>

</form>

</div>
</div>

</body>
</html>
