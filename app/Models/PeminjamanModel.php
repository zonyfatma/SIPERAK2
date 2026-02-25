<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'nis',
        'buku_id',
        'tipe_buku',
        'tanggal_pinjam',
        'tanggal_kembali',
        'durasi_hari',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat    = 'datetime';

    /*
    =========================
    VALIDATION
    =========================
    */
    protected $validationRules = [
        'nis'            => 'required',
        'buku_id'        => 'required|integer',
        'tanggal_pinjam' => 'required|valid_date',
        'durasi_hari'    => 'required|integer',
        'status'         => 'in_list[Diproses,Disetujui,Ditolak,Terlambat,Kembali]'
    ];

    protected $validationMessages = [
        'nis' => [
            'required' => 'NIS wajib diisi'
        ],
        'buku_id' => [
            'required' => 'Buku wajib dipilih'
        ],
        'status' => [
            'in_list' => 'Status tidak valid'
        ]
    ];

    /*
    =========================
    ADMIN - SEMUA PEMINJAMAN
    =========================
    */
    public function getAllWithDetail()
    {
        $db = \Config\Database::connect();
        
        // Use UNION to get peminjaman from both BOS and Perpustakaan tables
        $query = "
            SELECT 
                p.id,
                p.nis,
                p.buku_id,
                p.tipe_buku,
                p.tanggal_pinjam,
                p.durasi_hari,
                p.status,
                p.tanggal_kembali,
                p.created_at,
                p.updated_at,
                b.nama_buku,
                b.cover,
                COALESCE(s.nama, g.nama) as nama,
                COALESCE(s.kelas, g.kelas) as kelas
            FROM peminjaman p
            LEFT JOIN buku_bos b ON b.id = p.buku_id AND p.tipe_buku = 'BOS'
            LEFT JOIN buku_perpustakaan b2 ON b2.id = p.buku_id AND p.tipe_buku = 'PERPUSTAKAAN'
            LEFT JOIN users s ON s.nis = p.nis
            LEFT JOIN users g ON g.nip = p.nis
            WHERE TRUE
            ORDER BY p.created_at DESC
        ";
        
        return $db->query($query)->getResultArray();
    }


    /*
    =========================
    SISWA - PINJAMAN SAYA
    =========================
    */
    public function getByNis($nis)
    {
        $db = \Config\Database::connect();
        
        $query = "
            SELECT 
                p.id,
                p.nis,
                p.buku_id,
                p.tipe_buku,
                p.tanggal_pinjam,
                p.durasi_hari,
                p.status,
                p.tanggal_kembali,
                p.created_at,
                p.updated_at,
                COALESCE(b.nama_buku, b2.nama_buku) as nama_buku,
                COALESCE(b.cover, b2.cover) as cover
            FROM peminjaman p
            LEFT JOIN buku_bos b ON b.id = p.buku_id AND p.tipe_buku = 'BOS'
            LEFT JOIN buku_perpustakaan b2 ON b2.id = p.buku_id AND p.tipe_buku = 'PERPUSTAKAAN'
            WHERE p.nis = ?
            ORDER BY p.created_at DESC
        ";
        
        return $db->query($query, [$nis])->getResultArray();
    }

    /*
    =========================
    CEK PINJAMAN AKTIF SISWA
    (Diproses + Disetujui)
    =========================
    */
    public function countPinjamanAktif($nis)
    {
        return $this->where('nis', $nis)
            ->whereIn('status', ['Diproses', 'Disetujui'])
            ->countAllResults();
    }

    /*
    =========================
    CEK SUDAH PINJAM BUKU
    =========================
    */
    public function alreadyBorrowed($nis, $buku_id)
    {
        return $this->where('nis', $nis)
            ->where('buku_id', $buku_id)
            ->whereIn('status', ['Diproses', 'Disetujui'])
            ->first();
    }

    /*
    =========================
    ADMIN - SETUJUI PINJAMAN
    =========================
    */
    public function approve($id)
{
    $peminjaman = $this->find($id);
    $durasi = $peminjaman['durasi_hari'];
    $tgl_kembali = date('Y-m-d', strtotime($peminjaman['tanggal_pinjam'] . " + $durasi days"));
    
    return $this->update($id, [
        'status' => 'Disetujui',
        'tanggal_kembali' => $tgl_kembali
    ]);
}

    /*
    =========================
    ADMIN - TOLAK PINJAMAN
    =========================
    */
    public function reject($id)
    {
        return $this->update($id, [
            'status' => 'Ditolak'
        ]);
    }
}
