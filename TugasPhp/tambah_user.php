<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
</head>
<body>
    <form action="proses_tambah.php" method="POST">
        <label>Username :</label><br>
        <input type="text" name="input_username" required><br><br>

        <label>Password :</label><br>
        <input type="password" name="input_password" required><br><br>

        <label>Role :</label><br>
        <select name="input_role">
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select> <br><br>

        <button type="submit">Simpan Data</button>
        <a href="data_users.php">Batal</a>
    </form>
</body>
</html>