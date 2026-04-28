<?php
// Initialize $kejadian as an empty array if it's not set
$kejadian = isset($kejadian) ? $kejadian : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<h3>Buat Laporan Kehilangan</h3>
    <form action="simpan_kehilangan.php" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Nama Barang</td>
                <td><textarea name="jenis_barang" cols="25" rows="5"><?php echo isset($kejadian['jenis_barang']) ? $kejadian['jenis_barang'] : ''; ?></textarea></td>
            </tr>
            <tr>
                <td>Deskripsi</td>
                <td><textarea name="deskripsi" cols="30" rows="10"><?php echo isset($kejadian['Deskripsi']) ? $kejadian['Deskripsi'] : ''; ?></textarea></td>
            </tr>
            <tr>
                <td>Lokasi Terakhir </td>
                <td><input type="text" name="lokasi" placeholder="(Opsional)"></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td><input type="datetime-local" name="tanggal" value="<?php echo isset($kejadian['tanggal']) ? $kejadian['tanggal'] : ''; ?>"></td>
            </tr>
            <tr>
                <td>Bukti Foto</td>
                <td>
                    <input type="file" name="file">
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
