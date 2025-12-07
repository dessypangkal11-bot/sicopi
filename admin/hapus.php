<?php
// admin/hapus_fotocopy.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// include koneksi
$koneksi_path = __DIR__ . '/../koneksi.php';
if (!file_exists($koneksi_path)) {
    die("File koneksi tidak ditemukan.");
}
include $koneksi_path;

// cek role admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// cek parameter ID
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = intval($_GET['id']);

// validasi data ada atau tidak
$cek = mysqli_query($koneksi, "SELECT * FROM fotocopy_locations WHERE id = $id");

if (mysqli_num_rows($cek) < 1) {
    die("Data tidak ditemukan atau sudah terhapus.");
}

// eksekusi hapus
$delete = mysqli_query($koneksi, "DELETE FROM fotocopy_locations WHERE id = $id");

// cek error query
if (!$delete) {
    die("Gagal menghapus data: " . mysqli_error($koneksi));
}

// kembali ke halaman utama
header("Location: crudfotocopy.php?msg=deleted");
exit();
