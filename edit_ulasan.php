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
        if (isset($_GET['id'])) {
            $skala_bintang = $_GET['id'];
            $kejadian = $db->skala_bintang($skala_bintang);
        } else {
            echo "aaaa";
            header('Location: tampil_ulasan.php');
            exit; // Pastikan untuk menghentikan eksekusi skrip setelah redirect
        }
    ?>
    <h3>Edit Data Ulasan</h3>
    <form action="simpan_edit_ulasan.php" method="POST">
        <input type="hidden" name="skala_bintang" value="<?php echo $kejadian[0]['skala_bintang'];?>"/>
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $kejadian[0]['id_user']; ?>" readonly></td>
            </tr>
            <tr>
                <td>Kejadian</td>
                <td>
                    <?php
                        // Mendapatkan nama kejadian berdasarkan id_jenis_kejadian
                        $id_jenis_kejadian = $kejadian[0]['id_jenis_kejadian'];
                        $nama_kejadian = $db->get_nama_kejadian($id_jenis_kejadian); // Menggunakan fungsi baru
                        echo $nama_kejadian; // Menampilkan nama kejadian
                    ?>
                </td>
            </tr>
            <tr>
                <td>Isi Komentar</td>
                <td><textarea name="isi_komentar" cols="30" rows="10"><?php echo $kejadian[0]['isi_komentar'];?></textarea></td>
            </tr>
            <tr>
                <td>Instansi</td>
                <td>
                    <select name="id_instansi">
                        <option value="--"></option>
                        <?php
                            // Mendapatkan id_instansi yang ada di database
                            $id_instansi = $kejadian[0]['id_instansi'];
                            
                            // Daftar instansi yang bisa dipilih
                            $nama_instansi = [
                                ['id_instansi' => '1', 'nama_instansi' => 'Poliklinik'],
                                ['id_instansi' => '2', 'nama_instansi' => 'PPKS'],
                                ['id_instansi' => '3', 'nama_instansi' => 'UPA Bahasa'],
                                ['id_instansi' => '4', 'nama_instansi' => 'UPA Perpustakaan'],
                                ['id_instansi' => '5', 'nama_instansi' => 'UPA TIK']
                            ];
                            
                            // Loop untuk membuat pilihan dropdown instansi
                            foreach ($nama_instansi as $instansi) {
                                echo "<option value='" . $instansi['id_instansi'] . "'";
                                // Memeriksa apakah id_instansi saat ini adalah yang dipilih
                                if ($instansi['id_instansi'] == $id_instansi) {
                                    echo " selected='selected'";
                                }
                                echo ">" . $instansi['nama_instansi'] . "</option>";
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td><input type="date" name="tanggal" value="<?php echo $kejadian[0]['tanggal'];?>"></td>
            </tr>
            <tr>
                <td>Skala Bintang</td>
                <td><input type="number" name="skala_bintang_input" value="<?php echo $kejadian[0]['skala_bintang']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>   
        </table>
    </form>
</body>
</html>
