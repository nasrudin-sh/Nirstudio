<?php
session_start();
include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

$user = mysqli_fetch_assoc($query);

if($user && password_verify($password, $user['password'])){

    $_SESSION['id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];

    header("Location: home.php");
    exit();

} else {
    echo "Email atau password salah!";
}
?>
