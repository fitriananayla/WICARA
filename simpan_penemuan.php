<?php
session_start();
include('config.php');
$koneksi = new database();

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header('location: login.php');
    exit();
}

// Ambil id_user dari session
$id_user = $_SESSION['id_user'];

// Ambil nomor telepon dari tabel user berdasarkan id_user
$query = "SELECT nomor_telepon FROM user WHERE id_user = ?";
$stmt = $koneksi->koneksi->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$nomor_telepon = $row['nomor_telepon'];

// Ambil deskripsi dari form
$deskripsi = $_POST['deskripsi'];
$tanggal = date("Y-m-d H:i:s");
$targetDir = "temuan/"; // Ganti dengan path folder yang sesuai di server
$lampiran = null;

// Pastikan $_FILES memiliki file
if (isset($_FILES["file"]) && !empty($_FILES["file"]["name"])) {
    $originalFileName = basename($_FILES["file"]["name"]);
    $fileType = pathinfo($originalFileName, PATHINFO_EXTENSION);
    $fileName = "penemuan" . date("Ymd_His") . "." . $fileType;
    $targetFilePath = $targetDir . $fileName;

    // Allow certain file formats
    $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
    if (in_array($fileType, $allowTypes)) {
        // Upload file ke server
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            // File berhasil diupload
            $lampiran = $fileName;
        } else {
            echo "Maaf, terjadi kesalahan saat mengunggah file.";
            exit();
        }
    } else {
        echo 'Hanya file JPG, JPEG, PNG, & GIF yang diperbolehkan.';
        exit();
    }
}

// Simpan data ke database (termasuk nama file)
if ($koneksi) {
    // Simpan data dengan nomor telepon yang diambil dari tabel user
    $result = $koneksi->tambah_penemuan($id_user, $nomor_telepon, $tanggal,  $deskripsi, $lampiran); // Sertakan nomor telepon
    if ($result) {
        echo 'Data berhasil disimpan ke database.';
        // Redirect setelah data tersimpan
        header('location: tampil_penemuan.php');
        exit(); // Pastikan exit() dipanggil setelah redirect
    } else {
        echo 'Gagal menyimpan data ke database.';
        exit();
    }
} else {
    echo 'Database connection failed.';
    exit();
}
?>
