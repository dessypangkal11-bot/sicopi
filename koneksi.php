<?php
// Koneksi ke database db_fotocopy

$host     = "localhost";
$user     = "root";       // ganti jika pakai user lain
$password = "";           // kosongkan jika default XAMPP/WAMP
$db       = "db_fotocopy";

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $password, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Optional: aktifkan timezone
date_default_timezone_set('Asia/Jakarta');
?>
