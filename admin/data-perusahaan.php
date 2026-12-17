<?php

$tcari = $_POST['tcari'] ?? ''; // Menampung kata kunci pencarian perusahaan jika form cari dikirim
$pesan = "";                    // Menampung pesan notifikasi sukses atau error


if (isset($_POST['tambah_penagih'])) {
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $nama_lengkap    = $_POST['nama_lengkap'];
    $email           = $_POST['email'];
    $no_hp           = $_POST['no_hp'];
    $user            = $_POST['user'];
    $pass_polos      = $_POST['pass'];

    // Validasi: Cek apakah username atau email sudah pernah terdaftar di tabel users
    if ($db->countWhere("users", ['user' => $user]) > 0) {
        $pesan = "<div class='alert alert-danger'>Username <b>" . htmlspecialchars($user) . "</b> sudah digunakan!</div>";
    } elseif ($db->countWhere("users", ['email' => $email]) > 0) {
        $pesan = "<div class='alert alert-danger'>Email <b>" . htmlspecialchars($email) . "</b> sudah terdaftar!</div>";
    } else {
        // Simpan akun baru ke tabel 'users' dengan role 'penagih' dan sandi terenkripsi MD5
        $simpan = $db->insert("users", [
            'user'            => $user,
            'pass'            => md5($pass_polos),
            'role'            => 'penagih',
            'nama_lengkap'    => $nama_lengkap,
            'nama_perusahaan' => $nama_perusahaan,
            'email'           => $email,
            'no_hp'           => $no_hp,
            'status'          => 'aktif'
        ]);

        // Jika berhasil disimpan, siapkan tombol mailto untuk mengirim detail login ke email penagih
        if ($simpan) {
            $subjek = rawurlencode("Akun Penagih - PD. Sumatera Bangunan");
            $isi    = rawurlencode("Halo $nama_lengkap ($nama_perusahaan),\n\nAkun penagih Anda telah aktif.\nUsername: $user\nPassword: $pass_polos\n\nSilakan login dan segera ganti kata sandi Anda di menu Profil.");
            $mailto = "mailto:$email?subject=$subjek&body=$isi";

            $pesan = "<div class='alert alert-success'>Akun berhasil dibuat! <a href='$mailto' class='btn btn-sm btn-warning ms-2 fw-bold'><i class='bi bi-envelope-fill'></i> Kirim Username & Sandi ke Email</a></div>";
        }
    }
}

if (isset($_POST['edit_penagih'])) {
    $id_target       = (int)$_POST['id_user']; // Mengamankan ID user yang diedit
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $nama_lengkap    = $_POST['nama_lengkap'];
    $email           = $_POST['email'];
    $no_hp           = $_POST['no_hp'];
    $user            = $_POST['user'];
    $sandi_baru      = trim($_POST['sandi_baru']);

    // Susun data utama yang akan diperbarui
    $data_update = [
        'nama_perusahaan' => $nama_perusahaan,
        'nama_lengkap'    => $nama_lengkap,
        'email'           => $email,
        'no_hp'           => $no_hp,
        'user'            => $user
    ];

    // Jika kolom Password Baru diisi oleh Admin, ikut perbarui sandinya (dienkripsi MD5)
    if (!empty($sandi_baru)) {
        $data_update['pass'] = md5($sandi_baru);
    }

    // Simpan perubahan ke tabel 'users' berdasarkan ID target
    $db->save("users", $data_update, ['id' => $id_target]);
    $pesan = "<div class='alert alert-success'>Data akun <b>" . htmlspecialchars($nama_perusahaan) . "</b> berhasil diperbarui!</div>";
}

if (isset($_GET['hapus_akun'])) {
    $id_hapus = (int)$_GET['hapus_akun'];

    // Langkah A: Cari & hapus semua file fisik dan data kwitansi milik penagih ini
    $list_kwitansi = $db->getWhere("kwitansi", ['id_penagih' => $id_hapus]);
    if (!empty($list_kwitansi)) {
        foreach ($list_kwitansi as $kw) {
            if (!empty($kw['file_kwitansi']) && file_exists("../assets/kwitansi/" . $kw['file_kwitansi'])) {
                unlink("../assets/kwitansi/" . $kw['file_kwitansi']);
            }
        }
        $db->del("kwitansi", ['id_penagih' => $id_hapus]);
    }

    // Langkah B: Hapus foto profil penagih dari folder assets/profil/ jika ada
    $cek_user = $db->get("users", ['id' => $id_hapus]);
    if (!empty($cek_user['foto']) && file_exists("../assets/profil/" . $cek_user['foto'])) {
        unlink("../assets/profil/" . $cek_user['foto']);
    }

    // Langkah C: Hapus akun penagih dari tabel 'users'
    $db->del("users", ['id' => $id_hapus]);

    echo "<script>
            alert('Akun penagih beserta riwayat datanya berhasil dihapus!');
            window.location.assign('./?page=perusahaan');
          </script>";
    exit;
}

