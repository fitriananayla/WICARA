<?php
session_start();

// Set zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Initialize $kejadian as an empty array if it's not set
$kejadian = isset($kejadian) ? $kejadian : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Kehilangan</title> 
</head>
<body>
    <?php
        include 'config.php';
        $db = new Database();
    ?>
    <h3>Konfirmasi Penemuan</h3>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Penemu</th>
            <th>Nomor Telepon</th>
            <th>Deskripsi</th>
            <th>Foto</th>
            <th>Konfirmasi</th>
        </tr>
        <?php
            $no = 1;
            foreach($db->tampil_penemuan() as $x){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $x['nama_penemu']; ?></td>
            <td><?php echo $x['nomor_telepon']; ?></td>
            <td><?php echo $x['deskripsi']; ?></td>
            <td>
                <?php if (!empty($x['lampiran'])): ?>
                    <img src="temuan/<?php echo $x['lampiran']; ?>" alt="Foto" width="50" height="50">
                <?php else: ?>
                    Tidak Ada Foto
                <?php endif; ?>
            </td>
            <td>
                <form action="konfirmasi.php" method="POST">
                <input type="hidden" name="id_penemuan" value="<?php echo $x['id_penemuan']; ?>">
                    <input type="hidden" name="id_penemu" value="<?php echo $x['nama_penemu']; ?>">
                    <input type="hidden" name="nomor_telepon" value="<?php echo $x['nomor_telepon']; ?>">
                    <label>Apakah ini barang Anda?</label><br>
                    <button type="submit" name="konfirmasi" value="ya">Ya</button>
                    <button type="submit" name="konfirmasi" value="tidak">Tidak</button>
                </form>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>
