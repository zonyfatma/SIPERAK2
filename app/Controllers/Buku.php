<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    // ===============================
    // 📚 SEMUA BUKU
    // ===============================
    public function index()
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        $model = new BukuModel();

        $data = [
            'nama' => 'Data Buku',
            'buku'  => $model->findAll()
        ];

        return view('buku_view', $data);
    }

    public function tambah()
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        return view('buku/tambah');
    }

    public function simpan()
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        $model = new BukuModel();

        $file   = $this->request->getFile('cover');
        $namaFile = null;
        $isbn   = $this->request->getPost('isbn');
        $sinopsis = $this->request->getPost('sinopsis');

        if ($isbn) {
            $gb = $this->fetchGoogleBooks($isbn);
            if ($gb) {
                if (empty($sinopsis) && isset($gb['description'])) {
                    $sinopsis = $gb['description'];
                }
                if ($file && !$file->isValid() && !empty($gb['imageLinks']['thumbnail'])) {
                    $namaFile = $this->downloadImage($gb['imageLinks']['thumbnail']);
                }
            }
        }

        if ($file && $file->isValid()) {
            $namaFile = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/', $namaFile);
        }

        $model->save([
            'kode_buku' => $this->request->getPost('kode_buku'),
            'nama_buku' => $this->request->getPost('nama_buku'),
            'kategori'  => $this->request->getPost('kategori'),
            'isbn'      => $isbn,
            'sinopsis'  => $sinopsis,
            'cover'     => $namaFile
        ]);

        return redirect()->to('/buku')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        $model = new BukuModel();
        $buku = $model->find($id);

        if (!$buku) {
            return redirect()->to('/buku')->with('error', 'Data tidak ditemukan');
        }

        return view('buku_edit', ['buku' => $buku]);
    }

    public function update($id)
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        $model = new BukuModel();
        $buku  = $model->find($id);

        if (!$buku) {
            return redirect()->to('/buku')->with('error', 'Data tidak ditemukan');
        }

        $file     = $this->request->getFile('cover');
        $namaFile = $buku['cover'];
        $isbn     = $this->request->getPost('isbn');
        $sinopsis = $this->request->getPost('sinopsis');

        if ($isbn) {
            $gb = $this->fetchGoogleBooks($isbn);
            if ($gb) {
                if (empty($sinopsis) && isset($gb['description'])) {
                    $sinopsis = $gb['description'];
                }
                if ($file && !$file->isValid() && !empty($gb['imageLinks']['thumbnail'])) {
                    $namaFile = $this->downloadImage($gb['imageLinks']['thumbnail']);
                }
            }
        }

        if ($file && $file->isValid()) {
            $namaFile = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/', $namaFile);

            if ($buku['cover'] && file_exists(ROOTPATH . 'public/uploads/' . $buku['cover'])) {
                unlink(ROOTPATH . 'public/uploads/' . $buku['cover']);
            }
        }

        $model->update($id, [
            'kode_buku' => $this->request->getPost('kode_buku'),
            'nama_buku' => $this->request->getPost('nama_buku'),
            'kategori'  => $this->request->getPost('kategori'),
            'isbn'      => $isbn,
            'sinopsis'  => $sinopsis,
            'cover'     => $namaFile
        ]);

        return redirect()->to('/buku')->with('success', 'Buku berhasil diperbarui');
    }

    public function hapus($id)
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        $model = new BukuModel();
        $buku  = $model->find($id);

        if ($buku && $buku['cover'] && file_exists(ROOTPATH . 'public/uploads/' . $buku['cover'])) {
            unlink(ROOTPATH . 'public/uploads/' . $buku['cover']);
        }

        $model->delete($id);

        return redirect()->to('/buku')->with('success', 'Buku berhasil dihapus');
    }

    // ===============================
    // 📘 BUKU BOS
    // ===============================

    public function bos()
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        $model = new BukuModel();

        $data = [
            'nama'  => 'Data Buku BOS',
            'judul' => 'Daftar Buku BOS',
            'buku'  => $model->where('sumber_buku', 'BOS')->findAll()
        ];

        return view('buku/bos/index', $data);
    }

    public function tambahBos()
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        return view('buku/bos/tambah');
    }

    public function simpanBos()
    {
        if (!is_role_logged_in('admin')) {
            return redirect()->to('/login');
        }

        $model = new BukuModel();

        $file   = $this->request->getFile('cover');
        $namaFile = null;
        $isbn   = $this->request->getPost('isbn');
        $sinopsis = $this->request->getPost('sinopsis');

        if ($isbn) {
            $gb = $this->fetchGoogleBooks($isbn);
            if ($gb) {
                if (empty($sinopsis) && isset($gb['description'])) {
                    $sinopsis = $gb['description'];
                }
                if ($file && !$file->isValid() && !empty($gb['imageLinks']['thumbnail'])) {
                    $namaFile = $this->downloadImage($gb['imageLinks']['thumbnail']);
                }
            }
        }

        if ($file && $file->isValid()) {
            $namaFile = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/', $namaFile);
        }

        $model->insert([
            'kode_buku'    => $this->request->getPost('kode_buku'),
            'nama_buku'    => $this->request->getPost('nama_buku'),
            'penulis'      => $this->request->getPost('penulis'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'kategori_id'  => $this->request->getPost('kategori_id'),
            'isbn'         => $isbn,
            'sinopsis'     => $sinopsis,
            'stok'         => $this->request->getPost('stok'),
            'lokasi_rak'   => $this->request->getPost('lokasi_rak'),
            'status'       => 'Tersedia',
            'sumber_buku'  => 'BOS',
            'cover'        => $namaFile
        ]);

        return redirect()->to('/buku-bos')->with('success', 'Buku BOS berhasil ditambahkan');
    }

// ===============================
// 📦 GOOGLE BOOKS HELPERS
// ===============================

private function fetchGoogleBooks(string $keyword)
{
    if (!$keyword) return null;

    $client = \Config\Services::curlrequest();

    try {
        $response = $client->get(
            'https://www.googleapis.com/books/v1/volumes',
            [
                'query' => ['q' => $keyword],
                'timeout' => 5
            ]
        );
    } catch (\Exception $e) {
        return null;
    }

    if ($response->getStatusCode() !== 200) return null;

    $body = json_decode($response->getBody(), true);

    return $body['items'][0]['volumeInfo'] ?? null;
}


private function downloadImage(string $url)
{
    if (empty($url)) return null;

    $client = \Config\Services::curlrequest();

    try {
        $resp = $client->get($url, ['timeout' => 5]);
    } catch (\Exception $e) {
        return null;
    }

    if ($resp->getStatusCode() !== 200) return null;

    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
    if (!$ext) $ext = 'jpg';

    $filename = uniqid('gb_') . '.' . $ext;
    $path = ROOTPATH . 'public/uploads/' . $filename;

    file_put_contents($path, $resp->getBody());

    return $filename;
}


// ===============================
// 🔄 UPDATE SEMUA BUKU PERPUSTAKAAN DARI GOOGLE
// ===============================

public function updateSemuaDariGoogle()
{
    ini_set('max_execution_time', 0); // biar tidak timeout

    $db = \Config\Database::connect();

    $client = \Config\Services::curlrequest();

    $semuaBuku = $db->table('buku_perpustakaan')
                    ->get()
                    ->getResultArray();

    foreach ($semuaBuku as $buku) {

        // SKIP jika sudah lengkap
        if (!empty($buku['sinopsis']) && !empty($buku['cover'])) {
            continue;
        }

        // Gunakan ISBN jika ada
        if (!empty($buku['isbn_issn'])) {
            $keyword = 'isbn:' . preg_replace('/[^0-9X]/', '', $buku['isbn_issn']);
        } else {
            if (empty($buku['nama_buku'])) continue;
            $keyword = $buku['nama_buku'];
        }

        try {
            $response = $client->get(
                'https://www.googleapis.com/books/v1/volumes',
                [
                    'query' => ['q' => $keyword],
                    'timeout' => 5
                ]
            );

            $data = json_decode($response->getBody(), true);

            if (empty($data['items'][0]['volumeInfo'])) {
                continue;
            }

            $volume = $data['items'][0]['volumeInfo'];

            $updateData = [];

            // =====================
            // SINOPSIS
            // =====================
            if (empty($buku['sinopsis']) && !empty($volume['description'])) {
                $updateData['sinopsis'] = $volume['description'];
            }

            // =====================
            // COVER
            // =====================
            if (empty($buku['cover']) && !empty($volume['imageLinks']['thumbnail'])) {

                $coverUrl = $volume['imageLinks']['thumbnail'];

                $coverName = $this->downloadImage($coverUrl);

                if ($coverName) {
                    $updateData['cover'] = $coverName;
                }
            }

            // Update hanya jika ada data baru
            if (!empty($updateData)) {
                $db->table('buku_perpustakaan')
                   ->where('id', $buku['id'])
                   ->update($updateData);
            }

            // Delay kecil supaya tidak kena limit Google
            sleep(1);

        } catch (\Exception $e) {
            continue;
        }
    }

    return redirect()->to('/buku')
        ->with('success', 'Update Google selesai tanpa menghapus data lama!');
}



// =====================================
// 🔎 CARI BUKU DARI GOOGLE
// =====================================

public function cariGoogle()
{
    if (!is_role_logged_in('admin')) {
        return redirect()->to('/login');
    }

    $keyword = $this->request->getGet('q');

    if (!$keyword) {
        return view('admin/buku_google_form');
    }

    $client = \Config\Services::curlrequest();

    try {
        $response = $client->get(
            'https://www.googleapis.com/books/v1/volumes',
            [
                'query' => ['q' => $keyword],
                'timeout' => 5
            ]
        );
    } catch (\Exception $e) {
        return view('admin/buku_google_result', ['books' => []]);
    }

    if ($response->getStatusCode() !== 200) {
        return view('admin/buku_google_result', ['books' => []]);
    }

    $data = json_decode($response->getBody(), true);

    return view('admin/buku_google_result', [
        'books' => $data['items'] ?? []
    ]);
}



// =====================================
// 📥 IMPORT GOOGLE
// =====================================

public function importGoogle()
{
    $model = new \App\Models\BukuModel();

    $data = [
        'judul'     => $this->request->getPost('judul'),
        'penulis'   => $this->request->getPost('penulis'),
        'penerbit'  => $this->request->getPost('penerbit'),
        'tahun'     => $this->request->getPost('tahun'),
        'isbn'      => $this->request->getPost('isbn'),
        'cover'     => $this->request->getPost('cover'),
        'sinopsis'  => $this->request->getPost('sinopsis'),
    ];

    $model->insert($data);

    return redirect()->to('/admin/buku')
        ->with('success', 'Buku berhasil diimport');
}

// ===============================
// 📚 BUKU PERPUSTAKAAN
// ===============================

public function perpus()
{
    if (!is_role_logged_in('admin')) {
        return redirect()->to('/login');
    }

    $db = \Config\Database::connect();
    $data = [
        'nama'  => 'Data Buku Perpustakaan',
        'judul' => 'Daftar Buku Perpustakaan',
        'buku'  => $db->table('buku_perpustakaan')->get()->getResultArray()
    ];

    return view('buku/perpus/index', $data);
}

public function tambahPerpus()
{
    if (!is_role_logged_in('admin')) {
        return redirect()->to('/login');
    }

    return view('buku/perpus/tambah');
}

public function simpanPerpus()
{
    if (!is_role_logged_in('admin')) {
        return redirect()->to('/login');
    }

    // Validasi
    if (!$this->validate([
        'nama_buku' => 'required|min_length[3]',
        'kategori'  => 'required'
    ])) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $db = \Config\Database::connect();
    $file   = $this->request->getFile('cover');
    $namaFile = null;
    $isbn   = $this->request->getPost('isbn_issn');
    $sinopsis = $this->request->getPost('sinopsis');

    if ($isbn) {
        $gb = $this->fetchGoogleBooks($isbn);
        if ($gb) {
            if (empty($sinopsis) && isset($gb['description'])) {
                $sinopsis = $gb['description'];
            }
            if ($file && !$file->isValid() && !empty($gb['imageLinks']['thumbnail'])) {
                $namaFile = $this->downloadImage($gb['imageLinks']['thumbnail']);
            }
        }
    }

    if ($file && $file->isValid()) {
        $namaFile = $file->getRandomName();
        $file->move(ROOTPATH . 'public/uploads/', $namaFile);
    }

    $db->table('buku_perpustakaan')->insert([
        'kode_buku'     => $this->request->getPost('kode_buku'),
        'nama_buku'     => $this->request->getPost('nama_buku'),
        'penulis'       => $this->request->getPost('penulis'),
        'penerbit'      => $this->request->getPost('penerbit'),
        'tahun_terbit'  => $this->request->getPost('tahun'),
        'tempat_terbit' => $this->request->getPost('tempat_terbit'),
        'salinan'       => $this->request->getPost('salinan'),
        'kategori'      => $this->request->getPost('kategori'),
        'isbn_issn'     => $isbn,
        'sinopsis'      => $sinopsis,
        'cover'         => $namaFile
    ]);

    return redirect()->to('/buku-perpus')->with('success', 'Buku perpustakaan berhasil ditambahkan');
}

public function editPerpus($id)
{
    if (!is_role_logged_in('admin')) {
        return redirect()->to('/login');
    }

    $db = \Config\Database::connect();
    $buku = $db->table('buku_perpustakaan')->where('id', $id)->get()->getRowArray();

    if (!$buku) {
        return redirect()->to('/buku-perpus')->with('error', 'Buku tidak ditemukan');
    }

    return view('buku/perpus/edit', ['buku' => $buku]);
}

public function updatePerpus($id)
{
    if (!is_role_logged_in('admin')) {
        return redirect()->to('/login');
    }

    $db = \Config\Database::connect();
    $buku = $db->table('buku_perpustakaan')->where('id', $id)->get()->getRowArray();

    if (!$buku) {
        return redirect()->to('/buku-perpus')->with('error', 'Buku tidak ditemukan');
    }

    $file   = $this->request->getFile('cover');
    $namaFile = $buku['cover'];
    $isbn   = $this->request->getPost('isbn_issn');
    $sinopsis = $this->request->getPost('sinopsis');

    if ($isbn) {
        $gb = $this->fetchGoogleBooks($isbn);
        if ($gb) {
            if (empty($sinopsis) && isset($gb['description'])) {
                $sinopsis = $gb['description'];
            }
            if ($file && !$file->isValid() && !empty($gb['imageLinks']['thumbnail'])) {
                $namaFile = $this->downloadImage($gb['imageLinks']['thumbnail']);
            }
        }
    }

    if ($file && $file->isValid()) {
        $namaFile = $file->getRandomName();
        $file->move(ROOTPATH . 'public/uploads/', $namaFile);

        if ($buku['cover'] && file_exists(ROOTPATH . 'public/uploads/' . $buku['cover'])) {
            unlink(ROOTPATH . 'public/uploads/' . $buku['cover']);
        }
    }

    $db->table('buku_perpustakaan')->where('id', $id)->update([
        'kode_buku'     => $this->request->getPost('kode_buku'),
        'nama_buku'     => $this->request->getPost('nama_buku'),
        'penulis'       => $this->request->getPost('penulis'),
        'penerbit'      => $this->request->getPost('penerbit'),
        'tahun_terbit'  => $this->request->getPost('tahun'),
        'tempat_terbit' => $this->request->getPost('tempat_terbit'),
        'salinan'       => $this->request->getPost('salinan'),
        'kategori'      => $this->request->getPost('kategori'),
        'isbn_issn'     => $isbn,
        'sinopsis'      => $sinopsis,
        'cover'         => $namaFile
    ]);

    return redirect()->to('/buku-perpus')->with('success', 'Buku perpustakaan berhasil diperbarui');
}

public function hapusPerpus($id)
{
    if (!is_role_logged_in('admin')) {
        return redirect()->to('/login');
    }

    $db = \Config\Database::connect();
    $buku = $db->table('buku_perpustakaan')->where('id', $id)->get()->getRowArray();

    if ($buku && $buku['cover'] && file_exists(ROOTPATH . 'public/uploads/' . $buku['cover'])) {
        unlink(ROOTPATH . 'public/uploads/' . $buku['cover']);
    }

    $db->table('buku_perpustakaan')->where('id', $id)->delete();

    return redirect()->to('/buku-perpus')->with('success', 'Buku perpustakaan berhasil dihapus');
}


// ===============================
// 📚 ALIAS: BUKU PERPUSTAKAAN
// ===============================

public function perpustakaan()
{
    return $this->perpus();
}

public function tambahPerpustakaan()
{
    return $this->tambahPerpus();
}

public function simpanPerpustakaan()
{
    return $this->simpanPerpus();
}
}