
<script>
  function konfirmasi(id) {
    // Munculkan kotak dialog konfirmasi sebelum mengarahkan ke halaman hapus-jadwal
    if (confirm("Apakah data akan dihapus") == true) {
      window.location.assign("./?page=hapus-jadwal&id=" + id);
    }
  }
</script>

<?php

$tcari = $_POST['tcari'] ?? ''; // Menampung kata kunci pencarian nama perusahaan
?>

<main class="app-main">
  <!-- Header Judul & Navigasi Breadcrumb -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Jadwal Penagihan</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Jadwal Penagihan</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <!-- Isi Konten Utama -->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Data Jadwal Penagihan</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
            </div>

            
            <div class="card-body table-responsive">
              <form method="post" action="#" class="mb-3">
                <table>
                  <tr>
                    <!-- Tombol Tambah mengarah ke form-jadwal.php melalui route.php -->
                    <td><a href="./?page=tambah-jadwal" class="btn btn-primary">Tambah</a></td>
                    <td>
                      <input type="text" name="tcari" class="form-control ms-2" placeholder="cari perusahaan" value="<?= htmlspecialchars($tcari) ?>">
                    </td>
                    <td>
                      <input type="submit" name="ccari" value="Cari" class="btn btn-success ms-3">
                    </td>
                  </tr>
                </table>
              </form>

              
              <table class="table table-striped table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Perusahaan</th>
                    <th>Tanggal Tagih</th>
                    <th>Keterangan</th>
                    <th>Komentar</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                <?php
               
                if (empty($tcari)) {
                    // Jika tidak mencari, tampilkan semua jadwal penagihan
                    $data = $db->show("jadwal_penagihan");
                } else {
                    // Jika mencari, filter berdasarkan nama perusahaan yang diketik
                    $data = $db->sql("SELECT * FROM jadwal_penagihan WHERE perusahaan LIKE '%$tcari%'");
                }

                $a = 0;
                foreach ($data as $d) {
                    $a++;
                    $id_jadwal = (int)$d['id'];
                    // Ambil daftar komentar penagih yang terhubung ke ID jadwal ini
                    $komentar_list = $db->sql("SELECT * FROM komentar_pengumuman WHERE pengumuman_id = $id_jadwal ORDER BY waktu DESC");
                ?>
                  <tr>
                    <td><?= $a ?></td>

                    <!-- Kolom Gambar: Klik gambar untuk membuka Modal Pop-up pratinjau -->
                    <td>
                      <?php if (!empty($d['gambar'])): 
                        $url_gambar = "../assets/img2/" . rawurlencode($d['gambar']);
                      ?>
                        <img src="<?= $url_gambar ?>" 
                             width="100" 
                             height="100" 
                             title="Klik untuk memperbesar"
                             class="rounded border shadow-sm btn-lihat-gambar"
                             style="object-fit: cover; cursor: pointer;"
                             data-bs-toggle="modal"
                             data-bs-target="#modalGambarJadwal"
                             data-gambar="<?= $url_gambar ?>"
                             data-judul="<?= htmlspecialchars($d['perusahaan']) ?> (<?= htmlspecialchars($d['tanggal_tagih']) ?>)">
                      <?php else: ?>
                        No Picture!
                      <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($d['perusahaan']) ?></td>
                    <td><?= htmlspecialchars($d['tanggal_tagih']) ?></td>
                    <td><?= nl2br(htmlspecialchars($d['keterangan'])) ?></td>

                    <!-- Kolom Balasan Komentar / Catatan dari Penagih -->
                    <td>
                      <?php if (!empty($komentar_list)): ?>
                        <?php foreach ($komentar_list as $k): ?>
                          <div class="border rounded p-2 mb-1 bg-body-tertiary text-start" style="font-size: 0.85rem;">
                            <strong><?= htmlspecialchars($k['nama_penagih']) ?></strong>
                            <small class="text-secondary">(<?= htmlspecialchars($k['waktu']) ?>)</small><br>
                            <?= nl2br(htmlspecialchars($k['komentar'])) ?>
                          </div>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <small class="text-secondary">Belum ada komentar</small>
                      <?php endif; ?>
                    </td>

                    <!-- Kolom Tombol Edit & Hapus -->
                    <td>
                      <a href="./?page=tambah-jadwal&id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                      <a href="javascript:konfirmasi(<?= $d['id'] ?>)" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                  </tr>
                <?php
                }

                // Ringkasan jumlah data yang ditemukan
                if ($a == 0) {
                    echo "<tr><td colspan='7' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>" . htmlspecialchars($tcari) . "</font></td></tr>";
                } else {
                    if (!empty($tcari)) {
                        echo "<tr><td colspan='7' align='center'>Ditemukan <font color='green'>$a</font> data berdasarkan kata kunci <font color='green'>" . htmlspecialchars($tcari) . "</font></td></tr>";
                    } else {
                        echo "<tr><td colspan='7' align='center'>Ditemukan <font color='green'>$a</font> data.</td></tr>";
                    }
                }
                ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- ============================================================ -->
<!-- 7. MODAL POPUP VIEW GAMBAR JADWAL (DENGAN TOMBOL SILANG X)   -->
<!-- ============================================================ -->
<div class="modal fade" id="modalGambarJadwal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalJadwal">Lampiran Jadwal Penagihan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="isiGambarJadwal" src="" class="img-fluid rounded shadow" alt="Lampiran Jadwal">
      </div>
    </div>
  </div>
</div>


<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tombolGambar = document.querySelectorAll('.btn-lihat-gambar');
    const isiGambar    = document.getElementById('isiGambarJadwal');
    const judulModal   = document.getElementById('judulModalJadwal');

    tombolGambar.forEach(btn => {
      btn.addEventListener('click', function () {
        isiGambar.src          = this.getAttribute('data-gambar');
        judulModal.textContent = this.getAttribute('data-judul');
      });
    });
  });
</script>
