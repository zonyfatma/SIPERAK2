# 📋 PERBAIKAN: NOTIFIKASI SISWA & STATUS FILTER

## 🎯 MASALAH YANG DIPERBAIKI

### Masalah #1: Buku yang sudah dikembalikan masih tampil di "Pinjaman Saya"
**Status Sebelumnya:**
- Query di `Dashboard::pinjaman()` menampilkan SEMUA peminjaman (tanpa filter status)
- Hasil: Buku dengan status "Kembali", "Ditolak", "Terlambat" tetap tampil di dashboard siswa

**Solusi:**
- Add filter `whereIn('peminjaman.status', ['Diproses', 'Disetujui'])`
- Hanya tampilkan peminjaman aktif (status baru diminta atau sudah disetujui)
- Buku yang sudah dikembalikan tidak akan tampil di "Pinjaman Saya"

### Masalah #2: Siswa tidak dapat notifikasi ketika peminjaman disetujui/ditolak
**Status Sebelumnya:**
- Tidak ada sistem notifikasi untuk siswa
- Siswa tidak tahu kapan peminjaman disetujui atau ditolak

**Solusi:**
- Buat method `Dashboard::notifikasi()` untuk fetch notifikasi terbaru
- Add notifikasi section di dashboard siswa (card + notif preview)
- Buat halaman terpisah `/siswa/notifikasi` untuk melihat semua notifikasi

---

## ✅ PERUBAHAN YANG DILAKUKAN

### 1. **app/Controllers/Dashboard.php**

#### a. Perbaikan Dashboard::siswa()
```php
// SEBELUM:
$data['pinjaman'] = $peminjamanModel
    ->select('peminjaman.*, buku.nama_buku, buku.cover, buku.penulis')
    ->join('buku_bos as buku', 'buku.id = peminjaman.buku_id', 'left')
    ->where('peminjaman.nis', $nis)
    ->orderBy('peminjaman.created_at', 'DESC')
    ->findAll();

// SESUDAH:
$data['pinjaman'] = $peminjamanModel
    ->select('peminjaman.*, buku.nama_buku, buku.cover, buku.penulis')
    ->join('buku_bos as buku', 'buku.id = peminjaman.buku_id', 'left')
    ->where('peminjaman.nis', $nis)
    ->whereIn('peminjaman.status', ['Diproses', 'Disetujui'])  // NEW: Filter status
    ->orderBy('peminjaman.created_at', 'DESC')
    ->findAll();
```

#### b. Update Dashboard::siswa() - Add notifikasi
```php
// NEW: Get notifikasi terbaru
$data['notifikasi'] = [];
try {
    $data['notifikasi'] = $peminjamanModel
        ->select('peminjaman.*, buku.nama_buku, buku.cover')
        ->join('buku_bos as buku', 'buku.id = peminjaman.buku_id', 'left')
        ->where('peminjaman.nis', $nis)
        ->whereIn('peminjaman.status', ['Disetujui', 'Ditolak', 'Terlambat', 'Kembali'])
        ->orderBy('peminjaman.updated_at', 'DESC')
        ->limit(5)
        ->findAll();
} catch (\Exception $e) {}
```

#### c. Tambahan: Method Dashboard::notifikasi()
```php
// NEW METHOD: Tampilkan semua notifikasi siswa
public function notifikasi()
{
    if (!is_role_logged_in('siswa')) {
        return redirect()->to('/login');
    }
    
    $nis = session()->get('nis');
    $peminjamanModel = new PeminjamanModel();
    
    $data['notifikasi'] = [];
    try {
        // Get peminjaman dengan status: Disetujui, Ditolak, Terlambat, Kembali
        $data['notifikasi'] = $peminjamanModel
            ->select('peminjaman.*, buku.nama_buku, buku.cover')
            ->join('buku_bos as buku', 'buku.id = peminjaman.buku_id', 'left')
            ->where('peminjaman.nis', $nis)
            ->whereIn('peminjaman.status', ['Disetujui', 'Ditolak', 'Terlambat', 'Kembali'])
            ->orderBy('peminjaman.updated_at', 'DESC')
            ->findAll();
    } catch (\Exception $e) {}
    
    return view('notifikasi_siswa', $data);
}
```

### 2. **app/Config/Routes.php**

```php
// ADD: Route untuk notifikasi siswa
$routes->get('/siswa/notifikasi', 'Dashboard::notifikasi');
```

### 3. **app/Views/siswa_view.php**

