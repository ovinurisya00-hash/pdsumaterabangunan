<?php

// Mengecek apakah ada parameter 'id' jadwal yang dikirim melalui URL (contoh: ?page=hapus-jadwal&id=5)
if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // Mengamankan ID agar dipastikan berupa angka bulat

    // Mengambil data jadwal berdasarkan ID untuk mengecek nama file gambarnya
    $cek = $db->get("jadwal_penagihan", ['id' => $id]);
    if (!empty($cek['gambar']) && file_exists("../assets/img2/" . $cek['gambar'])) {
        unlink("../assets/img2/" . $cek['gambar']); // Menghapus file gambar dari folder assets/img2/
    }

  
    // Menghapus seluruh balasan komentar penagih yang terhubung ke jadwal ini agar tidak ada data yatim
    $db->del("komentar_pengumuman", ['pengumuman_id' => $id]);


    // Menghapus baris data jadwal dari tabel 'jadwal_penagihan' menggunakan fungsi del() PDO
    $db->del("jadwal_penagihan", ['id' => $id]);
}

echo "<script>
        alert('Data jadwal penagihan berhasil dihapus!');
        window.location.assign('./?page=jadwal-penagihan');
      </script>";
exit;
?>
