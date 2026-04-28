<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kehilangan</title>
</head>
<body>
    <?php
        include 'config.php';
        $db = new Database();
    
        $data_kehilangan = $db->tampil_data_kehilangan();
    ?>
    
    <h3>Data Laporan Kehilangan</h3>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Deskripsi</th>
            <th>Lokasi</th>
            <th>Tanggal Kehilangan</th>
            <th>Lampiran</th>
            <th>Status Kehilangan</th>
            <th>Konfirmasi</th>
        </tr>

        <?php
            $no = 1;
            foreach($data_kehilangan as $x) {
                // Format tanggal
                $tanggal = $x['tanggal'];
                $tanggal_ganti_format = date("l, d-m-Y H:i:s", strtotime($tanggal));
        ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $x['jenis_barang']; ?></td>
                    <td><?php echo $x['deskripsi']; ?></td>
                    <td><?php echo $x['lokasi']; ?></td>
                    <td><?php echo $tanggal_ganti_format; ?></td>
                    
                    <!-- Lampiran: Tampilkan gambar jika ada lampiran -->
                    <td>
                        <?php if (!empty($x['lampiran'])): ?>
                            <img src="uploads/<?php echo $x['lampiran']; ?>" alt="Bukti Foto" width="50" height="50">
                        <?php else: ?>
                            Tidak Ada Foto
                        <?php endif; ?>
                    </td>

                    <td><?php echo $x['nama_status_kehilangan']; ?></td>
                    
                    <!-- Kolom Konfirmasi -->
                    <td>
                        <a href="tambah_penemuan.php?id_jenis_kejadian=<?php echo $x['id_jenis_kejadian']; ?>">Konfirmasi</a>
                    </td>
                </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>
