<?php
include "koneksi.php";

$id = $_GET['id'];

// ambil data
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE ID='$id'");
$row = mysqli_fetch_assoc($data);
?>

<h2>Edit Data</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <label>Nama:</label><br>
    <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {

    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $email = $_POST['email'];

    $update = mysqli_query($koneksi,
        "UPDATE mahasiswa SET nama='$nama', email='$email' WHERE id='$id'"
    );

    if ($update) {
        echo "<h3>Data berhasil diupdate!</h3>";
        echo "<a href='eksekusi.php'>Kembali</a>";
    } else {
        echo "Gagal update data";
    }
}
?>