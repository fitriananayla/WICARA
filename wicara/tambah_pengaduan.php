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
<h3>Tambah Data Aduan</h3>
    <form action="simpan_aduan.php" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Judul</td>
                <td><textarea name="judul" cols="30" rows="10"><?php echo isset($kejadian['judul']) ? $kejadian['judul'] : ''; ?></textarea></td>
            </tr>
            <tr>
                <td>Deskripsi</td>
                <td><textarea name="deskripsi" cols="30" rows="10"><?php echo isset($kejadian['Deskripsi']) ? $kejadian['Deskripsi'] : ''; ?></textarea></td>
            </tr>
            <tr>
                <td>Jenis Pengaduan</td>
                <td>
                <select name="jenis_pengaduan">
                    <option value="--"></option>
                    <?php
                        $jenis_pengaduan = [
                            ['id_jenis' => '1', 'nama_jenis' => 'Bullying'],
                            ['id_jenis' => '2', 'nama_jenis' => 'Kerusakan Fasilitas'],
                            ['id_jenis' => '3', 'nama_jenis' => 'Kekerasan Seksual']
                        ];

                        foreach ($jenis_pengaduan as $pengaduan) {
                            echo "<option value='" . $pengaduan['id_jenis'] . "'>";
                            echo $pengaduan['nama_jenis'];
                            echo "</option>";
                        }
                    ?>
                </select>
                </td>
            </tr>
            <tr>
                <td>Lokasi</td>
                <td><input type="text" name="lokasi" placeholder="(Opsional)"></td>
            </tr>
            <tr>
                <td>Bukti Foto</td>
                <td>
                    <input type="file" name="file">
                </td>
            </tr>
            <tr>
                <td>Anonim</td>
                <td><input type="checkbox" name="anonim" value="1"> Kirim sebagai anonim</td>
            </tr>
            
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>   
        </table>
    </form>
</body>
</html>
