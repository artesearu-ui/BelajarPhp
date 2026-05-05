<?php
session_start();
?>

<h2>Login Page</h2>

<form method="POST">
    Username:<br>
    <input type="text" name="username"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit" name="login">Login</button>
</form>

<?php
if (isset($_POST['login'])) {

    if ($_POST['username'] == "admin" && $_POST['password'] == "123") {

        $_SESSION['login'] = true;
        $_SESSION['username'] = "admin";

        header("Location: beranda.php");
        exit;
    } else {
        echo "Login gagal!";
    }
}
?>