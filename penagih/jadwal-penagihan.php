<?php


// Memastikan hanya user dengan role 'penagih' yang bisa mengakses halaman ini
if(!isset($_SESSION['penagih'])){
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

// Menggunakan session khusus penagih agar tidak tertukar dengan sesi admin
$user_penagih = $_SESSION['user_penagih'] ?? $_SESSION['user'];
$akun         = $db->get("users", ['user' => $user_penagih]);
$pt_penagih   = addslashes(trim($akun['nama_perusahaan'] ?? ''));
// Menyusun format nama pengirim komentar: "Nama Lengkap (Nama PT)"
$namaPenagih  = ($akun['nama_lengkap'] ?? 'Penagih') . " (" . ($akun['nama_perusahaan'] ?? '-') . ")";


if(isset($_POST['kirim_komentar'])){

    $pengumuman_id = (int)$_POST['pengumuman_id']; // ID jadwal yang dikomentari
    $komentar      = trim($_POST['komentar']);     // Isi pesan catatan dari penagih

    // Simpan komentar ke tabel 'komentar_pengumuman' jika ID valid dan isi tidak kosong
    if($pengumuman_id > 0 && $komentar != ""){
        $db->insert("komentar_pengumuman", [
            'pengumuman_id' => $pengumuman_id,
            'nama_penagih'  => $namaPenagih,
            'komentar'      => $komentar
        ]);
    }

    // Mencegah komentar terkirim ulang saat browser di-refresh
    header("Location: jadwal-penagihan.php");
    exit;
}


// Memfilter jadwal menggunakan TRIM & LOWER agar pencocokan nama PT tidak sensitif huruf besar/kecil atau spasi
$data = $db->sql("SELECT * FROM jadwal_penagihan WHERE TRIM(LOWER(perusahaan)) = TRIM(LOWER('$pt_penagih')) ORDER BY tanggal_tagih DESC");
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Penagihan | PD SUMATERA BANGUNAN</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://jsdelivr.net">
</head>

<body class="bg-body-tertiary">

<div class="container py-4">

    <!-- Header Judul & Tombol Kembali ke Dashboard Penagih -->
    <div class="mb-4">
        <a href="index.php" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>

        <h2>Jadwal Penagihan</h2>
        <p class="text-secondary">
            Daftar jadwal dan informasi penagihan khusus untuk <b><?= htmlspecialchars($akun['nama_perusahaan'] ?? 'Perusahaan Anda') ?></b>.
        </p>
    </div>

    <?php if(empty($data)){ ?>

        <!-- Pesan jika belum ada jadwal untuk perusahaan penagih ini -->
        <div class="alert alert-info">
            Belum ada Jadwal Penagihan untuk perusahaan Anda saat ini.
        </div>

    <?php }else{ ?>
        <?php foreach($data as $d){ ?>

            <div class="card shadow-sm mb-4">
                <div class="card-body">

                    <!-- Nama Perusahaan & Tanggal Penagihan -->
                    <h4 class="mb-2">
                        <?= htmlspecialchars($d['perusahaan']) ?>
                    </h4>

                    <small class="text-secondary">
                        <i class="bi bi-calendar3"></i>
                        <?= htmlspecialchars($d['tanggal_tagih']) ?>
                    </small>

                    <hr>

                    <?php if (!empty($d['gambar'])): 
                        $url_gambar = "../assets/img2/" . rawurlencode($d['gambar']);
                    ?>
                        <div class="mb-3">
                            <!-- Gambar dapat langsung diklik untuk membuka Modal Pop-up penuh -->
                            <img src="<?= $url_gambar ?>" 
                                 alt="Lampiran Jadwal" 
                                 title="Klik untuk memperbesar"
                                 class="img-fluid rounded border shadow-sm btn-lihat-gambar" 
                                 style="max-height: 250px; object-fit: contain; cursor: pointer;"
                                 data-bs-toggle="modal"
                                 data-bs-target="#modalGambarJadwal"
                                 data-gambar="<?= $url_gambar ?>"
                                 data-judul="<?= htmlspecialchars($d['perusahaan']) ?> (<?= htmlspecialchars($d['tanggal_tagih']) ?>)">
                        </div>
                    <?php endif; ?>

                    <!-- Isi Keterangan / Instruksi Jadwal dari Admin -->
                    <div>
                        <?= nl2br(htmlspecialchars($d['keterangan'])) ?>
                    </div>

                   
                    <hr>

                    <h5 class="mb-3">
                        <i class="bi bi-chat-dots"></i> Komentar / Catatan
                    </h5>

                    <!-- Form Input Kirim Komentar Baru -->
                    <form method="POST" action="jadwal-penagihan.php" class="mb-4">
                        <input type="hidden" name="pengumuman_id" value="<?= (int)$d['id'] ?>">

                        <div class="mb-2">
                            <textarea name="komentar"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tulis komentar kamu..."
                                      required></textarea>
                        </div>

                        <button type="submit" name="kirim_komentar" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kirim Komentar
                        </button>
                    </form>

                    <!-- Mengambil & Menampilkan Daftar Komentar untuk Jadwal Ini -->
                    <?php
                    $idPengumuman = (int)$d['id'];
                    $komentarData = $db->sql(
                        "SELECT * FROM komentar_pengumuman
                         WHERE pengumuman_id = $idPengumuman
                         ORDER BY waktu DESC"
                    );
                    ?>

                    <?php if(empty($komentarData)){ ?>

                        <p class="text-secondary">
                            Belum ada komentar.
                        </p>

                    <?php }else{ ?>

                        <?php foreach($komentarData as $k){ ?>

                            <div class="border rounded p-3 mb-2">
                                <div class="d-flex justify-content-between flex-wrap">
                                    <strong>
                                        <i class="bi bi-person-circle"></i>
                                        <?= htmlspecialchars($k['nama_penagih']) ?>
                                    </strong>

                                    <small class="text-secondary">
                                        <?= htmlspecialchars($k['waktu']) ?>
                                    </small>
                                </div>

                                <div class="mt-2">
                                    <?= nl2br(htmlspecialchars($k['komentar'])) ?>
                                </div>
                            </div>

                        <?php } ?>

                    <?php } ?>

                </div>
            </div>

        <?php } ?>

    <?php } ?>

</div>


<div class="modal fade" id="modalGambarJadwal" tabindex="-1" aria-hidden="true" style="background: rgba(0,0,0,0.7);">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalJadwal">Lampiran Jadwal Penagihan</h5>
        <button type="button" class="btn-close" id="tutupModalJadwal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="isiGambarJadwal" src="" class="img-fluid rounded shadow" alt="Lampiran Jadwal">
      </div>
    </div>
  </div>
</div>


<script>
  document.addEventListener('DOMContentLoaded', function () {
    const modalEl      = document.getElementById('modalGambarJadwal');
    const isiGambar    = document.getElementById('isiGambarJadwal');
    const judulModal   = document.getElementById('judulModalJadwal');
    const tombolTutup  = document.getElementById('tutupModalJadwal');
    const tombolGambar = document.querySelectorAll('.btn-lihat-gambar');

    // Fungsi membuka modal pop-up gambar
    function bukaModal(src, judul) {
      isiGambar.src = src;
      judulModal.textContent = judul;
      modalEl.style.display = 'block';
      modalEl.classList.add('show');
    }

    // Fungsi menutup modal pop-up gambar
    function tutupModal() {
      modalEl.classList.remove('show');
      modalEl.style.display = 'none';
    }

    // Pasang event klik pada setiap gambar lampiran jadwal
    tombolGambar.forEach(btn => {
      btn.addEventListener('click', function () {
        bukaModal(this.getAttribute('data-gambar'), this.getAttribute('data-judul'));
      });
    });

    // Tutup modal saat tombol silang (X) atau area gelap di luar gambar diklik
    tombolTutup.addEventListener('click', tutupModal);

    modalEl.addEventListener('click', function (e) {
      if (e.target === modalEl) tutupModal();
    });
  });
</script>

</body>
</html>
