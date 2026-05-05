<?php
// ─── koneksi.php — Simpan di file terpisah, include di setiap file ─────
$host = "localhost";
$dbname = "mahasiswa";
$username = "root";
$password = ""; // kosong untuk XAMPP default
$koneksi = mysqli_connect($host, $username, $password, $dbname);
// Cek koneksi
if (!$koneksi) {
die("Koneksi gagal: " . mysqli_connect_error());
}
// Atur encoding karakter (penting untuk karakter Indonesia)
mysqli_set_charset($koneksi, "utf8");
?>