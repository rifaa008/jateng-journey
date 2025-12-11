<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_wisata = $_GET['id'];

$cek = mysqli_query($conn, "SELECT * FROM favorit WHERE id_user='$id_user' AND id_wisata='$id_wisata'");

if (mysqli_num_rows($cek) > 0) {
    // hapus favorit
    mysqli_query($conn, "DELETE FROM favorit WHERE id_user='$id_user' AND id_wisata='$id_wisata'");
} else {
    // tambah favorit
    mysqli_query($conn, "INSERT INTO favorit (id_user, id_wisata) VALUES ('$id_user', '$id_wisata')");
}

header("Location: favorit.php");
exit;
?>
