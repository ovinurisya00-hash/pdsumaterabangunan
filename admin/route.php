<?php

// Mengambil nilai parameter 'page' dari URL (contoh: admin/?page=kwitansi)
// untuk menentukan file halaman mana yang akan dimuat di dalam area konten utama
$p = $_GET['page'];


switch ($p) {
	// 1. Halaman daftar & pengelolaan jadwal penagihan + balasan komentar
	case 'jadwal-penagihan':
		require_once 'jadwal-penagihan.php';
		break;

	// 2. Halaman form tambah jadwal baru atau edit jadwal lama (jika ada &id=...)
	case 'tambah-jadwal':
		require_once 'form-jadwal.php';
		break;

	// 3. File proses hapus jadwal penagihan beserta file gambar & komentarnya
	case 'hapus-jadwal':
		require_once 'delete-jadwal.php';
		break;

	// 4. Halaman kelola akun perusahaan mitra / penagih (Tambah, Edit, Hapus)
	case 'perusahaan':
    	require_once 'data-perusahaan.php';
    	break;

    // 5. Halaman pemeriksaan kwitansi masuk (Copy Siap, Selesai, Hapus)
    case 'kwitansi':
    	require_once 'data-kwitansi.php';
    	break;

    // 6. Halaman arsip riwayat kwitansi yang pencairannya sudah berstatus Selesai
    case 'riwayat-kwitansi':
    	require_once 'riwayat-kwitansi.php';
    	break;

	// 7. Halaman awal bawaan (Dashboard) jika parameter 'page' kosong atau tidak dikenali
	default:
		require_once 'dashboard.php';
		break;
}
