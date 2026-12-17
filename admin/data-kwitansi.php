<?php
// Mengecek apakah ada parameter 'aksi' dan 'id' di URL (contoh: ?page=kwitansi&aksi=siap&id=3)
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id_kwitansi = (int)$_GET['id']; // Mengamankan ID agar berupa angka bulat
    $aksi = $_GET['aksi'];

    // Jika Admin klik tombol "Copy Siap" -> ubah status jadi 'Copy Siap' (tanda cek/giro siap cair)
    if ($aksi == 'siap') {
        $db->save("kwitansi", ['status' => 'Copy Siap'], ['id' => $id_kwitansi]);

    // Jika Admin klik tombol "Selesai" -> ubah status jadi 'Selesai' (data pindah ke Riwayat Kwitansi)
    } elseif ($aksi == 'selesai') {
        $db->save("kwitansi", ['status' => 'Selesai'], ['id' => $id_kwitansi]);

    // Jika Admin klik tombol "Hapus" -> hapus file dari folder assets/kwitansi/ lalu hapus baris dari database
    } elseif ($aksi == 'hapus') {
        $cek = $db->get("kwitansi", ['id' => $id_kwitansi]);
        if (!empty($cek['file_kwitansi']) && file_exists("../assets/kwitansi/" . $cek['file_kwitansi'])) {
            unlink("../assets/kwitansi/" . $cek['file_kwitansi']);
        }
        $db->del("kwitansi", ['id' => $id_kwitansi]);
    }

    // Muat ulang halaman Data Kwitansi agar perubahan langsung terlihat
    echo "<script>window.location.assign('./?page=kwitansi');</script>";
    exit;
}


