<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<h1>Halaman Beranda</h1>

<p>Selamat datang, <?php echo $_SESSION['username']; ?></p>

<br>

<a href="form.php">
    <button>Input Data Mahasiswa</button>
</a>

<br><br>

<form method="POST">
    <button name="logout">Logout</button>
</form>

<?php
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>