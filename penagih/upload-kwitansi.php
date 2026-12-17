<?php
session_start();

// Memastikan hanya user dengan role 'penagih' yang dapat mengakses halaman ini
if (!isset($_SESSION['penagih'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

$pesan = ""; // Variabel penampung notifikasi hasil proses upload

if (isset($_POST['simpan'])) {
    $nomor_kwitansi = $_POST['nomor_kwitansi'];
    $tanggal_giro   = $_POST['tanggal_giro'];
    $nominal        = $_POST['nominal'];
    $keterangan     = $_POST['keterangan'];

    // Mengambil data akun penagih yang sedang login untuk mendapatkan ID-nya
    $akun = $db->get("users", [
        'user' => $_SESSION['user']
    ]);

    $id_penagih = $akun['id'];

    // Menentukan folder penyimpanan file bukti kwitansi
    $folder = "../assets/kwitansi/";

    // Membuat folder assets/kwitansi/ secara otomatis jika belum ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $file = $_FILES['file_kwitansi'];

    // Validasi 1: Cek tidak ada error upload dan ukuran file maksimal 5 MB
    if (
        $file['error'] === 0 &&
        $file['size'] <= 5 * 1024 * 1024
    ) {
        // Validasi 2: Memeriksa tipe MIME asli file (keamanan agar bukan file berbahaya)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $jenis_file = [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'application/pdf' => 'pdf'
        ];

        // Validasi 3: Pastikan format file adalah JPG, PNG, atau PDF
        if (isset($jenis_file[$mime])) {
            // Membuat nama file unik (contoh: kwitansi_665a1b2c.pdf) agar tidak bentrok
            $nama_file = uniqid('kwitansi_') . '.' . $jenis_file[$mime];

            // Memindahkan file dari folder sementara ke folder assets/kwitansi/
            if (move_uploaded_file(
                $file['tmp_name'],
                $folder . $nama_file
            )) {
                // Menyimpan data kwitansi beserta tanggal upload hari ini ke tabel 'kwitansi'
                $simpan = $db->insert("kwitansi", [
                    'id_penagih'     => $id_penagih,
                    'nomor_kwitansi' => $nomor_kwitansi,
                    'tanggal_upload' => date('Y-m-d'),
                    'tanggal_giro'   => $tanggal_giro,
                    'nominal'        => $nominal,
                    'file_kwitansi'  => $nama_file,
                    'keterangan'     => $keterangan
                ]);

                if ($simpan) {
                    $pesan = "Kwitansi berhasil diunggah!";
                } else {
                    // Jika gagal simpan ke database, hapus kembali file yang sudah terlanjur diunggah
                    unlink($folder . $nama_file);
                    $pesan = "Data gagal disimpan ke database.";
                }
            } else {
                $pesan = "File gagal diunggah.";
            }
        } else {
            $pesan = "Format file harus JPG, PNG, atau PDF.";
        }
    } else {
        $pesan = "File tidak boleh lebih dari 5 MB dan harus dipilih.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Kwitansi - PD Sumatera Bangunan</title>
    <style>
        /* Pengaturan tata letak latar halaman */
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        /* Kotak putih pembungkus utama di tengah layar */
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            margin-top: 0;
            color: #343a40;
        }

        /* Gaya label dan kolom input formulir */
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        /* Gaya tombol simpan */
        button {
            margin-top: 20px;
            padding: 11px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        /* Kotak pemberitahuan / notifikasi */
        .pesan {
            padding: 10px;
            background: #e2f0ff;
            margin-bottom: 15px;
        }

        a {
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>


<div class="container">

    <!-- Tautan Kembali ke Halaman Dashboard Penagih -->
    <a href="index.php">← Kembali ke Dashboard</a>

    <h2>Form Upload Kwitansi</h2>

    <!-- Petunjuk Batas Waktu Unggah Dokumen Sebelum Pengambilan Cek/Giro -->
    <p>
        Silakan unggah foto kwitansi paling lambat 7 hari (minggu depan) sebelum pengambilan cek atau giro agar Admin dapat menyiapkan copy-an kwitansi
    </p>

    <?php if ($pesan != "") { ?>
        <div class="pesan">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <!-- Menggunakan enctype="multipart/form-data" karena form mengirimkan file gambar/PDF -->
    <form method="POST" enctype="multipart/form-data">

        <!-- Input Nomor Kwitansi -->
        <label>Nomor Kwitansi</label>
        <input type="text" name="nomor_kwitansi" required>

        <!-- Input Tanggal Pengambilan Cek / Giro -->
        <label>Tanggal Pengambilan Giro</label>
        <input type="date" name="tanggal_giro" required>

        <!-- Input Jumlah Nominal Tagihan (Rupiah) -->
        <label>Nominal Tagihan (Rp)</label>
        <input type="number" name="nominal" min="1" step="0.01" required>

        <!-- Input Catatan / Keterangan Tambahan untuk Admin (Opsional) -->
        <label>Keterangan</label>
        <textarea name="keterangan" rows="3"></textarea>

        <!-- Input File Bukti Kwitansi (JPG, PNG, atau PDF Maksimal 5 MB) -->
        <label>File Kwitansi</label>
        <input
            type="file"
            name="file_kwitansi"
            accept=".jpg,.jpeg,.png,.pdf"
            required
        >

        <small>Format JPG, PNG, atau PDF. Maksimal 5 MB.</small>

        <br>

        <!-- Tombol Kirim & Simpan Data Kwitansi -->
        <button type="submit" name="simpan">
            Upload Kwitansi
        </button>

    </form>

</div>

</body>
</html>
