<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi</title>
</head>
<body>
    <?php
        include 'config.php';
        $db = new Database();
        $data_notif = $db->tampil_data_notif();
        ?>
    
  
     <h3> Notifikasi</h3>
    <table border="1">
        <tr>
        <th>No</th>
            <th>Jenis Kejadian</th>
            <th>Tanggal</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Status Pegaduan</th>
            <th>Status Kehilangan</th>
            <th>Kode Notifikasi</th>

        </tr>
        <?php
                $no = 1;
                foreach($data_notif as $x) {
                    $tanggal = $x['tanggal'];
                    $tanggal_ganti_format = date("l, d-m-Y H:i:s", strtotime($tanggal));
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $x['nama_kejadian']; ?></td>
                        <td><?php echo $tanggal_ganti_format; ?></td>
                        <td><?php echo ($x['judul'] ? $x['judul'] : '-'); ?></td>
                        <td><?php echo ($x['deskripsi'] ? $x['deskripsi'] : '-'); ?></td>
                        <td><?php echo ($x['nama_status_pengaduan'] ? $x['nama_status_pengaduan'] : '-'); ?></td>
                        <td><?php echo ($x['nama_status_kehilangan'] ? $x['nama_status_kehilangan'] : '-'); ?></td>
                        <td><?php echo $x['kode_notif']; ?></td>
                    </tr>
                    <?php 
                }
            
        ?>
    </table>
</body>
</html>