if (empty($tcari)) {
    // Jika tidak mencari, tampilkan semua akun penagih urut dari yang terbaru
    $data = $db->sql("SELECT * FROM users WHERE role='penagih' ORDER BY id DESC");
} else {
    // Jika mencari, filter berdasarkan nama perusahaan yang mengandung kata kunci $tcari
    $data = $db->sql("SELECT * FROM users WHERE role='penagih' AND nama_perusahaan LIKE '%$tcari%' ORDER BY id DESC");
}
?>
<main class="app-main">
  <!-- Header Judul & Navigasi Breadcrumb -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Data Perusahaan</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Data Perusahaan</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!-- Konten Utama -->
  <div class="app-content">
    <div class="container-fluid">
      <!-- Menampilkan pesan sukses/gagal dari proses tambah/edit akun -->
      <?= $pesan; ?>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <!-- Header Kartu & Tombol Perkecil/Tutup Kartu -->
            <div class="card-header">
              <h3 class="card-title">Data Perusahaan</h3>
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

            <div class="card-body table-responsive">
              <!-- Baris Pencarian Perusahaan (Kiri) & Tombol Tambah Akun (Kanan Atas) -->
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <!-- Form Pencarian Berdasarkan Nama Perusahaan -->
                <form method="post" action="" class="d-flex gap-2">
                  <input type="text" name="tcari" class="form-control" placeholder="Cari nama perusahaan" value="<?= htmlspecialchars($tcari) ?>">
                  <input type="submit" name="ccari" value="Cari" class="btn btn-success">
                </form>

                <!-- Tombol Pemicu Pop-up Tambah Akun Baru (#modalTambahAkun) -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahAkun">
                  <i class="bi bi-person-plus-fill"></i> Tambah Akun Penagih
                </button>
              </div>

              <!-- Tabel Utama Daftar Perusahaan Mitra -->
              <table class="table table-striped table-bordered table-hover align-middle">
                <!-- Judul Kolom Tabel -->
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Perusahaan</th>
                    <th>Nama Penanggung Jawab</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Username</th>
                    <th>Kendali Admin</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $a = 0; // Penghitung nomor urut baris tabel

<div class="modal fade" id="modalTambahAkun" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill"></i> Buat Akun Penagih / PT Baru</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Perusahaan / PT</label>
              <input type="text" name="nama_perusahaan" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Penanggung Jawab</label>
              <input type="text" name="nama_lengkap" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Email (Untuk Kirim Akun)</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nomor HP</label>
              <input type="text" name="no_hp" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Username Login</label>
              <input type="text" name="user" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Password Awal</label>
              <input type="text" name="pass" class="form-control" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="tambah_penagih" class="btn btn-primary fw-bold">
            <i class="bi bi-save"></i> Simpan & Buat Akun
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditAkun" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="">
        <div class="modal-header bg-warning">
          <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square"></i> Edit Data Akun Penagih</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Input tersembunyi untuk menyimpan ID akun yang sedang diedit -->
          <input type="hidden" name="id_user" id="edit_id_user">

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Perusahaan / PT</label>
              <input type="text" name="nama_perusahaan" id="edit_nama_perusahaan" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Penanggung Jawab</label>
              <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" id="edit_email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">No. HP</label>
              <input type="text" name="no_hp" id="edit_no_hp" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Username Login</label>
              <input type="text" name="user" id="edit_user" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Password Baru (Opsional)</label>
              <input type="text" name="sandi_baru" class="form-control" placeholder="Kosongkan jika tidak diganti">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="edit_penagih" class="btn btn-warning fw-bold">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tombolEdit = document.querySelectorAll('.btn-edit-akun');
    tombolEdit.forEach(btn => {
      btn.addEventListener('click', function () {
        // Memindahkan data dari atribut tombol Edit ke dalam form Modal Edit
        document.getElementById('edit_id_user').value         = this.getAttribute('data-id');
        document.getElementById('edit_nama_perusahaan').value = this.getAttribute('data-perusahaan');
        document.getElementById('edit_nama_lengkap').value    = this.getAttribute('data-nama');
        document.getElementById('edit_email').value           = this.getAttribute('data-email');
        document.getElementById('edit_no_hp').value           = this.getAttribute('data-hp');
        document.getElementById('edit_user').value            = this.getAttribute('data-user');
      });
    });
  });
</script>