// Menggabungkan tabel 'kwitansi' dan 'users' berdasarkan id_penagih = users.id
// agar nama perusahaan dan nama penagih ikut tampil. Data yang sudah 'Selesai' tidak ditampilkan di sini.
$data = $db->sql("
    SELECT 
        kwitansi.*,
        users.nama_perusahaan,
        users.nama_lengkap
    FROM kwitansi
    INNER JOIN users ON kwitansi.id_penagih = users.id
    WHERE kwitansi.status != 'Selesai' OR kwitansi.status IS NULL
    ORDER BY kwitansi.created_at DESC
");
?>

<main class="app-main">
  <!-- Header Judul & Breadcrumb -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Data Kwitansi</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Data Kwitansi</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <!-- Isi Konten Utama -->
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Kwitansi Masuk</h3>
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <!-- Judul Kolom Tabel -->
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal Upload</th>
                <th>Perusahaan</th>
                <th>Nama Penagih</th>
                <th>Nomor Kwitansi</th>
                <th>Tanggal Giro</th>
                <th>Nominal</th>
                <th>Keterangan</th>
                <th>File Kwitansi</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>

            <!-- Isi Baris Data Kwitansi -->
            <tbody>
              <?php
              $no = 1;
              if (count($data) > 0) {
                  foreach ($data as $d) {
                      // Jika status masih kosong/NULL di database, tampilkan sebagai 'Menunggu'
                      $st = !empty($d['status']) ? $d['status'] : 'Menunggu';
                      // Menyusun alamat lokasi file bukti kwitansi di folder assets/kwitansi/
                      $file_url = "../assets/kwitansi/" . rawurlencode($d['file_kwitansi']);
?>
                <!-- Baris Data Per Kwitansi -->
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($d['tanggal_upload'] ?? '-'); ?></td>
                  <td><?= htmlspecialchars($d['nama_perusahaan']); ?></td>
                  <td><?= htmlspecialchars($d['nama_lengkap']); ?></td>
                  <td><?= htmlspecialchars($d['nomor_kwitansi']); ?></td>
                  <td><?= htmlspecialchars($d['tanggal_giro']); ?></td>
                  <!-- Format angka nominal menjadi format Rupiah (contoh: Rp 1.500.000) -->
                  <td>Rp <?= number_format($d['nominal'], 0, ',', '.'); ?></td>
                  <!-- Menampilkan pesan/keterangan dari penagih jika diisi -->
                  <td><?= !empty($d['keterangan']) ? nl2br(htmlspecialchars($d['keterangan'])) : '<span class="text-muted">-</span>'; ?></td>

                  <!-- Tombol Pemicu Pop-up Pratinjau Bukti Kwitansi -->
                  <td>
                    <button type="button" 
                            class="btn btn-sm btn-primary btn-lihat-file" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalFileKwitansi"
                            data-file="<?= $file_url; ?>"
                            data-nomor="<?= htmlspecialchars($d['nomor_kwitansi']); ?>">
                      <i class="bi bi-file-earmark"></i> Lihat File
                    </button>
                  </td>

                  <!-- Lencana (Badge) Status Pemeriksaan Kwitansi -->
                  <td>
                    <?php if ($st == 'Copy Siap'): ?>
                      <span class="badge text-bg-info">Copy Siap</span>
                    <?php else: ?>
                      <span class="badge text-bg-warning">Menunggu</span>
                    <?php endif; ?>
                  </td>

                  <!-- Tombol Aksi / Kendali Admin (Copy Siap, Selesai, Hapus) -->
                  <td>
                    <!-- Munculkan tombol Copy Siap hanya jika statusnya masih Menunggu -->
                    <?php if ($st != 'Copy Siap'): ?>
                      <a href="./?page=kwitansi&aksi=siap&id=<?= $d['id']; ?>" class="btn btn-sm btn-info mb-1">
                        Copy Siap
                      </a>
                    <?php endif; ?>

                    <!-- Tombol Selesai untuk menandai pencairan tuntas (pindah ke Riwayat Kwitansi) -->
                    <a href="./?page=kwitansi&aksi=selesai&id=<?= $d['id']; ?>" class="btn btn-sm btn-success mb-1">
                      Selesai
                    </a>

                    <!-- Tombol Hapus kwitansi beserta file fisiknya -->
                    <a href="./?page=kwitansi&aksi=hapus&id=<?= $d['id']; ?>" 
                       class="btn btn-sm btn-danger mb-1" 
                       onclick="return confirm('Yakin ingin menghapus data kwitansi ini?')">
                      Hapus
                    </a>
                  </td>
                </tr>
              <?php
                  }
              } else {
              ?>
                <!-- Pesan jika tabel kwitansi masuk masih kosong -->
                <tr>
                  <td colspan="11" class="text-center">Belum ada kwitansi yang diunggah.</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- ============================================================ -->
<!-- 5. MODAL POPUP PRATINJAU FILE KWITANSI (TOMBOL SILANG X)     -->
<!-- ============================================================ -->
<div class="modal fade" id="modalFileKwitansi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pratinjau Kwitansi #<span id="judulNomorKwitansi"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <!-- Wadah tempat gambar atau PDF ditampilkan oleh JavaScript -->
      <div class="modal-body text-center" id="kontenFileKwitansi"></div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tombolLihat = document.querySelectorAll('.btn-lihat-file');
    const kontenModal = document.getElementById('kontenFileKwitansi');
    const judulNomor  = document.getElementById('judulNomorKwitansi');

    tombolLihat.forEach(btn => {
      btn.addEventListener('click', function () {
        const fileUrl = this.getAttribute('data-file');
        const nomor   = this.getAttribute('data-nomor');
        judulNomor.textContent = nomor;

        // Jika file berekstensi .pdf gunakan <iframe>, jika gambar gunakan <img>
        if (fileUrl.toLowerCase().endsWith('.pdf')) {
          kontenModal.innerHTML = `<iframe src="${fileUrl}" width="100%" height="500px" style="border:none;"></iframe>`;
        } else {
          kontenModal.innerHTML = `<img src="${fileUrl}" class="img-fluid rounded shadow" alt="Bukti Kwitansi">`;
        }
      });
    });
  });
</script>
