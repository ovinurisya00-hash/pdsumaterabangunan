<?php

$data = $db->sql("
    SELECT 
        kwitansi.*,
        users.nama_perusahaan,
        users.nama_lengkap
    FROM kwitansi
    INNER JOIN users ON kwitansi.id_penagih = users.id
    WHERE kwitansi.status = 'Selesai'
    ORDER BY kwitansi.created_at DESC
");
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Riwayat Kwitansi</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Riwayat Kwitansi</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Riwayat Kwitansi (Sudah Cair)</h3>
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-striped align-middle">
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
              </tr>
            </thead>

            <tbody>
              <?php
              $no = 1;
              if (count($data) > 0) {
                  foreach ($data as $d) {
                      $file_url = "../assets/kwitansi/" . rawurlencode($d['file_kwitansi']);
              ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($d['tanggal_upload'] ?? '-'); ?></td>
                  <td><?= htmlspecialchars($d['nama_perusahaan']); ?></td>
                  <td><?= htmlspecialchars($d['nama_lengkap']); ?></td>
                  <td><?= htmlspecialchars($d['nomor_kwitansi']); ?></td>
                  <td><?= htmlspecialchars($d['tanggal_giro']); ?></td>
                  <td>Rp <?= number_format($d['nominal'], 0, ',', '.'); ?></td>
                  <td><?= !empty($d['keterangan']) ? nl2br(htmlspecialchars($d['keterangan'])) : '<span class="text-muted">-</span>'; ?></td>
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
                  <td>
                    <span class="badge text-bg-success">Selesai</span>
                  </td>
                </tr>
              <?php
                  }
              } else {
              ?>
                <tr>
                  <td colspan="10" class="text-center">Belum ada riwayat kwitansi yang selesai.</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>


<div class="modal fade" id="modalFileKwitansi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pratinjau Kwitansi #<span id="judulNomorKwitansi"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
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

        if (fileUrl.toLowerCase().endsWith('.pdf')) {
          kontenModal.innerHTML = `<iframe src="${fileUrl}" width="100%" height="500px" style="border:none;"></iframe>`;
        } else {
          kontenModal.innerHTML = `<img src="${fileUrl}" class="img-fluid rounded shadow" alt="Bukti Kwitansi">`;
        }
      });
    });
  });
</script>
