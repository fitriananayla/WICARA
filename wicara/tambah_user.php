<form action="simpan_user.php" method="POST" enctype="multipart/form-data">
    <table>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama" required></td>
        </tr>
        <tr>
            <td>Bio</td>
            <td><textarea name="bio" required></textarea></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>
                <select name="jenis_kelamin" required>
                    <option value="M">Laki-laki</option>
                    <option value="F">Perempuan</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Nomor Telepon</td>
            <td><input type="text" name="nomor_telepon" required></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="email" name="email" required></td>
        </tr>
        <tr>
        <td>Role</td>
        <td>
            <select name="role" required>
                <option value="1">Admin</option>
                <option value="2">Dosen</option>
                <option value="3">Mahasiswa</option>
                <option value="4">PIC</option>
                <option value="5">Pimpinan</option>
            </select>
    </td>
</tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td>Profile</td>
            <td><input type="file" name="file" accept="image/*"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"></td>
        </tr>
    </table>
</form>
