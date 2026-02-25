<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil - SIPERAK</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body { background: #f8f9fc; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 600px; margin: 50px auto; }
        .card { border-radius: 16px; box-shadow: 0 6px 16px rgba(0,0,0,0.05); border: none; }
        .card-header {
            background: linear-gradient(135deg, #1E3C72, #2A5298);
            color: white; border-radius: 16px 16px 0 0; padding: 20px;
        }
        .btn-primary {
            background: #0A2647; border: none; padding: 10px 20px; border-radius: 30px;
        }
        .btn-primary:hover { background: #1E3C72; }
        .btn-secondary {
            background: #6c757d; border: none; padding: 10px 20px; border-radius: 30px;
        }
        .current-photo {
            width: 150px; height: 150px; object-fit: cover; border-radius: 50%;
            border: 3px solid #FFD700; margin-bottom: 15px;
        }
        .password-wrapper {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 38px;
            cursor: pointer;
            color: #555;
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-pencil-square"></i> Edit Profil Siswa</h3>
        </div>

        <div class="card-body">

            <!-- Notifikasi -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach(session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/siswa/update-profil') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="form-group text-center">
                    <?php if(!empty($siswa['foto'] ?? '')): ?>
                        <img src="<?= base_url('uploads/foto_siswa/'.htmlspecialchars($siswa['foto'])) ?>" class="current-photo">
                    <?php else: ?>
                        <img src="<?= base_url('assets/img/default-avatar.png') ?>" class="current-photo">
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>NIS (tidak bisa diubah)</label>
                    <input type="text" name="nis" class="form-control" readonly
                        value="<?= old('nis', htmlspecialchars($siswa['nis'] ?? '')) ?>">
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control"
                        value="<?= old('nama', htmlspecialchars($siswa['nama'] ?? '')) ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control"
                        value="<?= old('kelas', htmlspecialchars($siswa['kelas'] ?? '')) ?>" required>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki"
                            <?= (old('jenis_kelamin', $siswa['jenis_kelamin'] ?? '') == 'Laki-laki') ? 'selected' : '' ?>>
                            Laki-laki
                        </option>
                        <option value="Perempuan"
                            <?= (old('jenis_kelamin', $siswa['jenis_kelamin'] ?? '') == 'Perempuan') ? 'selected' : '' ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= old('email', htmlspecialchars($siswa['email'] ?? '')) ?>">
                </div>

                <div class="form-group">
                    <label>Telepon</label>
                    <input type="text" name="telepon" class="form-control"
                        value="<?= old('telepon', htmlspecialchars($siswa['telepon'] ?? '')) ?>">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"><?= old('alamat', htmlspecialchars($siswa['alamat'] ?? '')) ?></textarea>
                </div>

                <!-- PASSWORD BARU -->
                <div class="form-group password-wrapper">
                    <label>Password Baru</label>
                    <input type="password" name="password" id="password"
                        class="form-control"
                        minlength="6"
                        placeholder="Kosongkan jika tidak ingin mengganti">
                    <i class="bi bi-eye toggle-password" onclick="togglePassword()"></i>
                    <small class="form-text text-muted">Minimal 6 karakter.</small>
                </div>

                <div class="form-group">
                    <label>Foto Profil</label><br>
                    <?php if(!empty($siswa['foto'])): ?>
                        <div style="margin-bottom:0.5rem;">
                            <input type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
                            <label for="hapus_foto">Hapus foto lama</label>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto" class="form-control-file" accept="image/*">
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah foto. Maks 1MB.</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>

                <a href="<?= base_url('/siswa') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>

            </form>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.querySelector(".toggle-password");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        password.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>

</body>
</html>