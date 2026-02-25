<h2>Hasil Pencarian Google Books</h2>

<?php foreach ($books as $book): 
    $info = $book['volumeInfo'];
?>

<div style="border:1px solid #ccc; padding:15px; margin:10px;">
    
    <h3><?= $info['title'] ?? '-' ?></h3>

    <p><strong>Penulis:</strong> 
        <?= implode(', ', $info['authors'] ?? []) ?>
    </p>

    <p><strong>Penerbit:</strong> 
        <?= $info['publisher'] ?? '-' ?>
    </p>

    <p><strong>Tahun:</strong> 
        <?= $info['publishedDate'] ?? '-' ?>
    </p>

    <p>
        <strong>Sinopsis:</strong><br>
        <?= substr(strip_tags($info['description'] ?? 'Tidak ada sinopsis'), 0, 300) ?>...
    </p>

    <?php if(isset($info['imageLinks']['thumbnail'])): ?>
        <img src="<?= $info['imageLinks']['thumbnail'] ?>" width="120">
    <?php endif; ?>

    <form method="post" action="/admin/buku/import">
        <input type="hidden" name="judul" value="<?= $info['title'] ?? '' ?>">
        <input type="hidden" name="penulis" value="<?= implode(', ', $info['authors'] ?? []) ?>">
        <input type="hidden" name="penerbit" value="<?= $info['publisher'] ?? '' ?>">
        <input type="hidden" name="tahun" value="<?= $info['publishedDate'] ?? '' ?>">
        <input type="hidden" name="isbn" value="<?= $info['industryIdentifiers'][0]['identifier'] ?? '' ?>">
        <input type="hidden" name="cover" value="<?= $info['imageLinks']['thumbnail'] ?? '' ?>">
        <input type="hidden" name="sinopsis" value="<?= htmlspecialchars($info['description'] ?? '') ?>">

        <button type="submit">Import ke Perpustakaan</button>
    </form>

</div>

<?php endforeach; ?>