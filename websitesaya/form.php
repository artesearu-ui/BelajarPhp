<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Form Data</h2>

<form action="eksekusi.php" method="POST">
    <label>Nama Lengkap:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <button type="submit">Simpan Data</button>
</form>

<br>
<a href="beranda.php">Kembali ke Beranda</a>