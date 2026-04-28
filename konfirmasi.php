<?php
session_start();
include('config.php');
$koneksi = new database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kejadian = $_POST['id_kejadian'];

    $id_penemuan = $_POST['id_penemuan'];
    $id_penemu = $_POST['id_penemu'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $koneksi->simpan_data_penemuan($id_kejadian);
    
    // Jika pengguna memilih "Ya"
    if ($_POST['konfirmasi'] === 'ya') {
        // Tampilkan informasi penemu sebelum data dihapus
        echo "<h3>Barang Ditemukan</h3>";
        echo "<p>Harap catat informasi ini untuk menerima informasi lebih lanjut dari pihak yang menemukan barang anda</p>";
        echo "<p>Nama Penemu: $id_penemu</p>";
        echo "<p>Nomor Telepon: $nomor_telepon</p>";

        // Hapus data penemuan setelah ditampilkan
        $success = $koneksi->deletePenemuan($id_penemuan); 
        if ($success) {
            echo "<p>Data penemuan telah dihapus dari database.</p>";
        } else {
            echo "<p>Gagal menghapus data penemuan dari database.</p>";
        }
        echo "<a href='tampil_penemuan.php'>Kembali ke daftar penemuan</a>";
        
    } elseif ($_POST['konfirmasi'] === 'tidak') {
        // Jika pengguna memilih "Tidak"
        echo "<h3>Barang Salah</h3>";
        echo "<p>Pencarian barang anda akan dilanjutkan untuk menemukan hasil yang lebih akurat.</p>";
        echo "<a href='tampil_penemuan.php'>Kembali ke daftar penemuan</a>";
    }
}
?>
