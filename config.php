<?php 
    class database{
        var $host = "localhost";
        var $username = "root";
        var $password = "";
        var $database = "wicara";
        var $koneksi = "";
        function __construct(){
            $this->koneksi = mysqli_connect($this->host, $this->username, $this->password,$this->database);
            if (mysqli_connect_errno()){
                echo "Koneksi database gagal : " . mysqli_connect_error();
            }
        } 
        function tampil_data_ulasan() {
            $data = mysqli_query($this->koneksi, "SELECT a.*, b.*, a.anonim, c.nama AS id_user, d.nama_instansi 
                FROM kejadian a
                INNER JOIN jenis_kejadian b ON b.id_jenis_kejadian = a.id_jenis_kejadian 
                INNER JOIN user c ON a.id_user = c.id_user 
                INNER JOIN instansi d ON a.id_instansi = d.id_instansi 
                WHERE b.nama_kejadian = 'Ulasan'");
            $hasil = [];
            if ($data) {
                while ($row = mysqli_fetch_array($data)) {
                    $hasil[] = $row;  
                }
            }   
            return $hasil;
        }
        function tampil_data_pengaduan() {
            $query = "
            SELECT a.judul, a.deskripsi, a.lokasi, a.tanggal, a.lampiran, a.anonim, 
                    d.nama_status_pengaduan, e.nama_jenis_pengaduan 
            FROM kejadian a 
            INNER JOIN jenis_kejadian c ON c.id_jenis_kejadian = a.id_jenis_kejadian 
            LEFT JOIN status_pengaduan d ON d.id_status_pengaduan = a.status_pengaduan
            LEFT JOIN jenis_pengaduan e ON e.id_jenis_pengaduan = a.id_jenis_pengaduan
            WHERE d.nama_status_pengaduan IN ('Diproses', 'Diajukan', 'dibatalkan', 'ditolak', 'selesai')
            ORDER BY a.tanggal ASC
        ";
        
            $data = mysqli_query($this->koneksi, $query);
        
            if (!$data) {
                echo "SQL Error: " . mysqli_error($this->koneksi);
                return [];
            }
            
            $hasil = [];
            while ($row = mysqli_fetch_array($data)) {
                // Memastikan jika nama_status_pengaduan ada atau kosong
                $row['nama_status_pengaduan'] = $row['nama_status_pengaduan'] ?? 'Status Tidak Diketahui';
                $hasil[] = $row;
            }
            return $hasil;
        }
        

       function tampil_data_kehilangan() {
            $data = mysqli_query($this->koneksi, "
                                SELECT c.id_jenis_kejadian, a.jenis_barang, a.deskripsi, a.lokasi, a.tanggal, a.lampiran, d.nama_status_kehilangan
                                FROM kejadian a 
                                        INNER JOIN user b ON b.id_user = a.id_user
                                        INNER JOIN jenis_kejadian c ON c.id_jenis_kejadian = a.id_jenis_kejadian 
                                        INNER JOIN status_kehilangan d ON d.id_status_kehilangan =  a.status_kehilangan
                                        ORDER BY a.tanggal ASC "
                                    );                       
                $hasil = [];
                if ($data) { 
                            while ($row = mysqli_fetch_array($data)) {
                            $hasil[] = $row;
                    }
                } else {
                echo "Error: " . mysqli_error($this->koneksi);
                }
                return $hasil;
            }
           /* function tampil_data_kehilangan($id_user_login) {
                $data = mysqli_query($this->koneksi, "
                    SELECT c.id_jenis_kejadian, a.jenis_barang, a.deskripsi, a.lokasi, a.tanggal, a.lampiran, d.nama_status_kehilangan,
                           CASE WHEN a.id_user = '$id_user_login' THEN 1 ELSE 0 END AS milik_pengguna
                    FROM kejadian a 
                        INNER JOIN user b ON b.id_user = a.id_user
                        INNER JOIN jenis_kejadian c ON c.id_jenis_kejadian = a.id_jenis_kejadian 
                        INNER JOIN status_kehilangan d ON d.id_status_kehilangan = a.status_kehilangan
                    ORDER BY a.tanggal ASC"
                );
            
                $hasil = [];
                if ($data) { 
                    while ($row = mysqli_fetch_array($data)) {
                        $hasil[] = $row;
                    }
                } else {
                    echo "Error: " . mysqli_error($this->koneksi);
                }
                return $hasil;
            }
            */
        function skala_bintang($skala_bintang) {
                if (isset($skala_bintang)) {
                    $skala_bintang = mysqli_real_escape_string($this->koneksi, $skala_bintang);
                } else {
                    $skala_bintang = ''; // Set it to an empty string if null
                }
            
                // Query to fetch data by skala_bintang
                $query = "SELECT * FROM kejadian WHERE skala_bintang = '$skala_bintang'";
                
                $result = mysqli_query($this->koneksi, $query);
                if($result) {
                    return mysqli_fetch_all($result, MYSQLI_ASSOC);
                } else {
                    echo "Error: " . mysqli_error($this->koneksi);
                    return null;
                }
            }    
            function tambah_ulasan($id_user, $id_jenis_kejadian, $isi_komentar, $id_instansi, $tanggal, $skala_bintang) {
                $query = "INSERT INTO kejadian (id_user, id_jenis_kejadian, isi_komentar, id_instansi, tanggal, skala_bintang) 
                            VALUES ('$id_user', '$id_jenis_kejadian', '$isi_komentar', '$id_instansi', '$tanggal', '$skala_bintang')";
                if (mysqli_query($this->koneksi, $query)) {
                    echo "Data successfully inserted!";
                } else {
                    echo "Error: " . mysqli_error($this->koneksi);
                }
            }
            
        function cari_user($nama) 
            {
                $query = "SELECT id_user FROM user WHERE nama = '$nama'";
                $result = mysqli_query($this->koneksi, $query);
                if ($result) {
                    return mysqli_fetch_assoc($result);
                } else {
                    echo "Error: " . mysqli_error($this->koneksi);
                    return null;
                }
            }
        function tambah_pengaduan($id_user, $id_jenis_kejadian, $judul, $deskripsi, $id_jenis_pengaduan, $status_pengaduan, $lokasi, $tanggal, $lampiran, $anonim, $kode_notif) {
                $lampiran = $lampiran ? $lampiran : null;
                $query = "INSERT INTO kejadian (id_user, id_jenis_kejadian, judul, deskripsi, id_jenis_pengaduan, status_pengaduan, lokasi, tanggal, lampiran, anonim, kode_notif) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
                $stmt = mysqli_prepare($this->koneksi, $query);
                mysqli_stmt_bind_param($stmt, 'iissiisssii', $id_user, $id_jenis_kejadian, $judul, $deskripsi, $id_jenis_pengaduan, $status_pengaduan, $lokasi, $tanggal, $lampiran, $anonim, $kode_notif);
                if (mysqli_stmt_execute($stmt)) {
                    return true;
                } else {
                    echo "Error: " . mysqli_error($this->koneksi);
                    return false;
                }
                mysqli_stmt_close($stmt);
            }
            
            
            function tambah_kehilangan($id_user, $id_jenis_kejadian, $jenis_barang, $deskripsi, $lokasi, $tanggal, $lampiran,$kode_notif)
            {
                $lampiran = $lampiran ? $lampiran : null;
                
                $query = "INSERT INTO kejadian (id_user, id_jenis_kejadian, jenis_barang, deskripsi, status_kehilangan, lokasi, tanggal, lampiran, kode_notif) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?,?)";
                $stmt = mysqli_prepare($this->koneksi, $query);
                $status_kehilangan = 1;
                mysqli_stmt_bind_param($stmt, 'iississsi', $id_user, $id_jenis_kejadian, $jenis_barang, $deskripsi, $status_kehilangan, $lokasi, $tanggal, $lampiran, $kode_notif);
            
                if (mysqli_stmt_execute($stmt)) {
                    return true;
                } else {
                    echo "Error: " . mysqli_error($this->koneksi);
                    return false;
                }
            
                mysqli_stmt_close($stmt);
            }
            
            function tampil_data_notif() {
                $query = "
                    SELECT 
                        c.nama_kejadian, 
                        a.tanggal, 
                        a.judul, 
                        a.deskripsi, 
                        d.nama_status_pengaduan, 
                        e.nama_status_kehilangan,
                        CASE 
                            WHEN c.id_jenis_kejadian = 2 THEN 'A' 
                            WHEN c.id_jenis_kejadian = 1 THEN 'K' 
                            ELSE '-' 
                        END AS kode_notif
                    FROM kejadian a 
                        LEFT JOIN user b ON b.id_user = a.id_user
                        LEFT JOIN jenis_kejadian c ON c.id_jenis_kejadian = a.id_jenis_kejadian 
                        LEFT JOIN status_pengaduan d ON d.id_status_pengaduan = a.status_pengaduan
                        LEFT JOIN status_kehilangan e ON e.id_status_kehilangan = a.status_kehilangan
                    ORDER BY a.tanggal ASC
                ";
            
                $data = mysqli_query($this->koneksi, $query);
                if (!$data) {
                    echo "SQL Error: " . mysqli_error($this->koneksi);
                    return [];
                }
            
                $hasil = [];
                while ($row = mysqli_fetch_array($data)) {
                    $hasil[] = $row;
                }
                return $hasil;
            }
            
            

            function tampil_data_user() {
                $query = "
                    SELECT u.id_user, u.nama, u.bio, u.jenis_kelamin, u.nomor_telepon, u.email, r.nama_role, u.profile 
                    FROM user u 
                    INNER JOIN role r ON u.role = r.id_role"; // Menggunakan JOIN untuk mendapatkan nama_role
                $result = mysqli_query($this->koneksi, $query);
                $hasil = [];
                while ($row = mysqli_fetch_assoc($result)) {
                    $hasil[] = $row;
                }
                return $hasil;
            }
            
        
            // Fungsi mengambil data user berdasarkan ID
            function get_user_by_id($id_user) {
                $query = "SELECT * FROM user WHERE id_user = ?";
                $stmt = mysqli_prepare($this->koneksi, $query);
                mysqli_stmt_bind_param($stmt, 'i', $id_user);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $user = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);
                return $user;
            }
        
            // Fungsi untuk memperbarui data user
            function update_user($id_user, $nama, $bio, $jenis_kelamin, $nomor_telepon, $email, $profile) {
                $query = "UPDATE user SET nama = ?, bio = ?, jenis_kelamin = ?, nomor_telepon = ?, email = ?, profile = ? WHERE id_user = ?";
                $stmt = mysqli_prepare($this->koneksi, $query);
                mysqli_stmt_bind_param($stmt, 'ssssssi', $nama, $bio, $jenis_kelamin, $nomor_telepon, $email, $profile, $id_user);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }

            function tambah_user($nama, $bio, $jenis_kelamin, $nomor_telepon, $email, $role, $password, $profile, ) {
                // Query untuk menambahkan data user termasuk role
                $query = "INSERT INTO user (nama, bio, jenis_kelamin, nomor_telepon, email, role, password, profile) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($this->koneksi, $query);
                mysqli_stmt_bind_param($stmt, 'ssssssss', $nama, $bio, $jenis_kelamin, $nomor_telepon, $email, $role, $password, $profile );
            
                if (mysqli_stmt_execute($stmt)) {
                    return true;
                } else {
                    return false;
                }
            
                mysqli_stmt_close($stmt);
            }
            function simpan_data_penemuan($id_kehilangan) {
                // Ambil data laporan kehilangan berdasarkan id_kehilangan
                $query = mysqli_query($this->koneksi, "
                                    SELECT a.id_user, a.id_jenis_kejadian, a.jenis_barang
                                    FROM kejadian a
                                    WHERE a.id_kehilangan = '$id_kehilangan'");
            
                $data_kehilangan = mysqli_fetch_assoc($query);
            
                // Simpan data ke tabel penemuan
                $id_user_pelapor = $data_kehilangan['id_user'];
                $id_jenis_kejadian = $data_kehilangan['id_jenis_kejadian'];
                $jenis_barang = $data_kehilangan['jenis_barang'];
                
                // Query untuk memasukkan data ke tabel penemuan
                $insert_query = mysqli_query($this->koneksi, "
                                    INSERT INTO penemuan (id_user_pelapor, id_jenis_kejadian, jenis_barang)
                                    VALUES ('$id_user_pelapor', '$id_jenis_kejadian', '$jenis_barang')");
            
                if ($insert_query) {
                    echo "Data berhasil disimpan di tabel penemuan.";
                } else {
                    echo "Error: " . mysqli_error($this->koneksi);
                }
            }
            
            function tampil_penemuan() {
                $query = "SELECT p.id_penemuan, u.nama AS nama_penemu, p.lampiran, p.deskripsi, u.nomor_telepon, p.tanggal
                            FROM temuan p
                            INNER JOIN user u ON p.id_penemu = u.id_user";
                    
                $result = $this->koneksi->query($query);
            
                $penemuan = [];
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $penemuan[] = $row;
                    }
                }
            
                return $penemuan;
            }
            function tambah_penemuan($id_user, $nomor_telepon, $tanggal,  $deskripsi, $lampiran ) {
                $query = "INSERT INTO temuan (id_penemu,  nomor_telepon, tanggal, deskripsi, lampiran) VALUES (?, ?, ?, ?, ?)";
                $stmt = $this->koneksi->prepare($query);
                
                if (!$stmt) {
                    die("Preparation failed: (" . $this->koneksi->errno . ") " . $this->koneksi->error);
                }
            
                // Bind parameters
                if (!$stmt->bind_param("issss", $id_user, $nomor_telepon, $tanggal, $deskripsi, $lampiran)) {
                    die("Binding parameters failed: (" . $stmt->errno . ") " . $stmt->error);
                }
            
                // Execute the statement
                if (!$stmt->execute()) {
                    die("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
                }
            
                return true; // or any appropriate return value
            }


            
            function deletePenemuan($id_penemuan) {
                $query = "DELETE FROM temuan WHERE id_penemuan = ?"; // Menghapus berdasarkan id_penemuan
                $stmt = $this->koneksi->prepare($query);
                if ($stmt === false) {
                    die("Error preparing statement: " . $this->koneksi->error); // Debugging
                }
                $stmt->bind_param("i", $id_penemuan);
                if (!$stmt->execute()) {
                    die("Error executing statement: " . $stmt->error); // Debugging
                }
                return $stmt->affected_rows > 0;
            }
         /*  function tampil_instansi() {
                $query = "SELECT * FROM instansi"; // Sesuaikan dengan kolom pada tabel 'instansi'
                $result = $this->koneksi->query($query);
                
                $instansi = [];
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $instansi[] = $row;
                    }
                }
                return $instansi;
            } */

            function tampil_unit_layanan() {
                $query = "SELECT namaQR FROM instansi";
                $result = $this->koneksi->query($query);
        
                $unit_layanan = [];
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {  // Menggunakan fetch_assoc untuk mendapatkan array asosiatif
                        $unit_layanan[] = $row;
                    }
                }
        
                return $unit_layanan;
            }

            function tampil_instansi($id_instansi = null) {
                $query = "SELECT gambar_instansi, nama_instansi, deskripsi FROM instansi WHERE id_instansi = ?";
                if ($id_instansi) {
                    $stmt = $this->koneksi->prepare($query);
                    $stmt->bind_param("s", $id_instansi);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    return $result->fetch_assoc();
                } else {
                    $result = $this->koneksi->query($query);
                    $instansi = [];
                    while ($row = $result->fetch_assoc()) {
                        $instansi[] = $row;
                    }
                    return $instansi;
                }
            }
            
            function tampil_ulasan($id_instansi) {
                $query = "
                    SELECT 
                        u.nama, 
                        u.profile, 
                        k.skala_bintang, 
                        k.isi_komentar, 
                        k.tanggal, 
                        k.anonim
                    FROM 
                        kejadian k
                    JOIN 
                        user u ON k.id_user = u.id_user
                    WHERE 
                        k.id_instansi = ?
                ";
                $stmt = $this->koneksi->prepare($query);
                $stmt->bind_param("s", $id_instansi);
                $stmt->execute();
                $result = $stmt->get_result();
                $ulasan = [];
                while ($row = $result->fetch_assoc()) {
                    // Periksa anonim untuk format nama
                    if ($row['anonim'] == 1) {
                        // Format nama untuk anonim
                        $row['nama'] = substr($row['nama'], 0, 1) . str_repeat('*', strlen($row['nama']) - 1);
                    }
                    $ulasan[] = $row;
                }
                return $ulasan;
            }
            
            
            
    }

    
    


?>