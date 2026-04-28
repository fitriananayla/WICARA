<?php
session_start();
include('config.php');
$koneksi = new Database();

// Set zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

$id_user = intval($_SESSION['id_user']);
$isi_komentar = $_POST['isi_komentar'];
$id_instansi = $_POST['id_instansi'];
$skala_bintang = $_POST['skala_bintang_input'];

// Set tanggal otomatis ke waktu saat ini dengan zona waktu yang sudah diatur
$tanggal = date("Y-m-d H:i:s");

$koneksi->tambah_ulasan($id_user, 3, $isi_komentar, $id_instansi, $tanggal, $skala_bintang);
header('location: tampil_ulasan.php');
?>
