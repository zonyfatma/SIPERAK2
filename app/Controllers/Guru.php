<?php

namespace App\Controllers;

use App\Models\GuruModel;
use App\Models\PeminjamanModel;
use App\Models\BukuModel;
use App\Models\UserModel;

class Guru extends BaseController
{
    public function index()
    {
        $session = session();
        $nip = $session->get('nip');

        $peminjamanModel = new PeminjamanModel();
        $guruModel = new GuruModel();

        // Ambil data guru berdasarkan NIP (gunakan role 'guru')
        $guru = role_get('guru', 'nip', $nip);
        if (!$guru) {
            return redirect()->to('/login')->with('error', 'Data guru tidak ditemukan.');
        }

        // Statistik - menggunakan NIP guru
        $data['butuhDipinjam'] = $peminjamanModel
            ->where('nis', $nip)  // Gunakan NIP di kolom nis
            ->where('status', 'Disetujui')
            ->countAllResults();

        $data['jatuhTempo'] = $peminjamanModel
            ->where('nis', $nip)
            ->where('status', 'Terlambat')
            ->countAllResults();

        // Notifikasi
        $data['notifikasi'] = $peminjamanModel
            ->select('peminjaman.*, buku.nama_buku as judul_buku')
            ->join('buku_bos as buku', 'buku.id = peminjaman.buku_id', 'left')
            ->where('peminjaman.nis', $nip)
            ->orderBy('tanggal_pinjam', 'DESC')
            ->limit(5)
            ->findAll();

        // Pinjaman aktif
        $data['pinjaman'] = $peminjamanModel
            ->select('peminjaman.*, buku.nama_buku as judul_buku, buku.cover')
            ->join('buku_bos as buku', 'buku.id = peminjaman.buku_id', 'left')
            ->where('peminjaman.nis', $nip)
            ->where('status', 'Disetujui')
            ->findAll();

        $data['guru'] = $guru;
        $data['title'] = 'Dashboard Guru';

        return view('guru_view', $data);
    }

    public function profil()
    {
        $session = session();
        $id_guru = $session->get('user_id');

        $model = new GuruModel();
        $data['guru'] = $model->find($id_guru);

        if (!$data['guru']) {
            return redirect()->to('/guru')->with('error', 'Data guru tidak ditemukan.');
        }

        return view('profil_guru', $data);
    }

    public function updateProfil()
    {
        $session = session();
        $id_guru = $session->get('user_id');

        // ambil nilai NIP saat ini untuk dibandingkan
        $modelGuru = new GuruModel();
        $existing = $modelGuru->find($id_guru);
        $currentNip = $existing['nip'] ?? '';
        $submittedNip = $this->request->getPost('nip');

        // Aturan validasi dasar
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "permit_empty|valid_email|is_unique[users.email,id,{$id_guru}]",
            'telepon' => 'permit_empty|max_length[15]',
            'alamat' => 'permit_empty|max_length[255]',
            'jenis_kelamin' => 'permit_empty',
            'foto'  => 'if_exist|max_size[foto,5120]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
            'password' => 'permit_empty|min_length[6]'
        ];

        // cuma cek unik nip jika berubah
        if ($submittedNip !== $currentNip) {
            $rules['nip'] = "required|min_length[5]|max_length[20]|is_unique[users.nip,id,{$id_guru}]";
        } else {
            $rules['nip'] = 'required|min_length[5]|max_length[20]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
    'nama'          => $this->request->getPost('nama'),
    // NIP tidak diperbarui
    'kelas'         => $this->request->getPost('kelas'),
    'telepon'       => $this->request->getPost('telepon'),
    'alamat'        => $this->request->getPost('alamat'),
    'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
];

$email = $this->request->getPost('email');

if (!empty($email)) {
    $data['email'] = $email;
}

