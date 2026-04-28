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
    <h3>Instansi</h3>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama Instansi</th>
            <th>QR Code</th>
            <th>website</th>
            <th>Deskripsi</th>
            <th>Gambar Instansi</th>
            
        </tr>
        <?php
            $no = 1;
            foreach($db->tampil_instansi() as $x){
                
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $x['nama_instansi']; ?></td>
            <td><?php echo $x['namaQR']; ?></td>
            <td><?php echo $x['website']; ?></td>
            <td><?php echo $x['deskripsi']; ?></td>
            <td>
                        <?php if (!empty($x['gambar_instansi'])): ?>
                        <img src="instansi/<?php echo $x['gambar_instansi']; ?>" alt="Bukti Foto" width="50" height="50">
                        <?php else: ?>
                            Tidak Ada Foto
                        <?php endif; ?>
                    </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>