<?php
header('Content-Type: application/json');
include("config.php");

// Inisialisasi objek database
$koneksi = new database();

$id_instansi = isset($_GET['id_instansi']) ? $_GET['id_instansi'] : null;

if (!$id_instansi) {
    echo json_encode(['error' => 'Parameter id_instansi tidak ditemukan']);
    exit;
}

// Memanggil metode tampil_instansi dari objek $koneksi
$instansi = $koneksi->tampil_instansi($id_instansi);
if (!$instansi) {
    echo json_encode(['error' => 'Instansi tidak ditemukan']);
    exit;
}

// Memanggil metode tampil_ulasan dari objek $koneksi
$ulasan = $koneksi->tampil_ulasan($id_instansi);

$response = [
    'instansi' => $instansi,
    'ulasan' => $ulasan,
];

echo json_encode($response);
?>
