<?php
$p = $_GET['page'] ?? '';

switch ($p) {
    case 'jadwal-penagihan':
        require_once 'jadwal-penagihan.php';
        break;
    case 'upload-kwitansi':
        require_once 'upload-kwitansi.php';
        break;
    case 'riwayat-status':
        require_once 'riwayat-status.php';
        break;
    default:
        require_once 'dashboard-penagih.php';
        break;
}
