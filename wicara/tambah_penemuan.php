<?php
// Start the session to access session variables
session_start();

// Initialize $kejadian as an empty array if it's not set
$kejadian = isset($kejadian) ? $kejadian : [];

$id_kehilangan = isset($_GET['id_kehilangan']) ? $_GET['id_kehilangan'] : '';
// Assuming user data is stored in session after login
$user_nama = isset($_SESSION['user']['nama']) ? $_SESSION['user']['nama'] : '';
$user_nomor_telepon = isset($_SESSION['user']['nomor_telepon']) ? $_SESSION['user']['nomor_telepon'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<h3>Konfirmasi Penemuan Barang</h3>
    <form action="simpan_penemuan.php" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Deskripsi</td>
                <td><textarea name="deskripsi" cols="30" rows="10"><?php echo isset($kejadian['deskripsi']) ? htmlspecialchars($kejadian['deskripsi']) : ''; ?></textarea></td>
            </tr>
            <tr>
                <td>Foto</td>
                <td>
                    <input type="file" name="file" required>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>   
        </table>
    </form>
</body>
</html>
