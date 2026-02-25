<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\PeminjamanModel;

class PeminjamanSiswa extends BaseController
{
    /*
    =========================
    LIST BUKU UNTUK SISWA
    =========================
    */
    public function index($tipe_buku = 'BOS')
    {
        // proteksi login + role
        if (!is_role_logged_in('siswa')) {
            return redirect()->to('/login');
        }

        // Validasi tipe_buku
        $tipe_buku = strtoupper($tipe_buku);
        if (!in_array($tipe_buku, ['BOS', 'PERPUSTAKAAN'])) {
            $tipe_buku = 'BOS';
        }

        $db = \Config\Database::connect();
        $bukuModel = new BukuModel();

        // Ambil buku sesuai tipe
        if ($tipe_buku === 'PERPUSTAKAAN') {
            $data['buku'] = $db->table('buku_perpustakaan')->get()->getResultArray();
        } else {
            $data['buku'] = $bukuModel->findAll();
        }

        $data['tipe_buku'] = $tipe_buku;

        // chunk menjadi halaman/slides 20 buku per slide
        $data['slides'] = array_values(array_chunk($data['buku'], 20));

        return view('buku_view_siswa', $data);
    }

    /*
    =========================
    AJUKAN PEMINJAMAN
    =========================
    */
    public function pinjam($buku_id = null)
    {
        // allow both siswa and guru to submit pinjam (guru stored in same 'nis' column)
        if (!is_role_logged_in('siswa') && !is_role_logged_in('guru')) {
            return redirect()->to('/login');
        }

        // Ambil data dari POST
        $buku_id = $this->request->getPost('buku_id');
        $tipe_buku = $this->request->getPost('tipe_buku') ?? 'BOS';
        $durasi = (int) ($this->request->getPost('durasi') ?? 7);

        // Validasi tipe_buku
        $tipe_buku = strtoupper($tipe_buku);
        if (!in_array($tipe_buku, ['BOS', 'PERPUSTAKAAN'])) {
            $tipe_buku = 'BOS';
        }

        // Validasi buku_id
        $buku_id = (int) $buku_id;
        if (!$buku_id || $buku_id <= 0) {
            return redirect()->back()->with('error', 'Silakan pilih buku untuk dipinjam.');
        }

        // Validasi durasi
        if ($durasi < 1 || $durasi > 90) {
            $durasi = 7;
        }

        // Ambil identifier dari session: siswa -> nis, guru -> nip
        $nis = null;
        if (is_role_logged_in('siswa')) {
            $nis = role_get('siswa', 'nis', null);
            $redirectTo = '/siswa/peminjaman';
        } else {
            $nis = role_get('guru', 'nip', null);
            $redirectTo = '/guru/peminjaman';
        }

        if (!$nis) {
            return redirect()->back()->with('error', 'Session tidak valid. Silakan login ulang.');
        }

        $peminjamanModel = new PeminjamanModel();

        // Cek apakah siswa sudah meminjam buku ini (Diproses + Disetujui) dengan tipe_buku yang sama
        if ($peminjamanModel
                ->where('nis', $nis)
                ->where('buku_id', $buku_id)
                ->where('tipe_buku', $tipe_buku)
                ->whereIn('status', ['Diproses', 'Disetujui'])
                ->first()) {
            return redirect()->back()
                ->with('error', 'Anda sudah meminjam buku ini. Harap kembalikan terlebih dahulu.');
        }

        // Batasi maksimal 3 pinjaman aktif (Diproses + Disetujui)
        if ($peminjamanModel
                ->where('nis', $nis)
                ->whereIn('status', ['Diproses', 'Disetujui'])
                ->countAllResults() >= 3) {
            return redirect()->back()
                ->with('error', 'Anda sudah memiliki 3 peminjaman aktif. Harap tunggu approval atau kembalikan buku terlebih dahulu.');
        }

        // Siapkan data peminjaman
        $data_pinjam = [
            'nis'            => $nis,
            'buku_id'        => $buku_id,
            'tipe_buku'      => $tipe_buku,
            'tanggal_pinjam' => date('Y-m-d'),
            'durasi_hari'    => $durasi,
            'status'         => 'Diproses'
        ];

        // Simpan peminjaman
        if (!$peminjamanModel->save($data_pinjam)) {
            $errors = $peminjamanModel->errors();
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan permintaan peminjaman. ' . implode(', ', $errors));
        }

        // Redirect ke halaman peminjaman sesuai role dengan pesan sukses
        return redirect()->to($redirectTo)
            ->with('success', '✅ Permintaan peminjaman berhasil dikirim! Silakan tunggu persetujuan dari admin.');
    }

    /*
    =========================
    RIWAYAT PINJAMAN SISWA
    =========================
    */
    public function riwayat()
    {
        if (!is_role_logged_in('siswa')) {
            return redirect()->to('/login');
        }

        $model = new PeminjamanModel();

        $data['pinjaman'] = $model->getByNis(role_get('siswa', 'nis', session()->get('nis')));

        return view('peminjaman_siswa_view', $data);
    }
}
