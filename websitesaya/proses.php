<?php
include "koneksi.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ambil data dari form
    $nama  = htmlspecialchars(trim($_POST["nama"]));
    $email = htmlspecialchars(trim($_POST["email"]));

    // simpan ke database
    $sql = "INSERT INTO mahasiswa (nama, email) VALUES ('$nama', '$email')";

    if (mysqli_query($koneksi, $sql)) {
        echo "<h2>Data berhasil disimpan!</h2>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }

    // tampilkan data
    echo "<p>Nama: $nama</p>";
    echo "<p>Email: $email</p>";
}
?>\