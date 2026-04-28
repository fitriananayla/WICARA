<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
</head>
<body>
    <?php
        include 'config.php';
        $db = new Database();
        $data_user = $db->tampil_data_user();
    ?>
    
    <h3>Data User</h3>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Bio</th>
            <th>Jenis Kelamin</th>
            <th>Nomor Telepon</th>
            <th>Email</th>
            <th>Role</th>
            <th>Profile</th>
            <th>Edit</th>
        </tr>

        <?php
            $no = 1;
            foreach($data_user as $user) {
                // Konversi nilai jenis kelamin
                $jenis_kelamin = ($user['jenis_kelamin'] == "F") ? "Perempuan" : "Laki-laki";
        ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $user['nama']; ?></td>
                    <td><?php echo $user['bio']; ?></td>
                    <td><?php echo $jenis_kelamin; ?></td>
                    <td><?php echo $user['nomor_telepon']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td><?php echo $user['nama_role']; ?></td> <!-- Perbaikan di sini -->
                    <td><?php if (!empty($user['profile'])): ?>
                            <img src="profile/<?php echo $user['profile']; ?>" alt="Profile Image" width="50" height="50">
                        <?php else: ?>
                            Tidak Ada Foto
                        <?php endif; ?>
                    </td>
                    <td><a href="update_user.php?id=<?php echo $user['id_user']; ?>">Edit</a></td>
                </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>
