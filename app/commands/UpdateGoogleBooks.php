<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class UpdateGoogleBooks extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'buku:update-google';
    protected $description = 'Update semua buku perpustakaan dari Google Books API';

    public function run(array $params)
    {
        set_time_limit(0);

        $db = \Config\Database::connect();
        $client = \Config\Services::curlrequest();

        $bukuList = $db->table('buku_perpustakaan')->get()->getResultArray();

        $total = count($bukuList);
        $no = 1;

        foreach ($bukuList as $buku) {

        sleep(1); // tunggu 1 detik tiap buku

            if (empty($buku['nama_buku'])) continue;

            CLI::write("[$no/$total] " . $buku['nama_buku'], 'yellow');

            $judul = urlencode($buku['nama_buku']);

            try {

                $apiKey = "AIzaSyAeulxloGRCd9HxJTaf5kzUjyggVWBFlWE";

$response = $client->get(
    "https://www.googleapis.com/books/v1/volumes?q={$judul}&key={$apiKey}",
    ['timeout' => 20]
);

                $data = json_decode($response->getBody(), true);

                if (!empty($data['items'][0]['volumeInfo'])) {

                    $volume = $data['items'][0]['volumeInfo'];

                    $sinopsis = $volume['description'] ?? null;

                    // DOWNLOAD COVER
                    $coverName = null;

                    if (!empty($volume['imageLinks']['thumbnail'])) {
                        $coverUrl = str_replace("http://", "https://", $volume['imageLinks']['thumbnail']);
                        $coverName = $this->downloadImage($coverUrl);
                    }

                    // UPDATE HANYA JIKA ADA DATA
                    $update = [];

                    if ($sinopsis) $update['sinopsis'] = $sinopsis;
                    if ($coverName) $update['cover'] = $coverName;

                    if ($update) {
                        $db->table('buku_perpustakaan')
                           ->where('id', $buku['id'])
                           ->update($update);

                        CLI::write("   ✔ Berhasil", 'green');
                    } else {
                        CLI::write("   ✘ Tidak ada data", 'red');
                    }

                } else {
                    CLI::write("   ✘ Tidak ditemukan", 'red');
                }

            } catch (\Exception $e) {
                CLI::write("   ✘ Error request", 'red');
            }

            sleep(1); // hindari rate limit
            $no++;
        }

        CLI::write("\nSELESAI 🎉", 'green');
    }

    private function downloadImage($url)
    {
        try {
            $client = \Config\Services::curlrequest();
            $resp = $client->get($url);

            if ($resp->getStatusCode() == 200) {

                $filename = uniqid('gb_') . '.jpg';
                file_put_contents(ROOTPATH . 'public/uploads/' . $filename, $resp->getBody());

                return $filename;
            }
        } catch (\Exception $e) {}

        return null;
    }
}