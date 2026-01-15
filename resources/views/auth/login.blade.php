<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login Sistem</h2>

<form method="POST" action="/login">
    @csrf

    <label>Login Sebagai</label><br>
    <select name="role">
        <option value="admin">Admin</option>
        <option value="mahasiswa">Mahasiswa</option>
    </select><br><br>

    <label>Username / NIM</label><br>
    <input type="text" name="username"><br><br>

    <label>Password</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>
