<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; margin-top: 80px; }
        .container { width: 400px; }
        h2 { font-weight: 500; font-size: 24px; margin-bottom: 20px; color: #111; }
        .btn-logout { background-color: #0d6efd; color: white; border: none; padding: 8px 20px; border-radius: 4px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Selamat datang, {{ Auth::user()->name }}</h2>
        <a href="/logout" class="btn-logout">Logout</a>
    </div>
</body>
</html>