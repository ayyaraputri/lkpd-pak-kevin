<?php
    include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pengguna Sistem</title>
    <style>

    table {
        width: 40%; /* Dilebarkan sedikit biar kolom Aksi muat lega */
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #cbd5e1;
        padding: 8px;
        text-align: center;
        font-size: 16px;
    }

    th {
        background-color: #79a7a2;
        color: white;
        font-weight: bold;
    }

    </style>
</head>
<body>
    <h2>Daftar Pengguna Sistem RPL</h2>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th> <!-- 1. Tambahan kolom judul -->
        </tr>

        <?php
            $query = "SELECT * FROM users";
            $hasil = mysqli_query($koneksi, $query);
            while ($baris = mysqli_fetch_assoc($hasil)) {
        ?>

        <tr>
            <td> <?php echo $baris['id_user']; ?> </td>
            <td> <?php echo $baris['username']; ?> </td>
            <td> <?php echo $baris['role']; ?> </td>
            <td>
                <a href="hapus.php?id=<?php echo $baris['id_user']; ?>" 
                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        
        <?php
            } 
        ?>
    </table>
</body>
</html>