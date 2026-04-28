<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <?php
        include 'config.php';
        $db = new Database();
        
        $kejadian = [
            'id_user' => '', 
            'id_jenis_kejadian' => '', 
            'isi_komentar' => '', 
            'id_instansi' => '', 
            'tanggal' => '', 
            'skala_bintang' => ''
        ];
    ?>
    <h3>Berikan Ulasan Anda</h3>
    <form action="simpan_ulasan.php" method="POST">
        <table>
            <tr>
                <td>Isi Komentar</td>
                <td><textarea name="isi_komentar" cols="30" rows="10"><?php echo $kejadian['isi_komentar']; ?></textarea></td>
            </tr>
            <tr>
                <td>Instansi</td>
                <td>
                    <select name="id_instansi">
                        <option value="--"></option>
                        <?php
                            $nama_instansi = [
                                ['id_instansi' => '1', 'nama_instansi' => 'Poliklinik'],
                                ['id_instansi' => '2', 'nama_instansi' => 'PPKS'],
                                ['id_instansi' => '3', 'nama_instansi' => 'UPA Bahasa'],
                                ['id_instansi' => '4', 'nama_instansi' => 'UPA Perpustakaan'],
                                ['id_instansi' => '5', 'nama_instansi' => 'UPA TIK']
                            ];
                            
                            foreach ($nama_instansi as $instansi) {
                                echo "<option value='" . $instansi['id_instansi'] . "'";
                                if ($instansi['id_instansi'] == $kejadian['id_instansi']) {
                                    echo " selected='selected'";
                                }
                                echo ">" . $instansi['nama_instansi'] . "</option>";
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Skala Bintang</td>
                <td><input type="number" name="skala_bintang_input" value="<?php echo $kejadian['skala_bintang']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>   
        </table>
    </form>
</body>
</html>
