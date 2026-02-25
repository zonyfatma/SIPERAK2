<?php namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\PeminjamanModel;
use App\Models\UserModel; // ✅ Tambahan untuk update password

class Siswa extends BaseController
{
    public function index()
    {
        $session = session();
        $nis = $session->get('nis');

        $peminjamanModel = new PeminjamanModel();
        $siswaModel = new SiswaModel();

        // Ambil data siswa berdasarkan NIS
        $siswa = $siswaModel->where('nis', $nis)->first();

        if (!$siswa) {
            return redirect()->to('/login')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Statistik
        $data['butuh_dijamin'] = $peminjamanModel
            ->where('nis', $nis)
            ->where('status', 'Disetujui')
            ->countAllResults();

        $data['jatuh_tempo'] = $peminjamanModel
            ->where('nis', $nis)
            ->where('status', 'Terlambat')
            ->countAllResults();

        // Notifikasi
        $data['notifikasi'] = $peminjamanModel
            ->select('peminjaman.*, buku.nama_buku as judul_buku')
            ->join('buku', 'buku.id = peminjaman.buku_id')
            ->where('peminjaman.nis', $nis)
            ->orderBy('tanggal_pinjam', 'DESC')
            ->limit(5)
            ->findAll();

        // Pinjaman aktif
        $data['pinjaman'] = $peminjamanModel
            ->select('peminjaman.*, buku.nama_buku as judul_buku')
            ->join('buku', 'buku.id = peminjaman.buku_id')
            ->where('peminjaman.nis', $nis)
            ->where('status', 'Disetujui')
            ->findAll();

        $data['siswa'] = $siswa;
        $data['title'] = 'Dashboard Siswa';

        return view('siswa_view', $data);
    }


 public function profil()
{
    $session = session();
    $id_siswa = $session->get('user_id');

    $model = new SiswaModel();
    $data['siswa'] = $model->find($id_siswa);

    if (!$data['siswa']) {
        return redirect()->to('/siswa')->with('error', 'Data siswa tidak ditemukan.');
    }

    return view('profil_siswa', $data);
}


    public function updateProfil()
    {
        $session = session();
        $id_siswa = $session->get('user_id');

        // tidak memungkinkan perubahan NIS sehingga kita tidak membandingkannya

        // Aturan validasi
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'kelas' => 'required|max_length[10]',
            'email' => "permit_empty|valid_email|is_unique[users.email,id,{$id_siswa}]",
            'telepon' => 'permit_empty|max_length[15]',
            'alamat' => 'permit_empty|max_length[255]',
            'jenis_kelamin' => 'permit_empty',
            'foto'  => 'if_exist|max_size[foto,5120]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
            
            // ✅ Tambahan validasi password (opsional)
            'password' => 'permit_empty|min_length[6]'
        ];

        // NIS tidak divalidasi di sini karena tidak boleh diubah


        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
    'nama'          => $this->request->getPost('nama'),
    // NIS tidak diperbarui
    'kelas'         => $this->request->getPost('kelas'),
    'telepon'       => $this->request->getPost('telepon'),
    'alamat'        => $this->request->getPost('alamat'),
    'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
];

$email = $this->request->getPost('email');

if (!empty($email)) {
    $data['email'] = $email;
}
        // =========================
        // ✅ UPDATE PASSWORD (BARU)
        // =========================
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userModel = new UserModel();
            $userModel->update($id_siswa, [
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
        }

        // Hapus foto jika diminta
        if ($this->request->getPost('hapus_foto')) {
            $model = new SiswaModel();
            $siswaLama = $model->find($id_siswa);
            if ($siswaLama && !empty($siswaLama['foto']) && file_exists(FCPATH . 'uploads/foto_siswa/' . $siswaLama['foto'])) {
                unlink(FCPATH . 'uploads/foto_siswa/' . $siswaLama['foto']);
            }
            $data['foto'] = null;
        }

        // Upload file baru jika ada
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/foto_siswa', $namaFoto);

            // hapus lama sebelumnya jika belum dihapus
            if (isset($siswaLama) && !empty($siswaLama['foto']) && file_exists(FCPATH . 'uploads/foto_siswa/' . $siswaLama['foto'])) {
                unlink(FCPATH . 'uploads/foto_siswa/' . $siswaLama['foto']);
            }

            $data['foto'] = $namaFoto;
        }

        $model = new SiswaModel();
        if ($model->update($id_siswa, $data)) {

            // Update session
            $session->set('nama', $data['nama']);
            $session->set('kelas', $data['kelas']);

            if (isset($data['foto'])) {
                $session->set('foto', $data['foto']);
            }

            return redirect()->to('/siswa/profil')->with('success', 'Profil berhasil diperbarui.');
        } else {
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

    public function about()
    {
        if (!is_role_logged_in('siswa')) {
            return redirect()->to('/login');
        }

        $guruModel = new \App\Models\GuruModel();
        // tampilkan guru yang masih menjabat (role guru + status aktif)
        $data['guru'] = $guruModel
            ->where('role', 'guru')
            ->where('status', 'aktif')
            ->findAll();
        return view('about_guru', $data);
    }
}