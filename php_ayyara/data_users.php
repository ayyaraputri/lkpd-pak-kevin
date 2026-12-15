<?php
    include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pengguna Sistem</title>
    <style>

    table {
        width: 30%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #cbd5e1;
        padding: px;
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
        </tr>
        
        <?php
            } // Menutup kurung kurawal while
        ?>
    </table>
</body>
</html>