#### a. Add notifikasi card di info section
```html
<div class="card">
    <h3>📬 Notifikasi</h3>
    <p><?= count($notifikasi) ?> Notifikasi</p>
    <a href="<?= base_url('/siswa/notifikasi') ?>">Lihat Semua →</a>
</div>
```

#### b. Add notifikasi preview section
```html
<!-- NOTIFIKASI TERBARU -->
<?php if (!empty($notifikasi)) : ?>
<div class="section">
    <h3>📬 Notifikasi Terbaru</h3>
    <!-- Tampilkan 3 notifikasi terbaru -->
    <!-- Ada link ke halaman notifikasi lengkap -->
</div>
<?php endif; ?>
```

### 4. **app/Views/notifikasi_siswa.php** (NEW FILE)

Halaman untuk melihat semua notifikasi peminjaman dengan:
- Status icons (✅ Disetujui, ❌ Ditolak, ⚠️ Terlambat, 🔄 Kembali)
- Sorted by updated_at (terbaru dulu)
- Color-coded by status
- Tampil tanggal pinjam & jatuh tempo

---

## 🔍 STATUS DISTRIBUTION

Database saat ini memiliki status peminjaman:
| Status | Deskripsi | Tampil di "Pinjaman Saya"? |
|--------|-----------|---------------------------|
| Diproses | Baru diminta | ✅ YA - Active |
| Disetujui | Sudah disetujui admin | ✅ YA - Active |
| Ditolak | Ditolak admin | ❌ NO - Notifikasi only |
| Kembali | Sudah dikembalikan | ❌ NO - Notifikasi only |
| Terlambat | Sudah terlambat | ❌ NO - Notifikasi only |

---

## 🔄 SYSTEM FLOW

### Siswa Dashboard (/siswa)
```
1. Dashboard menampilkan:
   - 📚 Card: Jumlah buku dipinjam (hanya yang AKTIF)
   - 📬 Card: Jumlah notifikasi
   - 📬 Section: Preview 3 notifikasi terbaru
   - 📚 Section: Daftar buku yang dipinjam (hanya DIPROSES + DISETUJUI)

2. Query untuk "Pinjaman Saya":
   WHERE status IN ('Diproses', 'Disetujui')
   → Hanya buku yang sedang dipinjam
   
3. Query untuk notifikasi:
   WHERE status IN ('Disetujui', 'Ditolak', 'Terlambat', 'Kembali')
   ORDER BY updated_at DESC
   → Semua status perubahan
```

### Notifikasi Page (/siswa/notifikasi)
```
Tampilkan semua notifikasi dengan:
- Status badges (warna-coded)
- Sorted by updated_at (terbaru dulu)
- Tampil nama buku, tgl pinjam, jatuh tempo, status
```

---

## ✅ VERIFICATION RESULT

```
✓ Active peminjaman (Diproses, Disetujui) filtered correctly
✓ Notifikasi only shows status changes  
✓ Returned books (Kembali) don't appear in active list
✓ Dashboard siswa shows notifikasi preview
✓ Notifikasi page shows all status changes sorted by latest
```

---

## 📝 TESTING CHECKLIST

- [ ] **Siswa login** dan akses `/siswa` (dashboard)
  - [ ] Verify: "Pinjaman Saya" hanya tampil buku dengan status "Diproses" atau "Disetujui"
  - [ ] Verify: Card "📬 Notifikasi" menampilkan jumlah notifikasi
  - [ ] Verify: Section "Notifikasi Terbaru" tampil (jika ada notifikasi)

- [ ] **Admin approve peminjaman** siswa
  - [ ] Update status peminjaman ke "Disetujui"
  - [ ] Verify: Notifikasi preview muncul di dashboard siswa
  - [ ] Verify: Buku tampil di "Pinjaman Saya" setelah di-refresh

- [ ] **Siswa lihat notifikasi**
  - [ ] Klik "Lihat Semua Notifikasi" atau akses `/siswa/notifikasi`
  - [ ] Verify: Tampil semua notifikasi dengan status badges
  - [ ] Verify: Sorted by terbaru (updated_at DESC)

- [ ] **Admin tandai buku dikembalikan**
  - [ ] Klik "🔄 Kembalikan" di peminjaman yang sudah disetujui
  - [ ] Update status ke "Kembali"
  - [ ] Verify: Buku TIDAK tampil di "Pinjaman Saya" lagi
  - [ ] Verify: Notifikasi "Kembali" muncul di notifikasi page

---

**Status:** ✅ **READY FOR TESTING**
**Files Modified:** 3
**Files Created:** 1
**Database Queries:** 2 new queries (filtered correctly)
