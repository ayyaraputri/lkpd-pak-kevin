<!DOCTYPE html>
<html>
<head>
    <title>Tambah User Baru</title>
</head>
<body style="font-family: Arial; margin: 40px;">
    <h2>Form Pendaftaran User Baru</h2>
    
    <form action="proses_tambah.php" method="POST">
        <label>Username :</label><br>
        <input type="text" name="input_username" required> <br><br>
        
        <label>Password :</label><br>
        <input type="password" name="input_password" required> <br><br>
        
        <label>Role / Peran :</label><br>
        <select name="input_role">
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select> <br><br>
        
        <button type="submit">Simpan Data</button>
        <a href="data_users.php">Batal</a>
    </form>
</body>
</html>