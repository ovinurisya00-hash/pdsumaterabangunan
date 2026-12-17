
<main class="app-main">

  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!-- Judul Utama Sapaan Halaman -->
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Selamat datang! Pantau jadwal tagihan dan kelola bukti pembayaran di sini</h1>
        </div>
        <!-- Navigasi Letak Halaman (Breadcrumb) -->
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </nav>
        </div>
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->

  
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-12">

          
          <!--begin::Card-->
          <div class="card">
            <!-- Judul Kartu -->
            <div class="card-header">
              <h3 class="card-title">Data Perusahaan Terdaftar</h3>
            </div>

            <!-- Isi Kartu (Tabel Responsif) -->
            <div class="card-body table-responsive">
              <table class="table table-bordered table-striped">
                <!-- Judul Kolom Tabel (Header) -->
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>Nama Perusahaan</th>
                    <th>Nama Penanggung Jawab</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Status</th>
                  </tr>
                </thead>

                <!-- Isi Baris Data Tabel (Diambil dari Database) -->
                <tbody>
                  <?php
                  
                  $data = $db->sql("SELECT * FROM users WHERE role='penagih'");
                  $no = 1; // Penghitung nomor urut tabel

                  // Looping menampilkan setiap baris perusahaan ke dalam tabel HTML
                  foreach ($data as $d) {
                    echo "<tr>";
                    echo "<td>".$no++."</td>";
                    echo "<td>".htmlspecialchars($d['nama_perusahaan'] ?? '')."</td>";
                    echo "<td>".htmlspecialchars($d['nama_lengkap'] ?? '')."</td>";
                    echo "<td>".htmlspecialchars($d['email'] ?? '')."</td>";
                    echo "<td>".htmlspecialchars($d['no_hp'] ?? '')."</td>";
                    echo "<td>".htmlspecialchars($d['status'] ?? '')."</td>";
                    echo "</tr>";
                  }

                  // Pesan pemberitahuan jika tabel perusahaan masih kosong
                  if (count($data) == 0) {
                    echo "<tr><td colspan='6' class='text-center'>Belum ada perusahaan terdaftar</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>

            <!-- Catatan Kaki Kartu -->
            <div class="card-footer">
              Data perusahaan yang telah mendaftar pada sistem.
            </div>
          </div>
          <!--end::Card-->

        </div>
        <!-- /.col -->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>
