<?php
include 'config.php';
$db = new Database();

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $user = $db->get_user_by_id($user_id);
} else {
    header('Location: tampil_user.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $bio = $_POST['bio'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $no_telepon = $_POST['no_telepon'];
    $email = $_POST['email'];
    
    $profile = $user['profile']; // Nama file profil yang lama

    // Proses upload file profil jika ada file baru
    if (isset($_FILES['profile']['name']) && $_FILES['profile']['name'] !== '') {
        $targetDir = "profile/";
        $fileType = pathinfo($_FILES["profile"]["name"], PATHINFO_EXTENSION);
        $profile = "user" . "_" . $user_id . "." . $fileType;
        $targetFilePath = $targetDir . $profile;

        // Pindahkan file yang diunggah
        if (move_uploaded_file($_FILES["profile"]["tmp_name"], $targetFilePath)) {
            // Jika upload berhasil, lanjutkan dengan nama file baru
        } else {
            echo 'Terjadi kesalahan dalam mengunggah gambar profil.';
            exit();
        }
    }

    // Update data pengguna
    $db->update_user($user_id, $nama, $bio, $jenis_kelamin, $no_telepon, $email, $profile);
    header('Location: tampil_user.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Pengguna</title>
</head>
<body>
    <h3>Update Data Pengguna</h3>
    <form action="" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $user['nama']; ?>"></td>
            </tr>
            <tr>
                <td>Bio</td>
                <td><textarea name="bio"><?php echo $user['bio']; ?></textarea></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>
                    <select name="jenis_kelamin">
                        <option value="M" <?php echo ($user['jenis_kelamin'] == 'M') ? 'selected' : ''; ?>>Laki-Laki</option>
                        <option value="F" <?php echo ($user['jenis_kelamin'] == 'F') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nomor Telepon</td>
                <td><input type="text" name="no_telepon" value="<?php echo $user['nomor_telepon']; ?>"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email" value="<?php echo $user['email']; ?>"></td>
            </tr>
            <tr>
                <td>Foto Profil</td>
                <td><input type="file" name="profile"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>
