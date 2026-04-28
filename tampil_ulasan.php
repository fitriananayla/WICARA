<?php
session_start();

// Set zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ulasan</title> 
</head>
<body>
    <?php
        include 'config.php';
        $db = new Database();
    ?>
    <h3>Ulasan Anda</h3>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Isi Komentar</th>
            <th>Instansi</th>
            <th>Tanggal</th>
            <th>Skala Bintang</th>
            <th>Anonim</th>
        </tr>
        <?php
            $no = 1;
            foreach($db->tampil_data_ulasan() as $x){
                $tanggal = $x['tanggal'];
                $tanggal_ganti_format = date("l, d-m-Y H:i:s", strtotime($tanggal));
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $x['isi_komentar']; ?></td>
            <td><?php echo $x['nama_instansi']; ?></td>
            <td><?php echo $tanggal_ganti_format; ?></td>
            <td><?php echo $x['skala_bintang']; ?></td>
            <td><?php echo ($x['anonim'] == 1) ? 'Ya' : 'Tidak'; ?></td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>
