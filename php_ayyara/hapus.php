<?php
    include 'koneksi.php';

    $id_yang_dihapus = $_GET['id'];

    $query_hapus = "DELETE FROM users WHERE id_user = $id_yang_dihapus";

    mysqli_query($koneksi, $query_hapus);

    header("location: data_users.php");
?>