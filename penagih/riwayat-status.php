<?php

session_start();

// Memastikan hanya user dengan role 'penagih' yang bisa mengakses halaman ini
if (!isset($_SESSION['penagih'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

// Menggunakan session khusus penagih agar tidak tertukar dengan akun admin
$user_penagih = $_SESSION['user_penagih'] ?? $_SESSION['user'];
$akun = $db->get("users", [
    'user' => $user_penagih
]);
$id_penagih = $akun['id'];

// Menampilkan hanya kwitansi yang diunggah oleh id_penagih ini, urut dari yang terbaru
$data = $db->sql("SELECT * FROM kwitansi WHERE id_penagih = '$id_penagih' ORDER BY tanggal_upload DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat & Status Kwitansi | PD Sumatera Bangunan</title>
    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://jsdelivr.net" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">

<div class="container py-4">

    <!-- Header Judul & Tombol Kembali ke Dashboard Penagih -->
    <div class="mb-4">
        <a href="index.php" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
        <h2>Riwayat & Status Kwitansi</h2>
        <p class="text-secondary">
            Pantau status pengecekan copy-an kwitansi dan kesiapan pencairan Cek / Giro oleh Admin.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <!-- Judul Kolom Tabel -->
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Upload</th>
                        <th>Nomor Kwitansi</th>
                        <th>Tanggal Cek / Giro</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                        <th>File</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)) { ?>
                        <!-- Pesan jika penagih belum pernah mengunggah kwitansi -->
                        <tr>
                            <td colspan="8" class="text-center text-secondary">
                                Belum ada riwayat kwitansi yang diunggah.
                            </td>
                        </tr>
                    <?php } else {
                        $no = 1;
                        // Looping menampilkan setiap baris kwitansi milik penagih ini
                        foreach ($data as $d) { 
                            $file_url = "../assets/kwitansi/" . rawurlencode($d['file_kwitansi']);
                    ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($d['tanggal_upload']) ?></td>
                                <td><?= htmlspecialchars($d['nomor_kwitansi']) ?></td>
                                <td><?= htmlspecialchars($d['tanggal_giro']) ?></td>
                                <!-- Format angka nominal ke format Rupiah -->
                                <td>Rp <?= number_format($d['nominal'], 0, ',', '.') ?></td>
                                <td><?= nl2br(htmlspecialchars($d['keterangan'])) ?></td>

                                <!-- Tombol Pemicu Pop-up Pratinjau File Bukti Kwitansi -->
                                <td>
                                    <button type="button" 
                                            class="btn btn-primary btn-sm btn-lihat-file" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalFilePenagih"
                                            data-file="<?= $file_url; ?>"
                                            data-nomor="<?= htmlspecialchars($d['nomor_kwitansi']); ?>">
                                        <i class="bi bi-file-earmark"></i> Lihat File
                                    </button>
                                </td>

                                <!-- Lencana Status Pengecekan dari Admin -->
                                <td>
                                    <?php
                                    $status = !empty($d['status']) ? $d['status'] : 'Menunggu Pemeriksaan';
                                    if ($status == 'Selesai') {
                                        echo "<span class='badge bg-success'>$status</span>";
                                    } elseif ($status == 'Copy Siap') {
                                        echo "<span class='badge bg-info text-dark'>$status</span>";
                                    } else {
                                        echo "<span class='badge bg-warning text-dark'>$status</span>";
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div class="modal fade" id="modalFilePenagih" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pratinjau Kwitansi #<span id="judulNomorKwitansi"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Wadah tempat gambar atau PDF ditampilkan oleh JavaScript -->
            <div class="modal-body text-center" id="kontenFilePenagih"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tombolLihat = document.querySelectorAll('.btn-lihat-file');
        const kontenModal = document.getElementById('kontenFilePenagih');
        const judulNomor  = document.getElementById('judulNomorKwitansi');

        tombolLihat.forEach(btn => {
            btn.addEventListener('click', function () {
                const fileUrl = this.getAttribute('data-file');
                const nomor   = this.getAttribute('data-nomor');
                judulNomor.textContent = nomor;

                // Jika file berekstensi .pdf tampilkan dengan <iframe>, jika gambar gunakan <img>
                if (fileUrl.toLowerCase().endsWith('.pdf')) {
                    kontenModal.innerHTML = `<iframe src="${fileUrl}" width="100%" height="500px" style="border:none;"></iframe>`;
                } else {
                    kontenModal.innerHTML = `<img src="${fileUrl}" class="img-fluid rounded shadow" alt="Bukti Kwitansi">`;
                }
            });
        });
    });
</script>

</body>
</html>
