<?php
session_start();
include('config.php');
$koneksi = new Database();

// Set zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$id_jenis_pengaduan = isset($_POST['jenis_pengaduan']) ? $_POST['jenis_pengaduan'] : null;
$lokasi = $_POST['lokasi'];

// Set tanggal otomatis ke waktu saat ini dengan zona waktu yang sudah diatur
$tanggal = date("Y-m-d H:i:s");

$lampiran = null;
$statusMsg = '';
$targetDir = "aduan/"; // Ganti dengan path folder yang sesuai di server

// Pastikan $_FILES memiliki file
if (isset($_FILES["file"]) && !empty($_FILES["file"]["name"])) { 
    $originalFileName = basename($_FILES["file"]["name"]); 
    $fileType = pathinfo($originalFileName, PATHINFO_EXTENSION); 
    $fileName = "aduan" . date("Ymd_His") . "." . $fileType; 
    $targetFilePath = $targetDir . $fileName; 
    $allowTypes = array('jpg', 'png', 'jpeg', 'gif'); 
    if (in_array($fileType, $allowTypes)) { 
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) { 
            $lampiran = $fileName;
            echo "File uploaded successfully: " . $fileName;
        } else { 
            echo "Sorry, there was an error uploading your file."; 
        } 
    } else { 
        echo 'Sorry, only JPG, JPEG, PNG, & GIF files are allowed to upload.'; 
    } 
} else {
    echo 'No file uploaded or there was an error with the upload.';
}

$anonim = isset($_POST['anonim']) ? 1 : 0; 
$id_user = null;
if (!$anonim) {
    if (isset($_SESSION['id_user'])) {
        $id_user = intval($_SESSION['id_user']);
    } else {
        echo 'User not logged in.';
        exit;
    }
}

if ($koneksi) {
    $result = $koneksi->tambah_pengaduan($id_user, 2, $judul, $deskripsi, $id_jenis_pengaduan, 1, $lokasi, $tanggal, $lampiran, $anonim, 1);
    if ($result) {
        echo 'Data berhasil disimpan ke database.';
    } else {
        echo 'Gagal menyimpan data ke database.';
    }
} else {
    echo 'Database connection failed.';
}

// Redirect setelah data tersimpan
header('location: tampil_pengaduan.php');
?>