        // Update password jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userModel = new UserModel();
            $userModel->update($id_guru, [
                'password' => hash('sha256', $password)
            ]);
        }

        // Hapus foto jika diminta
        if ($this->request->getPost('hapus_foto')) {
            $model = new GuruModel();
            $guruLama = $model->find($id_guru);
            if ($guruLama && !empty($guruLama['foto']) && file_exists(FCPATH . 'uploads/foto_guru/' . $guruLama['foto'])) {
                unlink(FCPATH . 'uploads/foto_guru/' . $guruLama['foto']);
            }
            $data['foto'] = null;
        }

        // Upload file baru jika ada
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/foto_guru', $namaFoto);

            // hapus lama sebelumnya jika belum dihapus
            if (isset($guruLama) && !empty($guruLama['foto']) && file_exists(FCPATH . 'uploads/foto_guru/' . $guruLama['foto'])) {
                unlink(FCPATH . 'uploads/foto_guru/' . $guruLama['foto']);
            }

            $data['foto'] = $namaFoto;
        }

        $model = new GuruModel();
        if ($model->update($id_guru, $data)) {

            // Update session
            $session->set('nama', $data['nama']);

            if (isset($data['foto'])) {
                $session->set('foto', $data['foto']);
            }

            return redirect()->to('/guru/profil')->with('success', 'Profil berhasil diperbarui.');
        } else {
            // collect errors to help debugging
            $errors = $model->errors();
            $db      = \Config\Database::connect();
            $dbErr   = $db->error();
            $msg     = 'Gagal memperbarui profil.';
            if (!empty($errors)) {
                $msg .= ' ' . implode(' ', $errors);
            }
            if (!empty($dbErr['message'])) {
                $msg .= ' DB Error: ' . $dbErr['message'];
            }
            return redirect()->back()->withInput()->with('error', $msg);
        }
    }

    // Form peminjaman (daftar buku tersedia)
    public function peminjaman($tipe_buku = 'BOS')
    {
        if (!is_role_logged_in('guru')) {
            return redirect()->to('/login');
        }

        // Validasi tipe_buku
        $tipe_buku = strtoupper($tipe_buku);
        if (!in_array($tipe_buku, ['BOS', 'PERPUSTAKAAN'])) {
            $tipe_buku = 'BOS';
        }

        $db = \Config\Database::connect();
        $bukuModel = new BukuModel();
        
        // Tampilkan buku sesuai tipe
        if ($tipe_buku === 'PERPUSTAKAAN') {
            $data['buku'] = $db->table('buku_perpustakaan')->get()->getResultArray();
        } else {
            $data['buku'] = $bukuModel
                ->where('sumber_buku', 'BOS')
                ->orWhere('sumber_buku', 'bos')
                ->findAll();
        }

        // Siapkan slides (10 buku per slide) untuk slider
        // chunk menjadi halaman/slides 20 buku per slide
        $data['slides'] = array_values(array_chunk($data['buku'], 20));

        $data['tipe_buku'] = $tipe_buku;
        $data['namaGuru'] = session()->get('nama');

        return view('guru_peminjaman_view', $data);
    }

    // Pinjaman saya view
    public function pinjaman()
    {
        if (!is_role_logged_in('guru')) {
            return redirect()->to('/login');
        }

        $nip = session()->get('nip');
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
        
        $data['pinjaman'] = $db->query($query, [$nip])->getResultArray();
        $data['namaGuru'] = session()->get('nama');

        return view('guru_pinjaman_view', $data);
    }

    // Notifikasi  
    public function notifikasi()
    {
        if (!is_role_logged_in('guru')) {
            return redirect()->to('/login');
        }

        $nip = role_get('guru', 'nip', session()->get('nip'));
        $peminjamanModel = new PeminjamanModel();

        $data['notifikasi'] = [];

        try {
            $data['notifikasi'] = $peminjamanModel
                ->select('peminjaman.*, buku.nama_buku, buku.cover')
                ->join('buku_bos as buku', 'buku.id = peminjaman.buku_id', 'left')
                ->where('peminjaman.nis', $nip)
                ->whereIn('peminjaman.status', ['Disetujui', 'Ditolak', 'Terlambat', 'Kembali'])
                ->orderBy('peminjaman.updated_at', 'DESC')
                ->findAll();
        } catch (\Exception $e) {}

        return view('notifikasi_guru', $data);
    }
}
