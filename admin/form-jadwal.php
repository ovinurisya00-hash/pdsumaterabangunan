<?php

// 1. CEK MODE HALAMAN (TAMBAH BARU ATAU EDIT DATA LAMA)
// Jika URL membawa parameter ?id=..., berarti halaman sedang dalam mode Edit
$id = $_GET['id'] ?? '';

$data = [];
if (!empty($id)) {
    // Mengambil data jadwal lama dari database untuk ditampilkan di dalam form
    $data = $db->get("jadwal_penagihan", ['id' => $id]);
}


if (isset($_POST['csimpan'])) {
    $tperusahaan = $_POST['tperusahaan'];
    $ttanggal    = $_POST['ttanggal'];
    $tketerangan = $_POST['tketerangan'];

    // Menangkap file gambar lampiran yang diunggah Admin (jika ada)
    $tfile    = $_FILES['tfile'];
    $namafile = basename($tfile['name']);

    if (empty($id)) {
        
            move_uploaded_file($tfile['tmp_name'], "../assets/img2/$namafile");
        }

        $db->insert("jadwal_penagihan", [
            'perusahaan'    => $tperusahaan,
            'tanggal_tagih' => $ttanggal,
            'keterangan'    => $tketerangan,
            'gambar'        => $namafile
        ]);
    } else {
        
        $gambar_simpan = $data['gambar'] ?? ''; // Bawaan tetap memakai gambar lama

        // Jika Admin mengunggah file gambar baru, hapus gambar lama lalu ganti dengan yang baru
        if (!empty($namafile)) {
            if (!empty($gambar_simpan) && file_exists("../assets/img2/$gambar_simpan")) {
                unlink("../assets/img2/$gambar_simpan");
            }
            move_uploaded_file($tfile['tmp_name'], "../assets/img2/$namafile");
            $gambar_simpan = $namafile;
        }

        $db->save("jadwal_penagihan", [
            'perusahaan'    => $tperusahaan,
            'tanggal_tagih' => $ttanggal,
            'keterangan'    => $tketerangan,
            'gambar'        => $gambar_simpan
        ], ['id' => $id]);
    }

    // Kembali ke halaman daftar Jadwal Penagihan setelah berhasil disimpan
    echo "<script>window.location.assign('./?page=jadwal-penagihan');</script>";
    exit;
}

// Menentukan judul halaman secara otomatis sesuai mode (Tambah / Edit)
$judul_form = !empty($id) ? "Edit Jadwal Penagihan" : "Tambah Jadwal Penagihan";
?>


<main class="app-main">
  <!-- Header Judul & Navigasi Breadcrumb -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3"><?= $judul_form ?></h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page"><?= $judul_form ?></li>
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
              <h3 class="card-title">Masukkan data dengan benar</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" aria-label="Collapse card">
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" aria-label="Remove card">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
            </div>

            
            <div class="card-body">
              <form method="post" action="" enctype="multipart/form-data">
                <table class="table table-borderless" style="max-width: 600px;">
                  <!-- Input Nama Perusahaan Tujuan Penagihan -->
                  <tr>
                    <td>Nama Perusahaan</td>
                    <td>
                      <input type="text" name="tperusahaan" class="form-control" value="<?= htmlspecialchars($data['perusahaan'] ?? ''); ?>" required>
                    </td>
                  </tr>

                  <!-- Input Tanggal Penagihan / Jatuh Tempo -->
                  <tr>
                    <td>Tanggal Tagih</td>
                    <td>
                      <input type="date" name="ttanggal" class="form-control" value="<?= htmlspecialchars($data['tanggal_tagih'] ?? ''); ?>" required>
                    </td>
                  </tr>

                  <!-- Input Keterangan / Catatan Jadwal -->
                  <tr>
                    <td>Keterangan</td>
                    <td>
                      <textarea class="form-control" name="tketerangan" rows="4" required><?= htmlspecialchars($data['keterangan'] ?? ''); ?></textarea>
                    </td>
                  </tr>

                  <!-- Input Unggah Gambar Lampiran (Opsional) -->
                  <tr>
                    <td>Gambar</td>
                    <td>
                      <input type="file" name="tfile" class="form-control" accept=".jpg,.jpeg,.png">
                      <?php if (!empty($id)): ?>
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                      <?php endif; ?>
                    </td>
                  </tr>

                  <!-- Tombol Simpan & Batal -->
                  <tr>
                    <td></td>
                    <td>
                      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
                      <a href="./?page=jadwal-penagihan" class="btn btn-secondary ms-1">Batal</a>
                    </td>
                  </tr>
                </table>
              </form>

              <!-- Pratinjau Gambar Lama (Hanya Muncul Saat Mode Edit Jika Ada Gambarnya) -->
              <?php if (!empty($data['gambar'])): ?>
                <div class="mt-2">
                  <p class="mb-1 fw-bold">Gambar Saat Ini:</p>
                  <img src="../assets/img2/<?= htmlspecialchars($data['gambar']) ?>" height="120" style="object-fit: cover;" class="rounded border">
                </div>
              <?php endif; ?>
            </div>
            <div class="card-footer"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
