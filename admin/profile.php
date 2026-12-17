
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Admin | PD Sumatera Bangunan</title>
    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://jsdelivr.net" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">

<div class="container py-4" style="max-width: 700px;">
    <!-- Tombol Kembali ke Dashboard Admin -->
    <a href="index.php" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard Admin
    </a>

    <!-- Kotak Notifikasi Sukses / Error -->
    <?php if ($pesan != "") { ?>
        <div class="alert alert-success"><?= $pesan; ?></div>
    <?php } ?>

    <?php if ($pesan_error != "") { ?>
        <div class="alert alert-danger"><?= $pesan_error; ?></div>
    <?php } ?>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-person-badge"></i> Profil Admin</h5>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <!-- Pratinjau Foto Bulat & Input Unggah Foto Baru -->
                <div class="text-center mb-4">
                    <img src="<?= $foto_tampil; ?>" class="rounded-circle shadow" width="120" height="120" style="object-fit: cover;">
                    <div class="mt-2">
                        <label class="form-label fw-bold">Ganti Foto Profil (JPG/PNG)</label>
                        <input type="file" name="foto" class="form-control form-control-sm w-50 mx-auto" accept=".jpg,.jpeg,.png">
                    </div>
                </div>

                <!-- Input Nama Lengkap Admin -->
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap Admin</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($akun['nama_lengkap'] ?? ''); ?>" required>
                </div>

                <!-- Input Nama Perusahaan -->
                <div class="mb-3">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" class="form-control" value="<?= htmlspecialchars($akun['nama_perusahaan'] ?? 'PD. Sumatera Bangunan'); ?>" required>
                </div>

                <!-- Input Email & No. HP Admin -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Admin</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($akun['email'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($akun['no_hp'] ?? ''); ?>" required>
                    </div>
                </div>

                <button type="submit" name="simpan_profil" class="btn btn-primary w-100">
                    <i class="bi bi-save"></i> Simpan Perubahan Profil
                </button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0"><i class="bi bi-key-fill"></i> Ganti Kata Sandi</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Kata Sandi Lama</label>
                    <input type="password" name="sandi_lama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata Sandi Baru</label>
                    <input type="password" name="sandi_baru" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ulangi Kata Sandi Baru</label>
                    <input type="password" name="konfirmasi_sandi" class="form-control" required>
                </div>
                <button type="submit" name="ganti_sandi" class="btn btn-warning w-100 fw-bold">
                    <i class="bi bi-shield-lock"></i> Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
