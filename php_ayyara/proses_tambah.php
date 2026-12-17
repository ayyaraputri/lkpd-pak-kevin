<?php
    include 'koneksi.php';

    $user = $_POST['input_username'];
    $pass = $_POST['input_password'];
    $role = $_POST['input_role'];

    $query = "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')";

    $eksekusi = mysqli_query($koneksi, $query);

    if ($eksekusi) {
        header("location: data_users.php");
    } else {
        echo "Gagal menyimpan data ke lemari besi MySQL!";
    }
?>