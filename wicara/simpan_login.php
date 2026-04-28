<?php
    session_start();
    include('config.php');
    $koneksi = new Database();
    $_SESSION["id_user"] = $koneksi->cari_user($_POST["username"])['id_user'];
    echo $koneksi->cari_user($_POST["username"])[0]['id_user'];
    $_SESSION["password"] = $_POST["password"];
    header('Location: tampil_ulasan.php');
?>
