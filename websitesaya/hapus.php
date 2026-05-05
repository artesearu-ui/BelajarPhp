<?php
include "koneksi.php";

$id = $_GET['id'];

$hapus = mysqli_query($koneksi,
    "DELETE FROM mahasiswa WHERE id='$id'"
);

if ($hapus) {
    echo "<h3>Data berhasil dihapus!</h3>";
    echo "<a href='eksekusi.php'>Kembali</a>";
} else {
    echo "Gagal menghapus data";
}
?>