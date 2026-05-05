<?php
include "koneksi.php";
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $nama  = $_POST['nama'];
    $email = $_POST['email'];

    $sql = "INSERT INTO mahasiswa (nama, email) 
            VALUES ('$nama', '$email')";

    if (mysqli_query($koneksi, $sql)) {
        echo "<h3>Data berhasil ditambahkan!</h3>";
    } else {
        echo "Gagal";
    }
}

$result = mysqli_query($koneksi,
          "SELECT * FROM mahasiswa ORDER BY id DESC");

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['nama']."</td>";
    echo "<td>".$row['email']."</td>";

    echo "<td>
            <a href='edit.php?id=".$row['id']."'>Edit</a> |
            <a href='hapus.php?id=".$row['id']."'>Hapus</a>
          </td>";

    echo "</tr>";
}

echo "</table>";

echo "<br><a href='form.php'>Tambah Lagi</a>";
echo "<br><a href='beranda.php'>Kembali ke Beranda</a>";
?>