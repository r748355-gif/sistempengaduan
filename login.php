<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Pengaduan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h2>Login Sistem Pengaduan</h2>

<form method="post" action="proses_login.php">

    Username / NIS:
    <input type="text" name="username" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    Level:
    <select name="level">
        <option value="admin">Admin</option>
        <option value="siswa">Siswa</option>
    </select><br><br>

    <button type="submit">Login</button>

</form>

</body>
</html>