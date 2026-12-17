<?php

session_start();

// Memastikan hanya pengguna yang login dengan role 'penagih' yang dapat masuk
if (!isset($_SESSION['penagih'])) {
  header("location: ../");
  exit;
}

require_once '../config.php';
$db = new Database();

// Menggunakan session khusus penagih agar tidak tertukar dengan sesi akun admin
$user_penagih = $_SESSION['user_penagih'] ?? $_SESSION['user'];
$akun_login = $db->get("users", ['user' => $user_penagih]);

// Menentukan file foto profil yang ditampilkan (pakai foto unggahan atau avatar default)
$pp_user = (!empty($akun_login['foto']) && file_exists("../assets/profil/" . $akun_login['foto']))
    ? "../assets/profil/" . $akun_login['foto']
    : "../assets/img/user2-160x160.jpg";
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>PD SUMATERA BANGUNAN | Penagih</title>

    
    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <
    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

       
    <!--begin::Accessibility Features-->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts (Font Utama Aplikasi: Source Sans 3)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin (OverlayScrollbars untuk Scrollbar Rapi)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin (Bootstrap Icons untuk Ikon Menu)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin (CSS Utama Template AdminLTE)-->
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
  </head>
  <!--end::Head-->

  
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!-- Tombol Buka/Tutup Menu Sidebar Kiri -->
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a
                class="nav-link"
                data-lte-toggle="sidebar"
                href="#"
                role="button"
                aria-label="Toggle sidebar"
              >
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->

          
          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Search (Ikon Pencarian untuk Layar Kecil)-->
            <li class="nav-item d-xl-none">
              <a class="nav-link" href="./pages/search-results.html" aria-label="Search">
                <i class="bi bi-search" aria-hidden="true"></i>
              </a>
            </li>
            <!--end::Search-->
     
            <!--begin::Notifications Dropdown Menu-->
            <?php
            // Mengambil ID akun penagih yang sedang login dari Bagian 1
            $id_p = (int)$akun_login['id'];

            // Query mengambil kwitansi milik penagih ini yang statusnya sudah 'Copy Siap' dari Admin
            $notif_penagih = $db->sql("
                SELECT * FROM kwitansi 
                WHERE id_penagih = $id_p AND status = 'Copy Siap'
                ORDER BY created_at DESC
            ");
            $jml_notif_penagih = count($notif_penagih); // Menghitung jumlah notifikasi siap cair
            ?>
            <li class="nav-item dropdown">
              <!-- Ikon Lonceng & Angka Lencana (Badge) Jumlah Notifikasi -->
              <a class="nav-link" data-bs-toggle="dropdown" href="#">
                <i class="bi bi-bell-fill"></i>
                <?php if ($jml_notif_penagih > 0): ?>
                  <span class="navbar-badge badge text-bg-info"><?= $jml_notif_penagih ?></span>
                <?php endif; ?>
              </a>

              <!-- Isi Dropdown Daftar Notifikasi -->
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <span class="dropdown-item dropdown-header"><?= $jml_notif_penagih ?> Cek / Giro Siap Dicairkan</span>
                <div class="dropdown-divider"></div>

                <?php if ($jml_notif_penagih > 0): ?>
                  <!-- Menampilkan maksimal 5 notifikasi kwitansi siap cair terbaru -->
                  <?php foreach (array_slice($notif_penagih, 0, 5) as $np): ?>
                    <a href="riwayat-status.php" class="dropdown-item">
                      <i class="bi bi-check-circle-fill me-2 text-info"></i>
                      Kwitansi <b>#<?= htmlspecialchars($np['nomor_kwitansi']) ?></b>
                      <span class="float-end text-success fs-7">Copy Siap</span>
                    </a>
                    <div class="dropdown-divider"></div>
                  <?php endforeach; ?>
                  <a href="riwayat-status.php" class="dropdown-item dropdown-footer">Cek Status Selengkapnya</a>
                <?php else: ?>
                  <!-- Pesan jika belum ada cek/giro yang berstatus Copy Siap -->
                  <span class="dropdown-item text-center text-secondary py-2">Belum ada cek/giro yang siap</span>
                <?php endif; ?>
              </div>
            </li>
            <!--end::Notifications Dropdown Menu-->

          
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a
                class="nav-link"
                href="#"
                data-lte-toggle="fullscreen"
                aria-label="Toggle fullscreen"
              >
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::Color Mode Toggle (Pilihan Tema Light / Dark / Auto)-->
            <li class="nav-item dropdown">
              <a
                class="nav-link"
                href="#"
                id="bd-theme"
                aria-label="Toggle color scheme"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
              </a>
              <ul
                class="dropdown-menu dropdown-menu-end"
                aria-labelledby="bd-theme"
                style="--bs-dropdown-min-width: 8rem"
              >
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center"
                    data-bs-theme-value="light"
                    aria-pressed="false"
                  >
                    <i class="bi bi-sun-fill me-2"></i>
                    Light
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center"
                    data-bs-theme-value="dark"
                    aria-pressed="false"
                  >
                    <i class="bi bi-moon-fill me-2"></i>
                    Dark
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center active"
                    data-bs-theme-value="auto"
                    aria-pressed="true"
                  >
                    <i class="bi bi-circle-half me-2"></i>
                    Auto
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
              </ul>
            </li>
            <!--end::Color Mode Toggle-->
           
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <!-- Foto & Nama Penanggung Jawab yang Tampil di Navbar Atas -->
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="<?= $pp_user ?>" class="user-image rounded-circle shadow" alt="User Image" style="object-fit: cover;" />
                <span class="d-none d-md-inline"><?= htmlspecialchars($akun_login['nama_lengkap'] ?? 'Penagih') ?></span>
              </a>

              <!-- Kotak Dropdown Profil Saat Diklik -->
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!-- Header Biru: Foto Besar, Nama Penanggung Jawab, & Nama PT -->
                <li class="user-header text-bg-primary">
                  <img src="<?= $pp_user ?>" class="rounded-circle shadow" alt="User Image" style="object-fit: cover;" />
                  <p>
                    <?= htmlspecialchars($akun_login['nama_lengkap'] ?? 'Penagih') ?>
                    <small>Penagih — <?= htmlspecialchars($akun_login['nama_perusahaan'] ?? 'Perusahaan Mitra') ?></small>
                  </p>
                </li>
                <!-- Footer Dropdown: Tombol ke Halaman Profil & Tombol Logout -->
                <li class="user-footer">
                  <a href="profile.php" class="btn btn-outline-secondary">Profile</a>
                  <a href="../logout.php" class="btn btn-outline-danger float-end">Sign out</a>
                </li>
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->

      
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand (Logo SB & Nama Perusahaan di Pojok Kiri Atas)-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="../assets/img/logo-sb.png"
              alt="Logo SB"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">PD SUMATERA</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->

        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation"
            >

         
              <!-- Menu 1: Halaman Utama Dashboard Penagih -->
              <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <i class="nav-icon bi bi-house-door"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <!-- Menu 2: Melihat Jadwal Penagihan & Mengirim Komentar ke Admin -->
              <li class="nav-item">
                <a href="jadwal-penagihan.php" class="nav-link">
                  <i class="nav-icon bi bi-calendar-check"></i>
                  <p>Jadwal Penagihan</p>
                </a>
              </li>

              <!-- Menu 3: Memantau Riwayat & Status Pemeriksaan Kwitansi -->
              <li class="nav-item">
                <a href="riwayat-status.php" class="nav-link">
                  <i class="nav-icon bi bi-clock-history"></i>
                  <p>Riwayat & Status</p>
                </a>
              </li>

              <!-- Menu 4: Formulir Unggah Bukti Kwitansi, Faktur, & Surat Jalan -->
              <li class="nav-item">
                <a href="upload-kwitansi.php" class="nav-link">
                  <i class="nav-icon bi bi-cloud-upload"></i>
                  <p>Upload Kwitansi</p>
                </a>
              </li>
            </ul>
            <!--end::Sidebar Menu-->

            <!-- Label Versi Aplikasi di Bagian Bawah Sidebar -->
            <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
              <label style="color: white">Semangat bekerja semuanya</label>
            </div>
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->
      
      <!--begin::App Main-->
      <main class="app-main">
        <!-- Header Judul Halaman & Navigasi Breadcrumb -->
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard Penagih</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content Header-->

        <!-- Isi Konten Utama -->
        <!--begin::App Content-->
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <!-- Kartu Sambutan & Menu Pintas (Shortcut) Penagih -->
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Dashboard Penagih</h3>
                  </div>

                  <div class="card-body">
                    <h4>Selamat Datang di Sistem Penagihan PD Sumatera Bangunan</h4>
                    <p>
                      Melalui halaman ini, penagih dapat melihat informasi jadwal penagihan, pembayaran cek/giro, dan riwayat status berkas penagihan.
                    </p>

                    
                    <div class="row g-3">
                      <!-- Kartu 1: Pintasan ke Halaman Jadwal Penagihan -->
                      <div class="col-md-4">
                        <a href="./jadwal-penagihan.php" class="text-decoration-none text-dark">
                          <div class="info-box mb-0 shadow-sm">
                            <span class="info-box-icon text-bg-primary">
                              <i class="bi bi-calendar-check"></i>
                            </span>
                            <div class="info-box-content">
                              <span class="info-box-text">Jadwal Penagihan</span>
                              <span class="info-box-number">Lihat Jadwal & Catatan</span>
                            </div>
                          </div>
                        </a>
                      </div>

                      <!-- Kartu 2: Pintasan ke Halaman Upload Kwitansi -->
                      <div class="col-md-4">
                        <a href="./upload-kwitansi.php" class="text-decoration-none text-dark">
                          <div class="info-box mb-0 shadow-sm">
                            <span class="info-box-icon text-bg-warning">
                              <i class="bi bi-cloud-upload"></i>
                            </span>
                            <div class="info-box-content">
                              <span class="info-box-text">Upload Kwitansi</span>
                              <span class="info-box-number">Surat Jalan, Faktur, Kwitansi</span>
                            </div>
                          </div>
                        </a>
                      </div>

                      <!-- Kartu 3: Pintasan ke Halaman Riwayat & Status Pencairan -->
                      <div class="col-md-4">
                        <a href="./riwayat-status.php" class="text-decoration-none text-dark">
                          <div class="info-box mb-0 shadow-sm">
                            <span class="info-box-icon text-bg-success">
                              <i class="bi bi-clock-history"></i>
                            </span>
                            <div class="info-box-content">
                              <span class="info-box-text">Riwayat & Status</span>
                              <span class="info-box-number">Pantau Pencairan</span>
                            </div>
                          </div>
                        </a>
                      </div>
                    </div>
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
      <!--end::App Main-->

     
      <!--begin::Footer-->
      <footer class="app-footer">
        <!-- Keterangan Kanan Footer -->
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Sistem Informasi Penagihan</div>
        <!--end::To the end-->
        <!-- Hak Cipta Kiri Footer -->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2014-2026&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">PD Sumatera Bangunan</a>.
        </strong>
        Melayani Dengan Sepenuh Hati.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

    <!--begin::Script-->
    <!-- Plugin Scrollbar Halus (OverlayScrollbars) -->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>

    <!-- Plugin Popper.js (Wajib untuk Posisi Dropdown & Tooltip Bootstrap 5) -->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>

    <!-- Plugin Utama JavaScript Bootstrap 5 -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>

    <!-- Script Inti Template AdminLTE 4 -->
    <script src="../assets/js/adminlte.js"></script>

    <!-- Konfigurasi Inisialisasi Scrollbar Sidebar -->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
