<?php

session_start();

// Memastikan hanya user yang sudah login dengan role 'penagih' yang boleh masuk
if (!isset($_SESSION['penagih'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();


// Menggunakan session khusus penagih agar tidak tertukar dengan sesi admin
$user_penagih = $_SESSION['user_penagih'] ?? $_SESSION['user'];
$akun = $db->get("users", ['user' => $user_penagih]);
$id_user = $akun['id'];
$pesan = "";
$pesan_error = "";


if (isset($_POST['simpan_profil'])) {
    $nama_lengkap    = $_POST['nama_lengkap'];
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $email           = $_POST['email'];
    $no_hp           = $_POST['no_hp'];
    $nama_foto       = $akun['foto'] ?? ''; // Bawaan tetap memakai foto lama jika tidak diganti

    // Mengecek apakah penagih memilih file foto baru untuk diunggah
    if (!empty($_FILES['foto']['name'])) {
        $folder = "../assets/profil/";
        // Membuat folder assets/profil/ otomatis jika belum tersedia
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        // Validasi ekstensi file gambar (hanya izinkan JPG, JPEG, atau PNG)
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $nama_foto_baru = "pp_" . $id_user . "_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $nama_foto_baru)) {
                // Hapus file foto profil lama agar tidak menumpuk di server
                if (!empty($nama_foto) && file_exists($folder . $nama_foto)) {
                    unlink($folder . $nama_foto);
                }
                $nama_foto = $nama_foto_baru;
            }
        }
    }

    // Simpan seluruh perubahan data profil penagih ke tabel 'users'
    $db->save("users", [
        'nama_lengkap'    => $nama_lengkap,
        'nama_perusahaan' => $nama_perusahaan,
        'email'           => $email,
        'no_hp'           => $no_hp,
        'foto'            => $nama_foto
    ], ['id' => $id_user]);

    // Perbarui session nama perusahaan & ambil ulang data terbaru dari database
    $_SESSION['nama_perusahaan'] = $nama_perusahaan;
    $akun = $db->get("users", ['id' => $id_user]);
    $pesan = "Profil dan foto berhasil diperbarui!";
}

// ============================================================
// 4. UPDATE (PDO): PROSES GANTI KATA SANDI MANDIRI (MD5)
// ============================================================
if (isset($_POST['ganti_sandi'])) {
    $sandi_lama = md5($_POST['sandi_lama']); // Enkripsi input sandi lama untuk dicocokkan dengan database
    $sandi_baru = $_POST['sandi_baru'];
    $konfirmasi = $_POST['konfirmasi_sandi'];

    // Validasi kecocokan sandi lama dan konfirmasi ulang sandi baru
    if ($sandi_lama !== $akun['pass']) {
        $pesan_error = "Kata sandi lama salah!";
    } elseif ($sandi_baru !== $konfirmasi) {
        $pesan_error = "Konfirmasi kata sandi baru tidak cocok!";
    } else {
        // Simpan kata sandi baru yang telah dienkripsi MD5 ke database
        $db->save("users", ['pass' => md5($sandi_baru)], ['id' => $id_user]);
        $akun = $db->get("users", ['id' => $id_user]);
        $pesan = "Kata sandi berhasil diperbarui!";
    }
}

// Menentukan sumber foto yang ditampilkan (foto unggahan user atau avatar default)
$foto_tampil = (!empty($akun['foto']) && file_exists("../assets/profil/" . $akun['foto']))
    ? "../assets/profil/" . $akun['foto']
    : "../assets/img/user2-160x160.jpg";
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Penagih </title>
    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://jsdelivr.net" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">

<div class="container py-4" style="max-width: 700px;">
    <!-- Tombol Kembali ke Dashboard Penagih -->
    <a href="index.php" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>

    <!-- Kotak Notifikasi Sukses / Gagal -->
    <?php if ($pesan != "") { ?>
        <div class="alert alert-success"><?= $pesan; ?></div>
    <?php } ?>

    <?php if ($pesan_error != "") { ?>
        <div class="alert alert-danger"><?= $pesan_error; ?></div>
    <?php } ?>


    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-person-badge"></i> Profil Penagih</h5>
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

                <!-- Input Nama Penanggung Jawab -->
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap (Penanggung Jawab)</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($akun['nama_lengkap'] ?? ''); ?>" required>
                </div>

                <!-- Input Nama Perusahaan Mitra -->
                <div class="mb-3">
                    <label class="form-label">Nama Perusahaan / PT</label>
                    <input type="text" name="nama_perusahaan" class="form-control" value="<?= htmlspecialchars($akun['nama_perusahaan'] ?? ''); ?>" required>
                </div>

                <!-- Input Email & No. HP Penagih -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($akun['email'] ?? ''); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($akun['no_hp'] ?? ''); ?>">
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
