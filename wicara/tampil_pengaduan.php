<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengaduan</title>
</head>
<body>
    <?php
        include 'config.php';
        $db = new Database();
        
        // Ambil semua data pengaduan
        $data_pengaduan = $db->tampil_data_pengaduan();
    ?>

    <h3>Data Pengaduan</h3>

    <!-- Tabel untuk menampilkan data pengaduan -->
    <table border="1">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Lokasi</th>
            <th>Tanggal Pengaduan</th>
            <th>Bukti Foto</th>
            <th>Status</th>
            <th>Anonim</th> <!-- Tambahkan kolom anonim -->
        </tr>
        <?php
            $no = 1;
            // Loop untuk menampilkan data pengaduan
            foreach($data_pengaduan as $x) {
                // Format tanggal
                $tanggal = $x['tanggal'];
                $tanggal_ganti_format = date("l, d-m-Y H:i:s", strtotime($tanggal));
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $x['judul']; ?></td>
                    <td><?php echo $x['deskripsi']; ?></td>
                    <td><?php echo ($x['lokasi']? $x['lokasi'] : '-'); ?></td>
                    <td><?php echo $tanggal_ganti_format; ?></td>
                    <td>
                        <?php if (!empty($x['lampiran'])): ?>
                        <img src="aduan/<?php echo $x['lampiran']; ?>" alt="Bukti Foto" width="50" height="50">
                        <?php else: ?>
                            Tidak Ada Foto
                        <?php endif; ?>
                    </td>

                    <td><?php echo $x['nama_status_pengaduan']; ?></td>
                    <td><?php echo ($x['anonim'] == 1) ? 'Ya' : 'Tidak'; ?></td>

                </tr>
                <?php 
            }
        ?>
    </table>
</body>
</html>
