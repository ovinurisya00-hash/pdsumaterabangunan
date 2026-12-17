<?php
require_once 'config.php';
$db = new Database();

$pesan_error = "";

if (isset($_POST['reset_password'])) {
    $user        = $_POST['user'];
    $verifikasi  = $_POST['verifikasi']; // Bisa diisi Email ATAU No. HP terdaftar
    $email_baru  = trim($_POST['email_baru']);
    $pass_baru   = $_POST['pass_baru'];
    $konfirmasi  = $_POST['konfirmasi_pass'];

    // Cek kecocokan Username + Email ATAU Username + No. HP
    $akun = $db->get("users", ['user' => $user, 'email' => $verifikasi]);
    if (!$akun) {
        $akun = $db->get("users", ['user' => $user, 'no_hp' => $verifikasi]);
    }

    if (!$akun) {
        $pesan_error = "Username tidak cocok dengan Email maupun No. HP yang terdaftar!";
    } elseif ($pass_baru !== $konfirmasi) {
        $pesan_error = "Konfirmasi password baru tidak sama!";
    } else {
        // Siapkan data yang akan di-update
        $data_update = ['pass' => md5($pass_baru)];

        // Jika pengguna mengisi email baru, ikut perbarui emailnya
        if (!empty($email_baru)) {
            $data_update['email'] = $email_baru;
        }

        $simpan = $db->save("users", $data_update, ['id' => $akun['id']]);

        if ($simpan) {
            echo "<script>
                    alert('Password (dan email jika diisi) berhasil diperbarui! Silakan login.');
                    window.location='index.php';
                  </script>";
            exit;
        } else {
            $pesan_error = "Gagal memperbarui data akun.";
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pemulihan Akun | PD. SUMATERA BANGUNAN</title>
    <link rel="stylesheet" href="https://jsdelivr.net" crossorigin="anonymous" />
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
</head>
<body class="login-page bg-body-secondary">
    <main class="login-box">
        <h1 class="login-logo">
            <a href="index.php"><b>PD. SUMATERA BANGUNAN</b></a>
        </h1>

        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Verifikasi Username dengan Email atau No. HP terdaftar untuk reset sandi</p>

                <?php if ($pesan_error != ""): ?>
                    <div class="alert alert-danger py-2"><?= $pesan_error; ?></div>
                <?php endif; ?>

                <form action="" method="post">
                    <div class="input-group mb-3">
                        <input name="user" type="text" class="form-control" placeholder="Username Anda" required />
                        <div class="input-group-text">
                            <span class="bi bi-person-fill"></span>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input name="verifikasi" type="text" class="form-control" placeholder="Email Lama ATAU No. HP Terdaftar" required />
                        <div class="input-group-text">
                            <span class="bi bi-shield-check"></span>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input name="email_baru" type="email" class="form-control" placeholder="Email Baru (Kosongkan jika tidak ganti)" />
                        <div class="input-group-text">
                            <span class="bi bi-envelope-plus-fill"></span>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input name="pass_baru" type="password" class="form-control" placeholder="Password Baru" required />
                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input name="konfirmasi_pass" type="password" class="form-control" placeholder="Ulangi Password Baru" required />
                        <div class="input-group-text">
                            <span class="bi bi-key-fill"></span>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" name="reset_password" class="btn btn-primary">
                            Simpan Perubahan Akun
                        </button>
                    </div>
                </form>

                <p class="mb-0 text-center">
                    <a href="index.php">Kembali ke Halaman Login</a>
                </p>
            </div>
        </div>
    </main>

    <script src="https://jsdelivr.net" crossorigin="anonymous"></script>
    <script src="https://jsdelivr.net" crossorigin="anonymous"></script>
    <script src="./assets/js/adminlte.js"></script>
</body>
</html>
