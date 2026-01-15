<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Kegiatan Kampus</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        nav a { margin-right: 15px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        table, th, td { border: 1px solid #000; padding: 8px; }
    </style>
</head>
<body>

<nav>
    <a href="#">Dashboard</a>
    <a href="/logout">Logout</a>
</nav>

<hr>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@yield('content')

</body>
</html>
